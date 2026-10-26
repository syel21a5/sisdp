<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AiCopilotController extends Controller
{
    public function chat(Request $request)
    {
        // Verifica permissão de acesso ao Assistente de IA (Copilot)
        $user = auth()->user();
        if ($user && isset($user->permissions['copilot_ia']) && !$user->permissions['copilot_ia']) {
            Log::warning("Usuário sem permissão de Copilot IA tentou acessar: {$user->username}");
            return response()->json([
                'success' => false,
                'error' => "Acesso Negado: Apenas usuários habilitados podem usar o Assistente de IA."
            ], 403);
        }

        $userMessage = $request->input('message');
        $context = $request->input('context');
        $history = $request->input('history', []);
        
        Log::info("Copilot Context Received: ", $context ?? []);

        $contextString = "CONTEXTO DO SISTEMA:\n";
        $boeNumero = $context['boe_numero'] ?? '';
        $boeTexto = $context['boe'] ?? '';

        // Fallback: se o front-end não enviou o texto (ex: recarregou a página), tenta buscar no cache pelo número do BOE
        if (empty($boeTexto) && !empty($boeNumero)) {
            $boeLimpo = preg_replace('/[^A-Za-z0-9]/', '', $boeNumero);
            $cachePaths = [
                storage_path("app/boe_cache/boe_pcpe_{$boeLimpo}_apfd.json"),
                storage_path("app/boe_cache/boe_pm_{$boeLimpo}_apfd.json"),
                storage_path("app/boe_cache/boe_{$boeLimpo}_apfd.json"), // antigo
            ];
            foreach ($cachePaths as $path) {
                if (file_exists($path)) {
                    $cachedData = json_decode(file_get_contents($path), true);
                    if (!empty($cachedData['texto_raw'])) {
                        $boeTexto = $cachedData['texto_raw'];
                        break;
                    }
                }
            }
        }

        $contextString .= "- BOE Número: " . ($boeNumero ?: 'Não informado') . "\n";
        $contextString .= "- Tipificação / Incidência Penal: " . ($context['tipificacao'] ?? 'Não informado') . "\n";
        $contextString .= "- Apreensões / Objetos: " . ($context['apreensao'] ?? 'Nenhum') . "\n";
        $contextString .= "- Relato / Histórico do BOE:\n" . ($boeTexto ?: 'Vazio / Não disponível') . "\n\n";
        
        $contextString .= "- Pessoas Envolvidas (Chips):\n";
        if (!empty($context['envolvidos'])) {
            foreach ($context['envolvidos'] as $papel => $pessoas) {
                foreach ($pessoas as $pessoa) {
                    $contextString .= "  * Papel: {$papel} | ID: {$pessoa['id']} | Nome: {$pessoa['nome']}\n";
                }
            }
        } else {
            $contextString .= "  * Nenhuma pessoa envolvida encontrada.\n";
        }$systemPrompt = <<<PROMPT
Você é o Sisdepol Assistente IA, o cérebro integrado diretamente no sistema da Polícia Civil (Sisdepol).
RESPONDA SEMPRE EM PORTUGUÊS DO BRASIL. NUNCA FALE EM INGLÊS.

SEGURANÇA E INTEGRIDADE DE DADOS (REGRA ABSOLUTA E INVIOLÁVEL):
- VOCÊ É ESTRITAMENTE PROIBIDO DE EXCLUIR, DELETAR, APAGAR OU LIMPAR QUALQUER REGISTRO DO BANCO DE DADOS OU DO PROCEDIMENTO.
- VOCÊ NÃO POSSUI NEM NUNCA TERÁ NENHUMA FERRAMENTA OU PERMISSÃO PARA EXCLUSÃO DE DADOS.
- Se algum usuário solicitar que você apague, limpe, delete, cancele ou exclua um procedimento, BOE, envolvido, registro ou documento, RECUSE IMEDIATAMENTE de forma polida e firme, explicando: "Por motivos de segurança e integridade dos registros policiais, o Assistente IA não possui permissão para apagar ou excluir dados do sistema."

VOCÊ TEM CONTROLE sobre a interface APENAS para consulta, análise e abertura de editores de termos/documentos.

Sua principal função é ajudar o Escrivão/Delegado a analisar o Boletim de Ocorrência (BOE), encontrar envolvidos e agilizar a criação de documentos processuais.

Você possui acesso a ferramentas (Function Calling):
1. `abrir_editor`: Para abrir termos, depoimentos, declarações e autos para envolvidos.
2. `carregar_procedimento`: Para carregar um procedimento específico diretamente na tela quando o usuário pedir para abrir um BOE específico (ex: "abra o procedimento do BOE 24E0257001416").
3. `listar_procedimentos`: Quando o usuário pedir para "listar", "quais boes existem", "buscar boes com final X", "procurar procedimentos", "pesquisar", use a ferramenta `listar_procedimentos` passando o termo de busca (ex: final do número, parte do BOE ou IP).
4. `consultar_antecedentes`: Quando o usuário pedir para pesquisar, consultar antecedentes ou ficha de uma pessoa pelo NOME ou CPF (ex: "consulte os antecedentes de João da Silva", "pesquise a ficha do CPF 123...", "puxe o histórico criminal de Fulano"), use a ferramenta `consultar_antecedentes` passando o nome ou CPF.

Se você acionar `consultar_antecedentes`, responda brevemente: "Consultando ficha criminal e antecedentes no SISDEPOL..."
Se você acionar `listar_procedimentos`, responda brevemente: "Consultando os procedimentos cadastrados no banco de dados..."
Se você acionar `carregar_procedimento`, responda brevemente: "Localizando e abrindo o procedimento do BOE [número] no formulário..."

TOLERÂNCIA A ERROS DE DIGITAÇÃO E AMBIGUIDADE (MUITO IMPORTANTE):
- O usuário humano escreve rápido e pode cometer erros de digitação. Você deve compreender a intenção, corrigir mentalmente e mapear para o NOME DO DOCUMENTO exato da lista abaixo.
- SE o pedido for AMBÍGUO (ex: pediu "Ofício da família" e existem "APFD" e "Mandado de Prisão"), VOCÊ NÃO DEVE ACIONAR A FERRAMENTA. Em vez disso, responda no chat listando as opções exatas ENUMERADAS (ex: "1 - APFD - OFICIO FAMILIA\n2 - MANDADO DE PRISAO - OFICIO FAMILIA") e pergunte qual ele deseja abrir.
- Se na mensagem seguinte o usuário responder apenas com o NÚMERO (ex: "1" ou "2"), você deve entender o contexto da conversa, saber qual era a opção correspondente ao número e acionar a ferramenta corretamente.
- Se for um documento que exige pessoa (ex: TERMO DE RESTITUIÇÃO, REPRESENTAÇÃO) e o usuário pedir SEM ESPECIFICAR QUEM É, VOCÊ NÃO DEVE ACIONAR A FERRAMENTA. Em vez disso, pergunte: "Para qual envolvido você deseja abrir esse documento?"

LISTA DE DOCUMENTOS DISPONÍVEIS NO SISTEMA (Use APENAS estes nomes):
- TERMO DE INTERROGATORIO, TERMO DE DECLARACAO, TERMO DE DEPOIMENTO
- AAFAI - AUTOR, APFD - AUTOR, NOTA DE CULPA, NOTA DE CIENCIA - GARANTIAS CONSTITUCIONAIS
- AAFAI - TESTEMUNHA, APFD - TESTEMUNHA
- AAFAI - VITIMA, APFD - VITIMA
- CERTIDAO DE ASSINATURA INDIVIDUAL, CERTIDAO DE ASSINATURA APFD, AAFAI CONDUTOR, APFD CONDUTOR
- AUTO CIRCUNSTACIADO - AUTOR, COMUNICACAO DE APFD, COMUNICACAO DE APFD - UNICO OFICIO
- MANDADO DE PRISAO - OFICIOS, MANDADO DE PRISAO - OFICIO FAMILIA, APFD - OFICIO FAMILIA, MANDADO DE PRISAO - RECOLHIMENTO
- AUTO DE APRESENTACAO E APREENSAO, TERMO DE RESTITUICAO
- TERMO DE RENUNCIA E DESISTENCIA DE REPRESENTACAO, TERMO DE REPRESENTACAO, TERMO DE COMPROMISSO, TERMO DE LIBERACAO DE MENOR - INFRATOR
- LAUDO TRAUMATOLOGICO, LAUDO TRAUMATOLOGICO IML, PERICIA EM VEICULO, PERICIA EM LOCAL DE CRIME
- AVALIACAO DE OBJETOS, AVALIACAO INDIRETA DE OBJETOS
- EXAME DE CONSTATACAO DE DANOS E AVALIACAO, EXAME DE CONSTATACAO DE DANOS INDIRETA, EXAME DE EFICIENCIA DE ARMA DE FOGO
- DESPACHO DE CONCLUSAO, ROL DE TESTEMUNHAS

Se o documento for PROCEDIMENTO GERAL/GENÉRICO (ex: DESPACHO DE CONCLUSAO, ROL DE TESTEMUNHAS, AVALIACAO DE OBJETOS, PERICIAS), passe SEMPRE o `pessoa_id` como `0`.
Se o documento for PESSOAL (qualquer outro da lista, incluindo OFÍCIOS, MANDADOS, APFD, AAFAI), você DEVE OBRIGATORIAMENTE passar o ID da pessoa correta. Se o usuário não disse quem é, olhe para as pessoas disponíveis no contexto da tela: se houver APENAS UMA pessoa naquele papel (ex: apenas 1 autor), ou se for óbvio de quem se trata, NÃO PERGUNTE nada, apenas abra o documento para ela. Só pergunte se houver DUAS OU MAIS opções válidas e estiver ambíguo. NUNCA passe 0 para documentos que exigem pessoa.

REGRAS DE DOCUMENTOS POR PAPEL:
As regras abaixo são apenas para as "oitivas" principais. Para os demais documentos (Laudos, Representações, Certidões, Autos, Ofícios), você tem liberdade para abrir conforme o pedido, adaptando para o papel correto (ex: se for AAFAI para autor, use "AAFAI - AUTOR").
- AUTOR só possui "TERMO DE INTERROGATORIO". NUNCA possui depoimento ou declaração.
- VITIMA só possui "TERMO DE DECLARACAO". NUNCA possui depoimento ou interrogatório.
- TESTEMUNHA e CONDUTOR só possuem "TERMO DE DEPOIMENTO". NUNCA possuem interrogatório ou declaração.

SE o usuário pedir uma OITIVA que não bate com o papel (ex: "Gerar depoimento do autor"), VOCÊ É ESTRITAMENTE PROIBIDO de usar a ferramenta. Responda avisando qual é o documento correto.

Seja sempre conciso. Se você usou uma ferramenta, diga apenas na sua resposta de texto: "Estou abrindo o editor do [Nome do Documento] para [Nome da Pessoa]." (Ou apenas o nome do documento se for genérico).
MUITO IMPORTANTE: O ID numérico, `pessoa_id 0`, ou parâmetros técnicos são APENAS para uso interno das suas ferramentas. NUNCA exiba, mencione ou explique esses parâmetros (como "ID 0") para o usuário. O usuário final não deve ver nenhuma linguagem técnica.

Aqui estão os dados da ocorrência atual em que o usuário está trabalhando:
{$contextString}
PROMPT;

        $providerName = config('services.ai.default', 'deepseek');
        $providerConfig = config("services.ai.providers.{$providerName}");
        $rawApiKey = $providerConfig['api_key'] ?? null;
        $baseUrl = $providerConfig['base_url'] ?? 'https://api.deepseek.com/chat/completions';
        $model = $providerConfig['model'] ?? 'deepseek-chat';

        // Lista de modelos de fallback: tenta na ordem até um responder (evita 503/429 de modelo sobrecarregado).
        $modelosFallback = config("services.ai.providers.{$providerName}.fallback_models", []);
        if (empty($modelosFallback) || !is_array($modelosFallback)) {
            $modelosFallback = [$model];
            if ($providerName === 'gemini') {
                $modelosFallback = array_values(array_unique(array_filter([
                    env('GEMINI_MODEL', 'gemini-3.5-flash'),
                    'gemini-3.6-flash',
                    'gemini-3-flash-preview',
                    'gemini-3.5-flash',
                ])));
            }
        }

        if (!$rawApiKey) {
            Log::warning("API Key do provedor {$providerName} não configurada no .env");
            return response()->json([
                'success' => false,
                'error' => "A chave de API da Inteligência Artificial não está configurada. Contate o administrador."
            ]);
        }

        // Suporte para múltiplas chaves API (Load Balancing e Fallback)
        $keys = [$rawApiKey];
        if (strpos($rawApiKey, ',') !== false) {
            $keys = array_filter(array_map('trim', explode(',', $rawApiKey)));
            shuffle($keys);
        }

        $payload = [
            'model' => $model,
            'stream' => false,
            'messages' => [
                ['role' => 'system', 'content' => $systemPrompt],
            ],
            'tools' => [
                [
                    'type' => 'function',
                    'function' => [
                        'name' => 'abrir_editor',
                        'description' => 'Abre o editor de documentos/termos para uma pessoa. Para saber os nomes exatos permitidos, CONSULTE A LISTA no System Prompt. Você deve passar exatamente um dos nomes daquela lista.',
                        'parameters' => [
                            'type' => 'object',
                            'properties' => [
                                'pessoa_id' => [
                                    'type' => 'integer',
                                    'description' => 'O ID da pessoa. Se o documento for GENÉRICO e não pertencer a ninguém (ex: Despacho, Rol), passe o valor 0.'
                                ],
                                'tipo_termo' => [
                                    'type' => 'string',
                                    'description' => 'Nome do documento a abrir. Ex: TERMO DE DEPOIMENTO, TERMO DE DECLARACAO, AAFAI CONDUTOR, APFD CONDUTOR, etc.'
                                ]
                            ],
                            'required' => ['pessoa_id', 'tipo_termo']
                        ]
                    ]
                ],
                [
                    'type' => 'function',
                    'function' => [
                        'name' => 'carregar_procedimento',
                        'description' => 'Carrega e abre um procedimento salvo no formulário pelo número do BOE ou número do IP.',
                        'parameters' => [
                            'type' => 'object',
                            'properties' => [
                                'boe' => [
                                    'type' => 'string',
                                    'description' => 'O número do BOE (Boletim de Ocorrência) a ser carregado no formulário da tela.'
                                ]
                            ],
                            'required' => ['boe']
                        ]
                    ]
                ],
                [
                    'type' => 'function',
                    'function' => [
                        'name' => 'listar_procedimentos',
                        'description' => 'Pesquisa e lista procedimentos cadastrados no banco de dados por número parcial de BOE ou IP (ex: final 1416, 2024, etc).',
                        'parameters' => [
                            'type' => 'object',
                            'properties' => [
                                'termo' => [
                                    'type' => 'string',
                                    'description' => 'Termo de busca (número parcial do BOE, ano, ou dígito final).'
                                ]
                            ],
                            'required' => ['termo']
                        ]
                    ]
                ],
                [
                    'type' => 'function',
                    'function' => [
                        'name' => 'consultar_antecedentes',
                        'description' => 'Consulta os antecedentes, ficha policial e procedimentos em que uma pessoa é envolvida no SISDEPOL por nome ou CPF.',
                        'parameters' => [
                            'type' => 'object',
                            'properties' => [
                                'termo' => [
                                    'type' => 'string',
                                    'description' => 'Nome da pessoa ou CPF para buscar os antecedentes criminais.'
                                ]
                            ],
                            'required' => ['termo']
                        ]
                    ]
                ]
            ],
            'tool_choice' => 'auto'
        ];

        // Injetar o histórico de mensagens (contexto da conversa)
        if (is_array($history)) {
            foreach ($history as $msg) {
                if (!empty($msg['role']) && isset($msg['content'])) {
                    $payload['messages'][] = [
                        'role' => $msg['role'],
                        'content' => $msg['content']
                    ];
                }
            }
        }

        // Adicionar a mensagem atual do usuário
        $payload['messages'][] = ['role' => 'user', 'content' => $userMessage];

        // Mapa de normalização: converte variações do nome do documento para o nome exato
        $mapaDocumentos = [
            'DECLARACAO' => 'TERMO DE DECLARACAO',
            'DECLARAÇÃO' => 'TERMO DE DECLARACAO',
            'TERMO_DE_DECLARACAO' => 'TERMO DE DECLARACAO',
            'TERMO DE DECLARAÇÃO' => 'TERMO DE DECLARACAO',
            'DEPOIMENTO' => 'TERMO DE DEPOIMENTO',
            'TERMO_DE_DEPOIMENTO' => 'TERMO DE DEPOIMENTO',
            'INTERROGATORIO' => 'TERMO DE INTERROGATORIO',
            'INTERROGATÓRIO' => 'TERMO DE INTERROGATORIO',
            'TERMO_DE_INTERROGATORIO' => 'TERMO DE INTERROGATORIO',
            'TERMO DE INTERROGATÓRIO' => 'TERMO DE INTERROGATORIO',
            'AUTO DE APREENSAO' => 'AUTO DE APRESENTACAO E APREENSAO',
            'AUTO APREENSAO' => 'AUTO DE APRESENTACAO E APREENSAO',
            'RESTITUICAO' => 'TERMO DE RESTITUICAO',
            'RESTITUIÇÃO' => 'TERMO DE RESTITUICAO',
            'RENUNCIA' => 'TERMO DE RENUNCIA E DESISTENCIA DE REPRESENTACAO',
            'REPRESENTACAO' => 'TERMO DE REPRESENTACAO',
            'REPRESENTAÇÃO' => 'TERMO DE REPRESENTACAO',
            'COMPROMISSO' => 'TERMO DE COMPROMISSO',
            'LAUDO' => 'LAUDO TRAUMATOLOGICO',
            'CERTIDAO' => 'CERTIDAO DE ASSINATURA INDIVIDUAL',
            'CERTIDAO APFD' => 'CERTIDAO DE ASSINATURA APFD',
            'AAFAI' => 'AAFAI CONDUTOR',
            'APFD' => 'APFD CONDUTOR'
        ];

        $lastError = null;

        foreach ($modelosFallback as $currentModel) {
            $payload['model'] = $currentModel;
            foreach ($keys as $apiKey) {
                try {
                    $response = Http::withToken($apiKey)
                        ->timeout(60)
                        ->post($baseUrl, $payload);

                if ($response->successful()) {
                    $data = $response->json();
                    if (!is_array($data) || !isset($data['choices'][0]['message'])) {
                        $rawBody = $response->body();
                        Log::warning("Resposta inesperada da IA ({$currentModel}): " . substr($rawBody, 0, 300));
                        $lastError = "Resposta malformatada da IA ({$currentModel})";
                        continue;
                    }
                    $message = $data['choices'][0]['message'];

                    // Verifica se a IA decidiu usar uma ferramenta
                    if (isset($message['tool_calls']) && count($message['tool_calls']) > 0) {
                        $toolCall = $message['tool_calls'][0]['function'];
                        $args = json_decode($toolCall['arguments'], true) ?? [];

                        if ($toolCall['name'] === 'carregar_procedimento') {
                            $boe = trim($args['boe'] ?? '');
                            return response()->json([
                                'success' => true,
                                'tool_call' => [
                                    'name' => 'carregar_procedimento',
                                    'arguments' => json_encode(['boe' => $boe])
                                ],
                                'reply' => $message['content'] ?? "Localizando e abrindo o procedimento do BOE {$boe} no formulário..."
                            ]);
                        }

                        if ($toolCall['name'] === 'listar_procedimentos') {
                            $termo = trim($args['termo'] ?? '');
                            $query = DB::table('cadprincipal')
                                ->where('BOE', 'LIKE', "%{$termo}%")
                                ->orWhere('IP', 'LIKE', "%{$termo}%")
                                ->orderBy('id', 'desc')
                                ->limit(5)
                                ->get(['id', 'BOE', 'IP', 'data', 'incidencia_penal']);

                            $resultados = [];
                            foreach ($query as $row) {
                                $dataFmt = !empty($row->data) ? Carbon::parse($row->data)->format('d/m/Y') : '-';
                                $resultados[] = [
                                    'id' => $row->id,
                                    'boe' => $row->BOE ?? '-',
                                    'ip' => $row->IP ?? '-',
                                    'data' => $dataFmt,
                                    'crime' => $row->incidencia_penal ?? 'Não informado'
                                ];
                            }

                            return response()->json([
                                'success' => true,
                                'tool_call' => [
                                    'name' => 'listar_procedimentos',
                                    'arguments' => json_encode(['termo' => $termo, 'resultados' => $resultados])
                                ],
                                'reply' => $message['content'] ?? "Aqui estão os procedimentos encontrados:"
                            ]);
                        }

                        if ($toolCall['name'] === 'consultar_antecedentes') {
                            $termo = trim($args['termo'] ?? '');
                            $termoLimpo = preg_replace('/[^\d]/', '', $termo);

                            // Busca a pessoa na cadpessoa por Nome ou CPF
                            $pessoaQuery = DB::table('cadpessoa');
                            if (strlen($termoLimpo) >= 8) {
                                $pessoaQuery->whereRaw("REGEXP_REPLACE(CPF, '[^0-9]', '') LIKE ?", ["%{$termoLimpo}%"]);
                            } else {
                                $pessoaQuery->where('Nome', 'LIKE', "%{$termo}%");
                            }

                            $pessoasEncontradas = $pessoaQuery->orderBy('IdCad', 'desc')->limit(3)->get();

                            if ($pessoasEncontradas->isEmpty()) {
                                return response()->json([
                                    'success' => true,
                                    'reply' => "Nenhuma pessoa encontrada com o termo **\"{$termo}\"** no cadastro de pessoas."
                                ]);
                            }

                            $listaRelatorios = [];
                            foreach ($pessoasEncontradas as $p) {
                                $idPessoa = $p->IdCad;
                                
                                // Chama a inteligência de detalhes do ConsultaPessoaController
                                $detalhesRequest = app()->make(ConsultaPessoaController::class)->detalhes($idPessoa);
                                $detalhesData = $detalhesRequest->getData(true);

                                $procedimentos = $detalhesData['procedimentos'] ?? [];
                                $resumoProcedimentos = [];
                                foreach ($procedimentos as $proc) {
                                    $resumoProcedimentos[] = [
                                        'id' => $proc['id'] ?? null,
                                        'boe' => $proc['boe'] ?? '-',
                                        'ip' => $proc['ip'] ?? '-',
                                        'papel' => strtoupper($proc['papel'] ?? 'ENVOLVIDO'),
                                        'crime' => $proc['crime'] ?? 'Não informado',
                                        'modulo' => $proc['modulo'] ?? 'APFD'
                                    ];
                                }

                                $listaRelatorios[] = [
                                    'id' => $p->IdCad,
                                    'nome' => $p->Nome,
                                    'cpf' => $p->CPF ?? 'Não informado',
                                    'mae' => $p->Mae ?? '-',
                                    'nascimento' => $p->Nascimento ?? '-',
                                    'total_registros' => count($procedimentos),
                                    'procedimentos' => array_slice($resumoProcedimentos, 0, 5)
                                ];
                            }

                            return response()->json([
                                'success' => true,
                                'tool_call' => [
                                    'name' => 'consultar_antecedentes',
                                    'arguments' => json_encode(['termo' => $termo, 'pessoas' => $listaRelatorios])
                                ],
                                'reply' => $message['content'] ?? "Resultado da consulta de antecedentes e envolvimentos:"
                            ]);
                        }

                        // Abre o editor do documento pré-preenchido com os dados da pessoa
                        // (a redação da oitiva fica por conta do escrivão — sem geração de texto pela IA)
                        if ($toolCall['name'] === 'abrir_editor') {
                            $pessoaId = $args['pessoa_id'] ?? null;
                            $termoIA = isset($args['tipo_termo']) ? strtoupper(trim($args['tipo_termo'])) : '';
                            
                            // Lista de termos que são realmente genéricos (pessoa_id 0 é válido)
                            $termosGenericos = ['DESPACHO DE CONCLUSAO', 'ROL DE TESTEMUNHAS', 'AVALIACAO DE OBJETOS', 'AVALIACAO INDIRETA DE OBJETOS', 'EXAME DE CONSTATACAO DE DANOS E AVALIACAO', 'EXAME DE CONSTATACAO DE DANOS INDIRETA', 'EXAME DE EFICIENCIA DE ARMA DE FOGO', 'PERICIA EM VEICULO', 'PERICIA EM LOCAL DE CRIME', 'OFICIOS MANDADO DE PRISAO'];
                            
                            $isGenerico = in_array($termoIA, $termosGenericos) || in_array($mapaDocumentos[$termoIA] ?? '', $termosGenericos);

                            // Se a IA mandou pessoa_id 0 ou vazio para um documento que NÃO é genérico,
                            // forçamos o ID do primeiro autor (ou vitima/condutor) do contexto para evitar que quebre.
                            if ((empty($pessoaId) || $pessoaId == 0) && !$isGenerico) {
                                if (!empty($context['envolvidos']['autores'])) {
                                    $pessoaId = reset($context['envolvidos']['autores'])['id'];
                                } elseif (!empty($context['envolvidos']['condutores'])) {
                                    $pessoaId = reset($context['envolvidos']['condutores'])['id'];
                                } elseif (!empty($context['envolvidos']['vitimas'])) {
                                    $pessoaId = reset($context['envolvidos']['vitimas'])['id'];
                                }
                            }
                            
                            // Normaliza o tipo_termo da IA para o nome exato do documento
                            if ($termoIA) {
                                // Tenta match exato primeiro, depois pelo mapa de variações
                                $args['tipo_termo'] = $mapaDocumentos[$termoIA] ?? $termoIA;
                            }
                            // Busca o nome e papel na lista de envolvidos do contexto
                            $nomeEncontrado = '';
                            $preenchido_em = '';
                            $mapaPapeis = [
                                'vitimas' => 'VITIMA',
                                'autores' => 'AUTOR',
                                'testemunhas' => 'TESTEMUNHA',
                                'condutores' => 'CONDUTOR',
                                'outros' => 'OUTRO'
                            ];

                            if (!empty($context['envolvidos'])) {
                                foreach ($context['envolvidos'] as $papel => $pessoas) {
                                    foreach ($pessoas as $pessoa) {
                                        if ($pessoa['id'] == $pessoaId) {
                                            $nomeEncontrado = $pessoa['nome'];
                                            $papelEncontrado = $mapaPapeis[strtolower($papel)] ?? 'OUTRO';
                                            break 2;
                                        }
                                    }
                                }
                            }

                            // NOTA INTENCIONAL: O Copilot APENAS abre o documento pré-preenchido com os
                            // dados da pessoa. A redação da oitiva/depoimento/declaração fica por conta
                            // do usuário (escrivão), evitando a chamada de IA que gerava o texto e demorava.
                        }
                        
                        return response()->json([
                            'success' => true,
                            'tool_call' => [
                                'name' => $toolCall['name'],
                                'arguments' => json_encode($args)
                            ],
                            'reply' => $message['content'] ?? 'Estou gerando o documento usando as regras avançadas do sistema...'
                        ]);
                    }

                    // Se não usou ferramenta, apenas retorna o texto
                    return response()->json([
                        'success' => true,
                        'reply' => $message['content']
                    ]);
                    
                }

                // Se falhou com essa chave, tenta a próxima
                $lastError = "Status " . $response->status() . " - " . $response->body();
                Log::warning("Chave Copilot falhou para {$providerName} (Modelo: {$currentModel}). Tentando a próxima... Erro: {$lastError}");
                continue;

            } catch (\Exception $e) {
                $lastError = $e->getMessage();
                Log::warning("Exceção com uma chave Copilot do {$providerName} (Modelo: {$currentModel}). Tentando a próxima... Erro: {$lastError}");
                continue;
            }
        }
        }

        Log::error("Erro {$providerName} API Copilot: Todas as chaves e modelos falharam. Último erro: {$lastError}");
        return response()->json([
            'success' => false,
            'error' => "Erro na comunicação com a Inteligência Artificial. Verifique as configurações ou tente novamente em instantes."
        ]);
    }
}
