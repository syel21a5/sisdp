<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Documentos\OitivasController\GerarDeclaracaoController;
use App\Http\Controllers\Documentos\OitivasController\GerarDepoimentoController;
use App\Http\Controllers\Documentos\OitivasController\GerarInterrogatorioController;
use App\Http\Controllers\Documentos\intimacao\GerarIntimacaoEditorController;

Route::middleware(['auth', 'permission:oitivas'])->group(function () {

    // ✅ ROTAS PARA GERAR PDFs
    Route::post('/termo-de-declaracao', [GerarDeclaracaoController::class, 'gerarPdfDeclaracao'])->name('termo.declaracao.pdf');
    Route::post('/termo-de-depoimento', [GerarDepoimentoController::class, 'gerarPdfDepoimento'])->name('gerar.pdf.depoimento');
    Route::post('/termo-de-interrogatorio', [GerarInterrogatorioController::class, 'gerarPdfInterrogatorio'])->name('gerar.interrogatorio');

    // ✅ ROTA POST EXCLUSIVA PARA GERAR O PDF DA INTIMAÇÃO (SEM CONFLITAR COM O EDITOR)
    Route::post('/intimacao-pdf', [GerarIntimacaoEditorController::class, 'gerarPdfIntimacao'])->name('intimacao.pdf');

    // =============================================
    // ROTAS GET PARA VISUALIZAÇÃO/EDIÇÃO - PADRONIZADAS
    // =============================================
    
    // Função auxiliar para processar dados de Oitivas
    $processarOitiva = function($dados, $view) {
        $dadosArray = [];
        if ($dados) {
            // Suporte a UUID (Cache) ou Base64 (Antigo)
            if (preg_match('/^[a-f\d]{8}(-[a-f\d]{4}){3}-[a-f\d]{12}$/i', $dados)) {
                $dadosArray = \Illuminate\Support\Facades\Cache::get('doc_sessao_' . $dados, []);
            } else {
                try {
                    $dadosArray = json_decode(base64_decode($dados), true) ?? [];
                } catch (\Exception $e) { $dadosArray = []; }
            }
        }
        return view($view, compact('dadosArray'));
    };

    Route::get('/interrogatorio/{dados?}', function($dados = null) use ($processarOitiva) {
        return $processarOitiva($dados, 'oitivas.Termo_de_Interrogatorio');
    })->name('interrogatorio');

    Route::get('/interrogatorio-autor1apfd/{dados?}', function($dados = null) use ($processarOitiva) {
        return $processarOitiva($dados, 'oitivas.Termo_de_Interrogatorio');
    });

    Route::get('/declaracao/{dados?}', function($dados = null) use ($processarOitiva) {
        return $processarOitiva($dados, 'oitivas.Termo_de_Declaracao');
    })->name('declaracao');

    Route::get('/depoimento/{dados?}', function($dados = null) use ($processarOitiva) {
        return $processarOitiva($dados, 'oitivas.Termo_de_Depoimento');
    })->name('depoimento');

    // ✅ ROTA HÍBRIDA (GET E POST) PARA EDITOR DE INTIMAÇÃO LIMPO (SEM URL GIGANTE)
    Route::match(['get', 'post'], '/intimacao/{dados?}', function(\Illuminate\Http\Request $request, $dados = null) use ($processarOitiva) {
        if ($request->isMethod('post')) {
            $dadosArray = $request->all();
            return view('intimacao.intimacao_editor', compact('dadosArray'));
        }
        return $processarOitiva($dados, 'intimacao.intimacao_editor');
    })->name('intimacao.editor');

});
