<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>SisDP - Central de Arquivos Offline</title>
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>👮</text></svg>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="{{ asset('css/dark_mode.css') }}?v={{ time() }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}?v={{ time() }}">

    <style>
        body {
            background-color: #121212 !important;
            color: #1e293b;
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
        }

        .ip-shell {
            max-width: 1420px;
            width: 95%;
            margin: 18px auto 40px;
            background-color: #f1f5f9;
            border-radius: 14px;
            padding: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.35);
        }

        .sisdp-banner {
            background: linear-gradient(90deg, #1d4ed8 0%, #2563eb 100%);
            color: #fff;
            border-radius: 10px;
            padding: 14px 20px;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.28);
        }

        .field-label-ip {
            font-size: 0.75rem;
            font-weight: 600;
            letter-spacing: 0.3px;
            color: #64748b;
            text-transform: uppercase;
            margin-bottom: 4px;
        }

        .pulse-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            display: inline-block;
            background: #22c55e;
            box-shadow: 0 0 0 0 rgba(34, 197, 94, 0.7);
            animation: pulseGreen 1.8s infinite;
        }

        @keyframes pulseGreen {
            0% { box-shadow: 0 0 0 0 rgba(34, 197, 94, 0.7); }
            70% { box-shadow: 0 0 0 7px rgba(34, 197, 94, 0); }
            100% { box-shadow: 0 0 0 0 rgba(34, 197, 94, 0); }
        }

        .root-pill-ip {
            background: #f8fafc;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            padding: 5px 10px;
        }

        .doc-row-item {
            cursor: pointer;
            transition: background-color 0.15s ease;
        }

        .doc-row-item:hover {
            background-color: #f8fafc;
        }

        .doc-row-item.active-doc {
            background-color: #eff6ff !important;
            box-shadow: inset 3px 0 0 #2563eb;
        }

        .ext-badge-box {
            width: 34px;
            height: 34px;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.05rem;
        }

        .ext-pdf { background: #fee2e2; color: #dc2626; }
        .ext-word { background: #dbeafe; color: #2563eb; }
        .ext-xls { background: #dcfce7; color: #16a34a; }
        .ext-img { background: #cffafe; color: #0891b2; }
        .ext-other { background: #f1f5f9; color: #475569; }

        .preview-frame-box {
            height: 360px;
            background: #f8fafc;
            border: 1px dashed #cbd5e1;
            border-radius: 8px;
            overflow: hidden;
        }
    </style>
</head>
<body>
    @include('components.sidebar')

    <div class="ip-shell" id="paginaArquivosOffline">
        <!-- BANNER OFICIAL SISDP -->
        <div class="sisdp-banner d-flex flex-wrap align-items-center justify-content-between gap-3 mb-3">
            <div class="d-flex align-items-center gap-3">
                <span class="fs-4">📂</span>
                <div>
                    <h5 class="mb-0 fw-bold">SisDP - Central de Arquivos Offline (Computador Local)</h5>
                    <small class="opacity-75">Localize PDFs, DOCXs e documentos direto nas pastas do seu computador</small>
                </div>
            </div>
            <div class="d-flex align-items-center gap-2">
                <span class="badge bg-white text-dark px-3 py-2 d-inline-flex align-items-center gap-2 shadow-sm" id="badgePaginaAgenteStatus">
                    <span class="spinner-border spinner-border-sm"></span> Verificando agente...
                </span>
                <button type="button" class="btn btn-light btn-sm fw-semibold shadow-sm" id="btnReconectarAgente">
                    <i class="bi bi-arrow-clockwise me-1"></i> Reconectar
                </button>
            </div>
        </div>

        <!-- ALERTA AGENTE OFFLINE -->
        <div id="alertaAgenteOffline" class="card border-0 shadow-sm mb-3 d-none">
            <div class="card-body p-4 d-flex flex-wrap align-items-center gap-3">
                <i class="bi bi-plug fs-1 text-secondary"></i>
                <div class="flex-grow-1">
                    <h6 class="fw-bold text-dark mb-1">Mini-Agente Local não detectado neste computador</h6>
                    <p class="small text-muted mb-2">
                        Execute o programa <strong>SysDP_AgenteLocal.exe</strong> (ou <code>Iniciar_Agente_Local.bat</code>) neste PC para conectar em <code>127.0.0.1:18765</code>.
                    </p>
                    <button type="button" class="btn btn-primary btn-sm fw-semibold" id="btnReconectarAgenteOffline">
                        <i class="bi bi-arrow-clockwise me-1"></i> Tentar Reconectar Agora
                    </button>
                </div>
            </div>
        </div>

        <!-- PAINEL ONLINE -->
        <div id="conteudoAgenteOnline" class="d-none">
            <!-- CARD 1: PASTAS-MÃE -->
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-header bg-white py-2 border-bottom d-flex justify-content-between align-items-center">
                    <span class="fw-bold text-dark fs-6">
                        <i class="bi bi-folder2-open text-primary me-2"></i>Pastas-Mãe Autorizadas
                    </span>
                    <button type="button" class="btn btn-sm btn-outline-primary fw-semibold" id="btnAdicionarPastaMae">
                        <i class="bi bi-folder-plus me-1"></i> Adicionar Pasta-Mãe
                    </button>
                </div>
                <div class="card-body p-3">
                    <div id="listaPastasMaeAgente" class="d-flex flex-wrap gap-2"></div>
                </div>
            </div>

            <!-- CARD 2: PESQUISA -->
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-header bg-white py-2 border-bottom d-flex justify-content-between align-items-center">
                    <span class="fw-bold text-dark fs-6">
                        <i class="bi bi-search text-primary me-2"></i>Pesquisar Documento Local
                    </span>
                    <span class="small text-muted">Busca pelo nome do arquivo ou subpasta</span>
                </div>
                <div class="card-body p-3">
                    <div class="row g-2 align-items-end">
                        <div class="col-lg-5 col-md-12">
                            <label class="field-label-ip d-block">Termos da Pesquisa (múltiplos termos por espaço)</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white text-muted"><i class="bi bi-search"></i></span>
                                <input type="text" class="form-control" id="inputBuscaDocsLocais"
                                       placeholder="Ex: joao silva, 24E0257, ABC1234, CPF, RG, mãe, oitiva..." autofocus>
                                <button type="button" class="btn btn-outline-secondary" id="btnLimparBuscaDocsLocais" title="Limpar busca">
                                    <i class="bi bi-x-lg"></i>
                                </button>
                            </div>
                        </div>
                        <div class="col-lg-2 col-md-4">
                            <label class="field-label-ip d-block">Tipo de Arquivo</label>
                            <select class="form-select" id="selectExtDocsLocais">
                                <option value="">Todos os tipos</option>
                                <option value="pdf">Somente PDF</option>
                                <option value="word">Word (.doc / .docx)</option>
                                <option value="planilha">Excel (.xls / .xlsx)</option>
                            </select>
                        </div>
                        <div class="col-lg-2 col-md-4">
                            <label class="field-label-ip d-block">Pasta-Mãe</label>
                            <select class="form-select" id="selectRootDocsLocais">
                                <option value="">Todas as pastas</option>
                            </select>
                        </div>
                        <div class="col-lg-2 col-md-4">
                            <label class="field-label-ip d-block">Ordenação</label>
                            <select class="form-select" id="selectSortDocsLocais">
                                <option value="recent">Mais recentes</option>
                                <option value="oldest">Mais antigos</option>
                                <option value="name">Nome (A-Z)</option>
                                <option value="size">Maior tamanho</option>
                            </select>
                        </div>
                        <div class="col-lg-1 col-md-12 d-grid">
                            <button type="button" class="btn btn-primary fw-bold" id="btnBuscarDocsLocais">
                                Buscar
                            </button>
                        </div>
                    </div>

                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mt-3 pt-2 border-top">
                        <div class="d-flex flex-wrap align-items-center gap-1">
                            <span class="small text-muted me-1">Atalhos:</span>
                            <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-2 btn-chip-busca" data-q="">
                                <i class="bi bi-clock-history me-1"></i>Mais recentes
                            </button>
                            <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-2 btn-chip-busca" data-q="APFD">APFD</button>
                            <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-2 btn-chip-busca" data-q="OITIVA">Oitiva</button>
                            <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-2 btn-chip-busca" data-q="BOE">BOE</button>
                            <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-2 btn-chip-busca" data-q="OFICIO">Ofício</button>
                            <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-2 btn-chip-busca" data-q="AUTO">Auto</button>
                            <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-2 btn-chip-busca" data-q="LAUDO">Laudo</button>
                            <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-2 btn-chip-busca" data-q="MANDADO">Mandado</button>
                        </div>
                        <span class="small fw-semibold text-primary" id="infoResultadosDocsLocais"></span>
                    </div>
                </div>
            </div>

            <!-- CARD 3: RESULTADOS + PREVIEW -->
            <div class="row g-3">
                <div class="col-lg-7">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-header bg-white py-2 border-bottom d-flex justify-content-between align-items-center">
                            <span class="fw-bold text-dark fs-6">
                                <i class="bi bi-table text-primary me-2"></i>Resultados da Consulta
                            </span>
                            <span class="small text-muted">Clique em um PDF/imagem para pré-visualizar</span>
                        </div>
                        <div class="table-responsive" style="max-height: 360px; overflow-y: auto;">
                            <table class="table table-sm table-hover align-middle mb-0">
                                <thead class="bg-primary text-white" style="position: sticky; top: 0; z-index: 2;">
                                    <tr style="font-size: 0.78rem; letter-spacing: 0.3px;">
                                        <th class="ps-3 py-2" style="width: 46px;">TIPO</th>
                                        <th class="py-2">ARQUIVO / PASTA</th>
                                        <th class="py-2">DATA / TAMANHO</th>
                                        <th class="pe-3 py-2 text-end">AÇÃO</th>
                                    </tr>
                                </thead>
                                <tbody id="tbodyResultadosDocsLocais"></tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-header bg-white py-2 border-bottom d-flex justify-content-between align-items-center gap-2">
                            <span class="fw-bold text-dark fs-6 text-truncate" id="tituloPreviewDocLocal">
                                <i class="bi bi-eye text-danger me-2"></i>Pré-visualização (PDF / Imagem)
                            </span>
                            <div class="d-flex gap-1 flex-shrink-0" id="acoesPreviewDocLocal"></div>
                        </div>
                        <div class="card-body p-2">
                            <div class="preview-frame-box d-flex align-items-center justify-content-center" id="containerPreviewDocLocal">
                                <div class="text-center text-muted p-4">
                                    <i class="bi bi-file-earmark-pdf fs-1 d-block mb-2 opacity-50"></i>
                                    <span class="small">Selecione um arquivo PDF ou imagem na lista ao lado para visualizar aqui, ou clique em <strong>Abrir</strong> para abrir no Word / programa padrão.</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/menu_lateral.js') }}?v={{ time() }}"></script>
</body>
</html>
