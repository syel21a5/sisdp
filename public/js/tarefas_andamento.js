/**
 * Tarefas e Andamento do procedimento (IP/APFD).
 *
 * Mostra a lista de tarefas e o percentual de completude. Oitivas entram
 * automaticamente do BOE; o resto e digitado pelo policial. Dispensar uma
 * tarefa a retira do calculo sem apagar nada.
 *
 * Depende de: window.rotas.tarefas.base (definido no wf_inicio.blade.php)
 * e do CSRF token em <meta name="csrf-token">.
 */
window.TarefasAndamento = (function () {
    'use strict';

    let processoAtualId = null;
    let timerRecarga = null;

    const FAIXAS = {
        pronto:        { texto: 'Pronto para concluir', classe: 'bg-success' },
        quase_pronto:  { texto: 'Quase pronto',         classe: 'bg-warning text-dark' },
        em_andamento:  { texto: 'Em andamento',         classe: 'bg-info text-dark' },
        iniciando:     { texto: 'Iniciando',            classe: 'bg-secondary' },
        sem_tarefas:   { texto: 'Sem tarefas',          classe: 'bg-light text-dark border' },
    };

    function base() {
        return (window.rotas && window.rotas.tarefas && window.rotas.tarefas.base) || '/tarefas';
    }

    function csrf() {
        const meta = document.querySelector('meta[name="csrf-token"]');
        return meta ? meta.getAttribute('content') : '';
    }

    function escapar(texto) {
        return String(texto == null ? '' : texto)
            .replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;').replace(/'/g, '&#39;');
    }

    function corBarra(percentual) {
        if (percentual >= 100) return 'bg-success';
        if (percentual >= 70) return 'bg-warning';
        if (percentual >= 40) return 'bg-info';
        return 'bg-danger';
    }

    // ── Render ────────────────────────────────────────────────────────────────
    function render(resumo) {
        const card = document.getElementById('cardTarefasAndamento');
        if (!card) return;
        card.classList.remove('d-none');

        const pct = resumo.percentual || 0;
        const faixa = FAIXAS[resumo.faixa] || FAIXAS.iniciando;

        const badgeFaixa = document.getElementById('badgeTarefasFaixa');
        badgeFaixa.textContent = faixa.texto;
        badgeFaixa.className = 'badge ' + faixa.classe;
        badgeFaixa.style.fontSize = '0.72rem';

        const elPct = document.getElementById('tarefasPercentual');
        elPct.textContent = pct + '%';
        elPct.style.color = pct >= 100 ? '#198754' : (pct >= 70 ? '#fd7e14' : '#0d6efd');

        const barra = document.getElementById('barraTarefas');
        barra.style.width = pct + '%';
        barra.className = 'progress-bar ' + corBarra(pct);

        document.getElementById('badgeTarefasContagem').textContent =
            resumo.concluidas + ' de ' + resumo.total + ' · ' + resumo.oitivas_feitas + '/' + resumo.oitivas_total + ' oitivas';

        const cont = document.getElementById('listaTarefas');
        const ativas = resumo.tarefas.filter(t => !t.dispensada);
        const dispensadas = resumo.tarefas.filter(t => t.dispensada);

        if (ativas.length === 0 && dispensadas.length === 0) {
            cont.innerHTML = '<small class="text-muted"><i class="bi bi-info-circle me-1"></i>Nenhuma tarefa. Adicione abaixo ou vincule envolvidos ao BOE.</small>';
            return;
        }

        let html = '<div class="list-group list-group-flush">';
        ativas.forEach(t => { html += linhaTarefa(t); });

        if (dispensadas.length) {
            html += `<div class="mt-2 pt-1 border-top">
                        <a class="small text-decoration-none text-muted" data-bs-toggle="collapse" href="#tarefasDispensadas">
                            <i class="bi bi-eye-slash me-1"></i>Dispensadas (${dispensadas.length})
                        </a>
                        <div class="collapse mt-1" id="tarefasDispensadas">`;
            dispensadas.forEach(t => { html += linhaTarefa(t); });
            html += '</div></div>';
        }
        html += '</div>';
        cont.innerHTML = html;
    }

    function linhaTarefa(t) {
        const feito = t.concluida;
        const disp = t.dispensada;
        const icone = feito ? 'bi-check-circle-fill text-success'
                    : disp ? 'bi-slash-circle text-muted'
                    : (t.atrasada ? 'bi-exclamation-circle-fill text-danger' : 'bi-circle text-secondary');

        const extras = [];
        if (t.aguardando_terceiro) extras.push('<span class="badge bg-light text-dark border" style="font-size:0.66rem;">aguardando terceiro</span>');
        if (t.data_prevista) {
            const atras = t.atrasada ? ' text-danger fw-semibold' : ' text-muted';
            extras.push(`<span class="small${atras}"><i class="bi bi-calendar-event me-1"></i>${escapar(t.data_prevista)}${t.atrasada ? ' (atrasada)' : ''}</span>`);
        }

        const estiloTexto = feito ? 'text-decoration:line-through; color:#adb5bd;' : (disp ? 'color:#adb5bd;' : '');

        return `
        <div class="list-group-item px-1 py-1 border-0 d-flex align-items-start gap-2" data-tarefa-id="${t.id}">
            <i class="bi ${icone} mt-1" style="cursor:${disp ? 'default' : 'pointer'}; font-size:1rem;"
               data-acao="concluir" data-atual="${feito ? 1 : 0}" title="${disp ? 'Dispensada' : (feito ? 'Desmarcar' : 'Marcar como feita')}"></i>
            <div class="flex-grow-1" style="min-width:0;">
                <div class="small" style="${estiloTexto}">${escapar(t.titulo)}</div>
                ${extras.length ? '<div class="d-flex align-items-center gap-2 flex-wrap">' + extras.join('') + '</div>' : ''}
            </div>
            <div class="d-flex align-items-center gap-1">
                <i class="bi ${disp ? 'bi-arrow-counterclockwise' : 'bi-slash-circle'} text-muted small" style="cursor:pointer;"
                   data-acao="dispensar" data-atual="${disp ? 1 : 0}"
                   title="${disp ? 'Reativar' : 'Dispensar (não conta no percentual)'}"></i>
                ${t.tipo === 'manual' ? `<i class="bi bi-trash text-danger small" style="cursor:pointer;" data-acao="excluir" title="Excluir"></i>` : ''}
            </div>
        </div>`;
    }

    function limpar() {
        if (timerRecarga) {
            clearTimeout(timerRecarga);
            timerRecarga = null;
        }
        processoAtualId = null;

        const card = document.getElementById('cardTarefasAndamento');
        if (card) card.classList.add('d-none');

        const badgeContagem = document.getElementById('badgeTarefasContagem');
        if (badgeContagem) badgeContagem.textContent = '—';

        const badgeFaixa = document.getElementById('badgeTarefasFaixa');
        if (badgeFaixa) {
            badgeFaixa.textContent = '—';
            badgeFaixa.className = 'badge bg-secondary';
            badgeFaixa.style.fontSize = '0.72rem';
        }

        const elPct = document.getElementById('tarefasPercentual');
        if (elPct) {
            elPct.textContent = '—%';
            elPct.style.color = '#6c757d';
        }

        const barra = document.getElementById('barraTarefas');
        if (barra) {
            barra.style.width = '0%';
            barra.className = 'progress-bar bg-success';
        }

        const cont = document.getElementById('listaTarefas');
        if (cont) {
            cont.innerHTML = '<small class="text-muted"><i class="bi bi-info-circle me-1"></i>Carregue um procedimento para ver as tarefas.</small>';
        }

        const input = document.getElementById('inputNovaTarefa');
        if (input) input.value = '';

        const inputData = document.getElementById('inputDataPrevistaTarefa');
        if (inputData) inputData.value = '';

        const radioPendencia = document.getElementById('tipoTarefaPendencia');
        if (radioPendencia) radioPendencia.checked = true;

        const wrapData = document.getElementById('wrapDataPrevista');
        if (wrapData) wrapData.style.setProperty('display', 'none', 'important');
    }

    // ── HTTP ──────────────────────────────────────────────────────────────────
    function carregar(id, silencioso) {
        if (!id) {
            limpar();
            return;
        }
        processoAtualId = id;

        const card = document.getElementById('cardTarefasAndamento');
        if (card) card.classList.remove('d-none');

        const cont = document.getElementById('listaTarefas');
        if (!silencioso && cont) {
            cont.innerHTML = '<small class="text-muted"><i class="bi bi-hourglass-split me-1"></i>Carregando tarefas...</small>';
        }

        fetch(base() + '/' + id, { headers: { 'Accept': 'application/json' } })
            .then(r => r.json())
            .then(resp => {
                if (String(processoAtualId) !== String(id)) return;
                if (resp && resp.success) render(resp.data);
                else if (!silencioso && cont) cont.innerHTML = '<small class="text-danger">' + escapar((resp && resp.message) || 'Falha ao carregar.') + '</small>';
            })
            .catch(() => {
                if (String(processoAtualId) !== String(id)) return;
                if (!silencioso && cont) cont.innerHTML = '<small class="text-danger">Falha de conexão ao carregar as tarefas.</small>';
            });
    }

    function recarregarAtual() {
        const idAtivo = processoAtualId || (window.OcorrenciasApp && window.OcorrenciasApp.currentId) || null;
        if (!idAtivo) return;
        if (timerRecarga) clearTimeout(timerRecarga);
        timerRecarga = setTimeout(function () {
            timerRecarga = null;
            const idConfirmado = processoAtualId || (window.OcorrenciasApp && window.OcorrenciasApp.currentId) || null;
            if (idConfirmado) carregar(idConfirmado, true);
        }, 150);
    }

    function enviar(url, metodo, corpo) {
        return fetch(url, {
            method: metodo,
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrf(),
            },
            body: corpo ? JSON.stringify(corpo) : null,
        }).then(r => r.json());
    }

    function adicionar() {
        if (!processoAtualId) return;
        const input = document.getElementById('inputNovaTarefa');
        const titulo = (input.value || '').trim();
        if (!titulo) { input.focus(); return; }

        const aguardando = document.getElementById('tipoTarefaTerceiro').checked;
        const dataPrev = document.getElementById('inputDataPrevistaTarefa').value || null;

        enviar(base() + '/' + processoAtualId, 'POST', {
            titulo: titulo,
            aguardando_terceiro: aguardando ? 1 : 0,
            data_prevista: aguardando ? dataPrev : null,
        }).then(resp => {
            if (resp && resp.success) {
                input.value = '';
                document.getElementById('inputDataPrevistaTarefa').value = '';
                render(resp.data);
            } else {
                alert((resp && resp.message) || 'Não foi possível adicionar a tarefa.');
            }
        }).catch(() => alert('Falha de conexão ao adicionar a tarefa.'));
    }

    function acao(tarefaId, tipo) {
        const elem = document.querySelector('[data-tarefa-id="' + tarefaId + '"] [data-acao="' + tipo + '"]');
        const atual = elem ? Number(elem.getAttribute('data-atual')) : 0;

        if (tipo === 'concluir') {
            return enviar(base() + '/item/' + tarefaId + '/concluir', 'PATCH', { concluida: atual ? 0 : 1 });
        }
        if (tipo === 'dispensar') {
            return enviar(base() + '/item/' + tarefaId + '/dispensar', 'PATCH', { dispensada: atual ? 0 : 1 });
        }
        if (tipo === 'excluir') {
            if (!confirm('Excluir esta tarefa?')) return Promise.resolve(null);
            return enviar(base() + '/item/' + tarefaId, 'DELETE');
        }
        return Promise.resolve(null);
    }

    // ── Eventos (delegação: a lista é re-renderizada a cada ação) ─────────────
    document.addEventListener('click', function (ev) {
        const alvo = ev.target.closest('[data-acao]');
        if (!alvo) return;
        const linha = alvo.closest('[data-tarefa-id]');
        if (!linha) return;

        ev.preventDefault();
        acao(linha.getAttribute('data-tarefa-id'), alvo.getAttribute('data-acao'))
            .then(resp => { if (resp && resp.success) render(resp.data); })
            .catch(() => {});
    });

    document.addEventListener('click', function (ev) {
        if (ev.target.closest('#btnAddTarefa')) adicionar();
    });

    document.addEventListener('keydown', function (ev) {
        if (ev.target && ev.target.id === 'inputNovaTarefa' && ev.key === 'Enter') {
            ev.preventDefault();
            adicionar();
        }
    });

    document.addEventListener('change', function (ev) {
        if (ev.target && ev.target.id === 'tipoTarefaTerceiro' && ev.target.checked) {
            const wrap = document.getElementById('wrapDataPrevista');
            if (wrap) wrap.style.setProperty('display', 'flex', 'important');
        }
        if (ev.target && ev.target.id === 'tipoTarefaPendencia' && ev.target.checked) {
            const wrap = document.getElementById('wrapDataPrevista');
            if (wrap) wrap.style.setProperty('display', 'none', 'important');
        }
    });

    // Sincronização em tempo real quando qualquer chip/vínculo do BOE é alterado
    if (window.jQuery) {
        window.jQuery(document).ajaxSuccess(function (_ev, _xhr, settings) {
            const url = (settings && settings.url) ? String(settings.url) : '';
            if (!url || url.indexOf('/boe/vinculos/') === -1) return;
            if (url.indexOf('/boe/vinculos/listar/') !== -1 || url.indexOf('/boe/vinculos/buscar-') !== -1) return;

            if (url.indexOf('/boe/vinculos/salvar') !== -1 && window.OcorrenciasApp && typeof window.OcorrenciasApp.carregarVinculosDoBoe === 'function') {
                const boeEl = document.getElementById('inputBOE');
                const boe = boeEl ? (boeEl.value || '').trim() : '';
                if (boe && boe !== 'N/A') {
                    window.OcorrenciasApp.carregarVinculosDoBoe(boe);
                }
            }

            recarregarAtual();
        });
    }

    return { carregar: carregar, recarregarAtual: recarregarAtual, limpar: limpar, render: render, adicionar: adicionar };
})();
