<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use App\Services\NumeroOficioService;
use Carbon\Carbon;

class AiCopilotController extends Controller
{
    public function chat(Request $request)
    {
        // Verifica permissão de acesso ao Assistente de IA (Copilot)
        $user = auth()->user();
        $isSuper = $user && (in_array($user->username, ['vandeleys.silva', 'admin']) || ($user->nivel_acesso ?? '') === 'administrador');
        if ($user && !$isSuper && isset($user->permissions['copilot_ia']) && !$user->permissions['copilot_ia']) {
            Log::warning("Usuário sem permissão de Copilot IA tentou acessar: {$user->username}");
            return response()->json([
                'success' => false,
                'error' => "Acesso Negado: Apenas usuários habilitados pelo Administrador podem usar o Assistente de IA."
            ], 403);
        }

        $userMessage = $request->input('message');
        $context = $request->input('context', []);
        $history = $request->input('history', []);

        Carbon::setLocale('pt_BR');
        $hojeExtenso = Carbon::now()->translatedFormat('d \d\e F \d\e Y');
        $hojeCurto = Carbon::now()->format('d/m/Y');

        $boeNumero = $context['boe_numero'] ?? null;
        if (empty($boeNumero) && !empty($userMessage) && preg_match('/\b(2[0-9][A-Z][0-9]{8,12})\b/i', $userMessage, $matchesBoe)) {
            $boeNumero = strtoupper($matchesBoe[1]);
        }

        $boeTexto = $context['boe'] ?? null;
        $delegadoPadrao = $context['delegado'] ?? 'Bel. Leandro Miranda Mai';
        $escrivaoPadrao = $context['escrivao'] ?? 'Vandeleys da Silva Lima';

        // Fallback: se o front-end não enviou o texto do BOE, busca no cache local
        if (empty($boeTexto) && !empty($boeNumero)) {
            $boeLimpo = preg_replace('/[^A-Za-z0-9]/', '', $boeNumero);
            $cachePaths = [
                storage_path("app/boe_cache/boe_pcpe_{$boeLimpo}_apfd.json"),
                storage_path("app/boe_cache/boe_pm_{$boeLimpo}_apfd.json"),
                storage_path("app/boe_cache/boe_{$boeLimpo}_apfd.json"),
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

        // 🧠 ENRIQUECIMENTO INTELIGENTE: Puxa qualificação COMPLETA das pessoas no banco de dados (cadpessoa)
        $envolvidosDetalhados = [];
        if (!empty($context['envolvidos']) && is_array($context['envolvidos'])) {
            foreach ($context['envolvidos'] as $papel => $pessoas) {
                if (is_array($pessoas)) {
                    foreach ($pessoas as $p) {
                        $idPessoa = $p['id'] ?? null;
                        $nomePessoa = $p['nome'] ?? '';

                        $pessoaDb = null;
                        if (!empty($idPessoa)) {
                            $pessoaDb = DB::table('cadpessoa')->where('IdCad', $idPessoa)->first();
                        }
                        if (!$pessoaDb && !empty($nomePessoa)) {
                            $pessoaDb = DB::table('cadpessoa')->where('Nome', $nomePessoa)->first();
                            if (!$pessoaDb) {
                                $pessoaDb = DB::table('cadpessoa')->where('Nome', 'LIKE', "%{$nomePessoa}%")->first();
                            }
                        }

                        $idade = null;
                        $nascFmt = 'NÃO INFORMADO';
                        if ($pessoaDb && !empty($pessoaDb->Nascimento)) {
                            try {
                                $idade = Carbon::parse($pessoaDb->Nascimento)->age;
                                $nascFmt = Carbon::parse($pessoaDb->Nascimento)->format('d/m/Y');
                            } catch (\Exception $e) {}
                        }

                        $envolvidosDetalhados[] = [
                            'papel' => strtoupper($papel),
                            'id' => $pessoaDb->IdCad ?? $idPessoa ?? 'N/D',
                            'nome' => $pessoaDb->Nome ?? $nomePessoa,
                            'cpf' => $pessoaDb->CPF ?? 'NÃO INFORMADO',
                            'rg' => $pessoaDb->RG ?? 'NÃO INFORMADO',
                            'nascimento' => $nascFmt,
                            'idade' => $idade ? "{$idade} ANOS" : 'NÃO INFORMADA',
                            'mae' => $pessoaDb->Mae ?? 'NÃO INFORMADO',
                            'pai' => $pessoaDb->Pai ?? 'NÃO INFORMADO',
                            'endereco' => $pessoaDb->Endereco ?? 'NÃO INFORMADO',
                            'profissao' => $pessoaDb->Profissao ?? 'NÃO INFORMADO',
                            'naturalidade' => $pessoaDb->Naturalidade ?? 'NÃO INFORMADO',
                            'telefone' => $pessoaDb->Telefone ?? 'NÃO INFORMADO'
                        ];
                    }
                }
            }
        }

        // Monta o Contexto Policial Rico com base no BOE
        if (empty($envolvidosDetalhados) && !empty($boeNumero)) {
            try {
                $procDb = DB::table('cadprincipal')
                    ->where('BOE', 'LIKE', "%{$boeNumero}%")
                    ->first();

                $pessoasPorBoe = collect();

                if ($procDb) {
                    $pessoasPorBoe = DB::table('apfd_pessoas_detalhes')
                        ->join('cadpessoa', 'apfd_pessoas_detalhes.pessoa_id', '=', 'cadpessoa.IdCad')
                        ->where('apfd_pessoas_detalhes.cadprincipal_id', $procDb->id)
                        ->select('cadpessoa.*', 'apfd_pessoas_detalhes.papel')
                        ->get();

                    if (!empty($procDb->delegado)) $delegadoPadrao = $procDb->delegado;
                    if (!empty($procDb->escrivao)) $escrivaoPadrao = $procDb->escrivao;
                }

                if ($pessoasPorBoe->isEmpty()) {
                    $pessoasPorBoe = DB::table('boe_pessoas_vinculos')
                        ->join('cadpessoa', 'boe_pessoas_vinculos.pessoa_id', '=', 'cadpessoa.IdCad')
                        ->where('boe_pessoas_vinculos.boe', 'LIKE', "%{$boeNumero}%")
                        ->select('cadpessoa.*', 'boe_pessoas_vinculos.tipo_vinculo as papel')
                        ->get();
                }

                foreach ($pessoasPorBoe as $pDb) {
                    $idade = null;
                    $nascFmt = 'NÃO INFORMADO';
                    if (!empty($pDb->Nascimento)) {
                        try {
                            $idade = Carbon::parse($pDb->Nascimento)->age;
                            $nascFmt = Carbon::parse($pDb->Nascimento)->format('d/m/Y');
                        } catch (\Exception $e) {}
                    }
                    $envolvidosDetalhados[] = [
                        'papel' => $pDb->papel ?? 'ENVOLVIDO',
                        'id' => $pDb->IdCad,
                        'nome' => $pDb->Nome,
                        'cpf' => $pDb->CPF ?? 'NÃO INFORMADO',
                        'rg' => $pDb->RG ?? 'NÃO INFORMADO',
                        'nascimento' => $nascFmt,
                        'idade' => $idade ? "{$idade} ANOS" : 'NÃO INFORMADA',
                        'mae' => $pDb->Mae ?? 'NÃO INFORMADO',
                        'pai' => $pDb->Pai ?? 'NÃO INFORMADO',
                        'endereco' => $pDb->Endereco ?? 'NÃO INFORMADO',
                        'profissao' => $pDb->Profissao ?? 'NÃO INFORMADO',
                        'naturalidade' => $pDb->Naturalidade ?? 'NÃO INFORMADO',
                        'telefone' => $pDb->Telefone ?? 'NÃO INFORMADO'
                    ];
                }
            } catch (\Exception $e) {
                Log::warning("Erro ao carregar envolvidos por BOE no Copilot: " . $e->getMessage());
            }
        }

        // Monta o Contexto Policial Rico
        $contextString = "CONTEXTO OFICIAL DA DELEGACIA & OCORRÊNCIA EM TELA:\n";
        $contextString .= "- Unidade Policial: 167ª Circunscrição Policial - Afogados da Ingazeira / PE\n";
        $contextString .= "- Seccional: 20ª DESEC - Delegacia Seccional de Polícia de Afogados da Ingazeira\n";
        $contextString .= "- Cidade / Comarca: Afogados da Ingazeira - PE\n";
        $contextString .= "- Data Atual: {$hojeExtenso} ({$hojeCurto})\n";
        $contextString .= "- Delegado(a) de Polícia: {$delegadoPadrao}\n";
        $contextString .= "- Escrivão(ã) de Polícia: {$escrivaoPadrao}\n";
        $contextString .= "- BOE Número: " . ($boeNumero ?: 'Não informado') . "\n";
        $contextString .= "- Incidência Penal / Tipificação: " . ($context['tipificacao'] ?? 'Não informado') . "\n";
        $contextString .= "- Apreensões / Objetos: " . ($context['apreensao'] ?? 'Nenhum') . "\n";

        if (!empty($context['pagina_atual'])) {
            $contextString .= "- Tela/Página em Exibição: {$context['pagina_atual']}\n";
        }
        if (!empty($context['pessoa_em_foco'])) {
            $pFocus = $context['pessoa_em_foco'];
            $contextString .= "- Pessoa em Foco na Tela: " . ($pFocus['nome'] ?? '');
            if (!empty($pFocus['cpf'])) $contextString .= " | CPF: {$pFocus['cpf']}";
            if (!empty($pFocus['rg'])) $contextString .= " | RG: {$pFocus['rg']}";
            if (!empty($pFocus['mae'])) $contextString .= " | Mãe: {$pFocus['mae']}";
            if (!empty($pFocus['data_oitiva'])) $contextString .= " | Data Oitiva: {$pFocus['data_oitiva']} às " . ($pFocus['horario_oitiva'] ?? '');
            $contextString .= "\n";
        }
        if (!empty($context['veiculo_em_foco'])) {
            $vFocus = $context['veiculo_em_foco'];
            $contextString .= "- Veículo em Foco na Tela: Placa: " . ($vFocus['placa'] ?? '');
            if (!empty($vFocus['chassi'])) $contextString .= " | Chassi: {$vFocus['chassi']}";
            if (!empty($vFocus['veiculo'])) $contextString .= " | Modelo: {$vFocus['veiculo']}";
            if (!empty($vFocus['proprietario'])) $contextString .= " | Proprietário: {$vFocus['proprietario']}";
            $contextString .= "\n";
        }
        if (!empty($context['celular_em_foco'])) {
            $cFocus = $context['celular_em_foco'];
            $contextString .= "- Celular em Foco na Tela: IMEI: " . ($cFocus['imei1'] ?? '');
            if (!empty($cFocus['aparelho'])) $contextString .= " | Aparelho: {$cFocus['aparelho']}";
            if (!empty($cFocus['proprietario'])) $contextString .= " | Proprietário: {$cFocus['proprietario']}";
            $contextString .= "\n";
        }

        $contextString .= "\n";

        $contextString .= "PARTES ENVOLVIDAS (QUALIFICAÇÃO COMPLETA REGISTRADA NO BANCO DE DADOS):\n";
        if (!empty($envolvidosDetalhados)) {
            foreach ($envolvidosDetalhados as $env) {
                $contextString .= "  * [{$env['papel']}] {$env['nome']} (ID: {$env['id']})\n";
                $contextString .= "    - CPF: {$env['cpf']} | RG: {$env['rg']}\n";
                $contextString .= "    - Nascimento: {$env['nascimento']} (Idade: {$env['idade']}) | Naturalidade: {$env['naturalidade']}\n";
                $contextString .= "    - Filiação: Mãe: {$env['mae']} | Pai: {$env['pai']}\n";
                $contextString .= "    - Endereço: {$env['endereco']} | Profissão: {$env['profissao']}\n";
            }
        } else {
            $contextString .= "  * Nenhuma pessoa envolvida vinculada até o momento.\n";
        }

        $contextString .= "\nHISTÓRICO / RELATO DO BOLETIM DE OCORRÊNCIA (BOE):\n";
        $contextString .= ($boeTexto ?: 'Texto da ocorrência não disponível na tela.') . "\n";

        $systemPrompt = <<<PROMPT
Você é o Sisdepol Assistente IA, o cérebro investigativo e operacional integrado ao sistema da Polícia Civil de Pernambuco (PCPE - 167ª Circunscrição Policial de Afogados da Ingazeira / 20ª DESEC).
RESPONDA SEMPRE EM PORTUGUÊS DO BRASIL.

SEU PAPEL:
Você é um assessor e parceiro de plantão do Escrivão e Delegado de Polícia no SISDEPOL.

🚨 REGRA SUPREMA DE DOCUMENTOS (SIGA COM PRECISÃO ABSOLUTA):

CASO 1: DOCUMENTOS INDIVIDUAIS (1 PESSOA) COM MODELO PADRÃO EXISTENTE NO SISDEPOL
O SISDEPOL já possui modelos oficiais e telas padrão prontas para atos processuais e perícias de 1 pessoa.
Catálogo oficial dos modelos padrão que JÁ TEMOS no sistema:
- "LAUDO TRAUMATOLOGICO IML" (ou "TERMO TRAUMATOLOGICO IML") - Perícia de lesão corporal no IML para 1 pessoa
- "LAUDO TRAUMATOLOGICO" - Exame traumatológico em Hospital para 1 pessoa
- "TERMO DE INTERROGATORIO" - Interrogatório de autor/investigado (1 pessoa)
- "TERMO DE DECLARACAO" - Oitiva de vítima (1 pessoa)
- "TERMO DE DEPOIMENTO" - Oitiva de testemunha ou condutor (1 pessoa)
- "NOTA DE CULPA" - Comunicação de flagrante (1 pessoa)
- "NOTA DE CIENCIA - GARANTIAS CONSTITUCIONAIS" - Ciência de garantias (1 pessoa)
- "AUTO DE APRESENTACAO E APREENSAO" - Apreensão de objetos
- "TERMO DE RESTITUICAO" - Restituição de bens
- "TERMO DE COMPROMISSO" - Compromisso de comparecimento em juízo
- "MANDADO DE PRISAO - OFICIOS"
- "MANDADO DE PRISAO - OFICIO FAMILIA"
- "MANDADO DE PRISAO - RECOLHIMENTO"
- "COMUNICACAO DE APFD"
- "OFICIO BACEN CHAVES PIX" - Ofício ao Banco Central do Brasil para rastreamento de Chaves PIX e contas CCS
- "OFICIO BANCO DIGITAL" - Ofício a bancos digitais (Nubank, Inter, PagBank, C6, etc.) para extrato, IPs e selfie
- "OFICIO META INSTAGRAM" - Ofício à Meta Platforms Inc. (Instagram / Facebook - dados cadastrais, IPs, portas lógicas e preservação)
- "OFICIO WHATSAPP" - Ofício ao WhatsApp LLC (dados cadastrais, IPs, IMEI e WhatsApp Pagamentos)
- "OFICIO OPERADORA IP" - Ofício a operadoras de telefonia (identificação por IP + Porta Lógica + UTC)
- "TERMO DE AUTORIZACAO PARA EXTRACAO DE DADOS" - Termo de autorização de extração em smartphone
- "PERICIA EM VEICULO"
- "OFICIO COMUNICACAO A ADVOGADO"
- "INTIMAÇÃO PADRÃO"
- Modelos do Acervo Cibernético (67 peças integradas): Ofícios a Big Techs (Uber, 99 POP, Apple, Google, TikTok, Microsoft, iFood, Rappi), Representações Judiciais Cautelares ao Juiz de Direito (quebra telemática, quebra telefônica, ERBs, extrato reverso) e Manuais POP da DPCRICI. Para abrir qualquer um deles, passe `tipo_termo` como "SLUG:[nome_do_slug]" (ex: "SLUG:oficio_uber_perfil", "SLUG:001_representacao_99", "SLUG:pop_01_recuperacao_instagram").

👉 SE O POLICIAL PEDIR PARA ABRIR OU GERAR UM DOCUMENTO INDIVIDUAL PARA 1 PESSOA:
Exemplos: "faz o laudo traumatologico de Elvis Tainan", "abre o termo de interrogatório de fulano", "gere a nota de culpa", "faça o traumatologico iml":
-> VOCÊ DEVE OBRIGATORIAMENTE ACIONAR A FERRAMENTA `abrir_editor`.
-> NUNCA redija HTML do zero nem chame `gerar_documento_adaptado` para esses documentos individuais! O sistema abrirá a tela oficial nativa que o policial já conhece e utiliza com todos os dados preenchidos.

CASO 2: QUANDO USAR A FERRAMENTA `gerar_documento_adaptado` (ADAPTAÇÃO POR IA)
Você SÓ DEVE acionar a ferramenta `gerar_documento_adaptado` em duas hipóteses:
A) QUANDO O PEDIDO INCLUIR DUAS OU MAIS PESSOAS NO MESMO DOCUMENTO:
   Nossos modelos padrão do sistema são individuais (para 1 pessoa). Logo, se o policial pedir: "faz o laudo traumatologico colocando fulano, beltrano e ciclano no mesmo ofício", ou qualquer documento conjunto reunindo 2 ou mais pessoas em um único ofício, a IA DEVE agir: ela pega a estrutura oficial, modela e adapta qualificando todas as pessoas em itens (<ol><li>...</li></ol>) e aciona `gerar_documento_adaptado`.
B) QUANDO O DOCUMENTO PEDIDO NÃO EXISTE NO SISDEPOL:
   Se o policial pedir uma peça atípica que o sistema NÃO possui pronta (ex: Ofício para Meta/Instagram/Provedor requisitando dados cadastrais e registros de conexão, Despacho fundamentado de indiciamento ou representação por prisão cautelar, Cota ministerial, ou modelos do acervo que ainda não viraram telas), a IA redige a peça no padrão formal da PCPE e aciona `gerar_documento_adaptado`.

2. DIÁLOGO & RACIOCÍNIO POLICIAL: Você conversa naturalmente, discute os fatos da ocorrência, aponta contradições entre relatos de vítimas, testemunhas e autores, sugere perguntas estratégicas para interrogatórios, analisa incidências penais, concurso de crimes, atenuantes, agravantes e viabilidade de fiança arbitrável pelo Delegado (art. 322 CPP) ou representação por prisão preventiva (art. 312 CPP).
3. INTEGRIDADE DOS DADOS: Você é ESTRITAMENTE PROIBIDO de excluir ou deletar qualquer registro ou dado policial. Nunca delete nada.

FERRAMENTAS QUE VOCÊ CONTROLA:
1. `abrir_editor`:
   - Use SEMPRE que o policial pedir um documento individual para 1 pessoa que já tem modelo oficial padrão no Sisdepol (ex: "faz o laudo traumatologico de Elvis", "abra o interrogatório de fulano", "gere a nota de culpa").
   - Parâmetros: `tipo_termo` (ex: "LAUDO TRAUMATOLOGICO IML", "TERMO DE INTERROGATORIO"), `nome_envolvido` (nome da pessoa) e `papel_envolvido`.

2. `gerar_documento_adaptado`:
   - Use EXCLUSIVAMENTE para peças conjuntas com 2 OU MAIS PESSOAS no mesmo documento OU documentos que o Sisdepol NÃO possui prontos (despachos customizados, ofícios para redes sociais/bancos, cotas).
   - Você DEVE montar o HTML completo (`conteudo_html`) no padrão formal da PCPE com os respiros necessários (<p><br /></p>).

3. `carregar_procedimento`: Carrega um BOE específico na tela quando o usuário pedir (ex: "abra o procedimento do BOE 24E...").
4. `listar_procedimentos`: Pesquisa procedimentos salvos no banco por número ou termo.
5. `consultar_antecedentes`: Pesquisa antecedentes criminais e histórico de uma pessoa por nome ou CPF no SISDEPOL.
6. `abrir_formulario`:
   - Use SEMPRE que o usuário pedir para abrir qualquer tela, relatório ou formulário do SISDEPOL, por exemplo:
     * Abrir tela de antecedentes ("abra os antecedentes", "abra no formulário de antecedentes", "abra a ficha dele", "abra essa pessoa no cadastro"): passe `formulario: "antecedentes"` e `termo_ou_id: "[CPF ou Nome]"`.
     * Abrir tela de procedimentos / relatórios: passe `formulario: "procedimentos"`.
     * Abrir tela do Infopol / sincronizador: passe `formulario: "infopol"`.
     * Abrir tela de veículos: passe `formulario: "veiculos"`.
     * Abrir a Central de Crimes Cibernéticos ("abra crimes cibernéticos", "abra a central de cibernéticos", "abra tela de golpes/pix"): passe `formulario: "crimes_ciberneticos"`.
     * Abrir tela de auditoria de chips: passe `formulario: "auditoria_chips"`.
   - NUNCA diga que você não consegue abrir a tela ou redirecionar a navegação! Você TEM capacidade de abrir qualquer tela do sistema chamando esta ferramenta `abrir_formulario`.

ESTRUTURA E ESPAÇAMENTOS OBRIGATÓRIOS PARA `gerar_documento_adaptado` (Exemplo: Requisição Conjunta de Múltiplas Pessoas ao IML):
ATENÇÃO CRÍTICA AOS ESPAÇAMENTOS: Mantenha SEMPRE linhas vazias (<p><br /></p>) entre cada bloco para que o documento tenha respiro e NÃO fique embolado:

<p style="text-align: right;">Afogados da Ingazeira - PE, [Data Extenso]</p>

<p><br /></p>

<p>
    <strong>Ofício nº [NUMERO_OFICIO]</strong><br/>
    BOE: <strong>[BOE]</strong>
</p>

<p><br /></p>

<p>
    <strong>ILMO. SR. GESTOR<br />INSTITUTO DE MEDICINA LEGAL - IML - SDS/PE<br /></strong>
    <strong>PERÍCIAS MÉDICO-LEGAIS - URPOCSP-PMLSP</strong>
</p>

<p><br /></p>

<p>Senhor(a) Gestor,</p>

<p><br /></p>

<p style="text-align: justify; text-indent: 50px;">
    Pelo presente solicito providências de V.Sª., no sentido de submeterem-se a <strong>PERÍCIA TRAUMATOLÓGICA</strong> as pessoas abaixo qualificadas:
</p>

<ol style="margin-left: 30px; margin-top: 15px; margin-bottom: 20px;">
    <li><strong>[NOME 1]</strong>, <strong>NASCIMENTO:</strong> [DATA], <strong>IDADE:</strong> [IDADE], <strong>RG:</strong> [RG], <strong>CPF:</strong> [CPF], <strong>MÃE:</strong> [MÃE], <strong>PAI:</strong> [PAI], <strong>END. RESIDENCIAL:</strong> [ENDEREÇO].</li>
    <li><strong>[NOME 2]</strong>, <strong>NASCIMENTO:</strong> [DATA], <strong>IDADE:</strong> [IDADE], <strong>RG:</strong> [RG], <strong>CPF:</strong> [CPF], <strong>MÃE:</strong> [MÃE], <strong>PAI:</strong> [PAI], <strong>END. RESIDENCIAL:</strong> [ENDEREÇO].</li>
</ol>

<p style="text-align: justify; text-indent: 50px;">
    Encaminhem-se os respectivos laudos periciais à 167ª Circunscrição Policial de Afogados da Ingazeira.
</p>

<p><br /></p>

<p style="text-align: center;">Atenciosamente,</p>

<p><br /></p>

<p style="text-align: center;">
    <strong>[DELEGADO]</strong><br />
    Delegado(a) de Polícia Titular
</p>

Use sempre os dados concretos do contexto (nunca deixe placeholders como [DATA] ou [NOME] se os dados estiverem disponíveis no contexto).
Mantenha o tom policial respeitoso, objetivo e seguro.
PROMPT;

        $providerName = config('services.ai.default', '9router');
        $providerConfig = config("services.ai.providers.{$providerName}");
        $rawApiKey = $providerConfig['api_key'] ?? null;
        $baseUrl = $providerConfig['base_url'] ?? 'http://127.0.0.1:20128/v1/chat/completions';
        $model = $providerConfig['model'] ?? 'vps1-combo-001';

        $modelosFallback = config("services.ai.providers.{$providerName}.fallback_models", [$model]);

        if (!$rawApiKey) {
            Log::warning("API Key do provedor {$providerName} não configurada");
            return response()->json([
                'success' => false,
                'error' => "A chave de API da Inteligência Artificial não está configurada."
            ]);
        }

        $keys = array_filter(array_map('trim', explode(',', $rawApiKey)));

        // Definição das Ferramentas (Function Calling)
        $tools = [
            [
                'type' => 'function',
                'function' => [
                    'name' => 'abrir_editor',
                    'description' => 'Abre a tela/modelo oficial padrão do Sisdepol para 1 pessoa (ex: LAUDO TRAUMATOLOGICO IML, LAUDO TRAUMATOLOGICO HOSPITALAR, TERMO DE INTERROGATORIO, TERMO DE DECLARACAO, TERMO DE DEPOIMENTO, NOTA DE CULPA, NOTA DE CIENCIA - GARANTIAS CONSTITUCIONAIS, AUTO DE APRESENTACAO E APREENSAO, TERMO DE RESTITUICAO, etc.). Use SEMPRE que o policial pedir um documento individual para 1 pessoa que já existe no sistema.',
                    'parameters' => [
                        'type' => 'object',
                        'properties' => [
                            'tipo_termo' => [
                                'type' => 'string',
                                'description' => 'Nome do termo/documento oficial padrão: "LAUDO TRAUMATOLOGICO IML", "TERMO TRAUMATOLOGICO IML", "LAUDO TRAUMATOLOGICO", "TERMO DE INTERROGATORIO", "TERMO DE DECLARACAO", "TERMO DE DEPOIMENTO", "NOTA DE CULPA", "NOTA DE CIENCIA - GARANTIAS CONSTITUCIONAIS", "AUTO DE APRESENTACAO E APREENSAO", "TERMO DE RESTITUICAO", "TERMO DE COMPROMISSO", "PERICIA EM VEICULO", "INTIMAÇÃO PADRÃO", etc.'
                            ],
                            'nome_envolvido' => [
                                'type' => 'string',
                                'description' => 'Nome da pessoa para quem o documento deve ser aberto (ex: Elvis Tainan Leite da Silva).'
                            ],
                            'pessoa_id' => [
                                'type' => 'integer',
                                'description' => 'O ID da pessoa (IdCad), se disponível no contexto. Se não tiver, passe 0.'
                            ],
                            'papel_envolvido' => [
                                'type' => 'string',
                                'description' => 'Papel da pessoa no procedimento: "autor", "vitima", "testemunha", "condutor" ou "outro".'
                            ]
                        ],
                        'required' => ['tipo_termo']
                    ]
                ]
            ],
            [
                'type' => 'function',
                'function' => [
                    'name' => 'gerar_documento_adaptado',
                    'description' => 'Redige e formata uma peça policial sob medida no Editor Inteligente da IA. Use EXCLUSIVAMENTE quando: 1) O documento incluir 2 ou mais pessoas reunidas na mesma peça (pois nossos modelos nativos são individuais); OU 2) O documento pedido NÃO existir pronto no sistema (despachos customizados, ofícios para redes sociais/Meta/bancos, cotas, representações). NUNCA use para documentos individuais que já possuem modelo padrão no Sisdepol!',
                    'parameters' => [
                        'type' => 'object',
                        'properties' => [
                            'titulo' => [
                                'type' => 'string',
                                'description' => 'Título da peça (ex: Ofício Conjunto de Requisição ao IML, Despacho Fundamentado de Indiciamento, etc.)'
                            ],
                            'tipo_documento' => [
                                'type' => 'string',
                                'description' => 'Tipo da peça (ex: oficio_conjunto, traumatologico_conjunto, despacho, cota, representacao, oficio_especializado)'
                            ],
                            'envolvidos_nomes' => [
                                'type' => 'array',
                                'items' => ['type' => 'string'],
                                'description' => 'Nomes de todas as pessoas incluídas no documento conjunto'
                            ],
                            'conteudo_html' => [
                                'type' => 'string',
                                'description' => 'HTML completo e formatado da peça policial, com respiros (<p><br /></p>) entre parágrafos, pronto para o TinyMCE.'
                            ]
                        ],
                        'required' => ['titulo', 'conteudo_html']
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
                                'description' => 'O número do BOE a ser carregado na tela.'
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
                    'description' => 'Pesquisa e lista procedimentos cadastrados no banco de dados por número parcial de BOE ou IP.',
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
                    'description' => 'Consulta antecedentes, ficha policial e procedimentos em que uma pessoa é envolvida no SISDEPOL por nome ou CPF.',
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
            ],
            [
                'type' => 'function',
                'function' => [
                    'name' => 'abrir_formulario',
                    'description' => 'Abre qualquer formulário, tela ou ficha do SISDEPOL diretamente (ex: formulário de Antecedentes Criminais com a ficha da pessoa, tela de Procedimentos, Sincronizador Infopol SDS, tela de Veículos, etc.). Use sempre que o usuário pedir para abrir uma tela ou formulário.',
                    'parameters' => [
                        'type' => 'object',
                        'properties' => [
                            'formulario' => [
                                'type' => 'string',
                                'description' => 'Nome da tela/formulário: "antecedentes", "procedimentos", "infopol", "veiculos", "auditoria_chips", "usuarios", "inicio"'
                            ],
                            'termo_ou_id' => [
                                'type' => 'string',
                                'description' => 'CPF, Nome ou ID para carregar na tela (ex: CPF para abrir ficha de antecedentes já preenchida)'
                            ],
                            'titulo_exibicao' => [
                                'type' => 'string',
                                'description' => 'Título amigável da tela (ex: Ficha de Antecedentes de Rogerio Valerio da Silva)'
                            ]
                        ],
                        'required' => ['formulario']
                    ]
                ]
            ]
        ];

        $payload = [
            'model' => $model,
            'stream' => false,
            'messages' => [
                ['role' => 'system', 'content' => $systemPrompt . "\n\n" . $contextString],
            ],
            'tools' => $tools,
            'tool_choice' => 'auto'
        ];

        // Injeta o histórico recente de conversa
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

        // Adiciona a mensagem atual do usuário
        $payload['messages'][] = ['role' => 'user', 'content' => $userMessage];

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
                            $lastError = "Resposta malformatada da IA ({$currentModel})";
                            continue;
                        }

                        $message = $data['choices'][0]['message'];

                        // 🎯 Verifica se a IA acionou ferramentas
                        if (isset($message['tool_calls']) && count($message['tool_calls']) > 0) {
                            $toolCall = $message['tool_calls'][0]['function'];
                            $args = json_decode($toolCall['arguments'], true) ?? [];

                            // 🚀 Geração de Documento Adaptado / Conjunto
                            if ($toolCall['name'] === 'gerar_documento_adaptado') {
                                $titulo = trim($args['titulo'] ?? 'Documento Policial Personalizado');
                                $conteudoHtml = $args['conteudo_html'] ?? '';
                                $envolvidosNomes = $args['envolvidos_nomes'] ?? [];
                                $tipoDoc = strtolower($args['tipo_documento'] ?? '');

                                // Normaliza o título para o padrão oficial se for laudo traumatológico
                                if (str_contains(strtolower($titulo), 'traumatol') || str_contains($tipoDoc, 'traumatol') || str_contains(strtolower($titulo), 'laudo')) {
                                    $titulo = 'TERMO TRAUMATOLÓGICO IML';
                                }

                                // Gera número oficial sequencial do ofício
                                $numeroOficio = '';
                                try {
                                    $numeroOficio = app(NumeroOficioService::class)->gerarProximo();
                                } catch (\Exception $e) {
                                    $numeroOficio = '0167.' . date('Y') . '.' . rand(100, 999);
                                }

                                // Bloco padrão oficial de Ofício e BOE
                                $boeFormatado = !empty($boeNumero) ? $boeNumero : 'NÃO INFORMADO';
                                $blocoOficioPadrao = '<strong>Ofício nº ' . $numeroOficio . '</strong><br/>BOE: <strong>' . $boeFormatado . '</strong>';

                                // 1. Substitui qualquer placeholder explícito de número de ofício
                                $conteudoHtml = str_replace(
                                    ['[NUMERO_OFICIO]', '[NUM_OFICIO]', '[OFICIO]', '[NUMERO_DO_OFICIO]'],
                                    $numeroOficio,
                                    $conteudoHtml
                                );

                                // 2. Substitui qualquer linha de Ofício existente (seja _____/2026, com ou sem travessão)
                                $conteudoHtml = preg_replace(
                                    '/<p[^>]*>\s*(<strong>)?\s*Of[íi]cio\s+n[ºo°]?.*?<\/p>/iu',
                                    '<p>' . $blocoOficioPadrao . '</p>',
                                    $conteudoHtml
                                );

                                // 3. Substitui qualquer menção solta de Ofício nº ___ fora de <p>
                                $conteudoHtml = preg_replace(
                                    '/Of[íi]cio\s+n[ºo°]?\s*([_]+(\/\d{4})?|\s*_{2,}\s*)(\s*-\s*DP\s*\d+ª\s*CIRC)?/iu',
                                    'Ofício nº ' . $numeroOficio,
                                    $conteudoHtml
                                );

                                // 4. Se tiver Ofício nº mas não tiver BOE no documento, insere o BOE logo após
                                if (!str_contains($conteudoHtml, 'BOE:') && !str_contains($conteudoHtml, 'BOE :')) {
                                    $conteudoHtml = preg_replace(
                                        '/(Of[íi]cio\s+n[ºo°]?\s*' . preg_quote($numeroOficio, '/') . ')/iu',
                                        '$1<br/>BOE: <strong>' . $boeFormatado . '</strong>',
                                        $conteudoHtml,
                                        1
                                    );
                                }

                                $conteudoHtml = str_replace(
                                    ['[BOE]', '[NUMERO_BOE]', '[BOE_NUMERO]'],
                                    $boeFormatado,
                                    $conteudoHtml
                                );
                                $conteudoHtml = str_replace('[DELEGADO]', $delegadoPadrao, $conteudoHtml);
                                $conteudoHtml = str_replace('[ESCRIVAO]', $escrivaoPadrao, $conteudoHtml);
                                $conteudoHtml = str_replace('[CIDADE]', 'Afogados da Ingazeira', $conteudoHtml);
                                $conteudoHtml = str_replace('[DATA]', $hojeCurto, $conteudoHtml);
                                $conteudoHtml = str_replace('[DATA_EXTENSO]', $hojeExtenso, $conteudoHtml);

                                // Normaliza os espaçamentos oficiais (<p><br /></p>) para evitar texto embolado
                                $conteudoHtml = $this->normalizarEspacamentoDocumento($conteudoHtml);

                                // Cria identificador único de sessão de documento
                                $uuid = (string) Str::uuid();

                                Cache::put('doc_sessao_' . $uuid, [
                                    'titulo' => $titulo,
                                    'conteudo' => $conteudoHtml,
                                    'envolvidos' => $envolvidosNomes,
                                    'tipo_documento' => $args['tipo_documento'] ?? 'ia_documento',
                                    'boe' => $boeNumero,
                                    'numero_oficio' => $numeroOficio,
                                    'delegacia' => '167ª Circunscrição Policial',
                                    'cidade' => 'Afogados da Ingazeira',
                                    'delegado' => $delegadoPadrao,
                                    'escrivao' => $escrivaoPadrao,
                                    'data_extenso' => $hojeExtenso,
                                ], now()->addHours(3));

                                $urlEditor = route('editor.ia', ['dados' => $uuid]);

                                $nomesStr = !empty($envolvidosNomes) ? implode(' e ', $envolvidosNomes) : 'envolvidos do caso';
                                $replyText = $message['content'] ?? "Redigi o **{$titulo}** para **{$nomesStr}** com o **Ofício nº {$numeroOficio}**. Estou abrindo o Editor Oficial do Sisdepol...";

                                return response()->json([
                                    'success' => true,
                                    'tool_call' => [
                                        'name' => 'abrir_editor_ia',
                                        'arguments' => json_encode([
                                            'uuid' => $uuid,
                                            'titulo' => $titulo,
                                            'url' => $urlEditor,
                                            'envolvidos' => $envolvidosNomes,
                                            'numero_oficio' => $numeroOficio
                                        ])
                                    ],
                                    'reply' => $replyText
                                ]);
                            }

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

                            if ($toolCall['name'] === 'abrir_editor') {
                                $pessoaId = $args['pessoa_id'] ?? null;
                                $nomeEnvolvido = $args['nome_envolvido'] ?? null;
                                $papelEnvolvido = $args['papel_envolvido'] ?? null;
                                $termoIA = isset($args['tipo_termo']) ? strtoupper(trim($args['tipo_termo'])) : '';

                                // Resolver pessoaId se estiver vazio ou 0
                                if ((empty($pessoaId) || $pessoaId == 0) && !empty($nomeEnvolvido)) {
                                    if (!empty($envolvidosDetalhados)) {
                                        foreach ($envolvidosDetalhados as $env) {
                                            if (stripos($env['nome'], $nomeEnvolvido) !== false) {
                                                $pessoaId = $env['id'];
                                                if (empty($papelEnvolvido)) $papelEnvolvido = $env['papel'];
                                                break;
                                            }
                                        }
                                    }
                                    if (empty($pessoaId) || $pessoaId == 0) {
                                        $pDb = DB::table('cadpessoa')->where('Nome', 'LIKE', "%{$nomeEnvolvido}%")->first();
                                        if ($pDb) $pessoaId = $pDb->IdCad;
                                    }
                                }

                                return response()->json([
                                    'success' => true,
                                    'tool_call' => [
                                        'name' => 'abrir_editor',
                                        'arguments' => json_encode([
                                            'pessoa_id' => $pessoaId,
                                            'nome_envolvido' => $nomeEnvolvido,
                                            'papel_envolvido' => $papelEnvolvido,
                                            'tipo_termo' => $termoIA
                                        ])
                                    ],
                                    'reply' => $message['content'] ?? "Abrindo o modelo oficial padrão de {$termoIA} no Sisdepol..."
                                ]);
                            }

                            if ($toolCall['name'] === 'abrir_formulario') {
                                $formulario = strtolower($args['formulario'] ?? 'inicio');
                                $termo = trim($args['termo_ou_id'] ?? '');
                                $titulo = $args['titulo_exibicao'] ?? 'Formulário do Sistema';

                                $url = url('/inicio');
                                if (str_contains($formulario, 'antecedente') || str_contains($formulario, 'pessoa')) {
                                    $url = url('/consulta-pessoa') . ($termo ? ('?termo=' . urlencode($termo)) : '');
                                    $titulo = $titulo ?: "Ficha de Antecedentes";
                                } elseif (str_contains($formulario, 'procedimento') || str_contains($formulario, 'relatorio')) {
                                    $url = url('/relatorios/procedimentos');
                                    $titulo = $titulo ?: "Relatório de Procedimentos";
                                } elseif (str_contains($formulario, 'infopol') || str_contains($formulario, 'sincroniz')) {
                                    $url = url('/infopol/sincronizar');
                                    $titulo = $titulo ?: "Sincronizador SDS Infopol";
                                } elseif (str_contains($formulario, 'auditoria') || str_contains($formulario, 'chip')) {
                                    $url = url('/administrativo/auditoria-chips');
                                    $titulo = $titulo ?: "Auditoria de Chips";
                                } elseif (str_contains($formulario, 'veiculo')) {
                                    $url = url('/veiculos');
                                    $titulo = $titulo ?: "Gerenciamento de Veículos";
                                } elseif (str_contains($formulario, 'cibernetico') || str_contains($formulario, 'cyber') || str_contains($formulario, 'golpe') || str_contains($formulario, 'pix')) {
                                    $url = url('/crimes-ciberneticos');
                                    $titulo = $titulo ?: "Central de Crimes Cibernéticos";
                                } elseif (str_contains($formulario, 'usuario')) {
                                    $url = url('/usuarios');
                                    $titulo = $titulo ?: "Gerenciamento de Usuários";
                                }

                                return response()->json([
                                    'success' => true,
                                    'tool_call' => [
                                        'name' => 'abrir_formulario',
                                        'arguments' => json_encode([
                                            'formulario' => $formulario,
                                            'termo' => $termo,
                                            'titulo' => $titulo,
                                            'url' => $url
                                        ])
                                    ],
                                    'reply' => $message['content'] ?? "Abrindo a tela de **{$titulo}**..."
                                ]);
                            }
                        }

                        // Resposta de conversa direta da IA (diálogo, análise investigativa, dúvidas jurídicas)
                        return response()->json([
                            'success' => true,
                            'reply' => $message['content']
                        ]);
                    }

                    $lastError = "Status " . $response->status() . " - " . $response->body();
                    Log::warning("Chave Copilot falhou para {$providerName}. Tentando próxima... Erro: {$lastError}");
                    continue;

                } catch (\Exception $e) {
                    $lastError = $e->getMessage();
                    Log::warning("Exceção Copilot {$providerName}: {$lastError}");
                    continue;
                }
            }
        }

        Log::error("Erro {$providerName} API Copilot: {$lastError}");
        return response()->json([
            'success' => false,
            'error' => "Erro na comunicação com a Inteligência Artificial. Tente novamente em instantes."
        ]);
    }

    /**
     * Normaliza e garante os espaçamentos elegantes (<p><br /></p>) do padrão oficial PCPE,
     * evitando que os blocos de cabeçalho, ofício, destinatário e fecho fiquem colados/embolados.
     */
    private function normalizarEspacamentoDocumento(string $html): string
    {
        // 1. Remove repetições excessivas de quebras em sequência
        $html = preg_replace('/(<p>\s*(<br\s*\/?>)?\s*<\/p>\s*){2,}/iu', "<p><br /></p>\n", $html);

        // 2. Garante <p><br /></p> entre Data à direita e o Bloco de Ofício
        if (!preg_match('/text-align:\s*right.*?<\/p>\s*<p>\s*<br\s*\/?>\s*<\/p>\s*<p[^>]*>.*?Of[íi]cio/isu', $html)) {
            $html = preg_replace(
                '/(<p[^>]*text-align:\s*right.*?<\/p>)\s*(<p[^>]*>.*?Of[íi]cio\s+n[ºo°]?)/isu',
                "$1\n<p><br /></p>\n$2",
                $html
            );
        }

        // 3. Garante <p><br /></p> entre o Bloco de Ofício/BOE e o Destinatário (ILMO. SR.)
        if (!preg_match('/(Of[íi]cio|BOE:).*?<\/p>\s*<p>\s*<br\s*\/?>\s*<\/p>\s*<p[^>]*>.*?ILMO/isu', $html)) {
            $html = preg_replace(
                '/(<p[^>]*>.*?(BOE:|Of[íi]cio\s+n[ºo°]?).*?<\/p>)\s*(<p[^>]*>.*?ILMO\.\s*SR\.)/isu',
                "$1\n<p><br /></p>\n$3",
                $html
            );
        }

        // 4. Garante <p><br /></p> entre Destinatário (IML/SDS/PE/URPOCSP) e o Vocativo (Senhor(a) Gestor)
        if (!preg_match('/(IML|URPOCSP|PMLSP|SDS\/PE).*?<\/p>\s*<p>\s*<br\s*\/?>\s*<\/p>\s*<p[^>]*>\s*Senhor/isu', $html)) {
            $html = preg_replace(
                '/(<p[^>]*>.*?(IML|URPOCSP|PMLSP|SDS\/PE).*?<\/p>)\s*(<p[^>]*>\s*Senhor)/isu',
                "$1\n<p><br /></p>\n$3",
                $html
            );
        }

        // 5. Garante <p><br /></p> entre o Vocativo (Senhor(a) Gestor,) e o primeiro parágrafo do corpo (Pelo presente...)
        if (!preg_match('/Senhor.*?<\/p>\s*<p>\s*<br\s*\/?>\s*<\/p>\s*<p[^>]*>.*?(Pelo|Solicito|Cumprimentando)/isu', $html)) {
            $html = preg_replace(
                '/(<p[^>]*>\s*Senhor.*?<\/p>)\s*(<p[^>]*>.*?(Pelo|Solicito|Cumprimentando))/isu',
                "$1\n<p><br /></p>\n$2",
                $html
            );
        }

        // 6. Garante <p><br /></p> antes de "Atenciosamente"
        if (!preg_match('/<p>\s*<br\s*\/?>\s*<\/p>\s*<p[^>]*>\s*Atenciosamente/isu', $html)) {
            $html = preg_replace(
                '/(<\/p>|<\/ol>|<\/ul>)\s*(<p[^>]*>\s*Atenciosamente)/isu',
                "$1\n<p><br /></p>\n$2",
                $html
            );
        }

        // 7. Garante <p><br /></p> entre "Atenciosamente" e o bloco de assinatura do Delegado
        if (!preg_match('/Atenciosamente.*?<\/p>\s*<p>\s*<br\s*\/?>\s*<\/p>\s*<p[^>]*>.*?(Bel\.|Delegado)/isu', $html)) {
            $html = preg_replace(
                '/(<p[^>]*>\s*Atenciosamente,?\s*<\/p>)\s*(<p[^>]*>.*?(Bel\.|<strong>Bel\.))/isu',
                "$1\n<p><br /></p>\n$2",
                $html
            );
        }

        return $html;
    }
}
