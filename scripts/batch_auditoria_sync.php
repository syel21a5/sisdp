<?php

require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

// Garantir limites altos para CLI
ini_set('memory_limit', '1024M');
set_time_limit(0);

echo "=== INICIANDO SINCRONIZAÇÃO EM LOTE DA AUDITORIA DE CHIPS ===\n";

// Buscar todos os BOEs pendentes na auditoria
$pendentes = DB::table('cadprincipal')
    ->where(function ($q) {
        $q->whereNotNull('cadprincipal.BOE')->where('cadprincipal.BOE', '!=', '');
    })
    ->whereNotExists(function ($q) {
        $q->select(DB::raw(1))
          ->from('boe_pessoas_vinculos')
          ->whereRaw('boe_pessoas_vinculos.boe = cadprincipal.BOE');
    })
    ->select('id', 'BOE', 'IP', 'usuario_id', 'data_fato', 'hora_fato', 'end_fato', 'incidencia_penal', 'Apreensao')
    ->orderByDesc('id')
    ->get();

$totalInicial = $pendentes->count();
echo "Total de BOEs pendentes para processar: {$totalInicial}\n\n";

if ($totalInicial === 0) {
    echo "Nenhum BOE pendente! Todos já possuem chips vinculados.\n";
    exit(0);
}

$pythonScript = __DIR__ . '/python/baixar_boes.py';
$sessionFile = '/tmp/infopol_session.json';
$cacheDir = storage_path('app/boe_cache');
if (!is_dir($cacheDir)) {
    mkdir($cacheDir, 0775, true);
}

// Helpers
function formatarCpf($cpfBruto) {
    $clean = preg_replace('/\D/', '', (string)$cpfBruto);
    if (strlen($clean) === 11 && $clean !== '00000000000') {
        return substr($clean, 0, 3) . '.' . substr($clean, 3, 3) . '.' . substr($clean, 6, 3) . '-' . substr($clean, 9, 2);
    }
    return '000.000.000-00';
}

function formatarDataSql($dataStr) {
    if (!$dataStr) return null;
    $dataStr = trim($dataStr);
    if (preg_match('/^(\d{1,2})\/(\d{1,2})\/(\d{4})$/', $dataStr, $m)) {
        return sprintf('%04d-%02d-%02d', $m[3], $m[2], $m[1]);
    }
    return null;
}

function enviarNotificacaoTelegram($mensagem) {
    $hermesBin = '/usr/local/lib/hermes-agent/venv/bin/python /usr/local/lib/hermes-agent/hermes';
    $cmd = sprintf(
        '%s send --to telegram:7883491565 %s 2>&1',
        $hermesBin,
        escapeshellarg($mensagem)
    );
    shell_exec($cmd);
}

$concluidos = 0;
$falhas = 0;
$blocoAtual = [];

foreach ($pendentes as $indice => $cadprincipal) {
    $boe = trim($cadprincipal->BOE);
    $numAtual = $indice + 1;
    echo "[{$numAtual}/{$totalInicial}] Processando BOE {$boe} (ID: {$cadprincipal->id})...\n";

    // 1. Verificar se já existe cache salvo
    $cacheIaPath = $cacheDir . "/boe_pcpe_{$boe}_ia.json";
    $dados = null;
    if (file_exists($cacheIaPath)) {
        $conteudoCache = file_get_contents($cacheIaPath);
        $dados = json_decode($conteudoCache, true);
        if ($dados && !empty($dados['envolvidos_detalhes'])) {
            echo "  -> Dados carregados do CACHE local.\n";
        } else {
            $dados = null;
        }
    }

    if (!$dados) {
        // Consultar Infopol com 1 retentativa se falhar
        $textoBoe = null;
        for ($tentativa = 1; $tentativa <= 2; $tentativa++) {
            $cmdInfopol = sprintf(
                'python3 %s --action search_number --nome %s --session_file %s 2>&1',
                escapeshellarg($pythonScript),
                escapeshellarg($boe),
                escapeshellarg($sessionFile)
            );

            $output = shell_exec($cmdInfopol);
            if ($output) {
                foreach (explode("\n", $output) as $linha) {
                    $linha = trim($linha);
                    if (empty($linha) || $linha[0] !== '{') continue;
                    $json = json_decode($linha, true);
                    if ($json && !empty($json['data']['texto'])) {
                        $textoBoe = $json['data']['texto'];
                        break 2;
                    }
                }
            }
            if ($tentativa < 2) {
                sleep(1);
            }
        }

        if (!$textoBoe) {
            echo "  -> AVISO: Não foi possível obter o texto do BOE {$boe} no Infopol.\n";
            $falhas++;
            file_put_contents('/tmp/auditoria_sync_falhas.log', date('Y-m-d H:i:s') . " - Falha Infopol: {$boe}\n", FILE_APPEND);
            continue;
        }

        // 2. Parser do BOE
        $tmpTextFile = tempnam(sys_get_temp_dir(), 'boe_txt_');
        file_put_contents($tmpTextFile, $textoBoe);

        $cmdParser = sprintf(
            'python3 -c %s %s',
            escapeshellarg('
import sys, json
sys.path.append("/www/wwwroot/sisdepol.syel.com.br/scripts/python")
import boe_extractor
with open(sys.argv[1], "r", encoding="utf-8") as f:
    text = f.read()
success, data = boe_extractor.parse_boe_python(text)
print(json.dumps({"success": success, "data": data}))
'),
            escapeshellarg($tmpTextFile)
        );

        $parserOutput = shell_exec($cmdParser);
        @unlink($tmpTextFile);

        $parserRes = json_decode($parserOutput, true);
        if (!$parserRes || empty($parserRes['success'])) {
            echo "  -> AVISO: Falha no parsing do BOE {$boe}.\n";
            $falhas++;
            file_put_contents('/tmp/auditoria_sync_falhas.log', date('Y-m-d H:i:s') . " - Falha Parser: {$boe}\n", FILE_APPEND);
            continue;
        }

        $dados = $parserRes['data'];

        // 3. Salvar Cache do BOE
        $cacheApfdPath = $cacheDir . "/boe_pcpe_{$boe}_apfd.json";
        file_put_contents($cacheIaPath, json_encode($dados, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
        file_put_contents($cacheApfdPath, json_encode($dados, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
    }

    // 4. Montar Categorias de Envolvidos
    $detalhes = $dados['envolvidos_detalhes'] ?? [];

    $condutores = $dados['condutores'] ?? [];
    if (!empty($dados['condutor']) && is_string($dados['condutor']) && !in_array($dados['condutor'], $condutores)) {
        $condutores[] = $dados['condutor'];
    }

    $outros = $dados['outros'] ?? [];
    // Remover condutores de outros caso estejam duplicados
    $outros = array_values(array_diff($outros, $condutores));

    $categorias = [
        'CONDUTOR' => $condutores,
        'VITIMA' => $dados['vitimas'] ?? [],
        'AUTOR' => $dados['autores'] ?? [],
        'TESTEMUNHA' => $dados['testemunhas'] ?? [],
        'OUTRO' => $outros,
    ];

    $usuarioId = $cadprincipal->usuario_id ?: 5;
    $vinculosCriadosNesteBoe = 0;

    DB::beginTransaction();
    try {
        foreach ($categorias as $tipoVinculo => $listaNomes) {
            if (!is_array($listaNomes)) continue;

            foreach ($listaNomes as $nome) {
                $nome = trim($nome);
                if (empty($nome)) continue;

                $info = $detalhes[$nome] ?? [];
                $nome = mb_substr($nome, 0, 100);
                $cpfRaw = $info['cpf'] ?? '';
                $cpfFormatado = formatarCpf($cpfRaw);
                $rg = !empty($info['rg']) ? mb_substr(trim($info['rg']), 0, 20) : null;
                $mae = !empty($info['mae']) ? mb_substr(trim($info['mae']), 0, 100) : null;
                $pai = !empty($info['pai']) ? mb_substr(trim($info['pai']), 0, 100) : null;
                $naturalidade = !empty($info['naturalidade']) ? mb_substr(trim($info['naturalidade']), 0, 50) : null;
                $profissao = !empty($info['profissao']) ? mb_substr(trim($info['profissao']), 0, 50) : null;
                $telefone = !empty($info['telefone']) ? mb_substr(trim($info['telefone']), 0, 20) : null;
                $endereco = !empty($info['endereco']) ? mb_substr(trim($info['endereco']), 0, 200) : null;
                $alcunha = !empty($info['alcunha']) ? mb_substr(trim($info['alcunha']), 0, 50) : null;
                $nascimento = formatarDataSql($info['nascimento'] ?? null);

                $pessoa = null;

                // Busca 1: CPF válido
                if ($cpfFormatado !== '000.000.000-00') {
                    $pessoa = DB::table('cadpessoa')->where('CPF', $cpfFormatado)->first();
                }

                // Busca 2: Nome exato
                if (!$pessoa) {
                    $pessoa = DB::table('cadpessoa')->where('Nome', $nome)->first();
                }

                // Busca 3: Nome + Mãe
                if (!$pessoa && $mae) {
                    $pessoa = DB::table('cadpessoa')->where('Nome', 'LIKE', $nome . '%')->where('Mae', $mae)->first();
                }

                $pessoaId = null;
                if ($pessoa) {
                    $pessoaId = $pessoa->IdCad;
                } else {
                    $pessoaId = DB::table('cadpessoa')->insertGetId([
                        'Nome' => $nome,
                        'CPF' => $cpfFormatado,
                        'RG' => $rg,
                        'Alcunha' => $alcunha,
                        'Nascimento' => $nascimento,
                        'Naturalidade' => $naturalidade,
                        'Mae' => $mae,
                        'Pai' => $pai,
                        'Profissao' => $profissao,
                        'Telefone' => $telefone,
                        'Endereco' => $endereco,
                        'created_at' => Carbon::now(),
                        'updated_at' => Carbon::now(),
                    ]);
                }

                // Vínculo no BOE
                $vinculoExistente = DB::table('boe_pessoas_vinculos')
                    ->where('boe', $boe)
                    ->where('pessoa_id', $pessoaId)
                    ->where('tipo_vinculo', $tipoVinculo)
                    ->first();

                if (!$vinculoExistente) {
                    DB::table('boe_pessoas_vinculos')->insert([
                        'boe' => $boe,
                        'pessoa_id' => $pessoaId,
                        'tipo_vinculo' => $tipoVinculo,
                        'status_aprovacao' => 'aprovado',
                        'criado_por' => $usuarioId,
                        'created_at' => Carbon::now(),
                        'updated_at' => Carbon::now(),
                    ]);
                    $vinculosCriadosNesteBoe++;
                }
            }
        }

        // 5. Atualizar cadprincipal se dados do fato estiverem vazios
        $updateData = [];
        if (empty($cadprincipal->data_fato) && !empty($dados['data_fato'])) {
            $dtSql = formatarDataSql($dados['data_fato']);
            if ($dtSql) $updateData['data_fato'] = $dtSql;
        }
        if (empty($cadprincipal->hora_fato) && !empty($dados['hora_fato'])) {
            $h = trim($dados['hora_fato']);
            if (strlen($h) === 5) $h .= ':00';
            $updateData['hora_fato'] = $h;
        }
        if (empty($cadprincipal->end_fato) && !empty($dados['end_fato'])) {
            $updateData['end_fato'] = mb_substr(trim($dados['end_fato']), 0, 200);
        }
        if (empty($cadprincipal->incidencia_penal) && !empty($dados['natureza'])) {
            $updateData['incidencia_penal'] = mb_substr(trim($dados['natureza']), 0, 255);
        }
        if (empty($cadprincipal->Apreensao) && !empty($dados['objetos_apreendidos'])) {
            $updateData['Apreensao'] = $dados['objetos_apreendidos'];
        }
        if (empty($cadprincipal->IP)) {
            $updateData['IP'] = '00000.0000.00000 000.1-3';
        }

        if (!empty($updateData)) {
            $updateData['updated_at'] = Carbon::now();
            DB::table('cadprincipal')->where('id', $cadprincipal->id)->update($updateData);
        }

        DB::commit();

        $concluidos++;
        $blocoAtual[] = $boe;
        echo "  -> Sucesso! {$vinculosCriadosNesteBoe} vínculos criados/associados.\n";

    } catch (\Exception $e) {
        DB::rollBack();
        echo "  -> ERRO no BOE {$boe}: " . $e->getMessage() . "\n";
        $falhas++;
        file_put_contents('/tmp/auditoria_sync_falhas.log', date('Y-m-d H:i:s') . " - Erro BD {$boe}: " . $e->getMessage() . "\n", FILE_APPEND);
        continue;
    }

    // A CADA 10 CONCLUÍDOS: Enviar notificação pelo Telegram
    if ($concluidos % 10 === 0 && count($blocoAtual) > 0) {
        $msgTelegram = "📊 *Progresso da Auditoria de Chips*:\n"
                     . "✅ *+10 BOEs concluídos*!\n"
                     . "Total processado: *{$concluidos} / {$totalInicial}*\n"
                     . "Restantes: *" . ($totalInicial - $concluidos) . "*\n\n"
                     . "Últimos 10 processados:\n• " . implode("\n• ", $blocoAtual);
        echo "\n>>> Enviando atualização de 10 BOEs ao Telegram...\n";
        enviarNotificacaoTelegram($msgTelegram);
        $blocoAtual = [];
    }

    // Pequena pausa para evitar sobrecarga de requisições no portal
    usleep(500000); // 0.5s
}

// Notificação final caso sobrem itens no último bloco
if (count($blocoAtual) > 0) {
    $msgTelegram = "📊 *Progresso da Auditoria de Chips*:\n"
                 . "✅ *+" . count($blocoAtual) . " BOEs concluídos*!\n"
                 . "Total processado: *{$concluidos} / {$totalInicial}*\n\n"
                 . "Últimos processados:\n• " . implode("\n• ", $blocoAtual);
    enviarNotificacaoTelegram($msgTelegram);
}

// Mensagem final de encerramento
$msgFinal = "🏁 *AUDITORIA DE CHIPS FINALIZADA*!\n"
          . "Total de BOEs resolvidos: *{$concluidos}*\n"
          . "Falhas / não encontrados: *{$falhas}*";
echo "\n>>> Enviando mensagem final de conclusão ao Telegram...\n";
enviarNotificacaoTelegram($msgFinal);

echo "\n=== PROCESSO COMPLETO FINALIZADO! ===\n";
