<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>SisDP - Arquivos Offline (Computador Local)</title>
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
        .offline-wrapper {
            max-width: 1440px;
            margin: 18px auto 40px;
            padding: 0 16px;
        }
        .offline-header {
            background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%);
            color: #fff;
            border-radius: 12px;
            padding: 16px 22px;
            box-shadow: 0 6px 18px rgba(13, 110, 253, 0.25);
        }
        .preview-frame-box {
            height: 620px;
            background: #f8fafc;
            border: 1px dashed #cbd5e1;
            border-radius: 10px;
            overflow: hidden;
        }
        .doc-row-item {
            cursor: pointer;
            transition: background-color 0.15s ease;
        }
        .doc-row-item.active-doc {
            background-color: #e7f1ff !important;
        }
    </style>
</head>
<body>
    @include('components.sidebar')

    <div class="offline-wrapper" id="paginaArquivosOffline">
        <div class="offline-header d-flex flex-wrap align-items-center justify-content-between gap-3 mb-3">
            <div>
                <h4 class="mb-0 fw-bold d-flex align-items-center gap-2">
                    <i class="bi bi-pc-display"></i>
                    Arquivos Offline (Computador Local)
                </h4>
                <small class="opacity-75">
                    Pesquise por nome de arquivo ou pasta (nome, apelido, RG, CPF, mãe, pai, placa, chassi, IMEI, BOE, IP) diretamente no seu PC.
                </small>
            </div>
            <div class="d-flex align-items-center gap-2">
                <span class="badge bg-light text-dark px-3 py-2" id="badgePaginaAgenteStatus">
                    <span class="spinner-border spinner-border-sm me-1"></span> Verificando agente...
                </span>
                <button type="button" class="btn btn-light btn-sm fw-semibold" id="btnReconectarAgente">
                    <i class="bi bi-arrow-clockwise me-1"></i> Reconectar
                </button>
            </div>
        </div>

        <!-- ALERTA AGENTE OFFLINE -->
        <div id="alertaAgenteOffline" class="card border-0 shadow-sm mb-3 d-none">
            <div class="card-body p-4">
                <div class="d-flex flex-wrap align-items-start gap-3">
                    <i class="bi bi-plug fs-1 text-secondary"></i>
                    <div class="flex-grow-1">
                        <h5 class="fw-bold mb-1">Mini-Agente Local não detectado neste computador</h5>
                        <p class="text-muted mb-2">
                            Para listar e abrir seus arquivos locais (<code>.pdf</code>, <code>.doc</code>, <code>.docx</code>, planilhas e pastas),
                            inicie o programa <strong>SysDP_AgenteLocal.exe</strong> (ou <code>Iniciar_Agente_Local.bat</code>) neste PC em <code>127.0.0.1:18765</code>.
                        </p>
                        <button type="button" class="btn btn-primary btn-sm fw-semibold" id="btnReconectarAgenteOffline">
                            <i class="bi bi-arrow-clockwise me-1"></i> Tentar Reconectar Agora
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- PAINEL ONLINE -->
        <div id="conteudoAgenteOnline" class="d-none">
            <!-- PASTAS-MÃE -->
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-body p-3">
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
                        <span class="fw-bold text-secondary small text-uppercase">
                            <i class="bi bi-folder2-open text-warning me-1"></i> Pastas-Mãe Autorizadas neste PC
                        </span>
                        <button type="button" class="btn btn-sm btn-outline-primary fw-semibold" id="btnAdicionarPastaMae">
                            <i class="bi bi-folder-plus me-1"></i> Adicionar Pasta-Mãe
                        </button>
                    </div>
                    <div id="listaPastasMaeAgente" class="d-flex flex-wrap gap-2"></div>
                </div>
            </div>

            <!-- BARRA DE PESQUISA -->
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-body p-3">
                    <div class="row g-2 align-items-end">
                        <div class="col-lg-5 col-md-12">
                            <label class="form-label small fw-bold text-secondary mb-1">
                                Pesquisar no nome do documento ou subpasta (múltiplos termos separados por espaço)
                            </label>
                            <div class="input-group">
                                <span class="input-group-text bg-white"><i class="bi bi-search text-primary"></i></span>
                                <input type="text" class="form-control" id="inputBuscaDocsLocais"
                                       placeholder="Ex: joao silva, 24E0257, ABC1234, CPF, RG, mãe, oitiva..." autofocus>
                                <button type="button" class="btn btn-outline-secondary" id="btnLimparBuscaDocsLocais" title="Limpar busca">
                                    <i class="bi bi-x-lg"></i>
                                </button>
                            </div>
                        </div>
                        <div class="col-lg-2 col-md-4">
                            <label class="form-label small fw-bold text-secondary mb-1">Tipo de Arquivo</label>
                            <select class="form-select" id="selectExtDocsLocais">
                                <option value="">Todos os tipos</option>
                                <option value="pdf">Somente PDF</option>
                                <option value="word">Word (.doc / .docx)</option>
                                <option value="planilha">Excel (.xls / .xlsx)</option>
                            </select>
                        </div>
                        <div class="col-lg-2 col-md-4">
                            <label class="form-label small fw-bold text-secondary mb-1">Pasta-Mãe</label>
                            <select class="form-select" id="selectRootDocsLocais">
                                <option value="">Todas as pastas</option>
                            </select>
                        </div>
                        <div class="col-lg-2 col-md-4">
                            <label class="form-label small fw-bold text-secondary mb-1">Ordenar por</label>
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

                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mt-2 pt-2 border-top">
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

            <!-- RESULTADOS + PREVIEW -->
            <div class="row g-3">
                <div class="col-lg-7">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-header bg-white py-2 d-flex justify-content-between align-items-center">
                            <span class="fw-bold text-dark small text-uppercase">
                                <i class="bi bi-files me-1 text-primary"></i> Documentos Encontrados
                            </span>
                            <span class="small text-muted">Clique em um PDF/imagem para pré-visualizar</span>
                        </div>
                        <div class="table-responsive" style="max-height: 620px; overflow-y: auto;">
                            <table class="table table-sm table-hover mb-0">
                                <tbody id="tbodyResultadosDocsLocais">
                                    <tr>
                                        <td colspan="4" class="text-center text-muted py-5">
                                            Digite um termo acima ou clique em Buscar.
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-header bg-white py-2 d-flex justify-content-between align-items-center gap-2">
                            <span class="fw-bold text-dark small text-truncate" id="tituloPreviewDocLocal">
                                <i class="bi bi-eye me-1 text-danger"></i> Pré-visualização (PDF / Imagem)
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
