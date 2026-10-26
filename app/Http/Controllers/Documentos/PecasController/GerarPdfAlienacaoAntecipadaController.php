<?php
namespace App\Http\Controllers\Documentos\PecasController;

use Illuminate\Http\Request;
use App\Services\PdfService;
use App\Http\Controllers\Controller;

class GerarPdfAlienacaoAntecipadaController extends Controller
{
    public function gerarPdfAlienacaoAntecipada(Request $request)
    {
        // Validar os dados recebidos
        $request->validate([
            'conteudo' => 'required',
            'delegacia' => 'sometimes|string',
            'cidade' => 'sometimes|string',
        ]);

        $dados = $request->all();

        // Remover BOM e caracteres inválidos
        $dados['conteudo'] = PdfService::cleanContent($dados['conteudo']);

        // Converter imagens para base64
        $image1Base64 = PdfService::imageToBase64(public_path('images/b_PE.jpg'));
        $image2Base64 = PdfService::imageToBase64(public_path('images/b_PCPE.png'));

        // Adicionar rodapé
        $textoRodape = '
        <div style="line-height: 1.4;">
            RUA DOUTOR ULISSES GUIMARÃES, nº S/N, CENTRO, IGUARACI - PE<br>
            Telefone: (87) 3837-1907 | (87) 3837-1908
        </div>';

$html = '
<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <style>
        @page { margin: 120px 30px 80px 30px; }
        body {
            font-family: Arial, sans-serif;
            font-size: 12.5pt !important;
            line-height: 1.6;
            margin: 0;
            padding: 0;
            color: #000;
        }
        .header { position: fixed !important; top: 5px !important; left: 30px !important; right: 30px !important; text-align: center !important; margin: 0 !important; padding: 0 0 15px 0 !important; height: auto !important; }
        .content { margin-top: 0 !important; padding: 0 20px !important; position: relative; z-index: 1; }
        .page-break { page-break-before: always !important; margin: 0 !important; padding: 0 !important; border: none !important; }
        p {
            margin: 0.4em 0;
            padding: 0;
            line-height: 1.6;
            text-align: justify;
        }
        .footer {
            position: fixed;
            bottom: -70px;
            left: 0;
            right: 0;
            text-align: center;
            font-size: 10pt;
            border-top: 1px solid #ccc;
            padding-top: 5px;
        }
        .orgao-principal {
            font-weight: bold;
            font-size: 12.5pt;
            margin-bottom: 2px;
            line-height: 1.1;
        }
        .orgao-secundario {
            font-size: 10.5pt;
            margin-bottom: 1px;
            line-height: 1.1;
        }
        .delegacia-info {
            margin-top: 3px;
            font-weight: bold;
            font-size: 11.5pt;
            line-height: 1.1;
        }
        .header table {
            margin-bottom: 0 !important;
        }
        .header td {
            padding: 0 5px !important;
        }
        .header img {
            width: 85px !important;
            height: 85px !important;
            margin-top: -3px !important;
            object-fit: contain;
        }
        .ql-font-arial, .ql-font-arial p, .ql-font-arial span, .ql-font-arial div, .ql-font-arial strong {
            font-family: Arial, sans-serif !important;
        }
        .ql-size-10pt { font-size: 10pt !important; }
        .ql-size-11pt { font-size: 11pt !important; }
        .ql-size-12pt { font-size: 12pt !important; }
        .ql-size-14pt { font-size: 14pt !important; }
        .ql-align-center { text-align: center !important; }
        .ql-align-justify { text-align: justify !important; }
        .ql-align-right { text-align: right !important; }
        .ql-editor { border: none !important; padding: 0 !important; }
        .ql-clipboard { display: none !important; }
        .assinatura-area, .assinatura-area table { page-break-inside: avoid !important; break-inside: avoid !important; }
        .assinatura-area { display: inline-block !important; width: 100% !important; }
    </style>
</head>
<body>
    <div class="header">
        <table style="width: 100%; border-collapse: collapse; margin-bottom: 0;">
            <tr>
                <td style="width: 85px; vertical-align: middle; text-align: center; padding: 0 5px;">
                    ' . ($image1Base64 ? '<img src="' . $image1Base64 . '" alt="Brasão PE">' : '') . '
                </td>
                <td style="vertical-align: middle; text-align: center; padding: 0 5px;">
                    <div class="orgao-principal">
                        POLÍCIA CIVIL DE PERNAMBUCO
                    </div>
                    <div class="orgao-secundario">
                        SECRETARIA DE DEFESA SOCIAL
                    </div>
                    <div class="delegacia-info">
                        DELEGACIA DE POLÍCIA DA 171ª CIRCUNSCRIÇÃO - IGUARACI
                    </div>
                </td>
                <td style="width: 85px; vertical-align: middle; text-align: center; padding: 0 5px;">
                    ' . ($image2Base64 ? '<img src="' . $image2Base64 . '" alt="Brasão PCPE">' : '') . '
                </td>
            </tr>
        </table>
    </div>
    <div class="footer">
        ' . $textoRodape . '
    </div>
    <div class="content">' . $dados['conteudo'] . '</div>
</body>
</html>';

        return PdfService::generatePdf($html, 'representacao-alienacao-' . date('Y-m-d-His') . '.pdf');
    }
}
