<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Symfony\Component\Process\Process;
use Symfony\Component\Process\Exception\ProcessFailedException;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use ZipArchive;

class InfopolController extends Controller
{
    private $pythonCommand;
    private $scriptPath;
    private $env;

    public function __construct()
    {
        $this->pythonCommand = PHP_OS_FAMILY === 'Windows' ? "C:\\Python313\\python.exe" : "python3";
        $this->scriptPath = base_path('scripts/python/baixar_boes.py');
        
        $this->env = getenv();
        $this->env['PYTHONUNBUFFERED'] = '1';
        $this->env['PYTHONIOENCODING'] = 'UTF-8';
        $this->env['PYTHONPATH'] = 'C:\\Users\\VGR\\AppData\\Roaming\\Python\\Python313\\site-packages';
    }

    private function resolveUserSession(): array
    {
        $userId = auth()->id() ?? 1;
        $jobId = 'user_' . $userId;
        $sessionDir = storage_path("app/public/infopol_sessions/{$jobId}");
        File::ensureDirectoryExists($sessionDir);
        $sessionFile = "{$sessionDir}/auth.json";
        return [$jobId, $sessionFile];
    }

    /**
     * Busca um BOE diretamente pelo número no Infopol e envia para extração.
     */
    public function buscarPorNumero(Request $request, \App\Services\BoeExtractorService $extractorService)
    {
        $request->validate([
            'boe' => 'required|string'
        ]);

        $boe = trim($request->boe);
        list($jobId, $sessionFile) = $this->resolveUserSession();

        $usuarioLimpo = preg_replace('/\D/', '', $request->usuario ?? '');
        $senha = $request->senha ?? '';

        $payload = [
            'action' => 'search_number',
            'nome' => $boe,
            'session_file' => $sessionFile,
            'usuario' => $usuarioLimpo,
            'senha' => $senha
        ];

        $motorUrl = env('MOTOR_URL', 'http://localhost:8001') . '/infopol-robot';

        $ch = curl_init($motorUrl);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 120);

        $response = curl_exec($ch);
        $error = curl_error($ch);
        curl_close($ch);

        if ($error) {
            return response()->json(['success' => false, 'message' => 'Erro ao conectar ao motor do Infopol: ' . $error], 500);
        }

        $lines = explode("\n", trim($response));
        $textoBoe = null;
        $mensagemErro = 'Não foi possível obter o conteúdo do BOE no Infopol.';

        foreach ($lines as $line) {
            $line = trim($line);
            if (!$line) continue;
            $data = json_decode($line, true);
            if ($data) {
                if (!empty($data['success']) && ($data['status'] ?? '') === 'success_extracted') {
                    $textoBoe = $data['data']['texto'] ?? null;
                } elseif (!empty($data['message'])) {
                    $mensagemErro = $data['message'];
                }
            }
        }

        if (empty($textoBoe)) {
            return response()->json(['success' => false, 'message' => $mensagemErro], 404);
        }

        $usarIA = strtolower((string) $request->input('motor', 'nativo')) === 'ia';
        $dadosExtraidos = null;

        if ($usarIA) {
            $aiService = app(\App\Services\AiService::class);
            $dadosIA = $aiService->extrairDados($textoBoe);
            if (is_array($dadosIA) && !empty($dadosIA)) {
                $dadosExtraidos = $extractorService->normalizarDadosExtraidos($dadosIA, $textoBoe);
                $dadosExtraidos['texto_raw'] = $textoBoe;

                // Salva no cache de IA e APFD para reaproveitamento imediato
                $cacheDir = storage_path('app/boe_cache');
                if (!file_exists($cacheDir)) {
                    mkdir($cacheDir, 0755, true);
                }
                $boeKey = preg_replace('/[^A-Za-z0-9]/', '', $dadosExtraidos['boe'] ?: $boe);
                if ($boeKey) {
                    file_put_contents($cacheDir . "/boe_pcpe_{$boeKey}_ia.json", json_encode($dadosExtraidos, JSON_UNESCAPED_UNICODE));
                }
            }
        }

        if (!$dadosExtraidos) {
            $subRequest = new Request(['textoBOE' => $textoBoe, 'tipo' => 'texto_pc', 'tipo_bo' => 'PC']);
            $result = $extractorService->extract($subRequest, 'apfd');

            if (!($result['success'] ?? false)) {
                return response()->json($result, $result['status'] ?? 500);
            }
            $dadosExtraidos = $result['dados'];
        }

        $registroExistenteId = null;
        $registrosExistentes = [];
        if (!empty($dadosExtraidos['boe'])) {
            $registrosExistentes = \Illuminate\Support\Facades\DB::table('cadprincipal')
                ->where('BOE', $dadosExtraidos['boe'])
                ->orderByDesc('id')
                ->get(['id', 'ip', 'data'])
                ->toArray();
            if (!empty($registrosExistentes)) {
                $registroExistenteId = $registrosExistentes[0]->id;
            }
        }

        return response()->json([
            'success' => true,
            'dados' => $dadosExtraidos,
            'celulares' => $dadosExtraidos['celulares'] ?? [],
            'veiculos' => $dadosExtraidos['veiculos'] ?? [],
            'registroExistenteId' => $registroExistenteId,
            'registrosExistentes' => $registrosExistentes,
        ]);
    }

    public function index()
    {
        list($jobId, $sessionFile) = $this->resolveUserSession();
        $sessaoAtiva = false;
        
        if (File::exists($sessionFile) && File::size($sessionFile) > 10) {
            // Considera ativa se o arquivo de autenticação existe e tem menos de 12h
            $mtime = File::lastModified($sessionFile);
            if ((time() - $mtime) < 43200) {
                $sessaoAtiva = true;
            }
        }

        return view('infopol.index', compact('sessaoAtiva'));
    }

    /**
     * Tenta realizar o login e salvar a sessão (auth state).
     */
    public function conectar(Request $request)
    {
        $request->validate([
            'usuario' => 'required',
            'senha' => 'required'
        ]);

        list($jobId, $sessionFile) = $this->resolveUserSession();
        File::ensureDirectoryExists(dirname($sessionFile));

        // Sanitiza CPF (remove pontos e traço, deixando apenas os 11 dígitos que o Infopol aceita)
        $usuarioLimpo = preg_replace('/\D/', '', $request->usuario);

        $payload = [
            'action' => 'login',
            'session_file' => $sessionFile,
            'usuario' => $usuarioLimpo,
            'senha' => $request->senha
        ];

        return $this->streamPythonExecution($payload, $jobId);
    }

    /**
     * Encerra a sessão ativa no servidor.
     */
    public function desconectar()
    {
        list($jobId, $sessionFile) = $this->resolveUserSession();
        if (File::exists($sessionFile)) {
            File::delete($sessionFile);
        }
        return response()->json(['success' => true]);
    }

    /**
     * Realiza a busca e retorna a lista de BOEs (JSON).
     */
    public function buscar(Request $request)
    {
        $request->validate([
            'nome' => 'required|string'
        ]);

        list($jobId, $sessionFile) = $this->resolveUserSession();
        
        $usuarioLimpo = preg_replace('/\D/', '', $request->usuario ?? '');
        $senha = $request->senha ?? '';

        if (!File::exists($sessionFile) || File::size($sessionFile) < 10) {
            if (!empty($usuarioLimpo) && !empty($senha)) {
                File::ensureDirectoryExists(dirname($sessionFile));
            } else {
                return response()->json(['success' => false, 'message' => 'Sessão SDS não encontrada ou expirada. Informe a senha para conectar.', 'status' => 'expired'], 401);
            }
        }

        $searchJobId = $request->jobId ?? $jobId;

        $payload = [
            'action' => 'search',
            'nome' => $request->nome,
            'inicio' => $request->inicio ?? '',
            'fim' => $request->fim ?? '',
            'delegacia' => $request->delegacia ?? '',
            'envolvimento' => $request->envolvimento ?? '0',
            'session_file' => $sessionFile,
            'usuario' => $usuarioLimpo,
            'senha' => $senha,
            'job_id' => $searchJobId
        ];

        return $this->streamPythonExecution($payload, $searchJobId);
    }

    /**
     * Baixa os BOEs selecionados.
     */
    public function baixarSelecionados(Request $request)
    {
        $request->validate([
            'nome' => 'required|string',
            'indices' => 'required|string' // Ex: "0,1,5"
        ]);

        list($jobId, $sessionFile) = $this->resolveUserSession();
        $downloadJobId = $request->jobId ?? $jobId;
        $outputDir = storage_path("app/public/infopol_temp/{$downloadJobId}/PDFs");
        
        File::ensureDirectoryExists($outputDir);

        $usuarioLimpo = preg_replace('/\D/', '', $request->usuario ?? '');
        $senha = $request->senha ?? '';

        $payload = [
            'action' => 'download',
            'nome' => $request->nome,
            'inicio' => $request->inicio ?? '',
            'fim' => $request->fim ?? '',
            'indices' => $request->indices,
            'session_file' => $sessionFile,
            'output_dir' => $outputDir,
            'usuario' => $usuarioLimpo,
            'senha' => $senha
        ];

        return $this->streamPythonExecution($payload, $downloadJobId);
    }

    /**
     * Helper para executar o Python e realizar o streaming da saída.
     */
    private function streamPythonExecution(array $payload, ?string $jobId = null)
    {
        return response()->stream(function () use ($payload, $jobId) {
            try {
                $motorUrl = env('MOTOR_URL', 'http://localhost:8001') . '/infopol-robot';

                $ch = curl_init($motorUrl);
                curl_setopt($ch, CURLOPT_POST, 1);
                curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
                curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json', 'Accept: text/event-stream']);
                curl_setopt($ch, CURLOPT_WRITEFUNCTION, function($ch, $buffer) use ($jobId) {
                    if (strpos($buffer, '{') !== false) {
                        $lines = explode("\n", $buffer);
                        foreach($lines as $line) {
                            $line = trim($line);
                            if ($line) {
                                $data = json_decode($line, true);
                                if ($data) {
                                    if (($data['status'] ?? '') === 'finished' && $jobId) {
                                        $data['download_url'] = route('infopol.download', ['jobId' => $jobId]);
                                    }
                                    echo json_encode($data) . "\n";
                                }
                            }
                        }
                    }
                    if (ob_get_level() > 0) ob_flush();
                    flush();
                    return strlen($buffer);
                });
                
                curl_exec($ch);
                
                if(curl_errno($ch)) {
                    $errorMsg = curl_error($ch);
                    echo json_encode(['success' => false, 'message' => "Erro de conexão com Motor Python: " . $errorMsg, 'status' => 'error']) . "\n";
                }
                
                curl_close($ch);

            } catch (\Exception $e) {
                echo json_encode(['success' => false, 'message' => $e->getMessage(), 'status' => 'error']) . "\n";
            }
        }, 200, [
            'Content-Type' => 'text/event-stream',
            'Cache-Control' => 'no-cache',
            'X-Accel-Buffering' => 'no',
        ]);
    }

    public function cancelar(Request $request)
    {
        $jobId = $request->jobId;
        if (!$jobId) {
            return response()->json(['success' => false, 'message' => 'JobId não informado.']);
        }
        
        try {
            $motorUrl = env('MOTOR_URL', 'http://localhost:8001') . "/cancel-robot-job/{$jobId}";
            $ch = curl_init($motorUrl);
            curl_setopt($ch, CURLOPT_POST, 1);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_TIMEOUT, 3);
            $res = curl_exec($ch);
            curl_close($ch);
            return response()->json(['success' => true, 'message' => 'Processo cancelado no motor.']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    public function download($jobId)
    {
        $baseDir = storage_path('app/public/infopol_temp');
        $jobRootDir = $baseDir . DIRECTORY_SEPARATOR . $jobId;
        $pdfDir = $jobRootDir . DIRECTORY_SEPARATOR . 'PDFs';
        $zipPath = $jobRootDir . DIRECTORY_SEPARATOR . "extracao_{$jobId}.zip";

        if (!File::exists($pdfDir)) {
            return abort(404, "Arquivos não encontrados.");
        }

        $files = File::files($pdfDir);
        $zip = new ZipArchive;
        if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) === TRUE) {
            foreach ($files as $file) {
                if ($file->isFile()) {
                    $zip->addFile($file->getPathname(), $file->getFilename());
                }
            }
            $zip->close();
        }

        return response()->download($zipPath, "BOEs_{$jobId}.zip")->deleteFileAfterSend(true);
    }

    public function screenshot($jobId, $filename)
    {
        $path = storage_path("app/public/infopol_temp/{$jobId}/{$filename}");
        return File::exists($path) ? response()->file($path) : abort(404);
    }
}
