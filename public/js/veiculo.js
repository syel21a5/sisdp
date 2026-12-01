// veiculo.js - VERSÃO COMPLETA CORRIGIDA
$(document).ready(function () {
    // === VERIFICA SE O FORMULÁRIO EXISTE NA PÁGINA ===
    if (!$('#formVeiculo').length) return;

    console.log('✅ Script Veículo carregado na aba correta');

    var cfgEl = document.getElementById('veiculoPageConfig');
    if (cfgEl) {
        var userIdRaw = cfgEl.getAttribute('data-current-user-id');
        window.currentUserId = userIdRaw ? parseInt(userIdRaw, 10) : null;
        window.isAdminUser = cfgEl.getAttribute('data-is-admin-user') === '1';
        window.rotasVeiculo = {
            importarBoeTexto: cfgEl.getAttribute('data-route-importar-boe-texto'),
            pesquisar: cfgEl.getAttribute('data-route-pesquisar'),
            salvar: cfgEl.getAttribute('data-route-salvar'),
            buscar: cfgEl.getAttribute('data-route-buscar'),
            atualizar: cfgEl.getAttribute('data-route-atualizar'),
            excluir: cfgEl.getAttribute('data-route-excluir'),
            controleStatus: cfgEl.getAttribute('data-route-controle-status'),
            ultimos: cfgEl.getAttribute('data-route-ultimos'),
            exportarExcel: cfgEl.getAttribute('data-route-exportar-excel'),
            exportarPdf: cfgEl.getAttribute('data-route-exportar-pdf'),
            seiVerificar: cfgEl.getAttribute('data-route-sei-verificar'),
            puxarDadosBoe: cfgEl.getAttribute('data-route-puxar-dados-boe') || '/veiculo/puxar-dados-boe',
            sincronizarApreensao: cfgEl.getAttribute('data-route-sincronizar-apreensao') || '/veiculo/sincronizar-apreensao',
            salvarSessao: cfgEl.getAttribute('data-route-salvar-sessao') || '/documentos/salvar-sessao',
            urlAutoApreensao: cfgEl.getAttribute('data-url-auto-apreensao') || '/auto-apreensao',
            urlTermoRestituicao: cfgEl.getAttribute('data-url-termo-restituicao') || '/documentos/termo-restituicao',
            urlTermoGuarda: cfgEl.getAttribute('data-url-termo-guarda') || '/termo-guarda-veiculo',
            urlPericiaVeiculo: cfgEl.getAttribute('data-url-pericia-veiculo') || '/pericia-em-veiculo',
            urlConstatacao: cfgEl.getAttribute('data-url-constatacao') || '/auto-constatacao-veicular',
            urlOficioPatio: cfgEl.getAttribute('data-url-oficio-patio') || '/oficio-encaminhar-veiculo'
        };
    }

    var rotasVeiculo = window.rotasVeiculo || {};

    $('#btnAbrirSei').on('click', function () {
        var sei = ($('#inputSeiVeiculo').val() || '').trim();
        var baseUrl = (typeof rotasVeiculo !== 'undefined' && rotasVeiculo.seiVerificar) ? rotasVeiculo.seiVerificar : '/sei/verificar';
        var url = baseUrl;
        url += (url.indexOf('?') === -1 ? '?' : '&') + 'tipo=veiculo';
        if (sei) {
            url += '&sei=' + encodeURIComponent(sei);
        }
        window.open(url, '_blank');
    });

    // === Configuração global de CSRF ===
    $.ajaxSetup({
        headers: (function(){
            var token = $('meta[name="csrf-token"]').attr('content');
            if (!token) {
                var m = document.cookie.match(/XSRF-TOKEN=([^;]+)/);
                if (m) { try { token = decodeURIComponent(m[1]); } catch(e) {} }
            }
            return { 'X-CSRF-TOKEN': token };
        })()
    });

    // === VARIÁVEL GLOBAL ===
    let currentVeiculoId = null;
    // Instância global para evitar conflitos de reinjeção
    window.graficoVeiculoInstance = window.graficoVeiculoInstance || null;
    let todosResultadosPesquisaVeiculo = [];
    let paginaAtualVeiculo = 1;
    const itensPorPaginaVeiculo = 10;

    // === VARIÁVEIS DE IA ===
    let veiculosPendentesIA = [];
    let indiceIAPendenteVeiculo = 0;


    // === FUNÇÕES PARA RECEBER DADOS AUTOMATICAMENTE DE OUTROS FORMULÁRIOS ===

    // Receber dados do formulário GERAL (BOE, IP, DATA)
    function receberDadosGeral(dados) {
        console.log('📥 Dados recebidos do GERAL:', dados);

        if (dados.boe && !$('#inputBoeVeiculo').val()) {
            $('#inputBoeVeiculo').val(dados.boe);
            console.log('✅ Preencheu BOE:', dados.boe);
        }
        if (dados.ip && !$('#inputIpVeiculo').val()) {
            $('#inputIpVeiculo').val(dados.ip);
            console.log('✅ Preencheu IP:', dados.ip);
        }
        // ✅ NOVO: Preencher data do veículo com a data do cadastro administrativo
        if (dados.data_cadastro) {
            $('#inputDataVeiculo').val(dados.data_cadastro);
            console.log('✅ Preencheu DATA do veículo:', dados.data_cadastro);
        }
    }

    // Receber dados do formulário CONDUTOR (Pessoa)
    function receberDadosCondutor(dados) {
        console.log('📥 Dados recebidos do CONDUTOR:', dados);

        if (dados.nome && !$('#inputPessoaVeiculo').val()) {
            $('#inputPessoaVeiculo').val(dados.nome);
            console.log('✅ Preencheu Pessoa:', dados.nome);
        }
    }

    // === SISTEMA DE COMUNICAÇÃO ENTRE ABAS ===
    function configurarComunicacaoEntreAbas() {
        // Ouvir eventos de mudança nos outros formulários
        $(document).on('dadosGeralAlterados', function(event, dados) {
            console.log('🎯 Evento dadosGeralAlterados recebido no VEÍCULO');
            if ($('#aba-veiculo').is(':visible')) {
                receberDadosGeral(dados);
            } else {
                console.log('ℹ️  Aba veículo não está visível, dados serão aplicados quando abrir');
            }
        });

        $(document).on('dadosCondutorAlterados', function(event, dados) {
            console.log('🎯 Evento dadosCondutorAlterados recebido no VEÍCULO');
            if ($('#aba-veiculo').is(':visible')) {
                receberDadosCondutor(dados);
            } else {
                console.log('ℹ️  Aba veículo não está visível, dados serão aplicados quando abrir');
            }
        });

        // Também detectar quando a aba de veículo é aberta e buscar dados atuais
        $('a[data-bs-toggle="tab"][href="#aba-veiculo"]').on('shown.bs.tab', function() {
            console.log('🔍 Aba VEÍCULO aberta - buscando dados atuais...');

            // Buscar dados atuais do formulário geral
            const dadosGeral = {
                boe: $('#inputBOE').val(),
                ip: $('#inputIP').val(),
                data_cadastro: $('#inputDataCadastro').val() // ✅ NOVO: Buscar data do cadastro
            };

            // Buscar dados atuais do formulário condutor
            const dadosCondutor = {
                nome: $('#inputNomeCondutor').val()
            };

            console.log('📋 Dados atuais do GERAL:', dadosGeral);
            console.log('📋 Dados atuais do CONDUTOR:', dadosCondutor);

            // Aplicar os dados se os campos do veículo estiverem vazios
            receberDadosGeral(dadosGeral);
            receberDadosCondutor(dadosCondutor);
        });
    }

    // === FUNÇÕES AUXILIARES ===
    function formatarDataParaInput(dataString) {
        if (!dataString) return '';
        if (dataString.includes('-')) {
            const partes = dataString.split('-');
            if (partes.length === 3) {
                return `${partes[2]}/${partes[1]}/${partes[0]}`;
            }
        }
        return dataString;
    }

    function converterDataParaMySQL(dataString) {
        if (!dataString) return '';
        const partes = dataString.split('/');
        if (partes.length !== 3) return '';
        return `${partes[2]}-${partes[1]}-${partes[0]}`;
    }

    function mostrarModalSucesso(mensagem) {
        window.mostrarSucesso(mensagem);
    }

    function mostrarModalErro(mensagem) {
        window.mostrarErro(mensagem);
    }




    // === FUNÇÕES DE PESQUISA & FILTRO POR STATUS ===
    var statusFiltroAtual = 'TODOS';

    function pesquisarVeiculos(statusDesejado) {
        if (typeof statusDesejado === 'string') {
            statusFiltroAtual = statusDesejado;
        } else if (typeof statusDesejado !== 'undefined' && typeof statusDesejado !== 'object') {
            statusFiltroAtual = String(statusDesejado);
        } else if (!statusFiltroAtual || typeof statusFiltroAtual !== 'string') {
            statusFiltroAtual = 'TODOS';
        }

        const filtro = $('#filtroVeiculo').val() || 'pessoa';
        const termo = ($('#termoPesquisaVeiculo').val() || '').trim();
        const statusParaEnvio = (typeof statusFiltroAtual === 'string' && statusFiltroAtual) ? statusFiltroAtual : 'TODOS';

        // Prepara visual para exibir resultados
        $('#emptyStatePesquisaVeiculo').hide();
        $('#conteinerTabelaPesquisaVeiculo').show();

        // Mostrar loading
        const $tbody = $('#tabelaResultadosVeiculo tbody');
        $tbody.html('<tr><td colspan="7" class="text-center py-4 text-muted"><span class="spinner-border spinner-border-sm me-2 text-primary"></span>Carregando veículos...</td></tr>');

        $.ajax({
            url: rotasVeiculo.pesquisar,
            method: "GET",
            data: {
                filtro: filtro,
                termo: termo,
                status: statusParaEnvio
            },
            success: function(response) {
                if (response.success && response.data && response.data.length > 0) {
                    exibirResultadosPesquisa(response.data);
                } else {
                    $tbody.html(`
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <i class="bi bi-inbox fs-2 d-block mb-2 text-secondary opacity-50"></i>
                                Nenhum veículo encontrado com os filtros selecionados.
                            </td>
                        </tr>
                    `);
                    $('#infoPaginacaoVeiculo').css('display', 'none');
                }
            },
            error: function(xhr) {
                console.error('Erro na pesquisa:', xhr);
                $tbody.html('<tr><td colspan="7" class="text-center py-4 text-danger">Erro ao pesquisar veículos</td></tr>');
                mostrarModalErro('Erro ao realizar pesquisa');
            }
        });
    }

    function exibirResultadosPesquisa(dados) {
        todosResultadosPesquisaVeiculo = dados;
        paginaAtualVeiculo = 1;
        renderizarTabelaPaginadaVeiculo();
    }

    function renderizarTabelaPaginadaVeiculo() {
        const $tbody = $('#tabelaResultadosVeiculo tbody');
        $tbody.empty();
        const dados = todosResultadosPesquisaVeiculo;
        const total = dados.length;
        const totalPaginas = Math.ceil(total / itensPorPaginaVeiculo);
        const inicio = (paginaAtualVeiculo - 1) * itensPorPaginaVeiculo;
        const fim = Math.min(inicio + itensPorPaginaVeiculo, total);
        const paginaDados = dados.slice(inicio, fim);

        if (paginaDados.length === 0) {
            $tbody.html('<tr><td colspan="7" class="text-center py-4 text-muted">Nenhum resultado encontrado</td></tr>');
            $('#infoPaginacaoVeiculo').css('display', 'none');
            return;
        }

        paginaDados.forEach(function(item) {
            let displayBoe = (item.boe || '-').toUpperCase();
            if (displayBoe !== '-' && displayBoe !== 'NÃO INFORMADO' && displayBoe !== 'NAO INFORMADO') {
                let tempBoe = displayBoe.replace(/O/g, '0');
                if (/^[\d\-\/]+[A-Z]?[\d\-\/]+$/i.test(tempBoe)) {
                    displayBoe = tempBoe;
                }
            }

            const responsavelNome = item.responsavel ? item.responsavel.split(' ')[0] : '-';
            
            let statusBadge = '-';
            const st = (item.status || '').toUpperCase();
            if (st === 'APREENDIDO') statusBadge = '<span class="badge bg-danger text-white px-2 py-1">🔴 APREENDIDO</span>';
            else if (st === 'DEVOLVIDO' || st === 'RESTITUIDO' || st === 'RESTITUÍDO') statusBadge = '<span class="badge bg-success text-white px-2 py-1">🟢 DEVOLVIDO</span>';
            else if (st === 'PERICIADO') statusBadge = '<span class="badge bg-warning text-dark px-2 py-1">🟡 PERICIADO</span>';
            else if (item.status) statusBadge = `<span class="badge bg-secondary px-2 py-1">${item.status}</span>`;

            const boeBadge = (displayBoe !== '-' && displayBoe !== 'NÃO INFORMADO') 
                ? `<span class="badge bg-light text-primary border font-monospace fw-bold px-2 py-1">${displayBoe}</span>` 
                : '<span class="text-muted small">-</span>';

            const seiBadge = item.sei 
                ? `<span class="font-monospace text-secondary small" title="${item.sei}"><i class="bi bi-archive me-1 text-warning"></i>${item.sei}</span>` 
                : '<span class="text-muted small">Sem SEI</span>';

            const veiculoTexto = item.veiculo ? `<div class="small text-muted text-truncate" style="max-width: 220px;" title="${item.veiculo}"><i class="bi bi-car-front text-secondary me-1"></i>${item.veiculo}</div>` : '';
            const placaBadge = item.placa ? `<span class="badge bg-dark text-white font-monospace border px-2 py-1" style="font-size: 0.78rem;">${item.placa}</span>` : '<span class="text-muted small">Sem Placa</span>';

            const $linha = $(`
                <tr>
                    <td class="align-middle text-truncate" style="max-width: 240px;" title="${item.pessoa || '-'}">
                        <i class="bi bi-person text-secondary me-1"></i><strong>${item.pessoa || '-'}</strong>
                    </td>
                    <td class="align-middle">${seiBadge}</td>
                    <td class="align-middle">${boeBadge}</td>
                    <td class="align-middle">
                        ${placaBadge}
                        ${veiculoTexto}
                    </td>
                    <td class="align-middle">${statusBadge}</td>
                    <td class="align-middle text-truncate" title="${item.responsavel || '-'}"><span class="badge bg-light text-dark border"><i class="bi bi-person me-1"></i>${responsavelNome}</span></td>
                    <td class="align-middle text-center">
                        <button type="button" class="btn btn-sm btn-primary fw-semibold px-2 py-1 rounded-pill shadow-sm btn-selecionar-veiculo" data-id="${item.id}" title="Carregar e editar na Ficha">
                            <i class="bi bi-box-arrow-up-right me-1"></i> Abrir
                        </button>
                    </td>
                </tr>
            `);
            $tbody.append($linha);
        });

        $('#textoTotalVeiculo').text(`Exibindo ${inicio + 1}–${fim} de ${total} veículos`);
        const $pag = $('#paginacaoVeiculo').empty();
        if (totalPaginas > 1) {
            for (let p = 1; p <= totalPaginas; p++) {
                const $btn = $(`<button class="btn btn-sm ${p === paginaAtualVeiculo ? 'btn-primary' : 'btn-outline-secondary'}">${p}</button>`);
                $btn.on('click', function () { paginaAtualVeiculo = p; renderizarTabelaPaginadaVeiculo(); });
                $pag.append($btn);
            }
        }
        $('#infoPaginacaoVeiculo').css('display', 'flex');
    }

    // Ativar Filtro de Status pelas Pílulas
    function ativarFiltroStatus(status) {
        statusFiltroAtual = status;
        
        $('.btn-filtro-status-aba').each(function() {
            const btnSt = $(this).data('status');
            if (btnSt === status) {
                $(this).removeClass('btn-light border text-dark').addClass('btn-primary active text-white shadow-sm');
                if (btnSt === 'TODOS') {
                    $(this).find('.badge').removeClass('bg-secondary text-white').addClass('bg-white text-dark');
                }
            } else {
                $(this).removeClass('btn-primary active text-white shadow-sm').addClass('btn-light border text-dark');
                if (btnSt === 'TODOS') {
                    $(this).find('.badge').removeClass('bg-white text-dark').addClass('bg-secondary text-white');
                }
            }
        });

        pesquisarVeiculos(status);
    }

    // Limpar pesquisa, status selecionado e recolher a tabela (retorna ao estado limpo inicial)
    function limparPesquisaEFiltros() {
        statusFiltroAtual = '';
        $('#termoPesquisaVeiculo').val('');
        
        // Reseta visual das pílulas para estado neutro
        $('.btn-filtro-status-aba').each(function() {
            $(this).removeClass('btn-primary active text-white shadow-sm').addClass('btn-light border text-dark');
            if ($(this).data('status') === 'TODOS') {
                $(this).find('.badge').removeClass('bg-white text-dark').addClass('bg-secondary text-white');
            }
        });

        // Oculta a tabela e reexibe empty state
        $('#conteinerTabelaPesquisaVeiculo').hide();
        $('#emptyStatePesquisaVeiculo').show();
        todosResultadosPesquisaVeiculo = [];
    }

    function getStatusColor(status) {
        switch((status || '').toUpperCase()) {
            case 'APREENDIDO':
            case 'EM PERÍCIA':
            case 'EM PERICIA': return 'danger';
            case 'DEVOLVIDO':
            case 'RESTITUIDO':
            case 'RESTITUÍDO': return 'success';
            case 'ANALISE':
            case 'PERICIADO': return 'warning';
            case 'ARQUIVADO': return 'secondary';
            default: return 'info';
        }
    }

    // === FUNÇÕES PARA SELECIONAR E CARREGAR DADOS ===
    function carregarDadosVeiculo(id) {
        $.ajax({
            url: rotasVeiculo.buscar + '/' + id,
            method: "GET",
            success: function(response) {
                if (response.success && response.data) {
                    preencherFormularioVeiculo(response.data);
                    
                    // A visibilidade dos botões é tratada dentro de preencherFormularioVeiculo
                    
                    // Mostrar mensagem de sucesso
                    mostrarModalSucesso('Veículo carregado com sucesso!');
                } else {
                    mostrarModalErro('Erro ao carregar veículo');
                }
            },
            error: function(xhr) {
                console.error('Erro ao buscar veículo:', xhr);
                mostrarModalErro('Erro ao carregar veículo');
            }
        });
    }

    function preencherFormularioVeiculo(dados) {
        // Preencher formulário e armazenar os dados no data do botão salvar
        $('#veiculo_id').val(dados.id);
        $('#btnSalvarVeiculo').data('registro', dados);

        $('#inputDataVeiculo').val(formatarDataParaInput(dados.data));
        // Dispara evento para o Flatpickr atualizar visualmente se formatarDataParaInput funcionar
        if(document.querySelector('#inputDataVeiculo')._flatpickr) {
            document.querySelector('#inputDataVeiculo')._flatpickr.setDate(formatarDataParaInput(dados.data));
        }

        $('#inputIpVeiculo').val(dados.ip || '');
        $('#inputBoeVeiculo').val(dados.boe || '');
        $('#inputPessoaVeiculo').val(dados.pessoa || '');
        $('#inputVeiculoVeiculo').val(dados.veiculo || '');
        $('#inputPlacaVeiculo').val(dados.placa || '');
        $('#inputChassiVeiculo').val(dados.chassi || '');
        $('#inputSeiVeiculo').val(dados.sei || '');
        $('#inputStatusVeiculo').val(dados.status || '');
        $('#btnAcoesDocumentosVeiculo').prop('disabled', false);

        // === CONTROLE DE ACESSO (PERMISSÕES) ===
        const isOwner = (dados.user_id == window.currentUserId);
        const isAdmin = window.isAdminUser;

        if (isOwner || isAdmin) {
            // Pode editar/excluir
            $('#btnEditarVeiculo').prop('disabled', false).removeClass('btn-secondary').addClass('btn-warning');
            $('#btnExcluirVeiculo').prop('disabled', false).removeClass('btn-secondary').addClass('btn-danger');
            $('#btnSalvarVeiculo').prop('disabled', true); // Se selecionou, habilita Editar, não Salvar (novo)
        } else {
            // Apenas visualização
            $('#btnEditarVeiculo').prop('disabled', true).removeClass('btn-warning').addClass('btn-secondary').attr('title', 'Você não tem permissão para editar este registro');
            $('#btnExcluirVeiculo').prop('disabled', true).removeClass('btn-danger').addClass('btn-secondary').attr('title', 'Você não tem permissão para excluir este registro');
            // $('#btnSalvarVeiculo').prop('disabled', true); // Mantem desabilitado
        }

        // Atualizar current ID
        currentVeiculoId = dados.id;
    }

    // === FUNÇÕES CRUD ===
    function salvarVeiculo() {
        const $btn = $('#btnSalvarVeiculo');
        $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Salvando...');

        var dataVal = ($('#inputDataVeiculo').val() || '').trim();
        var boeVal = ($('#inputBoeVeiculo').val() || '').trim();
        if (!dataVal) {
            mostrarModalErro('Preencha o campo Data');
            $btn.prop('disabled', false).html('Salvar');
            return;
        }
        if (!boeVal) {
            mostrarModalErro('Preencha o campo BOE');
            $btn.prop('disabled', false).html('Salvar');
            return;
        }
        const formData = new FormData(document.getElementById('formVeiculo'));
        if ($('#checkSincronizarApreensao').length) {
            formData.append('sincronizar_apreensao', $('#checkSincronizarApreensao').is(':checked') ? 1 : 0);
        }

        $.ajax({
            url: rotasVeiculo.salvar,
            method: "POST",
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                if (response.success) {
                    mostrarModalSucesso('Veículo salvo com sucesso!');
                    $('#btnAcoesDocumentosVeiculo').prop('disabled', false);

                    // Verificar se há próximos veículos pendentes deste BOE
                    if (window.veiculosPendentesMultiplos && window.veiculosPendentesMultiplos.length > 0) {
                        const prox = window.veiculosPendentesMultiplos[0];
                        const proxDesc = prox.veiculo || prox.marca_modelo || 'Veículo';
                        const proxPlaca = prox.placa ? `(Placa: ${prox.placa})` : '';
                        $('#textoVeiculoPendente').text(`Veículo salvo! Resta(m) ${window.veiculosPendentesMultiplos.length} veículo(s) do BOE.`);
                        $('#subtextoVeiculoPendente').text(`Próximo para cadastro: ${proxDesc} ${proxPlaca}`);
                        $('#bannerVeiculoPendente').fadeIn();
                    } else {
                        $('#bannerVeiculoPendente').fadeOut();
                    }
                    
                    // ✅ NOVO: Remover o item salvo da lista de pendentes da IA
                    if (veiculosPendentesIA.length > 0) {
                        const boe = $('#inputBoeVeiculo').val();
                        if (boe) {
                            const boeKey = boe.replace(/[^a-zA-Z0-9]/g, '');
                            veiculosPendentesIA.splice(indiceIAPendenteVeiculo, 1);
                            
                            if (veiculosPendentesIA.length > 0) {
                                localStorage.setItem('pendentes_veiculos_' + boeKey, JSON.stringify(veiculosPendentesIA));
                                if (indiceIAPendenteVeiculo >= veiculosPendentesIA.length) indiceIAPendenteVeiculo = veiculosPendentesIA.length - 1;
                                preencherComObjetoIAVeiculo(veiculosPendentesIA[indiceIAPendenteVeiculo]);
                                atualizarControlesIAVeiculo();
                            } else {
                                localStorage.removeItem('pendentes_veiculos_' + boeKey);
                                $('#avisoIA_Veiculo').fadeOut();
                            }
                            if (typeof window.atualizarBadgesPendentes === 'function') window.atualizarBadgesPendentes();
                        }
                    }

                    let boeLocal = $('#inputBoeVeiculo').val();
                    limparFormularioVeiculo();

                    // ✅ GARANTIR QUE A LISTA É ATUALIZADA APÓS SALVAR
                    setTimeout(function() {
                        if (boeLocal) {
                            $('#filtroVeiculo').val('boe');
                            $('#termoPesquisaVeiculo').val(boeLocal);
                            pesquisarVeiculos('TODOS');
                        }
                    }, 300);

                } else {
                    mostrarModalErro(response.message);
                }
            },
            error: function(xhr) {
                console.error('Erro ao salvar:', xhr);
                var msg = 'Erro ao salvar veículo';
                if (xhr.status === 422 && xhr.responseJSON) {
                    if (xhr.responseJSON.errors) {
                        try { msg = Object.values(xhr.responseJSON.errors).flat().join('\n'); } catch(e) {}
                    } else if (xhr.responseJSON.message) {
                        msg = xhr.responseJSON.message;
                    }
                } else if (xhr.responseJSON && xhr.responseJSON.message) {
                    msg = xhr.responseJSON.message;
                }
                mostrarModalErro(msg);
            },
            complete: function() {
                $btn.prop('disabled', false).html('<i class="bi bi-save me-1"></i> Salvar');
            }
        });
    }

    function editarVeiculo() {
        if (!currentVeiculoId) {
            mostrarModalErro('Nenhum veículo selecionado para edição');
            return;
        }

        const $btn = $('#btnEditarVeiculo');
        $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Editando...');

        const formData = new FormData(document.getElementById('formVeiculo'));

        $.ajax({
            url: rotasVeiculo.atualizar + '/' + currentVeiculoId,
            method: "POST",
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                if (response.success) {
                    mostrarModalSucesso(response.message);

                    let boeLocal = $('#inputBoeVeiculo').val();
                    limparFormularioVeiculo();

                    // ✅ ATUALIZAR LISTA APÓS EDITAR
                    setTimeout(function() {
                        if (boeLocal) {
                            $('#filtroVeiculo').val('boe');
                            $('#termoPesquisaVeiculo').val(boeLocal);
                            pesquisarVeiculos('TODOS');
                        }
                    }, 300);

                } else {
                    mostrarModalErro(response.message);
                }
            },
            error: function(xhr) {
                var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Erro ao editar veículo';
                console.error('Erro ao editar:', xhr.responseText || xhr);
                mostrarModalErro(msg);
            },
            complete: function() {
                $btn.prop('disabled', false).html('<i class="bi bi-pencil-square me-1"></i> Editar');
            }
        });
    }

    function excluirVeiculo() {
        if (!currentVeiculoId) {
            mostrarModalErro('Nenhum veículo selecionado para exclusão');
            return;
        }

        var el = document.getElementById('modalConfirmacaoVeiculo');
        if (el) { var m = bootstrap.Modal.getOrCreateInstance(el); m.show(); }
    }

    function confirmarExclusaoVeiculo() {
        $.ajax({
            url: rotasVeiculo.excluir + '/' + currentVeiculoId,
            method: "POST",
            data: {
                _method: 'DELETE'
            },
            success: function(response) {
                if (response.success) {
                    mostrarModalSucesso(response.message);
                    let boeLocal = $('#inputBoeVeiculo').val();
                    limparFormularioVeiculo();

                    // ✅ ATUALIZAR LISTA APÓS EXCLUIR
                    setTimeout(function() {
                        if (boeLocal) {
                            $('#filtroVeiculo').val('boe');
                            $('#termoPesquisaVeiculo').val(boeLocal);
                        }
                        pesquisarVeiculos('TODOS');
                    }, 300);

                } else {
                    mostrarModalErro(response.message);
                }
                (function(){ var el = document.getElementById('modalConfirmacaoVeiculo'); if (el) { var m = bootstrap.Modal.getOrCreateInstance(el); m.hide(); } })();
            },
            error: function(xhr) {
                var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Erro ao excluir veículo';
                console.error('Erro ao excluir:', xhr.responseText || xhr);
                mostrarModalErro(msg);
                (function(){ var el = document.getElementById('modalConfirmacaoVeiculo'); if (el) { var m = bootstrap.Modal.getOrCreateInstance(el); m.hide(); } })();
            }
        });
    }

    function limparFormularioVeiculo() {
        document.getElementById('formVeiculo').reset();
        $('#veiculo_id').val('');
        currentVeiculoId = null;

        // ✅ PREENCHER DATA ATUAL quando limpar o formulário
        const dataAtual = new Date();
        const dia = String(dataAtual.getDate()).padStart(2, '0');
        const mes = String(dataAtual.getMonth() + 1).padStart(2, '0');
        const ano = dataAtual.getFullYear();
        const dataFormatada = `${dia}/${mes}/${ano}`;

        // Atualiza a visualização e instancia do inputDate
        $('#inputDataVeiculo').val(dataFormatada);
        if(document.querySelector('#inputDataVeiculo')._flatpickr) {
            document.querySelector('#inputDataVeiculo')._flatpickr.setDate(dataFormatada);
        }

        $('#veiculo_id').val('');
        $('#btnSalvarVeiculo').removeData('registro');
        $('#btnSalvarVeiculo').prop('disabled', false).html('<i class="bi bi-save me-1"></i> Salvar');
        $('#btnEditarVeiculo').prop('disabled', true).removeClass('btn-secondary').addClass('btn-warning').removeAttr('title');
        $('#btnExcluirVeiculo').prop('disabled', true).removeClass('btn-secondary').addClass('btn-danger').removeAttr('title');

        // ✅ REINICIAR ESTADO DO MODAL DE IMPORTAÇÃO (caso o usuário tenha cancelado ou extraído)
        $('#btnProcessarBoeVeiculo').prop('disabled', false).html('<i class="bi bi-cpu me-1"></i> Processar pelo Sistema');
        $('#veiculoProgressWrapper').hide();
        $('#veiculoProgressBar').css('width', '0%');
        $('#veiculoProgressPercent').text('0%');
        $('#textoBoeVeiculo').val('');
        $('#pdfBoeVeiculo').val('');

        console.log('✅ Formulário veículo limpo');
    }

    function novoVeiculo() {
        limparFormularioVeiculo();
        mostrarModalSucesso('Formulário limpo para novo cadastro');
    }

    // === FUNÇÕES PARA O CONTROLE DE VEÍCULOS ===
    function carregarControleVeiculos(dataInicio = null, dataFim = null) {
        // Mostrar loading
        const $corpoTabela = $('#corpoTabelaControleVeiculo').html('<tr><td colspan="4" class="text-center">Carregando...</td></tr>');

        // Preparar dados para a requisição
        const dados = {};
        if (dataInicio) dados.data_inicio = dataInicio;
        if (dataFim) dados.data_fim = dataFim;

        $.ajax({
            url: rotasVeiculo.controleStatus,
            method: "GET",
            data: dados,
            success: function (response) {
                if (response.success && response.data) {
                    processarDadosControle(response.data);
                } else {
                    $corpoTabela.html('<tr><td colspan="4" class="text-center">Nenhum veículo encontrado</td></tr>');
                }
            },
            error: function (xhr) {
                const erro = xhr.responseJSON?.message || 'Erro ao carregar controle';
                $corpoTabela.html('<tr><td colspan="4" class="text-center">' + erro + '</td></tr>');
                console.error('Erro no controle:', xhr);
            }
        });
    }

    function processarDadosControle(veiculos) {
        // Contadores por status
        let contadorApreendido = 0;
        let contadorDevolvido = 0;
        let contadorAnalise = 0;
        let contadorArquivado = 0;
        let contadorOutros = 0;
        let contadorTotal = veiculos.length;

        // Agrupar por status
        const veiculosPorStatus = {
            'APREENDIDO': [],
            'DEVOLVIDO': [],
            'PERICIADO': [],
            'ARQUIVADO': [],
            'OUTROS': []
        };

        // Processar cada veículo
        veiculos.forEach(function(veiculo) {
            const status = veiculo.status || 'OUTROS';

            const veiculoData = {
                id: veiculo.id,
                data: formatarDataParaInput(veiculo.data),
                pessoa: veiculo.pessoa,
                boe: veiculo.boe,
                placa: veiculo.placa,
                veiculo: veiculo.veiculo,
                chassi: veiculo.chassi,
                sei: veiculo.sei,
                status: status
            };

            switch((status || '').toUpperCase()) {
                case 'APREENDIDO':
                case 'EM PERÍCIA':
                case 'EM PERICIA':
                    contadorApreendido++;
                    veiculosPorStatus.APREENDIDO.push(veiculoData);
                    break;
                case 'DEVOLVIDO':
                case 'RESTITUIDO':
                case 'RESTITUÍDO':
                    contadorDevolvido++;
                    veiculosPorStatus.DEVOLVIDO.push(veiculoData);
                    break;
                case 'ANALISE':
                case 'PERICIADO':
                    contadorAnalise++;
                    veiculosPorStatus['PERICIADO'].push(veiculoData);
                    break;
                case 'ARQUIVADO':
                    contadorArquivado++;
                    veiculosPorStatus.ARQUIVADO.push(veiculoData);
                    break;
                default:
                    contadorOutros++;
                    veiculosPorStatus.OUTROS.push(veiculoData);
            }
        });

        // Atualizar contadores
        $('#contador-apreendido').text(contadorApreendido);
        $('#contador-devolvido').text(contadorDevolvido);
        $('#contador-analise').text(contadorAnalise);
        $('#contador-total').text(contadorTotal);

        // Atualizar badges das pílulas na tela principal
        $('#badgePillTotal').text(contadorTotal);
        $('#badgePillApreendido').text(contadorApreendido);
        $('#badgePillPericiado').text(contadorAnalise);
        $('#badgePillDevolvido').text(contadorDevolvido);

        // ── Gráfico de rosca ──
        const ctxVeiculo = document.getElementById('graficoVeiculo');
        if (ctxVeiculo) {
            console.log('📊 Inicializando gráfico de veículos...');
            
            // Destruir instância anterior se existir
            if (window.graficoVeiculoInstance) {
                window.graficoVeiculoInstance.destroy();
                window.graficoVeiculoInstance = null;
            }

            if (typeof Chart !== 'undefined') {
                try {
                    window.graficoVeiculoInstance = new Chart(ctxVeiculo, {
                        type: 'doughnut',
                        data: {
                            labels: ['Apreendidos', 'Devolvidos', 'Periciado', 'Arquivados', 'Outros'],
                            datasets: [{
                                data: [contadorApreendido, contadorDevolvido, contadorAnalise, contadorArquivado, contadorOutros],
                                backgroundColor: ['#ef4444', '#22c55e', '#eab308', '#3b82f6', '#6b7280'],
                                borderWidth: 2, borderColor: '#fff'
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: { position: 'bottom', labels: { font: { size: 11 }, usePointStyle: true } },
                                tooltip: { callbacks: { label: ctx => ` ${ctx.label}: ${ctx.raw}` } }
                            },
                            cutout: '65%',
                            plugins: {
                                legend: {
                                    position: 'bottom',
                                    labels: {
                                        boxWidth: 12,
                                        font: { size: 11, weight: 'bold' }
                                    }
                                }
                            }
                        },
                        plugins: [{
                            id: 'centroTotalVeiculos',
                            beforeDraw: function(chart) {
                                const width = chart.width;
                                const height = chart.height;
                                const ctx = chart.ctx;
                                ctx.restore();

                                const fontSize = (height / 125).toFixed(2);
                                ctx.font = `bold ${fontSize}em sans-serif`;
                                ctx.textBaseline = "middle";
                                ctx.fillStyle = "#0f172a";

                                const text = String(contadorTotal);
                                const textX = Math.round((width - ctx.measureText(text).width) / 2);
                                const textY = height / 2 - 8;
                                ctx.fillText(text, textX, textY);

                                ctx.font = `600 ${(height / 300).toFixed(2)}em sans-serif`;
                                ctx.fillStyle = "#64748b";
                                const label = "TOTAL";
                                const labelX = Math.round((width - ctx.measureText(label).width) / 2);
                                const labelY = height / 2 + 12;
                                ctx.fillText(label, labelX, labelY);
                                ctx.save();
                            }
                        }]
                    });
                    console.log('✅ Gráfico de veículos renderizado com sucesso');
                } catch (err) {
                    console.error('❌ Erro ao criar gráfico de veículos:', err);
                }
            } else {
                console.error('❌ Biblioteca Chart.js não encontrada!');
                $(ctxVeiculo).parent().html('<div class="text-danger small">Erro: Chart.js não carregado</div>');
            }
        }

        // ── Resumo narrativo & Métrica de Restituição ──
        if (contadorTotal > 0) {
            const perc = ((contadorDevolvido / contadorTotal) * 100).toFixed(1).replace('.0', '');
            $('#badgeTaxaDevolucaoVeiculo').text(`${perc}% (${contadorDevolvido} de ${contadorTotal})`);
            $('#barraTaxaDevolucaoVeiculo').css('width', `${perc}%`).attr('aria-valuenow', perc);

            const texto = `No período analisado: <strong>${contadorApreendido}</strong> apreendido(s), <strong>${contadorDevolvido}</strong> devolvido(s), <strong>${contadorAnalise}</strong> em perícia e <strong>${contadorArquivado}</strong> arquivado(s). Volume total sob controle: <strong>${contadorTotal}</strong> veículos.`;
            $('#textoResumoNarrativoVeiculo').html(texto);
            $('#resumoNarrativoVeiculo').show();
        } else {
            $('#badgeTaxaDevolucaoVeiculo').text(`0%`);
            $('#barraTaxaDevolucaoVeiculo').css('width', `0%`);
            $('#resumoNarrativoVeiculo').hide();
        }

        // Preencher tabela de controle
        const $corpoTabela = $('#corpoTabelaControleVeiculo').empty();

        // Adicionar linhas para cada status que tenha veículos
        const statusOrdem = ['APREENDIDO', 'DEVOLVIDO', 'PERICIADO', 'ARQUIVADO', 'OUTROS'];

        statusOrdem.forEach(function(status) {
            const veiculosStatus = veiculosPorStatus[status] || [];
            if (veiculosStatus.length > 0) {
                const contador = veiculosStatus.length;
                const $linha = $(`
                    <tr>
                        <td><strong>${status}</strong></td>
                        <td class="text-center"><span class="badge bg-${getStatusColor(status)}">${contador}</span></td>
                        <td>Veículos com status ${status.toLowerCase()}</td>
                        <td class="text-center">
                            <button type="button" class="btn btn-sm btn-outline-primary btn-ver-detalhes-status" data-status="${status}">
                                <i class="bi bi-eye me-1"></i> Ver Detalhes
                            </button>
                        </td>
                    </tr>
                `);
                $corpoTabela.append($linha);
            }
        });

        // Se não houver veículos
        if ($corpoTabela.children().length === 0) {
            $corpoTabela.append('<tr><td colspan="4" class="text-center text-muted py-3">Nenhum veículo encontrado no período</td></tr>');
        }
    }

    function mostrarDetalhesStatus(status) {
        // Buscar dados atualizados do banco
        const dataInicio = $('#filtroDataInicioVeiculo').val();
        const dataFim = $('#filtroDataFimVeiculo').val();

        const dados = {};
        if (dataInicio) dados.data_inicio = dataInicio;
        if (dataFim) dados.data_fim = dataFim;

        $.ajax({
            url: rotasVeiculo.controleStatus,
            method: "GET",
            data: dados,
            success: function (response) {
                if (response.success && response.data) {
                    processarDetalhesStatus(status, response.data);
                } else {
                    $('#conteudoDetalhesStatus').html('<p class="text-center">Nenhum veículo encontrado para este status.</p>');
                }
            },
            error: function (xhr) {
                $('#conteudoDetalhesStatus').html('<p class="text-center">Erro ao carregar detalhes.</p>');
                console.error('Erro nos detalhes:', xhr);
            }
        });
    }

    function processarDetalhesStatus(status, veiculos) {
        const veiculosDoStatus = status ? veiculos.filter(v => {
            const s = (v.status || 'OUTROS').toUpperCase();
            const statusTarget = (status || '').toUpperCase();
            if (statusTarget === 'OUTROS') {
                return !['APREENDIDO', 'EM PERÍCIA', 'EM PERICIA', 'DEVOLVIDO', 'RESTITUIDO', 'RESTITUÍDO', 'PERICIADO', 'ANALISE', 'ARQUIVADO'].includes(s);
            }
            if (statusTarget === 'APREENDIDO') {
                return s === 'APREENDIDO' || s === 'EM PERÍCIA' || s === 'EM PERICIA';
            }
            if (statusTarget === 'DEVOLVIDO') {
                return s === 'DEVOLVIDO' || s === 'RESTITUIDO' || s === 'RESTITUÍDO';
            }
            return s === statusTarget;
        }) : veiculos;

        const tituloStatus = status ? status : 'TODOS';
        
        // Cores e ícones dinâmicos no cabeçalho do modal conforme o status
        const $modalHeader = $('#modalDetalhesStatusVeiculo .modal-header');
        let badgeIcone = 'bi-car-front-fill';
        let gradienteHeader = 'linear-gradient(135deg, #0f172a 0%, #1e293b 100%)';
        let badgeHeaderClass = 'bg-secondary text-white';

        const statusNorm = tituloStatus.toUpperCase();
        if (statusNorm === 'APREENDIDO') {
            gradienteHeader = 'linear-gradient(135deg, #b91c1c 0%, #991b1b 100%)';
            badgeIcone = 'bi-shield-x';
            badgeHeaderClass = 'bg-white text-danger';
        } else if (statusNorm === 'DEVOLVIDO') {
            gradienteHeader = 'linear-gradient(135deg, #15803d 0%, #166534 100%)';
            badgeIcone = 'bi-shield-check';
            badgeHeaderClass = 'bg-white text-success';
        } else if (statusNorm === 'PERICIADO') {
            gradienteHeader = 'linear-gradient(135deg, #d97706 0%, #b45309 100%)';
            badgeIcone = 'bi-search';
            badgeHeaderClass = 'bg-white text-dark';
        }

        $modalHeader.attr('style', `background: ${gradienteHeader} !important; border-bottom: none;`);
        
        $('#modalDetalhesStatusVeiculoTitulo').html(`
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <i class="bi ${badgeIcone} fs-5 text-white"></i>
                <span class="fw-bold text-white fs-6">Veículos Sob Custódia & Perícia</span>
                <span class="badge ${badgeHeaderClass} fw-bold px-2 py-1 ms-1 rounded-pill" style="font-size: 0.8rem; letter-spacing: 0.5px;">${tituloStatus}</span>
                <span class="badge bg-white bg-opacity-25 text-white fw-semibold px-2 py-1 rounded-pill" style="font-size: 0.78rem;">${veiculosDoStatus.length} veículos</span>
            </div>
        `);

        const $conteudo = $('#conteudoDetalhesStatusVeiculo').empty();

        if (veiculosDoStatus.length === 0) {
            $conteudo.append(`
                <div class="card border-0 shadow-sm p-5 text-center bg-white rounded-4">
                    <i class="bi bi-car-front display-4 text-muted mb-3 opacity-50"></i>
                    <h5 class="fw-bold text-dark">Nenhum veículo encontrado</h5>
                    <p class="text-muted mb-0 small">Não constam veículos com o status <strong>${tituloStatus}</strong> no período filtrado.</p>
                </div>
            `);
        } else {
            // Mapeia tipos/marcas para filtros rápidos (Chips de marcas)
            const marcasCount = {};
            veiculosDoStatus.forEach(v => {
                let marca = 'OUTROS';
                const desc = (v.veiculo || '').toUpperCase();
                if (desc.includes('HONDA')) marca = 'HONDA';
                else if (desc.includes('YAMAHA')) marca = 'YAMAHA';
                else if (desc.includes('FIAT')) marca = 'FIAT';
                else if (desc.includes('VOLKSWAGEN') || desc.includes('VW')) marca = 'VOLKSWAGEN';
                else if (desc.includes('CHEVROLET') || desc.includes('GM')) marca = 'CHEVROLET';
                else if (desc.includes('TOYOTA')) marca = 'TOYOTA';
                else if (desc.includes('FORD')) marca = 'FORD';
                else if (desc.includes('HYUNDAI')) marca = 'HYUNDAI';
                else if (desc.includes('RENAULT')) marca = 'RENAULT';
                
                marcasCount[marca] = (marcasCount[marca] || 0) + 1;
            });

            let chipsMarcasHtml = `
                <button type="button" class="btn btn-sm btn-primary active btn-filtro-marca-veiculo px-3 py-1 fw-bold rounded-pill shadow-sm" data-marca="">
                    Todos (${veiculosDoStatus.length})
                </button>
            `;
            Object.keys(marcasCount).sort((a,b) => marcasCount[b] - marcasCount[a]).forEach(marca => {
                chipsMarcasHtml += `
                    <button type="button" class="btn btn-sm btn-light border btn-filtro-marca-veiculo px-3 py-1 fw-semibold rounded-pill text-dark" data-marca="${marca}">
                        ${marca} <span class="badge bg-secondary-subtle text-secondary ms-1">${marcasCount[marca]}</span>
                    </button>
                `;
            });

            const tabela = `
            <div class="filtro-marca-bar mb-3">
                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                    <div class="d-flex align-items-center gap-2 flex-wrap">
                        <span class="text-secondary small fw-bold text-uppercase d-flex align-items-center" style="font-size: 0.75rem; letter-spacing: 0.5px;">
                            <i class="bi bi-funnel-fill text-primary me-1"></i> Fabricante:
                        </span>
                        <div class="d-flex flex-wrap gap-1 align-items-center" id="chipsMarcasVeiculoContainer">
                            ${chipsMarcasHtml}
                        </div>
                    </div>
                </div>
            </div>

            <div class="tabela-status-container table-responsive">
                <table id="tabelaDetalhesModalVeiculo" class="table table-hover align-middle mb-0 w-100" style="font-size: 0.88rem;">
                    <thead>
                        <tr>
                            <th style="width: 22%;">PROCEDIMENTO / DATA</th>
                            <th style="width: 28%;">VEÍCULO & CUSTÓDIA</th>
                            <th style="width: 20%;">PLACA & CHASSI</th>
                            <th style="width: 20%;">PROPRIETÁRIO / CONDUTOR</th>
                            <th style="width: 10%; text-align: center;">AÇÃO</th>
                        </tr>
                    </thead>
                    <tbody>
                        ${veiculosDoStatus.map((v, i) => {
                            const dataFmt = formatarDataParaInput(v.data) || '-';
                            const boeFmt = v.boe ? `
                                <div class="d-flex align-items-center gap-1 mb-1">
                                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle font-monospace px-2 py-1" style="font-size: 0.78rem;">${v.boe}</span>
                                    <button type="button" class="btn btn-sm btn-light border py-0 px-1 btn-copiar-dado" data-valor="${v.boe}" title="Copiar BOE">
                                        <i class="bi bi-copy" style="font-size: 0.72rem;"></i>
                                    </button>
                                </div>
                            ` : '<span class="text-muted small">Sem BOE</span>';

                            const ipFmt = v.ip ? `
                                <div class="text-secondary small font-monospace mb-1" style="font-size: 0.74rem;">
                                    <i class="bi bi-folder2-open text-primary me-1"></i>IP: ${v.ip}
                                </div>
                            ` : '';

                            const seiFmt = v.sei ? `
                                <div class="d-flex align-items-center gap-1">
                                    <span class="text-secondary small font-monospace text-truncate" style="font-size: 0.73rem; max-width: 150px;" title="${v.sei}">
                                        <i class="bi bi-archive text-warning me-1"></i>${v.sei}
                                    </span>
                                    <button type="button" class="btn btn-sm btn-light border py-0 px-1 btn-copiar-dado" data-valor="${v.sei}" title="Copiar SEI">
                                        <i class="bi bi-copy" style="font-size: 0.70rem;"></i>
                                    </button>
                                </div>
                            ` : '';

                            const placaFmt = v.placa ? `
                                <div class="d-flex align-items-center gap-1 mb-1">
                                    <span class="badge bg-dark text-white font-monospace border px-2 py-1" style="font-size: 0.8rem; letter-spacing: 0.5px;">${v.placa}</span>
                                    <button type="button" class="btn btn-sm btn-light border py-0 px-1 btn-copiar-dado" data-valor="${v.placa}" title="Copiar Placa">
                                        <i class="bi bi-copy" style="font-size: 0.72rem;"></i>
                                    </button>
                                </div>
                            ` : '<span class="text-muted small d-block mb-1">Sem Placa</span>';

                            const chassiFmt = v.chassi ? `
                                <div class="d-flex align-items-center gap-1">
                                    <span class="text-secondary font-monospace small text-truncate" style="max-width: 130px; font-size: 0.76rem;" title="${v.chassi}"><i class="bi bi-upc me-1"></i>${v.chassi}</span>
                                    <button type="button" class="btn btn-sm btn-light border py-0 px-1 btn-copiar-dado" data-valor="${v.chassi}" title="Copiar Chassi">
                                        <i class="bi bi-copy" style="font-size: 0.72rem;"></i>
                                    </button>
                                </div>
                            ` : '<span class="text-muted small">Sem Chassi</span>';

                            let badgeStatusCor = 'bg-secondary text-white';
                            const stV = (v.status || '').toUpperCase();
                            if (stV === 'APREENDIDO') badgeStatusCor = 'bg-danger text-white';
                            else if (stV === 'DEVOLVIDO' || stV === 'RESTITUIDO' || stV === 'RESTITUÍDO') badgeStatusCor = 'bg-success text-white';
                            else if (stV === 'PERICIADO') badgeStatusCor = 'bg-warning text-dark';

                            const nomesBadges = (v.pessoa || '-').split(' - ').map(nome => `
                                <span class="badge bg-light border text-dark fw-normal me-1 mb-1" style="font-size: 0.78rem;">
                                    <i class="bi bi-person me-1 text-secondary"></i>${nome.trim()}
                                </span>
                            `).join('');

                            return `
                            <tr>
                                <td>
                                    ${boeFmt}
                                    <div class="small text-muted mb-1"><i class="bi bi-calendar-event me-1"></i>${dataFmt}</div>
                                    ${ipFmt}
                                    ${seiFmt}
                                </td>
                                <td>
                                    <div class="fw-bold text-dark fs-6 mb-1">
                                        <i class="bi bi-car-front-fill text-primary me-1"></i>${v.veiculo || 'NÃO ESPECIFICADO'}
                                    </div>
                                    <span class="badge ${badgeStatusCor} border px-2 py-1" style="font-size: 0.72rem; letter-spacing: 0.3px;">${v.status || 'OUTROS'}</span>
                                </td>
                                <td>
                                    ${placaFmt}
                                    ${chassiFmt}
                                </td>
                                <td>
                                    <div class="d-flex flex-wrap">${nomesBadges}</div>
                                </td>
                                <td class="text-center">
                                    <button type="button" class="btn btn-sm btn-primary fw-bold px-3 py-1 rounded-pill shadow-sm btn-abrir-veiculo-modal" data-id="${v.id}" title="Carregar no Formulário Principal">
                                        <i class="bi bi-pencil-square me-1"></i> Abrir Ficha
                                    </button>
                                </td>
                            </tr>
                            `;
                        }).join('')}
                    </tbody>
                </table>
            </div>`;
            $conteudo.html(tabela);

            var el = document.getElementById('modalDetalhesStatusVeiculo');
            var m = el ? bootstrap.Modal.getOrCreateInstance(el) : null;
            if (m) m.show();

            try {
                if ($.fn.DataTable && $.fn.DataTable.isDataTable('#tabelaDetalhesModalVeiculo')) {
                    $('#tabelaDetalhesModalVeiculo').DataTable().destroy();
                }
                if ($.fn.DataTable) {
                    const dtVeiculo = $('#tabelaDetalhesModalVeiculo').DataTable({
                        language: {
                            emptyTable: "Nenhum registro encontrado na tabela",
                            info: "Mostrando _START_ a _END_ de _TOTAL_ veículos",
                            infoEmpty: "Mostrando 0 de 0 veículos",
                            infoFiltered: "(filtrados de _MAX_ veículos)",
                            lengthMenu: "Exibir _MENU_ por página",
                            loadingRecords: "Carregando...",
                            processing: "Processando...",
                            search: "Buscar nesta lista:",
                            zeroRecords: "Nenhum veículo encontrado com esse critério",
                            paginate: {
                                first: "«",
                                last: "»",
                                next: "›",
                                previous: "‹"
                            }
                        },
                        pageLength: 10,
                        lengthMenu: [[10, 25, 50, 100], [10, 25, 50, 100]],
                        order: [[0, 'desc']],
                        responsive: true
                    });

                    // Handler para chips de marca
                    $('#modalDetalhesStatusVeiculo').off('click', '.btn-filtro-marca-veiculo').on('click', '.btn-filtro-marca-veiculo', function() {
                        const marca = $(this).data('marca') || '';
                        $('.btn-filtro-marca-veiculo').removeClass('btn-primary active text-white shadow-sm').addClass('btn-light border text-dark');
                        $(this).removeClass('btn-light border text-dark').addClass('btn-primary active text-white shadow-sm');
                        
                        if (marca === 'OUTROS') {
                            dtVeiculo.search('').columns().search('').draw();
                            dtVeiculo.column(1).search(marca).draw();
                        } else if (!marca) {
                            dtVeiculo.column(1).search('').draw();
                        } else {
                            dtVeiculo.column(1).search(marca).draw();
                        }
                    });
                }
            } catch (e) {
                console.error("Erro ao inicializar DataTables no modal de veículos:", e);
            }
        }
    }

    // === EVENTOS ===

    // Ação de abrir veículo direto da listagem do modal de status
    $(document).on('click', '.btn-abrir-veiculo-modal', function(e) {
        e.preventDefault();
        const id = $(this).data('id');
        if (!id) return;

        // 1. Fecha o modal de status
        const modalEl = document.getElementById('modalDetalhesStatusVeiculo');
        if (modalEl) {
            const m = bootstrap.Modal.getInstance(modalEl);
            if (m) m.hide();
        }

        // 2. Muda para a primeira aba (Cadastro & Pesquisa)
        const subAbaBtn = document.querySelector('#subAbasVeiculo a[href="#dados-veiculo"]');
        if (subAbaBtn) {
            const tab = bootstrap.Tab.getOrCreateInstance(subAbaBtn);
            tab.show();
        }

        // 3. Carrega os dados reais do veículo pelo ID (função correta)
        carregarDadosVeiculo(id);

        // 4. Rolagem suave até o formulário
        $('html, body').animate({
            scrollTop: $('#formVeiculo').offset().top - 90
        }, 300);

        // 5. Destaca visualmente o formulário
        const $cardForm = $('#formVeiculo').closest('.card');
        if ($cardForm.length) {
            $cardForm.addClass('border-primary shadow');
            setTimeout(() => {
                $cardForm.removeClass('border-primary shadow');
            }, 1800);
        }
    });

    // Copiar Placa / Chassi com 1 clique no modal
    $(document).on('click', '.btn-copiar-dado', function(e) {
        e.stopPropagation();
        const $btn = $(this);
        const valor = $btn.data('valor');
        if (!valor) return;

        navigator.clipboard.writeText(valor).then(() => {
            const iconOriginal = $btn.html();
            $btn.html('<i class="bi bi-check2 text-success" style="font-size: 0.75rem;"></i>');
            setTimeout(() => {
                $btn.html(iconOriginal);
            }, 1200);
        }).catch(err => {
            console.error('Falha ao copiar:', err);
        });
    });

    // Eventos dos botões principais
    $('#btnNovoVeiculo').click(novoVeiculo);
    $('#btnSalvarVeiculo').off('click').on('click', salvarVeiculo);
    $('#btnEditarVeiculo').click(editarVeiculo);
    $('#btnExcluirVeiculo').click(excluirVeiculo);
    $('#btnLimparVeiculo').click(limparFormularioVeiculo);
    $('#btnFecharVeiculo').click(function(){
        try {
            if (window.parent && window.parent !== window) {
                window.parent.postMessage({ type: 'close-subtab', id: 'aba-veiculos' }, '*');
            }
        } catch(e) {}
    });

    // Evento do botão pesquisar
    $('#btnPesquisarVeiculo').off('click').on('click', function(e) {
        if (e && typeof e.preventDefault === 'function') e.preventDefault();
        pesquisarVeiculos();
    });

    // Botão Limpar Pesquisa e Filtros (recolhe a tabela e volta ao estado limpo sem F5)
    $('#btnLimparPesquisaVeiculo').click(limparPesquisaEFiltros);

    // Evento para pesquisa ao pressionar Enter no campo de pesquisa
    $('#termoPesquisaVeiculo').on('keypress', function(e) {
        if (e.which === 13) {
            pesquisarVeiculos();
        }
    });

    // Evento para selecionar veículo da tabela
    $(document).on('click', '.btn-selecionar-veiculo', function() {
        const id = $(this).data('id');
        if (id) {
            carregarDadosVeiculo(id);
            $('html, body').animate({
                scrollTop: $('#formVeiculo').offset().top - 90
            }, 300);
            const $cardForm = $('#formVeiculo').closest('.card');
            if ($cardForm.length) {
                $cardForm.addClass('border-primary shadow');
                setTimeout(() => {
                    $cardForm.removeClass('border-primary shadow');
                }, 1800);
            }
        }
    });

    // Clique nas Pílulas Rápidas de Status na tela principal
    $(document).on('click', '.btn-filtro-status-aba', function(e) {
        e.preventDefault();
        const status = $(this).data('status') || 'TODOS';
        ativarFiltroStatus(status);
    });

    // Evento de confirmação de exclusão
    $('#btnConfirmarExclusaoVeiculo').click(confirmarExclusaoVeiculo);

    // === EVENTOS PARA A NOVA ABA DE CONTROLE ===

    // Quando a aba de controle for mostrada
    $('a[href="#controle-veiculo"]').on('shown.bs.tab', function() {
        carregarControleVeiculos();
    });

    // Botão filtrar — agora aceita status
    $('#btnFiltrarVeiculos').click(function() {
        const dataInicio = $('#filtroDataInicioVeiculo').val();
        const dataFim = $('#filtroDataFimVeiculo').val();
        const status = $('#filtroStatusVeiculo').val();
        carregarControleVeiculos(dataInicio, dataFim, status);
    });

    // === BOTÕES DE EXPORTAÇÃO — CONTROLE ===
    $('#btnExportarExcelVeiculo').click(function () {
        const dataInicio = $('#filtroDataInicioVeiculo').val();
        const dataFim = $('#filtroDataFimVeiculo').val();
        const status = $('#filtroStatusVeiculo').val();
        let url = rotasVeiculo.exportarExcel;
        const params = new URLSearchParams();
        if (dataInicio) params.append('data_inicio', dataInicio);
        if (dataFim) params.append('data_fim', dataFim);
        if (status) params.append('status', status);
        if ([...params].length) url += '?' + params.toString();
        window.location.href = url;
    });

    $('#btnExportarPdfVeiculo').click(function () {
        const dataInicio = $('#filtroDataInicioVeiculo').val();
        const dataFim = $('#filtroDataFimVeiculo').val();
        const status = $('#filtroStatusVeiculo').val();
        let url = rotasVeiculo.exportarPdf;
        const params = new URLSearchParams();
        if (dataInicio) params.append('data_inicio', dataInicio);
        if (dataFim) params.append('data_fim', dataFim);
        if (status) params.append('status', status);
        if ([...params].length) url += '?' + params.toString();
        window.location.href = url;
    });

    // === BOTÕES DE EXPORTAÇÃO — PESQUISA ===
    $('#btnExportarExcelPesquisaVeiculo, #btnExportarPdfPesquisaVeiculo').click(function () {
        const isPdf = $(this).attr('id').includes('Pdf');
        let url = isPdf ? rotasVeiculo.exportarPdf : rotasVeiculo.exportarExcel;
        const params = new URLSearchParams();
        if (statusFiltroAtual && statusFiltroAtual !== 'TODOS') {
            params.append('status', statusFiltroAtual);
        }
        const termo = $('#termoPesquisaVeiculo').val().trim();
        const filtro = $('#filtroVeiculo').val();
        if (termo) {
            params.append('filtro', filtro);
            params.append('termo', termo);
        }
        if ([...params].length) {
            url += (url.includes('?') ? '&' : '?') + params.toString();
        }
        window.location.href = url;
    });

    // Clique no Card de Resumo das Métricas (na aba Painel de Controle)
    // Redireciona direto para a tabela ampla da primeira aba, sem abrir modal!
    $(document).on('click', '.btn-ver-detalhes-status, .card-status-clicavel', function(e) {
        e.preventDefault();
        const status = $(this).data('status') || 'TODOS';

        // 1. Muda para a primeira aba (Cadastro & Pesquisa)
        const subAbaBtn = document.querySelector('#subAbasVeiculo a[href="#dados-veiculo"]');
        if (subAbaBtn) {
            const tab = bootstrap.Tab.getOrCreateInstance(subAbaBtn);
            tab.show();
        }

        // 2. Aciona o filtro de status selecionado
        ativarFiltroStatus(status);

        // 3. Rola suavemente até o container da tabela ampla
        setTimeout(() => {
            const $card = $('#cardPesquisaVeiculo');
            if ($card.length) {
                $('html, body').animate({
                    scrollTop: $card.offset().top - 70
                }, 350);
            }
        }, 150);
    });

    // === carregarControleVeiculos atualizado para suportar status ===
    function carregarControleVeiculosComStatus(dataInicio, dataFim, status) {
        const $corpoTabela = $('#corpoTabelaControleVeiculo').html('<tr><td colspan="4" class="text-center">Carregando...</td></tr>');
        const dados = {};
        if (dataInicio) dados.data_inicio = dataInicio;
        if (dataFim) dados.data_fim = dataFim;
        $.ajax({
            url: rotasVeiculo.controleStatus,
            method: 'GET',
            data: dados,
            success: function (response) {
                if (response.success && response.data) {
                    let filtrados = response.data;
                    if (status) filtrados = filtrados.filter(v => (v.status || 'OUTROS') === status);
                    processarDadosControle(filtrados);
                } else {
                    $corpoTabela.html('<tr><td colspan="4" class="text-center">Nenhum veículo encontrado</td></tr>');
                }
            },
            error: function () {
                $corpoTabela.html('<tr><td colspan="4" class="text-center">Erro ao carregar</td></tr>');
            }
        });
    }
    carregarControleVeiculos = carregarControleVeiculosComStatus;

    // === INICIALIZAÇÃO AUTOMÁTICA ===
    function inicializarVeiculo() {
        // ✅ CORREÇÃO: Preencher data atual no formato correto (DD/MM/AAAA)
        const dataAtual = new Date();
        const dia = String(dataAtual.getDate()).padStart(2, '0');
        const mes = String(dataAtual.getMonth() + 1).padStart(2, '0');
        const ano = dataAtual.getFullYear();
        const dataFormatada = `${dia}/${mes}/${ano}`;

        $('#inputDataVeiculo').val(dataFormatada);

        // Inicializar Flatpickr no campo data (igual ao administrativo)
        var localeCfg = (window.flatpickr && flatpickr.l10ns && flatpickr.l10ns.pt) ? flatpickr.l10ns.pt : 'default';
        flatpickr("#inputDataVeiculo", {
            dateFormat: "d/m/Y",
            allowInput: true,
            locale: localeCfg
        });

        // Desabilitar botões inicialmente
        $('#btnEditarVeiculo, #btnExcluirVeiculo').prop('disabled', true);

        // Deixar filtros de data vazios inicialmente        // Redefinir datas de pesquisa ao iniciar
        $('#filtroDataInicioVeiculo').val('');
        $('#filtroDataFimVeiculo').val('');

        // Aplicar máscara no campo Processo/SEI
        if ($.fn.mask) {
            $('#inputSeiVeiculo').mask('0000000000.000000/0000-00');
        }

        // ✅ CARREGAR ÚLTIMOS VEÍCULOS AUTOMATICAMENTE AO INICIAR
        // carregarUltimosVeiculos(); // Removido para otimizar carregamento inicial

        // Configurar comunicação entre abas
        configurarComunicacaoEntreAbas();

        // ✅ Carrega contadores das métricas e taxa de restituição nas pílulas
        carregarControleVeiculos();

        // ✅ NOVO: Ouvir veículos extraídos pela IA
        $(document).on('veiculosExtraidosIA', function (event, lista) {
            console.log('🤖 Módulo Veículo recebeu objetos da IA:', lista);
            veiculosPendentesIA = lista;
            indiceIAPendenteVeiculo = 0;
            if (veiculosPendentesIA.length > 0) {
                preencherComObjetoIAVeiculo(veiculosPendentesIA[0]);
                mostrarAvisoIAVeiculo();
            }
        });

        // ✅ NOVO: Lógica Centralizada usando o CoreExtractor (IA e Nativo)
        if (typeof CoreExtractor !== 'undefined') {
            new CoreExtractor({
                suffix: 'Veiculo',
                extractUrl: rotasVeiculo.importarBoeTexto || '/veiculo/importar-boe-texto',
                extractUrlIA: '/prompt/extrair-ia', // Usa a IA padrão
                onSuccess: function(response, motor) {
                    if (response.success && response.dados) {
                        const dados = response.dados;
                        window.pendenteIA_Geral = { boe: dados.boe, ip: dados.ip, data: dados.data };
                        
                        // O motor IA pode retornar 'veiculos_detalhes' ou 'veiculos', unificamos aqui:
                        let veiculosList = dados.veiculos || dados.veiculos_detalhes || [];
                        
                        if (veiculosList && veiculosList.length > 0) {
                            if (veiculosList.length === 1) {
                                // APENAS UM VEÍCULO DETECTADO - Tentar preencher direto
                                if (dados.boe) {
                                    $.ajax({
                                        url: rotasVeiculo.pesquisar,
                                        method: "GET",
                                        data: { filtro: "boe", termo: dados.boe },
                                        success: function(pesqResp) {
                                            $('#modalImportarVeiculo').modal('hide');
                                            
                                            let placaLocal = veiculosList[0].placa ? veiculosList[0].placa.replace(/[^a-zA-Z0-9]/g, '').toUpperCase() : '';
                                            let chassiLocal = veiculosList[0].chassi ? veiculosList[0].chassi.replace(/[^a-zA-Z0-9]/g, '').toUpperCase() : '';
                                            let specLocal = ((veiculosList[0].marca_modelo || '') + ' ' + (veiculosList[0].cor || '')).replace(/[^a-zA-Z0-9]/g, '').toUpperCase();
                                            
                                            let jaExisteExato = false;
                                            let jaExisteSimilar = false;
                                            let itensDB = (pesqResp.success && pesqResp.data) ? pesqResp.data : [];
                                            
                                            for (let dbItem of itensDB) {
                                                let dbPlaca = dbItem.placa ? dbItem.placa.replace(/[^a-zA-Z0-9]/g, '').toUpperCase() : '';
                                                let dbChassi = dbItem.chassi ? dbItem.chassi.replace(/[^a-zA-Z0-9]/g, '').toUpperCase() : '';
                                                
                                                if ((placaLocal && placaLocal !== 'SPLACA' && dbPlaca === placaLocal) || 
                                                    (chassiLocal && chassiLocal !== 'SCHASSI' && dbChassi === chassiLocal)) {
                                                    jaExisteExato = true;
                                                    break;
                                                }
                                                
                                                if ((!placaLocal || placaLocal === 'SPLACA') && (!dbPlaca || dbPlaca === 'SPLACA') && 
                                                    (!chassiLocal || chassiLocal === 'SCHASSI') && (!dbChassi || dbChassi === 'SCHASSI')) {
                                                    let dbSpec = (dbItem.veiculo || '').replace(/[^a-zA-Z0-9]/g, '').toUpperCase();
                                                    if (specLocal && dbSpec && (dbSpec.includes(specLocal) || specLocal.includes(dbSpec))) {
                                                        jaExisteSimilar = true;
                                                    }
                                                }
                                            }
                                            
                                            if (jaExisteExato) {
                                                window.mostrarErro(`Atenção: Preenchimento automático bloqueado! Este veículo (Placa/Chassi) já foi salvo neste Boletim.`);
                                            } else {
                                                preencherComObjetoIAVeiculo(veiculosList[0]);
                                                if (jaExisteSimilar) {
                                                    window.mostrarAviso ? window.mostrarAviso(`⚠️ Atenção: Um veículo "similar" sem placa/chassi já consta neste BOE. Verifique se não é repetição.`) : window.mostrarErro(`⚠️ Atenção: Um veículo "similar" sem placa/chassi já consta neste BOE. Verifique se não é repetição.`);
                                                } else {
                                                    window.mostrarSucesso(`Extração concluída via ${motor.toUpperCase()}! 1 veículo detectado e preenchido no formulário.`);
                                                }
                                            }
                                        },
                                        error: function() {
                                            $('#modalImportarVeiculo').modal('hide');
                                            preencherComObjetoIAVeiculo(veiculosList[0]);
                                            window.mostrarSucesso(`Extração concluída via ${motor.toUpperCase()}! 1 veículo detectado.`);
                                        }
                                    });
                                } else {
                                    $('#modalImportarVeiculo').modal('hide');
                                    preencherComObjetoIAVeiculo(veiculosList[0]);
                                    window.mostrarSucesso(`Extração concluída via ${motor.toUpperCase()}! 1 veículo detectado e preenchido.`);
                                }
                            } else {
                                // MÚLTIPLOS VEÍCULOS - BATCH IMPORT MODAL
                                $('#modalImportarVeiculo').modal('hide');
                                if (dados.boe) {
                                    $.ajax({
                                        url: rotasVeiculo.pesquisar,
                                        method: "GET",
                                        data: { filtro: "boe", termo: dados.boe },
                                        success: function(pesqResp) {
                                            abrirModalRevisaoMultiplosVeiculos(veiculosList, (pesqResp.success && pesqResp.data) ? pesqResp.data : []);
                                        },
                                        error: function() {
                                            abrirModalRevisaoMultiplosVeiculos(veiculosList, []);
                                        }
                                    });
                                } else {
                                    abrirModalRevisaoMultiplosVeiculos(veiculosList, []);
                                }
                            }
                        } else {
                            window.mostrarSucesso('Extração concluída. NENHUM veículo foi detectado no documento.');
                            $('#modalImportarVeiculo').modal('hide');
                        }
                    } else {
                        window.mostrarErro(response.message || 'Erro na resposta do servidor.');
                    }
                    
                    // Limpar o textarea após o sucesso da extração
                    $('#textoBoeVeiculo').val('');
                }
            });
        } else {
            console.error('CoreExtractor não está carregado! Verifique a importação no Blade.');
        }

        // =========================================================================
        // NOVO: MODAL DE BATCH IMPORT (LOTES) 
        // Em vez de "salvar 1, clicar próximo", mostra todos de uma vez
        // =========================================================================
        function abrirModalRevisaoMultiplosVeiculos(veiculosList, itensDB = []) {
            // Limpa modais defasados
            $('#modalRevisaoMultiplosVeiculos').remove();
            
            let gridHtml = veiculosList.map((v, i) => {
                let descOriginal = (v.marca_modelo || 'Veículo Não Especificado') + (v.cor ? ' - COR: ' + v.cor.toUpperCase() : '');
                let desc = descOriginal;
                let proprietario = v.proprietario || 'N/A';
                let placa = v.placa || 'S/Placa';
                let chassi = v.chassi || '<span class="text-muted fst-italic">Não Extraído</span>';
                let status = v.status || 'APREENDIDO';
                
                // Precisamos escapar aspas pro onclick JS
                let jsonStr = JSON.stringify(v).replace(/"/g, '&quot;');
                
                let placaLimpa = placa.replace(/[^a-zA-Z0-9]/g, '').toUpperCase();
                let chassiLimpo = chassi.replace(/[^a-zA-Z0-9]/g, '').toUpperCase();
                let specLimpa = descOriginal.replace(/[^a-zA-Z0-9]/g, '').toUpperCase();
                
                let isDuplicadoExato = false;
                let isDuplicadoSimilar = false;
                
                for (let dbItem of itensDB) {
                    let dbPlaca = dbItem.placa ? dbItem.placa.replace(/[^a-zA-Z0-9]/g, '').toUpperCase() : '';
                    let dbChassi = dbItem.chassi ? dbItem.chassi.replace(/[^a-zA-Z0-9]/g, '').toUpperCase() : '';
                    
                    let matchPlaca = placaLimpa && placaLimpa !== 'SPLACA' && dbPlaca === placaLimpa;
                    let matchChassi = chassiLimpo && chassiLimpo !== 'NOEXTRAIDO' && chassiLimpo !== 'SCHASSI' && dbChassi === chassiLimpo;
                    
                    if (matchPlaca || matchChassi) {
                        isDuplicadoExato = true;
                        break;
                    }
                    
                    let placaAusente = (!placaLimpa || placaLimpa === 'SPLACA') && (!dbPlaca || dbPlaca === 'SPLACA');
                    let chassiAusente = (!chassiLimpo || chassiLimpo === 'NOEXTRAIDO' || chassiLimpo === 'SCHASSI') && (!dbChassi || dbChassi === 'SCHASSI' || dbChassi === 'NOEXTRAIDO');
                    
                    if (placaAusente && chassiAusente) {
                        let dbSpec = (dbItem.veiculo || '').replace(/[^a-zA-Z0-9]/g, '').toUpperCase();
                        if (specLimpa && dbSpec && (dbSpec.includes(specLimpa) || specLimpa.includes(dbSpec))) {
                            isDuplicadoSimilar = true;
                        }
                    }
                }
                
                let btnHtml = '';
                let rowClass = '';

                if (isDuplicadoExato) {
                    rowClass = 'table-secondary opacity-75';
                    btnHtml = `<span class="badge bg-secondary border border-secondary shadow-sm py-2 px-3 fw-bold w-100" title="Veículo já atrelado a este boletim no seu sistema."><i class="bi bi-shield-check me-1"></i> Já Existe (Omitido)</span>`;
                } else if (isDuplicadoSimilar) {
                    rowClass = 'table-warning';
                    btnHtml = `
                        <span class="d-block mb-1 text-danger fw-bold" style="font-size:0.75rem;"><i class="bi bi-exclamation-triangle-fill"></i> Similar no BD</span>
                        <button type="button" class="btn btn-sm btn-warning text-dark border-dark fw-bold shadow-sm w-100 btn-lote-salvar" onclick="window.salvarVeiculoEmLote(this, ${i}, '${jsonStr}')">
                            <i class="bi bi-cloud-upload me-1"></i> Importar Mesmo Assim
                        </button>
                        <span class="lote-status text-success fw-bold d-none fs-6"><i class="bi bi-check-circle-fill"></i> Salvo!</span>
                    `;
                } else {
                    btnHtml = `
                        <button type="button" class="btn btn-sm btn-success fw-bold shadow-sm w-100 btn-lote-salvar" onclick="window.salvarVeiculoEmLote(this, ${i}, '${jsonStr}')">
                            <i class="bi bi-cloud-upload me-1"></i> Importar
                        </button>
                        <span class="lote-status text-success fw-bold d-none fs-6"><i class="bi bi-check-circle-fill"></i> Salvo!</span>
                    `;
                }
                
                return `
                    <tr id="linhaVtr_${i}" class="${rowClass}">
                        <td class="align-middle fw-bold text-center">${placa}</td>
                        <td class="align-middle text-wrap" style="max-width:250px;">${desc}</td>
                        <td class="align-middle"><code>${chassi}</code></td>
                        <td class="align-middle text-center"><span class="badge bg-warning text-dark">${status}</span></td>
                        <td class="align-middle">${proprietario}</td>
                        <td class="align-middle text-center" style="min-width: 170px;">
                            ${btnHtml}
                        </td>
                    </tr>
                `;
            }).join("");

            const modalHtml = `
                <div class="modal fade" id="modalRevisaoMultiplosVeiculos" tabindex="-1" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
                    <!-- Trocado para modal-xl para acomodar novas colunas com folga -->
                    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
                        <div class="modal-content border-0 shadow-lg rounded-4" style="overflow: hidden;">
                            <div class="modal-header bg-primary text-white border-0 py-3 d-flex justify-content-between align-items-center" style="cursor: move;" title="Clique e arraste para mover a janela">
                                <h5 class="modal-title fw-bold mb-0"><i class="bi bi-car-front-fill me-2"></i> ${veiculosList.length} Veículos Encontrados no BOE</h5>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body p-4 bg-light">
                                <div class="alert alert-info border-0 shadow-sm d-flex align-items-center mb-3">
                                    <i class="bi bi-info-circle-fill fs-4 me-3 text-info"></i>
                                    <div>O sistema de inspeção encontrou múltiplos veículos no boletim. Para evitar retrabalho de digitação manual, você pode **revisar** e pular de forma seletiva, salvar de uma só vez apertando o botão [Importar] em apenas cada linha que desejar incluir no registro da apreensão.</div>
                                </div>
                                <div class="table-responsive bg-white rounded-3 shadow-sm border">
                                    <table class="table table-hover align-middle mb-0">
                                        <thead class="table-light text-secondary">
                                            <tr>
                                                <th class="text-center">Placa</th>
                                                <th>Descrição</th>
                                                <th>Chassi</th>
                                                <th class="text-center">Status</th>
                                                <th>Envolvido/Proprietário</th>
                                                <th class="text-center">Confirmar Registro</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            ${gridHtml}
                                        </tbody>
                                        <tfoot class="border-top-0">
                                            <tr><td colspan="6" class="text-center bg-light py-2"><small class="text-muted">Ações são enviadas para o banco de dados imedia e individualmente.</small></td></tr>
                                        </tfoot>
                                    </table>
                                </div>
                            </div>
                            <div class="modal-footer border-0 bg-white justify-content-center">
                                <button type="button" class="btn btn-primary px-5 rounded-pill shadow-sm fw-bold" data-bs-dismiss="modal" onclick="limparFormularioVeiculo()">Finalizar e Fechar Tela de Lote</button>
                            </div>
                        </div>
                    </div>
                </div>
            `;

            $('body').append(modalHtml);
            const modalEl = document.getElementById('modalRevisaoMultiplosVeiculos');
            const modal = new bootstrap.Modal(modalEl, { backdrop: 'static', keyboard: false, focus: true });
            modal.show();

            // Ativar jQuery UI Draggable no modal dialog usando o cabeçalho como alça
            if (typeof $.ui !== 'undefined' && $.isFunction($.fn.draggable)) {
                try {
                    $(modalEl).find('.modal-dialog').draggable({
                        handle: ".modal-header",
                        cursor: "move"
                    });
                } catch(e) {
                    console.log("Draggable ignorado. JQueryUI não detectado corretamente no form.");
                }
            }
        }

        // Função Disparada por CADA Linha da Tabela do Novo Modal de Lotes
        window.salvarVeiculoEmLote = function(btnElement, indexLinha, objJsonStr) {
            const obj = JSON.parse(objJsonStr);
            console.log('📦 Solicitado salvar LOTE:', obj);

            // Resgata o BOE global
            const boeIA = obj.boe || (window.pendenteIA_Geral ? window.pendenteIA_Geral.boe : '');
            const dataIA = obj.data || (window.pendenteIA_Geral ? window.pendenteIA_Geral.data : '');
            const ipIA = obj.ip || (window.pendenteIA_Geral ? window.pendenteIA_Geral.ip : '');

            let dataFormatada = dataIA;
            if (dataFormatada && dataFormatada.includes(' ')) dataFormatada = dataFormatada.split(' ')[0];

            const formAutoData = new FormData();
            formAutoData.append('_token', $('meta[name="csrf-token"]').attr('content'));
            // Usar data default se a IA errar ou se o Python não trouxe Data
            formAutoData.append('data', dataFormatada || $('#inputDataVeiculo').val() || ''); 
            formAutoData.append('ip', ipIA || '');
            formAutoData.append('boe', boeIA || '');
            formAutoData.append('pessoa', obj.proprietario || '');
            
            const specAtual = obj.marca_modelo || '';
            const descCor = obj.cor ? ' - COR: ' + obj.cor.toUpperCase() : '';
            formAutoData.append('veiculo', specAtual + descCor);
            
            formAutoData.append('placa', obj.placa || '');
            formAutoData.append('chassi', obj.chassi || '');
            formAutoData.append('sei', '');
            formAutoData.append('status', 'APREENDIDO');

            const $btn = $(btnElement);
            $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Acessando BD...');

            $.ajax({
                url: rotasVeiculo.salvar,
                method: "POST",
                data: formAutoData,
                processData: false,
                contentType: false,
                success: function(response) {
                    if (response.success) {
                        // Linha Sucesso Visual
                        $btn.addClass('d-none');
                        $btn.siblings('.lote-status').removeClass('d-none');
                        $('#linhaVtr_' + indexLinha).addClass('table-success');
                        
                        setTimeout(function() {
                            if (boeIA) {
                                $('#filtroVeiculo').val('boe');
                                $('#termoPesquisaVeiculo').val(boeIA);
                                pesquisarVeiculos('TODOS');
                            }
                        }, 300);
                    } else {
                        window.mostrarErro(response.message || 'Falha ao salvar linha do Lote.');
                        $btn.prop('disabled', false).html('<i class="bi bi-cloud-upload me-1"></i> Falhou. Tentar Novamente');
                    }
                },
                error: function(xhr) {
                    let msg = 'Erro ao processar linha do Lote no Backend.';
                    if (xhr.responseJSON && xhr.responseJSON.message) msg = xhr.responseJSON.message;
                    // Custom fallback para regra única de data/validação
                    if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                        msg = Object.values(xhr.responseJSON.errors).flat().join('<br>');
                    }
                    window.mostrarErro("LOTE FALHOU: " + msg);
                    $btn.prop('disabled', false).html('<i class="bi bi-cloud-upload me-1"></i> Tentar Novamente');
                }
            });
        };

        // =========================================================================
        // REUTILIZAR BOE JÁ PROCESSADO
        // =========================================================================
        $('#btnBuscarBoeExtraidoVeiculo').off('click').on('click', function () {
            const boe = $('#inputBoeBuscarVeiculo').val().trim();
            const $btn = $(this);
            const $fb = $('#buscarBoeFeedbackVeiculo');

            if (!boe) {
                $fb.html('<span class="text-warning"><i class="bi bi-exclamation-triangle me-1"></i>Digite o número do BOE.</span>');
                return;
            }

            $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span>Buscando...');
            $fb.html('<span class="text-muted"><i class="bi bi-hourglass-split me-1"></i>Consultando dados já extraídos...</span>');

            $.ajax({
                url: '/boe/dados-extraidos/' + encodeURIComponent(boe),
                method: 'GET',
                success: function (resp) {
                    if (resp && resp.success && resp.dados && resp.dados.veiculos && resp.dados.veiculos.length > 0) {
                        $fb.html('<span class="text-success"><i class="bi bi-check-circle me-1"></i>Dados encontrados! Carregando...</span>');
                        
                        setTimeout(() => {
                            $('#modalImportarVeiculo').modal('hide');
                            $btn.prop('disabled', false).html('<i class="bi bi-search me-1"></i> Buscar');
                            $fb.empty();
                            
                            const veiculosList = resp.dados.veiculos;
                            
                            // Adicionar metadados gerais do BOE aos objetos
                            veiculosList.forEach(v => {
                                v.boe = resp.dados.boe;
                                v.ip = resp.dados.ip;
                                v.data = resp.dados.data;
                            });

                            if (veiculosList.length > 1) {
                                // Multiplos veiculos - usar Batch Import
                                $.ajax({
                                    url: rotasVeiculo.pesquisar,
                                    method: "GET",
                                    data: { filtro: "boe", termo: resp.dados.boe },
                                    success: function(pesqResp) {
                                        abrirModalRevisaoMultiplosVeiculos(veiculosList, (pesqResp.success && pesqResp.data) ? pesqResp.data : []);
                                    },
                                    error: function() {
                                        abrirModalRevisaoMultiplosVeiculos(veiculosList, []);
                                    }
                                });
                            } else {
                                // Apenas 1 veiculo - preencher direto
                                preencherComObjetoIAVeiculo(veiculosList[0]);
                                window.mostrarSucesso(`Extração carregada! 1 veículo detectado.`);
                            }
                        }, 500);
                    } else {
                        $fb.html('<span class="text-danger"><i class="bi bi-x-circle me-1"></i>Nenhum veículo encontrado neste BOE.</span>');
                        $btn.prop('disabled', false).html('<i class="bi bi-search me-1"></i> Buscar');
                    }
                },
                error: function (xhr) {
                    const msg = (xhr.responseJSON && xhr.responseJSON.message) || 'Este BOE ainda não foi extraído.';
                    $fb.html('<span class="text-danger"><i class="bi bi-x-circle me-1"></i>' + msg + '</span>');
                    $btn.prop('disabled', false).html('<i class="bi bi-search me-1"></i> Buscar');
                }
            });
        });

        // Mantém apenas a função antiga para preencher form simples (1 veículo)
        function preencherComObjetoIAVeiculo(obj) {
            console.log('📝 Preenchendo formulário de veículo ÚNICO:', obj);
            
            const boeIA = obj.boe || (window.pendenteIA_Geral ? window.pendenteIA_Geral.boe : '');
            const dataIA = obj.data || (window.pendenteIA_Geral ? window.pendenteIA_Geral.data : '');
            const ipIA = obj.ip || (window.pendenteIA_Geral ? window.pendenteIA_Geral.ip : '');

            if (boeIA) $('#inputBoeVeiculo').val(boeIA);
            
            if (dataIA) {
                let dataFormatada = dataIA;
                if (dataFormatada.includes(' ')) dataFormatada = dataFormatada.split(' ')[0];
                if (!dataFormatada.includes(':')) {
                    $('#inputDataVeiculo').val(dataFormatada);
                }
            }

            if (ipIA) $('#inputIpVeiculo').val(ipIA);

            if (obj.marca_modelo) $('#inputVeiculoVeiculo').val(obj.marca_modelo);
            if (obj.placa) $('#inputPlacaVeiculo').val(obj.placa);
            if (obj.chassi) $('#inputChassiVeiculo').val(obj.chassi);
            if (obj.cor) {
                const specAtual = $('#inputVeiculoVeiculo').val();
                if (!specAtual.includes(obj.cor.toUpperCase())) {
                    $('#inputVeiculoVeiculo').val(specAtual + ' - COR: ' + obj.cor.toUpperCase());
                }
            }
            if (obj.proprietario) $('#inputPessoaVeiculo').val(obj.proprietario);
            $('#inputSeiVeiculo').val('');            
            $('#inputStatusVeiculo').val('APREENDIDO');
            
            $('#inputVeiculoVeiculo, #inputPlacaVeiculo, #inputChassiVeiculo, #inputPessoaVeiculo').addClass('is-valid');
            setTimeout(() => {
                $('#inputVeiculoVeiculo, #inputPlacaVeiculo, #inputChassiVeiculo, #inputPessoaVeiculo').removeClass('is-valid');
            }, 3000);
        }

        // =========================================================================
        // ⚡ PUXAR DADOS E VEÍCULOS DO BOE AUTOMATICAMENTE (1 CLIQUE / DIRETO)
        // =========================================================================
        window.veiculosPendentesMultiplos = [];
        window.boeAtualMultiplo = '';

        function puxarDadosBoeInteligente(boe) {
            boe = (boe || $('#inputBoeVeiculo').val() || '').trim();
            if (!boe) {
                window.mostrarErro ? window.mostrarErro('Informe o número do BOE para puxar os dados.') : alert('Informe o número do BOE.');
                return;
            }

            const $btn = $('#btnPuxarBoeVeiculo');
            const originalHtml = $btn.html();
            $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span> Puxando...');

            const url = (rotasVeiculo.puxarDadosBoe || '/veiculo/puxar-dados-boe') + '/' + encodeURIComponent(boe);

            $.ajax({
                url: url,
                method: 'GET',
                success: function (response) {
                    $btn.prop('disabled', false).html(originalHtml);

                    if (!response.success || !response.dados) {
                        if (typeof window.mostrarAviso === 'function') {
                            window.mostrarAviso('Nenhum dado pré-extraído encontrado para este BOE. Use as opções avançadas.');
                        } else if (typeof mostrarModalErro === 'function') {
                            mostrarModalErro('Nenhum dado pré-extraído encontrado para este BOE.');
                        }
                        return;
                    }

                    const dados = response.dados;

                    // Preencher BOE, IP e Data
                    if (dados.boe) $('#inputBoeVeiculo').val(dados.boe);
                    if (dados.ip && !$('#inputIpVeiculo').val()) $('#inputIpVeiculo').val(dados.ip);
                    if (dados.data_formatada && !$('#inputDataVeiculo').val()) {
                        $('#inputDataVeiculo').val(dados.data_formatada);
                        if (document.querySelector('#inputDataVeiculo') && document.querySelector('#inputDataVeiculo')._flatpickr) {
                            document.querySelector('#inputDataVeiculo')._flatpickr.setDate(dados.data_formatada);
                        }
                    }

                    const veiculos = dados.veiculos || [];
                    window.boeAtualMultiplo = dados.boe;

                    if (veiculos.length === 0) {
                        if (dados.pessoas && dados.pessoas.length > 0 && !$('#inputPessoaVeiculo').val()) {
                            $('#inputPessoaVeiculo').val(dados.pessoas[0]);
                        }
                        if (typeof window.mostrarSucesso === 'function') {
                            window.mostrarSucesso('Dados do procedimento importados! (Nenhum veículo catalogado no BOE)');
                        } else if (typeof mostrarModalSucesso === 'function') {
                            mostrarModalSucesso('Dados do procedimento importados! (Nenhum veículo catalogado no BOE)');
                        }
                        return;
                    }

                    if (veiculos.length === 1) {
                        // 1 VEÍCULO DETECTADO - APLICA DIRETO
                        aplicarVeiculoNoFormulario(veiculos[0], dados.boe, dados.ip, dados.data_formatada);
                        $('#bannerVeiculoPendente').hide();
                        if (typeof window.mostrarSucesso === 'function') {
                            window.mostrarSucesso('Veículo e dados do procedimento carregados com sucesso!');
                        } else if (typeof mostrarModalSucesso === 'function') {
                            mostrarModalSucesso('Veículo e dados do procedimento carregados com sucesso!');
                        }
                    } else {
                        // MÚLTIPLOS VEÍCULOS (2 OU MAIS)
                        window.veiculosPendentesMultiplos = veiculos;
                        exibirModalSeletorMultiplos(veiculos, dados.boe, dados.ip, dados.data_formatada);
                    }
                },
                error: function (xhr) {
                    $btn.prop('disabled', false).html(originalHtml);
                    const msg = (xhr.responseJSON && xhr.responseJSON.message) || 'BOE não encontrado na base ou ainda não processado.';
                    if (typeof window.mostrarAviso === 'function') {
                        window.mostrarAviso('ℹ️ ' + msg + ' Clique no botão de engrenagem para colar o texto ou consultar no Infopol.');
                    } else if (typeof mostrarModalErro === 'function') {
                        mostrarModalErro('ℹ️ ' + msg);
                    }
                }
            });
        }

        function aplicarVeiculoNoFormulario(veic, boe, ip, dataFormatada) {
            if (boe) $('#inputBoeVeiculo').val(boe);
            if (ip && !$('#inputIpVeiculo').val()) $('#inputIpVeiculo').val(ip);
            if (dataFormatada && !$('#inputDataVeiculo').val()) {
                $('#inputDataVeiculo').val(dataFormatada);
                if (document.querySelector('#inputDataVeiculo') && document.querySelector('#inputDataVeiculo')._flatpickr) {
                    document.querySelector('#inputDataVeiculo')._flatpickr.setDate(dataFormatada);
                }
            }

            $('#inputVeiculoVeiculo').val(veic.veiculo || veic.marca_modelo || '');
            $('#inputPlacaVeiculo').val(veic.placa || '');
            $('#inputChassiVeiculo').val(veic.chassi || '');
            if (veic.pessoa) $('#inputPessoaVeiculo').val(veic.pessoa);
            if (!$('#inputStatusVeiculo').val()) $('#inputStatusVeiculo').val('APREENDIDO');

            $('#btnAcoesDocumentosVeiculo').prop('disabled', false);

            $('#inputVeiculoVeiculo, #inputPlacaVeiculo, #inputChassiVeiculo, #inputPessoaVeiculo').addClass('is-valid');
            setTimeout(() => {
                $('#inputVeiculoVeiculo, #inputPlacaVeiculo, #inputChassiVeiculo, #inputPessoaVeiculo').removeClass('is-valid');
            }, 3000);
        }

        function exibirModalSeletorMultiplos(veiculos, boe, ip, dataFormatada) {
            const $lista = $('#listaCardsMultiplosVeiculos');
            $lista.empty();

            $('#subtituloModalMultiplosVeiculos').text(`Foram encontrados ${veiculos.length} veículos no BOE ${boe}.`);

            veiculos.forEach((v, idx) => {
                const desc = v.veiculo || v.marca_modelo || `Veículo #${idx + 1}`;
                const isMoto = /MOTO|HONDA|YAMAHA|BIZ|FAN|TITAN|POP|XRE|FAZER|CROSSER/i.test(desc);
                const icone = isMoto ? 'bi-bicycle' : 'bi-car-front-fill';

                const placaBadge = v.placa ? `<span class="badge bg-primary px-2 py-1"><i class="bi bi-card-heading me-1"></i>${v.placa}</span>` : `<span class="badge bg-secondary px-2 py-1">SEM PLACA</span>`;
                const chassiBadge = v.chassi ? `<span class="badge bg-light text-dark border px-2 py-1 font-monospace" style="font-size: 0.75rem;"><i class="bi bi-upc-scan me-1"></i>${v.chassi}</span>` : '';
                const corBadge = v.cor ? `<span class="badge bg-light text-secondary border px-2 py-1"><i class="bi bi-palette me-1"></i>COR: ${v.cor}</span>` : '';

                const cardHtml = `
                    <div class="col-md-6">
                        <div class="card h-100 border shadow-sm rounded-3">
                            <div class="card-header bg-white py-2 px-3 border-bottom d-flex align-items-center justify-content-between">
                                <div class="d-flex align-items-center gap-2">
                                    <i class="bi ${icone} text-primary fs-5"></i>
                                    <span class="fw-bold text-dark text-truncate" style="max-width: 180px;">Veículo #${idx + 1}</span>
                                </div>
                                ${placaBadge}
                            </div>
                            <div class="card-body p-3">
                                <h6 class="fw-bold text-dark mb-2">${desc}</h6>
                                <div class="d-flex flex-wrap gap-1 mb-2">
                                    ${chassiBadge}
                                    ${corBadge}
                                </div>
                                <div class="small text-muted mb-3">
                                    <i class="bi bi-person me-1"></i><strong>Envolvido:</strong> ${v.pessoa || 'Não especificado'}
                                </div>
                                <button type="button" class="btn btn-primary btn-sm w-100 fw-semibold btn-selecionar-veiculo-multiplo" data-idx="${idx}">
                                    <i class="bi bi-box-arrow-in-down me-1"></i> Carregar no Formulário
                                </button>
                            </div>
                        </div>
                    </div>
                `;
                $lista.append(cardHtml);
            });

            // Bind do clique nos cards
            $('.btn-selecionar-veiculo-multiplo').off('click').on('click', function () {
                const idx = parseInt($(this).data('idx'), 10);
                const selecionado = veiculos[idx];

                aplicarVeiculoNoFormulario(selecionado, boe, ip, dataFormatada);

                // Remove o selecionado da lista de pendentes
                window.veiculosPendentesMultiplos = veiculos.filter((_, i) => i !== idx);

                $('#modalSeletorMultiplosVeiculos').modal('hide');

                if (window.veiculosPendentesMultiplos.length > 0) {
                    const prox = window.veiculosPendentesMultiplos[0];
                    const proxDesc = prox.veiculo || prox.marca_modelo || 'Veículo';
                    const proxPlaca = prox.placa ? `(Placa: ${prox.placa})` : '';
                    $('#textoVeiculoPendente').text(`Veículo #${idx + 1} carregado! Resta(m) ${window.veiculosPendentesMultiplos.length} veículo(s) deste BOE.`);
                    $('#subtextoVeiculoPendente').text(`Próximo para cadastro: ${proxDesc} ${proxPlaca}`);
                    $('#bannerVeiculoPendente').fadeIn();
                } else {
                    $('#bannerVeiculoPendente').fadeOut();
                }

                if (typeof window.mostrarSucesso === 'function') {
                    window.mostrarSucesso(`Veículo #${idx + 1} carregado no formulário! Clique em "Salvar Veículo" para registrar.`);
                } else if (typeof mostrarModalSucesso === 'function') {
                    mostrarModalSucesso(`Veículo #${idx + 1} carregado no formulário! Clique em "Salvar Veículo" para registrar.`);
                }
            });

            $('#modalSeletorMultiplosVeiculos').modal('show');
        }

        // Botão para carregar o próximo veículo pendente
        $('#btnCarregarProximoVeiculo').off('click').on('click', function () {
            if (!window.veiculosPendentesMultiplos || window.veiculosPendentesMultiplos.length === 0) {
                $('#bannerVeiculoPendente').fadeOut();
                return;
            }

            const prox = window.veiculosPendentesMultiplos.shift();
            const boe = window.boeAtualMultiplo || $('#inputBoeVeiculo').val();
            const ip = $('#inputIpVeiculo').val();
            const dataVal = $('#inputDataVeiculo').val();

            // Limpa campos específicos do veículo mas preserva o vínculo
            $('#veiculo_id').val('');
            currentVeiculoId = null;
            $('#btnSalvarVeiculo').removeData('registro').prop('disabled', false);
            $('#btnEditarVeiculo').prop('disabled', true).addClass('btn-warning');
            $('#btnExcluirVeiculo').prop('disabled', true).addClass('btn-danger');

            aplicarVeiculoNoFormulario(prox, boe, ip, dataVal);

            if (window.veiculosPendentesMultiplos.length > 0) {
                const seguinte = window.veiculosPendentesMultiplos[0];
                const segDesc = seguinte.veiculo || seguinte.marca_modelo || 'Veículo';
                const segPlaca = seguinte.placa ? `(Placa: ${seguinte.placa})` : '';
                $('#textoVeiculoPendente').text(`Próximo veículo carregado! Ainda resta(m) ${window.veiculosPendentesMultiplos.length} deste BOE.`);
                $('#subtextoVeiculoPendente').text(`A seguir: ${segDesc} ${segPlaca}`);
            } else {
                $('#bannerVeiculoPendente').fadeOut();
            }

            if (typeof window.mostrarSucesso === 'function') {
                window.mostrarSucesso('Próximo veículo carregado! Confirme os dados e clique em "Salvar Veículo".');
            } else if (typeof mostrarModalSucesso === 'function') {
                mostrarModalSucesso('Próximo veículo carregado! Confirme os dados e clique em "Salvar Veículo".');
            }
        });

        $('#btnDescartarPendentes').off('click').on('click', function () {
            window.veiculosPendentesMultiplos = [];
            $('#bannerVeiculoPendente').fadeOut();
        });

        // Eventos para o botão ⚡ Puxar e tecla Enter no BOE
        $('#btnPuxarBoeVeiculo').off('click').on('click', function () {
            puxarDadosBoeInteligente();
        });

        $('#inputBoeVeiculo').on('keypress', function (e) {
            if (e.which === 13) {
                e.preventDefault();
                puxarDadosBoeInteligente();
            }
        });

        // Sincronizar Agora com Apreensão do IP
        $('#btnForcarSincronizarApreensao').off('click').on('click', function () {
            const boe = ($('#inputBoeVeiculo').val() || '').trim();
            const veiculo = ($('#inputVeiculoVeiculo').val() || '').trim();
            const placa = ($('#inputPlacaVeiculo').val() || '').trim();
            const chassi = ($('#inputChassiVeiculo').val() || '').trim();

            if (!boe) {
                if (typeof window.mostrarErro === 'function') window.mostrarErro('Informe o número do BOE antes de sincronizar.');
                return;
            }
            if (!veiculo && !placa) {
                if (typeof window.mostrarErro === 'function') window.mostrarErro('Preencha ao menos a descrição ou placa do veículo.');
                return;
            }

            const $btn = $(this);
            const orig = $btn.html();
            $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span> Gravando...');

            $.ajax({
                url: rotasVeiculo.sincronizarApreensao || '/veiculo/sincronizar-apreensao',
                method: 'POST',
                data: {
                    boe: boe,
                    veiculo: veiculo,
                    placa: placa,
                    chassi: chassi
                },
                success: function (resp) {
                    $btn.prop('disabled', false).html(orig);
                    if (resp.success) {
                        if (typeof window.mostrarSucesso === 'function') {
                            window.mostrarSucesso(resp.message || 'Apreensão do procedimento atualizada com sucesso!');
                        } else if (typeof mostrarModalSucesso === 'function') {
                            mostrarModalSucesso(resp.message || 'Apreensão do procedimento atualizada com sucesso!');
                        }
                    } else {
                        if (typeof window.mostrarAviso === 'function') window.mostrarAviso(resp.message);
                    }
                },
                error: function (xhr) {
                    $btn.prop('disabled', false).html(orig);
                    const msg = (xhr.responseJSON && xhr.responseJSON.message) || 'Erro ao sincronizar com o procedimento.';
                    if (typeof window.mostrarErro === 'function') window.mostrarErro(msg);
                }
            });
        });

        // =========================================================================
        // 📄 GERAÇÃO RÁPIDA DE PEÇAS E PERÍCIAS CARTORÁRIAS (1 CLIQUE)
        // =========================================================================
        function abrirPecaVeiculo(urlBase, tipoPeca) {
            const boe = ($('#inputBoeVeiculo').val() || '').trim();
            const veiculo = ($('#inputVeiculoVeiculo').val() || '').trim();
            const placa = ($('#inputPlacaVeiculo').val() || '').trim();
            const chassi = ($('#inputChassiVeiculo').val() || '').trim();
            const pessoa = ($('#inputPessoaVeiculo').val() || '').trim();
            const ip = ($('#inputIpVeiculo').val() || '').trim();
            const dataFato = ($('#inputDataVeiculo').val() || '').trim();

            if (!veiculo && !placa) {
                if (typeof window.mostrarErro === 'function') {
                    window.mostrarErro('Preencha os dados do veículo (Marca/Modelo ou Placa) antes de gerar o documento.');
                } else if (typeof mostrarModalErro === 'function') {
                    mostrarModalErro('Preencha os dados do veículo antes de gerar o documento.');
                }
                return;
            }

            const descPartes = [];
            if (veiculo) descPartes.push(veiculo);
            if (placa && placa !== 'SPLACA') descPartes.push('PLACA ' + placa);
            if (chassi && chassi !== 'SCHASSI') descPartes.push(chassi.includes('SUPRIMIDO') ? chassi : 'CHASSI ' + chassi);
            const descCompleta = descPartes.join(', ');

            const payload = {
                boe: boe,
                ip: ip,
                data_fato: dataFato,
                nome: pessoa,
                pessoa: pessoa,
                veiculo_descricao: veiculo,
                veiculo: veiculo,
                placa: placa,
                chassi: chassi,
                apreensao: descCompleta,
                restituicao: descCompleta,
                objeto_pericia: descCompleta,
                tipo_documento: tipoPeca
            };

            const $btn = $('#btnAcoesDocumentosVeiculo');
            $btn.prop('disabled', true);

            $.ajax({
                url: rotasVeiculo.salvarSessao || '/documentos/salvar-sessao',
                method: 'POST',
                data: payload,
                success: function (resp) {
                    $btn.prop('disabled', false);
                    if (resp.success && resp.uuid) {
                        window.open(urlBase + '/' + resp.uuid, '_blank');
                    } else {
                        if (typeof window.mostrarErro === 'function') window.mostrarErro('Erro ao inicializar sessão temporária do documento.');
                    }
                },
                error: function () {
                    $btn.prop('disabled', false);
                    if (typeof window.mostrarErro === 'function') window.mostrarErro('Erro de conexão ao gerar documento.');
                }
            });
        }

        $('#acaoGerarApreensao').off('click').on('click', function () {
            abrirPecaVeiculo(rotasVeiculo.urlAutoApreensao || '/auto-apreensao', 'Auto de Apreensão');
        });

        $('#acaoGerarRestituicao').off('click').on('click', function () {
            abrirPecaVeiculo(rotasVeiculo.urlTermoRestituicao || '/documentos/termo-restituicao', 'Termo de Restituição');
        });

        $('#acaoGerarGuarda').off('click').on('click', function () {
            abrirPecaVeiculo(rotasVeiculo.urlTermoGuarda || '/termo-guarda-veiculo', 'Termo de Fiel Depositário');
        });

        $('#acaoGerarPericiaVeiculo').off('click').on('click', function () {
            abrirPecaVeiculo(rotasVeiculo.urlPericiaVeiculo || '/pericia-em-veiculo', 'Perícia no Veículo (IC)');
        });

        $('#acaoGerarConstatacao').off('click').on('click', function () {
            abrirPecaVeiculo(rotasVeiculo.urlConstatacao || '/auto-constatacao-veicular', 'Auto de Constatação Veicular');
        });

        $('#acaoGerarOficioPatio').off('click').on('click', function () {
            abrirPecaVeiculo(rotasVeiculo.urlOficioPatio || '/oficio-encaminhar-veiculo', 'Ofício de Encaminhamento ao Pátio');
        });

        // Carregar BOE se vier por parâmetro na URL (?boe=...)
        const urlParamsVeiculo = new URLSearchParams(window.location.search);
        const boeUrl = urlParamsVeiculo.get('boe');
        if (boeUrl) {
            $('#inputBoeVeiculo').val(boeUrl);
            setTimeout(() => {
                puxarDadosBoeInteligente(boeUrl);
            }, 500);
        }

        console.log('✅ VeiculoApp inicializada com sucesso!');
    }

    // Inicializar o módulo
    inicializarVeiculo();
});
