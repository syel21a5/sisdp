<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\NumeroOficioService;
use App\Services\CyberModelosService;
use App\Services\PdfService;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Auth;

class CrimesCiberneticosController extends Controller
{
    protected $numeroOficioService;

    public function __construct(NumeroOficioService $numeroOficioService)
    {
        $this->numeroOficioService = $numeroOficioService;
    }

    /**
     * Tela Principal - Central de Investigação de Crimes Cibernéticos
     */
    public function index(Request $request)
    {
        $catalogo = CyberModelosService::getCatalogo();
        $esquemasModal = CyberModelosService::getEsquemasModal();
        $boeInicial = trim((string) $request->query('boe', $request->query('ip', '')));

        $catalogoAgrupado = [];
        foreach ($catalogo as $item) {
            $aba = $item['aba'] ?? 'geral';
            $grupo = $item['grupo'] ?? 'Geral';
            $catalogoAgrupado[$aba][$grupo][] = $item;
        }

        return view('ciberneticos.index', compact('catalogo', 'catalogoAgrupado', 'esquemasModal', 'boeInicial'));
    }

    /**
     * Busca procedimento por BOE ou IP e retorna dados completos enriquecidos
     * (envolvidos, CPFs, telefones, celulares/IMEIs, veículos/placas e extrações das oitivas)
     */
    public function buscarProcedimento(Request $request)
    {
        $termo = trim((string) $request->query('termo', ''));
        if ($termo === '') {
            return response()->json([
                'success' => false,
                'message' => 'Informe o número do BOE ou do Inquérito Policial (IP).'
            ], 422);
        }

        if ($request->boolean('autocomplete')) {
            return response()->json([
                'success' => true,
                'lista' => CyberModelosService::buscarProcedimentosAutocomplete($termo),
            ]);
        }

        $resultado = CyberModelosService::buscarContextoProcedimento($termo);
        if (!$resultado) {
            return response()->json([
                'success' => false,
                'message' => "Nenhum procedimento localizado para '{$termo}'. Você ainda pode preencher os campos manualmente."
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $resultado,
        ]);
    }

    /**
     * Ofício ao Banco Central do Brasil (Relatório de Chaves PIX e CCS)
     */
    public function oficioBacen($dados = null)
    {
        $numeroOficio = $this->numeroOficioService->gerarProximo();
        $dadosArray = $this->processarDados($dados);
        $dadosArray['numero_oficio'] = $numeroOficio;
        return view('ciberneticos.oficio_bacen', compact('numeroOficio', 'dadosArray'));
    }

    /**
     * Ofício a Bancos Digitais e Instituições Financeiras (Extrato, IPs e Dados Cadastrais)
     */
    public function oficioBancoDigital($dados = null)
    {
        $numeroOficio = $this->numeroOficioService->gerarProximo();
        $dadosArray = $this->processarDados($dados);
        $dadosArray['numero_oficio'] = $numeroOficio;
        return view('ciberneticos.oficio_banco_digital', compact('numeroOficio', 'dadosArray'));
    }

    /**
     * Ofício à Meta Platforms Inc. (Instagram / Facebook - IPs, Portas Lógicas e Preservação)
     */
    public function oficioMeta($dados = null)
    {
        $numeroOficio = $this->numeroOficioService->gerarProximo();
        $dadosArray = $this->processarDados($dados);
        $dadosArray['numero_oficio'] = $numeroOficio;
        return view('ciberneticos.oficio_meta', compact('numeroOficio', 'dadosArray'));
    }

    /**
     * Ofício ao WhatsApp Inc. (Dados Cadastrais, IPs e WhatsApp Pagamentos)
     */
    public function oficioWhatsapp($dados = null)
    {
        $numeroOficio = $this->numeroOficioService->gerarProximo();
        $dadosArray = $this->processarDados($dados);
        $dadosArray['numero_oficio'] = $numeroOficio;
        return view('ciberneticos.oficio_whatsapp', compact('numeroOficio', 'dadosArray'));
    }

    /**
     * Ofício a Operadoras Telefônicas (Identificação por IP + Porta Lógica + UTC)
     */
    public function oficioOperadoraIp($dados = null)
    {
        $numeroOficio = $this->numeroOficioService->gerarProximo();
        $dadosArray = $this->processarDados($dados);
        $dadosArray['numero_oficio'] = $numeroOficio;
        return view('ciberneticos.oficio_operadora_ip', compact('numeroOficio', 'dadosArray'));
    }

    /**
     * Abre qualquer modelo do acervo no Editor Oficial do Sisdepol
     */
    public function abrirModeloGenerico($slug, $dados = null)
    {
        $modelo = CyberModelosService::getModelBySlug($slug);
        if (!$modelo) {
            abort(404, 'Modelo de documento cibernético não encontrado.');
        }

        if (($modelo['tipo'] ?? '') === 'pdf') {
            return $this->visualizarPdfPop($slug);
        }

        $numeroOficio = $this->numeroOficioService->gerarProximo();
        $dadosArray = $this->processarDados($dados);
        $dadosArray['numero_oficio'] = $numeroOficio;

        $esquemas = CyberModelosService::getEsquemasModal();
        $esquemaAtual = $esquemas[$modelo['slug']] ?? [];
        $dicaPlataforma = $esquemaAtual['dica_juridica'] ?? null;

        // 1. Renderização 100% nativa via Template Blade do Sisdepol
        if (!empty($modelo['template_blade']) && view()->exists($modelo['template_blade'])) {
            $conteudoHtml = view($modelo['template_blade'], compact('modelo', 'numeroOficio', 'dadosArray'))->render();
        } elseif (view()->exists("ciberneticos.templates.{$slug}")) {
            $conteudoHtml = view("ciberneticos.templates.{$slug}", compact('modelo', 'numeroOficio', 'dadosArray'))->render();
        } else {
            $conteudoHtml = CyberModelosService::carregarDocxComoHtml($modelo['arquivo'] ?? '', $dadosArray);
            if ($conteudoHtml === false) {
                $conteudoHtml = '<p>Erro ao carregar o conteúdo do modelo nativo.</p>';
            }
        }

        return view('ciberneticos.editor_modelo', compact('modelo', 'numeroOficio', 'conteudoHtml', 'dadosArray', 'dicaPlataforma'));
    }

    /**
     * Visualiza POP ou Manual da DPCRICI em PDF inline no navegador
     */
    public function visualizarPdfPop($slug)
    {
        $modelo = CyberModelosService::getModelBySlug($slug);
        if (!$modelo || ($modelo['tipo'] ?? '') !== 'pdf') {
            abort(404, 'Manual ou POP em PDF não encontrado.');
        }

        $filePath = storage_path("app/documentos_ciberneticos/{$slug}.pdf");
        if (!file_exists($filePath) && !empty($modelo['arquivo'])) {
            $filePath = CyberModelosService::getFilePath($modelo['arquivo']);
        }

        if (!file_exists($filePath)) {
            abort(404, 'Arquivo físico do PDF não encontrado.');
        }

        return response()->file($filePath, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . basename($filePath) . '"'
        ]);
    }

    /**
     * Gera PDF Oficial do Documento Editado via TinyMCE
     */
    public function gerarPdf(Request $request)
    {
        $request->validate([
            'conteudo' => 'required',
            'delegacia' => 'sometimes|nullable|string',
            'cidade' => 'sometimes|nullable|string',
        ]);

        $dados = $request->all();
        $dados['conteudo'] = PdfService::cleanContent($dados['conteudo']);

        $image1Base64 = PdfService::imageToBase64(public_path('images/b_PE.jpg'));
        $image2Base64 = PdfService::imageToBase64(public_path('images/b_PCPE.png'));

        $emailRodape = !empty($dados['email_delegacia']) ? $dados['email_delegacia'] : 'dp167circ.afogados@policiacivil.pe.gov.br';
        $textoRodape = '
        <div style="line-height: 1.4; font-size: 8.5pt; color: #444; text-align: center;">
            RUA VALDEVINO JOSÉ PRAXEDES, nº S/N, MANOELA VALADARES, AFOGADOS DA INGAZEIRA-PE<br>
            Telefone: (87) 3838-8777 | (87) 3838-8778 | (87) 3838-8780 · E-mail: ' . htmlspecialchars($emailRodape, ENT_QUOTES, 'UTF-8') . '
        </div>';

        $delegaciaNome = !empty($dados['delegacia']) ? $dados['delegacia'] : '167ª CIRCUNSCRIÇÃO POLICIAL - AFOGADOS DA INGAZEIRA';
        $cidadeNome = !empty($dados['cidade']) ? $dados['cidade'] : 'AFOGADOS DA INGAZEIRA';

        $cabecalhoUnidade = mb_strtoupper($delegaciaNome, 'UTF-8');
        $cidadeUpper = mb_strtoupper($cidadeNome, 'UTF-8');
        if (!str_contains($cabecalhoUnidade, $cidadeUpper)) {
            $cabecalhoUnidade .= ' - ' . $cidadeUpper;
        }

        $html = '<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <style>
        @page { margin: 120px 35px 80px 35px; }
        body {
            font-family: Arial, sans-serif;
            font-size: 11.5pt;
            line-height: 1.5;
            margin: 0;
            color: #000;
        }
        .header {
            position: fixed;
            top: -105px;
            left: 0;
            right: 0;
            height: 95px;
            text-align: center;
            border-bottom: 1.5px solid #222;
            padding-bottom: 6px;
        }
        .header table { width: 100%; border-collapse: collapse; }
        .header td { vertical-align: middle; }
        .header img { height: 75px; width: auto; }
        .header .texto-cabecalho {
            text-align: center;
            font-size: 8.5pt;
            line-height: 1.25;
            font-weight: bold;
            color: #111;
        }
        .footer {
            position: fixed;
            bottom: -65px;
            left: 0;
            right: 0;
            height: 55px;
            border-top: 1px solid #777;
            padding-top: 5px;
        }
        .conteudo {
            margin-top: 15px;
            text-align: justify;
        }
        p { margin-bottom: 12px; }
        table.tabela-dados, .conteudo table {
            width: 100%;
            border-collapse: collapse;
            margin: 15px 0;
            font-size: 10.5pt;
        }
        table.tabela-dados th, table.tabela-dados td, .conteudo table th, .conteudo table td {
            border: 1px solid #333;
            padding: 6px 8px;
            text-align: left;
        }
        table.tabela-dados th, .conteudo table th {
            background-color: #f0f0f0;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="header">
        <table>
            <tr>
                <td style="width: 15%; text-align: left;"><img src="' . $image1Base64 . '" alt="PE"></td>
                <td style="width: 70%;" class="texto-cabecalho">
                    POLÍCIA CIVIL DE PERNAMBUCO - PCPE<br>
                    DIRETORIA INTEGRADA DO INTERIOR - 2 (DINTER - 2)<br>
                    GERÊNCIA DE CONTROLE OPERACIONAL DO INTERIOR - 2 (GCOI - 2)<br>
                    20ª DELEGACIA SECCIONAL DE POLÍCIA - AFOGADOS DA INGAZEIRA (20ª DESEC)<br>
                    ' . $cabecalhoUnidade . '
                </td>
                <td style="width: 15%; text-align: right;"><img src="' . $image2Base64 . '" alt="PCPE"></td>
            </tr>
        </table>
    </div>

    <div class="footer">
        ' . $textoRodape . '
    </div>

    <div class="conteudo">
        ' . $dados['conteudo'] . '
    </div>
</body>
</html>';

        return PdfService::generatePdf($html, 'Peca_Cibernetica_' . date('Ymd_His') . '.pdf');
    }

    /**
     * Processa dados codificados ou via Cache (UUID) e enriquece automaticamente com o banco (BOE/IP)
     */
    private function processarDados($dados)
    {
        $padrao = $this->obterDadosPadrao();

        $recebidos = [];
        if (is_array($dados)) {
            $recebidos = $dados;
        } elseif (is_string($dados) && $dados !== '') {
            $cached = null;
            if (strlen($dados) === 36 || strpos($dados, 'session_') === 0) {
                $key = str_replace('session_', '', $dados);
                $cached = Cache::get('doc_sessao_' . $key);
            }

            if (!$cached) {
                try {
                    $decoded = json_decode($dados, true);
                    if (!is_array($decoded)) {
                        $decoded = json_decode(base64_decode($dados), true);
                    }
                    $cached = is_array($decoded) ? $decoded : [];
                } catch (\Exception $e) {
                    $cached = [];
                }
            }
            $recebidos = is_array($cached) ? $cached : [];
        }

        return CyberModelosService::normalizarEEnriquecerDados(array_merge($padrao, $recebidos));
    }

    private function obterDadosPadrao()
    {
        $meses = ['', 'janeiro', 'fevereiro', 'março', 'abril', 'maio', 'junho', 'julho', 'agosto', 'setembro', 'outubro', 'novembro', 'dezembro'];
        $dia = date('d');
        $mes = $meses[(int) date('m')];
        $ano = date('Y');

        return [
            'delegacia' => '167ª Circunscrição Policial de Afogados da Ingazeira',
            'cidade' => 'Afogados da Ingazeira',
            'comarca' => 'Afogados da Ingazeira',
            'delegado' => 'Bel. Leandro Miranda Mai',
            'escrivao' => '',
            'email_delegacia' => 'dp167circ.afogados@policiacivil.pe.gov.br',
            'telefone_delegacia' => '(87) 3838-8777',
            'data_ext' => "{$dia} de {$mes} de {$ano}",
            'data_comp' => date('d/m/Y'),
            'boe' => '',
            'ip' => '',
            'vitima_nome' => '',
            'vitima_cpf' => '',
            'vitima_telefone' => '',
            'autor_nome' => '',
            'autor_cpf' => '',
            'autor_telefone' => '',
            'incidencia_penal' => '',
            'data_fato' => '',
            'hora_fato' => '',
            'end_fato' => '',
            'periodo_inicio' => now()->subDays(30)->format('d/m/Y'),
            'periodo_fim' => date('d/m/Y'),
        ];
    }
}
