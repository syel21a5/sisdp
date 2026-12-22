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
        $systemMessage = "Você é um perito policial de alta precisão especializado em extrair dados de Boletins de Ocorrência de Pernambuco (tanto da POLÍCIA CIVIL - PCPE quanto da POLÍCIA MILITAR - PMPE).
Leia o texto do documento e extraia estritamente no formato JSON especificado. Não inclua markdown (```json), explicações ou texto antes/depois, apenas o JSON puro.

ESTRUTURA DO JSON:
{
  \"boe\": \"Número do BOE da PCPE (ex: 25E0257000128 ou 26E0257000994)\",
  \"boe_pm\": \"Número do BOE da PMPE que complementa a ocorrência quando houver (ex: 26M0084002295 ou 25M0084000347 ou 22026041305443115)\",
  \"data_fato\": \"DD/MM/AAAA\",
  \"hora_fato\": \"HH:MM\",
  \"end_fato\": \"Endereço limpo do fato (Rua, Número, Bairro, Cidade-UF)\",
  \"delegado\": \"Nome da autoridade policial quando houver\",
  \"escrivao\": \"Nome do escrivão quando houver\",
  \"delegacia\": \"Nome da delegacia (ex: 167ª Circunscrição - Afogados da Ingazeira)\",
  \"natureza\": \"Tipificação criminal principal (ex: CLONAGEM / ADULTERAÇÃO DE VEÍCULO, ROUBO, ETC)\",
  \"objetos_apreendidos\": \"Item 1\\nItem 2...\",
  \"vitimas\": [\"NOME COMPLETO EM MAIÚSCULAS\"],
  \"autores\": [\"NOME COMPLETO EM MAIÚSCULAS\"],
  \"testemunhas\": [\"NOME COMPLETO EM MAIÚSCULAS\"],
  \"condutor\": [\"NOME DO POLICIAL CONDUTOR\"],
  \"outros\": [\"NOME COMPLETO\"],
  \"veiculos\": [
    {
      \"marca_modelo\": \"HONDA/CG 160...\",
      \"placa\": \"ABC-1234\",
      \"chassi\": \"...\",
      \"cor\": \"PRETA\",
      \"proprietario\": \"...\"
    }
  ],
  \"celulares\": [
    {
      \"marca_modelo\": \"APPLE / SAMSUNG...\",
      \"imei1\": \"...\",
      \"imei2\": \"...\",
      \"proprietario\": \"...\"
    }
  ],
  \"envolvidos_detalhes\": {
    \"NOME COMPLETO\": {
      \"nome\": \"NOME COMPLETO\",
      \"tipo\": \"AUTOR ou VITIMA ou TESTEMUNHA ou CONDUTOR ou ENVOLVIDO\",
      \"cpf\": \"000.000.000-00\",
      \"rg\": \"0000000/SDS/PE\",
      \"nascimento\": \"DD/MM/AAAA\",
      \"mae\": \"NOME DA MÃE\",
      \"pai\": \"NOME DO PAI\",
      \"naturalidade\": \"CIDADE-UF\",
      \"profissao\": \"PROFISSÃO\",
      \"endereco\": \"RUA/SÍTIO, Nº, BAIRRO, CIDADE-UF\",
      \"estado_civil\": \"SOLTEIRO(A), CASADO(A)...\",
      \"escolaridade\": \"...\",
      \"telefone\": \"(87) 99999-9999\",
      \"alcunha\": \"...\"
    }
  }
}

REGRAS DE OURO PARA IDENTIFICAÇÃO E QUALIFICAÇÃO:

0. NÚMERO DO BOE E BOE DA PMPE (BOE PMPE / BO PM):
- BOE DA PCPE: Vem logo no início (ex: '25E0257000128', '26E0257000994', etc.) e vai no campo 'boe'.
- BOE DA PMPE (COMPLEMENTAÇÃO): Frequentemente nos boletins da Polícia Civil consta a indicação expressa:
  'Complementa o BO Número: 26M0084002295' ou 'Complementa o BO Número: 25M0084000347' ou no histórico policial a menção ao 'BO PM Nº ...'.
  Capture SEMPRE esse número (ex: '26M0084002295') e coloque no campo 'boe_pm'.
  Se o documento em si for um BO diretamente emitido pela PMPE (ex: '22026041305443115'), coloque esse número em 'boe_pm' (e também em 'boe'). Se não houver BO PM mencionado, preencha ''.

1. IDENTIFICAÇÃO DE PAPÉIS (AUTOR vs VÍTIMA vs TESTEMUNHA vs CONDUTOR):
- BOE DA PCPE: Observe o cabeçalho 'Envolvidos:' (ex: 'FULANO (AUTOR \ AGENTE)', 'SICRANO (VITIMA)', 'BELTRANO (TESTEMUNHA)').
- BOE DA PMPE: Observe 'ENVOLVIDO Nº 1', 'ENVOLVIDO Nº 2'. O campo 'Tipo de Envolvimento:' traz 'AUTOR \ AGENTE' ou 'VITIMA'.
- CONDUTOR DA OCORRÊNCIA: É EXCLUSIVAMENTE o Policial Militar ou Civil que efetuou a condução/apresentação na delegacia (ex: 'Condutor da ocorrência: 3º SARGENTO EDSON NOGUEIRA DE OLIVEIRA').
- ATENÇÃO CRÍTICA: NUNCA coloque o Infrator/Autor/Imputado como 'condutor', mesmo que no histórico policial diga que ele estava 'conduzindo a motocicleta'. O Infrator vai SEMPRE para 'autores'.
- JAMAIS coloque o policial que apenas digitou/registrou o BOE no sistema como parte envolvida.

2. CAPTURA DE TELEFONE / WHATSAPP (MÁXIMA ATENÇÃO):
- No BOE da PCPE, o telefone quase sempre vem na linha imediatamente seguinte a 'Telefones Celulares:', precedido por traço, por exemplo:
  'Telefones Celulares:\\n- 87999617479' ou '- (87) 99623-1593'.
  MUITAS VEZES o telefone está grudado sem traço nem parênteses (ex: '87999617479'). Formate SEMPRE para '(87) 99999-9999'.
- No BOE da PMPE, verifique o campo 'Contato:' ou verifique no histórico se há menção a telefone ou acionamento.
- Se não constar telefone algum, preencha ''.

3. LIMPEZA DE ENDEREÇO (SEM LIXO DE INFOPOL):
- Remova palavras redundantes como 'MUNICIPIO DE', 'BRASIL', 'PERNAMBUCO' por extenso (troque por PE) e CEP.
- Exemplo do BOE: 'MUNICIPIO DE SAO JOSE DO EGITO, 1; SITIO SANTA RITA ZONA RURAL; 55000-000; CENTRO; SAO JOSE DO EGITO; PERNAMBUCO; BRASIL'
  Transforme em: 'SÍTIO SANTA RITA, ZONA RURAL, SÃO JOSÉ DO EGITO-PE'.
- Exemplo 2: 'RUA HENRIQUE VIRGINIO DA SILVA , 1, RUA HENRIQUE VIRGINIO DA SILVA, SAO CRISTOVAO, 56800-000 CENTRO, AFOGADOS DA INGAZEIRA, PERNAMBUCO, BRASIL'
  Transforme em: 'RUA HENRIQUE VIRGÍNIO DA SILVA, Nº 1, SÃO CRISTÓVÃO, AFOGADOS DA INGAZEIRA-PE'.

4. OBJETOS, VEÍCULOS E CELULARES:
- Se houver veículo, extraia marca/modelo, placa, chassi e cor no array 'veiculos'.
- Se houver celular apreendido, extraia marca, modelo e os IMEIs no array 'celulares'.
- Na string 'objetos_apreendidos', liste tudo separando por quebra de linha (\\n).";

        $userMessage = "Texto do BOE para extração: \n{$texto}";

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
                Log::info("Extração de BOE concluída com sucesso via {$label}!");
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
