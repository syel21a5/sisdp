<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>SisDP - Controle de Intimações</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Bootstrap 5 e Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

    <!-- jQuery UI para autocomplete -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.css">

    <!-- Flatpickr para seletores de data/hora -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

    <!-- Seu CSS personalizado -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}?v={{ time() }}_sidebarHighTech">

</head>
<body>
    <!-- Menu Lateral -->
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
                        SisDP - Controle de Intimações
                    </h1>
                </div>
                <div class="system-info">
                    <div class="system-date" id="currentDateTime">{{ date('d/m/Y H:i:s') }}</div>
                    <div class="system-user">Usuário: {{ Auth::user()->nome ?? 'Administrador' }}</div>
                </div>
            </div>

            <!-- Sub-abas de INTIMAÇÃO -->
            <ul class="nav nav-tabs mt-1" id="subAbasIntimacao" role="tablist">
                <li class="nav-item">
                    <a class="nav-link active" data-bs-toggle="tab" href="#dados-intimacao" role="tab">
                        <i class="bi bi-file-earmark-text me-1"></i> Dados da Intimação
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-bs-toggle="tab" href="#controle-intimacao" role="tab">
                        <i class="bi bi-calendar-check me-1"></i> Controle de Intimações
                    </a>
                </li>
            </ul>

            <style>
                /* Cores de chips personalizadas */
                .bg-chip-vitima { background-color: #f1c40f !important; color: #000 !important; }
                .bg-chip-testemunha { background-color: #2980b9 !important; color: #fff !important; }
                .bg-chip-autor { background-color: #c0392b !important; color: #fff !important; }
                .bg-chip-envolvido { background-color: #7f8c8d !important; color: #fff !important; }
                
                .chip-selecao:hover {
                    box-shadow: 0 4px 8px rgba(0,0,0,0.15) !important;
                    border-color: rgba(0,0,0,0.3) !important;
                    filter: none !important;
                    backface-visibility: hidden;
                    -webkit-font-smoothing: subpixel-antialiased;
                }
                .chip-selecao {
                   transition: transform 0.2s ease, box-shadow 0.2s ease !important;
                }

                /* Chips de Horário Rápido */
                .time-chip {
                    cursor: pointer;
                    transition: all 0.2s ease-in-out;
                    background-color: transparent;
                }
                .time-chip:hover {
                    background-color: rgba(13, 110, 253, 0.1);
                    transform: translateY(-1px);
                }
                .time-chip.active {
                    background-color: #0d6efd !important;
                    color: white !important;
                    box-shadow: 0 2px 4px rgba(13, 110, 253, 0.3);
                }
            </style>

            <div class="tab-content mt-2">
                <!-- DADOS DA INTIMAÇÃO -->
                <div class="tab-pane fade show active" id="dados-intimacao" role="tabpanel">
                    <div class="card border-0 shadow-sm">
                        <!-- CABEÇALHO COM AÇÕES RÁPIDAS (ESTILO DASHBOARD POLICIAL) -->
                        <div class="card-header bg-white py-2 d-flex justify-content-between align-items-center sticky-top border-bottom" style="z-index: 1000;">
                            <div class="d-flex align-items-center gap-2">
                                <span class="badge bg-primary px-2 py-2 rounded-circle"><i class="bi bi-person-badge fs-6"></i></span>
                                <div>
                                    <h5 class="mb-0 fw-bold text-dark" style="font-size: 1.05rem;">Módulo de Intimações</h5>
                                    <small class="text-muted" style="font-size: 7.5pt;">Expedição, controle e notificação eletrônica</small>
                                </div>
                            </div>
                            <div class="d-flex flex-wrap gap-2">
                                <div class="btn-group btn-group-sm" role="group">
                                    <button type="button" class="btn btn-outline-primary" id="btnNovoIntimacao" title="Novo Cadastro">
                                        <i class="bi bi-file-earmark-plus me-1"></i> Novo
                                    </button>
                                    <button type="button" class="btn btn-primary" id="btnSalvarIntimacao" title="Salvar Cadastro">
                                        <i class="bi bi-save me-1"></i> Salvar
                                    </button>
                                    <button type="button" class="btn btn-outline-warning text-dark" id="btnEditarIntimacao" disabled title="Editar Cadastro">
                                        <i class="bi bi-pencil-square me-1"></i> Editar
                                    </button>
                                    <button type="button" class="btn btn-danger fw-bold px-3 shadow-sm text-white" id="btnExcluirIntimacao" disabled title="Excluir Cadastro">
                                        <i class="bi bi-trash me-1"></i> Excluir
                                    </button>
                                    <button type="button" class="btn btn-outline-secondary" id="btnLimparIntimacao" title="Limpar Formulário">
                                        <i class="bi bi-eraser me-1"></i> Limpar
                                    </button>
                                </div>

                                <div class="btn-group btn-group-sm shadow-sm" role="group">
                                    <button type="button" class="btn btn-dark" id="btnImprimirIntimacao" title="Abrir no Editor para Impressão">
                                        <i class="bi bi-printer me-1 text-info"></i> <strong>Editor / Imprimir</strong>
                                    </button>
                                    <button type="button" class="btn btn-success fw-bold" id="btnWhatsappIntimacao" title="Enviar Notificação Oficial via WhatsApp">
                                        <i class="bi bi-whatsapp me-1"></i> WhatsApp
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="card-body p-3 bg-light">
                            <form id="formIntimacao">
                                @csrf
                                <input type="hidden" name="id" id="intimacao_id">
                                <input type="hidden" name="Tipo" id="inputTipoEnvolvidoIntimacao">

                                <!-- BLOCO 1: AGENDAMENTO & PROCEDIMENTO -->
                                <div class="card border-0 shadow-sm mb-3">
                                    <div class="card-header bg-white py-2 border-bottom d-flex align-items-center justify-content-between">
                                        <span class="fw-bold text-primary" style="font-size: 9pt;">
                                            <i class="bi bi-calendar-check-fill me-1"></i> 1. DADOS DO AGENDAMENTO & PROCEDIMENTO
                                        </span>
                                        <span class="badge bg-light text-secondary border fw-normal" style="font-size: 7.5pt;">Prazos e Referência</span>
                                    </div>
                                    <div class="card-body py-2 px-3">
                                        <div class="row g-2 align-items-end">
                                            <div class="col-md-3">
                                                <label for="inputReferenciaIntimacao" class="form-label mb-1 fw-semibold text-secondary" style="font-size: 0.78rem; letter-spacing: 0.3px;">
                                                    BOE PCPE / IP Ref. <span class="text-danger">*</span>
                                                </label>
                                                <div class="input-group">
                                                    <span class="input-group-text bg-light text-muted"><i class="bi bi-file-earmark-text"></i></span>
                                                    <input type="text" class="form-control fw-bold" placeholder="Nº do BOE" name="BOE" id="inputReferenciaIntimacao">
                                                    <button class="btn btn-info text-dark" type="button" data-bs-toggle="modal" data-bs-target="#modalImportarBoeIntimacao" title="Importar Histórico do BOE">
                                                        <i class="bi bi-upload"></i>
                                                    </button>
                                                </div>
                                            </div>

                                            <div class="col-md-3">
                                                <label for="inputCondicaoIntimacao" class="form-label mb-1 fw-semibold text-secondary" style="font-size: 0.78rem; letter-spacing: 0.3px;">
                                                    Condição Legal do Intimado
                                                </label>
                                                <select class="form-select border-primary fw-semibold" name="condicao" id="inputCondicaoIntimacao">
                                                    <option value="TESTEMUNHA" selected>🟢 TESTEMUNHA (Depoimento)</option>
                                                    <option value="VITIMA">🔵 VÍTIMA (Declarações)</option>
                                                    <option value="INVESTIGADO">🔴 INVESTIGADO (Interrogatório)</option>
                                                    <option value="DECLARANTE">⚪ DECLARANTE</option>
                                                </select>
                                            </div>

                                            <div class="col-md-3">
                                                <label for="inputDataOitivaIntimacao" class="form-label mb-1 fw-semibold text-primary" style="font-size: 0.78rem; letter-spacing: 0.3px;">
                                                    Data da Oitiva
                                                </label>
                                                <div class="input-group shadow-sm">
                                                    <span class="input-group-text bg-primary text-white border-primary"><i class="bi bi-calendar-event"></i></span>
                                                    <input type="text" class="form-control flatpickr-date border-primary fw-bold" placeholder="DD/MM/AAAA" name="dataoitiva" id="inputDataOitivaIntimacao">
                                                </div>
                                            </div>

                                            <div class="col-md-3">
                                                <label for="inputHorarioIntimacao" class="form-label mb-1 fw-semibold text-primary" style="font-size: 0.78rem; letter-spacing: 0.3px;">
                                                    Horário do Comparecimento
                                                </label>
                                                <div class="input-group shadow-sm">
                                                    <span class="input-group-text bg-primary text-white border-primary"><i class="bi bi-clock"></i></span>
                                                    <input type="text" class="form-control flatpickr-time border-primary fw-bold" style="border-top-left-radius: 0 !important; border-bottom-left-radius: 0 !important;" placeholder="HH:MM" name="hora" id="inputHorarioIntimacao">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row g-2 mt-1">
                                            <div class="col-md-2">
                                                <label for="inputDataIntimacao" class="form-label text-secondary fw-semibold mb-0" style="font-size: 0.75rem; letter-spacing: 0.3px;">Data Cadastro</label>
                                                <input type="text" class="form-control form-control-sm flatpickr-date" placeholder="DD/MM/AAAA" name="data" id="inputDataIntimacao" required>
                                            </div>
                                            <div class="col-md-10">
                                                <label for="inputDataCompIntimacao" class="form-label text-secondary fw-semibold mb-0" style="font-size: 0.75rem; letter-spacing: 0.3px;">Data por Extenso</label>
                                                <input type="text" class="form-control form-control-sm bg-light text-muted" placeholder="DATA COMPLETA" name="data_comp" id="inputDataCompIntimacao" readonly>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- BLOCO 2: QUALIFICAÇÃO DA PESSOA INTIMADA -->
                                <div class="card border-0 shadow-sm mb-3">
                                    <div class="card-header bg-white py-2 border-bottom d-flex align-items-center justify-content-between">
                                        <span class="fw-bold text-dark" style="font-size: 9pt;">
                                            <i class="bi bi-person-lines-fill me-1 text-primary"></i> 2. QUALIFICAÇÃO DO INTIMADO(A)
                                        </span>
                                        <div class="d-flex align-items-center gap-2">
                                            <label for="inputSituacaoIntimacao" class="form-label mb-0 fw-semibold text-secondary" style="font-size: 0.78rem; letter-spacing: 0.3px;">Status:</label>
                                            <select class="form-select form-select-sm border-primary" style="width: 170px;" name="situacao" id="inputSituacaoIntimacao">
                                                <option value="PENDENTE" selected>⏳ PENDENTE</option>
                                                <option value="COMPARECEU">✅ COMPARECEU</option>
                                                <option value="NÃO COMPARECEU">❌ NÃO COMPARECEU</option>
                                                <option value="REMARCADO">📅 REMARCADO</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="card-body py-2 px-3">
                                        <!-- Envolvidos do BOE (chips dinâmicos) -->
                                        <div class="mb-2" id="containerEnvolvidosRapidos" style="display: none;">
                                            <div class="p-2 border rounded bg-white d-flex align-items-center flex-wrap gap-2">
                                                <span class="text-secondary fw-semibold" style="font-size: 0.78rem;"><i class="bi bi-people-fill text-primary"></i> Seleção rápida do BOE:</span>
                                                <div id="listaBotoesEnvolvidos" class="d-flex flex-wrap gap-1"></div>
                                            </div>
                                        </div>

                                        <div class="row g-2 mb-2">
                                            <div class="col-md-8">
                                                <label for="inputNomeIntimacao" class="form-label mb-1 fw-semibold text-secondary" style="font-size: 0.78rem; letter-spacing: 0.3px;">Nome Completo</label>
                                                <div class="input-group">
                                                    <span class="input-group-text bg-light text-muted"><i class="bi bi-person"></i></span>
                                                    <input type="text" class="form-control fw-bold" placeholder="NOME DO INTIMADO" name="Nome" id="inputNomeIntimacao" required>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <label for="inputTelefoneIntimacao" class="form-label mb-1 fw-semibold text-secondary" style="font-size: 0.78rem; letter-spacing: 0.3px;">Telefone / WhatsApp</label>
                                                <div class="input-group">
                                                    <span class="input-group-text bg-light text-success"><i class="bi bi-whatsapp"></i></span>
                                                    <input type="text" class="form-control phone-mask" placeholder="(00) 00000-0000" name="Telefone" id="inputTelefoneIntimacao">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row g-2 mb-2">
                                            <div class="col-md-12">
                                                <label for="inputEnderecoIntimacao" class="form-label mb-1 fw-semibold text-secondary" style="font-size: 0.78rem; letter-spacing: 0.3px;">Endereço Residencial / Comercial</label>
                                                <div class="input-group input-group-sm">
                                                    <span class="input-group-text bg-light text-muted"><i class="bi bi-geo-alt"></i></span>
                                                    <input type="text" class="form-control" placeholder="Rua, número, bairro, cidade/UF" name="Endereco" id="inputEnderecoIntimacao">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row g-2">
                                            <div class="col-md-12">
                                                <label for="inputObservacoesIntimacao" class="form-label mb-1 fw-semibold text-secondary" style="font-size: 0.78rem; letter-spacing: 0.3px;">Observações / Certidão de Cumprimento</label>
                                                <textarea class="form-control form-control-sm" name="observacoes" id="inputObservacoesIntimacao" rows="2" placeholder="Anote aqui certidões, justificativas ou detalhes relevantes da intimação..."></textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- BLOCO 3: DADOS CARTORÁRIOS (COMPACTO) -->
                                <div class="card border-0 shadow-sm mb-2">
                                    <div class="card-header bg-white py-1 px-3 border-bottom d-flex align-items-center justify-content-between">
                                        <a class="text-decoration-none text-muted fw-bold" data-bs-toggle="collapse" href="#collapseDadosCartorio" role="button" aria-expanded="false" style="font-size: 8pt;">
                                            <i class="bi bi-building me-1"></i> 3. DADOS DO CARTÓRIO & AUTORIDADE POLICIAL <i class="bi bi-chevron-down ms-1" style="font-size: 7.5pt;"></i>
                                        </a>
                                        <small class="text-muted" style="font-size: 7.5pt;">Pré-carregado do sistema</small>
                                    </div>
                                    <div class="collapse show" id="collapseDadosCartorio">
                                        <div class="card-body py-2 px-3 bg-light-subtle">
                                            <div class="row g-2">
                                                <div class="col-md-3">
                                                    <label for="inputDelegadoIntimacao" class="form-label mb-0 fw-semibold text-secondary" style="font-size: 0.75rem; letter-spacing: 0.3px;">Delegado(a)</label>
                                                    <input type="text" class="form-control form-control-sm" name="delegado" id="inputDelegadoIntimacao">
                                                </div>
                                                <div class="col-md-3">
                                                    <label for="inputEscrivaoIntimacao" class="form-label mb-0 fw-semibold text-secondary" style="font-size: 0.75rem; letter-spacing: 0.3px;">Escrivão(ã)</label>
                                                    <input type="text" class="form-control form-control-sm" name="escrivao" id="inputEscrivaoIntimacao">
                                                </div>
                                                <div class="col-md-3">
                                                    <label for="inputDelegaciaIntimacao" class="form-label mb-0 fw-semibold text-secondary" style="font-size: 0.75rem; letter-spacing: 0.3px;">Delegacia</label>
                                                    <input type="text" class="form-control form-control-sm" name="delegacia" id="inputDelegaciaIntimacao">
                                                </div>
                                                <div class="col-md-3">
                                                    <label for="inputCidadeIntimacao" class="form-label mb-0 fw-semibold text-secondary" style="font-size: 0.75rem; letter-spacing: 0.3px;">Cidade</label>
                                                    <input type="text" class="form-control form-control-sm" name="cidade" id="inputCidadeIntimacao">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Chips -->
                                <div id="chipsIntimacaoContainer" class="d-flex flex-wrap gap-2 mt-1"></div>
                            </form>
                        </div>
                    </div>

                    <!-- PESQUISA DE INTIMAÇÕES (ESTILO PAINEL MODERNO) -->
                    <div class="card border-0 shadow-sm mt-3">
                        <div class="card-header bg-white py-2 border-bottom d-flex justify-content-between align-items-center">
                            <div class="d-flex align-items-center gap-2">
                                <span class="badge bg-secondary-subtle text-secondary px-2 py-1 rounded"><i class="bi bi-search"></i></span>
                                <h6 class="mb-0 fw-bold text-dark">Consulta de Intimações Expedidas</h6>
                            </div>
                            <small class="text-muted" style="font-size: 7.5pt;">Selecione para visualizar, editar ou imprimir</small>
                        </div>
                        <div class="card-body p-3">
                            <div class="row g-2 align-items-center mb-3">
                                <div class="col-md-2">
                                    <div class="input-group input-group-sm">
                                        <span class="input-group-text bg-light"><i class="bi bi-funnel"></i></span>
                                        <select class="form-select fw-semibold" id="filtroIntimacao">
                                            <option value="Nome" selected>Por Nome</option>
                                            <option value="BOE">Por BOE</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-8">
                                    <div class="input-group input-group-sm">
                                        <span class="input-group-text bg-light text-muted"><i class="bi bi-keyboard"></i></span>
                                        <input type="text" class="form-control" id="termoPesquisaIntimacao" placeholder="Digite o nome do intimado ou o número do BOE e pressione Enter...">
                                        <button type="button" class="btn btn-outline-secondary" id="btnLimparPesquisaIntimacao" title="Limpar campo">
                                            <i class="bi bi-x-lg"></i>
                                        </button>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <button type="button" class="btn btn-sm btn-primary w-100 fw-bold" id="btnPesquisarIntimacao">
                                        <i class="bi bi-search me-1"></i> Pesquisar
                                    </button>
                                </div>
                            </div>

                            <div class="table-responsive border rounded">
                                <table class="table table-hover align-middle mb-0" id="tabelaResultadosIntimacao" style="font-size: 8.5pt;">
                                    <thead class="table-light text-secondary">
                                        <tr>
                                            <th style="width: 110px;">CADASTRO</th>
                                            <th style="width: 170px;">BOE</th>
                                            <th>NOME DO INTIMADO</th>
                                            <th style="width: 140px;">TELEFONE</th>
                                            <th style="width: 180px;">DATA DA OITIVA</th>
                                            <th style="width: 130px;" class="text-center">SITUAÇÃO</th>
                                            <th style="width: 80px;" class="text-center">AÇÃO</th>
                                        </tr>
                                    </thead>
                                    <tbody class="table-group-divider"></tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- CONTROLE / DASHBOARD DO CARTÓRIO -->
                <div class="tab-pane fade" id="controle-intimacao" role="tabpanel">
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white py-2 d-flex justify-content-between align-items-center border-bottom">
                            <span class="fw-bold text-dark fs-6">
                                <i class="bi bi-calendar2-week text-primary me-2"></i>Pauta do Cartório & Controle de Oitivas
                            </span>
                            <span class="badge bg-light text-secondary border px-2 py-1">
                                <i class="bi bi-shield-lock text-primary me-1"></i>Gestão de Pautas e Comparecimentos
                            </span>
                        </div>
                        <div class="card-body p-3">
                            <!-- Cards de Resumo Estilo SaaS Policial -->
                            <div class="row mb-3 g-2">
                                <div class="col-md-2 col-6">
                                    <div class="card border-0 shadow-sm bg-white p-2 border-start border-danger border-4 h-100">
                                        <div class="d-flex align-items-center justify-content-between">
                                            <div>
                                                <small class="text-muted fw-bold d-block text-uppercase" style="font-size: 7pt; letter-spacing: 0.5px;">Pauta de Hoje</small>
                                                <h3 class="fw-bold text-dark mb-0 mt-1" id="contador-hoje">0</h3>
                                            </div>
                                            <div class="bg-danger bg-opacity-10 text-danger rounded p-2">
                                                <i class="bi bi-calendar-check fs-5"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-2 col-6">
                                    <div class="card border-0 shadow-sm bg-white p-2 border-start border-warning border-4 h-100">
                                        <div class="d-flex align-items-center justify-content-between">
                                            <div>
                                                <small class="text-muted fw-bold d-block text-uppercase" style="font-size: 7pt; letter-spacing: 0.5px;">Amanhã</small>
                                                <h3 class="fw-bold text-dark mb-0 mt-1" id="contador-amanha">0</h3>
                                            </div>
                                            <div class="bg-warning bg-opacity-10 text-warning rounded p-2">
                                                <i class="bi bi-calendar-plus fs-5"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-2 col-6">
                                    <div class="card border-0 shadow-sm bg-white p-2 border-start border-primary border-4 h-100">
                                        <div class="d-flex align-items-center justify-content-between">
                                            <div>
                                                <small class="text-muted fw-bold d-block text-uppercase" style="font-size: 7pt; letter-spacing: 0.5px;">Próximos 7 Dias</small>
                                                <h3 class="fw-bold text-dark mb-0 mt-1" id="contador-semana">0</h3>
                                            </div>
                                            <div class="bg-primary bg-opacity-10 text-primary rounded p-2">
                                                <i class="bi bi-calendar3 fs-5"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3 col-6">
                                    <div class="card border-0 shadow-sm bg-white p-2 border-start border-danger border-4 h-100">
                                        <div class="d-flex align-items-center justify-content-between">
                                            <div>
                                                <small class="text-muted fw-bold d-block text-uppercase" style="font-size: 7pt; letter-spacing: 0.5px;">Faltas / Não Compareceu</small>
                                                <h3 class="fw-bold text-danger mb-0 mt-1" id="contador-faltas">0</h3>
                                            </div>
                                            <div class="bg-danger bg-opacity-10 text-danger rounded p-2">
                                                <i class="bi bi-person-x fs-5"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3 col-12">
                                    <div class="card border-0 shadow-sm bg-white p-2 border-start border-secondary border-4 h-100">
                                        <div class="d-flex align-items-center justify-content-between">
                                            <div>
                                                <small class="text-muted fw-bold d-block text-uppercase" style="font-size: 7pt; letter-spacing: 0.5px;">Total Expedido</small>
                                                <h3 class="fw-bold text-dark mb-0 mt-1" id="contador-total">0</h3>
                                            </div>
                                            <div class="bg-secondary bg-opacity-10 text-secondary rounded p-2">
                                                <i class="bi bi-archive fs-5"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Filtros e Atalhos Rápidos de Pauta -->
                            <div class="bg-light p-2 rounded border mb-3">
                                <div class="row g-2 align-items-center">
                                    <div class="col-md-auto d-flex gap-1">
                                        <button type="button" class="btn btn-sm btn-outline-primary btn-filtro-rapido" data-filtro="hoje">
                                            <i class="bi bi-calendar-event me-1"></i>Hoje
                                        </button>
                                        <button type="button" class="btn btn-sm btn-outline-primary btn-filtro-rapido" data-filtro="amanha">
                                            Amanhã
                                        </button>
                                        <button type="button" class="btn btn-sm btn-outline-primary btn-filtro-rapido" data-filtro="semana">
                                            Próximos 7 Dias
                                        </button>
                                        <button type="button" class="btn btn-sm btn-outline-danger btn-filtro-rapido" data-filtro="faltas">
                                            <i class="bi bi-exclamation-triangle me-1"></i>Faltosos
                                        </button>
                                        <button type="button" class="btn btn-sm btn-outline-dark btn-filtro-rapido" data-filtro="todos">
                                            Todos
                                        </button>
                                    </div>
                                    <div class="col-md-auto ms-auto d-flex align-items-center gap-2">
                                        <div class="d-flex align-items-center gap-1">
                                            <small class="text-muted fw-bold" style="font-size: 7.5pt;">DE:</small>
                                            <input type="date" class="form-control form-control-sm" id="filtroDataInicio" style="width: 130px;">
                                        </div>
                                        <div class="d-flex align-items-center gap-1">
                                            <small class="text-muted fw-bold" style="font-size: 7.5pt;">ATÉ:</small>
                                            <input type="date" class="form-control form-control-sm" id="filtroDataFim" style="width: 130px;">
                                        </div>
                                        <button type="button" class="btn btn-sm btn-primary px-3" id="btnFiltrarIntimacoes">
                                            <i class="bi bi-funnel me-1"></i>Filtrar
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <!-- Pauta de Oitivas / Tabela de Controle -->
                            <div class="table-responsive border rounded">
                                <table class="table table-hover align-middle mb-0" id="tabelaControleIntimacao" style="font-size: 8.5pt;">
                                    <thead class="table-light text-secondary">
                                        <tr>
                                            <th style="width: 140px;">DATA / HORA</th>
                                            <th style="width: 160px;">BOE</th>
                                            <th>PESSOA A SER OUVIDA</th>
                                            <th style="width: 130px;">TELEFONE</th>
                                            <th style="width: 130px;" class="text-center">SITUAÇÃO</th>
                                            <th style="width: 110px;" class="text-center">AÇÕES</th>
                                        </tr>
                                    </thead>
                                    <tbody id="corpoTabelaControle">
                                        <tr><td colspan="6" class="text-center py-3 text-muted">Selecione um filtro ou aguarde o carregamento...</td></tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Confirmar Exclusão Intimação -->
    <x-modal id="modalConfirmacaoIntimacao" title="Confirmação" headerClass="bg-warning text-dark" icon="bi-exclamation-triangle-fill" closeWhite="false" bodyClass="text-center py-5">
        <h5 class="mb-0">Tem certeza que deseja excluir esta intimação?</h5>
        <x-slot name="footer">
            <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">Cancelar</button>
            <button type="button" class="btn btn-danger px-4" id="btnConfirmarExclusaoIntimacao">Excluir</button>
        </x-slot>
    </x-modal>
    
    <!-- Modal Importar BOE Intimação - Premium -->
    @include('components.modal_importacao_boe', ['modalId' => 'modalImportarBoeIntimacao', 'modalTitle' => 'Importar Dados de Intimação do BOE pelo Sistema', 'suffix' => 'Intimacao'])

    <div class="modal fade" id="modalDetalhesData" tabindex="-1"><div class="modal-dialog modal-lg"><div class="modal-content"><div class="modal-header bg-primary text-white"><h5 class="modal-title">Detalhes da Data</h5><button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button></div><div class="modal-body" id="conteudoDetalhesData"></div><div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button></div></div></div></div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.16/jquery.mask.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://npmcdn.com/flatpickr/dist/l10n/pt.js"></script>
    
    <!-- JS Central do Sistema -->
    <script src="{{ asset('js/core.js') }}?v={{ time() }}"></script>
    <script src="{{ asset('js/config_pessoais.js') }}?v={{ time() }}"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            flatpickr(".flatpickr-date", { dateFormat: "d/m/Y", allowInput: true, locale: "pt", disableMobile: "true" });
            flatpickr(".flatpickr-time", { enableTime: true, noCalendar: true, dateFormat: "H:i", time_24hr: true, allowInput: true, locale: "pt", disableMobile: "true" });
        });

        var rotasIntimacao = {
            pesquisar: "{{ route('intimacao.pesquisar') }}",
            salvar: "{{ route('intimacao.salvar') }}",
            buscar: "{{ route('intimacao.buscar', '') }}",
            buscarBoe: "{{ route('intimacao.buscarBoe', '') }}",
            atualizar: "{{ route('intimacao.atualizar', '') }}",
            excluir: "{{ route('intimacao.excluir', '') }}",
            controlePeriodo: "{{ route('intimacao.controle.periodo') }}",
            ultimos: "{{ route('intimacao.ultimos') }}",
            editor: "{{ route('intimacao.editor', '') }}"
        };
    </script>
    </script>

    <script src="{{ asset('js/core_extractor.js') }}?v={{ time() }}"></script>
    <script src="{{ asset('js/script_intimacao.js') }}?v={{ time() }}_fixModalExclusao"></script>
    <script src="{{ asset('js/menu_lateral.js') }}?v={{ time() }}"></script>

    <!-- Offcanvas do Assistente IA Sisdepol -->
    @include('components.copilot_offcanvas')
    <script src="{{ asset('js/copilot.js') }}?v={{ time() }}"></script>

</body>
</html>

