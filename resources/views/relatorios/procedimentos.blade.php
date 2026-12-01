<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>SisDP - Relatório & Inteligência de Procedimentos Policiais</title>
    
    <!-- CSS Bootstrap 5 & Ícones -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;600;700&display=swap" rel="stylesheet">
    
    <!-- Estilo Principal do SisDP -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}?v={{ time() }}">
    
    <style>
        :root {
            --primary-blue: #1d4ed8;
            --primary-hover: #1e40af;
            --soft-canvas: #f8fafc;
            --border-subtle: #e2e8f0;
        }

        body {
            background-color: #121212 !important;
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            color: #1e293b;
        }

        .main-content {
            background-color: #121212 !important;
            padding: 20px 24px;
            min-height: 100vh;
        }

        .container-dashboard {
            background-color: #eaedf2 !important;
            border: 1px solid #cbd5e1 !important;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.55);
            padding: 24px 28px;
            max-width: 1540px !important;
            width: 98% !important;
            margin: 0 auto;
        }

        /* Top Bar de Presets de Período */
        .preset-badge-btn {
            border: 1px solid var(--border-subtle);
            background: #ffffff;
            color: #475569;
            font-size: 0.76rem;
            font-weight: 600;
            padding: 5px 12px;
            border-radius: 20px;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        .preset-badge-btn:hover {
            background-color: #eff6ff;
            color: #1d4ed8;
            border-color: #bfdbfe;
        }
        .preset-badge-btn.active {
            background-color: #1d4ed8 !important;
            color: #ffffff !important;
            border-color: #1d4ed8 !important;
            box-shadow: 0 2px 8px rgba(29, 78, 216, 0.3);
        }

        /* KPI Cards Executivos - Faixa Única Compacta */
        .kpi-grid {
            display: grid;
            grid-template-columns: repeat(7, minmax(0, 1fr));
            gap: 8px;
        }
        @media (max-width: 1050px) {
            .kpi-grid {
                grid-template-columns: repeat(auto-fit, minmax(130px, 1fr));
            }
        }
        .kpi-card {
            background: #ffffff;
            border: 1px solid var(--border-subtle);
            border-radius: 8px;
            padding: 8px 10px;
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
            cursor: pointer;
            position: relative;
            overflow: hidden;
            user-select: none;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .kpi-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 14px rgba(15, 23, 42, 0.08) !important;
            border-color: #cbd5e1;
        }
        .kpi-card-active {
            border-color: #2563eb !important;
            background-color: #f8faff !important;
            box-shadow: 0 0 0 2px rgba(37, 99, 235, 0.25), 0 4px 10px rgba(37, 99, 235, 0.12) !important;
        }
        .kpi-card-active::after {
            content: 'FILTRADO';
            position: absolute;
            top: 3px;
            right: 3px;
            font-size: 0.5rem;
            font-weight: 800;
            letter-spacing: 0.3px;
            background-color: #2563eb;
            color: white;
            padding: 1px 3px;
            border-radius: 2px;
        }

        .kpi-icon-badge {
            width: 22px;
            height: 22px;
            border-radius: 5px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.75rem;
            flex-shrink: 0;
        }
        .kpi-title {
            font-size: 0.60rem;
            letter-spacing: 0.2px;
            font-weight: 700;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .kpi-number {
            font-size: 1.35rem;
            font-weight: 800;
            line-height: 1;
            font-family: 'Inter', sans-serif;
            letter-spacing: -0.5px;
        }
        .kpi-pct {
            font-size: 0.62rem;
            padding: 1px 5px;
            border-radius: 4px;
        }

        /* Pipeline Horizontal */
        .pipeline-track {
            height: 12px;
            border-radius: 6px;
            display: flex;
            overflow: hidden;
            background-color: #f1f5f9;
        }
        .pipeline-seg {
            height: 100%;
            transition: width 0.6s cubic-bezier(0.4, 0, 0.2, 1);
        }

        /* Tabela em Linha Única Perfeita - Padrão Oficial Consulta Pessoa */
        .custom-table {
            width: 100%;
            table-layout: fixed;
            color: #334155;
            border-collapse: separate;
            border-spacing: 0 4px;
            margin-bottom: 0;
        }

        .custom-table th {
            color: #64748b !important;
            font-weight: 700 !important;
            text-transform: uppercase !important;
            font-size: 0.72rem !important;
            letter-spacing: 0.5px !important;
            padding: 9px 12px !important;
            border-bottom: 2px solid #e2e8f0 !important;
            background: #f8fafc !important;
            background-color: #f8fafc !important;
            white-space: nowrap !important;
            vertical-align: middle;
        }

        .custom-table td {
            background: #ffffff !important;
            padding: 9px 12px !important;
            vertical-align: middle !important;
            border-top: 1px solid #f1f5f9 !important;
            border-bottom: 1px solid #e2e8f0 !important;
            font-size: 0.84rem;
            white-space: nowrap !important;
            overflow: hidden;
        }

        .custom-table tr td:first-child {
            border-radius: 8px 0 0 8px;
            border-left: 4px solid #cbd5e1;
        }

        .custom-table tr td:last-child {
            border-radius: 0 8px 8px 0;
            border-right: 1px solid #e2e8f0;
        }

        .custom-table tbody tr {
            transition: all 0.15s ease;
        }

        .custom-table tbody tr:hover td {
            background: #f8fafc !important;
        }

        .custom-table tbody tr:hover {
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
        }

        /* Bordas Laterais por Status */
        .row-status-justica td:first-child { border-left-color: #9333ea !important; }
        .row-status-andamento td:first-child { border-left-color: #2563eb !important; }
        .row-status-parado td:first-child { border-left-color: #d97706 !important; }
        .row-status-concluido td:first-child { border-left-color: #16a34a !important; }
        .row-status-semstatus td:first-child { border-left-color: #dc2626 !important; }
        .row-status-arquivado td:first-child { border-left-color: #64748b !important; }

        /* Larguras e Alinhamentos das Colunas (Gaps Padronizados e Idênticos) */
        .col-data { width: 12.5%; text-align: left; }
        .col-boe { width: 16.5%; text-align: left; }
        .col-ip { width: 19.5%; text-align: left; }
        .col-natureza { width: 27.5%; text-align: left; }
        .col-status { width: 17%; text-align: left; }
        .col-acao { width: 7%; text-align: center; }

        /* Natureza travada EXATAMENTE no tamanho de 'Art. 171, caput, do Código Penal' */
        .truncate-natureza {
            width: 225px;
            max-width: 225px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            display: inline-block;
        }

        /* Badges de Status Oficiais do SisDP */
        .badge-status {
            padding: 4px 8px;
            border-radius: 6px;
            font-size: 0.74rem;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 4px;
            white-space: nowrap;
        }
        .status-parado {
            background: #fef3c7;
            color: #92400e;
            border: 1px solid #fde68a;
        }
        .status-andamento {
            background: #eff6ff;
            color: #1d4ed8;
            border: 1px solid #bfdbfe;
        }
        .status-justica {
            background: #faf5ff;
            color: #6b21a8;
            border: 1px solid #e9d5ff;
        }
        .status-concluido {
            background: #f0fdf4;
            color: #15803d;
            border: 1px solid #bbf7d0;
        }
        .status-arquivado {
            background: #f1f5f9;
            color: #475569;
            border: 1px solid #cbd5e1;
        }
        .status-semstatus {
            background: #fef2f2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }

        /* Botão Ação Abrir Oficial Consulta Pessoa */
        .btn-acao-abrir {
            font-size: 0.78rem;
            padding: 3px 10px;
            border-radius: 6px;
            display: inline-flex;
            align-items: center;
            text-decoration: none;
        }

        .btn-copiar-boe {
            opacity: 0.45;
            transition: opacity 0.15s ease;
        }
        .btn-copiar-boe:hover {
            opacity: 1 !important;
            color: #1d4ed8 !important;
        }

        .font-mono {
            font-family: 'JetBrains Mono', monospace;
        }

        /* Efeitos e Animações */
        .spin-animation {
            animation: spin 0.8s linear infinite;
        }
        @keyframes spin {
            100% { transform: rotate(360deg); }
        }

        .shadow-xs {
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
        }

        .cursor-pointer {
            cursor: pointer;
        }
    </style>
</head>
<body>
    <!-- 1. Menu Lateral Unificado SISDEPOL -->
    @include('components.sidebar')

    <!-- Botão de controle móvel do menu -->
    <button class="menu-collapse-btn" id="menuCollapseBtn">
        <i class="bi bi-list"></i>
    </button>

    <!-- 2. Área de Trabalho Principal -->
    <div class="main-content">
        <div class="container-dashboard">
            
            <!-- 2.1 HEADER DO MÓDULO NO PADRÃO AZUL SISDP (IP-APFD) -->
            <div class="header-container-sisdp d-flex flex-wrap align-items-center justify-content-between gap-3 p-3 mb-4 text-white shadow-sm" style="background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%); border-radius: 10px;">
                <div class="d-flex align-items-center gap-3">
                    <div style="width: 44px; height: 44px; background: rgba(255,255,255,0.18); border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 1.4rem;">
                        <i class="bi bi-bar-chart-steps text-white"></i>
                    </div>
                    <div>
                        <div class="d-flex align-items-center gap-2 mb-1" style="font-size: 0.76rem; color: rgba(255,255,255,0.85);">
                            <span>SisDP</span>
                            <i class="bi bi-chevron-right" style="font-size: 0.65rem;"></i>
                            <span>Gestão de Cartório</span>
                            <i class="bi bi-chevron-right" style="font-size: 0.65rem;"></i>
                            <span class="text-white fw-bold">Relatório & Estatísticas</span>
                        </div>
                        <h1 class="fs-4 fw-bold text-white m-0 d-flex align-items-center gap-2">
                            Painel de Procedimentos Policiais
                        </h1>
                    </div>
                </div>

                <!-- Lado Direito: Badge e Botões -->
                <div class="d-flex flex-wrap align-items-center gap-2">
                    <span class="badge bg-white text-primary shadow-sm px-3 py-2 fw-bold me-1" style="font-size: 0.78rem; border-radius: 20px;">
                        <span style="width: 6px; height: 6px; border-radius: 50%; background-color: #16a34a; display: inline-block;" class="me-1"></span>
                        167ª Circunscrição Sincronizada
                    </span>
                    <button type="button" class="btn btn-sm btn-light fw-semibold shadow-xs" id="btnRecarregarRelatorio" title="Recarregar dados atualizados">
                        <i class="bi bi-arrow-clockwise me-1 text-primary"></i> Atualizar
                    </button>
                    <button type="button" class="btn btn-sm btn-success fw-bold shadow-xs text-white" onclick="abrirModalExportacao('excel')" title="Exportar para planilha Excel">
                        <i class="bi bi-file-earmark-excel me-1"></i> Excel
                    </button>
                    <button type="button" class="btn btn-sm btn-danger fw-bold shadow-xs text-white" onclick="abrirModalExportacao('pdf')" title="Gerar relatório em formato PDF">
                        <i class="bi bi-file-earmark-pdf me-1"></i> PDF
                    </button>
                </div>
            </div>

            <!-- 2.2 CONSOLE DE FILTROS INTELIGENTE & PRESETS DE DATA -->
            <div class="card border-0 shadow-xs mb-4" style="background: #f8fafc; border: 1px solid var(--border-subtle) !important; border-radius: 14px;">
                <div class="card-body p-3">
                    <!-- Presets Rápidos -->
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3 pb-2 border-bottom">
                        <div class="d-flex align-items-center gap-2">
                            <span class="text-secondary fw-bold" style="font-size: 0.75rem; letter-spacing: 0.4px;">
                                <i class="bi bi-clock-history me-1 text-primary"></i>ATALHOS RÁPIDOS:
                            </span>
                            <button type="button" class="preset-badge-btn active" id="presetAnoAtual" onclick="aplicarPresetPeriodo('ano_atual')">Ano Vigente ({{ date('Y') }})</button>
                            <button type="button" class="preset-badge-btn" id="presetMesAtual" onclick="aplicarPresetPeriodo('mes_atual')">Mês Atual</button>
                            <button type="button" class="preset-badge-btn" id="presetTodos" onclick="aplicarPresetPeriodo('todos')">Todo o Acervo Histórico</button>
                        </div>

                        <small class="text-muted" style="font-size: 0.75rem;">
                            <i class="bi bi-info-circle me-1"></i>Filtros combinados refinam os indicadores em tempo real
                        </small>
                    </div>

                    <!-- Campos de Filtro -->
                    <div class="row g-2 align-items-end">
                        <!-- Ano -->
                        <div class="col-lg-2 col-md-4 col-sm-6">
                            <label class="form-label text-secondary fw-bold mb-1" style="font-size: 0.72rem; letter-spacing: 0.3px;">ANO DE EXERCÍCIO</label>
                            <div class="input-group input-group-sm">
                                <span class="input-group-text bg-white border-end-0 text-secondary"><i class="bi bi-calendar3"></i></span>
                                <select class="form-select form-select-sm fw-semibold border-start-0" id="filtroAno">
                                    <!-- Preenchido via JS -->
                                </select>
                            </div>
                        </div>

                        <!-- Mês -->
                        <div class="col-lg-3 col-md-4 col-sm-6">
                            <label class="form-label text-secondary fw-bold mb-1" style="font-size: 0.72rem; letter-spacing: 0.3px;">MÊS DE REFERÊNCIA</label>
                            <div class="input-group input-group-sm">
                                <span class="input-group-text bg-white border-end-0 text-secondary"><i class="bi bi-calendar-event"></i></span>
                                <select class="form-select form-select-sm border-start-0" id="filtroMes">
                                    <option value="">Todos os Meses</option>
                                    <option value="1">01 - Janeiro</option>
                                    <option value="2">02 - Fevereiro</option>
                                    <option value="3">03 - Março</option>
                                    <option value="4">04 - Abril</option>
                                    <option value="5">05 - Maio</option>
                                    <option value="6">06 - Junho</option>
                                    <option value="7">07 - Julho</option>
                                    <option value="8">08 - Agosto</option>
                                    <option value="9">09 - Setembro</option>
                                    <option value="10">10 - Outubro</option>
                                    <option value="11">11 - Novembro</option>
                                    <option value="12">12 - Dezembro</option>
                                </select>
                            </div>
                        </div>

                        <!-- Status -->
                        <div class="col-lg-3 col-md-4 col-sm-6">
                            <label class="form-label text-secondary fw-bold mb-1" style="font-size: 0.72rem; letter-spacing: 0.3px;">STATUS PROCESSUAL</label>
                            <div class="input-group input-group-sm">
                                <span class="input-group-text bg-white border-end-0 text-secondary"><i class="bi bi-filter-circle"></i></span>
                                <select class="form-select form-select-sm border-start-0 fw-semibold" id="filtroStatus">
                                    <option value="">Todos os Status</option>
                                    <option value="Em andamento">Em Andamento</option>
                                    <option value="Parado">Aguardando Diligência</option>
                                    <option value="sem_status">⚠️ Sem Status / Não Definido</option>
                                    <option value="Concluído">Concluído - Aguardando Relatório</option>
                                    <option value="Remetido à Justiça">Remetido à Justiça</option>
                                    <option value="Arquivado">Arquivado</option>
                                </select>
                            </div>
                        </div>

                        <!-- Busca Textual Direta -->
                        <div class="col-lg-4 col-md-12 col-sm-6">
                            <label class="form-label text-secondary fw-bold mb-1" style="font-size: 0.72rem; letter-spacing: 0.3px;">BUSCA DIRETA (BOE, IP OU NATUREZA)</label>
                            <div class="input-group input-group-sm position-relative">
                                <span class="input-group-text bg-white border-end-0 text-primary"><i class="bi bi-search"></i></span>
                                <input type="text" class="form-control border-start-0 pe-5" id="termoBuscaTabela" placeholder="Digite para filtrar instantaneamente na tabela...">
                                <button type="button" class="btn btn-sm btn-link text-muted position-absolute end-0 top-0 bottom-0 text-decoration-none pe-2" id="btnLimparBusca" style="display: none; z-index: 5;">
                                    <i class="bi bi-x-circle-fill text-secondary"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Barra de Chips de Filtros Ativos -->
                    <div id="containerFiltrosAtivos" class="d-flex flex-wrap align-items-center gap-2 mt-3 pt-2 border-top" style="display: none !important;">
                        <!-- Inserido dinamicamente via JS -->
                    </div>
                </div>
            </div>

            <!-- 2.3 CARDS DE INDICADORES EXECUTIVOS (KPIs) - Faixa Única Compacta -->
            <div class="kpi-grid mb-3">
                <!-- Total -->
                <div class="kpi-card shadow-xs border-start border-3 border-primary" data-status="" onclick="filtrarPorStatus('')" title="Clique para ver todos os procedimentos">
                    <div class="d-flex align-items-center justify-content-between mb-1">
                        <span class="text-secondary fw-bold kpi-title">TOTAL</span>
                        <div class="kpi-icon-badge bg-primary-subtle text-primary">
                            <i class="bi bi-folder2-open"></i>
                        </div>
                    </div>
                    <div class="d-flex align-items-baseline justify-content-between">
                        <div class="kpi-number text-primary" id="countTotal">0</div>
                        <span class="badge bg-light text-primary border fw-semibold kpi-pct">100%</span>
                    </div>
                </div>

                <!-- Em Andamento -->
                <div class="kpi-card shadow-xs border-start border-3 border-info" data-status="Em andamento" onclick="filtrarPorStatus('Em andamento')" title="Clique para filtrar apenas 'Em Andamento'">
                    <div class="d-flex align-items-center justify-content-between mb-1">
                        <span class="text-secondary fw-bold kpi-title">ANDAMENTO</span>
                        <div class="kpi-icon-badge bg-info-subtle text-info-emphasis">
                            <i class="bi bi-hourglass-split"></i>
                        </div>
                    </div>
                    <div class="d-flex align-items-baseline justify-content-between">
                        <div class="kpi-number text-info-emphasis" id="countAndamento">0</div>
                        <span class="badge bg-info-subtle text-info-emphasis border border-info-subtle fw-bold kpi-pct" id="pctAndamento">0%</span>
                    </div>
                </div>

                <!-- Aguardando Diligência -->
                <div class="kpi-card shadow-xs border-start border-3 border-warning" data-status="Parado" onclick="filtrarPorStatus('Parado')" title="Clique para filtrar apenas 'Aguardando Diligência'">
                    <div class="d-flex align-items-center justify-content-between mb-1">
                        <span class="text-secondary fw-bold kpi-title">DILIGÊNCIA</span>
                        <div class="kpi-icon-badge bg-warning-subtle text-warning-emphasis">
                            <i class="bi bi-pause-circle"></i>
                        </div>
                    </div>
                    <div class="d-flex align-items-baseline justify-content-between">
                        <div class="kpi-number text-warning-emphasis" id="countParados">0</div>
                        <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle fw-bold kpi-pct" id="pctParados">0%</span>
                    </div>
                </div>

                <!-- Sem Status / Pendente de Classificação -->
                <div class="kpi-card shadow-xs border-start border-3 border-danger" data-status="sem_status" onclick="filtrarPorStatus('sem_status')" title="Clique para filtrar procedimentos sem status definido" style="background: linear-gradient(180deg, #ffffff 0%, #fffbfb 100%);">
                    <div class="d-flex align-items-center justify-content-between mb-1">
                        <span class="text-danger fw-bold kpi-title">SEM STATUS</span>
                        <div class="kpi-icon-badge bg-danger-subtle text-danger">
                            <i class="bi bi-question-circle-fill"></i>
                        </div>
                    </div>
                    <div class="d-flex align-items-baseline justify-content-between">
                        <div class="kpi-number text-danger" id="countSemStatus">0</div>
                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle fw-bold kpi-pct" id="pctSemStatus">0%</span>
                    </div>
                </div>

                <!-- Concluídos -->
                <div class="kpi-card shadow-xs border-start border-3 border-success" data-status="Concluído" onclick="filtrarPorStatus('Concluído')" title="Clique para filtrar apenas 'Concluídos'">
                    <div class="d-flex align-items-center justify-content-between mb-1">
                        <span class="text-secondary fw-bold kpi-title">CONCLUÍDOS</span>
                        <div class="kpi-icon-badge bg-success-subtle text-success">
                            <i class="bi bi-check2-circle"></i>
                        </div>
                    </div>
                    <div class="d-flex align-items-baseline justify-content-between">
                        <div class="kpi-number text-success" id="countConcluidos">0</div>
                        <span class="badge bg-success-subtle text-success border border-success-subtle fw-bold kpi-pct" id="pctConcluidos">0%</span>
                    </div>
                </div>

                <!-- Remetidos à Justiça -->
                <div class="kpi-card shadow-xs border-start border-3" style="border-color: #6366f1 !important;" data-status="Remetido à Justiça" onclick="filtrarPorStatus('Remetido à Justiça')" title="Clique para filtrar apenas 'Remetidos'">
                    <div class="d-flex align-items-center justify-content-between mb-1">
                        <span class="text-secondary fw-bold kpi-title">REMETIDOS</span>
                        <div class="kpi-icon-badge bg-primary-subtle" style="color: #6366f1;">
                            <i class="bi bi-bank2"></i>
                        </div>
                    </div>
                    <div class="d-flex align-items-baseline justify-content-between">
                        <div class="kpi-number" style="color: #4f46e5;" id="countRemetidos">0</div>
                        <span class="badge bg-light border fw-bold kpi-pct" style="color: #4f46e5;" id="pctRemetidos">0%</span>
                    </div>
                </div>

                <!-- Arquivados -->
                <div class="kpi-card shadow-xs border-start border-3 border-secondary" data-status="Arquivado" onclick="filtrarPorStatus('Arquivado')" title="Clique para filtrar apenas 'Arquivados'">
                    <div class="d-flex align-items-center justify-content-between mb-1">
                        <span class="text-secondary fw-bold kpi-title">ARQUIVADOS</span>
                        <div class="kpi-icon-badge bg-secondary-subtle text-secondary">
                            <i class="bi bi-archive"></i>
                        </div>
                    </div>
                    <div class="d-flex align-items-baseline justify-content-between">
                        <div class="kpi-number text-secondary" id="countArquivados">0</div>
                        <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle fw-bold kpi-pct" id="pctArquivados">0%</span>
                    </div>
                </div>
            </div>

            <!-- 2.4 HUB DE INTELIGÊNCIA: TOP 5 CRIMES & PIPELINE PROCESSUAL -->
            <div class="row g-3 mb-4">
                <!-- Coluna 1: Top 5 Crimes Mais Frequentes -->
                <div class="col-lg-7">
                    <div class="card border-0 shadow-xs h-100" style="border: 1px solid var(--border-subtle) !important; border-radius: 14px;">
                        <div class="card-header bg-white py-3 px-3 border-bottom d-flex align-items-center justify-content-between">
                            <div>
                                <span class="fw-bold text-dark fs-6">
                                    <i class="bi bi-shield-shaded text-danger me-2"></i>Ranking de Naturezas Criminais (Top 5)
                                </span>
                                <div class="text-muted small" style="font-size: 0.78rem;">Clique em qualquer natureza criminal abaixo para filtrar a listagem</div>
                            </div>
                            <span class="badge bg-light text-secondary border px-2 py-1" style="font-size: 0.72rem;">
                                <i class="bi bi-graph-up-arrow me-1 text-primary"></i>Incidência Penal
                            </span>
                        </div>
                        <div class="card-body p-3">
                            <div id="rankingContainer" class="row g-2">
                                <div class="col-12 text-center text-muted py-4">Carregando dados estatísticos...</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Coluna 2: Pipeline de Tramitação Processual -->
                <div class="col-lg-5">
                    <div class="card border-0 shadow-xs h-100" style="border: 1px solid var(--border-subtle) !important; border-radius: 14px;">
                        <div class="card-header bg-white py-3 px-3 border-bottom d-flex align-items-center justify-content-between">
                            <div>
                                <span class="fw-bold text-dark fs-6">
                                    <i class="bi bi-diagram-3-fill text-primary me-2"></i>Fluxo de Tramitação Cartorária
                                </span>
                                <div class="text-muted small" style="font-size: 0.78rem;">Distribuição proporcional do ciclo de vida dos procedimentos</div>
                            </div>
                            <span class="badge bg-light text-primary border px-2 py-1" style="font-size: 0.72rem;">
                                <i class="bi bi-funnel me-1"></i>Pipeline
                            </span>
                        </div>
                        <div class="card-body p-3 d-flex flex-column justify-content-between">
                            <div>
                                <!-- Barra Empilhada Multicor -->
                                <div class="pipeline-track mb-3 shadow-xs">
                                    <div class="pipeline-seg bg-info" id="pipeBarAndamento" style="width: 0%;" data-bs-toggle="tooltip"></div>
                                    <div class="pipeline-seg bg-warning" id="pipeBarParados" style="width: 0%;" data-bs-toggle="tooltip"></div>
                                    <div class="pipeline-seg bg-danger" id="pipeBarSemStatus" style="width: 0%;" data-bs-toggle="tooltip"></div>
                                    <div class="pipeline-seg bg-success" id="pipeBarConcluidos" style="width: 0%;" data-bs-toggle="tooltip"></div>
                                    <div class="pipeline-seg" id="pipeBarRemetidos" style="width: 0%; background-color: #6366f1;" data-bs-toggle="tooltip"></div>
                                    <div class="pipeline-seg bg-secondary" id="pipeBarArquivados" style="width: 0%;" data-bs-toggle="tooltip"></div>
                                </div>

                                <!-- Detalhamento de Estágios -->
                                <div class="list-group list-group-flush small">
                                    <div class="list-group-item d-flex justify-content-between align-items-center px-0 py-2 border-bottom">
                                        <span class="d-flex align-items-center gap-2">
                                            <span style="width: 9px; height: 9px; border-radius: 50%; background: #0284c7;"></span>
                                            <strong class="text-dark">1. Investigação Ativa</strong> (Em Andamento)
                                        </span>
                                        <span class="badge bg-light text-dark border font-mono fw-bold" id="pipeValAndamento">0</span>
                                    </div>
                                    <div class="list-group-item d-flex justify-content-between align-items-center px-0 py-2 border-bottom">
                                        <span class="d-flex align-items-center gap-2">
                                            <span style="width: 9px; height: 9px; border-radius: 50%; background: #d97706;"></span>
                                            <strong class="text-dark">2. Instrução Pendente</strong> (Ag. Diligência/Laudo)
                                        </span>
                                        <span class="badge bg-light text-dark border font-mono fw-bold" id="pipeValParados">0</span>
                                    </div>
                                    <div class="list-group-item d-flex justify-content-between align-items-center px-0 py-2 border-bottom">
                                        <span class="d-flex align-items-center gap-2">
                                            <span style="width: 9px; height: 9px; border-radius: 50%; background: #dc2626;"></span>
                                            <strong class="text-danger">3. Sem Status</strong> (Pendente de Classificação)
                                        </span>
                                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle font-mono fw-bold" id="pipeValSemStatus">0</span>
                                    </div>
                                    <div class="list-group-item d-flex justify-content-between align-items-center px-0 py-2 border-bottom">
                                        <span class="d-flex align-items-center gap-2">
                                            <span style="width: 9px; height: 9px; border-radius: 50%; background: #16a34a;"></span>
                                            <strong class="text-dark">4. Relatório Pronto</strong> (Concluído)
                                        </span>
                                        <span class="badge bg-light text-dark border font-mono fw-bold" id="pipeValConcluidos">0</span>
                                    </div>
                                    <div class="list-group-item d-flex justify-content-between align-items-center px-0 py-2">
                                        <span class="d-flex align-items-center gap-2">
                                            <span style="width: 9px; height: 9px; border-radius: 50%; background: #6366f1;"></span>
                                            <strong class="text-dark">5. Remetido</strong> (Poder Judiciário)
                                        </span>
                                        <span class="badge bg-light text-dark border font-mono fw-bold" id="pipeValRemetidos">0</span>
                                    </div>
                                </div>
                            </div>

                            <div class="alert alert-light border py-2 px-3 mt-3 mb-0 small text-secondary d-flex align-items-center gap-2">
                                <i class="bi bi-lightbulb-fill text-warning fs-5"></i>
                                <span>Procedimentos em andamento há mais de 30 dias devem ser priorizados para conclusão.</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 2.5 TABELA EXECUTIVA DE DETALHAMENTO -->
            <div class="card border-0 shadow-xs mb-3" id="seletorTabelaCard" style="border: 1px solid var(--border-subtle) !important; border-radius: 14px; overflow: hidden;">
                <div class="card-header bg-white py-3 px-3 border-bottom d-flex flex-wrap align-items-center justify-content-between gap-2">
                    <div class="d-flex align-items-center gap-2">
                        <span class="fw-bold text-dark fs-6">
                            <i class="bi bi-table text-primary me-2"></i>Listagem Analítica Individualizada
                        </span>
                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle fw-semibold px-2 py-1" id="contadorTotalProcedimentos" style="font-size: 0.75rem;">
                            Carregando...
                        </span>
                    </div>

                    <div class="d-flex align-items-center gap-2">
                        <label class="form-label text-muted small m-0 fw-semibold">Exibir:</label>
                        <select class="form-select form-select-sm border fw-semibold" id="seletorPorPagina" style="width: 75px; font-size: 0.8rem;">
                            <option value="10" selected>10</option>
                            <option value="25">25</option>
                            <option value="50">50</option>
                        </select>
                    </div>
                </div>
                
                <div class="table-responsive">
                    <table class="custom-table" id="tabelaResultados">
                        <thead>
                            <tr>
                                <th class="col-data">Data</th>
                                <th class="col-boe">Nº BOE</th>
                                <th class="col-ip">Nº IP</th>
                                <th class="col-natureza">Natureza Criminal</th>
                                <th class="col-status">Status</th>
                                <th class="col-acao">Ação</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Preenchido dinamicamente via JS -->
                        </tbody>
                    </table>
                </div>

                <!-- Rodapé da Tabela: Informações e Paginação -->
                <div class="card-footer bg-white border-top py-3 d-flex flex-wrap align-items-center justify-content-between gap-2">
                    <div id="paginacaoInfo"></div>
                    <div id="paginacaoContainer"></div>
                </div>
            </div>

        </div> <!-- fecha container-dashboard -->

        <!-- MODAL DE EXPORTAÇÃO EXECUTIVA -->
        <div class="modal fade" id="modalExportacao" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow-lg" style="border-radius: 16px;">
                    <div class="modal-header bg-primary text-white py-3">
                        <h5 class="modal-title fs-6 fw-bold">
                            <i class="bi bi-cloud-arrow-down-fill me-2"></i>Exportar Relatório de Procedimentos
                        </h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-4">
                        <div class="mb-3">
                            <label for="formatoExportacao" class="form-label text-secondary fw-bold mb-1" style="font-size: 0.75rem; letter-spacing: 0.3px;">FORMATO DO ARQUIVO</label>
                            <div class="input-group input-group-sm">
                                <span class="input-group-text bg-light text-primary"><i class="bi bi-file-earmark-spreadsheet"></i></span>
                                <select class="form-select form-select-sm fw-bold" id="formatoExportacao">
                                    <option value="excel">Planilha Excel (.xlsx) - Completo</option>
                                    <option value="pdf">Documento PDF (.pdf) - Impressão Oficial</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="card bg-light border p-3 rounded-3">
                            <h6 class="fw-bold text-dark small mb-2 d-flex align-items-center gap-1">
                                <i class="bi bi-funnel-fill text-primary"></i> Filtros Aplicados no Arquivo:
                            </h6>
                            <ul class="mb-0 small text-secondary list-unstyled">
                                <li class="py-1 border-bottom d-flex justify-content-between">
                                    <span>Exercício (Ano):</span>
                                    <strong class="text-dark" id="resumoAno">Todos</strong>
                                </li>
                                <li class="py-1 border-bottom d-flex justify-content-between">
                                    <span>Mês de Referência:</span>
                                    <strong class="text-dark" id="resumoMes">Todos</strong>
                                </li>
                                <li class="py-1 border-bottom d-flex justify-content-between">
                                    <span>Status Processual:</span>
                                    <strong class="text-dark" id="resumoStatus">Todos</strong>
                                </li>
                                <li class="py-1 d-flex justify-content-between">
                                    <span>Filtro Textual:</span>
                                    <strong class="text-dark text-truncate" style="max-width: 200px;" id="resumoBusca">Nenhuma</strong>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="modal-footer bg-light py-2">
                        <button type="button" class="btn btn-sm btn-secondary fw-semibold px-3" data-bs-dismiss="modal">Cancelar</button>
                        <button type="button" class="btn btn-sm btn-success fw-bold px-3 shadow-xs" onclick="confirmarExportacao()">
                            <i class="bi bi-download me-1"></i> Baixar Arquivo
                        </button>
                    </div>
                </div>
            </div>
        </div>

    </div> <!-- fecha main-content -->

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Script de controle do menu lateral oficial -->
    <script src="{{ asset('js/menu_lateral.js') }}?v={{ time() }}"></script>
    
    <!-- Script Analítico de Procedimentos -->
    <script src="{{ asset('js/relatorios/procedimentos.js') }}?v={{ time() }}"></script>

    <!-- Offcanvas do Assistente IA Sisdepol -->
    @include('components.copilot_offcanvas')
    <script src="{{ asset('js/copilot.js') }}?v={{ time() }}"></script>
</body>
</html>
