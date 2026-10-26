<?php

require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

$boeAlvo = $argv[1] ?? null;
if (!$boeAlvo) {
    echo "Uso: php sync_boe_infopol.php <NUMERO_BOE>\n";
    exit(1);
}

echo "=== INICIANDO PROCESSAMENTO DO BOE: {$boeAlvo} ===\n";

// 1. Verificar cadprincipal
$cadprincipal = DB::table('cadprincipal')->where('BOE', $boeAlvo)->first();
if (!$cadprincipal) {
    echo "ERRO: BOE {$boeAlvo} não encontrado em cadprincipal!\n";
    exit(1);
}
echo "Encontrado em cadprincipal: ID {$cadprincipal->id} | IP: {$cadprincipal->IP} | Usuario: {$cadprincipal->usuario_id}\n";

// 2. Extrair texto do Infopol via python
$pythonScript = __DIR__ . '/python/baixar_boes.py';
$sessionFile = '/tmp/infopol_session.json';
$cmd = sprintf(
    'python3 %s --action search_number --nome %s --session_file %s 2>&1',
    escapeshellarg($pythonScript),
    escapeshellarg($boeAlvo),
    escapeshellarg($sessionFile)
);

echo "Consultando Infopol via túnel...\n";
$output = shell_exec($cmd);

$textoBoe = null;
foreach (explode("\n", $output) as $linha) {
    $linha = trim($linha);
    if (empty($linha) || $linha[0] !== '{') continue;
    $json = json_decode($linha, true);
    if ($json && (!empty($json['data']['texto']))) {
        $textoBoe = $json['data']['texto'];
        break;
    }
}

if (!$textoBoe) {
    echo "ERRO: Não foi possível obter o texto do BOE pelo Infopol!\n";
    echo "Saída do script:\n" . substr($output, 0, 1000) . "\n";
    exit(1);
}
echo "Texto do BOE obtido com sucesso (" . strlen($textoBoe) . " bytes).\n";

// 3. Fazer parsing do BOE usando boe_extractor.py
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
    echo "ERRO: Falha ao fazer o parsing dos dados do BOE!\n";
    echo $parserOutput . "\n";
    exit(1);
}

$dados = $parserRes['data'];
echo "Parsing concluído com sucesso.\n";
echo "Natureza: " . ($dados['natureza'] ?? 'N/A') . "\n";
echo "Data Fato: " . ($dados['data_fato'] ?? 'N/A') . " às " . ($dados['hora_fato'] ?? 'N/A') . "\n";

// 4. Salvar Cache do BOE para acesso rápido no frontend
$cacheDir = storage_path('app/boe_cache');
if (!is_dir($cacheDir)) {
    mkdir($cacheDir, 0775, true);
}
$cacheIaPath = $cacheDir . "/boe_pcpe_{$boeAlvo}_ia.json";
$cacheApfdPath = $cacheDir . "/boe_pcpe_{$boeAlvo}_apfd.json";
file_put_contents($cacheIaPath, json_encode($dados, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
file_put_contents($cacheApfdPath, json_encode($dados, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
echo "Arquivos de cache salvos em storage/app/boe_cache/\n";

// Helper para formatar CPF
function formatarCpf($cpfBruto) {
    $clean = preg_replace('/\D/', '', (string)$cpfBruto);
    if (strlen($clean) === 11 && $clean !== '00000000000') {
        return substr($clean, 0, 3) . '.' . substr($clean, 3, 3) . '.' . substr($clean, 6, 3) . '-' . substr($clean, 9, 2);
    }
    // Regra SISDEPOL: se sem CPF ou inválido, preencher com zeros
    return '000.000.000-00';
}

// Helper para converter data DD/MM/AAAA para YYYY-MM-DD
function formatarDataSql($dataStr) {
    if (!$dataStr) return null;
    $dataStr = trim($dataStr);
    if (preg_match('/^(\d{1,2})\/(\d{1,2})\/(\d{4})$/', $dataStr, $m)) {
        return sprintf('%04d-%02d-%02d', $m[3], $m[2], $m[1]);
    }
    return null;
}

$detalhes = $dados['envolvidos_detalhes'] ?? [];

// Mapear categorias de envolvidos
$categorias = [
    'CONDUTOR' => $dados['condutores'] ?? [],
    'VITIMA' => $dados['vitimas'] ?? [],
    'AUTOR' => $dados['autores'] ?? [],
    'TESTEMUNHA' => $dados['testemunhas'] ?? [],
    'OUTRO' => $dados['outros'] ?? [],
];

// Fallback: se houver condutor único ou outros envolvidos no array de detalhes que não caíram nas listas
if (!empty($dados['condutor']) && is_string($dados['condutor']) && empty($categorias['CONDUTOR'])) {
    $categorias['CONDUTOR'] = [$dados['condutor']];
}

$usuarioId = $cadprincipal->usuario_id ?: 5;
$totalVinculados = 0;

DB::beginTransaction();
try {
    foreach ($categorias as $tipoVinculo => $listaNomes) {
        if (!is_array($listaNomes)) continue;

        foreach ($listaNomes as $nome) {
            $nome = trim($nome);
            if (empty($nome)) continue;

            $info = $detalhes[$nome] ?? [];
            $cpfRaw = $info['cpf'] ?? '';
            $cpfFormatado = formatarCpf($cpfRaw);
            $rg = !empty($info['rg']) ? trim($info['rg']) : null;
            $mae = !empty($info['mae']) ? trim($info['mae']) : null;
            $pai = !empty($info['pai']) ? trim($info['pai']) : null;
            $naturalidade = !empty($info['naturalidade']) ? trim($info['naturalidade']) : null;
            $profissao = !empty($info['profissao']) ? trim($info['profissao']) : null;
            $telefone = !empty($info['telefone']) ? trim($info['telefone']) : null;
            $endereco = !empty($info['endereco']) ? trim($info['endereco']) : null;
            $alcunha = !empty($info['alcunha']) ? trim($info['alcunha']) : null;
            $nascimento = formatarDataSql($info['nascimento'] ?? null);

            $pessoa = null;

            // 1. Se tem CPF válido (não é 000.000.000-00), buscar pelo CPF
            if ($cpfFormatado !== '000.000.000-00') {
                $pessoa = DB::table('cadpessoa')->where('CPF', $cpfFormatado)->first();
            }

            // 2. Se não achou por CPF, buscar por Nome exato
            if (!$pessoa) {
                $pessoa = DB::table('cadpessoa')->where('Nome', $nome)->first();
            }

            // 3. Se ainda não achou e tem mãe, buscar Nome + Mae
            if (!$pessoa && $mae) {
                $pessoa = DB::table('cadpessoa')->where('Nome', 'LIKE', $nome . '%')->where('Mae', $mae)->first();
            }

            $pessoaId = null;
            if ($pessoa) {
                $pessoaId = $pessoa->IdCad;
                echo "  -> Envolvido já existente: [ID {$pessoaId}] {$nome} (CPF: {$pessoa->CPF})\n";
            } else {
                // Cadastrar novo em cadpessoa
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
                echo "  -> Novo envolvido CADASTRADO: [ID {$pessoaId}] {$nome} (CPF: {$cpfFormatado})\n";
            }

            // Vincular ao BOE em boe_pessoas_vinculos
            $vinculoExistente = DB::table('boe_pessoas_vinculos')
                ->where('boe', $boeAlvo)
                ->where('pessoa_id', $pessoaId)
                ->where('tipo_vinculo', $tipoVinculo)
                ->first();

            if (!$vinculoExistente) {
                DB::table('boe_pessoas_vinculos')->insert([
                    'boe' => $boeAlvo,
                    'pessoa_id' => $pessoaId,
                    'tipo_vinculo' => $tipoVinculo,
                    'status_aprovacao' => 'aprovado',
                    'criado_por' => $usuarioId,
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ]);
                echo "     [VÍNCULO CRIADO] Papel: {$tipoVinculo} -> BOE: {$boeAlvo}\n";
                $totalVinculados++;
            } else {
                echo "     [VÍNCULO JÁ EXISTIA] Papel: {$tipoVinculo}\n";
            }
        }
    }

    // 5. Atualizar cadprincipal se dados estiverem vazios
    $updateData = [];

    // Data e Hora do Fato
    if (empty($cadprincipal->data_fato) && !empty($dados['data_fato'])) {
        $dtSql = formatarDataSql($dados['data_fato']);
        if ($dtSql) $updateData['data_fato'] = $dtSql;
    }
    if (empty($cadprincipal->hora_fato) && !empty($dados['hora_fato'])) {
        $h = trim($dados['hora_fato']);
        if (strlen($h) === 5) $h .= ':00';
        $updateData['hora_fato'] = $h;
    }

    // Endereço do Fato
    if (empty($cadprincipal->end_fato) && !empty($dados['end_fato'])) {
        $updateData['end_fato'] = mb_substr(trim($dados['end_fato']), 0, 200);
    }

    // Incidência Penal
    if (empty($cadprincipal->incidencia_penal) && !empty($dados['natureza'])) {
        $updateData['incidencia_penal'] = mb_substr(trim($dados['natureza']), 0, 255);
    }

    // Apreensão
    if (empty($cadprincipal->Apreensao) && !empty($dados['objetos_apreendidos'])) {
        $updateData['Apreensao'] = $dados['objetos_apreendidos'];
    }

    // Regra do IP: se vazio, colocar o padrão com zeros, mas se já tem número, NÃO MEXER
    if (empty($cadprincipal->IP)) {
        $updateData['IP'] = '00000.0000.00000 000.1-3';
    }

    if (!empty($updateData)) {
        $updateData['updated_at'] = Carbon::now();
        DB::table('cadprincipal')->where('id', $cadprincipal->id)->update($updateData);
        echo "cadprincipal atualizado com sucesso (" . implode(', ', array_keys($updateData)) . ").\n";
    }

    DB::commit();
    echo "=== SUCESSO! Total de vínculos processados: {$totalVinculados} ===\n\n";

} catch (\Exception $e) {
    DB::rollBack();
    echo "ERRO DURANTE TRANSAÇÃO: " . $e->getMessage() . "\n";
    exit(1);
}
