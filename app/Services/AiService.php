<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AiService
{
    /**
     * Envia um prompt para o provedor de IA configurado (9Router com combos em cascata + fallback)
     */
    public function gerarTextoDeepSeek(
        string $userPrompt,
        string $systemPrompt = 'Você é um assistente útil.',
        ?string $providerOverride = null,
        ?string $modelOverride = null,
        float $temperature = 0.3
    ): ?string {
        $defaultProvider = config('services.ai.default', '9router');
        $providersToTry = $providerOverride
            ? [$providerOverride]
            : array_values(array_unique([$defaultProvider, '9router', 'gemini']));

        foreach ($providersToTry as $providerName) {
            $providerConfig = config("services.ai.providers.{$providerName}");
            if (!$providerConfig) {
                continue;
            }

            $rawApiKey = $providerConfig['api_key'] ?? null;
            $baseUrl = $providerConfig['base_url'] ?? 'http://127.0.0.1:20128/v1/chat/completions';
            $primaryModel = $modelOverride ?? ($providerConfig['model'] ?? 'vps1-combo-001');

            if (!$rawApiKey) {
                Log::warning("{$providerName} API Key não encontrada no .env");
                continue;
            }

            // Lista de modelos/combos para tentar neste provedor (9router tenta os combos em cascata)
            $modelsToTry = [$primaryModel];
            if (!$modelOverride && !empty($providerConfig['fallback_models']) && is_array($providerConfig['fallback_models'])) {
                $modelsToTry = array_values(array_unique(array_merge([$primaryModel], $providerConfig['fallback_models'])));
            }

            // Suporte para múltiplas chaves API (Load Balancing e Fallback)
            $keys = [$rawApiKey];
            if (strpos($rawApiKey, ',') !== false) {
                $keys = array_filter(array_map('trim', explode(',', $rawApiKey)));
                shuffle($keys);
            }

            $lastError = null;

            foreach ($modelsToTry as $model) {
                foreach ($keys as $apiKey) {
                    try {
                        Log::info("Enviando prompt para {$providerName} [modelo/combo: {$model}]...");

                        $response = Http::timeout(90)->withHeaders([
                            'Authorization' => "Bearer {$apiKey}",
                            'Content-Type' => 'application/json',
                        ])->post($baseUrl, [
                            'model' => $model,
                            'messages' => [
                                ['role' => 'system', 'content' => $systemPrompt],
                                ['role' => 'user', 'content' => $userPrompt]
                            ],
                            'temperature' => $temperature,
                            'stream' => false
                        ]);

                        if ($response->successful()) {
                            $content = $response->json('choices.0.message.content');
                            if (is_string($content) && trim($content) !== '') {
                                return $content;
                            }
                            $lastError = "Resposta vazia de {$providerName} ({$model})";
                            Log::warning($lastError);
                            continue;
                        }

                        $lastError = "Status " . $response->status() . " - " . substr($response->body(), 0, 300);
                        Log::warning("Falha em {$providerName} ({$model}). Tentando próxima opção... Erro: {$lastError}");
                        continue;

                    } catch (\Exception $e) {
                        $lastError = $e->getMessage();
                        Log::warning("Exceção em {$providerName} ({$model}). Tentando próxima opção... Erro: {$lastError}");
                        continue;
                    }
                }
            }

            Log::error("Todas as opções configuradas para {$providerName} falharam. Último erro: {$lastError}");
        }

        return null;
    }

    /**
     * Extrai dados estruturados (JSON) de um texto de BOE.
     * 
     * @param string $texto Texto bruto do BOE
     * @return array|null Dados extraídos ou null em caso de falha
     */
    public function extrairDados(string $texto): ?array
    {
        // Pré-limpeza de cabeçalhos/rodapés repetitivos de impressão do INFOPOL para não confundir a IA entre páginas
        $textoLimpo = preg_replace(
            '/\d{2}\/\d{2}\/\d{4},?[ \t]*\d{2}:\d{2}[ \t]*\R[ \t]*Secretaria de Defesa Social[ \t]*::[ \t]*INFOPOL[ \t]*\R[ \t]*https?:\/\/[^\r\n]+(?:\R[ \t]*\d+\/\d+[ \t]*)?/iu',
            "\n",
            $texto
        ) ?? $texto;
        $textoLimpo = preg_replace('/^[ \t]*Bandeira do Estado[ \t]*\R/imu', '', $textoLimpo) ?? $textoLimpo;

        $systemMessage = "Você é um perito policial de altíssima precisão especializado em extrair dados de Boletins de Ocorrência de Pernambuco (POLÍCIA CIVIL - PCPE / INFOPOL e POLÍCIA MILITAR - PMPE / SISBO).
Leia todo o documento e retorne ESTRITAMENTE um JSON válido, sem markdown (```json) e sem texto antes ou depois.

ESTRUTURA EXATA DO JSON:
{
  \"boe\": \"Número do BOE da PCPE (ex: 25E0257000128 ou 26E0257000994). Deixe '' se for um BO puramente da PMPE\",
  \"boe_pm\": \"Número do BO da PMPE complementar quando houver (ex: 26M0084002295 ou 22026041305443115). NUNCA coloque aqui um BOE da PCPE iniciado com XXE...\",
  \"data_fato\": \"DD/MM/AAAA (sempre com 2 dígitos no dia e mês, ex: 09/04/2026)\",
  \"hora_fato\": \"HH:MM\",
  \"end_fato\": \"Endereço limpo e ordenado do fato (LOGRADOURO, Nº, BAIRRO, CIDADE-UF)\",
  \"delegado\": \"Nome da autoridade policial se constar expressamente\",
  \"escrivao\": \"Nome do escrivão se constar expressamente\",
  \"delegacia\": \"Nome da delegacia (ex: 167ª Circunscrição - Afogados da Ingazeira)\",
  \"natureza\": \"TODAS as naturezas/tipificações do BO separadas por ' / ' (ex: ROUBO A TRANSEUNTE - Doloso (Consumado) / PORTE ILEGAL DE ARMA BRANCA - Doloso (Consumado))\",
  \"objetos_apreendidos\": \"SOMENTE itens efetivamente apreendidos (Objeto apreendido: Sim), separados por \\n. Se nenhum item tiver 'Objeto apreendido: Sim', retorne ''\",
  \"vitimas\": [\"NOME COMPLETO EM MAIÚSCULAS\"],
  \"autores\": [\"NOME COMPLETO EM MAIÚSCULAS\"],
  \"testemunhas\": [\"NOME COMPLETO EM MAIÚSCULAS\"],
  \"condutor\": [\"NOME DO POLICIAL CONDUTOR DA OCORRÊNCIA\"],
  \"outros\": [],
  \"veiculos\": [],
  \"celulares\": [],
  \"envolvidos_detalhes\": {
    \"NOME COMPLETO\": {
      \"nome\": \"NOME COMPLETO\",
      \"tipo\": \"AUTOR ou VITIMA ou TESTEMUNHA ou CONDUTOR ou OUTRO\",
      \"cpf\": \"000.000.000-00 (ou CNPJ 00.000.000/0000-00 para empresa, ou '')\",
      \"rg\": \"0000000/SDS/PE ou 00000/PM/PE ou ''\",
      \"nascimento\": \"DD/MM/AAAA ou ''\",
      \"mae\": \"NOME DA MÃE ou ''\",
      \"pai\": \"NOME DO PAI ou ''\",
      \"naturalidade\": \"CIDADE/UF (ex: AFOGADOS DA INGAZEIRA/PE, ou '' se cidade não informada)\",
      \"profissao\": \"PROFISSÃO ou ''\",
      \"endereco\": \"LOGRADOURO, Nº, BAIRRO, CIDADE-UF\",
      \"estado_civil\": \"Solteiro(a) | Casado(a) | Divorciado(a) | Viúvo(a) | Separado(a) | União Estável | ''\",
      \"escolaridade\": \"Analfabeto | Fundamental Incompleto | Fundamental Completo | Médio Incompleto | Médio Completo | Superior Incompleto | Superior Completo | Pós-graduação | ''\",
      \"telefone\": \"(87) 99999-9999 ou ''\",
      \"alcunha\": \"APELIDO ou ''\"
    }
  }
}

REGRAS DE OURO (ZERO DESLIZES):

1. PROIBIDO ESCREVER 'NÃO INFORMADO' OU 'DESCONHECIDO':
- JAMAIS inclua 'DESCONHECIDO' ou 'DESCONHECIDA' em 'autores', 'vitimas', 'testemunhas', 'condutor', 'outros' ou 'envolvidos_detalhes'.
- Se qualquer campo (profissão, mãe, pai, naturalidade, estado civil, escolaridade, telefone, endereço) estiver como 'NÃO INFORMADO' ou 'DESCONHECIDO', preencha com string vazia ''.
- Se a naturalidade no BO estiver 'NÃO INFORMADO / PERNAMBUCO / BRASIL', preencha 'naturalidade': '' (nunca coloque apenas o estado 'PERNAMBUCO').
- NUNCA invente como 'autores' ou envolvidos apelidos soltos citados apenas na narrativa se não estiverem qualificados como envolvidos.

2. PAPÉIS E HIERARQUIA DOS ENVOLVIDOS:
- CONDUTOR: É EXCLUSIVAMENTE o policial que conduziu/apresentou a ocorrência ('Condutor da ocorrência:' no rodapé do BOE PCPE, ou '* Condutor' em Responsáveis no BO PMPE).
- CONDUTOR - APOIO / PATRULHEIRO: Policial listado como '( CONDUTOR - APOIO )' ou 1º '* Patrulheiro' vai em 'testemunhas' (NUNCA em 'outros').
- NUNCA coloque o Autor/Imputado/Motorista infrator em 'condutor'. Ele vai apenas em 'autores'.
- JAMAIS inclua o servidor listado em 'B.O. registrado pelo policial:'.
- Uma mesma pessoa NÃO pode aparecer em duas listas ao mesmo tempo (prioridade: autores > vitimas > condutor > testemunhas > outros).

3. MAPEAMENTO EXATO DE ESTADO CIVIL E ESCOLARIDADE:
- 'AMASIADO(A)' ou 'COMPANHEIRO(A)' -> converta SEMPRE para 'União Estável'.
- '1º GRAU INCOMPLETO' -> 'Fundamental Incompleto' | '1º GRAU COMPLETO' -> 'Fundamental Completo'.
- '2º GRAU INCOMPLETO' -> 'Médio Incompleto' | '2º GRAU COMPLETO' -> 'Médio Completo'.
- '3º GRAU INCOMPLETO' -> 'Superior Incompleto' | '3º GRAU COMPLETO' -> 'Superior Completo'.

4. TELEFONES E ENDEREÇOS LIMPOS:
- Atenção às linhas logo abaixo de 'Telefones Celulares:' (mesmo quando houver um '-' vazio na primeira linha e o número na linha de baixo, como '-\\n- 87.9.9963-6186' ou '- 87999617479'). Formate SEMPRE como '(87) 99963-6186'.
- Reordene endereços invertidos do Infopol: 'MUNICIPIO DE AFOGADOS DA INGAZEIRA, 147; RUA SAO JOAO; PADRE PEDRO PEREIRA; AFOGADOS DA INGAZEIRA; PERNAMBUCO; BRASIL' -> 'RUA SÃO JOÃO, Nº 147, PADRE PEDRO PEREIRA, AFOGADOS DA INGAZEIRA-PE'. Remova CEPs, 'BRASIL', '0'/'000' e 'Relação Intra-familiar'.

5. OBJETOS APREENDIDOS vs OBJETOS NÃO APREENDIDOS (ATENÇÃO MÁXIMA):
- Na seção detalhada 'Objetos', verifique o campo 'Objeto apreendido: Sim' ou 'Objeto apreendido: Não'.
- Em 'objetos_apreendidos', inclua EXCLUSIVAMENTE os itens com 'Objeto apreendido: Sim' (ex: drogas, armas, dinheiro apreendido com seu valor em R$, celulares/veículos apreendidos).
- NUNCA coloque em 'objetos_apreendidos' itens com 'Objeto apreendido: Não' (como bens apenas furtados/roubados e não recuperados, portas danificadas ou veículos de acidente não apreendidos), nem duplique as linhas do resumo superior ('Usado na geração da ocorrência').
- Em 'veiculos' (formato: [{\"marca_modelo\":\"\",\"placa\":\"\",\"chassi\":\"\",\"cor\":\"\",\"proprietario\":\"\"}]) e 'celulares' (formato: [{\"marca_modelo\":\"\",\"imei1\":\"\",\"imei2\":\"\",\"proprietario\":\"\"}]), retorne [] se não houver nenhum. Nunca coloque número de telefone no campo imei1.";

        $userMessage = "Texto do BOE para extração:\n{$textoLimpo}";

        // Fila de tentativas: todos os combos do 9Router em cascata + Gemini como contingência
        $routerModels = config('services.ai.providers.9router.fallback_models', ['vps1-combo-001', 'HermesCombo-VPS1', 'vps1-combo-002']);
        $primaryRouterModel = config('services.ai.providers.9router.model', 'vps1-combo-001');
        $routerCombos = array_values(array_unique(array_merge([$primaryRouterModel], is_array($routerModels) ? $routerModels : [])));

        $tentativas = [];
        foreach ($routerCombos as $combo) {
            if (!empty($combo)) {
                $tentativas[] = ['provider' => '9router', 'model' => $combo];
            }
        }
        $tentativas[] = ['provider' => 'gemini', 'model' => null];

        foreach ($tentativas as $tentativa) {
            $prov = $tentativa['provider'];
            $mod = $tentativa['model'];
            $label = $mod ? "{$prov}:{$mod}" : $prov;

            Log::info("Iniciando extração de BOE via IA ({$label})...");
            $resposta = $this->gerarTextoDeepSeek($userMessage, $systemMessage, $prov, $mod, 0.1);

            if (!$resposta) {
                Log::warning("Sem resposta de {$label} na extração de BOE. Tentando próximo...");
                continue;
            }

            $dados = $this->decodificarJsonBoe($resposta, $label);
            if (is_array($dados) && !empty($dados)) {
                $dados = app(\App\Services\BoeExtractorService::class)->normalizarDadosExtraidos($dados, $texto);
                Log::info("Extração de BOE concluída e normalizada com sucesso via {$label}!");
                return $dados;
            }

            Log::warning("Resposta de {$label} não pôde ser decodificada como JSON válido. Tentando próximo combo...");
        }

        Log::error("Falha na extração de BOE em todos os combos do 9Router e contingência.");
        return null;
    }

    /**
     * Limpa tags de raciocínio (<think>), blocos markdown e decodifica o JSON do BOE com segurança.
     */
    private function decodificarJsonBoe(string $resposta, string $label = 'IA'): ?array
    {
        // Remove blocos <think>...</think> de modelos reasoning (Nemotron / DeepSeek-R1 / Qwen)
        $limpo = preg_replace('/<think>.*?<\/think>/is', '', $resposta);
        // Caso uma tag <think> tenha ficado aberta sem fechamento antes do JSON, corta apenas se houver </think>
        $limpo = trim($limpo);

        // Se houver bloco ```json ... ``` explícito, prioriza seu conteúdo interno
        if (preg_match('/```(?:json)?\s*(\{.*\})\s*```/is', $limpo, $codeBlock)) {
            $candidato = trim($codeBlock[1]);
        } else {
            $semFences = preg_replace('/^```(?:json)?\s*|```$/m', '', $limpo);
            $candidato = trim($semFences);
        }

        if (preg_match('/\{.*\}/s', $candidato, $matches)) {
            $dados = json_decode($matches[0], true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($dados)) {
                // TRAVA DE SEGURANÇA: Limitar endereços a 200 caracteres
                if (isset($dados['end_fato']) && is_string($dados['end_fato']) && strlen($dados['end_fato']) > 200) {
                    $dados['end_fato'] = substr($dados['end_fato'], 0, 197) . "...";
                }
                if (isset($dados['envolvidos_detalhes']) && is_array($dados['envolvidos_detalhes'])) {
                    foreach ($dados['envolvidos_detalhes'] as $nome => $detalhe) {
                        if (isset($detalhe['endereco']) && is_string($detalhe['endereco']) && strlen($detalhe['endereco']) > 200) {
                            $dados['envolvidos_detalhes'][$nome]['endereco'] = substr($detalhe['endereco'], 0, 197) . "...";
                        }
                    }
                }
                return $dados;
            }
            Log::error("Falha ao decodificar JSON de {$label}: " . json_last_error_msg());
            Log::debug("JSON Bruto ({$label}): " . substr($matches[0], 0, 1000));
        } else {
            Log::error("{$label} não retornou um formato JSON válido: " . substr($resposta, 0, 500));
        }

        return null;
    }
}
