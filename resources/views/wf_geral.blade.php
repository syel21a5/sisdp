<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastro Inicial - SYS-DP</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Bootstrap 5 e Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

    <!-- Font Awesome para ícones -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <!-- jQuery UI para autocomplete -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.css">

    <!-- SweetAlert2 para notificações e loadings -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Flatpickr para seletores de data/hora -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

    <!-- Seu CSS personalizado -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}?v={{ time() }}_sidebarHighTech">


    <!-- jQuery + jQuery UI + jQuery Mask -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.16/jquery.mask.min.js"></script>
    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Previne o flash branco lendo o tema antes do render -->
    <script>
        if (localStorage.getItem('sisdp_theme') === 'dark') {
            document.documentElement.setAttribute('data-bs-theme', 'dark');
        }
    </script>
</head>
<body>
    <!-- Menu Lateral -->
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
            <div class="header-container">
                <div class="page-header">
                    <h1 class="page-title">
                        <img src="{{ asset('images/police_avatar.ico') }}" alt="Logo" class="me-2">
                        SisDP - Sistema de Procedimentos Policiais
                    </h1>
                </div>
                <div class="system-info">
                    <div class="system-date" id="currentDateTime">{{ date('d/m/Y H:i:s') }}</div>
                    <div class="system-user">Usuário: {{ Auth::user()->nome ?? 'Administrador' }}</div>
                </div>
            </div>

            <!-- NAVEGAÇÃO EM LINHA ÚNICA -->
            <ul class="nav nav-tabs nav-tabs-custom fw-bold" id="abasPrincipais" role="tablist">
                <li class="nav-item">
                    <a class="nav-link active" data-bs-toggle="tab" href="#dados" role="tab">
                        <i class="bi bi-folder2-open text-primary me-1"></i> Dados Gerais
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-bs-toggle="tab" href="#aba-condutor" role="tab">
                        <i class="bi bi-person-lines-fill text-info me-1"></i> Qualificação & Emissão Rápida
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-bs-toggle="tab" href="#apreensao" role="tab">
                        <i class="bi bi-box-seam text-warning me-1"></i> Apreensão
                    </a>
                </li>
            </ul>

            <div class="tab-content mt-3">
                <!-- ABA 1: DADOS GERAIS -->
                <div class="tab-pane fade show active" id="dados" role="tabpanel">
                            <form id="formInicio">
                                @csrf

                                <!-- 1. CARD: REGISTRO & IDENTIFICAÇÃO DO PROCEDIMENTO -->
                                <div class="card border-0 shadow-sm mb-3 bg-white">
                                    <div class="card-header bg-white py-2 border-bottom d-flex justify-content-between align-items-center">
                                        <span class="fw-bold text-dark fs-6">
                                            <i class="bi bi-journal-bookmark-fill text-primary me-2"></i>Identificação do Procedimento & Registro
                                        </span>
                                        <span class="badge bg-light text-primary border">Registro Geral</span>
                                    </div>
                                    <div class="card-body p-3">
                                        <!-- Linha de Datas -->
                                        <div class="row g-2 mb-3">
                                            <div class="col-md-3 col-12">
                                                <label for="inputData" class="form-label text-secondary fw-semibold mb-1" style="font-size: 8pt;">DATA DO FATO</label>
                                                <div class="input-group input-group-sm">
                                                    <span class="input-group-text bg-light"><i class="bi bi-calendar-event"></i></span>
                                                    <input type="text" class="form-control form-control-sm" placeholder="DD/MM/AAAA" name="data" id="inputData">
                                                </div>
                                            </div>
                                            <div class="col-md-4 col-12">
                                                <label for="inputDataComp" class="form-label text-secondary fw-semibold mb-1" style="font-size: 8pt;">DATA COMPLETA</label>
                                                <input type="text" class="form-control form-control-sm" placeholder="Data Completa" name="data_comp" id="inputDataComp">
                                            </div>
                                            <div class="col-md-5 col-12">
                                                <label for="inputDataExt" class="form-label text-secondary fw-semibold mb-1" style="font-size: 8pt;">DATA POR EXTENSO</label>
                                                <input type="text" class="form-control form-control-sm" placeholder="Data por Extenso" name="data_ext" id="inputDataExt">
                                            </div>
                                        </div>

                                        <!-- Linha de BOE / IP -->
                                        <div class="row g-2">
                                            <div class="col-md-4 col-12">
                                                <label for="inputIP" class="form-label text-secondary fw-semibold mb-1" style="font-size: 8pt;">Nº DO IP</label>
                                                <input type="text" class="form-control form-control-sm font-monospace text-muted" placeholder="IP" name="ip" id="inputIP" value="0000.0000.000000-00" readonly style="background-color: #f1f5f9; cursor: not-allowed;">
                                            </div>
                                            <div class="col-md-4 col-12">
                                                <label for="inputBOE" class="form-label text-secondary fw-semibold mb-1" style="font-size: 8pt;">BOE PCPE</label>
                                                <div class="input-group input-group-sm">
                                                    <span class="input-group-text bg-light"><i class="bi bi-file-earmark-text"></i></span>
                                                    <input type="text" class="form-control form-control-sm font-monospace fw-bold" placeholder="BOE PCPE" name="boe" id="inputBOE">
                                                    <button class="btn btn-primary fw-semibold px-3" type="button" data-bs-toggle="modal" data-bs-target="#modalImportarBoeGeral" title="Importar Histórico do BOE">
                                                        <i class="bi bi-cloud-arrow-down-fill me-1"></i> Extrair
                                                    </button>
                                                </div>
                                            </div>
                                            <div class="col-md-4 col-12">
                                                <label for="inputBOEPM" class="form-label text-secondary fw-semibold mb-1" style="font-size: 8pt;">BOE PMPE</label>
                                                <input type="text" class="form-control form-control-sm font-monospace" placeholder="BOE PMPE" name="boe_pm" id="inputBOEPM">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- 2. CARD: CARTÓRIO & EFETIVO POLICIAL -->
                                <div class="card border-0 shadow-sm mb-3 bg-white">
                                    <div class="card-header bg-white py-2 border-bottom d-flex justify-content-between align-items-center">
                                        <span class="fw-bold text-dark fs-6">
                                            <i class="bi bi-building text-primary me-2"></i>Cartório & Efetivo Policial
                                        </span>
                                        <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-2 fw-semibold" style="font-size: 7.5pt;" data-bs-toggle="modal" data-bs-target="#modalConfigPessoais">
                                            <i class="bi bi-gear-fill me-1"></i> Minhas Configurações
                                        </button>
                                    </div>
                                    <div class="card-body p-3">
                                        <div class="row g-2 mb-2">
                                            <div class="col-md-6 col-12">
                                                <label for="inputDelegado" class="form-label text-secondary fw-semibold mb-1" style="font-size: 8pt;">DELEGADO DE POLÍCIA</label>
                                                <input type="text" class="form-control form-control-sm" placeholder="Delegado Titular" name="delegado" id="inputDelegado">
                                            </div>
                                            <div class="col-md-6 col-12">
                                                <label for="inputEscrivao" class="form-label text-secondary fw-semibold mb-1" style="font-size: 8pt;">ESCRIVÃO DE POLÍCIA</label>
                                                <input type="text" class="form-control form-control-sm" placeholder="Escrivão Titular" name="escrivao" id="inputEscrivao">
                                            </div>
                                        </div>
                                        <div class="row g-2 mb-2">
                                            <div class="col-md-6 col-12">
                                                <label for="inputDelegacia" class="form-label text-secondary fw-semibold mb-1" style="font-size: 8pt;">DELEGACIA / CIRCUNSCRIÇÃO</label>
                                                <input type="text" class="form-control form-control-sm" placeholder="Delegacia" name="delegacia" id="inputDelegacia">
                                            </div>
                                            <div class="col-md-6 col-12">
                                                <label for="inputCidade" class="form-label text-secondary fw-semibold mb-1" style="font-size: 8pt;">CIDADE</label>
                                                <input type="text" class="form-control form-control-sm" placeholder="Cidade" name="cidade" id="inputCidade">
                                            </div>
                                        </div>
                                        <div class="row g-2">
                                            <div class="col-md-6 col-12">
                                                <label for="inputPolicial1" class="form-label text-secondary fw-semibold mb-1" style="font-size: 8pt;">POLICIAL CIVIL 1</label>
                                                <input type="text" class="form-control form-control-sm" placeholder="Policial 1" name="policial_1" id="inputPolicial1">
                                            </div>
                                            <div class="col-md-6 col-12">
                                                <label for="inputPolicial2" class="form-label text-secondary fw-semibold mb-1" style="font-size: 8pt;">POLICIAL CIVIL 2</label>
                                                <input type="text" class="form-control form-control-sm" placeholder="Policial 2" name="policial_2" id="inputPolicial2">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- 3. CARD: ENVOLVIDOS EXTRAÍDOS DO BOE -->
                                <div class="card border-0 shadow-sm mb-3 bg-white" id="areaEnvolvidosGeral">
                                    <div class="card-header bg-white py-2 border-bottom d-flex justify-content-between align-items-center">
                                        <span class="fw-bold text-dark fs-6">
                                            <i class="bi bi-people-fill text-primary me-2"></i>Envolvidos Identificados no BOE
                                        </span>
                                        <small class="text-muted" style="font-size: 7.5pt;">Clique no chip para qualificar o envolvido</small>
                                    </div>
                                    <div class="card-body p-3 text-center" id="emptyStateEnvolvidos">
                                        <i class="bi bi-person-bounding-box text-muted opacity-25 mb-2" style="font-size: 2.2rem; display: block;"></i>
                                        <p class="text-muted mb-0 fw-semibold" style="font-size: 0.9rem;">Nenhum BOE importado no momento.</p>
                                        <small class="text-secondary">Ao clicar em <b>Extrair</b> no campo de BOE acima, as partes identificadas aparecerão aqui.</small>
                                    </div>
                                    <div class="card-body p-3 d-none" id="populatedStateEnvolvidos">
                                        <div id="chipsEnvolvidosGeral" class="d-flex flex-wrap gap-2 mb-2 justify-content-center"></div>
                                        <div class="text-center mt-2">
                                            <small class="text-success fw-bold"><i class="bi bi-check-circle-fill me-1"></i>Clique em um chip acima para preencher automaticamente o formulário do envolvido.</small>
                                        </div>
                                    </div>
                                </div>

                            </form>
                        </div>

                        <!-- Apreensão (Aba da Home) -->
                        <div class="tab-pane fade" id="apreensao" role="tabpanel">
                            <form id="formApreensao">
                                <div class="card border-0 shadow-sm mt-2 bg-white">
                                    <div class="card-header bg-white py-2 border-bottom d-flex justify-content-between align-items-center">
                                        <div class="d-flex align-items-center gap-2">
                                            <i class="bi bi-box-seam-fill text-warning fs-5"></i>
                                            <div>
                                                <h6 class="mb-0 fw-bold text-dark">Relação de Objetos Apreendidos</h6>
                                                <small class="text-muted" style="font-size: 7.5pt;">Itens extraídos automaticamente do boletim</small>
                                            </div>
                                        </div>
                                        <button type="button" class="btn btn-sm btn-outline-primary py-0 px-2 fw-semibold" style="font-size: 8pt;" onclick="const ta = document.getElementById('inputApreensao'); ta.select(); document.execCommand('copy');">
                                            <i class="bi bi-clipboard me-1"></i> Copiar
                                        </button>
                                    </div>
                                    <div class="card-body p-3">
                                        <textarea class="form-control font-monospace" name="Apreensao" id="inputApreensao"
                                                rows="8" placeholder="Descreva os itens apreendidos ou importe um BOE para carregar automaticamente..."
                                                style="border: 1px solid #ced4da; border-radius: 8px; font-size: 0.95rem; padding: 12px; background-color: #fafbfc;"></textarea>
                                    </div>
                                </div>
                            </form>
                </div> <!-- fecha tab-pane apreensao -->

                <!-- ABA 2: QUALIFICAÇÃO & EMISSÃO RÁPIDA (EM MEMÓRIA) -->
                <div class="tab-pane fade" id="aba-condutor" role="tabpanel">
                    @include('wf_condutor')
                </div>
            </div> <!-- fecha tab-content das abas principais -->

    <!-- ✅ MODAL EXTRAÇÃO DE BOE (SOMETNE NATIVO) -->
    @include('components.modal_importacao_boe', [
        'modalId' => 'modalImportarBoeGeral',
        'suffix' => 'Geral',
        'somenteNativo' => true
    ])

    <script src="{{ asset('js/core.js') }}?v={{ time() }}"></script>
    <script src="{{ asset('js/core_extractor.js') }}?v={{ time() }}"></script>

    <!-- Flatpickr JS -->
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

    <!-- Rotas UNIFICADAS -->
    <script>
        const rotas = {
            geral: {
                pesquisar: "{{ route('geral.pesquisar') }}",
                salvar: "{{ route('geral.salvar') }}",
                buscar: "{{ url('/geral/buscar') }}",
                atualizar: "{{ url('/geral/atualizar') }}",
                excluir: "{{ url('/geral/excluir') }}"
            },
            condutor: {
                pesquisar: "{{ route('condutor.pesquisar') }}",
                salvar: "{{ route('condutor.salvar') }}",
                buscar: "{{ url('/condutor/buscar') }}",
                atualizar: "{{ url('/condutor/atualizar') }}",
                excluir: "{{ url('/condutor/excluir') }}",
                ultimos: "{{ route('condutor.ultimos') }}"
            },
            celular: {
                pesquisar: "{{ route('celular.pesquisar') }}",
                salvar: "{{ route('celular.salvar') }}",
                buscar: "{{ url('/celular/buscar') }}",
                atualizar: "{{ url('/celular/atualizar') }}",
                excluir: "{{ url('/celular/excluir') }}"
            }
        };
    </script>

    <!-- Scripts específicos -->
    <script src="{{ asset('js/script_geral.js') }}?v={{ time() }}"></script>
    <script src="{{ asset('js/script_condutor.js') }}?v={{ time() }}"></script>
    <script src="{{ asset('js/menu_lateral.js') }}?v={{ time() }}"></script>
    <script src="{{ asset('js/config_pessoais.js') }}?v={{ time() }}"></script>
    <script src="{{ asset('js/apreensao_celular/script.js') }}?v={{ time() }}"></script>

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
</body>
</html>

