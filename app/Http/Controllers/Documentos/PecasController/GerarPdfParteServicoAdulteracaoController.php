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
        $html = $request->input('html', '');
        $documentoNome = $request->input('documento_nome', 'PARTE DE SERVICO - ADULTERACAO VEICULAR');

        if (empty($html)) {
            return response()->json(['error' => 'Conteúdo HTML vazio para geração de PDF.'], 400);
        }

        // Sanitização e formatação pré-PDF
        $htmlCompleto = "
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset='utf-8'>
            <title>{$documentoNome}</title>
            <style>
                @page {
                    margin: 15mm 15mm 15mm 15mm;
                }
                body {
                    font-family: 'DejaVu Sans', sans-serif, Arial;
                    font-size: 11pt;
                    color: #000;
                    line-height: 1.5;
                }
                table {
                    border-collapse: collapse;
                    width: 100%;
                }
                img {
                    max-width: 100%;
                }
                .text-center {
                    text-align: center !important;
                }
            </style>
        </head>
        <body>
            {$html}
        </body>
        </html>
        ";

        return PdfService::generatePdf($htmlCompleto, $documentoNome . '.pdf');
    }
}
