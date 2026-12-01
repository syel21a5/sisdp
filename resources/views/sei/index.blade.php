@extends('layouts.app')

@php
    $title = "Verificação SEI";
@endphp

@push('styles')
<style>
    [v-cloak] {
        display: none !important;
    }

    /* ========== Fundo Geral e Container no Padrão SisDP (Infopol / ip-apfd) ========== */
    html, body {
        background-color: #121212 !important;
        color: #0f172a;
        font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
        overflow-y: auto !important;
        height: auto !important;
        min-height: 100vh;
    }

    main.container {
        background-color: #eaedf2 !important;
        color: #000000 !important;
        padding: 24px !important;
        border-radius: 12px !important;
        margin-top: 20px !important;
        margin-bottom: 30px !important;
        box-shadow: 0 0 20px rgba(0, 0, 0, 0.6) !important;
        max-width: 1540px !important;
        width: 96% !important;
        border: none !important;
        height: auto !important;
    }

    .container-sei {
        padding: 0;
        width: 100%;
    }

    /* Cabeçalho Hero - Estilo Header Container Azul do SisDP */
    .sync-hero {
        background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%) !important;
        border-radius: 10px !important;
        padding: 1rem 1.5rem !important;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        margin-bottom: 1.25rem !important;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15) !important;
        border: none !important;
        color: #ffffff !important;
    }

    .sync-hero-left {
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .sync-icon-box {
        width: 46px;
        height: 46px;
        border-radius: 10px;
        background: rgba(255, 255, 255, 0.2) !important;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #ffffff !important;
        font-size: 1.5rem;
        box-shadow: inset 0 1px 1px rgba(255, 255, 255, 0.3);
    }

    .sync-title {
        color: #ffffff !important;
        font-size: 1.35rem;
        font-weight: 700;
        margin-bottom: 2px;
        letter-spacing: -0.3px;
        text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.2);
    }

    .sync-subtitle {
        color: rgba(255, 255, 255, 0.9) !important;
        font-size: 0.85rem;
        font-weight: 500;
    }

    /* Cards no Padrão SisDP: Branco com Cabeçalho e Moldura Cinza Suave */
    .sync-card {
        background: #ffffff !important;
        border: 1px solid #ced4da !important;
        border-radius: 10px !important;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05) !important;
        margin-bottom: 1.25rem;
        overflow: hidden;
        transition: all 0.2s;
    }

    .sync-card-header {
        background: #f8f9fa !important;
        padding: 0.8rem 1.25rem !important;
        border-bottom: 1px solid #dee2e6 !important;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .sync-card-header-title {
        font-weight: 700;
        font-size: 0.95rem;
        color: #1e293b;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .sync-card-body {
        padding: 1.25rem;
        background: #ffffff !important;
    }

    /* Formulários e Inputs */
    .form-label {
        color: #475569;
        font-weight: 600;
        font-size: 0.72rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 5px;
        display: block;
    }

    .form-control, .form-select {
        background: #ffffff !important;
        border: 1.5px solid #cbd5e1 !important;
        color: #0f172a !important;
        border-radius: 8px;
        padding: 0.5rem 0.85rem;
        font-size: 0.88rem;
        font-weight: 500;
        transition: all 0.2s ease-in-out;
    }

    .form-control::placeholder {
        color: #94a3b8 !important;
        font-weight: 400;
    }

    .form-control:focus, .form-select:focus {
        border-color: #2563eb !important;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15) !important;
        background: #ffffff !important;
    }

    /* Badges de Conexão */
    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }

    .status-online {
        background: #dcfce7;
        color: #15803d;
        border: 1px solid #bbf7d0;
    }

    .status-offline {
        background: #fee2e2;
        color: #b91c1c;
        border: 1px solid #fecaca;
    }

    /* Botões */
    .btn-action {
        border-radius: 8px;
        padding: 0.55rem 1.15rem;
        font-weight: 600;
        font-size: 0.85rem;
        transition: all 0.2s;
        border: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        cursor: pointer;
    }

    .btn-connect {
        background: #2563eb;
        color: #ffffff;
    }

    .btn-connect:hover:not(:disabled) {
        background: #1d4ed8;
        color: #ffffff;
    }

    .btn-connect.connected {
        background: #10b981;
        color: #ffffff;
    }

    .btn-verify-sei {
        background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%);
        border: none;
        color: #ffffff;
        font-weight: 700;
        box-shadow: 0 2px 6px rgba(13, 110, 253, 0.25);
    }

    .btn-verify-sei:hover:not(:disabled) {
        background: linear-gradient(135deg, #0b5ed7 0%, #094eb7 100%);
        color: #ffffff;
        box-shadow: 0 4px 10px rgba(13, 110, 253, 0.35);
    }

    .btn-clear {
        background: #f8fafc;
        color: #475569;
        border: 1.5px solid #cbd5e1;
        font-weight: 600;
        font-size: 0.85rem;
    }

    .btn-clear:hover:not(:disabled) {
        background: #f1f5f9;
        color: #0f172a;
        border-color: #94a3b8;
    }

    .btn-load {
        background: #eff6ff;
        color: #1d4ed8;
        border: 1.5px solid #bfdbfe;
        font-weight: 600;
        font-size: 0.85rem;
    }

    .btn-load:hover:not(:disabled) {
        background: #dbeafe;
        color: #1e40af;
        border-color: #93c5fd;
    }

    /* Estilo da Tabela de Resultados */
    .table-custom {
        background: #ffffff;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
    }

    .table-custom thead,
    .table-custom thead tr {
        background-color: #0f172a !important;
        color: #ffffff !important;
    }

    .table-custom thead th {
        background-color: #0f172a !important;
        color: #ffffff !important;
        font-weight: 700 !important;
        text-transform: uppercase;
        font-size: 0.82rem !important;
        letter-spacing: 0.6px;
        border-bottom: 2px solid #334155 !important;
        border-top: none !important;
        padding: 13px 14px !important;
        white-space: nowrap;
    }

    .table-custom td {
        border-bottom: 1px solid #f1f5f9 !important;
        padding: 11px 14px !important;
        color: #1e293b;
        vertical-align: middle;
        font-size: 0.88rem;
        transition: background 0.15s;
    }

    .table-custom tr:hover td {
        background: #f8fafc;
    }

    .text-nowrap-sei {
        white-space: nowrap !important;
        font-family: 'SFMono-Regular', Menlo, Monaco, Consolas, monospace;
        letter-spacing: -0.3px;
        font-size: 0.95rem;
        color: #1d4ed8;
        font-weight: 700;
    }

    .text-identificador {
        font-size: 0.9rem;
        font-weight: 700;
        color: #0f172a;
    }

    .text-pessoa {
        font-size: 0.85rem;
        color: #475569;
        font-weight: 500;
    }

    /* Badges de Status Final */
    .badge-premium {
        padding: 5px 10px;
        border-radius: 6px;
        font-weight: 700;
        font-size: 0.72rem;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }

    .bg-status-success { 
        background: #dcfce7; 
        color: #15803d; 
        border: 1px solid #bbf7d0; 
    }
    
    .bg-status-warning { 
        background: #fef3c7; 
        color: #b45309; 
        border: 1px solid #fde68a; 
    }
    
    .bg-status-danger { 
        background: #fee2e2; 
        color: #b91c1c; 
        border: 1px solid #fecaca; 
    }
    
    .bg-status-muted { 
        background: #f1f5f9; 
        color: #64748b; 
        border: 1px solid #e2e8f0; 
    }

    /* Paginação Customizada */
    .pagination-clean {
        display: flex;
        justify-content: center;
        gap: 6px;
        margin-top: 1rem;
    }

    .page-link-clean {
        background: #ffffff;
        border: 1.5px solid #cbd5e1;
        color: #475569;
        padding: 6px 14px;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.2s;
        font-size: 0.82rem;
        font-weight: 600;
        user-select: none;
    }

    .page-link-clean:hover:not(.disabled) {
        background: #f1f5f9;
        border-color: #94a3b8;
        color: #0f172a;
    }

    .page-link-clean.active {
        background: #2563eb !important;
        border-color: #2563eb !important;
        color: #ffffff !important;
        font-weight: 700;
    }

    .page-link-clean.disabled {
        opacity: 0.4;
        cursor: not-allowed;
    }

    .btn-xs {
        padding: 4px 8px;
        font-size: 0.75rem;
        border-radius: 6px;
    }

    /* Resumo Métrica Box */
    .metric-badge-box {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 6px 12px;
        font-size: 0.8rem;
        color: #475569;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
</style>
@endpush

@section('content')
<div class="container-sei" id="app" v-cloak>
    
    <!-- Cabeçalho Principal (Estilo SisDP / Infopol) -->
    <div class="sync-hero">
        <div class="sync-hero-left">
            <div class="sync-icon-box">
                <i class="bi bi-shield-check"></i>
            </div>
            <div>
                <h1 class="sync-title">@{{ appTitle }}</h1>
                <span class="sync-subtitle">Conexão automatizada com SEI-PE para conferência de laudos e perícias de @{{ appSubtitle }}</span>
            </div>
        </div>

        <div class="d-flex align-items-center gap-2">
            <span class="badge bg-white text-primary shadow-sm px-3 py-2 fw-bold" style="font-size: 0.8rem; border-radius: 20px;">
                <i class="bi bi-shield-fill-check me-1 text-primary"></i> 167ª Circunscrição
            </span>
            <div :class="['status-badge', isConnected ? 'status-online' : 'status-offline']">
                <i :class="['bi', isConnected ? 'bi-check-circle-fill' : 'bi-x-circle-fill']"></i>
                @{{ isConnected ? 'Conectado' : 'Desconectado' }}
            </div>
        </div>
    </div>

    <div class="row g-3">
        <!-- ==========================================
             COLUNA LATERAL: CONEXÃO COM O SEI
             ========================================== -->
        <div class="col-12 col-lg-4 col-xl-3">
            <div class="sync-card">
                <div class="sync-card-header">
                    <span class="sync-card-header-title">
                        <i class="bi bi-key-fill text-primary"></i> Sessão SEI
                    </span>
                    <span v-if="isConnected" class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1" style="font-size: 0.7rem;">
                        <i class="bi bi-broadcast me-1"></i>Ativa
                    </span>
                    <span v-else class="badge bg-secondary-subtle text-secondary border px-2 py-1" style="font-size: 0.7rem;">
                        Offline
                    </span>
                </div>

                <div class="sync-card-body">
                    <!-- Alerta de Sessão Conectada -->
                    <div v-if="isConnected" class="p-3 rounded mb-3" style="background-color: #f0fdf4; border: 1px solid #bbf7d0;">
                        <div class="d-flex align-items-center justify-content-between mb-1">
                            <span class="badge bg-success px-2 py-1" style="font-size: 0.7rem;">
                                <i class="bi bi-shield-check me-1"></i>AUTENTICADO
                            </span>
                            <span class="text-success small fw-semibold" style="font-size: 0.75rem;">
                                @{{ auth.orgao || 'PCPE' }}
                            </span>
                        </div>
                        <div class="small text-dark mt-2 mb-1">
                            <strong>Operador:</strong> @{{ auth.usuario }}
                        </div>
                        <div class="text-muted" style="font-size: 0.74rem; line-height: 1.35;">
                            Sessão pronta para verificação em lote. As credenciais ficam memorizadas para este navegador.
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">URL do SEI</label>
                        <input class="form-control form-control-sm" v-model="auth.base_url" placeholder="https://sei.pe.gov.br/sip/login.php?...">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Usuário SEI</label>
                        <input class="form-control form-control-sm" v-model="auth.usuario" placeholder="Seu login do SEI (ex: CPF / Matrícula)">
                    </div>

                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <label class="form-label mb-0">Senha SEI</label>
                            <a href="javascript:void(0)" @click="mostrarSenha = !mostrarSenha" class="text-decoration-none small text-muted" style="font-size: 0.72rem;">
                                <i :class="['bi', mostrarSenha ? 'bi-eye-slash' : 'bi-eye']"></i> @{{ mostrarSenha ? 'Ocultar' : 'Mostrar' }}
                            </a>
                        </div>
                        <input :type="mostrarSenha ? 'text' : 'password'" class="form-control form-control-sm mt-1" v-model="auth.senha" placeholder="••••••••">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Órgão</label>
                        <input class="form-control form-control-sm" v-model="auth.orgao" placeholder="Ex: PCPE">
                    </div>

                    <button type="button" 
                            @click="handleConnect" 
                            :disabled="isConnecting || !auth.base_url || !auth.usuario || !auth.senha" 
                            :class="['btn btn-action w-100 justify-content-center mb-3', isConnected ? 'btn-connect connected' : 'btn-connect']">
                        <span v-if="isConnecting" class="spinner-border spinner-border-sm me-2"></span>
                        <i v-else :class="['bi', isConnected ? 'bi-check2-circle' : 'bi-box-arrow-in-right', 'me-2']"></i>
                        @{{ isConnecting ? 'Conectando...' : (isConnected ? 'Reconectar / Atualizar Sessão' : 'Testar Conexão SEI') }}
                    </button>

                    <div class="border-top pt-3">
                        <label class="form-label text-dark fw-bold" style="font-size: 0.8rem;">
                            <i class="bi bi-funnel-fill text-primary me-1"></i>Palavras-chave de Busca
                        </label>
                        <input class="form-control form-control-sm fw-semibold" v-model="keywords" placeholder="PERÍCIA, PERICIA, LAUDO">
                        <div class="form-text text-muted mt-1" style="font-size: 0.75rem; line-height: 1.35;">
                            Termos que o robô procura nos nomes dos documentos na árvore do SEI para identificar se o laudo já foi juntado.
                        </div>
                    </div>

                    <div v-if="lastLoginScreenshotUrl" class="mt-3 p-2 bg-light rounded text-center border">
                        <a :href="lastLoginScreenshotUrl" target="_blank" class="small fw-semibold text-primary text-decoration-none">
                            <i class="bi bi-image me-1"></i>Ver Screenshot do Login
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- ==========================================
             COLUNA PRINCIPAL: LISTA E RESULTADOS
             ========================================== -->
        <div class="col-12 col-lg-8 col-xl-9">
            
            <!-- Card 1: SEIs para Verificar -->
            <div class="sync-card">
                <div class="sync-card-header">
                    <span class="sync-card-header-title">
                        <i class="bi bi-list-check text-primary"></i> Processos SEI para Verificação
                    </span>
                    <div class="d-flex align-items-center gap-2">
                        <button type="button" class="btn btn-action btn-load py-1 px-3" @click="loadFromCadastro(true)" :disabled="isLoadingSeis" title="Carrega apenas veículos pendentes de perícia (ignora já periciados e devolvidos)">
                            <span v-if="isLoadingSeis" class="spinner-border spinner-border-sm me-1"></span>
                            <i v-else class="bi bi-filter-circle-fill me-1"></i>
                            Carregar Pendentes (@{{ tipoLabel }})
                        </button>
                        <button type="button" class="btn btn-action btn-clear py-1 px-2" @click="loadFromCadastro(false)" :disabled="isLoadingSeis" title="Carregar todos os veículos com SEI sem filtrar por status" style="font-size: 0.8rem;">
                            <i class="bi bi-collection me-1"></i>Todos
                        </button>
                        <button type="button" class="btn btn-action btn-clear py-1 px-3" @click="clearAll" :disabled="isChecking">
                            <i class="bi bi-eraser-fill me-1"></i>Limpar
                        </button>
                    </div>
                </div>

                <div class="sync-card-body">
                    <div class="mb-2">
                        <textarea class="form-control font-monospace" 
                                  rows="4" 
                                  v-model="seisText" 
                                  placeholder="Cole aqui a lista de números SEI (um por linha)..."
                                  style="font-size: 0.88rem; line-height: 1.4; resize: vertical;"></textarea>
                    </div>

                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 pt-2">
                        <div class="d-flex align-items-center gap-3">
                            <div class="metric-badge-box">
                                <i class="bi bi-collection text-secondary"></i>
                                Total: <strong class="text-dark">@{{ seisList.length }}</strong>
                            </div>
                            <div v-if="progress.total" class="metric-badge-box" style="background: #eff6ff; border-color: #bfdbfe;">
                                <i class="bi bi-hourglass-split text-primary"></i>
                                Progresso: <strong class="text-primary">@{{ progress.current }} / @{{ progress.total }}</strong>
                            </div>
                        </div>

                        <div class="d-flex gap-2">
                            <button v-if="isChecking" type="button" class="btn btn-action btn-outline-danger" @click="handleStop">
                                <i class="bi bi-stop-circle-fill me-1"></i> Parar Verificação
                            </button>
                            <button type="button" class="btn btn-action btn-verify-sei" @click="handleCheck" :disabled="!canCheck">
                                <span v-if="isChecking" class="spinner-border spinner-border-sm me-2"></span>
                                <i v-else class="bi bi-search me-2"></i>
                                Verificar no SEI
                            </button>
                        </div>
                    </div>

                    <div v-if="statusText" class="mt-3 p-2 rounded bg-light border d-flex align-items-center gap-2" style="font-size: 0.82rem;">
                        <i :class="['bi', isChecking ? 'bi-arrow-repeat text-primary spinner-border spinner-border-sm' : 'bi-info-circle text-secondary']"></i>
                        <span class="text-dark fw-semibold">@{{ statusText }}</span>
                    </div>
                </div>
            </div>

            <!-- Card 2: Resultados -->
            <div class="sync-card">
                <div class="sync-card-header">
                    <span class="sync-card-header-title">
                        <i class="bi bi-table text-primary"></i> Resultados da Análise
                    </span>
                    <div class="d-flex align-items-center gap-2">
                        <div class="metric-badge-box" style="background: #f0fdf4; border-color: #bbf7d0; color: #15803d;">
                            <i class="bi bi-check-circle-fill"></i>
                            Com Laudo/Perícia: <strong>@{{ resultsPericia }}</strong>
                        </div>
                        <div class="metric-badge-box">
                            Encontrados: <strong class="text-dark">@{{ resultsFound }}</strong>
                        </div>
                        <button type="button" class="btn btn-action btn-clear py-1 px-3" @click="showSummary" :disabled="results.length === 0">
                            <i class="bi bi-clipboard-data-fill text-primary me-1"></i>Resumo
                        </button>
                    </div>
                </div>

                <div class="sync-card-body p-0">
                    <div class="table-responsive table-custom mb-0" style="border: none; border-radius: 0;">
                        <table class="table table-hover align-middle mb-0">
                            <thead style="background-color: #0f172a !important; color: #ffffff !important;">
                                <tr>
                                    <th style="background-color: #0f172a !important; color: #ffffff !important; width: 250px;">PROCESSO SEI</th>
                                    <th style="background-color: #0f172a !important; color: #ffffff !important; width: 140px;">BOE</th>
                                    <th style="background-color: #0f172a !important; color: #ffffff !important; width: 140px;">@{{ colIdentificador.toUpperCase() }}</th>
                                    <th style="background-color: #0f172a !important; color: #ffffff !important;">NOME / PESSOA</th>
                                    <th style="background-color: #0f172a !important; color: #ffffff !important; width: 170px; text-align: center;">STATUS FINAL</th>
                                    <th style="background-color: #0f172a !important; color: #ffffff !important; width: 110px; text-align: right;">AÇÕES</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-if="results.length === 0">
                                    <td colspan="6" class="text-center py-5">
                                        <i class="bi bi-inbox fs-1 d-block mb-2 text-primary opacity-75"></i>
                                        <strong class="fs-6 text-dark d-block mb-1">Nenhum processo verificado nesta sessão</strong>
                                        <span class="text-secondary small">Clique em <strong>"Verificar no SEI"</strong> acima para iniciar a varredura automática dos processos pendentes.</span>
                                    </td>
                                </tr>
                                <tr v-for="r in paginatedResults" :key="r.sei">
                                    <td class="text-nowrap-sei">
                                        <i class="bi bi-file-earmark-text-fill me-1 text-primary opacity-75"></i>
                                        @{{ r.sei }}
                                    </td>
                                    <td>
                                        <span class="badge bg-light text-dark border px-2 py-1 fw-bold" style="font-size: 0.78rem;">
                                            @{{ r.boe || '-' }}
                                        </span>
                                    </td>
                                    <td class="text-identificador">
                                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-1">
                                            @{{ r.identificador || '-' }}
                                        </span>
                                    </td>
                                    <td class="text-pessoa">
                                        <span class="text-dark fw-semibold">@{{ r.pessoa || '-' }}</span>
                                    </td>
                                    <td class="text-center">
                                        <div v-if="r.status === 'nao_encontrado'" class="badge-premium bg-status-muted">
                                            <i class="bi bi-dash-circle"></i> Não achou
                                        </div>
                                        <div v-else-if="r.status === 'pericia_encontrada'" class="badge-premium bg-status-success">
                                            <i class="bi bi-check-circle-fill"></i> Perícia OK
                                        </div>
                                        <div v-else-if="r.status === 'sem_pericia'" class="badge-premium bg-status-warning">
                                            <i class="bi bi-exclamation-triangle-fill"></i> Sem Perícia
                                        </div>
                                        <div v-else-if="r.status && r.status.startsWith('erro')" class="badge-premium bg-status-danger">
                                            <i class="bi bi-x-circle-fill"></i> Erro
                                        </div>
                                        <div v-else class="badge-premium bg-status-muted">
                                            @{{ r.status || '-' }}
                                        </div>
                                    </td>
                                    <td class="text-end">
                                        <div class="d-flex align-items-center justify-content-end gap-1">
                                            <button v-if="r.pericia && !r.atualizado_periciado" 
                                                    type="button" 
                                                    class="btn btn-outline-success btn-xs fw-bold shadow-sm" 
                                                    @click="atualizarStatusIndividual(r.sei)" 
                                                    :disabled="r.atualizando" 
                                                    title="Mudar status deste veículo no cadastro para PERICIADO">
                                                <span v-if="r.atualizando" class="spinner-border spinner-border-sm"></span>
                                                <span v-else><i class="bi bi-check2-circle me-1"></i>Periciado</span>
                                            </button>
                                            <span v-else-if="r.atualizado_periciado" class="badge bg-success-subtle text-success border border-success-subtle px-1 py-1" style="font-size: 0.7rem;">
                                                <i class="bi bi-check-all"></i> Periciado
                                            </span>
                                            <a v-if="r.url" :href="r.url" target="_blank" class="btn btn-outline-primary btn-xs fw-bold shadow-sm" title="Abrir no SEI">
                                                <i class="bi bi-box-arrow-up-right"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <!-- Paginação -->
                    <div v-if="results.length > pageSize" class="p-3 border-top bg-light d-flex justify-content-between align-items-center">
                        <div class="small text-muted">
                            Exibindo página <strong>@{{ currentPage }}</strong> de <strong>@{{ totalPages }}</strong> (@{{ results.length }} registros)
                        </div>
                        <div class="pagination-clean m-0">
                            <div class="page-link-clean" :class="{ disabled: currentPage === 1 }" @click="prevPage">
                                <i class="bi bi-chevron-left me-1"></i> Anterior
                            </div>
                            <div v-for="p in totalPages" :key="p" class="page-link-clean" 
                                 :class="{ active: currentPage === p }" @click="currentPage = p">
                                @{{ p }}
                            </div>
                            <div class="page-link-clean" :class="{ disabled: currentPage === totalPages }" @click="nextPage">
                                Próxima <i class="bi bi-chevron-right ms-1"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- Toast de Notificação -->
    <div class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index: 1060">
        <div id="toastStatus" class="toast align-items-center bg-white border shadow-lg rounded-3" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="d-flex p-2">
                <div class="toast-body d-flex align-items-center gap-2">
                    <i :class="['bi', toastIcon, toastColor]" style="font-size: 1.25rem"></i>
                    <span class="fw-semibold text-dark">@{{ toastMessage }}</span>
                </div>
                <button type="button" class="btn-close me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
        </div>
    </div>

    <!-- Modal de Resumo -->
    <div class="modal fade" id="modalResumoSei" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-scrollable">
            <div class="modal-content border-0 shadow-lg rounded-3">
                <div class="modal-header bg-light border-bottom py-3">
                    <h5 class="modal-title fw-bold text-dark fs-6">
                        <i class="bi bi-clipboard-data-fill text-primary me-2"></i>Resumo da Verificação SEI
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="row g-2 mb-4">
                        <div class="col-md-4">
                            <div class="p-3 rounded border text-center bg-light">
                                <div class="text-secondary small fw-bold text-uppercase">Total Verificado</div>
                                <div class="fs-4 fw-bold text-dark mt-1">@{{ summary.total ?? results.length }}</div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="p-3 rounded border text-center" style="background: #f0fdf4; border-color: #bbf7d0 !important;">
                                <div class="text-success small fw-bold text-uppercase">Encontrados</div>
                                <div class="fs-4 fw-bold text-success mt-1">@{{ summary.encontrados ?? resultsFound }}</div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="p-3 rounded border text-center" style="background: #fefce8; border-color: #fde68a !important;">
                                <div class="text-warning small fw-bold text-uppercase text-dark">Com Laudo/Perícia</div>
                                <div class="fs-4 fw-bold text-dark mt-1">@{{ summary.com_laudo ?? resultsPericia }}</div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="p-3 rounded border text-center" style="background: #eff6ff; border-color: #bfdbfe !important;">
                                <div class="text-primary small fw-bold text-uppercase">Sem Laudo</div>
                                <div class="fs-4 fw-bold text-primary mt-1">@{{ summary.sem_laudo ?? 0 }}</div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="p-3 rounded border text-center bg-light">
                                <div class="text-muted small fw-bold text-uppercase">Não Encontrados</div>
                                <div class="fs-4 fw-bold text-secondary mt-1">@{{ summary.nao_encontrados ?? 0 }}</div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="p-3 rounded border text-center" style="background: #fef2f2; border-color: #fecaca !important;">
                                <div class="text-danger small fw-bold text-uppercase">Erros</div>
                                <div class="fs-4 fw-bold text-danger mt-1">@{{ summary.erros ?? 0 }}</div>
                            </div>
                        </div>
                    </div>

                    <div class="mb-2 d-flex justify-content-between align-items-center">
                        <span class="fw-bold text-dark small text-uppercase">
                            <i class="bi bi-file-earmark-check-fill text-success me-1"></i>Processos SEI com Laudo/Perícia:
                        </span>
                        <span class="badge bg-success-subtle text-success border px-2 py-1">
                            @{{ laudoSeis.length }} laudo(s) detectado(s)
                        </span>
                    </div>

                    <textarea class="form-control font-monospace bg-light border p-3" 
                              rows="6" 
                              readonly 
                              placeholder="Nenhum laudo encontrado até o momento."
                              style="font-size: 0.9rem; line-height: 1.4;">@{{ laudoSeis.join('\n') }}</textarea>

                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-3">
                        <button type="button" 
                                class="btn btn-action btn-success py-1 px-3" 
                                @click="atualizarStatusLote" 
                                :disabled="isUpdatingStatus || laudoSeis.length === 0">
                            <span v-if="isUpdatingStatus" class="spinner-border spinner-border-sm me-1"></span>
                            <i v-else class="bi bi-check2-all me-1"></i>
                            Atualizar (@{{ laudoSeis.length }}) para PERICIADO no Banco
                        </button>
                        <button type="button" class="btn btn-action btn-connect py-1 px-3" @click="copyLaudos" :disabled="laudoSeis.length === 0">
                            <i class="bi bi-clipboard-check me-1"></i>Copiar Lista de SEIs
                        </button>
                    </div>
                </div>
                <div class="modal-footer bg-light border-top py-2">
                    <button type="button" class="btn btn-secondary btn-sm px-3" data-bs-dismiss="modal">Fechar</button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/vue@3/dist/vue.global.js"></script>
<script>
    const { createApp, ref, computed, watch } = Vue;

    createApp({
        setup() {
            const jobId = ref(localStorage.getItem('seiJobId') || ('sess_' + Math.random().toString(16).slice(2)));
            localStorage.setItem('seiJobId', jobId.value);

            const userId = '{{ auth()->id() ?? "guest" }}';
            const authKey = 'seiAuth_' + userId;

            // Carrega credenciais salvas (exceto senha por segurança)
            const savedRaw = localStorage.getItem(authKey);
            const savedAuth = savedRaw ? JSON.parse(savedRaw) : null;
            if (savedAuth) {
                savedAuth.senha = ''; 
            }
            const auth = ref(savedAuth || {
                base_url: '',
                usuario: '',
                senha: '',
                orgao: 'PCPE'
            });

            const keywords = ref('PERÍCIA, PERICIA, LAUDO');
            const mostrarSenha = ref(false);

            const isConnected = ref(false);
            const isConnecting = ref(false);
            const isChecking = ref(false);
            const isLoadingSeis = ref(false);
            const isUpdatingStatus = ref(false);

            const seisText = ref('');
            const statusText = ref('');
            const progress = ref({ current: 0, total: 0 });
            const lastLoginScreenshotUrl = ref('');

            // Notificações Toast
            const toastMessage = ref('');
            const toastIcon = ref('bi-info-circle');
            const toastColor = ref('text-info');

            const showToast = (msg, icon = 'bi-info-circle', color = 'text-info') => {
                toastMessage.value = msg;
                toastIcon.value = icon;
                toastColor.value = color;
                const toastEl = document.getElementById('toastStatus');
                if (toastEl) {
                    const toast = new bootstrap.Toast(toastEl, { delay: 3000 });
                    toast.show();
                }
            };

            const params = new URLSearchParams(window.location.search);
            const tipo = ref(params.get('tipo') || 'veiculo');
            const appTitle = computed(() => tipo.value === 'celular' ? 'Verificação SEI (Celulares)' : 'Verificação SEI (Veículos)');
            const appSubtitle = computed(() => tipo.value === 'celular' ? 'celulares' : 'veículos');
            const tipoLabel = computed(() => tipo.value === 'celular' ? 'Celulares' : 'Veículos');
            const colIdentificador = computed(() => tipo.value === 'celular' ? 'Pessoa/Dono' : 'Placa');

            const seiParam = (params.get('sei') || '').trim();
            const baseUrlParam = (params.get('base_url') || '').trim();
            if (seiParam) {
                seisText.value = seiParam;
            }
            if (baseUrlParam) {
                auth.value.base_url = baseUrlParam;
            } else {
                auth.value.base_url = auth.value.base_url || 'https://sei.pe.gov.br/sip/login.php?sigla_orgao_sistema=GOVPE&sigla_sistema=SEI';
            }

            const results = ref([]);
            const resultsBySei = ref({});
            const dataMap = ref({});
            const summary = ref({});

            // Paginação
            const currentPage = ref(1);
            const pageSize = ref(8);
            const totalPages = computed(() => Math.ceil(results.value.length / pageSize.value) || 1);
            const paginatedResults = computed(() => {
                const start = (currentPage.value - 1) * pageSize.value;
                return results.value.slice(start, start + pageSize.value);
            });

            const prevPage = () => { if (currentPage.value > 1) currentPage.value--; };
            const nextPage = () => { if (currentPage.value < totalPages.value) currentPage.value++; };

            const seisList = computed(() => {
                const lines = (seisText.value || '')
                    .split(/\r?\n/)
                    .map(s => s.trim())
                    .filter(Boolean);
                const unique = [];
                const seen = new Set();
                for (const l of lines) {
                    if (seen.has(l)) continue;
                    seen.add(l);
                    unique.push(l);
                }
                return unique;
            });

            const resultsFound = computed(() => results.value.filter(r => r.encontrado === true).length);
            const resultsPericia = computed(() => results.value.filter(r => r.pericia === true).length);
            const laudoSeis = computed(() => results.value.filter(r => r.pericia === true).map(r => r.sei));

            const canCheck = computed(() => !isChecking.value && !!auth.value.base_url && !!auth.value.usuario && !!auth.value.senha && seisList.value.length > 0);

            const upsertResult = (item) => {
                if (!item || !item.sei) return;
                const prev = resultsBySei.value[item.sei] || {};
                
                const cadData = dataMap.value[item.sei] || {};
                const merged = { ...prev, ...cadData, ...item };
                
                const isNew = !resultsBySei.value[item.sei];
                
                resultsBySei.value[item.sei] = merged;
                results.value = Object.values(resultsBySei.value);

                if (isNew && isChecking.value) {
                    const newTotal = results.value.length;
                    const calculatedPage = Math.ceil(newTotal / pageSize.value);
                    if (calculatedPage > currentPage.value) {
                        currentPage.value = calculatedPage;
                    }
                }
            };

            let abortController = null;

            const processStream = async (response, onData) => {
                if (!response.ok) {
                    let body = '';
                    try { body = await response.text(); } catch (e) { }
                    throw new Error(`HTTP ${response.status} ${response.statusText}${body ? ' - ' + body.slice(0, 180) : ''}`);
                }
                const reader = response.body.getReader();
                const decoder = new TextDecoder();
                let buffer = '';

                while (true) {
                    const { done, value } = await reader.read();
                    if (done) break;

                    buffer += decoder.decode(value, { stream: true });
                    const lines = buffer.split('\n');
                    buffer = lines.pop();

                    for (const line of lines) {
                        if (!line.trim()) continue;
                        try {
                            const data = JSON.parse(line);
                            onData(data);
                        } catch (e) { }
                    }
                }
            };

            const handleConnect = async () => {
                if (!auth.value.base_url || !auth.value.usuario || !auth.value.senha) {
                    alert('Preencha URL, usuário e senha.');
                    return;
                }
                isConnecting.value = true;
                isConnected.value = false;
                statusText.value = 'Iniciando login no SEI...';
                lastLoginScreenshotUrl.value = '';

                try {
                    const response = await fetch("{{ route('sei.conectar') }}", {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                        body: JSON.stringify({ ...auth.value, jobId: jobId.value })
                    });

                    await processStream(response, (data) => {
                        if (data.message) statusText.value = data.message;
                        if (data.status === 'connected') {
                            isConnected.value = true;
                            showToast('Conectado ao SEI com sucesso!', 'bi-check-circle-fill', 'text-success');
                        }
                        if (data.status === 'error') {
                            showToast(data.message || 'Falha ao conectar.', 'bi-exclamation-octagon-fill', 'text-danger');
                        }
                        if (data.status === 'screenshot' && data.data && data.data.url) {
                            lastLoginScreenshotUrl.value = data.data.url;
                        }
                    });
                } catch (e) {
                    showToast(`Falha ao conectar: ${e.message || e}`, 'bi-x-circle-fill', 'text-danger');
                } finally {
                    isConnecting.value = false;
                }
            };

            const loadFromCadastro = async (apenasPendentes = true) => {
                isLoadingSeis.value = true;
                
                try {
                    const url = new URL("{{ route('sei.listarSeis') }}", window.location.origin);
                    url.searchParams.set('limit', '400');
                    url.searchParams.set('tipo', tipo.value);
                    url.searchParams.set('apenas_pendentes', apenasPendentes ? '1' : '0');
                    
                    const response = await fetch(url.toString(), {
                        headers: { 'Accept': 'application/json' }
                    });
                    const data = await response.json();
                    if (!data.success) {
                        showToast('Falha ao carregar lista de processos.', 'bi-exclamation-triangle-fill', 'text-danger');
                        return;
                    }
                    
                    const lines = (data.data || [])
                        .map(i => {
                            if (i.sei) {
                                dataMap.value[i.sei.trim()] = {
                                    identificador: i.identificador,
                                    boe: i.boe,
                                    pessoa: i.pessoa
                                };
                            }
                            return (i.sei || '').trim();
                        })
                        .filter(Boolean);
                        
                    seisText.value = lines.join('\n');
                    if (apenasPendentes) {
                        showToast(`${lines.length} processo(s) pendente(s) de perícia carregados.`, 'bi-filter-circle-fill', 'text-primary');
                    } else {
                        showToast(`Todos os ${lines.length} processo(s) com SEI carregados.`, 'bi-database-check', 'text-secondary');
                    }
                } catch (e) {
                    showToast('Erro ao carregar dados do cadastro.', 'bi-x-circle-fill', 'text-danger');
                } finally {
                    isLoadingSeis.value = false;
                }
            };

            const atualizarStatusIndividual = async (sei) => {
                if (!sei) return;
                const item = resultsBySei.value[sei];
                if (item) item.atualizando = true;

                try {
                    const response = await fetch("{{ route('sei.atualizarStatus') }}", {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                        body: JSON.stringify({
                            seis: [sei],
                            tipo: tipo.value,
                            status: 'PERICIADO'
                        })
                    });
                    const res = await response.json();
                    if (res.success) {
                        if (item) {
                            item.atualizado_periciado = true;
                        }
                        results.value = Object.values(resultsBySei.value);
                        showToast('Veículo atualizado para PERICIADO com sucesso!', 'bi-check-circle-fill', 'text-success');
                    } else {
                        showToast(res.message || 'Erro ao atualizar status.', 'bi-x-circle', 'text-danger');
                    }
                } catch (e) {
                    showToast('Erro na requisição ao servidor.', 'bi-x-circle', 'text-danger');
                } finally {
                    if (item) item.atualizando = false;
                }
            };

            const atualizarStatusLote = async () => {
                if (laudoSeis.value.length === 0) return;
                isUpdatingStatus.value = true;

                try {
                    const response = await fetch("{{ route('sei.atualizarStatus') }}", {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                        body: JSON.stringify({
                            seis: laudoSeis.value,
                            tipo: tipo.value,
                            status: 'PERICIADO'
                        })
                    });
                    const res = await response.json();
                    if (res.success) {
                        for (const s of laudoSeis.value) {
                            if (resultsBySei.value[s]) {
                                resultsBySei.value[s].atualizado_periciado = true;
                            }
                        }
                        results.value = Object.values(resultsBySei.value);
                        showToast(res.message || 'Status atualizados com sucesso!', 'bi-check2-all', 'text-success');
                    } else {
                        showToast(res.message || 'Erro ao atualizar laudos.', 'bi-x-circle', 'text-danger');
                    }
                } catch (e) {
                    showToast('Erro na requisição ao servidor.', 'bi-x-circle', 'text-danger');
                } finally {
                    isUpdatingStatus.value = false;
                }
            };

            const clearAll = () => {
                seisText.value = '';
                statusText.value = '';
                progress.value = { current: 0, total: 0 };
                results.value = [];
                resultsBySei.value = {};
                summary.value = {};
                lastLoginScreenshotUrl.value = '';
                currentPage.value = 1;
                showToast('Campos e resultados limpos.', 'bi-eraser', 'text-secondary');
            };

            const handleStop = async () => {
                if (abortController) {
                    abortController.abort();
                }
                isChecking.value = false;
                statusText.value = 'Interrompido pelo usuário.';
                
                try {
                    await fetch("{{ route('sei.parar') }}", {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                        body: JSON.stringify({ jobId: jobId.value })
                    });
                } catch (e) {}
            };

            const handleCheck = async () => {
                isChecking.value = true;
                statusText.value = 'Iniciando verificação de processos...';
                progress.value = { current: 0, total: seisList.value.length };
                results.value = [];
                resultsBySei.value = {};
                summary.value = {};
                currentPage.value = 1;
                abortController = new AbortController();

                try {
                    const response = await fetch("{{ route('sei.verificar') }}", {
                        method: 'POST',
                        signal: abortController.signal,
                        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                        body: JSON.stringify({
                            base_url: auth.value.base_url,
                            jobId: jobId.value,
                            seis: seisList.value,
                            keywords: keywords.value,
                            usuario: auth.value.usuario,
                            senha: auth.value.senha,
                            orgao: auth.value.orgao
                        })
                    });

                    if (response.status === 401) {
                        isConnected.value = false;
                        showToast('Sessão expirada. Conecte-se novamente.', 'bi-lock-fill', 'text-danger');
                        return;
                    }

                    await processStream(response, (data) => {
                        if (data.message) statusText.value = data.message;
                        if (data.status === 'progress' && data.data) {
                            progress.value = { current: data.data.current || 0, total: data.data.total || progress.value.total };
                        }
                        if (data.status === 'partial_result' && data.data && data.data.item) {
                            upsertResult({
                                ...data.data.item,
                                screenshot_url: data.data.item.screenshot_url
                            });
                        }
                        if (data.status === 'screenshot' && data.data && data.data.url && data.data.sei) {
                            upsertResult({ sei: data.data.sei, screenshot_url: data.data.url });
                        }
                        if (data.status === 'connected') {
                            isConnected.value = true;
                        }
                        if (data.status === 'finished') {
                            isConnected.value = true;
                            summary.value = data.data || {};
                            showSummary();
                        }
                        if (data.status === 'expired') {
                            isConnected.value = false;
                        }
                    });
                } catch (e) {
                    if (e.name === 'AbortError') {
                        showToast('Operação interrompida pelo usuário.', 'bi-stop-circle', 'text-warning');
                    } else {
                        showToast(`Falha ao verificar: ${e.message || e}`, 'bi-x-circle-fill', 'text-danger');
                    }
                } finally {
                    isChecking.value = false;
                }
            };

            const openSei = () => {
                if (!auth.value.base_url) return;
                window.open(auth.value.base_url, '_blank');
            };

            const showSummary = () => {
                const el = document.getElementById('modalResumoSei');
                if (!el) return;
                const modal = new bootstrap.Modal(el);
                modal.show();
            };

            const copyLaudos = async () => {
                try {
                    await navigator.clipboard.writeText(laudoSeis.value.join('\n'));
                    showToast('Lista de SEIs com laudo copiada com sucesso!', 'bi-clipboard-check-fill', 'text-success');
                } catch (e) {
                    showToast('Não foi possível copiar automaticamente.', 'bi-x-circle', 'text-danger');
                }
            };

            // Salva credenciais no navegador sempre que mudar (filtrando senha)
            watch(auth, (val) => {
                const toSave = { ...val };
                delete toSave.senha;
                localStorage.setItem(authKey, JSON.stringify(toSave));
                if (!val.base_url) isConnected.value = false;
            }, { deep: true });

            return {
                jobId,
                auth,
                keywords,
                mostrarSenha,
                isConnected,
                isConnecting,
                isChecking,
                isLoadingSeis,
                isUpdatingStatus,
                seisText,
                seisList,
                statusText,
                progress,
                results,
                summary,
                lastLoginScreenshotUrl,
                resultsFound,
                resultsPericia,
                laudoSeis,
                canCheck,
                handleConnect,
                loadFromCadastro,
                atualizarStatusIndividual,
                atualizarStatusLote,
                clearAll,
                handleCheck,
                openSei,
                showSummary,
                copyLaudos,
                tipo,
                appTitle,
                appSubtitle,
                tipoLabel,
                colIdentificador,
                currentPage,
                pageSize,
                totalPages,
                paginatedResults,
                prevPage,
                nextPage,
                handleStop,
                toastMessage,
                toastIcon,
                toastColor
            };
        }
    }).mount('#app');
</script>
@endpush
