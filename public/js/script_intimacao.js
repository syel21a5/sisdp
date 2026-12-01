// script_intimacao.js - VERSÃO COMPLETA COM PREENCHIMENTO AUTOMÁTICO E PADRONIZAÇÃO

window.initIntimacaoIfPresent = function () {
    // === VERIFICA SE O FORMULÁRIO EXISTE NA PÁGINA ===
    if (!$('#formIntimacao').length) return;

    console.log('✅ Script Intimação inicializado (initIntimacaoIfPresent)');

    // Remover listeners antigos para evitar duplicação
    $('a[data-bs-toggle="tab"][href="#intimacao-tab"], a[data-bs-toggle="tab"][href="#aba-intimacao-din"]').off('shown.bs.tab');
    $(document).off('dadosGeralAlterados');
    $(document).off('dadosCondutorAlterados');

    // === Configuração global de CSRF ===
    $.ajaxSetup({
        headers: (function () {
            var token = $('meta[name="csrf-token"]').attr('content');
            if (!token) {
                var m = document.cookie.match(/XSRF-TOKEN=([^;]+)/);
                if (m) { try { token = decodeURIComponent(m[1]); } catch (e) { } }
            }
            return { 'X-CSRF-TOKEN': token };
        })()
    });

    // === MÁSCARAS PARA OS CAMPOS ===
    try {
        if ($.fn.mask) {
            $('#inputTelefoneIntimacao').mask('(00) 00000-0000');
        }
    } catch (e) { }

    // === VARIÁVEL GLOBAL ===
    let currentIntimacaoId = null;

    // === FUNÇÕES PARA RECEBER DADOS AUTOMATICAMENTE DE OUTROS FORMULÁRIOS ===

    // Receber dados do formulário GERAL (Delegado, Escrivão, Delegacia, Cidade, BOE, DATA)
    function receberDadosGeral(dados) {
        console.log('📥 Dados recebidos do GERAL:', dados);

        if (dados.delegado && !$('#inputDelegadoIntimacao').val()) {
            $('#inputDelegadoIntimacao').val(dados.delegado);
            console.log('✅ Preencheu Delegado:', dados.delegado);
        }
        if (dados.escrivao && !$('#inputEscrivaoIntimacao').val()) {
            $('#inputEscrivaoIntimacao').val(dados.escrivao);
            console.log('✅ Preencheu Escrivão:', dados.escrivao);
        }
        if (dados.delegacia && !$('#inputDelegaciaIntimacao').val()) {
            $('#inputDelegaciaIntimacao').val(dados.delegacia);
            console.log('✅ Preencheu Delegacia:', dados.delegacia);
        }
        if (dados.cidade && !$('#inputCidadeIntimacao').val()) {
            $('#inputCidadeIntimacao').val(dados.cidade);
            console.log('✅ Preencheu Cidade:', dados.cidade);
        }
        if (dados.boe && !$('#inputReferenciaIntimacao').val()) {
            $('#inputReferenciaIntimacao').val(dados.boe);
            console.log('✅ Preencheu BOE:', dados.boe);
        }
        // ✅ NOVO: Preencher data da intimação com a data do cadastro administrativo
        if (dados.data_cadastro) {
            $('#inputDataIntimacao').val(dados.data_cadastro);
            console.log('✅ Preencheu DATA da intimação:', dados.data_cadastro);
            // Disparar evento change para preencher data completa
            $('#inputDataIntimacao').trigger('change');
        }
    }

    // === SINCRONIZAÇÃO AUTOMÁTICA AO ABRIR A ABA ===
    $('a[data-bs-toggle="tab"][href="#intimacao-tab"], a[data-bs-toggle="tab"][href="#aba-intimacao-din"]').on('shown.bs.tab', function (e) {
        console.log('🔄 Sincronizando dados para Intimação...');

        // Header
        const boe = $('#inputBOE').val();
        if (boe) {
            $('#inputReferenciaIntimacao').val(boe);
            verificarEnvolvidosSalvos(boe); // Buscar status de salvos
        }

        if ($('#inputDelegado').val()) $('#inputDelegadoIntimacao').val($('#inputDelegado').val());
        if ($('#inputEscrivao').val()) $('#inputEscrivaoIntimacao').val($('#inputEscrivao').val());
        if ($('#inputDelegacia').val()) $('#inputDelegaciaIntimacao').val($('#inputDelegacia').val());
        if ($('#inputCidade').val()) $('#inputCidadeIntimacao').val($('#inputCidade').val());

        // Chips de Envolvidos
        if (typeof OcorrenciasApp !== 'undefined' && OcorrenciasApp.envolvidos) {
            let lista = [];
            const mapeamento = {
                'vitimas': 'VITIMA',
                'autores': 'AUTOR',
                'testemunhas': 'TESTEMUNHA',
                'condutores': 'CONDUTOR',
                'outros': 'ENVOLVIDO'
            };

            for (const [key, tipo] of Object.entries(mapeamento)) {
                if (OcorrenciasApp.envolvidos[key] && Array.isArray(OcorrenciasApp.envolvidos[key])) {
                    OcorrenciasApp.envolvidos[key].forEach(nome => {
                        lista.push({ nome: nome, tipo: tipo });
                    });
                }
            }

            // Sempre re-renderiza para garantir atualização
            if (lista.length > 0) {
                renderizarChipsIntimacao(lista);
            }
        }
    });

    // Receber dados do formulário CONDUTOR (Nome, Endereço, Telefone)
    function receberDadosCondutor(dados) {
        console.log('📥 Dados recebidos do CONDUTOR:', dados);

        if (dados.nome && !$('#inputNomeIntimacao').val()) {
            $('#inputNomeIntimacao').val(dados.nome);
            console.log('✅ Preencheu Nome:', dados.nome);
        }
        if (dados.endereco && !$('#inputEnderecoIntimacao').val()) {
            $('#inputEnderecoIntimacao').val(dados.endereco);
            console.log('✅ Preencheu Endereço:', dados.endereco);
        }
        if (dados.telefone && !$('#inputTelefoneIntimacao').val()) {
            $('#inputTelefoneIntimacao').val(dados.telefone);
            console.log('✅ Preencheu Telefone:', dados.telefone);
        }
    }

    // === SISTEMA DE COMUNICAÇÃO ENTRE ABAS ===
    function configurarComunicacaoEntreAbas() {
        // Ouvir eventos de mudança nos outros formulários
        $(document).on('dadosGeralAlterados', function (event, dados) {
            console.log('🎯 Evento dadosGeralAlterados recebido na INTIMAÇÃO');
            if ($('#aba-intimacao-din').is(':visible')) {
                receberDadosGeral(dados);
            } else {
                console.log('ℹ️  Aba intimaçao não está visível, dados serão aplicados quando abrir');
            }
        });

        $(document).on('dadosCondutorAlterados', function (event, dados) {
            console.log('🎯 Evento dadosCondutorAlterados recebido na INTIMAÇÃO');
            if ($('#aba-intimacao-din').is(':visible')) {
                receberDadosCondutor(dados);
            } else {
                console.log('ℹ️  Aba intimaçao não está visível, dados serão aplicados quando abrir');
            }
        });

        // Também detectar quando a aba de intimação é aberta e buscar dados atuais
        $('a[data-bs-toggle="tab"][href="#aba-intimacao-din"]').on('shown.bs.tab', function () {
            console.log('🔍 Aba INTIMAÇÃO aberta - buscando dados atuais...');

            // Buscar dados atuais do formulário geral
            const dadosGeral = {
                delegado: $('#inputDelegado').val(),
                escrivao: $('#inputEscrivao').val(),
                delegacia: $('#inputDelegacia').val(),
                cidade: $('#inputCidade').val(),
                boe: $('#inputBOE').val(),
                data_cadastro: $('#inputDataCadastro').val() // ✅ NOVO: Buscar data do cadastro
            };

            // Buscar dados atuais do formulário condutor
            const dadosCondutor = {
                nome: $('#inputNomeCondutor').val(),
                endereco: $('#inputEndereco').val(),
                telefone: $('#inputTelefone').val()
            };

            console.log('📋 Dados atuais do GERAL:', dadosGeral);
            console.log('📋 Dados atuais do CONDUTOR:', dadosCondutor);

            // Aplicar os dados se os campos da intimação estiverem vazios
            receberDadosGeral(dadosGeral);
            receberDadosCondutor(dadosCondutor);
        });
    }

    // === FUNÇÕES AUXILIARES ===
    function preencherDataCompleta(dataInput) {
        let dataObj;
        if (dataInput) {
            const partes = dataInput.split('/');
            if (partes.length === 3 && partes[0] && partes[1] && partes[2]) {
                const dia = parseInt(partes[0]), mes = parseInt(partes[1]), ano = parseInt(partes[2]);
                if (!isNaN(dia) && !isNaN(mes) && !isNaN(ano)) {
                    dataObj = new Date(ano, mes - 1, dia);
                }
            }
        }

        if (!dataObj || isNaN(dataObj.getTime())) {
            return '';
        }

        // Usar toLocaleDateString para garantir formatação correta em português
        return dataObj.toLocaleDateString('pt-BR', {
            day: 'numeric', month: 'long', year: 'numeric'
        });
    }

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

    function converterDataParaObjeto(dataString) {
        if (!dataString) return null;

        const partes = dataString.split('/');
        if (partes.length !== 3) return null;

        // ✅ CORREÇÃO: Usar construtor (ano, mes-1, dia) para evitar problemas de fuso horário
        return new Date(partes[2], partes[1] - 1, partes[0]);
    }

    function converterDataParaMySQL(dataString) {
        if (!dataString) return '';
        const partes = dataString.split('/');
        if (partes.length !== 3) return '';
        return `${partes[2]}-${partes[1]}-${partes[0]}`;
    }

    // === FUNÇÕES DE MODAL ===
    // Adaptado para usar funções globais (Toast)
    function mostrarModalSucesso(mensagem) {
        window.mostrarSucesso(mensagem);
    }

    function mostrarModalErro(mensagem) {
        window.mostrarErro(mensagem);
    }

    // === FUNÇÃO PARA IMPRIMIR INTIMAÇÃO - ABRIR EDITOR ===
    function imprimirIntimacao() {
        // Coletar dados do formulário de intimação
        const dadosIntimacao = {
            data: $('#inputDataIntimacao').val(),
            data_comp: $('#inputDataCompIntimacao').val(),
            dataoitiva: $('#inputDataOitivaIntimacao').val(),
            hora: $('#inputHorarioIntimacao').val(),
            delegado: $('#inputDelegadoIntimacao').val(),
            escrivao: $('#inputEscrivaoIntimacao').val(),
            delegacia: $('#inputDelegaciaIntimacao').val(),
            cidade: $('#inputCidadeIntimacao').val(),
            BOE: $('#inputReferenciaIntimacao').val(),
            Nome: $('#inputNomeIntimacao').val(),
            condicao: $('#inputCondicaoIntimacao').val() || 'TESTEMUNHA',
            Endereco: $('#inputEnderecoIntimacao').val(),
            Telefone: $('#inputTelefoneIntimacao').val()
        };

        // Validação básica
        if (!dadosIntimacao.Nome) {
            mostrarModalErro('Por favor, preencha o nome do intimado.');
            return;
        }

        if (!dadosIntimacao.data) {
            mostrarModalErro('Por favor, preencha a data da intimação.');
            return;
        }

        // ✅ ABRIR EDITOR VIA POST LIMPO (SEM URL GIGANTE EM BASE64)
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '/intimacao';
        form.target = '_blank';

        const csrfToken = $('meta[name="csrf-token"]').attr('content') || '';
        const inputCsrf = document.createElement('input');
        inputCsrf.type = 'hidden';
        inputCsrf.name = '_token';
        inputCsrf.value = csrfToken;
        form.appendChild(inputCsrf);

        Object.keys(dadosIntimacao).forEach(key => {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = key;
            input.value = dadosIntimacao[key] || '';
            form.appendChild(input);
        });

        document.body.appendChild(form);
        form.submit();
        setTimeout(() => $(form).remove(), 1000);
    }

    // === IMPORTAÇÃO DE ENVOLVIDOS VIA BOE (SISTEMA DE CHIPS) ===
    // === IMPORTAÇÃO DE ENVOLVIDOS VIA BOE (SISTEMA DE CHIPS) ===
    $('#btnImportarBoeIntimacao').click(function () {
        // Limpa a área de texto
        $('#textoBoeIntimacao').val('');
        // Abre o modal
        var modal = new bootstrap.Modal(document.getElementById('modalImportarBoeIntimacao'));
        modal.show();
    });

    // Ao pressionar Enter no campo BOE
    $('#inputReferenciaIntimacao').keypress(function (e) {
        if (e.which === 13) {
            e.preventDefault();
            $('#btnImportarBoeIntimacao').click();
        }
    });

    // ✅ NOVO: Lógica Centralizada usando o CoreExtractor (IA e Nativo)
    if (typeof CoreExtractor !== 'undefined') {
        new CoreExtractor({
            suffix: 'Intimacao',
            extractUrl: '/intimacao/importar-boe-texto',
            onSuccess: function(response) {
                fecharModalImportacao();
                const dados = response.dados || {};
                if (!dados || Object.keys(dados).length === 0) {
                    mostrarModalErro('Nenhum dado retornado pela extração.');
                    return;
                }
                preencherIntimacaoComDados(dados);
            }
        });
    } else {
        console.error('CoreExtractor não foi carregado! A extração via botão não funcionará.');
    }

    // 🎯 Função compartilhada: preenche a intimação a partir de dados extraídos do BOE
    // (usada pela extração normal E pelo botão "Buscar BOE Já Extraído")
    function preencherIntimacaoComDados(dados) {
        try {
            dados = dados || {};

            // Preenche BOE se disponível
            if (dados.boe) {
                $('#inputReferenciaIntimacao').val(dados.boe);
            }

            // Unifica todos os envolvidos em uma lista única para chips
            let todosEnvolvidos = [];

            if (dados.vitimas) dados.vitimas.forEach(nome => todosEnvolvidos.push({ nome: nome, tipo: 'VITIMA' }));
            if (dados.autores) dados.autores.forEach(nome => todosEnvolvidos.push({ nome: nome, tipo: 'AUTOR' }));
            if (dados.testemunhas) dados.testemunhas.forEach(nome => todosEnvolvidos.push({ nome: nome, tipo: 'TESTEMUNHA' }));
            if (dados.condutor) dados.condutor.forEach(nome => todosEnvolvidos.push({ nome: nome, tipo: 'CONDUTOR' }));
            if (dados.outros) dados.outros.forEach(nome => todosEnvolvidos.push({ nome: nome, tipo: 'ENVOLVIDO' }));

            // MERGE COM DETALHES vindos do backend (IA já fez a extração completa)
            if (dados.envolvidos_detalhes) {
                console.log('🔍 Aplicando detalhes extraídos pelo backend...');

                // Caso seja BOE da PMPE, os papéis não são identificados, mas os nomes estão nos detalhes!
                Object.keys(dados.envolvidos_detalhes).forEach(nomeChave => {
                    const jaExiste = todosEnvolvidos.some(p => p.nome === nomeChave);
                    if (!jaExiste) todosEnvolvidos.push({ nome: nomeChave, tipo: 'ENVOLVIDO' });
                });

                todosEnvolvidos = todosEnvolvidos.map(pessoa => {
                    const detalhe = dados.envolvidos_detalhes[pessoa.nome] || null;
                    if (detalhe) {
                        return {
                            ...pessoa,
                            endereco:     detalhe.endereco     || '',
                            telefone:     detalhe.telefone     || '',
                            rg:           detalhe.rg           || '',
                            cpf:          detalhe.cpf          || '',
                            pai:          detalhe.pai          || '',
                            mae:          detalhe.mae          || '',
                            nascimento:   detalhe.nascimento   || '',
                            naturalidade: detalhe.naturalidade || ''
                        };
                    }
                    return pessoa;
                });
            }

            if (todosEnvolvidos.length > 0) {
                console.log('✅ Renderizando', todosEnvolvidos.length, 'chips...');
                renderizarChipsIntimacao(todosEnvolvidos);

                // Verifica imediatamente se já existem salvos no banco
                const boeAtual = dados.boe || $('#inputReferenciaIntimacao').val();
                if (boeAtual) {
                    if (!$('#inputReferenciaIntimacao').val()) $('#inputReferenciaIntimacao').val(boeAtual);
                    verificarEnvolvidosSalvos(boeAtual);
                }

                mostrarModalSucesso('Dados do BOE carregados! Clique em um chip para preencher a intimação.');
            } else {
                mostrarModalErro('Nenhum envolvido identificado neste BOE.');
            }
        } catch (e) {
            console.error('Erro ao preencher intimação:', e);
            mostrarModalErro('Erro ao preencher os dados. Tente novamente.');
        }
    }

    // ✅ Fechar modal importação de forma robusta
    function fecharModalImportacao() {
        const modalEl = document.getElementById('modalImportarBoeIntimacao');
        const modal = bootstrap.Modal.getInstance(modalEl);
        if (modal) modal.hide();
        setTimeout(() => {
            document.body.classList.remove('modal-open');
            document.querySelectorAll('.modal-backdrop').forEach(bd => bd.remove());
            console.log('✅ Modal fechado e backdrop removido');
        }, 300);
    }

    // 🎯 Botão "Buscar BOE Já Extraído" dentro do modal
    $('#btnBuscarBoeExtraidoIntimacao').off('click').on('click', function () {
        const boe = $('#inputBoeBuscarIntimacao').val().trim();
        const $btn = $(this);
        const $fb = $('#buscarBoeFeedbackIntimacao');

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
                if (resp && resp.success && resp.dados) {
                    $fb.html('<span class="text-success"><i class="bi bi-check-circle me-1"></i>Dados encontrados! Carregando...</span>');
                    fecharModalImportacao();
                    // Limpa sugestões antigas antes de preencher
                    $('#chipsIntimacaoContainer').empty();
                    preencherIntimacaoComDados(resp.dados);
                } else {
                    $fb.html('<span class="text-danger"><i class="bi bi-x-circle me-1"></i>Não foi possível carregar os dados deste BOE.</span>');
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

    function buscarEnvolvidosBoe(boe) {
        // Função mantida vazia se não for mais usada ou pode ser removida
    }

    // Variável global para armazenar nomes salvos
    let nomesSalvosPorBoe = [];

    function verificarEnvolvidosSalvos(boe) {
        if (!boe) return;

        $.ajax({
            url: rotasIntimacao.buscarBoe + '/' + boe,
            method: "GET",
            success: function (response) {
                // Extrair nomes, tipos e IDs
                nomesSalvosPorBoe = response.data.map(item => {
                    let nome = (item.Nome || '').toUpperCase().trim(); // ✅ Proteção contra null
                    let tipo = normalizarTipo(item.Tipo); // Normaliza logo na saída do banco

                    // 🔍 Fallback: Se o tipo no banco for nulo/vazio, tenta buscar no app principal
                    if (!tipo && typeof OcorrenciasApp !== 'undefined' && OcorrenciasApp.envolvidos) {
                        const mapeamento = {
                            'vitimas': 'VITIMA',
                            'autores': 'AUTOR',
                            'testemunhas': 'TESTEMUNHA',
                            'condutores': 'CONDUTOR',
                            'outros': 'ENVOLVIDO'
                        };
                        for (const [key, t] of Object.entries(mapeamento)) {
                            if (OcorrenciasApp.envolvidos[key] && OcorrenciasApp.envolvidos[key].includes(nome)) {
                                tipo = t;
                                console.log(`ℹ️ Tipo corrigido via App para "${nome}": ${tipo}`);
                                break;
                            }
                        }
                    }

                    return {
                        id: item.id, // Armazena o ID do registro no banco
                        nome: nome,
                        tipo: tipo || 'ENVOLVIDO'
                    };
                });

                // Se não há chips no DOM e temos dados, renderizamos!
                if ($('#chipsIntimacaoContainer .chip-selecao').length === 0 && nomesSalvosPorBoe.length > 0) {
                    console.log('✨ Renderizando chips a partir de dados salvos no banco...');
                    renderizarChipsIntimacao(nomesSalvosPorBoe);
                } else {
                    // Se já temos chips renderizados, atualize-os
                    atualizarCoresChips();
                }
            },
            error: function (xhr) {
                console.error('Erro ao verificar envolvidos salvos:', xhr);
            }
        });
    }

    let isUpdatingChips = false; // Guard contra loop infinito

    function atualizarCoresChips() {
        if (isUpdatingChips) return;
        isUpdatingChips = true;

        try {
            console.log('🎨 Iniciando atualização de cores dos chips...');
            const nomesSimples = nomesSalvosPorBoe.map(n => typeof n === 'object' ? n.nome : n);
            console.log('📌 Lista de nomes salvos detectados:', nomesSimples);

            const chipsNoDom = $('#chipsIntimacaoContainer .chip-selecao');

            if (chipsNoDom.length === 0) {
                console.log('⚠️ Nenhum chip encontrado no contêiner #chipsIntimacaoContainer.');
            } else {
                console.log(`📍 Atualizando ${chipsNoDom.length} chips no DOM...`);
                chipsNoDom.each(function () {
                    const $spanNome = $(this).find('.nome-pessoa');
                    const nomeChip = $spanNome.text().toUpperCase().trim();

                    // Busca o registro salvo para pegar o TIPO correto do banco
                    const registroSalvo = nomesSalvosPorBoe.find(n => n.nome === nomeChip);
                    const estaSalvo = !!registroSalvo;
                    const tipoFinal = estaSalvo ? registroSalvo.tipo : ($(this).attr('data-tipo') || 'ENVOLVIDO');

                    console.log(`   - Verificando chip: "${nomeChip}" [Salvo: ${estaSalvo}, Tipo: ${tipoFinal}]`);

                    // Atualiza o data-tipo e a sigla no DOM se estiver salvo
                    if (estaSalvo) {
                        $(this).attr('data-tipo', tipoFinal);
                        $(this).find('.sigla-tipo').text(`[${getSiglaTipo(tipoFinal)}]`);
                    }

                    aplicarCorChip($(this), tipoFinal, nomeChip, estaSalvo);
                });
            }

            // Se estiver integrado com o formulário principal
            if ($('#chipsIntimacaoContainer .chip-selecao').length === 0 && typeof OcorrenciasApp !== 'undefined' && OcorrenciasApp.envolvidos) {
                console.log('🔄 Sincronizando with OcorrenciasApp (Tab Refresh)...');
                $('a[data-bs-toggle="tab"][href="#aba-intimacao-din"]').first().trigger('shown.bs.tab');
            }
        } finally {
            isUpdatingChips = false;
        }
    }

    function aplicarCorChip(element, tipo, nome, isSalvoInternal = null) {
        const nomesSimples = nomesSalvosPorBoe.map(n => typeof n === 'object' ? n.nome : n);
        const isSalvo = isSalvoInternal !== null ? isSalvoInternal : nomesSimples.includes(nome.toUpperCase().trim());

        const tipoNormal = normalizarTipo(tipo);
        element.removeClass('bg-danger bg-warning bg-info bg-success bg-secondary bg-light text-dark border border-secondary text-white');
        element.removeClass('bg-chip-autor bg-chip-vitima bg-chip-testemunha bg-chip-envolvido');

        if (isSalvo) {
            switch (tipoNormal) {
                case 'AUTOR': element.addClass('bg-chip-autor'); break;
                case 'VITIMA': element.addClass('bg-chip-vitima'); break;
                case 'TESTEMUNHA': element.addClass('bg-chip-testemunha'); break;
                default: element.addClass('bg-chip-envolvido');
            }
        } else {
            element.addClass('bg-light text-dark border border-secondary');
        }
    }

    function renderizarChipsIntimacao(envolvidos) {
        const container = $('#chipsIntimacaoContainer');
        container.empty();

        const roles = ['AUTOR', 'VITIMA', 'TESTEMUNHA', 'ENVOLVIDO'];

        envolvidos.forEach(pessoa => {
            let tipoAtual = normalizarTipo(pessoa.tipo || 'ENVOLVIDO');

            // Cria o elemento do chip
            const $chip = $(`
                <div class="badge d-flex align-items-center p-0 cursor-pointer chip-selecao m-1 overflow-hidden" 
                     data-tipo="${tipoAtual}"
                     style="cursor: pointer; transition: all 0.2s; border: 1px solid rgba(0,0,0,0.1);"
                     title="Clique para selecionar">
                    <div class="d-flex align-items-center p-2 flex-grow-1 btn-label-chip">
                        <span class="me-2 fw-bold sigla-tipo">[${getSiglaTipo(tipoAtual)}]</span>
                        <span class="nome-pessoa">${pessoa.nome}</span>
                    </div>
                    <button type="button" class="btn btn-sm btn-cycle-tipo border-start px-2 py-2" 
                            style="border-radius: 0; background: rgba(0,0,0,0.05);"
                            title="Alternar Papel (Autor, Vítima...)">
                        <i class="bi bi-arrow-left-right"></i>
                    </button>
                </div>
            `);

            // Aplica a cor inicial
            aplicarCorChip($chip, tipoAtual, pessoa.nome);

            // Evento de clique no Label (Selecionar)
            $chip.find('.btn-label-chip').click(function (e) {
                console.log('🖱️ CLIQUE NO CHIP DETECTADO:', pessoa.nome);
                e.stopPropagation();
                $('.chip-selecao').removeClass('border-dark shadow-sm').css('transform', 'scale(1)');
                $chip.addClass('border-dark shadow-sm').css('transform', 'scale(1.05)');

                // ✅ NOVO: Se o chip já tem um ID de registro no banco, carrega os dados completos
                const savedData = nomesSalvosPorBoe.find(n => n.nome === (pessoa.nome ? pessoa.nome.toUpperCase().trim() : ''));
                if (savedData && savedData.id) {
                    console.log(`🔍 Chip com cadastro encontrado (ID: ${savedData.id}), carregando dados completos...`);
                    // Limpar chips atuais antes de carregar o registro completo para evitar duplicação ou confusão visual
                    $('#chipsIntimacaoContainer').empty();
                    nomesSalvosPorBoe = [];
                    todosEnvolvidos = [];

                    carregarDadosIntimacao(savedData.id);
                } else {
                    // Caso contrário (importação de texto), apenas preenche o que já tinha no chip
                    const dadosParaForm = { ...pessoa, tipo: $chip.attr('data-tipo') };
                    preencherFormularioComChip(dadosParaForm);
                }
            });

            // Evento de clique no botão de ciclo
            $chip.find('.btn-cycle-tipo').click(function (e) {
                e.stopPropagation();

                // Encontrar o próximo tipo
                let currentIndex = roles.indexOf(tipoAtual);
                let nextIndex = (currentIndex + 1) % roles.length;
                tipoAtual = roles[nextIndex];

                // Atualizar o chip no DOM
                $chip.attr('data-tipo', tipoAtual);
                $chip.find('.sigla-tipo').text(`[${getSiglaTipo(tipoAtual)}]`);
                aplicarCorChip($chip, tipoAtual, pessoa.nome);

                // ✅ SEMPRE atualiza o campo oculto se o nome for o mesmo do formulário
                const nomeNoForm = $('#inputNomeIntimacao').val().toUpperCase().trim();
                const nomeDoChip = pessoa.nome.toUpperCase().trim();

                if (nomeNoForm === nomeDoChip) {
                    console.log(`🎯 Chip ciclado e sincronizado: ${nomeDoChip} -> ${tipoAtual}`);
                    $('#inputTipoEnvolvidoIntimacao').val(tipoAtual);
                }

                console.log(`🔄 Tipo alterado para "${pessoa.nome}": ${tipoAtual}`);
            });

            container.append($chip);
        });
    }

    function getSiglaTipo(tipo) {
        const t = normalizarTipo(tipo);
        const map = { 'VITIMA': 'V', 'AUTOR': 'A', 'TESTEMUNHA': 'T', 'ENVOLVIDO': 'E' };
        return map[t] || '?';
    }

    function normalizarTipo(tipo) {
        if (!tipo) return '';
        const t = tipo.toUpperCase().trim();
        const map = {
            'A': 'AUTOR', 'AUTOR': 'AUTOR',
            'V': 'VITIMA', 'VITIMA': 'VITIMA',
            'T': 'TESTEMUNHA', 'TESTEMUNHA': 'TESTEMUNHA',
            'E': 'ENVOLVIDO', 'ENVOLVIDO': 'ENVOLVIDO'
        };
        return map[t] || t;
    }

    function preencherFormularioComChip(pessoa) {
        // Preenche Nome
        $('#inputNomeIntimacao').val(pessoa.nome || '');

        // Se tiver endereço vindo da pessoa ou do vínculo
        const endereco = pessoa.endereco || pessoa.Endereco || '';
        if (endereco) $('#inputEnderecoIntimacao').val(endereco);

        // Se tiver telefone
        let telefone = pessoa.telefone || pessoa.Telefone || '';

        // Limpeza básica: se for traço ou invalido, coloca ZEROS para a máscara exibir (00) 00000-0000
        // O usuário solicitou que ficassem os zeros "como mostrado"
        if (!telefone || telefone === '-' || telefone === '0' || /^0+$/.test(telefone.replace(/\D/g, ''))) {
            telefone = '00000000000'; // 11 dígitos para preencher a máscara
        }

        $('#inputTelefoneIntimacao').val(telefone).trigger('input'); // Trigger para atualizar máscara se necessário

        // Se tiver outros campos mapeáveis, adicione aqui

        // Feedback visual (opcional)
        // inputNomeIntimacao pisca para indicar preenchimento
        $('#inputNomeIntimacao').fadeOut(100).fadeIn(100);

        // Preencher o TIPO oculto para salvar corretamente
        $('#inputTipoEnvolvidoIntimacao').val(normalizarTipo(pessoa.tipo) || '');

        console.log('✅ Dados preenchidos via chip:', pessoa);
    }

    // === FUNÇÕES DE PESQUISA ===
    function pesquisarIntimacoes() {
        const filtro = $('#filtroIntimacao').val();
        const termo = $('#termoPesquisaIntimacao').val().trim();

        if (!termo) {
            // Se não há termo, carregar últimos registros
            carregarUltimasIntimacoes();
            return;
        }

        // Mostrar loading
        const $tbody = $('#tabelaResultadosIntimacao tbody');
        $tbody.html('<tr><td colspan="5" class="text-center">Pesquisando...</td></tr>');

        $.ajax({
            url: rotasIntimacao.pesquisar,
            method: "GET",
            data: {
                filtro: filtro,
                termo: termo
            },
            success: function (response) {
                if (response.success && response.data && response.data.length > 0) {
                    exibirResultadosPesquisa(response.data);
                } else {
                    $tbody.html('<tr><td colspan="5" class="text-center">Nenhum resultado encontrado</td></tr>');
                }
            },
            error: function (xhr) {
                console.error('Erro na pesquisa:', xhr);
                $tbody.html('<tr><td colspan="5" class="text-center">Erro ao pesquisar</td></tr>');
                mostrarModalErro('Erro ao realizar pesquisa');
            }
        });
    }

    function carregarUltimasIntimacoes() {
        console.log('🔄 Carregando últimas intimações...');

        const $tbody = $('#tabelaResultadosIntimacao tbody');
        $tbody.html('<tr><td colspan="5" class="text-center">Carregando...</td></tr>');

        $.ajax({
            url: rotasIntimacao.ultimos,
            method: "GET",
            success: function (response) {
                console.log('📦 Resposta da API:', response);

                if (response.success && response.data && response.data.length > 0) {
                    exibirResultadosPesquisa(response.data);
                    console.log('✅ ' + response.data.length + ' intimações carregadas');
                } else {
                    $tbody.html('<tr><td colspan="5" class="text-center">Nenhuma intimação cadastrada</td></tr>');
                    console.log('ℹ️  Nenhuma intimação encontrada');
                }
            },
            error: function (xhr) {
                console.error('❌ Erro ao carregar últimas:', xhr);
                $tbody.html('<tr><td colspan="5" class="text-center">Erro ao carregar dados</td></tr>');
            }
        });
    }

    function exibirResultadosPesquisa(dados) {
        const $tbody = $('#tabelaResultadosIntimacao tbody');
        $tbody.empty();

        dados.forEach(function (item) {
            const dataFormatada = formatarDataParaInput(item.data) || '-';
            const dataOitivaFormatada = formatarDataParaInput(item.dataoitiva) || '-';
            
            let badgeSituacao = '';
            const sit = (item.situacao || 'PENDENTE').toUpperCase();
            
            if (sit === 'PENDENTE') badgeSituacao = '<span class="badge bg-warning-subtle text-warning-emphasis border border-warning px-2 py-1">⏳ PENDENTE</span>';
            else if (sit === 'COMPARECEU') badgeSituacao = '<span class="badge bg-success-subtle text-success border border-success px-2 py-1">✅ COMPARECEU</span>';
            else if (sit === 'NÃO COMPARECEU') badgeSituacao = '<span class="badge bg-danger-subtle text-danger border border-danger px-2 py-1">❌ NÃO COMPARECEU</span>';
            else if (sit === 'REMARCADO') badgeSituacao = '<span class="badge bg-info-subtle text-info-emphasis border border-info px-2 py-1">📅 REMARCADO</span>';
            else badgeSituacao = `<span class="badge bg-secondary">${sit}</span>`;

            const horaExibicao = item.hora ? ` às <strong>${item.hora}h</strong>` : '';

            const telExibicao = item.Telefone ? `<span class="text-muted"><i class="bi bi-whatsapp text-success me-1"></i>${item.Telefone}</span>` : '<span class="text-muted">-</span>';

            const $linha = $(`
                <tr>
                    <td class="text-muted"><i class="bi bi-calendar3 me-1"></i>${dataFormatada}</td>
                    <td>
                        <span class="badge bg-light text-dark border px-2 py-1" style="font-family: monospace; font-size: 8.5pt; letter-spacing: 0.5px;">
                            <i class="bi bi-file-earmark-text text-primary me-1"></i>${item.BOE || 'S/N'}
                        </span>
                    </td>
                    <td class="fw-bold text-dark" style="font-size: 9pt;">${item.Nome || '-'}</td>
                    <td>${telExibicao}</td>
                    <td><i class="bi bi-alarm text-primary me-1"></i>${dataOitivaFormatada}${horaExibicao}</td>
                    <td class="text-center">${badgeSituacao}</td>
                    <td class="text-center">
                        <button type="button" class="btn btn-sm btn-outline-primary py-0 px-2 btn-selecionar-intimacao" data-id="${item.id}" title="Carregar no Formulário">
                            <i class="bi bi-box-arrow-in-up-right me-1"></i> Abrir
                        </button>
                    </td>
                </tr>
            `);
            $tbody.append($linha);
        });
    }

    // === FUNÇÕES PARA SELECIONAR E CARREGAR DADOS ===
    function carregarDadosIntimacao(id) {
        $.ajax({
            url: rotasIntimacao.buscar + '/' + id,
            method: "GET",
            success: function (response) {
                if (response.success && response.data) {
                    // ✅ Limpar chips antigos antes de carregar o novo registro
                    $('#chipsIntimacaoContainer').empty();
                    nomesSalvosPorBoe = [];
                    todosEnvolvidos = [];

                    preencherFormularioIntimacao(response.data);

                    // Habilitar botões de edição/exclusão e manter salvar habilitado (para permitir clonagem/novo com base neste)
                    $('#btnEditarIntimacao, #btnExcluirIntimacao').prop('disabled', false);
                    $('#btnSalvarIntimacao').prop('disabled', false);

                    // ✅ Atualiza a cor dos chips (pois o registro selecionado obviamente está salvo)
                    if (response.data.BOE) {
                        verificarEnvolvidosSalvos(response.data.BOE);
                    }

                    // ✅ MUDAR AUTOMATICAMENTE PARA A ABA "DADOS DA INTIMAÇÃO" E ROLAR PARA O TOPO
                    const tabDadosTrigger = document.querySelector('a[href="#dados-intimacao"]');
                    if (tabDadosTrigger) {
                        const tabInstancia = bootstrap.Tab.getOrCreateInstance(tabDadosTrigger);
                        tabInstancia.show();
                    }
                    window.scrollTo({ top: 0, behavior: 'smooth' });

                } else {
                    mostrarModalErro('Erro ao carregar intimação');
                }
            },
            error: function (xhr) {
                console.error('Erro ao buscar intimação:', xhr);
                mostrarModalErro('Erro ao carregar intimação');
            }
        });
    }

    function preencherFormularioIntimacao(dados) {
        // Preencher campos do formulário
        $('#intimacao_id').val(dados.id);
        $('#inputDataIntimacao').val(formatarDataParaInput(dados.data));
        $('#inputDataCompIntimacao').val(dados.data_comp || '');
        $('#inputDataOitivaIntimacao').val(formatarDataParaInput(dados.dataoitiva));
        $('#inputHorarioIntimacao').val(dados.hora || '');
        $('#inputDelegadoIntimacao').val(dados.delegado || '');
        $('#inputEscrivaoIntimacao').val(dados.escrivao || '');
        $('#inputDelegaciaIntimacao').val(dados.delegacia || '');
        $('#inputCidadeIntimacao').val(dados.cidade || '');
        $('#inputReferenciaIntimacao').val(dados.BOE || '');
        $('#inputNomeIntimacao').val(dados.Nome || '');
        $('#inputEnderecoIntimacao').val(dados.Endereco || '');
        $('#inputTelefoneIntimacao').val(dados.Telefone || '');
        $('#inputSituacaoIntimacao').val(dados.situacao || 'PENDENTE');
        $('#inputObservacoesIntimacao').val(dados.observacoes || '');

        // Armazenar o TIPO no formulário
        $('#inputTipoEnvolvidoIntimacao').val(normalizarTipo(dados.Tipo) || '');

        // Atualizar current ID
        currentIntimacaoId = dados.id;
    }

    // === FUNÇÕES CRUD ===
    function salvarIntimacao() {
        const $btn = $('#btnSalvarIntimacao');
        const form = document.getElementById('formIntimacao');

        // ✅ VALIDAÇÃO FRONTEND CUSTOMIZADA (Substitui HTML5 native)
        const requiredFields = [
            { id: '#inputDataIntimacao', nome: 'Data Cadastro' },
            { id: '#inputDelegadoIntimacao', nome: 'Delegado(a)' },
            { id: '#inputDelegaciaIntimacao', nome: 'Delegacia' },
            { id: '#inputNomeIntimacao', nome: 'Nome do Envolvido' }
        ];

        const camposVazios = requiredFields.filter(f => !$(f.id).val().trim());

        if (camposVazios.length > 0) {
            const nomesFaltantes = camposVazios.map(f => f.nome).join(', ');
            
            if (typeof window.mostrarErro === 'function') {
                window.mostrarErro(`Preencha os campos obrigatórios: ${nomesFaltantes}`);
            } else {
                alert(`Preencha os campos obrigatórios: ${nomesFaltantes}`);
            }

            // Realçar os campos
            camposVazios.forEach(f => {
                $(f.id).addClass('is-invalid');
                $(f.id).off('input._val').on('input._val', function () {
                    $(this).removeClass('is-invalid');
                });
            });
            $(camposVazios[0].id).focus();
            return;
        }

        $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Salvando...');

        const formData = new FormData(document.getElementById('formIntimacao'));

        $.ajax({
            url: rotasIntimacao.salvar,
            method: "POST",
            data: formData,
            processData: false,
            contentType: false,
            success: function (response) {
                if (response.success) {
                    mostrarModalSucesso(response.message);
                    // limparFormularioIntimacao(); // ❌ REMOVIDO: Não limpar após salvar

                    // ✅ Mudar estado para EDIÇÃO para evitar duplicatas
                    if (response.id) {
                        $('#intimacao_id').val(response.id);
                        currentIntimacaoId = response.id;

                        // Ajustar botões - Salvar continua habilitado para permitir novos cadastros em sequência
                        $('#btnEditarIntimacao, #btnExcluirIntimacao').prop('disabled', false);
                        $('#btnSalvarIntimacao').prop('disabled', false);
                    }

                    // ✅ GARANTIR QUE A LISTA É ATUALIZADA APÓS SALVAR
                    setTimeout(function () {
                        carregarUltimasIntimacoes();
                        console.log('✅ Lista atualizada após salvar nova intimação');

                        // Atualizar status dos chips (marcar como salvo)
                        const boe = $('#inputReferenciaIntimacao').val();
                        if (boe) verificarEnvolvidosSalvos(boe);
                    }, 500);

                } else {
                    mostrarModalErro(response.message);
                }
            },
            error: function (xhr) {
                console.error('Erro ao salvar:', xhr);
                mostrarModalErro('Erro ao salvar intimação');
            },
            complete: function () {
                $btn.prop('disabled', false).html('Salvar');
            }
        });
    }

    function editarIntimacao() {
        if (!currentIntimacaoId) {
            mostrarModalErro('Nenhuma intimação selecionada para edição');
            return;
        }

        const $btn = $('#btnEditarIntimacao');
        $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Editando...');

        const formData = new FormData(document.getElementById('formIntimacao'));
        formData.append('_method', 'PUT'); // Adicionar método PUT para Laravel

        $.ajax({
            url: rotasIntimacao.atualizar + '/' + currentIntimacaoId,
            method: "POST", // Laravel usa POST para requisições com _method
            data: formData,
            processData: false,
            contentType: false,
            success: function (response) {
                if (response.success) {
                    mostrarModalSucesso(response.message);

                    // ✅ ATUALIZAR LISTA E CORES APÓS EDITAR
                    setTimeout(function () {
                        carregarUltimasIntimacoes();
                        const boe = $('#inputReferenciaIntimacao').val();
                        if (boe) verificarEnvolvidosSalvos(boe);
                        console.log('✅ Lista e cores atualizadas após editar intimação');
                    }, 500);

                } else {
                    mostrarModalErro(response.message);
                }
            },
            error: function (xhr) {
                console.error('Erro ao editar:', xhr);
                mostrarModalErro('Erro ao editar intimação');
            },
            complete: function () {
                $btn.prop('disabled', false).html('Editar');
            }
        });
    }

    function excluirIntimacao() {
        if (!currentIntimacaoId) {
            mostrarModalErro('Nenhuma intimação selecionada para exclusão');
            return;
        }

        var el = document.getElementById('modalConfirmacaoIntimacao');
        if (el) { var m = bootstrap.Modal.getOrCreateInstance(el); m.show(); }
    }

    function confirmarExclusaoIntimacao() {
        $.ajax({
            url: rotasIntimacao.excluir + '/' + currentIntimacaoId,
            method: "POST",
            data: {
                _method: 'DELETE'
            },
            success: function (response) {
                if (response.success) {
                    mostrarModalSucesso(response.message);
                    // Limpa o formulário e recarrega a lista
                    // $('#formIntimacao')[0].reset(); // Comentado para facilitar cadastro em sequência
                    if (response.success) {
                        const boe = $('#inputReferenciaIntimacao').val();
                        if (boe) verificarEnvolvidosSalvos(boe);
                    }
                    limparFormularioIntimacao();

                    // ✅ ATUALIZAR LISTA APÓS EXCLUIR
                    setTimeout(function () {
                        carregarUltimasIntimacoes();
                        console.log('✅ Lista atualizada após excluir intimação');
                    }, 500);

                } else {
                    mostrarModalErro(response.message);
                }
                (function () { var el = document.getElementById('modalConfirmacaoIntimacao'); if (el) { var m = bootstrap.Modal.getOrCreateInstance(el); m.hide(); } })();
            },
            error: function (xhr) {
                console.error('Erro ao excluir:', xhr);
                mostrarModalErro('Erro ao excluir intimação');
                (function () { var el = document.getElementById('modalConfirmacaoIntimacao'); if (el) { var m = bootstrap.Modal.getOrCreateInstance(el); m.hide(); } })();
            }
        });
    }

    function limparFormularioIntimacao() {
        document.getElementById('formIntimacao').reset();
        $('#intimacao_id').val('');
        $('#inputDataCompIntimacao').val('');
        currentIntimacaoId = null;

        // ✅ Limpar chips e lista de salvos
        $('#chipsIntimacaoContainer').empty();
        nomesSalvosPorBoe = [];
        todosEnvolvidos = []; // Também limpa para evitar dados órfãos

        // ✅ PREENCHER DATA ATUAL quando limpar o formulário
        const dataAtual = new Date();
        const dia = String(dataAtual.getDate()).padStart(2, '0');
        const mes = String(dataAtual.getMonth() + 1).padStart(2, '0');
        const ano = dataAtual.getFullYear();
        const dataFormatada = `${dia}/${mes}/${ano}`;

        $('#inputDataIntimacao').val(dataFormatada);
        $('#inputDataIntimacao').trigger('change');

        // Desabilitar botões de edição/exclusão e reativar salvar
        $('#btnEditarIntimacao, #btnExcluirIntimacao').prop('disabled', true);
        $('#btnSalvarIntimacao').prop('disabled', false);

        // Re-aplicar configurações pessoais (Delegado, etc) se a função estiver disponível
        if (typeof window.aplicarConfigPessoais === 'function') {
            window.aplicarConfigPessoais();
        }

        console.log('✅ Formulário intimação limpo (incluindo chips) e data atual preenchida');
    }

    function novoIntimacao() {
        limparFormularioIntimacao();
    }

    // === FUNÇÕES PARA O CONTROLE DE INTIMAÇÕES (DASHBOARD DO CARTÓRIO) ===
    let cacheIntimacoesControle = [];
    let filtroControleAtivo = 'hoje';

    function carregarControleIntimacoes(dataInicio = null, dataFim = null) {
        const $corpoTabela = $('#corpoTabelaControle').html('<tr><td colspan="6" class="text-center py-4 text-muted"><span class="spinner-border spinner-border-sm me-2"></span>Carregando dados da pauta...</td></tr>');

        const dados = {};
        if (dataInicio) dados.data_inicio = dataInicio;
        if (dataFim) dados.data_fim = dataFim;

        $.ajax({
            url: rotasIntimacao.controlePeriodo,
            method: "GET",
            data: dados,
            success: function (response) {
                if (response.success && response.data) {
                    cacheIntimacoesControle = response.data;
                    processarDadosControle(response.data);
                    renderizarPautaControle(filtroControleAtivo);
                } else {
                    $corpoTabela.html('<tr><td colspan="6" class="text-center py-4 text-muted">Nenhuma intimação encontrada no período selecionado.</td></tr>');
                }
            },
            error: function (xhr) {
                const erro = xhr.responseJSON?.message || 'Erro ao carregar pauta do cartório';
                $corpoTabela.html('<tr><td colspan="6" class="text-center py-4 text-danger">' + erro + '</td></tr>');
                console.error('Erro no controle:', xhr);
            }
        });
    }

    function processarDadosControle(intimacoes) {
        const hoje = new Date();
        const amanha = new Date(hoje);
        amanha.setDate(amanha.getDate() + 1);

        const hojeFormatada = hoje.toLocaleDateString('pt-BR');
        const amanhaFormatada = amanha.toLocaleDateString('pt-BR');

        let contadorHoje = 0;
        let contadorAmanha = 0;
        let contadorSemana = 0;
        let contadorFaltas = 0;
        let contadorTotal = intimacoes.length;

        intimacoes.forEach(function (intimacao) {
            const dataOitivaTexto = formatarDataParaInput(intimacao.dataoitiva);
            const situacao = (intimacao.situacao || 'PENDENTE').toUpperCase();

            if (situacao === 'NÃO COMPARECEU') {
                contadorFaltas++;
            }

            if (dataOitivaTexto) {
                const dataOitiva = converterDataParaObjeto(dataOitivaTexto);
                if (dataOitiva) {
                    const diffDias = Math.ceil((dataOitiva - hoje) / (1000 * 60 * 60 * 24));

                    if (dataOitivaTexto === hojeFormatada) {
                        contadorHoje++;
                    }
                    if (dataOitivaTexto === amanhaFormatada) {
                        contadorAmanha++;
                    }
                    if (diffDias >= 0 && diffDias <= 7) {
                        contadorSemana++;
                    }
                }
            }
        });

        // Atualizar KPIs superiores
        $('#contador-hoje').text(contadorHoje);
        $('#contador-amanha').text(contadorAmanha);
        $('#contador-semana').text(contadorSemana);
        $('#contador-faltas').text(contadorFaltas);
        $('#contador-total').text(contadorTotal);
    }

    function renderizarPautaControle(tipoFiltro) {
        filtroControleAtivo = tipoFiltro;
        const $corpoTabela = $('#corpoTabelaControle').empty();

        // Destacar o botão de filtro ativo sem apagar os outros
        $('.btn-filtro-rapido').each(function() {
            const $btn = $(this);
            const filtro = $btn.data('filtro');
            if (filtro === 'faltas') {
                $btn.removeClass('btn-danger text-white active').addClass('btn-outline-danger');
            } else if (filtro === 'todos') {
                $btn.removeClass('btn-dark text-white active').addClass('btn-outline-dark');
            } else {
                $btn.removeClass('btn-primary text-white active').addClass('btn-outline-primary');
            }
        });

        const $btnAtivo = $(`.btn-filtro-rapido[data-filtro="${tipoFiltro}"]`);
        if (tipoFiltro === 'faltas') {
            $btnAtivo.removeClass('btn-outline-danger').addClass('btn-danger text-white active');
        } else if (tipoFiltro === 'todos') {
            $btnAtivo.removeClass('btn-outline-dark').addClass('btn-dark text-white active');
        } else {
            $btnAtivo.removeClass('btn-outline-primary').addClass('btn-primary text-white active');
        }

        const hoje = new Date();
        const amanha = new Date(hoje);
        amanha.setDate(amanha.getDate() + 1);

        const hojeFormatada = hoje.toLocaleDateString('pt-BR');
        const amanhaFormatada = amanha.toLocaleDateString('pt-BR');

        const filtrados = cacheIntimacoesControle.filter(function (item) {
            const dataOitivaTexto = formatarDataParaInput(item.dataoitiva);
            const situacao = (item.situacao || 'PENDENTE').toUpperCase();

            if (tipoFiltro === 'faltas') {
                return situacao === 'NÃO COMPARECEU';
            }
            if (tipoFiltro === 'todos') {
                return true;
            }
            if (!dataOitivaTexto) return false;

            const dataOitiva = converterDataParaObjeto(dataOitivaTexto);
            if (!dataOitiva) return false;

            const diffDias = Math.ceil((dataOitiva - hoje) / (1000 * 60 * 60 * 24));

            if (tipoFiltro === 'hoje') {
                return dataOitivaTexto === hojeFormatada;
            }
            if (tipoFiltro === 'amanha') {
                return dataOitivaTexto === amanhaFormatada;
            }
            if (tipoFiltro === 'semana') {
                return diffDias >= 0 && diffDias <= 7;
            }
            return true;
        });

        if (filtrados.length === 0) {
            $corpoTabela.html(`<tr><td colspan="6" class="text-center py-4 text-muted">Nenhuma intimação para o filtro selecionado (<strong>${tipoFiltro.toUpperCase()}</strong>).</td></tr>`);
            return;
        }

        // Ordenar por data da oitiva e hora
        filtrados.sort((a, b) => {
            const dataA = a.dataoitiva || '';
            const dataB = b.dataoitiva || '';
            if (dataA !== dataB) return dataA.localeCompare(dataB);
            return (a.hora || '').localeCompare(b.hora || '');
        });

        filtrados.forEach(function (item) {
            const dataOitivaFormatada = formatarDataParaInput(item.dataoitiva) || '-';
            const horaFormatada = item.hora ? ` às <strong>${item.hora}h</strong>` : '';
            const situacao = (item.situacao || 'PENDENTE').toUpperCase();

            let badgeSituacao = '';
            if (situacao === 'PENDENTE') badgeSituacao = '<span class="badge bg-warning bg-opacity-25 text-warning border border-warning text-dark px-2 py-1"><i class="bi bi-hourglass-split me-1"></i>PENDENTE</span>';
            else if (situacao === 'COMPARECEU') badgeSituacao = '<span class="badge bg-success bg-opacity-25 text-success border border-success px-2 py-1"><i class="bi bi-check-circle me-1"></i>COMPARECEU</span>';
            else if (situacao === 'NÃO COMPARECEU') badgeSituacao = '<span class="badge bg-danger bg-opacity-25 text-danger border border-danger px-2 py-1"><i class="bi bi-x-circle me-1"></i>FALTOU</span>';
            else if (situacao === 'REMARCADO') badgeSituacao = '<span class="badge bg-info bg-opacity-25 text-info border border-info text-dark px-2 py-1"><i class="bi bi-calendar-event me-1"></i>REMARCADO</span>';
            else badgeSituacao = `<span class="badge bg-secondary px-2 py-1">${situacao}</span>`;

            const telExibicao = item.Telefone 
                ? `<a href="https://api.whatsapp.com/send?phone=55${item.Telefone.replace(/\D/g, '')}" target="_blank" class="text-decoration-none text-success fw-semibold"><i class="bi bi-whatsapp me-1"></i>${item.Telefone}</a>` 
                : '<span class="text-muted">-</span>';

            const $tr = $(`
                <tr class="${situacao === 'NÃO COMPARECEU' ? 'table-danger' : ''}">
                    <td><i class="bi bi-clock-history text-primary me-1"></i>${dataOitivaFormatada}${horaFormatada}</td>
                    <td>
                        <span class="badge bg-light text-dark border px-2 py-1" style="font-family: monospace; font-size: 8.5pt; letter-spacing: 0.5px;">
                            <i class="bi bi-file-earmark-text text-primary me-1"></i>${item.BOE || 'S/N'}
                        </span>
                    </td>
                    <td class="fw-bold text-dark">${item.Nome || '-'}</td>
                    <td>${telExibicao}</td>
                    <td class="text-center">${badgeSituacao}</td>
                    <td class="text-center">
                        <button type="button" class="btn btn-sm btn-outline-primary py-0 px-2 btn-selecionar-intimacao" data-id="${item.id}" title="Carregar no Formulário Principal">
                            <i class="bi bi-box-arrow-in-up-right me-1"></i>Abrir
                        </button>
                    </td>
                </tr>
            `);
            $corpoTabela.append($tr);
        });
    }

    // Filtros rápidos da pauta do cartório
    $(document).off('click', '.btn-filtro-rapido').on('click', '.btn-filtro-rapido', function () {
        const filtro = $(this).data('filtro');
        renderizarPautaControle(filtro);
    });

    // === EVENTOS ===

    // Evento para preencher data completa quando data for alterada
    $('#inputDataIntimacao').off('change').on('change', function () {
        const dataCompleta = preencherDataCompleta($(this).val());
        $('#inputDataCompIntimacao').val(dataCompleta);
    });

    // Eventos dos botões principais
    $('#btnNovoIntimacao').off('click').click(novoIntimacao);
    $('#btnSalvarIntimacao').off('click').on('click', salvarIntimacao);
    $('#btnEditarIntimacao').off('click').click(editarIntimacao);
    $('#btnExcluirIntimacao').off('click').click(excluirIntimacao);
    $('#btnLimparIntimacao').off('click').click(limparFormularioIntimacao);
    $('#btnFecharIntimacao').off('click').click(function () {
        try {
            if (window.parent && window.parent !== window) {
                window.parent.postMessage({ type: 'close-subtab', id: 'aba-intimacoes' }, '*');
            }
        } catch (e) { }
    });

    // ✅✅✅ EVENTO DO BOTÃO DE IMPRESSÃO - ADICIONADO
    $('#btnImprimirIntimacao').off('click').click(imprimirIntimacao);

    // ✅ NOVO: Atalhos rápidos de Data da Oitiva
    $(document).off('click', '.btn-atalho-data').on('click', '.btn-atalho-data', function() {
        const dias = parseInt($(this).data('dias'), 10) || 1;
        const d = new Date();
        d.setDate(d.getDate() + dias);
        const dia = String(d.getDate()).padStart(2, '0');
        const mes = String(d.getMonth() + 1).padStart(2, '0');
        const ano = d.getFullYear();
        $('#inputDataOitivaIntimacao').val(`${dia}/${mes}/${ano}`).trigger('change');
    });

    // ✅ NOVO: Atalhos rápidos de Horário
    $(document).off('click', '.btn-atalho-hora').on('click', '.btn-atalho-hora', function() {
        const hora = $(this).data('hora');
        $('#inputHorarioIntimacao').val(hora).trigger('change');
    });

    // ✅ NOVO: Enviar Notificação via WhatsApp (Estrutura Direta, Humana e Oficial)
    $('#btnWhatsappIntimacao').off('click').click(function() {
        const nome = $('#inputNomeIntimacao').val() || 'Senhor(a)';
        let tel = ($('#inputTelefoneIntimacao').val() || '').replace(/\D/g, '');
        const dataOitiva = $('#inputDataOitivaIntimacao').val() || '___/___/______';
        const horaOitiva = $('#inputHorarioIntimacao').val() || '__:__h';
        const delegacia = $('#inputDelegaciaIntimacao').val() || '167ª Circunscrição';
        const cidade = $('#inputCidadeIntimacao').val() || 'Afogados da Ingazeira';
        const condicao = $('#inputCondicaoIntimacao').val() || 'TESTEMUNHA';
        const boe = $('#inputReferenciaIntimacao').val() || 'NÃO INFORMADO';

        if (!tel) {
            Swal.fire('Telefone não informado', 'Preencha o telefone do intimado para abrir a conversa no WhatsApp.', 'warning');
            return;
        }

        // Normalização do número de telefone brasileiro
        if (tel.length <= 9) {
            tel = '87' + tel; // Padrão da região se digitado sem DDD
        }
        if (!tel.startsWith('55')) {
            tel = '55' + tel;
        }

        // Determinação textual da condição
        let condicaoTexto = 'prestar depoimento na condição de *TESTEMUNHA*';
        if (condicao.includes('VIT')) {
            condicaoTexto = 'prestar declarações na condição de *VÍTIMA*';
        } else if (condicao.includes('INV') || condicao.includes('AUT')) {
            condicaoTexto = 'ser interrogado(a) na condição de *INVESTIGADO(A)*';
        } else if (condicao.includes('DEC')) {
            condicaoTexto = 'prestar declarações pertinentes ao fato';
        }

        const msg = `Prezado(a) *${nome.toUpperCase()}*,\n\nAqui é da *Delegacia de Polícia Civil (${delegacia})* em *${cidade}/PE*.\n\nEntramos em contato para formalizar sua *INTIMAÇÃO POLICIAL*, a fim de ${condicaoTexto}, referente ao Boletim de Ocorrência nº *${boe}*.\n\n🗓️ *Data do comparecimento:* ${dataOitiva}\n⏰ *Horário:* ${horaOitiva} horas\n📍 *Local:* Delegacia de Polícia – ${cidade}/PE\n🪪 *Documentação:* Favor comparecer munido(a) de documento oficial com foto (RG, CNH) e CPF.\n\n⚠️ *Aviso Legal:* Solicitamos pontualidade. O não comparecimento injustificado poderá ensejar condução coercitiva e apuração por crime de desobediência (Art. 330 do Código Penal).\n\n_Determinação da Autoridade Policial, Titular desta Unidade._\n\n📲 *Por favor, responda a esta mensagem digitando "CIENTE" para confirmarmos o recebimento.*`;

        const url = `https://api.whatsapp.com/send?phone=${tel}&text=${encodeURIComponent(msg)}`;
        window.open(url, '_blank');
    });

    // Evento do botão pesquisar
    $('#btnPesquisarIntimacao').off('click').click(pesquisarIntimacoes);

    // Evento para pesquisa ao pressionar Enter no campo de pesquisa
    $('#termoPesquisaIntimacao').off('keypress').on('keypress', function (e) {
        if (e.which === 13) {
            pesquisarIntimacoes();
        }
    });

    // Evento para selecionar intimação da tabela
    $(document).off('click', '.btn-selecionar-intimacao').on('click', '.btn-selecionar-intimacao', function () {
        const id = $(this).data('id');
        carregarDadosIntimacao(id);
    });

    // Evento de confirmação de exclusão
    $('#btnConfirmarExclusaoIntimacao').off('click').click(confirmarExclusaoIntimacao);

    // === EVENTOS PARA A NOVA ABA DE CONTROLE ===

    // Quando a aba de controle for mostrada
    $('a[href="#controle-intimacao"]').off('shown.bs.tab').on('shown.bs.tab', function () {
        carregarControleIntimacoes();
    });

    // Botão filtrar
    $('#btnFiltrarIntimacoes').off('click').click(function () {
        const dataInicio = $('#filtroDataInicio').val();
        const dataFim = $('#filtroDataFim').val();

        carregarControleIntimacoes(dataInicio, dataFim);
    });

    // Ver detalhes de um período
    $(document).off('click', '.btn-ver-detalhes-periodo').on('click', '.btn-ver-detalhes-periodo', function () {
        const periodo = $(this).data('periodo');
        mostrarDetalhesPeriodo(periodo);
    });

    // === INICIALIZAÇÃO AUTOMÁTICA ===
    function inicializarIntimacao() {
        // ✅ CORREÇÃO: Preencher data atual no formato correto (DD/MM/AAAA)
        const dataAtual = new Date();
        const dia = String(dataAtual.getDate()).padStart(2, '0');
        const mes = String(dataAtual.getMonth() + 1).padStart(2, '0');
        const ano = dataAtual.getFullYear();
        const dataFormatada = `${dia}/${mes}/${ano}`;

        $('#inputDataIntimacao').val(dataFormatada);
        $('#inputDataIntimacao').trigger('change');

        // Inicializar Flatpickr nos campos data (igual ao administrativo)
        const localePt = (window.flatpickr && flatpickr.l10ns && flatpickr.l10ns.pt) ? flatpickr.l10ns.pt : 'default';

        flatpickr("#inputDataIntimacao", {
            dateFormat: "d/m/Y",
            allowInput: true,
            locale: localePt
        });

        flatpickr("#inputDataOitivaIntimacao", {
            dateFormat: "d/m/Y",
            allowInput: true,
            locale: localePt
        });

        flatpickr("#inputHorarioIntimacao", {
            enableTime: true,
            noCalendar: true,
            dateFormat: "H:i",
            time_24hr: true,
            allowInput: true,
            locale: localePt
        });

        // Desabilitar botões inicialmente
        $('#btnEditarIntimacao, #btnExcluirIntimacao').prop('disabled', true);

        // Preencher datas padrão nos filtros
        const hoje = new Date();
        const umaSemana = new Date(hoje);
        umaSemana.setDate(umaSemana.getDate() + 30); // 30 dias para ver mais dados

        $('#filtroDataInicio').val(hoje.toISOString().split('T')[0]);
        $('#filtroDataFim').val(umaSemana.toISOString().split('T')[0]);

        // ✅ CARREGAR ÚLTIMAS INTIMAÇÕES AUTOMATICAMENTE AO INICIAR
        carregarUltimasIntimacoes();

        // Configurar comunicação entre abas
        configurarComunicacaoEntreAbas();

        // ✅ NOVO: Configurar autocomplete para campos
        setupAutocompleteIntimacao();

        console.log('✅ IntimacaoApp inicializada com sucesso!');
        console.log('✅ Sistema de preenchimento automático ativado!');
    }

    // === FUNÇÃO PARA CONFIGURAR AUTOCOMPLETE ===
    function setupAutocompleteIntimacao() {
        const dadosAutocomplete = {
            delegacias: ["167ª Circunscrição", "Delegacia de Plantão", "Delegacia da Mulher"],
            cidades: ["Afogados da Ingazeira", "Recife", "Caruaru", "Petrolina", "Garanhuns"],
            delegados: ["Leandro Miranda Mai", "Israel Lima Braga Rubis", "Joedna Maria Soares Gomes", "Antonio Junior de Lima e Silva", "Vicktor de Araújo Melo"],
            escrivoes: ["Vandeleys da Silva Lima", "Marcos Antonio da Silva"]
        };

        // Helper para configurar
        const configAutocomplete = (selector, source) => {
            $(selector).autocomplete({
                source: source,
                minLength: 0,
                delay: 300
            }).focus(function () {
                $(this).autocomplete("search", "");
            });
        };

        configAutocomplete("#inputDelegadoIntimacao", dadosAutocomplete.delegados);
        configAutocomplete("#inputEscrivaoIntimacao", dadosAutocomplete.escrivoes);
        configAutocomplete("#inputDelegaciaIntimacao", dadosAutocomplete.delegacias);
        configAutocomplete("#inputCidadeIntimacao", dadosAutocomplete.cidades);

        console.log('✅ Autocomplete configurado para Intimação');
    }

    // Inicializar quando documento estiver pronto
    inicializarIntimacao();

    // ✅ Preenchimento Automático via Parâmetros de URL (vindo de Autor, Vítima, Testemunha, etc.)
    try {
        const urlParams = new URLSearchParams(window.location.search);
        const pNome = urlParams.get('nome');
        const pTelefone = urlParams.get('telefone');
        const pEndereco = urlParams.get('endereco');
        const pBoe = urlParams.get('boe');
        const pCondicao = urlParams.get('condicao');
        const pDelegado = urlParams.get('delegado');
        const pEscrivao = urlParams.get('escrivao');
        const pDelegacia = urlParams.get('delegacia');
        const pCidade = urlParams.get('cidade');
        const pId = urlParams.get('id') || urlParams.get('pessoa_id');

        if (pNome || pBoe) {
            console.log('📥 Recebendo dados via URL para Intimação:', { pNome, pBoe, pCondicao });
            if (pBoe) $('#inputReferenciaIntimacao').val(pBoe);
            if (pCondicao) $('#inputCondicaoIntimacao').val(pCondicao);
            if (pNome) $('#inputNomeIntimacao').val(pNome);
            if (pTelefone) $('#inputTelefoneIntimacao').val(pTelefone);
            if (pEndereco) $('#inputEnderecoIntimacao').val(pEndereco);
            if (pDelegado) $('#inputDelegadoIntimacao').val(pDelegado);
            if (pEscrivao) $('#inputEscrivaoIntimacao').val(pEscrivao);
            if (pDelegacia) $('#inputDelegaciaIntimacao').val(pDelegacia);
            if (pCidade) $('#inputCidadeIntimacao').val(pCidade);

            // Buscar dados complementares no backend (qualificação e dados do procedimento)
            $.ajax({
                url: '/intimacao/buscar-dados-preenchimento',
                method: 'GET',
                data: {
                    boe: pBoe || '',
                    nome: pNome || '',
                    id: pId || ''
                },
                success: function (resp) {
                    if (resp && resp.success) {
                        if (resp.telefone && !$('#inputTelefoneIntimacao').val()) {
                            $('#inputTelefoneIntimacao').val(resp.telefone);
                        }
                        if (resp.endereco && !$('#inputEnderecoIntimacao').val()) {
                            $('#inputEnderecoIntimacao').val(resp.endereco);
                        }
                        if (resp.delegado && !$('#inputDelegadoIntimacao').val()) {
                            $('#inputDelegadoIntimacao').val(resp.delegado);
                        }
                        if (resp.escrivao && !$('#inputEscrivaoIntimacao').val()) {
                            $('#inputEscrivaoIntimacao').val(resp.escrivao);
                        }
                        if (resp.delegacia && !$('#inputDelegaciaIntimacao').val()) {
                            $('#inputDelegaciaIntimacao').val(resp.delegacia);
                        }
                        if (resp.cidade && !$('#inputCidadeIntimacao').val()) {
                            $('#inputCidadeIntimacao').val(resp.cidade);
                        }
                        if (resp.data_cadastro && !$('#inputDataIntimacao').val()) {
                            $('#inputDataIntimacao').val(resp.data_cadastro).trigger('change');
                        }
                    }
                }
            });

            // Foco suave na data da oitiva para agendamento direto
            setTimeout(function () {
                const $campoData = $('#inputDataOitivaIntimacao');
                $campoData.focus();
                $campoData.addClass('is-valid border-primary shadow');
                setTimeout(() => {
                    $campoData.removeClass('is-valid shadow');
                }, 4000);
            }, 400);
        }
    } catch (e) {
        console.error('Erro ao ler URLSearchParams na Intimação:', e);
    }
};

$(document).ready(function () {
    if (window.initIntimacaoIfPresent) {
        window.initIntimacaoIfPresent();
    }
});

// ✅ Função IMPORTADA do script.js para parsing robusto no Frontend
// Colocada no escopo global para garantir acesso
function extrairDetalhesDoTexto(nome, texto) {
    try {
        if (!texto || !nome) return null;

        // Normaliza para busca no texto (remove espaços extras)
        const escapeRegExp = (string) => string.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');

        // 1. Encontra o início do bloco da pessoa
        // Tenta encontrar o nome seguido de "(presente" ou "(não presente"
        const nomeRegexStr = escapeRegExp(nome) + '\\s*\\n\\s*\\((?:não\\s+)?presente';
        let nomeRe = new RegExp(nomeRegexStr, 'i');
        let m = nomeRe.exec(texto);

        // Fallback: Tenta só o nome
        if (!m) {
            nomeRe = new RegExp(escapeRegExp(nome), 'i');
            m = nomeRe.exec(texto);
        }

        if (!m) return null;

        const start = m.index;

        // 2. Define o fim do bloco
        const restoTexto = texto.substring(start + 1);
        const fimRe = /\n[A-ZÁÀÂÃÉÈÊÍÏÓÔÕÖÚÇÑ\s]+\s*\n\s*\((?:não\s+)?presente|Objetos|Complemento|Condutor da ocorrência/i;
        const mFim = fimRe.exec(restoTexto);

        const end = mFim ? (start + 1 + mFim.index) : Math.min(texto.length, start + 3000);
        const bloco = texto.substring(start, end);

        console.log(`📝 Parsing Front para "${nome}": Bloco encontrado (${bloco.length} chars)`);

        // Helper
        const cap = (regex) => {
            const m = regex.exec(bloco);
            return m ? m[1].trim() : '';
        };

        // Extração de Telefone Aprimorada (Multi-linha e ignora traços)
        let telefone = cap(/(?:Telefones?\s+Celulares?|Telefone|Celular).*:\s*([^\n]+)/i);
        // Se falhar ou estiver vazio, tenta olhar na próxima linha explicitamente
        if (!telefone || telefone.trim() === '-' || telefone.length < 5) {
            const mTel = /(?:Telefones?\s+Celulares?|Telefone|Celular).*:\s*(?:\r\n|\n|\r)\s*(?:-\s*)?([0-9\(\)\s-]{8,})/i.exec(bloco);
            if (mTel) telefone = mTel[1].trim();
        }
        // Limpeza de bullet point (ex: "- (87)...")
        if (telefone) telefone = telefone.replace(/^-\s*/, '');

        console.log(`   📞 Telefone extraído: "${telefone}"`);

        return {
            endereco: cap(/(?:Endere[çc]o\s+(?:Residencial|Comercial)|Endere[çc]o|Resid[êe]ncia|Morada).*:\s*([^\n]+)/i),
            telefone: telefone,
            rg: cap(/RG:\s*([0-9A-Za-z\.\-\/]+)/i),
            cpf: cap(/CPF:\s*([0-9\.\-]+)/i),
            mae: cap(/M[ãa]e:\s*([^;\n]+)/i),
            pai: cap(/Pai:\s*([^;\n]+)/i),
            nascimento: cap(/(?:Data de Nascimento|Nascimento):\s*(\d{1,2}\/\d{1,2}\/\d{4})/i)
        };
    } catch (e) {
        console.error('Erro no parsing frontend:', e);
        return null;
    }
}
