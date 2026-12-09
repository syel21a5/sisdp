/**
 * Integração com o Mini-Agente Local Windows (http://127.0.0.1:18765)
 * Funciona em qualquer página que inclua o menu lateral (sidebar).
 */
(function (window, document) {
    'use strict';

    const AGENT_BASE = 'http://127.0.0.1:18765';
    let agentOnline = false;
    let currentRoots = [];

    function $(id) {
        return document.getElementById(id);
    }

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
        const boeEl = $('inputBOE') || $('inputBOEPM');
        const ipEl = $('inputIP');
        const boe = boeEl && boeEl.value ? boeEl.value.trim() : '';
        const ip = ipEl && ipEl.value ? ipEl.value.trim() : '';
        return { boe, ip };
    }

    async function agentFetch(path, options) {
        const opts = Object.assign({ method: 'GET' }, options || {});
        const controller = new AbortController();
        const timeoutMs = path.indexOf('/roots/pick') === 0 ? 60000 : 8000;
        const timer = setTimeout(function () { controller.abort(); }, timeoutMs);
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
        const badge = $('badgeAgenteLocalStatus');
        if (!badge) return;
        badge.classList.remove('bg-secondary', 'bg-success', 'bg-danger');
        if (agentOnline) {
            badge.classList.add('bg-success');
            badge.textContent = 'Online';
        } else {
            badge.classList.add('bg-secondary');
            badge.textContent = 'Offline';
        }
    }

    function renderRoots(roots) {
        currentRoots = Array.isArray(roots) ? roots : [];
        const box = $('listaPastasMaeAgente');
        if (!box) return;

        if (!currentRoots.length) {
            box.innerHTML =
                '<div class="alert alert-warning py-2 px-3 mb-0 small">' +
                '<i class="bi bi-folder-x me-1"></i> Nenhuma pasta-mãe configurada neste PC. ' +
                'Clique em <strong>+ Adicionar Pasta</strong> para escolher onde estão seus PDFs e DOCXs.' +
                '</div>';
            return;
        }

        box.innerHTML = currentRoots.map(function (r) {
            const existsBadge = r.exists
                ? ''
                : ' <span class="badge bg-danger ms-1">Não encontrada</span>';
            const encoded = encodeURIComponent(r.path);
            return (
                '<div class="d-flex align-items-center justify-content-between bg-light border rounded px-2 py-1 mb-1">' +
                '<div class="text-truncate small me-2 text-dark" title="' + escapeHtml(r.path) + '">' +
                '<i class="bi bi-folder-fill text-warning me-1"></i>' +
                '<code class="text-dark">' + escapeHtml(r.path) + '</code>' + existsBadge +
                '</div>' +
                '<div class="d-flex gap-1 flex-shrink-0">' +
                '<button type="button" class="btn btn-sm btn-outline-secondary py-0 px-2 btn-abrir-pasta-mae" data-path="' + encoded + '" title="Abrir pasta no Windows Explorer">' +
                '<i class="bi bi-box-arrow-up-right"></i>' +
                '</button>' +
                '<button type="button" class="btn btn-sm btn-outline-danger py-0 px-2 btn-remover-pasta-mae" data-path="' + encoded + '" title="Remover pasta">' +
                '<i class="bi bi-x"></i>' +
                '</button>' +
                '</div>' +
                '</div>'
            );
        }).join('');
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
        const tbody = $('tbodyResultadosDocsLocais');
        const info = $('infoResultadosDocsLocais');
        if (!tbody) return;

        const items = (data && Array.isArray(data.items)) ? data.items : [];
        const msgTrunc = (data && data.truncated) ? ' (exibindo os mais recentes)' : '';
        if (info) info.textContent = items.length + ' arquivo(s) encontrado(s)' + msgTrunc;

        if (!items.length) {
            tbody.innerHTML =
                '<tr><td colspan="4" class="text-center text-muted py-4 small">' +
                'Nenhum documento encontrado com esse filtro nas pastas-mãe configuradas.' +
                '</td></tr>';
            return;
        }

        tbody.innerHTML = items.map(function (item) {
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
    }

    async function checkHealth() {
        const alerta = $('alertaAgenteOffline');
        const conteudo = $('conteudoAgenteOnline');
        try {
            const res = await agentFetch('/health');
            if (res.ok && res.data && res.data.ok) {
                updateStatusBadge(true);
                renderRoots(res.data.roots || []);
                if (alerta) alerta.classList.add('d-none');
                if (conteudo) conteudo.classList.remove('d-none');
                return true;
            }
        } catch (e) {
            // offline
        }
        updateStatusBadge(false);
        if (alerta) alerta.classList.remove('d-none');
        if (conteudo) conteudo.classList.add('d-none');
        return false;
    }

    async function buscar(termoManual) {
        if (!agentOnline) {
            const ok = await checkHealth();
            if (!ok) return;
        }
        const input = $('inputBuscaDocsLocais');
        const selectExt = $('selectExtDocsLocais');
        const tbody = $('tbodyResultadosDocsLocais');

        const q = (typeof termoManual === 'string' ? termoManual : (input ? input.value : '') || '').trim();
        const ext = (selectExt ? selectExt.value : '').trim();

        if (tbody) {
            tbody.innerHTML =
                '<tr><td colspan="4" class="text-center text-muted py-4 small">' +
                '<span class="spinner-border spinner-border-sm me-2"></span>Buscando nas pastas-mãe...' +
                '</td></tr>';
        }

        try {
            const url = '/search?q=' + encodeURIComponent(q) + '&ext=' + encodeURIComponent(ext) + '&limit=120';
            const res = await agentFetch(url);
            if (res.ok && res.data && res.data.ok) {
                renderResults(res.data);
            }
        } catch (e) {
            if (tbody) {
                tbody.innerHTML =
                    '<tr><td colspan="4" class="text-center text-danger py-3 small">' +
                    'Falha ao consultar o Agente Local.' +
                    '</td></tr>';
            }
        }
    }

    function atualizarAtalhosProcedimento() {
        const proc = getProcedimentoAtivo();
        const btnBoe = $('btnQuickBuscaBoeLocal');
        const btnIp = $('btnQuickBuscaIpLocal');

        if (btnBoe) {
            if (proc.boe) {
                btnBoe.classList.remove('d-none');
                btnBoe.dataset.q = proc.boe;
                btnBoe.innerHTML = '<i class="bi bi-search me-1"></i>BOE: ' + escapeHtml(proc.boe);
            } else {
                btnBoe.classList.add('d-none');
            }
        }

        if (btnIp) {
            if (proc.ip) {
                btnIp.classList.remove('d-none');
                btnIp.dataset.q = proc.ip;
                btnIp.innerHTML = '<i class="bi bi-search me-1"></i>IP: ' + escapeHtml(proc.ip);
            } else {
                btnIp.classList.add('d-none');
            }
        }
    }

    function init() {
        checkHealth();

        const btnAbrirModal = $('btnDocumentosLocais');
        if (btnAbrirModal) {
            btnAbrirModal.addEventListener('click', async function (e) {
                e.preventDefault();
                atualizarAtalhosProcedimento();
                const modalEl = $('modalDocumentosLocais');
                if (!modalEl || !window.bootstrap) return;
                window.bootstrap.Modal.getOrCreateInstance(modalEl).show();

                const ok = await checkHealth();
                if (ok && currentRoots.length > 0) {
                    const proc = getProcedimentoAtivo();
                    const inicial = proc.boe || proc.ip || '';
                    const input = $('inputBuscaDocsLocais');
                    if (input) input.value = inicial;
                    buscar(inicial);
                }
            });
        }

        const btnReconectar = $('btnReconectarAgente');
        if (btnReconectar) {
            btnReconectar.addEventListener('click', async function () {
                const ok = await checkHealth();
                if (ok && currentRoots.length > 0) {
                    buscar();
                }
            });
        }

        const btnBuscar = $('btnBuscarDocsLocais');
        if (btnBuscar) {
            btnBuscar.addEventListener('click', function () { buscar(); });
        }

        const inputBusca = $('inputBuscaDocsLocais');
        if (inputBusca) {
            inputBusca.addEventListener('keydown', function (e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    buscar();
                }
            });
        }

        const selectExt = $('selectExtDocsLocais');
        if (selectExt) {
            selectExt.addEventListener('change', function () { buscar(); });
        }

        const btnQuickBoe = $('btnQuickBuscaBoeLocal');
        if (btnQuickBoe) {
            btnQuickBoe.addEventListener('click', function () {
                const q = this.dataset.q || '';
                if (inputBusca) inputBusca.value = q;
                buscar(q);
            });
        }

        const btnQuickIp = $('btnQuickBuscaIpLocal');
        if (btnQuickIp) {
            btnQuickIp.addEventListener('click', function () {
                const q = this.dataset.q || '';
                if (inputBusca) inputBusca.value = q;
                buscar(q);
            });
        }

        const btnQuickRecentes = $('btnQuickListarRecentesLocal');
        if (btnQuickRecentes) {
            btnQuickRecentes.addEventListener('click', function () {
                if (inputBusca) inputBusca.value = '';
                buscar('');
            });
        }

        const btnAddPasta = $('btnAdicionarPastaMae');
        if (btnAddPasta) {
            btnAddPasta.addEventListener('click', async function () {
                btnAddPasta.disabled = true;
                try {
                    const res = await agentFetch('/roots/pick', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: '{}'
                    });
                    if (res.data && Array.isArray(res.data.roots)) {
                        renderRoots(res.data.roots);
                        if (res.data.ok) buscar();
                    }
                } catch (e) {
                    // ignore
                } finally {
                    btnAddPasta.disabled = false;
                }
            });
        }

        document.addEventListener('click', async function (e) {
            const btnRemover = e.target.closest('.btn-remover-pasta-mae');
            if (btnRemover) {
                const path = decodeURIComponent(btnRemover.dataset.path || '');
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
                } catch (err) {
                    // ignore
                }
                return;
            }

            const btnAbrir = e.target.closest('.btn-abrir-pasta-mae, .btn-abrir-doc-local');
            if (btnAbrir) {
                const path = decodeURIComponent(btnAbrir.dataset.path || '');
                if (!path) return;
                try {
                    await agentFetch('/open', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({ path })
                    });
                } catch (err) {
                    // ignore
                }
                return;
            }

            const btnRevelar = e.target.closest('.btn-revelar-doc-local');
            if (btnRevelar) {
                const path = decodeURIComponent(btnRevelar.dataset.path || '');
                if (!path) return;
                try {
                    await agentFetch('/reveal', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({ path })
                    });
                } catch (err) {
                    // ignore
                }
            }
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }

    window.DocumentosLocais = {
        checkHealth,
        buscar,
    };
})(window, document);
