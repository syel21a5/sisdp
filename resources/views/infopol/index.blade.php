@extends('layouts.app')

@php
    $title = "Sincronização SDS (INFOPOL)";
@endphp

@push('styles')
<!-- SweetAlert2 -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

<style>
    [v-cloak] {
        display: none !important;
    }

    /* ========== Fundo Geral e Container no Padrão SisDP (ip-apfd) ========== */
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
        max-width: 1460px !important;
        width: 96% !important;
        border: none !important;
        height: auto !important;
    }

    .container-sinc {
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
        width: 44px;
        height: 44px;
        border-radius: 10px;
        background: rgba(255, 255, 255, 0.2) !important;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #ffffff !important;
        font-size: 1.4rem;
        box-shadow: inset 0 1px 1px rgba(255, 255, 255, 0.3);
    }

    .sync-title {
        color: #ffffff !important;
        font-size: 1.4rem;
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

    /* Cards Mesclados: Branco com Cabeçalho e Moldura Cinza Suave (Padrão ip-apfd) */
    .sync-card {
        background: #ffffff !important;
        border: 1px solid #ced4da !important;
        border-radius: 8px !important;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.06) !important;
        margin-bottom: 1.25rem;
        overflow: hidden;
        transition: all 0.2s;
    }

    .sync-card-header {
        background: #f8f9fa !important;
        padding: 0.75rem 1.25rem !important;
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
        letter-spacing: 0.6px;
        margin-bottom: 6px;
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
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 0.72rem;
        font-weight: 700;
        text-transform: uppercase;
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
        padding: 0.55rem 1.1rem;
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
    }

    .btn-connect.connected {
        background: #10b981;
        color: #ffffff;
    }

    .btn-connect.connected:hover:not(:disabled) {
        background: #059669;
    }

    .btn-search {
        background: #2563eb;
        color: #ffffff;
        font-weight: 700;
    }

    .btn-search:hover:not(:disabled) {
        background: #1d4ed8;
    }

    .btn-download {
        background: #10b981;
        color: #ffffff;
        border: 1px solid #059669;
        font-weight: 700;
    }

    .btn-download:hover:not(:disabled) {
        background: #059669;
    }

    .btn-download:disabled {
        background: #e2e8f0;
        color: #94a3b8;
        border-color: #cbd5e1;
        cursor: not-allowed;
    }

    .btn-clear {
        background: #f8fafc;
        color: #475569;
        border: 1px solid #cbd5e1;
        font-weight: 600;
        font-size: 0.85rem;
    }

    .btn-clear:hover:not(:disabled) {
        background: #f1f5f9;
        color: #0f172a;
        border-color: #94a3b8;
    }

    .btn-clear:disabled {
        opacity: 0.55;
        cursor: not-allowed;
        background: #f8fafc;
        color: #94a3b8;
        border-color: #e2e8f0;
    }

    /* Abas de Busca */
    .nav-tabs-clean {
        border-bottom: 1.5px solid #e2e8f0;
        margin-bottom: 1rem;
    }

    .nav-tabs-clean .nav-link {
        color: #64748b;
        font-weight: 600;
        font-size: 0.85rem;
        border: none;
        border-bottom: 2.5px solid transparent;
        padding: 0.5rem 1rem;
        transition: all 0.2s;
        background: transparent;
    }

    .nav-tabs-clean .nav-link:hover {
        color: #2563eb;
    }

    .nav-tabs-clean .nav-link.active {
        color: #2563eb;
        border-bottom-color: #2563eb;
        background: transparent;
    }

    /* Cards de BOE */
    .boe-card {
        background: #ffffff;
        border: 1.5px solid #e2e8f0;
        border-radius: 10px;
        padding: 0.85rem 1rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        transition: all 0.15s ease-in-out;
        cursor: pointer;
        box-shadow: 0 1px 3px rgba(0,0,0,0.02);
    }

    .boe-card:hover {
        background: #f8fafc;
        border-color: #93c5fd;
        transform: translateY(-1px);
        box-shadow: 0 4px 10px rgba(0,0,0,0.05);
    }

    .boe-card.selected {
        background: #eff6ff;
        border-color: #2563eb;
        box-shadow: 0 2px 8px rgba(37, 99, 235, 0.12);
    }

    .boe-info-left {
        display: flex;
        align-items: center;
        gap: 10px;
        min-width: 0;
    }

    .boe-number {
        font-family: 'SFMono-Regular', Menlo, Monaco, Consolas, monospace;
        font-weight: 700;
        font-size: 0.95rem;
        color: #0f172a;
        margin: 0;
        letter-spacing: -0.2px;
    }

    .btn-copy-boe {
        background: transparent;
        border: none;
        color: #94a3b8;
        padding: 4px;
        border-radius: 4px;
        transition: color 0.15s;
        cursor: pointer;
    }

    .btn-copy-boe:hover {
        color: #2563eb;
        background: #f1f5f9;
    }

    /* Barra de Progresso */
    .progress-custom {
        height: 7px;
        background: #e2e8f0;
        border-radius: 10px;
        overflow: hidden;
    }

    .progress-bar-custom {
        height: 100%;
        background: linear-gradient(90deg, #2563eb, #10b981);
        transition: width 0.3s ease;
    }

    /* Paginação Limpa */
    .pagination-clean .page-link {
        background-color: #ffffff;
        border: 1px solid #cbd5e1;
        color: #334155;
        border-radius: 6px;
        margin: 0 2px;
        font-weight: 500;
        font-size: 0.85rem;
        padding: 0.35rem 0.75rem;
    }

    .pagination-clean .page-item.active .page-link {
        background-color: #2563eb;
        border-color: #2563eb;
        color: #ffffff;
    }

    .pagination-clean .page-link:hover:not(.active) {
        background-color: #f8fafc;
        border-color: #94a3b8;
        color: #0f172a;
    }

    /* Dropdown Autocomplete de Delegacias - Retângulo Comprido */
    .delegacia-dropdown {
        position: absolute;
        top: calc(100% + 4px);
        left: 0;
        min-width: 440px; /* Largura estendida para caber o nome completo em linha reta */
        max-width: 90vw;
        z-index: 1050;
        background: #ffffff;
        border: 1.5px solid #cbd5e1;
        border-radius: 10px;
        max-height: 320px;
        overflow-y: auto;
        box-shadow: 0 12px 30px rgba(0, 0, 0, 0.15);
    }

    .delegacia-dropdown-item {
        padding: 9px 14px;
        border-bottom: 1px solid #f1f5f9;
        cursor: pointer;
        transition: background 0.15s;
    }

    .delegacia-dropdown-item:hover {
        background-color: #eff6ff;
    }

    .delegacia-dropdown-item:last-child {
        border-bottom: none;
    }
</style>
@endpush

@section('content')
<div class="container-sinc" id="app" v-cloak>
    
    <!-- Cabeçalho Principal -->
    <div class="sync-hero">
        <div class="sync-hero-left">
            <div class="sync-icon-box">
                <i class="bi bi-cloud-arrow-down-fill"></i>
            </div>
            <div>
                <h1 class="sync-title">Sincronizador INFOPOL</h1>
                <span class="sync-subtitle">Extração seletiva de Boletins de Ocorrência da SDS-PE</span>
            </div>
        </div>

        <div class="d-flex align-items-center gap-2">
            <span class="badge bg-white text-primary shadow-sm px-3 py-2 fw-bold" style="font-size: 0.8rem; border-radius: 20px;">
                <i class="bi bi-shield-fill-check me-1 text-primary"></i> 167ª Circunscrição
            </span>
        </div>
    </div>

    <div class="row g-3">
        
        <!-- ==========================================
             COLUNA LATERAL: CONEXÃO COM A SDS
             ========================================== -->
        <div class="col-lg-3">
            <div class="sync-card">
                <div class="sync-card-header">
                    <span class="sync-card-header-title">
                        <i class="bi bi-shield-lock text-primary"></i> Conexão SDS
                    </span>
                    <div :class="['status-badge', isConnected ? 'status-online' : 'status-offline']">
                        <i :class="['bi', isConnected ? 'bi-check-circle-fill' : 'bi-x-circle-fill']"></i>
                        @{{ isConnected ? 'Conectado' : 'Offline' }}
                    </div>
                </div>

                <div class="sync-card-body">
                    <!-- PAINEL QUANDO CONECTADO (SESSÃO ATIVA) -->
                    <div v-if="isConnected">
                        <div class="p-3 rounded mb-3" style="background-color: #f0fdf4; border: 1px solid #bbf7d0;">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <span class="badge bg-success px-2 py-1">
                                    <i class="bi bi-shield-check me-1"></i>SESSÃO ATIVA
                                </span>
                                <span class="text-success small fw-semibold" style="font-size: 0.75rem;">
                                    <i class="bi bi-broadcast me-1"></i>Túnel OK
                                </span>
                            </div>
                            <div class="small text-dark mb-1">
                                <strong>Operador:</strong> @{{ auth.usuario || '042.707.964-05' }}
                            </div>
                            <div class="text-muted" style="font-size: 0.74rem; line-height: 1.35;">
                                Sessão autenticada e pronta para buscas. Não precisa redigitar a senha a cada atualização.
                            </div>
                        </div>

                        <div class="d-flex flex-column gap-2 mb-2">
                            <button type="button" 
                                    @click="abrirTrocaSenha = !abrirTrocaSenha" 
                                    class="btn btn-sm btn-outline-secondary w-100 py-1"
                                    style="font-size: 0.78rem;">
                                <i class="bi bi-key me-1"></i>
                                @{{ abrirTrocaSenha ? 'Ocultar Campo de Senha' : 'Trocar Senha / Reconectar' }}
                            </button>
                            <button type="button" 
                                    @click="handleDisconnect" 
                                    class="btn btn-sm btn-outline-danger w-100 py-1"
                                    style="font-size: 0.78rem;">
                                <i class="bi bi-box-arrow-right me-1"></i> Desconectar da SDS
                            </button>
                        </div>

                        <!-- Dropdown Opcional para Trocar Senha ou Forçar Nova Autenticação -->
                        <div v-if="abrirTrocaSenha" class="mt-3 pt-3 border-top">
                            <div class="mb-2">
                                <label class="form-label small fw-semibold text-secondary mb-1">Atualizar Senha SDS</label>
                                <input :type="mostrarSenha ? 'text' : 'password'" 
                                       v-model="auth.senha" 
                                       @keyup.enter="handleConnect"
                                       class="form-control form-control-sm" 
                                       placeholder="Digite a nova senha">
                            </div>
                            <button type="button" 
                                    @click="handleConnect" 
                                    :disabled="isConnecting" 
                                    class="btn btn-sm btn-primary w-100 py-1"
                                    style="font-size: 0.78rem;">
                                <i v-if="isConnecting" class="spinner-border spinner-border-sm me-1"></i>
                                Salvar e Reconectar
                            </button>
                        </div>
                    </div>

                    <!-- PAINEL QUANDO OFFLINE (SOLICITA LOGIN) -->
                    <div v-else>
                        <div class="mb-3">
                            <label class="form-label">Usuário SDS (CPF)</label>
                            <input type="text" 
                                   v-model="auth.usuario" 
                                   @input="mascararCpf" 
                                   @keyup.enter="handleConnect"
                                   maxlength="14" 
                                   class="form-control" 
                                   placeholder="000.000.000-00">
                        </div>

                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <label class="form-label mb-0">Senha INFOPOL</label>
                                <a href="javascript:void(0)" @click="mostrarSenha = !mostrarSenha" class="text-decoration-none small text-muted" style="font-size: 0.72rem;">
                                    <i :class="['bi', mostrarSenha ? 'bi-eye-slash' : 'bi-eye']"></i> @{{ mostrarSenha ? 'Ocultar' : 'Mostrar' }}
                                </a>
                            </div>
                            <input :type="mostrarSenha ? 'text' : 'password'" 
                                   v-model="auth.senha" 
                                   @keyup.enter="handleConnect"
                                   autocomplete="new-password"
                                   class="form-control mt-1" 
                                   placeholder="Digite sua senha">
                        </div>

                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" id="lembrarUsuario" v-model="lembrarUsuario">
                            <label class="form-check-label small text-muted" for="lembrarUsuario" style="font-size: 0.8rem;">
                                Lembrar meu usuário neste navegador
                            </label>
                        </div>

                        <button type="button" 
                                @click="handleConnect" 
                                :disabled="isConnecting" 
                                class="btn-action btn-connect w-100 justify-content-center">
                            <i v-if="isConnecting" class="spinner-border spinner-border-sm me-1"></i>
                            <i v-else class="bi bi-lightning-charge-fill"></i>
                            @{{ isConnecting ? 'Conectando...' : 'Conectar ao INFOPOL' }}
                        </button>
                    </div>

                    <div class="mt-3 p-2 rounded bg-light border text-muted" style="font-size: 0.72rem; line-height: 1.35;">
                        <i class="bi bi-info-circle text-primary me-1"></i>
                        Requer o túnel SSH local ativo (<code>Ligar.bat</code>) para acesso à rede restrita SDS-PE.
                    </div>
                </div>
            </div>
        </div>

        <!-- ==========================================
             COLUNA PRINCIPAL: BUSCA E RESULTADOS
             ========================================== -->
        <div class="col-lg-9 d-flex flex-column gap-3">
            
            <!-- Box de Busca com Abas -->
            <div class="sync-card mb-0">
                <div class="sync-card-header pb-0 border-0 d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <ul class="nav nav-tabs-clean mb-0 flex-grow-1" role="tablist">
                        <li class="nav-item">
                            <button :class="['nav-link', modoBusca === 'nome' ? 'active' : '']" @click="modoBusca = 'nome'">
                                <i class="bi bi-person-search me-1"></i> Busca por Envolvido & Período
                            </button>
                        </li>
                        <li class="nav-item">
                            <button :class="['nav-link', modoBusca === 'numero' ? 'active' : '']" @click="modoBusca = 'numero'">
                                <i class="bi bi-hash me-1"></i> Busca Direta por Nº do BOE
                            </button>
                        </li>
                    </ul>

                    <button v-if="temCamposPreenchidos" 
                            type="button" 
                            @click="limparFormulario" 
                            :disabled="isSearching || isDownloading"
                            class="btn btn-sm btn-link text-secondary text-decoration-none py-1 px-2 d-flex align-items-center gap-1 mb-2" 
                            style="font-size: 0.78rem; font-weight: 600;" 
                            title="Limpar todos os campos, filtros e resultados">
                        <i class="bi bi-eraser-fill text-muted"></i> Limpar Tudo
                    </button>
                </div>

                <div class="sync-card-body pt-1 pb-3">
                    <!-- MODO 1: Busca por Envolvido / Período -->
                    <div v-if="modoBusca === 'nome'">
                        <!-- Linha 1: Nome do Envolvido e Unidade Policial -->
                        <div class="row g-2 align-items-end mb-2">
                            <div class="col-xl-6 col-lg-6">
                                <label class="form-label">Nome do Envolvido (mín. 5 letras)</label>
                                <input type="text" 
                                       v-model="filters.nome" 
                                       @keyup.enter="handleSearch"
                                       class="form-control text-uppercase" 
                                       placeholder="DIGITE O NOME COMPLETO OU PARCIAL">
                            </div>
                            <div class="col-xl-6 col-lg-6 position-relative" id="boxDelegacia">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <label class="form-label mb-0">Unidade Policial (Opcional)</label>
                                    <span v-if="delegaciaSelecionadaObj" class="badge" :class="delegaciaSelecionadaObj.tipo === 'desec' ? 'bg-dark text-warning border border-warning' : 'bg-primary text-white'" style="font-size: 0.65rem;">
                                        <i v-if="delegaciaSelecionadaObj.tipo === 'desec'" class="bi bi-buildings-fill me-1"></i>
                                        @{{ delegaciaSelecionadaObj.tipo === 'desec' ? 'Regional (' + delegaciaSelecionadaObj.total_dps + ' Delegacias)' : delegaciaSelecionadaObj.seccional }}
                                    </span>
                                </div>
                                <div class="input-group">
                                    <span v-if="delegaciaSelecionadaObj" class="input-group-text px-2" :class="delegaciaSelecionadaObj.tipo === 'desec' ? 'bg-dark text-warning border-warning' : 'bg-primary-subtle border-primary-subtle text-primary'">
                                        <i :class="delegaciaSelecionadaObj.tipo === 'desec' ? 'bi bi-buildings-fill' : 'bi bi-shield-fill-check'"></i>
                                    </span>
                                    <input type="text" 
                                           v-model="buscaDelegaciaTexto" 
                                           @focus="dropdownDelegaciaAberto = true"
                                           @input="onInputDelegacia"
                                           @keyup.enter="handleSearch"
                                           class="form-control" 
                                           :class="{'border-primary fw-semibold text-primary bg-light': delegaciaSelecionadaObj && delegaciaSelecionadaObj.tipo !== 'desec', 'border-warning fw-semibold text-dark bg-warning-subtle bg-opacity-25': delegaciaSelecionadaObj && delegaciaSelecionadaObj.tipo === 'desec'}"
                                           placeholder="Cidade, nº da DP ou Seccional (ex: 20ª DESEC)...">
                                    <button v-if="buscaDelegaciaTexto" 
                                            class="btn btn-outline-secondary" 
                                            type="button" 
                                            @click="limparDelegacia"
                                            title="Limpar Unidade">
                                        <i class="bi bi-x-lg"></i>
                                    </button>
                                </div>

                                <!-- Dropdown flutuante de sugestões (Retângulo Comprido) -->
                                <div v-if="dropdownDelegaciaAberto && circunscricoesFiltradas.length > 0" 
                                     class="delegacia-dropdown shadow">
                                    <div v-for="c in circunscricoesFiltradas" 
                                         :key="c.filtro_infopol" 
                                         class="delegacia-dropdown-item" 
                                         :class="{'border-start border-4 border-warning bg-warning-subtle bg-opacity-25': c.tipo === 'desec'}"
                                         @click="selecionarDelegacia(c)">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div class="d-flex align-items-center text-truncate">
                                                <!-- Badge diferenciado para DESEC vs Circunscrição -->
                                                <span v-if="c.tipo === 'desec'" class="badge bg-dark text-warning border border-warning me-2 px-2 py-1" style="font-size: 0.72rem; letter-spacing: 0.3px;">
                                                    <i class="bi bi-buildings-fill me-1"></i>@{{ c.numero }}ª DESEC
                                                </span>
                                                <span v-else class="badge bg-primary text-white me-2 px-2 py-1" style="font-size: 0.72rem; letter-spacing: 0.3px;">
                                                    @{{ c.numero }}ª CIRC.
                                                </span>
                                                <strong class="text-dark text-truncate">@{{ c.nome }}</strong>
                                            </div>
                                            <span v-if="c.tipo === 'desec'" class="badge bg-warning text-dark border border-warning fw-bold ms-3" style="font-size: 0.68rem;">
                                                REGIONAL (@{{ c.total_dps }} DPs)
                                            </span>
                                            <span v-else class="badge bg-light text-secondary border fw-semibold ms-3" style="font-size: 0.72rem;">
                                                @{{ c.seccional }}
                                            </span>
                                        </div>
                                        <div class="small text-muted mt-1 text-truncate" style="font-size: 0.73rem;">
                                            <template v-if="c.tipo === 'desec'">
                                                <i class="bi bi-shield-shaded text-warning me-1"></i>Sede: <strong>@{{ c.municipio }}</strong> &bull; <span class="text-secondary">@{{ c.resumo_dps }}</span>
                                            </template>
                                            <template v-else>
                                                <i class="bi bi-geo-alt-fill text-danger me-1"></i>@{{ c.municipio }} &bull; <span class="text-secondary">@{{ c.regiao }}</span>
                                            </template>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Linha 2: Caixinhas de Seleção de Envolvimento -->
                        <div class="mb-3 mt-1">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <div class="d-flex align-items-center gap-2">
                                    <label class="form-label mb-0 fw-bold text-dark" style="font-size: 0.78rem; letter-spacing: 0.3px;">
                                        <i class="bi bi-ui-checks-grid text-primary me-1"></i> TIPO DE ENVOLVIMENTO NA SDS:
                                    </label>
                                    <span v-if="envolvimentosSelecionados.length === 0" class="badge bg-secondary-subtle text-secondary border border-secondary-subtle fw-semibold" style="font-size: 0.68rem;">
                                        Todos (Busca Ampla)
                                    </span>
                                    <span v-else class="badge bg-primary text-white fw-semibold" style="font-size: 0.68rem;">
                                        @{{ envolvimentosSelecionados.length }} selecionado(s)
                                    </span>
                                </div>
                                <div class="d-flex align-items-center gap-2">
                                    <button type="button" 
                                            @click="togglePresetInvestigacao" 
                                            :class="['btn btn-sm py-1 px-3 fw-semibold rounded-pill', isPresetInvestigacaoAtivo ? 'btn-danger text-white shadow-sm' : 'btn-outline-danger']" 
                                            style="font-size: 0.75rem;">
                                        <i class="bi bi-shield-shaded me-1"></i> 🎯 Em Desfavor (Autor + Suspeito)
                                    </button>
                                    <button v-if="envolvimentosSelecionados.length > 0"
                                            type="button" 
                                            @click="limparEnvolvimentos" 
                                            class="btn btn-sm btn-outline-secondary py-1 px-3 fw-semibold rounded-pill" 
                                            style="font-size: 0.75rem;"
                                            title="Limpar seleção e buscar todos">
                                        Limpar
                                    </button>
                                </div>
                            </div>
                            
                            <!-- 4 Caixinhas com espaçamento amplo e visual moderno -->
                            <div class="d-flex flex-wrap gap-3 align-items-center">
                                <!-- 1. AUTOR / AGENTE -->
                                <label class="form-check form-check-inline m-0 py-2 px-3 rounded-3 border d-flex align-items-center gap-2 shadow-sm" 
                                       :class="envolvimentosSelecionados.includes('6') ? 'border-danger bg-danger-subtle text-danger fw-bold' : 'border-secondary-subtle bg-white text-muted'" 
                                       style="cursor: pointer; font-size: 0.84rem; user-select: none;">
                                    <input class="form-check-input m-0" type="checkbox" value="6" v-model="envolvimentosSelecionados" style="cursor: pointer;">
                                    <span>AUTOR / AGENTE</span>
                                </label>

                                <!-- 2. SUSPEITO -->
                                <label class="form-check form-check-inline m-0 py-2 px-3 rounded-3 border d-flex align-items-center gap-2 shadow-sm" 
                                       :class="envolvimentosSelecionados.includes('7') ? 'border-warning bg-warning-subtle text-dark fw-bold' : 'border-secondary-subtle bg-white text-muted'" 
                                       style="cursor: pointer; font-size: 0.84rem; user-select: none;">
                                    <input class="form-check-input m-0" type="checkbox" value="7" v-model="envolvimentosSelecionados" style="cursor: pointer;">
                                    <span>SUSPEITO</span>
                                </label>

                                <!-- 3. CAPTURADO -->
                                <label class="form-check form-check-inline m-0 py-2 px-3 rounded-3 border d-flex align-items-center gap-2 shadow-sm" 
                                       :class="envolvimentosSelecionados.includes('9') ? 'border-primary bg-primary-subtle text-primary fw-bold' : 'border-secondary-subtle bg-white text-muted'" 
                                       style="cursor: pointer; font-size: 0.84rem; user-select: none;">
                                    <input class="form-check-input m-0" type="checkbox" value="9" v-model="envolvimentosSelecionados" style="cursor: pointer;">
                                    <span>CAPTURADO</span>
                                </label>

                                <!-- 4. VÍTIMA -->
                                <label class="form-check form-check-inline m-0 py-2 px-3 rounded-3 border d-flex align-items-center gap-2 shadow-sm" 
                                       :class="envolvimentosSelecionados.includes('3') ? 'border-success bg-success-subtle text-success fw-bold' : 'border-secondary-subtle bg-white text-muted'" 
                                       style="cursor: pointer; font-size: 0.84rem; user-select: none;">
                                    <input class="form-check-input m-0" type="checkbox" value="3" v-model="envolvimentosSelecionados" style="cursor: pointer;">
                                    <span>VÍTIMA</span>
                                </label>
                            </div>
                        </div>

                        <!-- Linha 3: Período Inteligente e Botão de Busca / Parar -->
                        <div class="row g-2 align-items-end">
                            <!-- Data Início -->
                            <div class="col-xl-3 col-lg-3 col-6">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <label class="form-label mb-0" style="font-size: 0.76rem;">Data Início (Opcional)</label>
                                    <span v-if="filters.inicio" class="text-primary fw-semibold" style="font-size: 0.68rem;">
                                        <i class="bi bi-calendar-check me-1"></i>Definida
                                    </span>
                                </div>
                                <div class="input-group">
                                    <input type="text" 
                                           :value="filters.inicio" 
                                           @input="formatarDataInput('inicio', $event)"
                                           @keyup.enter="handleSearch"
                                           maxlength="10"
                                           class="form-control text-center font-monospace px-2" 
                                           placeholder="DD/MM/AAAA">
                                    <button v-if="filters.inicio" 
                                            type="button" 
                                            class="btn btn-outline-secondary px-2" 
                                            @click="filters.inicio = ''" 
                                            title="Limpar Data Início">
                                        <i class="bi bi-x-lg"></i>
                                    </button>
                                    <button type="button" 
                                            class="btn btn-outline-primary px-2" 
                                            @click="abrirDatePicker('inicio')" 
                                            title="Selecionar no Calendário">
                                        <i class="bi bi-calendar3"></i>
                                    </button>
                                    <input type="date" 
                                           ref="pickerInicioRef" 
                                           style="position: absolute; opacity: 0; pointer-events: none; width: 0; height: 0;" 
                                           @change="onDatePicked('inicio', $event)">
                                </div>
                            </div>

                            <!-- Data Fim -->
                            <div class="col-xl-3 col-lg-3 col-6">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <label class="form-label mb-0" style="font-size: 0.76rem;">Data Fim (Opcional)</label>
                                    <span v-if="filters.fim" class="text-primary fw-semibold" style="font-size: 0.68rem;">
                                        <i class="bi bi-calendar-check me-1"></i>Definida
                                    </span>
                                </div>
                                <div class="input-group">
                                    <input type="text" 
                                           :value="filters.fim" 
                                           @input="formatarDataInput('fim', $event)"
                                           @keyup.enter="handleSearch"
                                           maxlength="10"
                                           class="form-control text-center font-monospace px-2" 
                                           placeholder="DD/MM/AAAA">
                                    <button v-if="filters.fim" 
                                            type="button" 
                                            class="btn btn-outline-secondary px-2" 
                                            @click="filters.fim = ''" 
                                            title="Limpar Data Fim">
                                        <i class="bi bi-x-lg"></i>
                                    </button>
                                    <button type="button" 
                                            class="btn btn-outline-primary px-2" 
                                            @click="abrirDatePicker('fim')" 
                                            title="Selecionar no Calendário">
                                        <i class="bi bi-calendar3"></i>
                                    </button>
                                    <input type="date" 
                                           ref="pickerFimRef" 
                                           style="position: absolute; opacity: 0; pointer-events: none; width: 0; height: 0;" 
                                           @change="onDatePicked('fim', $event)">
                                </div>
                            </div>

                            <!-- Botões de Ação: Buscar, Parar Busca e Limpar Formulário -->
                            <div class="col-xl-6 col-lg-6 d-flex gap-2">
                                <button type="button" 
                                        @click="handleSearch" 
                                        :disabled="!canSearch || isSearching || isDownloading" 
                                        class="btn-action btn-search flex-grow-1 justify-content-center"
                                        style="height: 38px;">
                                    <i v-if="isSearching" class="spinner-border spinner-border-sm me-2"></i>
                                    <i v-else class="bi bi-search me-1"></i>
                                    <span>@{{ isSearching ? 'Pesquisando na SDS...' : 'Buscar BOEs' }}</span>
                                </button>

                                <!-- BOTÃO DE PARAR BUSCA -->
                                <button v-if="isSearching" 
                                        type="button" 
                                        @click="handlePararBusca" 
                                        class="btn btn-danger fw-bold d-flex align-items-center justify-content-center gap-2 px-3 shadow-sm"
                                        style="height: 38px; min-width: 140px; animation: pulse 1.5s infinite;"
                                        title="Interromper pesquisa imediatamente sem recarregar a tela">
                                    <i class="bi bi-stop-circle-fill fs-5"></i>
                                    <span>PARAR BUSCA</span>
                                </button>

                                <!-- BOTÃO LIMPAR FORMULÁRIO -->
                                <button v-if="!isSearching" 
                                        type="button" 
                                        @click="limparFormulario" 
                                        :disabled="!temCamposPreenchidos || isDownloading" 
                                        class="btn-action btn-clear d-flex align-items-center justify-content-center px-3"
                                        style="height: 38px; white-space: nowrap;"
                                        title="Limpar todos os campos, filtros e resultados da busca">
                                    <i class="bi bi-eraser-fill me-1 text-secondary"></i>
                                    <span>Limpar Formulário</span>
                                </button>
                            </div>
                        </div>

                        <!-- Atalhos Rápidos de Datas -->
                        <div class="d-flex align-items-center gap-2 mt-2 pt-1">
                            <span class="text-muted fw-bold" style="font-size: 0.70rem; letter-spacing: 0.3px;">
                                <i class="bi bi-lightning-charge-fill text-warning me-1"></i>PERÍODO RÁPIDO:
                            </span>
                            <button type="button" 
                                    @click="aplicarPresetData('hoje')" 
                                    class="btn btn-sm btn-light border py-0 px-2 fw-semibold text-secondary" 
                                    style="font-size: 0.72rem; border-radius: 12px;">
                                Hoje
                            </button>
                            <button type="button" 
                                    @click="aplicarPresetData('30dias')" 
                                    class="btn btn-sm btn-light border py-0 px-2 fw-semibold text-secondary" 
                                    style="font-size: 0.72rem; border-radius: 12px;">
                                Últimos 30 Dias
                            </button>
                            <button type="button" 
                                    @click="aplicarPresetData('ano')" 
                                    class="btn btn-sm btn-light border py-0 px-2 fw-semibold text-secondary" 
                                    style="font-size: 0.72rem; border-radius: 12px;"
                                    title="Do dia 01/01 até a data atual de hoje">
                                Ano {{ date('Y') }} (Até Hoje)
                            </button>
                            <button v-if="filters.inicio || filters.fim" 
                                    type="button" 
                                    @click="limparDatas" 
                                    class="btn btn-sm btn-outline-danger py-0 px-2 fw-semibold" 
                                    style="font-size: 0.72rem; border-radius: 12px;">
                                <i class="bi bi-x-circle me-1"></i>Limpar Datas
                            </button>
                        </div>
                    </div>

                    <!-- MODO 2: Busca Direta por Número de BOE -->
                    <div v-if="modoBusca === 'numero'">
                        <div class="row g-2 align-items-end">
                            <div class="col-md-7">
                                <label class="form-label">Número do Boletim de Ocorrência (BOE)</label>
                                <input type="text" 
                                       v-model="filtroNumeroBoe" 
                                       @keyup.enter="handleBuscarPorNumero"
                                       class="form-control text-uppercase font-monospace" 
                                       placeholder="EX: 24E0167000123 OU 23E0167000543">
                            </div>
                            <div class="col-md-5 d-flex gap-2">
                                <button type="button" 
                                        @click="handleBuscarPorNumero" 
                                        :disabled="!filtroNumeroBoe || isBuscandoNumero || !isConnected" 
                                        class="btn-action btn-search flex-grow-1 justify-content-center"
                                        style="height: 38px;">
                                    <i v-if="isBuscandoNumero" class="spinner-border spinner-border-sm me-1"></i>
                                    <i v-else class="bi bi-cloud-download me-1"></i>
                                    <span>@{{ isBuscandoNumero ? 'Baixando...' : 'Buscar e Importar' }}</span>
                                </button>
                                <button type="button" 
                                        @click="limparFormulario" 
                                        :disabled="(!filtroNumeroBoe && results.length === 0) || isBuscandoNumero || isDownloading" 
                                        class="btn-action btn-clear d-flex align-items-center justify-content-center px-3"
                                        style="height: 38px; white-space: nowrap;"
                                        title="Limpar formulário e resultados">
                                    <i class="bi bi-eraser-fill me-1 text-secondary"></i>
                                    <span>Limpar</span>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Barra de Ações de Download e Progresso -->
                    <div class="d-flex align-items-center justify-content-between mt-3 pt-3 border-top flex-wrap gap-2">
                        <div class="d-flex align-items-center gap-2">
                            <button type="button" 
                                    @click="handleDownload" 
                                    :disabled="selectedIndices.length === 0 || isDownloading" 
                                    class="btn-action btn-download">
                                <i v-if="isDownloading" class="spinner-border spinner-border-sm"></i>
                                <i v-else class="bi bi-cloud-arrow-down-fill"></i>
                                <span>@{{ isDownloading ? 'Baixando Arquivos...' : 'Baixar Selecionados (' + selectedIndices.length + ')' }}</span>
                            </button>

                            <button v-if="results.length > 0 && !isSearching" 
                                    @click="selectAllPage" 
                                    type="button"
                                    class="btn btn-sm btn-outline-secondary" 
                                    style="font-size: 0.78rem; padding: 6px 12px; border-radius: 8px;">
                                <i class="bi bi-check2-all me-1"></i> Selecionar Página
                            </button>

                            <button v-if="selectedIndices.length > 0 && !isSearching" 
                                    @click="clearSelection" 
                                    type="button"
                                    class="btn btn-sm btn-outline-danger" 
                                    style="font-size: 0.78rem; padding: 6px 12px; border-radius: 8px;">
                                <i class="bi bi-x me-1"></i> Desmarcar Tudo
                            </button>
                        </div>

                        <!-- Progresso -->
                        <div v-if="isDownloading" class="flex-grow-1 ms-3" style="max-width: 320px;">
                            <div class="d-flex justify-content-between small mb-1">
                                <span class="fw-semibold text-secondary" style="font-size: 0.72rem;">@{{ downloadStatus }}</span>
                                <span class="text-success fw-bold" style="font-size: 0.72rem;">@{{ downloadPercent }}%</span>
                            </div>
                            <div class="progress-custom">
                                <div class="progress-bar-custom" :style="{ width: downloadPercent + '%' }"></div>
                            </div>
                        </div>

                        <span v-if="results.length > 0 && !isDownloading" class="small text-muted fw-semibold">
                            <i class="bi bi-info-circle me-1 text-primary"></i> Total: <strong>@{{ results.length }}</strong> BOEs encontrados.
                        </span>
                    </div>
                </div>
            </div>

            <!-- Box de Resultados -->
            <div class="sync-card flex-grow-1 d-flex flex-column mb-0">
                <div class="sync-card-header d-flex justify-content-between align-items-center">
                    <span class="sync-card-header-title">
                        <i class="bi bi-folder-check text-primary"></i> Boletins Encontrados
                        <span v-if="results.length > 0" class="badge rounded-pill bg-primary ms-1" style="font-size: 0.72rem;">@{{ results.length }}</span>
                    </span>

                    <span v-if="selectedIndices.length > 0" class="text-primary fw-semibold small">
                        <i class="bi bi-check2-circle me-1"></i> @{{ selectedIndices.length }} selecionado(s) para download
                    </span>
                </div>

                <div class="sync-card-body d-flex flex-column flex-grow-1 p-3">
                    <!-- Estado Inicial (Vazio) -->
                    <div v-if="results.length === 0 && !isSearching" class="text-center my-auto py-5 text-muted">
                        <i class="bi bi-search display-3 mb-2 d-block text-secondary opacity-50"></i>
                        <h5 class="fw-bold text-dark">Nenhum resultado para exibir</h5>
                        <p class="small text-muted mb-0">Preencha os critérios de busca acima e clique em <strong>Buscar BOEs</strong>.</p>
                    </div>

                    <!-- Loader de Busca -->
                    <div v-if="isSearching && results.length === 0" class="text-center my-auto py-5">
                        <div class="spinner-border text-primary mb-3" style="width: 2.5rem; height: 2.5rem;"></div>
                        <h5 class="fw-bold text-dark">Consultando o INFOPOL...</h5>
                        <p class="text-muted small">Aguarde enquanto o sistema consulta a base da SDS-PE. @{{ currentStatus }}</p>
                    </div>

                    <!-- Status de Busca em Andamento (com resultados já parciais) -->
                    <div v-if="isSearching && results.length > 0" class="d-flex align-items-center justify-content-center p-2 mb-3 bg-light rounded border border-primary text-primary fw-semibold small">
                        <i class="spinner-border spinner-border-sm me-2"></i>
                        <span>@{{ currentStatus || 'Recebendo boletins...' }}</span>
                    </div>

                    <!-- Grid de BOEs -->
                    <div v-if="results.length > 0" class="row row-cols-1 row-cols-md-2 row-cols-lg-3 row-cols-xl-4 g-2 mb-3">
                        <div class="col" v-for="item in paginatedResults" :key="item.index">
                            <div :class="['boe-card', isSelected(item.index) ? 'selected' : '']" @click="toggleSelection(item.index)">
                                <div class="boe-info-left">
                                    <input type="checkbox" 
                                           class="form-check-input mt-0" 
                                           :value="item.index" 
                                           v-model="selectedIndices" 
                                           @click.stop>
                                    <p class="boe-number">@{{ item.numero }}</p>
                                </div>
                                <button type="button" 
                                        class="btn-copy-boe" 
                                        @click.stop="copiarTexto(item.numero, $event)" 
                                        title="Copiar número do BOE">
                                    <i class="bi bi-clipboard"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Paginação -->
                    <div v-if="totalPages > 1 && !isSearching" class="mt-auto pt-3 border-top d-flex justify-content-center">
                        <nav>
                            <ul class="pagination pagination-clean mb-0 pagination-sm">
                                <li :class="['page-item', currentPage === 1 ? 'disabled' : '']">
                                    <button class="page-link" @click="changePage(currentPage - 1)">Anterior</button>
                                </li>
                                <li v-for="page in visiblePages" :key="page" :class="['page-item', currentPage === page ? 'active' : '']">
                                    <button class="page-link" @click="changePage(page)">@{{ page }}</button>
                                </li>
                                <li :class="['page-item', currentPage === totalPages ? 'disabled' : '']">
                                    <button class="page-link" @click="changePage(currentPage + 1)">Próxima</button>
                                </li>
                            </ul>
                        </nav>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://unpkg.com/vue@3/dist/vue.global.js"></script>

<script>
    const { createApp, ref, computed, onMounted } = Vue;

    createApp({
        setup() {
            const jobId = ref('job_' + Math.random().toString(36).substr(2, 9));
            const auth = ref({ usuario: '', senha: '' });
            const filters = ref({ nome: '', delegacia: '', inicio: '', fim: '' });
            const envolvimentosSelecionados = ref([]); // Inicia desmarcado (busca ampla por padrão)
            const filtroNumeroBoe = ref('');
            const modoBusca = ref('nome'); // 'nome' ou 'numero'

            const isPresetInvestigacaoAtivo = computed(() => {
                return envolvimentosSelecionados.value.length === 2 &&
                       envolvimentosSelecionados.value.includes('6') &&
                       envolvimentosSelecionados.value.includes('7');
            });

            const togglePresetInvestigacao = () => {
                if (isPresetInvestigacaoAtivo.value) {
                    envolvimentosSelecionados.value = [];
                } else {
                    envolvimentosSelecionados.value = ['6', '7'];
                }
            };

            const limparEnvolvimentos = () => {
                envolvimentosSelecionados.value = [];
            };

            const mostrarSenha = ref(false);
            const lembrarUsuario = ref(true);
            const abrirTrocaSenha = ref(false);

            const isConnected = ref(@json($sessaoAtiva ?? false));
            const isConnecting = ref(false);
            const isSearching = ref(false);
            const isBuscandoNumero = ref(false);
            const isDownloading = ref(false);

            const currentStatus = ref(@json($sessaoAtiva ?? false) ? 'Sessão ativa na SDS-PE' : 'Aguardando conexão...');
            const results = ref([]);
            const selectedIndices = ref([]);

            const downloadStatus = ref('');
            const downloadPercent = ref(0);

            // Autocomplete de Delegacias / Circunscrições
            const listaCircunscricoes = ref([]);
            const buscaDelegaciaTexto = ref('');
            const delegaciaSelecionadaObj = ref(null);
            const dropdownDelegaciaAberto = ref(false);

            const circunscricoesFiltradas = computed(() => {
                const t = (buscaDelegaciaTexto.value || '').trim().toLowerCase();
                if (!t) {
                    return listaCircunscricoes.value.slice(0, 20);
                }
                return listaCircunscricoes.value.filter(c => {
                    return c.numero.toString().includes(t) ||
                           c.nome.toLowerCase().includes(t) ||
                           c.municipio.toLowerCase().includes(t) ||
                           c.seccional.toLowerCase().includes(t) ||
                           (c.tipo === 'desec' && ('desec'.includes(t) || 'seccional'.includes(t) || 'regional'.includes(t))) ||
                           (c.resumo_dps && c.resumo_dps.toLowerCase().includes(t)) ||
                           c.regiao.toLowerCase().includes(t);
                }).slice(0, 30);
            });

            const selecionarDelegacia = (c) => {
                delegaciaSelecionadaObj.value = c;
                filters.value.delegacia = c.filtro_infopol; // e.g. "DESEC_20" ou "257"
                if (c.tipo === 'desec') {
                    buscaDelegaciaTexto.value = `🏢 ${c.nome} (Regional - ${c.total_dps} DPs)`;
                } else {
                    buscaDelegaciaTexto.value = `${c.numero}ª Circunscrição — ${c.nome}`;
                }
                dropdownDelegaciaAberto.value = false;
            };

            const onInputDelegacia = () => {
                dropdownDelegaciaAberto.value = true;
                delegaciaSelecionadaObj.value = null;
                filters.value.delegacia = buscaDelegaciaTexto.value.trim();
            };

            const limparDelegacia = () => {
                delegaciaSelecionadaObj.value = null;
                filters.value.delegacia = '';
                buscaDelegaciaTexto.value = '';
                dropdownDelegaciaAberto.value = false;
            };

            // Paginação
            const currentPage = ref(1);
            const itemsPerPage = 24;

            onMounted(() => {
                // Recupera apenas o usuário SDS salvo (se configurado)
                const salvo = localStorage.getItem('infopol_sds_usuario');
                if (salvo) {
                    auth.value.usuario = salvo;
                }
                // Garante que a senha sempre inicie limpa por segurança
                sessionStorage.removeItem('infopol_sds_senha');
                auth.value.senha = '';

                // Carrega catálogo de 195 circunscrições
                fetch('/data_circunscricoes_pe.json')
                    .then(r => r.json())
                    .then(data => {
                        listaCircunscricoes.value = data;
                    })
                    .catch(e => console.error('Erro ao carregar circunscricoes:', e));

                // Fecha dropdown ao clicar fora
                document.addEventListener('click', (e) => {
                    const box = document.getElementById('boxDelegacia');
                    if (box && !box.contains(e.target)) {
                        dropdownDelegaciaAberto.value = false;
                    }
                });

                // Keep-Alive periódico a cada 4 minutos para manter sessão ativa na SDS
                setInterval(() => {
                    if (isConnected.value && auth.value.usuario && auth.value.senha) {
                        fetch("{{ route('infopol.conectar') }}", {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                            body: JSON.stringify({ 
                                usuario: auth.value.usuario.replace(/\D/g, ''), 
                                senha: auth.value.senha, 
                                jobId: jobId.value 
                            })
                        }).catch(() => {});
                    }
                }, 4 * 60 * 1000);

            });

            // Tratamento e Seletores de Datas
            const pickerInicioRef = ref(null);
            const pickerFimRef = ref(null);

            const formatarDataInput = (campo, event) => {
                let valor = event.target.value;
                let numeros = valor.replace(/\D/g, '').slice(0, 8);
                let formatado = '';
                if (numeros.length > 0) {
                    formatado = numeros.slice(0, 2);
                    if (numeros.length > 2) {
                        formatado += '/' + numeros.slice(2, 4);
                        if (numeros.length > 4) {
                            formatado += '/' + numeros.slice(4, 8);
                        }
                    }
                }
                filters.value[campo] = formatado;
            };

            const abrirDatePicker = (campo) => {
                const el = campo === 'inicio' ? pickerInicioRef.value : pickerFimRef.value;
                if (el) {
                    if (typeof el.showPicker === 'function') {
                        try { el.showPicker(); } catch(e) { el.click(); }
                    } else {
                        el.click();
                    }
                }
            };

            const onDatePicked = (campo, event) => {
                const val = event.target.value;
                if (val) {
                    const partes = val.split('-');
                    if (partes.length === 3) {
                        filters.value[campo] = `${partes[2]}/${partes[1]}/${partes[0]}`;
                    }
                }
            };

            const aplicarPresetData = (tipo) => {
                const hoje = new Date();
                const pad = (n) => String(n).padStart(2, '0');
                const fmt = (d) => `${pad(d.getDate())}/${pad(d.getMonth() + 1)}/${d.getFullYear()}`;

                if (tipo === 'hoje') {
                    filters.value.inicio = fmt(hoje);
                    filters.value.fim = fmt(hoje);
                } else if (tipo === '30dias') {
                    const d30 = new Date();
                    d30.setDate(hoje.getDate() - 30);
                    filters.value.inicio = fmt(d30);
                    filters.value.fim = fmt(hoje);
                } else if (tipo === 'ano') {
                    filters.value.inicio = `01/01/${hoje.getFullYear()}`;
                    filters.value.fim = fmt(hoje); // No máximo a data atual (hoje)
                }
            };

            const limparDatas = () => {
                filters.value.inicio = '';
                filters.value.fim = '';
            };

            const temCamposPreenchidos = computed(() => {
                return !!(
                    (filters.value.nome && filters.value.nome.trim()) ||
                    (filters.value.delegacia && filters.value.delegacia.trim()) ||
                    (buscaDelegaciaTexto.value && buscaDelegaciaTexto.value.trim()) ||
                    envolvimentosSelecionados.value.length > 0 ||
                    filters.value.inicio ||
                    filters.value.fim ||
                    (filtroNumeroBoe.value && filtroNumeroBoe.value.trim()) ||
                    results.value.length > 0
                );
            });

            const limparFormulario = () => {
                if (isSearching.value || isDownloading.value) return;

                // 1. Limpa critérios de busca por envolvido
                filters.value.nome = '';
                limparDelegacia();
                limparEnvolvimentos();
                limparDatas();

                // 2. Limpa critério de busca por número
                filtroNumeroBoe.value = '';

                // 3. Limpa resultados e seleções
                results.value = [];
                selectedIndices.value = [];
                currentPage.value = 1;

                if (isConnected.value) {
                    currentStatus.value = 'Formulário limpo. Pronto para nova pesquisa.';
                }

                Swal.fire({
                    icon: 'success',
                    title: 'Formulário limpo',
                    text: 'Os campos e resultados foram redefinidos.',
                    timer: 1500,
                    showConfirmButton: false,
                    toast: true,
                    position: 'top-end'
                });
            };

            const mascararCpf = (e) => {
                let v = e.target.value.replace(/\D/g, '').substring(0, 11);
                if (v.length > 9) v = v.replace(/(\d{3})(\d{3})(\d{3})(\d{1,2})/, '$1.$2.$3-$4');
                else if (v.length > 6) v = v.replace(/(\d{3})(\d{3})(\d{1,3})/, '$1.$2.$3');
                else if (v.length > 3) v = v.replace(/(\d{3})(\d{1,3})/, '$1.$2');
                auth.value.usuario = v;
            };

            const canSearch = computed(() => (filters.value.nome || '').trim().length >= 5);

            // Helpers de Paginação
            const paginatedResults = computed(() => {
                const start = (currentPage.value - 1) * itemsPerPage;
                return results.value.slice(start, start + itemsPerPage);
            });

            const totalPages = computed(() => Math.ceil(results.value.length / itemsPerPage));

            const visiblePages = computed(() => {
                let pages = [];
                let start = Math.max(1, currentPage.value - 2);
                let end = Math.min(totalPages.value, start + 4);
                if (end - start < 4) {
                    start = Math.max(1, end - 4);
                }
                for (let i = start; i <= end; i++) {
                    if (i >= 1 && i <= totalPages.value) pages.push(i);
                }
                return pages;
            });

            const changePage = (page) => {
                if (page >= 1 && page <= totalPages.value) {
                    currentPage.value = page;
                }
            };

            // Seleção de BOEs
            const isSelected = (index) => selectedIndices.value.includes(index);

            const toggleSelection = (index) => {
                const pos = selectedIndices.value.indexOf(index);
                if (pos > -1) {
                    selectedIndices.value.splice(pos, 1);
                } else {
                    selectedIndices.value.push(index);
                }
            };

            const selectAllPage = () => {
                paginatedResults.value.forEach(item => {
                    if (!isSelected(item.index)) {
                        selectedIndices.value.push(item.index);
                    }
                });
            };

            const clearSelection = () => {
                selectedIndices.value = [];
            };

            const copiarTexto = (texto, event) => {
                navigator.clipboard.writeText(texto).then(() => {
                    const btn = event.currentTarget;
                    const oldHtml = btn.innerHTML;
                    btn.innerHTML = '<i class="bi bi-check text-success"></i>';
                    setTimeout(() => { btn.innerHTML = oldHtml; }, 1200);
                });
            };

            // Actions Backend
            const handleConnect = async () => {
                if (!auth.value.usuario || !auth.value.senha) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Credenciais necessárias',
                        text: 'Informe o Usuário SDS (CPF) e a Senha do INFOPOL.',
                        confirmButtonColor: '#2563eb'
                    });
                    return;
                }

                if (lembrarUsuario.value) {
                    localStorage.setItem('infopol_sds_usuario', auth.value.usuario);
                } else {
                    localStorage.removeItem('infopol_sds_usuario');
                }

                isConnecting.value = true;
                isConnected.value = false;

                try {
                    const response = await fetch("{{ route('infopol.conectar') }}", {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                        body: JSON.stringify({ 
                            usuario: auth.value.usuario.replace(/\D/g, ''), 
                            senha: auth.value.senha, 
                            jobId: jobId.value 
                        })
                    });

                    await processStream(response, (data) => {
                        if (data.status === 'connected') {
                            isConnected.value = true;
                            Swal.fire({
                                icon: 'success',
                                title: 'Conectado ao INFOPOL',
                                text: 'Sessão iniciada com sucesso. Você já pode realizar buscas.',
                                timer: 2000,
                                showConfirmButton: false
                            });
                        }
                        if (data.status === 'error') {
                            Swal.fire({
                                icon: 'error',
                                title: 'Falha na Conexão',
                                text: data.message || 'Verifique se suas credenciais estão corretas e se o túnel SSH está ativo.',
                                confirmButtonColor: '#2563eb'
                            });
                        }
                    });
                } catch (e) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Erro de Comunicação',
                        text: 'Não foi possível se comunicar com o motor de sincronização.',
                        confirmButtonColor: '#2563eb'
                    });
                } finally {
                    isConnecting.value = false;
                }
            };

            const handleDisconnect = async () => {
                const res = await Swal.fire({
                    title: 'Desconectar da SDS?',
                    text: 'A sessão salva será encerrada. Você precisará digitar a senha para conectar novamente.',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Sim, desconectar',
                    cancelButtonText: 'Cancelar',
                    confirmButtonColor: '#dc2626'
                });
                if (!res.isConfirmed) return;

                try {
                    await fetch("{{ route('infopol.desconectar') }}", {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        }
                    });
                    isConnected.value = false;
                    currentStatus.value = 'Desconectado da SDS-PE';
                    auth.value.senha = '';
                    abrirTrocaSenha.value = false;
                    Swal.fire({
                        icon: 'success',
                        title: 'Desconectado com sucesso',
                        timer: 1500,
                        showConfirmButton: false
                    });
                } catch (e) {
                    console.error(e);
                }
            };

            let searchAbortController = null;

            const handlePararBusca = async () => {
                if (searchAbortController) {
                    try {
                        searchAbortController.abort();
                    } catch(e) {}
                    searchAbortController = null;
                }
                isSearching.value = false;
                currentStatus.value = 'Busca interrompida pelo operador.';

                // Envia sinal ao motor Python para matar a automação imediatamente
                try {
                    fetch("{{ route('infopol.cancelar') }}", {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                        body: JSON.stringify({ jobId: jobId.value })
                    });
                } catch(e) {}

                Swal.fire({
                    icon: 'warning',
                    title: 'Busca Interrompida',
                    text: 'A pesquisa foi cancelada. Seus dados continuam preenchidos para ajuste imediato.',
                    timer: 2500,
                    showConfirmButton: false,
                    toast: true,
                    position: 'top-end'
                });
            };

            const handleSearch = async () => {
                if (!canSearch.value) {
                    Swal.fire({
                        icon: 'info',
                        title: 'Critério insuficiente',
                        text: 'Digite pelo menos 5 caracteres no nome do envolvido para pesquisar.',
                        confirmButtonColor: '#2563eb'
                    });
                    return;
                }

                // Se não estiver explicitamente conectado, mas tiver usuário e senha, conecta automaticamente
                if (!isConnected.value) {
                    if (auth.value.usuario && auth.value.senha) {
                        currentStatus.value = 'Conectando ao INFOPOL...';
                        await handleConnect();
                        if (!isConnected.value) return;
                    } else {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Credenciais necessárias',
                            text: 'Preencha o Usuário SDS e Senha na lateral para pesquisar.',
                            confirmButtonColor: '#2563eb'
                        });
                        return;
                    }
                }

                isSearching.value = true;
                results.value = [];
                selectedIndices.value = [];
                currentPage.value = 1;
                currentStatus.value = 'Consultando base de boletins...';

                searchAbortController = new AbortController();

                try {
                    const response = await fetch("{{ route('infopol.buscar') }}", {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                        signal: searchAbortController.signal,
                        body: JSON.stringify({ 
                            ...filters.value, 
                            envolvimento: envolvimentosSelecionados.value.length > 0 ? envolvimentosSelecionados.value.join(',') : '0',
                            jobId: jobId.value,
                            usuario: (auth.value.usuario || '').replace(/\D/g, ''),
                            senha: auth.value.senha
                        })
                    });

                    if (response.status === 401) {
                        isConnected.value = false;
                        Swal.fire({
                            icon: 'warning',
                            title: 'Sessão Expirada',
                            text: 'Sua sessão com o INFOPOL expirou. Clique em Conectar novamente.',
                            confirmButtonColor: '#2563eb'
                        });
                        return;
                    }

                    await processStream(response, (data) => {
                        if (data.message) currentStatus.value = data.message;
                        
                        if (data.status === 'partial_result' && data.data && data.data.item) {
                            results.value.push(data.data.item);
                        }
                        
                        if (data.status === 'results' && data.data && data.data.results) {
                            results.value = data.data.results;
                        }

                        if (data.status === 'no_results') {
                            Swal.fire({
                                icon: 'info',
                                title: 'Nenhum BOE encontrado',
                                text: 'A pesquisa não retornou nenhum registro com os filtros informados.',
                                confirmButtonColor: '#2563eb'
                            });
                        }
                    });
                } catch (e) {
                    if (e.name === 'AbortError') {
                        console.log('Busca interrompida pelo operador');
                        return;
                    }
                    Swal.fire({
                        icon: 'error',
                        title: 'Erro na Busca',
                        text: 'Ocorreu um erro ao consultar o INFOPOL.',
                        confirmButtonColor: '#2563eb'
                    });
                } finally {
                    isSearching.value = false;
                    searchAbortController = null;
                }
            };

            const handleBuscarPorNumero = async () => {
                const boeNum = filtroNumeroBoe.value.trim();
                if (!boeNum) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Informe o BOE',
                        text: 'Digite o número do BOE (ex: 26E0257002319).',
                        confirmButtonColor: '#2563eb'
                    });
                    return;
                }

                isBuscandoNumero.value = true;
                try {
                    const response = await fetch("{{ route('infopol.buscarPorNumero') }}", {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                        body: JSON.stringify({ 
                            boe: boeNum,
                            usuario: (auth.value.usuario || '').replace(/\D/g, ''),
                            senha: auth.value.senha
                        })
                    });
                    const res = await response.json();

                    if (res.success) {
                        const d = res.dados || {};
                        const autoresStr = (d.autores && d.autores.length) ? d.autores.map(a => a.nome || a).join(', ') : 'Não qualificado / A apurar';
                        const vitimasStr = (d.vitimas && d.vitimas.length) ? d.vitimas.map(v => v.nome || v).join(', ') : 'Não informado';

                        Swal.fire({
                            icon: 'success',
                            title: 'BOE Localizado e Extraído!',
                            html: `
                                <div class="text-start p-2" style="font-size: 0.88rem;">
                                    <div class="mb-2"><strong>Nº BOE:</strong> <span class="badge bg-primary fs-6">${boeNum}</span></div>
                                    <div class="mb-1"><strong>Natureza:</strong> ${d.natureza || 'Ocorrência Policial'}</div>
                                    <div class="mb-1"><strong>Autor(es):</strong> ${autoresStr}</div>
                                    <div class="mb-1"><strong>Vítima(s):</strong> ${vitimasStr}</div>
                                    <div class="mt-2 pt-2 border-top text-muted small"><i class="bi bi-check2-circle text-success me-1"></i>Ocorrência extraída com sucesso da base SDS-PE.</div>
                                </div>
                            `,
                            confirmButtonColor: '#2563eb',
                            confirmButtonText: 'Entendido'
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Não encontrado',
                            text: res.message || 'Não foi possível localizar este BOE no Infopol.',
                            confirmButtonColor: '#2563eb'
                        });
                    }
                } catch (e) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Erro na Requisição',
                        text: 'Falha ao buscar BOE por número.',
                        confirmButtonColor: '#2563eb'
                    });
                } finally {
                    isBuscandoNumero.value = false;
                }
            };

            const handleDownload = async () => {
                if (selectedIndices.value.length === 0) return;

                isDownloading.value = true;
                downloadStatus.value = 'Iniciando downloads...';
                downloadPercent.value = 0;

                try {
                    const indicesStr = selectedIndices.value.join(',');
                    const response = await fetch("{{ route('infopol.baixarSelecionados') }}", {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                        body: JSON.stringify({ 
                            ...filters.value, 
                            envolvimento: envolvimentosSelecionados.value.length > 0 ? envolvimentosSelecionados.value.join(',') : '0',
                            jobId: jobId.value, 
                            indices: indicesStr,
                            usuario: (auth.value.usuario || '').replace(/\D/g, ''),
                            senha: auth.value.senha
                        })
                    });

                    await processStream(response, (data) => {
                        if (data.message) downloadStatus.value = data.message;
                        if (data.status === 'downloading' && data.data) {
                            downloadPercent.value = Math.floor((data.data.current / data.data.total) * 100);
                        }
                        if (data.status === 'finished' && data.download_url) {
                            window.location.href = data.download_url;
                            downloadStatus.value = 'Concluído!';
                            Swal.fire({
                                icon: 'success',
                                title: 'Download Concluído',
                                text: 'O arquivo ZIP com os boletins selecionados foi gerado com sucesso.',
                                timer: 3000,
                                showConfirmButton: false
                            });
                        }
                    });
                } catch (e) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Erro no Download',
                        text: 'Ocorreu um erro durante o download dos boletins.',
                        confirmButtonColor: '#2563eb'
                    });
                } finally {
                    isDownloading.value = false;
                }
            };

            const processStream = async (response, onData) => {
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

            return {
                auth, filters, filtroNumeroBoe, modoBusca, mostrarSenha, lembrarUsuario,
                envolvimentosSelecionados, isPresetInvestigacaoAtivo, togglePresetInvestigacao, limparEnvolvimentos,
                isConnected, isConnecting, isSearching, isBuscandoNumero, isDownloading,
                currentStatus, results, selectedIndices, downloadStatus, downloadPercent,
                canSearch, temCamposPreenchidos, limparFormulario, currentPage, totalPages, paginatedResults, visiblePages, itemsPerPage,
                changePage, isSelected, toggleSelection, selectAllPage, clearSelection,
                mascararCpf, copiarTexto, handleConnect, handleSearch, handleBuscarPorNumero, handleDownload, handlePararBusca,
                listaCircunscricoes, buscaDelegaciaTexto, delegaciaSelecionadaObj, dropdownDelegaciaAberto,
                circunscricoesFiltradas, selecionarDelegacia, onInputDelegacia, limparDelegacia,
                pickerInicioRef, pickerFimRef, formatarDataInput, abrirDatePicker, onDatePicked, aplicarPresetData, limparDatas,
                abrirTrocaSenha, handleDisconnect
            };
        }
    }).mount('#app');
</script>
@endpush
