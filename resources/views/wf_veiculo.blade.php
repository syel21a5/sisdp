<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>SisDP - Controle de Veículos</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Bootstrap 5 e Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

    <!-- jQuery UI para autocomplete -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.css">

    <!-- Flatpickr para seletores de data/hora -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

    <!-- DataTables Bootstrap 5 -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">

    <!-- Seu CSS personalizado -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}?v={{ time() }}_veiculoPro">


    <!-- Previne o flash branco lendo o tema antes do render -->
    <script>
        if (localStorage.getItem('sisdp_theme') === 'dark') {
            document.documentElement.setAttribute('data-bs-theme', 'dark');
        }
    </script>
</head>
<body>
    <!-- Menu Lateral -->
    @include('components.sidebar')

    <!-- Botão para recolher/expandir menu -->
    <button class="menu-collapse-btn" id="menuCollapseBtn">
        <i class="bi bi-list"></i>
    </button>

    <!-- Conteúdo Principal -->
    <div class="main-content">
        <div class="container">

            <!-- Cabeçalho Profissional -->
            <div class="header-container">
                <div class="page-header">
                    <h1 class="page-title">
                        <img src="{{ asset('images/police_avatar.ico') }}" alt="Logo" class="me-2">
                        SisDP - Controle de Veículos
                    </h1>
                </div>
                <div class="system-info">
                    <div class="system-date" id="currentDateTime">{{ date('d/m/Y H:i:s') }}</div>
                    <div class="system-user">Usuário: {{ Auth::user()->nome ?? 'Administrador' }}</div>
                </div>
            </div>

            <div class="mt-4">
                    
                    <!-- Card 1: Cadastro do Veículo -->
                    <div class="card border-0 shadow-sm mb-4" style="border-radius: 12px; overflow: hidden;">
                        <div class="card-header bg-white py-3 px-4 border-bottom d-flex align-items-center justify-content-between">
                            <div class="d-flex align-items-center gap-2">
                                <div class="rounded-circle d-flex align-items-center justify-content-center text-white" style="width: 34px; height: 34px; background: linear-gradient(135deg, #1d4ed8 0%, #2563eb 100%);">
                                    <i class="bi bi-car-front-fill fs-5"></i>
                                </div>
                                <div>
                                    <h6 class="mb-0 fw-bold text-dark fs-6">Cadastro de Veículo Automotor</h6>
                                    <small class="text-muted">Registro para apreensão, custódia no pátio, perícia e restituição</small>
                                </div>
                            </div>
                            <span class="badge bg-light text-secondary border px-2 py-1">
                                <i class="bi bi-shield-lock me-1"></i>Controle de Pátio / Cartório
                            </span>
                        </div>
                        <div class="card-body p-4">
                            <!-- Alerta de Veículo Pendente do BOE -->
                            <div id="bannerVeiculoPendente" class="alert alert-info border-0 shadow-sm d-flex align-items-center justify-content-between py-2 px-3 mb-3 rounded-3" style="display: none !important;">
                                <div class="d-flex align-items-center gap-2">
                                    <i class="bi bi-info-circle-fill fs-5 text-primary"></i>
                                    <div>
                                        <span class="fw-bold text-dark" id="textoVeiculoPendente">Outro veículo deste BOE está disponível para cadastro.</span>
                                        <small class="d-block text-secondary" id="subtextoVeiculoPendente"></small>
                                    </div>
                                </div>
                                <div class="d-flex gap-2">
                                    <button type="button" class="btn btn-sm btn-primary fw-semibold px-3" id="btnCarregarProximoVeiculo">
                                        <i class="bi bi-arrow-right-circle me-1"></i> Carregar Próximo Veículo
                                    </button>
                                    <button type="button" class="btn btn-sm btn-light border" id="btnDescartarPendentes" title="Dispensar outros veículos">
                                        <i class="bi bi-x"></i>
                                    </button>
                                </div>
                            </div>

                            <form id="formVeiculo">
                                @csrf
                                <input type="hidden" name="id" id="veiculo_id">

                                <!-- Bloco 1: Vínculo com o Procedimento Policial -->
                                <div class="p-3 mb-3 rounded-3" style="background-color: #f8fafc; border: 1px solid #e2e8f0;">
                                    <div class="d-flex align-items-center gap-1 mb-2">
                                        <i class="bi bi-folder2-open text-primary"></i>
                                        <span class="fw-bold text-secondary text-uppercase" style="font-size: 0.76rem; letter-spacing: 0.5px;">Vínculo com Procedimento Policial</span>
                                    </div>
                                    <div class="row g-3">
                                        <div class="col-md-3">
                                            <label for="inputDataVeiculo" class="form-label fw-semibold text-secondary small" style="font-size: 0.78rem; letter-spacing: 0.3px;">Data da Entrada / Apreensão <span class="text-danger">*</span></label>
                                            <div class="input-group shadow-sm">
                                                <span class="input-group-text bg-white text-secondary border-end-0"><i class="bi bi-calendar-event"></i></span>
                                                <input type="text" class="form-control flatpickr-date border-start-0 ps-0" placeholder="DD/MM/AAAA" name="data" id="inputDataVeiculo" required>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <label for="inputBoeVeiculo" class="form-label fw-semibold text-secondary small" style="font-size: 0.78rem; letter-spacing: 0.3px;">Nº do BOE PCPE <span class="text-danger">*</span></label>
                                            <div class="input-group shadow-sm">
                                                <span class="input-group-text bg-white text-secondary border-end-0"><i class="bi bi-file-earmark-text"></i></span>
                                                <input type="text" class="form-control font-monospace border-start-0 ps-0 fw-bold" placeholder="Ex: 26E0257000..." name="boe" id="inputBoeVeiculo" required>
                                                <button class="btn btn-primary fw-semibold px-2" type="button" id="btnPuxarBoeVeiculo" title="Puxar Dados e Veículos do BOE Automaticamente (1 Clique)">
                                                    <i class="bi bi-lightning-charge-fill me-1"></i> Puxar
                                                </button>
                                                <button class="btn btn-outline-secondary fw-semibold px-2" type="button" data-bs-toggle="modal" data-bs-target="#modalImportarVeiculo" title="Opções avançadas (Colar Texto, PDF, Infopol)">
                                                    <i class="bi bi-gear-fill"></i>
                                                </button>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <label for="inputIpVeiculo" class="form-label fw-semibold text-secondary small" style="font-size: 0.78rem; letter-spacing: 0.3px;">Nº do Inquérito Policial (IP)</label>
                                            <div class="input-group shadow-sm">
                                                <span class="input-group-text bg-white text-secondary border-end-0"><i class="bi bi-hash"></i></span>
                                                <input type="text" class="form-control font-monospace border-start-0 ps-0 text-primary fw-bold" placeholder="0000.0000.000000-00" name="ip" id="inputIpVeiculo">
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <label for="inputSeiVeiculo" class="form-label fw-semibold text-secondary small" style="font-size: 0.78rem; letter-spacing: 0.3px;">Processo - SEI</label>
                                            <div class="input-group shadow-sm">
                                                <span class="input-group-text bg-white text-secondary border-end-0"><i class="bi bi-archive"></i></span>
                                                <input type="text" class="form-control font-monospace border-start-0 ps-0" placeholder="0000000000.000000/0000-00" name="sei" id="inputSeiVeiculo">
                                                @if($canVerificarSei ?? true)
                                                <button class="btn btn-success fw-semibold" type="button" id="btnAbrirSei" title="Abrir verificação no SEI">
                                                    <i class="bi bi-shield-check"></i>
                                                </button>
                                                @endif
                                            </div>
                                        </div>
                                        </div>
                                        </div>

                                        <!-- Bloco 2: Identificação do Veículo e Proprietário -->
                                        <div class="p-3 mb-3 rounded-3" style="background-color: #f8fafc; border: 1px solid #e2e8f0;">
                                        <div class="d-flex align-items-center gap-1 mb-2">
                                        <i class="bi bi-car-front text-primary"></i>
                                        <span class="fw-bold text-secondary text-uppercase" style="font-size: 0.76rem; letter-spacing: 0.5px;">Identificação do Veículo & Custódia</span>
                                        </div>
                                        <div class="row g-3">
                                        <div class="col-md-6">
                                            <label for="inputPessoaVeiculo" class="form-label fw-semibold text-secondary small" style="font-size: 0.78rem; letter-spacing: 0.3px;">Proprietário / Condutor Envolvido</label>
                                            <div class="input-group shadow-sm">
                                                <span class="input-group-text bg-white text-secondary border-end-0"><i class="bi bi-person-fill"></i></span>
                                                <input type="text" class="form-control border-start-0 ps-0" placeholder="Nome completo do proprietário/condutor" name="pessoa" id="inputPessoaVeiculo">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="inputVeiculoVeiculo" class="form-label fw-semibold text-secondary small" style="font-size: 0.78rem; letter-spacing: 0.3px;">Marca, Modelo & Cor do Veículo</label>
                                            <div class="input-group shadow-sm">
                                                <span class="input-group-text bg-white text-secondary border-end-0"><i class="bi bi-card-text"></i></span>
                                                <input type="text" class="form-control border-start-0 ps-0" placeholder="Ex: HONDA CG 160 FAN, COR VERMELHA, ANO 2022" name="veiculo" id="inputVeiculoVeiculo">
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <label for="inputPlacaVeiculo" class="form-label fw-semibold text-secondary small" style="font-size: 0.78rem; letter-spacing: 0.3px;">Placa do Veículo</label>
                                            <div class="input-group shadow-sm">
                                                <span class="input-group-text bg-white text-secondary border-end-0"><i class="bi bi-card-heading"></i></span>
                                                <input type="text" class="form-control font-monospace text-uppercase border-start-0 ps-0 fw-bold" placeholder="Ex: ABC-1234 ou ABC1D23" name="placa" id="inputPlacaVeiculo" maxlength="10">
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <label for="inputChassiVeiculo" class="form-label fw-semibold text-secondary small" style="font-size: 0.78rem; letter-spacing: 0.3px;">Nº do Chassi</label>
                                            <div class="input-group shadow-sm">
                                                <span class="input-group-text bg-white text-secondary border-end-0"><i class="bi bi-upc-scan"></i></span>
                                                <input type="text" class="form-control font-monospace text-uppercase border-start-0 ps-0 fw-bold" placeholder="Ex: 9BWZZZ377VT004251" name="chassi" id="inputChassiVeiculo">
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <label for="inputStatusVeiculo" class="form-label fw-semibold text-secondary small" style="font-size: 0.78rem; letter-spacing: 0.3px;">Status da Custódia</label>
                                            <div class="input-group shadow-sm">
                                                <span class="input-group-text bg-white text-secondary border-end-0"><i class="bi bi-tag-fill"></i></span>
                                                <select class="form-select border-start-0 ps-0 fw-bold" name="status" id="inputStatusVeiculo">
                                                    <option value="">SELECIONE O STATUS</option>
                                                    <option value="APREENDIDO">🔴 APREENDIDO</option>
                                                    <option value="DEVOLVIDO">🟢 DEVOLVIDO</option>
                                                    <option value="PERICIADO">🟡 PERICIADO</option>
                                                    <option value="OUTROS">⚪ OUTROS</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Sincronização com Apreensão do Procedimento -->
                                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3 px-1">
                                    <div class="form-check form-switch mb-0">
                                        <input class="form-check-input" type="checkbox" id="checkSincronizarApreensao" checked>
                                        <label class="form-check-label small fw-semibold text-secondary" for="checkSincronizarApreensao">
                                            <i class="bi bi-arrow-repeat text-primary me-1"></i> Sincronizar automaticamente com o campo <strong>Apreensão</strong> do Procedimento (IP/APFD)
                                        </label>
                                    </div>
                                    <button type="button" class="btn btn-sm btn-outline-secondary fw-semibold py-0 px-2" id="btnForcarSincronizarApreensao" title="Gravar este veículo no campo Apreensão do Procedimento agora">
                                        <i class="bi bi-cloud-upload me-1"></i> Sincronizar com IP Agora
                                    </button>
                                </div>

                                <!-- Barra de Comandos do Registro -->
                                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 pt-2 border-top">
                                    <div class="d-flex gap-2 flex-wrap align-items-center">
                                        <button type="button" class="btn btn-primary fw-bold px-4 shadow-sm" id="btnNovoVeiculo">
                                            <i class="bi bi-file-earmark-plus me-1"></i> Novo Registro
                                        </button>
                                        <button type="button" class="btn btn-success fw-bold px-4 shadow-sm" id="btnSalvarVeiculo">
                                            <i class="bi bi-save me-1"></i> Salvar Veículo
                                        </button>
                                        <button type="button" class="btn btn-warning fw-bold px-4 shadow-sm text-dark" id="btnEditarVeiculo" disabled>
                                            <i class="bi bi-pencil-square me-1"></i> Editar
                                        </button>
                                        <button type="button" class="btn btn-danger fw-bold px-4 shadow-sm text-white" id="btnExcluirVeiculo" disabled>
                                            <i class="bi bi-trash me-1"></i> Excluir
                                        </button>

                                        <!-- Dropdown de Peças e Perícias do Cartório -->
                                        <div class="dropdown">
                                            <button class="btn btn-outline-primary fw-semibold px-3 shadow-sm dropdown-toggle" type="button" id="btnAcoesDocumentosVeiculo" data-bs-toggle="dropdown" aria-expanded="false" disabled>
                                                <i class="bi bi-file-earmark-text me-1"></i> Gerar Peça / Perícia
                                            </button>
                                            <ul class="dropdown-menu shadow border-0" aria-labelledby="btnAcoesDocumentosVeiculo" style="font-size: 0.88rem; min-width: 250px;">
                                                <li><h6 class="dropdown-header text-uppercase text-secondary fw-bold" style="font-size: 0.72rem; letter-spacing: 0.5px;">Documentos Cartorários</h6></li>
                                                <li><a class="dropdown-item py-2" href="javascript:void(0)" id="acaoGerarApreensao"><i class="bi bi-box-seam me-2 text-primary"></i>Auto de Apreensão</a></li>
                                                <li><a class="dropdown-item py-2" href="javascript:void(0)" id="acaoGerarRestituicao"><i class="bi bi-arrow-return-left me-2 text-success"></i>Termo de Restituição</a></li>
                                                <li><a class="dropdown-item py-2" href="javascript:void(0)" id="acaoGerarGuarda"><i class="bi bi-shield-lock me-2 text-secondary"></i>Fiel Depositário (Termo de Guarda)</a></li>
                                                <li><hr class="dropdown-divider"></li>
                                                <li><h6 class="dropdown-header text-uppercase text-secondary fw-bold" style="font-size: 0.72rem; letter-spacing: 0.5px;">Perícias Oficiais (IC)</h6></li>
                                                <li><a class="dropdown-item py-2" href="javascript:void(0)" id="acaoGerarPericiaVeiculo"><i class="bi bi-tools me-2 text-danger"></i>Perícia no Veículo (Adulteração/Danos)</a></li>
                                                <li><a class="dropdown-item py-2" href="javascript:void(0)" id="acaoGerarConstatacao"><i class="bi bi-search me-2 text-primary"></i>Auto de Constatação Veicular</a></li>
                                                <li><a class="dropdown-item py-2" href="javascript:void(0)" id="acaoGerarOficioPatio"><i class="bi bi-truck me-2 text-dark"></i>Ofício Encaminhar ao Pátio</a></li>
                                            </ul>
                                        </div>
                                    </div>
                                    <button type="button" class="btn btn-light border text-secondary fw-semibold px-3 shadow-sm" id="btnLimparVeiculo">
                                        <i class="bi bi-eraser-fill me-1"></i> Limpar Formulário
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Card 2: Pesquisa e Consulta Integrada de Veículos -->
                    <div class="card border-0 shadow-sm" id="cardPesquisaVeiculo" style="border-radius: 12px; overflow: hidden;">
                        <div class="card-header bg-white py-3 px-4 border-bottom d-flex align-items-center justify-content-between">
                            <div class="d-flex align-items-center gap-2">
                                <div class="rounded-circle d-flex align-items-center justify-content-center text-white" style="width: 34px; height: 34px; background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%);">
                                    <i class="bi bi-search fs-6"></i>
                                </div>
                                <div>
                                    <h6 class="mb-0 fw-bold text-dark fs-6">Pesquisar & Listar Veículos Cadastrados</h6>
                                    <small class="text-muted">Consulte por status rápido ou por BOE, placa, proprietário, SEI e chassi</small>
                                </div>
                            </div>
                        </div>
                        <div class="card-body p-4">
                            <!-- Barra de Pílulas de Status Rápidas (Filtro Interativo Direto na Tela) -->
                            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3 pb-3 border-bottom">
                                <div class="d-flex align-items-center gap-2 flex-wrap" id="barraStatusFiltroVeiculo">
                                    <span class="text-secondary small fw-bold text-uppercase me-1" style="font-size: 0.76rem; letter-spacing: 0.5px;">
                                        <i class="bi bi-funnel-fill text-primary me-1"></i> Filtrar por Status:
                                    </span>
                                    <button type="button" class="btn btn-sm btn-light border btn-filtro-status-aba px-3 py-1 fw-semibold rounded-pill text-dark" data-status="TODOS">
                                        Todos <span class="badge bg-secondary text-white ms-1 rounded-pill" id="badgePillTotal">0</span>
                                    </button>
                                    <button type="button" class="btn btn-sm btn-light border btn-filtro-status-aba px-3 py-1 fw-semibold rounded-pill text-dark" data-status="APREENDIDO">
                                        🔴 Apreendidos <span class="badge bg-danger text-white ms-1 rounded-pill" id="badgePillApreendido">0</span>
                                    </button>
                                    <button type="button" class="btn btn-sm btn-light border btn-filtro-status-aba px-3 py-1 fw-semibold rounded-pill text-dark" data-status="PERICIADO">
                                        🟡 Periciados <span class="badge bg-warning text-dark ms-1 rounded-pill" id="badgePillPericiado">0</span>
                                    </button>
                                    <button type="button" class="btn btn-sm btn-light border btn-filtro-status-aba px-3 py-1 fw-semibold rounded-pill text-dark" data-status="DEVOLVIDO">
                                        🟢 Devolvidos <span class="badge bg-success text-white ms-1 rounded-pill" id="badgePillDevolvido">0</span>
                                    </button>

                                    <!-- Métrica de Taxa de Restituição -->
                                    <div class="d-flex align-items-center gap-2 px-3 py-1 bg-success-subtle border border-success-subtle rounded-pill text-success fw-bold small ms-md-2" id="boxTaxaRestituicao" title="Percentual de veículos restituídos aos proprietários">
                                        <i class="bi bi-shield-check"></i>
                                        <span>Restituição: <span id="badgeTaxaDevolucaoVeiculo">0%</span></span>
                                    </div>
                                </div>
                                <div class="d-flex align-items-center gap-2 ms-auto" id="botoesExportarPesquisaVeiculo">
                                    <button type="button" class="btn btn-sm btn-outline-success fw-semibold shadow-sm" id="btnExportarExcelPesquisaVeiculo" title="Exportar resultado para Excel">
                                        <i class="bi bi-file-earmark-excel me-1"></i> Excel
                                    </button>
                                    <button type="button" class="btn btn-sm btn-outline-danger fw-semibold shadow-sm" id="btnExportarPdfPesquisaVeiculo" title="Exportar resultado para PDF">
                                        <i class="bi bi-file-earmark-pdf me-1"></i> PDF
                                    </button>
                                </div>
                            </div>

                            <div class="row g-2 mb-3">
                                <div class="col-md-3">
                                    <div class="input-group shadow-sm">
                                        <span class="input-group-text bg-white text-secondary"><i class="bi bi-funnel"></i></span>
                                        <select class="form-select fw-semibold border-start-0 ps-0" id="filtroVeiculo">
                                            <option value="boe" selected>Filtrar por BOE</option>
                                            <option value="pessoa">Filtrar por Pessoa</option>
                                            <option value="sei">Filtrar por Processo SEI</option>
                                            <option value="placa">Filtrar por Placa</option>
                                            <option value="chassi">Filtrar por Chassi</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="input-group shadow-sm">
                                        <span class="input-group-text bg-white text-secondary"><i class="bi bi-search"></i></span>
                                        <input type="text" class="form-control border-start-0 ps-0" id="termoPesquisaVeiculo" placeholder="Filtrar por BOE, placa, proprietário ou chassi...">
                                    </div>
                                </div>
                                <div class="col-md-3 d-flex gap-2">
                                    <button type="button" class="btn btn-primary flex-grow-1 fw-bold shadow-sm" id="btnPesquisarVeiculo">
                                        <i class="bi bi-search me-1"></i> Buscar
                                    </button>
                                    <button type="button" class="btn btn-outline-secondary fw-semibold shadow-sm px-3" id="btnLimparPesquisaVeiculo" title="Limpar busca e recolher tabela">
                                        <i class="bi bi-x-circle me-1"></i> Limpar
                                    </button>
                                </div>
                            </div>

                            @if(isset($verApenasProrias) && $verApenasProrias && !(isset($isAdmin) && $isAdmin))
                            <div class="alert alert-warning d-flex align-items-center py-2 mb-3 rounded-3" role="alert" style="font-size:0.9rem;">
                                <i class="bi bi-eye-slash-fill me-2 flex-shrink-0"></i>
                                <span>Você está visualizando <strong>apenas seus próprios registros</strong>. Contate o administrador para acesso completo.</span>
                            </div>
                            @endif

                            <!-- Estado Vazio (Empty State Institucional) -->
                            <div id="emptyStatePesquisaVeiculo" class="text-center py-5 rounded-3 border text-muted mt-2" style="background-color: #f8fafc; border-style: dashed !important;">
                                <div class="mb-3">
                                    <i class="bi bi-car-front display-5 text-secondary opacity-50"></i>
                                </div>
                                <h6 class="fw-bold text-dark">Nenhum veículo exibido no momento</h6>
                                <p class="mb-0 small text-muted">Clique em um dos botões de status acima (<strong>Todos</strong>, <strong>Apreendidos</strong>, <strong>Periciados</strong>, <strong>Devolvidos</strong>) ou informe um termo de busca para listar os veículos.</p>
                            </div>

                            <div id="conteinerTabelaPesquisaVeiculo" style="display: none;">
                                <!-- Paginação info -->
                                <div id="infoPaginacaoVeiculo" class="d-flex justify-content-between align-items-center mb-2" style="display:none!important;">
                                    <small class="text-muted" id="textoTotalVeiculo"></small>
                                    <div class="d-flex gap-1" id="paginacaoVeiculo"></div>
                                </div>

                                <div class="table-responsive mt-2 rounded-3 border">
                                    <table class="table table-hover align-middle mb-0 w-100" id="tabelaResultadosVeiculo" style="font-size: 0.90rem; white-space: nowrap; table-layout: fixed; min-width: 1100px;">
                                        <thead style="background-color: #0f172a; color: #f8fafc;">
                                            <tr>
                                                <th style="width: 24%; padding: 12px 14px;">PESSOA / PROPRIETÁRIO</th>
                                                <th style="width: 20%;">PROCESSO SEI</th>
                                                <th style="width: 14%;">BOE PCPE</th>
                                                <th style="width: 18%;">PLACA & VEÍCULO</th>
                                                <th style="width: 11%;">STATUS</th>
                                                <th style="width: 11%;">RESPONSÁVEL</th>
                                                <th style="width: 8%; text-align: center;">AÇÕES</th>
                                            </tr>
                                        </thead>
                                        <tbody class="bg-white">
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

            </div>

            <!-- Modal para Importação Híbrida de Veículos via IA -->
            @include('components.modal_importacao_boe', ['modalId' => 'modalImportarVeiculo', 'modalTitle' => 'Importar Dados de Veículos do BOE pelo Sistema', 'suffix' => 'Veiculo'])

            <!-- Modal para Seleção Inteligente de Múltiplos Veículos do BOE -->
            <div class="modal fade" id="modalSeletorMultiplosVeiculos" tabindex="-1" aria-labelledby="modalSeletorMultiplosVeiculosLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-lg">
                    <div class="modal-content shadow-lg border-0 rounded-4">
                        <div class="modal-header border-bottom py-3 px-4 bg-light rounded-top-4">
                            <div class="d-flex align-items-center gap-2">
                                <div class="rounded-circle d-flex align-items-center justify-content-center text-white" style="width: 34px; height: 34px; background: linear-gradient(135deg, #1d4ed8 0%, #2563eb 100%);">
                                    <i class="bi bi-car-front-fill fs-5"></i>
                                </div>
                                <div>
                                    <h6 class="modal-title fw-bold text-dark fs-6" id="modalSeletorMultiplosVeiculosLabel">Múltiplos Veículos Detectados no BOE</h6>
                                    <small class="text-muted" id="subtituloModalMultiplosVeiculos">Selecione qual veículo deseja carregar no formulário agora</small>
                                </div>
                            </div>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body p-4 bg-light bg-opacity-50">
                            <div class="alert alert-primary d-flex align-items-center py-2 px-3 mb-3 rounded-3 border-0 shadow-sm" style="font-size: 0.88rem;">
                                <i class="bi bi-info-circle-fill me-2 fs-5 text-primary flex-shrink-0"></i>
                                <span>Foram encontrados múltiplos veículos neste procedimento. Clique em <strong>"Carregar Este"</strong> no veículo que deseja registrar agora. Após salvá-lo, o próximo ficará disponível em 1 clique.</span>
                            </div>
                            <div class="row g-3" id="listaCardsMultiplosVeiculos">
                                <!-- Preenchido dinamicamente via JavaScript -->
                            </div>
                        </div>
                        <div class="modal-footer bg-light border-top py-2 px-4 rounded-bottom-4 d-flex justify-content-between">
                            <small class="text-muted"><i class="bi bi-shield-check me-1"></i>Preenchimento inteligente sem retrabalho de digitação.</small>
                            <button type="button" class="btn btn-secondary px-4 fw-semibold" data-bs-dismiss="modal">Fechar</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modais para feedback -->
            <x-modal id="modalSucessoVeiculo" title="Sucesso" headerClass="bg-success text-white" icon="bi-check-circle-fill" bodyClass="text-center py-5">
                <h5 id="sucessoMensagemVeiculo" class="text-success mb-0"></h5>
                <x-slot name="footer">
                    <button type="button" class="btn btn-success px-4" data-bs-dismiss="modal">OK</button>
                </x-slot>
            </x-modal>

            <x-modal id="modalErroVeiculo" title="Erro" headerClass="bg-danger text-white" icon="bi-x-circle-fill" bodyClass="text-center py-5">
                <h5 id="erroMensagemVeiculo" class="text-danger mb-0"></h5>
                <x-slot name="footer">
                    <button type="button" class="btn btn-danger px-4" data-bs-dismiss="modal">Fechar</button>
                </x-slot>
            </x-modal>

            <x-modal id="modalConfirmacaoVeiculo" title="Confirmação" headerClass="bg-warning text-dark" icon="bi-exclamation-triangle-fill" closeWhite="false" bodyClass="text-center py-5">
                <h5 class="mb-0">Tem certeza que deseja excluir este veículo?</h5>
                <x-slot name="footer">
                    <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-danger px-4" id="btnConfirmarExclusaoVeiculo">Excluir</button>
                </x-slot>
            </x-modal>

        </div>
    </div>

    <div
        id="veiculoPageConfig"
        data-current-user-id="{{ $userId ?? '' }}"
        data-is-admin-user="{{ isset($isAdmin) && $isAdmin ? '1' : '0' }}"
        data-ver-apenas-proprias="{{ isset($verApenasProrias) && $verApenasProrias && !$isAdmin ? '1' : '0' }}"
        data-route-importar-boe-texto="{{ route('veiculo.importar_boe_texto') }}"
        data-route-pesquisar="{{ route('veiculo.pesquisar') }}"
        data-route-salvar="{{ route('veiculo.salvar') }}"
        data-route-buscar="{{ url('/veiculo/buscar') }}"
        data-route-atualizar="{{ url('/veiculo/atualizar') }}"
        data-route-excluir="{{ url('/veiculo/excluir') }}"
        data-route-controle-status="{{ route('veiculo.controle.status') }}"
        data-route-ultimos="{{ route('veiculo.ultimos') }}"
        data-route-exportar-excel="{{ route('veiculo.exportar.excel') }}"
        data-route-exportar-pdf="{{ route('veiculo.exportar.pdf') }}"
        data-route-sei-verificar="{{ route('sei.index') }}"
        data-route-puxar-dados-boe="{{ url('/veiculo/puxar-dados-boe') }}"
        data-route-sincronizar-apreensao="{{ route('veiculo.sincronizar_apreensao') }}"
        data-route-salvar-sessao="{{ route('documentos.sessao.salvar') }}"
        data-url-auto-apreensao="{{ url('/auto-apreensao') }}"
        data-url-termo-restituicao="{{ url('/documentos/termo-restituicao') }}"
        data-url-termo-guarda="{{ url('/termo-guarda-veiculo') }}"
        data-url-pericia-veiculo="{{ url('/pericia-em-veiculo') }}"
        data-url-constatacao="{{ url('/auto-constatacao-veicular') }}"
        data-url-oficio-patio="{{ url('/oficio-encaminhar-veiculo') }}"
    ></div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.16/jquery.mask.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.js"></script>

    <!-- Flatpickr JS -->
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://npmcdn.com/flatpickr/dist/l10n/pt.js"></script>

    <!-- Chart.js para os gráficos de Distribuição de Status -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>

    <!-- DataTables JS + Bootstrap 5 -->
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

    <!-- JS Central do Sistema -->
    <script src="{{ asset('js/core.js') }}?v={{ time() }}_autoCleanPlaceholders"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            if (window.flatpickr) {
                var localeCfg = (flatpickr.l10ns && flatpickr.l10ns.pt) ? flatpickr.l10ns.pt : 'default';
                flatpickr('.flatpickr-date', {
                    dateFormat: 'd/m/Y',
                    allowInput: true,
                    locale: localeCfg
                });
            }
        });
    </script>

    <!-- JavaScript específico do veículo -->
    <script src="{{ asset('js/core_extractor.js') }}?v={{ time() }}"></script>
    <script src="{{ asset('js/veiculo.js') }}?v={{ time() }}_ultraDashboardProMetricsAndTotal"></script>
    <script src="{{ asset('js/menu_lateral.js') }}?v={{ time() }}"></script>

    <!-- Offcanvas do Assistente IA Sisdepol -->
    @include('components.copilot_offcanvas')
    <script src="{{ asset('js/copilot.js') }}?v={{ time() }}"></script>

</body>
</html>

