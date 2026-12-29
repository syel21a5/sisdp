<?php

namespace App\Services;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class BoeExtractorService
{
    public const EXTRACTOR_VERSION = 3;

    private const PLACEHOLDERS_PESSOA = [
        'DESCONHECIDO', 'DESCONHECIDA', 'NAO INFORMADO', 'NÃO INFORMADO',
        'NAO CONSTA', 'NÃO CONSTA', 'IGNORADO', 'IGNORADA',
        'SEM IDENTIFICACAO', 'SEM IDENTIFICAÇÃO', 'NAO IDENTIFICADO', 'NÃO IDENTIFICADO',
        'N/A', 'NI', 'NAO', 'NÃO'
    ];

    private const VALORES_VAZIOS = [
        '', 'NAO', 'NÃO', 'NAO INFORMADO', 'NÃO INFORMADO', 'NAO INFORMADA', 'NÃO INFORMADA',
        'DESCONHECIDO', 'DESCONHECIDA', 'NAO CONSTA', 'NÃO CONSTA', 'N/A', 'NI',
        'SEM CHIP', 'NAO POSSUI', 'NÃO POSSUI', 'INDEFINIDO', 'IGNORADO', 'IGNORADA',
        'PERNAMBUCO', 'PERNAMBUCO-PE', 'PERNAMBUCO/PE', 'BRASIL'
    ];

    private function shouldBypassCache(array $dados, string $type): bool
    {
        if (($dados['_extractor_v'] ?? 0) < self::EXTRACTOR_VERSION) {
            return true;
        }

        if ($type === 'veiculo') {
            return empty($dados['veiculos']) || !is_array($dados['veiculos']);
        }

        if ($type === 'celular') {
            return empty($dados['celulares']) || !is_array($dados['celulares']);
        }

        if ($type === 'apfd' || $type === 'administrativo' || $type === 'intimacao') {
            if (!empty($dados['objetos_apreendidos']) && strpos($dados['objetos_apreendidos'], "\n") === false && strpos($dados['objetos_apreendidos'], " / ") !== false) {
                return true;
            }
        }

        return false;
    }

    public static function removerAcentos(string $texto): string
    {
        if ($texto === '') {
            return '';
        }
        $map = [
            'Á'=>'A','À'=>'A','Â'=>'A','Ã'=>'A','Ä'=>'A','á'=>'a','à'=>'a','â'=>'a','ã'=>'a','ä'=>'a',
            'É'=>'E','È'=>'E','Ê'=>'E','Ë'=>'E','é'=>'e','è'=>'e','ê'=>'e','ë'=>'e',
            'Í'=>'I','Ì'=>'I','Î'=>'I','Ï'=>'I','í'=>'i','ì'=>'i','î'=>'i','ï'=>'i',
            'Ó'=>'O','Ò'=>'O','Ô'=>'O','Õ'=>'O','Ö'=>'O','ó'=>'o','ò'=>'o','ô'=>'o','õ'=>'o','ö'=>'o',
            'Ú'=>'U','Ù'=>'U','Û'=>'U','Ü'=>'U','ú'=>'u','ù'=>'u','û'=>'u','ü'=>'u',
            'Ç'=>'C','ç'=>'c','Ñ'=>'N','ñ'=>'n'
        ];
        return strtr($texto, $map);
    }

    public static function normalizarNomePessoa(?string $nome): string
    {
        $nome = trim((string) $nome);
        if ($nome === '') {
            return '';
        }
        $nome = preg_replace('/^(?:F[ÍI]SICA\s+PESSOA|JUR[ÍI]DICA\s+PESSOA|F[ÍI]SICA|JUR[ÍI]DICA):\s*/iu', '', $nome);
        $nome = preg_replace('/^SEM\s+DEFICI[ÊE]NCIAS?\s+/iu', '', $nome);
        $nome = mb_strtoupper(self::removerAcentos($nome), 'UTF-8');
        $nome = preg_replace('/\s+/', ' ', $nome);
        return trim((string) $nome, " ,;.-\t\n\r\0\x0B");
    }

    public static function ehPlaceholderPessoa(?string $nome): bool
    {
        $norm = self::normalizarNomePessoa($nome);
        if ($norm === '' || mb_strlen($norm) < 3) {
            return true;
        }
        return in_array($norm, self::PLACEHOLDERS_PESSOA, true);
    }

    private static function limparValorCampo(?string $val, bool $isNaturalidade = false): string
    {
        $s = trim((string) $val);
        if ($s === '') {
            return '';
        }
        $s = preg_replace('/\s+/', ' ', $s);
        $norm = mb_strtoupper(self::removerAcentos($s), 'UTF-8');
        $listaVazios = [
            '', 'NAO', 'NAO INFORMADO', 'NAO INFORMADA', 'DESCONHECIDO', 'DESCONHECIDA',
            'NAO CONSTA', 'N/A', 'NI', 'SEM CHIP', 'NAO POSSUI', 'INDEFINIDO', 'IGNORADO', 'IGNORADA'
        ];
        if (in_array($norm, $listaVazios, true)) {
            return '';
        }
        if ($isNaturalidade && in_array($norm, ['PERNAMBUCO', 'PERNAMBUCO-PE', 'PERNAMBUCO/PE', 'PE', 'BRASIL'], true)) {
            return '';
        }
        return trim($s, " ,;.-\t\n\r\0\x0B");
    }

    public static function formatarDataPadrao(?string $data): string
    {
        $s = self::limparValorCampo($data);
        if ($s === '') {
            return '';
        }
        if (preg_match('/\b(\d{1,2})\/(\d{1,2})\/(\d{2,4})\b/', $s, $m)) {
            $d = (int) $m[1];
            $mo = (int) $m[2];
            $y = $m[3];
            if (strlen($y) === 2) {
                $y = ((int) $y <= 50 ? '20' : '19') . $y;
            }
            if ($d >= 1 && $d <= 31 && $mo >= 1 && $mo <= 12) {
                return sprintf('%02d/%02d/%s', $d, $mo, $y);
            }
        }
        if (preg_match('/\b(\d{4})-(\d{1,2})-(\d{1,2})\b/', $s, $m)) {
            $y = $m[1];
            $mo = (int) $m[2];
            $d = (int) $m[3];
            if ($d >= 1 && $d <= 31 && $mo >= 1 && $mo <= 12) {
                return sprintf('%02d/%02d/%s', $d, $mo, $y);
            }
        }
        return '';
    }

    public static function formatarCpfCnpj(?string $doc): string
    {
        $s = self::limparValorCampo($doc);
        if ($s === '') {
            return '';
        }
        $digits = preg_replace('/\D/', '', $s);
        if (strlen($digits) === 11) {
            return substr($digits, 0, 3) . '.' . substr($digits, 3, 3) . '.' . substr($digits, 6, 3) . '-' . substr($digits, 9, 2);
        }
        if (strlen($digits) === 14) {
            return substr($digits, 0, 2) . '.' . substr($digits, 2, 3) . '.' . substr($digits, 5, 3) . '/' . substr($digits, 8, 4) . '-' . substr($digits, 12, 2);
        }
        return '';
    }

    public static function formatarTelefone(?string $tel): string
    {
        $s = self::limparValorCampo($tel);
        if ($s === '') {
            return '';
        }
        $digits = preg_replace('/\D/', '', $s);
        if ($digits === '' || preg_match('/^0+$/', $digits)) {
            return '';
        }
        if (str_starts_with($digits, '55') && (strlen($digits) === 12 || strlen($digits) === 13)) {
            $digits = substr($digits, 2);
        }
        if (strlen($digits) === 11) {
            return sprintf('(%s) %s-%s', substr($digits, 0, 2), substr($digits, 2, 5), substr($digits, 7, 4));
        }
        if (strlen($digits) === 10) {
            return sprintf('(%s) %s-%s', substr($digits, 0, 2), substr($digits, 2, 4), substr($digits, 6, 4));
        }
        if (strlen($digits) === 9) {
            return sprintf('%s-%s', substr($digits, 0, 5), substr($digits, 5, 4));
        }
        if (strlen($digits) === 8) {
            return sprintf('%s-%s', substr($digits, 0, 4), substr($digits, 4, 4));
        }
        return '';
    }

    public static function mapearEstadoCivil(?string $val): string
    {
        $s = self::limparValorCampo($val);
        if ($s === '') {
            return '';
        }
        $norm = mb_strtoupper(self::removerAcentos($s), 'UTF-8');
        if (str_contains($norm, 'SOLTEIR')) return 'Solteiro(a)';
        if (str_contains($norm, 'CASAD')) return 'Casado(a)';
        if (str_contains($norm, 'DIVORCIAD')) return 'Divorciado(a)';
        if (str_contains($norm, 'VIUV')) return 'Viúvo(a)';
        if (str_contains($norm, 'SEPARAD') || str_contains($norm, 'DESQUITAD')) return 'Separado(a)';
        if (str_contains($norm, 'AMASIAD') || str_contains($norm, 'UNIAO ESTAVEL') || str_contains($norm, 'COMPANHEIR') || str_contains($norm, 'CONVIVENT')) {
            return 'União Estável';
        }
        return '';
    }

    public static function mapearEscolaridade(?string $val): string
    {
        $s = self::limparValorCampo($val);
        if ($s === '') {
            return '';
        }
        $norm = mb_strtoupper(self::removerAcentos($s), 'UTF-8');
        $norm = preg_replace('/[º°\.]/u', '', $norm);
        $norm = trim((string) preg_replace('/\s+/', ' ', $norm));

        if (str_contains($norm, 'ANALFABET') || str_contains($norm, 'SEM INSTRUCAO') || str_contains($norm, 'NAO ALFABETIZAD')) {
            return 'Analfabeto';
        }
        if (str_contains($norm, 'POS GRAD') || str_contains($norm, 'POS-GRAD') || str_contains($norm, 'ESPECIALIZACAO') || str_contains($norm, 'MESTRAD') || str_contains($norm, 'DOUTORAD')) {
            return 'Pós-graduação';
        }
        if (str_contains($norm, '3') || str_contains($norm, 'SUPERIOR') || str_contains($norm, 'UNIVERSIT') || str_contains($norm, 'GRADUACAO')) {
            return str_contains($norm, 'INCOMPLET') ? 'Superior Incompleto' : 'Superior Completo';
        }
        if (str_contains($norm, '2') || str_contains($norm, 'MEDIO') || str_contains($norm, 'COLEGIAL') || str_contains($norm, 'TECNIC')) {
            return str_contains($norm, 'INCOMPLET') ? 'Médio Incompleto' : 'Médio Completo';
        }
        if (str_contains($norm, '1') || str_contains($norm, 'FUNDAMENTAL') || str_contains($norm, 'PRIMARI') || str_contains($norm, 'GINASI')) {
            return str_contains($norm, 'INCOMPLET') ? 'Fundamental Incompleto' : 'Fundamental Completo';
        }
        if (str_contains($norm, 'ALFABETIZAD') || str_contains($norm, 'LE E ESCREVE')) {
            return 'Fundamental Incompleto';
        }
        return '';
    }

    private function formatarObjetosApreendidos(?string $texto, string $textoRaw = ''): string
    {
        if (empty($texto)) {
            return '';
        }

        // Trava de ouro contra deslizes da IA: se o texto bruto do BOE possui marcações
        // explícitas "Objeto apreendido:" e NENHUMA delas é "Sim", não houve apreensão policial!
        if ($textoRaw !== '' && preg_match_all('/Objeto\s+apreendido:\s*(Sim|N[ãa]o)/iu', $textoRaw, $mApr)) {
            $temSim = false;
            foreach ($mApr[1] as $flag) {
                if (mb_strtoupper(self::removerAcentos($flag), 'UTF-8') === 'SIM') {
                    $temSim = true;
                    break;
                }
            }
            if (!$temSim) {
                return '';
            }
        }

        // Só quebra " / " em nova linha quando separa múltiplos objetos distintos (e NÃO dentro de "AUTOMOVEL / VW / CROSS FOX" ou "CREDITO / MASTERCARD")
        if (strpos($texto, "\n") === false && strpos($texto, " / ") !== false) {
            $texto = preg_replace('/\s+\/\s+(?=(?:CELULAR|VEICULO|VEÍCULO|ARMA|DROGA|ENTORPECENTE|DOCUMENTO|VALOR|MOEDA|CARTAO|CARTÃO|FACA|OBJETO)\b)/iu', "\n", $texto);
        }

        $categorias = ['CELULAR', 'VEICULO', 'VEÍCULO', 'OUTRO', 'OUTROS', 'ARMA', 'DROGA', 'DOCUMENTO', 'VALOR', 'TELEFONE', 'MUNICAO', 'MUNIÇÃO'];
        foreach ($categorias as $cat) {
            $texto = preg_replace('/(?<!\n)\s*\b(' . $cat . ')\s*-\s*(?!\d)/i', "\n$1 - ", $texto);
        }

        $linhas = explode("\n", $texto);
        $linhasFormatadas = [];

        foreach ($linhas as $linha) {
            $linha = trim($linha);
            if (empty($linha)) {
                continue;
            }

            // Descarta linhas que a IA tenha copiado do resumo superior ou que marquem "Objeto apreendido: Não"
            if (preg_match('/Objeto\s+apreendido:\s*N[ãa]o/iu', $linha)) {
                continue;
            }
            if (preg_match('/\((?:Usado na gera[çc][ãa]o da ocorr[êe]ncia|Produto de crime contra o patrim[ôo]nio|Outros motivos)\)/iu', $linha)) {
                continue;
            }

            $linha = ltrim($linha, '- *•');

            $ruidos = [
                'Mod: NAO INFORMADO', 'Mod: NÃO INFORMADO',
                'Cor: NAO INFORMADO', 'Cor: NÃO INFORMADO',
                'Marca: NAO INFORMADO', 'Marca: NÃO INFORMADO',
                'Mod: N/A', 'Cor: N/A', 'Marca: N/A',
                'Objeto apreendido: Sim', 'Objeto Apreendido: SIM',
                '(VEICULO)', '(VEÍCULO)', '(CELULAR)', '(ARMA)', '(DROGA)', '(OBJETO)',
                'VEICULO VEICULO', 'VEÍCULO VEÍCULO', 'CELULAR CELULAR'
            ];
            foreach ($ruidos as $ruido) {
                $linha = preg_replace('/' . preg_quote($ruido, '/') . '/i', '', $linha);
            }

            $linha = preg_replace('/,\s*,+/', ',', $linha);
            $linha = preg_replace('/-\s*,/', '-', $linha);
            $linha = preg_replace('/,\s*-/', '-', $linha);
            $linha = preg_replace('/,\s*$/', '', $linha);
            // Formata espaço após vírgula sem quebrar casas decimais como "R$ 385,55" ou "1,5"
            $linha = preg_replace('/(?<!\d)\s*,\s*|\s*,\s*(?!\d)/', ', ', $linha);
            $linha = preg_replace('/\s+/', ' ', $linha);
            $linha = trim($linha, " ,-\t\n\r\0\x0B");

            if (!empty($linha)) {
                $linhasFormatadas[] = "- " . $linha;
            }
        }

        return implode("\n\n", array_values(array_unique($linhasFormatadas)));
    }

    private function sanitizeEnvolvidos(array $dados, string $textoRaw = ''): array
    {
        // Identifica policial registrador do BO para garantir que nunca entre como envolvido por deslize da IA
        $registradorNome = '';
        if ($textoRaw !== '' && preg_match('/B\.O\.\s*registrado\s+pelo\s+policial:\s*([^\-\n]+)/iu', $textoRaw, $mReg)) {
            $registradorNome = self::normalizarNomePessoa($mReg[1]);
        }

        $keys = ['autores', 'vitimas', 'condutor', 'testemunhas', 'outros'];
        foreach ($keys as $k) {
            if (!isset($dados[$k]) || !is_array($dados[$k])) {
                $dados[$k] = [];
            }
            $limpos = [];
            foreach ($dados[$k] as $item) {
                if (is_array($item)) {
                    $item = $item['nome'] ?? '';
                }
                $nome = self::normalizarNomePessoa((string) $item);
                if ($nome === '' || self::ehPlaceholderPessoa($nome)) {
                    continue;
                }
                if ($registradorNome !== '' && $nome === $registradorNome && $k === 'outros') {
                    continue;
                }
                if (!in_array($nome, $limpos, true)) {
                    $limpos[] = $nome;
                }
            }
            $dados[$k] = $limpos;
        }

        $removeFromList = function (array $target, array $removeLists): array {
            $remSet = [];
            foreach ($removeLists as $rem) {
                foreach ($rem as $r) {
                    $remSet[$r] = true;
                }
            }
            return array_values(array_filter($target, fn($x) => !isset($remSet[$x])));
        };

        // Hierarquia estrita: Autores > Vitimas > Condutor > Testemunhas > Outros
        $dados['vitimas'] = $removeFromList($dados['vitimas'], [$dados['autores']]);
        $dados['condutor'] = $removeFromList($dados['condutor'], [$dados['autores'], $dados['vitimas']]);
        $dados['testemunhas'] = $removeFromList($dados['testemunhas'], [$dados['autores'], $dados['vitimas'], $dados['condutor']]);
        $dados['outros'] = $removeFromList($dados['outros'], [$dados['autores'], $dados['vitimas'], $dados['condutor'], $dados['testemunhas']]);

        // Remove entidades coletivas da lista "outros"
        $dados['outros'] = array_values(array_filter($dados['outros'], function ($x) {
            return !preg_match('/^(?:A\s+)?(?:SOCIEDADE|COLETIVIDADE|ESTADO)\b/', $x);
        }));

        return $dados;
    }

    /**
     * Pós-processador determinístico universal (aplicado tanto no Motor Nativo quanto na IA).
     */
    public function normalizarDadosExtraidos(array $dados, string $textoRaw = ''): array
    {
        $dados['_extractor_v'] = self::EXTRACTOR_VERSION;

        // 1. Datas, BOE e BO PM complementar
        $dados['data_fato'] = self::formatarDataPadrao($dados['data_fato'] ?? ($dados['data'] ?? ''));
        $dados['data'] = $dados['data_fato'];
        $dados['ip'] = trim((string) ($dados['ip'] ?? ''));
        $dados['boe'] = trim((string) ($dados['boe'] ?? ''));
        $dados['boe_pm'] = trim((string) ($dados['boe_pm'] ?? ''));

        // Se boe_pm for igual a um BOE PCPE (ex: 25E...), limpa e busca BO PM real no texto
        if (!empty($dados['boe_pm']) && preg_match('/^\d{2}E\d+$/i', $dados['boe_pm'])) {
            $dados['boe_pm'] = '';
        }
        if (empty($dados['boe_pm']) && $textoRaw !== '') {
            if (preg_match('/Complementa\s+o\s+BO\s*(?:PM)?\s*N[úu]mero:\s*(\d{2}M\d+|M-?\d{6,}|\d{12,})\b/iu', $textoRaw, $pmMatch)) {
                $dados['boe_pm'] = strtoupper(trim($pmMatch[1]));
            } elseif (preg_match('/BOLETIM\s+DE\s+OCORR[ÊE]NCIA\s+(?:PM\s+)?(?:DE\s+)?N[ÚU]MERO[:\s]+(\d{13,20}|\d{2}M\d{8,12})\b/iu', $textoRaw, $pmMatch2)) {
                $dados['boe_pm'] = strtoupper(trim($pmMatch2[1]));
            } elseif (preg_match('/\bBO\s*PM(?:PE)?\s*(?:N[º°o\.]*)?[:\s]+(\d{13,20}|\d{2}M\d{8,12})\b/iu', $textoRaw, $pmMatch3)) {
                $dados['boe_pm'] = strtoupper(trim($pmMatch3[1]));
            }
        }

        // Garante todas as naturezas caso a IA tenha extraído apenas a primeira
        if ($textoRaw !== '' && preg_match_all('/Natureza:\s*(.*?)(?=\n\s*Data:)/isu', $textoRaw, $mNats) && count($mNats[1]) > 1) {
            $todasNats = [];
            foreach ($mNats[1] as $n) {
                $nc = trim((string) preg_replace('/\s+/', ' ', self::removerAcentos($n)));
                if ($nc !== '' && !in_array($nc, $todasNats, true)) {
                    $todasNats[] = $nc;
                }
            }
            if (count($todasNats) > 1 && substr_count((string) ($dados['natureza'] ?? ''), '/') < (count($todasNats) - 1)) {
                $dados['natureza'] = implode(' / ', $todasNats);
            }
        }

        if (!empty($dados['end_fato']) && is_string($dados['end_fato'])) {
            $endFato = trim((string) preg_replace('/\s+/', ' ', $dados['end_fato']));
            if (strlen($endFato) > 200) {
                $endFato = substr($endFato, 0, 197) . '...';
            }
            $dados['end_fato'] = $endFato;
        }

        // 2. Sanitizar listas de envolvidos e hierarquia de papéis
        $dados = $this->sanitizeEnvolvidos($dados, $textoRaw);

        // 3. Normalizar detalhes de cada pessoa em envolvidos_detalhes
        $detalhesOrig = isset($dados['envolvidos_detalhes']) && is_array($dados['envolvidos_detalhes'])
            ? $dados['envolvidos_detalhes']
            : [];
        $detalhesNorm = [];

        foreach ($detalhesOrig as $chaveNome => $det) {
            if (!is_array($det)) {
                continue;
            }
            $nomeLimpo = self::normalizarNomePessoa($det['nome'] ?? (string) $chaveNome);
            if ($nomeLimpo === '' || self::ehPlaceholderPessoa($nomeLimpo)) {
                continue;
            }

            $end = self::limparValorCampo($det['endereco'] ?? '');
            if ($end !== '') {
                $end = preg_replace('/\s*Rela[çc][ãa]o\s+Intra-familiar.*$/iu', '', $end);
                $end = trim((string) $end, " ,;-");
                if (strlen($end) > 200) {
                    $end = substr($end, 0, 197) . '...';
                }
            }

            $detalhesNorm[$nomeLimpo] = [
                'nome'          => $nomeLimpo,
                'tipo'          => self::limparValorCampo($det['tipo'] ?? ''),
                'cpf'           => self::formatarCpfCnpj($det['cpf'] ?? ''),
                'rg'            => self::limparValorCampo($det['rg'] ?? ''),
                'nascimento'    => self::formatarDataPadrao($det['nascimento'] ?? ''),
                'mae'           => self::limparValorCampo($det['mae'] ?? ''),
                'pai'           => self::limparValorCampo($det['pai'] ?? ''),
                'naturalidade'  => self::limparValorCampo($det['naturalidade'] ?? '', true),
                'profissao'     => self::limparValorCampo($det['profissao'] ?? ''),
                'endereco'      => $end,
                'estado_civil'  => self::mapearEstadoCivil($det['estado_civil'] ?? ''),
                'escolaridade'  => self::mapearEscolaridade($det['escolaridade'] ?? ($det['instrucao'] ?? '')),
                'telefone'      => self::formatarTelefone($det['telefone'] ?? ''),
                'alcunha'       => self::limparValorCampo($det['alcunha'] ?? ($det['apelido'] ?? '')),
            ];
        }
        $dados['envolvidos_detalhes'] = $detalhesNorm;

        // 4. Limpar entradas fantasmas (vazias) em veiculos e celulares
        $veiculosLimpos = [];
        if (!empty($dados['veiculos']) && is_array($dados['veiculos'])) {
            foreach ($dados['veiculos'] as $v) {
                if (!is_array($v)) continue;
                $mod = self::limparValorCampo($v['marca_modelo'] ?? '');
                $placa = strtoupper((string) preg_replace('/[\-\s]/', '', self::limparValorCampo($v['placa'] ?? '')));
                if ($placa === 'XXX0000') $placa = '';
                $chassi = strtoupper(self::limparValorCampo($v['chassi'] ?? ''));
                $cor = self::limparValorCampo($v['cor'] ?? '');
                $prop = self::normalizarNomePessoa($v['proprietario'] ?? ($v['pessoa'] ?? ''));
                if (self::ehPlaceholderPessoa($prop)) $prop = '';

                if ($mod === '' && $placa === '' && $chassi === '') {
                    continue;
                }
                $v['marca_modelo'] = $mod;
                $v['placa'] = $placa;
                $v['chassi'] = $chassi;
                $v['cor'] = $cor;
                $v['proprietario'] = $prop;
                $veiculosLimpos[] = $v;
            }
        }
        $dados['veiculos'] = $veiculosLimpos;

        $celularesLimpos = [];
        if (!empty($dados['celulares']) && is_array($dados['celulares'])) {
            foreach ($dados['celulares'] as $c) {
                if (!is_array($c)) continue;
                $mod = self::limparValorCampo($c['marca_modelo'] ?? '');
                $imei1 = self::limparValorCampo($c['imei1'] ?? '');
                $imei2 = self::limparValorCampo($c['imei2'] ?? '');
                // Rejeita número de telefone colocado por engano como IMEI
                if (preg_match('/OPERADORA|\(\d{2}\)|\d{2}\.\d\.\d{4}/i', $imei1)) $imei1 = '';
                if (preg_match('/OPERADORA|\(\d{2}\)|\d{2}\.\d\.\d{4}/i', $imei2)) $imei2 = '';
                $prop = self::normalizarNomePessoa($c['proprietario'] ?? ($c['pessoa'] ?? ''));
                if (self::ehPlaceholderPessoa($prop)) $prop = '';

                if ($mod === '' && $imei1 === '' && $imei2 === '') {
                    continue;
                }
                $c['marca_modelo'] = $mod;
                $c['imei1'] = $imei1;
                $c['imei2'] = $imei2;
                $c['proprietario'] = $prop;
                $celularesLimpos[] = $c;
            }
        }
        $dados['celulares'] = $celularesLimpos;

        // 5. Formatar objetos_apreendidos (respeitando Objeto apreendido: Sim)
        $dados['objetos_apreendidos'] = $this->formatarObjetosApreendidos($dados['objetos_apreendidos'] ?? '', $textoRaw);

        // 6. Enriquecer proprietário padrão de veículos/celulares quando ausente
        $pickFirstHuman = function (array $arr): ?string {
            foreach ($arr as $v) {
                if (is_string($v) && trim($v) !== '' && !preg_match('/^(?:A\s+)?(?:SOCIEDADE|COLETIVIDADE|ESTADO)\b/', $v)) {
                    return trim($v);
                }
            }
            return null;
        };

        $proprietarioPadrao =
            $pickFirstHuman($dados['autores'] ?? []) ??
            $pickFirstHuman($dados['vitimas'] ?? []) ??
            $pickFirstHuman($dados['condutor'] ?? []) ??
            $pickFirstHuman($dados['testemunhas'] ?? []) ??
            $pickFirstHuman($dados['outros'] ?? []);

        if ($proprietarioPadrao) {
            foreach ($dados['veiculos'] as $i => $v) {
                if (empty($v['proprietario']) && empty($v['pessoa'])) {
                    $dados['veiculos'][$i]['proprietario'] = $proprietarioPadrao;
                }
            }
            foreach ($dados['celulares'] as $i => $c) {
                if (empty($c['proprietario']) && empty($c['pessoa'])) {
                    $dados['celulares'][$i]['proprietario'] = $proprietarioPadrao;
                }
            }
        }

        return $dados;
    }

    public function extract(Request $request, string $type): array
    {
        try {
            $tmpPath = '';
            $contentHash = '';

            if ($request->hasFile('pdfBOE') && $request->file('pdfBOE')->isValid()) {
                $pdf = $request->file('pdfBOE');
                $contentHash = md5_file($pdf->getRealPath());
                $tmpPath = sys_get_temp_dir() . "/boe_{$type}_upload_" . uniqid() . '.pdf';
                $pdf->move(sys_get_temp_dir(), basename($tmpPath));
            } else {
                $texto = $request->input('textoBOE', '');
                if (empty(trim($texto))) {
                    return ['success' => false, 'message' => 'Escolha um PDF ou cole o texto do BOE antes de processar.', 'status' => 400];
                }
                $contentHash = md5($texto);
                $tmpPath = sys_get_temp_dir() . "/boe_{$type}_texto_" . uniqid() . '.txt';
                file_put_contents($tmpPath, $texto);
            }

            $cacheDir = storage_path('app/boe_cache');
            if (!file_exists($cacheDir)) {
                mkdir($cacheDir, 0755, true);
            }

            $cacheFileHashComplete = $cacheDir . "/hash_{$contentHash}_apfd.json";
            if (file_exists($cacheFileHashComplete)) {
                $cachedData = json_decode(file_get_contents($cacheFileHashComplete), true);
                if ($cachedData && !$this->shouldBypassCache($cachedData, $type)) {
                    $cachedData = $this->normalizarDadosExtraidos($cachedData, $cachedData['texto_raw'] ?? '');
                    @unlink($tmpPath);
                    return [
                        'success' => true,
                        'dados' => $cachedData,
                        'cached' => true,
                        'cache_type' => 'hash'
                    ];
                }
            }

            $boeFromFile = $this->quickExtractBoeNumber($tmpPath);
            if ($boeFromFile) {
                $boeLimpo = preg_replace('/[^A-Za-z0-9]/', '', $boeFromFile);
                $cacheFileBoePC = $cacheDir . "/boe_pcpe_{$boeLimpo}_apfd.json";
                $cacheFileBoePM = $cacheDir . "/boe_pm_{$boeLimpo}_apfd.json";
                $cacheFileBoeAntigo = $cacheDir . "/boe_{$boeLimpo}_apfd.json";

                $cacheTarget = null;
                if (file_exists($cacheFileBoePC)) $cacheTarget = $cacheFileBoePC;
                elseif (file_exists($cacheFileBoePM)) $cacheTarget = $cacheFileBoePM;
                elseif (file_exists($cacheFileBoeAntigo)) $cacheTarget = $cacheFileBoeAntigo;

                if ($cacheTarget) {
                    $cachedData = json_decode(file_get_contents($cacheTarget), true);
                    if ($cachedData && !$this->shouldBypassCache($cachedData, $type)) {
                        $cachedData = $this->normalizarDadosExtraidos($cachedData, $cachedData['texto_raw'] ?? '');
                        @unlink($tmpPath);
                        return [
                            'success' => true,
                            'dados' => $cachedData,
                            'cached' => true,
                            'cache_type' => 'boe'
                        ];
                    }
                }
            }

            $motorUrl = env('MOTOR_URL', 'http://localhost:8001') . '/extract-boe';
            $response = \Illuminate\Support\Facades\Http::timeout(120)->post($motorUrl, [
                'file_path' => $tmpPath,
                'type' => 'apfd'
            ]);

            @unlink($tmpPath);

            if (!$response->successful()) {
                Log::error("Microserviço Python falhou (apfd): " . $response->body());
                return ['success' => false, 'message' => "Falha ao conectar no Motor Python ou erro interno.", 'status' => 500];
            }

            $json = $response->json();

            if (is_array($json) && isset($json['success'])) {
                if ($json['success']) {
                    $rawDados = $json['dados'] ?? [];
                    $dados = $this->normalizarDadosExtraidos($rawDados, $rawDados['texto_raw'] ?? '');

                    file_put_contents($cacheFileHashComplete, json_encode($dados, JSON_UNESCAPED_UNICODE));

                    if (!empty($dados['boe'])) {
                        $boeLimpo = preg_replace('/[^A-Za-z0-9]/', '', $dados['boe']);
                        $cacheFileBoe = $cacheDir . "/boe_pcpe_{$boeLimpo}_apfd.json";
                        file_put_contents($cacheFileBoe, json_encode($dados, JSON_UNESCAPED_UNICODE));
                    } elseif (!empty($dados['boe_pm'])) {
                        // Só salva como boe_pm_* quando o documento em si é um BO PM puro
                        $boeLimpoPM = preg_replace('/[^A-Za-z0-9]/', '', $dados['boe_pm']);
                        $cacheFileBoePM = $cacheDir . "/boe_pm_{$boeLimpoPM}_apfd.json";
                        file_put_contents($cacheFileBoePM, json_encode($dados, JSON_UNESCAPED_UNICODE));
                    }

                    return [
                        'success' => true,
                        'dados' => $dados,
                        'cached' => false
                    ];
                } else {
                    $msg = $json['error'] ?? 'Erro desconhecido no script Python.';
                    Log::warning("Extração nativa parcial (apfd): " . $msg);
                    return [
                        'success' => true,
                        'dados' => [],
                        'cached' => false,
                        'obs' => "Extração nativa não localizou todos os dados. Use a Inteligência Artificial para melhor resultado."
                    ];
                }
            }

            Log::error("Script Python falhou brutalmente (apfd):\n" . $response->body());
            return [
                'success' => true,
                'dados' => [],
                'cached' => false,
                'obs' => "Falha estrutural ao executar Python. Por favor, preencha manualmente."
            ];
        } catch (\Exception $e) {
            Log::error("Exceção na extração de BOE ({$type}): " . $e->getMessage());
            return ['success' => false, 'message' => "Erro Interno do Servidor: " . $e->getMessage(), 'status' => 500];
        }
    }

    private function quickExtractBoeNumber(string $filePath): ?string
    {
        try {
            $ext = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
            if ($ext === 'txt') {
                $content = file_get_contents($filePath);
                if (
                    preg_match('/BOLETIM DE OCORR[ÊE]NCIA\s*(?:\(COMPLETO\))?\s*\n?\s*N[º°o\.]*[:\.]?\s*(\d+[A-Z]\d+|\d{10,})\b/iu', $content, $m) ||
                    preg_match('/\b(\d{2}[A-Z]\d{9,12})\b/i', $content, $m)
                ) {
                    return $m[1];
                }
                return null;
            }

            try {
                $motorUrl = env('MOTOR_URL', 'http://localhost:8001') . '/quick-extract';
                $response = \Illuminate\Support\Facades\Http::timeout(5)->post($motorUrl, [
                    'file_path' => $filePath
                ]);
                if ($response->successful() && $response->json('boe')) {
                    return $response->json('boe');
                }
            } catch (\Exception $apiEx) {
                Log::warning("API quick-extract indisponível. Fallback desativado: " . $apiEx->getMessage());
            }

            return null;
        } catch (\Exception $e) {
            Log::warning("quickExtractBoeNumber falhou: " . $e->getMessage());
            return null;
        }
    }
}
