<?php

namespace App\Exports;

use Illuminate\Support\Facades\DB;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithTitle;
use Carbon\Carbon;

class ProcedimentosExport implements FromView, ShouldAutoSize, WithTitle, WithColumnWidths
{
    protected $filtros;

    public function __construct($filtros)
    {
        $this->filtros = $filtros;
    }

    public function view(): View
    {
        $query = DB::table('cadprincipal');

        $ano = $this->filtros['ano'] ?? null;
        $mes = $this->filtros['mes'] ?? null;
        $status = $this->filtros['status'] ?? null;

        $statusLike = null;
        if ($status && mb_stripos($status, 'Remetido') !== false) {
            $statusLike = 'Remetido%Just%';
        } elseif ($status && mb_stripos($status, 'Conclu') !== false) {
            $statusLike = 'Conclu%';
        }

        $usarLogStatus = $status && \App\Services\StatusLogService::isStatusRastreado($status) && ($mes || $ano);

        if ($usarLogStatus) {
            $idsNoPeriodo = \App\Services\StatusLogService::buscarIdsPorPeriodo(
                $status,
                $mes ? (int) $mes : null,
                $ano ? (int) $ano : null
            );

            if (count($idsNoPeriodo) > 0) {
                $query->whereIn('id', $idsNoPeriodo);
            } else {
                $query->whereRaw('1 = 0');
            }

            if ($statusLike) {
                $query->where('status', 'LIKE', $statusLike);
            } else {
                $query->where('status', $status);
            }
        } else {
            if (!empty($ano)) {
                $query->whereYear('data', $ano);
            }

            if (!empty($mes)) {
                $query->whereMonth('data', $mes);
            }

            if (!empty($status)) {
                if ($status === 'sem_status' || $status === 'Sem Status' || $status === 'Não Definido') {
                    $query->where(function ($q) {
                        $q->whereNull('status')
                          ->orWhere('status', '')
                          ->orWhere('status', 'Não Informado')
                          ->orWhere('status', 'Nao Informado');
                    });
                } elseif ($statusLike) {
                    $query->where('status', 'LIKE', $statusLike);
                } else {
                    $query->where('status', $status);
                }
            }
        }

        $registros = $query->orderBy('data', 'desc')->get();

        return view('exports.procedimentos', [
            'registros' => $registros
        ]);
    }

    public function title(): string
    {
        return 'Relatório Procedimentos';
    }

    public function columnWidths(): array
    {
        return [
            'A' => 15, // Data
            'B' => 20, // BOE
            'C' => 15, // IP
            'D' => 50, // Natureza
            'E' => 25, // Status
        ];
    }
}
