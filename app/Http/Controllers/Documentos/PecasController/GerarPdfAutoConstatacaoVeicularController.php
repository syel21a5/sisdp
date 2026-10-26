<?php
namespace App\Http\Controllers\Documentos\PecasController;

use Illuminate\Http\Request;
use App\Services\PdfService;
use App\Http\Controllers\Controller;

class GerarPdfAutoConstatacaoVeicularController extends Controller
{
    public function gerarPdfAutoConstatacao(Request $request)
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

        $delegacia = !empty($dados['delegacia']) ? mb_strtoupper($dados['delegacia']) : 'DELEGACIA DE POLÍCIA DA 167ª CIRCUNSCRIÇÃO';
        $cidade = !empty($dados['cidade']) ? mb_strtoupper($dados['cidade']) : 'AFOGADOS DA INGAZEIRA';

        $textoRodape = '
        <div style="line-height: 1.4;">
            Rua Doutor Ulisses Guimarães, s/n, Centro, ' . $cidade . ' - PE<br>
            Telefone: (87) 3837-1907 | (87) 3837-1908
        </div>';

$html = '
<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <style>
        @page { margin: 110px 30px 60px 30px; }
        body {
            font-family: Arial, sans-serif;
            font-size: 11pt !important;
            line-height: 1.5;
            margin: 0;
            padding: 0;
            color: #000;
        }
        .header { position: fixed !important; top: 5px !important; left: 30px !important; right: 30px !important; text-align: center !important; margin: 0 !important; padding: 0 0 15px 0 !important; height: auto !important; }
        .content { margin-top: 0 !important; padding: 0 15px !important; position: relative; z-index: 1; }
        .page-break { page-break-before: always !important; margin: 0 !important; padding: 0 !important; border: none !important; }
        p {
            margin: 0.3em 0;
            padding: 0;
            line-height: 1.5;
            text-align: justify;
        }
        img {
            max-width: 100%;
            height: auto;
        }
        .footer {
            position: fixed;
            bottom: -50px;
            left: 0;
            right: 0;
            text-align: center;
            font-size: 9pt;
            border-top: 1px solid #ccc;
            padding-top: 5px;
        }
        .orgao-principal {
            font-weight: bold;
            font-size: 12pt;
            margin-bottom: 2px;
            line-height: 1.1;
        }
        .orgao-secundario {
            font-size: 10pt;
            margin-bottom: 1px;
            line-height: 1.1;
        }
        .delegacia-info {
            margin-top: 3px;
            font-weight: bold;
            font-size: 11pt;
            line-height: 1.1;
        }
        .header table {
            margin-bottom: 0 !important;
        }
        .header td {
            padding: 0 5px !important;
        }
        .header img {
            width: 80px !important;
            height: 80px !important;
            margin-top: -3px !important;
            object-fit: contain;
        }
        table {
            border-collapse: collapse;
        }
        .assinatura-area, .assinatura-area table { page-break-inside: avoid !important; break-inside: avoid !important; }
        .assinatura-area { display: inline-block !important; width: 100% !important; }
    </style>
</head>
<body>
    <div class="header">
        <table style="width: 100%; border-collapse: collapse; margin-bottom: 0;">
            <tr>
                <td style="width: 80px; vertical-align: middle; text-align: center; padding: 0 5px;">
                    ' . ($image1Base64 ? '<img src="' . $image1Base64 . '" alt="Brasão PE">' : '') . '
                </td>
                <td style="vertical-align: middle; text-align: center; padding: 0 5px;">
                    <div class="orgao-principal">
                        POLÍCIA CIVIL DE PERNAMBUCO - PCPE
                    </div>
                    <div class="orgao-secundario">
                        DIRETORIA INTEGRADA DO INTERIOR 2 – 20ª DESEC
                    </div>
                    <div class="delegacia-info">
                        ' . $delegacia . ' – ' . $cidade . '/PE
                    </div>
                </td>
                <td style="width: 80px; vertical-align: middle; text-align: center; padding: 0 5px;">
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

        return PdfService::generatePdf($html, 'auto-constatacao-veicular-' . date('Y-m-d-His') . '.pdf');
    }
}
