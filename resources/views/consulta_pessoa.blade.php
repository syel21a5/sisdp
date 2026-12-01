<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>SisDP - Histórico Policial & Antecedentes</title>
    <!-- Favicon Online - Emoji de Policial -->
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>👮</text></svg>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Bootstrap 5 e Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

    <!-- jQuery UI CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.css">
    
    <!-- DataTables Bootstrap 5 CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">

    <!-- CSS Unificado SISDEPOL & Dark Mode -->
    <link rel="stylesheet" href="{{ asset('css/dark_mode.css') }}?v={{ time() }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}?v={{ time() }}_copilot">

<style>
    /* ========== Fundo Externo Dark (Padrão APFD/IP) ========== */
    body {
        background-color: #121212 !important;
        color: #1e293b;
        font-family: 'Inter', system-ui, -apple-system, sans-serif;
    }

    /* Container Central Equilibrado e Proporcional (1260px) */
    main.container {
        max-width: 1260px !important;
        width: 94% !important;
        background-color: transparent !important;
        padding: 0 !important;
        border: none !important;
        box-shadow: none !important;
    }

    .consulta-container {
        padding: 10px 0 40px;
        max-width: 1260px !important;
        width: 100% !important;
        margin: 0 auto;
    }

    /* Hero Search Bar */
    .search-hero {
        background: #ffffff;
        border: 1px solid rgba(255, 255, 255, 0.12);
        border-radius: 14px;
        padding: 1.75rem 2rem;
        text-align: center;
        margin-bottom: 1.25rem;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.35);
    }
    
    .search-title {
        color: #0f172a;
        font-size: 1.65rem;
        font-weight: 700;
        letter-spacing: -0.5px;
        margin-bottom: 0.25rem;
    }
    
    .search-subtitle {
        color: #64748b;
        font-size: 0.92rem;
        margin-bottom: 1.25rem;
    }

    .search-input-group {
        position: relative;
        max-width: 700px;
        margin: 0 auto;
    }

    .search-icon-inside {
        position: absolute;
        left: 18px;
        top: 50%;
        transform: translateY(-50%);
        color: #2563eb;
        font-size: 1.25rem;
        z-index: 5;
    }

    #busca_pessoa {
        background-color: #ffffff;
        border: 2px solid #cbd5e1;
        color: #0f172a;
        border-radius: 50px;
        padding: 12px 50px 12px 50px;
        font-size: 1rem;
        font-weight: 500;
        box-shadow: 0 4px 14px rgba(0,0,0,0.06);
        transition: all 0.2s ease-in-out;
        width: 100%;
    }

    #busca_pessoa:focus {
        background-color: #ffffff;
        border-color: #2563eb;
        box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.15);
        outline: none;
    }

    #busca_pessoa::placeholder {
        color: #94a3b8;
        font-weight: 400;
    }

    .search-spinner {
        position: absolute;
        right: 20px;
        top: 50%;
        transform: translateY(-50%);
        display: none;
        color: #2563eb;
    }

    /* Autocomplete Customizado */
    .ui-autocomplete {
        background: #ffffff !important;
        border: 1px solid #cbd5e1 !important;
        border-radius: 12px !important;
        box-shadow: 0 12px 30px rgba(0, 0, 0, 0.15) !important;
        max-height: 380px;
        overflow-y: auto;
        z-index: 9999 !important;
        padding: 6px 0 !important;
    }

    .ui-menu-item {
        padding: 0 !important;
    }

    .ui-menu-item-wrapper {
        padding: 10px 16px !important;
        color: #1e293b !important;
        font-size: 0.92rem !important;
        border-bottom: 1px solid #f1f5f9;
        transition: background 0.15s;
    }

    .ui-menu-item:last-child .ui-menu-item-wrapper {
        border-bottom: none;
    }

    .ui-menu-item-wrapper:hover,
    .ui-menu-item-wrapper.ui-state-active {
        background-color: #eff6ff !important;
        color: #1d4ed8 !important;
        border-color: #bfdbfe !important;
    }

    .auto-nome {
        font-weight: 700;
        color: #0f172a;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .auto-meta {
        font-size: 0.78rem;
        color: #64748b;
        margin-top: 3px;
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
    }

    .auto-alcunha {
        display: inline-block;
        background: #f1f5f9;
        color: #475569;
        padding: 1px 6px;
        border-radius: 4px;
        font-size: 0.75rem;
        font-weight: 600;
    }

    /* Profile Hero Card */
    .profile-container {
        margin-bottom: 1.25rem;
        display: none;
    }

    .profile-hero {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px 14px 0 0;
        padding: 1.25rem 1.5rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1.25rem;
        flex-wrap: wrap;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.04);
    }

    .profile-main-info {
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .profile-avatar {
        width: 58px;
        height: 58px;
        border-radius: 50%;
        background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.6rem;
        color: white;
        box-shadow: 0 4px 12px rgba(37, 99, 235, 0.25);
        flex-shrink: 0;
    }

    .profile-name {
        font-size: 1.35rem;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 4px;
        letter-spacing: -0.3px;
    }

    .profile-summary-badges {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }

    .badge-procedimentos-total {
        background: #f1f5f9;
        color: #334155;
        font-size: 0.78rem;
        font-weight: 700;
        padding: 3px 8px;
        border-radius: 6px;
        border: 1px solid #cbd5e1;
    }

    .badge-desfavor-summary {
        background: #fee2e2;
        color: #991b1b;
        font-size: 0.78rem;
        font-weight: 700;
        padding: 3px 8px;
        border-radius: 6px;
        border: 1px solid #fecaca;
    }

    .badge-vitima-summary {
        background: #dcfce7;
        color: #166534;
        font-size: 0.78rem;
        font-weight: 700;
        padding: 3px 8px;
        border-radius: 6px;
        border: 1px solid #bbf7d0;
    }

    .btn-print {
        background: #ffffff;
        border: 1px solid #cbd5e1;
        color: #334155;
        font-weight: 600;
        font-size: 0.85rem;
        padding: 7px 14px;
        border-radius: 8px;
        transition: all 0.2s;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        cursor: pointer;
    }

    .btn-print:hover {
        background: #f8fafc;
        border-color: #94a3b8;
        color: #0f172a;
    }

    /* Grid de Dados Pessoais (4 Colunas Iguais) */
    .data-cards-container {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-top: none;
        border-radius: 0 0 14px 14px;
        padding: 1rem 1.25rem;
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 0.75rem;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.35);
    }

    @media (max-width: 992px) {
        .data-cards-container {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 576px) {
        .data-cards-container {
            grid-template-columns: 1fr;
        }
    }

    .data-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 0.75rem 0.9rem;
        display: flex;
        align-items: center;
        gap: 10px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.02);
        min-width: 0;
        overflow: hidden;
    }

    .data-icon {
        width: 36px;
        height: 36px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1rem;
        flex-shrink: 0;
    }

    .data-icon.cpf { background: #fef3c7; color: #b45309; }
    .data-icon.rg { background: #e0f2fe; color: #0369a1; }
    .data-icon.nascimento { background: #ede9fe; color: #6d28d9; }
    .data-icon.mae { background: #fce7f3; color: #be185d; }
    .data-icon.alcunha { background: #ccfbf1; color: #0f766e; }

    .data-content {
        flex-grow: 1;
        min-width: 0;
    }

    .data-content label {
        display: block;
        font-size: 0.68rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #64748b;
        margin-bottom: 1px;
        font-weight: 700;
    }

    .data-content span {
        color: #0f172a;
        font-weight: 600;
        font-size: 0.86rem;
        display: block;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .btn-copy {
        background: transparent;
        border: none;
        color: #94a3b8;
        padding: 2px 5px;
        border-radius: 6px;
        font-size: 0.8rem;
        cursor: pointer;
        transition: all 0.2s;
    }

    .btn-copy:hover {
        background: #e2e8f0;
        color: #0f172a;
    }

    /* Histórico de Procedimentos */
    .table-container {
        background: #ffffff;
        border-radius: 14px;
        padding: 1.25rem 1.5rem;
        border: 1px solid rgba(255, 255, 255, 0.12);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.35);
    }

    .table-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1rem;
        padding-bottom: 0.75rem;
        border-bottom: 1px solid #f1f5f9;
        flex-wrap: wrap;
        gap: 10px;
    }

    .table-header h4 {
        color: #0f172a;
        font-weight: 700;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 1.15rem;
    }

    /* Tabela em Linha Única Perfeita */
    .custom-table {
        width: 100%;
        table-layout: fixed;
        color: #334155;
        border-collapse: separate;
        border-spacing: 0 4px;
    }

    .custom-table th {
        color: #64748b;
        font-weight: 700;
        text-transform: uppercase;
        font-size: 0.72rem;
        letter-spacing: 0.5px;
        padding: 9px 12px;
        border-bottom: 2px solid #e2e8f0;
        background: #f8fafc;
        white-space: nowrap;
        vertical-align: middle;
    }

    /* Larguras e Alinhamentos das Colunas Estruturadas (Proporção Harmoniosa em 1260px) */
    .col-data { width: 10%; text-align: center; }
    .col-boe { width: 14%; text-align: left; }
    .col-ip { width: 18%; text-align: left; }
    .col-papel { width: 11%; text-align: center; }
    .col-natureza { width: 23%; text-align: left; overflow: hidden; }
    .col-status { width: 15%; text-align: center; }
    .col-acao { width: 9%; text-align: center; }

    .truncate-natureza {
        width: 100%;
        max-width: 100%;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        display: block;
    }

    .custom-table td {
        background: #ffffff;
        padding: 9px 12px;
        vertical-align: middle;
        border-top: 1px solid #f1f5f9;
        border-bottom: 1px solid #e2e8f0;
        font-size: 0.86rem;
        white-space: nowrap;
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
        background: #f8fafc;
    }

    .custom-table tbody tr:hover {
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
    }

    /* Cores das Bordas por Papel */
    .row-desfavor td:first-child { border-left-color: #dc2626 !important; }
    .row-vitima td:first-child { border-left-color: #16a34a !important; }
    .row-outros td:first-child { border-left-color: #2563eb !important; }

    /* Badges de Status do Procedimento */
    .badge-status {
        padding: 4px 8px;
        border-radius: 6px;
        font-size: 0.75rem;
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

    .status-indefinido {
        background: #f8fafc;
        color: #94a3b8;
        border: 1px solid #e2e8f0;
    }

    /* Badges de Papel */
    .badge-papel-desfavor {
        background: #dc2626;
        color: #ffffff;
        padding: 3px 8px;
        border-radius: 6px;
        font-size: 0.75rem;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        letter-spacing: 0.3px;
        white-space: nowrap;
    }

    .badge-papel-vitima {
        background: #16a34a;
        color: #ffffff;
        padding: 3px 8px;
        border-radius: 6px;
        font-size: 0.75rem;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        letter-spacing: 0.3px;
        white-space: nowrap;
    }

    .badge-papel-outros {
        background: #2563eb;
        color: #ffffff;
        padding: 3px 8px;
        border-radius: 6px;
        font-size: 0.75rem;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        letter-spacing: 0.3px;
        white-space: nowrap;
    }

    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 4rem 2rem;
        background: #ffffff;
        border: 1px solid rgba(255, 255, 255, 0.12);
        border-radius: 14px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.35);
    }

    .empty-state i {
        font-size: 3.5rem;
        color: #94a3b8;
        margin-bottom: 0.5rem;
    }

    .empty-state h3 {
        color: #334155;
        font-weight: 700;
        font-size: 1.25rem;
    }

    /* Estilos de Impressão A4 Limpa */
    @media print {
        body {
            background-color: #ffffff !important;
            color: #000000 !important;
        }
        nav.navbar, .search-hero, .btn-print, .btn-copy, .btn-acao-abrir {
            display: none !important;
        }
        .consulta-container {
            max-width: 100% !important;
            width: 100% !important;
            padding: 0 !important;
        }
        .table-container, .profile-hero, .data-cards-container {
            box-shadow: none !important;
            border: 1px solid #ccc !important;
        }
        .custom-table td, .custom-table th {
            border: 1px solid #ddd !important;
        }
    }
</style>
</head>
<body>
    <!-- 1. Menu Lateral Oficial SISDEPOL (Padrão IP | APFD) -->
    @include('components.sidebar')

    <!-- Botão de controle móvel do menu -->
    <button class="menu-collapse-btn" id="menuCollapseBtn">
        <i class="bi bi-list"></i>
    </button>

    <!-- 2. Área Principal de Trabalho -->
    <div class="main-content">
        <div class="consulta-container">

    <!-- Hero Search Card -->
    <div class="search-hero">
        <h2 class="search-title">
            <i class="bi bi-person-vcard text-primary me-2"></i>Histórico Policial
        </h2>
        <p class="search-subtitle">
            Consulta unificada de procedimentos em desfavor, ocorrências e envolvimentos
        </p>

        <div class="search-input-group">
            <i class="bi bi-search search-icon-inside"></i>
            <input type="text" 
                   id="busca_pessoa" 
                   placeholder="Digite o nome completo, apelido, CPF ou RG..." 
                   autocomplete="off">
            <div class="spinner-border spinner-border-sm search-spinner" id="busca_spinner" role="status">
                <span class="visually-hidden">Buscando...</span>
            </div>
        </div>
    </div>

    <!-- Profile & Personal Data Card -->
    <div id="perfil_resultado" class="profile-container">
        <!-- Topo da Ficha -->
        <div class="profile-hero">
            <div class="profile-main-info">
                <div class="profile-avatar">
                    <i class="bi bi-person"></i>
                </div>
                <div>
                    <div class="profile-name" id="pessoa_nome">Nome do Indivíduo</div>
                    <div class="profile-summary-badges">
                        <span class="badge-procedimentos-total" id="badge_total_procedimentos">
                            <i class="bi bi-folder me-1"></i><span id="count_procedimentos">0</span> procedimentos
                        </span>
                        <span class="badge-desfavor-summary d-none" id="badge_desfavor">
                            <i class="bi bi-shield-slash-fill me-1"></i><span id="count_desfavor">0</span> em desfavor (Autor)
                        </span>
                        <span class="badge-vitima-summary d-none" id="badge_vitima">
                            <i class="bi bi-shield-check me-1"></i><span id="count_vitima">0</span> como Vítima
                        </span>
                    </div>
                </div>
            </div>

            <div>
                <button type="button" class="btn-print" onclick="window.print()">
                    <i class="bi bi-printer"></i> Imprimir Ficha
                </button>
            </div>
        </div>

        <!-- Dados Cadastrais -->
        <div class="data-cards-container">
            <div class="data-card">
                <div class="data-icon cpf">
                    <i class="bi bi-card-heading"></i>
                </div>
                <div class="data-content">
                    <label>CPF</label>
                    <span id="pessoa_cpf">000.000.000-00</span>
                </div>
                <button type="button" class="btn-copy" onclick="copiarTexto('pessoa_cpf', this)" title="Copiar CPF">
                    <i class="bi bi-clipboard"></i>
                </button>
            </div>

            <div class="data-card">
                <div class="data-icon rg">
                    <i class="bi bi-person-badge"></i>
                </div>
                <div class="data-content">
                    <label>RG / Órgão</label>
                    <span id="pessoa_rg">Não informado</span>
                </div>
                <button type="button" class="btn-copy" onclick="copiarTexto('pessoa_rg', this)" title="Copiar RG">
                    <i class="bi bi-clipboard"></i>
                </button>
            </div>

            <div class="data-card">
                <div class="data-icon mae">
                    <i class="bi bi-heart"></i>
                </div>
                <div class="data-content">
                    <label>Nome da Mãe</label>
                    <span id="pessoa_mae" title="Nome da mãe">Não informado</span>
                </div>
            </div>

            <div class="data-card">
                <div class="data-icon alcunha">
                    <i class="bi bi-tag"></i>
                </div>
                <div class="data-content">
                    <label>Alcunha / Apelido</label>
                    <span id="pessoa_alcunha">Não consta</span>
                </div>
            </div>
        </div>

        <!-- Histórico em Linha Única -->
        <div class="table-container mt-3">
            <div class="table-header">
                <h4>
                    <i class="bi bi-journal-text text-primary"></i> Histórico de Envolvimento em Procedimentos
                </h4>
            </div>
            
            <div class="table-responsive">
                <table class="custom-table" id="tabelaProcedimentos">
                    <thead>
                        <tr>
                            <th class="col-data" title="Data do Status (Remessa à Justiça ou Conclusão)">Data Status</th>
                            <th class="col-boe">Nº BOE</th>
                            <th class="col-ip">Nº IP</th>
                            <th class="col-papel">Papel</th>
                            <th class="col-natureza">Natureza (Crime)</th>
                            <th class="col-status">Status</th>
                            <th class="col-acao">Ação</th>
                        </tr>
                    </thead>
                    <tbody id="lista_procedimentos">
                        <!-- Renderizado via JS -->
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <!-- Empty State Inicial -->
    <div id="empty_state" class="empty-state">
        <i class="bi bi-shield-check"></i>
        <h3>Sistema de Histórico Policial</h3>
        <p class="text-secondary mb-0" style="font-size: 0.95rem;">
            Digite o nome, CPF, RG ou apelido no campo acima para carregar o histórico de inquéritos e procedimentos do indivíduo.
        </p>
    </div> <!-- .empty-state -->

</div> <!-- .consulta-container -->
</div> <!-- .main-content -->

<!-- Modal de Reconhecimento Fotográfico -->
@include('partials.modal_reconhecimento')

<!-- Offcanvas do Assistente IA Sisdepol (Copilot) -->
@include('components.copilot_offcanvas')

<!-- Scripts Essenciais (jQuery, Bootstrap 5, Menu Lateral, Copilot) -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('js/menu_lateral.js') }}?v={{ time() }}"></script>
<script src="{{ asset('js/copilot.js') }}?v={{ time() }}"></script>
<script>
$(document).ready(function() {
    // Autocomplete
    $("#busca_pessoa").autocomplete({
        source: function(request, response) {
            $("#busca_spinner").show();
            $.ajax({
                url: "{{ route('pessoa.search') }}",
                dataType: "json",
                data: {
                    term: request.term
                },
                success: function(data) {
                    $("#busca_spinner").hide();
                    response($.map(data, function(item) {
                        return {
                            label: item.nome || item.Nome,
                            value: item.nome || item.Nome,
                            id: item.id || item.IdCad,
                            cpf: item.cpf || item.CPF || '',
                            rg: item.rg || item.RG || '',
                            alcunha: item.alcunha || item.Alcunha || '',
                            mae: item.mae || item.Mae || ''
                        };
                    }));
                },
                error: function(xhr) {
                    $("#busca_spinner").hide();
                    if (xhr.status === 401 || xhr.status === 419) {
                        window.location.href = "{{ route('login') }}";
                    }
                    response([]);
                }
            });
        },
        minLength: 2,
        select: function(event, ui) {
            buscarDetalhes(ui.item.id);
        }
    }).data("ui-autocomplete")._renderItem = function(ul, item) {
        let docInfo = [];
        if (item.cpf) docInfo.push(`<strong>CPF:</strong> ${item.cpf}`);
        if (item.rg) docInfo.push(`<strong>RG:</strong> ${item.rg}`);
        if (item.mae) docInfo.push(`<strong>Mãe:</strong> ${item.mae}`);

        let metaHtml = docInfo.length > 0 ? `<div class="auto-meta">${docInfo.join(' &bull; ')}</div>` : '';
        let alcunhaHtml = (item.alcunha && item.alcunha !== 'NÃO INFORMADO') 
            ? `<span class="auto-alcunha ms-2"><i class="bi bi-tag-fill me-1"></i>${item.alcunha}</span>` 
            : '';

        return $("<li>")
            .append(`<div>
                        <div class="auto-nome">
                            <span>${item.label}</span>
                            ${alcunhaHtml}
                        </div>
                        ${metaHtml}
                     </div>`)
            .appendTo(ul);
    };

    // Suporte caso o usuário cole um CPF/Nome e aperte Enter diretamente
    $("#busca_pessoa").on("keydown", function(e) {
        if (e.key === "Enter" || e.keyCode === 13) {
            let activeItem = $(".ui-autocomplete .ui-state-active");
            if (activeItem.length > 0) {
                return; // Deixa o select nativo do autocomplete disparar
            }

            let termo = $(this).val().trim();
            if (termo.length >= 2) {
                e.preventDefault();
                $("#busca_spinner").show();
                $.ajax({
                    url: "{{ route('pessoa.search') }}",
                    dataType: "json",
                    data: { term: termo },
                    success: function(data) {
                        $("#busca_spinner").hide();
                        if (data && data.length >= 1) {
                            let item = data[0];
                            $("#busca_pessoa").val(item.nome || item.Nome);
                            buscarDetalhes(item.id || item.IdCad);
                        } else if (!data || data.length === 0) {
                            if (typeof Swal !== 'undefined') {
                                Swal.fire({
                                    icon: 'info',
                                    title: 'Nenhum registro',
                                    text: `Não foi encontrado cadastro para "${termo}".`,
                                    confirmButtonColor: '#2563eb'
                                });
                            }
                        }
                    },
                    error: function() {
                        $("#busca_spinner").hide();
                    }
                });
            }
        }
    });

    // Auto-carregamento de antecedentes via URL (?id=... ou ?termo=... ou ?cpf=...)
    try {
        const urlParams = new URLSearchParams(window.location.search);
        const paramId = urlParams.get('id');
        const paramTermo = urlParams.get('termo') || urlParams.get('cpf') || urlParams.get('nome');

        if (paramId) {
            buscarDetalhes(paramId);
        } else if (paramTermo && paramTermo.trim().length >= 2) {
            const termoLimpo = paramTermo.trim();
            $("#busca_pessoa").val(termoLimpo);
            $("#busca_spinner").show();
            $.ajax({
                url: "{{ route('pessoa.search') }}",
                dataType: "json",
                data: { term: termoLimpo },
                success: function(data) {
                    $("#busca_spinner").hide();
                    if (data && data.length >= 1) {
                        let item = data[0];
                        $("#busca_pessoa").val(item.nome || item.Nome);
                        buscarDetalhes(item.id || item.IdCad);
                    }
                },
                error: function() {
                    $("#busca_spinner").hide();
                }
            });
        }
    } catch (e) {
        console.warn('Erro ao processar parâmetros da URL em consulta_pessoa:', e);
    }
});

function formatarNascimento(nascStr) {
    if (!nascStr) return 'Não informado';
    let ano, mes, dia;
    if (nascStr.includes('-')) {
        let p = nascStr.split('-');
        ano = parseInt(p[0]); mes = parseInt(p[1]); dia = parseInt(p[2]);
    } else if (nascStr.includes('/')) {
        let p = nascStr.split('/');
        dia = parseInt(p[0]); mes = parseInt(p[1]); ano = parseInt(p[2]);
    } else {
        return nascStr;
    }
    if (isNaN(ano) || isNaN(mes) || isNaN(dia)) return nascStr;
    
    let hoje = new Date();
    let idade = hoje.getFullYear() - ano;
    let m = hoje.getMonth() + 1 - mes;
    if (m < 0 || (m === 0 && hoje.getDate() < dia)) {
        idade--;
    }
    let dFmt = String(dia).padStart(2, '0') + '/' + String(mes).padStart(2, '0') + '/' + ano;
    return `${dFmt} (${idade} anos)`;
}

function buscarDetalhes(id) {
    if (!id) return;
    $("#busca_spinner").show();

    $.ajax({
        url: `/consulta-pessoa/detalhes/${id}`,
        type: 'GET',
        success: function(res) {
            $("#busca_spinner").hide();
            if (res && res.pessoa) {
                preencherFicha(res.pessoa);
                renderProcedimentos(res.procedimentos);
                $("#empty_state").hide();
                $("#perfil_resultado").fadeIn(250);
            }
        },
        error: function() {
            $("#busca_spinner").hide();
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    icon: 'error',
                    title: 'Erro na busca',
                    text: 'Não foi possível carregar os detalhes do indivíduo.',
                    confirmButtonColor: '#2563eb'
                });
            } else {
                alert('Erro ao carregar detalhes.');
            }
        }
    });
}

function preencherFicha(p) {
    const nome = p.Nome || p.nome || 'NÃO INFORMADO';
    const cpf = p.CPF || p.cpf || 'Não informado';
    const rg = (p.RG || p.rg || '').trim();
    const orgao = (p.OrgaoRG || p.orgao_rg || '').trim();
    const rgFmt = rg ? `${rg} ${orgao}`.trim() : 'Não informado';
    const mae = p.Mae || p.mae || 'Não informado';
    const alcunha = (p.Alcunha || p.alcunha || '').trim();

    const alcTexto = (alcunha && alcunha !== 'NÃO INFORMADO') ? alcunha : 'Não consta';
    $("#pessoa_nome").text(nome);
    $("#pessoa_cpf").text(cpf);
    $("#pessoa_rg").text(rgFmt);
    $("#pessoa_mae").text(mae).attr('title', mae);
    $("#pessoa_alcunha").text(alcTexto).attr('title', alcTexto);
}

function getStatusBadge(status) {
    const st = (status || '').trim();

    switch (st) {
        case 'Parado':
            return `<span class="badge-status status-parado"><i class="bi bi-pause-fill"></i> Parado</span>`;
        case 'Em andamento':
            return `<span class="badge-status status-andamento"><i class="bi bi-arrow-repeat"></i> Em andamento</span>`;
        case 'Remetido a Justiça':
            return `<span class="badge-status status-justica"><i class="bi bi-bank"></i> Remetido à Justiça</span>`;
        case 'Concluído':
            return `<span class="badge-status status-concluido"><i class="bi bi-check-lg"></i> Concluído</span>`;
        case 'Arquivado':
            return `<span class="badge-status status-arquivado"><i class="bi bi-archive"></i> Arquivado</span>`;
        default:
            return `<span class="badge-status status-indefinido"><i class="bi bi-dash"></i> Em tramitação</span>`;
    }
}

function getPapelBadge(papel) {
    const pUpper = (papel || '').toUpperCase().trim();

    if (pUpper.includes('AUTOR') || pUpper.includes('IMPUTADO') || pUpper.includes('INVESTIGADO') || pUpper.includes('INFRATOR')) {
        return {
            html: `<span class="badge-papel-desfavor"><i class="bi bi-shield-slash-fill"></i> ${papel}</span>`,
            tipo: 'desfavor'
        };
    } else if (pUpper.includes('VITIMA') || pUpper.includes('VÍTIMA')) {
        return {
            html: `<span class="badge-papel-vitima"><i class="bi bi-shield-check"></i> VÍTIMA</span>`,
            tipo: 'vitima'
        };
    } else {
        return {
            html: `<span class="badge-papel-outros">${papel || 'ENVOLVIDO'}</span>`,
            tipo: 'outros'
        };
    }
}

function renderProcedimentos(procs) {
    const tbody = $("#lista_procedimentos");
    tbody.empty();

    const total = procs ? procs.length : 0;
    $("#count_procedimentos").text(total);

    if (total === 0) {
        tbody.append(`
            <tr>
                <td colspan="7" class="text-center py-4 text-muted">
                    <i class="bi bi-info-circle me-1"></i> Nenhum procedimento policial registrado para este indivíduo nesta unidade.
                </td>
            </tr>
        `);
        $("#badge_desfavor").addClass('d-none');
        $("#badge_vitima").addClass('d-none');
        return;
    }

    let countDesfavor = 0;
    let countVitima = 0;

    procs.forEach(function(p) {
        // Data do Status (Remessa à Justiça, Conclusão ou Atualização)
        let rawDataStatus = p.data_status || '';
        let dataStatusFormatada = '<span class="text-muted small">-</span>';
        let titleData = 'Sem data de status registrada';

        if (rawDataStatus && rawDataStatus.includes('-')) {
            let parts = rawDataStatus.split('-');
            if (parts.length === 3) {
                dataStatusFormatada = `${parts[2]}/${parts[1]}/${parts[0]}`;
            }
        }

        const stUpper = (p.status || '').toUpperCase();
        if (stUpper.includes('REMETIDO')) {
            titleData = (dataStatusFormatada !== '<span class="text-muted small">-</span>')
                ? `Data da Remessa à Justiça: ${dataStatusFormatada}`
                : 'Remetido à Justiça (data opcional não informada)';
        } else if (stUpper.includes('CONCLU')) {
            titleData = (dataStatusFormatada !== '<span class="text-muted small">-</span>')
                ? `Data da Conclusão: ${dataStatusFormatada}`
                : 'Concluído (data opcional não informada)';
        } else if (dataStatusFormatada !== '<span class="text-muted small">-</span>') {
            titleData = `Data do Status: ${dataStatusFormatada}`;
        }

        // BOE e IP
        const boeHtml = p.boe ? `<span class="fw-bold font-monospace text-dark">${p.boe}</span>` : '<span class="text-muted small">-</span>';
        const ipHtml = p.ip ? `<span class="fw-bold font-monospace text-primary">${p.ip}</span>` : '<span class="text-muted small">-</span>';

        // Módulo / Tipo
        const isApfd = p.modulo && (p.modulo.includes('APFD') || p.modulo.includes('IP'));

        // Papel e tipo
        const papelObj = getPapelBadge(p.papel);
        if (papelObj.tipo === 'desfavor') countDesfavor++;
        if (papelObj.tipo === 'vitima') countVitima++;

        const rowClass = papelObj.tipo === 'desfavor' ? 'row-desfavor' : (papelObj.tipo === 'vitima' ? 'row-vitima' : 'row-outros');

        // Status Badge
        const statusHtml = getStatusBadge(p.status);

        // URL de Ação
        let urlAcao = '';
        let labelAcao = '';
        if (isApfd) {
            urlAcao = `/ip-apfd?abrir_id=${p.id}`;
            labelAcao = 'Abrir no APFD/IP';
        } else if (p.modulo && p.modulo.includes('BOE')) {
            urlAcao = `/wf-geral?abrir_id=${p.id}`;
            labelAcao = 'Abrir no BOE';
        } else {
            urlAcao = `/wf-administrativo?abrir_id=${p.id}`;
            labelAcao = 'Abrir no Administrativo';
        }

        const btnAcao = urlAcao ? `
            <a href="${urlAcao}" target="_blank" 
               class="btn btn-sm btn-primary fw-semibold px-2 py-1 shadow-xs btn-acao-abrir" 
               style="font-size: 0.78rem;" 
               title="${labelAcao}">
                <i class="bi bi-folder2-open me-1"></i> Abrir
            </a>` : '<span class="text-muted small">-</span>';

        const html = `
            <tr class="${rowClass}">
                <td class="col-data fw-semibold text-dark" title="${titleData}">${dataStatusFormatada}</td>
                <td class="col-boe">${boeHtml}</td>
                <td class="col-ip">${ipHtml}</td>
                <td class="col-papel">${papelObj.html}</td>
                <td class="col-natureza">
                    <div class="truncate-natureza fw-semibold text-dark" title="${p.crime || 'Não especificado'}">
                        ${p.crime || '<span class="text-muted fw-normal">Não especificado</span>'}
                    </div>
                </td>
                <td class="col-status">${statusHtml}</td>
                <td class="col-acao">${btnAcao}</td>
            </tr>
        `;
        tbody.append(html);
    });

    // Atualizar badges no header
    if (countDesfavor > 0) {
        $("#count_desfavor").text(countDesfavor);
        $("#badge_desfavor").removeClass('d-none');
    } else {
        $("#badge_desfavor").addClass('d-none');
    }

    if (countVitima > 0) {
        $("#count_vitima").text(countVitima);
        $("#badge_vitima").removeClass('d-none');
    } else {
        $("#badge_vitima").addClass('d-none');
    }
}

function copiarTexto(elementId, btn) {
    let texto = document.getElementById(elementId).innerText.trim();
    if (!texto || texto === 'Não informado' || texto === 'Não consta') return;

    navigator.clipboard.writeText(texto).then(function() {
        let originalHtml = $(btn).html();
        $(btn).html('<i class="bi bi-check text-success"></i>');
        setTimeout(function() {
            $(btn).html(originalHtml);
        }, 1200);
    });
}
</script>
</body>
</html>