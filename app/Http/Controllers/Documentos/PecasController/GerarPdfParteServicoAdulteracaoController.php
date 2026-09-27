<?php

namespace App\Http\Controllers\Documentos\PecasController;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\PdfService;

class GerarPdfParteServicoAdulteracaoController extends Controller
{
    /**
     * Gera o PDF a partir do HTML vindo do TinyMCE
     */
    public function gerarPdfParteServicoAdulteracao(Request $request)
    {
        $conteudo = $request->input('conteudo', $request->input('html', ''));
        $documentoNome = $request->input('documento_nome', 'PARTE DE SERVIÇO - ADULTERAÇÃO VEICULAR');

        if (empty($conteudo)) {
            return response()->json(['error' => 'Conteúdo HTML vazio para geração de PDF.'], 400);
        }

        // Remover BOM e caracteres inválidos
        $conteudo = PdfService::cleanContent($conteudo);

        // Converter imagens para base64
        $image1Base64 = PdfService::imageToBase64(public_path('images/b_PE.jpg'));
        $image2Base64 = PdfService::imageToBase64(public_path('images/b_PCPE.png'));

        $delegacia = !empty($request->input('delegacia')) ? mb_strtoupper($request->input('delegacia')) : 'DELEGACIA DE POLÍCIA DA 167ª CIRCUNSCRIÇÃO';
        $cidade = !empty($request->input('cidade')) ? mb_strtoupper($request->input('cidade')) : 'AFOGADOS DA INGAZEIRA';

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
    <div class="content">' . $conteudo . '</div>
</body>
</html>';

        return PdfService::generatePdf($html, 'parte-servico-adulteracao-' . date('Y-m-d-His') . '.pdf');
    }

    /**
     * Gera e realiza o download do documento em formato Word (.docx / .doc)
     */
    public function gerarDocxParteServicoAdulteracao(Request $request)
    {
        $conteudo = $request->input('conteudo', $request->input('html', ''));
        if (empty($conteudo)) {
            return response()->json(['error' => 'Conteúdo HTML vazio para geração de Word.'], 400);
        }

        // Tratar imagens e layout especificamente para o Microsoft Word
        // 1. Substituir quebras de página CSS por quebra nativa MSO Word
        $conteudoWord = str_replace(
            ['page-break-before: always;', 'page-break-before:always;'],
            'page-break-before: always; mso-break-type: page-break;',
            $conteudo
        );

        // 2. Reduzir a altura máxima das imagens no Word para não estourar a página 2 (Word tem margens de célula maiores)
        $conteudoWord = preg_replace('/max-height:\s*305px/i', 'max-height: 230px', $conteudoWord);
        $conteudoWord = preg_replace('/height:\s*305px/i', 'height: 230px', $conteudoWord);

        $image1Base64 = PdfService::imageToBase64(public_path('images/b_PE.jpg'));
        $image2Base64 = PdfService::imageToBase64(public_path('images/b_PCPE.png'));

        $delegacia = !empty($request->input('delegacia')) ? mb_strtoupper($request->input('delegacia')) : 'DELEGACIA DE POLÍCIA DA 167ª CIRCUNSCRIÇÃO';
        $cidade = !empty($request->input('cidade')) ? mb_strtoupper($request->input('cidade')) : 'AFOGADOS DA INGAZEIRA';

        $htmlWord = '<html xmlns:o="urn:schemas-microsoft-com:office:office"
xmlns:w="urn:schemas-microsoft-com:office:word"
xmlns:m="http://schemas.microsoft.com/office/2004/12/omml"
xmlns="http://www.w3.org/TR/REC-html40">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <title>PARTE DE SERVIÇO - ADULTERAÇÃO VEICULAR</title>
    <!--[if gte mso 9]>
    <xml>
        <w:WordDocument>
            <w:View>Print</w:View>
            <w:Zoom>100</w:Zoom>
            <w:DoNotOptimizeForCustomXSL/>
            <w:Compatibility>
                <w:BreakWrappedTables/>
                <w:SnapToGridInCell/>
                <w:WrapTextWithPunct/>
                <w:UseAsianBreakRules/>
                <w:DontGrowAutofit/>
            </w:Compatibility>
        </w:WordDocument>
    </xml>
    <![endif]-->
    <style>
        @page WordSection1 {
            size: 210mm 297mm;
            margin: 15mm 15mm 15mm 15mm;
            mso-header-margin: 35.4pt;
            mso-footer-margin: 35.4pt;
            mso-paper-source: 0;
        }
        div.WordSection1 {
            page: WordSection1;
        }
        body {
            font-family: Arial, sans-serif;
            font-size: 10.5pt;
            line-height: 1.35;
            color: #000000;
        }
        table {
            border-collapse: collapse;
            mso-table-lspace: 0pt;
            mso-table-rspace: 0pt;
        }
        td {
            padding: 2px 4px;
        }
        p {
            margin-top: 3pt;
            margin-bottom: 3pt;
            text-align: justify;
        }
        img {
            max-width: 100%;
        }
        .page-break {
            page-break-before: always;
            mso-break-type: page-break;
        }
    </style>
</head>
<body>
<div class="WordSection1">
    <!-- CABEÇALHO OFICIAL COM BRASÕES -->
    <table border="0" cellspacing="0" cellpadding="0" style="width: 100%; margin-bottom: 15px;">
        <tr>
            <td style="width: 80px; text-align: center; vertical-align: middle;">
                ' . ($image1Base64 ? '<img src="' . $image1Base64 . '" width="70" height="70" style="width:70px;height:70px;" alt="PE">' : '') . '
            </td>
            <td style="text-align: center; vertical-align: middle; padding: 0 10px;">
                <div style="font-weight: bold; font-size: 12pt; color: #000;">POLÍCIA CIVIL DE PERNAMBUCO - PCPE</div>
                <div style="font-size: 10pt; color: #333;">DIRETORIA INTEGRADA DO INTERIOR 2 – 20ª DESEC</div>
                <div style="font-weight: bold; font-size: 11pt; color: #000; margin-top: 2px;">' . $delegacia . ' – ' . $cidade . '/PE</div>
            </td>
            <td style="width: 80px; text-align: center; vertical-align: middle;">
                ' . ($image2Base64 ? '<img src="' . $image2Base64 . '" width="70" height="70" style="width:70px;height:70px;" alt="PCPE">' : '') . '
            </td>
        </tr>
    </table>
    <hr style="border: none; border-top: 1px solid #000; margin-bottom: 15px;">

    <!-- CONTEÚDO DO DOCUMENTO -->
    <div>
        ' . $conteudoWord . '
    </div>
</div>
</body>
</html>';

        $filename = 'parte-servico-adulteracao-' . date('Y-m-d-His') . '.doc';

        return response($htmlWord, 200, [
            'Content-Type' => 'application/msword; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Cache-Control' => 'no-cache, no-store, must-revalidate',
            'Pragma' => 'no-cache',
            'Expires' => '0'
        ]);
    }
}
