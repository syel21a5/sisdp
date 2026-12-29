<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Módulo IP | APFD - SYS-DP</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Bootstrap 5 e Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

    <!-- jQuery UI para autocomplete -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.css">
    
    <!-- SweetAlert2 para notificações e loadings -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Seu CSS personalizado -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}?v={{ time() }}_typographyRefinedV3Soft">

    <!-- Flatpickr para seletores de data/hora -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">

    <!-- Cropper.js CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.css" />

    <style>
        /* Estilo para abas da PM */
        .nav-link-pm {
            color: #198754 !important;
        }
        .nav-link-pm.active {
            color: #fff !important;
            background-color: #198754 !important;
            border-color: #198754 !important;
        }
        .nav-link-pm:hover:not(.active) {
            color: #157347 !important;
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

    <!-- Botão para recolher/expandir menu em dispositivos móveis -->
    <button class="menu-collapse-btn" id="menuCollapseBtn">
        <i class="bi bi-list"></i>
    </button>
    <!-- Conteúdo Principal -->
    <div class="main-content">
        <div class="container">

            <!-- Cabeçalho Profissional -->
            <div class="header-container position-relative">
                <div class="page-header d-flex justify-content-between align-items-center">
                    <h1 class="page-title">
                        <img src="{{ asset('images/police_avatar.ico') }}" alt="Logo" class="me-2">
                        SisDP - Módulo IP | APFD
                    </h1>
                </div>
                <div class="system-info">
                    <div class="system-date" id="currentDateTime">{{ date('d/m/Y H:i:s') }}</div>
                    <div class="system-user">Usuário: {{ Auth::user()->nome ?? 'Administrador' }}</div>
                </div>

                <!-- ✅ ÁREA DE NOTIFICAÇÕES (canto superior direito) -->
                <div class="position-absolute d-flex gap-2 align-items-center" style="top: 20px; right: 320px; z-index: 1000;">

                    <!-- Botão: Sugestões de Colaboradores (NOVO) -->
                    <button type="button" id="btnSugestoesPendentes" class="btn btn-warning shadow-sm d-none"
                            style="font-weight:600; border-radius:8px; padding:8px 16px; font-size:0.85rem;"
                            title="Sugestões de envolvidos aguardando sua aprovação">
                        <i class="bi bi-people-fill me-1"></i>
                        Sugestões
                        <span class="badge rounded-pill bg-danger ms-1" id="badgeSugestoes">0</span>
                    </button>

                    <!-- Botão: Procedimentos Pendentes (existente, restaurado) -->
                    <button type="button" id="btnAlertas" class="btn btn-danger shadow-sm"
                            style="display:none; font-weight:600; border-radius:8px; padding:8px 16px; font-size:0.85rem;
                                   background: linear-gradient(135deg, #dc3545, #9c2532); color:#fff; border:none;"
                            title="Procedimentos sem movimentação">
                        <i class="bi bi-bell-fill me-1"></i>
                        Pendências
                        <span class="badge rounded-pill bg-white text-dark ms-1" id="badgeAlertas">0</span>
                    </button>

                </div>
            </div>

            <!-- ABAS PRINCIPAIS - Para suportar abas dinâmicas -->
            <ul class="nav nav-tabs mt-3 align-items-center" id="abasPrincipais" role="tablist">
                <li class="nav-item">
                    <a class="nav-link active" data-bs-toggle="tab" href="#aba-inicio" role="tab">Início</a>
                </li>
                <li class="nav-item ms-auto d-none pb-1" id="badgeProcedimentoAtivo">
                    <div class="d-inline-flex align-items-center gap-1 bg-white border border-primary-subtle rounded-pill px-3 py-1 shadow-sm" style="font-size: 0.82rem;">
                        <i class="bi bi-check-circle-fill text-success"></i>
                        <span class="text-secondary fw-semibold">Procedimento:</span>
                        <span id="badgeIpTexto" class="fw-bold text-primary"></span>
                        <span id="badgeSeparador" class="text-muted d-none">•</span>
                        <span id="badgeBoeTexto" class="fw-bold text-dark font-monospace"></span>
                    </div>
                </li>
            </ul>

            <div class="tab-content mt-3">
                <div class="tab-pane fade show active" id="aba-inicio" role="tabpanel">
                    <!-- SUB-ABAS MODERNAS COM ÍCONES -->
                    <ul class="nav nav-tabs mt-3 fw-bold" id="subAbasInicio" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" data-bs-toggle="tab" href="#dados" role="tab">
                                <i class="bi bi-folder2-open text-primary me-1"></i> APFD | IP
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-bs-toggle="tab" href="#aba-apreensao" role="tab">
                                <i class="bi bi-box-seam text-warning me-1"></i> Apreensão
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-bs-toggle="tab" href="#documentos" role="tab">
                                <i class="bi bi-card-checklist text-success me-1"></i> Dados Complementares
                            </a>
                        </li>
                    </ul>

                    <div id="barraAcoesProcedimento" class="card border-0 shadow-sm mt-3 mb-0">
                        <div class="card-body p-2 d-flex flex-wrap align-items-center justify-content-between gap-2">
                            <div class="d-flex flex-wrap gap-1 align-items-center">
                                <button type="button" class="btn btn-sm btn-outline-primary btn-action fw-semibold" id="btnNovo">
                                    <i class="bi bi-file-earmark-plus me-1"></i> Novo
                                </button>
                                <button type="button" class="btn btn-sm btn-primary btn-action fw-bold px-3 shadow-sm" id="btnSalvar">
                                    <i class="bi bi-save me-1"></i> Salvar
                                </button>
                                <button type="button" class="btn btn-sm btn-warning btn-action fw-semibold" id="btnEditar" disabled>
                                    <i class="bi bi-pencil-square me-1"></i> Editar
                                </button>
                                <button type="button" class="btn btn-sm btn-danger btn-action fw-semibold" id="btnExcluir" disabled>
                                    <i class="bi bi-trash me-1"></i> Excluir
                                </button>
                                <button type="button" class="btn btn-sm btn-secondary btn-action fw-semibold" id="btnLimpar">
                                    <i class="bi bi-x-circle me-1"></i> Limpar
                                </button>
                            </div>

                            <!-- Busca e Impressão Rápida de Peças -->
                            <div class="position-relative flex-grow-1" style="min-width: 260px; max-width: 480px;">
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-file-text"></i></span>
                                    <input type="text" class="form-control border-start-0" id="termoDocumentoInicio" placeholder="Buscar peça policial (ex: DECLARAÇÃO)...">
                                    <button type="button" class="btn btn-dark fw-bold px-3" id="btnImprimirDocumentoInicio">
                                        <i class="bi bi-printer me-1"></i> Gerar Peça
                                    </button>
                                </div>
                                <div class="list-group mt-1 position-absolute w-100 shadow-lg" id="sugestoesDocumentosInicio" style="display: none; z-index: 1050; max-height: 280px; overflow-y: auto;"></div>
                            </div>
                        </div>
                    </div>

                    <div class="tab-content mt-3">
                        <!-- Dados Gerais -->
                        <div class="tab-pane fade show active" id="dados" role="tabpanel">
                            <form id="formInicio">
                                @csrf

                                <!-- 2. CARD: DADOS DO PROCEDIMENTO & IDENTIFICAÇÃO -->
                                <div class="card border-0 shadow-sm mb-3">
                                    <div class="card-header bg-white py-2 border-bottom d-flex justify-content-between align-items-center">
                                        <span class="fw-bold text-dark fs-6">
                                            <i class="bi bi-folder2-open text-primary me-2"></i>Procedimento Policial & Registro
                                        </span>
                                        <span class="badge bg-light text-secondary border">Identificação Oficial</span>
                                    </div>
                                    <div class="card-body p-3">
                                        <div class="row g-2 align-items-center">
                                            <div class="col-md-2">
                                                <label class="form-label text-secondary fw-semibold mb-1" style="font-size: 0.75rem; letter-spacing: 0.3px;">DATA DO REGISTRO</label>
                                                <div class="input-group input-group-sm">
                                                    <span class="input-group-text bg-light"><i class="bi bi-calendar3"></i></span>
                                                    <input type="text" class="form-control fw-bold" placeholder="DD/MM/AAAA" name="data" id="inputData" maxlength="10">
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <label class="form-label text-secondary fw-semibold mb-1" style="font-size: 0.75rem; letter-spacing: 0.3px;">DATA COMPLETA</label>
                                                <input type="text" class="form-control form-control-sm bg-light" placeholder="Data Completa" name="data_comp" id="inputDataComp">
                                            </div>
                                            <div class="col-md-7">
                                                <label class="form-label text-secondary fw-semibold mb-1" style="font-size: 0.75rem; letter-spacing: 0.3px;">DATA POR EXTENSO (PARA AS PEÇAS)</label>
                                                <input type="text" class="form-control form-control-sm bg-light" placeholder="Data por Extenso" name="data_ext" id="inputDataExt">
                                            </div>
                                        </div>

                                        <div class="row g-2 mt-1">
                                            <div class="col-md-3">
                                                <label class="form-label text-secondary fw-semibold mb-1" style="font-size: 0.75rem; letter-spacing: 0.3px;">Nº INQUÉRITO / PROCEDIMENTO (IP)</label>
                                                <div class="input-group input-group-sm">
                                                    <span class="input-group-text bg-light text-primary fw-bold"><i class="bi bi-hash"></i></span>
                                                    <input type="text" class="form-control fw-bold text-primary" placeholder="Ex: 001/2026" name="ip" id="inputIP">
                                                </div>
                                            </div>
                                            <div class="col-md-5">
                                                <label class="form-label text-secondary fw-semibold mb-1" style="font-size: 0.75rem; letter-spacing: 0.3px;">BOLETIM DE OCORRÊNCIA (BOE - PCPE)</label>
                                                <div class="input-group input-group-sm">
                                                    <span class="input-group-text bg-light"><i class="bi bi-file-earmark-text"></i></span>
                                                    <input type="text" class="form-control fw-bold" placeholder="Ex: 26E0257000994" name="boe" id="inputBOE" style="font-family: monospace; letter-spacing: 0.5px;">
                                                    <button class="btn btn-primary fw-semibold px-3" type="button" id="btnImportarBoe" title="Importar dados do BOE via IA ou Nativo">
                                                        <i class="bi bi-cloud-arrow-up-fill me-1"></i> Extrair BOE
                                                    </button>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label text-secondary fw-semibold mb-1" style="font-size: 0.75rem; letter-spacing: 0.3px;">BOLETIM PMPE (QUANDO HOUVER)</label>
                                                <div class="input-group input-group-sm">
                                                    <span class="input-group-text bg-light"><i class="bi bi-shield"></i></span>
                                                    <input type="text" class="form-control" placeholder="BOE PMPE" name="boe_pm" id="inputBOEPM" style="font-family: monospace;">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- 3. CARD: CARTÓRIO & AUTORIDADES POLICIAIS -->
                                <div class="card border-0 shadow-sm mb-3">
                                    <div class="card-header bg-white py-2 border-bottom d-flex justify-content-between align-items-center">
                                        <span class="fw-bold text-dark fs-6">
                                            <i class="bi bi-building text-primary me-2"></i>Unidade Policial & Efetivo Responsável
                                        </span>
                                        <small class="text-muted" style="font-size: 0.78rem;">Preenchimento padrão via Configurações Pessoais</small>
                                    </div>
                                    <div class="card-body p-3">
                                        <div class="row g-2">
                                            <div class="col-md-6">
                                                <label class="form-label text-secondary fw-semibold mb-1" style="font-size: 0.75rem; letter-spacing: 0.3px;">AUTORIDADE POLICIAL (DELEGADO TITULAR)</label>
                                                <div class="input-group input-group-sm">
                                                    <span class="input-group-text bg-light"><i class="bi bi-person-badge"></i></span>
                                                    <input type="text" class="form-control fw-semibold" placeholder="Delegado(a) de Polícia" name="delegado" id="inputDelegado">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label text-secondary fw-semibold mb-1" style="font-size: 0.75rem; letter-spacing: 0.3px;">ESCRIVÃO(Ã) DE POLÍCIA</label>
                                                <div class="input-group input-group-sm">
                                                    <span class="input-group-text bg-light"><i class="bi bi-person"></i></span>
                                                    <input type="text" class="form-control fw-semibold" placeholder="Escrivão(ã) de Polícia" name="escrivao" id="inputEscrivao">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row g-2 mt-1">
                                            <div class="col-md-6">
                                                <label class="form-label text-secondary fw-semibold mb-1" style="font-size: 0.75rem; letter-spacing: 0.3px;">DELEGACIA / CIRCUNSCRIÇÃO</label>
                                                <input type="text" class="form-control form-control-sm" placeholder="Delegacia" name="delegacia" id="inputDelegacia">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label text-secondary fw-semibold mb-1" style="font-size: 0.75rem; letter-spacing: 0.3px;">COMARCA / MUNICÍPIO</label>
                                                <input type="text" class="form-control form-control-sm" placeholder="Cidade" name="cidade" id="inputCidade">
                                            </div>
                                        </div>

                                        <div class="row g-2 mt-1">
                                            <div class="col-md-6">
                                                <label class="form-label text-secondary fw-semibold mb-1" style="font-size: 0.75rem; letter-spacing: 0.3px;">AGENTE / POLICIAL CIVIL (1)</label>
                                                <input type="text" class="form-control form-control-sm" placeholder="Policial 1" name="policial_1" id="inputPolicial1">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label text-secondary fw-semibold mb-1" style="font-size: 0.75rem; letter-spacing: 0.3px;">AGENTE / POLICIAL CIVIL (2)</label>
                                                <input type="text" class="form-control form-control-sm" placeholder="Policial 2" name="policial_2" id="inputPolicial2">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- 4. CARD: ENVOLVIDOS NO PROCEDIMENTO (PAINEL POLICIAL MODERNO & COMPACTO) -->
                                <div class="card border-0 shadow-sm mb-3">
                                    <div class="card-header bg-white py-2 border-bottom d-flex justify-content-between align-items-center flex-wrap gap-2">
                                        <span class="fw-bold text-dark fs-6">
                                            <i class="bi bi-people-fill text-primary me-2"></i>Partes e Envolvidos na Ocorrência
                                        </span>
                                        <div class="d-flex align-items-center gap-2">
                                            <small class="text-muted d-none d-md-inline" style="font-size: 0.78rem;">Clique no botão correspondente para qualificar ou nos chips para editar</small>
                                            <button type="button" class="btn btn-sm fw-semibold py-1 px-3 shadow-sm" id="btnAuditoriaProcedimento" style="background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 100%); color: #fff; border: none; border-radius: 6px; font-size: 0.78rem;" title="Executar auditoria técnica de fechamento e pendências do procedimento">
                                                <i class="bi bi-shield-check me-1 text-info"></i>Auditoria do Procedimento
                                            </button>
                                        </div>
                                    </div>
                                    <div class="card-body p-2">
                                        <div class="row g-2">
                                            <!-- Linha Superior: Condutor (Compacto na esquerda) + Autores (Destaque na direita) -->
                                            <div class="col-md-5 col-12">
                                                <div class="p-2 border border-primary border-opacity-25 rounded bg-white h-100 shadow-sm">
                                                    <div class="d-flex justify-content-between align-items-center mb-1 pb-1 border-bottom">
                                                        <span class="fw-bold text-primary" style="font-size: 0.82rem;">
                                                            <i class="bi bi-shield-shaded me-1"></i> CONDUTOR DA OCORRÊNCIA
                                                        </span>
                                                        <div class="d-flex align-items-center gap-1">
                                                            <button class="btn btn-sm btn-outline-primary py-1 px-2 fw-semibold" type="button" id="btnIntimarCondutor" style="font-size: 0.78rem;" title="Gerar Intimação para o Condutor">
                                                                <i class="bi bi-envelope-paper-fill me-1"></i> Intimar
                                                            </button>
                                                            <button class="btn btn-sm btn-outline-primary py-1 px-2 fw-semibold" type="button" id="btnAddCondutor" style="font-size: 0.78rem;">
                                                                <i class="bi bi-plus-circle me-1"></i> Adicionar
                                                            </button>
                                                        </div>
                                                    </div>
                                                    <input type="hidden" id="inputCondutor">
                                                    <div id="chipsCondutores" class="d-flex flex-wrap gap-1 pt-1" style="min-height: 38px;"></div>
                                                </div>
                                            </div>

                                            <div class="col-md-7 col-12">
                                                <div class="p-2 border border-danger border-opacity-25 rounded bg-white h-100 shadow-sm">
                                                    <div class="d-flex justify-content-between align-items-center mb-1 pb-1 border-bottom">
                                                        <span class="fw-bold text-danger" style="font-size: 0.82rem;">
                                                            <i class="bi bi-person-x-fill me-1"></i> AUTORES / INVESTIGADOS / IMPUTADOS
                                                        </span>
                                                        <div class="d-flex align-items-center gap-1">
                                                            <button class="btn btn-sm btn-outline-danger py-1 px-2 fw-semibold" type="button" id="btnIntimarAutor" style="font-size: 0.78rem;" title="Gerar Intimação para Autor/Investigado">
                                                                <i class="bi bi-envelope-paper-fill me-1"></i> Intimar
                                                            </button>
                                                            <button class="btn btn-sm btn-outline-danger py-1 px-2 fw-semibold" type="button" id="btnAddAutor" style="font-size: 0.78rem;">
                                                                <i class="bi bi-plus-circle me-1"></i> Adicionar
                                                            </button>
                                                        </div>
                                                    </div>
                                                    <input type="hidden" id="inputAutor">
                                                    <div id="chipsAutores" class="row g-1 pt-1" style="min-height: 38px;"></div>
                                                </div>
                                            </div>

                                            <!-- Linha Inferior: Vítimas + Testemunhas + Outros (3 Colunas equilibradas) -->
                                            <div class="col-md-4 col-12">
                                                <div class="p-2 border border-warning border-opacity-50 rounded bg-white h-100 shadow-sm">
                                                    <div class="d-flex justify-content-between align-items-center mb-1 pb-1 border-bottom">
                                                        <span class="fw-bold text-dark" style="font-size: 0.82rem;">
                                                            <i class="bi bi-person-heart text-warning me-1"></i> VÍTIMAS
                                                        </span>
                                                        <div class="d-flex align-items-center gap-1">
                                                            <button class="btn btn-sm btn-outline-warning text-dark py-1 px-2 fw-semibold" type="button" id="btnIntimarVitima" style="font-size: 0.78rem;" title="Gerar Intimação para Vítima">
                                                                <i class="bi bi-envelope-paper-fill me-1"></i> Intimar
                                                            </button>
                                                            <button class="btn btn-sm btn-outline-warning text-dark py-1 px-2 fw-semibold" type="button" id="btnAddVitima" style="font-size: 0.78rem;">
                                                                <i class="bi bi-plus-circle me-1"></i> Adicionar
                                                            </button>
                                                        </div>
                                                    </div>
                                                    <input type="hidden" id="inputVitima">
                                                    <div id="chipsVitimas" class="d-flex flex-wrap gap-1 pt-1" style="min-height: 38px;"></div>
                                                </div>
                                            </div>

                                            <div class="col-md-4 col-12">
                                                <div class="p-2 border border-success border-opacity-25 rounded bg-white h-100 shadow-sm" style="overflow: hidden;">
                                                    <div class="d-flex justify-content-between align-items-center mb-1 pb-1 border-bottom">
                                                        <span class="fw-bold text-success" style="font-size: 0.82rem;">
                                                            <i class="bi bi-eye-fill me-1"></i> TESTEMUNHAS
                                                        </span>
                                                        <div class="d-flex align-items-center gap-1">
                                                            <button class="btn btn-sm btn-outline-success py-1 px-2 fw-semibold" type="button" id="btnIntimarTestemunha" style="font-size: 0.78rem;" title="Gerar Intimação para Testemunha">
                                                                <i class="bi bi-envelope-paper-fill me-1"></i> Intimar
                                                            </button>
                                                            <button class="btn btn-sm btn-outline-success py-1 px-2 fw-semibold" type="button" id="btnAddTestemunha" style="font-size: 0.78rem;">
                                                                <i class="bi bi-plus-circle me-1"></i> Adicionar
                                                            </button>
                                                        </div>
                                                    </div>
                                                    <input type="hidden" id="inputTestemunha">
                                                    <div id="chipsTestemunhas" class="d-flex flex-column gap-1 pt-1" style="min-height: 38px;"></div>
                                                </div>
                                            </div>

                                            <div class="col-md-4 col-12">
                                                <div class="p-2 border rounded bg-white h-100 shadow-sm">
                                                    <div class="d-flex justify-content-between align-items-center mb-1 pb-1 border-bottom">
                                                        <span class="fw-bold text-secondary" style="font-size: 0.82rem;">
                                                            <i class="bi bi-people me-1"></i> OUTROS (DEFENSOR/PERITO)
                                                        </span>
                                                        <div class="d-flex align-items-center gap-1">
                                                            <button class="btn btn-sm btn-outline-secondary py-1 px-2 fw-semibold" type="button" id="btnIntimarOutro" style="font-size: 0.78rem;" title="Gerar Intimação para Declarante/Outro">
                                                                <i class="bi bi-envelope-paper-fill me-1"></i> Intimar
                                                            </button>
                                                            <button class="btn btn-sm btn-outline-secondary py-1 px-2 fw-semibold" type="button" id="btnAddOutro" style="font-size: 0.78rem;">
                                                                <i class="bi bi-plus-circle me-1"></i> Adicionar
                                                            </button>
                                                        </div>
                                                    </div>
                                                    <input type="hidden" id="inputOutro">
                                                    <div id="chipsOutros" class="d-flex flex-wrap gap-1 pt-1" style="min-height: 38px;"></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- Fim da Seção de Envolvidos -->

                                <!-- 4b. CARD: TAREFAS E ANDAMENTO (percentual de completude do IP) -->
                                <div class="card border-0 shadow-sm mb-3 d-none" id="cardTarefasAndamento">
                                    <div class="card-header bg-white py-2 border-bottom d-flex justify-content-between align-items-center flex-wrap gap-2">
                                        <span class="fw-bold text-dark fs-6">
                                            <i class="bi bi-list-check text-success me-2"></i>Tarefas e Andamento
                                            <span class="badge bg-light text-dark border ms-2" id="badgeTarefasContagem" style="font-size:0.72rem;">—</span>
                                        </span>
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="badge bg-secondary" id="badgeTarefasFaixa" style="font-size:0.72rem;">—</span>
                                            <span class="fw-bold" id="tarefasPercentual" style="font-size:1.05rem; color:#6c757d;">—%</span>
                                        </div>
                                    </div>
                                    <div class="card-body p-2">
                                        <div class="progress mb-3" style="height:14px; border-radius:8px;">
                                            <div class="progress-bar bg-success" id="barraTarefas" role="progressbar" style="width:0%; transition: width .4s ease;"></div>
                                        </div>

                                        <div id="listaTarefas" class="mb-2" style="max-height:280px; overflow-y:auto;">
                                            <small class="text-muted"><i class="bi bi-info-circle me-1"></i>Carregue um procedimento para ver as tarefas.</small>
                                        </div>

                                        <div class="border-top pt-2 mt-2">
                                            <div class="input-group input-group-sm mb-1">
                                                <input type="text" class="form-control" id="inputNovaTarefa" maxlength="200"
                                                       placeholder="+ Ex: Laudo do IML, perícia do veículo, ofício ao BACEN...">
                                                <button class="btn btn-success fw-semibold" type="button" id="btnAddTarefa">
                                                    <i class="bi bi-plus-lg"></i> Adicionar
                                                </button>
                                            </div>
                                            <div class="d-flex align-items-center gap-3 flex-wrap">
                                                <div class="form-check form-check-inline mb-0">
                                                    <input class="form-check-input" type="radio" name="tipoNovaTarefa" id="tipoTarefaPendencia" value="pendencia" checked>
                                                    <label class="form-check-label small" for="tipoTarefaPendencia">Pendência minha</label>
                                                </div>
                                                <div class="form-check form-check-inline mb-0">
                                                    <input class="form-check-input" type="radio" name="tipoNovaTarefa" id="tipoTarefaTerceiro" value="terceiro">
                                                    <label class="form-check-label small" for="tipoTarefaTerceiro">Aguardando terceiro</label>
                                                </div>
                                                <div class="d-flex align-items-center gap-1" id="wrapDataPrevista" style="display:none !important;">
                                                    <label class="small text-muted mb-0" for="inputDataPrevistaTarefa">previsto p/</label>
                                                    <input type="date" class="form-control form-control-sm" id="inputDataPrevistaTarefa" style="width:150px;">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- Fim do card de Tarefas e Andamento -->

                                <!-- 5. CARD: PESQUISA RÁPIDA DE PROCEDIMENTOS NO SISTEMA -->
                                <div class="card shadow-sm border-0 mb-3 mt-4 bg-white">
                                    <div class="card-header bg-white py-2 border-bottom d-flex justify-content-between align-items-center">
                                        <span class="fw-bold text-dark fs-6">
                                            <i class="bi bi-search text-primary me-2"></i>Pesquisar Procedimento Cadastrado
                                        </span>
                                        <span class="badge bg-light text-primary border">Consulta de Inquéritos e Boletins</span>
                                    </div>
                                    <div class="card-body p-3">
                                        <div class="row g-2 align-items-center">
                                            <div class="col-md-2 col-4">
                                                <div class="input-group input-group-sm">
                                                    <span class="input-group-text bg-light text-muted fw-bold"><i class="bi bi-filter"></i></span>
                                                    <select class="form-select form-select-sm fw-bold" id="ddlFiltro">
                                                        <option value="BOE" selected>BOE</option>
                                                        <option value="IP">IP</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-8 col-8">
                                                <div class="input-group input-group-sm">
                                                    <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                                                    <input type="text" class="form-control form-control-sm" id="txtPesquisa" placeholder="Digite o número do BOE (ex: 25E0257000128) ou IP para localizar no banco...">
                                                </div>
                                            </div>
                                            <div class="col-md-2 col-12">
                                                <button class="btn btn-sm btn-primary w-100 fw-bold shadow-sm" type="button" id="btnPesquisar">
                                                    <i class="bi bi-arrow-clockwise me-1"></i> Buscar
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Card de Resultados Moderno -->
                                <div class="card shadow-sm border-0 mb-4 bg-white overflow-hidden">
                                    <div class="card-header bg-light py-2 border-bottom d-flex justify-content-between align-items-center">
                                        <span class="fw-bold text-secondary" style="font-size: 0.85rem;">
                                            <i class="bi bi-table me-1 text-primary"></i> RESULTADOS DA CONSULTA
                                        </span>
                                        <small class="text-muted" style="font-size: 0.80rem;">Clique em <b>Selecionar</b> para carregar no formulário</small>
                                    </div>
                                    <div class="card-body p-0">
                                        <div class="table-responsive">
                                            <table class="table table-hover align-middle mb-0" id="gridResultados">
                                                <thead style="background-color: #f1f5f9; border-bottom: 2px solid #cbd5e1;">
                                                    <tr style="font-size: 0.80rem; text-transform: uppercase; letter-spacing: 0.5px;">
                                                        <th class="py-3 ps-3 text-dark fw-bold" style="width: 20%;">BOE PCPE</th>
                                                        <th class="py-3 text-dark fw-bold" style="width: 16%;">BO PMPE</th>
                                                        <th class="py-3 text-dark fw-bold" style="width: 16%;">Nº DO IP</th>
                                                        <th class="py-3 text-center text-dark fw-bold" style="width: 12%;">STATUS</th>
                                                        <th class="py-3 text-center text-dark fw-bold" style="width: 12%;">PRIORIDADE</th>
                                                        <th class="py-3 text-center text-dark fw-bold" style="width: 12%;">RESPONSÁVEL</th>
                                                        <th class="py-3 text-center text-dark fw-bold pe-3" style="width: 12%;">AÇÃO</th>
                                                    </tr>
                                                </thead>
                                                <tbody style="font-size: 0.88rem;">
                                                    <tr>
                                                        <td colspan="7" class="text-center py-4 text-muted">
                                                            <i class="bi bi-search display-6 d-block mb-2 text-muted opacity-25" style="font-size: 2rem;"></i>
                                                            Nenhum registro pesquisado no momento. Digite o BOE ou IP acima.
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>

                        <!-- Dados Complementares (Design Estruturado em Cards Profissionais) -->
                        <div class="tab-pane fade" id="documentos" role="tabpanel">
                            <form id="formDocumentos">
                                
                                <!-- CARD 1: CRONOLOGIA & STATUS DO INQUÉRITO -->
                                <div class="card border-0 shadow-sm mb-3 bg-white">
                                    <div class="card-header bg-white py-2 border-bottom d-flex justify-content-between align-items-center">
                                        <span class="fw-bold text-dark fs-6">
                                            <i class="bi bi-clock-history text-primary me-2"></i>Cronologia & Situação do Procedimento
                                        </span>
                                        <small class="text-muted" style="font-size: 0.78rem;">Controle de prazos e tramitação cartorária</small>
                                    </div>
                                    <div class="card-body p-3">
                                        <div class="row g-2 align-items-center">
                                            <div class="col-md-3 col-sm-6">
                                                <label for="inputDataFato" class="form-label text-secondary fw-semibold mb-1" style="font-size: 0.75rem; letter-spacing: 0.3px;">DATA DO FATO</label>
                                                <div class="input-group input-group-sm">
                                                    <span class="input-group-text bg-light"><i class="bi bi-calendar-event"></i></span>
                                                    <input type="date" class="form-control form-control-sm" name="data_fato" id="inputDataFato">
                                                </div>
                                            </div>
                                            <div class="col-md-2 col-sm-6">
                                                <label for="inputHoraFato" class="form-label text-secondary fw-semibold mb-1" style="font-size: 0.75rem; letter-spacing: 0.3px;">HORA DO FATO</label>
                                                <div class="input-group input-group-sm">
                                                    <span class="input-group-text bg-light"><i class="bi bi-clock"></i></span>
                                                    <input type="time" class="form-control form-control-sm" name="hora_fato" id="inputHoraFato">
                                                </div>
                                            </div>
                                            <div class="col-md-3 col-sm-6">
                                                <label for="inputDataInstauracao" class="form-label text-secondary fw-semibold mb-1" style="font-size: 0.75rem; letter-spacing: 0.3px;">DATA DE INSTAURAÇÃO</label>
                                                <div class="input-group input-group-sm">
                                                    <span class="input-group-text bg-light"><i class="bi bi-calendar-check"></i></span>
                                                    <input type="date" class="form-control form-control-sm" name="data_instauracao" id="inputDataInstauracao">
                                                </div>
                                            </div>
                                            <div class="col-md-2 col-sm-6">
                                                <label for="inputStatus" class="form-label text-secondary fw-semibold mb-1" style="font-size: 0.75rem; letter-spacing: 0.3px;">STATUS DO PROCEDIMENTO</label>
                                                <select class="form-select form-select-sm fw-semibold" name="status" id="inputStatus">
                                                    <option value="">Selecione o status</option>
                                                    <option value="Em andamento">Em andamento</option>
                                                    <option value="Concluído">Concluído</option>
                                                    <option value="Arquivado">Arquivado</option>
                                                    <option value="Remetido a Justiça">Remetido a Justiça</option>
                                                    <option value="Parado">Parado</option>
                                                </select>
                                            </div>
                                            <div class="col-md-2 col-sm-6">
                                                <label for="inputPrioridade" class="form-label text-secondary fw-semibold mb-1" style="font-size: 0.75rem; letter-spacing: 0.3px;">PRIORIDADE</label>
                                                <select class="form-select form-select-sm fw-semibold" name="prioridade" id="inputPrioridade">
                                                    <option value="">Selecione a Prioridade</option>
                                                    <option value="ALTA PRIORIDADE" class="text-danger fw-bold">ALTA PRIORIDADE</option>
                                                    <option value="MEDIA PRIORIDADE" class="fw-bold" style="color: #cf8a02;">MEDIA PRIORIDADE</option>
                                                    <option value="BAIXA PRIORIDADE" class="text-success fw-bold">BAIXA PRIORIDADE</option>
                                                </select>
                                            </div>
                                            <div class="col-md-3 col-sm-6 mt-2" id="divDataStatus" style="display: none;">
                                                <label for="inputDataStatus" class="form-label text-primary fw-semibold mb-1" style="font-size: 0.75rem; letter-spacing: 0.3px;" title="Deixe em branco para usar a data de hoje.">DATA DO STATUS (OPCIONAL)</label>
                                                <input type="date" class="form-control form-control-sm border-primary" name="data_status" id="inputDataStatus" title="Mude essa data apenas se o status ocorreu em um dia diferente de hoje.">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- CARD 2: TIPIFICAÇÃO PENAL & CIRCUNSTÂNCIAS DO CRIME -->
                                <div class="card border-0 shadow-sm mb-3 bg-white">
                                    <div class="card-header bg-white py-2 border-bottom d-flex justify-content-between align-items-center">
                                        <span class="fw-bold text-dark fs-6">
                                            <i class="bi bi-file-earmark-ruled text-danger me-2"></i>Tipificação Penal & Circunstâncias
                                        </span>
                                        <small class="text-muted" style="font-size: 0.78rem;">Definição jurídica do delito investigado</small>
                                    </div>
                                    <div class="card-body p-3">
                                        <div class="row g-2 mb-2">
                                            <div class="col-md-8 col-12">
                                                <label for="inputIncidenciaPenal" class="form-label text-secondary fw-semibold mb-1" style="font-size: 0.75rem; letter-spacing: 0.3px;">INCIDÊNCIA PENAL (CRIME IMPUTADO)</label>
                                                <div class="input-group input-group-sm">
                                                    <span class="input-group-text bg-light text-danger fw-bold"><i class="bi bi-shield-exclamation"></i></span>
                                                    <input type="text" class="form-control form-control-sm fw-bold" placeholder="Ex: Art. 155 do CP (Furto Qualificado)..." name="incidencia_penal" id="inputIncidenciaPenal" required>
                                                </div>
                                            </div>
                                            <div class="col-md-4 col-12">
                                                <label for="inputComarca" class="form-label text-secondary fw-semibold mb-1" style="font-size: 0.75rem; letter-spacing: 0.3px;">COMARCA</label>
                                                <div class="input-group input-group-sm">
                                                    <span class="input-group-text bg-light"><i class="bi bi-bank"></i></span>
                                                    <input type="text" class="form-control form-control-sm" placeholder="Ex: Afogados da Ingazeira/PE" name="comarca" id="inputComarca">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row g-2 mb-2">
                                            <div class="col-12">
                                                <label for="inputEndFato" class="form-label text-secondary fw-semibold mb-1" style="font-size: 0.75rem; letter-spacing: 0.3px;">ENDEREÇO DO FATO</label>
                                                <div class="input-group input-group-sm">
                                                    <span class="input-group-text bg-light"><i class="bi bi-geo-alt"></i></span>
                                                    <input type="text" class="form-control form-control-sm" placeholder="Rua, Número, Bairro, Ponto de Referência..." name="end_fato" id="inputEndFato">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row g-2">
                                            <div class="col-md-6 col-12">
                                                <label for="inputMeiosEmpregados" class="form-label text-secondary fw-semibold mb-1" style="font-size: 0.75rem; letter-spacing: 0.3px;">MEIOS EMPREGADOS</label>
                                                <input type="text" class="form-control form-control-sm" placeholder="Ex: Arma de fogo, Arrombamento, Chave falsa..." name="meios_empregados" id="inputMeiosEmpregados">
                                            </div>
                                            <div class="col-md-6 col-12">
                                                <label for="inputMotivacao" class="form-label text-secondary fw-semibold mb-1" style="font-size: 0.75rem; letter-spacing: 0.3px;">MOTIVAÇÃO</label>
                                                <input type="text" class="form-control form-control-sm" placeholder="Ex: Fútil, Desavença anterior, Patrimonial..." name="motivacao" id="inputMotivacao">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- CARD 3: REPARTIÇÃO POLICIAL & AUTORIDADES RESPONSÁVEIS -->
                                <div class="card border-0 shadow-sm mb-3 bg-white">
                                    <div class="card-header bg-white py-2 border-bottom d-flex justify-content-between align-items-center">
                                        <span class="fw-bold text-dark fs-6">
                                            <i class="bi bi-building text-success me-2"></i>Unidade Policial & Autoridades Titulares
                                        </span>
                                        <small class="text-muted" style="font-size: 0.78rem;">Dados da circunscrição e responsáveis pelo procedimento</small>
                                    </div>
                                    <div class="card-body p-3">
                                        <div class="row g-2">
                                            <div class="col-md-6 col-12">
                                                <label for="inputDPResp" class="form-label text-secondary fw-semibold mb-1" style="font-size: 0.75rem; letter-spacing: 0.3px;">DELEGACIA RESPONSÁVEL (DP)</label>
                                                <input type="text" class="form-control form-control-sm" placeholder="Ex: 167ª Circunscrição Policial" name="dp_resp" id="inputDPResp">
                                            </div>
                                            <div class="col-md-6 col-12">
                                                <label for="inputCidResp" class="form-label text-secondary fw-semibold mb-1" style="font-size: 0.75rem; letter-spacing: 0.3px;">CIDADE DA CIRCUNSCRIÇÃO</label>
                                                <input type="text" class="form-control form-control-sm" placeholder="Ex: Afogados da Ingazeira" name="cid_resp" id="inputCidResp">
                                            </div>
                                            <div class="col-md-6 col-12">
                                                <label for="inputBelResp" class="form-label text-secondary fw-semibold mb-1" style="font-size: 0.75rem; letter-spacing: 0.3px;">DELEGADO DE POLÍCIA RESPONSÁVEL (BEL)</label>
                                                <input type="text" class="form-control form-control-sm" placeholder="Nome do Delegado de Polícia Titular" name="bel_resp" id="inputBelResp">
                                            </div>
                                            <div class="col-md-6 col-12">
                                                <label for="inputEscrResp" class="form-label text-secondary fw-semibold mb-1" style="font-size: 0.75rem; letter-spacing: 0.3px;">ESCRIVÃO DE POLÍCIA RESPONSÁVEL (ESCR)</label>
                                                <input type="text" class="form-control form-control-sm" placeholder="Nome do Escrivão de Polícia Titular" name="escr_resp" id="inputEscrResp">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </form>
                        </div>

                        <!-- Apreensão (Aba Profissional e Elegante) -->
                        <div class="tab-pane fade" id="aba-apreensao" role="tabpanel">
                            <form id="formApreensao">
                                <div class="card border-0 shadow-sm mt-2 bg-white">
                                    <div class="card-header bg-white py-2 border-bottom d-flex justify-content-between align-items-center">
                                        <div class="d-flex align-items-center gap-2">
                                            <i class="bi bi-box-seam-fill text-warning fs-5"></i>
                                            <div>
                                                <h6 class="mb-0 fw-bold text-dark">Relação de Objetos e Bens Apreendidos</h6>
                                                <small class="text-muted" style="font-size: 7.5pt;">Itens extraídos automaticamente do BOE ou catalogados para o auto de apreensão</small>
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-3 py-2 fw-bold" id="badgeContadorItens" style="font-size: 0.8rem;">
                                                0 itens detectados
                                            </span>
                                        </div>
                                    </div>
                                    <div class="card-body p-3">
                                        <div class="mb-2 d-flex justify-content-between align-items-center">
                                            <span class="text-secondary fw-semibold" style="font-size: 8pt;">
                                                <i class="bi bi-card-text me-1"></i> DESCRIÇÃO DETALHADA DA APREENSÃO
                                            </span>
                                            <div class="d-flex gap-2">
                                                <button type="button" class="btn btn-sm btn-primary py-1 px-3 fw-semibold shadow-sm" style="font-size: 8.5pt;" id="btnAbrirVeiculoDoBoe" title="Abrir Controle de Veículos já com os dados e veículos deste BOE">
                                                    <i class="bi bi-car-front-fill me-1"></i> Cadastrar Veículo no Pátio
                                                </button>
                                                <button type="button" class="btn btn-sm btn-outline-success py-1 px-3 fw-semibold shadow-sm" style="font-size: 8.5pt;" id="btnFormatarApreensaoLimpa">
                                                    <i class="bi bi-magic me-1"></i> Formatar & Limpar Sujeiras
                                                </button>
                                                <button type="button" class="btn btn-sm btn-outline-primary py-1 px-3 fw-semibold shadow-sm" style="font-size: 8.5pt;" onclick="const ta = document.getElementById('inputApreensao'); ta.select(); document.execCommand('copy');">
                                                    <i class="bi bi-clipboard me-1"></i> Copiar Lista
                                                </button>
                                                <button type="button" class="btn btn-sm btn-outline-danger py-1 px-3 fw-semibold shadow-sm" style="font-size: 8.5pt;" onclick="document.getElementById('inputApreensao').value = ''; document.getElementById('badgeContadorItens').innerText = '0 itens detectados';">
                                                    <i class="bi bi-trash me-1"></i> Limpar
                                                </button>
                                            </div>
                                        </div>
                                        <div class="row g-3">
                                            <div class="col-12">
                                                <textarea class="form-control font-monospace" name="Apreensao" id="inputApreensao" rows="14"
                                                    placeholder="Nenhum item apreendido no momento. Ao importar o BOE, as apreensões (armas, celulares, drogas, veículos) serão listadas aqui de forma organizada..."
                                                    style="border: 1px solid #ced4da; border-radius: 8px; font-size: 0.95rem; padding: 14px; min-height: 380px; line-height: 1.6; background-color: #fafbfc;"></textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>

                        <!-- Abas dinâmicas de pessoas (aparecem sob demanda) -->
                        <div class="tab-pane fade" id="tab-condutor" role="tabpanel">
                            @include('wf_condutor_apfd')
                        </div>
                        <div class="tab-pane fade" id="tab-vitima" role="tabpanel">
                            @include('wf_vitima1')
                        </div>
                        <div class="tab-pane fade" id="tab-testemunha" role="tabpanel">
                            @include('wf_testemunha1')
                        </div>
                        <div class="tab-pane fade" id="tab-autor" role="tabpanel">
                            @include('wf_autor1')
                        </div>
                        <div class="tab-pane fade" id="tab-outro" role="tabpanel">
                            @include('wf_outros')
                        </div>

                    </div> <!-- fecha tab-content das sub-abas -->
                </div> <!-- fecha tab-pane aba-inicio -->
            </div>

            <!-- ============ MODAIS DO wf_modal ============ -->

            <!-- Modais Estáticos Removidos (Usando core.js dinâmico) -->

            <!-- ✅ MODAL DE SELEÇÃO DE VÍTIMAS PARA PERÍCIA -->
            <div class="modal fade" id="modalSelecaoVitimas" tabindex="-1" aria-labelledby="modalSelecaoVitimasLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content border-0 shadow-lg">
                        <div class="modal-header bg-primary text-white">
                            <h5 class="modal-title fw-bold" id="modalSelecaoVitimasLabel">
                                <i class="bi bi-list-check me-2"></i>
                                Selecione as Vítimas
                            </h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body p-4">
                            <p class="mb-3 text-muted">Selecione quais vítimas devem constar no ofício de <strong>Perícia</strong>:</p>
                            <form id="formSelecaoVitimas">
                                <div id="listaVitimasCheckboxes" class="d-flex flex-column gap-2">
                                    <!-- Checkboxes preenchidos via JS -->
                                </div>
                            </form>
                        </div>
                        <div class="modal-footer bg-light">
                            <button type="button" class="btn btn-secondary fw-bold px-4" data-bs-dismiss="modal">Cancelar</button>
                            <button type="button" class="btn btn-primary fw-bold px-4" id="btnConfirmarSelecaoVitimas">Confirmar e Gerar</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ✅ MODAL DE SELEÇÃO PARA CONFRONTAÇÃO PAPILOSCÓPICA -->
            <div class="modal fade" id="modalSelecaoConfrontacao" tabindex="-1" aria-labelledby="modalSelecaoConfrontacaoLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content border-0 shadow-lg">
                        <div class="modal-header bg-primary text-white">
                            <h5 class="modal-title fw-bold" id="modalSelecaoConfrontacaoLabel">
                                <i class="bi bi-person-lines-fill me-2"></i>
                                Autores e Vítimas
                            </h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body p-4">
                            <p class="mb-3 text-muted">Selecione quais <strong>Autores</strong> e <strong>Vítimas</strong> constarão no ofício:</p>
                            <form id="formSelecaoConfrontacao">
                                <h6 class="fw-bold mt-2 mb-2 text-primary border-bottom pb-1">Autores/Suspeitos</h6>
                                <div id="listaAutoresConfrontacao" class="d-flex flex-column gap-2 mb-4">
                                    <!-- Checkboxes preenchidos via JS -->
                                </div>
                                <h6 class="fw-bold mb-2 text-danger border-bottom pb-1">Vítimas</h6>
                                <div id="listaVitimasConfrontacao" class="d-flex flex-column gap-2">
                                    <!-- Checkboxes preenchidos via JS -->
                                </div>
                            </form>
                        </div>
                        <div class="modal-footer bg-light">
                            <button type="button" class="btn btn-secondary fw-bold px-4" data-bs-dismiss="modal">Cancelar</button>
                            <button type="button" class="btn btn-primary fw-bold px-4" id="btnConfirmarSelecaoConfrontacao">Confirmar e Gerar</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ✅ MODAL DE SELEÇÃO PARA ENTORPECENTES -->
            <div class="modal fade" id="modalSelecaoEntorpecentes" tabindex="-1" aria-labelledby="modalSelecaoEntorpecentesLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content border-0 shadow-lg">
                        <div class="modal-header bg-success text-white">
                            <h5 class="modal-title fw-bold" id="modalSelecaoEntorpecentesLabel">
                                <i class="bi bi-capsule-pill me-2"></i>
                                Seleção de Entorpecentes
                            </h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body p-4">
                            <p class="mb-3 text-muted">Selecione quais <strong>substâncias análogas</strong> foram apreendidas e insira as respectivas quantidades:</p>
                            <form id="formSelecaoEntorpecentes">
                                <div class="d-flex flex-column gap-3 mb-4">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="form-check mb-0" style="min-width: 130px;">
                                            <input class="form-check-input entorpecente-checkbox" type="checkbox" value="MACONHA" id="chkMaconha" style="transform: scale(1.3); margin-right: 8px;">
                                            <label class="form-check-label fs-6 fw-bold" for="chkMaconha">MACONHA</label>
                                        </div>
                                        <input type="text" class="form-control form-control-sm qtd-input w-100" id="qtdMaconha" placeholder="Qtd. (ex: 15, 2.5)" disabled>
                                    </div>
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="form-check mb-0" style="min-width: 130px;">
                                            <input class="form-check-input entorpecente-checkbox" type="checkbox" value="COCAÍNA" id="chkCocaina" style="transform: scale(1.3); margin-right: 8px;">
                                            <label class="form-check-label fs-6 fw-bold" for="chkCocaina">COCAÍNA</label>
                                        </div>
                                        <input type="text" class="form-control form-control-sm qtd-input w-100" id="qtdCocaina" placeholder="Qtd. (ex: 15, 2.5)" disabled>
                                    </div>
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="form-check mb-0" style="min-width: 130px;">
                                            <input class="form-check-input entorpecente-checkbox" type="checkbox" value="CRACK" id="chkCrack" style="transform: scale(1.3); margin-right: 8px;">
                                            <label class="form-check-label fs-6 fw-bold" for="chkCrack">CRACK</label>
                                        </div>
                                        <input type="text" class="form-control form-control-sm qtd-input w-50" id="qtdCrackPedras" placeholder="Qtd. pedras (ex: 12)" disabled>
                                        <input type="text" class="form-control form-control-sm qtd-input w-50" id="qtdCrackPeso" placeholder="Peso (ex: 5g)" disabled>
                                    </div>
                                    
                                    <hr class="mt-2 mb-2">
                                    
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="chkOutrasDrogas" style="transform: scale(1.3); margin-right: 8px;">
                                        <label class="form-check-label fs-6 fw-bold" for="chkOutrasDrogas">OUTRAS (Especificar):</label>
                                    </div>
                                    <div class="d-flex gap-2 mt-1">
                                        <input type="text" class="form-control flex-grow-1" id="inputOutrasDrogas" placeholder="Ex: HAXIXE, LSD, MDMA, SKUNK..." disabled>
                                        <input type="text" class="form-control w-25" id="qtdOutras" placeholder="Qtd..." disabled>
                                    </div>
                                    
                                    <hr class="mt-3 mb-2" id="hrAutuadosEntorpecentes">
                                    
                                    <div class="form-group mt-2" id="grupoAutuadosEntorpecentes">
                                        <label class="fw-bold mb-2 text-primary"><i class="bi bi-people-fill me-1"></i> Autuado(s) / Envolvido(s) para a Perícia Definitiva:</label>
                                        
                                        <!-- Container para checkboxes dinâmicos -->
                                        <div id="containerCheckboxesAutoresEntorpecentes" class="mb-3 d-flex flex-column gap-2 ms-1">
                                            <!-- Checkboxes injetados pelo JS -->
                                        </div>

                                        <input type="text" class="form-control border-primary" id="inputAutuadosManuais" placeholder="Adicionar manualmente (Ex: João da Silva)">
                                        <small class="text-muted"><i class="bi bi-info-circle me-1"></i>Selecione os envolvidos ou digite manualmente (opcional).</small>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="modal-footer bg-light">
                            <button type="button" class="btn btn-secondary fw-bold px-4" data-bs-dismiss="modal">Cancelar</button>
                            <button type="button" class="btn btn-success fw-bold px-4" id="btnConfirmarSelecaoEntorpecentes">Confirmar e Gerar</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ✅ MODAL PARA PERÍCIA DE ARROMBAMENTO -->
            <div class="modal fade" id="modalArrombamento" tabindex="-1" aria-labelledby="modalArrombamentoLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content border-0 shadow-lg">
                        <div class="modal-header bg-dark text-white">
                            <h5 class="modal-title fw-bold" id="modalArrombamentoLabel">
                                <i class="bi bi-door-open-fill me-2"></i>
                                Perícia de Arrombamento
                            </h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body p-4">
                            <p class="mb-3 text-muted">Confirme o local exato onde ocorreu o arrombamento para gerar o laudo e a portaria:</p>
                            <form id="formArrombamento">
                                <div class="mb-3">
                                    <label for="inputLocalArrombamento" class="form-label fw-bold text-primary">Local do Fato / Arrombamento:</label>
                                    <input type="text" class="form-control border-primary" id="inputLocalArrombamento" placeholder="Ex: Rua das Flores, 123, Centro">
                                    <small class="text-muted"><i class="bi bi-info-circle me-1"></i>O endereço puxado do BOE pode ser ajustado se necessário.</small>
                                </div>
                            </form>
                        </div>
                        <div class="modal-footer bg-light">
                            <button type="button" class="btn btn-secondary fw-bold px-4" data-bs-dismiss="modal">Cancelar</button>
                            <button type="button" class="btn btn-success fw-bold px-4" id="btnConfirmarArrombamento">Confirmar e Gerar</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ✅ MODAL PARA OFÍCIO DE PRONTUÁRIO HOSPITALAR -->
            <div class="modal fade" id="modalProntuarioHospitalar" tabindex="-1" aria-labelledby="modalProntuarioHospitalarLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content border-0 shadow-lg">
                        <div class="modal-header bg-danger text-white">
                            <h5 class="modal-title fw-bold" id="modalProntuarioHospitalarLabel">
                                <i class="bi bi-hospital me-2"></i>
                                Ofício de Prontuário Hospitalar
                            </h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body p-4">
                            <p class="mb-3 text-muted">Preencha os dados necessários para gerar o ofício de requisição médica:</p>
                            <form id="formProntuarioHospitalar">
                                <div class="mb-3">
                                    <label for="inputHospitalNome" class="form-label fw-bold text-primary">Nome do Hospital/Maternidade:</label>
                                    <input type="text" class="form-control border-primary" id="inputHospitalNome" placeholder="Ex: Hospital Regional...">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-bold text-primary">Vítima Atendida:</label>
                                    <div id="containerRadiosVitimasProntuario" class="d-flex flex-column gap-2 mb-2 px-2">
                                        <!-- Radios gerados via JS -->
                                    </div>
                                    <input type="text" class="form-control border-secondary" id="inputVitimaManualProntuario" placeholder="Ou digite o nome manualmente se não estiver na lista">
                                </div>
                                <div class="mb-3">
                                    <label for="inputMotivoInternamento" class="form-label fw-bold text-primary">Motivo do Atendimento (Fato):</label>
                                    <input type="text" class="form-control border-primary" id="inputMotivoInternamento" placeholder="Ex: disparos de arma de fogo, acidente de trânsito...">
                                </div>
                            </form>
                        </div>
                        <div class="modal-footer bg-light">
                            <button type="button" class="btn btn-secondary fw-bold px-4" data-bs-dismiss="modal">Cancelar</button>
                            <button type="button" class="btn btn-success fw-bold px-4" id="btnConfirmarProntuarioHospitalar">Confirmar e Gerar</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ✅ MODAL PARA PERÍCIA DOCUMENTOSCÓPICA -->
            <div class="modal fade" id="modalDocumentoscopica" tabindex="-1" aria-labelledby="modalDocumentoscopicaLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content border-0 shadow-lg">
                        <div class="modal-header bg-info text-white">
                            <h5 class="modal-title fw-bold" id="modalDocumentoscopicaLabel">
                                <i class="bi bi-search me-2"></i>
                                Perícia Documentoscópica
                            </h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body p-4">
                            <p class="mb-3 text-muted">Informe os detalhes para encaminhamento ao Instituto de Criminalística:</p>
                            <form id="formDocumentoscopica">
                                <div class="mb-3">
                                    <label class="form-label fw-bold text-primary">Autor / Investigado:</label>
                                    <div id="containerRadiosAutoresDoc" class="d-flex flex-column gap-2 mb-2 px-2">
                                        <!-- Radios gerados via JS -->
                                    </div>
                                    <input type="text" class="form-control border-secondary" id="inputAutorManualDoc" placeholder="Ou digite o nome manualmente se não estiver na lista">
                                </div>
                                <div class="mb-3">
                                    <label for="inputDocumentosPericiados" class="form-label fw-bold text-primary">Documentos a serem periciados:</label>
                                    <textarea class="form-control border-primary" id="inputDocumentosPericiados" rows="3" placeholder="Ex: 01 (um) atestado médico em nome de Fulano e o livro de registro do Hospital X"></textarea>
                                </div>
                            </form>
                        </div>
                        <div class="modal-footer bg-light">
                            <button type="button" class="btn btn-secondary fw-bold px-4" data-bs-dismiss="modal">Cancelar</button>
                            <button type="button" class="btn btn-success fw-bold px-4" id="btnConfirmarDocumentoscopica">Confirmar e Gerar</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ✅ MODAL PARA PERÍCIA EM IMÓVEL/LOCAL (LUMINOL) -->
            <div class="modal fade" id="modalPericiaLocal" tabindex="-1" aria-labelledby="modalPericiaLocalLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content border-0 shadow-lg">
                        <div class="modal-header bg-dark text-white">
                            <h5 class="modal-title fw-bold" id="modalPericiaLocalLabel">
                                <i class="bi bi-house-door-fill me-2"></i>
                                Perícia em Imóvel/Local (Luminol)
                            </h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body p-4">
                            <p class="mb-3 text-muted">Informe os detalhes para solicitar a perícia de local:</p>
                            <form id="formPericiaLocal">
                                <div class="mb-3">
                                    <label for="inputEnderecoImovel" class="form-label fw-bold text-primary">Endereço do Imóvel / Local:</label>
                                    <input type="text" class="form-control border-primary" id="inputEnderecoImovel" placeholder="Ex: Rua das Flores, 123, Centro">
                                </div>
                                <div class="mb-3">
                                    <label for="inputRelatoFatoLocal" class="form-label fw-bold text-primary">Relato do Fato a Investigar:</label>
                                    <textarea class="form-control border-primary" id="inputRelatoFatoLocal" rows="3" placeholder="Ex: a pessoa de João da Silva encontra-se desaparecida desde o dia 10..."></textarea>
                                </div>
                            </form>
                        </div>
                        <div class="modal-footer bg-light">
                            <button type="button" class="btn btn-secondary fw-bold px-4" data-bs-dismiss="modal">Cancelar</button>
                            <button type="button" class="btn btn-success fw-bold px-4" id="btnConfirmarPericiaLocal">Confirmar e Gerar</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ✅ MODAL PARA PERÍCIA DE INFORMÁTICA -->
            <div class="modal fade" id="modalPericiaInformatica" tabindex="-1" aria-labelledby="modalPericiaInformaticaLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content border-0 shadow-lg">
                        <div class="modal-header bg-secondary text-white">
                            <h5 class="modal-title fw-bold" id="modalPericiaInformaticaLabel">
                                <i class="bi bi-laptop me-2"></i>
                                Perícia de Informática (Extração)
                            </h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body p-4">
                            <p class="mb-3 text-muted">Informe os detalhes para solicitar a perícia e extração de dados:</p>
                            <form id="formPericiaInformatica">
                                <div class="mb-3">
                                    <label for="inputAparelhosApreendidos" class="form-label fw-bold text-primary">Aparelhos/Objetos Apreendidos:</label>
                                    <input type="text" class="form-control border-primary" id="inputAparelhosApreendidos" placeholder="Ex: 01 aparelho celular marca Motorola, cor preta...">
                                </div>
                                <div class="mb-3">
                                    <label for="inputObjetivoExtracao" class="form-label fw-bold text-primary">O que deve ser extraído/periciado?</label>
                                    <textarea class="form-control border-primary" id="inputObjetivoExtracao" rows="3" placeholder="Ex: conversas de WhatsApp entre A e B, fotos da galeria, etc."></textarea>
                                </div>
                            </form>
                        </div>
                        <div class="modal-footer bg-light">
                            <button type="button" class="btn btn-secondary fw-bold px-4" data-bs-dismiss="modal">Cancelar</button>
                            <button type="button" class="btn btn-success fw-bold px-4" id="btnConfirmarPericiaInformatica">Confirmar e Gerar</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ✅ MODAL PARA TERMO DE AUTORIZAÇÃO DE EXTRAÇÃO DE DADOS -->
            <div class="modal fade" id="modalTermoAutorizacao" tabindex="-1" aria-labelledby="modalTermoAutorizacaoLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content border-0 shadow-lg">
                        <div class="modal-header bg-warning text-dark">
                            <h5 class="modal-title fw-bold" id="modalTermoAutorizacaoLabel">
                                <i class="bi bi-file-earmark-lock2-fill me-2"></i>
                                Termo de Autorização (Extração de Dados)
                            </h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body p-4">
                            <p class="mb-3 text-muted">Selecione quem está autorizando e informe o dispositivo:</p>
                            <form id="formTermoAutorizacao">
                                <div class="mb-3">
                                    <label for="selectPessoaAutorizadora" class="form-label fw-bold text-dark">Pessoa que Autoriza (Envolvidos no B.O):</label>
                                    <select class="form-select border-warning" id="selectPessoaAutorizadora">
                                        <option value="" selected disabled>Selecione um envolvido...</option>
                                        <!-- Preenchido dinamicamente pelo JS com base nas vítimas, testemunhas, autores, condutor -->
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="inputDispositivoEletronico" class="form-label fw-bold text-dark">Dispositivo Eletrônico / Conta:</label>
                                    <textarea class="form-control border-warning" id="inputDispositivoEletronico" rows="2" placeholder="Ex: Aparelho celular Motorola, cor preta, nº (81) 99999-9999"></textarea>
                                </div>
                            </form>
                        </div>
                        <div class="modal-footer bg-light">
                            <button type="button" class="btn btn-secondary fw-bold px-4" data-bs-dismiss="modal">Cancelar</button>
                            <button type="button" class="btn btn-success fw-bold px-4" id="btnConfirmarTermoAutorizacao">Confirmar e Gerar</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ✅ MODAL PARA OFÍCIO DE COMUNICAÇÃO A ADVOGADO -->
            <div class="modal fade" id="modalComunicaAdvogado" tabindex="-1" aria-labelledby="modalComunicaAdvogadoLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content border-0 shadow-lg">
                        <div class="modal-header bg-dark text-white">
                            <h5 class="modal-title fw-bold" id="modalComunicaAdvogadoLabel">
                                <i class="bi bi-briefcase-fill me-2"></i>
                                Ofício de Comunicação a Advogado
                            </h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body p-4">
                            <form id="formComunicaAdvogado">
                                <div class="mb-3">
                                    <label for="inputNomeAdvogado" class="form-label fw-bold text-dark">Nome do Advogado(a) / OAB:</label>
                                    <input type="text" class="form-control" id="inputNomeAdvogado" placeholder="Ex: Dr. Fulano de Tal - OAB/PE 12345">
                                </div>
                                <div class="mb-3">
                                    <label for="inputCidadeAdvogado" class="form-label fw-bold text-dark">Cidade/UF do Escritório:</label>
                                    <input type="text" class="form-control" id="inputCidadeAdvogado" placeholder="Ex: Recife - PE">
                                </div>
                                <hr>
                                <div class="mb-3">
                                    <label for="selectAtoProcessual" class="form-label fw-bold text-dark">Ato a ser acompanhado:</label>
                                    <select class="form-select" id="selectAtoProcessual">
                                        <option value="" selected disabled>Selecione o Ato...</option>
                                        <option value="INQUIRIÇÃO">Inquirição</option>
                                        <option value="REINQUIRIÇÃO">Reinquirição</option>
                                        <option value="REPRODUÇÃO SIMULADA DOS FATOS">Reprodução Simulada dos Fatos</option>
                                        <option value="OITIVA">Oitiva</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="selectClienteAdvogado" class="form-label fw-bold text-dark">Nome do Cliente (Envolvido):</label>
                                    <select class="form-select" id="selectClienteAdvogado">
                                        <option value="" selected disabled>Selecione o Cliente...</option>
                                        <!-- Preenchido dinamicamente pelo JS -->
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="inputDataHoraAto" class="form-label fw-bold text-dark">Data e Hora do Ato:</label>
                                    <input type="text" class="form-control" id="inputDataHoraAto" placeholder="Ex: 17 de maio de 2024 às 10:00h">
                                </div>
                            </form>
                        </div>
                        <div class="modal-footer bg-light">
                            <button type="button" class="btn btn-secondary fw-bold px-4" data-bs-dismiss="modal">Cancelar</button>
                            <button type="button" class="btn btn-success fw-bold px-4" id="btnConfirmarComunicaAdvogado">Confirmar e Gerar</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ✅ MODAL PARA OFÍCIO DE ENCAMINHAR VEÍCULO CIRETRAN -->
            <div class="modal fade" id="modalEncaminharVeiculo" tabindex="-1" aria-labelledby="modalEncaminharVeiculoLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content border-0 shadow-lg">
                        <div class="modal-header bg-primary text-white">
                            <h5 class="modal-title fw-bold" id="modalEncaminharVeiculoLabel">
                                <i class="bi bi-car-front-fill me-2"></i>
                                Ofício de Encaminhamento de Veículo (CIRETRAN)
                            </h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body p-4">
                            <form id="formEncaminharVeiculo">
                                <div class="mb-3">
                                    <label for="inputCiretranDestino" class="form-label fw-bold text-primary">CIRETRAN de Destino:</label>
                                    <input type="text" class="form-control border-primary" id="inputCiretranDestino" placeholder="Ex: 24ª CIRETRAN - PE">
                                </div>
                                <div class="mb-3">
                                    <label for="inputDadosVeiculoCiretran" class="form-label fw-bold text-primary">Dados do Veículo:</label>
                                    <textarea class="form-control border-primary" id="inputDadosVeiculoCiretran" rows="3" placeholder="Ex: UMA (01) MOTOCICLETA, HONDA CG 150 FAN, NA COR CINZA, CHASSI: PINADO, PLACA AFIXADA KHU-1643..."></textarea>
                                </div>
                                <div class="mb-3">
                                    <label for="inputJustificativaCiretran" class="form-label fw-bold text-primary">Justificativa / Contexto (opcional):</label>
                                    <textarea class="form-control border-primary" id="inputJustificativaCiretran" rows="3" placeholder="Ex: fora encontrada por policiais militares, onde na ocasião estava sendo pilotada pela pessoa de JOSÉ..."></textarea>
                                </div>
                            </form>
                        </div>
                        <div class="modal-footer bg-light">
                            <button type="button" class="btn btn-secondary fw-bold px-4" data-bs-dismiss="modal">Cancelar</button>
                            <button type="button" class="btn btn-success fw-bold px-4" id="btnConfirmarEncaminharVeiculo">Confirmar e Gerar</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ✅ MODAL PARA CERTIDAO DE MIDIAS EM NUVEM -->
            <div class="modal fade" id="modalCertidaoMidiasDrive" tabindex="-1" aria-labelledby="modalCertidaoMidiasDriveLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content border-0 shadow-lg">
                        <div class="modal-header bg-info text-dark">
                            <h5 class="modal-title fw-bold" id="modalCertidaoMidiasDriveLabel">
                                <i class="bi bi-cloud-arrow-down-fill me-2"></i>
                                Certidão de Mídias em Nuvem (Drive)
                            </h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body p-4">
                            <form id="formCertidaoMidiasDrive">
                                <div class="mb-3">
                                    <label for="inputDescricaoMidias" class="form-label fw-bold text-dark">Descrição das Mídias/Vídeos:</label>
                                    <textarea class="form-control border-info" id="inputDescricaoMidias" rows="3" placeholder="Ex: as mídias/vídeos captados pelo sistema de videomonitoramento, os quais registram os fatos relacionados à presente investigação..."></textarea>
                                    
                                    <!-- Sugestões Rápidas (Dropdowns) -->
                                    <div class="mt-2 d-flex flex-wrap gap-2">
                                        <!-- Botão Locais Comuns -->
                                        <div class="dropdown">
                                            <button class="btn btn-sm btn-outline-info text-dark dropdown-toggle fw-bold border-info" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                <i class="bi bi-building"></i> Locais Comuns
                                            </button>
                                            <ul class="dropdown-menu shadow-sm border-info">
                                                <li><a class="dropdown-item" href="#" onclick="document.getElementById('inputDescricaoMidias').value='as mídias/vídeos captados pelo sistema de videomonitoramento do estabelecimento comercial, os quais registram os fatos'">🏢 Comércio</a></li>
                                                <li><a class="dropdown-item" href="#" onclick="document.getElementById('inputDescricaoMidias').value='as imagens captadas pelo sistema de segurança da residência particular, as quais flagram a ação criminosa'">🏠 Residência</a></li>
                                                <li><a class="dropdown-item" href="#" onclick="document.getElementById('inputDescricaoMidias').value='as gravações do circuito interno de câmeras da agência bancária'">🏦 Banco</a></li>
                                                <li><a class="dropdown-item" href="#" onclick="document.getElementById('inputDescricaoMidias').value='os arquivos de vídeo registrados pelas câmeras de segurança do hospital/unidade de saúde'">🏥 Hospital</a></li>
                                                <li><a class="dropdown-item" href="#" onclick="document.getElementById('inputDescricaoMidias').value='os vídeos capturados pelo sistema de monitoramento da instituição de ensino / escola'">🏫 Escola</a></li>
                                            </ul>
                                        </div>

                                        <!-- Botão Vítimas (Oculto por padrão, ativado pelo JS) -->
                                        <div class="dropdown" id="dropdownVitimasContainer" style="display:none;">
                                            <button class="btn btn-sm btn-outline-success dropdown-toggle fw-bold" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                <i class="bi bi-person-heart"></i> Fornecido por Vítima
                                            </button>
                                            <ul class="dropdown-menu shadow-sm border-success" id="listaDropdownVitimas">
                                            </ul>
                                        </div>

                                        <!-- Botão Testemunhas (Oculto por padrão, ativado pelo JS) -->
                                        <div class="dropdown" id="dropdownTestemunhasContainer" style="display:none;">
                                            <button class="btn btn-sm btn-outline-warning text-dark dropdown-toggle fw-bold border-warning" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                <i class="bi bi-people-fill"></i> Fornecido por Testemunha
                                            </button>
                                            <ul class="dropdown-menu shadow-sm border-warning" id="listaDropdownTestemunhas">
                                            </ul>
                                        </div>

                                        <!-- Botão Solto WhatsApp -->
                                        <button class="btn btn-sm btn-outline-secondary fw-bold" type="button" onclick="document.getElementById('inputDescricaoMidias').value='os arquivos de mídia (vídeos/fotos) recebidos via aplicativo de mensagens e extraídos de dispositivo móvel'">
                                            <i class="bi bi-whatsapp text-success"></i> WhatsApp
                                        </button>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label for="inputLinkDrive" class="form-label fw-bold text-dark">Link de Acesso (Drive / Expresso):</label>
                                    <input type="url" class="form-control border-info" id="inputLinkDrive" placeholder="Ex: https://drive.expresso.pe.gov.br/s/abcd123">
                                    <div class="form-text">O sistema irá gerar um QR Code automaticamente a partir deste link.</div>
                                </div>
                            </form>
                        </div>
                        <div class="modal-footer bg-light">
                            <button type="button" class="btn btn-secondary fw-bold px-4" data-bs-dismiss="modal">Cancelar</button>
                            <button type="button" class="btn btn-success fw-bold px-4" id="btnConfirmarCertidaoMidiasDrive">Confirmar e Gerar</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ✅ MODAL PARA CI DE REMESSA DE PROCEDIMENTOS -->
            <div class="modal fade" id="modalCIRemessaProcedimentos" tabindex="-1" aria-labelledby="modalCIRemessaProcedimentosLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content border-0 shadow-lg">
                        <div class="modal-header bg-dark text-white">
                            <h5 class="modal-title fw-bold" id="modalCIRemessaProcedimentosLabel">
                                <i class="bi bi-folder-symlink-fill me-2"></i>
                                C.I. de Remessa de Procedimentos
                            </h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body p-4">
                            <form id="formCIRemessaProcedimentos">
                                <div class="mb-3">
                                    <label for="inputCIDestinatario" class="form-label fw-bold text-dark">Destinatário da C.I.:</label>
                                    <input type="text" class="form-control" id="inputCIDestinatario" placeholder="Ex: GESTOR(A) DA 20ª DESEC – AFOGADOS DA INGAZEIRA" value="GESTOR(A) DA 20ª DESEC – AFOGADOS DA INGAZEIRA">
                                </div>
                                <div class="row">
                                    <div class="col-md-12 mb-3">
                                        <label for="selectCITipoProc" class="form-label fw-bold text-dark">Tipo de Procedimento:</label>
                                        <select class="form-select" id="selectCITipoProc">
                                            <option value="AUTO DE PRISÃO EM FLAGRANTE DELITO (APFD)" selected>APFD</option>
                                            <option value="TERMO CIRCUNSTANCIADO DE OCORRÊNCIA (TCO)">TCO</option>
                                            <option value="BOLETIM DE OCORRÊNCIA CIRCUNSTANCIADO (BOC)">BOC</option>
                                            <option value="PORTARIA (INQUÉRITO POLICIAL)">Inquérito (Portaria)</option>
                                            <option value="PROCEDIMENTO POLICIAL">Outro</option>
                                        </select>
                                    </div>
                                </div>
                                <hr>
                                <div class="form-check form-switch mb-3">
                                    <input class="form-check-input" type="checkbox" id="checkCIFianca" role="switch">
                                    <label class="form-check-label fw-bold text-dark" for="checkCIFianca">Houve pagamento de Fiança?</label>
                                </div>
                                <div id="containerCIFianca" style="display: none;">
                                    <div class="row">
                                        <div class="col-md-4 mb-3">
                                            <label for="inputCIFiancaValor" class="form-label fw-bold text-dark">Valor (R$):</label>
                                            <input type="text" class="form-control" id="inputCIFiancaValor" placeholder="Ex: 1.412,00">
                                        </div>
                                        <div class="col-md-8 mb-3">
                                            <label for="inputCIFiancaExtenso" class="form-label fw-bold text-dark">Valor por Extenso:</label>
                                            <input type="text" class="form-control" id="inputCIFiancaExtenso" placeholder="Ex: mil, quatrocentos e doze reais">
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="modal-footer bg-light">
                            <button type="button" class="btn btn-secondary fw-bold px-4" data-bs-dismiss="modal">Cancelar</button>
                            <button type="button" class="btn btn-success fw-bold px-4" id="btnConfirmarCIRemessaProcedimentos">Confirmar e Gerar</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ✅ MODAL PARA CI DE REMESSA DE OBJETOS E DOCUMENTOS -->
            <div class="modal fade" id="modalCIRemessaObjetosDocumentos" tabindex="-1" aria-labelledby="modalCIRemessaObjetosDocumentosLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-lg">
                    <div class="modal-content border-0 shadow-lg">
                        <div class="modal-header bg-dark text-white">
                            <h5 class="modal-title fw-bold" id="modalCIRemessaObjetosDocumentosLabel">
                                <i class="bi bi-box-seam-fill me-2"></i>
                                C.I. de Remessa de Objetos / Documentos
                            </h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body p-4">
                            <form id="formCIRemessaObjetosDocumentos">
                                <div class="row">
                                    <div class="col-md-8 mb-3">
                                        <label for="inputCIDestinatarioRemessa" class="form-label fw-bold text-dark">Destinatário da C.I.:</label>
                                        <input type="text" class="form-control" id="inputCIDestinatarioRemessa" placeholder="Ex: GESTOR(A) DA 20ª DESEC – AFOGADOS DA INGAZEIRA" value="GESTOR(A) DA 20ª DESEC – AFOGADOS DA INGAZEIRA">
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label for="selectCITipoRemessa" class="form-label fw-bold text-dark">O que será enviado?</label>
                                        <select class="form-select" id="selectCITipoRemessa">
                                            <option value="OBJETOS" selected>Objetos / Apreensões</option>
                                            <option value="DOCUMENTOS">Documentos</option>
                                        </select>
                                    </div>
                                </div>
                                <div id="containerRemessaObjetos">
                                    <div class="mb-3">
                                        <label for="selectCITipoProcRemessa" class="form-label fw-bold text-dark">Procedimento Referente aos Objetos:</label>
                                        <select class="form-select" id="selectCITipoProcRemessa">
                                            <option value="AUTO DE PRISÃO EM FLAGRANTE DELITO (APFD)" selected>APFD</option>
                                            <option value="TERMO CIRCUNSTANCIADO DE OCORRÊNCIA (TCO)">TCO</option>
                                            <option value="BOLETIM DE OCORRÊNCIA CIRCUNSTANCIADO (BOC)">BOC</option>
                                            <option value="PORTARIA (INQUÉRITO POLICIAL)">Inquérito (Portaria)</option>
                                            <option value="PROCEDIMENTO POLICIAL">Outro</option>
                                        </select>
                                    </div>
                                </div>
                                <div id="containerRemessaDocumentos" style="display: none;">
                                    <div class="mb-3">
                                        <label for="inputCIOrigemDocs" class="form-label fw-bold text-dark">Documentos foram enviados a esta delegacia por quem?</label>
                                        <input type="text" class="form-control" id="inputCIOrigemDocs" placeholder="Ex: Polícia Militar, Justiça Eleitoral, etc...">
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label for="inputCIListaItens" class="form-label fw-bold text-dark">Lista de Itens (Objetos ou Documentos):</label>
                                    <textarea class="form-control" id="inputCIListaItens" rows="4" placeholder="Ex:&#10;- 01 (um) Aparelho Celular marca Samsung...&#10;- 01 (um) Revólver calibre 38..."></textarea>
                                </div>
                            </form>
                        </div>
                        <div class="modal-footer bg-light">
                            <button type="button" class="btn btn-secondary fw-bold px-4" data-bs-dismiss="modal">Cancelar</button>
                            <button type="button" class="btn btn-success fw-bold px-4" id="btnConfirmarCIRemessaObjetosDocumentos">Confirmar e Gerar</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ✅ MODAL PARA CI ADMINISTRATIVA / GENÉRICA -->
            <div class="modal fade" id="modalCIGenerica" tabindex="-1" aria-labelledby="modalCIGenericaLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header text-white" style="background-color: #2c3e50;">
                            <h5 class="modal-title" id="modalCIGenericaLabel">
                                <i class="fas fa-file-alt me-2"></i> C.I. Administrativa / Genérica
                            </h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body bg-light">
                            <div class="card border-0 shadow-sm">
                                <div class="card-body p-4">
                                    <div class="row">
                                        <div class="col-md-12 mb-3">
                                            <label for="inputCIGenericaDestinatario" class="form-label fw-bold text-dark">Destinatário da C.I.:</label>
                                            <input type="text" class="form-control" id="inputCIGenericaDestinatario" placeholder="Ex: GESTOR(A) DA 20ª DESEC – AFOGADOS DA INGAZEIRA" value="GESTOR(A) DA 20ª DESEC – AFOGADOS DA INGAZEIRA">
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-12 mb-3">
                                            <label for="inputCIGenericaAssunto" class="form-label fw-bold text-dark">Assunto (Opcional):</label>
                                            <input type="text" class="form-control" id="inputCIGenericaAssunto" placeholder="Ex: Comunicação de Fato, Solicitação de Férias, etc.">
                                            <div class="mt-2">
                                                <span class="badge bg-secondary cursor-pointer me-1" onclick="$('#inputCIGenericaAssunto').val('COMUNICAÇÃO DE LOCAL DE CRIME')">Comunicação de Local de Crime</span>
                                                <span class="badge bg-secondary cursor-pointer me-1" onclick="$('#inputCIGenericaAssunto').val('ENTREGA DE OBJETO APREENDIDO')">Entrega de Objeto</span>
                                                <span class="badge bg-secondary cursor-pointer me-1" onclick="$('#inputCIGenericaAssunto').val('SOLICITAÇÃO DE MANUTENÇÃO')">Manutenção</span>
                                                <span class="badge bg-secondary cursor-pointer me-1" onclick="$('#inputCIGenericaAssunto').val('COMUNICAÇÃO DE AFASTAMENTO')">Afastamento</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-12 mb-3">
                                            <label for="inputCIGenericaCorpo" class="form-label fw-bold text-dark">Texto Base (Início do documento):</label>
                                            <textarea class="form-control" id="inputCIGenericaCorpo" rows="4">Cumprimentando-o(a) cordialmente, sirvo-me do presente para informar/solicitar que...</textarea>
                                            <small class="text-muted">Você poderá formatar todo o texto no editor profissional logo em seguida.</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer bg-light border-top-0">
                            <button type="button" class="btn btn-secondary px-4 fw-bold" data-bs-dismiss="modal">Cancelar</button>
                            <button type="button" class="btn btn-success px-4 fw-bold" id="btnConfirmarCIGenerica">Confirmar e Gerar</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ✅ MODAL PARA CI DE ENCAMINHAMENTO AO IITB -->
            <div class="modal fade" id="modalCIEncaminhamentoIITB" tabindex="-1" aria-labelledby="modalCIEncaminhamentoIITBLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header text-white" style="background-color: #2c3e50;">
                            <h5 class="modal-title" id="modalCIEncaminhamentoIITBLabel">
                                <i class="fas fa-fingerprint me-2"></i> C.I. de Encaminhamento ao IITB
                            </h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body bg-light">
                            <div class="card border-0 shadow-sm mb-3">
                                <div class="card-header bg-white border-bottom-0 pt-3 pb-0">
                                    <h6 class="mb-0 fw-bold text-dark"><i class="fas fa-user-check me-2 text-primary"></i>Selecione a pessoa a ser encaminhada:</h6>
                                </div>
                                <div class="card-body">
                                    <div id="containerRadiosPessoasIITB" class="row">
                                        <!-- Radios preenchidos dinamicamente pelo JS -->
                                    </div>
                                    <hr>
                                    <div class="mt-3">
                                        <label for="inputPessoaManualIITB" class="form-label fw-bold text-dark">Ou digite o nome manualmente (se não estiver listado):</label>
                                        <input type="text" class="form-control" id="inputPessoaManualIITB" placeholder="Nome completo da pessoa...">
                                    </div>
                                </div>
                            </div>
                            <div class="card border-0 shadow-sm">
                                <div class="card-body">
                                    <label for="inputQualificacaoIITB" class="form-label fw-bold text-dark">Qualificação (Opcional):</label>
                                    <input type="text" class="form-control" id="inputQualificacaoIITB" placeholder="Ex: brasileiro, solteiro, RG nº..., nascido aos...">
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer bg-light border-top-0">
                            <button type="button" class="btn btn-secondary px-4 fw-bold" data-bs-dismiss="modal">Cancelar</button>
                            <button type="button" class="btn btn-success px-4 fw-bold" id="btnConfirmarCIEncaminhamentoIITB">Confirmar e Gerar</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ✅ MODAL PARA OFÍCIO BANCO / INSTITUIÇÃO FINANCEIRA -->
            <div class="modal fade" id="modalOficioBanco" tabindex="-1" aria-labelledby="modalOficioBancoLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header text-white" style="background-color: #2c3e50;">
                            <h5 class="modal-title" id="modalOficioBancoLabel">
                                <i class="fas fa-university me-2"></i> Ofício para Instituição Financeira / Banco
                            </h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body bg-light">
                            <div class="card border-0 shadow-sm">
                                <div class="card-body p-4">
                                    <div class="row">
                                        <div class="col-md-8 mb-3">
                                            <label for="selectBancoNome" class="form-label fw-bold text-dark">Banco / Instituição Financeira:</label>
                                            <select class="form-select" id="selectBancoNome">
                                                <option value="BANCO DO BRASIL" selected>Banco do Brasil</option>
                                                <option value="CAIXA ECONÔMICA FEDERAL">Caixa Econômica Federal</option>
                                                <option value="BRADESCO">Bradesco</option>
                                                <option value="ITAÚ">Itaú</option>
                                                <option value="SANTANDER">Santander</option>
                                                <option value="SICREDI">Sicredi</option>
                                                <option value="SICOOB">Sicoob</option>
                                                <option value="BANCO DO NORDESTE (BNB)">Banco do Nordeste (BNB)</option>
                                                <option value="OUTRO">Outro (Digitar manualmente no editor)</option>
                                            </select>
                                        </div>
                                        <div class="col-md-4 mb-3">
                                            <label for="inputBancoAgencia" class="form-label fw-bold text-dark">Agência:</label>
                                            <input type="text" class="form-control" id="inputBancoAgencia" placeholder="Ex: Afogados da Ingazeira">
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-12 mb-3">
                                            <label class="form-label fw-bold text-dark d-block">Tipo de Solicitação:</label>
                                            
                                            <div class="form-check form-check-inline mt-2">
                                                <input class="form-check-input" type="radio" name="radioBancoTipoSolicitacao" id="radioBancoImagens" value="IMAGENS" checked>
                                                <label class="form-check-label fw-bold" for="radioBancoImagens">Imagens de Câmeras (CFTV)</label>
                                            </div>
                                            <div class="form-check form-check-inline mt-2">
                                                <input class="form-check-input" type="radio" name="radioBancoTipoSolicitacao" id="radioBancoDocumentos" value="DOCUMENTOS">
                                                <label class="form-check-label fw-bold" for="radioBancoDocumentos">Documentos (Extratos, Contratos, etc.)</label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row" id="containerBancoDetalhes" style="display: none;">
                                        <div class="col-md-12 mb-3">
                                            <label for="inputBancoDetalhes" class="form-label fw-bold text-dark">Detalhes da Solicitação:</label>
                                            <textarea class="form-control" id="inputBancoDetalhes" rows="3" placeholder="Ex: Extrato bancário referente ao período de XX/XX a XX/XX da conta número..."></textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer bg-light border-top-0">
                            <button type="button" class="btn btn-secondary px-4 fw-bold" data-bs-dismiss="modal">Cancelar</button>
                            <button type="button" class="btn btn-success px-4 fw-bold" id="btnConfirmarOficioBanco">Confirmar e Gerar</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ✅ MODAL PARA OFÍCIO SOLICITANDO CERTIDÃO DE ÓBITO -->
            <div class="modal fade" id="modalOficioCertidaoObito" tabindex="-1" aria-labelledby="modalOficioCertidaoObitoLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header text-white" style="background-color: #2c3e50;">
                            <h5 class="modal-title" id="modalOficioCertidaoObitoLabel">
                                <i class="fas fa-file-contract me-2"></i> Ofício - Certidão de Óbito
                            </h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body bg-light">
                            <div class="card border-0 shadow-sm mb-3">
                                <div class="card-header bg-white border-bottom-0 pt-3 pb-0">
                                    <h6 class="mb-0 fw-bold text-dark"><i class="fas fa-user-injured me-2 text-primary"></i>Selecione a Vítima Falecida:</h6>
                                </div>
                                <div class="card-body">
                                    <div id="containerRadiosVitimasObito" class="row">
                                        <!-- Radios preenchidos dinamicamente pelo JS -->
                                    </div>
                                    <hr>
                                    <div class="mt-3">
                                        <label for="inputVitimaManualObito" class="form-label fw-bold text-dark">Ou digite o nome manualmente (se não estiver listada):</label>
                                        <input type="text" class="form-control" id="inputVitimaManualObito" placeholder="Nome completo da vítima...">
                                    </div>
                                </div>
                            </div>
                            <div class="card border-0 shadow-sm">
                                <div class="card-body">
                                    <label for="inputCartorioNome" class="form-label fw-bold text-dark">Nome do Cartório do Registro Civil:</label>
                                    <input type="text" class="form-control" id="inputCartorioNome" placeholder="Ex: Cartório do Registro Civil das Pessoas Naturais">
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer bg-light border-top-0">
                            <button type="button" class="btn btn-secondary px-4 fw-bold" data-bs-dismiss="modal">Cancelar</button>
                            <button type="button" class="btn btn-success px-4 fw-bold" id="btnConfirmarOficioCertidaoObito">Confirmar e Gerar</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ✅ MODAL PARA OFÍCIO DE ENCAMINHAMENTO DE CADÁVER AO IML -->
            <div class="modal fade" id="modalOficioIML" tabindex="-1" aria-labelledby="modalOficioIMLLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header text-white" style="background-color: #2c3e50;">
                            <h5 class="modal-title" id="modalOficioIMLLabel">
                                <i class="fas fa-ambulance me-2"></i> Ofício - Encaminhamento ao IML
                            </h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body bg-light">
                            <div class="card border-0 shadow-sm mb-3">
                                <div class="card-header bg-white border-bottom-0 pt-3 pb-0">
                                    <h6 class="mb-0 fw-bold text-dark"><i class="fas fa-user-injured me-2 text-primary"></i>Selecione o Cadáver (Vítima):</h6>
                                </div>
                                <div class="card-body">
                                    <div id="containerRadiosVitimasIML" class="row">
                                        <!-- Radios preenchidos dinamicamente pelo JS -->
                                    </div>
                                    <hr>
                                    <div class="mt-3">
                                        <label for="inputVitimaManualIML" class="form-label fw-bold text-dark">Ou digite o nome manualmente (se não estiver listada):</label>
                                        <input type="text" class="form-control" id="inputVitimaManualIML" placeholder="Nome do cadáver / Não identificado...">
                                    </div>
                                </div>
                            </div>
                            <div class="card border-0 shadow-sm mb-3">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label for="selectCidadeIML" class="form-label fw-bold text-dark">Cidade do IML:</label>
                                            <select class="form-select" id="selectCidadeIML">
                                                <option value="CARUARU-PE" selected>Caruaru-PE</option>
                                                <option value="PETROLINA-PE">Petrolina-PE</option>
                                                <option value="RECIFE-PE">Recife-PE</option>
                                                <option value="SALGUEIRO-PE">Salgueiro-PE</option>
                                                <option value="OUTRO">Outra Cidade (Digitar no editor)</option>
                                            </select>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="inputIMLCondutor" class="form-label fw-bold text-dark">Cadáver encaminhado por: (Opcional)</label>
                                            <input type="text" class="form-control" id="inputIMLCondutor" placeholder="Ex: Funerária XYZ, GATI, Policiais Militares...">
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-12 mb-2">
                                            <label for="inputIMLLocalFato" class="form-label fw-bold text-dark">Local do Óbito / Encontro do Cadáver:</label>
                                            <input type="text" class="form-control" id="inputIMLLocalFato" placeholder="Será preenchido automaticamente com o Endereço do Fato">
                                        </div>
                                    </div>
                                    
                                    <hr class="my-3">
                                    
                                    <div class="row">
                                        <div class="col-12 mb-2">
                                            <div class="form-check form-switch">
                                                <input class="form-check-input" type="checkbox" id="checkIMLAutorizarFamiliar">
                                                <label class="form-check-label fw-bold text-primary" for="checkIMLAutorizarFamiliar">
                                                    Adicionar autorização para familiar/pessoa liberar o corpo
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="row bg-light rounded p-3 mt-2 border" id="containerIMLAutorizacao" style="display: none;">
                                        <div class="col-md-5 mb-2">
                                            <label for="inputIMLFamiliarNome" class="form-label fw-bold text-dark">Nome do Familiar/Pessoa:</label>
                                            <input type="text" class="form-control" id="inputIMLFamiliarNome" placeholder="Ex: João da Silva">
                                        </div>
                                        <div class="col-md-4 mb-2">
                                            <label for="inputIMLFamiliarParentesco" class="form-label fw-bold text-dark">Grau de Parentesco:</label>
                                            <input type="text" class="form-control" id="inputIMLFamiliarParentesco" placeholder="Ex: Pai, Tio, Esposa...">
                                        </div>
                                        <div class="col-md-3 mb-2">
                                            <label for="inputIMLFamiliarRG" class="form-label fw-bold text-dark">RG / CPF:</label>
                                            <input type="text" class="form-control" id="inputIMLFamiliarRG" placeholder="Ex: 1234567 SDS/PE">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer bg-light border-top-0">
                            <button type="button" class="btn btn-secondary px-4 fw-bold" data-bs-dismiss="modal">Cancelar</button>
                            <button type="button" class="btn btn-success px-4 fw-bold" id="btnConfirmarOficioIML">Confirmar e Gerar</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ✅ MODAL PARA OFÍCIO REQUISITANDO PM -->
            <div class="modal fade" id="modalOficioPM" tabindex="-1" aria-labelledby="modalOficioPMLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header text-white" style="background-color: #2c3e50;">
                            <h5 class="modal-title" id="modalOficioPMLabel">
                                <i class="fas fa-shield-alt me-2"></i> Ofício - Requisição de PM
                            </h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body bg-light">
                            <div class="card border-0 shadow-sm mb-3">
                                <div class="card-header bg-white border-bottom-0 pt-3 pb-0">
                                    <h6 class="mb-0 fw-bold text-dark"><i class="fas fa-users me-2 text-primary"></i>Selecione os Policiais a serem requisitados:</h6>
                                </div>
                                <div class="card-body">
                                    <div id="containerCheckboxesPM" class="row">
                                        <!-- Checkboxes preenchidos dinamicamente pelo JS -->
                                    </div>
                                    <hr>
                                    <div class="mt-3">
                                        <label for="inputPMManual" class="form-label fw-bold text-dark">Adicionar outro Policial manualmente:</label>
                                        <textarea class="form-control" id="inputPMManual" rows="2" placeholder="Ex: SD PM Fulano de Tal, Matrícula 12345-6..."></textarea>
                                    </div>
                                </div>
                            </div>
                            <div class="card border-0 shadow-sm mb-3">
                                <div class="card-body p-4">
                                    <div class="row">
                                        <div class="col-md-12 mb-3">
                                            <label for="selectBatalhaoPM" class="form-label fw-bold text-dark">Batalhão / Companhia / OPM:</label>
                                            <select class="form-select" id="selectBatalhaoPM">
                                                <option value="23º BATALHÃO DE POLÍCIA MILITAR" selected>23º BPM - Afogados da Ingazeira</option>
                                                <option value="3º BATALHÃO DE POLÍCIA MILITAR">3º BPM - Arcoverde</option>
                                                <option value="15º BATALHÃO DE POLÍCIA MILITAR">15º BPM - Belo Jardim</option>
                                                <option value="BEPI / CIOSAC">BEPI / CIOSAC</option>
                                                <option value="BPRV - BATALHÃO DE POLÍCIA RODOVIÁRIA">BPRv</option>
                                                <option value="OUTRO">Outro (Digitar no editor)</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6 mb-2">
                                            <label for="inputPMData" class="form-label fw-bold text-dark">Data da Apresentação:</label>
                                            <input type="text" class="form-control" id="inputPMData" placeholder="Ex: 15/10/2024">
                                        </div>
                                        <div class="col-md-6 mb-2">
                                            <label for="inputPMHora" class="form-label fw-bold text-dark">Hora da Apresentação:</label>
                                            <input type="text" class="form-control" id="inputPMHora" placeholder="Ex: 09h00">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer bg-light border-top-0">
                            <button type="button" class="btn btn-secondary px-4 fw-bold" data-bs-dismiss="modal">Cancelar</button>
                            <button type="button" class="btn btn-success px-4 fw-bold" id="btnConfirmarOficioPM">Confirmar e Gerar</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ✅ MODAL PARA CERTIDÃO DE COMPARECIMENTO -->
            <div class="modal fade" id="modalCertidaoComparecimento" tabindex="-1" aria-labelledby="modalCertidaoComparecimentoLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header text-white" style="background-color: #2c3e50;">
                            <h5 class="modal-title" id="modalCertidaoComparecimentoLabel">
                                <i class="fas fa-stamp me-2"></i> Certidão de Comparecimento
                            </h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body bg-light">
                            <div class="card border-0 shadow-sm mb-3">
                                <div class="card-header bg-white border-bottom-0 pt-3 pb-0">
                                    <h6 class="mb-0 fw-bold text-dark"><i class="fas fa-user-check me-2 text-primary"></i>Selecione quem compareceu:</h6>
                                </div>
                                <div class="card-body">
                                    <div id="containerRadiosComparecimento" class="row">
                                        <!-- Radios preenchidos dinamicamente pelo JS -->
                                    </div>
                                    <hr>
                                    <div class="mt-3">
                                        <label for="inputComparecimentoManual" class="form-label fw-bold text-dark">Ou digite o nome manualmente:</label>
                                        <input type="text" class="form-control" id="inputComparecimentoManual" placeholder="Nome completo da pessoa...">
                                    </div>
                                    <div class="mt-2">
                                        <label for="inputComparecimentoDoc" class="form-label fw-bold text-dark">Documento de Identificação (RG, CPF, OAB, etc.): (Opcional)</label>
                                        <input type="text" class="form-control" id="inputComparecimentoDoc" placeholder="Ex: RG 123456 SDS/PE">
                                    </div>
                                </div>
                            </div>
                            <div class="card border-0 shadow-sm">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-4 mb-3">
                                            <label for="inputComparecimentoData" class="form-label fw-bold text-dark">Data do Comparecimento:</label>
                                            <input type="text" class="form-control" id="inputComparecimentoData" placeholder="Ex: 15/10/2024">
                                        </div>
                                        <div class="col-md-4 mb-3">
                                            <label for="inputComparecimentoHoraChegada" class="form-label fw-bold text-dark">Hora de Chegada:</label>
                                            <input type="text" class="form-control" id="inputComparecimentoHoraChegada" placeholder="Ex: 09h00">
                                        </div>
                                        <div class="col-md-4 mb-3">
                                            <label for="inputComparecimentoHoraSaida" class="form-label fw-bold text-dark">Hora de Saída:</label>
                                            <input type="text" class="form-control" id="inputComparecimentoHoraSaida" placeholder="Ex: 11h30">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer bg-light border-top-0">
                            <button type="button" class="btn btn-secondary px-4 fw-bold" data-bs-dismiss="modal">Cancelar</button>
                            <button type="button" class="btn btn-success px-4 fw-bold" id="btnConfirmarCertidaoComparecimento">Confirmar e Gerar</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ✅ MODAL PARA CERTIDÃO DE COMUNICAÇÃO À FAMÍLIA -->
            <div class="modal fade" id="modalCertidaoComunicaFamilia" tabindex="-1" aria-labelledby="modalCertidaoComunicaFamiliaLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header text-white" style="background-color: #2c3e50;">
                            <h5 class="modal-title" id="modalCertidaoComunicaFamiliaLabel">
                                <i class="fas fa-phone-volume me-2"></i> Certidão de Comunicação à Família
                            </h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body bg-light">
                            <div class="card border-0 shadow-sm mb-3">
                                <div class="card-header bg-white border-bottom-0 pt-3 pb-0">
                                    <h6 class="mb-0 fw-bold text-dark"><i class="fas fa-user-lock me-2 text-primary"></i>Selecione o Autuado/Preso:</h6>
                                </div>
                                <div class="card-body">
                                    <div id="containerRadiosAutuadosComunica" class="row">
                                        <!-- Radios preenchidos dinamicamente pelo JS -->
                                    </div>
                                    <hr>
                                    <div class="mt-3">
                                        <label for="inputComunicaAutuadoManual" class="form-label fw-bold text-dark">Ou digite o nome do preso manualmente:</label>
                                        <input type="text" class="form-control" id="inputComunicaAutuadoManual" placeholder="Nome completo do autuado...">
                                    </div>
                                </div>
                            </div>
                            <div class="card border-0 shadow-sm">
                                <div class="card-header bg-white border-bottom-0 pt-3 pb-0">
                                    <h6 class="mb-0 fw-bold text-dark"><i class="fas fa-users me-2 text-primary"></i>Dados do Familiar Comunicado:</h6>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-7 mb-3">
                                            <label for="inputComunicaFamiliarNome" class="form-label fw-bold text-dark">Nome do Familiar/Amigo:</label>
                                            <input type="text" class="form-control" id="inputComunicaFamiliarNome" placeholder="Ex: Maria da Silva">
                                        </div>
                                        <div class="col-md-5 mb-3">
                                            <label for="inputComunicaParentesco" class="form-label fw-bold text-dark">Grau de Parentesco:</label>
                                            <input type="text" class="form-control" id="inputComunicaParentesco" placeholder="Ex: Mãe, Pai, Tio, Esposa...">
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-12 mb-2">
                                            <label class="form-label fw-bold text-dark d-block">Forma de Comunicação:</label>
                                            <div class="form-check form-check-inline mt-2">
                                                <input class="form-check-input" type="radio" name="radioComunicaMeio" id="radioComunicaTelefone" value="TELEFONE" checked>
                                                <label class="form-check-label" for="radioComunicaTelefone">Por Telefone</label>
                                            </div>
                                            <div class="form-check form-check-inline mt-2">
                                                <input class="form-check-input" type="radio" name="radioComunicaMeio" id="radioComunicaPessoal" value="PESSOAL">
                                                <label class="form-check-label" for="radioComunicaPessoal">Pessoalmente na Delegacia</label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row mt-2" id="containerComunicaTelefone">
                                        <div class="col-md-6 mb-2">
                                            <label for="inputComunicaTelefone" class="form-label fw-bold text-dark">Número do Telefone:</label>
                                            <input type="text" class="form-control" id="inputComunicaTelefone" placeholder="Ex: (81) 99999-9999">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer bg-light border-top-0">
                            <button type="button" class="btn btn-secondary px-4 fw-bold" data-bs-dismiss="modal">Cancelar</button>
                            <button type="button" class="btn btn-success px-4 fw-bold" id="btnConfirmarCertidaoComunicaFamilia">Confirmar e Gerar</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ✅ MODAL PARA RECIBO DE ENTREGA DE PRESO -->
            <div class="modal fade" id="modalReciboPreso" tabindex="-1" aria-labelledby="modalReciboPresoLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header text-white" style="background-color: #2c3e50;">
                            <h5 class="modal-title" id="modalReciboPresoLabel">
                                <i class="fas fa-handshake me-2"></i> Recibo de Entrega de Preso
                            </h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body bg-light">
                            <div class="card border-0 shadow-sm mb-3">
                                <div class="card-header bg-white border-bottom-0 pt-3 pb-0">
                                    <h6 class="mb-0 fw-bold text-dark"><i class="fas fa-user-shield me-2 text-primary"></i>Selecione o Condutor (PM/Policial):</h6>
                                </div>
                                <div class="card-body">
                                    <div id="containerRadiosCondutoresRecibo" class="row">
                                        <!-- Radios preenchidos dinamicamente pelo JS -->
                                    </div>
                                    <hr>
                                    <div class="mt-3">
                                        <label for="inputReciboCondutorManual" class="form-label fw-bold text-dark">Ou digite o nome do condutor manualmente:</label>
                                        <input type="text" class="form-control" id="inputReciboCondutorManual" placeholder="Ex: SD PM Fulano de Tal, Matrícula...">
                                    </div>
                                </div>
                            </div>
                            <div class="card border-0 shadow-sm">
                                <div class="card-header bg-white border-bottom-0 pt-3 pb-0">
                                    <h6 class="mb-0 fw-bold text-dark"><i class="fas fa-user-lock me-2 text-primary"></i>Selecione o Preso Entregue:</h6>
                                </div>
                                <div class="card-body">
                                    <div id="containerRadiosAutuadosRecibo" class="row">
                                        <!-- Radios preenchidos dinamicamente pelo JS -->
                                    </div>
                                    <hr>
                                    <div class="mt-3">
                                        <label for="inputReciboAutuadoManual" class="form-label fw-bold text-dark">Ou digite o nome do preso manualmente:</label>
                                        <input type="text" class="form-control" id="inputReciboAutuadoManual" placeholder="Nome completo do preso...">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer bg-light border-top-0">
                            <button type="button" class="btn btn-secondary px-4 fw-bold" data-bs-dismiss="modal">Cancelar</button>
                            <button type="button" class="btn btn-success px-4 fw-bold" id="btnConfirmarReciboPreso">Confirmar e Gerar</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ✅ MODAL PARA RECIBO DE PROCEDIMENTO -->
            <div class="modal fade" id="modalReciboProcedimento" tabindex="-1" aria-labelledby="modalReciboProcedimentoLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header text-white" style="background-color: #2c3e50;">
                            <h5 class="modal-title" id="modalReciboProcedimentoLabel">
                                <i class="fas fa-folder-open me-2"></i> Recibo de Procedimento
                            </h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body bg-light">
                            <div class="card border-0 shadow-sm mb-3">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-12 mb-3">
                                            <label for="selectDestinoProcedimento" class="form-label fw-bold text-dark">Destino do Procedimento:</label>
                                            <select class="form-select" id="selectDestinoProcedimento">
                                                <option value="AUDIÊNCIA DE CUSTÓDIA" selected>Audiência de Custódia</option>
                                                <option value="20ª DESEC">20ª DESEC</option>
                                                <option value="FÓRUM / PODER JUDICIÁRIO">Fórum / Poder Judiciário</option>
                                                <option value="MINISTÉRIO PÚBLICO">Ministério Público</option>
                                                <option value="OUTRO">Outro (Digitar no editor)</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-12 mb-2">
                                            <label for="inputObsProcedimento" class="form-label fw-bold text-dark">Observações Adicionais (Opcional):</label>
                                            <textarea class="form-control" id="inputObsProcedimento" rows="3" placeholder="Ex: juntamente com 01 (um) aparelho celular e 01 (uma) faca apreendidos..."></textarea>
                                            <small class="text-muted">Isso será inserido na frase: "...referente ao Boletim de Ocorrência em epígrafe, [SUA OBSERVAÇÃO], para fins de encaminhamento ao..."</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer bg-light border-top-0">
                            <button type="button" class="btn btn-secondary px-4 fw-bold" data-bs-dismiss="modal">Cancelar</button>
                            <button type="button" class="btn btn-success px-4 fw-bold" id="btnConfirmarReciboProcedimento">Confirmar e Gerar</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ✅ MODAL PARA AUTO DE DEPÓSITO FIEL -->
            <div class="modal fade" id="modalAutoDepositoFiel" tabindex="-1" aria-labelledby="modalAutoDepositoFielLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header text-white" style="background-color: #2c3e50;">
                            <h5 class="modal-title" id="modalAutoDepositoFielLabel">
                                <i class="fas fa-box-open me-2"></i> Auto de Depósito Fiel
                            </h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body bg-light">
                            <div class="card border-0 shadow-sm mb-3">
                                <div class="card-header bg-white border-bottom-0 pt-3 pb-0">
                                    <h6 class="mb-0 fw-bold text-dark"><i class="fas fa-user-check me-2 text-primary"></i>Selecione o Fiel Depositário:</h6>
                                    <small class="text-muted">A pessoa que ficará responsável pela guarda dos bens apreendidos.</small>
                                </div>
                                <div class="card-body">
                                    <div class="row mb-3">
                                        <div class="col-md-12">
                                            <select class="form-select" id="selectPessoaDepositoFiel">
                                                <option value="" selected disabled>Escolha uma pessoa envolvida...</option>
                                                <!-- Opções preenchidas pelo JS -->
                                            </select>
                                        </div>
                                    </div>
                                    <hr>
                                    <p class="fw-bold text-dark mb-2">Ou digite os dados do depositário manualmente:</p>
                                    <div class="row">
                                        <div class="col-md-12 mb-2">
                                            <input type="text" class="form-control" id="inputDepositoNome" placeholder="Nome completo...">
                                        </div>
                                        <div class="col-md-6 mb-2">
                                            <input type="text" class="form-control" id="inputDepositoRG" placeholder="RG...">
                                        </div>
                                        <div class="col-md-6 mb-2">
                                            <input type="text" class="form-control cpf-mask" id="inputDepositoCPF" placeholder="CPF...">
                                        </div>
                                        <div class="col-md-12 mb-2">
                                            <input type="text" class="form-control" id="inputDepositoEndereco" placeholder="Endereço completo...">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card border-0 shadow-sm">
                                <div class="card-header bg-white border-bottom-0 pt-3 pb-0">
                                    <h6 class="mb-0 fw-bold text-dark"><i class="fas fa-list me-2 text-primary"></i>Bens e Objetos Deixados em Depósito:</h6>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-12 mb-2">
                                            <textarea class="form-control" id="inputDepositoObjetos" rows="4" placeholder="Descreva de forma minuciosa os bens, equipamentos, veículos ou objetos que ficarão sob a guarda do fiel depositário..."></textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer bg-light border-top-0">
                            <button type="button" class="btn btn-secondary px-4 fw-bold" data-bs-dismiss="modal">Cancelar</button>
                            <button type="button" class="btn btn-success px-4 fw-bold" id="btnConfirmarAutoDepositoFiel">Confirmar e Gerar</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ✅ MODAL PARA TERMO DE GUARDA E ENTREGA DE VEÍCULO -->
            <div class="modal fade" id="modalTermoGuardaVeiculo" tabindex="-1" aria-labelledby="modalTermoGuardaVeiculoLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header text-white" style="background-color: #2c3e50;">
                            <h5 class="modal-title" id="modalTermoGuardaVeiculoLabel">
                                <i class="fas fa-car me-2"></i> Termo de Guarda e Entrega de Veículo
                            </h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body bg-light">
                            <div class="card border-0 shadow-sm mb-3">
                                <div class="card-header bg-white border-bottom-0 pt-3 pb-0">
                                    <h6 class="mb-0 fw-bold text-dark"><i class="fas fa-user-check me-2 text-primary"></i>Selecione o Recebedor / Fiel Depositário:</h6>
                                </div>
                                <div class="card-body">
                                    <div class="row mb-3">
                                        <div class="col-md-12">
                                            <select class="form-select" id="selectPessoaGuardaVeiculo">
                                                <option value="" selected disabled>Escolha uma pessoa envolvida...</option>
                                                <!-- Opções preenchidas pelo JS -->
                                            </select>
                                        </div>
                                    </div>
                                    <hr>
                                    <p class="fw-bold text-dark mb-2">Ou digite os dados manualmente:</p>
                                    <div class="row">
                                        <div class="col-md-12 mb-2">
                                            <input type="text" class="form-control" id="inputGuardaNome" placeholder="Nome completo...">
                                        </div>
                                        <div class="col-md-6 mb-2">
                                            <input type="text" class="form-control" id="inputGuardaRG" placeholder="RG...">
                                        </div>
                                        <div class="col-md-6 mb-2">
                                            <input type="text" class="form-control cpf-mask" id="inputGuardaCPF" placeholder="CPF...">
                                        </div>
                                        <div class="col-md-12 mb-2">
                                            <input type="text" class="form-control" id="inputGuardaEndereco" placeholder="Endereço completo...">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card border-0 shadow-sm">
                                <div class="card-header bg-white border-bottom-0 pt-3 pb-0">
                                    <h6 class="mb-0 fw-bold text-dark"><i class="fas fa-car-side me-2 text-primary"></i>Dados do Veículo:</h6>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-4 mb-2">
                                            <input type="text" class="form-control" id="inputGuardaVeiculoTipo" placeholder="Tipo (ex: Automóvel, Moto)">
                                        </div>
                                        <div class="col-md-4 mb-2">
                                            <input type="text" class="form-control" id="inputGuardaVeiculoMarca" placeholder="Marca (ex: Fiat)">
                                        </div>
                                        <div class="col-md-4 mb-2">
                                            <input type="text" class="form-control" id="inputGuardaVeiculoModelo" placeholder="Modelo (ex: Uno Mille)">
                                        </div>
                                        <div class="col-md-6 mb-2">
                                            <input type="text" class="form-control" id="inputGuardaVeiculoCor" placeholder="Cor (ex: Prata)">
                                        </div>
                                        <div class="col-md-6 mb-2">
                                            <input type="text" class="form-control placa-mask" id="inputGuardaVeiculoPlaca" placeholder="Placa (ex: ABC-1234)">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer bg-light border-top-0">
                            <button type="button" class="btn btn-secondary px-4 fw-bold" data-bs-dismiss="modal">Cancelar</button>
                            <button type="button" class="btn btn-success px-4 fw-bold" id="btnConfirmarTermoGuardaVeiculo">Confirmar e Gerar</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ✅ MODAL PARA TERMO DE APREENSÃO -->
            <div class="modal fade" id="modalTermoApreensao" tabindex="-1" aria-labelledby="modalTermoApreensaoLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header text-white" style="background-color: #2c3e50;">
                            <h5 class="modal-title" id="modalTermoApreensaoLabel">
                                <i class="fas fa-hand-holding-box me-2"></i> Termo de Apreensão
                            </h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body bg-light">
                            <div class="card border-0 shadow-sm mb-3">
                                <div class="card-header bg-white border-bottom-0 pt-3 pb-0">
                                    <h6 class="mb-0 fw-bold text-dark"><i class="fas fa-user-check me-2 text-primary"></i>Apresentador dos Objetos:</h6>
                                    <small class="text-muted">A pessoa que entregou ou apresentou os objetos na delegacia.</small>
                                </div>
                                <div class="card-body">
                                    <div class="row mb-3">
                                        <div class="col-md-12">
                                            <select class="form-select" id="selectPessoaApreensao">
                                                <option value="" selected disabled>Escolha uma pessoa envolvida...</option>
                                                <!-- Opções preenchidas pelo JS -->
                                            </select>
                                        </div>
                                    </div>
                                    <p class="fw-bold text-dark mb-2 mt-3">Ou digite o nome manualmente:</p>
                                    <div class="row">
                                        <div class="col-md-12">
                                            <input type="text" class="form-control" id="inputApreensaoApresentador" placeholder="Nome do Condutor, Testemunha, etc...">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card border-0 shadow-sm">
                                <div class="card-header bg-white border-bottom-0 pt-3 pb-0">
                                    <h6 class="mb-0 fw-bold text-dark"><i class="fas fa-list me-2 text-primary"></i>Bens, Objetos e Local:</h6>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-12 mb-3">
                                            <label class="form-label fw-bold">Local onde foram arrecadados:</label>
                                            <input type="text" class="form-control" id="inputApreensaoLocal" placeholder="Ex: Local do crime, residência do suspeito, etc...">
                                        </div>
                                        <div class="col-md-12 mb-2">
                                            <label class="form-label fw-bold">Descrição dos objetos apreendidos:</label>
                                            <textarea class="form-control" id="inputApreensaoObjetos" rows="4" placeholder="Descreva os objetos apreendidos..."></textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer bg-light border-top-0">
                            <button type="button" class="btn btn-secondary px-4 fw-bold" data-bs-dismiss="modal">Cancelar</button>
                            <button type="button" class="btn btn-success px-4 fw-bold" id="btnConfirmarTermoApreensao">Confirmar e Gerar</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ✅ MODAL PARA CAPA DE PROCEDIMENTO (BOC / TCO) -->
            <div class="modal fade" id="modalCapaProcedimento" tabindex="-1" aria-labelledby="modalCapaProcedimentoLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header text-white" style="background-color: #2c3e50;">
                            <h5 class="modal-title" id="modalCapaProcedimentoLabel">
                                <i class="fas fa-file-alt me-2"></i> Configurar Capa
                            </h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body bg-light">
                            <div class="card border-0 shadow-sm">
                                <div class="card-header bg-white border-bottom-0 pt-3 pb-0">
                                    <h6 class="mb-0 fw-bold text-dark"><i class="fas fa-cog me-2 text-primary"></i>Tipo de Procedimento:</h6>
                                    <small class="text-muted">Escolha a modalidade do procedimento que constará no cabeçalho.</small>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <select class="form-select form-select-lg" id="selectTipoProcedimentoCapa">
                                                <option value="Flagrante">Flagrante (Auto de Prisão / Apreensão em Flagrante)</option>
                                                <option value="Portaria">Portaria (Instauração por Portaria)</option>
                                            </select>
                                        </div>
                                    </div>
                                    <input type="hidden" id="inputDocumentoBaseCapa">
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer bg-light border-top-0">
                            <button type="button" class="btn btn-secondary px-4 fw-bold" data-bs-dismiss="modal">Cancelar</button>
                            <button type="button" class="btn btn-success px-4 fw-bold" id="btnConfirmarCapaProcedimento">Confirmar e Gerar</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ✅ MODAL PARA ORDEM DE SERVIÇO DE INTIMAÇÃO -->
            <div class="modal fade" id="modalOrdemServicoIntimacao" tabindex="-1" aria-labelledby="modalOrdemServicoIntimacaoLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header text-white" style="background-color: #2c3e50;">
                            <h5 class="modal-title" id="modalOrdemServicoIntimacaoLabel">
                                <i class="fas fa-clipboard-list me-2"></i> Ordem de Serviço - Intimação
                            </h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body bg-light">
                            <div class="card border-0 shadow-sm mb-3">
                                <div class="card-header bg-white border-bottom-0 pt-3 pb-0">
                                    <h6 class="mb-0 fw-bold text-dark"><i class="fas fa-users me-2 text-primary"></i>Pessoas a serem Intimadas:</h6>
                                    <small class="text-muted">Selecione quem deverá ser intimado na diligência (pode selecionar mais de uma pessoa).</small>
                                </div>
                                <div class="card-body">
                                    <div class="row" id="containerCheckboxesIntimacao">
                                        <!-- Checkboxes preenchidos dinamicamente pelo JS -->
                                    </div>
                                    <hr>
                                    <p class="fw-bold text-dark mb-2">Ou adicione alguém manualmente:</p>
                                    <div class="row">
                                        <div class="col-md-12 mb-2">
                                            <input type="text" class="form-control" id="inputIntimacaoPessoaManual" placeholder="Nome completo, Endereço, RG/CPF...">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer bg-light border-top-0">
                            <button type="button" class="btn btn-secondary px-4 fw-bold" data-bs-dismiss="modal">Cancelar</button>
                            <button type="button" class="btn btn-success px-4 fw-bold" id="btnConfirmarOrdemServicoIntimacao">Confirmar e Gerar</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ✅ MODAL PARA OFÍCIO DE REMESSA -->
            <div class="modal fade" id="modalOficioRemessa" tabindex="-1" aria-labelledby="modalOficioRemessaLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header text-white" style="background-color: #2c3e50;">
                            <h5 class="modal-title" id="modalOficioRemessaLabel">
                                <i class="fas fa-envelope-open-text me-2"></i> Ofício de Remessa de Procedimento
                            </h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body bg-light">
                            <div class="card border-0 shadow-sm mb-3">
                                <div class="card-header bg-white border-bottom-0 pt-3 pb-0">
                                    <h6 class="mb-0 fw-bold text-dark"><i class="fas fa-paper-plane me-2 text-primary"></i>Destinatário do Ofício:</h6>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6 mb-2">
                                            <label class="form-label fw-bold">Tratamento:</label>
                                            <select class="form-select" id="selectRemessaTratamento">
                                                <option value="Promotor(a)">Senhor(a) Promotor(a)</option>
                                                <option value="Juiz(a)">Senhor(a) Juiz(a)</option>
                                            </select>
                                        </div>
                                        <div class="col-md-6 mb-2">
                                            <label class="form-label fw-bold">Cargo Extenso (Destinatário):</label>
                                            <input type="text" class="form-control" id="inputRemessaDestinatario" value="PROMOTOR(A) DE JUSTIÇA DO ESTADO DE PERNAMBUCO">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card border-0 shadow-sm">
                                <div class="card-header bg-white border-bottom-0 pt-3 pb-0">
                                    <h6 class="mb-0 fw-bold text-dark"><i class="fas fa-folder-open me-2 text-primary"></i>Dados do Procedimento Remetido:</h6>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6 mb-2">
                                            <label class="form-label fw-bold">Tipo de Procedimento:</label>
                                            <select class="form-select" id="selectRemessaTipoProc">
                                                <option value="IP">IP (Inquérito Policial)</option>
                                                <option value="APFD">APFD (Auto de Prisão em Flagrante)</option>
                                                <option value="BOC">BOC (Boletim de Ocorrência Circunstanciado)</option>
                                                <option value="TCO">TCO (Termo Circunstanciado)</option>
                                            </select>
                                        </div>
                                        <div class="col-md-6 mb-2">
                                            <label class="form-label fw-bold">Nº do Tombo (Procedimento):</label>
                                            <input type="text" class="form-control" id="inputRemessaTombo" placeholder="Ex: 01234/2026">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer bg-light border-top-0">
                            <button type="button" class="btn btn-secondary px-4 fw-bold" data-bs-dismiss="modal">Cancelar</button>
                            <button type="button" class="btn btn-success px-4 fw-bold" id="btnConfirmarOficioRemessa">Confirmar e Gerar</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ✅ MODAL PARA REPRESENTAÇÃO PELA ALIENAÇÃO ANTECIPADA -->
            <div class="modal fade" id="modalAlienacaoAntecipada" tabindex="-1" aria-labelledby="modalAlienacaoAntecipadaLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header text-white" style="background-color: #2c3e50;">
                            <h5 class="modal-title" id="modalAlienacaoAntecipadaLabel">
                                <i class="fas fa-gavel me-2"></i> Representação pela Alienação Antecipada (Art. 144-A CPP)
                            </h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body bg-light">
                            <!-- Card Dados do Veículo e Adulteração -->
                            <div class="card border-0 shadow-sm mb-3">
                                <div class="card-header bg-white border-bottom-0 pt-3 pb-0">
                                    <h6 class="mb-0 fw-bold text-dark"><i class="fas fa-motorcycle me-2 text-primary"></i>Dados do Bem Apreendido e Adulteração:</h6>
                                </div>
                                <div class="card-body">
                                    <div class="row g-2">
                                        <div class="col-md-6 mb-2">
                                            <label class="form-label fw-bold small">Marca / Modelo / Cor / Ano:</label>
                                            <input type="text" class="form-control" id="inputAlienacaoVeiculo" placeholder="Ex: Motocicleta Honda CG 160 Fan, cor vermelha, ano 2022">
                                        </div>
                                        <div class="col-md-3 mb-2">
                                            <label class="form-label fw-bold small">Placa Aparente:</label>
                                            <input type="text" class="form-control text-uppercase" id="inputAlienacaoPlaca" placeholder="Ex: QYQ-1234">
                                        </div>
                                        <div class="col-md-3 mb-2">
                                            <label class="form-label fw-bold small">Chassi Aparente:</label>
                                            <input type="text" class="form-control text-uppercase" id="inputAlienacaoChassi" placeholder="Ex: 9C2KC...">
                                        </div>
                                        <div class="col-md-12 mb-2">
                                            <label class="form-label fw-bold small">Situação / Adulterações Detectadas (pode marcar mais de uma):</label>
                                            <div class="row g-2 p-2 border rounded bg-white" id="containerCheckboxesAdulteracao">
                                                <div class="col-md-6">
                                                    <div class="form-check">
                                                        <input class="form-check-input check-adulteracao" type="checkbox" value="chassi raspado e/ou numeração de motor suprimida" id="checkAdulChassi">
                                                        <label class="form-check-label small" for="checkAdulChassi">Chassi raspado / motor suprimido</label>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-check">
                                                        <input class="form-check-input check-adulteracao" type="checkbox" value="placa artesanal / clonada" id="checkAdulPlaca">
                                                        <label class="form-check-label small" for="checkAdulPlaca">Placa artesanal / clonada</label>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-check">
                                                        <input class="form-check-input check-adulteracao" type="checkbox" value="sinais de adulteração mecânica no chassi e/ou motor" id="checkAdulMecanica">
                                                        <label class="form-check-label small" for="checkAdulMecanica">Adulteração mecânica / remarcação</label>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-check">
                                                        <input class="form-check-input check-adulteracao" type="checkbox" value="motor com numeração pertencente a outro veículo (queixa de roubo/furto)" id="checkAdulMotorRoubo">
                                                        <label class="form-check-label small" for="checkAdulMotorRoubo">Motor de outro veículo (roubo/furto)</label>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-check">
                                                        <input class="form-check-input check-adulteracao" type="checkbox" value="outro" id="checkAdulOutro">
                                                        <label class="form-check-label small" for="checkAdulOutro">Outra situação específica</label>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox" value="sem_adulteracao" id="checkSemAdulteracao">
                                                        <label class="form-check-label small text-muted" for="checkSemAdulteracao">Sem adulteração (apenas deterioração)</label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-12 mb-2 d-none" id="divAlienacaoAdulteracaoOutro">
                                            <label class="form-label fw-bold small">Descreva a situação/adulteração específica:</label>
                                            <input type="text" class="form-control" id="inputAlienacaoAdulteracaoOutro" placeholder="Ex: sinais de corte e solda na coluna do chassi...">
                                        </div>
                                        <div class="col-md-12 mb-1">
                                            <label class="form-label fw-bold small text-muted">Texto gerado para o "BEM APREENDIDO" (pode editar livremente):</label>
                                            <textarea class="form-control" id="textareaAlienacaoBemCompleto" rows="3"></textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Card Peritos Nomeados Ad Hoc (Exibido para Auto de Constatação) -->
                            <div class="card border-0 shadow-sm mb-3 d-none" id="cardPeritosAdHoc">
                                <div class="card-header bg-white border-bottom-0 pt-3 pb-0">
                                    <h6 class="mb-0 fw-bold text-dark"><i class="fas fa-user-shield me-2 text-primary"></i>Peritos Nomeados (Ad Hoc - Art. 159 CPP):</h6>
                                </div>
                                <div class="card-body">
                                    <div class="row g-2">
                                        <div class="col-md-6 mb-2">
                                            <label class="form-label fw-bold small">1º Perito Ad Hoc (Policial 1):</label>
                                            <input type="text" class="form-control" id="inputAlienacaoPerito1Nome" placeholder="Ex: Daniel Ribeiro da Silva">
                                        </div>
                                        <div class="col-md-6 mb-2">
                                            <label class="form-label fw-bold small">2º Perito Ad Hoc (Policial 2):</label>
                                            <input type="text" class="form-control" id="inputAlienacaoPerito2Nome" placeholder="Ex: Neyllon Klebson Santos da Silva">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Card Fotos Periciais (Exibido para Auto de Constatação) -->
                            <div class="card border-0 shadow-sm mb-3 d-none" id="cardFotosAdHoc">
                                <div class="card-header bg-white border-bottom-0 pt-3 pb-0 d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="mb-0 fw-bold text-dark"><i class="fas fa-camera me-2 text-primary"></i>Registro Fotográfico (Fotos 01 a 08):</h6>
                                        <small class="text-muted">Fotos 01 a 04 padrão + até 4 fotos extras opcionais para detalhes.</small>
                                    </div>
                                    <button class="btn btn-sm btn-outline-primary fw-bold" type="button" id="btnToggleFotosExtras">
                                        <i class="fas fa-plus-circle me-1"></i> Mais Fotos (05 a 08)
                                    </button>
                                </div>
                                <div class="card-body">
                                    <div class="row g-2">
                                        <div class="col-md-6 mb-2">
                                            <label class="form-label fw-bold small">Foto 01 – Visão Geral Lateral:</label>
                                            <input type="file" class="form-control form-control-sm" id="inputFoto1" accept="image/*">
                                            <div id="previewFoto1" class="mt-1 d-none"><img src="" style="max-height: 60px; border-radius: 4px; border: 1px solid #ccc;"></div>
                                        </div>
                                        <div class="col-md-6 mb-2">
                                            <label class="form-label fw-bold small">Foto 02 – Detalhe da Placa:</label>
                                            <input type="file" class="form-control form-control-sm" id="inputFoto2" accept="image/*">
                                            <div id="previewFoto2" class="mt-1 d-none"><img src="" style="max-height: 60px; border-radius: 4px; border: 1px solid #ccc;"></div>
                                        </div>
                                        <div class="col-md-6 mb-2">
                                            <label class="form-label fw-bold small">Foto 03 – Coluna de Direção (Chassi):</label>
                                            <input type="file" class="form-control form-control-sm" id="inputFoto3" accept="image/*">
                                            <div id="previewFoto3" class="mt-1 d-none"><img src="" style="max-height: 60px; border-radius: 4px; border: 1px solid #ccc;"></div>
                                        </div>
                                        <div class="col-md-6 mb-2">
                                            <label class="form-label fw-bold small">Foto 04 – Macro Chassi / Motor:</label>
                                            <input type="file" class="form-control form-control-sm" id="inputFoto4" accept="image/*">
                                            <div id="previewFoto4" class="mt-1 d-none"><img src="" style="max-height: 60px; border-radius: 4px; border: 1px solid #ccc;"></div>
                                        </div>
                                    </div>

                                    <!-- Linha de Fotos Extras (Opcional - Fotos 05 a 08) -->
                                    <div id="containerFotosExtras" class="d-none mt-2 pt-2 border-top">
                                        <div class="text-primary small fw-bold mb-2"><i class="fas fa-images me-1"></i>Fotos Extras de Evidências (Vidros, Etiquetas ETA, Painel, etc.):</div>
                                        <div class="row g-2">
                                            <div class="col-md-6 mb-2">
                                                <div class="d-flex justify-content-between">
                                                    <label class="form-label fw-bold small">Foto 05:</label>
                                                    <input type="text" class="form-control form-control-sm py-0 px-1 border-0 text-muted" id="legendaFoto5" placeholder="Legenda (ex: Detalhe do Vidro)" style="width: 65%; font-size: 8pt; background: #f8f9fa;">
                                                </div>
                                                <input type="file" class="form-control form-control-sm" id="inputFoto5" accept="image/*">
                                                <div id="previewFoto5" class="mt-1 d-none"><img src="" style="max-height: 60px; border-radius: 4px; border: 1px solid #ccc;"></div>
                                            </div>
                                            <div class="col-md-6 mb-2">
                                                <div class="d-flex justify-content-between">
                                                    <label class="form-label fw-bold small">Foto 06:</label>
                                                    <input type="text" class="form-control form-control-sm py-0 px-1 border-0 text-muted" id="legendaFoto6" placeholder="Legenda (ex: Etiqueta ETA)" style="width: 65%; font-size: 8pt; background: #f8f9fa;">
                                                </div>
                                                <input type="file" class="form-control form-control-sm" id="inputFoto6" accept="image/*">
                                                <div id="previewFoto6" class="mt-1 d-none"><img src="" style="max-height: 60px; border-radius: 4px; border: 1px solid #ccc;"></div>
                                            </div>
                                            <div class="col-md-6 mb-2">
                                                <div class="d-flex justify-content-between">
                                                    <label class="form-label fw-bold small">Foto 07:</label>
                                                    <input type="text" class="form-control form-control-sm py-0 px-1 border-0 text-muted" id="legendaFoto7" placeholder="Legenda (ex: Vista Traseira)" style="width: 65%; font-size: 8pt; background: #f8f9fa;">
                                                </div>
                                                <input type="file" class="form-control form-control-sm" id="inputFoto7" accept="image/*">
                                                <div id="previewFoto7" class="mt-1 d-none"><img src="" style="max-height: 60px; border-radius: 4px; border: 1px solid #ccc;"></div>
                                            </div>
                                            <div class="col-md-6 mb-2">
                                                <div class="d-flex justify-content-between">
                                                    <label class="form-label fw-bold small">Foto 08:</label>
                                                    <input type="text" class="form-control form-control-sm py-0 px-1 border-0 text-muted" id="legendaFoto8" placeholder="Legenda (ex: Outros Sinais)" style="width: 65%; font-size: 8pt; background: #f8f9fa;">
                                                </div>
                                                <input type="file" class="form-control form-control-sm" id="inputFoto8" accept="image/*">
                                                <div id="previewFoto8" class="mt-1 d-none"><img src="" style="max-height: 60px; border-radius: 4px; border: 1px solid #ccc;"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Card Ajuste dos Quesitos Periciais (Exibido para Auto de Constatação) -->
                            <div class="card border-0 shadow-sm mb-3 d-none" id="cardQuesitosAdHoc">
                                <div class="card-header bg-white border-bottom-0 pt-3 pb-2 d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="mb-0 fw-bold text-dark"><i class="fas fa-tasks me-2 text-primary"></i>Respostas aos Quesitos Periciais:</h6>
                                        <small class="text-muted">Calculadas automaticamente pelo tipo de adulteração detectado.</small>
                                    </div>
                                    <button class="btn btn-sm btn-outline-secondary" type="button" data-bs-toggle="collapse" data-bs-target="#collapseQuesitos" aria-expanded="false" aria-controls="collapseQuesitos">
                                        <i class="fas fa-sliders-h me-1"></i> Personalizar Quesitos
                                    </button>
                                </div>
                                <div class="collapse" id="collapseQuesitos">
                                    <div class="card-body pt-0">
                                        <div class="mb-2">
                                            <label class="form-label fw-bold small text-primary mb-1">1º Quesito (Adulteração / Remarcação / Supressão):</label>
                                            <input type="text" class="form-control form-control-sm" id="inputQuesito1" placeholder="Resposta ao 1º quesito...">
                                        </div>
                                        <div class="mb-2">
                                            <label class="form-label fw-bold small text-primary mb-1">2º Quesito (Conformidade da Placa e Chassi):</label>
                                            <input type="text" class="form-control form-control-sm" id="inputQuesito2" placeholder="Resposta ao 2º quesito...">
                                        </div>
                                        <div class="mb-2">
                                            <label class="form-label fw-bold small text-primary mb-1">3º Quesito (Necessidade de Metalografia IC/SDS):</label>
                                            <input type="text" class="form-control form-control-sm" id="inputQuesito3" placeholder="Resposta ao 3º quesito...">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Card Delegacia, Comarca e Notificação -->
                            <div class="card border-0 shadow-sm">
                                <div class="card-header bg-white border-bottom-0 pt-3 pb-0">
                                    <h6 class="mb-0 fw-bold text-dark"><i class="fas fa-landmark me-2 text-primary"></i>Comarca, Delegacia e E-mail Institucional:</h6>
                                </div>
                                <div class="card-body">
                                    <div class="row g-2">
                                        <div class="col-md-4 mb-2">
                                            <label class="form-label fw-bold small">Comarca de Destino:</label>
                                            <input type="text" class="form-control text-uppercase" id="inputAlienacaoComarca" value="AFOGADOS DA INGAZEIRA">
                                        </div>
                                        <div class="col-md-4 mb-2">
                                            <label class="form-label fw-bold small">Delegacia / Circunscrição:</label>
                                            <input type="text" class="form-control" id="inputAlienacaoDelegacia" placeholder="Ex: 167ª Circunscrição">
                                        </div>
                                        <div class="col-md-4 mb-2">
                                            <label class="form-label fw-bold small">E-mail Institucional (Intimações):</label>
                                            <input type="email" class="form-control" id="inputAlienacaoEmail" placeholder="Ex: dp167circ.afogados@policiacivil.pe.gov.br">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer bg-light border-top-0">
                            <button type="button" class="btn btn-secondary px-4 fw-bold" data-bs-dismiss="modal">Cancelar</button>
                            <button type="button" class="btn btn-success px-4 fw-bold" id="btnConfirmarAlienacaoAntecipada">
                                <i class="fas fa-check me-1"></i> Confirmar e Abrir no Editor
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ✅ MODAL DE SUGESTÕES PENDENTES DE COLABORADORES -->
            <div class="modal fade" id="modalSugestoesPendentes" tabindex="-1" aria-labelledby="modalSugestoesLabel" aria-hidden="true">
                <div class="modal-dialog modal-xl modal-dialog-scrollable" style="max-width: 950px;">
                    <div class="modal-content border-0 shadow-lg">
                        <div class="modal-header" style="background: linear-gradient(135deg,#ff8c00,#ffd700); color:#fff;">
                            <h5 class="modal-title fw-bold" id="modalSugestoesLabel">
                                <i class="bi bi-people-fill me-2"></i>
                                Sugestões de Envolvidos Aguardando Aprovação
                            </h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body p-0">
                            <div id="listaSugestoesPendentes" class="p-3">
                                <div class="text-center text-muted py-4">
                                    <i class="bi bi-hourglass-split fs-2"></i>
                                    <p class="mt-2">Carregando sugestões...</p>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer bg-light">
                            <small class="text-muted me-auto"><i class="bi bi-info-circle me-1"></i>Abra o BOE para aprovar ou rejeitar cada envolvido diretamente nos chips laranjas.</small>
                            <button type="button" class="btn btn-secondary fw-bold px-4" data-bs-dismiss="modal">Fechar</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal de Pendências (Alertas) - Mantido como estava -->
            <div class="modal fade" id="modalPendencias" tabindex="-1" aria-labelledby="modalPendenciasLabel" aria-hidden="true">
                <div class="modal-dialog modal-xl">
                    <div class="modal-content">
                        <div class="modal-header bg-warning">
                            <h5 class="modal-title text-dark" id="modalPendenciasLabel"><i class="bi bi-exclamation-triangle-fill"></i> Alerta de Procedimentos sem Movimentação <span class="fw-normal small">· ordenados por andamento</span></h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <!-- Banner: quase prontos para concluir (70%+), geralmente esquecidos -->
                            <div class="alert alert-warning d-none align-items-center" id="bannerQuaseProntos" role="alert"></div>

                            <!-- Legenda de Prazos -->
                            <div class="alert alert-light border-warning shadow-sm mb-3" role="alert">
                                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                                    <div>
                                        <i class="bi bi-info-circle-fill text-primary me-2"></i>
                                        <strong>Regras de Inatividade:</strong> Procedimentos que ultrapassam os prazos abaixo aparecem aqui.
                                    </div>
                                    <div class="d-flex gap-2">
                                        <span class="badge bg-danger px-2 py-1"><i class="bi bi-alarm"></i> Alta: > 8d</span>
                                        <span class="badge bg-warning text-dark px-2 py-1"><i class="bi bi-alarm"></i> Média: > 20d</span>
                                        <span class="badge bg-success px-2 py-1"><i class="bi bi-alarm"></i> Baixa: > 50d</span>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Filtros e Busca -->
                            <div class="row g-3 mb-3">
                                <div class="col-md-4">
                                    <label class="form-label small fw-bold">Prioridade</label>
                                    <select class="form-select form-select-sm" id="filtroPrioridade">
                                        <option value="">Todas</option>
                                        <option value="ALTA PRIORIDADE">Alta</option>
                                        <option value="MEDIA PRIORIDADE">Média</option>
                                        <option value="BAIXA PRIORIDADE">Baixa</option>
                                    </select>
                                </div>
                                <div class="col-md-8">
                                    <label class="form-label small fw-bold">Buscar BOE ou IP</label>
                                    <input type="text" class="form-control form-control-sm" id="buscaPendencias" placeholder="Digite BOE ou IP...">
                                </div>
                            </div>

                            <div class="table-responsive">
                                <table class="table table-striped table-hover rounded" id="tabelaPendencias">
                                    <thead class="table-dark">
                                        <tr>
                                            <th style="width: 13%">Prioridade</th>
                                            <th class="text-center" style="width: 10%">Data do Fato</th>
                                            <th class="text-center" style="width: 17%">BOE</th>
                                            <th class="text-center" style="width: 18%">IP</th>
                                            <th class="text-center" style="width: 11%">Última Mov.</th>
                                            <th class="text-center" style="width: 11%">Dias sem Mov.</th>
                                            <th class="text-center" style="width: 15%">Andamento</th>
                                            <th class="text-center" style="width: 9%">Ação</th>
                                        </tr>
                                    </thead>
                                    <tbody id="listaPendencias">
                                        <!-- Preenchido via JS -->
                                    </tbody>
                                </table>
                            </div>
                            
                            <!-- Paginação -->
                            <div class="d-flex justify-content-between align-items-center mt-3">
                                <div class="text-muted small" id="infoPaginacao">Mostrando 0 de 0</div>
                                <nav>
                                    <ul class="pagination pagination-sm mb-0" id="paginacaoPendencias">
                                        <!-- Preenchido via JS -->
                                    </ul>
                                </nav>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal de Erro Removido -->

            <!-- Modal Genérico de Confirmação de Exclusão (Atualizado) -->
            <div class="modal fade" id="modalConfirmacaoGenerico" tabindex="-1" aria-labelledby="modalConfirmacaoGenericoLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header bg-danger text-white">
                            <h5 class="modal-title" id="modalConfirmacaoGenericoLabel">Confirmar Exclusão</h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body" id="modalConfirmacaoGenericoBody">
                            Tem certeza que deseja excluir este registro?
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                            <button type="button" class="btn btn-danger" id="btnConfirmarExclusaoGenerico">Excluir</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ✅ MODAL CONFIGURAÇÕES PESSOAIS (NOVO) -->
            <div class="modal fade" id="modalConfigPessoais" tabindex="-1" aria-labelledby="modalConfigPessoaisLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header" style="background: linear-gradient(135deg, #1e3c72, #2a5298); color: white;">
                            <h5 class="modal-title fw-bold" id="modalConfigPessoaisLabel">
                                <i class="bi bi-gear-fill me-2"></i> Minhas Configurações Padrão
                            </h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <p class="text-muted small mb-4">
                                <i class="bi bi-info-circle-fill me-1"></i> 
                                Os dados preenchidos aqui ficarão salvos <strong>na sua conta</strong> e serão inseridos automaticamente em novos formulários de procedimentos para agilizar o preenchimento.
                            </p>
                            <form id="formConfigPessoais">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold">Delegado</label>
                                        <input type="text" class="form-control" id="configDelegado" placeholder="Ex: Nome Completo">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold">Escrivão</label>
                                        <input type="text" class="form-control" id="configEscrivao" placeholder="Ex: Nome Completo">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold">Delegacia / Circunscrição</label>
                                        <input type="text" class="form-control" id="configDelegacia" placeholder="Ex: 167ª Circunscrição">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold">Cidade</label>
                                        <input type="text" class="form-control" id="configCidade" placeholder="Ex: Afogados da Ingazeira">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold text-primary">Policial 1</label>
                                        <input type="text" class="form-control" id="configPolicial1" placeholder="Ex: Nome Completo">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold text-primary">Policial 2</label>
                                        <input type="text" class="form-control" id="configPolicial2" placeholder="Ex: Nome Completo">
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="modal-footer bg-light">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                            <button type="button" class="btn btn-success fw-bold px-4" id="btnSalvarConfigPessoais">
                                <i class="bi bi-save me-1"></i> Salvar e Aplicar
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal para Importação Híbrida de BOE (Texto ou PDF) substituído por Componente -->
            @include('components.modal_importacao_boe')

            <!-- Modal de Busca/Cadastro de Pessoa (Novo) -->
            <div class="modal fade" id="modalPessoa" tabindex="-1" aria-labelledby="modalPessoaLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="modalPessoaLabel">Adicionar/Buscar Pessoa</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <ul class="nav nav-tabs" id="modalPessoaTabs" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link active" id="pesquisar-tab" data-bs-toggle="tab" data-bs-target="#pesquisar-pane" type="button" role="tab">Pesquisar</button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="cadastrar-tab" data-bs-toggle="tab" data-bs-target="#cadastrar-pane" type="button" role="tab">Cadastrar Novo</button>
                                </li>
                            </ul>
                            <div class="tab-content" id="modalPessoaTabsContent">
                                <!-- Aba de Pesquisa -->
                                <div class="tab-pane fade show active p-3" id="pesquisar-pane" role="tabpanel">
                                    <label for="inputBuscaPessoaModal" class="form-label">Buscar por nome ou alcunha:</label>
                                    <input type="text" class="form-control" id="inputBuscaPessoaModal" placeholder="Digite para buscar...">
                                    <input type="hidden" id="hiddenPessoaIdModal">
                                    <div id="resultadosBuscaPessoa" class="list-group mt-2"></div>
                                </div>
                                <!-- Aba de Cadastro -->
                                <div class="tab-pane fade p-3" id="cadastrar-pane" role="tabpanel">
                                    <form id="formCadPessoaModal">
                                        <div class="row g-3">
                                            <div class="col-md-8">
                                                <label for="inputNomeModal" class="form-label">Nome Completo</label>
                                                <input type="text" class="form-control" id="inputNomeModal" name="nome" required>
                                            </div>
                                            <div class="col-md-4">
                                                <label for="inputAlcunhaModal" class="form-label">Alcunha</label>
                                                <input type="text" class="form-control" id="inputAlcunhaModal" name="alcunha">
                                            </div>
                                            <div class="col-md-4">
                                                <label for="inputNascimentoModal" class="form-label">Data de Nascimento</label>
                                                <input type="date" class="form-control" id="inputNascimentoModal" name="nascimento">
                                            </div>
                                            <!-- Adicione outros campos do cadpessoa aqui conforme necessário -->
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
                            <button type="button" class="btn btn-primary" id="btnSalvarPessoaModal">Salvar</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal de confirmação para remover chip (Novo) -->
            <div class="modal fade" id="modalConfirmacaoChip" tabindex="-1" aria-labelledby="modalConfirmacaoChipLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header bg-danger text-white">
                            <h5 class="modal-title" id="modalConfirmacaoChipLabel">Confirmar Remoção</h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            Deseja remover este envolvido?
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                            <button type="button" class="btn btn-danger" id="btnConfirmarRemoverChip">Remover</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal Dedicado: Auditoria Executiva de Fechamento do Procedimento -->
            <style>
                #modalAuditoriaProcedimento .aud-header {
                    background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 100%);
                    color: #fff;
                    border-bottom: 1px solid rgba(255,255,255,0.12);
                }
                #modalAuditoriaProcedimento .aud-icon-box {
                    width: 42px; height: 42px;
                    border-radius: 10px;
                    background: rgba(255,255,255,0.12);
                    border: 1px solid rgba(255,255,255,0.2);
                    display: flex; align-items: center; justify-content: center;
                    font-size: 1.25rem; color: #93c5fd;
                }
                #modalAuditoriaProcedimento .aud-scope-bar {
                    background: #f8fafc;
                    border-bottom: 1px solid #e2e8f0;
                }
                #modalAuditoriaProcedimento .aud-pill {
                    display: inline-flex; align-items: center; gap: 6px;
                    padding: 4px 10px; border-radius: 6px;
                    font-size: 0.78rem; font-weight: 600;
                    background: #fff; border: 1px solid #cbd5e1; color: #334155;
                }
                #modalAuditoriaProcedimento .aud-pill.active {
                    background: #eff6ff; border-color: #93c5fd; color: #1d4ed8;
                }
                #modalAuditoriaProcedimento .aud-drawer {
                    background: #f1f5f9;
                    border-bottom: 1px solid #cbd5e1;
                }
                #modalAuditoriaProcedimento .aud-oitiva-chip {
                    display: inline-flex; align-items: center; gap: 6px;
                    background: #fff; border: 1px solid #cbd5e1; border-radius: 6px;
                    padding: 5px 10px; font-size: 0.8rem; cursor: pointer;
                    transition: all 0.15s ease;
                }
                #modalAuditoriaProcedimento .aud-oitiva-chip:hover {
                    border-color: #64748b;
                }
                #modalAuditoriaProcedimento .aud-body {
                    background: #f1f5f9;
                    max-height: 66vh;
                    overflow-y: auto;
                }
                #modalAuditoriaProcedimento .aud-section-card {
                    background: #fff;
                    border: 1px solid #e2e8f0;
                    border-left: 4px solid #2563eb;
                    border-radius: 8px;
                    padding: 14px 18px;
                    margin-bottom: 12px;
                    box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
                }
                #modalAuditoriaProcedimento .aud-section-card.tone-amber { border-left-color: #d97706; }
                #modalAuditoriaProcedimento .aud-section-card.tone-indigo { border-left-color: #4f46e5; }
                #modalAuditoriaProcedimento .aud-section-card.tone-crimson { border-left-color: #dc2626; }
                #modalAuditoriaProcedimento .aud-section-card.tone-verdict {
                    border-left-color: #059669;
                    background: linear-gradient(to right, #f0fdf4, #ffffff 35%);
                    border-color: #bbf7d0;
                }
                #modalAuditoriaProcedimento .aud-section-title {
                    font-size: 0.84rem;
                    font-weight: 700;
                    letter-spacing: 0.02em;
                    text-transform: uppercase;
                    color: #0f172a;
                    display: flex; align-items: center; gap: 8px;
                    margin-bottom: 8px;
                    padding-bottom: 6px;
                    border-bottom: 1px solid #f1f5f9;
                }
                #modalAuditoriaProcedimento .aud-bullet {
                    position: relative;
                    padding-left: 16px;
                    margin-bottom: 6px;
                    font-size: 0.9rem;
                    color: #334155;
                    line-height: 1.55;
                }
                #modalAuditoriaProcedimento .aud-bullet::before {
                    content: "";
                    position: absolute; left: 2px; top: 9px;
                    width: 6px; height: 6px; border-radius: 50%;
                    background: #64748b;
                }
                #modalAuditoriaProcedimento .aud-step-dot {
                    display: inline-flex; align-items: center; gap: 6px;
                    font-size: 0.78rem; color: #64748b; font-weight: 500;
                }
            </style>
            <div class="modal fade" id="modalAuditoriaProcedimento" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-xl modal-dialog-centered">
                    <div class="modal-content border-0 shadow-lg overflow-hidden" style="border-radius: 12px;">
                        <!-- Cabeçalho Institucional -->
                        <div class="modal-header aud-header py-3 px-4">
                            <div class="d-flex align-items-center gap-3">
                                <div class="aud-icon-box">
                                    <i class="bi bi-shield-check"></i>
                                </div>
                                <div>
                                    <div class="d-flex align-items-center gap-2">
                                        <h5 class="modal-title fw-bold mb-0" style="font-size: 1.08rem; letter-spacing: -0.01em;">Auditoria Técnica de Fechamento do Procedimento</h5>
                                        <span class="badge bg-white bg-opacity-10 text-light border border-light border-opacity-25 fw-semibold" style="font-size: 0.68rem;">REVISÃO AUTOMATIZADA</span>
                                    </div>
                                    <div class="text-light text-opacity-75 small mt-1" id="audModalSubtitulo" style="font-size: 0.8rem;">
                                        BOE —
                                    </div>
                                </div>
                            </div>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>

                        <!-- Barra Compacta de Acervo Auditado -->
                        <div class="aud-scope-bar py-2 px-4 d-flex align-items-center justify-content-between flex-wrap gap-2">
                            <div class="d-flex align-items-center flex-wrap gap-2">
                                <span class="text-uppercase fw-bold text-secondary" style="font-size: 0.7rem; letter-spacing: 0.04em;">Base Auditada:</span>
                                <span class="aud-pill active" id="audPillBoe"><i class="bi bi-file-earmark-text"></i> Histórico do BOE</span>
                                <span class="aud-pill active" id="audPillEnvolvidos"><i class="bi bi-people"></i> Partes Vinculadas</span>
                                <span class="aud-pill active" id="audPillOitivas"><i class="bi bi-chat-square-quote"></i> <span id="audCountOitivas">Carregando oitivas...</span></span>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <button type="button" class="btn btn-sm btn-outline-secondary py-1 px-2 fw-semibold" id="btnToggleFontesAuditoria" style="font-size: 0.76rem;">
                                    <i class="bi bi-sliders me-1"></i>Ajustar Fontes
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-secondary py-1 px-2" id="btnTogglePromptAuditoria" style="font-size: 0.76rem;" title="Inspecionar prompt técnico enviado">
                                    <i class="bi bi-code-slash"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Gaveta Recolhível: Ajuste de Fontes (fechada por padrão) -->
                        <div class="aud-drawer py-3 px-4" id="drawerFontesAuditoria" style="display: none;">
                            <div class="row g-3 align-items-start">
                                <div class="col-md-4 border-end">
                                    <div class="fw-bold text-dark small mb-2">Documentos Base</div>
                                    <div class="form-check form-switch mb-1">
                                        <input class="form-check-input aud-fonte-trigger" type="checkbox" id="chkAudIncluirBoe" checked>
                                        <label class="form-check-label small fw-semibold" for="chkAudIncluirBoe">Histórico Bruto do BOE</label>
                                    </div>
                                    <div class="form-check form-switch">
                                        <input class="form-check-input aud-fonte-trigger" type="checkbox" id="chkAudIncluirEnvolvidos" checked>
                                        <label class="form-check-label small fw-semibold" for="chkAudIncluirEnvolvidos">Relação de Envolvidos Vinculados</label>
                                    </div>
                                </div>
                                <div class="col-md-8">
                                    <div class="d-flex align-items-center justify-content-between mb-2">
                                        <span class="fw-bold text-dark small">Oitivas Concluídas no Cartório</span>
                                        <button type="button" class="btn btn-link btn-sm p-0 text-decoration-none" id="btnAudMarcarTodasOitivas" style="font-size: 0.75rem;">Marcar / Desmarcar Todas</button>
                                    </div>
                                    <div id="audContainerOitivas" class="d-flex flex-wrap gap-2">
                                        <small class="text-muted">Carregando...</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Gaveta Recolhível: Prompt Técnico (fechada por padrão) -->
                        <div class="bg-dark p-3 border-bottom" id="drawerPromptAuditoria" style="display: none;">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <small class="text-light text-opacity-75 fw-semibold">Prompt Técnico Compilado</small>
                                <button type="button" class="btn btn-sm btn-outline-light py-0 px-2" id="btnAudCopiarPromptRaw" style="font-size: 0.74rem;"><i class="bi bi-clipboard me-1"></i>Copiar Prompt</button>
                            </div>
                            <textarea class="form-control bg-black text-light border-secondary" id="textareaAudPromptRaw" rows="6" style="font-family: 'Fira Code', Consolas, monospace; font-size: 11.5px;"></textarea>
                        </div>

                        <!-- Corpo Principal: Parecer Estruturado -->
                        <div class="modal-body aud-body p-4" id="audViewportParecer">
                            <div class="card border-0 shadow-sm p-4 text-center my-3">
                                <div class="mb-2">
                                    <span class="spinner-border text-primary" style="width: 2rem; height: 2rem;" role="status"></span>
                                </div>
                                <h6 class="fw-bold text-dark mb-1">Auditando Autos do Procedimento</h6>
                                <p class="text-muted small mb-3">Cruzando histórico da ocorrência, partes qualificadas e termos de oitiva colhidos...</p>
                                <div class="d-flex justify-content-center flex-wrap gap-3">
                                    <span class="aud-step-dot"><i class="bi bi-check2-circle text-primary"></i> Leitura do BOE</span>
                                    <span class="aud-step-dot"><i class="bi bi-check2-circle text-primary"></i> Confronto de Oitivas</span>
                                    <span class="aud-step-dot"><i class="bi bi-check2-circle text-primary"></i> Verificação Probatória</span>
                                </div>
                            </div>
                        </div>

                        <!-- Rodapé Executivo -->
                        <div class="modal-footer bg-white border-top py-2 px-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
                            <div class="d-flex align-items-center gap-2">
                                <span class="text-muted small" id="audTimestampStatus"><i class="bi bi-shield-lock me-1"></i>Uso interno — Polícia Judiciária</span>
                            </div>
                            <div class="d-flex align-items-center gap-2 flex-wrap">
                                <button type="button" class="btn btn-sm btn-dark fw-semibold px-3" id="btnAudImprimirParecer" style="display: none;">
                                    <i class="bi bi-printer me-1"></i>Imprimir
                                </button>
                                <button type="button" class="btn btn-sm btn-success fw-semibold px-3" id="btnAudCopiarParecer" style="display: none;">
                                    <i class="bi bi-clipboard-check me-1"></i>Copiar Parecer
                                </button>
                                <button type="button" class="btn btn-sm btn-primary fw-semibold px-3" id="btnAudReanalisar" style="display: none;">
                                    <i class="bi bi-arrow-clockwise me-1"></i>Reanalisar Autos
                                </button>
                                <button type="button" class="btn btn-sm btn-secondary px-3" data-bs-dismiss="modal">Fechar</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal Gerador de Prompts (Envolvidos Individuais) -->
            <div class="modal fade" id="modalPromptGenerator" tabindex="-1" aria-labelledby="modalPromptGeneratorLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-dialog-centered">
                    <div class="modal-content border-0 shadow-lg">
                        <div class="modal-header bg-gradient bg-primary text-white">
                            <h5 class="modal-title fw-bold" id="modalPromptGeneratorLabel"><i class="bi bi-magic me-2"></i>Gerador de Prompt e Roteiro de Perguntas (IA)</h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body p-4">
                            <!-- Envolvido / Escopo Atual -->
                            <div class="alert alert-light border border-primary-subtle d-flex align-items-center justify-content-between mb-3 py-2 px-3">
                                <div>
                                    <small class="text-muted text-uppercase fw-bold" id="promptModalLabelEscopo" style="font-size:0.75rem;">Envolvido Selecionado:</small>
                                    <h6 class="mb-0 fw-bold text-primary" id="promptModalNomePessoa">-</h6>
                                </div>
                                <span class="badge bg-primary px-3 py-2" id="promptModalPapelPessoa">-</span>
                            </div>

                            <!-- Seleção de Fontes de Dados -->
                            <div class="card mb-3 border-0 bg-light">
                                <div class="card-body p-3">
                                    <h6 class="fw-bold mb-2 text-dark d-flex align-items-center" style="font-size: 0.9rem;">
                                        <i class="bi bi-diagram-3 me-2 text-primary"></i>1. Selecione as fontes de informação para a IA cruzar:
                                    </h6>
                                    
                                    <div class="form-check form-switch mb-2">
                                        <input class="form-check-input" type="checkbox" role="switch" id="chkPromptIncluirBoe" checked>
                                        <label class="form-check-label fw-semibold" for="chkPromptIncluirBoe">
                                            📄 Incluir Histórico Bruto do BOE Original
                                        </label>
                                    </div>

                                    <div class="form-check form-switch mb-2">
                                        <input class="form-check-input" type="checkbox" role="switch" id="chkPromptIncluirEnvolvidos" checked>
                                        <label class="form-check-label fw-semibold" for="chkPromptIncluirEnvolvidos">
                                            👥 Incluir lista de envolvidos vinculados (chips)
                                        </label>
                                    </div>

                                    <div class="mt-2 pt-2 border-top">
                                        <div class="d-flex align-items-center justify-content-between mb-2">
                                            <span class="fw-bold text-secondary small">🟢 Oitivas Concluídas no Cartório (Selecione quais cruzar):</span>
                                            <button type="button" class="btn btn-link btn-sm p-0 text-decoration-none" id="btnPromptMarcarTodasOitivas" style="font-size: 0.75rem;">Marcar/Desmarcar Todas</button>
                                        </div>
                                        <div id="containerOitivasDisponiveis" class="d-flex flex-column gap-1 ms-2">
                                            <small class="text-muted italic"><i class="bi bi-info-circle"></i> Carregando oitivas realizadas...</small>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Seleção de Tipo de Prompt -->
                            <div class="mb-3" id="blocoSelectTipoPrompt">
                                <label for="selectTipoPrompt" class="form-label fw-bold text-dark d-flex align-items-center" style="font-size: 0.9rem;">
                                    <i class="bi bi-patch-question me-2 text-primary"></i>2. Tipo de Prompt / Objetivo Desejado:
                                </label>
                                <select class="form-select border-primary" id="selectTipoPrompt">
                                    <option value="">Carregando...</option>
                                </select>
                            </div>

                            <!-- Área do Prompt Gerado (recolhível no modo Auditoria) -->
                            <div class="mb-2" id="blocoTextareaPrompt">
                                <div class="d-flex align-items-center justify-content-between mb-1">
                                    <label for="textareaPromptGerado" class="form-label fw-bold text-dark mb-0" id="labelTextareaPrompt">
                                        <i class="bi bi-card-text me-2 text-success"></i>3. Prompt Gerado (Pronto para copiar):
                                    </label>
                                    <div class="d-flex gap-2">
                                        <button type="button" class="btn btn-sm btn-outline-secondary py-0" id="btnTogglePromptTecnico" style="display: none;">
                                            <i class="bi bi-code-slash me-1"></i>Ver Prompt Técnico
                                        </button>
                                        <button type="button" class="btn btn-sm btn-outline-primary py-0" id="btnAtualizarPromptManual"><i class="bi bi-arrow-clockwise me-1"></i>Regerar</button>
                                    </div>
                                </div>
                                <div id="wrapperTextareaPrompt">
                                    <textarea class="form-control bg-dark text-light p-3" id="textareaPromptGerado" rows="10" style="font-family: 'Fira Code', 'Courier New', monospace; font-size: 12.5px; border-radius: 8px;"></textarea>
                                    <div class="form-text text-warning mt-2" id="avisoHistoricoFaltando" style="display: none;">
                                        <i class="bi bi-exclamation-triangle-fill"></i> Nenhuma fonte selecionada ou disponível. Cole manualmente o texto do BOE/Depoimentos se necessário.
                                    </div>
                                </div>
                            </div>

                            <!-- Resposta Direta da Nossa IA -->
                            <div class="mt-3" id="containerRespostaIA" style="display: none;">
                                <div class="card border-success-subtle shadow-sm">
                                    <div class="card-header bg-success-subtle bg-opacity-50 py-2 px-3 d-flex align-items-center justify-content-between">
                                        <span class="fw-bold text-success-emphasis small" id="tituloResultadoIA"><i class="bi bi-clipboard2-check-fill me-1"></i>Parecer / Análise da Inteligência Artificial</span>
                                        <button type="button" class="btn btn-sm btn-success py-0 px-2" id="btnCopiarRespostaIA" style="display: none;"><i class="bi bi-clipboard me-1"></i>Copiar Relatório</button>
                                    </div>
                                    <div id="boxRespostaIA" class="card-body p-3 bg-white text-dark" style="max-height: 400px; overflow-y: auto; font-size: 0.92rem; line-height: 1.6;"></div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer bg-light d-flex justify-content-between flex-wrap gap-2">
                            <div><span class="badge bg-secondary" id="badgeTipoCrimePrompt"></span></div>
                            <div class="d-flex gap-2 flex-wrap">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
                                <button type="button" class="btn btn-primary fw-semibold" id="btnCopiarPrompt"><i class="bi bi-clipboard me-1"></i> Copiar Prompt</button>
                                <button type="button" class="btn btn-success fw-bold px-3 shadow-sm" id="btnExecutarPromptIA" disabled><i class="bi bi-robot me-1"></i> Gerar com Nossa IA</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal de Dados Complementares do Autor (Novo) -->
            <div class="modal fade" id="modalDadosAutor" tabindex="-1" aria-labelledby="modalDadosAutorLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="modalDadosAutorLabel">Dados Complementares do Autor</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <form id="formDadosAutorModal">
                                <input type="hidden" id="hiddenAutorIndex">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label for="inputInterrogatorio" class="form-label">Interrogatório</label>
                                        <textarea class="form-control" id="inputInterrogatorio" name="interrogatorio" rows="3"></textarea>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="inputNotaCulpa" class="form-label">Nota de Culpa</label>
                                        <textarea class="form-control" id="inputNotaCulpa" name="nota_culpa" rows="3"></textarea>
                                    </div>
                                    <!-- Adicione outros campos complementares do autor aqui -->
                                </div>
                            </form>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
                            <button type="button" class="btn btn-primary" id="btnSalvarDadosAutorModal">Salvar</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal de Dados Complementares da Vítima (Novo) -->
            <div class="modal fade" id="modalDadosVitima" tabindex="-1" aria-labelledby="modalDadosVitimaLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="modalDadosVitimaLabel">Dados Complementares da Vítima</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <form id="formDadosVitimaModal">
                                <input type="hidden" id="hiddenVitimaIndex">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label for="inputInterrogatorioVitima" class="form-label">Relato/Depoimento</label>
                                        <textarea class="form-control" id="inputInterrogatorioVitima" rows="3"></textarea>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="inputNotaVitima" class="form-label">Observações</label>
                                        <textarea class="form-control" id="inputNotaVitima" rows="3"></textarea>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
                            <button type="button" class="btn btn-primary" id="btnSalvarDadosVitimaModal">Salvar</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal de Dados Complementares da Testemunha (Novo) -->
            <div class="modal fade" id="modalDadosTestemunha" tabindex="-1" aria-labelledby="modalDadosTestemunhaLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="modalDadosTestemunhaLabel">Dados Complementares da Testemunha</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <form id="formDadosTestemunhaModal">
                                <input type="hidden" id="hiddenTestemunhaIndex">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label for="inputInterrogatorioTestemunha" class="form-label">Depoimento</label>
                                        <textarea class="form-control" id="inputInterrogatorioTestemunha" rows="3"></textarea>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="inputNotaTestemunha" class="form-label">Observações</label>
                                        <textarea class="form-control" id="inputNotaTestemunha" rows="3"></textarea>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
                            <button type="button" class="btn btn-primary" id="btnSalvarDadosTestemunhaModal">Salvar</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal de Troca de Papel (Novo) -->
            <div class="modal fade" id="modalTrocarPapel" tabindex="-1" aria-labelledby="modalTrocarPapelLabel" aria-hidden="true">
                <div class="modal-dialog modal-sm modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header bg-primary text-white">
                            <h5 class="modal-title" id="modalTrocarPapelLabel">Trocar Papel</h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <label for="selectNovoPapel" class="form-label">Mover para:</label>
                            <select class="form-select" id="selectNovoPapel">
                                <option value="condutores">Condutor</option>
                                <option value="vitimas">Vítima</option>
                                <option value="autores">Autor</option>
                                <option value="testemunhas">Testemunha</option>
                                <option value="outros">Outros</option>
                            </select>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancelar</button>
                            <button type="button" class="btn btn-primary btn-sm" id="btnConfirmarTrocaPapel">Mover</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal de Alerta Removido -->

            <!-- Modal de Escolha de Oitiva (Novo) -->
            <div class="modal fade" id="modalEscolherOitiva" tabindex="-1" aria-labelledby="modalEscolherOitivaLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header bg-primary text-white">
                            <h5 class="modal-title" id="modalEscolherOitivaLabel"><i class="bi bi-file-earmark-text"></i> Escolher Tipo de Termo</h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <p class="mb-3">Selecione qual documento deseja gerar/editar para <strong id="nomeOitivaModal" class="text-primary"></strong>:</p>
                            
                            <div class="list-group">
                                <label class="list-group-item list-group-item-action cursor-pointer">
                                    <input class="form-check-input me-1" type="radio" name="radioTipoOitiva" value="depoimento" id="radioDepoimento">
                                    <strong>Termo de Depoimento</strong> <small class="text-muted d-block ms-4">Padrão para Condutores e Testemunhas</small>
                                </label>
                                <label class="list-group-item list-group-item-action cursor-pointer">
                                    <input class="form-check-input me-1" type="radio" name="radioTipoOitiva" value="declaracao" id="radioDeclaracao">
                                    <strong>Termo de Declaração</strong> <small class="text-muted d-block ms-4">Padrão para Vítimas e Menores</small>
                                </label>
                                <label class="list-group-item list-group-item-action cursor-pointer">
                                    <input class="form-check-input me-1" type="radio" name="radioTipoOitiva" value="interrogatorio" id="radioInterrogatorio">
                                    <strong>Termo de Interrogatório</strong> <small class="text-muted d-block ms-4">Padrão para Autores</small>
                                </label>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                            <button type="button" class="btn btn-primary fw-bold" id="btnConfirmarOitivaModal"><i class="bi bi-check2-circle"></i> Abrir Editor</button>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- Bibliotecas principais -->
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.16/jquery.mask.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.js"></script>

    
    <!-- JS Central do Sistema (Modais Originais Restabelecidos) -->
    <script src="{{ asset('js/core.js') }}?v={{ time() }}"></script>

    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

    <!-- Rotas UNIFICADAS -->
    <script>
        const rotas = {
            inicio: {
                pesquisar: "{{ route('inicio.pesquisar') }}",
                salvar: "{{ route('inicio.salvar') }}",
                buscar: "{{ url('/inicio/buscar') }}",
                buscarPorBoe: "{{ url('/inicio/buscar-por-boe') }}",
                atualizar: "{{ url('/inicio/atualizar') }}",
                excluir: "{{ url('/inicio/excluir') }}"
            },
            tarefas: {
                base: "{{ url('/tarefas') }}"
            },
            condutor: {
                pesquisar: "{{ route('condutor.apfd.pesquisar') }}",
                salvar: "{{ route('condutor.apfd.salvar') }}",
                buscar: "{{ url('/condutor-apfd/buscar') }}",
                atualizar: "{{ url('/condutor-apfd/atualizar') }}",
                excluir: "{{ url('/condutor-apfd/excluir') }}",
                ultimos: "{{ route('condutor.apfd.ultimos') }}"
            },
            vitima1: {
                pesquisar: "{{ url('/vitima1/pesquisar') }}",
                salvar: "{{ url('/vitima1/salvar') }}",
                buscar: "{{ url('/vitima1/buscar') }}",
                atualizar: "{{ url('/vitima1/atualizar') }}",
                excluir: "{{ url('/vitima1/excluir') }}"
            },
            testemunha1: {
                pesquisar: "{{ url('/testemunha1/pesquisar') }}",
                salvar: "{{ url('/testemunha1/salvar') }}",
                buscar: "{{ url('/testemunha1/buscar') }}",
                atualizar: "{{ url('/testemunha1/atualizar') }}",
                excluir: "{{ url('/testemunha1/excluir') }}"
            },
            autor1: {
                pesquisar: "{{ url('/autor1/pesquisar') }}",
                salvar: "{{ url('/autor1/salvar') }}",
                buscar: "{{ url('/autor1/buscar') }}",
                atualizar: "{{ url('/autor1/atualizar') }}",
                excluir: "{{ url('/autor1/excluir') }}"
            },
            outro: {
                pesquisar: "{{ route('outro.pesquisar') }}",
                salvar: "{{ route('outro.salvar') }}",
                buscar: "{{ url('/outro/buscar') }}",
                atualizar: "{{ url('/outro/atualizar') }}",
                excluir: "{{ url('/outro/excluir') }}"
            }
        };
    </script>

    <!-- ✅ CORREÇÃO: Rotas PRIMEIRO (cache-busting p/ evitar JS antigo no navegador) -->
    <script src="{{ asset('js/rotas_impressao.js') }}?v={{ time() }}_parteServico"></script>

    <!-- Chart.js para os gráficos de Distribuição de Status -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>

    <!-- ✅✅✅ ORDEM CORRIGIDA DOS SCRIPTS -->
    <script src="{{ asset('js/vinculos_boe_simples.js') }}?v={{ time() }}"></script>
    <script src="{{ asset('js/vinculos_completo.js') }}?v={{ time() }}"></script>
    <script src="{{ asset('js/script.js') }}?v={{ time() }}_legibilidadeResultados"></script>
    <script src="{{ asset('js/tarefas_andamento.js') }}?v={{ time() }}_tarefasAndamento"></script>
    <script src="{{ asset('js/menu_lateral.js') }}?v={{ time() }}"></script>
    <script src="{{ asset('js/config_pessoais.js') }}?v={{ time() }}"></script>
    <script src="{{ asset('js/script_apfd.js') }}?v={{ time() }}_fix3"></script>
    <script>
        // Lógica de Alertas de Pendências com Filtros e Paginação
        $(document).ready(function() {
            let todasPendencias = [];
            let pendenciasFiltradas = [];
            let paginaAtual = 1;
            const itensPorPagina = 7;

            // ── Verificações ao carregar ──────────────────────────────
            verificarPendencias();
            verificarSugestoesPendentes();
            // Atualizar sugestões a cada 30 segundos
            setInterval(verificarSugestoesPendentes, 30000);

            // ── Botão Pendências de Procedimentos ────────────────────
            $('#btnAlertas').click(function() {
                $('#modalPendencias').modal('show');
                renderizarPendencias();
            });

            // ── Botão Sugestões de Colaboradores ─────────────────────
            $('#btnSugestoesPendentes').click(function() {
                verificarSugestoesPendentes(true); // força recarregar e abre modal
            });

            // ── Lógica de Sugestões ───────────────────────────────────
            function verificarSugestoesPendentes(abrirModal) {
                $.ajax({
                    url: '/boe/vinculos/sugestoes-pendentes',
                    method: 'GET',
                    success: function(resp) {
                        if (resp.success && resp.count > 0) {
                            $('#btnSugestoesPendentes').removeClass('d-none');
                            $('#badgeSugestoes').text(resp.count);
                            if (abrirModal) {
                                renderizarSugestoes(resp.data);
                                $('#modalSugestoesPendentes').modal('show');
                            }
                        } else {
                            $('#btnSugestoesPendentes').addClass('d-none');
                            if (abrirModal) {
                                renderizarSugestoes([]);
                                $('#modalSugestoesPendentes').modal('show');
                            }
                        }
                    }
                });
            }

            function renderizarSugestoes(grupos) {
                const $lista = $('#listaSugestoesPendentes');
                if (!grupos || grupos.length === 0) {
                    $lista.html(`
                        <div class="text-center text-muted py-5">
                            <i class="bi bi-check-circle fs-1 text-success"></i>
                            <p class="mt-3 fs-5">Nenhuma sugestão pendente!</p>
                            <small>Todos os envolvidos sugeridos já foram processados.</small>
                        </div>`);
                    return;
                }

                let html = '';
                grupos.forEach(function(grupo) {
                    html += `
                        <div class="card mb-3 border-warning shadow-sm">
                            <div class="card-header d-flex justify-content-between align-items-center"
                                 style="background:linear-gradient(135deg,#fff3cd,#ffeaa7);">
                                <div>
                                    <i class="bi bi-file-earmark-text text-warning me-2"></i>
                                    <strong>BOE: ${grupo.boe}</strong>
                                </div>
                                <span class="badge bg-warning text-dark">${grupo.sugestoes.length} sugestão(ões)</span>
                            </div>
                            <ul class="list-group list-group-flush">`;
                    grupo.sugestoes.forEach(function(s) {
                        const tipoLabel = {CONDUTOR:'Condutor',VITIMA:'Vítima',AUTOR:'Autor',TESTEMUNHA:'Testemunha',OUTRO:'Outro'}[s.tipo_vinculo] || s.tipo_vinculo;
                        const dataStr = s.created_at ? new Date(s.created_at).toLocaleString('pt-BR') : '';
                        html += `
                                <li class="list-group-item py-2 px-3">
                                    <div class="d-flex align-items-center flex-nowrap w-100">
                                        <span class="badge bg-secondary me-2 flex-shrink-0" style="min-width: 85px;">${tipoLabel}</span>
                                        <span class="fw-bold text-uppercase text-truncate me-2" style="flex-grow: 1; font-size: 0.9rem;">${s.pessoa_nome}</span>
                                        <div class="text-muted small text-nowrap flex-shrink-0" style="font-size: 0.75rem;">
                                            <i class="bi bi-person me-1"></i>por <span class="text-dark fw-semibold">${s.criado_por_nome}</span>
                                            <span class="mx-1">|</span>
                                            <i class="bi bi-clock me-1"></i>${dataStr}
                                        </div>
                                    </div>
                                </li>`;
                    });
                    html += `
                            </ul>
                            <div class="card-footer text-end py-2 bg-light">
                                <button type="button" class="btn btn-sm btn-warning fw-bold" onclick="carregarBoeSugerido('${grupo.boe}')">
                                    <i class="bi bi-box-arrow-in-right me-1"></i>Abrir BOE e Revisar
                                </button>
                            </div>
                        </div>`;
                });
                $lista.html(html);
            }

            // Função global para ser chamada pelo onclick do botão gerado
            window.carregarBoeSugerido = function(boe) {
                $('#modalSugestoesPendentes').modal('hide');
                
                // Mudar para a aba de Início principal
                $('#abasPrincipais a[href="#aba-inicio"]').tab('show');
                // Ir para a sub-aba APFD | IP (onde fica a pesquisa)
                $('#subAbasInicio a[href="#dados"]').tab('show');
                
                // Tenta carregar os dados diretamente via AJAX para abrir a ficha imediatamente
                $.ajax({
                    url: '/inicio/pesquisar',
                    method: 'GET',
                    data: {
                        filtro: 'BOE',
                        termo: boe
                    },
                    success: function(resp) {
                        if (resp.success && resp.data && resp.data.length > 0) {
                            // Carrega a ficha APFD do primeiro resultado exato
                            OcorrenciasApp.carregarDadosRegistro(resp.data[0].id);
                            // Rolar para o topo suavemente para ver o form preenchido
                            $('html, body').animate({scrollTop: 0}, 'fast');
                        } else {
                            // Fallback clássico caso não retorne via API
                            $('#ddlFiltro').val('BOE');
                            $('#txtPesquisa').val(boe);
                            $('#btnPesquisar').click();
                            $('html, body').animate({scrollTop: 0}, 'fast');
                        }
                    },
                    error: function() {
                        // Faz a pesquisa normal se a requisição AJAX falhar
                        $('#ddlFiltro').val('BOE');
                        $('#txtPesquisa').val(boe);
                        $('#btnPesquisar').click();
                        $('html, body').animate({scrollTop: 0}, 'fast');
                    }
                });
            };

            // Event listeners para filtros
            $('#filtroPrioridade, #filtroAno').change(function() {
                aplicarFiltros();
            });

            $('#buscaPendencias').on('input', function() {
                aplicarFiltros();
            });

            function verificarPendencias() {
                $.get("{{ route('inicio.buscarPendencias') }}", function(response) {
                    console.log('🔍 DEBUG: Total de pendências recebidas:', response.count);
                    console.log('🔍 DEBUG: Dados:', response.data);
                    
                    if (response.success && response.count > 0) {
                        $('#btnAlertas').show();
                        // Badge mostra o total; se houver quase-prontos, indica no titulo
                        $('#badgeAlertas').text(response.count);
                        if (response.quase_prontos > 0) {
                            $('#btnAlertas').attr('title', response.quase_prontos + ' quase pronto(s) para finalizar');
                        }
                        // Banner de alerta no topo do modal
                        if (response.quase_prontos > 0) {
                            $('#bannerQuaseProntos').html(
                                '<i class="bi bi-bell-fill me-1"></i><strong>' + response.quase_prontos +
                                ' procedimento(s)</strong> com 70%+ de andamento (prontos: ' + response.prontos +
                                ') — provavelmente esquecidos. Estao no topo da lista.'
                            ).removeClass('d-none');
                        } else {
                            $('#bannerQuaseProntos').addClass('d-none');
                        }
                        todasPendencias = response.data;
                        pendenciasFiltradas = [...todasPendencias];
                        
                        // Preencher filtro de anos
                        preencherFiltroAnos();
                        
                        // Atualizar resumo
                        atualizarResumo();
                        
                        // Renderizar primeira página
                        renderizarPendencias();
                    } else {
                        $('#btnAlertas').hide();
                    }
                });
            }

            function preencherFiltroAnos() {
                const anos = [...new Set(todasPendencias.map(item => {
                    return new Date(item.updated_at).getFullYear();
                }))].sort((a, b) => b - a);
                
                let options = '<option value="">Todos</option>';
                anos.forEach(ano => {
                    options += `<option value="${ano}">${ano}</option>`;
                });
                $('#filtroAno').html(options);
            }

            function atualizarResumo() {
                const alta = pendenciasFiltradas.filter(p => p.prioridade === 'ALTA PRIORIDADE').length;
                const media = pendenciasFiltradas.filter(p => p.prioridade === 'MEDIA PRIORIDADE').length;
                const baixa = pendenciasFiltradas.filter(p => p.prioridade === 'BAIXA PRIORIDADE').length;
                
                $('#resumoPendencias').html(`
                    <span class="badge bg-danger">${alta} Alta</span>
                    <span class="badge bg-warning text-dark">${media} Média</span>
                    <span class="badge bg-success">${baixa} Baixa</span>
                `);
            }

            function aplicarFiltros() {
                const prioridadeSelecionada = $('#filtroPrioridade').val();
                const anoSelecionado = $('#filtroAno').val();
                const termoBusca = $('#buscaPendencias').val().toUpperCase();

                pendenciasFiltradas = todasPendencias.filter(item => {
                    // Filtro de prioridade
                    if (prioridadeSelecionada && item.prioridade !== prioridadeSelecionada) {
                        return false;
                    }

                    // Filtro de ano
                    if (anoSelecionado) {
                        const anoItem = new Date(item.updated_at).getFullYear();
                        if (anoItem != anoSelecionado) {
                            return false;
                        }
                    }

                    // Busca por BOE ou IP
                    if (termoBusca) {
                        const boe = (item.BOE || '').toUpperCase();
                        const ip = (item.IP || '').toUpperCase();
                        if (!boe.includes(termoBusca) && !ip.includes(termoBusca)) {
                            return false;
                        }
                    }

                    return true;
                });

                paginaAtual = 1;
                atualizarResumo();
                renderizarPendencias();
            }

            // ── Coluna de Andamento (%) com o percentual de completude ─────
            function colunaAndamento(item) {
                if (item.percentual === null || item.percentual === undefined) {
                    return '<span class="text-muted small">—</span>';
                }
                const pct = item.percentual;
                let cor = 'bg-danger', faixaTxt = 'Iniciando';
                if (pct >= 100)       { cor = 'bg-success';  faixaTxt = 'Pronto!'; }
                else if (pct >= 70)   { cor = 'bg-warning';  faixaTxt = 'Quase pronto'; }
                else if (pct >= 40)   { cor = 'bg-info';     faixaTxt = 'Em andamento'; }

                const oit = (item.oitivas_total > 0)
                    ? `<div class="text-muted" style="font-size:0.68rem;">${item.oitivas_feitas}/${item.oitivas_total} oitivas</div>`
                    : '';

                const alerta = (pct >= 70)
                    ? '<i class="bi bi-bell-fill text-warning ms-1" title="Pouco para concluir"></i>'
                    : '';

                return `
                    <div class="d-flex flex-column align-items-center">
                        <span class="fw-bold" style="font-size:0.85rem;">${pct}%${alerta}</span>
                        <div class="progress w-100 mt-1" style="height:5px; border-radius:4px;">
                            <div class="progress-bar ${cor}" role="progressbar" style="width:${pct}%"></div>
                        </div>
                        <div class="text-muted" style="font-size:0.68rem;">${faixaTxt}</div>
                        ${oit}
                    </div>`;
            }

            function renderizarPendencias() {
                const inicio = (paginaAtual - 1) * itensPorPagina;
                const fim = inicio + itensPorPagina;
                const itensPagina = pendenciasFiltradas.slice(inicio, fim);

                let html = '';
                if (itensPagina.length === 0) {
                    html = '<tr><td colspan="8" class="text-center text-muted py-4">Nenhum procedimento encontrado.</td></tr>';
                } else {
                    itensPagina.forEach(function(item) {
                        let badgeClass = 'bg-secondary';
                        if(item.prioridade === 'ALTA PRIORIDADE') badgeClass = 'bg-danger';
                        else if(item.prioridade === 'MEDIA PRIORIDADE') badgeClass = 'bg-warning text-dark';
                        else if(item.prioridade === 'BAIXA PRIORIDADE') badgeClass = 'bg-success';

                        html += `
                            <tr>
                                <td class="align-middle"><span class="badge ${badgeClass} w-100 py-2">${item.prioridade}</span></td>
                                <td class="text-center align-middle">${item.data_fato || '-'}</td>
                                <td class="text-center align-middle font-monospace fw-bold text-primary">${item.BOE || '-'}</td>
                                <td class="text-center align-middle font-monospace">${item.IP || '-'}</td>
                                <td class="text-center align-middle">${item.data_ult_mov}</td>
                                <td class="text-center align-middle">
                                    <span class="text-danger fw-bold fs-6">${item.dias_parado} dias</span>
                                    <div class="progress mt-1" style="height: 4px;">
                                        <div class="progress-bar ${item.dias_parado > 50 ? 'bg-danger' : 'bg-warning'}" role="progressbar" style="width: ${Math.min(item.dias_parado, 100)}%"></div>
                                    </div>
                                </td>
                                <td class="text-center align-middle">
                                    ${colunaAndamento(item)}
                                </td>
                                <td class="text-center align-middle">
                                    <button class="btn btn-sm btn-outline-primary btn-carregar-pendencia shadow-sm" data-id="${item.id}">
                                        <i class="bi bi-box-arrow-in-right"></i> Abrir
                                    </button>
                                </td>
                            </tr>
                        `;
                    });
                }
                
                $('#listaPendencias').html(html);
                renderizarPaginacao();
                atualizarInfoPaginacao(inicio, fim);

                // Bind click do botão carregar
                $('.btn-carregar-pendencia').click(function() {
                    let id = $(this).data('id');
                    $('#modalPendencias').modal('hide');
                    OcorrenciasApp.carregarDadosRegistro(id);
                });
            }

            function renderizarPaginacao() {
                const totalPaginas = Math.ceil(pendenciasFiltradas.length / itensPorPagina);
                let html = '';

                if (totalPaginas > 1) {
                    // Botão Anterior
                    html += `
                        <li class="page-item ${paginaAtual === 1 ? 'disabled' : ''}">
                            <a class="page-link" href="#" data-pagina="${paginaAtual - 1}">Anterior</a>
                        </li>
                    `;

                    // Números das páginas
                    for (let i = 1; i <= totalPaginas; i++) {
                        if (i === 1 || i === totalPaginas || (i >= paginaAtual - 1 && i <= paginaAtual + 1)) {
                            html += `
                                <li class="page-item ${i === paginaAtual ? 'active' : ''}">
                                    <a class="page-link" href="#" data-pagina="${i}">${i}</a>
                                </li>
                            `;
                        } else if (i === paginaAtual - 2 || i === paginaAtual + 2) {
                            html += '<li class="page-item disabled"><span class="page-link">...</span></li>';
                        }
                    }

                    // Botão Próximo
                    html += `
                        <li class="page-item ${paginaAtual === totalPaginas ? 'disabled' : ''}">
                            <a class="page-link" href="#" data-pagina="${paginaAtual + 1}">Próximo</a>
                        </li>
                    `;
                }

                $('#paginacaoPendencias').html(html);

                // Bind clicks de paginação
                $('.page-link').click(function(e) {
                    e.preventDefault();
                    const novaPagina = parseInt($(this).data('pagina'));
                    if (novaPagina && novaPagina !== paginaAtual) {
                        paginaAtual = novaPagina;
                        renderizarPendencias();
                    }
                });
            }

            function atualizarInfoPaginacao(inicio, fim) {
                const total = pendenciasFiltradas.length;
                const mostrando = Math.min(fim, total);
                $('#infoPaginacao').text(`Mostrando ${inicio + 1}-${mostrando} de ${total}`);
            }
        });
    </script>
    <!-- Modal do Cropper.js -->
    <div class="modal fade" id="modalCropEnvolvido" tabindex="-1" data-bs-backdrop="static">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Recortar Foto do Envolvido</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-center bg-dark">
                    <div style="max-height: 500px; max-width: 100%; overflow: hidden;">
                        <img id="imageToCrop" src="" style="max-width: 100%; display: block;">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-primary" id="btnConfirmCrop">
                        <i class="bi bi-crop"></i> Cortar e Salvar
                    </button>
                </div>
            </div>
        </div>
    </div>

    @include('partials.modal_reconhecimento')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.js"></script>
    <script src="{{ asset('js/DocumentoService.js') }}?v={{ time() }}"></script>
    <script src="{{ asset('js/chips_envolvidos.js') }}?v={{ time() }}_novoVisualChips"></script>
    <script src="{{ asset('js/script_condutor_apfd.js') }}?v={{ time() }}"></script>
    <script src="{{ asset('js/script_vitima1.js') }}?v={{ time() }}"></script>
    <script src="{{ asset('js/script_testemunha1.js') }}?v={{ time() }}"></script>
    <script src="{{ asset('js/script_autor1.js') }}?v={{ time() }}"></script>
    <script src="{{ asset('js/script_outros.js') }}?v={{ time() }}"></script>
    <script src="{{ asset('js/fotos_envolvidos.js') }}?v={{ time() }}"></script>

    <!-- Script para atualizar data/hora -->
    <script>
        function updateDateTime() {
            const now = new Date();
            const options = {
                day: '2-digit',
                month: '2-digit',
                year: 'numeric',
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit'
            };
            document.getElementById('currentDateTime').textContent = now.toLocaleDateString('pt-BR', options);
        }

        setInterval(updateDateTime, 1000);
        updateDateTime();
    </script>

    <script>
        $(document).ready(function() {
            function toggleDataStatus() {
                var val = $('#inputStatus').val();
                if (val === 'Remetido a Justiça' || val === 'Concluído' || val === 'Remetido à Justiça') {
                    $('#divDataStatus').fadeIn();
                } else {
                    $('#divDataStatus').fadeOut();
                    $('#inputDataStatus').val('');
                }
            }

            $('#inputStatus').on('change', toggleDataStatus);
            // Executa no load também para caso de edição
            setTimeout(toggleDataStatus, 500);
            
            // Para garantir que recarregue o dado no edit, escuta também customEvent se houver
            $(document).on('click', '.btn-editar-grid', function() {
                setTimeout(toggleDataStatus, 1000);
            });
        });
    </script>

    <script>
        // Permissões
        window._userPerms = {
            gerar_prompts: {{ (Auth::check() && isset(Auth::user()->permissions['gerar_prompts']) && !Auth::user()->permissions['gerar_prompts']) ? 'false' : 'true' }}
        };

        // Definir as rotas para a intimação
        var rotasIntimacao = {
            pesquisar: "{{ route('intimacao.pesquisar') }}",
            salvar: "{{ route('intimacao.salvar') }}",
            buscar: "{{ route('intimacao.buscar', '') }}",
            atualizar: "{{ route('intimacao.atualizar', '') }}",
            excluir: "{{ route('intimacao.excluir', '') }}",
            controlePeriodo: "{{ route('intimacao.controle.periodo') }}",
            ultimos: "{{ route('intimacao.ultimos') }}",
            editor: "{{ route('intimacao.editor', '') }}"
        };

        // Rotas de impressão específicas para intimação
        var rotasImpressaoIntimacao = {
            'EDITOR DE INTIMAÇÃO': "{{ route('intimacao.editor', '--DADOS--') }}"
        };
    </script>
    <!-- Flatpickr JS -->
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://npmcdn.com/flatpickr/dist/l10n/pt.js"></script>




    <script src="{{ asset('js/script_intimacao.js') }}?v={{ time() }}"></script>

    {{-- Auto-carregar registro se vier com ?abrir_id= ou ?boe= --}}
    <script>
    (function() {
        const params = new URLSearchParams(window.location.search);
        const abrirId = params.get('abrir_id');
        const boeParam = params.get('boe');

        const ativarAbaFormulario = () => {
            if (typeof $ !== 'undefined') {
                $('#abasPrincipais a[href="#aba-inicio"]').tab('show');
                $('#subAbasInicio a[href="#dados"]').tab('show');
            }
            window.scrollTo({ top: 0, behavior: 'smooth' });
        };

        if (abrirId) {
            const tentarCarregar = (tentativas) => {
                if (window.OcorrenciasApp && typeof window.OcorrenciasApp.carregarDadosRegistro === 'function') {
                    ativarAbaFormulario();
                    window.OcorrenciasApp.carregarDadosRegistro(parseInt(abrirId, 10));
                    history.replaceState(null, '', '/ip-apfd');
                } else if (tentativas > 0) {
                    setTimeout(() => tentarCarregar(tentativas - 1), 300);
                }
            };
            $(document).ready(function() {
                setTimeout(() => tentarCarregar(20), 500);
            });
        } else if (boeParam) {
            const tentarCarregarBoe = (tentativas) => {
                if (window.OcorrenciasApp && typeof window.OcorrenciasApp.carregarDadosRegistro === 'function') {
                    fetch(`/inicio/buscar-por-boe/${encodeURIComponent(boeParam)}`)
                        .then(res => res.json())
                        .then(data => {
                            if (data.success && data.data && data.data.id) {
                                ativarAbaFormulario();
                                window.OcorrenciasApp.carregarDadosRegistro(parseInt(data.data.id, 10));
                                history.replaceState(null, '', '/ip-apfd');
                            }
                        })
                        .catch(err => console.error('Erro ao auto-carregar por BOE:', err));
                } else if (tentativas > 0) {
                    setTimeout(() => tentarCarregarBoe(tentativas - 1), 300);
                }
            };
            $(document).ready(function() {
                setTimeout(() => tentarCarregarBoe(20), 500);
            });
        }
    })();
    </script>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const btnFormatar = document.getElementById('btnFormatarApreensaoLimpa');
        if (btnFormatar) {
            btnFormatar.addEventListener('click', function() {
                const ta = document.getElementById('inputApreensao');
                if (!ta || !ta.value.trim()) {
                    if (typeof Swal !== 'undefined') Swal.fire('Aviso', 'Nenhum texto de apreensão para formatar.', 'info');
                    return;
                }

                let texto = ta.value;
                let linhas = texto.split('\n');
                let limpas = [];
                let contador = 1;

                linhas.forEach(linha => {
                    let l = linha.trim();
                    if (!l) return;

                    // Se for título de grupo
                    if (l.startsWith('<strong>') || l.startsWith('Objetos apreendidos')) {
                        limpas.push('\n' + l);
                        return;
                    }

                    // Remover sujeiras redundantes do BOE
                    l = l.replace(/,\s*Mod:\s*NÃO INFORMADO/gi, '');
                    l = l.replace(/,\s*número de série\s*NÃO INFORMADO/gi, '');
                    l = l.replace(/Marca:\s*NÃO INFORMADO,\s*/gi, '');
                    l = l.replace(/Cor:\s*NÃO INFORMADO,\s*/gi, '');
                    l = l.replace(/([A-Za-zÀ-ÖØ-öø-ÿ])Quantidade\b/gi, '$1');
                    l = l.replace(/\bQuantidade\b/gi, '');
                    l = l.replace(/;\s*$/g, '').replace(/\.\s*$/g, '');
                    l = l.replace(/\s{2,}/g, ' ').trim();

                    if (l) {
                        let num = String(contador++).padStart(2, '0');
                        limpas.push(`ITEM ${num}: ${l}.`);
                    }
                });

                ta.value = limpas.join('\n').trim();

                const badge = document.getElementById('badgeContadorItens');
                if (badge) badge.innerText = (contador - 1) + ' itens formatados';

                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Apreensão Formatada!',
                        text: 'Todas as redundâncias (NÃO INFORMADO) foram removidas e a lista foi organizada.',
                        timer: 2000,
                        showConfirmButton: false
                    });
                }
            });
        }

        const btnAbrirVeiculo = document.getElementById('btnAbrirVeiculoDoBoe');
        if (btnAbrirVeiculo) {
            btnAbrirVeiculo.addEventListener('click', function() {
                const inputBoe = document.getElementById('inputBOE') || document.getElementById('inputBoe');
                const boe = inputBoe ? inputBoe.value.trim() : '';
                if (boe) {
                    window.open('/wf-veiculo?boe=' + encodeURIComponent(boe), '_blank');
                } else {
                    if (typeof Swal !== 'undefined') {
                        Swal.fire('Aviso', 'Informe ou extraia um BOE no procedimento primeiro.', 'info');
                    } else {
                        alert('Informe ou extraia um BOE no procedimento primeiro.');
                    }
                }
            });
        }
    });
    </script>

    <!-- Modal para Selecionar Envolvido para Intimação -->
    <div class="modal fade" id="modalSelecionarIntimacao" tabindex="-1" aria-labelledby="modalSelecionarIntimacaoLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content shadow-lg border-0 rounded-4">
                <div class="modal-header border-bottom py-3 px-4 bg-light rounded-top-4">
                    <div class="d-flex align-items-center gap-2">
                        <div class="rounded-circle d-flex align-items-center justify-content-center text-white" style="width: 34px; height: 34px; background: linear-gradient(135deg, #1d4ed8 0%, #2563eb 100%);">
                            <i class="bi bi-envelope-paper-fill fs-6"></i>
                        </div>
                        <div>
                            <h6 class="modal-title fw-bold text-dark fs-6" id="modalSelecionarIntimacaoLabel">Gerar Intimação Policial</h6>
                            <small class="text-muted" id="subtituloModalIntimacao">Selecione quem você deseja intimar agora</small>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-3">
                    <div class="alert alert-primary d-flex align-items-center py-2 px-3 mb-3 rounded-3 border-0 shadow-sm" style="font-size: 0.85rem;">
                        <i class="bi bi-info-circle-fill me-2 fs-5 text-primary flex-shrink-0"></i>
                        <span>Clique no botão <strong>"Intimar"</strong> ao lado do envolvido desejado para abrir o formulário já 100% preenchido.</span>
                    </div>
                    <div class="list-group list-group-flush gap-2" id="listaPessoasIntimacao">
                        <!-- Itens renderizados via JS -->
                    </div>
                </div>
                <div class="modal-footer bg-light border-top py-2 px-3 rounded-bottom-4 d-flex justify-content-between">
                    <small class="text-muted"><i class="bi bi-check-circle me-1"></i>Abre o formulário de intimação com qualificação completa.</small>
                    <button type="button" class="btn btn-sm btn-secondary px-3" data-bs-dismiss="modal">Fechar</button>
                </div>
            </div>
        </div>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        function obterEnvolvidosPorTipo(tipo) {
            const tipoPlural = tipo.endsWith('s') ? tipo : tipo + 's';
            const tipoSingular = tipo.endsWith('s') ? tipo.slice(0, -1) : tipo;
            let lista = [];

            // 1. OcorrenciasApp
            if (window.OcorrenciasApp && window.OcorrenciasApp.envolvidos && Array.isArray(window.OcorrenciasApp.envolvidos[tipoPlural])) {
                window.OcorrenciasApp.envolvidos[tipoPlural].forEach((nome, idx) => {
                    const vinc = (window.OcorrenciasApp.vinculos && window.OcorrenciasApp.vinculos[tipoPlural]) ? window.OcorrenciasApp.vinculos[tipoPlural][idx] : null;
                    const n = (typeof nome === 'string') ? nome.trim() : (nome.nome || '');
                    if (n) {
                        lista.push({
                            nome: n,
                            id: vinc ? (vinc.pessoa_id || null) : null,
                            tipo: tipoSingular
                        });
                    }
                });
            }

            // 2. window.envolvidosChips
            if (lista.length === 0 && window.envolvidosChips && Array.isArray(window.envolvidosChips[tipoPlural])) {
                window.envolvidosChips[tipoPlural].forEach(item => {
                    const n = typeof item === 'string' ? item.trim() : (item.nome || '');
                    if (n) {
                        lista.push({
                            nome: n,
                            id: item.id || null,
                            tipo: tipoSingular
                        });
                    }
                });
            }

            // 3. Fallback: ler do DOM dos chips
            if (lista.length === 0) {
                const containerId = '#chips' + tipoPlural.charAt(0).toUpperCase() + tipoPlural.slice(1);
                $(containerId).find('.chip-premium, [data-tipo], .badge').each(function() {
                    const n = $(this).find('strong, .text-truncate').first().text().replace(/\(NÃO SALVO\)/gi, '').trim();
                    if (n && !lista.some(x => x.nome === n)) {
                        lista.push({
                            nome: n,
                            id: $(this).data('id') || null,
                            tipo: tipoSingular
                        });
                    }
                });
            }

            return lista;
        }

        function abrirIntimacaoDireta(pessoa, condicaoLegal) {
            const boe = (document.getElementById('inputBOE')?.value || document.getElementById('inputBoe')?.value || '').trim();
            const delegado = (document.getElementById('inputDelegado')?.value || '').trim();
            const escrivao = (document.getElementById('inputEscrivao')?.value || '').trim();
            const delegacia = (document.getElementById('inputDelegacia')?.value || '').trim();
            const cidade = (document.getElementById('inputCidade')?.value || '').trim();

            const params = new URLSearchParams();
            if (boe) params.set('boe', boe);
            if (pessoa.nome) params.set('nome', pessoa.nome);
            if (condicaoLegal) params.set('condicao', condicaoLegal);
            if (pessoa.id && !isNaN(pessoa.id) && pessoa.id < 1000000000000) params.set('id', pessoa.id);
            if (delegado) params.set('delegado', delegado);
            if (escrivao) params.set('escrivao', escrivao);
            if (delegacia) params.set('delegacia', delegacia);
            if (cidade) params.set('cidade', cidade);

            window.open('/intimacao?' + params.toString(), '_blank');
        }

        function executarFluxoIntimacao(tipoGrupo) {
            const mapaCondicao = {
                'condutores': 'CONDUTOR',
                'autores': 'INVESTIGADO',
                'vitimas': 'VITIMA',
                'testemunhas': 'TESTEMUNHA',
                'outros': 'DECLARANTE'
            };
            const nomesGrupo = {
                'condutores': 'Condutor',
                'autores': 'Autor / Investigado',
                'vitimas': 'Vítima',
                'testemunhas': 'Testemunha',
                'outros': 'Outros / Declarante'
            };

            const condicaoLegal = mapaCondicao[tipoGrupo] || 'TESTEMUNHA';
            const pessoas = obterEnvolvidosPorTipo(tipoGrupo);

            if (!pessoas || pessoas.length === 0) {
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'info',
                        title: 'Nenhum envolvido encontrado',
                        text: `Não há nenhum(a) ${nomesGrupo[tipoGrupo] || 'envolvido'} cadastrado(a) neste procedimento ainda. Adicione o envolvido primeiro para poder intimá-lo.`,
                        confirmButtonText: 'OK'
                    });
                } else {
                    alert('Nenhum envolvido cadastrado neste bloco ainda.');
                }
                return;
            }

            if (pessoas.length === 1) {
                // Apenas 1 pessoa: abre direto!
                abrirIntimacaoDireta(pessoas[0], condicaoLegal);
            } else {
                // Mais de 1 pessoa: abre o modal de seleção!
                const $lista = $('#listaPessoasIntimacao');
                $lista.empty();

                $('#subtituloModalIntimacao').text(`Foram encontrados ${pessoas.length} envolvidos em ${nomesGrupo[tipoGrupo]}.`);

                pessoas.forEach((p, idx) => {
                    const itemHtml = `
                        <div class="list-group-item d-flex align-items-center justify-content-between p-3 border rounded-3 bg-white shadow-sm">
                            <div class="d-flex align-items-center gap-2 text-truncate me-2">
                                <i class="bi bi-person-circle fs-4 text-primary flex-shrink-0"></i>
                                <div class="text-truncate">
                                    <div class="fw-bold text-dark text-truncate">${p.nome}</div>
                                    <small class="badge bg-secondary-subtle text-secondary border" style="font-size: 0.72rem;">${condicaoLegal}</small>
                                </div>
                            </div>
                            <button type="button" class="btn btn-sm btn-primary fw-semibold px-3 flex-shrink-0 btn-intimar-escolhido" data-idx="${idx}">
                                <i class="bi bi-envelope-paper-fill me-1"></i> Intimar
                            </button>
                        </div>
                    `;
                    $lista.append(itemHtml);
                });

                $('.btn-intimar-escolhido').off('click').on('click', function() {
                    const idx = $(this).data('idx');
                    const escolhido = pessoas[idx];
                    $('#modalSelecionarIntimacao').modal('hide');
                    abrirIntimacaoDireta(escolhido, condicaoLegal);
                });

                $('#modalSelecionarIntimacao').modal('show');
            }
        }

        // Binds nos 5 botões de intimação
        $('#btnIntimarCondutor').on('click', function() { executarFluxoIntimacao('condutores'); });
        $('#btnIntimarAutor').on('click', function() { executarFluxoIntimacao('autores'); });
        $('#btnIntimarVitima').on('click', function() { executarFluxoIntimacao('vitimas'); });
        $('#btnIntimarTestemunha').on('click', function() { executarFluxoIntimacao('testemunhas'); });
        $('#btnIntimarOutro').on('click', function() { executarFluxoIntimacao('outros'); });

        // Exibe a barra de ações do procedimento nas sub-abas principais (APFD | IP, Apreensão, Dados Complementares)
        $(document).on('shown.bs.tab', '#subAbasInicio a[data-bs-toggle="tab"]', function (e) {
            const target = $(e.target).attr('href');
            const abasComBarra = ['#dados', '#aba-apreensao', '#documentos'];
            if (abasComBarra.includes(target)) {
                $('#barraAcoesProcedimento').show();
            } else {
                $('#barraAcoesProcedimento').hide();
            }
            atualizarBadgeProcedimentoAtivo(true);
        });

        // Indicador permanente de IP e BOE ativos no topo das abas (exibido apenas fora da aba APFD | IP)
        let _ultimoIpBadge = null;
        let _ultimoBoeBadge = null;
        let _ultimaAbaBadge = null;
        function atualizarBadgeProcedimentoAtivo(forcar = false) {
            const ip = ($('#inputIP').val() || '').trim();
            const boe = ($('#inputBOE').val() || '').trim();
            const abaAtiva = $('#subAbasInicio a.nav-link.active').attr('href') || '#dados';

            if (!forcar && ip === _ultimoIpBadge && boe === _ultimoBoeBadge && abaAtiva === _ultimaAbaBadge) return;
            _ultimoIpBadge = ip;
            _ultimoBoeBadge = boe;
            _ultimaAbaBadge = abaAtiva;

            const $badge = $('#badgeProcedimentoAtivo');
            if (abaAtiva === '#dados' || (!ip && !boe)) {
                $badge.addClass('d-none');
                return;
            }
            $('#badgeIpTexto').text(ip ? 'IP ' + ip : '').toggleClass('d-none', !ip);
            $('#badgeBoeTexto').text(boe ? 'BOE ' + boe : '').toggleClass('d-none', !boe);
            $('#badgeSeparador').toggleClass('d-none', !(ip && boe));
            $badge.removeClass('d-none');
        }
        $('#inputIP, #inputBOE').on('input change', function () { atualizarBadgeProcedimentoAtivo(true); });
        $('#btnLimpar, #btnNovo').on('click', function () { setTimeout(function () { atualizarBadgeProcedimentoAtivo(true); }, 100); });
        setInterval(atualizarBadgeProcedimentoAtivo, 400);
        atualizarBadgeProcedimentoAtivo(true);
    });
    </script>

    <!-- Offcanvas do Copiloto IA -->
    @include('components.copilot_offcanvas')
    
    <script src="{{ asset('js/copilot.js') }}?v={{ time() }}"></script>
</body>
</html>

