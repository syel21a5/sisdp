<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use App\Services\PdfService;
use App\Services\NumeroOficioService;
use Carbon\Carbon;

class EditorIaController extends Controller
{
    /**
     * Exibe o Editor Oficial de Peças do Sisdepol (padrão idêntico aos formulários tradicionais).
     */
    public function exibirEditor($dados = null)
    {
        $dados = $dados ?: request('dados');
        $dadosArray = [];

        if ($dados) {
            // 1. Tenta recuperar do Cache por UUID
            if (strlen($dados) === 36 || str_starts_with($dados, 'session_')) {
                $key = str_replace('session_', '', $dados);
                $cached = Cache::get('doc_sessao_' . $key);
                if (is_array($cached)) {
                    $dadosArray = $cached;
                }
            }

            // 2. Fallback: Base64 ou JSON direto
            if (empty($dadosArray)) {
                try {
                    $decoded = json_decode($dados, true);
                    if (!is_array($decoded)) {
                        $decoded = json_decode(base64_decode($dados), true);
                    }
                    if (is_array($decoded)) {
                        $dadosArray = $decoded;
                    }
                } catch (\Exception $e) {
                    $dadosArray = [];
                }
            }
        }

        $titulo = $dadosArray['titulo'] ?? 'Termo Policial';
        $conteudo = $dadosArray['conteudo'] ?? '<p>Nenhum conteúdo gerado.</p>';
        $numeroOficio = $dadosArray['numero_oficio'] ?? null;

        return view('documentos.editor_ia', compact('dadosArray', 'titulo', 'conteudo', 'numeroOficio'));
    }

    /**
     * Gera o PDF oficial do documento (layout idêntico aos laudos e termos do Sisdepol).
     */
    public function gerarPdf(Request $request)
    {
        $dados = $request->all();

        $conteudoHtml = PdfService::cleanContent($dados['conteudo'] ?? '');
        $delegacia = $dados['delegacia'] ?? '167ª Circunscrição Policial';
        $cidade = $dados['cidade'] ?? 'Afogados da Ingazeira';
        $titulo = $dados['titulo'] ?? 'Documento Policial';

        // Imagens oficiais PCPE e Pernambuco
        $image1Base64 = PdfService::imageToBase64(public_path('images/b_PE.jpg'));
        $image2Base64 = PdfService::imageToBase64(public_path('images/b_PCPE.png'));

        $textoRodape = '
        <div style="line-height: 1.4;">
            RUA VALDEVINO JOSÉ PRAXEDES, nº S/N, MANOELA VALADARES, AFOGADOS DA INGAZEIRA-PE<br>
            Telefone: (87) 3838-8777 | (87) 3838-8778 | (87) 3838-8780
        </div>';

        $html = '<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>' . htmlspecialchars($titulo) . '</title>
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
            bottom: -40px;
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
            width: 100%;
            border-collapse: collapse;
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
        .assinatura-area, .assinatura-area table {
            page-break-inside: avoid !important;
            break-inside: avoid !important;
        }
    </style>
</head>
<body>
    <div class="header">
        <table>
            <tr>
                <td style="width: 85px; vertical-align: middle; text-align: center; padding: 0 5px;">
                    ' . ($image1Base64 ? '<img src="' . $image1Base64 . '" alt="Brasão PE">' : '') . '
                </td>
                <td style="vertical-align: middle; text-align: center; padding: 0 5px;">
                    <div class="orgao-principal">POLÍCIA CIVIL DE PERNAMBUCO - PCPE</div>
                    <div class="orgao-secundario">Diretoria Integrada do Interior - 2 da Polícia Civil – DINTER - 2</div>
                    <div class="orgao-secundario">Gerência de Controle Operacional do Interior - 2 – GCOI - 2</div>
                    <div class="orgao-secundario">20ª Delegacia Seccional de Polícia – Afogados da Ingazeira – 20ª DESEC</div>
                    <div class="delegacia-info">' . htmlspecialchars($delegacia) . ' – ' . htmlspecialchars($cidade) . '</div>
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

    <div class="content">
        ' . $conteudoHtml . '
    </div>
</body>
</html>';

        return PdfService::generatePdf($html, 'documento-' . date('Y-m-d-His') . '.pdf');
    }
}
