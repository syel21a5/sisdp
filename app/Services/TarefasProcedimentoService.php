<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

/**
 * Tarefas e Andamento do procedimento (IP/APFD).
 *
 * Conceito: cada IP tem uma lista de tarefas. Algumas o sistema sabe sozinho
 * (uma oitiva por envolvido do BOE); outras o policial digita (laudo, pericia,
 * oficio, resposta de banco...). O percentual e simplesmente
 * tarefas_concluidas / tarefas_contaveis. Tarefa dispensada nao conta em
 * nenhum dos lados (ex: envolvido que nao precisa ser ouvido).
 *
 * Regra combinada com o cartorio: oitivas sao o principal marcador de avanco,
 * e o procedimento so vai a "Concluido" com 100%.
 */
class TarefasProcedimentoService
{
    /** Papeis que geram tarefa de oitiva automatica, na ordem em que aparecem. */
    public const PAPEIS_OITAVAIS = ['AUTOR', 'CONDUTOR', 'VITIMA', 'TESTEMUNHA', 'OUTRO'];

    private const ROTULOS = [
        'AUTOR'      => 'Autor/Investigado',
        'CONDUTOR'   => 'Condutor',
        'VITIMA'     => 'Vitima',
        'TESTEMUNHA' => 'Testemunha',
        'OUTRO'      => 'Outro envolvido',
    ];

    /**
     * Garante que todo envolvido do BOE tenha sua tarefa de oitiva criada.
     * Idempotente: roda a cada abertura do procedimento e so insere o que falta.
     */
    public function sincronizarOitivas(int $cadprincipalId, ?string $boe): void
    {
        $envolvidos = $this->envolvidosDoProcedimento($cadprincipalId, $boe);
        $feitas = $this->oitivasRealizadas($cadprincipalId, $boe);

        $porChave = [];
        foreach ($envolvidos as $e) {
            if ($e['chave'] !== '') {
                $porChave[$e['chave']] = $e;
            }
        }

        $tarefasAtuais = DB::table('procedimento_tarefas')
            ->where('cadprincipal_id', $cadprincipalId)
            ->where('tipo', 'oitiva')
            ->get(['id', 'chave', 'titulo']);

        $existentes = [];
        $idsParaRemover = [];

        foreach ($tarefasAtuais as $t) {
            $chave = (string) ($t->chave ?? '');
            if ($chave !== '' && isset($porChave[$chave])) {
                $existentes[$chave] = true;
                $e = $porChave[$chave];
                $rotulo = self::ROTULOS[strtoupper((string) $e['papel'])] ?? 'Envolvido';
                $tituloEsperado = $rotulo . ': ' . $e['nome'];
                if ($t->titulo !== $tituloEsperado) {
                    DB::table('procedimento_tarefas')
                        ->where('id', $t->id)
                        ->update(['titulo' => $tituloEsperado, 'updated_at' => now()]);
                }
                continue;
            }

            // Saiu dos chips (ou era placeholder como SOCIEDADE) e nao tem oitiva gravada -> remove
            $nomeExtraido = trim((string) preg_replace('/^[^:]+:\s*/', '', (string) $t->titulo));
            if ($chave === '' || !isset($feitas[$chave]) || !$this->nomeValido($nomeExtraido)) {
                $idsParaRemover[] = $t->id;
            }
        }

        if (!empty($idsParaRemover)) {
            DB::table('procedimento_tarefas')->whereIn('id', $idsParaRemover)->delete();
        }

        if (empty($porChave)) {
            return;
        }

        $novas = [];
        $agora = now();

        foreach ($porChave as $chave => $e) {
            if (isset($existentes[$chave])) {
                continue;
            }

            $rotulo = self::ROTULOS[strtoupper((string) $e['papel'])] ?? 'Envolvido';
            $novas[] = [
                'cadprincipal_id' => $cadprincipalId,
                'boe'             => $boe,
                'tipo'            => 'oitiva',
                'titulo'          => $rotulo . ': ' . $e['nome'],
                'papel'           => strtoupper((string) $e['papel']),
                'pessoa_id'       => $e['pessoa_id'] ?: null,
                'chave'           => $chave,
                'aguardando_terceiro' => false,
                'concluida'       => false,
                'dispensada'      => false,
                'created_at'      => $agora,
                'updated_at'      => $agora,
            ];
        }

        if (!empty($novas)) {
            DB::table('procedimento_tarefas')->insert($novas);
        }
    }

    /**
     * Recalcula o estado das oitivas a partir da fonte de verdade:
     * - oitiva gravada em apfd_pessoas_detalhes.interrogatorio -> concluida
     * - oitiva gravada em storage/oitivas/{boe}/{pessoa}_{PAPEL}.json -> concluida
     * Preserva o que o policial decidiu na mao (dispensada / concluida manual).
     */
    public function aplicarEstadoOitivas(int $cadprincipalId, ?string $boe): void
    {
        $tarefas = DB::table('procedimento_tarefas')
            ->where('cadprincipal_id', $cadprincipalId)
            ->where('tipo', 'oitiva')
            ->where('dispensada', false)
            ->get(['id', 'chave']);

        if ($tarefas->isEmpty()) {
            return;
        }

        $feitas = $this->oitivasRealizadas($cadprincipalId, $boe);

        foreach ($tarefas as $t) {
            $temOitiva = isset($feitas[$t->chave]);
            DB::table('procedimento_tarefas')->where('id', $t->id)->update([
                'concluida'    => $temOitiva,
                'concluida_em' => $temOitiva ? DB::raw('COALESCE(concluida_em, NOW())') : null,
                'updated_at'   => now(),
            ]);
        }
    }

    /**
     * Lista de tarefas + percentual, no formato que a tela consome.
     */
    public function resumo(int $cadprincipalId): array
    {
        $tarefas = DB::table('procedimento_tarefas')
            ->where('cadprincipal_id', $cadprincipalId)
            ->orderBy('dispensada')
            ->orderBy('tipo')
            ->orderBy('concluida')
            ->orderBy('id')
            ->get();

        $lista = [];
        $contaveis = 0;
        $concluidas = 0;
        $oitivasTotal = 0;
        $oitivasFeitas = 0;
        $atrasadas = 0;

        $hoje = now()->startOfDay();

        foreach ($tarefas as $t) {
            $atrasada = !$t->concluida
                && !$t->dispensada
                && $t->data_prevista
                && \Carbon\Carbon::parse($t->data_prevista)->lt($hoje);
            if ($atrasada) {
                $atrasadas++;
            }

            if (!$t->dispensada) {
                $contaveis++;
                if ($t->concluida) {
                    $concluidas++;
                }
                if ($t->tipo === 'oitiva') {
                    $oitivasTotal++;
                    if ($t->concluida) {
                        $oitivasFeitas++;
                    }
                }
            }

            $lista[] = [
                'id'                  => $t->id,
                'tipo'                => $t->tipo,
                'titulo'              => $t->titulo,
                'papel'               => $t->papel,
                'pessoa_id'           => $t->pessoa_id,
                'chave'               => $t->chave,
                'concluida'           => (bool) $t->concluida,
                'dispensada'          => (bool) $t->dispensada,
                'aguardando_terceiro' => (bool) $t->aguardando_terceiro,
                'data_prevista'       => $t->data_prevista
                    ? \Carbon\Carbon::parse($t->data_prevista)->format('d/m/Y')
                    : null,
                'data_prevista_iso'   => $t->data_prevista,
                'dias_aguardando'     => (!$t->concluida && $t->data_prevista)
                    ? (int) \Carbon\Carbon::parse($t->data_prevista)->diffInDays($hoje, false) * -1
                    : null,
                'atrasada'            => (bool) $atrasada,
                'observacao'          => $t->observacao,
            ];
        }

        $percentual = $contaveis > 0 ? (int) round(($concluidas / $contaveis) * 100) : 0;

        return [
            'tarefas'          => $lista,
            'percentual'       => $percentual,
            'total'            => $contaveis,
            'concluidas'       => $concluidas,
            'pendentes'        => $contaveis - $concluidas,
            'oitivas_total'    => $oitivasTotal,
            'oitivas_feitas'   => $oitivasFeitas,
            'dispensadas'      => $tarefas->where('dispensada', true)->count(),
            'atrasadas'        => $atrasadas,
            'pronto'           => $contaveis > 0 && $concluidas === $contaveis,
            'faixa'            => $this->faixa($percentual, $contaveis),
        ];
    }

    /**
     * Completude de VARIOS procedimentos de uma vez, indexada por BOE.
     *
     * Fonte unica de verdade para o card "Tarefas e Andamento" E para o sino de
     * Pendencias, para que os dois nunca discordem. Calcula em memoria, sem gravar.
     * Oitivas: envolvidos do BOE (menos as dispensadas) x oitivas gravadas.
     * Manuais: tarefas digitadas pelo policial, menos as dispensadas.
     */
    public function resumosPorBoe(array $boes): array
    {
        $boes = array_values(array_filter($boes));
        if (empty($boes)) {
            return [];
        }

        $mapa = DB::table('cadprincipal')->whereIn('BOE', $boes)->pluck('id', 'BOE')->all();
        $procIds = array_map('intval', array_values($mapa));
        if (empty($procIds)) {
            return [];
        }

        // Oitivas gravadas por procedimento (chave pessoa_id_PAPEL) + papel por pessoa
        $oitivasPorProc = [];
        $papelDetalhePorProc = [];
        foreach (DB::table('apfd_pessoas_detalhes')
            ->whereIn('cadprincipal_id', $procIds)
            ->get(['cadprincipal_id', 'pessoa_id', 'papel', 'interrogatorio']) as $d) {
            $pid = (int) $d->cadprincipal_id;
            $papel = strtoupper((string) $d->papel) ?: 'OUTRO';
            $papelDetalhePorProc[$pid][(int) $d->pessoa_id] = $papel;
            if (trim((string) $d->interrogatorio) !== '') {
                $oitivasPorProc[$pid][(int) $d->pessoa_id . '_' . $papel] = true;
            }
        }

        // Vinculos do BOE
        $vinculosPorBoe = [];
        foreach (DB::table('boe_pessoas_vinculos')->whereIn('boe', $boes)->get(['boe', 'pessoa_id', 'tipo_vinculo']) as $v) {
            $vinculosPorBoe[$v->boe][] = $v;
        }

        // Nomes so das pessoas que importam
        $idsPessoas = [];
        foreach ($vinculosPorBoe as $vs) {
            foreach ($vs as $v) {
                $idsPessoas[(int) $v->pessoa_id] = true;
            }
        }
        foreach ($papelDetalhePorProc as $m) {
            foreach ($m as $pid => $ignorado) {
                $idsPessoas[(int) $pid] = true;
            }
        }
        $nomes = empty($idsPessoas)
            ? collect()
            : DB::table('cadpessoa')->whereIn('IdCad', array_keys($idsPessoas))->pluck('Nome', 'IdCad');

        // Tarefas: dispensa de oitiva + manuais
        $dispensadasPorProc = [];
        $manuaisPorProc = [];
        foreach (DB::table('procedimento_tarefas')
            ->whereIn('cadprincipal_id', $procIds)
            ->get(['cadprincipal_id', 'tipo', 'chave', 'concluida', 'dispensada']) as $t) {
            $pid = (int) $t->cadprincipal_id;
            if ($t->tipo === 'oitiva') {
                if ($t->dispensada && $t->chave) {
                    $dispensadasPorProc[$pid][$t->chave] = true;
                }
            } elseif (!$t->dispensada) {
                $manuaisPorProc[$pid][] = $t;
            }
        }

        $out = [];
        foreach ($mapa as $boe => $procId) {
            $pid = (int) $procId;
            $papelDet = $papelDetalhePorProc[$pid] ?? [];

            $vinculosBoe = $vinculosPorBoe[$boe] ?? [];
            $temVinculosBoe = !empty($vinculosBoe);
            $feitas = $oitivasPorProc[$pid] ?? [];

            $esperadas = [];
            foreach ($vinculosBoe as $v) {
                $pessoaId = (int) $v->pessoa_id;
                if (!$this->nomeValido((string) ($nomes[$pessoaId] ?? ''))) {
                    continue;
                }
                $papel = strtoupper((string) $v->tipo_vinculo) ?: ($papelDet[$pessoaId] ?? 'OUTRO');
                if (!in_array($papel, self::PAPEIS_OITAVAIS, true)) {
                    continue;
                }
                $esperadas[$pessoaId . '_' . $papel] = true;
            }
            foreach ($papelDet as $pessoaId => $papel) {
                if (!in_array($papel, self::PAPEIS_OITAVAIS, true)) {
                    continue;
                }
                $chave = $pessoaId . '_' . $papel;
                if (isset($esperadas[$chave])) {
                    continue;
                }
                // Se ja ha chips no BOE, so mantem do APFD quem ja tem oitiva gravada
                if ($temVinculosBoe && !isset($feitas[$chave])) {
                    continue;
                }
                if (!$this->nomeValido((string) ($nomes[$pessoaId] ?? ''))) {
                    continue;
                }
                $esperadas[$chave] = true;
            }
            foreach (array_keys($dispensadasPorProc[$pid] ?? []) as $chave) {
                unset($esperadas[$chave]);
            }

            $total = 0;
            $ok = 0;
            $oitTotal = 0;
            $oitFeitas = 0;
            foreach ($esperadas as $chave => $ignorado) {
                $total++;
                $oitTotal++;
                if (isset($feitas[$chave])) {
                    $ok++;
                    $oitFeitas++;
                }
            }
            foreach ($manuaisPorProc[$pid] ?? [] as $m) {
                $total++;
                if ($m->concluida) {
                    $ok++;
                }
            }

            $pct = $total > 0 ? (int) round(($ok / $total) * 100) : 0;
            $out[$boe] = [
                'percentual'     => $pct,
                'total'          => $total,
                'concluidas'     => $ok,
                'oitivas_total'  => $oitTotal,
                'oitivas_feitas' => $oitFeitas,
                'faixa'          => $this->faixa($pct, $total),
            ];
        }

        return $out;
    }

    /**
     * Faixa de alerta. O quase-pronto e o caso que o cartorio pediu para vigiar:
     * muito trabalho feito e o procedimento esquecido.
     */
    private function faixa(int $percentual, int $total): string
    {
        if ($total === 0) {
            return 'sem_tarefas';
        }

        return match (true) {
            $percentual >= 100            => 'pronto',
            $percentual >= 70             => 'quase_pronto',
            $percentual >= 40             => 'em_andamento',
            default                       => 'iniciando',
        };
    }

    /**
     * Envolvidos do procedimento que geram tarefa de oitiva.
     * Fonte: vinculos do BOE (papel do boe_pessoas_vinculos + detalhes do APFD),
     * com fallback no cadpessoa quando o vinculo nao tem nome resolvido.
     */
    private function envolvidosDoProcedimento(int $cadprincipalId, ?string $boe): array
    {
        $out = [];
        $vistos = [];

        $papelDetalhe = [];
        $temOitivaDetalhe = [];
        foreach (DB::table('apfd_pessoas_detalhes')->where('cadprincipal_id', $cadprincipalId)->get(['pessoa_id', 'papel', 'interrogatorio']) as $d) {
            $pid = (int) $d->pessoa_id;
            $papel = strtoupper((string) $d->papel) ?: 'OUTRO';
            $papelDetalhe[$pid] = $papel;
            if (trim((string) $d->interrogatorio) !== '') {
                $temOitivaDetalhe[$pid . '_' . $papel] = true;
            }
        }

        $temVinculosBoe = false;
        if ($boe) {
            $vinculos = DB::table('boe_pessoas_vinculos')
                ->where('boe', $boe)
                ->get(['pessoa_id', 'tipo_vinculo']);
            $temVinculosBoe = $vinculos->isNotEmpty();

            $ids = $vinculos->pluck('pessoa_id')->filter()->unique()->all();
            $pessoas = empty($ids)
                ? collect()
                : DB::table('cadpessoa')->whereIn('IdCad', $ids)->pluck('Nome', 'IdCad');

            foreach ($vinculos as $v) {
                $pessoaId = (int) $v->pessoa_id;
                $nome = trim((string) ($pessoas[$pessoaId] ?? ''));
                if (!$this->nomeValido($nome)) {
                    continue;
                }
                $papel = strtoupper((string) $v->tipo_vinculo) ?: ($papelDetalhe[$pessoaId] ?? 'OUTRO');
                if (!in_array($papel, self::PAPEIS_OITAVAIS, true)) {
                    continue;
                }
                $chave = $pessoaId . '_' . $papel;
                if (isset($vistos[$chave])) {
                    continue;
                }
                $vistos[$chave] = true;
                $out[] = ['pessoa_id' => $pessoaId, 'nome' => $nome, 'papel' => $papel, 'chave' => $chave];
            }
        }

        foreach ($papelDetalhe as $pessoaId => $papel) {
            if (!in_array($papel, self::PAPEIS_OITAVAIS, true)) {
                continue;
            }
            $chave = $pessoaId . '_' . $papel;
            if (isset($vistos[$chave])) {
                continue;
            }
            // Se o BOE ja usa chips (boe_pessoas_vinculos), so preserva do APFD quem ja teve oitiva feita
            if ($temVinculosBoe && !isset($temOitivaDetalhe[$chave])) {
                continue;
            }
            $nome = trim((string) DB::table('cadpessoa')->where('IdCad', $pessoaId)->value('Nome'));
            if (!$this->nomeValido($nome)) {
                continue;
            }
            $vistos[$chave] = true;
            $out[] = ['pessoa_id' => $pessoaId, 'nome' => $nome, 'papel' => $papel, 'chave' => $chave];
        }

        usort($out, fn($a, $b) => [array_search($a['papel'], self::PAPEIS_OITAVAIS, true), $a['nome']]
                                <=> [array_search($b['papel'], self::PAPEIS_OITAVAIS, true), $b['nome']]);

        return $out;
    }

    /**
     * Oitivas efetivamente gravadas, indexadas pela chave {pessoa_id}_{PAPEL}.
     */
    private function oitivasRealizadas(int $cadprincipalId, ?string $boe): array
    {
        $feitas = [];

        foreach (DB::table('apfd_pessoas_detalhes')
            ->where('cadprincipal_id', $cadprincipalId)
            ->whereNotNull('interrogatorio')
            ->where('interrogatorio', '!=', '')
            ->get(['pessoa_id', 'papel']) as $d) {
            $feitas[(int) $d->pessoa_id . '_' . strtoupper((string) $d->papel)] = true;
        }

        if ($boe) {
            $boeSafe = preg_replace('/[^a-zA-Z0-9_\-]/', '_', $boe);
            $dir = storage_path('oitivas/' . $boeSafe);
            if (is_dir($dir)) {
                foreach (glob($dir . '/*.json') as $arquivo) {
                    $dados = json_decode((string) file_get_contents($arquivo), true);
                    if (!is_array($dados)) {
                        continue;
                    }
                    $texto = $dados['conteudo'] ?? $dados['interrogatorio'] ?? '';
                    if (trim((string) $texto) === '') {
                        continue;
                    }
                    $chave = (int) ($dados['pessoa_id'] ?? 0) . '_' . strtoupper((string) ($dados['papel'] ?? ''));
                    $feitas[$chave] = true;
                }
            }
        }

        return $feitas;
    }

    /** Placeholders de cadastro e vitimas impessoais/coletivas nao geram oitiva. */
    private function nomeValido(?string $nome): bool
    {
        $nome = trim((string) $nome);
        if ($nome === '') {
            return false;
        }

        return !preg_match(
            '/^(NÃO|NAO)\s+SE\s+APLICA|^SEM\s+IDENTIFICA|^N[ÃA]O\s+(INFORMAD|IDENTIFICAD|CONSTA)|^DESCONHECID|^IGNORAD[OA]\b|^(A\s+)?SOCIEDADE\b|^(O\s+)?ESTADO(\s+D[AEO]S?\s+|\s*$)|^(A\s+)?COLETIVIDADE\b|^(A\s+)?(INCOLUMIDADE|SA[ÚU]DE|F[ÉE]|ORDEM|ADMINISTRA[ÇC][ÃA]O)\s+P[ÚU]BLICA\b/iu',
            $nome
        );
    }
}
