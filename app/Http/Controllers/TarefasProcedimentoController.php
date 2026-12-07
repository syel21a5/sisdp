<?php

namespace App\Http\Controllers;

use App\Services\TarefasProcedimentoService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/**
 * Tarefas e Andamento do procedimento (IP/APFD).
 *
 * O percentual e tarefas_concluidas / tarefas_contaveis. Oitivas entram
 * automaticamente a partir dos envolvidos do BOE; o restante (laudo, pericia,
 * oficio, resposta de banco) o policial digita. Tarefa dispensada nao conta.
 */
class TarefasProcedimentoController extends Controller
{
    protected TarefasProcedimentoService $service;

    public function __construct(TarefasProcedimentoService $service)
    {
        $this->service = $service;
    }

    /** Lista tarefas + percentual do procedimento. */
    public function index($cadprincipalId)
    {
        try {
            $proc = DB::table('cadprincipal')->where('id', $cadprincipalId)->first(['id', 'BOE', 'status']);
            if (!$proc) {
                return response()->json(['success' => false, 'message' => 'Procedimento não encontrado.'], 404);
            }

            $this->service->sincronizarOitivas((int) $proc->id, $proc->BOE);
            $this->service->aplicarEstadoOitivas((int) $proc->id, $proc->BOE);
            $resumo = $this->service->resumo((int) $proc->id);

            return response()->json([
                'success' => true,
                'data'    => $resumo,
                'status'  => $proc->status,
            ]);
        } catch (\Throwable $e) {
            \Log::error('[TAREFAS] Falha ao listar', ['proc' => $cadprincipalId, 'erro' => $e->getMessage()]);

            return response()->json(['success' => false, 'message' => 'Não foi possível carregar as tarefas.'], 500);
        }
    }

    /** Adiciona uma tarefa manual. */
    public function store(Request $request, $cadprincipalId)
    {
        $dados = $request->validate([
            'titulo'              => 'required|string|max:200',
            'aguardando_terceiro' => 'nullable|boolean',
            'data_prevista'       => 'nullable|date',
            'observacao'          => 'nullable|string|max:1000',
        ]);

        try {
            $proc = DB::table('cadprincipal')->where('id', $cadprincipalId)->first(['id', 'BOE']);
            if (!$proc) {
                return response()->json(['success' => false, 'message' => 'Procedimento não encontrado.'], 404);
            }

            DB::table('procedimento_tarefas')->insert([
                'cadprincipal_id'     => (int) $proc->id,
                'boe'                 => $proc->BOE,
                'tipo'                => 'manual',
                'titulo'              => trim($dados['titulo']),
                'aguardando_terceiro' => (bool) ($dados['aguardando_terceiro'] ?? false),
                'data_prevista'       => $dados['data_prevista'] ?? null,
                'observacao'          => $dados['observacao'] ?? null,
                'concluida'           => false,
                'dispensada'          => false,
                'criado_por'          => Auth::id(),
                'created_at'          => now(),
                'updated_at'          => now(),
            ]);

            $this->service->sincronizarOitivas((int) $proc->id, $proc->BOE);

            return response()->json(['success' => true, 'data' => $this->service->resumo((int) $proc->id)]);
        } catch (\Throwable $e) {
            \Log::error('[TAREFAS] Falha ao criar', ['proc' => $cadprincipalId, 'erro' => $e->getMessage()]);

            return response()->json(['success' => false, 'message' => 'Não foi possível adicionar a tarefa.'], 500);
        }
    }

    /** Marca/desmarca como concluída. O humano manda, inclusive sobre o que o sistema marcou. */
    public function concluir(Request $request, $tarefaId)
    {
        $dados = $request->validate(['concluida' => 'required|boolean']);

        try {
            $tarefa = DB::table('procedimento_tarefas')->where('id', $tarefaId)->first();
            if (!$tarefa) {
                return response()->json(['success' => false, 'message' => 'Tarefa não encontrada.'], 404);
            }

            DB::table('procedimento_tarefas')->where('id', $tarefaId)->update([
                'concluida'    => (bool) $dados['concluida'],
                'concluida_em' => $dados['concluida'] ? now() : null,
                'updated_at'   => now(),
            ]);

            return response()->json(['success' => true, 'data' => $this->service->resumo((int) $tarefa->cadprincipal_id)]);
        } catch (\Throwable $e) {
            \Log::error('[TAREFAS] Falha ao concluir', ['tarefa' => $tarefaId, 'erro' => $e->getMessage()]);

            return response()->json(['success' => false, 'message' => 'Não foi possível atualizar a tarefa.'], 500);
        }
    }

    /** Dispensa/reativa a tarefa: sai da conta dos dois lados, sem apagar nada. */
    public function dispensar(Request $request, $tarefaId)
    {
        $dados = $request->validate(['dispensada' => 'required|boolean']);

        try {
            $tarefa = DB::table('procedimento_tarefas')->where('id', $tarefaId)->first();
            if (!$tarefa) {
                return response()->json(['success' => false, 'message' => 'Tarefa não encontrada.'], 404);
            }

            DB::table('procedimento_tarefas')->where('id', $tarefaId)->update([
                'dispensada'    => (bool) $dados['dispensada'],
                'dispensada_em' => $dados['dispensada'] ? now() : null,
                'updated_at'    => now(),
            ]);

            return response()->json(['success' => true, 'data' => $this->service->resumo((int) $tarefa->cadprincipal_id)]);
        } catch (\Throwable $e) {
            \Log::error('[TAREFAS] Falha ao dispensar', ['tarefa' => $tarefaId, 'erro' => $e->getMessage()]);

            return response()->json(['success' => false, 'message' => 'Não foi possível atualizar a tarefa.'], 500);
        }
    }

    /** Exclui uma tarefa MANUAL. Tarefa de oitiva não é excluível (só dispensada). */
    public function destroy($tarefaId)
    {
        try {
            $tarefa = DB::table('procedimento_tarefas')->where('id', $tarefaId)->first();
            if (!$tarefa) {
                return response()->json(['success' => false, 'message' => 'Tarefa não encontrada.'], 404);
            }

            if ($tarefa->tipo !== 'manual') {
                return response()->json([
                    'success' => false,
                    'message' => 'Tarefa de oitiva não pode ser excluída. Use "dispensar" para tirá-la do cálculo.',
                ], 422);
            }

            DB::table('procedimento_tarefas')->where('id', $tarefaId)->delete();

            return response()->json(['success' => true, 'data' => $this->service->resumo((int) $tarefa->cadprincipal_id)]);
        } catch (\Throwable $e) {
            \Log::error('[TAREFAS] Falha ao excluir', ['tarefa' => $tarefaId, 'erro' => $e->getMessage()]);

            return response()->json(['success' => false, 'message' => 'Não foi possível excluir a tarefa.'], 500);
        }
    }
}
