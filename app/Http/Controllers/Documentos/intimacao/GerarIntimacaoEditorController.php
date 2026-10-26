<?php
namespace App\Http\Controllers\Documentos\intimacao;

use Illuminate\Http\Request;
use App\Services\PdfService;
use App\Http\Controllers\Controller;

class GerarIntimacaoEditorController extends Controller
{
    public function gerarPdfIntimacao(Request $request)
    {
        // Validar os dados recebidos
        $request->validate([
            'conteudo' => 'required',
            'delegacia' => 'sometimes|string',
            'cidade' => 'sometimes|string',
        ]);

        $dados = $request->all();

        // ✅ REMOVER BOM E CARACTERES INVÁLIDOS - SOLUÇÃO DEFINITIVA
        $dados['conteudo'] = PdfService::cleanContent($dados['conteudo']);

        

        // Converter imagens para base64
        $image1Base64 = PdfService::imageToBase64(public_path('images/b_PE.jpg'));
        $image2Base64 = PdfService::imageToBase64(public_path('images/b_PCPE.png'));

        $textoRodape = '';

        // CRIAR O SEGUNDO CABEÇALHO COMO HTML (MESMO TAMANHO DO PRIMEIRO)
        $segundoCabecalho = '
        <div style="text-align: center; margin: 5px 0 3px 0; padding: 2px 0;">
            <table style="margin: 0 auto; width: auto; border-collapse: collapse;">
                <tr>
                    <td style="width: 50px; vertical-align: middle; text-align: center; padding: 0;">
                        ' . ($image1Base64 ? '<img src="' . $image1Base64 . '" alt="Brasão PE" style="width: 50px; height: 50px; object-fit: contain;">' : '') . '
                    </td>
                    <td style="vertical-align: middle; text-align: center; padding: 0 15px;">
                        <div style="font-weight: bold; font-size: 9pt; margin-bottom: 0px; line-height: 1.0;">
                            POLÍCIA CIVIL DE PERNAMBUCO - PCPE
                        </div>
                        <div style="font-size: 7pt; margin-bottom: 0px; line-height: 1.0;">
                            Diretoria Integrada do Interior - 2 da Policia Civil – DINTER - 2
                        </div>
                        <div style="font-size: 7pt; margin-bottom: 0px; line-height: 1.0;">
                            Gerência de Controle Operacional do Interior - 2 – GCOI - 2
                        </div>
                        <div style="font-size: 7pt; margin-bottom: 0px; line-height: 1.0;">
                            20ª Delegacia Seccional de Polícia – Afogados da Ingazeira – 20ª DESEC
                        </div>
                        <div style="font-weight: bold; font-size: 8pt; margin-top: 1px; line-height: 1.0;">
                            ' . ($dados['delegacia'] ?? 'NÃO INFORMADO') . ' – ' . ($dados['cidade'] ?? 'NÃO INFORMADO') . '
                        </div>
                    </td>
                    <td style="width: 50px; vertical-align: middle; text-align: center; padding: 0;">
                        ' . ($image2Base64 ? '<img src="' . $image2Base64 . '" alt="Brasão PCPE" style="width: 50px; height: 50px; object-fit: contain;">' : '') . '
                    </td>
                </tr>
            </table>
        </div>';

        // INSERIR O SEGUNDO CABEÇALHO NO LOCAL CORRETO
        $conteudoComSegundoCabecalho = $this->inserirSegundoCabecalho($dados['conteudo'], $segundoCabecalho);

$html = '
<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <style>
        /* MARGEM BEM COMPACTADA PARA GARANTIR UMA PÁGINA E CABER AS DUAS VIAS */
        @page { margin: 45px 25px 30px 25px; }
        body {
            font-family: Arial, sans-serif;
            font-size: 8.5pt !important;
            line-height: 1.1;
            margin: 0;
            padding: 0;
            color: #000;
        }
        .header { text-align: center !important; margin: 0 0 10px 0 !important; padding: 0 !important; height: auto !important; }

        .content { margin-top: 0 !important; padding: 0 10px !important; position: relative; z-index: 1; }

        .page-break { page-break-before: always !important; margin: 0 !important; padding: 0 !important; border: none !important; }

        p {
            margin: 0.05em 0 !important;
            padding: 0 !important;
            line-height: 1.15 !important;
            text-align: justify;
        }

        .footer { display: none; }

        /* CABEÇALHO PRINCIPAL MAIS COMPACTO */
        .orgao-principal {
            font-weight: bold;
            font-size: 9pt;
            margin-bottom: 2px;
            line-height: 1.0;
        }

        .orgao-secundario {
            font-size: 7pt;
            margin-bottom: 1px;
            line-height: 1.0;
        }

        .delegacia-info {
            margin-top: 2px;
            font-weight: bold;
            font-size: 8pt;
            line-height: 1.0;
        }

        /* CABEÇALHOS MAIS COMPACTOS */
        .header table {
            margin-bottom: 0 !important;
            border-collapse: collapse;
        }

        /* COMPACTAR MAIS O CONTEÚDO */
        .ql-editor p {
            margin: 0.02em 0 !important;
            padding: 0 !important;
            line-height: 1.05 !important;
        }

        /* ESTILOS COMPACTADOS PARA FONTES PERSONALIZADAS */
        .ql-font-arial, .ql-font-arial p, .ql-font-arial span, .ql-font-arial div, .ql-font-arial strong {
            font-family: Arial, sans-serif !important;
            font-size: 8.5pt !important;
        }

        .ql-size-10pt, .ql-size-10pt p, .ql-size-10pt span, .ql-size-10pt div, .ql-size-10pt strong {
            font-size: 7.5pt !important;
        }
        .ql-size-11pt, .ql-size-11pt p, .ql-size-11pt span, .ql-size-11pt div, .ql-size-11pt strong {
            font-size: 8pt !important;
        }
        .ql-size-12pt, .ql-size-12pt p, .ql-size-12pt span, .ql-size-12pt div, .ql-size-12pt strong {
            font-size: 8.5pt !important;
        }
        .ql-size-14pt, .ql-size-14pt p, .ql-size-14pt span, .ql-size-14pt div, .ql-size-14pt strong {
            font-size: 10pt !important;
        }
        .ql-size-16pt, .ql-size-16pt p, .ql-size-16pt span, .ql-size-16pt div, .ql-size-16pt strong {
            font-size: 12pt !important;
        }
        .ql-size-18pt, .ql-size-18pt p, .ql-size-18pt span, .ql-size-18pt div, .ql-size-18pt strong {
            font-size: 14pt !important;
        }
        .ql-size-20pt, .ql-size-20pt p, .ql-size-20pt span, .ql-size-20pt div, .ql-size-20pt strong {
            font-size: 16pt !important;
        }

        /* ESTILO ESPECÍFICO PARA SEÇÃO DE CRIME - FONTE 7.5pt */
        .secao-crime, .secao-crime p, .secao-crime span, .secao-crime strong {
            font-size: 7.5pt !important;
            line-height: 1.05 !important;
        }

        /* ESTILO PARA CABEÇALHO DA SEGUNDA VIA - MESMO TAMANHO DO PRIMEIRO */
        .segundo-cabecalho {
            margin: 3px 0 2px 0 !important;
            padding: 1px 0 !important;
        }

        .segundo-cabecalho table {
            margin: 0 auto !important;
        }

        .segundo-cabecalho img {
            width: 50px !important;
            height: 50px !important;
        }

        .segundo-cabecalho .orgao-principal {
            font-size: 9pt !important;
            margin-bottom: 0 !important;
        }

        .segundo-cabecalho .orgao-secundario {
            font-size: 7pt !important;
            margin-bottom: 0 !important;
        }

        .segundo-cabecalho .delegacia-info {
            font-size: 8pt !important;
            margin-top: 0 !important;
        }

        /* ESTILOS PARA REDUZIR ESPAÇAMENTOS */
        .compacto p {
            margin: 0 !important;
            padding: 0 !important;
        }

        .espacamento-reduzido {
            margin-top: 1px !important;
            margin-bottom: 1px !important;
        }

        .ql-align-center {
            text-align: center !important;
        }
        .ql-align-justify {
            text-align: justify !important;
        }
        .ql-align-right {
            text-align: right !important;
        }
        .ql-align-left {
            text-align: left !important;
        }

        /* REMOVER BORDAS E ELEMENTOS INDESEJADOS */
        .ql-editor {
            border: none !important;
            padding: 0 !important;
        }
        .ql-clipboard {
            display: none !important;
        }

        /* FORÇAR UMA ÚNICA PÁGINA */
        .single-page {
            page-break-inside: avoid;
            break-inside: avoid;
        }
          /* FIX BUG CHROMIUM: TABELAS NA PÁGINA SEGUINTE IGNORAM MARGEM */
          .assinatura-area, .assinatura-area table { page-break-inside: avoid !important; break-inside: avoid !important; }
          .assinatura-area { display: inline-block !important; width: 100% !important; }
    </style>
</head>
<body>
    <div class="header">
        <table style="margin: 0 auto; width: auto; border-collapse: collapse; margin-bottom: 0;">
            <tr>
                <td style="width: 50px; vertical-align: middle; text-align: center; padding: 0;">
                    ' . ($image1Base64 ? '<img src="' . $image1Base64 . '" alt="Brasão PE" style="width: 50px; height: 50px; object-fit: contain; margin-top: -2px !important;">' : '') . '
                </td>
                <td style="vertical-align: middle; text-align: center; padding: 0 15px;">
                    <div class="orgao-principal">
                        POLÍCIA CIVIL DE PERNAMBUCO - PCPE
                    </div>
                    <div class="orgao-secundario">
                        Diretoria Integrada do Interior - 2 da Policia Civil – DINTER - 2
                    </div>
                    <div class="orgao-secundario">
                        Gerência de Controle Operacional do Interior - 2 – GCOI - 2
                    </div>
                    <div class="orgao-secundario">
                        20ª Delegacia Seccional de Polícia – Afogados da Ingazeira – 20ª DESEC
                    </div>
                    <div class="delegacia-info">
                        ' . ($dados['delegacia'] ?? 'NÃO INFORMADO') . ' – ' . ($dados['cidade'] ?? 'NÃO INFORMADO') . '
                    </div>
                </td>
                <td style="width: 50px; vertical-align: middle; text-align: center; padding: 0;">
                    ' . ($image2Base64 ? '<img src="' . $image2Base64 . '" alt="Brasão PCPE" style="width: 50px; height: 50px; object-fit: contain; margin-top: -2px !important;">' : '') . '
                </td>
            </tr>
        </table>
    </div>

    
    <div class="content compacto single-page">' . $conteudoComSegundoCabecalho . '</div>
</body>
</html>';

        return PdfService::generatePdf($html, 'intimacao-' . date('Y-m-d-His') . '.pdf');
    }

    // Função para inserir o segundo cabeçalho no local correto
    private function inserirSegundoCabecalho($conteudo, $segundoCabecalho)
    {
        // Linha tracejada com um espaçamento (enter) acima e outro abaixo
        $linhaDivisoria = '
        <div style="margin: 18px 0 16px 0; text-align: center;">
            <div style="border-top: 1px dashed #555; width: 100%;"></div>
        </div>';
        $segundoCabecalhoComLinha = $linhaDivisoria . $segundoCabecalho;
        $marcador = '<!-- SEGUNDO CABEÇALHO SERÁ INSERIDO AUTOMATICAMENTE AQUI PELO CONTROLLER -->';
        if (strpos($conteudo, $marcador) !== false) {
            return str_replace($marcador, $segundoCabecalhoComLinha, $conteudo);
        }

        $padraoRecebedor = '/Recebedor\(a\):[^\n<]+<\/p>/i';
        if (preg_match($padraoRecebedor, $conteudo, $matches, PREG_OFFSET_CAPTURE)) {
            $posicao = $matches[0][1] + strlen($matches[0][0]);
            return substr_replace($conteudo, $segundoCabecalhoComLinha, $posicao, 0);
        }

        $posicaoSegundoMandado = strpos($conteudo, 'MANDADO DE INTIMAÇÃO', strpos($conteudo, 'MANDADO DE INTIMAÇÃO') + 1);
        if ($posicaoSegundoMandado !== false) {
            return substr_replace($conteudo, $segundoCabecalhoComLinha, $posicaoSegundoMandado, 0);
        }

        return $conteudo . $segundoCabecalhoComLinha;
    }

    // Função para converter imagem para base64
}
