<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Certidão - Polícia Ágil - Editor Profissional</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="{{ asset('css/formularios.css') }}" rel="stylesheet">
</head>
<body class="body-declaracao">
    <div class="editor-wrapper">
        <div class="editor-header">
            <h1 class="editor-title">
                <i class="fas fa-magnifying-glass-chart"></i>
                Editor: CERTIDÃO
            </h1>
        </div>

        <!-- CABEÇALHO DO DOCUMENTO -->
        <div class="document-container">
            <div class="document-header">
                <div class="header-content">
                    <img src="{{ asset('images/b_PE.jpg') }}" alt="Brasão de Pernambuco">
                    <div class="header-text">
                        <div class="orgao-principal">POLÍCIA CIVIL DE PERNAMBUCO - PCPE</div>
                        <div class="orgao-secundario">Diretoria Integrada do Interior - 2 da Policia Civil – DINTER - 2</div>
                        <div class="orgao-secundario">Gerência de Controle Operacional do Interior - 2 – GCOI - 2</div>
                        <div class="orgao-secundario">20ª Delegacia Seccional de Polícia – Afogados da Ingazeira – 20ª DESEC</div>
                        <div class="delegacia-info">
                            {{ !empty($dadosArray['delegacia']) ? $dadosArray['delegacia'] : 'NÃO INFORMADO' }} –
                            {{ !empty($dadosArray['cidade']) ? $dadosArray['cidade'] : 'NÃO INFORMADO' }}
                        </div>
                    </div>
                    <img src="{{ asset('images/b_PCPE.png') }}" alt="Brasão da Polícia Civil">
                </div>
            </div>
        </div>

        <!-- ÁREA DO EDITOR -->
        <div class="editor-area">
            <div id="editor" class="preservar-espacamento">

                <p style="text-align: center; line-height: 1.6; margin: 0.2em 0; padding: 0;">
                    <strong style="font-size: 20pt;">CERTIDÃO</strong>
                </p>

                <p style="text-align: right;">
                    <span>{{ $dadosArray['cidade'] ?? 'NÃO INFORMADO' }}, {{ $dadosArray['data_comp'] ?? ($dadosArray['data_ext'] ?? 'NÃO INFORMADO') }}</span>
                </p>

                <p><br></p>

                <p><span>Referência: BOE: {{ $dadosArray['boe'] ?? 'NÃO INFORMADO' }}</span></p>

                <p><span>Procedimento: {{ $dadosArray['ip'] ?? 'NÃO INFORMADO' }}</span></p>

                <p><br></p>
                @php
                    $isValido = function ($val) {
                        if (empty($val)) return false;
                        $limpo = mb_strtoupper(trim((string) $val), 'UTF-8');
                        return !in_array($limpo, ['NÃO INFORMADO', 'NAO INFORMADO', 'N/I', '-', '00/00/0000', '000.000.000-00']);
                    };

                    $nomeEnv = $isValido($dadosArray['nome'] ?? null) ? trim($dadosArray['nome']) : 'NÃO INFORMADO';
                    $partesIdentificacao = [];

                    if ($isValido($dadosArray['nascimento'] ?? null)) {
                        $partesIdentificacao[] = 'nascido(a) em <strong>' . e(trim($dadosArray['nascimento'])) . '</strong>';
                    }

                    $pai = $isValido($dadosArray['pai'] ?? null) ? trim($dadosArray['pai']) : null;
                    $mae = $isValido($dadosArray['mae'] ?? null) ? trim($dadosArray['mae']) : null;
                    if ($pai && $mae) {
                        $partesIdentificacao[] = 'filho(a) de <strong>' . e($pai) . '</strong> e de <strong>' . e($mae) . '</strong>';
                    } elseif ($mae) {
                        $partesIdentificacao[] = 'filho(a) de <strong>' . e($mae) . '</strong>';
                    } elseif ($pai) {
                        $partesIdentificacao[] = 'filho(a) de <strong>' . e($pai) . '</strong>';
                    }

                    if ($isValido($dadosArray['rg'] ?? null)) {
                        $partesIdentificacao[] = 'RG nº <strong>' . e(trim($dadosArray['rg'])) . '</strong>';
                    }

                    if ($isValido($dadosArray['cpf'] ?? null)) {
                        $partesIdentificacao[] = 'CPF nº <strong>' . e(trim($dadosArray['cpf'])) . '</strong>';
                    }

                    $complementoIdentificacao = count($partesIdentificacao) > 0
                        ? ', ' . implode(', ', $partesIdentificacao)
                        : '';
                @endphp

                <p style="text-align: justify;">
                    <span><strong>CERTIFICO</strong>, para os devidos fins, que nesta data esta Unidade Policial realizou consulta ao sistema <strong>POLÍCIA ÁGIL</strong> (https://policiaagil.sds.pe.gov.br), plataforma de integração de dados da Secretaria de Defesa Social do Estado de Pernambuco, com o objetivo de localizar a <strong>Ficha Cadastro Civil</strong> e demais dados cadastrais referentes a <strong>{{ $nomeEnv }}</strong>{!! $complementoIdentificacao !!}, <strong>não sendo encontrados dados ou registros cadastrados</strong> a respeito da referida pessoa na base consultada. O referido é verdade e dou fé.</span>
                </p>

                <p><br></p>

                <p style="text-align: justify;">
                    <span>Dada e passada nesta Cidade de {{ $dadosArray['cidade'] ?? 'Afogados da Ingazeira' }}, Estado de Pernambuco, aos {{ $dadosArray['data_ext'] ?? 'NÃO INFORMADO' }}. Eu, {{ $dadosArray['escrivao'] ?? 'NÃO INFORMADO' }} _______________________, Escrivã(o), a digitei e subscrevo.</span>
                </p>

                <p><br></p>
                <p><br></p>

                <div class="assinatura-area" style="margin-top: 40px; line-height: 1.3;">
                    <table style="width: 100%; border: none;">
                        <tr>
                            <td style="width: 100%; text-align: center; border: none;">
                                ________________________________________<br>
                                <strong>{{ $dadosArray['escrivao'] ?? 'NÃO INFORMADO' }}</strong><br>
                                Escrivão de Polícia
                            </td>
                        </tr>
                    </table>
                </div>

            </div>

            <div class="editor-stats">
                <div class="stat-item">
                    <i class="fas fa-keyboard"></i>
                    <span id="char-count">0 caracteres</span>
                </div>
                <div class="stat-item">
                    <i class="fas fa-file-word"></i>
                    <span id="word-count">0 palavras</span>
                </div>
                <div class="stat-item">
                    <i class="fas fa-paragraph"></i>
                    <span id="paragraph-count">0 parágrafos</span>
                </div>
                <div class="stat-item">
                    <i class="fas fa-clock"></i>
                    <span>Última alteração: <span id="last-modified">Agora</span></span>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/tinymce/6.8.3/tinymce.min.js" referrerpolicy="origin"></script>
    <script src="{{ asset('js/DocumentoService.js') }}?v={{ time() }}"></script>

    <!-- Dados para JavaScript -->
    <script>
        window.dadosParaImpressao = @json($dadosArray);
    </script>

    <script src="{{ asset('js/pages/pecas/CertidaoNadaConstaPoliciaAgil.js') }}?v={{ time() }}"></script>
</body>
</html>
