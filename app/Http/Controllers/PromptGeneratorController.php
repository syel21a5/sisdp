<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Services\AiService;
use Illuminate\Support\Facades\Log;

class PromptGeneratorController extends Controller
{
    protected $aiService;

    public function __construct(AiService $aiService)
    {
        $this->aiService = $aiService;
    }
    /**
     * Gera um prompt montado com base no papel do envolvido,
     * dados do procedimento e texto bruto do BOE.
     */
    public function gerarPrompt(Request $request)
    {
        $request->validate([
            'boe' => 'required|string',
            'pessoa_id' => 'nullable|integer',
            'nome' => 'required|string',
            'papel' => 'required|string|in:CONDUTOR,VITIMA,AUTOR,TESTEMUNHA,OUTRO,PROCEDIMENTO',
            'tipo_prompt' => 'nullable|string',
            'incluir_boe' => 'nullable|boolean',
            'oitivas_ids' => 'nullable',
            'texto_boe_raw' => 'nullable|string',
            'texto_boe_raw_boe' => 'nullable|string',
        ]);
        // Verifica permissão (se existir a regra)
        $user = auth()->user();
        if ($user && isset($user->permissions['gerar_prompts']) && !$user->permissions['gerar_prompts']) {
            return response()->json([
                'success' => false,
                'message' => 'Você não tem permissão para usar o Gerador de Prompts (IA).'
            ], 403);
        }

        try {
            $boe = $request->boe;
            $nome = $request->nome;
            $papel = $request->papel;
            $tipoPrompt = $request->tipo_prompt;

            // 1. Buscar dados do procedimento
            $cadprincipal = DB::table('cadprincipal')
                ->where('BOE', $boe)
                ->orWhere('boe_pm', $boe)
                ->orderByDesc('id')
                ->first();

            // 2. Buscar dados da pessoa (se tiver pessoa_id)
            $pessoa = null;
            if ($request->pessoa_id) {
                $pessoa = DB::table('cadpessoa')->where('IdCad', $request->pessoa_id)->first();
            }
            if (!$pessoa) {
                $pessoa = DB::table('cadpessoa')->where('Nome', $nome)->first();
            }

            // 3. Montar Fontes de Informação Cruzadas (BOE + Oitivas Realizadas)
            $incluirBoe = $request->input('incluir_boe', true);
            $oitivasIdsSelecionadas = $this->resolverFiltroOitivas($request);
            // Sempre array: inclui SOMENTE as oitivas marcadas (vazio/ausente = nenhuma).
            $filtroOitivasAtivo = is_array($oitivasIdsSelecionadas);

            $fontesTexto = [];

            $historicoReconstruido = false;

            if ($incluirBoe) {
                $textoRaw = $this->buscarTextoBoeCache($boe);

                // Fallback 1: texto importado na tela nesta sessao (PDF colado/enviado agora).
                if (!$textoRaw) {
                    $textoRaw = trim((string) $request->input('texto_boe_raw', ''));
                    // Guard anti-vazamento: só aceita o texto importado na tela se ele pertencer
                    // ao MESMO BOE do prompt. Sem isso, o gerador usava o histórico de OUTRO
                    // procedimento (a variável de tela não era limpa ao trocar de registro).
                    $rawBoe = trim((string) $request->input('texto_boe_raw_boe', ''));
                    if ($textoRaw !== '' && $rawBoe !== '' && $rawBoe !== $boe) {
                        $textoRaw = '';
                    }
                }

                // Fallback 2: reconstruir dos dados estruturados. Cerca de 55% dos caches
                // em storage/app/boe_cache nao tem texto_raw (gravados por caminhos que so
                // persistem os campos extraidos). Sem isso o BOE marcado na tela vira
                // "nenhuma fonte selecionada", porque o toggle aponta para um texto inexistente.
                if (!$textoRaw) {
                    $textoRaw = $this->reconstruirHistoricoBoe($boe, $cadprincipal);
                    $historicoReconstruido = !empty($textoRaw);
                }

                if ($textoRaw) {
                    $rotulo = $historicoReconstruido
                        ? "--- HISTÓRICO DO BOE ({$boe}) RECONSTRUÍDO A PARTIR DOS DADOS EXTRAÍDOS (o texto integral não está armazenado no sistema; use como referência factual e NÃO mencione este aviso na peça) ---"
                        : "--- HISTÓRICO ORIGINAL DO BOE ({$boe}) ---";
                    $fontesTexto[] = $rotulo . "\n" . $this->limparTextoOitiva($textoRaw);
                }
            }

            // Buscar Oitivas Realizadas (tanto no Banco apfd_pessoas_detalhes quanto na pasta storage/oitivas/)
            $oitivasSalvasDisponiveis = [];
            $chavesProcessadas = [];

            // 1. Busca via Banco de Dados (Cadprincipal -> apfd_pessoas_detalhes)
            if ($cadprincipal && $cadprincipal->id) {
                $oitivasDb = DB::table('apfd_pessoas_detalhes')
                    ->where('cadprincipal_id', $cadprincipal->id)
                    ->whereNotNull('interrogatorio')
                    ->where('interrogatorio', '!=', '')
                    ->get();

                foreach ($oitivasDb as $oDb) {
                    $pId = $oDb->pessoa_id;
                    $pPapel = $oDb->papel;
                    $chaveOitiva = "{$pId}_{$pPapel}";
                    $chavesProcessadas[$chaveOitiva] = true;

                    $nomePessoaOitada = 'Envolvido';
                    if ($pId) {
                        $pDb = DB::table('cadpessoa')->where('IdCad', $pId)->first();
                        if ($pDb) $nomePessoaOitada = $pDb->Nome;
                    }

                    $oitivasSalvasDisponiveis[] = [
                        'chave' => $chaveOitiva,
                        'pessoa_id' => $pId,
                        'nome' => $nomePessoaOitada,
                        'papel' => $pPapel,
                    ];

                    if (!$filtroOitivasAtivo || in_array($chaveOitiva, $oitivasIdsSelecionadas)) {
                        $textoLimpoOitiva = $this->limparTextoOitiva($oDb->interrogatorio);
                        if (trim($textoLimpoOitiva)) {
                            $fontesTexto[] = "--- OITIVA REALIZADA DE {$nomePessoaOitada} ({$pPapel}) ---\n" . trim($textoLimpoOitiva);
                        }
                    }
                }
            }

            // 2. Busca via arquivos em storage/oitivas/{boe}/ (fallback/suplementar)
            $boeSafe = preg_replace('/[^a-zA-Z0-9_\-]/', '_', $boe);
            $dirOitivas = storage_path('oitivas/' . $boeSafe);

            if (is_dir($dirOitivas)) {
                $files = glob($dirOitivas . '/*.json');
                foreach ($files as $file) {
                    $jsonContent = json_decode(file_get_contents($file), true);
                    // O arquivo grava a chave 'conteudo' (salvarOitivaArquivo); 'interrogatorio'
                    // e o nome da coluna no banco. Ler so uma das duas devolve vazio sem erro.
                    $textoArquivo = $jsonContent['conteudo'] ?? $jsonContent['interrogatorio'] ?? '';
                    if ($jsonContent && trim((string) $textoArquivo) !== '') {
                        $filename = basename($file, '.json'); // ex: 1234_AUTOR
                        $parts = explode('_', $filename);
                        $pId = $parts[0] ?? 0;
                        $pPapel = $parts[1] ?? 'ENVOLVIDO';
                        $chaveOitiva = "{$pId}_{$pPapel}";

                        if (!isset($chavesProcessadas[$chaveOitiva])) {
                            $chavesProcessadas[$chaveOitiva] = true;

                            $nomePessoaOitada = 'Envolvido';
                            if ($pId) {
                                $pDb = DB::table('cadpessoa')->where('IdCad', $pId)->first();
                                if ($pDb) $nomePessoaOitada = $pDb->Nome;
                            }

                            $oitivasSalvasDisponiveis[] = [
                                'chave' => $chaveOitiva,
                                'pessoa_id' => $pId,
                                'nome' => $nomePessoaOitada,
                                'papel' => $pPapel,
                            ];

                            if (!$filtroOitivasAtivo || in_array($chaveOitiva, $oitivasIdsSelecionadas)) {
                                $textoLimpoOitiva = $this->limparTextoOitiva($textoArquivo);
                                if (trim($textoLimpoOitiva)) {
                                    $fontesTexto[] = "--- OITIVA REALIZADA DE {$nomePessoaOitada} ({$pPapel}) ---\n" . trim($textoLimpoOitiva);
                                }
                            }
                        }
                    }
                }
            }

            // 3. Oitivas enviadas pelo Frontend (Locais no Formulário)
            $oitivasLocais = json_decode($request->input('oitivas_locais', '[]'), true);
            if (is_array($oitivasLocais)) {
                foreach ($oitivasLocais as $oL) {
                    $chaveOitiva = $oL['chave'] ?? '';
                    if ($chaveOitiva && !isset($chavesProcessadas[$chaveOitiva])) {
                        $chavesProcessadas[$chaveOitiva] = true;
                        $nomePessoaOitada = $oL['nome'] ?? 'Envolvido';
                        $pPapel = $oL['papel'] ?? 'ENVOLVIDO';
                        $pId = $oL['pessoa_id'] ?? 0;

                        $oitivasSalvasDisponiveis[] = [
                            'chave' => $chaveOitiva,
                            'pessoa_id' => $pId,
                            'nome' => $nomePessoaOitada,
                            'papel' => $pPapel,
                        ];

                        if (!$filtroOitivasAtivo || in_array($chaveOitiva, $oitivasIdsSelecionadas)) {
                            $textoLimpoOitiva = $this->limparTextoOitiva($oL['texto'] ?? '');
                            if (trim($textoLimpoOitiva)) {
                                $fontesTexto[] = "--- OITIVA REALIZADA DE {$nomePessoaOitada} ({$pPapel}) ---\n" . trim($textoLimpoOitiva);
                            }
                        }
                    }
                }
            }

            $textoHistoricoCruzado = implode("\n\n", $fontesTexto);

            // 4. Buscar lista de envolvidos (chips vinculados ao procedimento)
            //    Fonte OPCIONAL: so entra no prompt se o policial marcar "Incluir lista de envolvidos".
            //    Padrao = incluir (comportamento anterior preservado).
            $listaEnvolvidos = $this->montarListaEnvolvidos($boe);
            $incluirEnvolvidos = filter_var($request->input('incluir_envolvidos', true), FILTER_VALIDATE_BOOLEAN);
            $blocoEnvolvidos = $incluirEnvolvidos && trim($listaEnvolvidos) !== ''
                ? "Envolvidos na Ocorrência:\n" . $listaEnvolvidos
                : '';

            // 5. Detectar se é crime de trânsito
            $isTransito = $this->detectarTransito($cadprincipal);

            // 6. Detectar se a testemunha é PM
            $isPM = $this->detectarPM($nome, $cadprincipal);

            // 7. Selecionar template automaticamente (se não veio tipo_prompt)
            if (!$tipoPrompt) {
                $tipoPrompt = $this->selecionarTemplate($papel, $isTransito, $isPM);
            }

            // 8. Carregar template
            $templates = config('prompts_templates');
            if (!isset($templates[$tipoPrompt])) {
                return response()->json([
                    'success' => false,
                    'message' => "Template '$tipoPrompt' não encontrado."
                ], 404);
            }

            $template = $templates[$tipoPrompt];

            // 9. Montar variáveis de substituição
            $variaveis = [
                '{{NOME}}' => $nome,
                '{{CPF}}' => $pessoa->CPF ?? '',
                '{{RG}}' => $pessoa->RG ?? '',
                '{{MAE}}' => $pessoa->Mae ?? '',
                '{{PAI}}' => $pessoa->Pai ?? '',
                '{{NASCIMENTO}}' => $pessoa->Nascimento ?? '',
                '{{NATURALIDADE}}' => $pessoa->Naturalidade ?? '',
                '{{PROFISSAO}}' => $pessoa->Profissao ?? '',
                '{{ENDERECO}}' => $pessoa->Endereco ?? '',
                '{{DATA_FATO}}' => $cadprincipal->data_fato ?? '',
                '{{HORA_FATO}}' => $cadprincipal->hora_fato ?? '',
                '{{LOCAL_FATO}}' => $cadprincipal->end_fato ?? '',
                '{{INCIDENCIA_PENAL}}' => $cadprincipal->incidencia_penal ?? '',
                '{{BOE_NUMERO}}' => $boe,
                '{{DELEGACIA}}' => $cadprincipal->delegacia ?? '',
                '{{DELEGADO}}' => $cadprincipal->delegado ?? '',
                '{{ESCRIVAO}}' => $cadprincipal->escrivao ?? '',
                '{{POLICIAL_1}}' => $cadprincipal->policial_1 ?? '',
                '{{POLICIAL_2}}' => $cadprincipal->policial_2 ?? '',
                '{{BLOCO_ENVOLVIDOS}}' => $blocoEnvolvidos,
                '{{LISTA_ENVOLVIDOS}}' => $listaEnvolvidos,
                '{{PAPEL}}' => $papel,
                '{{HISTORICO_BOE}}' => $textoHistoricoCruzado ?: '[NENHUMA FONTE DE DADOS DISPONÍVEL OU SELECIONADA]',
            ];

            // 10. Substituir variáveis no template
            $promptFinal = str_replace(
                array_keys($variaveis),
                array_values($variaveis),
                $template['template']
            );

            // 11. Filtrar e ordenar os templates relevantes para este papel específico
            $templatesList = [];
            foreach ($templates as $key => $tpl) {
                // Modo Auditoria Geral do Procedimento: exibe apenas o checklist de fechamento
                if ($papel === 'PROCEDIMENTO') {
                    if ($key === 'roteiro_perguntas') {
                        $templatesList[] = [
                            'id' => $key,
                            'titulo' => $tpl['titulo'],
                            'descricao' => $tpl['descricao'],
                        ];
                    }
                    continue;
                }

                // Se a ocorrência NÃO é crime de trânsito, ignora os modelos específicos de trânsito
                if (strpos($key, 'transito') !== false && !$isTransito) {
                    continue;
                }

                // Seleção relevante por papel (Auditoria Geral fica exclusiva do botão do procedimento)
                $relevante = false;
                if ($key === 'correcao' || $key === 'formatacao_redacao' || $key === 'oitiva_parafraseada') {
                    $relevante = true;
                } elseif ($papel === 'VITIMA' && strpos($key, 'vitima') !== false) {
                    $relevante = true;
                } elseif ($papel === 'AUTOR' && (strpos($key, 'interrogatorio') !== false || strpos($key, 'autor') !== false)) {
                    $relevante = true;
                } elseif ($papel === 'CONDUTOR' && strpos($key, 'condutor') !== false) {
                    $relevante = true;
                } elseif ($papel === 'TESTEMUNHA' && strpos($key, 'testemunha') !== false) {
                    $relevante = true;
                } elseif ($papel === 'OUTRO' && strpos($key, 'outro') !== false) {
                    $relevante = true;
                }

                if ($relevante) {
                    $templatesList[] = [
                        'id' => $key,
                        'titulo' => $tpl['titulo'],
                        'descricao' => $tpl['descricao'],
                    ];
                }
            }

            return response()->json([
                'success' => true,
                'prompt' => $promptFinal,
                'tipo_usado' => $tipoPrompt,
                'titulo' => $template['titulo'],
                'descricao' => $template['descricao'],
                'is_transito' => $isTransito,
                'is_pm' => $isPM,
                'tem_historico' => !empty($textoHistoricoCruzado),
                'historico_reconstruido' => $historicoReconstruido,
                'oitivas_disponiveis' => $oitivasSalvasDisponiveis,
                'templates_disponiveis' => $templatesList,
            ]);

        } catch (\Exception $e) {
            Log::error("Erro ao gerar prompt: " . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Erro ao gerar prompt: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Resolve a lista de oitivas marcadas na tela do Gerador de Prompt.
     *
     * O campo chega como JSON string ("[]" quando o policial desmarca todas, '["12_AUTOR"]'
     * quando marca alguma) porque o jQuery DESCARTA arrays vazios ao serializar o $.ajax:
     * enviar array nativo faz o parametro sumir da requisicao e o backend passa a entender
     * "sem filtro" (= todas as oitivas) justamente quando o policial pediu "nenhuma".
     *
     * Retorno:
     *  - array  -> escolha explicita ("[]" = cruzar nenhuma, "[...]" = somente as marcadas)
     *  - null   -> campo ausente OU string vazia (modal abrindo, checkboxes nao renderizados)
     *              => incluir todas, que e exatamente o estado exibido na tela
     *
     * @return array<int, string>|null
     */
    private function resolverFiltroOitivas(Request $request): ?array
    {
        $param = $request->input('oitivas_ids', null);

        if (is_string($param)) {
            if (trim($param) === '') {
                // Regra do negocio: a IA so cruza o que o policial MARCOU.
                // Vazio/ausente nunca significa "todas" -> nenhuma oitiva.
                return [];
            }

            $decoded = json_decode($param, true);
            if (is_array($decoded)) {
                $param = $decoded;
            } else {
                // CSV por compatibilidade com integracoes antigas.
                $param = array_map('trim', explode(',', $param));
            }
        }

        if (!is_array($param)) {
            // Campo ausente: nao cruzar oitiva nenhuma (antes incluia todas = vazamento).
            return [];
        }

        return array_values(array_map('strval', $param));
    }

    /**
     * Reconstrói um histórico factual do BOE quando o texto integral não existe no sistema.
     *
     * 656 dos 1174 caches em storage/app/boe_cache foram gravados sem a chave texto_raw
     * (caminhos que só persistem os campos estruturados: BoeExtractorService,
     * BoeVincularController, IntimacaoController). O toggle "Incluir Histórico Bruto"
     * apontava para esse texto inexistente e o prompt saía com "nenhuma fonte selecionada"
     * mesmo com o BOE marcado. Aqui montamos o resumo factual a partir do que existe:
     * cache estruturado + colunas textuais de cadprincipal.
     */
    private function reconstruirHistoricoBoe(string $boe, $cadprincipal = null): ?string
    {
        $boeLimpo = preg_replace('/[^A-Za-z0-9]/', '', $boe);
        $cacheDir = storage_path('app/boe_cache');

        $dados = null;
        foreach (['boe_pcpe_', 'boe_pm_', 'boe_'] as $prefixo) {
            foreach (['apfd', 'ia'] as $sufixo) {
                $arquivo = $cacheDir . "/{$prefixo}{$boeLimpo}_{$sufixo}.json";
                if (file_exists($arquivo)) {
                    $tmp = json_decode(file_get_contents($arquivo), true);
                    if (is_array($tmp)) {
                        $dados = $tmp;
                        break 2;
                    }
                }
            }
        }

        $linhas = [];

        if ($dados) {
            $campo = function ($k) use ($dados) {
                return (isset($dados[$k]) && is_scalar($dados[$k])) ? trim((string) $dados[$k]) : '';
            };

            if ($n = $campo('natureza'))   $linhas[] = "Natureza: {$n}";
            if ($campo('ip'))              $linhas[] = 'IP: ' . $campo('ip');
            if ($campo('boe_pm'))          $linhas[] = 'BO PM: ' . $campo('boe_pm');

            $dataFato = $campo('data_fato');
            $horaFato = $campo('hora_fato');
            if ($dataFato || $horaFato)    $linhas[] = 'Data/hora do fato: ' . trim("{$dataFato} {$horaFato}");
            if ($end = $campo('end_fato')) $linhas[] = "Local do fato: {$end}";

            $detalhes = (isset($dados['envolvidos_detalhes']) && is_array($dados['envolvidos_detalhes']))
                ? $dados['envolvidos_detalhes'] : [];

            $qualificacao = ['cpf' => 'CPF', 'rg' => 'RG', 'nascimento' => 'Nasc.', 'mae' => 'Mãe',
                             'pai' => 'Pai', 'profissao' => 'Profissão', 'telefone' => 'Telefone',
                             'endereco' => 'Endereço'];

            foreach (['condutor' => 'CONDUTOR', 'autores' => 'AUTOR', 'vitimas' => 'VÍTIMA',
                      'testemunhas' => 'TESTEMUNHA', 'outros' => 'OUTRO'] as $grupo => $rotulo) {
                if (empty($dados[$grupo]) || !is_array($dados[$grupo])) continue;

                foreach ($dados[$grupo] as $p) {
                    $nome = is_array($p) ? ($p['nome'] ?? '') : (string) $p;
                    $nome = trim((string) $nome);
                    if ($nome === '' || strtoupper($nome) === 'NAO SE APLICA') continue;

                    $fonte = (isset($detalhes[$nome]) && is_array($detalhes[$nome])) ? $detalhes[$nome]
                           : (is_array($p) ? $p : []);

                    $q = [];
                    foreach ($qualificacao as $k => $lab) {
                        if (!empty($fonte[$k])) $q[] = "{$lab}: {$fonte[$k]}";
                    }

                    $linhas[] = "{$rotulo}: {$nome}" . ($q ? ' — ' . implode('; ', $q) : '');
                }
            }

            if (!empty($dados['veiculos']) && is_array($dados['veiculos'])) {
                foreach ($dados['veiculos'] as $v) {
                    if (!is_array($v)) continue;
                    $partes = [];
                    foreach (['marca_modelo' => 'Marca/Modelo', 'placa' => 'Placa', 'chassi' => 'Chassi',
                              'cor' => 'Cor', 'proprietario' => 'Proprietário'] as $k => $lab) {
                        if (!empty($v[$k])) $partes[] = "{$lab}: {$v[$k]}";
                    }
                    if ($partes) $linhas[] = 'Veículo: ' . implode(', ', $partes);
                }
            }

            if (!empty($dados['celulares']) && is_array($dados['celulares'])) {
                foreach ($dados['celulares'] as $c) {
                    if (!is_array($c)) continue;
                    $partes = [];
                    foreach (['marca_modelo' => 'Aparelho', 'imei1' => 'IMEI1', 'imei2' => 'IMEI2',
                              'proprietario' => 'Proprietário'] as $k => $lab) {
                        if (!empty($c[$k])) $partes[] = "{$lab}: {$c[$k]}";
                    }
                    if ($partes) $linhas[] = 'Celular: ' . implode(', ', $partes);
                }
            }

            if (!empty($dados['objetos_apreendidos'])) {
                $obj = is_array($dados['objetos_apreendidos'])
                    ? implode('; ', $dados['objetos_apreendidos'])
                    : trim((string) $dados['objetos_apreendidos']);
                if ($obj !== '') $linhas[] = "Objetos apreendidos: {$obj}";
            }
        }

        if ($cadprincipal) {
            foreach ([
                'incidencia_penal' => 'Tipificação penal',
                'Apreensao'        => 'Apreensão registrada',
                'meios_empregados' => 'Meios empregados',
                'motivacao'        => 'Motivação registrada',
            ] as $col => $lab) {
                $val = isset($cadprincipal->$col) ? trim((string) $cadprincipal->$col) : '';
                if ($val !== '') $linhas[] = "{$lab}: {$val}";
            }
        }

        if (empty($linhas)) {
            return null;
        }

        return "RESUMO FACTUAL DO PROCEDIMENTO (reconstruído dos dados extraídos do BOE):\n- " . implode("\n- ", $linhas);
    }

    /**
     * Busca o texto bruto do BOE no cache (storage/app/boe_cache).
     */
    private function buscarTextoBoeCache(string $boe): ?string
    {
        $boeLimpo = preg_replace('/[^A-Za-z0-9]/', '', $boe);

        // Procura em TODOS os tipos de cache (apfd e ia) e prefixos
        $sufixos = ['apfd', 'ia'];
        $prefixos = ['boe_pcpe_', 'boe_pm_', 'boe_'];
        
        foreach ($sufixos as $sufixo) {
            foreach ($prefixos as $prefixo) {
                $cacheFile = storage_path("app/boe_cache/{$prefixo}{$boeLimpo}_{$sufixo}.json");
                if (file_exists($cacheFile)) {
                    $dados = json_decode(file_get_contents($cacheFile), true);
                    if ($dados && !empty($dados['texto_raw'])) {
                        return $dados['texto_raw'];
                    }
                }
            }
        }

        // Tenta também por hash (apfd e ia)
        $cacheDir = storage_path('app/boe_cache');
        if (is_dir($cacheDir)) {
            $files = glob($cacheDir . '/hash_*_*.json');
            foreach ($files as $file) {
                $dados = json_decode(file_get_contents($file), true);
                if ($dados && !empty($dados['boe']) && $dados['boe'] === $boe && !empty($dados['texto_raw'])) {
                    return $dados['texto_raw'];
                }
            }
        }

        return null;
    }

    /**
     * Monta uma lista textual dos envolvidos para incluir no prompt.
     */
    private function montarListaEnvolvidos(string $boe): string
    {
        $vinculos = DB::table('boe_pessoas_vinculos')
            ->where('boe', $boe)
            ->get();

        if ($vinculos->isEmpty()) {
            return '- Nenhum envolvido vinculado';
        }

        $pessoaIds = $vinculos->pluck('pessoa_id')->unique();
        $pessoas = DB::table('cadpessoa')
            ->whereIn('IdCad', $pessoaIds)
            ->get()
            ->keyBy('IdCad');

        $linhas = [];
        foreach ($vinculos as $v) {
            $pessoa = $pessoas->get($v->pessoa_id);
            $nome = $pessoa ? ($pessoa->Nome ?? 'Desconhecido') : 'Desconhecido';

            // Placeholders de cadastro ("NAO SE APLICA", vazio, etc.) nao sao pessoa:
            // nao entram na lista do prompt.
            if (!preg_match('/^(NÃO|NAO)\s+SE\s+APLICA|^SEM\s+IDENTIFICA|^N[ÃA]O\s+INFORMAD/iu', trim($nome))) {
                $linhas[] = "- {$nome} ({$v->tipo_vinculo})";
            }
        }

        return implode("\n", $linhas);
    }

    /**
     * Detecta se a ocorrência é de trânsito pela natureza/incidência penal.
     */
    private function detectarTransito($cadprincipal): bool
    {
        if (!$cadprincipal) return false;

        $campos = [
            $cadprincipal->incidencia_penal ?? '',
            $cadprincipal->motivacao ?? '',
        ];

        $termos = ['TRANSITO', 'TRÂNSITO', 'CTB', 'DIREÇÃO PERIGOSA', 'DIRECAO PERIGOSA',
                   'ART. 309', 'ART. 310', 'ART. 311', 'ART. 312', 
                   'EMBRIAGUEZ AO VOLANTE', 'SEM HABILITAÇÃO', 'SEM CNH'];

        foreach ($campos as $campo) {
            foreach ($termos as $termo) {
                if (stripos($campo, $termo) !== false) {
                    return true;
                }
            }
        }

        return false;
    }

    /**
     * Detecta se a pessoa é um Policial Militar.
     */
    private function detectarPM(string $nome, $cadprincipal): bool
    {
        $nomeUpper = mb_strtoupper(trim($nome), 'UTF-8');

        if ($cadprincipal) {
            $pol1 = mb_strtoupper(trim($cadprincipal->policial_1 ?? ''), 'UTF-8');
            $pol2 = mb_strtoupper(trim($cadprincipal->policial_2 ?? ''), 'UTF-8');

            if ($pol1 && strpos($pol1, $nomeUpper) !== false) return true;
            if ($pol2 && strpos($pol2, $nomeUpper) !== false) return true;
            if ($pol1 && strpos($nomeUpper, $pol1) !== false) return true;
            if ($pol2 && strpos($nomeUpper, $pol2) !== false) return true;
        }

        $patentes = ['SD ', 'CB ', 'SGT ', '1SGT ', '2SGT ', '3SGT ',
                     'ST ', 'TEN ', '1TEN ', '2TEN ', 'CAP ', 'MAJ ',
                     'TC ', 'CEL ', 'SOLDADO ', 'CABO ', 'SARGENTO ',
                     'TENENTE ', 'CAPITAO ', 'CAPITÃO ', 'MAJOR '];

        foreach ($patentes as $pat) {
            if (strpos($nomeUpper, $pat) === 0 || strpos($nomeUpper, " $pat") !== false) {
                return true;
            }
        }

        return false;
    }

    /**
     * ✅ EXTRAÇÃO VIA INTELIGÊNCIA ARTIFICIAL (DeepSeek API)
     * Endpoint SEPARADO do "Processar pelo Sistema". 
     * Este método usa a API do DeepSeek para extrair dados estruturados.
     */
    public function extrairDadosComIA(Request $request)
    {
        $request->validate([
            'texto' => 'nullable|string',
            'pdfBOE' => 'nullable|file|mimes:pdf|max:10240'
        ]);

        // Verifica permissão
        $user = auth()->user();
        if ($user && isset($user->permissions['extracao_boe_ia']) && !$user->permissions['extracao_boe_ia']) {
            return response()->json([
                'success' => false,
                'message' => 'Acesso Negado: Apenas administradores habilitados podem usar a Inteligência Artificial.'
            ], 403);
        }

        try {
            $texto = $request->texto ?? '';
            $tmpPath = '';

            // Se for enviado um PDF, envia para o microserviço Python para extrair o texto
            if ($request->hasFile('pdfBOE') && $request->file('pdfBOE')->isValid()) {
                $pdf = $request->file('pdfBOE');
                $tmpPath = sys_get_temp_dir() . "/boe_ia_upload_" . uniqid() . '.pdf';
                $pdf->move(sys_get_temp_dir(), basename($tmpPath));

                $motorUrl = env('MOTOR_URL', 'http://localhost:8001') . '/read-text';
                $response = \Illuminate\Support\Facades\Http::timeout(120)->post($motorUrl, [
                    'file_path' => $tmpPath
                ]);

                @unlink($tmpPath);

                if (!$response->successful()) {
                    return response()->json(['success' => false, 'message' => "Falha ao extrair texto do PDF via motor interno."], 500);
                }

                $texto = $response->json('text') ?? '';
            }

            if (empty(trim($texto))) {
                return response()->json(['success' => false, 'message' => 'Nenhum texto encontrado no arquivo ou texto não enviado.'], 400);
            }

            $contentHash = md5($texto);
            $cacheDir = storage_path('app/boe_cache');
            if (!file_exists($cacheDir)) {
                mkdir($cacheDir, 0755, true);
            }

            // 1. Verificar Cache por HASH (texto exatamente igual)
            $cacheFileHash = $cacheDir . "/hash_{$contentHash}_ia.json";
            if (file_exists($cacheFileHash)) {
                $cachedData = json_decode(file_get_contents($cacheFileHash), true);
                if ($cachedData) {
                    Log::info("Extração via IA: Retornando dados do CACHE (Hash).");

                    // NOVO: Verificar se o BOE extraído já existe no banco (cadprincipal)
                    $registroExistenteId = null;
                    if (!empty($cachedData['boe'])) {
                        $registro = DB::table('cadprincipal')->where('BOE', $cachedData['boe'])->orderByDesc('id')->first();
                        if ($registro) $registroExistenteId = $registro->id;
                    }

                    return response()->json([
                        'success' => true,
                        'dados' => $cachedData,
                        'cached' => true,
                        'registroExistenteId' => $registroExistenteId
                    ]);
                }
            }

            // 1.2 Identificação do Tipo de BO (Idêntica ao Extrator Nativo)
            $isPcpe = (stripos($texto, 'INFOPOL') !== false || stripos($texto, 'POLICIA CIVIL') !== false);
            $isPmpe = (stripos($texto, 'POLICIA MILITAR') !== false || stripos($texto, 'SISBO') !== false || stripos($texto, '2ª PARTE') !== false || stripos($texto, 'ENVOLVIDO Nº') !== false) && !$isPcpe;
            $prefix = $isPmpe ? 'boe_pm_' : 'boe_pcpe_';

            // 1.5 Verificar Cache por NÚMERO DO BOE (texto diferente mas mesmo BOE)
            $boePattern = $isPmpe ? '/(?:BOLETIM DE OCORRÊNCIA Nº:\s*(\d{10,})|\b(M-?\d{7,})\b)/i' : '/\b(\d{2,}[A-Z]\d{5,})\b/i';
            if (preg_match($boePattern, $texto, $boeMatch)) {
                $boeExtracted = $boeMatch[1] ?? $boeMatch[0];
                $boeLimpo = preg_replace('/[^A-Za-z0-9]/', '', $boeExtracted);
                $cacheFileBoe = $cacheDir . "/{$prefix}{$boeLimpo}_ia.json";
                if (file_exists($cacheFileBoe)) {
                    $cachedData = json_decode(file_get_contents($cacheFileBoe), true);
                    if ($cachedData) {
                        Log::info("Extração via IA: Retornando dados do CACHE (Número BOE: {$boeMatch[1]}).");

                        // NOVO: Verificar se o BOE extraído já existe no banco (cadprincipal)
                        $registroExistenteId = null;
                        if (!empty($cachedData['boe'])) {
                            $registro = DB::table('cadprincipal')->where('BOE', $cachedData['boe'])->orderByDesc('id')->first();
                            if ($registro) $registroExistenteId = $registro->id;
                        }

                        return response()->json([
                            'success' => true,
                            'dados' => $cachedData,
                            'cached' => true,
                            'registroExistenteId' => $registroExistenteId
                        ]);
                    }
                }
            }

            // 2. Processar via IA (9Router Combos + Fallback)
            $dados = $this->aiService->extrairDados($texto);

            if (!$dados) {
                return response()->json([
                    'success' => false,
                    'message' => 'A IA não conseguiu estruturar os dados deste documento no momento. Verifique o serviço 9Router ou tente novamente.'
                ], 422);
            }

            // Normalizar chaves para o formato esperado pelo frontend (compatibilidade com motor Nativo)
            if (isset($dados['data_fato']) && !isset($dados['data'])) {
                $dados['data'] = $dados['data_fato'];
            }
            if (!isset($dados['ip'])) {
                $dados['ip'] = '';
            }

            // Garante extração do BOE PMPE caso a IA não tenha pego ou tenha vindo vazio
            if (empty($dados['boe_pm'])) {
                if (preg_match('/Complementa\s+o\s+BO\s+N[úu]mero:\s*([0-9A-Za-z]+)/i', $texto, $pmMatch)) {
                    $dados['boe_pm'] = trim($pmMatch[1]);
                } elseif (preg_match('/BO\s+PM\s*(?:N[º°\.]*)?\s*:?\s*([0-9A-Za-z]+)/i', $texto, $pmMatch2)) {
                    $dados['boe_pm'] = trim($pmMatch2[1]);
                }
            }

            // 3. Salvar no Cache (incluindo texto_raw para o gerador de prompts)
            Log::info("Extração via IA: Salvando novos dados no CACHE.");
            $dados['texto_raw'] = $texto;
            
            // NOVO: Verificar se o BOE extraído já existe no banco (cadprincipal)
            $registroExistenteId = null;
            if (!empty($dados['boe'])) {
                $registro = DB::table('cadprincipal')
                    ->where('BOE', $dados['boe'])
                    ->orderByDesc('id')
                    ->first();
                if ($registro) {
                    $registroExistenteId = $registro->id;
                }
            }

            file_put_contents($cacheFileHash, json_encode($dados));

            if (!empty($dados['boe'])) {
                $boeLimpo = preg_replace('/[^A-Za-z0-9]/', '', $dados['boe']);
                $cacheFileBoe = $cacheDir . "/{$prefix}{$boeLimpo}_ia.json";
                file_put_contents($cacheFileBoe, json_encode($dados));
            }

            return response()->json([
                'success' => true,
                'dados' => $dados,
                'cached' => false,
                'registroExistenteId' => $registroExistenteId
            ]);

        } catch (\Exception $e) {
            Log::error("Erro na extração com IA: " . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Erro interno ao processar extração com IA: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Envia o prompt gerado diretamente para a API do DeepSeek e retorna a resposta.
     */
    public function processarComIA(Request $request)
    {
        $request->validate([
            'prompt' => 'required|string',
        ]);

        try {
            $resposta = $this->aiService->gerarTextoDeepSeek($request->prompt);

            if (!$resposta) {
                return response()->json([
                    'success' => false,
                    'message' => 'A API DeepSeek não retornou uma resposta válida.'
                ], 500);
            }

            return response()->json([
                'success' => true,
                'resposta' => $resposta
            ]);

        } catch (\Exception $e) {
            Log::error("Erro ao processar com DeepSeek: " . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Erro interno ao processar com IA (DeepSeek).'
            ], 500);
        }
    }

    /**
     * Limpa marcas HTML, entidades (&ccedil;, &nbsp; etc) e normaliza quebras de linha no texto das oitivas.
     */
    private function limparTextoOitiva(?string $html): string
    {
        if (empty($html)) {
            return '';
        }
        $texto = html_entity_decode($html, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $texto = strip_tags($texto);
        $texto = html_entity_decode($texto, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $texto = str_replace(["\xc2\xa0", "&nbsp;"], ' ', $texto);
        $texto = preg_replace('/[ \t]+/', ' ', $texto);
        $texto = preg_replace('/\n\s*\n/', "\n\n", $texto);
        return trim($texto);
    }

    /**
     * Seleciona automaticamente o template com base no papel e contexto.
     */
    private function selecionarTemplate(string $papel, bool $isTransito, bool $isPM): string
    {
        switch ($papel) {
            case 'CONDUTOR':
                return $isTransito ? 'transito_pm_condutor' : 'pm_condutor';

            case 'TESTEMUNHA':
                if ($isPM) {
                    return $isTransito ? 'transito_pm_testemunha' : 'pm_testemunha';
                }
                return 'testemunha_civil';

            case 'VITIMA':
                return 'vitima';

            case 'AUTOR':
                return $isTransito ? 'transito_interrogatorio' : 'interrogatorio_autor';

            case 'PROCEDIMENTO':
                return 'roteiro_perguntas';

            default:
                return 'perguntas_outro';
        }
    }

    /**
     * Executa o prompt montado diretamente na IA configurada (9Router em cascata)
     * e retorna a resposta/relatório para exibição no próprio modal.
     */
    public function executarComIA(Request $request)
    {
        $request->validate([
            'prompt' => 'required|string|min:10',
        ]);

        $user = auth()->user();
        if ($user && isset($user->permissions['gerar_prompts']) && !$user->permissions['gerar_prompts']) {
            return response()->json([
                'success' => false,
                'message' => 'Você não tem permissão para usar o Gerador de Prompts (IA).'
            ], 403);
        }

        try {
            $prompt = trim((string) $request->input('prompt'));
            $systemPrompt = 'Você é um assistente jurídico-policial especializado em Polícia Judiciária do Estado de Pernambuco. Responda de forma objetiva, técnica, bem estruturada e fiel exclusivamente aos fatos e documentos fornecidos.';

            $resposta = $this->aiService->gerarTextoDeepSeek($prompt, $systemPrompt, null, null, 0.2);

            if (!$resposta) {
                return response()->json([
                    'success' => false,
                    'message' => 'Não foi possível obter resposta da Inteligência Artificial no momento. Tente novamente em instantes.'
                ], 422);
            }

            // Remove eventuais blocos <think>...</think> de modelos reasoning
            $respostaLimpa = trim((string) preg_replace('/<think>[\s\S]*?<\/think>/i', '', $resposta));

            return response()->json([
                'success' => true,
                'resposta' => $respostaLimpa !== '' ? $respostaLimpa : trim($resposta),
            ]);
        } catch (\Exception $e) {
            Log::error('Erro ao executar prompt na IA: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Erro ao consultar a IA: ' . $e->getMessage(),
            ], 500);
        }
    }
}
