/**
 * Integração com o Mini-Agente Local Windows (http://127.0.0.1:18765)
 * - Em qualquer página: atualiza o badge Online/Offline na barra lateral.
 * - Na aba dedicada (/arquivos-offline): gerencia pastas-mãe, pesquisa, ordenação e preview.
 */
(function (window, document) {
    'use strict';

    const AGENT_BASE = 'http://127.0.0.1:18765';
    let agentOnline = false;
    let currentRoots = [];
    let allFetchedItems = [];
    let lastItems = [];
    let lastTruncated = false;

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

    function updateStatusBadges(online) {
        agentOnline = !!online;
        const sideBadge = $('badgeAgenteLocalStatus');
        if (sideBadge) {
            sideBadge.classList.remove('bg-secondary', 'bg-success', 'bg-danger');
            if (agentOnline) {
                sideBadge.classList.add('bg-success');
                sideBadge.textContent = 'Online';
            } else {
                sideBadge.classList.add('bg-secondary');
                sideBadge.textContent = 'Offline';
            }
        }

        const pageBadge = $('badgePaginaAgenteStatus');
        if (pageBadge) {
            pageBadge.classList.remove('bg-dark', 'border-secondary', 'bg-success', 'bg-danger', 'text-white', 'border-success', 'border-danger');
            if (agentOnline) {
                pageBadge.classList.add('bg-dark', 'border-success', 'text-white');
                pageBadge.innerHTML = '<span class="pulse-dot"></span> Agente Online';
            } else {
                pageBadge.classList.add('bg-dark', 'border-danger', 'text-danger');
                pageBadge.innerHTML = '<i class="bi bi-x-circle-fill"></i> Agente Offline';
            }
        }
    }

    function renderRoots(roots) {
        currentRoots = Array.isArray(roots) ? roots : [];
        const box = $('listaPastasMaeAgente');
        const selectRoot = $('selectRootDocsLocais');

        if (selectRoot) {
            const prevVal = selectRoot.value;
            selectRoot.innerHTML = '<option value="">Todas as pastas</option>' +
                currentRoots.map(function (r) {
                    return '<option value="' + escapeHtml(r.path) + '">' + escapeHtml(r.path) + '</option>';
                }).join('');
            if (prevVal && currentRoots.some(function (r) { return r.path === prevVal; })) {
                selectRoot.value = prevVal;
            }
        }

        if (!box) return;

        if (!currentRoots.length) {
            box.innerHTML =
                '<div class="alert alert-warning py-2 px-3 mb-0 small w-100">' +
                '<i class="bi bi-folder-x me-1"></i> Nenhuma pasta-mãe configurada neste PC. ' +
                'Clique em <strong>+ Adicionar Pasta-Mãe</strong> para escolher onde estão seus arquivos.' +
                '</div>';
            return;
        }

        box.innerHTML = currentRoots.map(function (r) {
            const existsBadge = r.exists
                ? ''
                : ' <span class="badge bg-danger ms-1">Não encontrada</span>';
            const encoded = encodeURIComponent(r.path);
            return (
                '<div class="d-inline-flex align-items-center root-pill gap-2">' +
                '<span class="small">' +
                '<i class="bi bi-folder-fill text-warning me-1"></i>' +
                '<code class="text-info">' + escapeHtml(r.path) + '</code>' + existsBadge +
                '</span>' +
                '<button type="button" class="btn btn-sm btn-outline-light py-0 px-1 border-0 btn-abrir-pasta-mae" data-path="' + encoded + '" title="Abrir pasta no Explorer">' +
                '<i class="bi bi-box-arrow-up-right"></i>' +
                '</button>' +
                '<button type="button" class="btn btn-sm btn-outline-danger py-0 px-1 border-0 btn-remover-pasta-mae" data-path="' + encoded + '" title="Remover pasta">' +
                '<i class="bi bi-x-lg"></i>' +
                '</button>' +
                '</div>'
            );
        }).join('');
    }

    function iconForExt(ext) {
        const e = (ext || '').toLowerCase();
        if (e === 'pdf') return '<span class="ext-badge-box ext-pdf"><i class="bi bi-file-earmark-pdf-fill"></i></span>';
        if (e === 'doc' || e === 'docx' || e === 'odt' || e === 'rtf') {
            return '<span class="ext-badge-box ext-word"><i class="bi bi-file-earmark-word-fill"></i></span>';
        }
        if (e === 'xls' || e === 'xlsx') {
            return '<span class="ext-badge-box ext-xls"><i class="bi bi-file-earmark-excel-fill"></i></span>';
        }
        if (e === 'jpg' || e === 'jpeg' || e === 'png') {
            return '<span class="ext-badge-box ext-img"><i class="bi bi-file-earmark-image-fill"></i></span>';
        }
        return '<span class="ext-badge-box ext-other"><i class="bi bi-file-earmark-text-fill"></i></span>';
    }

    function isPreviewable(ext) {
        const e = (ext || '').toLowerCase();
        return e === 'pdf' || e === 'jpg' || e === 'jpeg' || e === 'png' || e === 'txt';
    }

    function showPreview(item) {
        const title = $('tituloPreviewDocLocal');
        const actions = $('acoesPreviewDocLocal');
        const container = $('containerPreviewDocLocal');
        if (!container) return;

        const encPath = encodeURIComponent(item.path);
        const viewUrl = AGENT_BASE + '/view?path=' + encPath;

        if (title) {
            title.innerHTML = '<i class="bi bi-eye me-1 text-danger"></i> ' + escapeHtml(item.name);
        }
        if (actions) {
            actions.innerHTML =
                '<button type="button" class="btn btn-sm btn-primary py-0 px-2 btn-abrir-doc-local" data-path="' + encPath + '">' +
                '<i class="bi bi-box-arrow-up-right me-1"></i>Abrir no PC' +
                '</button>' +
                '<a class="btn btn-sm btn-outline-secondary py-0 px-2" href="' + viewUrl + '" target="_blank" rel="noopener" title="Abrir em nova guia">' +
                '<i class="bi bi-arrows-fullscreen"></i>' +
                '</a>';
        }

        const ext = (item.ext || '').toLowerCase();
        if (ext === 'jpg' || ext === 'jpeg' || ext === 'png') {
            container.innerHTML = '<img src="' + viewUrl + '" alt="' + escapeHtml(item.name) + '" style="max-width:100%; max-height:100%; object-fit:contain;">';
        } else if (ext === 'pdf' || ext === 'txt') {
            container.innerHTML = '<iframe src="' + viewUrl + '" style="width:100%; height:100%; border:0;"></iframe>';
        } else {
            container.innerHTML =
                '<div class="text-center text-muted p-4">' +
                '<i class="bi bi-file-earmark-word fs-1 text-primary d-block mb-2"></i>' +
                '<p class="small mb-2">Arquivos <strong>.' + escapeHtml(ext) + '</strong> abrem diretamente no Microsoft Word / programa padrão do Windows.</p>' +
                '<button type="button" class="btn btn-sm btn-primary btn-abrir-doc-local" data-path="' + encPath + '">' +
                '<i class="bi bi-box-arrow-up-right me-1"></i>Abrir agora no PC' +
                '</button>' +
                '</div>';
        }
    }

    function applyFilterAndSort(items) {
        const selectRoot = $('selectRootDocsLocais');
        const selectSort = $('selectSortDocsLocais');
        const rootFilter = selectRoot ? selectRoot.value : '';
        const sortMode = selectSort ? selectSort.value : 'recent';

        let list = Array.isArray(items) ? items.slice() : [];
        if (rootFilter) {
            list = list.filter(function (i) { return i.root === rootFilter; });
        }

        if (sortMode === 'oldest') {
            list.sort(function (a, b) { return (a.modified_ts || 0) - (b.modified_ts || 0); });
        } else if (sortMode === 'name') {
            list.sort(function (a, b) { return (a.name || '').localeCompare(b.name || '', 'pt-BR'); });
        } else if (sortMode === 'size') {
            list.sort(function (a, b) { return (b.size || 0) - (a.size || 0); });
        } else {
            list.sort(function (a, b) { return (b.modified_ts || 0) - (a.modified_ts || 0); });
        }
        return list;
    }

    function renderResults(items, truncated) {
        const tbody = $('tbodyResultadosDocsLocais');
        const info = $('infoResultadosDocsLocais');
        if (!tbody) return;

        const list = applyFilterAndSort(items);
        const msgTrunc = truncated ? ' (limite de exibição atingido; refine os termos se precisar)' : '';
        if (info) info.textContent = list.length + ' arquivo(s) encontrado(s)' + msgTrunc;

        if (!list.length) {
            tbody.innerHTML =
                '<tr><td colspan="4" class="text-center py-5 small" style="color: #94a3b8;">' +
                '<i class="bi bi-search fs-3 d-block mb-2 opacity-50"></i>' +
                'Nenhum documento encontrado com esse filtro nas pastas-mãe configuradas.' +
                '</td></tr>';
            return;
        }

        tbody.innerHTML = list.map(function (item, idx) {
            const encPath = encodeURIComponent(item.path);
            const canPrev = isPreviewable(item.ext);
            const btnViewPdf = canPrev
                ? '<button type="button" class="btn btn-sm btn-outline-info py-1 px-2 btn-preview-doc-local" data-idx="' + idx + '" title="Pré-visualizar aqui">' +
                  '<i class="bi bi-eye"></i></button>'
                : '';

            return (
                '<tr class="doc-row-item" data-idx="' + idx + '">' +
                '<td style="width: 52px;" class="text-center align-middle">' + iconForExt(item.ext) + '</td>' +
                '<td class="align-middle">' +
                '<div class="fw-semibold text-white small text-break">' + escapeHtml(item.name) + '</div>' +
                '<div class="text-truncate" style="font-size: 0.72rem; max-width: 440px; color: #94a3b8;" title="' + escapeHtml(item.path) + '">' +
                '<i class="bi bi-folder2 me-1 text-warning opacity-75"></i>' + escapeHtml(item.relative) +
                '</div>' +
                '</td>' +
                '<td class="align-middle text-nowrap small" style="color: #cbd5e1;">' +
                '<div>' + escapeHtml(item.modified || '-') + '</div>' +
                '<div style="font-size: 0.72rem; color: #64748b;">' + formatBytes(item.size) + '</div>' +
                '</td>' +
                '<td class="align-middle text-end text-nowrap">' +
                '<div class="btn-group btn-group-sm">' +
                '<button type="button" class="btn btn-primary py-1 px-2 btn-abrir-doc-local" data-path="' + encPath + '" title="Abrir no programa padrão (Word/PDF)">' +
                '<i class="bi bi-box-arrow-up-right me-1"></i>Abrir' +
                '</button>' +
                btnViewPdf +
                '<button type="button" class="btn btn-outline-light py-1 px-2 btn-revelar-doc-local" data-path="' + encPath + '" title="Mostrar arquivo na pasta do Windows">' +
                '<i class="bi bi-folder2-open"></i>' +
                '</button>' +
                '</div>' +
                '</td>' +
                '</tr>'
            );
        }).join('');

        // Atualiza referência ordenada para o clique de preview
        lastItems = list;
    }

    async function checkHealth() {
        const alerta = $('alertaAgenteOffline');
        const conteudo = $('conteudoAgenteOnline');
        try {
            const res = await agentFetch('/health');
            if (res.ok && res.data && res.data.ok) {
                updateStatusBadges(true);
                renderRoots(res.data.roots || []);
                if (alerta) alerta.classList.add('d-none');
                if (conteudo) conteudo.classList.remove('d-none');
                return true;
            }
        } catch (e) {
            // offline
        }
        updateStatusBadges(false);
        if (alerta) alerta.classList.remove('d-none');
        if (conteudo) conteudo.classList.add('d-none');
        return false;
    }

    function resetResultsPlaceholder(msg) {
        allFetchedItems = [];
        lastItems = [];
        lastTruncated = false;
        const tbody = $('tbodyResultadosDocsLocais');
        const info = $('infoResultadosDocsLocais');
        if (info) info.textContent = '';
        if (tbody) {
            tbody.innerHTML =
                '<tr><td colspan="4" class="text-center py-5 small" style="color: #94a3b8;">' +
                '<i class="bi bi-search fs-2 d-block mb-2 text-info opacity-75"></i>' +
                escapeHtml(msg || 'Digite um termo acima (nome, BOE, IP, placa, CPF...) e pressione Enter ou clique em Buscar.') +
                '</td></tr>';
        }
    }

    async function buscar(termoManual, allowEmpty) {
        if (!agentOnline) {
            const ok = await checkHealth();
            if (!ok) return;
        }
        const input = $('inputBuscaDocsLocais');
        const selectExt = $('selectExtDocsLocais');
        const tbody = $('tbodyResultadosDocsLocais');

        const q = (typeof termoManual === 'string' ? termoManual : (input ? input.value : '') || '').trim();
        const ext = (selectExt ? selectExt.value : '').trim();

        if (!allowEmpty && !q && !ext) {
            resetResultsPlaceholder('Digite pelo menos um termo para pesquisar, selecione um tipo ou clique em "Mais recentes".');
            return;
        }

        if (tbody) {
            tbody.innerHTML =
                '<tr><td colspan="4" class="text-center text-muted py-5 small">' +
                '<span class="spinner-border spinner-border-sm me-2"></span>Buscando nas pastas-mãe...' +
                '</td></tr>';
        }

        try {
            const url = '/search?q=' + encodeURIComponent(q) + '&ext=' + encodeURIComponent(ext) + '&limit=200';
            const res = await agentFetch(url);
            if (res.ok && res.data && res.data.ok) {
                allFetchedItems = res.data.items || [];
                lastTruncated = !!res.data.truncated;
                renderResults(allFetchedItems, lastTruncated);
            }
        } catch (e) {
            if (tbody) {
                tbody.innerHTML =
                    '<tr><td colspan="4" class="text-center text-danger py-4 small">' +
                    'Falha ao consultar o Agente Local.' +
                    '</td></tr>';
            }
        }
    }

    function initDedicatedPage() {
        const params = new URLSearchParams(window.location.search);
        const qParam = (params.get('q') || '').trim();
        const inputBusca = $('inputBuscaDocsLocais');
        if (inputBusca && qParam) {
            inputBusca.value = qParam;
        }

        checkHealth().then(function (ok) {
            if (ok && currentRoots.length > 0 && qParam) {
                buscar(qParam, false);
            } else {
                resetResultsPlaceholder();
            }
        });

        const btnReconectar = $('btnReconectarAgente');
        const btnReconectarOff = $('btnReconectarAgenteOffline');
        [btnReconectar, btnReconectarOff].forEach(function (btn) {
            if (!btn) return;
            btn.addEventListener('click', async function () {
                const ok = await checkHealth();
                const qNow = inputBusca ? inputBusca.value.trim() : '';
                if (ok && currentRoots.length > 0 && qNow) buscar(qNow, false);
            });
        });

        const btnBuscar = $('btnBuscarDocsLocais');
        if (btnBuscar) btnBuscar.addEventListener('click', function () { buscar(undefined, false); });

        const btnLimpar = $('btnLimparBuscaDocsLocais');
        if (btnLimpar) {
            btnLimpar.addEventListener('click', function () {
                if (inputBusca) inputBusca.value = '';
                resetResultsPlaceholder();
            });
        }

        if (inputBusca) {
            inputBusca.addEventListener('keydown', function (e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    buscar(undefined, false);
                }
            });
        }

        const selectExt = $('selectExtDocsLocais');
        if (selectExt) {
            selectExt.addEventListener('change', function () {
                const qNow = inputBusca ? inputBusca.value.trim() : '';
                if (qNow || selectExt.value) {
                    buscar(undefined, true);
                } else {
                    resetResultsPlaceholder();
                }
            });
        }

        const selectRoot = $('selectRootDocsLocais');
        if (selectRoot) selectRoot.addEventListener('change', function () { renderResults(allFetchedItems, lastTruncated); });

        const selectSort = $('selectSortDocsLocais');
        if (selectSort) selectSort.addEventListener('change', function () { renderResults(allFetchedItems, lastTruncated); });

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
            const chip = e.target.closest('.btn-chip-busca');
            if (chip) {
                const q = chip.dataset.q || '';
                if (inputBusca) inputBusca.value = q;
                buscar(q, q === '');
                return;
            }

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
                e.stopPropagation();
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
                e.stopPropagation();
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
                return;
            }

            const btnPrev = e.target.closest('.btn-preview-doc-local');
            const row = e.target.closest('.doc-row-item');
            if (btnPrev || row) {
                const idx = Number((btnPrev || row).dataset.idx);
                if (!Number.isNaN(idx) && lastItems[idx]) {
                    document.querySelectorAll('.doc-row-item.active-doc').forEach(function (el) {
                        el.classList.remove('active-doc');
                    });
                    const targetRow = document.querySelector('.doc-row-item[data-idx="' + idx + '"]');
                    if (targetRow) targetRow.classList.add('active-doc');
                    showPreview(lastItems[idx]);
                }
            }
        });
    }

    function init() {
        if ($('paginaArquivosOffline')) {
            initDedicatedPage();
        } else {
            // Ping discreto para manter o badge Online/Offline na sidebar
            checkHealth();
        }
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
