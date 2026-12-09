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
            background:
                radial-gradient(circle at 18% 8%, rgba(37, 99, 235, 0.16), transparent 36%),
                radial-gradient(circle at 84% 12%, rgba(6, 182, 212, 0.12), transparent 32%),
                #090d16 !important;
            color: #e2e8f0;
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            min-height: 100vh;
        }

        .offline-wrapper {
            max-width: 1480px;
            margin: 18px auto 40px;
            padding: 0 20px;
        }

        .glass-card {
            background: rgba(15, 23, 42, 0.78);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border: 1px solid rgba(148, 163, 184, 0.14);
            border-radius: 16px;
            box-shadow: 0 12px 32px rgba(0, 0, 0, 0.35);
        }

        .hero-bar {
            background: linear-gradient(135deg, rgba(15, 23, 42, 0.92) 0%, rgba(23, 37, 84, 0.85) 60%, rgba(14, 116, 144, 0.55) 100%);
            border: 1px solid rgba(56, 189, 248, 0.24);
            border-radius: 18px;
            padding: 20px 26px;
            box-shadow: 0 16px 36px rgba(0, 0, 0, 0.45), inset 0 1px 0 rgba(255, 255, 255, 0.08);
        }

        .hero-icon-box {
            width: 48px;
            height: 48px;
            border-radius: 14px;
            background: linear-gradient(135deg, #2563eb, #06b6d4);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
            color: #fff;
            box-shadow: 0 6px 20px rgba(6, 182, 212, 0.35);
            flex-shrink: 0;
        }

        .pulse-dot {
            width: 9px;
            height: 9px;
            border-radius: 50%;
            display: inline-block;
            background: #22c55e;
            box-shadow: 0 0 0 0 rgba(34, 197, 94, 0.7);
            animation: pulseGreen 1.8s infinite;
        }

        @keyframes pulseGreen {
            0% { box-shadow: 0 0 0 0 rgba(34, 197, 94, 0.7); }
            70% { box-shadow: 0 0 0 8px rgba(34, 197, 94, 0); }
            100% { box-shadow: 0 0 0 0 rgba(34, 197, 94, 0); }
        }

        .search-spotlight {
            background: rgba(2, 6, 23, 0.65);
            border: 1px solid rgba(56, 189, 248, 0.25);
            border-radius: 12px;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .search-spotlight:focus-within {
            border-color: #38bdf8;
            box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.16);
        }

        .search-spotlight input,
        .search-spotlight .input-group-text,
        .dark-select {
            background: rgba(2, 6, 23, 0.65) !important;
            color: #f1f5f9 !important;
            border-color: rgba(148, 163, 184, 0.2) !important;
        }

        .search-spotlight input {
            border: 0 !important;
            box-shadow: none !important;
        }

        .search-spotlight input::placeholder {
            color: #64748b;
        }

        .dark-select {
            border-radius: 10px !important;
            font-size: 0.88rem;
        }

        .chip-pill {
            background: rgba(30, 41, 59, 0.75);
            border: 1px solid rgba(148, 163, 184, 0.2);
            color: #cbd5e1;
            border-radius: 999px;
            font-size: 0.78rem;
            padding: 4px 12px;
            transition: all 0.2s ease;
        }

        .chip-pill:hover {
            background: rgba(37, 99, 235, 0.28);
            border-color: rgba(56, 189, 248, 0.5);
            color: #fff;
            transform: translateY(-1px);
        }

        .root-pill {
            background: rgba(30, 41, 59, 0.85);
            border: 1px solid rgba(250, 204, 21, 0.25);
            border-radius: 10px;
            padding: 6px 12px;
            color: #f8fafc;
        }

        .doc-results-scroll {
            max-height: 640px;
            overflow-y: auto;
            scrollbar-width: thin;
            scrollbar-color: rgba(148, 163, 184, 0.3) transparent;
        }

        .doc-results-table {
            border-collapse: separate;
            border-spacing: 0 8px;
            width: 100%;
        }

        .doc-row-item {
            background: rgba(30, 41, 59, 0.52);
            cursor: pointer;
            transition: all 0.18s ease;
        }

        .doc-row-item td {
            border-top: 1px solid rgba(148, 163, 184, 0.12) !important;
            border-bottom: 1px solid rgba(148, 163, 184, 0.12) !important;
            padding: 11px 10px !important;
            background: transparent !important;
        }

        .doc-row-item td:first-child {
            border-left: 3px solid transparent !important;
            border-top-left-radius: 11px;
            border-bottom-left-radius: 11px;
            padding-left: 12px !important;
        }

        .doc-row-item td:last-child {
            border-right: 1px solid rgba(148, 163, 184, 0.12) !important;
            border-top-right-radius: 11px;
            border-bottom-right-radius: 11px;
            padding-right: 12px !important;
        }

        .doc-row-item:hover {
            background: rgba(37, 99, 235, 0.16);
            transform: translateX(2px);
        }

        .doc-row-item.active-doc {
            background: rgba(37, 99, 235, 0.24) !important;
        }

        .doc-row-item.active-doc td:first-child {
            border-left: 3px solid #38bdf8 !important;
        }

        .ext-badge-box {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.15rem;
        }

        .ext-pdf { background: rgba(239, 68, 68, 0.16); color: #f87171; border: 1px solid rgba(239, 68, 68, 0.25); }
        .ext-word { background: rgba(59, 130, 246, 0.16); color: #60a5fa; border: 1px solid rgba(59, 130, 246, 0.25); }
        .ext-xls { background: rgba(34, 197, 94, 0.16); color: #4ade80; border: 1px solid rgba(34, 197, 94, 0.25); }
        .ext-img { background: rgba(6, 182, 212, 0.16); color: #22d3ee; border: 1px solid rgba(6, 182, 212, 0.25); }
        .ext-other { background: rgba(148, 163, 184, 0.16); color: #cbd5e1; border: 1px solid rgba(148, 163, 184, 0.25); }

        .preview-frame-box {
            height: 640px;
            background: rgba(2, 6, 23, 0.65);
            border: 1px dashed rgba(148, 163, 184, 0.22);
            border-radius: 12px;
            overflow: hidden;
        }
    </style>
</head>
<body>
    @include('components.sidebar')

    <div class="offline-wrapper" id="paginaArquivosOffline">
        <!-- HERO HEADER -->
        <div class="hero-bar d-flex flex-wrap align-items-center justify-content-between gap-3 mb-3">
            <div class="d-flex align-items-center gap-3">
                <div class="hero-icon-box">
                    <i class="bi bi-hdd-network"></i>
                </div>
                <div>
                    <h4 class="mb-0 fw-bold text-white">Central de Arquivos Offline</h4>
                    <div class="small text-info-emphasis" style="color: #93c5fd !important;">
                        Localização instantânea de PDFs, DOCXs e arquivos nas pastas-mãe deste computador
                    </div>
                </div>
            </div>
            <div class="d-flex align-items-center gap-2">
                <span class="badge rounded-pill bg-dark border border-secondary px-3 py-2 d-inline-flex align-items-center gap-2" id="badgePaginaAgenteStatus">
                    <span class="spinner-border spinner-border-sm"></span> Verificando agente...
                </span>
                <button type="button" class="btn btn-outline-light btn-sm fw-semibold rounded-pill px-3" id="btnReconectarAgente">
                    <i class="bi bi-arrow-clockwise me-1"></i> Reconectar
                </button>
            </div>
        </div>

        <!-- ALERTA AGENTE OFFLINE -->
        <div id="alertaAgenteOffline" class="glass-card mb-3 d-none">
            <div class="p-4 d-flex flex-wrap align-items-center gap-4">
                <div class="hero-icon-box" style="background: linear-gradient(135deg, #475569, #334155); box-shadow: none;">
                    <i class="bi bi-plug"></i>
                </div>
                <div class="flex-grow-1">
                    <h5 class="fw-bold text-white mb-1">Mini-Agente Local não detectado neste computador</h5>
                    <p class="small text-secondary mb-2" style="color: #94a3b8 !important;">
                        Execute o <strong>SysDP_AgenteLocal.exe</strong> (ou <code>Iniciar_Agente_Local.bat</code>) na sua máquina para conectar em <code>127.0.0.1:18765</code>.
                    </p>
                    <button type="button" class="btn btn-primary btn-sm fw-semibold rounded-pill px-3" id="btnReconectarAgenteOffline">
                        <i class="bi bi-arrow-clockwise me-1"></i> Tentar Reconectar Agora
                    </button>
                </div>
            </div>
        </div>

        <!-- PAINEL ONLINE -->
        <div id="conteudoAgenteOnline" class="d-none">
            <!-- PASTAS-MÃE -->
            <div class="glass-card p-3 mb-3">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
                    <span class="small fw-bold text-uppercase" style="letter-spacing: 0.8px; color: #94a3b8;">
                        <i class="bi bi-folder-symlink-fill text-warning me-1"></i> Pastas-Mãe Conectadas
                    </span>
                    <button type="button" class="btn btn-sm btn-outline-info fw-semibold rounded-pill px-3" id="btnAdicionarPastaMae">
                        <i class="bi bi-folder-plus me-1"></i> Adicionar Pasta-Mãe
                    </button>
                </div>
                <div id="listaPastasMaeAgente" class="d-flex flex-wrap gap-2"></div>
            </div>

            <!-- COMMAND CENTER DE PESQUISA -->
            <div class="glass-card p-3 mb-3">
                <div class="row g-2 align-items-end">
                    <div class="col-lg-5 col-md-12">
                        <label class="form-label small fw-semibold mb-1" style="color: #cbd5e1;">
                            Pesquisar pelo nome do arquivo ou subpasta
                        </label>
                        <div class="input-group search-spotlight">
                            <span class="input-group-text border-0"><i class="bi bi-search text-info"></i></span>
                            <input type="text" class="form-control" id="inputBuscaDocsLocais"
                                   placeholder="Ex: joao silva, 24E0257, ABC1234, CPF, RG, mãe, oitiva..." autofocus>
                            <button type="button" class="btn btn-link text-secondary text-decoration-none px-3" id="btnLimparBuscaDocsLocais" title="Limpar busca">
                                <i class="bi bi-x-lg"></i>
                            </button>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-4">
                        <label class="form-label small fw-semibold mb-1" style="color: #cbd5e1;">Tipo</label>
                        <select class="form-select dark-select" id="selectExtDocsLocais">
                            <option value="">Todos os tipos</option>
                            <option value="pdf">Somente PDF</option>
                            <option value="word">Word (.doc / .docx)</option>
                            <option value="planilha">Excel (.xls / .xlsx)</option>
                        </select>
                    </div>
                    <div class="col-lg-2 col-md-4">
                        <label class="form-label small fw-semibold mb-1" style="color: #cbd5e1;">Pasta-Mãe</label>
                        <select class="form-select dark-select" id="selectRootDocsLocais">
                            <option value="">Todas as pastas</option>
                        </select>
                    </div>
                    <div class="col-lg-2 col-md-4">
                        <label class="form-label small fw-semibold mb-1" style="color: #cbd5e1;">Ordenação</label>
                        <select class="form-select dark-select" id="selectSortDocsLocais">
                            <option value="recent">Mais recentes</option>
                            <option value="oldest">Mais antigos</option>
                            <option value="name">Nome (A-Z)</option>
                            <option value="size">Maior tamanho</option>
                        </select>
                    </div>
                    <div class="col-lg-1 col-md-12 d-grid">
                        <button type="button" class="btn btn-primary fw-bold" id="btnBuscarDocsLocais" style="border-radius: 10px;">
                            Buscar
                        </button>
                    </div>
                </div>

                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mt-3 pt-2" style="border-top: 1px solid rgba(148, 163, 184, 0.14);">
                    <div class="d-flex flex-wrap align-items-center gap-2">
                        <span class="small" style="color: #64748b;">Atalhos:</span>
                        <button type="button" class="btn chip-pill btn-chip-busca" data-q="">
                            <i class="bi bi-clock-history me-1 text-info"></i>Mais recentes
                        </button>
                        <button type="button" class="btn chip-pill btn-chip-busca" data-q="APFD">APFD</button>
                        <button type="button" class="btn chip-pill btn-chip-busca" data-q="OITIVA">Oitiva</button>
                        <button type="button" class="btn chip-pill btn-chip-busca" data-q="BOE">BOE</button>
                        <button type="button" class="btn chip-pill btn-chip-busca" data-q="OFICIO">Ofício</button>
                        <button type="button" class="btn chip-pill btn-chip-busca" data-q="AUTO">Auto</button>
                        <button type="button" class="btn chip-pill btn-chip-busca" data-q="LAUDO">Laudo</button>
                        <button type="button" class="btn chip-pill btn-chip-busca" data-q="MANDADO">Mandado</button>
                    </div>
                    <span class="small fw-semibold text-info" id="infoResultadosDocsLocais"></span>
                </div>
            </div>

            <!-- RESULTADOS + PREVIEW -->
            <div class="row g-3">
                <div class="col-lg-7">
                    <div class="glass-card p-3 h-100">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="fw-bold small text-uppercase" style="letter-spacing: 0.7px; color: #cbd5e1;">
                                <i class="bi bi-files me-1 text-info"></i> Resultados
                            </span>
                            <span class="small" style="color: #64748b;">Clique em um PDF/imagem para pré-visualizar</span>
                        </div>
                        <div class="doc-results-scroll px-1">
                            <table class="doc-results-table">
                                <tbody id="tbodyResultadosDocsLocais"></tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="glass-card p-3 h-100">
                        <div class="d-flex justify-content-between align-items-center gap-2 mb-2">
                            <span class="fw-bold small text-truncate" id="tituloPreviewDocLocal" style="color: #cbd5e1;">
                                <i class="bi bi-eye me-1 text-danger"></i> Pré-visualização (PDF / Imagem)
                            </span>
                            <div class="d-flex gap-1 flex-shrink-0" id="acoesPreviewDocLocal"></div>
                        </div>
                        <div class="preview-frame-box d-flex align-items-center justify-content-center" id="containerPreviewDocLocal">
                            <div class="text-center p-4" style="color: #64748b;">
                                <i class="bi bi-file-earmark-pdf fs-1 d-block mb-2 opacity-50"></i>
                                <span class="small">Selecione um arquivo PDF ou imagem na lista ao lado para visualizar aqui, ou clique em <strong class="text-light">Abrir</strong> para abrir no Word / programa padrão.</span>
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
