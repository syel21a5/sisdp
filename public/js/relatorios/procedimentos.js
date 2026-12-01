$(document).ready(function () {
    console.log('📊 Módulo de Relatórios: Procedimentos iniciado com motor analítico avançado');

    // Estado dos Filtros
    let debounceTimer = null;
    let filtroStatusAtivo = '';
    const anoAtual = new Date().getFullYear();

    // Inicialização dos Dropdowns
    preencherFiltroAnos();
    $('#filtroAno').val(anoAtual);

    // Carregar dados iniciais
    carregarDados(1);

    // Event Listeners de Filtros Principais
    $('#filtroAno, #filtroMes, #filtroStatus, #seletorPorPagina').change(function () {
        filtroStatusAtivo = $('#filtroStatus').val();
        sincronizarKpiCardAtivo();
        sincronizarPresetsComSelects();
        atualizarChipsFiltros();
        carregarDados(1);
    });

    // Busca rápida em tempo real (Debounce 350ms)
    $('#termoBuscaTabela').on('input', function () {
        const termo = $(this).val().trim();
        $('#btnLimparBusca').toggle(termo.length > 0);
        
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(function () {
            atualizarChipsFiltros();
            carregarDados(1);
        }, 350);
    });

    $('#btnLimparBusca').click(function () {
        $('#termoBuscaTabela').val('');
        $(this).hide();
        atualizarChipsFiltros();
        carregarDados(1);
    });

    // Botão de Atualizar Manual
    $('#btnRecarregarRelatorio').click(function () {
        const $btn = $(this);
        $btn.find('i').addClass('spin-animation');
        carregarDados(1);
        setTimeout(() => $btn.find('i').removeClass('spin-animation'), 800);
    });

    // Presets de Período Rápido com Toggle (Clica ativa, clica de novo desativa)
    window.aplicarPresetPeriodo = function (tipo) {
        const hoje = new Date();
        const anoVigente = String(hoje.getFullYear());
        const mesVigente = String(hoje.getMonth() + 1);

        if (tipo === 'ano_atual') {
            const jaAtivo = $('#presetAnoAtual').hasClass('active');
            $('.preset-badge-btn').removeClass('active');
            if (jaAtivo) {
                // Desmarca: limpa ano e mês
                $('#filtroAno').val('');
                $('#filtroMes').val('');
            } else {
                // Marca: ativa ano vigente
                $('#filtroAno').val(anoVigente);
                $('#filtroMes').val('');
                $('#presetAnoAtual').addClass('active');
            }
        } else if (tipo === 'mes_atual') {
            const jaAtivo = $('#presetMesAtual').hasClass('active');
            $('.preset-badge-btn').removeClass('active');
            if (jaAtivo) {
                // Desmarca: limpa o mês
                $('#filtroMes').val('');
            } else {
                // Marca: define ano vigente e mês atual
                $('#filtroAno').val(anoVigente);
                $('#filtroMes').val(mesVigente);
                $('#presetMesAtual').addClass('active');
            }
        } else if (tipo === 'todos') {
            const jaAtivo = $('#presetTodos').hasClass('active');
            $('.preset-badge-btn').removeClass('active');
            if (jaAtivo) {
                // Desmarca: volta ao padrão neutro
                $('#filtroAno').val('');
                $('#filtroMes').val('');
            } else {
                // Marca: limpa filtros e destaca Todo o Acervo
                $('#filtroAno').val('');
                $('#filtroMes').val('');
                $('#presetTodos').addClass('active');
            }
        }

        atualizarChipsFiltros();
        carregarDados(1);
    };

    function sincronizarPresetsComSelects() {
        const ano = $('#filtroAno').val();
        const mes = $('#filtroMes').val();
        const hoje = new Date();
        const anoVigente = String(hoje.getFullYear());
        const mesVigente = String(hoje.getMonth() + 1);

        $('.preset-badge-btn').removeClass('active');

        if (ano === '' && mes === '') {
            $('#presetTodos').addClass('active');
        } else if (ano === anoVigente && mes === mesVigente) {
            $('#presetMesAtual').addClass('active');
        } else if (ano === anoVigente && mes === '') {
            $('#presetAnoAtual').addClass('active');
        }
    }

    // Preencher Select de Anos
    function preencherFiltroAnos() {
        const select = $('#filtroAno');
        const anoInicio = 2020;
        select.empty();
        select.append('<option value="">Todos os Anos</option>');

        for (let i = anoAtual; i >= anoInicio; i--) {
            select.append(`<option value="${i}">${i}</option>`);
        }
    }

    // Filtro por Status via KPI Cards (Com Toggle)
    window.filtrarPorStatus = function (status) {
        if (filtroStatusAtivo === status) {
            // Se já estiver ativo, desmarca e volta a ver todos
            filtroStatusAtivo = '';
            $('#filtroStatus').val('');
        } else {
            filtroStatusAtivo = status;
            $('#filtroStatus').val(status);
        }

        sincronizarKpiCardAtivo();
        atualizarChipsFiltros();
        carregarDados(1);

        $('html, body').animate({
            scrollTop: $("#seletorTabelaCard").offset().top - 80
        }, 400);
    };

    function sincronizarKpiCardAtivo() {
        $('.kpi-card').removeClass('kpi-card-active');
        $(`.kpi-card[data-status="${filtroStatusAtivo}"]`).addClass('kpi-card-active');
    }

    // Carregamento de Dados Principal
    function carregarDados(page = 1) {
        // Feedback visual
        $('#rankingContainer').html('<div class="col-12 text-center text-muted py-4"><div class="spinner-border spinner-border-sm text-primary me-2"></div>Calculando estatísticas criminais...</div>');
        $('#tabelaResultados tbody').html(`
            <tr>
                <td colspan="6" class="text-center py-5">
                    <div class="spinner-border text-primary mb-2" role="status"></div>
                    <div class="text-secondary fw-semibold small">Consultando base de procedimentos policiais...</div>
                </td>
            </tr>
        `);

        const filtros = {
            ano: $('#filtroAno').val(),
            mes: $('#filtroMes').val(),
            status: $('#filtroStatus').val(),
            busca: $('#termoBuscaTabela').val() ? $('#termoBuscaTabela').val().trim() : '',
            per_page: $('#seletorPorPagina').val() || 10,
            page: page
        };

        $.ajax({
            url: '/relatorios/procedimentos/dados',
            method: 'GET',
            data: filtros,
            success: function (response) {
                if (response.success) {
                    atualizarCards(response.contadores);
                    atualizarRanking(response.ranking, response.contadores.total);
                    atualizarPipeline(response.contadores);
                    atualizarTabela(response.registros, response.paginacao);
                    atualizarPaginacao(response.paginacao);
                } else {
                    mostrarErro('Não foi possível carregar os dados consolidados.');
                }
            },
            error: function (xhr) {
                console.error('Erro na requisição:', xhr);
                $('#tabelaResultados tbody').html(`
                    <tr>
                        <td colspan="6" class="text-center py-4 text-danger">
                            <i class="bi bi-exclamation-triangle-fill fs-4 d-block mb-1"></i>
                            Falha ao carregar registros. Por favor, tente novamente.
                        </td>
                    </tr>
                `);
            }
        });
    }

    // Atualização dos Contadores e Barras Proporcionais
    function atualizarCards(c) {
        animateValue("countTotal", c.total);
        animateValue("countAndamento", c.em_andamento);
        animateValue("countConcluidos", c.concluidos);
        animateValue("countRemetidos", c.remetidos);
        animateValue("countParados", c.parados);
        animateValue("countArquivados", c.arquivados);
        animateValue("countSemStatus", c.sem_status);

        const total = c.total || 1;
        atualizarFatiaCard('pctAndamento', 'barAndamento', c.em_andamento, total);
        atualizarFatiaCard('pctConcluidos', 'barConcluidos', c.concluidos, total);
        atualizarFatiaCard('pctRemetidos', 'barRemetidos', c.remetidos, total);
        atualizarFatiaCard('pctParados', 'barParados', c.parados, total);
        atualizarFatiaCard('pctArquivados', 'barArquivados', c.arquivados, total);
        atualizarFatiaCard('pctSemStatus', 'barSemStatus', c.sem_status, total);
    }

    function atualizarFatiaCard(pctId, barId, valor, total) {
        const pct = Math.round((valor / total) * 100) || 0;
        $(`#${pctId}`).text(`${pct}%`);
        $(`#${barId}`).css('width', `${pct}%`);
    }

    // Pipeline de Tramitação Processual
    function atualizarPipeline(c) {
        const total = c.total || 1;
        const pAndamento = Math.round((c.em_andamento / total) * 100);
        const pParados = Math.round((c.parados / total) * 100);
        const pConcluidos = Math.round((c.concluidos / total) * 100);
        const pRemetidos = Math.round((c.remetidos / total) * 100);
        const pArquivados = Math.round((c.arquivados / total) * 100);
        const pSemStatus = Math.round((c.sem_status / total) * 100);

        $('#pipeBarAndamento').css('width', `${pAndamento}%`).attr('title', `Em Andamento: ${c.em_andamento} (${pAndamento}%)`);
        $('#pipeBarParados').css('width', `${pParados}%`).attr('title', `Ag. Diligência: ${c.parados} (${pParados}%)`);
        $('#pipeBarConcluidos').css('width', `${pConcluidos}%`).attr('title', `Concluídos: ${c.concluidos} (${pConcluidos}%)`);
        $('#pipeBarRemetidos').css('width', `${pRemetidos}%`).attr('title', `Remetidos à Justiça: ${c.remetidos} (${pRemetidos}%)`);
        $('#pipeBarArquivados').css('width', `${pArquivados}%`).attr('title', `Arquivados: ${c.arquivados} (${pArquivados}%)`);
        $('#pipeBarSemStatus').css('width', `${pSemStatus}%`).attr('title', `Pendente / Sem Status: ${c.sem_status} (${pSemStatus}%)`);

        $('#pipeValAndamento').text(c.em_andamento);
        $('#pipeValParados').text(c.parados);
        $('#pipeValConcluidos').text(c.concluidos);
        $('#pipeValRemetidos').text(c.remetidos);
        $('#pipeValSemStatus').text(c.sem_status);
    }

    // Ranking Top 5 Naturezas Criminais
    function atualizarRanking(ranking, totalGeral) {
        const container = $('#rankingContainer');
        container.empty();

        if (!ranking || ranking.length === 0) {
            container.html('<div class="col-12 text-center text-muted py-4"><i class="bi bi-inbox fs-3 d-block mb-1"></i>Nenhuma natureza penal registrada no período selecionado.</div>');
            return;
        }

        const maiorValor = ranking[0].total || 1;
        const totalConsiderado = totalGeral || 1;

        ranking.forEach((item, index) => {
            const pctBarra = Math.round((item.total / maiorValor) * 100);
            const pctTotal = Math.round((item.total / totalConsiderado) * 100);

            // Estilos visuais do pódio
            let badgePosicao = 'bg-secondary text-white';
            let gradienteBarra = 'linear-gradient(90deg, #64748b 0%, #475569 100%)';
            if (index === 0) {
                badgePosicao = 'bg-danger text-white shadow-sm';
                gradienteBarra = 'linear-gradient(90deg, #ef4444 0%, #b91c1c 100%)';
            } else if (index === 1) {
                badgePosicao = 'bg-warning text-dark shadow-sm';
                gradienteBarra = 'linear-gradient(90deg, #f59e0b 0%, #d97706 100%)';
            } else if (index === 2) {
                badgePosicao = 'bg-primary text-white shadow-sm';
                gradienteBarra = 'linear-gradient(90deg, #3b82f6 0%, #1d4ed8 100%)';
            }

            const html = `
                <div class="col-12 ranking-item mb-2" onclick="filtrarPorNatureza('${item.nome.replace(/'/g, "\\'")}')" title="Clique para filtrar a tabela por '${item.nome}'" style="cursor: pointer;">
                    <div class="d-flex align-items-center justify-content-between mb-1">
                        <div class="d-flex align-items-center gap-2 text-truncate" style="max-width: 78%;">
                            <span class="badge ${badgePosicao} rounded-pill px-2 py-1 fw-bold" style="font-size: 0.72rem; min-width: 26px;">${index + 1}º</span>
                            <span class="fw-bold text-dark text-truncate" style="font-size: 0.88rem;">${item.nome}</span>
                        </div>
                        <div class="text-end">
                            <span class="fw-bold text-primary" style="font-size: 0.9rem;">${item.total}</span>
                            <span class="text-muted small ms-1" style="font-size: 0.75rem;">(${pctTotal}%)</span>
                        </div>
                    </div>
                    <div class="progress" style="height: 8px; border-radius: 6px; background-color: #f1f5f9;">
                        <div class="progress-bar shadow-xs" role="progressbar" style="width: ${pctBarra}%; background: ${gradienteBarra}; border-radius: 6px;" 
                             aria-valuenow="${item.total}" aria-valuemin="0" aria-valuemax="${maiorValor}"></div>
                    </div>
                </div>
            `;
            container.append(html);
        });
    }

    window.filtrarPorNatureza = function (natureza) {
        if (!natureza || natureza === 'NÃO INFORMADO') return;
        $('#termoBuscaTabela').val(natureza);
        $('#btnLimparBusca').show();
        atualizarChipsFiltros();
        carregarDados(1);
        $('html, body').animate({ scrollTop: $("#seletorTabelaCard").offset().top - 80 }, 400);
    };

    // Tabela Detalhada com Ações e Badges
    function atualizarTabela(registros, paginacao) {
        const tbody = $('#tabelaResultados tbody');
        tbody.empty();

        const totalReg = paginacao ? paginacao.total : registros.length;
        $('#contadorTotalProcedimentos').text(`${totalReg} procedimento(s) listado(s)`);

        if (registros.length === 0) {
            tbody.html(`
                <tr>
                    <td colspan="6" class="text-center py-5 text-muted">
                        <i class="bi bi-search fs-2 text-secondary mb-2 d-block"></i>
                        <h6 class="fw-bold text-dark">Nenhum procedimento encontrado</h6>
                        <p class="small text-muted mb-0">Tente ajustar ou limpar os filtros de pesquisa aplicados.</p>
                    </td>
                </tr>
            `);
            return;
        }

        registros.forEach(item => {
            // Badges e Classes de Status Oficiais do Consulta Pessoa
            let statusHtml = '';
            let rowClass = 'row-status-arquivado';

            if (!item.status || item.status === '-' || item.status === 'Não Informado' || item.status.trim() === '' || item.status === 'sem_status') {
                statusHtml = `<span class="badge-status status-semstatus"><i class="bi bi-question-circle"></i> Sem Status</span>`;
                rowClass = 'row-status-semstatus';
            } else if (item.status === 'Em andamento') {
                statusHtml = `<span class="badge-status status-andamento"><i class="bi bi-arrow-repeat"></i> Em andamento</span>`;
                rowClass = 'row-status-andamento';
            } else if (item.status === 'Concluído') {
                statusHtml = `<span class="badge-status status-concluido"><i class="bi bi-check-lg"></i> Concluído</span>`;
                rowClass = 'row-status-concluido';
            } else if (item.status === 'Parado') {
                statusHtml = `<span class="badge-status status-parado"><i class="bi bi-pause-fill"></i> Ag. Diligência</span>`;
                rowClass = 'row-status-parado';
            } else if (item.status.includes('Remetido')) {
                statusHtml = `<span class="badge-status status-justica"><i class="bi bi-bank"></i> Remetido à Justiça</span>`;
                rowClass = 'row-status-justica';
            } else if (item.status === 'Arquivado') {
                statusHtml = `<span class="badge-status status-arquivado"><i class="bi bi-archive"></i> Arquivado</span>`;
                rowClass = 'row-status-arquivado';
            } else {
                statusHtml = `<span class="badge-status status-andamento">${item.status}</span>`;
                rowClass = 'row-status-andamento';
            }

            const boeHtml = item.boe && item.boe !== '-' ? `
                <div class="d-inline-flex align-items-center gap-1 font-monospace fw-bold text-dark" style="font-size: 0.82rem;">
                    <span>${item.boe}</span>
                    <button type="button" class="btn btn-sm btn-link p-0 text-muted btn-copiar-boe" data-boe="${item.boe}" title="Copiar BOE">
                        <i class="bi bi-clipboard" style="font-size: 0.75rem;"></i>
                    </button>
                </div>` : '<span class="text-muted small">-</span>';

            const ipHtml = item.ip && item.ip !== '-' ? 
                `<span class="fw-bold font-monospace text-primary" style="font-size: 0.82rem;">${item.ip}</span>` : 
                '<span class="text-muted small">-</span>';

            const linkAbrir = item.id ? `/ip-apfd?abrir_id=${item.id}` : (item.boe && item.boe !== '-' ? `/ip-apfd?boe=${encodeURIComponent(item.boe)}` : `/ip-apfd`);

            const btnAcao = `
                <a href="${linkAbrir}" target="_blank" 
                   class="btn btn-sm btn-primary fw-semibold px-2 py-1 shadow-xs btn-acao-abrir" 
                   title="Abrir procedimento no SisDP">
                    <i class="bi bi-folder2-open me-1"></i> Abrir
                </a>
            `;

            const row = `
                <tr class="${rowClass}">
                    <td class="col-data font-monospace fw-semibold text-secondary" style="font-size: 0.82rem;">
                        ${item.data}
                    </td>
                    <td class="col-boe">
                        ${boeHtml}
                    </td>
                    <td class="col-ip">
                        ${ipHtml}
                    </td>
                    <td class="col-natureza">
                        <div class="truncate-natureza fw-semibold text-dark" title="${item.natureza}">
                            ${item.natureza}
                        </div>
                    </td>
                    <td class="col-status">
                        ${statusHtml}
                    </td>
                    <td class="col-acao">
                        ${btnAcao}
                    </td>
                </tr>
            `;
            tbody.append(row);
        });

        // Listener para cópia rápida do BOE
        $('.btn-copiar-boe').off('click').on('click', function (e) {
            e.stopPropagation();
            const boe = $(this).data('boe');
            if (!boe || boe === '-') return;
            navigator.clipboard.writeText(boe).then(() => {
                const $icon = $(this).find('i');
                $icon.removeClass('bi-clipboard').addClass('bi-check2 text-success');
                setTimeout(() => $icon.removeClass('bi-check2 text-success').addClass('bi-clipboard'), 1500);
            });
        });
    }

    // Paginação com Contador e Botões Modernos
    function atualizarPaginacao(paginacao) {
        const container = $('#paginacaoContainer');
        const info = $('#paginacaoInfo');
        container.empty();
        info.empty();

        if (!paginacao || paginacao.total === 0) return;

        const de = ((paginacao.current_page - 1) * paginacao.per_page) + 1;
        const ate = Math.min(paginacao.current_page * paginacao.per_page, paginacao.total);
        info.html(`<span class="text-muted small">Exibindo <strong>${de}</strong> a <strong>${ate}</strong> de <strong>${paginacao.total}</strong> procedimentos</span>`);

        if (paginacao.last_page <= 1) return;

        let html = '<ul class="pagination pagination-sm mb-0 gap-1">';

        // Primeiro & Anterior
        const prevDisabled = paginacao.current_page === 1 ? 'disabled' : '';
        html += `
            <li class="page-item ${prevDisabled}">
                <a class="page-link shadow-xs" href="#" onclick="window.RelatorioApp.mudarPagina(1); return false;" title="Primeira Página">
                    <i class="bi bi-chevron-double-left"></i>
                </a>
            </li>
            <li class="page-item ${prevDisabled}">
                <a class="page-link shadow-xs" href="#" onclick="window.RelatorioApp.mudarPagina(${paginacao.current_page - 1}); return false;">Anterior</a>
            </li>
        `;

        // Range de páginas inteligente
        let startPage = Math.max(1, paginacao.current_page - 2);
        let endPage = Math.min(paginacao.last_page, paginacao.current_page + 2);

        for (let p = startPage; p <= endPage; p++) {
            const activeClass = p === paginacao.current_page ? 'active' : '';
            html += `
                <li class="page-item ${activeClass}">
                    <a class="page-link shadow-xs" href="#" onclick="window.RelatorioApp.mudarPagina(${p}); return false;">${p}</a>
                </li>
            `;
        }

        // Próximo & Último
        const nextDisabled = paginacao.current_page === paginacao.last_page ? 'disabled' : '';
        html += `
            <li class="page-item ${nextDisabled}">
                <a class="page-link shadow-xs" href="#" onclick="window.RelatorioApp.mudarPagina(${paginacao.current_page + 1}); return false;">Próximo</a>
            </li>
            <li class="page-item ${nextDisabled}">
                <a class="page-link shadow-xs" href="#" onclick="window.RelatorioApp.mudarPagina(${paginacao.last_page}); return false;" title="Última Página">
                    <i class="bi bi-chevron-double-right"></i>
                </a>
            </li>
        `;

        html += '</ul>';
        container.html(html);
    }

    // Expor Função de Paginação
    window.RelatorioApp = {
        mudarPagina: function (page) {
            carregarDados(page);
            $('html, body').animate({ scrollTop: $("#seletorTabelaCard").offset().top - 80 }, 300);
        }
    };

    // Barra de Chips de Filtros Ativos
    function atualizarChipsFiltros() {
        const container = $('#containerFiltrosAtivos');
        container.empty();

        const ano = $('#filtroAno').val();
        const mes = $('#filtroMes').val();
        const status = $('#filtroStatus').val();
        const busca = $('#termoBuscaTabela').val() ? $('#termoBuscaTabela').val().trim() : '';

        const temFiltro = ano || mes || status || busca;

        if (!temFiltro) {
            container.hide();
            return;
        }

        container.show();
        let chipsHtml = '<span class="text-secondary small fw-semibold me-2"><i class="bi bi-funnel me-1"></i>Filtros Ativos:</span>';

        if (ano) {
            chipsHtml += `<span class="badge bg-white text-dark border shadow-xs p-2 d-inline-flex align-items-center gap-1">Ano: <strong>${ano}</strong> <i class="bi bi-x-circle text-danger ms-1 cursor-pointer" onclick="removerFiltro('ano')"></i></span>`;
        }
        if (mes) {
            const mesNome = $('#filtroMes option:selected').text();
            chipsHtml += `<span class="badge bg-white text-dark border shadow-xs p-2 d-inline-flex align-items-center gap-1">Mês: <strong>${mesNome}</strong> <i class="bi bi-x-circle text-danger ms-1 cursor-pointer" onclick="removerFiltro('mes')"></i></span>`;
        }
        if (status) {
            const statusLabel = status === 'sem_status' ? 'Sem Status (Pendente)' : status;
            chipsHtml += `<span class="badge bg-primary-subtle text-primary border border-primary-subtle shadow-xs p-2 d-inline-flex align-items-center gap-1">Status: <strong>${statusLabel}</strong> <i class="bi bi-x-circle text-danger ms-1 cursor-pointer" onclick="removerFiltro('status')"></i></span>`;
        }
        if (busca) {
            chipsHtml += `<span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle shadow-xs p-2 d-inline-flex align-items-center gap-1">Busca: <strong>"${busca}"</strong> <i class="bi bi-x-circle text-danger ms-1 cursor-pointer" onclick="removerFiltro('busca')"></i></span>`;
        }

        chipsHtml += `<button type="button" class="btn btn-sm btn-link text-danger text-decoration-none p-0 ms-2 fw-semibold" onclick="limparTodosFiltros()" style="font-size: 0.8rem;"><i class="bi bi-trash3 me-1"></i>Limpar Todos</button>`;

        container.html(chipsHtml);
    }

    window.removerFiltro = function (tipo) {
        if (tipo === 'ano') $('#filtroAno').val('');
        if (tipo === 'mes') $('#filtroMes').val('');
        if (tipo === 'status') {
            $('#filtroStatus').val('');
            filtroStatusAtivo = '';
            sincronizarKpiCardAtivo();
        }
        if (tipo === 'busca') {
            $('#termoBuscaTabela').val('');
            $('#btnLimparBusca').hide();
        }
        sincronizarPresetsComSelects();
        atualizarChipsFiltros();
        carregarDados(1);
    };

    window.limparTodosFiltros = function () {
        $('#filtroAno').val('');
        $('#filtroMes').val('');
        $('#filtroStatus').val('');
        $('#termoBuscaTabela').val('');
        $('#btnLimparBusca').hide();
        filtroStatusAtivo = '';
        sincronizarKpiCardAtivo();
        sincronizarPresetsComSelects();
        atualizarChipsFiltros();
        carregarDados(1);
    };

    // Animação de Números
    function animateValue(id, end) {
        const obj = document.getElementById(id);
        if (!obj) return;

        const start = parseInt(obj.innerHTML) || 0;
        if (start === end) return;

        const duration = 400;
        const range = end - start;
        let current = start;
        const increment = end > start ? 1 : -1;
        const stepTime = Math.max(10, Math.abs(Math.floor(duration / Math.max(1, Math.abs(range)))));

        const timer = setInterval(function () {
            current += increment;
            obj.innerHTML = current;
            if (current == end) {
                clearInterval(timer);
            }
        }, stepTime);
    }

    // Modal de Exportação
    window.abrirModalExportacao = function () {
        const ano = $('#filtroAno').val() || 'Todos';
        const mestexto = $('#filtroMes option:selected').text();
        const statustexto = $('#filtroStatus option:selected').text();
        const busca = $('#termoBuscaTabela').val() ? $('#termoBuscaTabela').val().trim() : 'Nenhuma';

        $('#resumoAno').text(ano);
        $('#resumoMes').text(mestexto);
        $('#resumoStatus').text(statustexto);
        $('#resumoBusca').text(busca);

        const modalEl = document.getElementById('modalExportacao');
        if (modalEl) new bootstrap.Modal(modalEl).show();
    };

    window.confirmarExportacao = function () {
        const ano = $('#filtroAno').val();
        const mes = $('#filtroMes').val();
        const status = $('#filtroStatus').val();
        const formato = $('#formatoExportacao').val();

        let url = `/relatorios/procedimentos/exportar?formato=${formato}`;
        if (ano) url += `&ano=${ano}`;
        if (mes) url += `&mes=${mes}`;
        if (status) url += `&status=${encodeURIComponent(status)}`;

        const modalEl = document.getElementById('modalExportacao');
        const modal = bootstrap.Modal.getInstance(modalEl);
        if (modal) modal.hide();

        window.location.href = url;
    };

    function mostrarErro(msg) {
        if (typeof Swal !== 'undefined') {
            Swal.fire({ icon: 'warning', title: 'Atenção', text: msg, confirmButtonColor: '#2563eb' });
        } else {
            alert(msg);
        }
    }
});
