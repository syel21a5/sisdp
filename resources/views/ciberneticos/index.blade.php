<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>SisDP - Central de Crimes Cibernéticos</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Bootstrap 5 e Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- CSS personalizado Padrão Sisdepol (Branco e Cinza) -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}?v={{ time() }}_padraoBrancoCinza">

    <style>
        .card-cyber-form {
            background-color: #ffffff;
            border: 1px solid #ced4da;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
        }
        .card-cyber-header {
            background-color: #f8f9fa;
            border-bottom: 1px solid #dee2e6;
            padding: 10px 15px;
            font-weight: 600;
        }
        .nav-tabs .nav-link {
            color: #495057;
            font-weight: 600;
            background-color: #e9ecef;
            border: 1px solid #ced4da;
            border-bottom: none;
            margin-right: 4px;
        }
        .nav-tabs .nav-link:hover {
            background-color: #f8f9fa;
            color: #0d6efd;
        }
        .nav-tabs .nav-link.active {
            background-color: #ffffff !important;
            color: #0d6efd !important;
            border-color: #ced4da #ced4da #ffffff !important;
            font-weight: 700;
        }
        .tab-content {
            background-color: #ffffff;
            border: 1px solid #ced4da;
            border-top: none;
            padding: 20px;
            border-radius: 0 0 8px 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        }
        .table-cyber thead th {
            background-color: #f1f5f9;
            color: #334155;
            font-weight: 700;
            font-size: 0.82rem;
            text-transform: uppercase;
            letter-spacing: 0.03em;
            border-bottom: 2px solid #cbd5e1;
        }
        .table-cyber tbody td {
            font-size: 0.88rem;
            vertical-align: middle;
        }
        .table-cyber tbody tr:hover {
            background-color: #f8fafc;
        }
        .doc-title {
            color: #0f172a;
            font-weight: 600;
            font-size: 0.92rem;
            display: block;
        }
        .doc-desc {
            color: #64748b;
            font-size: 0.78rem;
            margin-top: 2px;
            line-height: 1.35;
        }
        .accordion-cyber .accordion-item {
            border: 1px solid #dcdfe4;
            border-radius: 6px !important;
            margin-bottom: 8px;
            background: #ffffff;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.03);
        }
        .accordion-cyber .accordion-button {
            background-color: #f8fafc;
            color: #1e293b;
            font-size: 0.92rem;
            font-weight: 600;
            padding: 9px 14px;
            border: none;
            box-shadow: none !important;
        }
        .accordion-cyber .accordion-button:not(.collapsed) {
            background-color: #eef2f6;
            color: #0f172a;
            border-bottom: 1px solid #cbd5e1;
        }
        .accordion-cyber .accordion-button::after {
            background-size: 0.9rem;
        }
        .accordion-cyber .table td {
            padding: 8px 12px;
        }
        .orientacao-box {
            background-color: #f0fdf4;
            border: 1px solid #bbf7d0;
            border-left: 5px solid #16a34a;
            border-radius: 6px;
            padding: 14px 18px;
            color: #14532d;
        }
        .alerta-box {
            background-color: #f0f9ff;
            border: 1px solid #bae6fd;
            border-left: 5px solid #0284c7;
            border-radius: 6px;
            padding: 14px 18px;
            color: #0c4a6e;
        }

        /* Painel de Contexto Automático & Autocomplete */
        .cyber-autocomplete-wrap {
            position: relative;
        }
        .cyber-autocomplete-menu {
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            z-index: 1055;
            background: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            box-shadow: 0 10px 25px rgba(15, 23, 42, 0.14);
            max-height: 260px;
            overflow-y: auto;
            display: none;
        }
        .cyber-autocomplete-item {
            padding: 8px 12px;
            cursor: pointer;
            border-bottom: 1px solid #f1f5f9;
            font-size: 0.82rem;
        }
        .cyber-autocomplete-item:hover {
            background: #eff6ff;
        }
        .cyber-context-loaded {
            background: #f8fafc;
            border-top: 1px solid #e2e8f0;
            padding: 10px 14px;
            border-radius: 0 0 8px 8px;
        }
        .cyber-pill {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 3px 9px;
            border-radius: 999px;
            font-size: 0.76rem;
            font-weight: 600;
            background: #e2e8f0;
            color: #1e293b;
        }
        .cyber-pill.pill-blue { background: #dbeafe; color: #1e40af; }
        .cyber-pill.pill-green { background: #dcfce7; color: #166534; }
        .cyber-pill.pill-amber { background: #fef3c7; color: #92400e; }

        /* Mini-Modal Executivo de Preenchimento Inteligente */
        #modalParametrosCyber .modal-content {
            border: none;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 20px 45px rgba(15, 23, 42, 0.28);
        }
        .cyber-modal-header {
            background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 100%);
            color: #ffffff;
            padding: 14px 20px;
            border-bottom: none;
        }
        .cyber-modal-header .btn-close {
            filter: invert(1) grayscale(100%) brightness(200%);
        }
        .cyber-modal-ctxbar {
            background: #f1f5f9;
            border-bottom: 1px solid #e2e8f0;
            padding: 8px 20px;
            font-size: 0.78rem;
            color: #334155;
        }
        .chip-sugestao-alvo {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            color: #1d4ed8;
            border-radius: 5px;
            padding: 2px 8px;
            font-size: 0.74rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.15s ease;
        }
        .chip-sugestao-alvo:hover {
            background: #1d4ed8;
            color: #ffffff;
            border-color: #1d4ed8;
        }
        .chip-sugestao-alvo.chip-vitima {
            background: #fefce8;
            border-color: #fde68a;
            color: #854d0e;
        }
        .chip-sugestao-alvo.chip-vitima:hover {
            background: #ca8a04;
            color: #ffffff;
            border-color: #ca8a04;
        }
    </style>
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

            <!-- Cabeçalho Profissional Padrão SysDP -->
            <div class="header-container">
                <div class="page-header">
                    <h1 class="page-title">
                        <img src="{{ asset('images/police_avatar.ico') }}" alt="Logo" class="me-2">
                        SisDP - Central de Investigação de Crimes Cibernéticos
                    </h1>
                </div>
                <div class="system-info">
                    <div class="system-date" id="currentDateTime">{{ date('d/m/Y H:i:s') }}</div>
                    <div class="system-user">Usuário: {{ Auth::user()->nome ?? 'Administrador' }}</div>
                </div>
            </div>

            <!-- BARRA DE CONTEXTO AUTOMÁTICA INTEGRADA AO BANCO -->
            <div class="card card-cyber-form mb-3">
                <div class="card-body py-2 px-3">
                    <div class="row g-2 align-items-end">
                        <div class="col-md-3 cyber-autocomplete-wrap">
                            <label class="form-label text-dark fw-bold small mb-1">
                                <i class="bi bi-search text-primary me-1"></i>Buscar BOE ou Nº do IP no Sistema:
                            </label>
                            <div class="input-group input-group-sm">
                                <input type="text" class="form-control fw-bold text-primary" id="globalBoe" value="{{ $boeInicial ?? '' }}" placeholder="Digite BOE ou IP..." autocomplete="off">
                                <button class="btn btn-primary fw-semibold" type="button" id="btnCarregarProcedimento" onclick="carregarProcedimentoPorInput()" title="Puxar envolvidos, CPFs, telefones, celulares e oitivas do banco">
                                    <i class="bi bi-cloud-download me-1"></i>Carregar
                                </button>
                            </div>
                            <div class="cyber-autocomplete-menu" id="boeAutocompleteMenu"></div>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label text-dark fw-bold small mb-1">
                                <i class="bi bi-folder2-open text-secondary me-1"></i>Nº Inquérito (IP):
                            </label>
                            <input type="text" class="form-control form-control-sm" id="globalIp" placeholder="Auto ou manual">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label text-dark fw-bold small mb-1">
                                <i class="bi bi-person text-secondary me-1"></i>Vítima / Comunicante:
                            </label>
                            <input type="text" class="form-control form-control-sm" id="globalVitima" placeholder="Auto do BOE">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label text-dark fw-bold small mb-1">
                                <i class="bi bi-person-exclamation text-secondary me-1"></i>Investigado / Autor:
                            </label>
                            <input type="text" class="form-control form-control-sm" id="globalAutor" placeholder="Auto do BOE">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label text-dark fw-bold small mb-1">
                                <i class="bi bi-award text-secondary me-1"></i>Autoridade Policial / Unidade:
                            </label>
                            <div class="input-group input-group-sm">
                                <input type="text" class="form-control" id="globalDelegado" value="Bel. Leandro Miranda Mai" title="Delegado(a)">
                                <input type="hidden" id="globalDelegacia" value="167ª Circunscrição Policial de Afogados da Ingazeira">
                                <input type="hidden" id="globalCidade" value="Afogados da Ingazeira">
                                <input type="hidden" id="globalComarca" value="Afogados da Ingazeira">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Faixa Resumo do Procedimento Carregado -->
                <div class="cyber-context-loaded d-none" id="painelContextoCarregado">
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                        <div class="d-flex flex-wrap align-items-center gap-2" id="resumoBadgesProcedimento"></div>
                        <button type="button" class="btn btn-sm btn-secondary py-0 px-2" style="font-size: 0.75rem;" onclick="limparContextoProcedimento()">
                            <i class="bi bi-x-circle me-1"></i>Limpar vínculo
                        </button>
                    </div>
                </div>
            </div>

            <!-- NAVEGAÇÃO POR ABAS (PADRÃO SISDEPOL) -->
            <ul class="nav nav-tabs" id="cyberTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="tab-financeiro-btn" data-bs-toggle="tab" data-bs-target="#tab-financeiro" type="button" role="tab">
                        <i class="bi bi-bank me-1 text-primary"></i> 1. Financeiro & PIX
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="tab-redes-btn" data-bs-toggle="tab" data-bs-target="#tab-redes" type="button" role="tab">
                        <i class="bi bi-globe2 me-1 text-primary"></i> 2. Redes Sociais & Big Techs
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="tab-mobilidade-btn" data-bs-toggle="tab" data-bs-target="#tab-mobilidade" type="button" role="tab">
                        <i class="bi bi-car-front me-1 text-primary"></i> 3. Mobilidade & Delivery
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="tab-telefonia-btn" data-bs-toggle="tab" data-bs-target="#tab-telefonia" type="button" role="tab">
                        <i class="bi bi-broadcast-pin me-1 text-primary"></i> 4. Telefonia & Conexão
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="tab-representacoes-btn" data-bs-toggle="tab" data-bs-target="#tab-representacoes" type="button" role="tab">
                        <i class="bi bi-file-earmark-ruled me-1 text-primary"></i> 5. Representações ao Juiz
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="tab-manuais-btn" data-bs-toggle="tab" data-bs-target="#tab-manuais" type="button" role="tab">
                        <i class="bi bi-journal-bookmark me-1 text-primary"></i> 6. Manuais & POPs DPCRICI
                    </button>
                </li>
            </ul>

            <!-- CONTEÚDO DAS ABAS -->
            <div class="tab-content" id="cyberTabContent">

                <!-- ABA 1: FRAUDES FINANCEIRAS & PIX -->
                <div class="tab-pane fade show active" id="tab-financeiro" role="tabpanel">
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <div class="card card-cyber-form h-100">
                                <div class="card-cyber-header d-flex justify-content-between align-items-center">
                                    <span class="text-dark"><i class="bi bi-bank2 text-primary me-1"></i> Banco Central do Brasil (BACEN / DICT)</span>
                                    <span class="badge bg-secondary">Chaves PIX & CCS</span>
                                </div>
                                <div class="card-body">
                                    <p class="text-muted small mb-3">Rastreamento de titularidade de Chaves PIX fraudulentas e relatório de contas ativas no Sistema Financeiro Nacional.</p>
                                    <div class="row g-2 mb-2">
                                        <div class="col-8">
                                            <label class="form-label text-dark fw-semibold small mb-1">Chave PIX / CPF Alvo (Opcional aqui):</label>
                                            <input type="text" class="form-control form-control-sm" id="bacenChavePix" placeholder="Ex: 87999998888 ou CPF">
                                        </div>
                                        <div class="col-4">
                                            <label class="form-label text-dark fw-semibold small mb-1">Tipo da Chave:</label>
                                            <select class="form-select form-select-sm" id="bacenTipoChave">
                                                <option value="CPF/CNPJ">CPF/CNPJ</option>
                                                <option value="TELEFONE">Telefone</option>
                                                <option value="EMAIL">E-mail</option>
                                                <option value="ALEATORIA">Chave Aleatória</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-footer bg-white border-top-0 pt-0">
                                    <button type="button" class="btn btn-primary btn-sm w-100 fw-semibold" onclick="gerarOficioBacen()">
                                        <i class="bi bi-pencil-square me-1"></i> Configurar & Abrir Ofício BACEN
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="card card-cyber-form h-100">
                                <div class="card-cyber-header d-flex justify-content-between align-items-center">
                                    <span class="text-dark"><i class="bi bi-credit-card-2-front text-primary me-1"></i> Bancos Digitais & FinTechs</span>
                                    <span class="badge bg-secondary">Extratos & Contas</span>
                                </div>
                                <div class="card-body">
                                    <p class="text-muted small mb-3">Requisição de dados cadastrais, selfie biométrica, IP de criação e extrato bancário de conta beneficiária do golpe.</p>
                                    <div class="row g-2 mb-2">
                                        <div class="col-6">
                                            <label class="form-label text-dark fw-semibold small mb-1">Instituição / Banco:</label>
                                            <input type="text" class="form-control form-control-sm" id="bancoNome" placeholder="Ex: Nubank, Inter, PagBank">
                                        </div>
                                        <div class="col-6">
                                            <label class="form-label text-dark fw-semibold small mb-1">Conta / Chave PIX:</label>
                                            <input type="text" class="form-control form-control-sm" id="bancoConta" placeholder="Ex: Ag 0001 C/C 12345-6">
                                        </div>
                                    </div>
                                </div>
                                <div class="card-footer bg-white border-top-0 pt-0">
                                    <button type="button" class="btn btn-primary btn-sm w-100 fw-semibold" onclick="gerarOficioBancoDigital()">
                                        <i class="bi bi-pencil-square me-1"></i> Configurar & Abrir Ofício a Banco Digital
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    @include('ciberneticos.components.tabela_acordeom', [
                        'accordionId' => 'acc-financeiro',
                        'grupos' => $catalogoAgrupado['financeiro'] ?? [],
                        'tituloSecao' => 'Documentos e Modelos de Investigação Financeira & Bancária',
                        'iconeSecao' => 'bi-bank2'
                    ])
                </div>

                <!-- ABA 2: REDES SOCIAIS & BIG TECHS -->
                <div class="tab-pane fade" id="tab-redes" role="tabpanel">
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <div class="card card-cyber-form h-100">
                                <div class="card-cyber-header d-flex justify-content-between align-items-center">
                                    <span class="text-dark"><i class="bi bi-instagram text-primary me-1"></i> Meta Platforms (Instagram / Facebook)</span>
                                    <span class="badge bg-secondary">Marco Civil</span>
                                </div>
                                <div class="card-body">
                                    <p class="text-muted small mb-3">Invasão de contas, golpes e perfis falsos. Requisita dados cadastrais, e-mail/telefone de recuperação e IPs com porta lógica.</p>
                                    <div class="mb-2">
                                        <label class="form-label text-dark fw-semibold small mb-1">Perfil Alvo (@ ou URL):</label>
                                        <input type="text" class="form-control form-control-sm" id="metaPerfil" placeholder="Ex: @perfil_golpista ou https://instagram.com/...">
                                    </div>
                                </div>
                                <div class="card-footer bg-white border-top-0 pt-0">
                                    <button type="button" class="btn btn-primary btn-sm w-100 fw-semibold" onclick="gerarOficioMeta()">
                                        <i class="bi bi-pencil-square me-1"></i> Configurar & Abrir Ofício à Meta
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="card card-cyber-form h-100">
                                <div class="card-cyber-header d-flex justify-content-between align-items-center">
                                    <span class="text-dark"><i class="bi bi-whatsapp text-primary me-1"></i> WhatsApp LLC (Mensagens & Contas)</span>
                                    <span class="badge bg-secondary">Marco Civil</span>
                                </div>
                                <div class="card-body">
                                    <p class="text-muted small mb-3">Fraudes, extorsões e clonagens de WhatsApp. Requisita dados cadastrais, fotos de perfil, logs de conexão e IMEI do aparelho.</p>
                                    <div class="mb-2">
                                        <label class="form-label text-dark fw-semibold small mb-1">Linha Telefônica do Suspeito / WhatsApp:</label>
                                        <input type="text" class="form-control form-control-sm" id="whatsappTelefone" placeholder="Ex: +55 (87) 99999-8888">
                                    </div>
                                </div>
                                <div class="card-footer bg-white border-top-0 pt-0">
                                    <button type="button" class="btn btn-primary btn-sm w-100 fw-semibold" onclick="gerarOficioWhatsapp()">
                                        <i class="bi bi-pencil-square me-1"></i> Configurar & Abrir Ofício ao WhatsApp
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    @include('ciberneticos.components.tabela_acordeom', [
                        'accordionId' => 'acc-redes',
                        'grupos' => $catalogoAgrupado['redes'] ?? [],
                        'tituloSecao' => 'Modelos de Ofícios a Big Techs (Google, Apple, Meta, TikTok, Microsoft, OLX)',
                        'iconeSecao' => 'bi-globe2'
                    ])
                </div>

                <!-- ABA 3: MOBILIDADE URBANA & DELIVERY -->
                <div class="tab-pane fade" id="tab-mobilidade" role="tabpanel">
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <div class="card card-cyber-form h-100">
                                <div class="card-cyber-header d-flex justify-content-between align-items-center">
                                    <span class="text-dark"><i class="bi bi-geo-alt-fill text-primary me-1"></i> Uber Brasil (Por Coordenadas GPS)</span>
                                    <span class="badge bg-secondary">Geolocalização</span>
                                </div>
                                <div class="card-body">
                                    <p class="text-muted small mb-0">Identificação de veículos e usuários que transitaram em determinado raio geográfico e janela de tempo no local do crime.</p>
                                </div>
                                <div class="card-footer bg-white border-top-0 pt-0">
                                    <button type="button" class="btn btn-primary btn-sm w-100 fw-semibold" onclick="abrirModeloAcervo('oficio_uber_gps')">
                                        <i class="bi bi-pencil-square me-1"></i> Configurar & Abrir Ofício Uber (GPS)
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card card-cyber-form h-100">
                                <div class="card-cyber-header d-flex justify-content-between align-items-center">
                                    <span class="text-dark"><i class="bi bi-car-front text-primary me-1"></i> 99 Tecnologia & Delivery (99 POP / iFood)</span>
                                    <span class="badge bg-secondary">Viagens & Entregas</span>
                                </div>
                                <div class="card-body">
                                    <p class="text-muted small mb-0">Histórico de corridas, cadastro de motoristas, endereços de entrega e formas de pagamento vinculadas a suspeitos.</p>
                                </div>
                                <div class="card-footer bg-white border-top-0 pt-0">
                                    <button type="button" class="btn btn-primary btn-sm w-100 fw-semibold" onclick="abrirModeloAcervo('oficio_99_pop')">
                                        <i class="bi bi-pencil-square me-1"></i> Configurar & Abrir Ofício 99 POP
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    @include('ciberneticos.components.tabela_acordeom', [
                        'accordionId' => 'acc-mobilidade',
                        'grupos' => $catalogoAgrupado['mobilidade'] ?? [],
                        'tituloSecao' => 'Modelos para Aplicativos de Transporte & Entregas (Uber, 99, InDriver, iFood, Rappi, CTTU)',
                        'iconeSecao' => 'bi-car-front'
                    ])
                </div>

                <!-- ABA 4: TELEFONIA, OPERADORAS & CONEXÃO -->
                <div class="tab-pane fade" id="tab-telefonia" role="tabpanel">
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <div class="card card-cyber-form h-100">
                                <div class="card-cyber-header d-flex justify-content-between align-items-center">
                                    <span class="text-dark"><i class="bi bi-hdd-network text-primary me-1"></i> Operadoras (IP + Porta Lógica CGNAT)</span>
                                    <span class="badge bg-secondary">IP & Porta Lógica</span>
                                </div>
                                <div class="card-body">
                                    <p class="text-muted small mb-3">Identificação de assinante em IPv4 compartilhado (CGNAT). Exige IP, Porta Lógica de Origem e Fuso UTC.</p>
                                    <div class="row g-2 mb-2">
                                        <div class="col-5">
                                            <label class="form-label text-dark fw-semibold small mb-1">Endereço IP:</label>
                                            <input type="text" class="form-control form-control-sm" id="operadoraIp" placeholder="Ex: 177.18.29.40">
                                        </div>
                                        <div class="col-3">
                                            <label class="form-label text-dark fw-semibold small mb-1">Porta:</label>
                                            <input type="text" class="form-control form-control-sm" id="operadoraPorta" placeholder="Ex: 54123">
                                        </div>
                                        <div class="col-4">
                                            <label class="form-label text-dark fw-semibold small mb-1">Data/Hora (UTC):</label>
                                            <input type="text" class="form-control form-control-sm" id="operadoraUtc" placeholder="Ex: 27/12 14:30 UTC">
                                        </div>
                                    </div>
                                </div>
                                <div class="card-footer bg-white border-top-0 pt-0">
                                    <button type="button" class="btn btn-primary btn-sm w-100 fw-semibold" onclick="gerarOficioOperadoraIp()">
                                        <i class="bi bi-pencil-square me-1"></i> Configurar & Abrir Ofício Conexão IP
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="card card-cyber-form h-100">
                                <div class="card-cyber-header d-flex justify-content-between align-items-center">
                                    <span class="text-dark"><i class="bi bi-phone text-primary me-1"></i> Termo de Autorização Smartphone</span>
                                    <span class="badge bg-secondary">Forense Digital</span>
                                </div>
                                <div class="card-body">
                                    <p class="text-muted small mb-3">Consentimento expresso do titular para extração física e lógica de dados em celular (Cellebrite / UFED).</p>
                                    <div class="mb-2">
                                        <label class="form-label text-dark fw-semibold small mb-1">Marca, Modelo e IMEI do Aparelho:</label>
                                        <input type="text" class="form-control form-control-sm" id="termoAparelho" placeholder="Auto do cadastro de celulares ou digite...">
                                    </div>
                                </div>
                                <div class="card-footer bg-white border-top-0 pt-0">
                                    <button type="button" class="btn btn-primary btn-sm w-100 fw-semibold" onclick="gerarTermoAutorizacaoCelular()">
                                        <i class="bi bi-file-earmark-check me-1"></i> Abrir Termo de Autorização
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    @include('ciberneticos.components.tabela_acordeom', [
                        'accordionId' => 'acc-telefonia',
                        'grupos' => $catalogoAgrupado['telefonia'] ?? [],
                        'tituloSecao' => 'Modelos de Consulta a Operadoras, Terminais, IMEIs, Concessionárias e Apoio',
                        'iconeSecao' => 'bi-broadcast-pin'
                    ])
                </div>

                <!-- ABA 5: REPRESENTAÇÕES AO JUIZ DE DIREITO -->
                <div class="tab-pane fade" id="tab-representacoes" role="tabpanel">
                    <div class="alerta-box mb-4">
                        <div class="d-flex align-items-center gap-2 mb-1">
                            <i class="bi bi-bank2 text-primary fs-5"></i>
                            <h6 class="fw-bold mb-0">Peças Jurídicas & Medidas Cautelares ao Poder Judiciário</h6>
                        </div>
                        <p class="small mb-0">
                            Modelos formais assinados pelo Delegado de Polícia para quebra de sigilo telemático (comunicações privadas, DMs, e-mails, nuvem), quebra de ERBs, interceptação telefônica e cumprimento de decisões judiciais, já integrados aos dados do BOE/IP.
                        </p>
                    </div>

                    @include('ciberneticos.components.tabela_acordeom', [
                        'accordionId' => 'acc-representacoes',
                        'grupos' => $catalogoAgrupado['representacoes'] ?? [],
                        'tituloSecao' => 'Representações ao Juiz e Ofícios com Ordem Judicial de Cumprimento',
                        'iconeSecao' => 'bi-award'
                    ])
                </div>

                <!-- ABA 6: MANUAIS, POPS DPCRICI & EMERGÊNCIA -->
                <div class="tab-pane fade" id="tab-manuais" role="tabpanel">
                    <div class="orientacao-box mb-4">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <i class="bi bi-info-circle-fill text-success fs-5"></i>
                            <h6 class="fw-bold mb-0">Diretrizes Práticas da DPCRICI (Polícia Civil de Pernambuco)</h6>
                        </div>
                        <div class="row g-3 small">
                            <div class="col-md-4">
                                <strong class="d-block mb-1">1. Regra do CGNAT (Porta Lógica)</strong>
                                Devido ao esgotamento do IPv4 no Brasil, milhares de usuários compartilham o mesmo IP simultaneamente. <strong>Nunca oficie pedindo apenas o IPv4</strong>. É indispensável exigir a <strong>Porta Lógica de Origem</strong>, sob pena de a operadora devolver o ofício como impossível de cumprir.
                            </div>
                            <div class="col-md-4">
                                <strong class="d-block mb-1">2. Fuso Horário UTC / GMT</strong>
                                Os registros de conexão fornecidos pelas Big Techs (Meta, Google, Apple) estão quase sempre em <strong>UTC (GMT 00:00)</strong>, que está <strong>3 horas à frente</strong> do horário oficial de Brasília. Lembre-se de converter ou sinalizar isso à operadora brasileira.
                            </div>
                            <div class="col-md-4">
                                <strong class="d-block mb-1">3. Preservação Imediata</strong>
                                Conforme os artigos 13 e 15 do Marco Civil da Internet (Lei 12.965/14), os provedores de acesso guardam logs por 1 ano e as aplicações de internet (Instagram, WhatsApp) por 6 meses. <strong>Oficie imediatamente a preservação cautelar</strong> para evitar o descarte dos logs.
                            </div>
                        </div>
                    </div>

                    @include('ciberneticos.components.tabela_acordeom', [
                        'accordionId' => 'acc-manuais',
                        'grupos' => $catalogoAgrupado['manuais'] ?? [],
                        'tituloSecao' => 'Procedimentos Operacionais Padrão (POPs DPCRICI) & Formulários de Emergência',
                        'iconeSecao' => 'bi-journal-bookmark'
                    ])
                </div>

            </div> <!-- Fim tab-content -->

        </div>
    </div>

    <!-- MINI-MODAL DINÂMICO DE PREENCHIMENTO INTELIGENTE DA PEÇA -->
    <div class="modal fade" id="modalParametrosCyber" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="cyber-modal-header d-flex justify-content-between align-items-start">
                    <div>
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-shield-check fs-5 text-info"></i>
                            <h5 class="modal-title fw-bold mb-0" id="cyberModalTitulo">Configurar Peça Cibernética</h5>
                        </div>
                        <div class="small text-white-50 mt-1" id="cyberModalSubtitulo">Preenchimento automático vinculado ao procedimento</div>
                    </div>
                    <button type="button" class="btn-close mt-1" data-bs-dismiss="modal" aria-label="Fechar"></button>
                </div>

                <!-- Faixa compacta de contexto do procedimento -->
                <div class="cyber-modal-ctxbar d-flex flex-wrap align-items-center justify-content-between gap-2" id="cyberModalCtxBar">
                    <span id="cyberModalCtxTexto"><i class="bi bi-info-circle text-primary me-1"></i>Sem BOE carregado — você pode informar o BOE no topo ou preencher apenas os alvos abaixo.</span>
                </div>

                <div class="modal-body p-3 p-md-4">
                    <div id="cyberModalDicaBox" class="alert alert-info py-2 px-3 small mb-3 d-none" style="border-left: 4px solid #0284c7;"></div>

                    <form id="formParametrosCyber" onsubmit="event.preventDefault(); confirmarAberturaPecaCyber();">
                        <div class="row g-3" id="cyberModalCamposContainer"></div>
                    </form>
                </div>

                <div class="modal-footer bg-light d-flex justify-content-between align-items-center py-2 px-3">
                    <button type="button" class="btn btn-secondary btn-sm fw-semibold" onclick="abrirPecaSemExtras()">
                        <i class="bi bi-file-earmark me-1"></i>Abrir Só com Dados Base
                    </button>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-dark btn-sm fw-semibold" data-bs-dismiss="modal">Cancelar</button>
                        <button type="button" class="btn btn-primary btn-sm fw-bold px-3" id="btnConfirmarPecaCyber" onclick="confirmarAberturaPecaCyber()">
                            <i class="bi bi-check2-circle me-1"></i>Gerar Peça Preenchida
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/DocumentoService.js') }}?v={{ time() }}"></script>
    <script src="{{ asset('js/menu_lateral.js') }}?v={{ time() }}"></script>

    <script>
        const CATALOGO_CYBER = @json($catalogo ?? []);
        const ESQUEMAS_MODAL_CYBER = @json($esquemasModal ?? []);
        const ROTA_BUSCAR_PROCEDIMENTO = "{{ route('ciberneticos.buscar_procedimento') }}";

        // Estado em memória do procedimento carregado e valores já digitados na sessão
        let contextoProcedimentoAtual = null;
        let cacheCamposSessao = {};
        let pecaPendenteAtual = null; // { slug, urlDestino, overridesIniciais }
        let timerAutocompleteBoe = null;

        document.addEventListener('DOMContentLoaded', function () {
            const inputBoe = document.getElementById('globalBoe');
            const menuAuto = document.getElementById('boeAutocompleteMenu');

            if (inputBoe) {
                inputBoe.addEventListener('keydown', function (e) {
                    if (e.key === 'Enter') {
                        e.preventDefault();
                        if (menuAuto) menuAuto.style.display = 'none';
                        carregarProcedimentoPorInput();
                    }
                });

                inputBoe.addEventListener('input', function () {
                    const val = inputBoe.value.trim();
                    clearTimeout(timerAutocompleteBoe);
                    if (val.length < 3) {
                        if (menuAuto) menuAuto.style.display = 'none';
                        return;
                    }
                    timerAutocompleteBoe = setTimeout(() => buscarAutocompleteBoe(val), 280);
                });
            }

            document.addEventListener('click', function (e) {
                if (menuAuto && !e.target.closest('.cyber-autocomplete-wrap')) {
                    menuAuto.style.display = 'none';
                }
            });

            // Se veio ?boe=... pela URL, carrega automaticamente ao abrir a página
            if (inputBoe && inputBoe.value.trim() !== '') {
                carregarProcedimentoPorInput();
            }
        });

        function buscarAutocompleteBoe(termo) {
            const menuAuto = document.getElementById('boeAutocompleteMenu');
            if (!menuAuto) return;

            fetch(ROTA_BUSCAR_PROCEDIMENTO + '?autocomplete=1&termo=' + encodeURIComponent(termo))
                .then(r => r.json())
                .then(res => {
                    if (!res.success || !Array.isArray(res.lista) || res.lista.length === 0) {
                        menuAuto.style.display = 'none';
                        return;
                    }
                    menuAuto.innerHTML = res.lista.map(item => {
                        const ref = item.ip ? `BOE ${escapeHtml(item.boe)} • IP ${escapeHtml(item.ip)}` : `BOE ${escapeHtml(item.boe)}`;
                        const crime = item.incidencia_penal ? escapeHtml(item.incidencia_penal) : 'Sem natureza informada';
                        const dt = item.data_fato ? ` (${escapeHtml(item.data_fato)})` : '';
                        const chave = escapeHtml(item.boe || item.ip);
                        return `<div class="cyber-autocomplete-item" onclick="selecionarBoeAutocomplete('${chave}')">
                            <div class="fw-bold text-primary">${ref}${dt}</div>
                            <div class="text-muted text-truncate">${crime}</div>
                        </div>`;
                    }).join('');
                    menuAuto.style.display = 'block';
                })
                .catch(() => { menuAuto.style.display = 'none'; });
        }

        function selecionarBoeAutocomplete(chave) {
            const inputBoe = document.getElementById('globalBoe');
            const menuAuto = document.getElementById('boeAutocompleteMenu');
            if (inputBoe) inputBoe.value = chave;
            if (menuAuto) menuAuto.style.display = 'none';
            carregarProcedimentoPorInput();
        }

        function carregarProcedimentoPorInput() {
            const inputBoe = document.getElementById('globalBoe');
            const btn = document.getElementById('btnCarregarProcedimento');
            const termo = inputBoe ? inputBoe.value.trim() : '';
            if (!termo) return;

            const htmlOriginal = btn.innerHTML;
            btn.disabled = true;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Buscando...';

            fetch(ROTA_BUSCAR_PROCEDIMENTO + '?termo=' + encodeURIComponent(termo))
                .then(r => r.json())
                .then(res => {
                    if (!res.success || !res.data) {
                        mostrarAvisoContextoNaoEncontrado(res.message || 'Procedimento não localizado no banco.');
                        return;
                    }
                    aplicarContextoProcedimento(res.data);
                })
                .catch(() => {
                    mostrarAvisoContextoNaoEncontrado('Falha ao consultar o procedimento.');
                })
                .finally(() => {
                    btn.disabled = false;
                    btn.innerHTML = htmlOriginal;
                });
        }

        function aplicarContextoProcedimento(ctx) {
            contextoProcedimentoAtual = ctx;
            cacheCamposSessao = {}; // renova sugestões para o novo BOE

            if (ctx.boe) document.getElementById('globalBoe').value = ctx.boe;
            document.getElementById('globalIp').value = ctx.ip || '';
            document.getElementById('globalVitima').value = ctx.vitima_nome || '';
            document.getElementById('globalAutor').value = ctx.autor_nome || '';
            if (ctx.delegado) document.getElementById('globalDelegado').value = ctx.delegado;
            if (ctx.delegacia) document.getElementById('globalDelegacia').value = ctx.delegacia;
            if (ctx.cidade) document.getElementById('globalCidade').value = ctx.cidade;
            if (ctx.comarca) document.getElementById('globalComarca').value = ctx.comarca;

            // Pré-preenche também os cards rápidos quando houver dados claros
            const sug = ctx.sugestoes || {};
            if (sug.chaves_pix && sug.chaves_pix.length > 0 && !document.getElementById('bacenChavePix').value) {
                document.getElementById('bacenChavePix').value = sug.chaves_pix[0];
            } else if (ctx.autor_cpf && !document.getElementById('bacenChavePix').value) {
                document.getElementById('bacenChavePix').value = ctx.autor_cpf;
            }
            if (sug.perfis && sug.perfis.length > 0 && !document.getElementById('metaPerfil').value) {
                document.getElementById('metaPerfil').value = sug.perfis[0];
            }
            if (sug.telefones_investigados && sug.telefones_investigados.length > 0 && !document.getElementById('whatsappTelefone').value) {
                document.getElementById('whatsappTelefone').value = sug.telefones_investigados[0];
            }
            if (sug.ips && sug.ips.length > 0 && !document.getElementById('operadoraIp').value) {
                document.getElementById('operadoraIp').value = sug.ips[0];
            }
            if (ctx.celulares && ctx.celulares.length > 0 && !document.getElementById('termoAparelho').value) {
                const c0 = ctx.celulares[0];
                document.getElementById('termoAparelho').value = [c0.imei1 ? 'IMEI ' + c0.imei1 : '', c0.telefone || ''].filter(Boolean).join(' - ');
            }

            // Renderiza pílulas de resumo
            const painel = document.getElementById('painelContextoCarregado');
            const badgesDiv = document.getElementById('resumoBadgesProcedimento');
            const pills = [];

            pills.push(`<span class="cyber-pill pill-blue"><i class="bi bi-check-circle-fill"></i> BOE ${escapeHtml(ctx.boe || '-')}</span>`);
            if (ctx.ip) pills.push(`<span class="cyber-pill pill-blue"><i class="bi bi-folder-check"></i> IP ${escapeHtml(ctx.ip)}</span>`);
            if (ctx.incidencia_penal) pills.push(`<span class="cyber-pill pill-amber"><i class="bi bi-shield-exclamation"></i> ${escapeHtml(ctx.incidencia_penal)}</span>`);
            if (ctx.data_fato) pills.push(`<span class="cyber-pill"><i class="bi bi-calendar-event"></i> Fato: ${escapeHtml(ctx.data_fato)}</span>`);
            if (ctx.vitimas && ctx.vitimas.length > 0) pills.push(`<span class="cyber-pill pill-green"><i class="bi bi-person-check"></i> ${ctx.vitimas.length} Vítima(s)</span>`);
            if (ctx.autores && ctx.autores.length > 0) pills.push(`<span class="cyber-pill pill-blue"><i class="bi bi-person-vcard"></i> ${ctx.autores.length} Investigado(s)</span>`);
            if (sug.imeis && sug.imeis.length > 0) pills.push(`<span class="cyber-pill pill-green"><i class="bi bi-phone"></i> ${sug.imeis.length} IMEI(s)</span>`);
            if (ctx.qtd_oitivas_lidas > 0) pills.push(`<span class="cyber-pill"><i class="bi bi-chat-left-text"></i> ${ctx.qtd_oitivas_lidas} Oitiva(s) varrida(s)</span>`);

            badgesDiv.innerHTML = pills.join('');
            painel.classList.remove('d-none');
        }

        function mostrarAvisoContextoNaoEncontrado(msg) {
            const painel = document.getElementById('painelContextoCarregado');
            const badgesDiv = document.getElementById('resumoBadgesProcedimento');
            badgesDiv.innerHTML = `<span class="text-danger small fw-semibold"><i class="bi bi-exclamation-circle me-1"></i>${escapeHtml(msg)}</span>`;
            painel.classList.remove('d-none');
        }

        function limparContextoProcedimento() {
            contextoProcedimentoAtual = null;
            cacheCamposSessao = {};
            document.getElementById('globalBoe').value = '';
            document.getElementById('globalIp').value = '';
            document.getElementById('globalVitima').value = '';
            document.getElementById('globalAutor').value = '';
            document.getElementById('painelContextoCarregado').classList.add('d-none');
        }

        function obterDadosBase() {
            let dados = (typeof DocumentoService !== 'undefined' && typeof DocumentoService.capturarDadosGlobais === 'function')
                ? DocumentoService.capturarDadosGlobais()
                : {};

            if (contextoProcedimentoAtual) {
                const camposAuto = [
                    'boe', 'boe_pm', 'ip', 'delegado', 'escrivao', 'delegacia', 'cidade', 'comarca',
                    'data_fato', 'hora_fato', 'end_fato', 'incidencia_penal', 'apreensao',
                    'periodo_inicio', 'periodo_fim',
                    'vitima_nome', 'vitima_cpf', 'vitima_telefone',
                    'autor_nome', 'autor_cpf', 'autor_telefone'
                ];
                camposAuto.forEach(k => {
                    if (contextoProcedimentoAtual[k]) dados[k] = contextoProcedimentoAtual[k];
                });
            }

            const boe = document.getElementById('globalBoe').value.trim();
            const ip = document.getElementById('globalIp').value.trim();
            const vitima = document.getElementById('globalVitima').value.trim();
            const autor = document.getElementById('globalAutor').value.trim();
            const delegado = document.getElementById('globalDelegado').value.trim();
            const delegacia = document.getElementById('globalDelegacia').value.trim();
            const cidade = document.getElementById('globalCidade').value.trim();
            const comarca = document.getElementById('globalComarca').value.trim();

            if (boe) dados.boe = boe;
            if (ip) dados.ip = ip;
            if (vitima) dados.vitima_nome = vitima;
            if (autor) dados.autor_nome = autor;
            if (delegado) dados.delegado = delegado;
            if (delegacia) dados.delegacia = delegacia;
            if (cidade) dados.cidade = cidade;
            if (comarca) dados.comarca = comarca;

            return dados;
        }

        // Resolve valor inicial automático de um campo do mini-modal com base no BOE carregado
        function resolverValorInicialCampo(campo, overrides = {}) {
            if (overrides[campo.name] !== undefined && overrides[campo.name] !== '') {
                return overrides[campo.name];
            }
            if (cacheCamposSessao[campo.name] !== undefined && cacheCamposSessao[campo.name] !== '') {
                return cacheCamposSessao[campo.name];
            }

            const ctx = contextoProcedimentoAtual;
            const sug = (ctx && ctx.sugestoes) ? ctx.sugestoes : {};
            const src = campo.source || '';

            if (ctx) {
                switch (src) {
                    case 'cpfs':
                        if (sug.cpfs_investigados && sug.cpfs_investigados.length) return sug.cpfs_investigados.join('\n');
                        if (sug.cpfs_oitivas && sug.cpfs_oitivas.length) return sug.cpfs_oitivas.join('\n');
                        break;
                    case 'telefones':
                        if (sug.telefones_investigados && sug.telefones_investigados.length) return sug.telefones_investigados.join('\n');
                        if (sug.telefones_oitivas && sug.telefones_oitivas.length) return sug.telefones_oitivas.join('\n');
                        break;
                    case 'emails':
                        if (sug.emails && sug.emails.length) return sug.emails.join('\n');
                        break;
                    case 'primeiro_email':
                        if (sug.emails && sug.emails.length) return sug.emails[0];
                        break;
                    case 'perfis':
                        if (sug.perfis && sug.perfis.length) return sug.perfis.join('\n');
                        break;
                    case 'primeiro_perfil':
                        if (sug.perfis && sug.perfis.length) return sug.perfis[0];
                        break;
                    case 'imeis':
                        if (sug.imeis && sug.imeis.length) return sug.imeis.join('\n');
                        break;
                    case 'emails_ou_imeis':
                        if (sug.emails && sug.emails.length) return sug.emails.join('\n');
                        if (sug.imeis && sug.imeis.length) return sug.imeis.join('\n');
                        break;
                    case 'placas':
                        if (sug.placas && sug.placas.length) return sug.placas.join('\n');
                        break;
                    case 'pix_ou_cpf':
                        if (sug.chaves_pix && sug.chaves_pix.length) return sug.chaves_pix.join('\n');
                        if (sug.cpfs_investigados && sug.cpfs_investigados.length) return sug.cpfs_investigados.join('\n');
                        break;
                    case 'pix_ou_autor':
                        if (sug.chaves_pix && sug.chaves_pix.length) return sug.chaves_pix[0];
                        if (ctx.autor_nome) return ctx.autor_nome + (ctx.autor_cpf ? ' - CPF ' + ctx.autor_cpf : '');
                        break;
                    case 'conexoes_ip':
                        if (sug.ips && sug.ips.length) return sug.ips.map(ip => `${ip} |  | ${ctx.data_fato || ''} UTC`).join('\n');
                        break;
                    case 'hospedes':
                        if (ctx.autores && ctx.autores.length) {
                            return ctx.autores.map(a => a.nome + (a.cpf ? ' - CPF: ' + a.cpf : '')).join('\n');
                        }
                        break;
                    case 'periodo_inicio':
                        return ctx.periodo_inicio || '';
                    case 'periodo_fim':
                        return campo.default || ctx.periodo_fim || '';
                    case 'data_fato':
                        return ctx.data_fato || '';
                    case 'end_fato':
                        return ctx.end_fato || '';
                    case 'vitima_nome':
                        return ctx.vitima_nome || document.getElementById('globalVitima').value.trim();
                    case 'vitima_cpf':
                        return ctx.vitima_cpf || '';
                    case 'vitima_telefone':
                        return ctx.vitima_telefone || '';
                    case 'vara_judicial':
                        return 'Vara Criminal da Comarca de ' + (ctx.comarca || ctx.cidade || 'Afogados da Ingazeira');
                    case 'data_hora_fato_inicio':
                        if (ctx.data_fato) return ctx.data_fato + (ctx.hora_fato ? ' às ' + ctx.hora_fato : ' às 00:00:00');
                        break;
                    case 'data_hora_fato_fim':
                        if (ctx.data_fato) return ctx.data_fato + ' às 23:59:59';
                        break;
                    case 'sintese_fatica':
                        return montarSinteseFaticaPreview(ctx);
                }
            }

            if (src === 'vitima_nome') return document.getElementById('globalVitima').value.trim();
            if (src === 'vara_judicial') return 'Vara Criminal da Comarca de ' + (document.getElementById('globalComarca').value.trim() || 'Afogados da Ingazeira');
            if (src === 'periodo_fim' && !campo.default) {
                const hj = new Date();
                return hj.toLocaleDateString('pt-BR');
            }
            return campo.default || '';
        }

        function montarSinteseFaticaPreview(ctx) {
            if (!ctx) return '';
            const ref = ctx.ip && ctx.boe ? `IP nº ${ctx.ip} (BOE nº ${ctx.boe})` : (ctx.boe ? `BOE nº ${ctx.boe}` : `IP nº ${ctx.ip}`);
            let txt = `Trata-se de investigação criminal (${ref}) instaurada nesta Unidade Policial`;
            if (ctx.incidencia_penal) txt += ` para apurar o delito de ${ctx.incidencia_penal}`;
            if (ctx.data_fato) txt += `, ocorrido em ${ctx.data_fato}` + (ctx.hora_fato ? ` às ${ctx.hora_fato}` : '');
            if (ctx.end_fato) txt += `, em ${ctx.end_fato}`;
            if (ctx.vitima_nome) txt += `, tendo como vítima ${ctx.vitima_nome}`;
            if (ctx.autor_nome) txt += ` e investigado(a) ${ctx.autor_nome}` + (ctx.autor_cpf ? ` (CPF ${ctx.autor_cpf})` : '');
            txt += `. Diante da impossibilidade de obtenção da prova por outros meios convencionais, faz-se imprescindível a medida cautelar ora representada.`;
            return txt;
        }

        // Gera chips clicáveis de inserção rápida a partir dos dados do procedimento carregado
        function montarChipsSugestaoCampo(campo) {
            const ctx = contextoProcedimentoAtual;
            if (!ctx) return '';
            const sug = ctx.sugestoes || {};
            const chips = [];

            if (['cpfs_alvos', 'chaves_pix'].includes(campo.name)) {
                (ctx.autores || []).forEach(a => {
                    if (a.cpf) chips.push({ label: `Investigado: ${a.nome.split(' ')[0]} (${a.cpf})`, val: a.cpf, cls: '' });
                });
                (ctx.vitimas || []).forEach(v => {
                    if (v.cpf) chips.push({ label: `Vítima: ${v.nome.split(' ')[0]} (${v.cpf})`, val: v.cpf, cls: 'chip-vitima' });
                });
                (sug.chaves_pix || []).forEach(px => chips.push({ label: `PIX: ${px}`, val: px, cls: '' }));
            }

            if (['telefones_alvos', 'telefone_antigo'].includes(campo.name)) {
                (ctx.autores || []).forEach(a => {
                    if (a.telefone) chips.push({ label: `Tel. Investigado (${a.telefone})`, val: a.telefone, cls: '' });
                });
                (ctx.vitimas || []).forEach(v => {
                    if (v.telefone) chips.push({ label: `Tel. Vítima (${v.telefone})`, val: v.telefone, cls: 'chip-vitima' });
                });
                (sug.telefones_oitivas || []).forEach(t => chips.push({ label: `Oitiva: ${t}`, val: t, cls: '' }));
            }

            if (['emails_alvos', 'email_antigo'].includes(campo.name)) {
                (sug.emails || []).forEach(em => chips.push({ label: em, val: em, cls: '' }));
            }

            if (['perfis_alvos', 'perfil_invadido'].includes(campo.name)) {
                (sug.perfis || []).forEach(pf => chips.push({ label: pf, val: pf, cls: '' }));
            }

            if (campo.name === 'imeis_alvos') {
                (sug.imeis || []).forEach(im => chips.push({ label: `IMEI ${im}`, val: im, cls: '' }));
            }

            if (campo.name === 'placas_alvos') {
                (sug.placas || []).forEach(pl => chips.push({ label: `Placa ${pl}`, val: pl, cls: '' }));
            }

            if (chips.length === 0) return '';

            // Remove duplicados por valor
            const vistos = new Set();
            const unicos = chips.filter(c => {
                if (vistos.has(c.val)) return false;
                vistos.add(c.val);
                return true;
            });

            return `<div class="d-flex flex-wrap gap-1 mt-1">` + unicos.map(c =>
                `<span class="chip-sugestao-alvo ${c.cls}" onclick="inserirValorNoCampoModal('campo_cyber_${campo.name}', '${escapeJs(c.val)}')" title="Clique para inserir">+ ${escapeHtml(c.label)}</span>`
            ).join('') + `</div>`;
        }

        function inserirValorNoCampoModal(inputId, valor) {
            const el = document.getElementById(inputId);
            if (!el) return;
            if (el.tagName === 'TEXTAREA') {
                const atual = el.value.trim();
                const linhas = atual ? atual.split(/\r?\n/).map(s => s.trim()) : [];
                if (!linhas.includes(valor)) {
                    el.value = atual ? (atual + '\n' + valor) : valor;
                }
            } else {
                el.value = valor;
            }
            el.focus();
        }

        // Abre o Mini-Modal configurado exatamente para o modelo solicitado
        function abrirModalConfiguracaoPeca(slug, urlDestino, overridesIniciais = {}, tituloCustom = null) {
            // Se o usuário digitou um BOE no topo mas esqueceu de clicar em "Carregar", carrega antes de abrir o modal!
            const boeDigitado = document.getElementById('globalBoe').value.trim();
            if (boeDigitado && (!contextoProcedimentoAtual || (contextoProcedimentoAtual.boe !== boeDigitado && contextoProcedimentoAtual.ip !== boeDigitado))) {
                fetch(ROTA_BUSCAR_PROCEDIMENTO + '?termo=' + encodeURIComponent(boeDigitado))
                    .then(r => r.json())
                    .then(res => {
                        if (res.success && res.data) {
                            aplicarContextoProcedimento(res.data);
                        }
                    })
                    .catch(() => {})
                    .finally(() => {
                        renderizarEMostrarModalCyber(slug, urlDestino, overridesIniciais, tituloCustom);
                    });
                return;
            }

            renderizarEMostrarModalCyber(slug, urlDestino, overridesIniciais, tituloCustom);
        }

        function renderizarEMostrarModalCyber(slug, urlDestino, overridesIniciais = {}, tituloCustom = null) {
            const itemCatalogo = CATALOGO_CYBER.find(i => i.slug === slug) || {};
            const esquema = ESQUEMAS_MODAL_CYBER[slug] || { subtitulo: itemCatalogo.descricao || '', campos: [] };

            pecaPendenteAtual = { slug, urlDestino, overridesIniciais, campos: esquema.campos || [] };

            document.getElementById('cyberModalTitulo').textContent = tituloCustom || itemCatalogo.titulo || 'Configurar Peça Cibernética';
            document.getElementById('cyberModalSubtitulo').textContent = esquema.subtitulo || itemCatalogo.descricao || 'Confira ou complete os dados específicos da peça';

            // Atualiza barra de contexto do modal
            const ctxBar = document.getElementById('cyberModalCtxTexto');
            const boeAtual = document.getElementById('globalBoe').value.trim();
            const ipAtual = document.getElementById('globalIp').value.trim();
            if (contextoProcedimentoAtual || boeAtual || ipAtual) {
                const ref = [ipAtual ? `IP ${escapeHtml(ipAtual)}` : '', boeAtual ? `BOE ${escapeHtml(boeAtual)}` : ''].filter(Boolean).join(' • ');
                const crime = (contextoProcedimentoAtual && contextoProcedimentoAtual.incidencia_penal) ? ` — <strong>${escapeHtml(contextoProcedimentoAtual.incidencia_penal)}</strong>` : '';
                ctxBar.innerHTML = `<i class="bi bi-check-circle-fill text-success me-1"></i>Vinculado a: <strong>${ref}</strong>${crime} (Cabeçalho, nº de ofício, data, autoridade e partes já preenchidos)`;
            } else {
                ctxBar.innerHTML = `<i class="bi bi-info-circle text-primary me-1"></i>Nenhum BOE carregado no topo — preencha os campos do alvo abaixo ou carregue o BOE antes.`;
            }

            // Dica jurídica (se existir)
            const dicaBox = document.getElementById('cyberModalDicaBox');
            if (esquema.dica_juridica) {
                dicaBox.innerHTML = `<i class="bi bi-lightbulb-fill text-primary me-1"></i><strong>Critério da Plataforma:</strong> ${escapeHtml(esquema.dica_juridica)}`;
                dicaBox.classList.remove('d-none');
            } else {
                dicaBox.classList.add('d-none');
            }

            // Renderiza os inputs específicos daquela peça
            const container = document.getElementById('cyberModalCamposContainer');
            const campos = esquema.campos || [];

            if (campos.length === 0) {
                DocumentoService.gerar(urlDestino, { ...obterDadosBase(), ...overridesIniciais });
                return;
            }

            container.innerHTML = campos.map(c => {
                const col = c.col || 12;
                const inputId = 'campo_cyber_' + c.name;
                const valInicial = resolverValorInicialCampo(c, overridesIniciais);
                const chipsHtml = montarChipsSugestaoCampo(c);
                const ph = escapeHtml(c.placeholder || '');

                let inputHtml = '';
                if (c.type === 'textarea') {
                    inputHtml = `<textarea class="form-control form-control-sm" id="${inputId}" name="${c.name}" rows="${c.rows || 2}" placeholder="${ph}">${escapeHtml(valInicial)}</textarea>`;
                } else if (c.type === 'select' && c.options) {
                    const opts = Object.entries(c.options).map(([k, lbl]) =>
                        `<option value="${escapeHtml(k)}" ${valInicial === k ? 'selected' : ''}>${escapeHtml(lbl)}</option>`
                    ).join('');
                    inputHtml = `<select class="form-select form-select-sm" id="${inputId}" name="${c.name}">${opts}</select>`;
                } else {
                    inputHtml = `<input type="text" class="form-control form-control-sm" id="${inputId}" name="${c.name}" value="${escapeHtml(valInicial)}" placeholder="${ph}">`;
                }

                return `<div class="col-md-${col}">
                    <label class="form-label text-dark fw-bold small mb-1" for="${inputId}">${escapeHtml(c.label)}:</label>
                    ${inputHtml}
                    ${chipsHtml}
                </div>`;
            }).join('');

            const modalEl = document.getElementById('modalParametrosCyber');
            const bsModal = bootstrap.Modal.getOrCreateInstance(modalEl);
            bsModal.show();

            setTimeout(() => {
                const firstInput = container.querySelector('input, textarea, select');
                if (firstInput) firstInput.focus();
            }, 220);
        }

        function confirmarAberturaPecaCyber() {
            if (!pecaPendenteAtual) return;
            let dados = { ...obterDadosBase(), ...(pecaPendenteAtual.overridesIniciais || {}) };

            (pecaPendenteAtual.campos || []).forEach(c => {
                const el = document.getElementById('campo_cyber_' + c.name);
                if (el) {
                    const v = el.value.trim();
                    dados[c.name] = v;
                    if (v !== '') cacheCamposSessao[c.name] = v;
                }
            });

            // Compatibilidade retroativa com nomes de variáveis singulares das 5 views diretas
            if (dados.chaves_pix && !dados.pix_chave) dados.pix_chave = dados.chaves_pix.split(/[\r\n,;]+/)[0].trim();
            if (dados.perfis_alvos && !dados.perfil_alvo) dados.perfil_alvo = dados.perfis_alvos.split(/[\r\n]+/)[0].trim();
            if (dados.telefones_alvos && !dados.telefone_alvo) dados.telefone_alvo = dados.telefones_alvos.split(/[\r\n,;]+/)[0].trim();
            if (dados.conexoes_ip) {
                const p0 = dados.conexoes_ip.split(/\r?\n/)[0].split('|').map(s => s.trim());
                if (p0[0]) dados.ip_alvo = p0[0];
                if (p0[1]) dados.porta_logica = p0[1];
                if (p0[2]) dados.timestamp_utc = p0[2];
            }
            if (dados.periodo_inicio) dados.periodo_inicio_custom = true;

            const modalEl = document.getElementById('modalParametrosCyber');
            const bsModal = bootstrap.Modal.getInstance(modalEl);
            if (bsModal) bsModal.hide();

            DocumentoService.gerar(pecaPendenteAtual.urlDestino, dados);
        }

        function abrirPecaSemExtras() {
            if (!pecaPendenteAtual) return;
            const modalEl = document.getElementById('modalParametrosCyber');
            const bsModal = bootstrap.Modal.getInstance(modalEl);
            if (bsModal) bsModal.hide();

            DocumentoService.gerar(pecaPendenteAtual.urlDestino, { ...obterDadosBase(), ...(pecaPendenteAtual.overridesIniciais || {}) });
        }

        // Ações dos Cards Rápidos (abrem o Mini-Modal já levando o que foi digitado no card!)
        function gerarOficioBacen() {
            const chave = document.getElementById('bacenChavePix').value.trim();
            const tipo = document.getElementById('bacenTipoChave').value;
            abrirModalConfiguracaoPeca(
                'oficio_bacen_pix',
                "{{ route('ciberneticos.oficio_bacen', '') }}/--DADOS--",
                { chaves_pix: chave, pix_tipo: tipo },
                'Ofício ao Banco Central do Brasil (Chaves PIX & CCS)'
            );
        }

        function gerarOficioBancoDigital() {
            const banco = document.getElementById('bancoNome').value.trim();
            const conta = document.getElementById('bancoConta').value.trim();
            abrirModalConfiguracaoPeca(
                'oficio_bancos_digitais',
                "{{ route('ciberneticos.oficio_banco_digital', '') }}/--DADOS--",
                { banco_nome: banco, banco_conta: conta },
                'Ofício a Banco Digital / Instituição Financeira'
            );
        }

        function gerarOficioMeta() {
            const perfil = document.getElementById('metaPerfil').value.trim();
            abrirModalConfiguracaoPeca(
                'oficio_meta_instagram',
                "{{ route('ciberneticos.oficio_meta', '') }}/--DADOS--",
                { perfis_alvos: perfil },
                'Ofício à Meta Platforms (Instagram / Facebook)'
            );
        }

        function gerarOficioWhatsapp() {
            const tel = document.getElementById('whatsappTelefone').value.trim();
            abrirModalConfiguracaoPeca(
                'oficio_whatsapp',
                "{{ route('ciberneticos.oficio_whatsapp', '') }}/--DADOS--",
                { telefones_alvos: tel },
                'Ofício ao WhatsApp LLC (Cadastro, IPs e Pagamentos)'
            );
        }

        function gerarOficioOperadoraIp() {
            const ip = document.getElementById('operadoraIp').value.trim();
            const porta = document.getElementById('operadoraPorta').value.trim();
            const utc = document.getElementById('operadoraUtc').value.trim();
            const linha = ip ? `${ip} | ${porta} | ${utc}` : '';
            abrirModalConfiguracaoPeca(
                'oficio_operadora_ip_porta',
                "{{ route('ciberneticos.oficio_operadora_ip', '') }}/--DADOS--",
                { conexoes_ip: linha },
                'Ofício a Operadora / Provedor (Conexão IP + Porta Lógica CGNAT)'
            );
        }

        function gerarTermoAutorizacaoCelular() {
            let dados = obterDadosBase();
            const aparelho = document.getElementById('termoAparelho').value.trim();
            if (aparelho) dados.marca = aparelho;
            DocumentoService.gerar("{{ url('/termo-autorizacao-dados') }}/--DADOS--", dados);
        }

        function abrirModeloAcervo(slug) {
            const url = "{{ url('/ciberneticos/modelo') }}/" + slug + "/--DADOS--";
            abrirModalConfiguracaoPeca(slug, url);
        }

        function filtrarAcordeomAba(inputEl, accordionId) {
            const termo = inputEl.value.toLowerCase().trim();
            const accordion = document.getElementById(accordionId);
            if (!accordion) return;

            const items = accordion.querySelectorAll('.accordion-item');
            items.forEach(item => {
                const rows = item.querySelectorAll('tbody tr');
                let hasMatch = false;

                rows.forEach(tr => {
                    const text = tr.textContent.toLowerCase();
                    if (termo === '' || text.includes(termo)) {
                        tr.style.display = '';
                        hasMatch = true;
                    } else {
                        tr.style.display = 'none';
                    }
                });

                const collapseEl = item.querySelector('.accordion-collapse');
                if (collapseEl && window.bootstrap && bootstrap.Collapse) {
                    const bsCollapse = bootstrap.Collapse.getOrCreateInstance(collapseEl, { toggle: false });
                    if (termo === '') {
                        item.style.display = '';
                        bsCollapse.hide();
                    } else if (hasMatch) {
                        item.style.display = '';
                        bsCollapse.show();
                    } else {
                        item.style.display = 'none';
                        bsCollapse.hide();
                    }
                }
            });
        }

        function escapeHtml(str) {
            if (str === null || str === undefined) return '';
            return String(str)
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }

        function escapeJs(str) {
            if (str === null || str === undefined) return '';
            return String(str).replace(/\\/g, '\\\\').replace(/'/g, "\\'").replace(/\r?\n/g, ' ');
        }
    </script>

    <!-- Offcanvas do Assistente IA Sisdepol -->
    @include('components.copilot_offcanvas')
    <script src="{{ asset('js/copilot.js') }}?v={{ time() }}"></script>
</body>
</html>
