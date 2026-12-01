<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>SisDP - Controle de Celulares</title>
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
    <link rel="stylesheet" href="{{ asset('css/style.css') }}?v={{ time() }}_focusClearPlaceholder">


    <style>
        /* Correção agressiva para o fundo claro no módulo de celular */
        html[data-bs-theme="dark"] #formCelular {
            background-color: transparent !important;
            background: transparent !important;
            box-shadow: none !important;
            border: none !important;
            padding: 0 !important;
        }
        
        html[data-bs-theme="dark"] #formCelular .form-label {
            color: var(--sdp-text-main, #f8fafc) !important;
        }

        html[data-bs-theme="dark"] .tab-pane#dados-celular .card,
        html[data-bs-theme="dark"] .tab-pane#dados-celular .card-body {
            background-color: transparent !important;
            background: transparent !important;
            box-shadow: none !important;
            border: none !important;
        }
    </style>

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
                        SisDP - Controle de Celulares
                    </h1>
                </div>
                <div class="system-info">
                    <div class="system-date" id="currentDateTime">{{ date('d/m/Y H:i:s') }}</div>
                    <div class="system-user">Usuário: {{ Auth::user()->nome ?? 'Administrador' }}</div>
                </div>
            </div>

            <!-- Sub-abas de CELULAR -->
            <ul class="nav nav-tabs nav-tabs-custom fw-bold mt-4" id="subAbasCelular" role="tablist">
                <li class="nav-item">
                    <a class="nav-link active" data-bs-toggle="tab" href="#dados-celular" role="tab">
                        <i class="bi bi-phone-fill text-primary me-1"></i> Cadastro & Pesquisa
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-bs-toggle="tab" href="#controle-celular" role="tab">
                        <i class="bi bi-bar-chart-fill text-info me-1"></i> Painel de Controle & Métricas
                    </a>
                </li>
            </ul>

            <!-- Conteúdo das sub-abas de CELULAR -->
            <div class="tab-content mt-3">
                <!-- DADOS DO CELULAR -->
                <div class="tab-pane fade show active" id="dados-celular" role="tabpanel">
                    
                    <!-- Card 1: Cadastro do Aparelho Celular -->
                    <div class="card border-0 shadow-sm mb-4" style="border-radius: 12px; overflow: hidden;">
                        <div class="card-header bg-white py-3 px-4 border-bottom d-flex align-items-center justify-content-between">
                            <div class="d-flex align-items-center gap-2">
                                <div class="rounded-circle d-flex align-items-center justify-content-center text-white" style="width: 34px; height: 34px; background: linear-gradient(135deg, #1d4ed8 0%, #2563eb 100%);">
                                    <i class="bi bi-phone fs-5"></i>
                                </div>
                                <div>
                                    <h6 class="mb-0 fw-bold text-dark fs-6">Cadastro de Aparelho Celular / Smartphone</h6>
                                    <small class="text-muted">Registro para custódia, perícia e devolução vinculados a procedimento policial</small>
                                </div>
                            </div>
                            <span class="badge bg-light text-secondary border px-2 py-1">
                                <i class="bi bi-shield-lock me-1"></i>Controle Cartorário
                            </span>
                        </div>
                        <div class="card-body p-4">
                            <form id="formCelular">
                                @csrf
                                <input type="hidden" name="id" id="celular_id">

                                <!-- Bloco 1: Vínculo com o Procedimento Policial -->
                                <div class="p-3 mb-3 rounded-3" style="background-color: #f8fafc; border: 1px solid #e2e8f0;">
                                    <div class="d-flex align-items-center gap-1 mb-2">
                                        <i class="bi bi-folder2-open text-primary"></i>
                                        <span class="fw-bold text-secondary text-uppercase" style="font-size: 0.76rem; letter-spacing: 0.5px;">Vínculo com Procedimento Policial</span>
                                    </div>
                                    <div class="row g-3">
                                        <div class="col-md-3">
                                            <label for="inputDataCelular" class="form-label fw-semibold text-secondary small" style="font-size: 0.78rem; letter-spacing: 0.3px;">Data da Apreensão / Entrada <span class="text-danger">*</span></label>
                                            <div class="input-group shadow-sm">
                                                <span class="input-group-text bg-white text-secondary border-end-0"><i class="bi bi-calendar-event"></i></span>
                                                <input type="text" class="form-control flatpickr-date border-start-0 ps-0" placeholder="DD/MM/AAAA" name="data" id="inputDataCelular" required>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <label for="inputBoeCelular" class="form-label fw-semibold text-secondary small" style="font-size: 0.78rem; letter-spacing: 0.3px;">Nº do BOE PCPE <span class="text-danger">*</span></label>
                                            <div class="input-group shadow-sm">
                                                <span class="input-group-text bg-white text-secondary border-end-0"><i class="bi bi-file-earmark-text"></i></span>
                                                <input type="text" class="form-control font-monospace border-start-0 ps-0 fw-bold" placeholder="Ex: 26E0257000..." name="boe" id="inputBoeCelular" required>
                                                <button class="btn btn-primary fw-semibold px-3" type="button" data-bs-toggle="modal" data-bs-target="#modalImportarCelular" title="Importar Histórico do BOE pelo Sistema">
                                                    <i class="bi bi-cloud-arrow-down-fill me-1"></i> Extrair
                                                </button>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <label for="inputIpCelular" class="form-label fw-semibold text-secondary small" style="font-size: 0.78rem; letter-spacing: 0.3px;">Nº do Inquérito Policial (IP)</label>
                                            <div class="input-group shadow-sm">
                                                <span class="input-group-text bg-white text-secondary border-end-0"><i class="bi bi-hash"></i></span>
                                                <input type="text" class="form-control font-monospace border-start-0 ps-0 text-primary fw-bold" placeholder="0000.0000.000000-00" name="ip" id="inputIpCelular">
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <label for="inputProcessoCelular" class="form-label fw-semibold text-secondary small" style="font-size: 0.78rem; letter-spacing: 0.3px;">Processo - SEI</label>
                                            <div class="input-group shadow-sm">
                                                <span class="input-group-text bg-white text-secondary border-end-0"><i class="bi bi-archive"></i></span>
                                                <input type="text" class="form-control font-monospace border-start-0 ps-0" placeholder="0000000000.000000/0000-00" name="processo" id="inputProcessoCelular">
                                                @if($canVerificarSei ?? true)
                                                <button class="btn btn-success fw-semibold" type="button" id="btnAbrirSei" title="Abrir verificação no SEI">
                                                    <i class="bi bi-shield-check"></i>
                                                </button>
                                                @endif
                                            </div>
                                        </div>
                                        </div>
                                        </div>

                                        <!-- Bloco 2: Identificação do Aparelho e Proprietário -->
                                        <div class="p-3 mb-3 rounded-3" style="background-color: #f8fafc; border: 1px solid #e2e8f0;">
                                        <div class="d-flex align-items-center gap-1 mb-2">
                                        <i class="bi bi-phone text-primary"></i>
                                        <span class="fw-bold text-secondary text-uppercase" style="font-size: 0.76rem; letter-spacing: 0.5px;">Identificação do Aparelho & Custódia</span>
                                        </div>
                                        <div class="row g-3">
                                        <div class="col-md-6">
                                            <label for="inputPessoaCelular" class="form-label fw-semibold text-secondary small" style="font-size: 0.78rem; letter-spacing: 0.3px;">Proprietário / Pessoa com quem foi apreendido</label>
                                            <div class="input-group shadow-sm">
                                                <span class="input-group-text bg-white text-secondary border-end-0"><i class="bi bi-person-fill"></i></span>
                                                <input type="text" class="form-control border-start-0 ps-0" placeholder="Nome completo da pessoa / proprietário" name="pessoa" id="inputPessoaCelular">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="inputTelefoneCelular" class="form-label fw-semibold text-secondary small" style="font-size: 0.78rem; letter-spacing: 0.3px;">Marca, Modelo & Características do Aparelho</label>
                                            <div class="input-group shadow-sm">
                                                <span class="input-group-text bg-white text-secondary border-end-0"><i class="bi bi-card-text"></i></span>
                                                <input type="text" class="form-control border-start-0 ps-0" placeholder="Ex: MOTOROLA MOTO G54 5G, COR AZUL, CAPA PRETA" name="telefone" id="inputTelefoneCelular">
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <label for="inputImei1Celular" class="form-label fw-semibold text-secondary small" style="font-size: 0.78rem; letter-spacing: 0.3px;">Nº IMEI 1</label>
                                            <div class="input-group shadow-sm">
                                                <span class="input-group-text bg-white text-secondary border-end-0"><i class="bi bi-upc-scan"></i></span>
                                                <input type="text" class="form-control font-monospace border-start-0 ps-0 fw-bold" placeholder="Ex: 355568112345678" name="imei1" id="inputImei1Celular" maxlength="18">
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <label for="inputImei2Celular" class="form-label fw-semibold text-secondary small" style="font-size: 0.78rem; letter-spacing: 0.3px;">Nº IMEI 2 (Opcional)</label>
                                            <div class="input-group shadow-sm">
                                                <span class="input-group-text bg-white text-secondary border-end-0"><i class="bi bi-upc-scan"></i></span>
                                                <input type="text" class="form-control font-monospace border-start-0 ps-0 fw-bold" placeholder="Ex: 355568112345679" name="imei2" id="inputImei2Celular" maxlength="18">
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <label for="inputStatusCelular" class="form-label fw-semibold text-secondary small" style="font-size: 0.78rem; letter-spacing: 0.3px;">Status da Custódia</label>
                                            <div class="input-group shadow-sm">
                                                <span class="input-group-text bg-white text-secondary border-end-0"><i class="bi bi-tag-fill"></i></span>
                                                <select class="form-select border-start-0 ps-0 fw-bold" name="status" id="inputStatusCelular">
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

                                <!-- Barra de Comandos do Registro -->
                                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 pt-2 border-top">
                                    <div class="d-flex gap-2 flex-wrap">
                                        <button type="button" class="btn btn-primary fw-bold px-4 shadow-sm" id="btnNovoCelular">
                                            <i class="bi bi-file-earmark-plus me-1"></i> Novo Registro
                                        </button>
                                        <button type="button" class="btn btn-success fw-bold px-4 shadow-sm" id="btnSalvarCelular">
                                            <i class="bi bi-save me-1"></i> Salvar Aparelho
                                        </button>
                                        <button type="button" class="btn btn-warning fw-bold px-4 shadow-sm text-dark" id="btnEditarCelular" disabled>
                                            <i class="bi bi-pencil-square me-1"></i> Editar
                                        </button>
                                        <button type="button" class="btn btn-danger fw-bold px-4 shadow-sm text-white" id="btnExcluirCelular" disabled>
                                            <i class="bi bi-trash me-1"></i> Excluir
                                        </button>
                                    </div>
                                    <button type="button" class="btn btn-light border text-secondary fw-semibold px-3 shadow-sm" id="btnLimparCelular">
                                        <i class="bi bi-eraser-fill me-1"></i> Limpar Formulário
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Card 2: Pesquisa e Consulta Integrada de Celulares -->
                    <div class="card border-0 shadow-sm" style="border-radius: 12px; overflow: hidden;">
                        <div class="card-header bg-white py-3 px-4 border-bottom d-flex align-items-center justify-content-between">
                            <div class="d-flex align-items-center gap-2">
                                <div class="rounded-circle d-flex align-items-center justify-content-center text-white" style="width: 34px; height: 34px; background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%);">
                                    <i class="bi bi-search fs-6"></i>
                                </div>
                                <div>
                                    <h6 class="mb-0 fw-bold text-dark fs-6">Pesquisar Celulares Cadastrados</h6>
                                    <small class="text-muted">Consulte por BOE, proprietário, número de processo SEI ou número de IMEI</small>
                                </div>
                            </div>
                        </div>
                        <div class="card-body p-4">
                            <div class="row g-2 mb-3">
                                <div class="col-md-3">
                                    <div class="input-group shadow-sm">
                                        <span class="input-group-text bg-white text-secondary"><i class="bi bi-funnel"></i></span>
                                        <select class="form-select fw-semibold border-start-0 ps-0" id="filtroCelular">
                                            <option value="boe" selected>Filtrar por BOE</option>
                                            <option value="pessoa">Filtrar por Pessoa</option>
                                            <option value="processo">Filtrar por Processo SEI</option>
                                            <option value="imei1">Filtrar por IMEI 1</option>
                                            <option value="imei2">Filtrar por IMEI 2</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-7">
                                    <div class="input-group shadow-sm">
                                        <span class="input-group-text bg-white text-secondary"><i class="bi bi-search"></i></span>
                                        <input type="text" class="form-control border-start-0 ps-0" id="termoPesquisaCelular" placeholder="Digite o número do BOE, nome da pessoa ou IMEI para localizar...">
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <button type="button" class="btn btn-primary w-100 fw-bold shadow-sm" id="btnPesquisarCelular">
                                        <i class="bi bi-search me-1"></i> Buscar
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
                            <div id="emptyStatePesquisaCelular" class="text-center py-5 rounded-3 border text-muted mt-2" style="background-color: #f8fafc; border-style: dashed !important;">
                                <div class="mb-3">
                                    <i class="bi bi-phone display-5 text-secondary opacity-50"></i>
                                </div>
                                <h6 class="fw-bold text-dark">Nenhum celular pesquisado no momento</h6>
                                <p class="mb-0 small text-muted">Selecione o filtro e informe o termo acima para consultar os aparelhos cadastrados no SISDEPOL.</p>
                            </div>

                            <div id="conteinerTabelaPesquisaCelular" style="display: none;">
                                <!-- Paginação info -->
                                <div id="infoPaginacaoCelular" class="d-flex justify-content-between align-items-center mb-2" style="display:none!important;">
                                    <small class="text-muted" id="textoTotalCelular"></small>
                                    <div class="d-flex gap-1" id="paginacaoCelular"></div>
                                </div>

                                <div class="table-responsive mt-2 rounded-3 border">
                                    <table class="table table-hover align-middle mb-0 w-100" id="tabelaResultadosCelular" style="font-size: 0.92rem; white-space: nowrap; table-layout: fixed; min-width: 1050px;">
                                        <thead style="background-color: #0f172a; color: #f8fafc;">
                                            <tr>
                                                <th style="width: 25%; padding: 12px 14px;">PESSOA / PROPRIETÁRIO</th>
                                                <th style="width: 20%;">PROCESSO - SEI</th>
                                                <th style="width: 15%;">BOE PCPE</th>
                                                <th style="width: 15%;">IMEI 1</th>
                                                <th style="width: 10%;">STATUS</th>
                                                <th style="width: 10%;">RESPONSÁVEL</th>
                                                <th style="width: 5%; text-align: center;">AÇÕES</th>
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

                <!-- CONTROLE DE CELULARES -->
                <div class="tab-pane fade" id="controle-celular" role="tabpanel">
                    
                    <div class="card border-0 shadow-sm" style="border-radius: 12px; overflow: hidden;">
                        <div class="card-header bg-white py-3 px-4 border-bottom d-flex align-items-center justify-content-between flex-wrap gap-2">
                            <div class="d-flex align-items-center gap-2">
                                <div class="rounded-circle d-flex align-items-center justify-content-center text-white" style="width: 34px; height: 34px; background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%);">
                                    <i class="bi bi-bar-chart-fill fs-6"></i>
                                </div>
                                <div>
                                    <h6 class="mb-0 fw-bold text-dark fs-6">Painel de Controle & Estatísticas de Custódia</h6>
                                    <small class="text-muted">Acompanhamento gerencial de aparelhos apreendidos, periciados e restituídos</small>
                                </div>
                            </div>
                            <div class="d-flex gap-2">
                                <button type="button" class="btn btn-sm btn-outline-success fw-bold px-3 shadow-sm" id="btnExportarExcelCelular" title="Baixar planilha Excel">
                                    <i class="bi bi-file-earmark-excel-fill me-1"></i> Exportar Excel
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-danger fw-bold px-3 shadow-sm" id="btnExportarPdfCelular" title="Baixar relatório PDF">
                                    <i class="bi bi-file-earmark-pdf-fill me-1"></i> Exportar PDF
                                </button>
                            </div>
                        </div>

                        <div class="card-body p-4">
                            <!-- Cards de Resumo Modernos -->
                            <div class="row mb-4 g-3">
                                <div class="col-6 col-md-3">
                                    <x-status-card color="danger" status="APREENDIDO" id="contador-apreendido" label="Apreendidos" />
                                </div>
                                <div class="col-6 col-md-3">
                                    <x-status-card color="success" status="DEVOLVIDO" id="contador-devolvido" label="Devolvidos" />
                                </div>
                                <div class="col-6 col-md-3">
                                    <x-status-card color="warning" status="PERICIADO" id="contador-analise" label="Periciado" />
                                </div>
                                <div class="col-6 col-md-3">
                                    <x-status-card color="secondary" status="TODOS" id="contador-total" label="Total" title="Clique para limpar os filtros e listar todos" />
                                </div>
                            </div>

                            <!-- Filtros Gerenciais -->
                            <div class="p-3 mb-4 rounded-3" style="background-color: #f8fafc; border: 1px solid #e2e8f0;">
                                <div class="d-flex align-items-center gap-1 mb-2">
                                    <i class="bi bi-funnel-fill text-primary"></i>
                                    <span class="fw-bold text-secondary text-uppercase" style="font-size: 0.76rem; letter-spacing: 0.5px;">Filtros de Período & Situação</span>
                                </div>
                                <div class="row g-2 align-items-end">
                                    <div class="col-md-3">
                                        <label for="filtroDataInicioCelular" class="form-label fw-bold small text-dark">Data Inicial</label>
                                        <input type="date" class="form-control shadow-sm" id="filtroDataInicioCelular">
                                    </div>
                                    <div class="col-md-3">
                                        <label for="filtroDataFimCelular" class="form-label fw-bold small text-dark">Data Final</label>
                                        <input type="date" class="form-control shadow-sm" id="filtroDataFimCelular">
                                    </div>
                                    <div class="col-md-4">
                                        <label for="filtroStatusCelular" class="form-label fw-bold small text-dark">Filtrar por Status</label>
                                        <select class="form-select shadow-sm fw-semibold" id="filtroStatusCelular">
                                            <option value="">TODOS OS STATUS</option>
                                            <option value="APREENDIDO">🔴 APREENDIDO</option>
                                            <option value="DEVOLVIDO">🟢 DEVOLVIDO</option>
                                            <option value="PERICIADO">🟡 PERICIADO</option>
                                            <option value="ARQUIVADO">📁 ARQUIVADO</option>
                                            <option value="OUTROS">⚪ OUTROS</option>
                                        </select>
                                    </div>
                                    <div class="col-md-2">
                                        <button type="button" class="btn btn-primary w-100 fw-bold shadow-sm" id="btnFiltrarCelulares">
                                            <i class="bi bi-funnel me-1"></i> Filtrar
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <!-- Gráfico + Tabela lado a lado -->
                            <div class="row g-3">
                                <!-- Gráfico de Rosca -->
                                <div class="col-md-4">
                                    <div class="card border shadow-sm h-100 rounded-3">
                                        <div class="card-header bg-white py-3 border-bottom d-flex align-items-center gap-2">
                                            <i class="bi bi-pie-chart-fill text-primary"></i>
                                            <h6 class="mb-0 fw-bold text-dark small text-uppercase">Distribuição por Status</h6>
                                        </div>
                                        <div class="card-body d-flex align-items-center justify-content-center p-3" style="min-height:220px;">
                                            <canvas id="graficoCelular" style="max-height:200px;"></canvas>
                                        </div>
                                    </div>
                                </div>

                                <!-- Tabela de Celulares por Status -->
                                <div class="col-md-8">
                                    <div class="card border shadow-sm h-100 rounded-3">
                                        <div class="card-header bg-white py-3 border-bottom d-flex align-items-center gap-2">
                                            <i class="bi bi-table text-primary"></i>
                                            <h6 class="mb-0 fw-bold text-dark small text-uppercase">Detalhamento Numérico</h6>
                                        </div>
                                        <div class="card-body p-0">
                                            <div class="table-responsive">
                                                <table class="table table-hover align-middle mb-0" id="tabelaControleCelular">
                                                    <thead style="background-color: #0f172a; color: #f8fafc;">
                                                        <tr>
                                                            <th style="padding: 11px 14px;">STATUS</th>
                                                            <th class="text-center">QUANTIDADE</th>
                                                            <th>DETALHES</th>
                                                            <th class="text-center">AÇÕES</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="corpoTabelaControleCelular" class="bg-white">
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Resumo narrativo & Taxa de Devolução -->
                            <div class="row g-3 mt-1">
                                <div class="col-md-8">
                                    <div class="alert alert-info mb-0 py-3 rounded-3 border-0 shadow-sm h-100 d-flex align-items-center" id="resumoNarrativoCelular" style="display:none; background-color: #f0fdf4; color: #166534; border-left: 4px solid #22c55e !important;">
                                        <div>
                                            <div class="fw-bold d-flex align-items-center gap-1 mb-1">
                                                <i class="bi bi-shield-check fs-5 text-success"></i>
                                                <span>Diagnóstico da Custódia de Aparelhos</span>
                                            </div>
                                            <span id="textoResumoNarrativoCelular" class="small text-secondary"></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="card border-0 shadow-sm p-3 rounded-3 h-100" style="background-color: #f8fafc; border: 1px solid #e2e8f0 !important;">
                                        <div class="d-flex justify-content-between align-items-center mb-1">
                                            <span class="fw-bold small text-dark text-uppercase">Taxa de Restituição</span>
                                            <span class="badge bg-success-subtle text-success fw-bold border border-success-subtle px-2 py-1" id="badgeTaxaDevolucao">0%</span>
                                        </div>
                                        <div class="progress" style="height: 10px; border-radius: 6px; background-color: #e2e8f0;">
                                            <div class="progress-bar bg-success progress-bar-striped progress-bar-animated" id="barraTaxaDevolucao" role="progressbar" style="width: 0%;" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
                                        </div>
                                        <small class="text-muted mt-2 d-block" style="font-size: 0.76rem;">Percentual de aparelhos restituídos aos legítimos proprietários.</small>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>

                    <!-- Modal para Detalhes do Status -->
                    <x-modal id="modalDetalhesStatusCelular" title="Detalhes dos Celulares" size="modal-xl" headerClass="py-3 px-4 text-white border-0" closeWhite="true" bodyClass="p-4 bg-light">
                        <div id="conteudoDetalhesStatusCelular">
                        </div>
                        <x-slot name="footer">
                            <div class="d-flex justify-content-between align-items-center w-100">
                                <small class="text-muted"><i class="bi bi-info-circle me-1"></i>Clique em <strong>"Abrir"</strong> para carregar os dados completos do aparelho no formulário.</small>
                                <button type="button" class="btn btn-secondary px-4 fw-semibold" data-bs-dismiss="modal">Fechar</button>
                            </div>
                        </x-slot>
                    </x-modal>
                </div>
            </div>

            <!-- Modal para Importação Híbrida de Celulares via IA -->
            @include('components.modal_importacao_boe', ['modalId' => 'modalImportarCelular', 'modalTitle' => 'Importar Dados de Celulares do BOE pelo Sistema', 'suffix' => 'Celular'])

            <!-- Modais para feedback -->
            <x-modal id="modalSucessoCelular" title="Sucesso" headerClass="bg-success text-white" icon="bi-check-circle-fill" bodyClass="text-center py-5">
                <h5 id="sucessoMensagemCelular" class="text-success mb-0"></h5>
                <x-slot name="footer">
                    <button type="button" class="btn btn-success px-4" data-bs-dismiss="modal">OK</button>
                </x-slot>
            </x-modal>

            <x-modal id="modalErroCelular" title="Erro" headerClass="bg-danger text-white" icon="bi-x-circle-fill" bodyClass="text-center py-5">
                <h5 id="erroMensagemCelular" class="text-danger mb-0"></h5>
                <x-slot name="footer">
                    <button type="button" class="btn btn-danger px-4" data-bs-dismiss="modal">Fechar</button>
                </x-slot>
            </x-modal>

            <x-modal id="modalConfirmacaoCelular" title="Confirmação" headerClass="bg-warning text-dark" icon="bi-exclamation-triangle-fill" closeWhite="false" bodyClass="text-center py-5">
                <h5 class="mb-0">Tem certeza que deseja excluir este celular?</h5>
                <x-slot name="footer">
                    <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-danger px-4" id="btnConfirmarExclusaoCelular">Excluir</button>
                </x-slot>
            </x-modal>

        </div>
    </div>

    <!-- Bibliotecas principais -->
    <!-- Dados globais de Auth para o JS -->
    <script>
        window.currentUserId = {{ $userId ?? 'null' }};
        window.isAdminUser = {{ isset($isAdmin) && $isAdmin ? 'true' : 'false' }};
        window.verApenasProrias = {{ isset($verApenasProrias) && $verApenasProrias && !$isAdmin ? 'true' : 'false' }};
    </script>
    <script>
        // Definir todas as rotas do celular antes do carregamento de qualquer script
        var rotasCelular = {
            importarBoeTexto: "{{ route('celular.importar_boe_texto') }}",
            pesquisar: "{{ route('celular.pesquisar') }}",
            salvar: "{{ route('celular.salvar') }}",
            buscar: "{{ url('/celular/buscar') }}",
            atualizar: "{{ url('/celular/atualizar') }}",
            excluir: "{{ url('/celular/excluir') }}",
            controleStatus: "{{ route('celular.controle.status') }}",
            ultimos: "{{ route('celular.ultimos') }}",
            exportarExcel: "{{ route('celular.exportar.excel') }}",
            exportarPdf: "{{ route('celular.exportar.pdf') }}",
            seiVerificar: "{{ route('sei.index') }}"
        };
    </script>
    <!-- / Dados globais de Auth para o JS -->

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.16/jquery.mask.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.js"></script>

    <!-- Flatpickr JS -->
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://npmcdn.com/flatpickr/dist/l10n/pt.js"></script>

    <!-- Chart.js para os gráficos de Distribuição de Status -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>

    <!-- DataTables JS & Bootstrap 5 Integration -->
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

    <!-- JS Central do Sistema -->
    <script src="{{ asset('js/core.js') }}?v={{ time() }}_cleanCoreNoDarkMode"></script>

    <!-- Rotas do Celular -->
    <script>
        // Inicializa o flatpickr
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

        // Definir as rotas para o celular
        var rotasCelular = {
            pesquisar: "{{ route('celular.pesquisar') }}",
            salvar: "{{ route('celular.salvar') }}",
            buscar: "{{ url('/celular/buscar') }}",
            atualizar: "{{ url('/celular/atualizar') }}",
            excluir: "{{ url('/celular/excluir') }}",
            controleStatus: "{{ route('celular.controle.status') }}",
            ultimos: "{{ route('celular.ultimos') }}",
            exportarExcel: "{{ route('celular.exportar.excel') }}",
            exportarPdf: "{{ route('celular.exportar.pdf') }}",
            seiVerificar: "{{ route('sei.index') }}"
        };

    </script>

    <!-- JavaScript específico do celular -->
    <script src="{{ asset('js/core_extractor.js') }}?v={{ time() }}"></script>
    <script src="{{ asset('js/celular.js') }}?v={{ time() }}_imeiCopyAndBrandChips"></script>
    <script src="{{ asset('js/menu_lateral.js') }}?v={{ time() }}"></script>

    <!-- Offcanvas do Assistente IA Sisdepol -->
    @include('components.copilot_offcanvas')
    <script src="{{ asset('js/copilot.js') }}?v={{ time() }}"></script>

</body>
</html>

