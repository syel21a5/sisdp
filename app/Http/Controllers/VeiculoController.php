<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use App\Exports\VeiculoExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class VeiculoController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $perms = $user->permissions ?? [];
        if (isset($perms['menu_lateral']) && !$perms['menu_lateral']) {
            return redirect()->route('geral')->with('error', 'Acesso ao menu lateral desabilitado para seu usuário.');
        }
        if (isset($perms['apreensao']) && !$perms['apreensao']) {
            return redirect()->route('geral')->with('error', 'Você não tem permissão para acessar Apreensão.');
        }
        if (isset($perms['veiculo']) && !$perms['veiculo']) {
            return redirect()->route('geral')->with('error', 'Você não tem permissão para acessar Veículos.');
        }
        return view('wf_veiculo', [
            'userId' => Auth::id(),
            'isAdmin' => Auth::id() == 4,
            'canVerificarSei' => isset($perms['verificar_sei']) ? $perms['verificar_sei'] : true,
            'verApenasProrias' => isset($perms['ver_apenas_proprias']) ? $perms['ver_apenas_proprias'] : false
        ]);
    }

    public function pesquisar(Request $request)
    {
        // Validação ajustada para GET com suporte a filtro de status
        $request->validate([
            'filtro' => 'sometimes|in:pessoa,boe,sei,placa,chassi',
            'termo' => 'sometimes|nullable|string|max:100',
            'status' => 'sometimes|nullable|string|max:50'
        ]);

        $filtro = $request->filtro ?? 'pessoa';
        $termo = trim($request->termo ?? '');
        $statusFiltro = trim($request->status ?? '');

        $userId = Auth::id();
        if (!$userId) {
            return response()->json([
                'success' => false,
                'message' => 'Usuário não autenticado'
            ], 401);
        }

        $query = DB::table('cadveiculo')
            ->leftJoin('usuario', 'cadveiculo.user_id', '=', 'usuario.id');

        $user = Auth::user();
        $perms = $user->permissions ?? [];
        $verApenas = isset($perms['ver_apenas_proprias']) ? $perms['ver_apenas_proprias'] : false;
        
        if ($verApenas && $userId != 4) {
            $query->where('cadveiculo.user_id', $userId);
        }

        // Filtro por Status
        if (!empty($statusFiltro) && strtoupper($statusFiltro) !== 'TODOS' && strpos($statusFiltro, '[object') === false) {
            $stUpper = strtoupper($statusFiltro);
            if ($stUpper === 'DEVOLVIDO') {
                $query->whereIn('cadveiculo.status', ['DEVOLVIDO', 'RESTITUIDO', 'RESTITUÍDO']);
            } elseif ($stUpper === 'APREENDIDO') {
                $query->whereIn('cadveiculo.status', ['APREENDIDO', 'EM PERÍCIA', 'EM PERICIA']);
            } else {
                $query->where('cadveiculo.status', $stUpper);
            }
        }

        // Filtro textual opcional resiliente
        if (!empty($termo)) {
            if ($filtro === 'placa') {
                $placaLimpa = str_replace(['-', ' '], '', $termo);
                $query->where(function($q) use ($termo, $placaLimpa) {
                    $q->where('cadveiculo.placa', 'LIKE', "%{$termo}%")
                      ->orWhereRaw("REPLACE(REPLACE(cadveiculo.placa, '-', ''), ' ', '') LIKE ?", ["%{$placaLimpa}%"]);
                });
            } elseif ($filtro === 'boe') {
                $boeLimpo = preg_replace('/[^A-Za-z0-9]/', '', $termo);
                $query->where(function($q) use ($termo, $boeLimpo) {
                    $q->where('cadveiculo.boe', 'LIKE', "%{$termo}%")
                      ->orWhereRaw("REPLACE(REPLACE(REPLACE(cadveiculo.boe, '-', ''), ' ', ''), '.', '') LIKE ?", ["%{$boeLimpo}%"]);
                });
            } elseif ($filtro === 'sei') {
                $seiLimpo = preg_replace('/[^0-9]/', '', $termo);
                $query->where(function($q) use ($termo, $seiLimpo) {
                    $q->where('cadveiculo.sei', 'LIKE', "%{$termo}%");
                    if (strlen($seiLimpo) > 4) {
                        $q->orWhereRaw("REPLACE(REPLACE(REPLACE(cadveiculo.sei, '.', ''), '/', ''), '-', '') LIKE ?", ["%{$seiLimpo}%"]);
                    }
                });
            } else {
                $query->where("cadveiculo.{$filtro}", 'LIKE', "%{$termo}%");
            }
        }

        $registros = $query->orderBy('cadveiculo.data', 'desc')
            ->get([
                'cadveiculo.id', 'cadveiculo.data', 'cadveiculo.ip', 'cadveiculo.boe', 
                'cadveiculo.pessoa', 'cadveiculo.veiculo', 'cadveiculo.placa', 
                'cadveiculo.chassi', 'cadveiculo.sei', 'cadveiculo.status',
                'cadveiculo.user_id', 'usuario.nome as responsavel'
            ]);

        return response()->json([
            'success' => true,
            'data' => $registros
        ]);
    }

    public function ultimos()
    {
        try {
            $userId = Auth::id();
            if (!$userId) {
                return response()->json([
                    'success' => false,
                    'message' => 'Usuário não autenticado'
                ], 401);
            }

            $query = DB::table('cadveiculo')
                ->leftJoin('usuario', 'cadveiculo.user_id', '=', 'usuario.id');

            $user = Auth::user();
            $perms = $user->permissions ?? [];
            $verApenas = isset($perms['ver_apenas_proprias']) ? $perms['ver_apenas_proprias'] : false;
            
            if ($verApenas && $userId != 4) {
                $query->where('cadveiculo.user_id', $userId);
            }

            // Usar ordenação por ID para evitar erro se não existir created_at
            $registros = $query->orderBy('cadveiculo.id', 'desc')
                ->limit(5)
                ->get([
                    'cadveiculo.id', 'cadveiculo.data', 'cadveiculo.ip', 'cadveiculo.boe', 
                    'cadveiculo.pessoa', 'cadveiculo.veiculo', 'cadveiculo.placa', 
                    'cadveiculo.chassi', 'cadveiculo.sei', 'cadveiculo.status',
                    'cadveiculo.user_id', 'usuario.nome as responsavel'
                ]);

            return response()->json([
                'success' => true,
                'data' => $registros
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao carregar últimos veículos',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function buscar($id)
    {
        $userId = Auth::id();
        if (!$userId) {
            return response()->json([
                'success' => false,
                'message' => 'Usuário não autenticado'
            ], 401);
        }

        $query = DB::table('cadveiculo')
            ->leftJoin('usuario', 'cadveiculo.user_id', '=', 'usuario.id')
            ->where('cadveiculo.id', $id)
            ->select('cadveiculo.*', 'usuario.nome as responsavel');

        $registro = $query->first();

        if (!$registro) {
            return response()->json([
                'success' => false,
                'message' => 'Veículo não encontrado'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $registro
        ]);
    }

    public function salvar(Request $request)
    {
        $validated = $request->validate([
            'data' => 'required|string',
            'ip' => 'nullable|string|max:20',
            'boe' => 'required|string|max:20',
            'pessoa' => 'nullable|string|max:100',
            'veiculo' => 'nullable|string|max:150',
            'placa' => 'nullable|string|max:30',
            'chassi' => 'nullable|string|max:30',
            'sei' => 'nullable|string|max:30',
            'status' => 'nullable|string|max:30'
        ], [
            'data.required' => 'O campo Data é obrigatório',
            'boe.required' => 'O campo BOE é obrigatório',
            'boe.unique' => 'Já existe um registro com este BOE'
        ]);

        try {
            $data = null;
            if ($request->data) {
                $data = $this->formatarDataInput($request->data);
                if (!$data) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Data inválida'
                    ], 422);
                }
            }

            $userId = Auth::id();
            if (!$userId) {
                return response()->json([
                    'success' => false,
                    'message' => 'Usuário não autenticado'
                ], 401);
            }

            // Garantir limites para evitar erro de truncamento no banco
            $veiculoVal = $this->limitarString($request->veiculo, 150);
            $placaVal = $this->limitarString($request->placa, 30);
            $chassiVal = $this->limitarString($request->chassi, 30);
            $seiVal = $this->limitarString($request->sei, 30);
            
            // Normalização inteligente de status sinônimos
            $statusUpper = strtoupper(trim($request->status ?? ''));
            if (in_array($statusUpper, ['RESTITUIDO', 'RESTITUÍDO'])) {
                $statusVal = 'DEVOLVIDO';
            } elseif (in_array($statusUpper, ['EM PERÍCIA', 'EM PERICIA'])) {
                $statusVal = 'APREENDIDO';
            } else {
                $statusVal = $this->limitarString($request->status, 30);
            }

            // Blindagem 1: Anti-Duplicação por Processo SEI
            $seiLimpo = trim($request->sei ?? '');
            if (!empty($seiLimpo)) {
                $seiExistente = DB::table('cadveiculo')
                    ->where('sei', $seiLimpo)
                    ->first();
                if ($seiExistente) {
                    $descPlaca = !empty($seiExistente->placa) ? "placa {$seiExistente->placa}" : "veículo ID {$seiExistente->id}";
                    return response()->json([
                        'success' => false,
                        'message' => "Já existe um veículo cadastrado com este Processo SEI ({$seiLimpo})! Pertence ao registro do {$descPlaca} (BOE: {$seiExistente->boe}, Responsável: {$seiExistente->pessoa})."
                    ], 422);
                }
            }

            // Blindagem 2: Anti-Duplicação por BOE + Placa
            $boeLimpo = trim($request->boe ?? '');
            $placaLimpa = trim($request->placa ?? '');
            $placaUpper = strtoupper($placaLimpa);
            $placasIgnoradas = ['SEM PLACA', 'SEM PLACAS', 'NAO INFORMADO', 'NÃO INFORMADO', 'SEM DADOS', 'INDEFINIDO', '-'];
            if (!empty($boeLimpo) && !empty($placaLimpa) && !in_array($placaUpper, $placasIgnoradas)) {
                $placaLimpaBusca = str_replace(['-', ' '], '', $placaUpper);
                $veicExistente = DB::table('cadveiculo')
                    ->where('boe', $boeLimpo)
                    ->where(function($q) use ($placaLimpa, $placaLimpaBusca) {
                        $q->where('placa', $placaLimpa)
                          ->orWhereRaw("REPLACE(REPLACE(UPPER(placa), '-', ''), ' ', '') = ?", [$placaLimpaBusca]);
                    })
                    ->first();
                if ($veicExistente) {
                    return response()->json([
                        'success' => false,
                        'message' => "Já existe um veículo cadastrado neste mesmo BOE ({$boeLimpo}) com a placa {$placaLimpa} (ID {$veicExistente->id})! Para alterar os dados, localize o veículo na tabela abaixo e clique em Editar."
                    ], 422);
                }
            }

            $id = DB::table('cadveiculo')->insertGetId([
                'user_id' => $userId,
                'data' => $data,
                'ip' => $request->ip,
                'boe' => $request->boe,
                'pessoa' => $request->pessoa,
                'veiculo' => $veiculoVal,
                'placa' => $placaVal,
                'chassi' => $chassiVal,
                'sei' => $seiVal,
                'status' => $statusVal,
                'created_at' => now(),
                'updated_at' => now()
            ]);

            // RESETAR TIMER DE INATIVIDADE
            $this->touchProcedure($request->boe);

            // Sincronizar com Apreensao do procedimento se solicitado
            $msgSinc = '';
            if ($request->input('sincronizar_apreensao') && $request->boe) {
                $syncRes = $this->executarSincronizacaoApreensao($request->boe, $veiculoVal, $placaVal, $chassiVal);
                if ($syncRes && ($syncRes['success'] ?? false)) {
                    $msgSinc = ' e sincronizado com a Apreensão do Procedimento';
                }
            }

            return response()->json([
                'success' => true,
                'message' => 'Veículo cadastrado com sucesso' . $msgSinc,
                'id' => $id
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao cadastrar veículo: ' . $e->getMessage()
            ], 500);
        }
    }

    public function atualizar(Request $request, $id)
    {
        $validated = $request->validate([
            'data' => 'required|string',
            'ip' => 'nullable|string|max:20',
            'boe' => 'required|string|max:20',
            'pessoa' => 'nullable|string|max:100',
            'veiculo' => 'nullable|string|max:150',
            'placa' => 'nullable|string|max:30',
            'chassi' => 'nullable|string|max:30',
            'sei' => 'nullable|string|max:30',
            'status' => 'nullable|string|max:30'
        ], [
            'data.required' => 'O campo Data é obrigatório',
            'boe.required' => 'O campo BOE é obrigatório',
            'boe.unique' => 'Já existe um registro com este BOE'
        ]);

        try {
            $userId = Auth::id();
            if (!$userId) {
                return response()->json([
                    'success' => false,
                    'message' => 'Usuário não autenticado'
                ], 401);
            }

            // Se não for administrador, verifica se o veículo pertence ao usuário
            if (Auth::id() != 4) {
                $veiculo = DB::table('cadveiculo')
                    ->where('id', $id)
                    ->where('user_id', $userId)
                    ->first();

                if (!$veiculo) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Veículo não encontrado ou você não tem permissão para editá-lo'
                    ], 404);
                }
            }

            $data = null;
            if ($request->data) {
                $data = $this->formatarDataInput($request->data);
                if (!$data) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Data inválida'
                    ], 422);
                }
            }

            $queryUpdate = DB::table('cadveiculo')->where('id', $id);
            if ($userId != 4) {
                $queryUpdate->where('user_id', $userId);
            }

            // Garantir limites para evitar erro de truncamento no banco
            $veiculoVal = $this->limitarString($request->veiculo, 150);
            $placaVal = $this->limitarString($request->placa, 30);
            $chassiVal = $this->limitarString($request->chassi, 30);
            $seiVal = $this->limitarString($request->sei, 30);
            
            // Normalização inteligente de status sinônimos
            $statusUpper = strtoupper(trim($request->status ?? ''));
            if (in_array($statusUpper, ['RESTITUIDO', 'RESTITUÍDO'])) {
                $statusVal = 'DEVOLVIDO';
            } elseif (in_array($statusUpper, ['EM PERÍCIA', 'EM PERICIA'])) {
                $statusVal = 'APREENDIDO';
            } else {
                $statusVal = $this->limitarString($request->status, 30);
            }

            // Blindagem 1: Anti-Duplicação por Processo SEI em Edição
            $seiLimpo = trim($request->sei ?? '');
            if (!empty($seiLimpo)) {
                $seiExistente = DB::table('cadveiculo')
                    ->where('sei', $seiLimpo)
                    ->where('id', '<>', $id)
                    ->first();
                if ($seiExistente) {
                    $descPlaca = !empty($seiExistente->placa) ? "placa {$seiExistente->placa}" : "veículo ID {$seiExistente->id}";
                    return response()->json([
                        'success' => false,
                        'message' => "Já existe outro veículo cadastrado com este Processo SEI ({$seiLimpo})! Pertence ao registro do {$descPlaca} (BOE: {$seiExistente->boe}, Responsável: {$seiExistente->pessoa})."
                    ], 422);
                }
            }

            // Blindagem 2: Anti-Duplicação por BOE + Placa em Edição
            $boeLimpo = trim($request->boe ?? '');
            $placaLimpa = trim($request->placa ?? '');
            $placaUpper = strtoupper($placaLimpa);
            $placasIgnoradas = ['SEM PLACA', 'SEM PLACAS', 'NAO INFORMADO', 'NÃO INFORMADO', 'SEM DADOS', 'INDEFINIDO', '-'];
            if (!empty($boeLimpo) && !empty($placaLimpa) && !in_array($placaUpper, $placasIgnoradas)) {
                $placaLimpaBusca = str_replace(['-', ' '], '', $placaUpper);
                $veicExistente = DB::table('cadveiculo')
                    ->where('id', '<>', $id)
                    ->where('boe', $boeLimpo)
                    ->where(function($q) use ($placaLimpa, $placaLimpaBusca) {
                        $q->where('placa', $placaLimpa)
                          ->orWhereRaw("REPLACE(REPLACE(UPPER(placa), '-', ''), ' ', '') = ?", [$placaLimpaBusca]);
                    })
                    ->first();
                if ($veicExistente) {
                    return response()->json([
                        'success' => false,
                        'message' => "Já existe outro veículo cadastrado com a placa {$placaLimpa} neste mesmo BOE ({$boeLimpo}) (ID {$veicExistente->id})!"
                    ], 422);
                }
            }

            $afetados = $queryUpdate->update([
                'data' => $data,
                'ip' => $request->ip,
                'boe' => $request->boe,
                'pessoa' => $request->pessoa,
                'veiculo' => $veiculoVal,
                'placa' => $placaVal,
                'chassi' => $chassiVal,
                'sei' => $seiVal,
                'status' => $statusVal,
                'updated_at' => now()
            ]);

            if ($afetados === 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'Veículo não encontrado ou sem alterações'
                ], 404);
            }

            // RESETAR TIMER DE INATIVIDADE
            $this->touchProcedure($request->boe);

            return response()->json([
                'success' => true,
                'message' => 'Veículo atualizado com sucesso'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao atualizar veículo: ' . $e->getMessage()
            ], 500);
        }
    }

    protected function formatarDataInput($valor)
    {
        try {
            return Carbon::createFromFormat('d/m/Y', $valor)->format('Y-m-d');
        } catch (\Exception $e) {
            try {
                return Carbon::createFromFormat('Y-m-d', $valor)->format('Y-m-d');
            } catch (\Exception $e2) {
                return null;
            }
        }
    }

    private function limitarString($valor, $limite)
    {
        if ($valor === null)
            return null;
        $valor = (string) $valor;
        if (function_exists('mb_substr')) {
            return mb_strlen($valor) > $limite ? mb_substr($valor, 0, $limite) : $valor;
        }
        return strlen($valor) > $limite ? substr($valor, 0, $limite) : $valor;
    }

    public function excluir($id)
    {
        try {
            $userId = Auth::id();
            if (!$userId) {
                return response()->json([
                    'success' => false,
                    'message' => 'Usuário não autenticado'
                ], 401);
            }

            // Se não for administrador, verifica se o veículo pertence ao usuário
            if (Auth::id() != 4) {
                $veiculo = DB::table('cadveiculo')
                    ->where('id', $id)
                    ->where('user_id', $userId)
                    ->first();

                if (!$veiculo) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Veículo não encontrado ou você não tem permissão para excluí-lo'
                    ], 404);
                }
            }

            // Busca o BOE antes de deletar para poder dar o "touch"
            $veiculo = DB::table('cadveiculo')->where('id', $id)->first();
            $boe = $veiculo ? $veiculo->boe : null;

            $queryDelete = DB::table('cadveiculo')->where('id', $id);
            if ($userId != 4) {
                $queryDelete->where('user_id', $userId);
            }
            $deleted = $queryDelete->delete();

            if ($deleted) {
                // RESETAR TIMER DE INATIVIDADE
                if ($boe) $this->touchProcedure($boe);

                return response()->json([
                    'success' => true,
                    'message' => 'Veículo excluído com sucesso'
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'Veículo não encontrado'
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao excluir veículo: ' . $e->getMessage()
            ], 500);
        }
    }

    public function importarBoeTexto(Request $request, \App\Services\BoeExtractorService $extractorService)
    {
        $result = $extractorService->extract($request, 'veiculo');
        
        if (!($result['success'] ?? false)) {
            return response()->json($result, $result['status'] ?? 500);
        }

        return response()->json([
            'success' => true,
            'dados' => [
                'boe' => $result['dados']['boe'] ?? null,
                'ip' => $result['dados']['ip'] ?? null,
                'veiculos' => $result['dados']['veiculos'] ?? []
            ]
        ]);
    }

    public function controlePorStatus(Request $request)
    {
        $request->validate([
            'data_inicio' => 'sometimes|date_format:Y-m-d',
            'data_fim' => 'sometimes|date_format:Y-m-d'
        ]);

        $userId = Auth::id();
        if (!$userId) {
            return response()->json([
                'success' => false,
                'message' => 'Usuário não autenticado'
            ], 401);
        }

        $dataInicio = $request->data_inicio ? Carbon::parse($request->data_inicio) : null;
        $dataFim = $request->data_fim ? Carbon::parse($request->data_fim) : null;

        $query = DB::table('cadveiculo')
            ->leftJoin('usuario', 'cadveiculo.user_id', '=', 'usuario.id');

        $user = Auth::user();
        $perms = $user->permissions ?? [];
        $verApenas = isset($perms['ver_apenas_proprias']) ? $perms['ver_apenas_proprias'] : false;
        
        if ($verApenas && $userId != 4) {
            $query->where('cadveiculo.user_id', $userId);
        }

        // Buscar veículos por período apenas se informado
        if ($dataInicio && $dataFim) {
            $query->whereBetween('cadveiculo.data', [$dataInicio->format('Y-m-d'), $dataFim->format('Y-m-d')]);
        }

        $veiculos = $query->orderBy('cadveiculo.data', 'desc')
            ->get([
                'cadveiculo.id', 'cadveiculo.data', 'cadveiculo.ip', 'cadveiculo.boe', 
                'cadveiculo.pessoa', 'cadveiculo.veiculo', 'cadveiculo.placa', 
                'cadveiculo.chassi', 'cadveiculo.sei', 'cadveiculo.status',
                'cadveiculo.user_id', 'usuario.nome as responsavel'
            ]);

        return response()->json([
            'success' => true,
            'data' => $veiculos,
            'periodo' => [
                'inicio' => $dataInicio ? $dataInicio->format('d/m/Y') : 'Início',
                'fim' => $dataFim ? $dataFim->format('d/m/Y') : 'Hoje'
            ]
        ]);
    }

    public function exportarExcel(Request $request)
    {
        $request->validate([
            'data_inicio' => 'sometimes|nullable|date_format:Y-m-d',
            'data_fim'    => 'sometimes|nullable|date_format:Y-m-d',
            'status'      => 'sometimes|nullable|string|max:30',
        ]);

        $dataInicio = $request->data_inicio ?? null;
        $dataFim    = $request->data_fim    ?? null;
        $status     = $request->status      ?? null;

        $dtIn = $dataInicio ? str_replace('-', '', $dataInicio) : 'inicio';
        $dtFi = $dataFim ? str_replace('-', '', $dataFim) : 'hoje';
        $nomeArquivo = 'veiculos_' . $dtIn . '_' . $dtFi . '.xlsx';

        return Excel::download(new VeiculoExport($dataInicio, $dataFim, $status), $nomeArquivo);
    }

    public function exportarPdf(Request $request)
    {
        $request->validate([
            'data_inicio' => 'sometimes|nullable|date_format:Y-m-d',
            'data_fim'    => 'sometimes|nullable|date_format:Y-m-d',
            'status'      => 'sometimes|nullable|string|max:30',
        ]);

        $userId     = Auth::id();
        $dataInicio = $request->data_inicio ? Carbon::parse($request->data_inicio) : null;
        $dataFim    = $request->data_fim    ? Carbon::parse($request->data_fim)    : null;
        $status     = $request->status      ?? null;

        $query = DB::table('cadveiculo');
        
        $user = Auth::user();
        $perms = $user->permissions ?? [];
        $verApenas = isset($perms['ver_apenas_proprias']) ? $perms['ver_apenas_proprias'] : false;
        
        if ($verApenas && $userId != 4) {
            $query->where('user_id', $userId);
        }

        if ($dataInicio && $dataFim) {
            $query->whereBetween('data', [$dataInicio->format('Y-m-d'), $dataFim->format('Y-m-d')]);
        }
        
        if (!empty($status)) {
            $query->where('status', $status);
        }
        $registros = $query->orderBy('data', 'desc')
            ->get(['id', 'data', 'boe', 'sei', 'ip', 'pessoa', 'veiculo', 'placa', 'chassi', 'status']);

        $registros->transform(function ($r) {
            $r->data = $r->data ? Carbon::parse($r->data)->format('d/m/Y') : '';
            return $r;
        });

        $pdf = Pdf::loadView('exports.veiculo-pdf', [
            'registros'  => $registros,
            'dataInicio' => $dataInicio ? $dataInicio->format('d/m/Y') : 'Início',
            'dataFim'    => $dataFim ? $dataFim->format('d/m/Y') : 'Hoje',
            'status'     => $status,
            'geradoEm'   => now()->format('d/m/Y H:i'),
            'usuario'    => Auth::user()->name ?? 'Sistema',
        ])->setPaper('a4', 'landscape');

        $dtIn = $dataInicio ? $dataInicio->format('Ymd') : 'inicio';
        $dtFi = $dataFim ? $dataFim->format('Ymd') : 'hoje';
        $nomeArquivo = 'veiculos_' . $dtIn . '_' . $dtFi . '.pdf';
        return $pdf->download($nomeArquivo);
    }

    public function puxarDadosBoe($boe)
    {
        try {
            $boeLimpo = preg_replace('/[^A-Za-z0-9]/', '', $boe);
            if (!$boeLimpo) {
                return response()->json(['success' => false, 'message' => 'BOE inválido'], 400);
            }

            $dadosRetorno = [
                'boe' => $boe,
                'ip' => null,
                'data' => null,
                'data_formatada' => null,
                'pessoas' => [],
                'veiculos' => [],
                'apreensao_procedimento' => null,
                'origem' => 'cache'
            ];

            // 1. Consultar cadprincipal
            $principal = DB::table('cadprincipal')
                ->where('BOE', 'LIKE', '%' . $boeLimpo . '%')
                ->orWhere('BOE', $boe)
                ->first();

            if ($principal) {
                $dadosRetorno['ip'] = $principal->IP;
                $dadosRetorno['data'] = $principal->data;
                if ($principal->data) {
                    try {
                        $dadosRetorno['data_formatada'] = Carbon::parse($principal->data)->format('d/m/Y');
                    } catch (\Exception $e) {
                        $dadosRetorno['data_formatada'] = $principal->data;
                    }
                }
                $dadosRetorno['apreensao_procedimento'] = $principal->Apreensao;
            }

            // 2. Consultar Cache de Extração (apfd, ia, pm)
            $cacheDir = storage_path('app/boe_cache');
            $candidatos = [
                $cacheDir . "/boe_pcpe_{$boeLimpo}_apfd.json",
                $cacheDir . "/boe_pcpe_{$boeLimpo}_ia.json",
                $cacheDir . "/boe_pm_{$boeLimpo}_apfd.json",
                $cacheDir . "/boe_pm_{$boeLimpo}_ia.json",
            ];

            $cacheData = null;
            foreach ($candidatos as $c) {
                if (file_exists($c)) {
                    $cacheData = json_decode(file_get_contents($c), true);
                    if (is_array($cacheData)) break;
                }
            }

            $pessoas = [];
            if ($cacheData) {
                if (empty($dadosRetorno['ip']) && !empty($cacheData['ip'])) {
                    $dadosRetorno['ip'] = $cacheData['ip'];
                }
                if (empty($dadosRetorno['data_formatada']) && !empty($cacheData['data_fato'])) {
                    $dadosRetorno['data_formatada'] = $cacheData['data_fato'];
                }

                // Coletar pessoas sugeridas
                foreach (['vitimas', 'autores', 'condutor', 'outros'] as $key) {
                    if (!empty($cacheData[$key]) && is_array($cacheData[$key])) {
                        foreach ($cacheData[$key] as $p) {
                            $pNome = is_array($p) ? ($p['nome'] ?? '') : $p;
                            $pNome = trim((string)$pNome);
                            if ($pNome && !in_array($pNome, $pessoas) && strtoupper($pNome) !== 'SOCIEDADE') {
                                $pessoas[] = $pNome;
                            }
                        }
                    }
                }
                $dadosRetorno['pessoas'] = $pessoas;

                // Extrair veículos do cache
                if (!empty($cacheData['veiculos']) && is_array($cacheData['veiculos'])) {
                    foreach ($cacheData['veiculos'] as $v) {
                        $veicItem = $this->sanitizarVeiculoExtraido($v, $pessoas);
                        if ($veicItem) {
                            $dadosRetorno['veiculos'][] = $veicItem;
                        }
                    }
                }
            }

            // 3. Fallback: se não achou veículos no cache, mas tem cadprincipal.Apreensao
            if (empty($dadosRetorno['veiculos']) && !empty($dadosRetorno['apreensao_procedimento'])) {
                $veicApreensao = $this->extrairVeiculosDeTextoApreensao($dadosRetorno['apreensao_procedimento'], $pessoas);
                if (!empty($veicApreensao)) {
                    $dadosRetorno['veiculos'] = $veicApreensao;
                }
            }

            if (empty($dadosRetorno['ip']) && empty($dadosRetorno['veiculos']) && empty($dadosRetorno['data_formatada'])) {
                return response()->json([
                    'success' => false,
                    'message' => 'Nenhum dado encontrado previamente para este BOE.',
                    'boe' => $boe
                ], 404);
            }

            return response()->json([
                'success' => true,
                'dados' => $dadosRetorno
            ]);

        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error('Erro ao puxar dados do BOE para veiculo: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Erro interno ao consultar BOE: ' . $e->getMessage()], 500);
        }
    }

    protected function sanitizarVeiculoExtraido($v, $pessoas = [])
    {
        $marca = trim($v['marca_modelo'] ?? $v['modelo'] ?? $v['veiculo'] ?? '');
        $marca = preg_replace('/^\d+\s*\((?:VEICULO|MOTOCICLETA|AUTOMOVEL)\)\s*/i', '', $marca);
        $marca = preg_replace('/Quantidade$/i', '', $marca);

        $cor = trim($v['cor'] ?? '');
        $cor = preg_replace('/Quantidade$/i', '', $cor);
        if (in_array(strtoupper($cor), ['NAO', 'N/A', 'NAO INFORMADO', 'NÃO INFORMADO', 'INEXISTENTE'])) {
            $cor = '';
        }

        $placa = strtoupper(trim($v['placa'] ?? ''));
        if (in_array($placa, ['SPLACA', 'SEM PLACA', 'NAO INFORMADO', 'NÃO INFORMADO'])) $placa = '';
        $placa = preg_replace('/[^A-Z0-9]/', '', $placa);

        $chassi = strtoupper(trim($v['chassi'] ?? ''));
        if (in_array($chassi, ['SCHASSI', 'SEM CHASSI', 'NAO INFORMADO', 'NÃO INFORMADO']) || preg_match('/^0+$/', $chassi) || preg_match('/suprimido|adulterado|raspado|ilegivel/i', $chassi)) {
            $chassi = 'CHASSI SUPRIMIDO / ADULTERADO';
        }

        $proprietario = trim($v['proprietario'] ?? '');
        if (!$proprietario && !empty($pessoas)) {
            $proprietario = $pessoas[0];
        }

        $descPartes = [];
        if ($marca) $descPartes[] = $marca;
        if ($cor) $descPartes[] = 'COR ' . $cor;

        return [
            'veiculo' => implode(', ', $descPartes) ?: $marca,
            'marca_modelo' => $marca,
            'cor' => $cor,
            'placa' => $placa,
            'chassi' => $chassi,
            'pessoa' => $proprietario
        ];
    }

    protected function extrairVeiculosDeTextoApreensao($texto, $pessoas = [])
    {
        $linhas = explode("\n", $texto);
        $veiculos = [];
        foreach ($linhas as $linha) {
            $l = trim($linha);
            if (preg_match('/(?:VE[IÍ]CULO|MOTOCICLETA|AUTOM[OÓ]VEL|MOTONETA|CAMINHONETE|CAMINH[AÃ]O|HONDA|YAMAHA|FIAT|VOLKSWAGEN|CHEVROLET|FORD|RENAULT|HYUNDAI|TOYOTA)/i', $l)) {
                $placa = '';
                $chassi = '';
                if (preg_match('/PLACA[:\s]+([A-Z0-9\-]+)/i', $l, $mP)) {
                    $placa = preg_replace('/[^A-Z0-9]/', '', strtoupper($mP[1]));
                }
                if (preg_match('/CHASSI[:\s]+([A-Z0-9]+)/i', $l, $mC)) {
                    $chassi = strtoupper($mC[1]);
                }
                $descLimpa = preg_replace('/^[-*\s]*(?:0?\d+)?\s*\((?:UM|UMA)\)\s*/i', '', $l);
                $veiculos[] = [
                    'veiculo' => trim($descLimpa),
                    'marca_modelo' => trim($descLimpa),
                    'cor' => '',
                    'placa' => $placa,
                    'chassi' => $chassi,
                    'pessoa' => !empty($pessoas) ? $pessoas[0] : ''
                ];
            }
        }
        return $veiculos;
    }

    public function sincronizarApreensao(Request $request)
    {
        $request->validate([
            'boe' => 'required|string',
            'veiculo' => 'nullable|string',
            'placa' => 'nullable|string',
            'chassi' => 'nullable|string',
        ]);

        $resultado = $this->executarSincronizacaoApreensao(
            $request->boe,
            $request->veiculo,
            $request->placa,
            $request->chassi
        );

        if (!$resultado['success']) {
            return response()->json($resultado, 404);
        }

        return response()->json($resultado);
    }

    protected function executarSincronizacaoApreensao($boe, $veiculo, $placa, $chassi)
    {
        $boeLimpo = preg_replace('/[^A-Za-z0-9]/', '', $boe);
        $principal = DB::table('cadprincipal')
            ->where('BOE', 'LIKE', '%' . $boeLimpo . '%')
            ->orWhere('BOE', $boe)
            ->first();

        if (!$principal) {
            return [
                'success' => false,
                'message' => 'Procedimento principal (cadprincipal) não localizado para o BOE ' . $boe
            ];
        }

        $apreensaoAtual = trim($principal->Apreensao ?? '');

        // Montar linha oficial do veículo
        $partes = [];
        if ($veiculo) $partes[] = strtoupper(trim($veiculo));
        if ($placa && $placa !== 'SPLACA' && $placa !== 'SEM PLACA') {
            $partes[] = 'OSTENTANDO PLACA ' . strtoupper(trim($placa));
        }
        if ($chassi && $chassi !== 'SCHASSI' && $chassi !== 'SEM CHASSI') {
            $partes[] = (str_contains($chassi, 'SUPRIMIDO') ? $chassi : 'CHASSI ' . strtoupper(trim($chassi)));
        }

        $linhaNova = '- 01 (UM) ' . implode(', ', $partes);

        // Se a placa ou o chassi específico já estiver no texto, não duplicar
        $placaBusca = preg_replace('/[^A-Z0-9]/', '', strtoupper((string)$placa));
        $chassiBusca = preg_replace('/[^A-Z0-9]/', '', strtoupper((string)$chassi));

        if (($placaBusca && str_contains(preg_replace('/[^A-Z0-9]/', '', strtoupper($apreensaoAtual)), $placaBusca)) ||
            ($chassiBusca && strlen($chassiBusca) > 10 && str_contains(preg_replace('/[^A-Z0-9]/', '', strtoupper($apreensaoAtual)), $chassiBusca))) {
            return [
                'success' => true,
                'message' => 'O veículo já está registrado na Apreensão do procedimento.',
                'apreensao' => $apreensaoAtual
            ];
        }

        $novaApreensao = $apreensaoAtual ? ($apreensaoAtual . "\n" . $linhaNova) : $linhaNova;

        DB::table('cadprincipal')
            ->where('id', $principal->id)
            ->update([
                'Apreensao' => $novaApreensao,
                'updated_at' => now()
            ]);

        return [
            'success' => true,
            'message' => 'Veículo inserido com sucesso na Apreensão do procedimento!',
            'apreensao' => $novaApreensao
        ];
    }
}
