/**
 * Integração com o Mini-Agente Local Windows (http://127.0.0.1:18765)
 * Permite localizar e abrir documentos (.pdf, .doc, .docx, etc.) e pastas locais.
 */
(function (window, $) {
    'use strict';

    const AGENT_BASE = 'http://127.0.0.1:18765';
    let agentOnline = false;
    let currentRoots = [];

    function escapeHtml(str) {
        return String(str || '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function formatBytes(bytes) {
        const b = Number(bytes) || 0;
        if (b < 1024) return b + ' B';
        if (b < 1024 * 1024) return (b / 1024).toFixed(1) + ' KB';
        return (b / (1024 * 1024)).toFixed(1) + ' MB';
    }

    function getProcedimentoAtivo() {
        const boe = ($('#inputBOE').val() || $('#inputBOEPM').val() || '').trim();
        const ip = ($('#inputIP').val() || '').trim();
        return { boe, ip };
    }

    async function agentFetch(path, options) {
        const opts = Object.assign({ method: 'GET' }, options || {});
        const controller = new AbortController();
        const timeoutMs = path.indexOf('/roots/pick') === 0 ? 60000 : 8000;
        const timer = setTimeout(() => controller.abort(), timeoutMs);
        opts.signal = controller.signal;

        try {
            const resp = await fetch(AGENT_BASE + path, opts);
            const data = await resp.json();
            return { ok: resp.ok, status: resp.status, data };
        } finally {
            clearTimeout(timer);
        }
    }

    function updateStatusBadge(online) {
        agentOnline = !!online;
        const $badge = $('#badgeAgenteLocalStatus');
        if (!$badge.length) return;
        if (agentOnline) {
            $badge.removeClass('bg-secondary bg-danger').addClass('bg-success').text('Online');
        } else {
            $badge.removeClass('bg-success bg-danger').addClass('bg-secondary').text('Offline');
        }
    }

    function renderRoots(roots) {
        currentRoots = Array.isArray(roots) ? roots : [];
        const $box = $('#listaPastasMaeAgente');
        if (!$box.length) return;

        if (!currentRoots.length) {
            $box.html(
                '<div class="alert alert-warning py-2 px-3 mb-0 small">' +
                '<i class="bi bi-folder-x me-1"></i> Nenhuma pasta-mãe configurada neste PC. ' +
                'Clique em <strong>+ Adicionar Pasta</strong> para escolher onde estão seus PDFs e DOCXs.' +
                '</div>'
            );
            return;
        }

        const html = currentRoots.map(function (r) {
            const existsBadge = r.exists
                ? ''
                : ' <span class="badge bg-danger ms-1">Não encontrada</span>';
            const encoded = encodeURIComponent(r.path);
            return (
                '<div class="d-flex align-items-center justify-content-between bg-light border rounded px-2 py-1 mb-1">' +
                '<div class="text-truncate small me-2" title="' + escapeHtml(r.path) + '">' +
                '<i class="bi bi-folder-fill text-warning me-1"></i>' +
                '<code>' + escapeHtml(r.path) + '</code>' + existsBadge +
                '</div>' +
                '<div class="d-flex gap-1 flex-shrink-0">' +
                '<button type="button" class="btn btn-xs btn-outline-secondary py-0 px-2 btn-abrir-pasta-mae" data-path="' + encoded + '" title="Abrir pasta no Windows Explorer">' +
                '<i class="bi bi-box-arrow-up-right"></i>' +
                '</button>' +
                '<button type="button" class="btn btn-xs btn-outline-danger py-0 px-2 btn-remover-pasta-mae" data-path="' + encoded + '" title="Remover pasta">' +
                '<i class="bi bi-x"></i>' +
                '</button>' +
                '</div>' +
                '</div>'
            );
        }).join('');

        $box.html(html);
    }

    function iconForExt(ext) {
        const e = (ext || '').toLowerCase();
        if (e === 'pdf') return '<i class="bi bi-file-earmark-pdf-fill text-danger fs-5"></i>';
        if (e === 'doc' || e === 'docx' || e === 'odt' || e === 'rtf') {
            return '<i class="bi bi-file-earmark-word-fill text-primary fs-5"></i>';
        }
        if (e === 'xls' || e === 'xlsx') {
            return '<i class="bi bi-file-earmark-excel-fill text-success fs-5"></i>';
        }
        return '<i class="bi bi-file-earmark-text-fill text-secondary fs-5"></i>';
    }

    function renderResults(data) {
        const $tbody = $('#tbodyResultadosDocsLocais');
        const $info = $('#infoResultadosDocsLocais');
        if (!$tbody.length) return;

        const items = (data && Array.isArray(data.items)) ? data.items : [];
        const msgTrunc = (data && data.truncated) ? ' (exibindo os mais recentes)' : '';
        $info.text(items.length + ' arquivo(s) encontrado(s)' + msgTrunc);

        if (!items.length) {
            $tbody.html(
                '<tr><td colspan="4" class="text-center text-muted py-4 small">' +
                'Nenhum documento encontrado com esse filtro nas pastas-mãe configuradas.' +
                '</td></tr>'
            );
            return;
        }

        const rows = items.map(function (item) {
            const encPath = encodeURIComponent(item.path);
            const isPdf = (item.ext || '').toLowerCase() === 'pdf';
            const btnViewPdf = isPdf
                ? '<a class="btn btn-sm btn-outline-danger py-0 px-2" href="' + AGENT_BASE + '/view?path=' + encPath + '" target="_blank" rel="noopener" title="Visualizar PDF no navegador"><i class="bi bi-eye"></i></a>'
                : '';

            return (
                '<tr>' +
                '<td style="width: 34px;" class="text-center align-middle">' + iconForExt(item.ext) + '</td>' +
                '<td class="align-middle">' +
                '<div class="fw-semibold text-dark small text-break">' + escapeHtml(item.name) + '</div>' +
                '<div class="text-muted text-truncate" style="font-size: 0.72rem; max-width: 420px;" title="' + escapeHtml(item.path) + '">' +
                escapeHtml(item.relative) +
                '</div>' +
                '</td>' +
                '<td class="align-middle text-nowrap small text-muted">' +
                '<div>' + escapeHtml(item.modified || '-') + '</div>' +
                '<div style="font-size: 0.72rem;">' + formatBytes(item.size) + '</div>' +
                '</td>' +
                '<td class="align-middle text-end text-nowrap">' +
                '<div class="btn-group btn-group-sm">' +
                '<button type="button" class="btn btn-primary py-0 px-2 btn-abrir-doc-local" data-path="' + encPath + '" title="Abrir no programa padrão (Word/PDF)">' +
                '<i class="bi bi-box-arrow-up-right me-1"></i>Abrir' +
                '</button>' +
                btnViewPdf +
                '<button type="button" class="btn btn-outline-secondary py-0 px-2 btn-revelar-doc-local" data-path="' + encPath + '" title="Mostrar arquivo na pasta do Windows">' +
                '<i class="bi bi-folder2-open"></i>' +
                '</button>' +
                '</div>' +
                '</td>' +
                '</tr>'
            );
        }).join('');

        $tbody.html(rows);
    }

    async function checkHealth(silent) {
        try {
            const res = await agentFetch('/health');
            if (res.ok && res.data && res.data.ok) {
                updateStatusBadge(true);
                renderRoots(res.data.roots || []);
                $('#alertaAgenteOffline').addClass('d-none');
                $('#conteudoAgenteOnline').removeClass('d-none');
                return true;
            }
        } catch (e) {
            if (!silent) {
                // fallback tratado abaixo
            }
        }
        updateStatusBadge(false);
        $('#alertaAgenteOffline').removeClass('d-none');
        $('#conteudoAgenteOnline').addClass('d-none');
        return false;
    }

    async function buscar(termoManual) {
        if (!agentOnline) {
            const ok = await checkHealth(true);
            if (!ok) return;
        }
        const q = (typeof termoManual === 'string' ? termoManual : $('#inputBuscaDocsLocais').val() || '').trim();
        const ext = ($('#selectExtDocsLocais').val() || '').trim();
        $('#tbodyResultadosDocsLocais').html(
            '<tr><td colspan="4" class="text-center text-muted py-4 small">' +
            '<span class="spinner-border spinner-border-sm me-2"></span>Buscando nas pastas-mãe...' +
            '</td></tr>'
        );
        try {
            const url = '/search?q=' + encodeURIComponent(q) + '&ext=' + encodeURIComponent(ext) + '&limit=120';
            const res = await agentFetch(url);
            if (res.ok && res.data && res.data.ok) {
                renderResults(res.data);
            }
        } catch (e) {
            $('#tbodyResultadosDocsLocais').html(
                '<tr><td colspan="4" class="text-center text-danger py-3 small">' +
                'Falha ao consultar o Agente Local.' +
                '</td></tr>'
            );
        }
    }

    function atualizarAtalhosProcedimento() {
        const proc = getProcedimentoAtivo();
        const $btnBoe = $('#btnQuickBuscaBoeLocal');
        const $btnIp = $('#btnQuickBuscaIpLocal');

        if (proc.boe) {
            $btnBoe.removeClass('d-none').data('q', proc.boe).html('<i class="bi bi-search me-1"></i>BOE: ' + escapeHtml(proc.boe));
        } else {
            $btnBoe.addClass('d-none');
        }
        if (proc.ip) {
            $btnIp.removeClass('d-none').data('q', proc.ip).html('<i class="bi bi-search me-1"></i>IP: ' + escapeHtml(proc.ip));
        } else {
            $btnIp.addClass('d-none');
        }
    }

    $(document).ready(function () {
        // Ping silencioso inicial
        checkHealth(true);

        $('#btnDocumentosLocais').on('click', async function () {
            atualizarAtalhosProcedimento();
            const modalEl = document.getElementById('modalDocumentosLocais');
            if (!modalEl) return;
            const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
            modal.show();

            const ok = await checkHealth(false);
            if (ok && currentRoots.length > 0) {
                const proc = getProcedimentoAtivo();
                const inicial = proc.boe || proc.ip || '';
                $('#inputBuscaDocsLocais').val(inicial);
                buscar(inicial);
            }
        });

        $('#btnReconectarAgente').on('click', async function () {
            const ok = await checkHealth(false);
            if (ok && currentRoots.length > 0) {
                buscar();
            }
        });

        $('#btnBuscarDocsLocais').on('click', function () {
            buscar();
        });

        $('#inputBuscaDocsLocais').on('keydown', function (e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                buscar();
            }
        });

        $('#selectExtDocsLocais').on('change', function () {
            buscar();
        });

        $('#btnQuickBuscaBoeLocal, #btnQuickBuscaIpLocal').on('click', function () {
            const q = $(this).data('q') || '';
            $('#inputBuscaDocsLocais').val(q);
            buscar(q);
        });

        $('#btnQuickListarRecentesLocal').on('click', function () {
            $('#inputBuscaDocsLocais').val('');
            buscar('');
        });

        $('#btnAdicionarPastaMae').on('click', async function () {
            const $btn = $(this);
            $btn.prop('disabled', true);
            try {
                const res = await agentFetch('/roots/pick', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: '{}'
                });
                if (res.data && Array.isArray(res.data.roots)) {
                    renderRoots(res.data.roots);
                    if (res.data.ok) {
                        buscar();
                    }
                }
            } catch (e) {
                // ignore
            } finally {
                $btn.prop('disabled', false);
            }
        });

        $(document).on('click', '.btn-remover-pasta-mae', async function () {
            const path = decodeURIComponent($(this).data('path') || '');
            if (!path) return;
            try {
                const res = await agentFetch('/roots/remove', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ path })
                });
                if (res.data && Array.isArray(res.data.roots)) {
                    renderRoots(res.data.roots);
                    buscar();
                }
            } catch (e) {
                // ignore
            }
        });

        $(document).on('click', '.btn-abrir-pasta-mae, .btn-abrir-doc-local', async function () {
            const path = decodeURIComponent($(this).data('path') || '');
            if (!path) return;
            try {
                await agentFetch('/open', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ path })
                });
            } catch (e) {
                // ignore
            }
        });

        $(document).on('click', '.btn-revelar-doc-local', async function () {
            const path = decodeURIComponent($(this).data('path') || '');
            if (!path) return;
            try {
                await agentFetch('/reveal', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ path })
                });
            } catch (e) {
                // ignore
            }
        });
    });

    window.DocumentosLocais = {
        checkHealth,
        buscar,
    };
})(window, jQuery);
