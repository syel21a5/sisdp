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
        /* Ajustes específicos para manter o padrão 100% branco com cinza */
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

        /* Acordeom por Empresa / Destinatário */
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

            <!-- BARRA DE CONTEXTO GLOBAL (BRANCO E CINZA) -->
            <div class="card card-cyber-form mb-3">
                <div class="card-body py-2 px-3">
                    <div class="row g-2 align-items-center">
                        <div class="col-md-3">
                            <label class="form-label text-dark fw-bold small mb-1">
                                <i class="bi bi-file-earmark-text text-primary me-1"></i>Nº do BOE (Ocorrência):
                            </label>
                            <input type="text" class="form-control form-control-sm fw-bold text-primary" id="globalBoe" placeholder="Ex: 26E0257002625">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label text-dark fw-bold small mb-1">
                                <i class="bi bi-person text-secondary me-1"></i>Nome da Vítima / Comunicante:
                            </label>
                            <input type="text" class="form-control form-control-sm" id="globalVitima" placeholder="Ex: Maria da Silva">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label text-dark fw-bold small mb-1">
                                <i class="bi bi-award text-secondary me-1"></i>Autoridade Policial (Delegado):
                            </label>
                            <input type="text" class="form-control form-control-sm" id="globalDelegado" value="Bel. Leandro Miranda Mai">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label text-dark fw-bold small mb-1">
                                <i class="bi bi-building text-secondary me-1"></i>Unidade Policial (Circunscrição):
                            </label>
                            <input type="text" class="form-control form-control-sm" id="globalDelegacia" value="167ª Circunscrição Policial de Afogados da Ingazeira">
                        </div>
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

                <!-- ========================================== -->
                <!-- ABA 1: FRAUDES FINANCEIRAS & PIX           -->
                <!-- ========================================== -->
                <div class="tab-pane fade show active" id="tab-financeiro" role="tabpanel">
                    <!-- Cards Rápidos de Plantão -->
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <div class="card card-cyber-form h-100">
                                <div class="card-cyber-header d-flex justify-content-between align-items-center">
                                    <span class="text-dark"><i class="bi bi-bank2 text-primary me-1"></i> Banco Central do Brasil (BACEN / DICT)</span>
                                    <span class="badge bg-secondary">Chaves PIX & CCS</span>
                                </div>
                                <div class="card-body">
                                    <p class="text-muted small mb-3">Rastreamento de titularidade de Chaves PIX fraudulentas e relatório de contas ativas no Sistema Financeiro Nacional.</p>
                                    <div class="row g-2 mb-3">
                                        <div class="col-8">
                                            <label class="form-label text-dark fw-semibold small mb-1">Chave PIX Alvo:</label>
                                            <input type="text" class="form-control form-control-sm" id="bacenChavePix" placeholder="Ex: 87999998888 ou CPF">
                                        </div>
                                        <div class="col-4">
                                            <label class="form-label text-dark fw-semibold small mb-1">Tipo da Chave:</label>
                                            <select class="form-select form-select-sm" id="bacenTipoChave">
                                                <option value="TELEFONE">Telefone</option>
                                                <option value="CPF">CPF/CNPJ</option>
                                                <option value="EMAIL">E-mail</option>
                                                <option value="ALEATORIA">Chave Aleatória</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-footer bg-white border-top-0 pt-0">
                                    <button type="button" class="btn btn-primary btn-sm w-100 fw-semibold" onclick="gerarOficioBacen()">
                                        <i class="bi bi-pencil-square me-1"></i> Abrir Ofício BACEN (Chaves PIX)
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
                                    <div class="row g-2 mb-3">
                                        <div class="col-6">
                                            <label class="form-label text-dark fw-semibold small mb-1">Instituição / Banco:</label>
                                            <input type="text" class="form-control form-control-sm" id="bancoNome" placeholder="Ex: Nubank, Inter, PagBank">
                                        </div>
                                        <div class="col-6">
                                            <label class="form-label text-dark fw-semibold small mb-1">Agência / Conta / Titular:</label>
                                            <input type="text" class="form-control form-control-sm" id="bancoConta" placeholder="Ex: Ag 0001 C/C 12345-6">
                                        </div>
                                    </div>
                                </div>
                                <div class="card-footer bg-white border-top-0 pt-0">
                                    <button type="button" class="btn btn-primary btn-sm w-100 fw-semibold" onclick="gerarOficioBancoDigital()">
                                        <i class="bi bi-pencil-square me-1"></i> Abrir Ofício a Banco Digital
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Acordeom de Documentos da Aba Financeiro -->
                    @include('ciberneticos.components.tabela_acordeom', [
                        'accordionId' => 'acc-financeiro',
                        'grupos' => $catalogoAgrupado['financeiro'] ?? [],
                        'tituloSecao' => 'Documentos e Modelos de Investigação Financeira & Bancária',
                        'iconeSecao' => 'bi-bank2'
                    ])
                </div>

                <!-- ========================================== -->
                <!-- ABA 2: REDES SOCIAIS & BIG TECHS           -->
                <!-- ========================================== -->
                <div class="tab-pane fade" id="tab-redes" role="tabpanel">
                    <!-- Cards Rápidos de Plantão -->
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <div class="card card-cyber-form h-100">
                                <div class="card-cyber-header d-flex justify-content-between align-items-center">
                                    <span class="text-dark"><i class="bi bi-instagram text-primary me-1"></i> Meta Platforms (Instagram / Facebook)</span>
                                    <span class="badge bg-secondary">Marco Civil</span>
                                </div>
                                <div class="card-body">
                                    <p class="text-muted small mb-3">Invasão de contas, golpes e perfis falsos. Requisita dados cadastrais, e-mail/telefone de recuperação e IPs com porta lógica.</p>
                                    <div class="mb-3">
                                        <label class="form-label text-dark fw-semibold small mb-1">Perfil Alvo (@ ou URL):</label>
                                        <input type="text" class="form-control form-control-sm" id="metaPerfil" placeholder="Ex: @perfil_golpista ou https://instagram.com/...">
                                    </div>
                                </div>
                                <div class="card-footer bg-white border-top-0 pt-0">
                                    <button type="button" class="btn btn-primary btn-sm w-100 fw-semibold" onclick="gerarOficioMeta()">
                                        <i class="bi bi-pencil-square me-1"></i> Abrir Ofício à Meta (Instagram)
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
                                    <div class="mb-3">
                                        <label class="form-label text-dark fw-semibold small mb-1">Linha Telefônica do Suspeito / WhatsApp:</label>
                                        <input type="text" class="form-control form-control-sm" id="whatsappTelefone" placeholder="Ex: +55 (87) 99999-8888">
                                    </div>
                                </div>
                                <div class="card-footer bg-white border-top-0 pt-0">
                                    <button type="button" class="btn btn-primary btn-sm w-100 fw-semibold" onclick="gerarOficioWhatsapp()">
                                        <i class="bi bi-pencil-square me-1"></i> Abrir Ofício ao WhatsApp
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Acordeom de Documentos da Aba Redes Sociais & Big Techs -->
                    @include('ciberneticos.components.tabela_acordeom', [
                        'accordionId' => 'acc-redes',
                        'grupos' => $catalogoAgrupado['redes'] ?? [],
                        'tituloSecao' => 'Modelos de Ofícios a Big Techs (Google, Apple, Meta, TikTok, Microsoft, OLX)',
                        'iconeSecao' => 'bi-globe2'
                    ])
                </div>

                <!-- ========================================== -->
                <!-- ABA 3: MOBILIDADE URBANA & DELIVERY        -->
                <!-- ========================================== -->
                <div class="tab-pane fade" id="tab-mobilidade" role="tabpanel">
                    <!-- Cards de Destaque -->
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
                                        <i class="bi bi-pencil-square me-1"></i> Abrir Ofício Uber (Coordenadas GPS)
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
                                        <i class="bi bi-pencil-square me-1"></i> Abrir Ofício 99 POP
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Acordeom de Documentos de Mobilidade -->
                    @include('ciberneticos.components.tabela_acordeom', [
                        'accordionId' => 'acc-mobilidade',
                        'grupos' => $catalogoAgrupado['mobilidade'] ?? [],
                        'tituloSecao' => 'Modelos para Aplicativos de Transporte & Entregas (Uber, 99, InDriver, iFood, Rappi, CTTU)',
                        'iconeSecao' => 'bi-car-front'
                    ])
                </div>

                <!-- ========================================== -->
                <!-- ABA 4: TELEFONIA, OPERADORAS & CONEXÃO     -->
                <!-- ========================================== -->
                <div class="tab-pane fade" id="tab-telefonia" role="tabpanel">
                    <!-- Cards Rápidos de Plantão -->
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <div class="card card-cyber-form h-100">
                                <div class="card-cyber-header d-flex justify-content-between align-items-center">
                                    <span class="text-dark"><i class="bi bi-hdd-network text-primary me-1"></i> Operadoras (IP + Porta Lógica CGNAT)</span>
                                    <span class="badge bg-secondary">IP & Porta Lógica</span>
                                </div>
                                <div class="card-body">
                                    <p class="text-muted small mb-3">Identificação de assinante em IPv4 compartilhado (CGNAT). Exige IP, Porta Lógica de Origem e Fuso UTC.</p>
                                    <div class="row g-2 mb-3">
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
                                            <input type="text" class="form-control form-control-sm" id="operadoraUtc" placeholder="Ex: 27/10 14:30 UTC">
                                        </div>
                                    </div>
                                </div>
                                <div class="card-footer bg-white border-top-0 pt-0">
                                    <button type="button" class="btn btn-primary btn-sm w-100 fw-semibold" onclick="gerarOficioOperadoraIp()">
                                        <i class="bi bi-pencil-square me-1"></i> Abrir Ofício Conexão IP (Operadora)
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
                                    <div class="mb-3">
                                        <label class="form-label text-dark fw-semibold small mb-1">Marca, Modelo e IMEI do Aparelho:</label>
                                        <input type="text" class="form-control form-control-sm" id="termoAparelho" placeholder="Ex: Apple iPhone 13, IMEI 35...">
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

                    <!-- Acordeom de Documentos de Telefonia e Conexão -->
                    @include('ciberneticos.components.tabela_acordeom', [
                        'accordionId' => 'acc-telefonia',
                        'grupos' => $catalogoAgrupado['telefonia'] ?? [],
                        'tituloSecao' => 'Modelos de Consulta a Operadoras, Terminais, IMEIs, Concessionárias e Apoio',
                        'iconeSecao' => 'bi-broadcast-pin'
                    ])
                </div>

                <!-- ========================================== -->
                <!-- ABA 5: REPRESENTAÇÕES AO JUIZ DE DIREITO   -->
                <!-- ========================================== -->
                <div class="tab-pane fade" id="tab-representacoes" role="tabpanel">
                    <div class="alerta-box mb-4">
                        <div class="d-flex align-items-center gap-2 mb-1">
                            <i class="bi bi-bank2 text-primary fs-5"></i>
                            <h6 class="fw-bold mb-0">Peças Jurídicas & Medidas Cautelares ao Poder Judiciário</h6>
                        </div>
                        <p class="small mb-0">
                            Modelos formais assinados pelo Delegado de Polícia para quebra de sigilo telemático (comunicações privadas, DMs, e-mails, nuvem), quebra de ERBs, interceptação telefônica e extrato reverso bancário em cascata.
                        </p>
                    </div>

                    <!-- Acordeom de Representações Judiciais -->
                    @include('ciberneticos.components.tabela_acordeom', [
                        'accordionId' => 'acc-representacoes',
                        'grupos' => $catalogoAgrupado['representacoes'] ?? [],
                        'tituloSecao' => 'Representações ao Juiz e Ofícios com Ordem Judicial de Cumprimento',
                        'iconeSecao' => 'bi-award'
                    ])
                </div>

                <!-- ========================================== -->
                <!-- ABA 6: MANUAIS, POPS DPCRICI & EMERGÊNCIA  -->
                <!-- ========================================== -->
                <div class="tab-pane fade" id="tab-manuais" role="tabpanel">
                    <!-- Box de Diretrizes Técnicas da DPCRICI -->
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

                    <!-- Acordeom de POPs e Manuais em PDF -->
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

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/DocumentoService.js') }}?v={{ time() }}"></script>
    <script src="{{ asset('js/menu_lateral.js') }}?v={{ time() }}"></script>

    <!-- Script de Gestão da Central de Crimes Cibernéticos -->
    <script>
        function obterDadosBase() {
            const boe = document.getElementById('globalBoe').value.trim();
            const vitima = document.getElementById('globalVitima').value.trim();
            const delegado = document.getElementById('globalDelegado').value.trim();
            const delegacia = document.getElementById('globalDelegacia').value.trim();

            let dados = (typeof DocumentoService !== 'undefined' && typeof DocumentoService.capturarDadosGlobais === 'function') 
                ? DocumentoService.capturarDadosGlobais() 
                : {};

            if (boe) dados.boe = boe;
            if (vitima) dados.vitima_nome = vitima;
            if (delegado) dados.delegado = delegado;
            if (delegacia) dados.delegacia = delegacia;

            return dados;
        }

        function gerarOficioBacen() {
            let dados = obterDadosBase();
            dados.pix_chave = document.getElementById('bacenChavePix').value.trim() || 'NÃO INFORMADA';
            dados.pix_tipo = document.getElementById('bacenTipoChave').value;
            DocumentoService.gerar("{{ route('ciberneticos.oficio_bacen', '') }}/--DADOS--", dados);
        }

        function gerarOficioBancoDigital() {
            let dados = obterDadosBase();
            dados.banco_nome = document.getElementById('bancoNome').value.trim() || 'BANCO DIGITAL';
            dados.banco_conta = document.getElementById('bancoConta').value.trim() || '';
            dados.pix_chave = document.getElementById('bancoTitular') ? document.getElementById('bancoTitular').value.trim() : '';
            DocumentoService.gerar("{{ route('ciberneticos.oficio_banco_digital', '') }}/--DADOS--", dados);
        }

        function gerarOficioMeta() {
            let dados = obterDadosBase();
            dados.perfil_alvo = document.getElementById('metaPerfil').value.trim() || '@perfil_alvo';
            DocumentoService.gerar("{{ route('ciberneticos.oficio_meta', '') }}/--DADOS--", dados);
        }

        function gerarOficioWhatsapp() {
            let dados = obterDadosBase();
            dados.telefone_alvo = document.getElementById('whatsappTelefone').value.trim() || '+55 (87) 9____-____';
            DocumentoService.gerar("{{ route('ciberneticos.oficio_whatsapp', '') }}/--DADOS--", dados);
        }

        function gerarOficioOperadoraIp() {
            let dados = obterDadosBase();
            dados.ip_alvo = document.getElementById('operadoraIp').value.trim() || 'xxx.xxx.xxx.xxx';
            dados.porta_logica = document.getElementById('operadoraPorta').value.trim() || 'NÃO INFORMADA';
            dados.operadora_nome = 'OPERADORA DE TELEFONIA';
            dados.timestamp_utc = document.getElementById('operadoraUtc').value.trim() || '';
            DocumentoService.gerar("{{ route('ciberneticos.oficio_operadora_ip', '') }}/--DADOS--", dados);
        }

        function gerarTermoAutorizacaoCelular() {
            let dados = obterDadosBase();
            const aparelho = document.getElementById('termoAparelho').value.trim();
            if (aparelho) dados.marca = aparelho;
            DocumentoService.gerar("{{ url('/termo-autorizacao-dados') }}/--DADOS--", dados);
        }

        function abrirModeloAcervo(slug) {
            let dados = obterDadosBase();
            const url = "{{ url('/ciberneticos/modelo') }}/" + slug + "/--DADOS--";
            DocumentoService.gerar(url, dados);
        }

        // Filtro em tempo real por acordeom da aba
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
    </script>

    <!-- Offcanvas do Assistente IA Sisdepol -->
    @include('components.copilot_offcanvas')
    <script src="{{ asset('js/copilot.js') }}?v={{ time() }}"></script>
</body>
</html>
