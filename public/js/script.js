// script_ip.js - Código reorganizado COM FALLBACK PARA VÍNCULOS E AUTOCOMPLETE DE DOCUMENTOS
// Objeto principal para encapsular toda a funcionalidade
window.ocTabs = window.ocTabs || {};
window.ocTabs.ensureTab = function (id, label, linkId) {
    if (!document.getElementById(linkId)) {
        $('#subAbasInicio').append(
            `<li class="nav-item"><a class="nav-link" id="${linkId}" data-bs-toggle="tab" href="#${id}" role="tab">${label}</a></li>`
        );
    }
    const el = document.getElementById(linkId);
    if (el) new bootstrap.Tab(el).show();
};
window.ocTabs.closeTab = function (id, linkId) {
    const link = document.getElementById(linkId);
    if (link && link.parentElement) link.parentElement.remove();
    const pane = document.getElementById(id);
    if (pane) {
        pane.classList.remove('show', 'active');
    }
    const apfdLink = document.querySelector('#subAbasInicio a[href="#dados"]');
    if (apfdLink) new bootstrap.Tab(apfdLink).show();
};

// Global Modal Helpers removidos. Agora residentes em public/js/core.js

window.OcorrenciasApp = {
    init: function () {
        this.currentId = null;
        this.setupMasks();
        this.setupAutocomplete();
        this.setupDocumentosAutocomplete();
        this.setupEnvolvidos(); // ✅ NOVO: Inicializar sistema de envolvidos
        this.bindEvents();
        this.resetForms();
        this.preencherDataAtual();

        // Resetar estados dos botões
        $('#btnSalvar').prop('disabled', false).html('<i class="bi bi-save"></i> Salvar');
        $('#btnEditar').prop('disabled', true).html('<i class="bi bi-pencil-square"></i> Editar');
        $('#btnExcluir').prop('disabled', true);

        // Atualizar badges de itens pendentes (celulares/veículos) removido
        
        // ✅ NOVO: Escutar eventos de outras abas para atualizar os chips
        try {
            const channel = new BroadcastChannel('sisdepol_events');
            channel.onmessage = (event) => {
                if (event.data && event.data.type === 'oitiva_salva') {
                    const currentBoe = $('#inputBOE').val();
                    // Se a aba principal estiver com o mesmo BOE aberto, recarrega os vínculos
                    if (currentBoe && currentBoe === event.data.boe) {
                        console.log('📡 [Broadcast] Oitiva salva em outra aba. Atualizando chips...');
                        this.carregarVinculosDoBoe(currentBoe);
                        if (window.TarefasAndamento && this.currentId) {
                            window.TarefasAndamento.carregar(this.currentId);
                        }
                    }
                }
            };
        } catch(e) {
            console.error('BroadcastChannel não suportado', e);
        }
    },

    setupMasks: function () {
        $('#inputData').mask('00/00/0000');
        $('#inputIP').mask('0000.0000.000000-00', {
            placeholder: "____.____.______-__",
            reverse: true
        });
    },

    setupAutocomplete: function () {
        const dadosAutocomplete = {
            delegacias: ["167ª Circunscrição", "Delegacia de Plantão", "Delegacia da Mulher"],
            cidades: ["Afogados da Ingazeira", "Recife", "Caruaru", "Petrolina", "Garanhuns"],
            delegados: ["Leandro Miranda Mai", "Israel Lima Braga Rubis", "Joedna Maria Soares Gomes", "Antonio Junior de Lima e Silva", "Vicktor de Araújo Melo"],
            escrivoes: ["Vandeleys da Silva Lima", "Marcos Antonio da Silva"],
            policiais: ["Vandeleys da Silva Lima", "Marcos Antonio da Silva", "José Carlos", "Maria da Silva"]
        };
        $("#inputDelegado").autocomplete({
            source: dadosAutocomplete.delegados,
            minLength: 0,
            delay: 300
        }).focus(function () {
            $(this).autocomplete("search", "");
        });
        $("#inputEscrivao").autocomplete({
            source: dadosAutocomplete.escrivoes,
            minLength: 0,
            delay: 300
        }).focus(function () {
            $(this).autocomplete("search", "");
        });
        $("#inputDelegacia").autocomplete({
            source: dadosAutocomplete.delegacias,
            minLength: 0,
            delay: 300
        }).focus(function () {
            $(this).autocomplete("search", "");
        });
        $("#inputCidade").autocomplete({
            source: dadosAutocomplete.cidades,
            minLength: 0,
            delay: 300
        }).focus(function () {
            $(this).autocomplete("search", "");
        });
    },

    // ✅ NOVO: Sistema de envolvidos
    setupEnvolvidos: function () {
        this.envolvidos = {
            vitimas: [], autores: [], testemunhas: [], condutores: [], outros: []
        };
        this.vinculos = {
            vitimas: [], autores: [], testemunhas: [], condutores: [], outros: []
        };
        this.isOwner = true;
        this.ownerName = null;
        this.pollingSugestoes = null;
        this.detalhes = { AUTOR: {}, VITIMA: {}, TESTEMUNHA: {} };

        this.bindEnvolvidosEvents();
    },

    normalizarNome: function (nome) {
        if (!nome) return '';
        // Remove prefixos comuns do BOE PMPE antes de normalizar acentos
        let n = nome.replace(/^(?:FISICA\s+PESSOA|JURIDICA\s+PESSOA|FISICA|JURIDICA):\s*/i, '');
        return n
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '')
            .toUpperCase()
            .replace(/\s+/g, ' ')
            .trim();
    },

    obterDadosImportadosPorNome: function (nome) {
        const base = this.dadosImportados || {};
        if (!nome) return null;
        if (base[nome]) return base[nome];
        const alvo = this.normalizarNome(nome);
        for (const k in base) {
            if (this.normalizarNome(k) === alvo) return base[k];
        }
        return null;
    },

    extrairDetalhesDoTexto: function (nome) {
        try {
            const texto = this.textoBoeImportado || '';
            if (!texto || !nome) return null;

            // Normaliza para busca no texto (remove espaços extras)
            const nomeBusca = nome.trim().replace(/\s+/g, '\\s+');
            const escape = (s) => s.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');

            // Encontra o início do bloco da pessoa
            // Procura pelo nome seguido de algum separador comum ou fim de linha,
            // mas tenta garantir que é o cabeçalho da pessoa (ex: "NOME (situação)")
            // 1. Tenta encontrar o nome seguido de "(presente" ou "(não presente" para garantir que é o bloco de detalhes
            // Regex: Nome + quebra de linha + ( + (não)? presente
            const escapeRegExp = (string) => string.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
            const nomeRegexStr = escapeRegExp(nome) + '\\s*\\n\\s*\\((?:não\\s+)?presente';
            let nomeRe = new RegExp(nomeRegexStr, 'i');
            let m = nomeRe.exec(texto);

            // Fallback: Se não achar com o status, tenta só o nome (mas é arriscado pegar o resumo)
            if (!m) {
                console.log('⚠️ Bloco detalhado não encontrado com status, tentando apenas nome...');
                nomeRe = new RegExp(escapeRegExp(nome), 'i');
                m = nomeRe.exec(texto);
            }

            if (!m) return null;

            const start = m.index;

            // 2. Define o fim do bloco para não invadir os dados de outra pessoa
            // Procura o próximo "padrão de pessoa" (Nome em caps + \n + (presente...) ou palavras chave de fim de seção
            const restoTexto = texto.substring(start + 1); // +1 para não achar a própria pessoa

            // Regex para identificar o início da PRÓXIMA pessoa: Linha com letras maiúsculas seguida de (presente...)
            // Ou seções que encerram a lista de pessoas: "Objetos", "Complemento", "Condutor da ocorrência"
            const fimRe = /\n[A-ZÁÀÂÃÉÈÊÍÏÓÔÕÖÚÇÑ\s]+\s*\n\s*\((?:não\s+)?presente|Objetos|Complemento|Condutor da ocorrência/i;
            const mFim = fimRe.exec(restoTexto);

            const end = mFim ? (start + 1 + mFim.index) : Math.min(texto.length, start + 3000);

            const bloco = texto.substring(start, end);
            console.log('📝 Bloco de texto analisado (Escopado):', bloco);

            // Helper para capturar grupo 1 de regex
            const cap = (regex, returnMatch = false) => {
                const m = regex.exec(bloco);
                if (returnMatch) return m;
                return m ? m[1].trim() : '';
            };

            // Regexes robustas baseadas no BOE real
            const detalhes = {
                nome: nome,
                alcunha: cap(/(?:Alcunha|Apelido):\s*([^;\n]+)/i),

                nascimento: (function () {
                    const m = cap(/(?:Data de Nascimento|Nascimento):\s*(\d{1,2})\/(\d{1,2})\/(\d{4})/i, true);
                    if (m) {
                        return `${m[1].padStart(2, '0')}/${m[2].padStart(2, '0')}/${m[3]}`;
                    }
                    return cap(/(?:Data de Nascimento|Nascimento):\s*([^;\n]+)/i);
                })(),

                idade: cap(/Idade(?:\s+aparente)?:\s*(\d+)/i),
                // estado_civil: cap(/Estado\s+Civil:\s*([^;\n]+)/i),

                // Naturalidade: Removido - fallback causava sobreposição de dados (Python é preciso nisso)
                // naturalidade: ...

                instrucao: cap(/(?:Grau\s+de\s+Instru[çc][ãa]o|Escolaridade):\s*([^;\n]+)/i),
                profissao: cap(/(?:Profiss[ãa]o|Ocupa[çc][ãa]o):\s*([^;\n]+)/i),

                // RG: Pega de "Documentos: ... (RG)" ou "RG: ..."
                rg: (function () {
                    // Tenta pegar direto do bloco o padrão "... (RG)"
                    const mm = /([0-9A-Za-z\.\-\/]+)\s*\(RG\)/i.exec(bloco);
                    if (mm) return mm[1].trim();

                    // Fallback: Tenta pegar da linha "Documentos:" (caso esteja na mesma linha)
                    const d = cap(/Documentos:\s*([^\n]+)/i);
                    const mm2 = /([0-9A-Za-z\.\-\/]+)\s*\(RG\)/i.exec(d);
                    return mm2 ? mm2[1].trim() : cap(/RG:\s*([0-9A-Za-z\.\-\/]+)/i);
                })(),

                // CPF: Pega de "Documentos: ... (CPF)" ou "CPF: ..."
                cpf: (function () {
                    // Tenta pegar direto do bloco o padrão "... (CPF)"
                    // Aceita pontos e traços opcionais
                    const mm = /([0-9]{3}\.?[0-9]{3}\.?[0-9]{3}-?[0-9]{2})\s*\(CPF\)/i.exec(bloco);
                    let cpfRaw = mm ? mm[1].trim() : cap(/CPF:\s*([0-9\.\-]+)/i);

                    if (cpfRaw) {
                        // Remove tudo que não é dígito
                        const soNumeros = cpfRaw.replace(/\D/g, '');
                        if (soNumeros.length === 11) {
                            return soNumeros.replace(/(\d{3})(\d{3})(\d{3})(\d{2})/, '$1.$2.$3-$4');
                        }
                        return cpfRaw; // Retorna como achou se não tiver 11 dígitos
                    }
                    return '';
                })(),

                telefone: cap(/(?:Telefones?\s+Celulares?|Telefone|Celular):\s*([^;\n]+)/i),
                mae: cap(/M[ãa]e:\s*([^;\n]+)/i),
                pai: cap(/Pai:\s*([^;\n]+)/i),

                // Endereço: Pode conter ponto e vírgula, então pegamos até o final da linha (\n)
                endereco: cap(/(?:Endere[çc]o\s+(?:Residencial|Comercial)|Endere[çc]o|Resid[êe]ncia|Morada):\s*([^\n]+)/i)
            };

            // Limpeza final: remove campos vazios e "NÃO INFORMADO"
            Object.keys(detalhes).forEach(k => {
                if (!detalhes[k] || detalhes[k].toUpperCase().includes('NÃO INFORMADO')) {
                    delete detalhes[k];
                }
            });

            return Object.keys(detalhes).length > 1 ? detalhes : null; // > 1 porque 'nome' sempre tem
        } catch (e) {
            console.error('Erro na extração de detalhes:', e);
            return null;
        }
    },

    bindEnvolvidosEvents: function () {
        const ensureTab = window.ocTabs.ensureTab;

        // Listener do Modal de Escolha de Oitiva
        $('#btnConfirmarOitivaModal').off('click').on('click', () => {
            const data = window.__oitivaPendente;
            if (!data) return;

            const termoEscolhido = $('input[name="radioTipoOitiva"]:checked').val();
            if (!termoEscolhido) {
                window.mostrarErro('Selecione um tipo de termo.');
                return;
            }

            $('#modalEscolherOitiva').modal('hide');

            // Busca o texto salvo da oitiva e abre o editor já com o conteúdo
            $.ajax({
                url: `/apfd/detalhes/por-boe/${encodeURIComponent(data.boe)}/${data.pessoaId}/${data.papel}`,
                method: 'GET',
                cache: false,
                success: (resp) => {
                    console.log('🔍 [OITIVA] Resposta do backend:', JSON.stringify(resp).substring(0, 500));
                    let textoSalvo = (resp && resp.success && resp.data && resp.data.interrogatorio) ? resp.data.interrogatorio : '';
                    
                    // ✅ Não extraímos mais o texto! Mantemos o HTML completo exatamente como foi salvo
                    // para garantir 100% de fidelidade (WYSIWYG) no editor.
                    
                    console.log('🔍 [OITIVA] textoSalvo final:', textoSalvo ? `${textoSalvo.substring(0, 100)}... (${textoSalvo.length} chars)` : '(VAZIO)');
                    this.abrirEditorOitiva(termoEscolhido, data.boe, data.pessoaId, data.papel, textoSalvo);
                },
                error: (xhr) => {
                    console.error('❌ [OITIVA] Erro ao buscar oitiva:', xhr.status, xhr.responseText);
                    this.abrirEditorOitiva(termoEscolhido, data.boe, data.pessoaId, data.papel, '');
                }
            });
        });
        const limpar = (tipo) => {
            if (typeof window.limparCamposEnvolvido === 'function') {
                window.limparCamposEnvolvido(tipo);
            } else {
                // Fallback caso o módulo de chips não esteja carregado
                const btnMap = { vitimas: '#btnNovaVitima1', autores: '#btnNovoAutor1', testemunhas: '#btnNovaTestemunha1', condutores: '#btnNovoCondutor', outros: '#btnNovoOutro' };
                try { $(btnMap[tipo]).trigger('click'); } catch (e) { }
            }
        };

        // Abrir sub-aba Vítima
        $('#btnAddVitima').off('click').on('click', () => {
            limpar('vitimas');
            ensureTab('tab-vitima', 'Vítima', 'tabLinkVitima');
        });
        $('#inputVitima').off('keypress').on('keypress', (e) => {
            if (e.which === 13) {
                e.preventDefault();
                limpar('vitimas');
                const el = document.querySelector('#tabLinkVitima');
                if (el) new bootstrap.Tab(el).show();
            }
        });

        // Abrir sub-aba Autor
        $('#btnAddAutor').off('click').on('click', () => {
            limpar('autores');
            ensureTab('tab-autor', 'Autor', 'tabLinkAutor');
        });
        $('#inputAutor').off('keypress').on('keypress', (e) => {
            if (e.which === 13) {
                e.preventDefault();
                limpar('autores');
                const el = document.querySelector('#tabLinkAutor');
                if (el) new bootstrap.Tab(el).show();
            }
        });

        // Abrir sub-aba Testemunha
        $('#btnAddTestemunha').off('click').on('click', () => {
            limpar('testemunhas');
            ensureTab('tab-testemunha', 'Testemunha', 'tabLinkTestemunha');
        });
        $('#inputTestemunha').off('keypress').on('keypress', (e) => {
            if (e.which === 13) {
                e.preventDefault();
                limpar('testemunhas');
                const el = document.querySelector('#tabLinkTestemunha');
                if (el) new bootstrap.Tab(el).show();
            }
        });

        // Abrir sub-aba Condutor
        $('#btnAddCondutor').off('click').on('click', () => {
            ensureTab('tab-condutor', 'Condutor', 'tabLinkCondutor');
            setTimeout(() => { limpar('condutores'); }, 50);
        });

        $(document).off('click', '#btnFecharVitima1').on('click', '#btnFecharVitima1', () => {
            window.ocTabs.closeTab('tab-vitima', 'tabLinkVitima');
        });
        $(document).off('click', '#btnFecharAutor1').on('click', '#btnFecharAutor1', () => {
            window.ocTabs.closeTab('tab-autor', 'tabLinkAutor');
        });
        $(document).off('click', '#btnFecharTestemunha1').on('click', '#btnFecharTestemunha1', () => {
            window.ocTabs.closeTab('tab-testemunha', 'tabLinkTestemunha');
        });
        $(document).off('click', '#btnFecharCondutor').on('click', '#btnFecharCondutor', () => {
            window.ocTabs.closeTab('tab-condutor', 'tabLinkCondutor');
        });
        $('#inputCondutor').off('keypress').on('keypress', (e) => {
            if (e.which === 13) {
                e.preventDefault();
                const el = document.querySelector('#tabLinkCondutor');
                if (el) new bootstrap.Tab(el).show();
                setTimeout(() => { limpar('condutores'); }, 50);
            }
        });

        $('#btnConfirmarTrocaPapel').off('click').on('click', () => {
            const novoTipo = $('#selectNovoPapel').val();
            this.moverEnvolvido(novoTipo);
        });


        // ✅ NOVO: Adicionar Outros (Simples, sem abas)
        $('#btnAddOutro').off('click').on('click', () => {
            limpar('outros');
            window.ocTabs.ensureTab('tab-outro', 'Outros', 'tabLinkOutro');
        });
        $('#inputOutro').off('keypress').on('keypress', (e) => {
            if (e.which === 13) {
                e.preventDefault();
                limpar('outros');
                window.ocTabs.ensureTab('tab-outro', 'Outros', 'tabLinkOutro');
            }
        });
    },

    adicionarEnvolvido: function (tipo) {
        const input = $(`#input${tipo.charAt(0).toUpperCase() + tipo.slice(1)}`);
        const nome = input.val().trim();

        if (!nome) {
            this.mostrarErro(`Digite o nome da ${tipo}`);
            return;
        }

        this.envolvidos[tipo + 's'].push(nome);
        this.atualizarChips(tipo + 's');
        input.val('').focus();
    },

    removerEnvolvido: function (tipo, index) {
        const nomeRemovido = this.envolvidos[tipo][index];
        
        // 1. Remove dos arrays principais
        this.envolvidos[tipo].splice(index, 1);
        if (this.vinculos[tipo]) {
            this.vinculos[tipo].splice(index, 1);
        }

        // 2. Sincroniza com window.envolvidosChips (Persistência)
        if (window.envolvidosChips && window.envolvidosChips[tipo]) {
            const idxChip = window.envolvidosChips[tipo].findIndex(c => c.nome === nomeRemovido);
            if (idxChip > -1) {
                window.envolvidosChips[tipo].splice(idxChip, 1);
            }
        }
        
        this.atualizarChips(tipo);
        this.atualizarEstadoBotoes();
    },

    abrirModalTrocaPapel: function (tipo, index) {
        this.pendingSwitch = { tipo, index };
        // Prepara o select para não mostrar a opção ataul
        $('#selectNovoPapel option').prop('disabled', false);
        $('#selectNovoPapel option[value="' + tipo + '"]').prop('disabled', true);

        // Seleciona o primeiro não desabilitado
        const firstValid = $('#selectNovoPapel option:not(:disabled)').first().val();
        $('#selectNovoPapel').val(firstValid);

        $('#modalTrocarPapel').modal('show');
    },

    moverEnvolvido: function (novoTipo) {
        if (!this.pendingSwitch) return;

        const oldTipo = this.pendingSwitch.tipo;
        const index = this.pendingSwitch.index;

        // Recupera os dados
        const nome = this.envolvidos[oldTipo][index];
        const vinculo = (this.vinculos[oldTipo] && this.vinculos[oldTipo][index]) ? this.vinculos[oldTipo][index] : null;

        // Remove do antigo
        this.envolvidos[oldTipo].splice(index, 1);
        if (this.vinculos[oldTipo]) this.vinculos[oldTipo].splice(index, 1);

        // ✅ FIX: Se saiu de condutores, limpa os campos ocultos do formulário
        if (oldTipo === 'condutores') {
            $('#condutor_id').val('');
            $('#inputNomeCondutor').val('');
            if ($('#formCondutor').length) $('#formCondutor')[0].reset();
        }

        // Adiciona no novo
        this.envolvidos[novoTipo] = this.envolvidos[novoTipo] || [];
        this.envolvidos[novoTipo].push(nome);

        // ✅ FIX: Sincronizar com window.envolvidosChips (Persistência)
        if (window.envolvidosChips) {
            const arrOld = window.envolvidosChips[oldTipo];
            const arrNew = window.envolvidosChips[novoTipo];
            if (arrOld && arrNew) {
                const idxChip = arrOld.findIndex(c => c.nome === nome);
                if (idxChip > -1) {
                    const chipObj = arrOld.splice(idxChip, 1)[0];
                    arrNew.push(chipObj);
                } else {
                    // Se não achou (caso raro), cria um novo
                    arrNew.push({ nome: nome, id: null });
                }
            }
        }

        this.vinculos[novoTipo] = this.vinculos[novoTipo] || [];
        // Se tinha vínculo, tenta preservar a pessoa_id, mas reseta o vinculo_id pois é nova relação
        if (vinculo) {
            this.vinculos[novoTipo].push({
                nome: vinculo.nome,
                pessoa_id: vinculo.pessoa_id,
                vinculo_id: null
            });

            // ✅ FIX: Se moveu PARA condutores, preenche o ID oculto
            if (novoTipo === 'condutores' && vinculo.pessoa_id) {
                $('#condutor_id').val(vinculo.pessoa_id);
                $('#inputNomeCondutor').val(vinculo.nome || nome);
            }
        } else {
            this.vinculos[novoTipo].push(null);
            if (novoTipo === 'condutores') {
                $('#inputNomeCondutor').val(nome);
            }
        }

        // Atualiza UI
        this.atualizarChips(oldTipo);
        this.atualizarChips(novoTipo);
        this.atualizarEstadoBotoes();

        // ✅ FIX (17/08/2026): Persistir a troca de papel IMEDIATAMENTE no banco.
        // Antes dependia de clicar em "Editar"; se a validação falhasse (ex: Incidência Penal
        // vazia), a troca sumia ao reabrir o procedimento. Agora chama /boe/vinculos/adicionar
        // que também remove o papel antigo da mesma pessoa (hierarquia estrita: 1 papel por pessoa).
        const boeAtual = $('#inputBOE').val();
        if (boeAtual && vinculo && vinculo.pessoa_id) {
            const papelMap = {
                'vitimas': 'VITIMA',
                'autores': 'AUTOR',
                'testemunhas': 'TESTEMUNHA',
                'condutores': 'CONDUTOR',
                'outros': 'OUTRO'
            };
            const tipoNovo = papelMap[novoTipo];
            if (tipoNovo) {
                $.ajax({
                    url: '/boe/vinculos/adicionar',
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                    data: { boe: boeAtual, pessoa_id: vinculo.pessoa_id, tipo: tipoNovo },
                    success: (resp) => {
                        if (resp && resp.success) {
                            // Atualiza o vinculo_id do chip movido para o novo vínculo
                            const idxNovo = this.vinculos[novoTipo] ? this.vinculos[novoTipo].length - 1 : -1;
                            if (idxNovo > -1 && this.vinculos[novoTipo][idxNovo]) {
                                this.vinculos[novoTipo][idxNovo].vinculo_id = resp.vinculo_id || null;
                            }
                            console.log('✅ Troca de papel persistida:', nome, '->', novoTipo);
                        } else {
                            console.warn('⚠️ Falha ao persistir troca de papel:', resp && resp.message);
                        }
                    },
                    error: (xhr) => {
                        console.warn('⚠️ Erro ao persistir troca de papel:', xhr.responseJSON?.message || 'erro');
                    }
                });
            }
        }

        $('#modalTrocarPapel').modal('hide');
        this.pendingSwitch = null;
    },

    sincronizarComChipsModule: function () {
        if (!window.envolvidosChips) return;

        ['vitimas', 'autores', 'testemunhas', 'condutores', 'outros'].forEach(tipo => {
            const arr = this.envolvidos[tipo] || [];
            
            // Adiciona quem tá no app mas não tá no chips
            arr.forEach((nome, index) => {
                const vinc = (this.vinculos[tipo] && this.vinculos[tipo][index]) ? this.vinculos[tipo][index] : null;
                const pessoa_id = vinc ? (vinc.pessoa_id || null) : null;
                const vinculo_id = vinc ? (vinc.vinculo_id || null) : null;
                const detalhes = vinc ? (vinc.detalhes || null) : null;

                const existente = window.envolvidosChips[tipo].find(c => c.nome === nome);
                if (!existente) {
                    window.envolvidosChips[tipo].push({
                        id: pessoa_id || Date.now() + Math.random(),
                        vinculo_id: vinculo_id,
                        nome: nome,
                        dados: { id: pessoa_id, Nome: nome, ...detalhes }
                    });
                } else if (pessoa_id && !existente.id) {
                    existente.id = pessoa_id;
                    existente.vinculo_id = vinculo_id;
                    if (!existente.dados) existente.dados = {};
                    existente.dados.id = pessoa_id;
                }
            });
            
            // Remove quem tá no chips mas não tá no app
            window.envolvidosChips[tipo] = window.envolvidosChips[tipo].filter(c => arr.includes(c.nome));
        });
        console.log('🔄 Sincronizado OcorrenciasApp -> window.envolvidosChips', window.envolvidosChips);
    },

    atualizarChips: function (tipo) {
        const container = $(`#chips${tipo.charAt(0).toUpperCase() + tipo.slice(1)}`);
        container.empty();

        const currentUserName = $('.system-user').text().replace('Usuário: ', '').trim();
        const isOwner = this.isOwner !== undefined ? this.isOwner : true;

        this.envolvidos[tipo].forEach((nome, index) => {
            const vinculo = (this.vinculos[tipo] && this.vinculos[tipo][index]) ? this.vinculos[tipo][index] : null;
            const temVinculo = !!(vinculo && (vinculo.pessoa_id || vinculo.vinculo_id));
            
            // ✅ FIX: Se a sugestão foi feita pelo próprio usuário ou se ele é o dono adicionando agora, não é "pendente" para ele
            const statusOriginal = vinculo ? (vinculo.status_aprovacao || 'aprovado') : 'aprovado';
            const criadoPorNome = vinculo ? vinculo.criado_por_nome : null;
            const isMinhaSugestao = criadoPorNome && currentUserName && this.normalizarNome(criadoPorNome) === this.normalizarNome(currentUserName);
            // 🎯 Indicador de oitiva: pessoa tem oitiva/interrogatório salvo neste BOE?
            const temOitiva = !!(vinculo && vinculo.tem_oitiva);
            
            // Para efeitos de botões e cor orange, ignoramos se for o dono ou se for minha própria sugestão
            const isPendenteParaMim = statusOriginal === 'pendente' && !isOwner && !isMinhaSugestao;
            
            // Para o label "Sugestão de", mostramos sempre que não for minha própria
            const mostrarLabelSugestao = statusOriginal === 'pendente' && !isMinhaSugestao;

            if (!$('#premium-chip-styles').length) {
                $('head').append(`
                    <style id="premium-chip-styles">
                        .chip-premium {
                            border-radius: 6px;
                            padding: 0.35rem 0.5rem !important;
                            font-size: 0.78rem !important;
                            font-weight: 600;
                            letter-spacing: 0.2px;
                            border: 1px solid rgba(0,0,0,0.05);
                            transition: all 0.2s ease;
                            display: inline-flex;
                            align-items: center;
                            box-shadow: 0 1px 3px rgba(0,0,0,0.08);
                            color: white !important;
                            max-width: 100%;
                            box-sizing: border-box;
                        }
                        .chip-premium:hover {
                            transform: translateY(-1px);
                            box-shadow: 0 4px 6px rgba(0,0,0,0.12);
                        }
                        .chip-blue { background: linear-gradient(135deg, #0d6efd, #084298); border-color: #0b5ed7; }
                        .chip-red { background: linear-gradient(135deg, #dc3545, #9c2532); border-color: #b02a37; }
                        .chip-orange { background: linear-gradient(135deg, #fd7e14, #ca6510); border-color: #d9620b; color: white !important;}
                        .chip-orange .badge.bg-light { color: #000 !important; background: rgba(255,255,255,0.85) !important; }
                        .chip-com-oitiva { outline: 2px solid #198754; outline-offset: 1px; box-shadow: 0 0 0 3px rgba(25,135,84,0.25); }
                        
                        .chip-premium .btn-link {
                            color: rgba(255,255,255,0.75) !important;
                            transition: all 0.2s;
                            padding: 1px 2px !important;
                        }
                        .chip-premium .btn-link:hover {
                            color: #ffffff !important;
                            transform: scale(1.15);
                        }
                        .chip-premium .btn-close-white {
                            filter: invert(1) grayscale(100%) brightness(200%);
                            opacity: 0.6;
                            transition: all 0.2s;
                            margin-left: 0.25rem !important;
                        }
                        .chip-premium .btn-close-white:hover {
                            opacity: 1;
                            transform: scale(1.15);
                        }
                    </style>
                `);
            }

            // ✅ Cores baseadas no status
            let classeBadge = 'chip-premium ';
            
            if (isPendenteParaMim) {
                classeBadge += 'chip-orange'; // Laranja para pendente (para não-donos)
            } else if (temVinculo) {
                classeBadge += 'chip-blue'; // Azul para aprovado com vínculo
            } else {
                classeBadge += 'chip-red'; // Vermelho para sem vínculo no banco
            }

            // Botões de ação normais
            const btnEdit = `<button type="button" class="btn btn-sm btn-link text-white ms-2 btn-edit-chip p-0" data-tipo="${tipo}" data-index="${index}" title="Editar Detalhes"><i class="bi bi-pencil-square"></i></button>`;
            
            // Renderiza apenas se a permissão estiver ativa (ou não testada para fallback)
            const btnPrompt = (window._userPerms && window._userPerms.gerar_prompts === false) ? '' : `<button type="button" class="btn btn-sm btn-link text-white ms-1 btn-prompt-chip p-0" data-tipo="${tipo}" data-index="${index}" title="Gerar Prompt" style="font-size: 0.9rem;">📋</button>`;
            
            const btnRefresh = `<button type="button" class="btn btn-sm btn-link text-white ms-1 btn-refresh-chip p-0" data-tipo="${tipo}" data-index="${index}" title="Atualizar do Banco"><i class="bi bi-arrow-repeat"></i></button>`;
            const btnSwitch = `<button type="button" class="btn btn-sm btn-link text-white ms-1 btn-switch-chip p-0" data-tipo="${tipo}" data-index="${index}" title="Trocar Papel"><i class="bi bi-arrow-left-right"></i></button>`;

            // 🎯 Botão de Oitiva/Depoimento (📝): bloqueado se não tiver oitiva, liberado se tiver
            const pessoaIdChip = vinculo ? (vinculo.pessoa_id || '') : '';
            const btnOitiva = temOitiva 
                ? `<button type="button" class="btn btn-sm btn-link text-white ms-1 btn-oitiva-chip p-0" data-tipo="${tipo}" data-index="${index}" data-pessoa-id="${pessoaIdChip}" data-bo="${($('#inputBOE').val() || '').trim()}" title="Ver/Editar Oitiva (salva)" style="font-size: 0.9rem;">📝✅</button>`
                : `<button type="button" class="btn btn-sm btn-link ms-1 p-0" style="font-size: 0.9rem; color: rgba(255,255,255,0.4); cursor: not-allowed;" title="Oitiva pendente (Gere a oitiva para habilitar)" disabled>📝</button>`;

            // ✅ Botões de aprovação/rejeição (apenas para o dono, em chips pendentes reais)
            let btnAprovar = '';
            let btnRejeitar = '';
            if (statusOriginal === 'pendente' && isOwner && !isMinhaSugestao && vinculo && vinculo.vinculo_id) {
                btnAprovar = `<button type="button" class="btn btn-sm btn-success ms-2 btn-aprovar-chip px-2" data-vinculo-id="${vinculo.vinculo_id}" title="Aprovar Sugestão"><i class="bi bi-check-lg"></i></button>`;
                btnRejeitar = `<button type="button" class="btn btn-sm btn-danger ms-1 btn-rejeitar-chip px-2" data-vinculo-id="${vinculo.vinculo_id}" title="Recusar Sugestão"><i class="bi bi-x-lg"></i></button>`;
            }

            // ✅ Botão de fechar: não-donos NÃO podem excluir chips aprovados
            let btnClose = '';
            if (isOwner || isPendenteParaMim) {
                btnClose = `<button type="button" class="btn-close btn-close-white ms-2" data-tipo="${tipo}" data-index="${index}" ${vinculo && vinculo.vinculo_id ? `data-vinculo-id="${vinculo.vinculo_id}"` : ''} style="font-size: 0.65rem;"></button>`;
            }

            // Botões extras (edit/switch/refresh) - non-owners still see edit but not switch
            let extraBtn = '';
            if (isOwner) {
                extraBtn = btnEdit + btnPrompt + btnOitiva + btnSwitch + btnRefresh;
            } else {
                extraBtn = btnEdit + btnPrompt + btnOitiva;
            }

            // 🎯 Indicador visual: borda verde/vermelha e selos de status da oitiva
            const styleOitiva = temOitiva ? ' style="border-color: #198754 !important;"' : ' style="border-color: #e57373 !important;"';
            const classeOitiva = temOitiva ? ' border border-success border-2' : ' border border-2';
            const indicadorOitiva = temOitiva
                ? '<span class="badge" style="background:#198754;color:#fff;font-size:0.55rem;padding:2px 4px;border-radius:4px;margin-top:2px;letter-spacing:0.5px;">OITIVA REALIZADA</span>'
                : '<span class="badge" style="background:#e57373;color:#fff;font-size:0.55rem;padding:2px 4px;border-radius:4px;margin-top:2px;letter-spacing:0.5px;opacity:0.9;">OITIVA PENDENTE</span>';

            // ✅ Layout para acomodar o label embaixo do nome quando for sugestão ou oitiva
            let nomeArea = `<span class="lh-1" style="margin-top:2px;font-weight:${temOitiva ? 'bold' : 'normal'};">${nome.toUpperCase()}</span>`;
            
            const extraLabels = [];
            if (mostrarLabelSugestao) {
                extraLabels.push(`<span class="badge bg-light text-dark fw-normal mt-1" style="font-size: 0.62rem; padding: 2px 5px; width: fit-content; text-transform:none;">Sugestão de: <b>${criadoPorNome || 'Colega'}</b></span>`);
            }
            extraLabels.push(indicadorOitiva);

            if (extraLabels.length > 0) {
                nomeArea = `
                    <div class="d-flex flex-column justify-content-center align-items-start">
                        ${nomeArea}
                        <div class="d-flex flex-wrap gap-1 mt-1">
                            ${extraLabels.join('')}
                        </div>
                    </div>
                `;
            }

            const isAutor = (tipo === 'autores' || tipo === 'autor');
            const wrapperColStart = isAutor ? '<div class="col-6 mb-1">' : '';
            const wrapperColEnd = isAutor ? '</div>' : '';
            const widthClass = isAutor ? 'w-100 justify-content-between' : 'd-inline-flex me-1 mb-1';

            const chip = $(`
                ${wrapperColStart}
                <div class="chip-envolvido ${classeBadge}${classeOitiva} ${widthClass} align-items-center" title="${nome}"${styleOitiva}>
                    <div class="ms-1 d-flex flex-column justify-content-center h-100 text-truncate" style="min-width:0;">
                        ${nomeArea}
                    </div>
                    <div class="d-flex align-items-center ms-2 h-100 flex-shrink-0" style="gap:2px;">
                        ${extraBtn}
                        ${btnAprovar}${btnRejeitar}
                        ${btnClose}
                    </div>
                </div>
                ${wrapperColEnd}
            `);
            container.append(chip);
        });

        container.find('.chip-envolvido').on('click', (e) => {
            const target = $(e.target);
            if (target.hasClass('btn-close') || target.closest('.btn-edit-chip').length || target.closest('.btn-refresh-chip').length || target.closest('.btn-switch-chip').length || target.closest('.btn-prompt-chip').length || target.closest('.btn-gerar-intimacao').length || target.closest('.btn-aprovar-chip').length || target.closest('.btn-rejeitar-chip').length) return;
            const chip = $(e.currentTarget);
            const pencil = chip.find('.btn-edit-chip');
            if (pencil.length) pencil.trigger('click');
        });

        // ✅ NOVO: Handlers de aprovação/rejeição de chips pendentes
        container.find('.btn-aprovar-chip').on('click', (e) => {
            e.preventDefault();
            e.stopPropagation();
            const vinculoId = $(e.currentTarget).data('vinculo-id');
            const boe = $('#inputBOE').val();
            $.ajax({
                url: `/boe/vinculos/aprovar/${vinculoId}`,
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                success: (resp) => {
                    if (resp.success) {
                        window.mostrarSucesso('Envolvido aprovado com sucesso!');
                        this.carregarVinculosDoBoe(boe);
                    } else {
                        window.mostrarErro(resp.message || 'Erro ao aprovar');
                    }
                },
                error: (xhr) => {
                    window.mostrarErro(xhr.responseJSON?.message || 'Erro ao aprovar o vínculo.');
                }
            });
        });

        container.find('.btn-rejeitar-chip').on('click', (e) => {
            e.preventDefault();
            e.stopPropagation();
            const vinculoId = $(e.currentTarget).data('vinculo-id');
            const boe = $('#inputBOE').val();
            $.ajax({
                url: `/boe/vinculos/rejeitar/${vinculoId}`,
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                success: (resp) => {
                    if (resp.success) {
                        window.mostrarSucesso('Sugestão rejeitada.');
                        this.carregarVinculosDoBoe(boe);
                    } else {
                        window.mostrarErro(resp.message || 'Erro ao rejeitar');
                    }
                },
                error: (xhr) => {
                    window.mostrarErro(xhr.responseJSON?.message || 'Erro ao rejeitar o vínculo.');
                }
            });
        });



        container.find('.btn-switch-chip').on('click', (e) => {
            e.preventDefault();
            e.stopPropagation();
            const btn = $(e.currentTarget);
            const tipo = btn.data('tipo');
            const index = btn.data('index');
            this.abrirModalTrocaPapel(tipo, index);
        });

        container.find('.btn-close').on('click', (e) => {
            const btn = $(e.currentTarget);
            const tipo = btn.data('tipo');
            const index = btn.data('index');
            const vinculoId = btn.data('vinculo-id');
            this.pendingChip = { tipo, index, vinculoId };
            $('#modalConfirmacaoChip').modal('show');
        });

        container.find('.btn-refresh-chip').on('click', (e) => {
            e.preventDefault();
            e.stopPropagation();
            const btn = $(e.currentTarget);
            const tipo = btn.data('tipo');
            const index = btn.data('index');
            this.atualizarChipDoBanco(tipo, index);
        });

        // 🎯 Handler do botão 📝 Oitiva/Depoimento: abre o termo certo p/ a pessoa, com texto salvo carregado
        container.find('.btn-oitiva-chip').on('click', (e) => {
            e.preventDefault();
            e.stopPropagation();
            const btn = $(e.currentTarget);
            const tipo = btn.data('tipo');
            const index = btn.data('index');
            const pessoaId = btn.data('pessoa-id') || '';
            const boe = btn.data('bo') || $('#inputBOE').val() || '';
            const nome = btn.closest('.chip-envolvido').attr('title') || 'Envolvido';

            console.log('🟢 [OITIVA] Clicou no 📝:', { tipo, index, pessoaId, boe, nome });
            window.__oitivaDebug = { tipo, index, pessoaId, boe, nome };

            if (!pessoaId) {
                console.warn('⚠️ [OITIVA] Sem pessoa_id:', { tipo, index });
                window.mostrarErro('Esta pessoa não está salva no cadastro. Salve/vinculue antes de gerar a oitiva.');
                return;
            }

            // Define o papel p/ escolher o termo certo
            const papel = tipo.toUpperCase().replace(/ES$/, '').replace(/S$/, ''); // condutores->CONDUTOR, vitimas->VITIMA...
            let termo = 'depoimento';
            if (papel === 'AUTOR' || papel === 'CONDUTOR') termo = 'interrogatorio';
            if (papel === 'VITIMA') termo = 'declaracao';

            // Armazenar os dados globalmente para o modal
            window.__oitivaPendente = { boe, pessoaId, papel, nome };

            // Atualiza a interface do modal
            $('#nomeOitivaModal').text(nome.toUpperCase());
            $('input[name="radioTipoOitiva"]').prop('checked', false);
            $(`input[name="radioTipoOitiva"][value="${termo}"]`).prop('checked', true);

            // Exibir o modal
            $('#modalEscolherOitiva').modal('show');
        });

        container.find('.btn-edit-chip').on('click', (e) => {
            const btn = $(e.currentTarget);
            const tipo = btn.data('tipo');
            const index = btn.data('index');

            if (tipo === 'outros' || tipo === 'outro') {
                const nome = this.envolvidos[tipo][index];

                // Verifica se tem vínculo com ID real
                const vinculo = (this.vinculos[tipo] && this.vinculos[tipo][index]) ? this.vinculos[tipo][index] : null;

                if (vinculo && vinculo.pessoa_id && typeof window.buscarOutroPorId === 'function') {
                    window.buscarOutroPorId(vinculo.pessoa_id);
                } else {
                    $('#inputNomeOutro').val(nome);
                    // Tenta recuperar detalhes armazenados (se houver)
                    if (this.dadosImportados && this.dadosImportados[nome]) {
                        const d = this.dadosImportados[nome];
                        $('#inputRGOutro').val(d.rg || '');
                        $('#inputCPFOutro').val(d.cpf || '');
                        if (typeof window.preencherOutroVinculado === 'function') {
                            window.preencherOutroVinculado({ ...d, Nome: nome });
                        }
                    }
                }

                if (window.ocTabs && typeof window.ocTabs.ensureTab === 'function') {
                    window.ocTabs.ensureTab('tab-outro', 'Outros', 'tabLinkOutro');
                }
                return;
            }

            // ... (rest of the handler) ...
            // Note: I cannot easily replace just the end of the function without including the handler content which is long.
            // Actually, I can just append it after the handlers are attached.
            // Let's look at where the function ends.
            // It seems the view_file didn't show the end of atualizarChips.
            // I need to find the closing brace of atualizarChips.


            // Helper para limpar e popular formulário
            const popularFormulario = (prefixo, dadosOrig) => {
                const rawEstadoCivil = (dadosOrig && (dadosOrig.estado_civil || dadosOrig.EstCivil || dadosOrig.EstadoCivil)) || '';
                const rawInstrucao = (dadosOrig && (dadosOrig.instrucao || dadosOrig.Instrucao || dadosOrig.escolaridade || dadosOrig.Escolaridade)) || '';

                // Clona sem mutar o objeto original em dadosImportados e remove acentos apenas de textos livres
                const semAcento = (s) => typeof s === 'string' ? s.normalize('NFD').replace(/[\u0300-\u036f]/g, '') : (s || '');
                const dados = Object.assign({}, dadosOrig || {});
                Object.keys(dados).forEach(k => { if (typeof dados[k] === 'string') dados[k] = semAcento(dados[k]); });

                console.log(`📝 Populating Form ${prefixo}:`, dados);

                $(`#inputNome${prefixo}`).val(dados.nome || dados.Nome || '');
                $(`#inputAlcunha${prefixo}`).val(dados.alcunha || dados.Alcunha || dados.apelido || dados.Apelido || '');
                let dataNasc = dados.nascimento || dados.Nascimento || '';
                // Se vier no formato YYYY-MM-DD, converte para DD/MM/YYYY
                if (dataNasc && /^\d{4}-\d{2}-\d{2}$/.test(dataNasc)) {
                    const partes = dataNasc.split('-');
                    dataNasc = `${partes[2]}/${partes[1]}/${partes[0]}`;
                } else if (dataNasc && dataNasc.includes('/')) {
                    // Força padding de 2 dígitos na data extraída do chip (se IA jogar 2/5 em vez de 02/05)
                    const partes = dataNasc.split('/');
                    if (partes.length === 3) {
                       let d = partes[0].trim();
                       let m = partes[1].trim();
                       if (d.length === 1) d = '0' + d;
                       if (m.length === 1) m = '0' + m;
                       dataNasc = `${d}/${m}/${partes[2].trim()}`;
                    }
                }
                $(`#inputDataNascimento${prefixo}`).val(dataNasc);

                // Calcular idade automaticamente
                if (dataNasc) {
                    const partes = dataNasc.split('/');
                    if (partes.length === 3) {
                        const nascip = new Date(partes[2], partes[1] - 1, partes[0]);
                        if (!isNaN(nascip.getTime())) {
                            const hoje = new Date();
                            let idade = hoje.getFullYear() - nascip.getFullYear();
                            const m = hoje.getMonth() - nascip.getMonth();
                            if (m < 0 || (m === 0 && hoje.getDate() < nascip.getDate())) {
                                idade--;
                            }
                            $(`#inputIdade${prefixo}`).val(idade);
                        } else {
                            $(`#inputIdade${prefixo}`).val(dados.idade || dados.Idade || '');
                        }
                    } else {
                        $(`#inputIdade${prefixo}`).val(dados.idade || dados.Idade || '');
                    }
                } else {
                    $(`#inputIdade${prefixo}`).val(dados.idade || dados.Idade || '');
                }

                if (typeof window.selecionarSelectInteligente === 'function') {
                    window.selecionarSelectInteligente(`#inputEstadoCivil${prefixo}`, rawEstadoCivil);
                } else {
                    $(`#inputEstadoCivil${prefixo}`).val(rawEstadoCivil);
                }

                const nat = dados.naturalidade || dados.Naturalidade || '';
                $(`#inputNaturalidade${prefixo}`).val(nat);

                if (typeof window.selecionarSelectInteligente === 'function') {
                    window.selecionarSelectInteligente(`#inputInstrucao${prefixo}`, rawInstrucao);
                } else {
                    $(`#inputInstrucao${prefixo}`).val(rawInstrucao);
                }
                $(`#inputRG${prefixo}`).val(dados.rg || dados.RG || '');
                $(`#inputCPF${prefixo}`).val(dados.cpf || dados.CPF || '').trigger('input');
                let tel = dados.telefone || dados.Telefone || dados.telefones || dados.Telefones || '';
                if (!tel || tel.trim() === '') tel = '(00) 00000-0000';
                $(`#inputTelefone${prefixo}`).val(tel).trigger('input');
                $(`#inputProfissao${prefixo}`).val(dados.profissao || dados.Profissao || '');
                $(`#inputMae${prefixo}`).val(dados.mae || dados.Mae || '');
                $(`#inputPai${prefixo}`).val(dados.pai || dados.Pai || '');
                $(`#inputEndereco${prefixo}`).val(dados.endereco || dados.Endereco || '');

                // ✅ NOVO: Campos Complementares (Autor)
                // Usamos verificações de existência para não quebrar outros formulários (vítima/testemunha)
                const setVal = (id, val) => { if ($(id).length) $(id).val(val); };

                setVal(`#inputTipoPenal${prefixo}`, dados.TipoPenal || dados.tipopenal || '');
                setVal(`#inputNmandado${prefixo}`, dados.Nmandado || dados.nmandado || '');
                setVal(`#inputDataMandado${prefixo}`, dados.DataMandado || dados.datamandado || '');

                // Fiança
                if ($(`#inputFianca${prefixo}`).length) {
                    let valFianca = dados.Fianca || dados.fianca || '';
                    if (valFianca && !isNaN(valFianca)) {
                        // Se for número, formata para string monetária se necessário (ex: 2 casas)
                        // Mas o input mask espera texto formatado (ex: 1.500,00) dependendo da config.
                        // Assumindo que vem do BD float, convertemos para formato BR se for o caso
                        valFianca = parseFloat(valFianca).toFixed(2).replace('.', ',');
                        // A mask pode exigir pontos de milhar, mas o .replace('.', ',') é o base para decimais.
                        // Se precisar de formatação completa (1.000,00), seria mais complexo,
                        // mas geralmente o toFixed(2) com replace basta p/ começar ou o usuário ajusta.
                        // Ajuste simples para ponto flutuante BR:
                        valFianca = valFianca.replace(/\d(?=(\d{3})+\,)/g, '$&.');
                    }
                    $(`#inputFianca${prefixo}`).val(valFianca);
                    $(`#inputFianca${prefixo}`).trigger('input'); // Dispara conversão extenso se existir
                }

                setVal(`#inputFiancaExt${prefixo}`, dados.FiancaExt || dados.fianca_ext || '');

                if ($(`#inputFiancaPago${prefixo}`).length) {
                    const isPago = (dados.FiancaPago == 1 || dados.FiancaPago === true || dados.fianca_pago == 1 || dados.fianca_pago === true);
                    $(`#inputFiancaPago${prefixo}`).prop('checked', isPago);
                    // Atualiza badge se a função existir no escopo global ou tiver trigger
                    $(`#inputFiancaPago${prefixo}`).trigger('change');
                }

                setVal(`#inputParente${prefixo}`, dados.Parente || dados.parente || '');
                setVal(`#inputFamilia${prefixo}`, dados.Familia || dados.familia || '');
                setVal(`#inputAdvogado${prefixo}`, dados.Advogado || dados.advogado || '');
                setVal(`#inputJuizMandado${prefixo}`, dados.JuizMandado || dados.juiz_mandado || '');
                setVal(`#inputComarcaMandado${prefixo}`, dados.ComarcaMandado || dados.comarca_mandado || '');
                setVal(`#inputRecolher${prefixo}`, dados.Recolher || dados.recolher || '');
                setVal(`#inputOfJuiz${prefixo}`, dados.OfJuiz || dados.of_juiz || '');
                setVal(`#inputOfPromotor${prefixo}`, dados.OfPromotor || dados.of_promotor || '');
                setVal(`#inputOfDefensor${prefixo}`, dados.OfDefensor || dados.of_defensor || '');
                setVal(`#inputOfCustodia${prefixo}`, dados.OfCustodia || dados.of_custodia || '');
            };

            // Helper para limpar formulário
            const limparFormulario = (prefixo) => {
                $(`#inputNome${prefixo}`).val('');
                $(`#inputAlcunha${prefixo}`).val('');
                $(`#inputDataNascimento${prefixo}`).val('');
                $(`#inputIdade${prefixo}`).val('');
                $(`#inputEstadoCivil${prefixo}`).val('');
                $(`#inputNaturalidade${prefixo}`).val('');
                $(`#inputInstrucao${prefixo}`).val('');
                $(`#inputRG${prefixo}`).val('');
                $(`#inputCPF${prefixo}`).val('');
                $(`#inputTelefone${prefixo}`).val('');
                $(`#inputProfissao${prefixo}`).val('');
                $(`#inputMae${prefixo}`).val('');
                $(`#inputPai${prefixo}`).val('');
                $(`#inputEndereco${prefixo}`).val('');

                // ✅ NOVO: Limpeza de Campos Complementares (Autor)
                const setEmpty = (id) => { if ($(id).length) $(id).val(''); };

                setEmpty(`#inputTipoPenal${prefixo}`);
                setEmpty(`#inputNmandado${prefixo}`);
                setEmpty(`#inputDataMandado${prefixo}`);
                setEmpty(`#inputFianca${prefixo}`);
                setEmpty(`#inputFiancaExt${prefixo}`);
                setEmpty(`#inputParente${prefixo}`);
                setEmpty(`#inputFamilia${prefixo}`);
                setEmpty(`#inputAdvogado${prefixo}`);
                setEmpty(`#inputJuizMandado${prefixo}`);
                setEmpty(`#inputComarcaMandado${prefixo}`);
                setEmpty(`#inputRecolher${prefixo}`);
                setEmpty(`#inputOfJuiz${prefixo}`);
                setEmpty(`#inputOfPromotor${prefixo}`);
                setEmpty(`#inputOfDefensor${prefixo}`);
                setEmpty(`#inputOfCustodia${prefixo}`);

                if ($(`#inputFiancaPago${prefixo}`).length) {
                    $(`#inputFiancaPago${prefixo}`).prop('checked', false).trigger('change');
                }
            };

            if (tipo === 'autores') {
                const meta = (this.vinculos.autores && this.vinculos.autores[index]) ? this.vinculos.autores[index] : null;
                // ✅ FIX: Prioritize ID from meta (link), then search result if any
                const pessoaId = meta ? (meta.pessoa_id || meta.id_cad) : null;
                const nomePessoa = this.envolvidos.autores[index];
                const open = () => { window.ocTabs.ensureTab('tab-autor', 'Autor', 'tabLinkAutor'); };
                const prefixo = 'Autor1';

                limparFormulario(prefixo);
                $('#autor1_id').val(pessoaId || '');

                if (pessoaId) {
                    // ✅ FORCE FETCH: Always fetch if we have an ID
                    const btn = $(`button[data-tipo="${tipo}"][data-index="${index}"].btn-edit-chip`);
                    if (btn.prop('disabled')) return; // Prevenir cliques duplos/loop infinito
                    const originalIcon = btn.html();
                    btn.html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>').prop('disabled', true);

                    const rota = `/autor1/buscar/${pessoaId}`;
                    $.get(rota)
                        .done((resp) => {
                            const dados = resp.data || resp;
                            popularFormulario(prefixo, dados);
                            // ✅ FOTO INSTANTÂNEA (vem junto nos dados do servidor)
                            $('#previewFotoAutor1').attr('src', dados.foto_url || '/images/b_PCPE.png');
                            open();
                        })
                        .fail(() => {
                            console.warn('Falha ao buscar dados frescos. Usando dados locais.');
                            // Fallback logic
                            const det = (meta && meta.detalhes) || {};
                            if (det && Object.keys(det).length > 0) popularFormulario(prefixo, det);
                            else $(`#inputNome${prefixo}`).val(nomePessoa);
                            open();
                        })
                        .always(() => {
                            btn.html(originalIcon).prop('disabled', false);
                        });
                } else {
                    // Legacy/Local logic
                    const meta = this.vinculos.autores ? this.vinculos.autores[index] : null;
                    let det = (meta && meta.detalhes) || (OcorrenciasApp.obterDadosImportadosPorNome ? OcorrenciasApp.obterDadosImportadosPorNome(nomePessoa) : null) || {};

                    if (typeof OcorrenciasApp.extrairDetalhesDoTexto === 'function') {
                        const detTexto = OcorrenciasApp.extrairDetalhesDoTexto(nomePessoa);
                        if (detTexto) {
                            for (const key in detTexto) {
                                if (!det[key] || det[key] === 'NÃO INFORMADO') {
                                    det[key] = detTexto[key];
                                }
                            }
                        }
                    }
                    if (det && Object.keys(det).length > 0) { popularFormulario(prefixo, det); } else { $(`#inputNome${prefixo}`).val(nomePessoa); }
                    open();
                }
            } else if (tipo === 'vitimas') {
                const meta = (this.vinculos.vitimas && this.vinculos.vitimas[index]) ? this.vinculos.vitimas[index] : null;
                const pessoaId = meta ? (meta.pessoa_id || meta.id_cad) : null;
                const nomePessoa = this.envolvidos.vitimas[index];
                const open = () => { window.ocTabs.ensureTab('tab-vitima', 'Vítima', 'tabLinkVitima'); };
                const prefixo = 'Vitima1';

                limparFormulario(prefixo);
                $('#vitima1_id').val(pessoaId || '');

                if (pessoaId) {
                    const btn = $(`button[data-tipo="${tipo}"][data-index="${index}"].btn-edit-chip`);
                    if (btn.prop('disabled')) return;
                    const originalIcon = btn.html();
                    btn.html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>').prop('disabled', true);

                    const rota = `/vitima1/buscar/${pessoaId}`;
                    $.get(rota)
                        .done((resp) => {
                            const dados = resp.data || resp;
                            popularFormulario(prefixo, dados);
                            // ✅ FOTO INSTANTÂNEA
                            $('#previewFotoVitima1').attr('src', dados.foto_url || '/images/b_PCPE.png');
                            open();
                        })
                        .fail(() => {
                            // Fallback
                            const det = (meta && meta.detalhes) || {};
                            if (det && Object.keys(det).length > 0) popularFormulario(prefixo, det);
                            else $(`#inputNome${prefixo}`).val(nomePessoa);
                            open();
                        })
                        .always(() => { btn.html(originalIcon).prop('disabled', false); });
                } else {
                    const meta = this.vinculos.vitimas ? this.vinculos.vitimas[index] : null;
                    let det = (meta && meta.detalhes) || (OcorrenciasApp.obterDadosImportadosPorNome ? OcorrenciasApp.obterDadosImportadosPorNome(nomePessoa) : null) || {};

                    if (typeof OcorrenciasApp.extrairDetalhesDoTexto === 'function') {
                        const detTexto = OcorrenciasApp.extrairDetalhesDoTexto(nomePessoa);
                        if (detTexto) {
                            for (const key in detTexto) {
                                if (!det[key] || det[key] === 'NÃO INFORMADO') {
                                    det[key] = detTexto[key];
                                }
                            }
                        }
                    }
                    if (det && Object.keys(det).length > 0) { popularFormulario(prefixo, det); } else { $(`#inputNome${prefixo}`).val(nomePessoa); }
                    open();
                }
            } else if (tipo === 'testemunhas') {
                const meta = (this.vinculos.testemunhas && this.vinculos.testemunhas[index]) ? this.vinculos.testemunhas[index] : null;
                const pessoaId = meta ? (meta.pessoa_id || meta.id_cad) : null;
                const nomePessoa = this.envolvidos.testemunhas[index];
                const open = () => { window.ocTabs.ensureTab('tab-testemunha', 'Testemunha', 'tabLinkTestemunha'); };
                const prefixo = 'Testemunha1';

                limparFormulario(prefixo);
                $('#testemunha1_id').val(pessoaId || '');

                if (pessoaId) {
                    const btn = $(`button[data-tipo="${tipo}"][data-index="${index}"].btn-edit-chip`);
                    if (btn.prop('disabled')) return;
                    const originalIcon = btn.html();
                    btn.html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>').prop('disabled', true);

                    const rota = `/testemunha1/buscar/${pessoaId}`;
                    $.get(rota).done((resp) => {
                        const dados = resp.data || resp;
                        popularFormulario(prefixo, dados);
                        // ✅ FOTO INSTANTÂNEA
                        $('#previewFotoTestemunha1').attr('src', dados.foto_url || '/images/b_PCPE.png');
                        open();
                    }).fail(() => {
                        const det = (meta && meta.detalhes) || {};
                        if (det && Object.keys(det).length > 0) popularFormulario(prefixo, det);
                        else $(`#inputNome${prefixo}`).val(nomePessoa);
                        open();
                    }).always(() => { btn.html(originalIcon).prop('disabled', false); });
                } else {
                    const meta = this.vinculos.testemunhas ? this.vinculos.testemunhas[index] : null;

                    // 1. Obtém o que já existe (do backend ou importação)
                    let det = (meta && meta.detalhes) || (OcorrenciasApp.obterDadosImportadosPorNome ? OcorrenciasApp.obterDadosImportadosPorNome(nomePessoa) : null) || {};

                    // 2. Sempre tenta extrair do texto para enriquecer (pois o backend pode trazer campos vazios)
                    if (typeof OcorrenciasApp.extrairDetalhesDoTexto === 'function') {
                        const detTexto = OcorrenciasApp.extrairDetalhesDoTexto(nomePessoa);
                        if (detTexto) {
                            console.log('🧩 Mesclando dados do texto com dados existentes:', { det, detTexto });
                            // Mescla: prioriza o que veio do texto se o original estiver vazio/nulo
                            for (const key in detTexto) {
                                if (!det[key] || det[key] === 'NÃO INFORMADO') {
                                    det[key] = detTexto[key];
                                }
                            }
                        }
                    }

                    console.log('📋 Detalhes finais (Mesclados):', det);

                    if (det && Object.keys(det).length > 0) {
                        popularFormulario(prefixo, det);
                    } else {
                        $(`#inputNome${prefixo}`).val(nomePessoa);
                    }
                    open();
                }
            } else if (tipo === 'condutores') {
                const meta = (this.vinculos.condutores && this.vinculos.condutores[index]) ? this.vinculos.condutores[index] : null;
                const pessoaId = meta ? meta.pessoa_id : null;
                const nomePessoa = this.envolvidos.condutores[index];
                const open = () => { window.ocTabs.ensureTab('tab-condutor', 'Condutor', 'tabLinkCondutor'); };

                const prefixo = '';
                // Limpa campos do condutor
                $('#condutor_id').val(pessoaId || '');
                $('#formCondutor')[0]?.reset?.();

                if (pessoaId) {
                    const btn = $(`button[data-tipo="${tipo}"][data-index="${index}"].btn-edit-chip`);
                    if (btn.prop('disabled')) return;
                    const originalIcon = btn.html();
                    btn.html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>').prop('disabled', true);

                    const rota = `/condutor-apfd/buscar/${pessoaId}`;
                    $.get(rota).done((resp) => {
                        const dados = resp.data || resp;
                        // ✅ FIX: Remover acentos de todos os campos
                        const semAcento = (s) => typeof s === 'string' ? s.normalize('NFD').replace(/[\u0300-\u036f]/g, '') : (s || '');
                        Object.keys(dados).forEach(k => { if (typeof dados[k] === 'string') dados[k] = semAcento(dados[k]); });
                        $('#inputNomeCondutor').val(dados.Nome || nomePessoa || '');
                        $('#inputAlcunha').val(dados.Alcunha || '');
                        let dataNasc = dados.Nascimento || '';
                        if (dataNasc && /^\d{4}-\d{2}-\d{2}$/.test(dataNasc)) {
                            const partes = dataNasc.split('-');
                            dataNasc = `${partes[2]}/${partes[1]}/${partes[0]}`;
                        }
                        $('#inputDataNascimento').val(dataNasc);

                        // Calcular idade automaticamente
                        let idadeCalculada = dados.Idade || '';
                        if (dataNasc) {
                            const partes = dataNasc.split('/');
                            if (partes.length === 3) {
                                const nascip = new Date(partes[2], partes[1] - 1, partes[0]);
                                if (!isNaN(nascip.getTime())) {
                                    const hoje = new Date();
                                    let idade = hoje.getFullYear() - nascip.getFullYear();
                                    const m = hoje.getMonth() - nascip.getMonth();
                                    if (m < 0 || (m === 0 && hoje.getDate() < nascip.getDate())) {
                                        idade--;
                                    }
                                    idadeCalculada = idade;
                                }
                            }
                        }
                        $('#inputIdade').val(idadeCalculada);
                        $('#inputEstadoCivil').val(dados.EstCivil || '');
                        $('#inputNaturalidade').val(dados.Naturalidade || '');
                        $('#inputInstrucao').val(dados.Instrucao || '');
                        $('#inputRG').val(dados.RG || '');
                        $('#inputCPF').val(dados.CPF || '');
                        $('#inputTelefone').val(dados.Telefone || '');
                        $('#inputProfissao').val(dados.Profissao || '');
                        $('#inputMae').val(dados.Mae || '');
                        $('#inputPai').val(dados.Pai || '');
                        $('#inputEndereco').val(dados.Endereco || '');
                        // ✅ FOTO INSTANTÂNEA
                        $('#previewFotoCondutor').attr('src', dados.foto_url || '/images/b_PCPE.png');
                        open();
                    }).fail(() => {
                        // Fallback minimal
                        $('#inputNomeCondutor').val(nomePessoa || '');
                        open();
                    }).always(() => { btn.html(originalIcon).prop('disabled', false); });
                } else {
                    // Tenta preencher com dados importados (chip vermelho sem vinculo)
                    const metaCond = this.vinculos.condutores ? this.vinculos.condutores[index] : null;
                    let detCond = (metaCond && metaCond.detalhes) || (OcorrenciasApp.obterDadosImportadosPorNome ? OcorrenciasApp.obterDadosImportadosPorNome(nomePessoa) : null) || {};
                    
                    if (typeof OcorrenciasApp.extrairDetalhesDoTexto === 'function') {
                        const detTexto = OcorrenciasApp.extrairDetalhesDoTexto(nomePessoa);
                        if (detTexto) {
                            for (const key in detTexto) {
                                if (!detCond[key] || detCond[key] === 'NÃO INFORMADO') {
                                    detCond[key] = detTexto[key];
                                }
                            }
                        }
                    }
                    
                    if (detCond && Object.keys(detCond).length > 0) {
                        $('#inputNomeCondutor').val(detCond.nome || nomePessoa || '');
                        $('#inputAlcunha').val(detCond.alcunha || '');
                        let dataNasc = detCond.nascimento || '';
                        if (dataNasc && dataNasc.includes('/')) {
                            const partes = dataNasc.split('/');
                            if (partes.length === 3) {
                                let d = partes[0].trim(); let m = partes[1].trim();
                                if (d.length === 1) d = '0' + d;
                                if (m.length === 1) m = '0' + m;
                                dataNasc = `${d}/${m}/${partes[2].trim()}`;
                            }
                        }
                        $('#inputDataNascimento').val(dataNasc);
                        if (dataNasc) {
                            const partes = dataNasc.split('/');
                            if (partes.length === 3) {
                                const nascip = new Date(partes[2], partes[1] - 1, partes[0]);
                                if (!isNaN(nascip.getTime())) {
                                    const hoje = new Date();
                                    let idade = hoje.getFullYear() - nascip.getFullYear();
                                    const mc = hoje.getMonth() - nascip.getMonth();
                                    if (mc < 0 || (mc === 0 && hoje.getDate() < nascip.getDate())) idade--;
                                    $('#inputIdade').val(idade);
                                }
                            }
                        }
                        $('#inputEstadoCivil').val(detCond.estado_civil || '');
                        $('#inputNaturalidade').val(detCond.naturalidade || '');
                        $('#inputInstrucao').val(detCond.instrucao || detCond.escolaridade || '');
                        $('#inputRG').val(detCond.rg || '');
                        $('#inputCPF').val(detCond.cpf || '');
                        let tel = detCond.telefone || ''; if (!tel || tel.trim() === '') tel = '(00) 00000-0000';
                        $('#inputTelefone').val(tel);
                        $('#inputProfissao').val(detCond.profissao || '');
                        $('#inputMae').val(detCond.mae || '');
                        $('#inputPai').val(detCond.pai || '');
                        $('#inputEndereco').val(detCond.endereco || '');
                    } else {
                        $('#inputNomeCondutor').val(nomePessoa || '');
                    }
                    open();
                }
            }
        });
        this.atualizarEstadoBotoes();
    },

    atualizarChipDoBanco: function (tipo, index) {
        const nome = (this.envolvidos[tipo] || [])[index];
        if (!nome) return;

        // ✅ FIX: Usar a mesma normalização do restante do app (UPPERCASE)
        const normaliza = (s) => this.normalizarNome(s);
        console.log('🔄 Atualizando chip do banco:', { tipo, index, nome });

        $.ajax({ url: '/pesquisar-pessoa', method: 'GET', dataType: 'json', data: { term: nome } })
            .done((lista) => {
                const alvo = normaliza(nome);

                // Tenta obter detalhes importados (CPF) para validação cruzada
                let cpfImportado = null;
                if (typeof this.extrairDetalhesDoTexto === 'function') {
                    const detalhes = this.extrairDetalhesDoTexto(nome);
                    if (detalhes && detalhes.cpf) {
                        cpfImportado = detalhes.cpf.replace(/\D/g, '');
                    }
                }

                // 1. Tenta encontrar correspondência EXATA de nome
                let item = (lista || []).find((x) => {
                    const nomeItem = x.Nome || x.nome || '';
                    return normaliza(nomeItem) === alvo;
                });

                // 2. Se não achou exato, mas temos CPF importado, verifica se algum candidato bate o CPF
                if (!item && cpfImportado) {
                    item = (lista || []).find((x) => {
                        const cpfCand = (x.CPF || x.cpf || '').replace(/\D/g, '');
                        return cpfCand === cpfImportado;
                    });
                    if (item) {
                        console.log('✅ Match por CPF encontrado para:', nome);
                    }
                }

                // 🚨 FALLBACK CEGO REMOVIDO: || (lista || [])[0]
                // Isso causava falsos positivos (ex: "TEREZE" match "TEREZE CRISTINA CAVALCANTE")

                const id = item ? (item.id || item.IdCad) : null;
                const nomeEncontrado = item ? (item.Nome || item.nome) : null;

                this.vinculos[tipo] = this.vinculos[tipo] || [];

                if (id) {
                    // ✅ FIX: Atualiza o nome no array de envolvidos se achou um nome oficial
                    if (nomeEncontrado && nomeEncontrado !== nome) {
                        console.log(`📝 Corrigindo nome do chip: "${nome}" -> "${nomeEncontrado}"`);
                        this.envolvidos[tipo][index] = nomeEncontrado;
                    }

                    this.vinculos[tipo][index] = { nome: nomeEncontrado || nome, pessoa_id: id };
                    console.log('✅ Vínculo aplicado ao chip:', { tipo, index, id });

                    // ✅ DESATIVADO: A persistência automática agora é centralizada em sugerirVinculoEmTempoReal
                    // ou no "Salvar" geral para evitar conflitos de status (pendente vs aprovado).
                    /*
                    const boe = ($('#inputBOE').val() || '').trim();
                    const tipoMap = { vitimas: 'VITIMA', autores: 'AUTOR', testemunhas: 'TESTEMUNHA', condutores: 'CONDUTOR' };
                    const tipoVinc = tipoMap[tipo];
                    if (boe && boe !== 'N/A' && tipoVinc) {
                        $.ajax({
                            url: '/boe/vinculos/adicionar',
                            method: 'POST',
                            data: { boe, pessoa_id: id, tipo: tipoVinc, _token: $('meta[name="csrf-token"]').attr('content') }
                        }).done((resp) => {
                            console.log('💾 Vínculo BOE persistido:', resp);
                        }).fail((xhr) => {
                            console.warn('⚠️ Falha ao persistir vínculo BOE:', xhr.responseJSON || xhr.status);
                        });
                    }
                    */
                } else {
                    // ✅ FIX: Se não encontrou, remove o vínculo para o chip ficar vermelho
                    console.warn('❌ Pessoa não encontrada (Nome exato ou CPF). Removendo vínculo do chip:', nome);
                    this.vinculos[tipo][index] = { nome: nome, pessoa_id: null };

                    // Não mostrar erro intrusivo para cada chip não encontrado, apenas logar e deixar vermelho
                    // if (this.mostrarErro) this.mostrarErro('Pessoa não encontrada no cadastro.');
                }
            })
            .fail((xhr) => {
                console.error('❌ Erro ao pesquisar pessoa:', xhr.responseJSON || xhr.status);
                if (this.mostrarErro) this.mostrarErro('Erro ao consultar o cadastro de pessoas.');
            })
            .always(() => {
                // ✅ FIX: Usar 'this' pois OcorrenciasApp pode não estar no window (const)
                console.log('🔄 Finalizando atualização do chip, chamando renderização...');
                this.deduplicarChips(tipo);
                this.atualizarChips(tipo);
                if (typeof this.atualizarEstadoBotoes === 'function') {
                    this.atualizarEstadoBotoes();
                }
            });
    },



    atualizarEstadoBotoes: function () {
        const tipos = ['vitimas', 'autores', 'testemunhas', 'condutores', 'outros'];
        let temChipVermelho = false;

        tipos.forEach(tipo => {
            const nomes = this.envolvidos[tipo] || [];
            const vinculos = this.vinculos[tipo] || [];

            nomes.forEach((nome, index) => {
                const vinculo = vinculos[index];
                const estaVinculado = !!(vinculo && (vinculo.pessoa_id || vinculo.vinculo_id));
                if (!estaVinculado) {
                    temChipVermelho = true;
                }
            });
        });

        const $btnSalvar = $('#btnSalvar');
        const $btnEditar = $('#btnEditar');

        if (temChipVermelho) {
            $btnSalvar.prop('disabled', true);
            $btnEditar.prop('disabled', true);

            // Opcional: Adicionar tooltip ou aviso visual
            if (!$('#avisoChipVermelho').length) {
                $('#acoes-botoes').append('<div id="avisoChipVermelho" class="text-danger mt-2 small"><i class="bi bi-exclamation-triangle"></i> Resolva os itens em vermelho antes de salvar.</div>');
            }
        } else {
            // ✅ CORREÇÃO: Salvar só habilita para NOVOS registros (sem ID válido)
            const isNovo = !this.currentId || this.currentId === '' || this.currentId === 'null' || this.currentId === 0;
            
            if (isNovo && !$btnSalvar.html().includes('spinner')) {
                $btnSalvar.prop('disabled', false);
            } else {
                $btnSalvar.prop('disabled', true);
            }

            // Editar só habilita se tiver ID selecionado e for o dono
            const isOwner = this.isOwner !== undefined ? this.isOwner : true;
            if (!isNovo && isOwner && !$btnEditar.html().includes('spinner')) {
                $btnEditar.prop('disabled', false);
            } else {
                $btnEditar.prop('disabled', true);
            }
            $('#avisoChipVermelho').remove();
        }
    },

    normalizarNome: function (s) {
        return (s || '')
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '')
            .toUpperCase()
            .replace(/\s+/g, ' ')
            .trim();
    },

    addOrLinkChip: function (tipoPlural, nome, pessoaId) {
        const tiposValidos = ['vitimas', 'autores', 'testemunhas', 'condutores'];
        if (!tiposValidos.includes(tipoPlural)) return;
        const nomes = this.envolvidos[tipoPlural] || [];
        const vincs = this.vinculos[tipoPlural] || [];
        const alvo = this.normalizarNome(nome);

        let idx = -1;
        for (let i = 0; i < nomes.length; i++) {
            if (this.normalizarNome(nomes[i]) === alvo) { idx = i; break; }
        }

        if (idx >= 0) {
            this.vinculos[tipoPlural] = this.vinculos[tipoPlural] || [];
            const reg = this.vinculos[tipoPlural][idx] || { nome: nomes[idx] };
            reg.pessoa_id = pessoaId || reg.pessoa_id || null;
            this.vinculos[tipoPlural][idx] = reg;
        } else {
            nomes.push(nome);
            this.envolvidos[tipoPlural] = nomes;
            this.vinculos[tipoPlural] = vincs;
            this.vinculos[tipoPlural].push({ nome, pessoa_id: pessoaId || null });
        }

        this.deduplicarChips(tipoPlural);
        this.atualizarChips(tipoPlural);
        this.atualizarEstadoBotoes();
    },

    deduplicarChips: function (tipoPlural) {
        const nomes = this.envolvidos[tipoPlural] || [];
        const vincs = this.vinculos[tipoPlural] || [];
        const mapa = {};
        for (let i = 0; i < nomes.length; i++) {
            const key = this.normalizarNome(nomes[i]);
            const vinc = vincs[i] || { nome: nomes[i] };
            if (!mapa[key]) {
                mapa[key] = { nome: nomes[i], vinculo: vinc };
            } else {
                const atual = mapa[key];
                const atualTem = !!(atual.vinculo && (atual.vinculo.pessoa_id || atual.vinculo.vinculo_id));
                const novoTem = !!(vinc && (vinc.pessoa_id || vinc.vinculo_id));
                if (novoTem && !atualTem) {
                    mapa[key] = { nome: nomes[i], vinculo: vinc };
                }
            }
        }
        const novosNomes = [];
        const novosVinculos = [];
        Object.keys(mapa).forEach(k => {
            novosNomes.push(mapa[k].nome);
            novosVinculos.push(mapa[k].vinculo);
        });
        this.envolvidos[tipoPlural] = novosNomes;
        this.vinculos[tipoPlural] = novosVinculos;
    },

    deduplicarTodosChips: function () {
        ['vitimas', 'autores', 'testemunhas', 'condutores', 'outros'].forEach(t => this.deduplicarChips(t));
        this.atualizarChips('vitimas');
        this.atualizarChips('autores');
        this.atualizarChips('testemunhas');
        this.atualizarChips('condutores');
        this.atualizarChips('outros');
        this.atualizarEstadoBotoes();
    },

    // ✅ NOVO: Preparar dados dos envolvidos para envio
    prepararDadosEnvolvidos: function () {
        // Remover campos anteriores
        $('[name^="vitimas"], [name^="autores"], [name^="testemunhas"], [name^="condutores"], [name^="outros"], [name="envolvidos_json"]').remove();

        const hasChipsModule = (typeof window.obterEnvolvidosParaSalvar === 'function') && window.envolvidosChips;

        // ✅ FIX: Se o módulo de chips está ativo, ele é a ÚNICA fonte de verdade.
        // NÃO fazer fallback para arrays internos (que podem conter dados "sujos" de um BOE anterior).
        let nomesEscolhidos;
        if (hasChipsModule) {
            nomesEscolhidos = {
                vitimas: (window.envolvidosChips.vitimas || []).map(v => v.nome).filter(Boolean),
                autores: (window.envolvidosChips.autores || []).map(a => a.nome).filter(Boolean),
                testemunhas: (window.envolvidosChips.testemunhas || []).map(t => t.nome).filter(Boolean),
                condutores: (window.envolvidosChips.condutores || []).map(c => c.nome).filter(Boolean),
                outros: (window.envolvidosChips.outros || []).map(o => o.nome).filter(Boolean)
            };
        } else {
            // Fallback: sem módulo de chips, usar arrays internos do app
            nomesEscolhidos = {
                vitimas: (this.envolvidos.vitimas || []).slice(),
                autores: (this.envolvidos.autores || []).slice(),
                testemunhas: (this.envolvidos.testemunhas || []).slice(),
                condutores: (this.envolvidos.condutores || []).slice(),
                outros: (this.envolvidos.outros || []).slice()
            };
        }

        console.log('📋 [prepararDadosEnvolvidos] Fonte:', hasChipsModule ? 'chips' : 'app', '| Dados:', JSON.stringify(nomesEscolhidos));

        nomesEscolhidos.vitimas.forEach((nome, index) => {
            $('#formInicio').append(`<input type="hidden" name="vitimas[${index}]" value="${nome}">`);
        });
        nomesEscolhidos.autores.forEach((nome, index) => {
            $('#formInicio').append(`<input type="hidden" name="autores[${index}]" value="${nome}">`);
        });
        nomesEscolhidos.testemunhas.forEach((nome, index) => {
            $('#formInicio').append(`<input type="hidden" name="testemunhas[${index}]" value="${nome}">`);
        });
        nomesEscolhidos.condutores.forEach((nome, index) => {
            $('#formInicio').append(`<input type="hidden" name="condutores[${index}]" value="${nome}">`);
        });
        nomesEscolhidos.outros.forEach((nome, index) => {
            $('#formInicio').append(`<input type="hidden" name="outros[${index}]" value="${nome}">`);
        });

        if (hasChipsModule) {
            const dadosChips = window.obterEnvolvidosParaSalvar();
            const jsonDados = JSON.stringify(dadosChips);
            $('#formInicio').append(`<input type="hidden" name="envolvidos_json" value='${jsonDados}'>`);
            console.log('✅ Dados dos chips preparados para envio (módulo chips):', dadosChips);
        } else {
            console.log('✅ Dados dos chips preparados para envio (OcorrenciasApp):', nomesEscolhidos);
        }
    },

    // ✅ NOVO: Carregar envolvidos do registro
    carregarEnvolvidos: function (dados) {
        // Limpar arrays internos antes de atribuir novos
        this.envolvidos = {
            vitimas: dados.vitimas ? dados.vitimas.slice() : [],
            autores: dados.autores ? dados.autores.slice() : [],
            testemunhas: dados.testemunhas ? dados.testemunhas.slice() : [],
            condutores: dados.condutores ? dados.condutores.slice() : [],
            outros: dados.outros ? dados.outros.slice() : []
        };

        // Reseta vínculos ao carregar novos dados básicos
        this.vinculos = { vitimas: [], autores: [], testemunhas: [], condutores: [], outros: [] };

        // Atualizar chips
        this.atualizarChips('vitimas');
        this.atualizarChips('autores');
        this.atualizarChips('testemunhas');
        this.atualizarChips('condutores');
        this.atualizarChips('outros');
    },

    // ✅ Novo: Carregar vínculos do BOE e hidratar chips com vinculo_id
    // 🎯 Abre o editor de oitiva/depoimento/interrogatório p/ a pessoa, já com o texto salvo (se houver)
    abrirEditorOitiva: function (termo, boe, pessoaId, papel, textoSalvo) {
        console.log('🟢 [OITIVA] abrirEditorOitiva:', { termo, boe, pessoaId, papel, temTexto: !!textoSalvo });
        // Monta os dados globais do documento (cabeçalho, delegado, etc.) + dados da pessoa
        let dados = {};
        if (typeof DocumentoService !== 'undefined' && DocumentoService.capturarDadosGlobais) {
            try { dados = DocumentoService.capturarDadosGlobais(); console.log('✅ [OITIVA] capturarDadosGlobais OK'); } catch (e) { console.warn('⚠️ [OITIVA] capturarDadosGlobais falhou:', e); dados = {}; }
        } else {
            console.warn('⚠️ [OITIVA] DocumentoService não carregado');
        }

        // Garante o BOE nos dados
        dados.boe = boe || dados.boe || '';

        // Encontra os dados da pessoa no cadastro (nome, rg, cpf, endereço...) pelo pessoa_id
        // Para isso, consulta a pessoa no backend e mescla nos dados do documento
        const self = this;
        $.ajax({
            url: '/pessoa/' + pessoaId,
            method: 'GET',
            success: function (resp) {
                if (resp && resp.data) {
                    const p = resp.data;
                    Object.assign(dados, {
                        nome: p.Nome || dados.nome || '',
                        alcunha: p.Alcunha || '',
                        nascimento: p.Nascimento || '',
                        idade: self.calcularIdade(p.Nascimento) || '',
                        estcivil: p.EstCivil || '',
                        naturalidade: p.Naturalidade || '',
                        rg: p.RG || '',
                        cpf: p.CPF || '',
                        profissao: p.Profissao || '',
                        instrucao: p.Instrucao || '',
                        telefone: p.Telefone || '',
                        mae: p.Mae || '',
                        pai: p.Pai || '',
                        endereco: p.Endereco || ''
                    });
                }
                self._abrirEditorComSessao(termo, boe, pessoaId, papel, textoSalvo, dados);
            },
            error: function () {
                self._abrirEditorComSessao(termo, boe, pessoaId, papel, textoSalvo, dados);
            }
        });
    },

    // 🎯 Cria a sessão temporária do documento e abre o editor com o texto salvo injetado
    _abrirEditorComSessao: function (termo, boe, pessoaId, papel, textoSalvo, dados) {
        // Adiciona metadados para o editor saber quem é (salvar depois)
        dados._pessoa_id = pessoaId;
        dados._boe = boe;
        dados._papel = papel;
        // Se tem texto salvo, coloca na sessão p/ o editor preencher
        if (textoSalvo) dados._conteudo_salvo = textoSalvo;
        console.log('🔍 [OITIVA] _abrirEditorComSessao → _conteudo_salvo:', dados._conteudo_salvo ? `${String(dados._conteudo_salvo).substring(0, 80)}... (${String(dados._conteudo_salvo).length} chars)` : '(NÃO DEFINIDO)');

        const urlRota = {
            interrogatorio: '/interrogatorio', 
            depoimento: '/depoimento', 
            declaracao: '/declaracao',
            "TERMO DE DECLARACAO": "/declaracao",
            "TERMO DE DEPOIMENTO": "/depoimento",
            "TERMO DE INTERROGATORIO": "/interrogatorio",
            "CERTIDAO DE ASSINATURA INDIVIDUAL": "/certidao-assinaturas-individual",
            "CERTIDAO NADA CONSTA POLICIA AGIL": "/certidao-nada-consta-policia-agil",
            "AUTO DE APRESENTACAO E APREENSAO": "/auto-apreensao",
            "TERMO DE RESTITUICAO": "/documentos/termo-restituicao",
            "TERMO DE RENUNCIA E DESISTENCIA DE REPRESENTACAO": "/documentos/termo-renuncia-representacao",
            "TERMO DE REPRESENTACAO": "/documentos/termo-representacao",
            "TERMO DE COMPROMISSO": "/documentos/termo-compromisso-juizo",
            "LAUDO TRAUMATOLOGICO": "/pericia-traumatologico",
            "TERMO TRAUMATOLOGICO": "/pericia-traumatologico",
            "LAUDO TRAUMATOLOGICO IML": "/termo-traumatologico-iml",
            "TERMO TRAUMATOLOGICO IML": "/termo-traumatologico-iml",
            "REQUISICAO IML": "/termo-traumatologico-iml",
            "OFICIO IML": "/termo-traumatologico-iml",
            "PERICIA EM LOCAL DE CRIME": "/pericia-local-de-crime",
            "CERTIDAO DE ASSINATURA APFD": "/certidao-assinaturas-apfd",
            "AAFAI CONDUTOR": "/aafai-condutor",
            "APFD CONDUTOR": "/apfd-condutor",
            "AUTO CIRCUNSTACIADO - AUTOR": "/autocircunstanciado",
            "COMUNICACAO DE APFD": "/oficios-apfd-dinamico",
            "COMUNICACAO DE APFD - UNICO OFICIO": "/oficios-apfd-unico",
            "MANDADO DE PRISAO - OFICIOS": "/oficios-mp",
            "MANDADO DE PRISAO - OFICIO FAMILIA": "/oficiofamilia-mp",
            "APFD - OFICIO FAMILIA": "/oficiofamilia-apfd",
            "MANDADO DE PRISAO - RECOLHIMENTO": "/recolhimento-mp",
            "TERMO DE LIBERACAO DE MENOR - INFRATOR": "/liberacao-infrator",
            "AAFAI - AUTOR": "/aafai-autor1",
            "APFD - AUTOR": "/apfd-autor1",
            "NOTA DE CULPA": "/notadeculpa-dinamica",
            "NOTA DE CIENCIA - GARANTIAS CONSTITUCIONAIS": "/notadeculpa-dinamica?tipo=ciencia",
            "AAFAI - TESTEMUNHA": "/aafai-testemunha1",
            "APFD - TESTEMUNHA": "/apfd-testemunha1",
            "AAFAI - VITIMA": "/aafai-vitima1",
            "APFD - VITIMA": "/apfd-vitima1",
            "ALIENACAO ANTECIPADA": "/alienacao-antecipada",
            "AUTO DE CONSTATACAO PRELIMINAR DE VEICULO": "/auto-constatacao-veicular",
            "PARTE DE SERVICO - ADULTERACAO VEICULAR": "/parte-servico-adulteracao"
        };
        
        // Se a rota tiver query param (?tipo=ciencia), precisamos separar a base para concatenar o /--DADOS--
        let rotaBase = urlRota[termo] || '/depoimento';
        let urlBase = '';
        
        if (rotaBase.includes('?')) {
            const partes = rotaBase.split('?');
            urlBase = partes[0] + '/--DADOS--?' + partes[1];
        } else {
            urlBase = rotaBase + '/--DADOS--';
        }

        if (typeof DocumentoService !== 'undefined' && DocumentoService.gerar) {
            DocumentoService.gerar(urlBase, dados);
        } else {
            window.open(rotaBase + '/' + btoa(JSON.stringify(dados)), '_blank');
        }
    },

    calcularIdade: function (nasc) {
        if (!nasc) return '';
        try {
            const d = new Date(String(nasc).split('/').reverse().join('-') + (('T' + nasc) ? '' : ''));
            if (isNaN(d)) {
                // tenta formato ISO
                const d2 = new Date(nasc);
                if (isNaN(d2)) return '';
                return Math.floor((Date.now() - d2.getTime()) / (365.25 * 24 * 3600 * 1000));
            }
            return Math.floor((Date.now() - d.getTime()) / (365.25 * 24 * 3600 * 1000));
        } catch (e) { return ''; }
    },

    carregarVinculosDoBoe: function (boe) {
        if (!boe || boe === 'N/A') return;
        $.ajax({
            url: "/boe/vinculos/listar/" + encodeURIComponent(boe),
            method: 'GET',
            success: (response) => {
                if (response.success && response.data) {
                    const data = response.data;

                    // ✅ NOVO: Capturar flag de propriedade
                    this.isOwner = response.is_owner !== undefined ? response.is_owner : true;
                    this.ownerName = response.owner_name || null;

                    // ✅ BACKUP: Preservando os chips que o usuário adicionou manualmente (sem vinculo_id no banco)
                    const backupManuais = { vitimas: [], autores: [], testemunhas: [], condutores: [], outros: [] };
                    ['vitimas', 'autores', 'testemunhas', 'condutores', 'outros'].forEach(tipo => {
                        (this.vinculos[tipo] || []).forEach((v, index) => {
                            if (v && !v.vinculo_id) {
                                backupManuais[tipo].push({
                                    nome: this.envolvidos[tipo] && this.envolvidos[tipo][index] ? this.envolvidos[tipo][index] : v.nome,
                                    vinculo: v,
                                    chipCompleto: (window.envolvidosChips && window.envolvidosChips[tipo]) ? window.envolvidosChips[tipo].find(c => c.nome === (this.envolvidos[tipo][index] || v.nome)) : null
                                });
                            }
                        });
                    });

                    const validarNome = (nome) => nome && typeof nome === 'string' && nome.trim().length > 2 && !nome.toUpperCase().includes('NÃO INFORMADO') && !nome.toUpperCase().includes('NAO INFORMADO');
                    this.envolvidos.vitimas = (data.vitimas || []).map(p => p.Nome || p.nome || '').filter(validarNome);
                    this.envolvidos.autores = (data.autores || []).map(p => p.Nome || p.nome || '').filter(validarNome);
                    this.envolvidos.testemunhas = (data.testemunhas || []).map(p => p.Nome || p.nome || '').filter(validarNome);
                    this.envolvidos.condutores = (data.condutor || []).map(p => p.Nome || p.nome || '').filter(validarNome);
                    this.envolvidos.outros = (data.outros || []).map(p => p.Nome || p.nome || '').filter(validarNome);

                    // ✅ CORREÇÃO: Preservar TODOS os dados da pessoa nos vínculos
                    // O campo 'detalhes' é usado pelo sincronizarComChipsModule para popular os chips
                    const mapVinculo = (p) => ({
                        nome: p.Nome || p.nome || '',
                        vinculo_id: p.vinculo_id,
                        pessoa_id: p.IdCad || p.id,
                        status_aprovacao: p.status_aprovacao || 'aprovado',
                        criado_por_nome: p.criado_por_nome || null,
                        tem_oitiva: p.tem_oitiva || false,
                        detalhes: {
                            Nome: p.Nome || p.nome || '',
                            Alcunha: p.Alcunha || p.alcunha || '',
                            Nascimento: p.Nascimento || p.nascimento || '',
                            Idade: p.Idade || p.idade || '',
                            EstCivil: p.EstCivil || p.estcivil || p.estado_civil || '',
                            Naturalidade: p.Naturalidade || p.naturalidade || '',
                            RG: p.RG || p.rg || '',
                            CPF: p.CPF || p.cpf || '',
                            Profissao: p.Profissao || p.profissao || '',
                            Instrucao: p.Instrucao || p.instrucao || p.escolaridade || '',
                            Telefone: p.Telefone || p.telefone || '',
                            Mae: p.Mae || p.mae || '',
                            Pai: p.Pai || p.pai || '',
                            Endereco: p.Endereco || p.endereco || '',
                            TipoPenal: p.TipoPenal || p.tipopenal || '',
                            Fianca: p.Fianca || p.fianca || '',
                            FiancaExt: p.FiancaExt || p.fianca_ext || '',
                            FiancaPago: p.FiancaPago || p.fianca_pago || false
                        }
                    });

                    this.vinculos.vitimas = (data.vitimas || []).filter(p => validarNome(p.Nome || p.nome)).map(mapVinculo);
                    this.vinculos.autores = (data.autores || []).filter(p => validarNome(p.Nome || p.nome)).map(mapVinculo);
                    this.vinculos.testemunhas = (data.testemunhas || []).filter(p => validarNome(p.Nome || p.nome)).map(mapVinculo);
                    this.vinculos.condutores = (data.condutor || []).filter(p => validarNome(p.Nome || p.nome)).map(mapVinculo);
                    this.vinculos.outros = (data.outros || []).filter(p => validarNome(p.Nome || p.nome)).map(mapVinculo);

                    // ✅ MERGE: Restaurar os envolvidos manuais que não vieram do banco
                    ['vitimas', 'autores', 'testemunhas', 'condutores', 'outros'].forEach(tipo => {
                        backupManuais[tipo].forEach(itemManual => {
                            if (itemManual.nome && !this.envolvidos[tipo].includes(itemManual.nome)) {
                                this.envolvidos[tipo].push(itemManual.nome);
                                this.vinculos[tipo].push(itemManual.vinculo);
                            }
                        });
                    });

                    // Sincronizar com window.envolvidosChips ANTES de atualizar a UI
                    // Isso garante que qualquer lógica dependente de window.envolvidosChips tenha os dados prontos
                    this.sincronizarComChipsModule();

                    this.atualizarChips('vitimas');
                    this.atualizarChips('autores');
                    this.atualizarChips('testemunhas');
                    this.atualizarChips('condutores');
                    this.atualizarChips('outros');


                    // ✅ NOVO: Se for o dono, inicia monitoramento de novas sugestões
                    if (this.isOwner) {
                        this.iniciarPollingSugestoes(boe);
                    } else {
                        this.pararPollingSugestoes();
                    }

                    // ✅ NOVO: Mostrar banner de propriedade se não for dono
                    this.mostrarBannerPropriedade();

                    console.log('✅ Carregamento de vínculos concluído.');
                    
                    if (this.currentId) {
                        $.ajax({
                            url: `/apfd/detalhes/listar/${this.currentId}`,
                            method: 'GET',
                            success: (det) => {
                                if (det.success && det.data) {
                                    const d = det.data;
                                    this.detalhes = { AUTOR: {}, VITIMA: {}, TESTEMUNHA: {} };
                                    (d.AUTOR || []).forEach(x => { this.detalhes.AUTOR[x.pessoa_id] = x; });
                                    (d.VITIMA || []).forEach(x => { this.detalhes.VITIMA[x.pessoa_id] = x; });
                                    (d.TESTEMUNHA || []).forEach(x => { this.detalhes.TESTEMUNHA[x.pessoa_id] = x; });
                                }
                            }
                        });
                    }
                }
            },
            error: (xhr) => {
                console.error('Erro ao listar vínculos do BOE:', xhr);
            }
        });
    },

    conciliarEnvolvidosBD: function (tipos = ['vitimas', 'autores', 'testemunhas', 'condutores', 'outros']) {
        const normaliza = (s) => this.normalizarNome(s);
        const buscar = (termo) => $.ajax({ url: '/pesquisar-pessoa', method: 'GET', dataType: 'json', data: { term: termo } });

        const tarefas = [];
        const self = this;

        tipos.forEach((tipo) => {
            // ✅ FIX: Preservar detalhes já armazenados (vindos da extração do BOE)
            // Em vez de zerar self.vinculos[tipo] = [], salvamos os detalhes existentes
            // para re-aplicar após a conciliação, evitando a race condition.
            const detalhesPreservados = {};
            (self.vinculos[tipo] || []).forEach((vinc, idx) => {
                if (vinc && vinc.detalhes) {
                    const nome = self.envolvidos[tipo][idx] || vinc.nome;
                    if (nome) detalhesPreservados[nome] = vinc.detalhes;
                }
            });
            self.vinculos[tipo] = [];

            (self.envolvidos[tipo] || []).forEach((nome, index) => {
                // Tenta pegar CPF e Nascimento dos detalhes importados
                let detImportado = null;
                if (self.dadosImportados && self.dadosImportados[nome]) {
                    detImportado = self.dadosImportados[nome];
                }

                let cpfImportado = detImportado ? detImportado.cpf : null;
                const nascImportado = detImportado ? detImportado.nascimento : null;

                // Limpa o CPF para ver se realmente tem números (evita lixo da IA como "NÃO INFORMADO")
                const cpfNumeros = cpfImportado ? cpfImportado.replace(/[^\d]/g, '') : '';
                if (cpfNumeros.length < 3) {
                    cpfImportado = null; // Invalida se for lixo de texto
                }

                // BUSCA PELO NOME!
                // Por que não pelo CPF? Porque se a IA extrair um CPF, mas o banco não tiver esse CPF salvo (campo vazio), 
                // a query do backend vai falhar e retornar 0 pessoas.
                // Buscando pelo NOME, o backend traz a pessoa (mesmo sem CPF) e os filtros Nível 1/2/3 conferem o resto.
                const termoBusca = nome;

                tarefas.push(
                    buscar(termoBusca).done((lista) => {
                        const alvoNome = normaliza(nome);
                        const alvoCpf = cpfImportado ? cpfImportado.replace(/[^\d]/g, '') : null;
                        const alvoNasc = nascImportado ? nascImportado.trim() : null;

                        let item = null;

                        // --- TRIPLE CHECK LOGIC ---

                        // Nível 1: Match por CPF (Absolute)
                        if (alvoCpf) {
                            item = (lista || []).find(x => {
                                const cpfBanco = (x.cpf || '').replace(/[^\d]/g, '');
                                return cpfBanco === alvoCpf;
                            });
                        }

                        // Nível 2: Match por Nome + Data de Nascimento (High Certainty)
                        if (!item && alvoNasc) {
                            item = (lista || []).find(x => {
                                const nomeMatch = normaliza(x.nome) === alvoNome;
                                // Converte data do banco (Y-m-d) para d/m/Y se necessário para comparar com o BOE
                                let nascBanco = x.nascimento || '';
                                if (nascBanco.includes('-')) {
                                    const partes = nascBanco.split('-');
                                    nascBanco = `${partes[2]}/${partes[1]}/${partes[0]}`;
                                }
                                const nascMatch = nascBanco.trim() === alvoNasc;
                                return nomeMatch && nascMatch;
                            });
                        }

                        // Nível 3: Match por Nome apenas (Strict)
                        if (!item) {
                            item = (lista || []).find(x => {
                                const nomeMatch = normaliza(x.nome) === alvoNome;
                                if (!nomeMatch) return false;

                                // Se o nome bate, mas a data de nascimento no banco é DIFERENTE da do BOE, NÃO vincula.
                                let nascBanco = x.nascimento || '';
                                if (nascBanco.includes('-')) {
                                    const partes = nascBanco.split('-');
                                    nascBanco = `${partes[2]}/${partes[1]}/${partes[0]}`;
                                }

                                if (alvoNasc && nascBanco && nascBanco.trim() !== alvoNasc) {
                                    return false; // Conflito de data de nascimento -> ignora
                                }

                                return true; // Sem data de nascimento para comparar ou data bateu
                            });
                        }

                        const id = item ? (item.id || item.IdCad) : null;
                        
                        // ✅ FIX: Restaurar detalhes preservados
                        const detalhes = detalhesPreservados[nome] || null;
                        const vincAtual = self.vinculos[tipo][index] || {};
                        
                        if (id) {
                            self.vinculos[tipo][index] = Object.assign({}, vincAtual, { nome: nome, pessoa_id: id, detalhes: detalhes });
                        } else {
                            // Mantém o objeto de detalhes, só crava que pessoa_id é null
                            self.vinculos[tipo][index] = Object.assign({}, vincAtual, { nome: nome, pessoa_id: null, detalhes: detalhes });
                        }
                    })
                );
            });
        });

        $.when.apply($, tarefas).always(() => {
            self.sincronizarComChipsModule();
            self.atualizarChips('vitimas');
            self.atualizarChips('autores');
            self.atualizarChips('testemunhas');
            self.atualizarChips('condutores');
            self.atualizarChips('outros');
            // ✅ Garante que o estado dos botões seja atualizado após carregar todos os chips
            self.atualizarEstadoBotoes();
        });
    },

    // ✅ CORREÇÃO COMPLETA: Sistema de autocomplete para documentos (IGUAL AO DO CONDUTOR)
    setupDocumentosAutocomplete: function () {
        const documentos = [
            'DESPACHO DE CONCLUSAO',
            'ROL DE TESTEMUNHAS',
            // EXAMES PRELIMINARES E PERÍCIAS
            'AVALIACAO DE OBJETOS',
            'AVALIACAO INDIRETA DE OBJETOS',
            'EXAME DE CONSTATACAO DE DANOS E AVALIACAO',
            'EXAME DE CONSTATACAO DE DANOS INDIRETA',
            'EXAME DE EFICIENCIA DE ARMA DE FOGO',
            'EXAME DE EFICIENCIA DE ARMA DE FOGO (COM DISPARO)',
            'PERICIA EM VEICULO',
            'PERICIA PAPILOSCOPICA EM VEICULO',
            'PERICIA EM LOCAL DE CRIME',
            'PERICIA PAPILOSCOPICA EM LOCAL DE CRIME',
            'PERICIA DE CONFRONTACAO PAPILOSCOPICA',
            'PERICIA PAPILOSCOPICA EM PESSOA',
            'PERICIA PAPILOSCOPICA EM OBJETO',
            'EXAME PRELIMINAR DE ENTORPECENTES',
            'PERICIA DEFINITIVA EM ENTORPECENTES',
            'PERICIA DE ARROMBAMENTO',
            'OFICIO DE PRONTUARIO HOSPITALAR',
            'PERICIA DOCUMENTOSCOPICA',
            'PERICIA DE LOCAL - LUMINOL',
            'PERICIA DE INFORMATICA',
            'TERMO DE AUTORIZACAO PARA EXTRACAO DE DADOS',
            'OFICIO COMUNICACAO A ADVOGADO',
            'OFICIO ENCAMINHAR VEICULO CIRETRAN',
            'CERTIDAO DE MIDIAS EM NUVEM DRIVE',
            'CERTIDAO NADA CONSTA POLICIA AGIL',
            'COMUNICACAO INTERNA (C.I.) - REMESSA DE PROCEDIMENTOS',
            'COMUNICACAO INTERNA (C.I.) - REMESSA DE OBJETOS E DOCUMENTOS',
            'COMUNICACAO INTERNA (C.I.) - ADMINISTRATIVA / GENÉRICA',
            'COMUNICACAO INTERNA (C.I.) - ENCAMINHAMENTO AO IITB',
            'OFICIO PARA INSTITUICAO FINANCEIRA / BANCO',
            'OFICIO SOLICITANDO CERTIDAO DE OBITO',
            'OFICIO DE ENCAMINHAMENTO DE CADAVER AO IML',
            'OFICIO REQUISITANDO APRESENTACAO DE POLICIAL MILITAR',
            'CERTIDAO DE COMPARECIMENTO',
            'CERTIDAO DE COMUNICACAO A FAMILIA DO PRESO',
            'RECIBO DE ENTREGA DE PRESO (CONDUTOR)',
            'RECIBO DE PROCEDIMENTO (CUSTODIA/DESEC)',
            'AUTO DE DEPOSITO FIEL',
            'TERMO DE GUARDA E ENTREGA DE VEICULO',
            'TERMO DE APREENSAO',
            'CAPA DE BOC (FLAGRANTE / PORTARIA)',
            'CAPA DE TCO (FLAGRANTE / PORTARIA)',
            'ORDEM DE SERVICO - INTIMACAO',
            'OFICIO DE REMESSA DE PROCEDIMENTO',
            'ALIENACAO ANTECIPADA',
            'AUTO DE CONSTATACAO PRELIMINAR DE VEICULO',
            'PARTE DE SERVICO - ADULTERACAO VEICULAR'
        ];

        // ✅ PROTEÇÃO: garante que o array nunca tenha duplicatas (evita itens repetidos no dropdown)
        const documentosUnicos = [...new Set(documentos)];

        let selectedIndex = -1;
        let sugestoesAtuais = [];

        const $inputDocumento = $('#termoDocumentoInicio');
        const $sugestoesContainer = $('#sugestoesDocumentosInicio');

        // ✅ CORREÇÃO: Verificar se os elementos existem
        if (!$inputDocumento.length || !$sugestoesContainer.length) {
            console.error('❌ Elementos do autocomplete não encontrados!');
            return;
        }

        console.log('✅ Inicializando autocomplete para documentos...');

        function filtrarSugestoes(termo) {
            if (!termo) return [];
            termo = termo.toUpperCase();
            return documentosUnicos.filter(doc => doc.toUpperCase().includes(termo));
        }

        function mostrarSugestoes(sugestoes) {
            $sugestoesContainer.empty();
            selectedIndex = -1;
            sugestoesAtuais = sugestoes;

            if (!sugestoes.length) {
                $sugestoesContainer.hide();
                return;
            }

            sugestoes.forEach((sugestao, index) => {
                const $item = $('<a>', {
                    class: 'list-group-item list-group-item-action',
                    href: '#',
                    text: sugestao,
                    'data-index': index
                });

                $item.on('mouseenter', function () {
                    $sugestoesContainer.find('a').removeClass('active');
                    $(this).addClass('active');
                    selectedIndex = index;
                });

                $item.on('click', function (e) {
                    e.preventDefault();
                    $inputDocumento.val(sugestao);
                    $sugestoesContainer.hide();
                    $inputDocumento.focus();
                    console.log('✅ Documento selecionado:', sugestao);
                });

                $sugestoesContainer.append($item);
            });

            $sugestoesContainer.show();
        }

        // ✅ CORREÇÃO: Eventos do autocomplete
        $inputDocumento.off('input').on('input', function () {
            const termo = $(this).val().trim();
            console.log('🔍 Pesquisando:', termo);
            const sugestoes = filtrarSugestoes(termo);
            console.log('📋 Sugestões encontradas:', sugestoes);
            mostrarSugestoes(sugestoes);
        });

        $inputDocumento.off('keydown').on('keydown', function (e) {
            const $items = $sugestoesContainer.find('a');
            if (!$items.length) return;

            if (e.key === 'ArrowDown') {
                e.preventDefault();
                selectedIndex = (selectedIndex + 1) % $items.length;
                $items.removeClass('active').eq(selectedIndex).addClass('active');
            } else if (e.key === 'ArrowUp') {
                e.preventDefault();
                selectedIndex = (selectedIndex - 1 + $items.length) % $items.length;
                $items.removeClass('active').eq(selectedIndex).addClass('active');
            } else if (e.key === 'Enter' && selectedIndex >= 0) {
                e.preventDefault();
                $inputDocumento.val(sugestoesAtuais[selectedIndex]);
                $sugestoesContainer.hide();
            } else if (e.key === 'Escape') {
                $sugestoesContainer.hide();
            }
        });

        // ✅ CORREÇÃO: Fechar sugestões ao clicar fora
        $(document).off('click.autocomplete').on('click.autocomplete', function (e) {
            if (!$inputDocumento.is(e.target) &&
                !$sugestoesContainer.is(e.target) &&
                $sugestoesContainer.has(e.target).length === 0) {
                $sugestoesContainer.hide();
            }
        });

        $inputDocumento.off('blur').on('blur', function () {
            setTimeout(() => $sugestoesContainer.hide(), 150);
        });

        console.log('✅ Autocomplete inicializado com sucesso!');
    },

    // ✅ NOVO: Função para impressão de documentos
    imprimirDocumentoInicio: function (docNomeOpcional) {
        const documentoSelecionado = (docNomeOpcional || $('#termoDocumentoInicio').val() || '').trim().toUpperCase();

        // Validações básicas
        if (!documentoSelecionado) {
            this.mostrarErro('Por favor, selecione ou digite o nome do documento.');
            return;
        }

        // ✅ NOVA VALIDAÇÃO: Campos obrigatórios para impressão
        const camposObrigatorios = {
            'BOE': $('#inputBOE').val().trim(),
            'Delegado': $('#inputDelegado').val().trim(),
            'Escrivão': $('#inputEscrivao').val().trim(),
            'Delegacia': $('#inputDelegacia').val().trim(),
            'Cidade': $('#inputCidade').val().trim()
        };

        // Verifica campos vazios
        const camposVazios = [];
        for (const [campo, valor] of Object.entries(camposObrigatorios)) {
            if (!valor) {
                camposVazios.push(campo);
            }
        }

        if (camposVazios.length > 0) {
            this.mostrarErro(`Para imprimir o documento, preencha os seguintes campos obrigatórios: ${camposVazios.join(', ')}`);
            return;
        }

        // Verifica se as rotas de impressão estão definidas
        if (typeof rotasImpressaoInicio === 'undefined') {
            this.mostrarErro('Rotas de impressão não configuradas. Recarregue a página.');
            return;
        }

        // ✅ CAPTURA CENTRALIZADA DE DADOS (Substitui toda a lógica manual anterior)
        const dados = DocumentoService.capturarDadosGlobais();

        if (!rotasImpressaoInicio[documentoSelecionado]) {
            this.mostrarErro(`Documento "${documentoSelecionado}" não está configurado!`);
            return;
        } 
        
        // ✅ NOVA LÓGICA: Interceptar PERÍCIA EM LOCAL DE CRIME se houver > 1 vítima
        if ((documentoSelecionado === 'PERICIA EM LOCAL DE CRIME' || documentoSelecionado === 'PERICIA PAPILOSCOPICA EM LOCAL DE CRIME') && dados.vitimas && dados.vitimas.length > 1) {
            this._abrirModalSelecaoVitimas(dados, documentoSelecionado);
            return;
        }

        // ✅ NOVA LÓGICA: Interceptar CONFRONTAÇÃO PAPILOSCÓPICA ou PERÍCIA EM PESSOA para selecionar alvo
        if ((documentoSelecionado === 'PERICIA DE CONFRONTACAO PAPILOSCOPICA' || documentoSelecionado === 'PERICIA PAPILOSCOPICA EM PESSOA') && 
           ((dados.vitimas && dados.vitimas.length > 0) || (dados.autores && dados.autores.length > 0))) {
            this._abrirModalSelecaoConfrontacao(dados, documentoSelecionado);
            return;
        }

        // ✅ NOVA LÓGICA: Interceptar ENTORPECENTES
        if (documentoSelecionado === 'EXAME PRELIMINAR DE ENTORPECENTES' || documentoSelecionado === 'PERICIA DEFINITIVA EM ENTORPECENTES') {
            this._abrirModalSelecaoEntorpecentes(dados, documentoSelecionado);
            return;
        }

        // ✅ NOVA LÓGICA: Interceptar ARROMBAMENTO
        if (documentoSelecionado === 'PERICIA DE ARROMBAMENTO') {
            this._abrirModalArrombamento(dados, documentoSelecionado);
            return;
        }

        // ✅ NOVA LÓGICA: Interceptar OFICIO PRONTUARIO HOSPITALAR
        if (documentoSelecionado === 'OFICIO DE PRONTUARIO HOSPITALAR') {
            this._abrirModalProntuarioHospitalar(dados, documentoSelecionado);
            return;
        }

        // ✅ NOVA LÓGICA: Interceptar PERICIA DOCUMENTOSCOPICA
        if (documentoSelecionado === 'PERICIA DOCUMENTOSCOPICA') {
            this._abrirModalDocumentoscopica(dados, documentoSelecionado);
            return;
        }

        // ✅ NOVA LÓGICA: Interceptar PERICIA DE LOCAL - LUMINOL
        if (documentoSelecionado === 'PERICIA DE LOCAL - LUMINOL') {
            this._abrirModalPericiaLocal(dados, documentoSelecionado);
            return;
        }

        // ✅ NOVA LÓGICA: Interceptar PERICIA DE INFORMATICA
        if (documentoSelecionado === 'PERICIA DE INFORMATICA') {
            this._abrirModalPericiaInformatica(dados, documentoSelecionado);
            return;
        }

        // ✅ NOVA LÓGICA: Interceptar TERMO DE AUTORIZACAO PARA EXTRACAO DE DADOS
        if (documentoSelecionado === 'TERMO DE AUTORIZACAO PARA EXTRACAO DE DADOS') {
            this._abrirModalTermoAutorizacao(dados, documentoSelecionado);
            return;
        }

        // ✅ NOVA LÓGICA: Interceptar OFICIO COMUNICACAO A ADVOGADO
        if (documentoSelecionado === 'OFICIO COMUNICACAO A ADVOGADO') {
            this._abrirModalComunicaAdvogado(dados, documentoSelecionado);
            return;
        }

        // ✅ NOVA LÓGICA: Interceptar OFICIO ENCAMINHAR VEICULO CIRETRAN
        if (documentoSelecionado === 'OFICIO ENCAMINHAR VEICULO CIRETRAN') {
            this._abrirModalEncaminharVeiculo(dados, documentoSelecionado);
            return;
        }

        // ✅ NOVA LÓGICA: Interceptar CERTIDAO DE MIDIAS EM NUVEM DRIVE
        if (documentoSelecionado === 'CERTIDAO DE MIDIAS EM NUVEM DRIVE') {
            this._abrirModalCertidaoMidiasDrive(dados, documentoSelecionado);
            return;
        }

        // ✅ NOVA LÓGICA: Interceptar CI DE REMESSA DE PROCEDIMENTOS
        if (documentoSelecionado === 'COMUNICACAO INTERNA (C.I.) - REMESSA DE PROCEDIMENTOS') {
            this._abrirModalCIRemessaProcedimentos(dados, documentoSelecionado);
            return;
        }

        // ✅ NOVA LÓGICA: Interceptar CI DE REMESSA DE OBJETOS/DOCUMENTOS
        if (documentoSelecionado === 'COMUNICACAO INTERNA (C.I.) - REMESSA DE OBJETOS E DOCUMENTOS') {
            this._abrirModalCIRemessaObjetosDocumentos(dados, documentoSelecionado);
            return;
        }

        // ✅ NOVA LÓGICA: Interceptar CI ADMINISTRATIVA / GENÉRICA
        if (documentoSelecionado === 'COMUNICACAO INTERNA (C.I.) - ADMINISTRATIVA / GENÉRICA') {
            this._abrirModalCIGenerica(dados, documentoSelecionado);
            return;
        }

        // ✅ NOVA LÓGICA: Interceptar CI DE ENCAMINHAMENTO AO IITB
        if (documentoSelecionado === 'COMUNICACAO INTERNA (C.I.) - ENCAMINHAMENTO AO IITB') {
            this._abrirModalCIEncaminhamentoIITB(dados, documentoSelecionado);
            return;
        }

        // ✅ NOVA LÓGICA: Interceptar OFÍCIO PARA INSTITUIÇÃO FINANCEIRA / BANCO
        if (documentoSelecionado === 'OFICIO PARA INSTITUICAO FINANCEIRA / BANCO') {
            this._abrirModalOficioBanco(dados, documentoSelecionado);
            return;
        }

        // ✅ NOVA LÓGICA: Interceptar OFÍCIO DE CERTIDÃO DE ÓBITO
        if (documentoSelecionado === 'OFICIO SOLICITANDO CERTIDAO DE OBITO') {
            this._abrirModalOficioCertidaoObito(dados, documentoSelecionado);
            return;
        }

        // ✅ NOVA LÓGICA: Interceptar OFÍCIO DE ENCAMINHAMENTO DE CADÁVER AO IML
        if (documentoSelecionado === 'OFICIO DE ENCAMINHAMENTO DE CADAVER AO IML') {
            this._abrirModalOficioIML(dados, documentoSelecionado);
            return;
        }

        // ✅ NOVA LÓGICA: Interceptar OFÍCIO REQUISITANDO PM
        if (documentoSelecionado === 'OFICIO REQUISITANDO APRESENTACAO DE POLICIAL MILITAR') {
            this._abrirModalOficioPM(dados, documentoSelecionado);
            return;
        }

        // ✅ NOVA LÓGICA: Interceptar CERTIDÃO DE COMPARECIMENTO
        if (documentoSelecionado === 'CERTIDAO DE COMPARECIMENTO') {
            this._abrirModalCertidaoComparecimento(dados, documentoSelecionado);
            return;
        }

        // ✅ NOVA LÓGICA: Interceptar CERTIDÃO DE COMUNICAÇÃO À FAMÍLIA
        if (documentoSelecionado === 'CERTIDAO DE COMUNICACAO A FAMILIA DO PRESO') {
            this._abrirModalCertidaoComunicaFamilia(dados, documentoSelecionado);
            return;
        }

        // ✅ NOVA LÓGICA: Interceptar RECIBO DE ENTREGA DE PRESO
        if (documentoSelecionado === 'RECIBO DE ENTREGA DE PRESO (CONDUTOR)') {
            this._abrirModalReciboPreso(dados, documentoSelecionado);
            return;
        }

        // ✅ NOVA LÓGICA: Interceptar RECIBO DE PROCEDIMENTO
        if (documentoSelecionado === 'RECIBO DE PROCEDIMENTO (CUSTODIA/DESEC)') {
            this._abrirModalReciboProcedimento(dados, documentoSelecionado);
            return;
        }

        // ✅ NOVA LÓGICA: Interceptar AUTO DE DEPÓSITO FIEL
        if (documentoSelecionado === 'AUTO DE DEPOSITO FIEL') {
            this._abrirModalAutoDepositoFiel(dados, documentoSelecionado);
            return;
        }

        // ✅ NOVA LÓGICA: Interceptar TERMO DE GUARDA E ENTREGA DE VEÍCULO
        if (documentoSelecionado === 'TERMO DE GUARDA E ENTREGA DE VEICULO') {
            this._abrirModalTermoGuardaVeiculo(dados, documentoSelecionado);
            return;
        }

        // ✅ NOVA LÓGICA: Interceptar TERMO DE APREENSÃO
        if (documentoSelecionado === 'TERMO DE APREENSAO') {
            this._abrirModalTermoApreensao(dados, documentoSelecionado);
            return;
        }

        // ✅ NOVA LÓGICA: Interceptar CAPA DE BOC e CAPA DE TCO
        if (documentoSelecionado === 'CAPA DE BOC (FLAGRANTE / PORTARIA)' || documentoSelecionado === 'CAPA DE TCO (FLAGRANTE / PORTARIA)') {
            this._abrirModalCapaProcedimento(dados, documentoSelecionado);
            return;
        }

        // ✅ NOVA LÓGICA: Interceptar ORDEM DE SERVIÇO DE INTIMAÇÃO
        if (documentoSelecionado === 'ORDEM DE SERVICO - INTIMACAO') {
            this._abrirModalOrdemServicoIntimacao(dados, documentoSelecionado);
            return;
        }

        // ✅ NOVA LÓGICA: Interceptar OFÍCIO DE REMESSA DE PROCEDIMENTO
        if (documentoSelecionado === 'OFICIO DE REMESSA DE PROCEDIMENTO') {
            this._abrirModalOficioRemessa(dados, documentoSelecionado);
            return;
        }

        // ✅ NOVA LÓGICA: Interceptar REPRESENTAÇÃO PELA ALIENAÇÃO ANTECIPADA, AUTO DE CONSTATAÇÃO E PARTE DE SERVIÇO
        if (documentoSelecionado === 'ALIENACAO ANTECIPADA' || 
            documentoSelecionado === 'AUTO DE CONSTATACAO PRELIMINAR DE VEICULO' ||
            documentoSelecionado === 'PARTE DE SERVICO - ADULTERACAO VEICULAR') {
            this._abrirModalAlienacaoAntecipada(dados, documentoSelecionado);
            return;
        }

        // ✅ NOVA LÓGICA: Interceptar AUTO DE RECONHECIMENTO FOTOGRAFICO
        if (documentoSelecionado === 'AUTO DE RECONHECIMENTO FOTOGRAFICO') {
            const rota = rotasImpressaoInicio[documentoSelecionado];
            abrirModalReconhecimentoFotografico(rota, dados);
            return;
        }

        this._continuarImpressaoDocumentoInicio(dados, documentoSelecionado);
    },

    _abrirModalSelecaoConfrontacao: function(dados, documentoSelecionado) {
        const containerAutores = $('#listaAutoresConfrontacao');
        const containerVitimas = $('#listaVitimasConfrontacao');
        
        containerAutores.empty();
        containerVitimas.empty();
        
        // Popula Autores
        if (dados.autores && dados.autores.length > 0) {
            dados.autores.forEach((autor, index) => {
                const checkbox = `
                    <div class="form-check">
                        <input class="form-check-input autor-checkbox" type="checkbox" value="${index}" id="autorConfCheck${index}" checked style="transform: scale(1.3); margin-right: 8px;">
                        <label class="form-check-label fs-6" for="autorConfCheck${index}">
                            ${autor.nome || 'Não informado'}
                        </label>
                    </div>
                `;
                containerAutores.append(checkbox);
            });
        } else {
            containerAutores.html('<span class="text-muted small">Nenhum autor cadastrado</span>');
        }

        // Popula Vítimas
        if (dados.vitimas && dados.vitimas.length > 0) {
            dados.vitimas.forEach((vitima, index) => {
                const checkbox = `
                    <div class="form-check">
                        <input class="form-check-input vitima-conf-checkbox" type="checkbox" value="${index}" id="vitimaConfCheck${index}" checked style="transform: scale(1.3); margin-right: 8px;">
                        <label class="form-check-label fs-6" for="vitimaConfCheck${index}">
                            ${vitima.nome || 'Não informada'}
                        </label>
                    </div>
                `;
                containerVitimas.append(checkbox);
            });
        } else {
            containerVitimas.html('<span class="text-muted small">Nenhuma vítima cadastrada</span>');
        }

        $('#btnConfirmarSelecaoConfrontacao').off('click').on('click', () => {
            const autoresSelecionados = [];
            $('.autor-checkbox:checked').each(function() {
                const idx = parseInt($(this).val());
                autoresSelecionados.push(dados.autores[idx]);
            });

            const vitimasSelecionadas = [];
            $('.vitima-conf-checkbox:checked').each(function() {
                const idx = parseInt($(this).val());
                vitimasSelecionadas.push(dados.vitimas[idx]);
            });

            // Permite gerar mesmo sem nenhum marcado (caso queira preencher manual), 
            // ou podemos forçar que tenha pelo menos um
            if (autoresSelecionados.length === 0 && dados.autores && dados.autores.length > 0) {
                this.mostrarErro('Selecione pelo menos um autor/suspeito.');
                return;
            }

            dados.autores = autoresSelecionados;
            dados.lista_autores = autoresSelecionados;
            
            dados.vitimas = vitimasSelecionadas;
            dados.lista_vitimas = vitimasSelecionadas;

            $('#modalSelecaoConfrontacao').modal('hide');
            this._continuarImpressaoDocumentoInicio(dados, documentoSelecionado);
        });

        $('#modalSelecaoConfrontacao').modal('show');
    },

    _abrirModalSelecaoVitimas: function(dados, documentoSelecionado) {
        const container = $('#listaVitimasCheckboxes');
        container.empty();
        
        dados.vitimas.forEach((vitima, index) => {
            const checkbox = `
                <div class="form-check">
                    <input class="form-check-input vitima-checkbox" type="checkbox" value="${index}" id="vitimaCheck${index}" checked style="transform: scale(1.3); margin-right: 8px;">
                    <label class="form-check-label fs-6" for="vitimaCheck${index}">
                        ${vitima.nome}
                    </label>
                </div>
            `;
            container.append(checkbox);
        });

        $('#btnConfirmarSelecaoVitimas').off('click').on('click', () => {
            const vitimasSelecionadas = [];
            $('.vitima-checkbox:checked').each(function() {
                const idx = parseInt($(this).val());
                vitimasSelecionadas.push(dados.vitimas[idx]);
            });

            if (vitimasSelecionadas.length === 0) {
                this.mostrarErro('Selecione pelo menos uma vítima para gerar o documento.');
                return;
            }

            dados.vitimas = vitimasSelecionadas;
            dados.lista_vitimas = vitimasSelecionadas;

            $('#modalSelecaoVitimas').modal('hide');
            this._continuarImpressaoDocumentoInicio(dados, documentoSelecionado);
        });

        $('#modalSelecaoVitimas').modal('show');
    },

    _abrirModalSelecaoEntorpecentes: function(dados, documentoSelecionado) {
        const isDefinitiva = (documentoSelecionado === 'PERICIA DEFINITIVA EM ENTORPECENTES');
        
        if (isDefinitiva) {
            $('#hrAutuadosEntorpecentes, #grupoAutuadosEntorpecentes').show();
        } else {
            $('#hrAutuadosEntorpecentes, #grupoAutuadosEntorpecentes').hide();
        }

        // Limpar e preencher checkboxes de Autuados/Envolvidos se houver
        const containerAutores = $('#containerCheckboxesAutoresEntorpecentes');
        containerAutores.empty();
        $('#inputAutuadosManuais').val(''); // Reseta o input manual
        
        if (dados.autores && dados.autores.length > 0) {
            dados.autores.forEach((autor, index) => {
                const autorNome = autor.nome || autor; // Lida com objeto ou string
                const checkboxHtml = `
                    <div class="form-check d-flex align-items-center">
                        <input class="form-check-input autor-checkbox-entorpecentes" type="checkbox" value="${autorNome}" id="chkAutorEnt_${index}" checked style="transform: scale(1.3); margin-right: 10px;">
                        <label class="form-check-label fs-6" style="cursor: pointer;" for="chkAutorEnt_${index}">${autorNome}</label>
                    </div>
                `;
                containerAutores.append(checkboxHtml);
            });
        } else {
            containerAutores.append('<span class="text-muted small">Nenhum autor vinculado na ocorrência.</span>');
        }

        // Habilita ou desabilita os campos de quantidade para os pre-definidos
        $('.entorpecente-checkbox').off('change').on('change', function() {
            const inputQtd = $(this).closest('.d-flex').find('.qtd-input');
            if ($(this).is(':checked')) {
                inputQtd.prop('disabled', false).focus();
            } else {
                inputQtd.prop('disabled', true).val('');
            }
        });

        // Habilita ou desabilita o campo 'Outras Drogas'
        $('#chkOutrasDrogas').off('change').on('change', function() {
            if ($(this).is(':checked')) {
                $('#inputOutrasDrogas').prop('disabled', false).focus();
                $('#qtdOutras').prop('disabled', false);
            } else {
                $('#inputOutrasDrogas').prop('disabled', true).val('');
                $('#qtdOutras').prop('disabled', true).val('');
            }
        });

        // Limpa estado inicial
        $('.entorpecente-checkbox').prop('checked', false).trigger('change');
        $('#chkOutrasDrogas').prop('checked', false).trigger('change');

        function numeroPorExtenso(numStr) {
            const num = parseInt(numStr, 10);
            if (isNaN(num) || num < 0 || num > 999) return numStr;
            if (num === 0) return "zero";
            if (num === 100) return "cem";

            const unidades = ["", "um", "dois", "três", "quatro", "cinco", "seis", "sete", "oito", "nove"];
            const dezenas_especiais = ["dez", "onze", "doze", "treze", "quatorze", "quinze", "dezesseis", "dezessete", "dezoito", "dezenove"];
            const dezenas = ["", "", "vinte", "trinta", "quarenta", "cinquenta", "sessenta", "setenta", "oitenta", "noventa"];
            const centenas = ["", "cento", "duzentos", "trezentos", "quatrocentos", "quinhentos", "seiscentos", "setecentos", "oitocentos", "novecentos"];

            let extenso = "";
            let c = Math.floor(num / 100);
            let d = Math.floor((num % 100) / 10);
            let u = num % 10;
            
            if (c > 0) {
                extenso += centenas[c];
                if (d > 0 || u > 0) extenso += " e ";
            }
            
            if (d === 1) {
                extenso += dezenas_especiais[u];
            } else {
                if (d > 1) {
                    extenso += dezenas[d];
                    if (u > 0) extenso += " e ";
                }
                if (u > 0 && d !== 1) {
                    extenso += unidades[u];
                }
            }
            return extenso;
        }

        function formatarNumeroExtenso(val) {
            if (!/^[\d.,]+$/.test(val)) return val;
            
            if (/^\d+$/.test(val)) {
                let ext = numeroPorExtenso(val);
                return ext !== val ? val + " (" + ext + ")" : val;
            }
            
            const parts = val.replace(',', '.').split('.');
            if (parts.length === 2 && parts[0] !== "" && parts[1] !== "") {
                let ext1 = numeroPorExtenso(parts[0]);
                let ext2 = numeroPorExtenso(parts[1]);
                if (ext1 !== parts[0] && ext2 !== parts[1]) {
                    return val + " (" + ext1 + " vírgula " + ext2 + ")";
                }
            }
            return val;
        }

        $('#btnConfirmarSelecaoEntorpecentes').off('click').on('click', () => {
            const drogasSelecionadas = [];
            
            $('.entorpecente-checkbox:checked').each(function() {
                const nome = $(this).val();
                let qtd;
                
                if (nome === 'CRACK') {
                    let pedras = $('#qtdCrackPedras').val().trim();
                    let peso = $('#qtdCrackPeso').val().trim();
                    
                    if (pedras) pedras = formatarNumeroExtenso(pedras);
                    
                    if (peso && /^[\d.,]+$/.test(peso)) {
                        peso = formatarNumeroExtenso(peso) + ' gramas';
                    }
                    
                    if (pedras && peso) {
                        qtd = '<strong>' + pedras + '</strong> pedras pesando <strong>aproximadamente ' + peso + '</strong>';
                    } else if (pedras) {
                        qtd = '<strong>' + pedras + '</strong> pedras';
                    } else if (peso) {
                        qtd = '<strong>aproximadamente ' + peso + '</strong>';
                    } else {
                        qtd = '<strong>___</strong>';
                    }
                } else {
                    let val = $(this).closest('.d-flex').find('.qtd-input').val().trim();
                    if (val && /^[\d.,]+$/.test(val)) {
                        val = formatarNumeroExtenso(val) + ' gramas';
                    }
                    qtd = val || '___';
                }
                
                drogasSelecionadas.push({ nome: nome, qtd: qtd });
            });

            if ($('#chkOutrasDrogas').is(':checked')) {
                const outras = $('#inputOutrasDrogas').val().trim().toUpperCase();
                const qtdOutras = $('#qtdOutras').val().trim() || '___';
                if (outras) {
                    drogasSelecionadas.push({ nome: outras, qtd: qtdOutras });
                }
            }

            if (drogasSelecionadas.length === 0) {
                this.mostrarErro('Selecione pelo menos uma substância para gerar o ofício.');
                return;
            }

            // Injeta a lista formatada no objeto de dados
            dados.lista_drogas = drogasSelecionadas;
            
            // Pega os autores selecionados nos checkboxes
            const autoresSelecionados = [];
            $('.autor-checkbox-entorpecentes:checked').each(function() {
                autoresSelecionados.push($(this).val());
            });
            
            const autuadosManuais = $('#inputAutuadosManuais').val().trim();
            if (autuadosManuais) {
                autoresSelecionados.push(autuadosManuais);
            }
            
            if (autoresSelecionados.length > 0) {
                dados.autuados_manuais = autoresSelecionados.join(' e ');
            } else {
                dados.autuados_manuais = '';
            }

            $('#modalSelecaoEntorpecentes').modal('hide');
            this._continuarImpressaoDocumentoInicio(dados, documentoSelecionado);
        });

        $('#modalSelecaoEntorpecentes').modal('show');
    },

    _abrirModalArrombamento: function(dados, documentoSelecionado) {
        // Preenche automaticamente com o Endereço do Fato caso exista no BOE
        const endFatoOriginal = dados.end_fato || $('#inputEndFato').val() || '';
        $('#inputLocalArrombamento').val(endFatoOriginal);

        $('#btnConfirmarArrombamento').off('click').on('click', () => {
            const localFato = $('#inputLocalArrombamento').val().trim();
            if (!localFato) {
                this.mostrarErro('Por favor, informe o local do arrombamento.');
                return;
            }

            dados.local_fato = localFato;
            
            $('#modalArrombamento').modal('hide');
            this._continuarImpressaoDocumentoInicio(dados, documentoSelecionado);
        });

        $('#modalArrombamento').modal('show');
    },

    _abrirModalProntuarioHospitalar: function(dados, documentoSelecionado) {
        // Preencher naturezas/motivos
        const motivoOriginal = dados.incidencia_penal || $('#inputIncidenciaPenal').val() || '';
        $('#inputMotivoInternamento').val(motivoOriginal);

        // Limpar hospital
        $('#inputHospitalNome').val('');

        // Gerar radios das vítimas
        const containerRadios = $('#containerRadiosVitimasProntuario');
        containerRadios.empty();
        $('#inputVitimaManualProntuario').val('');

        if (dados.vitimas && dados.vitimas.length > 0) {
            dados.vitimas.forEach((vitima, index) => {
                const radio = `
                    <div class="form-check">
                        <input class="form-check-input vitima-prontuario-radio" type="radio" name="vitimaProntuario" value="${vitima.nome}" id="vitimaProntRadio${index}">
                        <label class="form-check-label fs-6" for="vitimaProntRadio${index}">
                            ${vitima.nome}
                        </label>
                    </div>
                `;
                containerRadios.append(radio);
            });
            // Marcar o primeiro por padrão
            containerRadios.find('input[type="radio"]').first().prop('checked', true);
        } else {
            containerRadios.html('<span class="text-muted small mb-2 d-block">Nenhuma vítima listada no BOE. Digite manualmente abaixo.</span>');
        }

        $('#btnConfirmarProntuarioHospitalar').off('click').on('click', () => {
            const hospitalNome = $('#inputHospitalNome').val().trim();
            const motivoInternamento = $('#inputMotivoInternamento').val().trim();
            
            // Determinar vítima selecionada
            let vitimaNome = '';
            const vitimaManual = $('#inputVitimaManualProntuario').val().trim();
            if (vitimaManual) {
                vitimaNome = vitimaManual;
            } else {
                vitimaNome = $('input[name="vitimaProntuario"]:checked').val() || '';
            }

            if (!hospitalNome) {
                this.mostrarErro('Por favor, informe o nome do Hospital.');
                return;
            }
            if (!vitimaNome) {
                this.mostrarErro('Por favor, informe ou selecione o nome da vítima.');
                return;
            }
            if (!motivoInternamento) {
                this.mostrarErro('Por favor, informe o motivo do atendimento.');
                return;
            }

            dados.hospital_nome = hospitalNome;
            dados.vitima_nome = vitimaNome;
            dados.motivo_internamento = motivoInternamento;
            
            $('#modalProntuarioHospitalar').modal('hide');
            this._continuarImpressaoDocumentoInicio(dados, documentoSelecionado);
        });

        $('#modalProntuarioHospitalar').modal('show');
    },

    _abrirModalDocumentoscopica: function(dados, documentoSelecionado) {
        $('#inputDocumentosPericiados').val('');
        $('#inputAutorManualDoc').val('');
        
        const containerRadios = $('#containerRadiosAutoresDoc');
        containerRadios.empty();

        if (dados.autores && dados.autores.length > 0) {
            dados.autores.forEach((autor, index) => {
                const radio = `
                    <div class="form-check">
                        <input class="form-check-input autor-doc-radio" type="radio" name="autorDoc" value="${autor.nome}" id="autorDocRadio${index}">
                        <label class="form-check-label fs-6" for="autorDocRadio${index}">
                            ${autor.nome}
                        </label>
                    </div>
                `;
                containerRadios.append(radio);
            });
            // Marcar o primeiro por padrão
            containerRadios.find('input[type="radio"]').first().prop('checked', true);
        } else {
            containerRadios.html('<span class="text-muted small mb-2 d-block">Nenhum autor listado no BOE. Digite manualmente abaixo.</span>');
        }

        $('#btnConfirmarDocumentoscopica').off('click').on('click', () => {
            const documentosPericiados = $('#inputDocumentosPericiados').val().trim();
            
            // Determinar autor selecionado
            let autorNome = '';
            const autorManual = $('#inputAutorManualDoc').val().trim();
            if (autorManual) {
                autorNome = autorManual;
            } else {
                autorNome = $('input[name="autorDoc"]:checked').val() || '';
            }

            if (!documentosPericiados) {
                this.mostrarErro('Por favor, informe os documentos a serem periciados.');
                return;
            }
            if (!autorNome) {
                this.mostrarErro('Por favor, informe ou selecione o nome do autor/investigado.');
                return;
            }

            dados.documentos_periciados = documentosPericiados;
            dados.autor_nome = autorNome;
            
            $('#modalDocumentoscopica').modal('hide');
            this._continuarImpressaoDocumentoInicio(dados, documentoSelecionado);
        });

        $('#modalDocumentoscopica').modal('show');
    },

    _abrirModalPericiaLocal: function(dados, documentoSelecionado) {
        // Preencher endereço original se existir
        const enderecoOriginal = dados.endereco || $('#inputEnderecoLocalFato').val() || '';
        $('#inputEnderecoImovel').val(enderecoOriginal);
        $('#inputRelatoFatoLocal').val('');

        $('#btnConfirmarPericiaLocal').off('click').on('click', () => {
            const enderecoImovel = $('#inputEnderecoImovel').val().trim();
            const relatoFato = $('#inputRelatoFatoLocal').val().trim();

            if (!enderecoImovel) {
                this.mostrarErro('Por favor, informe o endereço do imóvel/local a ser periciado.');
                return;
            }

            dados.endereco_imovel = enderecoImovel;
            dados.relato_fato = relatoFato;
            
            $('#modalPericiaLocal').modal('hide');
            this._continuarImpressaoDocumentoInicio(dados, documentoSelecionado);
        });

        $('#modalPericiaLocal').modal('show');
    },

    _abrirModalPericiaInformatica: function(dados, documentoSelecionado) {
        $('#inputAparelhosApreendidos').val('');
        $('#inputObjetivoExtracao').val('');

        $('#btnConfirmarPericiaInformatica').off('click').on('click', () => {
            const aparelhosApreendidos = $('#inputAparelhosApreendidos').val().trim();
            const objetivoExtracao = $('#inputObjetivoExtracao').val().trim();

            if (!aparelhosApreendidos) {
                this.mostrarErro('Por favor, informe os aparelhos/objetos apreendidos.');
                return;
            }
            if (!objetivoExtracao) {
                this.mostrarErro('Por favor, informe o objetivo da extração.');
                return;
            }

            dados.aparelhos_apreendidos = aparelhosApreendidos;
            dados.objetivo_extracao = objetivoExtracao;
            
            $('#modalPericiaInformatica').modal('hide');
            this._continuarImpressaoDocumentoInicio(dados, documentoSelecionado);
        });

        $('#modalPericiaInformatica').modal('show');
    },

    _abrirModalTermoAutorizacao: function(dados, documentoSelecionado) {
        const selectPessoa = $('#selectPessoaAutorizadora');
        selectPessoa.empty().append('<option value="" selected disabled>Selecione um envolvido...</option>');

        // Criar array unificado de envolvidos
        const envolvidos = [];
        if (dados.condutor) envolvidos.push({...dados.condutor, tipo: 'CONDUTOR'});
        if (dados.vitimas) dados.vitimas.forEach(v => envolvidos.push({...v, tipo: 'VÍTIMA'}));
        if (dados.autores) dados.autores.forEach(a => envolvidos.push({...a, tipo: 'AUTOR'}));
        if (dados.testemunhas) dados.testemunhas.forEach(t => envolvidos.push({...t, tipo: 'TESTEMUNHA'}));

        if (envolvidos.length > 0) {
            envolvidos.forEach((env, index) => {
                selectPessoa.append(`<option value="${index}">${env.nome} (${env.tipo})</option>`);
            });
        } else {
            selectPessoa.append('<option value="" disabled>Nenhum envolvido encontrado no B.O.</option>');
        }

        $('#inputDispositivoEletronico').val('');

        $('#btnConfirmarTermoAutorizacao').off('click').on('click', () => {
            const indexPessoa = selectPessoa.val();
            const dispositivo = $('#inputDispositivoEletronico').val().trim();

            if (indexPessoa === null || indexPessoa === "") {
                this.mostrarErro('Por favor, selecione quem está autorizando a extração.');
                return;
            }
            if (!dispositivo) {
                this.mostrarErro('Por favor, informe o dispositivo eletrônico ou conta.');
                return;
            }

            dados.pessoa_autorizadora = envolvidos[indexPessoa];
            dados.dispositivo_eletronico = dispositivo;
            
            $('#modalTermoAutorizacao').modal('hide');
            this._continuarImpressaoDocumentoInicio(dados, documentoSelecionado);
        });

        $('#modalTermoAutorizacao').modal('show');
    },

    _abrirModalComunicaAdvogado: function(dados, documentoSelecionado) {
        const selectCliente = $('#selectClienteAdvogado');
        selectCliente.empty().append('<option value="" selected disabled>Selecione o Cliente...</option>');

        // Criar array unificado de envolvidos
        const envolvidos = [];
        if (dados.condutor) envolvidos.push({...dados.condutor, tipo: 'CONDUTOR'});
        if (dados.vitimas) dados.vitimas.forEach(v => envolvidos.push({...v, tipo: 'VÍTIMA'}));
        if (dados.autores) dados.autores.forEach(a => envolvidos.push({...a, tipo: 'AUTOR'}));
        if (dados.testemunhas) dados.testemunhas.forEach(t => envolvidos.push({...t, tipo: 'TESTEMUNHA'}));

        if (envolvidos.length > 0) {
            envolvidos.forEach((env, index) => {
                selectCliente.append(`<option value="${index}">${env.nome} (${env.tipo})</option>`);
            });
        } else {
            selectCliente.append('<option value="" disabled>Nenhum envolvido encontrado no B.O.</option>');
        }

        $('#inputNomeAdvogado').val('');
        $('#inputCidadeAdvogado').val('');
        $('#selectAtoProcessual').val('');
        $('#inputDataHoraAto').val('');

        $('#btnConfirmarComunicaAdvogado').off('click').on('click', () => {
            const nomeAdv = $('#inputNomeAdvogado').val().trim();
            const cidadeAdv = $('#inputCidadeAdvogado').val().trim();
            const ato = $('#selectAtoProcessual').val();
            const indexCliente = selectCliente.val();
            const dataHora = $('#inputDataHoraAto').val().trim();

            if (!nomeAdv) {
                this.mostrarErro('Por favor, informe o nome do advogado.');
                return;
            }
            if (!ato) {
                this.mostrarErro('Por favor, selecione o ato processual.');
                return;
            }
            if (indexCliente === null || indexCliente === "") {
                this.mostrarErro('Por favor, selecione o cliente (envolvido).');
                return;
            }
            if (!dataHora) {
                this.mostrarErro('Por favor, informe a data e hora do ato.');
                return;
            }

            dados.nome_advogado = nomeAdv;
            dados.cidade_advogado = cidadeAdv;
            dados.ato_processual = ato;
            dados.cliente = envolvidos[indexCliente];
            dados.data_hora_ato = dataHora;
            
            $('#modalComunicaAdvogado').modal('hide');
            this._continuarImpressaoDocumentoInicio(dados, documentoSelecionado);
        });

        $('#modalComunicaAdvogado').modal('show');
    },

    _abrirModalEncaminharVeiculo: function(dados, documentoSelecionado) {
        $('#inputCiretranDestino').val('');
        $('#inputDadosVeiculoCiretran').val('');
        $('#inputJustificativaCiretran').val('');

        $('#btnConfirmarEncaminharVeiculo').off('click').on('click', () => {
            const ciretran = $('#inputCiretranDestino').val().trim();
            const veiculo = $('#inputDadosVeiculoCiretran').val().trim();
            const justificativa = $('#inputJustificativaCiretran').val().trim();

            if (!ciretran) {
                this.mostrarErro('Por favor, informe a CIRETRAN de destino.');
                return;
            }
            if (!veiculo) {
                this.mostrarErro('Por favor, informe os dados do veículo.');
                return;
            }

            dados.ciretran_destino = ciretran;
            dados.dados_veiculo = veiculo;
            dados.justificativa = justificativa;
            
            $('#modalEncaminharVeiculo').modal('hide');
            this._continuarImpressaoDocumentoInicio(dados, documentoSelecionado);
        });

        $('#modalEncaminharVeiculo').modal('show');
    },

    _abrirModalCertidaoMidiasDrive: function(dados, documentoSelecionado) {
        $('#inputDescricaoMidias').val('');
        $('#inputLinkDrive').val('');

        // Montar Dropdowns dinâmicos baseados nos envolvidos do B.O.
        const listaVitimas = $('#listaDropdownVitimas');
        const containerVitimas = $('#dropdownVitimasContainer');
        const listaTestemunhas = $('#listaDropdownTestemunhas');
        const containerTestemunhas = $('#dropdownTestemunhasContainer');

        listaVitimas.empty();
        listaTestemunhas.empty();
        let temVitima = false;
        let temTestemunha = false;

        const adicionarNoDropdown = (env, tipo, lista) => {
            const textoFornecido = `os documentos digitais, arquivos de mídia e registros apresentados pela pessoa de ${env.nome} (qualificad${env.sexo === 'F' ? 'a' : 'o'} nos autos como ${tipo})`;
            const html = `<li><a class="dropdown-item" href="#" onclick="document.getElementById('inputDescricaoMidias').value='${textoFornecido}'"><i class="bi bi-camera-fill me-2 text-secondary"></i>${env.nome}</a></li>`;
            lista.append(html);
        };

        if (dados.vitimas && dados.vitimas.length > 0) {
            temVitima = true;
            dados.vitimas.forEach(v => adicionarNoDropdown(v, 'Vítima', listaVitimas));
        }

        if (dados.testemunhas && dados.testemunhas.length > 0) {
            temTestemunha = true;
            dados.testemunhas.forEach(t => adicionarNoDropdown(t, 'Testemunha', listaTestemunhas));
        }
        
        if (dados.condutor) {
            temTestemunha = true; // Agrupar condutor nas testemunhas para não poluir muito
            adicionarNoDropdown(dados.condutor, 'Condutor', listaTestemunhas);
        }

        // Mostrar ou esconder os botões pai
        if (temVitima) containerVitimas.show(); else containerVitimas.hide();
        if (temTestemunha) containerTestemunhas.show(); else containerTestemunhas.hide();

        $('#btnConfirmarCertidaoMidiasDrive').off('click').on('click', () => {
            const descricao = $('#inputDescricaoMidias').val().trim();
            const link = $('#inputLinkDrive').val().trim();

            if (!link) {
                this.mostrarErro('Por favor, informe o link de acesso da nuvem (Drive).');
                return;
            }

            dados.descricao_midias = descricao;
            dados.link_drive = link;
            
            $('#modalCertidaoMidiasDrive').modal('hide');
            this._continuarImpressaoDocumentoInicio(dados, documentoSelecionado);
        });

        $('#modalCertidaoMidiasDrive').modal('show');
    },

    _abrirModalCIRemessaProcedimentos: function(dados, documentoSelecionado) {
        $('#inputCIDestinatario').val('GESTOR(A) DA 20ª DESEC – AFOGADOS DA INGAZEIRA');
        $('#selectCITipoProc').val('AUTO DE PRISÃO EM FLAGRANTE DELITO (APFD)');
        $('#checkCIFianca').prop('checked', false);
        $('#containerCIFianca').hide();
        $('#inputCIFiancaValor').val('');
        $('#inputCIFiancaExtenso').val('');

        const numeroParaExtenso = (valor) => {
            if (!valor) return '';
            let val = valor.replace(/[^\d.,]/g, '');
            if(val.indexOf(',') === -1 && val.indexOf('.') > -1) { val = val.replace('.', ','); }
            if(val.split(',').length > 2) return '';
            let numStr = val.replace(/\./g, '').replace(',', '.');
            let num = parseFloat(numStr);
            if (isNaN(num) || num <= 0) return '';
            const unidades = ['', 'um', 'dois', 'três', 'quatro', 'cinco', 'seis', 'sete', 'oito', 'nove'];
            const dez = ['dez', 'onze', 'doze', 'treze', 'quatorze', 'quinze', 'dezesseis', 'dezessete', 'dezoito', 'dezenove'];
            const dezenas = ['', '', 'vinte', 'trinta', 'quarenta', 'cinquenta', 'sessenta', 'setenta', 'oitenta', 'noventa'];
            const centenas = ['', 'cem', 'duzentos', 'trezentos', 'quatrocentos', 'quinhentos', 'seiscentos', 'setecentos', 'oitocentos', 'novecentos'];
            const cvt = (n) => {
                let r = '', c = Math.floor(n / 100), d = Math.floor((n % 100) / 10), u = n % 10;
                if (c===1 && d===0 && u===0) r = 'cem'; else if (c>0) r = c===1 ? 'cento' : centenas[c];
                if (d===1) r += (r?' e ':'') + dez[u]; else {
                    if (d>1) r += (r?' e ':'') + dezenas[d];
                    if (u>0) r += (r?' e ':'') + unidades[u];
                }
                return r;
            };
            let reais = Math.floor(num), centavos = Math.round((num - reais) * 100);
            let mi = Math.floor(reais/1000000); reais %= 1000000;
            let mil = Math.floor(reais/1000); reais %= 1000;
            let pt = [];
            if (mi>0) pt.push(cvt(mi) + (mi===1 ? ' milhão' : ' milhões'));
            if (mil>0) pt.push(cvt(mil) + ' mil');
            if (reais>0) pt.push(cvt(reais));
            let tr = pt.join(' e ') + (pt.length>0 ? (Math.floor(num)===1 ? ' real' : ' reais') : '');
            let tc = centavos>0 ? cvt(centavos) + (centavos===1 ? ' centavo' : ' centavos') : '';
            return tr && tc ? tr + ' e ' + tc : tr || tc;
        };

        $('#inputCIFiancaValor').off('keyup').on('keyup', function() {
            $('#inputCIFiancaExtenso').val(numeroParaExtenso($(this).val()));
        });

        $('#checkCIFianca').off('change').on('change', function() {
            if ($(this).is(':checked')) {
                $('#containerCIFianca').slideDown();
            } else {
                $('#containerCIFianca').slideUp();
            }
        });

        $('#btnConfirmarCIRemessaProcedimentos').off('click').on('click', () => {
            const destinatario = $('#inputCIDestinatario').val().trim();
            const tipoProc = $('#selectCITipoProc').val();
            const temFianca = $('#checkCIFianca').is(':checked');
            const valorFianca = $('#inputCIFiancaValor').val().trim();
            const extensoFianca = $('#inputCIFiancaExtenso').val().trim();

            if (!destinatario) {
                this.mostrarErro('Por favor, informe o destinatário.');
                return;
            }

            if (temFianca && (!valorFianca || !extensoFianca)) {
                this.mostrarErro('Por favor, informe o valor da fiança numérico e por extenso.');
                return;
            }

            dados.ci_destinatario = destinatario;
            dados.ci_tipo_proc = tipoProc;
            
            if (temFianca) {
                dados.ci_fianca = valorFianca;
                dados.ci_fianca_extenso = extensoFianca;
            }

            // Preparar nomes dos autores e vítimas formatados
            let autoresTexto = '';
            if (dados.autores && dados.autores.length > 0) {
                autoresTexto = dados.autores.map(a => a.nome).join(', ');
            } else if (dados.condutor) {
                // Em APFD o autor pode ser o preso
                autoresTexto = "NOME DO PRESO NÃO IDENTIFICADO"; // Vai tentar preencher com manual
            }
            dados.ci_autores = autoresTexto;

            let vitimasTexto = '';
            if (dados.vitimas && dados.vitimas.length > 0) {
                vitimasTexto = dados.vitimas.map(v => v.nome).join(', ');
            }
            dados.ci_vitimas = vitimasTexto;

            // Formatar Local
            let localFato = '';
            if (dados.endereco_fato) localFato += dados.endereco_fato;
            if (dados.numero_fato) localFato += ', ' + dados.numero_fato;
            if (dados.bairro_fato) localFato += ', ' + dados.bairro_fato;
            if (dados.cidade_fato) localFato += ', ' + dados.cidade_fato + '/PE';
            dados.ci_local = localFato;
            
            // Itens apreendidos da aba principal
            const apreensoesAba = $('#inputApreensao').val();
            if (apreensoesAba) {
                dados.ci_apreensoes = apreensoesAba;
            }
            
            $('#modalCIRemessaProcedimentos').modal('hide');
            this._continuarImpressaoDocumentoInicio(dados, documentoSelecionado);
        });

        $('#modalCIRemessaProcedimentos').modal('show');
    },

    _abrirModalCIRemessaObjetosDocumentos: function(dados, documentoSelecionado) {
        $('#inputCIDestinatarioRemessa').val('GESTOR(A) DA 20ª DESEC – AFOGADOS DA INGAZEIRA');
        $('#selectCITipoRemessa').val('OBJETOS').trigger('change');
        $('#selectCITipoProcRemessa').val('AUTO DE PRISÃO EM FLAGRANTE DELITO (APFD)');
        $('#inputCIOrigemDocs').val('');
        
        // Puxar as apreensões da aba Apreensão
        let apreensoesPadrao = $('#inputApreensao').val() || '';
        $('#inputCIListaItens').val(apreensoesPadrao);

        $('#selectCITipoRemessa').off('change').on('change', function() {
            if ($(this).val() === 'OBJETOS') {
                $('#containerRemessaObjetos').slideDown();
                $('#containerRemessaDocumentos').slideUp();
                $('#inputCIListaItens').val(apreensoesPadrao);
            } else {
                $('#containerRemessaObjetos').slideUp();
                $('#containerRemessaDocumentos').slideDown();
                $('#inputCIListaItens').val('');
            }
        });

        $('#btnConfirmarCIRemessaObjetosDocumentos').off('click').on('click', () => {
            const destinatario = $('#inputCIDestinatarioRemessa').val().trim();
            const tipoRemessa = $('#selectCITipoRemessa').val();
            const tipoProc = $('#selectCITipoProcRemessa').val();
            const origemDocs = $('#inputCIOrigemDocs').val().trim();
            const listaItens = $('#inputCIListaItens').val().trim();

            if (!destinatario) {
                this.mostrarErro('Por favor, informe o destinatário.');
                return;
            }

            if (!listaItens) {
                this.mostrarErro('Por favor, informe a lista de itens que serão enviados.');
                return;
            }

            dados.ci_destinatario = destinatario;
            dados.ci_tipo_remessa = tipoRemessa;
            dados.ci_lista_itens = listaItens;

            if (tipoRemessa === 'OBJETOS') {
                dados.ci_tipo_proc = tipoProc;
            } else {
                dados.ci_origem_docs = origemDocs;
            }

            let vitimasTexto = '';
            if (dados.vitimas && dados.vitimas.length > 0) {
                vitimasTexto = dados.vitimas.map(v => v.nome).join(', ');
            }
            dados.ci_vitimas = vitimasTexto;

            let localFato = '';
            if (dados.endereco_fato) localFato += dados.endereco_fato;
            if (dados.numero_fato) localFato += ', ' + dados.numero_fato;
            if (dados.bairro_fato) localFato += ', ' + dados.bairro_fato;
            if (dados.cidade_fato) localFato += ', ' + dados.cidade_fato + '/PE';
            dados.ci_local = localFato;
            
            $('#modalCIRemessaObjetosDocumentos').modal('hide');
            this._continuarImpressaoDocumentoInicio(dados, documentoSelecionado);
        });

        $('#modalCIRemessaObjetosDocumentos').modal('show');
    },

    _abrirModalCIGenerica: function(dados, documentoSelecionado) {
        // Reset defaults
        $('#inputCIGenericaDestinatario').val('GESTOR(A) DA 20ª DESEC – AFOGADOS DA INGAZEIRA');
        $('#inputCIGenericaAssunto').val('');
        $('#inputCIGenericaCorpo').val('Cumprimentando-o(a) cordialmente, sirvo-me do presente para informar/solicitar que...');

        $('#btnConfirmarCIGenerica').off('click').on('click', () => {
            const destinatario = $('#inputCIGenericaDestinatario').val().trim();
            const assunto = $('#inputCIGenericaAssunto').val().trim();
            const corpo = $('#inputCIGenericaCorpo').val().trim();

            if (!destinatario) {
                this.mostrarErro('Por favor, informe o destinatário da C.I.');
                return;
            }

            dados.ci_destinatario = destinatario;
            dados.ci_assunto = assunto;
            dados.ci_corpo = corpo;
            
            $('#modalCIGenerica').modal('hide');
            this._continuarImpressaoDocumentoInicio(dados, documentoSelecionado);
        });

        $('#modalCIGenerica').modal('show');
    },

    _abrirModalCIEncaminhamentoIITB: function(dados, documentoSelecionado) {
        // Reset defaults
        $('#inputQualificacaoIITB').val('');
        $('#inputPessoaManualIITB').val('');
        
        const containerRadios = $('#containerRadiosPessoasIITB');
        containerRadios.empty();

        // Juntar autores e vitimas para o IITB
        const todasAsPessoas = [];
        if (dados.autores && dados.autores.length > 0) todasAsPessoas.push(...dados.autores);
        if (dados.vitimas && dados.vitimas.length > 0) todasAsPessoas.push(...dados.vitimas);

        if (todasAsPessoas.length > 0) {
            todasAsPessoas.forEach((pessoa, index) => {
                const radio = `
                    <div class="col-md-6 mb-2">
                        <div class="form-check">
                            <input class="form-check-input pessoa-iitb-radio" type="radio" name="pessoaIITB" value="${pessoa.nome}" id="pessoaIITBRadio${index}">
                            <label class="form-check-label fs-6" for="pessoaIITBRadio${index}">
                                ${pessoa.nome}
                            </label>
                        </div>
                    </div>
                `;
                containerRadios.append(radio);
            });
            // Marcar o primeiro por padrão
            containerRadios.find('input[type="radio"]').first().prop('checked', true);
        } else {
            containerRadios.html('<div class="col-12"><span class="text-muted small">Nenhuma pessoa listada no BOE. Digite manualmente abaixo.</span></div>');
        }

        $('#btnConfirmarCIEncaminhamentoIITB').off('click').on('click', () => {
            // Determinar pessoa selecionada
            let pessoaNome = '';
            const pessoaManual = $('#inputPessoaManualIITB').val().trim();
            if (pessoaManual) {
                pessoaNome = pessoaManual;
            } else {
                pessoaNome = $('input[name="pessoaIITB"]:checked').val() || '';
            }

            const qualificacao = $('#inputQualificacaoIITB').val().trim();

            if (!pessoaNome) {
                this.mostrarErro('Por favor, informe ou selecione o nome da pessoa.');
                return;
            }

            dados.ci_pessoa_nome = pessoaNome;
            dados.ci_pessoa_qualificacao = qualificacao;
            
            $('#modalCIEncaminhamentoIITB').modal('hide');
            this._continuarImpressaoDocumentoInicio(dados, documentoSelecionado);
        });

        $('#modalCIEncaminhamentoIITB').modal('show');
    },

    _abrirModalOficioBanco: function(dados, documentoSelecionado) {
        // Reset defaults
        $('#selectBancoNome').val('BANCO DO BRASIL');
        $('#inputBancoAgencia').val('');
        $('#radioBancoImagens').prop('checked', true);
        $('#containerBancoDetalhes').hide();
        $('#inputBancoDetalhes').val('');

        $('input[name="radioBancoTipoSolicitacao"]').off('change').on('change', function() {
            if ($('#radioBancoDocumentos').is(':checked')) {
                $('#containerBancoDetalhes').slideDown();
            } else {
                $('#containerBancoDetalhes').slideUp();
                $('#inputBancoDetalhes').val('');
            }
        });

        $('#btnConfirmarOficioBanco').off('click').on('click', () => {
            const bancoNome = $('#selectBancoNome').val();
            const bancoAgencia = $('#inputBancoAgencia').val().trim();
            const tipoSolicitacao = $('input[name="radioBancoTipoSolicitacao"]:checked').val();
            const detalhes = $('#inputBancoDetalhes').val().trim();

            if (!bancoAgencia) {
                this.mostrarErro('Por favor, informe a agência do banco.');
                return;
            }

            if (tipoSolicitacao === 'DOCUMENTOS' && !detalhes) {
                this.mostrarErro('Por favor, informe os detalhes da solicitação de documentos (extratos, contas, etc.).');
                return;
            }

            dados.banco_nome = bancoNome;
            dados.banco_agencia = bancoAgencia;
            dados.banco_solicitacao_tipo = tipoSolicitacao;
            
            if (tipoSolicitacao === 'IMAGENS') {
                dados.banco_texto = 'Cumprimentando-o(a) cordialmente, sirvo-me do presente expediente para solicitar a Vossa Senhoria que determine o fornecimento, com a máxima brevidade possível, das imagens do circuito interno de segurança (CFTV) dessa agência bancária, referentes ao dia XX/XX/XXXX, no período compreendido entre XX:XXh e XX:XXh, que possam ter captado a movimentação suspeita relatada na ocorrência em epígrafe.\n\nAs imagens deverão ser fornecidas em mídia digital (pen drive, CD/DVD) ou através de link seguro para download, em formato compatível com os players de vídeo padrão de mercado.';
            } else {
                dados.banco_texto = 'Cumprimentando-o(a) cordialmente, sirvo-me do presente expediente para solicitar a Vossa Senhoria o envio da seguinte documentação, necessária à instrução da ocorrência em epígrafe:\n\n- ' + detalhes;
            }
            
            $('#modalOficioBanco').modal('hide');
            this._continuarImpressaoDocumentoInicio(dados, documentoSelecionado);
        });

        $('#modalOficioBanco').modal('show');
    },

    _abrirModalOficioCertidaoObito: function(dados, documentoSelecionado) {
        // Reset defaults
        $('#inputCartorioNome').val('CARTÓRIO DO REGISTRO CIVIL DAS PESSOAS NATURAIS');
        $('#inputVitimaManualObito').val('');
        
        const containerRadios = $('#containerRadiosVitimasObito');
        containerRadios.empty();

        if (dados.vitimas && dados.vitimas.length > 0) {
            dados.vitimas.forEach((vitima, index) => {
                const radio = `
                    <div class="col-md-6 mb-2">
                        <div class="form-check">
                            <input class="form-check-input vitima-obito-radio" type="radio" name="vitimaObito" value="${vitima.nome}" id="vitimaObitoRadio${index}">
                            <label class="form-check-label fs-6" for="vitimaObitoRadio${index}">
                                ${vitima.nome}
                            </label>
                        </div>
                    </div>
                `;
                containerRadios.append(radio);
            });
            // Marcar o primeiro por padrão
            containerRadios.find('input[type="radio"]').first().prop('checked', true);
        } else {
            containerRadios.html('<div class="col-12"><span class="text-muted small">Nenhuma vítima listada no BOE. Digite manualmente abaixo.</span></div>');
        }

        $('#btnConfirmarOficioCertidaoObito').off('click').on('click', () => {
            // Determinar vítima selecionada
            let vitimaNome = '';
            const vitimaManual = $('#inputVitimaManualObito').val().trim();
            if (vitimaManual) {
                vitimaNome = vitimaManual;
            } else {
                vitimaNome = $('input[name="vitimaObito"]:checked').val() || '';
            }

            const cartorioNome = $('#inputCartorioNome').val().trim();

            if (!vitimaNome) {
                this.mostrarErro('Por favor, informe ou selecione o nome da vítima falecida.');
                return;
            }

            if (!cartorioNome) {
                this.mostrarErro('Por favor, informe o nome do Cartório.');
                return;
            }

            dados.vitima_nome = vitimaNome;
            dados.cartorio_nome = cartorioNome;
            
            $('#modalOficioCertidaoObito').modal('hide');
            this._continuarImpressaoDocumentoInicio(dados, documentoSelecionado);
        });

        $('#modalOficioCertidaoObito').modal('show');
    },

    _abrirModalOficioIML: function(dados, documentoSelecionado) {
        // Reset defaults
        $('#selectCidadeIML').val('CARUARU-PE');
        $('#inputIMLCondutor').val('');
        $('#inputVitimaManualIML').val('');
        $('#checkIMLAutorizarFamiliar').prop('checked', false);
        $('#containerIMLAutorizacao').hide();
        $('#inputIMLFamiliarNome').val('');
        $('#inputIMLFamiliarParentesco').val('');
        $('#inputIMLFamiliarRG').val('');

        $('#checkIMLAutorizarFamiliar').off('change').on('change', function() {
            if ($(this).is(':checked')) {
                $('#containerIMLAutorizacao').slideDown();
            } else {
                $('#containerIMLAutorizacao').slideUp();
                $('#inputIMLFamiliarNome').val('');
                $('#inputIMLFamiliarParentesco').val('');
                $('#inputIMLFamiliarRG').val('');
            }
        });
        
        let localFato = '';
        if (dados.endereco_fato) localFato += dados.endereco_fato;
        if (dados.numero_fato) localFato += ', ' + dados.numero_fato;
        if (dados.bairro_fato) localFato += ', ' + dados.bairro_fato;
        if (dados.cidade_fato) localFato += ', ' + dados.cidade_fato + '/PE';
        $('#inputIMLLocalFato').val(localFato);
        
        const containerRadios = $('#containerRadiosVitimasIML');
        containerRadios.empty();

        if (dados.vitimas && dados.vitimas.length > 0) {
            dados.vitimas.forEach((vitima, index) => {
                const radio = `
                    <div class="col-md-6 mb-2">
                        <div class="form-check">
                            <input class="form-check-input vitima-iml-radio" type="radio" name="vitimaIML" value="${vitima.nome}" id="vitimaIMLRadio${index}">
                            <label class="form-check-label fs-6" for="vitimaIMLRadio${index}">
                                ${vitima.nome}
                            </label>
                        </div>
                    </div>
                `;
                containerRadios.append(radio);
            });
            // Marcar o primeiro por padrão
            containerRadios.find('input[type="radio"]').first().prop('checked', true);
        } else {
            containerRadios.html('<div class="col-12"><span class="text-muted small">Nenhum cadáver/vítima listado(a) no BOE. Digite manualmente abaixo.</span></div>');
        }

        $('#btnConfirmarOficioIML').off('click').on('click', () => {
            // Determinar vítima selecionada
            let vitimaNome = '';
            const vitimaManual = $('#inputVitimaManualIML').val().trim();
            if (vitimaManual) {
                vitimaNome = vitimaManual;
            } else {
                vitimaNome = $('input[name="vitimaIML"]:checked').val() || '';
            }

            const cidadeIML = $('#selectCidadeIML').val();
            const condutor = $('#inputIMLCondutor').val().trim();
            const localObito = $('#inputIMLLocalFato').val().trim();

            if (!vitimaNome) {
                this.mostrarErro('Por favor, informe ou selecione o nome do cadáver/vítima.');
                return;
            }

            dados.vitima_nome = vitimaNome;
            dados.iml_cidade = cidadeIML;
            dados.iml_condutor = condutor;
            dados.iml_local_fato = localObito;

            if ($('#checkIMLAutorizarFamiliar').is(':checked')) {
                const famNome = $('#inputIMLFamiliarNome').val().trim();
                const famParentesco = $('#inputIMLFamiliarParentesco').val().trim();
                const famRG = $('#inputIMLFamiliarRG').val().trim();
                
                if (!famNome) {
                    this.mostrarErro('Por favor, informe o nome do familiar autorizado.');
                    return;
                }

                dados.iml_familiar_nome = famNome;
                dados.iml_familiar_parentesco = famParentesco;
                dados.iml_familiar_rg = famRG;
            } else {
                dados.iml_familiar_nome = '';
            }
            
            $('#modalOficioIML').modal('hide');
            this._continuarImpressaoDocumentoInicio(dados, documentoSelecionado);
        });

        $('#modalOficioIML').modal('show');
    },

    _abrirModalOficioPM: function(dados, documentoSelecionado) {
        // Reset defaults
        $('#selectBatalhaoPM').val('23º BATALHÃO DE POLÍCIA MILITAR');
        $('#inputPMData').val('');
        $('#inputPMHora').val('');
        $('#inputPMManual').val('');
        
        const containerCheckboxes = $('#containerCheckboxesPM');
        containerCheckboxes.empty();

        // Reunir condutores e testemunhas (que geralmente são PMs no BOE)
        const possiveisPMs = [];
        if (dados.condutores && dados.condutores.length > 0) possiveisPMs.push(...dados.condutores);
        if (dados.testemunhas && dados.testemunhas.length > 0) possiveisPMs.push(...dados.testemunhas);

        // Remover duplicatas pelo nome
        const pmsUnicos = Array.from(new Map(possiveisPMs.map(pm => [pm.nome, pm])).values());

        if (pmsUnicos.length > 0) {
            pmsUnicos.forEach((pm, index) => {
                const checkbox = `
                    <div class="col-md-6 mb-2">
                        <div class="form-check">
                            <input class="form-check-input pm-checkbox" type="checkbox" value="${pm.nome}" id="pmCheck${index}" checked style="transform: scale(1.3); margin-right: 8px;">
                            <label class="form-check-label fs-6" for="pmCheck${index}">
                                ${pm.nome}
                            </label>
                        </div>
                    </div>
                `;
                containerCheckboxes.append(checkbox);
            });
        } else {
            containerCheckboxes.html('<div class="col-12"><span class="text-muted small">Nenhum condutor/testemunha listado no BOE. Digite manualmente abaixo.</span></div>');
        }

        $('#btnConfirmarOficioPM').off('click').on('click', () => {
            const pmsSelecionados = [];
            $('.pm-checkbox:checked').each(function() {
                pmsSelecionados.push("- " + $(this).val());
            });

            const pmManual = $('#inputPMManual').val().trim();
            if (pmManual) {
                const linhasManuais = pmManual.split('\n').filter(l => l.trim() !== '');
                linhasManuais.forEach(linha => {
                    pmsSelecionados.push("- " + linha.trim());
                });
            }

            if (pmsSelecionados.length === 0) {
                this.mostrarErro('Por favor, selecione ou digite pelo menos um Policial Militar.');
                return;
            }

            const batalhao = $('#selectBatalhaoPM').val();
            const data = $('#inputPMData').val().trim();
            const hora = $('#inputPMHora').val().trim();

            if (!data || !hora) {
                this.mostrarErro('Por favor, informe a data e hora da apresentação.');
                return;
            }

            dados.pm_lista = pmsSelecionados.join('\n');
            dados.pm_batalhao = batalhao;
            dados.pm_data = data;
            dados.pm_hora = hora;
            
            $('#modalOficioPM').modal('hide');
            this._continuarImpressaoDocumentoInicio(dados, documentoSelecionado);
        });

        $('#modalOficioPM').modal('show');
    },

    _abrirModalCertidaoComparecimento: function(dados, documentoSelecionado) {
        // Reset defaults
        $('#inputComparecimentoManual').val('');
        $('#inputComparecimentoDoc').val('');
        
        // Sugerir a data atual por padrão
        const hoje = new Date();
        const dataFormatada = hoje.toLocaleDateString('pt-BR');
        $('#inputComparecimentoData').val(dataFormatada);
        
        $('#inputComparecimentoHoraChegada').val('');
        $('#inputComparecimentoHoraSaida').val('');
        
        const containerRadios = $('#containerRadiosComparecimento');
        containerRadios.empty();

        // Reunir todas as pessoas possíveis do BOE (vitimas, conduzidos/autuados, testemunhas, condutores)
        const possiveisPessoas = [];
        if (dados.vitimas) possiveisPessoas.push(...dados.vitimas);
        if (dados.conduzidos) possiveisPessoas.push(...dados.conduzidos);
        if (dados.testemunhas) possiveisPessoas.push(...dados.testemunhas);
        if (dados.condutores) possiveisPessoas.push(...dados.condutores);

        // Remover duplicatas pelo nome
        const pessoasUnicas = Array.from(new Map(possiveisPessoas.map(p => [p.nome, p])).values());

        if (pessoasUnicas.length > 0) {
            pessoasUnicas.forEach((pessoa, index) => {
                const radio = `
                    <div class="col-md-6 mb-2">
                        <div class="form-check">
                            <input class="form-check-input pessoa-comparecimento-radio" type="radio" name="pessoaComparecimento" value="${pessoa.nome}" id="pessoaCompRadio${index}">
                            <label class="form-check-label fs-6" for="pessoaCompRadio${index}">
                                ${pessoa.nome}
                            </label>
                        </div>
                    </div>
                `;
                containerRadios.append(radio);
            });
            // Não marca nenhum por padrão para obrigar a escolha ou digitação manual
        } else {
            containerRadios.html('<div class="col-12"><span class="text-muted small">Nenhuma pessoa listada no BOE. Digite manualmente abaixo.</span></div>');
        }

        $('#btnConfirmarCertidaoComparecimento').off('click').on('click', () => {
            // Determinar pessoa selecionada
            let pessoaNome = '';
            const pessoaManual = $('#inputComparecimentoManual').val().trim();
            if (pessoaManual) {
                pessoaNome = pessoaManual;
            } else {
                pessoaNome = $('input[name="pessoaComparecimento"]:checked').val() || '';
            }

            const documentoID = $('#inputComparecimentoDoc').val().trim();
            const dataComp = $('#inputComparecimentoData').val().trim();
            const horaChegada = $('#inputComparecimentoHoraChegada').val().trim();
            const horaSaida = $('#inputComparecimentoHoraSaida').val().trim();

            if (!pessoaNome) {
                this.mostrarErro('Por favor, selecione ou digite o nome da pessoa.');
                return;
            }
            if (!dataComp || !horaChegada || !horaSaida) {
                this.mostrarErro('Por favor, informe a data e os horários de chegada e saída.');
                return;
            }

            dados.comparecimento_nome = pessoaNome;
            dados.comparecimento_doc = documentoID;
            dados.comparecimento_data = dataComp;
            dados.comparecimento_hora_chegada = horaChegada;
            dados.comparecimento_hora_saida = horaSaida;
            
            $('#modalCertidaoComparecimento').modal('hide');
            this._continuarImpressaoDocumentoInicio(dados, documentoSelecionado);
        });

        $('#modalCertidaoComparecimento').modal('show');
    },

    _abrirModalCertidaoComunicaFamilia: function(dados, documentoSelecionado) {
        // Reset defaults
        $('#inputComunicaAutuadoManual').val('');
        $('#inputComunicaFamiliarNome').val('');
        $('#inputComunicaParentesco').val('');
        $('#inputComunicaTelefone').val('');
        $('#radioComunicaTelefone').prop('checked', true);
        $('#containerComunicaTelefone').show();
        
        const containerRadios = $('#containerRadiosAutuadosComunica');
        containerRadios.empty();

        if (dados.autores && dados.autores.length > 0) {
            dados.autores.forEach((autuado, index) => {
                const radio = `
                    <div class="col-md-6 mb-2">
                        <div class="form-check">
                            <input class="form-check-input autuado-comunica-radio" type="radio" name="autuadoComunica" value="${autuado.nome}" id="autuadoComunicaRadio${index}">
                            <label class="form-check-label fs-6" for="autuadoComunicaRadio${index}">
                                ${autuado.nome}
                            </label>
                        </div>
                    </div>
                `;
                containerRadios.append(radio);
            });
            // Marcar o primeiro por padrão
            containerRadios.find('input[type="radio"]').first().prop('checked', true);
        } else {
            containerRadios.html('<div class="col-12"><span class="text-muted small">Nenhum autor/autuado listado no BOE. Digite manualmente abaixo.</span></div>');
        }

        $('input[name="radioComunicaMeio"]').off('change').on('change', function() {
            if ($('#radioComunicaTelefone').is(':checked')) {
                $('#containerComunicaTelefone').slideDown();
            } else {
                $('#containerComunicaTelefone').slideUp();
                $('#inputComunicaTelefone').val('');
            }
        });

        $('#btnConfirmarCertidaoComunicaFamilia').off('click').on('click', () => {
            // Determinar autuado selecionado
            let autuadoNome = '';
            const autuadoManual = $('#inputComunicaAutuadoManual').val().trim();
            if (autuadoManual) {
                autuadoNome = autuadoManual;
            } else {
                autuadoNome = $('input[name="autuadoComunica"]:checked').val() || '';
            }

            const familiarNome = $('#inputComunicaFamiliarNome').val().trim();
            const parentesco = $('#inputComunicaParentesco').val().trim();
            const isTelefone = $('#radioComunicaTelefone').is(':checked');
            const telefone = $('#inputComunicaTelefone').val().trim();

            if (!autuadoNome) {
                this.mostrarErro('Por favor, selecione ou digite o nome do autuado/preso.');
                return;
            }
            if (!familiarNome || !parentesco) {
                this.mostrarErro('Por favor, informe o nome e grau de parentesco do familiar.');
                return;
            }
            if (isTelefone && !telefone) {
                this.mostrarErro('Por favor, informe o número de telefone.');
                return;
            }

            dados.comunicacao_autuado = autuadoNome;
            dados.comunicacao_familiar = familiarNome;
            dados.comunicacao_parentesco = parentesco;
            dados.comunicacao_meio = isTelefone ? 'através do telefone ' + telefone : 'pessoalmente nesta Delegacia';
            
            $('#modalCertidaoComunicaFamilia').modal('hide');
            this._continuarImpressaoDocumentoInicio(dados, documentoSelecionado);
        });

        $('#modalCertidaoComunicaFamilia').modal('show');
    },

    _abrirModalReciboPreso: function(dados, documentoSelecionado) {
        // Reset defaults
        $('#inputReciboCondutorManual').val('');
        $('#inputReciboAutuadoManual').val('');
        
        const containerCondutores = $('#containerRadiosCondutoresRecibo');
        const containerAutuados = $('#containerRadiosAutuadosRecibo');
        
        containerCondutores.empty();
        containerAutuados.empty();

        // Radios Condutores
        if (dados.condutores && dados.condutores.length > 0) {
            dados.condutores.forEach((condutor, index) => {
                const radio = `
                    <div class="col-md-6 mb-2">
                        <div class="form-check">
                            <input class="form-check-input condutor-recibo-radio" type="radio" name="condutorRecibo" value="${condutor.nome}" id="condutorReciboRadio${index}">
                            <label class="form-check-label fs-6" for="condutorReciboRadio${index}">
                                ${condutor.nome}
                            </label>
                        </div>
                    </div>
                `;
                containerCondutores.append(radio);
            });
            containerCondutores.find('input[type="radio"]').first().prop('checked', true);
        } else {
            containerCondutores.html('<div class="col-12"><span class="text-muted small">Nenhum condutor listado no BOE. Digite manualmente abaixo.</span></div>');
        }

        // Checkboxes Autuados
        if (dados.autores && dados.autores.length > 0) {
            dados.autores.forEach((autuado, index) => {
                const checkbox = `
                    <div class="col-md-6 mb-2">
                        <div class="form-check">
                            <input class="form-check-input autuado-recibo-checkbox" type="checkbox" name="autuadoRecibo" value="${autuado.nome}" id="autuadoReciboCheckbox${index}">
                            <label class="form-check-label fs-6" for="autuadoReciboCheckbox${index}">
                                ${autuado.nome}
                            </label>
                        </div>
                    </div>
                `;
                containerAutuados.append(checkbox);
            });
            containerAutuados.find('input[type="checkbox"]').first().prop('checked', true);
        } else {
            containerAutuados.html('<div class="col-12"><span class="text-muted small">Nenhum autor/autuado listado no BOE. Digite manualmente abaixo.</span></div>');
        }

        $('#btnConfirmarReciboPreso').off('click').on('click', () => {
            let condutorNome = '';
            const condutorManual = $('#inputReciboCondutorManual').val().trim();
            if (condutorManual) {
                condutorNome = condutorManual;
            } else {
                condutorNome = $('input[name="condutorRecibo"]:checked').val() || '';
            }

            let autuadoNome = '';
            const autuadoManual = $('#inputReciboAutuadoManual').val().trim();
            if (autuadoManual) {
                autuadoNome = autuadoManual;
            } else {
                const selecionados = [];
                $('input[name="autuadoRecibo"]:checked').each(function() {
                    selecionados.push($(this).val());
                });
                
                if (selecionados.length === 1) {
                    autuadoNome = selecionados[0];
                } else if (selecionados.length > 1) {
                    const ult = selecionados.pop();
                    autuadoNome = selecionados.join(', ') + ' e ' + ult;
                }
            }

            if (!condutorNome) {
                this.mostrarErro('Por favor, selecione ou digite o nome do condutor.');
                return;
            }
            if (!autuadoNome) {
                this.mostrarErro('Por favor, selecione pelo menos um preso/autuado ou digite manualmente.');
                return;
            }

            dados.recibo_condutor = condutorNome;
            dados.recibo_autuado = autuadoNome;
            
            $('#modalReciboPreso').modal('hide');
            this._continuarImpressaoDocumentoInicio(dados, documentoSelecionado);
        });

        $('#modalReciboPreso').modal('show');
    },

    _abrirModalReciboProcedimento: function(dados, documentoSelecionado) {
        // Reset defaults
        $('#selectDestinoProcedimento').val('AUDIÊNCIA DE CUSTÓDIA');
        $('#inputObsProcedimento').val('');

        $('#btnConfirmarReciboProcedimento').off('click').on('click', () => {
            const destino = $('#selectDestinoProcedimento').val();
            const obs = $('#inputObsProcedimento').val().trim();

            dados.recibo_procedimento_destino = destino;
            dados.recibo_procedimento_obs = obs;
            
            $('#modalReciboProcedimento').modal('hide');
            this._continuarImpressaoDocumentoInicio(dados, documentoSelecionado);
        });

        $('#modalReciboProcedimento').modal('show');
    },

    _abrirModalAutoDepositoFiel: function(dados, documentoSelecionado) {
        // Reset defaults
        $('#inputDepositoNome').val('');
        $('#inputDepositoRG').val('');
        $('#inputDepositoCPF').val('');
        $('#inputDepositoEndereco').val('');
        $('#inputDepositoObjetos').val('');
        
        const selectPessoa = $('#selectPessoaDepositoFiel');
        selectPessoa.empty();
        selectPessoa.append('<option value="" selected disabled>Escolha uma pessoa envolvida...</option>');

        // Juntar todas as pessoas envolvidas para o dropdown
        const todasPessoas = [];
        ['vitimas', 'autores', 'testemunhas', 'condutores', 'outros'].forEach(tipo => {
            if (dados[tipo] && dados[tipo].length > 0) {
                dados[tipo].forEach(p => {
                    todasPessoas.push(p);
                });
            }
        });

        if (todasPessoas.length > 0) {
            todasPessoas.forEach((pessoa, index) => {
                selectPessoa.append(`<option value="${index}">${pessoa.nome} (${pessoa.tipo_envolvimento || 'Envolvido'})</option>`);
            });
        } else {
            selectPessoa.append('<option value="" disabled>Nenhuma pessoa cadastrada no BOE</option>');
        }

        // Ao selecionar uma pessoa, preencher os campos manuais automaticamente
        selectPessoa.off('change').on('change', function() {
            const index = $(this).val();
            if (index !== "" && todasPessoas[index]) {
                const p = todasPessoas[index];
                $('#inputDepositoNome').val(p.nome || '');
                $('#inputDepositoRG').val(p.rg || '');
                $('#inputDepositoCPF').val(p.cpf || '');
                
                let enderecoCompleto = '';
                if (p.logradouro) enderecoCompleto += p.logradouro;
                if (p.numero) enderecoCompleto += ', ' + p.numero;
                if (p.bairro) enderecoCompleto += ' - ' + p.bairro;
                if (p.cidade_nome) enderecoCompleto += ', ' + p.cidade_nome;
                
                $('#inputDepositoEndereco').val(enderecoCompleto);
            }
        });

        $('#btnConfirmarAutoDepositoFiel').off('click').on('click', () => {
            const nome = $('#inputDepositoNome').val().trim();
            const rg = $('#inputDepositoRG').val().trim();
            const cpf = $('#inputDepositoCPF').val().trim();
            const endereco = $('#inputDepositoEndereco').val().trim();
            const objetos = $('#inputDepositoObjetos').val().trim();

            if (!nome) {
                this.mostrarErro('Por favor, informe o nome do Fiel Depositário.');
                return;
            }

            dados.deposito_fiel_nome = nome;
            dados.deposito_fiel_rg = rg;
            dados.deposito_fiel_cpf = cpf;
            dados.deposito_fiel_endereco = endereco;
            dados.deposito_fiel_objetos = objetos;
            
            $('#modalAutoDepositoFiel').modal('hide');
            this._continuarImpressaoDocumentoInicio(dados, documentoSelecionado);
        });

        $('#modalAutoDepositoFiel').modal('show');
    },

    _abrirModalTermoGuardaVeiculo: function(dados, documentoSelecionado) {
        // Reset defaults
        $('#inputGuardaNome').val('');
        $('#inputGuardaRG').val('');
        $('#inputGuardaCPF').val('');
        $('#inputGuardaEndereco').val('');
        $('#inputGuardaVeiculoTipo').val('');
        $('#inputGuardaVeiculoMarca').val('');
        $('#inputGuardaVeiculoModelo').val('');
        $('#inputGuardaVeiculoCor').val('');
        $('#inputGuardaVeiculoPlaca').val('');
        
        const selectPessoa = $('#selectPessoaGuardaVeiculo');
        selectPessoa.empty();
        selectPessoa.append('<option value="" selected disabled>Escolha uma pessoa envolvida...</option>');

        // Juntar todas as pessoas envolvidas para o dropdown
        const todasPessoas = [];
        ['vitimas', 'autores', 'testemunhas', 'condutores', 'outros'].forEach(tipo => {
            if (dados[tipo] && dados[tipo].length > 0) {
                dados[tipo].forEach(p => {
                    todasPessoas.push(p);
                });
            }
        });

        if (todasPessoas.length > 0) {
            todasPessoas.forEach((pessoa, index) => {
                selectPessoa.append(`<option value="${index}">${pessoa.nome} (${pessoa.tipo_envolvimento || 'Envolvido'})</option>`);
            });
        } else {
            selectPessoa.append('<option value="" disabled>Nenhuma pessoa cadastrada no BOE</option>');
        }

        // Ao selecionar uma pessoa, preencher os campos manuais automaticamente
        selectPessoa.off('change').on('change', function() {
            const index = $(this).val();
            if (index !== "" && todasPessoas[index]) {
                const p = todasPessoas[index];
                $('#inputGuardaNome').val(p.nome || '');
                $('#inputGuardaRG').val(p.rg || '');
                $('#inputGuardaCPF').val(p.cpf || '');
                
                let enderecoCompleto = '';
                if (p.logradouro) enderecoCompleto += p.logradouro;
                if (p.numero) enderecoCompleto += ', ' + p.numero;
                if (p.bairro) enderecoCompleto += ' - ' + p.bairro;
                if (p.cidade_nome) enderecoCompleto += ', ' + p.cidade_nome;
                
                $('#inputGuardaEndereco').val(enderecoCompleto);
            }
        });

        $('#btnConfirmarTermoGuardaVeiculo').off('click').on('click', () => {
            const nome = $('#inputGuardaNome').val().trim();
            const rg = $('#inputGuardaRG').val().trim();
            const cpf = $('#inputGuardaCPF').val().trim();
            const endereco = $('#inputGuardaEndereco').val().trim();
            
            const tipo = $('#inputGuardaVeiculoTipo').val().trim();
            const marca = $('#inputGuardaVeiculoMarca').val().trim();
            const modelo = $('#inputGuardaVeiculoModelo').val().trim();
            const cor = $('#inputGuardaVeiculoCor').val().trim();
            const placa = $('#inputGuardaVeiculoPlaca').val().trim();

            if (!nome) {
                this.mostrarErro('Por favor, informe o nome do Recebedor.');
                return;
            }

            dados.veiculo_recebedor_nome = nome;
            dados.veiculo_recebedor_rg = rg;
            dados.veiculo_recebedor_cpf = cpf;
            dados.veiculo_recebedor_endereco = endereco;
            
            dados.veiculo_tipo = tipo;
            dados.veiculo_marca = marca;
            dados.veiculo_modelo = modelo;
            dados.veiculo_cor = cor;
            dados.veiculo_placa = placa;
            
            $('#modalTermoGuardaVeiculo').modal('hide');
            this._continuarImpressaoDocumentoInicio(dados, documentoSelecionado);
        });

        // Aplicar máscara de placa se não tiver sido inicializada globalmente
        if ($.fn.inputmask) {
            $('#inputGuardaVeiculoPlaca').inputmask({mask: ['AAA-9999', 'AAA9A99']});
        }

        $('#modalTermoGuardaVeiculo').modal('show');
    },

    _abrirModalTermoApreensao: function(dados, documentoSelecionado) {
        // Reset defaults
        $('#inputApreensaoApresentador').val('');
        $('#inputApreensaoLocal').val('');
        $('#inputApreensaoObjetos').val('');
        
        const selectPessoa = $('#selectPessoaApreensao');
        selectPessoa.empty();
        selectPessoa.append('<option value="" selected disabled>Escolha uma pessoa envolvida...</option>');

        // Juntar todas as pessoas envolvidas para o dropdown
        const todasPessoas = [];
        ['vitimas', 'autores', 'testemunhas', 'condutores', 'outros'].forEach(tipo => {
            if (dados[tipo] && dados[tipo].length > 0) {
                dados[tipo].forEach(p => {
                    todasPessoas.push(p);
                });
            }
        });

        if (todasPessoas.length > 0) {
            todasPessoas.forEach((pessoa, index) => {
                selectPessoa.append(`<option value="${index}">${pessoa.nome} (${pessoa.tipo_envolvimento || 'Envolvido'})</option>`);
            });
        } else {
            selectPessoa.append('<option value="" disabled>Nenhuma pessoa cadastrada no BOE</option>');
        }

        // Ao selecionar uma pessoa, preencher os campos manuais automaticamente
        selectPessoa.off('change').on('change', function() {
            const index = $(this).val();
            if (index !== "" && todasPessoas[index]) {
                const p = todasPessoas[index];
                $('#inputApreensaoApresentador').val(p.nome || '');
            }
        });

        $('#btnConfirmarTermoApreensao').off('click').on('click', () => {
            const nome = $('#inputApreensaoApresentador').val().trim();
            const local = $('#inputApreensaoLocal').val().trim();
            const objetos = $('#inputApreensaoObjetos').val().trim();

            if (!nome) {
                this.mostrarErro('Por favor, informe o nome de quem apresentou os objetos.');
                return;
            }

            dados.apreensao_apresentador = nome;
            dados.apreensao_local = local;
            dados.apreensao_objetos = objetos;
            
            $('#modalTermoApreensao').modal('hide');
            this._continuarImpressaoDocumentoInicio(dados, documentoSelecionado);
        });

        $('#modalTermoApreensao').modal('show');
    },

    _abrirModalCapaProcedimento: function(dados, documentoSelecionado) {
        $('#inputDocumentoBaseCapa').val(documentoSelecionado);
        
        let label = 'Capa de Procedimento';
        if (documentoSelecionado.includes('BOC')) label = 'Capa de BOC (Boletim de Ocorrência Circunstanciado)';
        if (documentoSelecionado.includes('TCO')) label = 'Capa de TCO (Termo Circunstanciado de Ocorrência)';
        
        $('#modalCapaProcedimentoLabel').html(`<i class="fas fa-file-alt me-2"></i> ${label}`);

        $('#btnConfirmarCapaProcedimento').off('click').on('click', () => {
            const tipo = $('#selectTipoProcedimentoCapa').val();
            dados.capa_tipo = tipo;
            
            $('#modalCapaProcedimento').modal('hide');
            this._continuarImpressaoDocumentoInicio(dados, documentoSelecionado);
        });

        $('#modalCapaProcedimento').modal('show');
    },

    _abrirModalOrdemServicoIntimacao: function(dados, documentoSelecionado) {
        // Reset defaults
        $('#inputIntimacaoPessoaManual').val('');
        const containerCheckboxes = $('#containerCheckboxesIntimacao');
        containerCheckboxes.empty();

        // Juntar todas as pessoas envolvidas para os checkboxes
        const todasPessoas = [];
        ['vitimas', 'autores', 'testemunhas', 'condutores', 'outros'].forEach(tipo => {
            if (dados[tipo] && dados[tipo].length > 0) {
                dados[tipo].forEach(p => {
                    todasPessoas.push(p);
                });
            }
        });

        if (todasPessoas.length > 0) {
            todasPessoas.forEach((pessoa, index) => {
                let detalhes = '';
                if (pessoa.rg) detalhes += `RG: ${pessoa.rg} | `;
                if (pessoa.cpf) detalhes += `CPF: ${pessoa.cpf} | `;
                if (pessoa.logradouro) detalhes += `${pessoa.logradouro}`;
                if (pessoa.numero) detalhes += `, ${pessoa.numero}`;
                
                const checkbox = `
                    <div class="col-md-6 mb-3">
                        <div class="form-check custom-checkbox-lg">
                            <input class="form-check-input checkbox-intimacao" type="checkbox" value="${index}" id="chkIntimacao_${index}">
                            <label class="form-check-label" for="chkIntimacao_${index}">
                                <strong>${pessoa.nome}</strong><br>
                                <small class="text-muted">${pessoa.tipo_envolvimento || 'Envolvido'}</small><br>
                                <small class="text-muted" style="font-size: 0.8em;">${detalhes}</small>
                            </label>
                        </div>
                    </div>
                `;
                containerCheckboxes.append(checkbox);
            });
        } else {
            containerCheckboxes.append('<div class="col-12"><p class="text-muted">Nenhuma pessoa cadastrada no BOE para selecionar.</p></div>');
        }

        $('#btnConfirmarOrdemServicoIntimacao').off('click').on('click', () => {
            const intimados = [];
            
            // Pega os checkboxes marcados
            $('.checkbox-intimacao:checked').each(function() {
                const index = $(this).val();
                if (todasPessoas[index]) {
                    const p = todasPessoas[index];
                    let info = p.nome;
                    if (p.rg) info += `, RG: ${p.rg}`;
                    if (p.cpf) info += `, CPF: ${p.cpf}`;
                    let end = '';
                    if (p.logradouro) end += p.logradouro;
                    if (p.numero) end += ', ' + p.numero;
                    if (p.bairro) end += ' - ' + p.bairro;
                    if (p.cidade_nome) end += ', ' + p.cidade_nome;
                    
                    if (end) info += `<br>Endereço: ${end}`;
                    if (p.telefone) info += `<br>Telefone: ${p.telefone}`;
                    
                    intimados.push(info);
                }
            });

            // Pega o input manual
            const manual = $('#inputIntimacaoPessoaManual').val().trim();
            if (manual) {
                intimados.push(manual);
            }

            if (intimados.length === 0) {
                this.mostrarErro('Por favor, selecione pelo menos uma pessoa ou adicione alguém manualmente para a intimação.');
                return;
            }

            // Formata como HTML em parágrafos ou lista
            let listaHtml = '';
            intimados.forEach((item, i) => {
                listaHtml += `<p style="margin-bottom: 15px; margin-left: 40px; text-align: justify; line-height: 1.5;"><strong>${i + 1}.</strong> ${item}</p>`;
            });

            dados.intimados_lista = listaHtml;
            
            $('#modalOrdemServicoIntimacao').modal('hide');
            this._continuarImpressaoDocumentoInicio(dados, documentoSelecionado);
        });

        $('#modalOrdemServicoIntimacao').modal('show');
    },

    _abrirModalOficioRemessa: function(dados, documentoSelecionado) {
        // Reset defaults
        $('#selectRemessaTratamento').val('Promotor(a)');
        $('#inputRemessaDestinatario').val('PROMOTOR(A) DE JUSTIÇA DO ESTADO DE PERNAMBUCO');
        $('#selectRemessaTipoProc').val('IP');
        
        // Auto-fill Tombo (IP number from the main form)
        const tomboSugerido = dados.ip || $('#inputIP').val() || '';
        $('#inputRemessaTombo').val(tomboSugerido);

        // Change destinatário based on tratamento
        $('#selectRemessaTratamento').off('change').on('change', function() {
            if ($(this).val() === 'Juiz(a)') {
                $('#inputRemessaDestinatario').val('JUIZ(A) DE DIREITO DA COMARCA');
            } else {
                $('#inputRemessaDestinatario').val('PROMOTOR(A) DE JUSTIÇA DO ESTADO DE PERNAMBUCO');
            }
        });

        $('#btnConfirmarOficioRemessa').off('click').on('click', () => {
            const tratamento = $('#selectRemessaTratamento').val();
            const destinatario = $('#inputRemessaDestinatario').val().trim();
            const tipoProc = $('#selectRemessaTipoProc').val();
            const tombo = $('#inputRemessaTombo').val().trim();

            if (!destinatario || !tombo) {
                this.mostrarErro('Por favor, preencha o Cargo Extenso do destinatário e o Nº do Tombo do procedimento.');
                return;
            }

            dados.remessa_tratamento = tratamento;
            dados.remessa_destinatario = destinatario;
            dados.remessa_tipo_proc = tipoProc;
            dados.remessa_tombo = tombo;
            
            $('#modalOficioRemessa').modal('hide');
            this._continuarImpressaoDocumentoInicio(dados, documentoSelecionado);
        });

        $('#modalOficioRemessa').modal('show');
    },

    // ✅ MODAL PARA REPRESENTAÇÃO PELA ALIENAÇÃO ANTECIPADA, AUTO DE CONSTATAÇÃO E PARTE DE SERVIÇO
    _abrirModalAlienacaoAntecipada: function(dados, documentoSelecionado) {
        const isAutoConstatacao = (documentoSelecionado === 'AUTO DE CONSTATACAO PRELIMINAR DE VEICULO');
        const isParteServico = (documentoSelecionado === 'PARTE DE SERVICO - ADULTERACAO VEICULAR');

        // Atualizar título do modal e visibilidade dos cards
        if (isAutoConstatacao) {
            $('#cardPeritosAdHoc').removeClass('d-none');
            $('#cardFotosAdHoc').removeClass('d-none');
            $('#cardQuesitosAdHoc').removeClass('d-none');
            $('#tituloModalAlienacaoAntecipada').html('<i class="fas fa-car-crash me-2"></i>Auto de Constatação Preliminar de Veículo');
        } else if (isParteServico) {
            $('#cardPeritosAdHoc').addClass('d-none'); // Na Parte de Serviço são os Policiais Civis da Equipe
            $('#cardFotosAdHoc').removeClass('d-none'); // Tem instrução fotográfica
            $('#cardQuesitosAdHoc').addClass('d-none'); // Não tem quesitos periciais formais
            $('#tituloModalAlienacaoAntecipada').html('<i class="fas fa-clipboard-list me-2"></i>Parte de Serviço - Adulteração Veicular');
        } else {
            $('#cardPeritosAdHoc').addClass('d-none');
            $('#cardFotosAdHoc').addClass('d-none');
            $('#cardQuesitosAdHoc').addClass('d-none');
            $('#tituloModalAlienacaoAntecipada').html('<i class="fas fa-car-crash me-2"></i>Dados para Representação de Alienação Antecipada');
        }

        // Botão para exibir/ocultar fotos extras (05 a 08)
        $('#btnToggleFotosExtras').off('click').on('click', function() {
            const $container = $('#containerFotosExtras');
            if ($container.hasClass('d-none')) {
                $container.removeClass('d-none');
                $(this).html('<i class="fas fa-minus-circle me-1"></i> Ocultar Fotos Extras');
            } else {
                $container.addClass('d-none');
                $(this).html('<i class="fas fa-plus-circle me-1"></i> Mais Fotos (05 a 08)');
            }
        });

        // Handler para carregar fotos via FileReader e converter em Base64 (01 a 08)
        const fotosBase64 = { 
            foto1: '', foto2: '', foto3: '', foto4: '',
            foto5: '', foto6: '', foto7: '', foto8: '',
            legenda5: '', legenda6: '', legenda7: '', legenda8: ''
        };

        for (let i = 1; i <= 8; i++) {
            $(`#inputFoto${i}`).val('');
            $(`#previewFoto${i}`).addClass('d-none').find('img').attr('src', '');

            $(`#inputFoto${i}`).off('change').on('change', function(e) {
                const file = e.target.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(evt) {
                        // Comprimir/redimensionar imagem via Canvas para envio leve
                        const img = new Image();
                        img.onload = function() {
                            const canvas = document.createElement('canvas');
                            const MAX_WIDTH = 800;
                            const MAX_HEIGHT = 600;
                            let width = img.width;
                            let height = img.height;

                            if (width > height) {
                                if (width > MAX_WIDTH) {
                                    height *= MAX_WIDTH / width;
                                    width = MAX_WIDTH;
                                }
                            } else {
                                if (height > MAX_HEIGHT) {
                                    width *= MAX_HEIGHT / height;
                                    height = MAX_HEIGHT;
                                }
                            }
                            canvas.width = width;
                            canvas.height = height;
                            const ctx = canvas.getContext('2d');
                            ctx.drawImage(img, 0, 0, width, height);
                            const compressedData = canvas.toDataURL('image/jpeg', 0.8);
                            fotosBase64[`foto${i}`] = compressedData;
                            $(`#previewFoto${i}`).removeClass('d-none').find('img').attr('src', compressedData);
                        };
                        img.src = evt.target.result;
                    };
                    reader.readAsDataURL(file);
                } else {
                    fotosBase64[`foto${i}`] = '';
                    $(`#previewFoto${i}`).addClass('d-none').find('img').attr('src', '');
                }
            });
        }

        // Sugestão e extração de Peritos Ad Hoc baseada no Policial 1 e Policial 2 da tela
        const extrairNomeMatricula = (textoPolicial) => {
            if (!textoPolicial) return { nome: '', mat: '' };
            let nome = textoPolicial.trim();
            let mat = '';

            // Tenta achar matrícula entre parênteses, após hífen, "Mat." ou "Matrícula"
            const matchMat = nome.match(/(?:Mat\.?|Matr[íi]cula:?|Nº|\bmat\b|\b)\s*([0-9]{5,7}(?:-[0-9Xx])?)/i) ||
                             nome.match(/\(([0-9]{5,7}(?:-[0-9Xx])?)\)/);
            if (matchMat) {
                mat = matchMat[1];
                // Remove a matrícula do nome para não duplicar
                nome = nome.replace(matchMat[0], '').replace(/[\(\)\-\,\;]+$/, '').trim();
            }

            return { nome: nome, mat: mat };
        };

        const p1Raw = ($('#inputPolicial1').val() || '').trim();
        const p2Raw = ($('#inputPolicial2').val() || '').trim();

        const p1Data = extrairNomeMatricula(p1Raw);
        const p2Data = extrairNomeMatricula(p2Raw);

        $('#inputAlienacaoPerito1Nome').val(p1Data.nome || p1Raw);
        if (p1Data.mat) $('#inputAlienacaoPerito1Mat').val(p1Data.mat);

        $('#inputAlienacaoPerito2Nome').val(p2Data.nome || p2Raw);
        if (p2Data.mat) $('#inputAlienacaoPerito2Mat').val(p2Data.mat);
        // Obter delegacia e cidade atuais da tela
        const delegaciaAtual = ($('#inputDelegacia').val() || '').trim();
        const cidadeAtual = ($('#inputCidade').val() || '').trim();

        // Extrair número da circunscrição se houver (ex: 167)
        let numCirc = '167';
        const matchCirc = delegaciaAtual.match(/(\d+)/);
        if (matchCirc) {
            numCirc = matchCirc[1];
        }

        const emailSugerido = `dp${numCirc}circ.${cidadeAtual.toLowerCase().replace(/\s+/g, '')}@policiacivil.pe.gov.br`;

        $('#inputAlienacaoComarca').val(cidadeAtual ? `AFOGADOS DA INGAZEIRA` : 'AFOGADOS DA INGAZEIRA');
        $('#inputAlienacaoDelegacia').val(delegaciaAtual || `${numCirc}ª Circunscrição`);
        $('#inputAlienacaoEmail').val(emailSugerido || 'dp167circ.afogados@policiacivil.pe.gov.br');

        // Pré-preenchimento do veículo:
        // 1. Tentar ler do campo Apreensão (#inputApreensao) extraído do BOE
        const textoApreensao = ($('#inputApreensao').val() || '').trim();
        let veiculoExtraido = '';
        let placaExtraida = '';
        let chassiExtraido = '';

        if (textoApreensao) {
            const linhas = textoApreensao.split('\n');
            for (let l of linhas) {
                const linhaTrim = l.trim();
                if (/VE[ÍI]CULO|MOTO|CARRO|HONDA|YAMAHA|FIAT|VW|VOLKSWAGEN|CHEVROLET|FORD|SUZUKI|RENAULT|TOYOTA|HYUNDAI/i.test(linhaTrim)) {
                    // Extrair placa se houver
                    const matchPlaca = linhaTrim.match(/([A-Z]{3}[0-9][0-9A-Z][0-9]{2}|[A-Z]{3}[-\s]?[0-9]{4})/i);
                    if (matchPlaca && !placaExtraida) {
                        placaExtraida = matchPlaca[1].toUpperCase().replace(/\s+/, '-');
                    }

                    // Extrair chassi se houver (sequência de 17 alfanuméricos válidos)
                    const matchChassi = linhaTrim.match(/\b([A-HJ-NPR-Z0-9]{17})\b/i) || linhaTrim.match(/Chassi:?\s*([A-Z0-9]+)/i);
                    if (matchChassi && !chassiExtraido) {
                        const candChassi = matchChassi[1].toUpperCase();
                        const ehFicticio = /^0+$/.test(candChassi) || 
                                           /^1+$/.test(candChassi) || 
                                           /^9+$/.test(candChassi) || 
                                           /^X+$/i.test(candChassi) ||
                                           /^(NAO|NÃO|SEM|INEXISTENTE|IGNORADO)/i.test(candChassi) ||
                                           candChassi.length < 5;
                        if (!ehFicticio) {
                            chassiExtraido = candChassi;
                        }
                    }

                    // 🧠 INTERPRETAÇÃO INTELIGENTE DO VEÍCULO (Transforma a bagunça do BOE em texto natural)
                    // Extrai ano se houver (ex: 2008/2009, 2015)
                    let anoDetectado = '';
                    const matchAno = linhaTrim.match(/\b(19\d{2}|20\d{2})(\/(19\d{2}|20\d{2}))?\b/);
                    if (matchAno) {
                        anoDetectado = matchAno[0];
                    }

                    // Extrai cor
                    let corDetectada = '';
                    const matchCor = linhaTrim.match(/(?:Cor|COR):\s*([A-ZÀ-Úa-zà-ú]+)/i) || 
                                     linhaTrim.match(/\b(preta|preto|vermelha|vermelho|branca|branco|prata|cinza|azul|amarela|amarelo|verde)\b/i);
                    if (matchCor) {
                        corDetectada = matchCor[1].toLowerCase();
                    }

                    // Extrai tipo/categoria
                    let tipoVeiculo = 'Veículo';
                    if (/MOTO|MOTOCICLETA|HONDA|YAMAHA|SUZUKI/i.test(linhaTrim)) {
                        tipoVeiculo = 'Motocicleta';
                    } else if (/CAMINHONETE|CAMIONETE|HILUX|S10|RANGER/i.test(linhaTrim)) {
                        tipoVeiculo = 'Caminhonete';
                    } else if (/CAMINH[ÃA]O/i.test(linhaTrim)) {
                        tipoVeiculo = 'Caminhão';
                    } else if (/AUTOM[ÓO]VEL|CARRO|GOL|COROLLA|CIVIC|ONIX|PALIO|UNO/i.test(linhaTrim)) {
                        tipoVeiculo = 'Automóvel';
                    }

                    // Extrai modelo/marca específicos (ex: Honda CG 150 Fan, Fiat Palio)
                    let marcaModelo = '';
                    const matchMarca = linhaTrim.match(/(?:Marca\/Modelo|Mod|Modelo):\s*([^,;\/\n]+)/i);
                    if (matchMarca) {
                        marcaModelo = matchMarca[1].trim();
                        // Se o modelo for apenas genérico como "MOTOCICLETA", limpa
                        if (/^(MOTOCICLETA|MOTO|VEICULO|AUTOMOVEL)$/i.test(marcaModelo)) {
                            marcaModelo = '';
                        }
                    }

                    // Se não achou na tag Marca/Modelo, busca marcas famosas no texto bruto
                    if (!marcaModelo) {
                        const matchMarcaFamosa = linhaTrim.match(/\b(HONDA\s+[A-Z0-9\s]+|YAMAHA\s+[A-Z0-9\s]+|FIAT\s+[A-Z0-9\s]+|VW\s+[A-Z0-9\s]+|VOLKSWAGEN\s+[A-Z0-9\s]+|CHEVROLET\s+[A-Z0-9\s]+)\b/i);
                        if (matchMarcaFamosa) {
                            marcaModelo = matchMarcaFamosa[1].trim();
                        }
                    }

                    // Montagem harmoniosa: "Motocicleta Honda CG 160, cor preta, ano 2020"
                    let fraseMontada = tipoVeiculo;
                    if (marcaModelo) {
                        // Evita duplicar "Motocicleta Motocicleta"
                        const mmLimpo = marcaModelo.replace(new RegExp('^' + tipoVeiculo + '\\s*', 'i'), '').trim();
                        if (mmLimpo) fraseMontada += ` ${mmLimpo}`;
                    }
                    if (corDetectada) {
                        fraseMontada += `, cor ${corDetectada}`;
                    }
                    if (anoDetectado) {
                        fraseMontada += `, ano ${anoDetectado}`;
                    }

                    if (!veiculoExtraido) {
                        veiculoExtraido = fraseMontada;
                    }
                }
            }
        }

        // 2. Fallbacks de inputs específicos se houver
        const veiculoDesc = veiculoExtraido || $('#inputVeiculoVeiculo').val() || $('#inputVeiculo').val() || '';
        const placaDesc = placaExtraida || $('#inputPlacaVeiculo').val() || $('#inputPlaca').val() || '';
        const chassiDesc = chassiExtraido || $('#inputChassiVeiculo').val() || $('#inputChassi').val() || '';

        // 🧠 DETECÇÃO INTELIGENTE MULTI-FATOR DO TIPO DE ADULTERAÇÃO
        const textoCompletoParaAnalise = (
            textoApreensao + ' ' + 
            (window.OcorrenciasApp && window.OcorrenciasApp.textoBoeImportado ? window.OcorrenciasApp.textoBoeImportado : '') + ' ' +
            ($('#inputIncidenciaPenal').val() || '')
        ).toLowerCase();

        // Reseta todos os checkboxes
        $('.check-adulteracao, #checkSemAdulteracao').prop('checked', false);
        $('#divAlienacaoAdulteracaoOutro').addClass('d-none');

        let detectouAlguma = false;

        // Fator 1: Chassi raspado / motor suprimido
        if (/raspado|lixado|suprimi|desgastad|lixamento|esmeril/i.test(textoCompletoParaAnalise) && /chassi|motor/i.test(textoCompletoParaAnalise)) {
            $('#checkAdulChassi').prop('checked', true);
            detectouAlguma = true;
        }

        // Fator 2: Placa artesanal / clonada / dublê
        if (/placa\s*(artesanal|falsa|clonad|adulterad|dubl[eê]|trocad)/i.test(textoCompletoParaAnalise)) {
            $('#checkAdulPlaca').prop('checked', true);
            detectouAlguma = true;
        }

        // Fator 3: Adulteração mecânica / remarcação / solda / pinado
        if (/pinado|solda|remarca|adulter/i.test(textoCompletoParaAnalise)) {
            $('#checkAdulMecanica').prop('checked', true);
            detectouAlguma = true;
        }

        // Fator 4: Motor de outro veículo com queixa de roubo/furto
        if (/motor\s*(pertencente|produto|roubo|furto|queixa)/i.test(textoCompletoParaAnalise) || /queixa\s*de\s*roubo.*motor/i.test(textoCompletoParaAnalise)) {
            $('#checkAdulMotorRoubo').prop('checked', true);
            detectouAlguma = true;
        }

        // Se não detectou nada e não for Art. 311
        if (!detectouAlguma) {
            if (!/311/i.test($('#inputIncidenciaPenal').val() || '')) {
                $('#checkSemAdulteracao').prop('checked', true);
            } else {
                $('#checkAdulMecanica').prop('checked', true);
            }
        }

        $('#inputAlienacaoVeiculo').val(veiculoDesc);
        $('#inputAlienacaoPlaca').val(placaDesc);
        $('#inputAlienacaoChassi').val(chassiDesc);

        // Atualizar preview da descrição do bem quando mudar os campos
        const atualizarDescricaoBem = () => {
            let veiculo = ($('#inputAlienacaoVeiculo').val() || '').trim();
            const placa = $('#inputAlienacaoPlaca').val().trim();
            const chassiRaw = $('#inputAlienacaoChassi').val().trim();

            // Limpeza gramatical e remoção de resquícios de indexação ("0 (VEICULO)", "1.", "Marca/Modelo:", etc.)
            veiculo = veiculo.replace(/^[0-9oO]\s*\([^\)]*\)\s*[-:]?\s*/i, '')
                             .replace(/^[-*•\d\.\s]+/, '')
                             .replace(/Marca\/Modelo:\s*/gi, '')
                             .replace(/Cor:\s*/gi, 'cor ')
                             .replace(/\s+/g, ' ')
                             .trim();

            // Formatação gramatical elegante
            let textoVeiculo = veiculo;
            if (!textoVeiculo) {
                textoVeiculo = 'Veículo automotor';
            } else if (!/^(O\s+|A\s+|Um\s+|Uma\s+|Ve[íi]culo|Motocicleta|Autom[óo]vel|Caminh[ãa]o)/i.test(textoVeiculo)) {
                if (/^Moto/i.test(textoVeiculo)) {
                    textoVeiculo = 'Motocicleta ' + textoVeiculo.replace(/^Moto(cicleta)?\s*/i, '');
                } else {
                    textoVeiculo = 'Veículo ' + textoVeiculo;
                }
            }

            // Validação de chassi inválido / repetitivo / não identificado
            const chassiEhInvalido = !chassiRaw || 
                                     /^0+$/.test(chassiRaw) || 
                                     /^1+$/.test(chassiRaw) || 
                                     /^9+$/.test(chassiRaw) || 
                                     /^X+$/i.test(chassiRaw) ||
                                     /^(NAO|NÃO|SEM|INEXISTENTE|IGNORADO)/i.test(chassiRaw);

            // Coleta e harmonização das adulterações selecionadas (sem redundâncias)
            const temPlacaArtesanal = $('#checkAdulPlaca').is(':checked');
            const temChassiRaspado = $('#checkAdulChassi').is(':checked');
            const temMecanica = $('#checkAdulMecanica').is(':checked');
            const temMotorRoubo = $('#checkAdulMotorRoubo').is(':checked');
            const temOutro = $('#checkAdulOutro').is(':checked');
            const outroTexto = $('#inputAlienacaoAdulteracaoOutro').val().trim();
            const semAdul = $('#checkSemAdulteracao').is(':checked');

            let textoFinal = textoVeiculo;
            if (placa && !/^(SEM|NAO|NÃO)/i.test(placa)) {
                if (temPlacaArtesanal) {
                    textoFinal += `, ostentando placa artesanal/irregular ${placa}`;
                } else {
                    textoFinal += `, ostentando placa oficial ${placa}`;
                }
            } else {
                textoFinal += `, sem placa de identificação aparente`;
            }

            // Descrição do Chassi
            if (temChassiRaspado) {
                textoFinal += `, com numeração de chassi suprimida por desbaste/raspagem mecânica`;
            } else if (temMecanica) {
                textoFinal += `, chassi aparente ${chassiRaw || 'não identificado'} apresentando sinais de remarcação clandestina`;
            } else if (chassiEhInvalido) {
                textoFinal += `, com numeração de chassi não identificada`;
            } else {
                textoFinal += `, com numeração de chassi original e íntegra ${chassiRaw}`;
            }

            // Anomalias adicionais (sem repetir chassi e sem repetir placa)
            const anomaliasExtras = [];
            if (temMotorRoubo) {
                anomaliasExtras.push('bloco do motor com numeração vinculada a queixa de roubo/furto ou divergente');
            }
            if (temOutro && outroTexto) {
                anomaliasExtras.push(outroTexto);
            }

            if (anomaliasExtras.length > 0) {
                textoFinal += `, e ${anomaliasExtras.join(' e ')}`;
            }

            if (!textoFinal.endsWith('.')) {
                textoFinal += '.';
            }

            $('#textareaAlienacaoBemCompleto').val(textoFinal);

            // 🧠 CÁLCULO PREDITIVO DAS RESPOSTAS AOS QUESITOS
            if (isAutoConstatacao) {
                const temPlacaArtesanal = $('#checkAdulPlaca').is(':checked');
                const temChassiRaspado = $('#checkAdulChassi').is(':checked');
                const temMecanica = $('#checkAdulMecanica').is(':checked');
                const temMotorRoubo = $('#checkAdulMotorRoubo').is(':checked');

                let r1 = '';
                let r2 = '';
                let r3 = '';

                if (semAdul) {
                    r1 = 'NÃO. Não foram constatados sinais aparentes de adulteração nos elementos identificadores analisados.';
                    r2 = 'SIM. A placa ostentada confere com os padrões oficiais e com o chassi cadastrado no sistema.';
                    r3 = 'NÃO. Prejudicado em face da integridade e legitimidade dos caracteres identificadores de fábrica.';
                } else {
                    // 1º Quesito (Adulteração)
                    if (temChassiRaspado && temPlacaArtesanal) {
                        r1 = 'SIM. Foram constatados sinais de adulteração na placa (artesanal) e supressão mecânica violenta por lixamento/desbaste no chassi.';
                    } else if (temChassiRaspado) {
                        r1 = 'SIM. Constatou-se supressão por desbaste/raspagem no tubo da coluna de direção (chassi).';
                    } else if (temPlacaArtesanal) {
                        r1 = 'SIM. Constatou-se confecção irregular e artesanal na placa de identificação veicular ostentada.';
                    } else if (temMecanica) {
                        r1 = 'SIM. Constataram-se sinais de remarcação e intervenção mecânica nos caracteres originais.';
                    } else if (temMotorRoubo) {
                        r1 = 'SIM. Constatou-se irregularidade e/ou queixa incidente sobre a numeração do bloco do motor.';
                    } else {
                        r1 = 'SIM. Foram constatados indícios materiais de intervenção sobre os sinais identificadores do veículo.';
                    }

                    // 2º Quesito (Correspondência Placa/Chassi)
                    if (temPlacaArtesanal) {
                        r2 = 'NÃO. A placa ostentada não atende aos padrões do CONTRAN/SENATRAN e diverge dos dados originais de fábrica.';
                    } else if (temChassiRaspado) {
                        r2 = 'PREJUDICADO / NÃO. Impossível estabelecer correspondência técnica em razão da supressão integral do chassi de fábrica.';
                    } else if (temMecanica || temMotorRoubo) {
                        r2 = 'NÃO. Há divergências manifestas entre a numeração ostentada e os dados cadastrais da montadora.';
                    } else {
                        r2 = 'NÃO. Constatam-se desconformidades entre a placa ostentada e os elementos identificadores do bem.';
                    }

                    // 3º Quesito (Perícia Metalográfica IC/SDS)
                    if (temChassiRaspado || temMecanica) {
                        r3 = 'SIM. Indispensável a realização de perícia técnica definitiva metalográfica pelo Instituto de Criminalística (IC/SDS-PE), com aplicação de reagentes químicos, para revelação dos caracteres originais de fábrica.';
                    } else if (temPlacaArtesanal && !temChassiRaspado) {
                        r3 = 'NÃO QUANTO AO CHASSI. A numeração de fábrica do chassi encontra-se íntegra e legível, sendo necessária perícia oficial documentoscópica/veicular quanto à placa e aos demais agregados.';
                    } else {
                        r3 = 'SIM. Faz-se necessária a realização de perícia oficial definitiva junto ao Instituto de Criminalística (IC/SDS-PE) para confronto e confirmação dos elementos identificadores.';
                    }
                }

                $('#inputQuesito1').val(r1);
                $('#inputQuesito2').val(r2);
                $('#inputQuesito3').val(r3);
            }
        };

        // Eventos dos checkboxes
        $('.check-adulteracao').off('change').on('change', function() {
            if ($(this).is(':checked')) {
                $('#checkSemAdulteracao').prop('checked', false);
            }
            if ($('#checkAdulOutro').is(':checked')) {
                $('#divAlienacaoAdulteracaoOutro').removeClass('d-none');
            } else {
                $('#divAlienacaoAdulteracaoOutro').addClass('d-none');
            }
            atualizarDescricaoBem();
        });

        $('#checkSemAdulteracao').off('change').on('change', function() {
            if ($(this).is(':checked')) {
                $('.check-adulteracao').prop('checked', false);
                $('#divAlienacaoAdulteracaoOutro').addClass('d-none');
            }
            atualizarDescricaoBem();
        });

        $('#inputAlienacaoVeiculo, #inputAlienacaoPlaca, #inputAlienacaoChassi, #inputAlienacaoAdulteracaoOutro').off('input').on('input', atualizarDescricaoBem);

        // Dispara uma vez para montar o texto
        atualizarDescricaoBem();

        $('#btnConfirmarAlienacaoAntecipada').off('click').on('click', () => {
            const bemCompleto = $('#textareaAlienacaoBemCompleto').val().trim();
            const comarca = $('#inputAlienacaoComarca').val().trim();
            const delegacia = $('#inputAlienacaoDelegacia').val().trim();
            const email = $('#inputAlienacaoEmail').val().trim();

            if (!bemCompleto) {
                this.mostrarErro('Por favor, descreva as especificações do bem/veículo apreendido.');
                return;
            }

            dados.alienacao_bem = bemCompleto;
            dados.alienacao_comarca = comarca;
            dados.alienacao_delegacia = delegacia;
            dados.alienacao_email = email;

            // Dados específicos para o Auto de Constatação Veicular e Parte de Serviço
            if (isAutoConstatacao || isParteServico) {
                dados.perito1_nome = ($('#inputAlienacaoPerito1Nome').val() || '').trim() || dados.policial_1 || 'NÃO INFORMADO';
                dados.perito2_nome = ($('#inputAlienacaoPerito2Nome').val() || '').trim() || dados.policial_2 || 'NÃO INFORMADO';
                dados.veiculo_descricao = bemCompleto;

                // 🧠 GERAR TEXTO ESPECÍFICO E ADEQUADO PARA AS CONSTATAÇÕES TÉCNICAS
                const temPlacaArtesanal = $('#checkAdulPlaca').is(':checked');
                const temChassiRaspado = $('#checkAdulChassi').is(':checked');
                const temMecanica = $('#checkAdulMecanica').is(':checked');
                const temMotorRoubo = $('#checkAdulMotorRoubo').is(':checked');
                const temOutro = $('#checkAdulOutro').is(':checked');
                const outroTexto = $('#inputAlienacaoAdulteracaoOutro').val().trim();
                const semAdul = $('#checkSemAdulteracao').is(':checked');

                const placaVal = ($('#inputAlienacaoPlaca').val() || '').trim();
                const chassiVal = ($('#inputAlienacaoChassi').val() || '').trim();

                // 1. Constatação da Placa:
                let textoConstatacaoPlaca = '';
                if (temPlacaArtesanal) {
                    textoConstatacaoPlaca = `O veículo ostentava placa ${placaVal || 'irregular'} confeccionada de forma totalmente artesanal e rudimentar, sem película retrorrefletiva, selo ou padrão regulamentar exigido pelos órgãos de trânsito (CONTRAN/SENATRAN), configurando falsificação material aparente.`;
                } else if (placaVal && !/^(SEM|NAO|NÃO)/i.test(placaVal)) {
                    textoConstatacaoPlaca = `O veículo ostentava a placa ${placaVal}. Em consulta aos sistemas policiais, verificou-se necessidade de confronto com os demais elementos identificadores.`;
                } else {
                    textoConstatacaoPlaca = `O veículo encontrava-se desprovido de placa de identificação veicular no momento da apreensão.`;
                }

                // 2. Constatação do Chassi / Motor:
                let textoConstatacaoChassi = '';
                if (temChassiRaspado) {
                    textoConstatacaoChassi = `No tubo da coluna de direção / quadro do veículo, constatou-se intervenção mecânica violenta consistente em desbaste, lixamento e raspagem da superfície metálica original, com supressão total da numeração de chassi original.`;
                } else if (temMecanica) {
                    textoConstatacaoChassi = `Constataram-se sinais de intervenção mecânica e regravação com caracteres desalinhados e profundidade incompatível com o padrão original da montadora, indicando remarcação clandestina.`;
                } else if (temMotorRoubo) {
                    textoConstatacaoChassi = `A numeração do motor instalado no veículo aponta produto de crime ou divergência de registro em relação ao cadastro originário da montadora.`;
                } else if (temOutro && outroTexto) {
                    textoConstatacaoChassi = `Constatou-se a seguinte situação específica no veículo examinado: ${outroTexto}.`;
                } else if (semAdul) {
                    textoConstatacaoChassi = `Não foram detectados sinais evidentes de adulteração mecânica visíveis a olho nu, encontrando-se o bem preservado em seus sinais aparentes.`;
                } else {
                    textoConstatacaoChassi = `Foram observados indícios materiais de intervenção sobre os sinais identificadores originais do veículo.`;
                }

                if (temMotorRoubo && !temChassiRaspado) {
                    textoConstatacaoChassi += ` Ademais, restou identificada irregularidade vinculada à numeração do bloco do motor.`;
                } else if (temMotorRoubo && temChassiRaspado) {
                    textoConstatacaoChassi += ` Além disso, restou identificada irregularidade/queixa incidente sobre a numeração do motor.`;
                }

                dados.constatacao_placa = textoConstatacaoPlaca;
                dados.constatacao_chassi = textoConstatacaoChassi;

                // Anexar fotos periciais base64 (01 a 08)
                dados.foto1 = fotosBase64.foto1 || '';
                dados.foto2 = fotosBase64.foto2 || '';
                dados.foto3 = fotosBase64.foto3 || '';
                dados.foto4 = fotosBase64.foto4 || '';
                dados.foto5 = fotosBase64.foto5 || '';
                dados.foto6 = fotosBase64.foto6 || '';
                dados.foto7 = fotosBase64.foto7 || '';
                dados.foto8 = fotosBase64.foto8 || '';
                dados.legenda5 = ($('#legendaFoto5').val() || '').trim() || 'DETALHE ESPECÍFICO';
                dados.legenda6 = ($('#legendaFoto6').val() || '').trim() || 'DETALHE ESPECÍFICO';
                dados.legenda7 = ($('#legendaFoto7').val() || '').trim() || 'DETALHE ESPECÍFICO';
                dados.legenda8 = ($('#legendaFoto8').val() || '').trim() || 'DETALHE ESPECÍFICO';

                // Respostas aos Quesitos Periciais (podem ter sido personalizadas ou calculadas)
                dados.resposta_quesito1 = ($('#inputQuesito1').val() || '').trim();
                dados.resposta_quesito2 = ($('#inputQuesito2').val() || '').trim();
                dados.resposta_quesito3 = ($('#inputQuesito3').val() || '').trim();
            }

            $('#modalAlienacaoAntecipada').modal('hide');
            this._continuarImpressaoDocumentoInicio(dados, documentoSelecionado);
        });

        $('#modalAlienacaoAntecipada').modal('show');
    },

    _continuarImpressaoDocumentoInicio: function(dados, documentoSelecionado) {
        const rota = rotasImpressaoInicio[documentoSelecionado];
        console.log('🚀 [_continuarImpressaoDocumentoInicio]', documentoSelecionado, '=>', rota);

        if (!rota) {
            this.mostrarErro('Rota não encontrada para o documento: ' + documentoSelecionado);
            return;
        }

        // ✅ LÓGICA HÍBRIDA: SE NÃO TIVER '--DADOS--', USA POST (EVITA ERRO 403 URI TOO LONG)
        if (!rota.includes('--DADOS--')) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = rota;
            form.target = '_blank';

            const csrf = document.createElement('input');
            csrf.type = 'hidden';
            csrf.name = '_token';
            csrf.value = $('meta[name="csrf-token"]').attr('content');
            form.appendChild(csrf);

            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'dados';
            input.value = JSON.stringify(dados);
            form.appendChild(input);

            document.body.appendChild(form);
            form.submit();
            setTimeout(() => {
                try { document.body.removeChild(form); } catch(e){}
            }, 500);
            return;
        }

        const dadosCodificados = btoa(unescape(encodeURIComponent(JSON.stringify(dados))));
        const url = rota.replace('--DADOS--', dadosCodificados);
        window.open(url, "_blank");
    },

    // ✅ NOVO: Função auxiliar para gerar documentos individuais (usada pelo COMPLETO)
    gerarDocumentoIndividual: function (nomeDocumento, dados) {
        console.log(`📄 Gerando documento: ${nomeDocumento}`);

        if (!rotasImpressaoInicio[nomeDocumento]) {
            console.error(`❌ Rota não encontrada para: ${nomeDocumento}`);
            return;
        }

        const rota = rotasImpressaoInicio[nomeDocumento];

        // Se não tiver '--DADOS--', usa POST
        if (!rota.includes('--DADOS--')) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = rota;
            form.target = '_blank';

            const csrf = document.createElement('input');
            csrf.type = 'hidden';
            csrf.name = '_token';
            csrf.value = $('meta[name="csrf-token"]').attr('content');
            form.appendChild(csrf);

            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'dados';
            input.value = JSON.stringify(dados);
            form.appendChild(input);

            document.body.appendChild(form);
            form.submit();
            document.body.removeChild(form);
            return;
        }

        // Se tiver '--DADOS--', usa GET com dados codificados
        const dadosCodificados = btoa(unescape(encodeURIComponent(JSON.stringify(dados))));
        const url = rota.replace('--DADOS--', dadosCodificados);
        window.open(url, "_blank");
    },


    bindEvents: function () {
        $('#inputData').on('change', () => this.preencherDatasAutomaticamente($('#inputData').val()));
        $('#btnPesquisar').click(() => this.carregarGrid());
        $('#txtPesquisa').off('keypress').on('keypress', (e) => {
            if (e.which === 13) {
                e.preventDefault();
                this.carregarGrid();
            }
        });

        // ✅ CORREÇÃO: Evitar resetar o ID apenas por clicar/focar no campo de BO PM ou BO PC.
        // Vamos checar se o valor realmente foi alterado (change) no BOE PC principal e só então resetar, 
        // e guardar o valor inicial para comparar.
        let valBOEInicial = '';
        $('#inputBOE').on('focus', function() {
            valBOEInicial = $(this).val();
        }).on('change', () => {
            const boeAtual = $('#inputBOE').val();
            if (this.currentId && boeAtual !== valBOEInicial) {
                console.log('⚠️ [script] BOE PC principal alterado manualmente. Resetando currentId para evitar sobreposição.');
                this.currentId = null;
                if (window.TarefasAndamento && typeof window.TarefasAndamento.limpar === 'function') {
                    window.TarefasAndamento.limpar();
                }
                this.atualizarEstadoBotoes();
            }
        });

        // Máscara automática de CPF no campo de busca de envolvidos
        $('#txtPesquisa').on('input', function() {
            if ($('#ddlFiltro').val() !== 'CPF') return;
            let val = $(this).val().replace(/\D/g, '').substring(0, 11);
            if (val.length > 0) {
                val = val
                    .replace(/(\d{3})(\d)/, '$1.$2')
                    .replace(/(\d{3}\.\d{3})(\d)/, '$1.$2')
                    .replace(/(\d{3}\.\d{3}\.\d{3})(\d{1,2})$/, '$1-$2');
                $(this).val(val);
            }
        });

        // Ao trocar o filtro: ajusta maxlength, placeholder e limpa o campo
        $('#ddlFiltro').on('change', function() {
            const campo = $('#txtPesquisa');
            campo.val('');
            if ($(this).val() === 'CPF') {
                campo.attr('maxlength', 14).attr('placeholder', '000.000.000-00');
            } else {
                campo.removeAttr('maxlength').attr('placeholder', 'Digite para pesquisar...');
            }
        });
        $(document).on('click', '.btn-selecionar', (e) => this.selecionarRegistro(e));
        $('#btnNovo').click(() => this.novoRegistro());
        $('#btnSalvar').click(() => this.salvarRegistro());
        $('#btnEditar').click(() => this.editarRegistro());
        $('#btnExcluir').click(() => this.confirmarExclusao());
        $('#btnConfirmarExclusao').click(() => this.excluirRegistro());
        $('#btnLimpar').click(() => this.limparFormularios());

        // ✅ CORREÇÃO: Evento de impressão corrigido
        $('#btnImprimirDocumentoInicio').click(() => {
            this.imprimirDocumentoInicio();
        });

        $(document).off('click', '#btnConfirmarRemoverChip').on('click', '#btnConfirmarRemoverChip', () => {
            $('#modalConfirmacaoChip').modal('hide');
            if (window.ocChipConfirm && window.ocChipConfirm.source === 'chips') {
                const { tipo, id } = window.ocChipConfirm;
                window.ocChipConfirm = null;
                const arrays = {
                    'vitima': window.envolvidosChips?.vitimas || [],
                    'autor': window.envolvidosChips?.autores || [],
                    'testemunha': window.envolvidosChips?.testemunhas || [],
                    'condutor': window.envolvidosChips?.condutores || [],
                    'outro': window.envolvidosChips?.outros || []
                };
                const array = arrays[tipo];
                const idx = array.findIndex(item => item.id == id);
                let nomeRemovido = null;
                let vinculoIdRemovido = null;

                if (idx > -1) {
                    nomeRemovido = array[idx].nome;
                    vinculoIdRemovido = array[idx].vinculo_id || null;
                }

                // ✅ FIX 21/08: remoção local só deve acontecer DEPOIS do backend confirmar
                // (ou se o chip nunca foi salvo no banco - sem vinculo_id)
                const removerLocal = () => {
                    if (idx > -1) {
                        array.splice(idx, 1);
                    }

                    // Sincroniza remoção no OcorrenciasApp
                    const tipoPluralMap = {
                        'vitima': 'vitimas',
                        'autor': 'autores',
                        'testemunha': 'testemunhas',
                        'condutor': 'condutores',
                        'outro': 'outros'
                    };
                    const tipoPlural = tipoPluralMap[tipo];

                    if (nomeRemovido && this.envolvidos[tipoPlural]) {
                        const idxOA = this.envolvidos[tipoPlural].indexOf(nomeRemovido);
                        if (idxOA > -1) {
                            this.envolvidos[tipoPlural].splice(idxOA, 1);
                            if (this.vinculos[tipoPlural]) this.vinculos[tipoPlural].splice(idxOA, 1);
                        }
                        this.atualizarChips(tipoPlural);
                    } else {
                        $(`[data-tipo="${tipo}"][data-id="${id}"]`).remove();
                    }

                    if (typeof mostrarMensagemSucesso === 'function') {
                        mostrarMensagemSucesso('Envolvido removido com sucesso!');
                    } else if (typeof mostrarSucesso === 'function') {
                        mostrarSucesso('Envolvido removido com sucesso!');
                    }
                };

                // Chip salvo no banco? Remove de verdade via backend (senão volta ao recarregar)
                if (vinculoIdRemovido) {
                    $.ajax({
                        url: `/boe/vinculos/remover/${vinculoIdRemovido}`,
                        method: 'DELETE',
                        data: { _token: $('meta[name="csrf-token"]').attr('content') },
                        success: (response) => {
                            removerLocal();
                        },
                        error: (xhr) => {
                            this.mostrarErro('Erro ao remover vínculo: ' + (xhr.responseJSON?.message || 'Erro desconhecido'));
                        }
                    });
                } else {
                    removerLocal();
                }
                return;
            }

            if (this.pendingChip) {
                const { tipo, index, vinculoId } = this.pendingChip;
                this.pendingChip = null;
                if (vinculoId) {
                    $.ajax({
                        url: `/boe/vinculos/remover/${vinculoId}`,
                        method: 'DELETE',
                        data: { _token: $('meta[name="csrf-token"]').attr('content') },
                        success: (response) => {
                            const boe = $('#inputBOE').val();
                            if (boe) {
                                this.carregarVinculosDoBoe(boe);
                            } else {
                                this.removerEnvolvido(tipo, index);
                            }
                        },
                        error: (xhr) => {
                            this.mostrarErro('Erro ao remover vínculo: ' + (xhr.responseJSON?.message || 'Erro desconhecido'));
                        }
                    });
                } else {
                    this.removerEnvolvido(tipo, index);
                }
            }
        });
    },

    carregarGrid: function () {
        const filtro = $('#ddlFiltro').val();
        const termo = $('#txtPesquisa').val().trim();
        if (!termo) {
            $('#gridResultados tbody').html(`
                <tr>
                    <td colspan="7" class="text-center py-3 text-muted">
                        <i class="bi bi-search display-6 d-block mb-2 opacity-25" style="font-size: 2rem;"></i>
                        Digite um termo para iniciar a pesquisa.
                    </td>
                </tr>
            `);
            return;
        }
        $.ajax({
            url: rotas.inicio.pesquisar,
            method: "GET",
            data: { filtro, termo: filtro === 'CPF' ? termo.replace(/\D/g, '') : termo },
            success: (response) => {
                const tbody = $('#gridResultados tbody');
                tbody.empty();
                if (response.data?.length > 0) {
                    response.data.forEach(item => {
                        const dono = item.owner_name && item.owner_name !== '-' 
                            ? item.owner_name.split(' ')[0] 
                            : 'Sistema';
                        tbody.append(`
                            <tr>
                                <td class="ps-3">
                                    <span class="fw-bold font-monospace text-dark d-inline-block px-2 py-1 rounded border bg-white shadow-sm" style="font-size: 0.95rem; letter-spacing: 0.5px;">
                                        <i class="bi bi-file-earmark-text text-primary me-1"></i>${item.BOE || '-'}
                                    </span>
                                </td>
                                <td>
                                    <span class="font-monospace text-secondary fw-semibold" style="font-size: 0.9rem;">
                                        ${item.boe_pm || '-'}
                                    </span>
                                </td>
                                <td>
                                    <span class="fw-bold text-primary font-monospace" style="font-size: 0.95rem;">
                                        ${item.IP || '-'}
                                    </span>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-secondary-subtle text-dark border px-2 py-1" style="font-size: 0.8rem;">
                                        ${item.status || '-'}
                                    </span>
                                </td>
                                <td class="text-center">
                                    ${item.prioridade ?
                                `<span class="badge ${item.prioridade.includes('ALTA') ? 'bg-danger' :
                                    item.prioridade.includes('MEDIA') ? 'bg-warning text-dark' :
                                        item.prioridade.includes('BAIXA') ? 'bg-success' : 'bg-secondary'} px-2 py-1" style="font-size: 0.8rem;">
                                      ${item.prioridade}</span>`
                                : '-'}
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-light text-dark border px-2 py-1" style="font-size: 0.8rem;">
                                        <i class="bi bi-person-fill text-primary me-1"></i>${dono}
                                    </span>
                                </td>
                                <td class="text-center pe-3">
                                    <button type="button" class="btn btn-sm btn-primary btn-selecionar py-1 px-3 fw-bold shadow-sm" data-id="${item.id}" style="font-size: 0.82rem;">
                                        <i class="bi bi-folder2-open me-1"></i> Abrir
                                    </button>
                                </td>
                            </tr>
                        `);
                    });
                } else {
                    tbody.append(`
                        <tr>
                            <td colspan="7" class="text-center py-3 text-muted">
                                <i class="bi bi-search display-6 d-block mb-2 opacity-25" style="font-size: 2rem;"></i>
                                Nenhum registro encontrado.
                            </td>
                        </tr>
                    `);
                }
            },
            error: (xhr) => {
                const errorMsg = xhr.responseJSON?.message || 'Erro na pesquisa';
                $('#gridResultados tbody').html(`<tr><td colspan="7" class="text-center text-danger py-4">${errorMsg}</td></tr>`);
            }
        });
    },

    selecionarRegistro: function (e) {
        e.preventDefault();
        const id = $(e.currentTarget).data('id');
        this.carregarDadosRegistro(id);
    },

    carregarDadosRegistro: function (id) {
        this.currentId = id;

        console.log('🔄 CARREGANDO REGISTRO ID:', id);

        // ✅ CORREÇÃO: Limpar TUDO antes de carregar o novo registro para evitar mistura de chips
        this.resetForms();
        // Limpar chips e envolvidos explicitamente
        ['vitimas', 'autores', 'testemunhas', 'condutores', 'outros'].forEach(tipo => {
            this.envolvidos[tipo] = [];
            this.vinculos[tipo] = [];
            if (window.envolvidosChips && window.envolvidosChips[tipo]) {
                window.envolvidosChips[tipo] = [];
            }
            this.atualizarChips(tipo);
        });

        $.ajax({
            url: `${rotas.inicio.buscar}/${id}`,
            method: "GET",
            success: (response) => {
                if (response.success) {
                    // Dados Pessoais
                    $('#inputData').val(response.data.data_formatada || '').trigger('input');
                    $('#inputDataComp').val(response.data.data_comp || '');
                    $('#inputDataExt').val(response.data.data_ext || '');
                    $('#inputIP').val(response.data.IP || '');
                    $('#inputBOE').val(response.data.BOE || '');
                    $('#inputBOEPM').val(response.data.boe_pm || '');
                    $('#inputDelegado').val(response.data.delegado || '');
                    $('#inputEscrivao').val(response.data.escrivao || '');
                    $('#inputDelegacia').val(response.data.delegacia || '');
                    $('#inputCidade').val(response.data.cidade || '');
                    $('#inputPolicial1').val(response.data.policial_1 || '');
                    $('#inputPolicial2').val(response.data.policial_2 || '');
                    // Documentos
                    $('#inputDPResp').val(response.data.dp_resp || '');
                    $('#inputCidResp').val(response.data.cid_resp || '');
                    $('#inputBelResp').val(response.data.bel_resp || '');
                    $('#inputEscrResp').val(response.data.escr_resp || '');
                    // Dados Complementares
                    $('#inputDataFato').val(response.data.data_fato || '');
                    $('#inputDataInstauracao').val(response.data.data_instauracao || '');
                    const horaFatoSrv = response.data.hora_fato || '';
                    const horaFmt = (horaFatoSrv && horaFatoSrv.length >= 5) ? horaFatoSrv.substring(0, 5) : horaFatoSrv;
                    $('#inputHoraFato').val(horaFmt);
                    $('#inputEndFato').val(response.data.end_fato || '');
                    $('#inputMeiosEmpregados').val(response.data.meios_empregados || '');
                    $('#inputMotivacao').val(response.data.motivacao || '');
                    $('#inputIncidenciaPenal').val(response.data.incidencia_penal || '');
                    $('#inputComarca').val(response.data.comarca || '');
                    $('#inputStatus').val(response.data.status || '').trigger('change');
                    $('#inputDataStatus').val(response.data.data_status || '');
                    $('#inputPrioridade').val(response.data.prioridade || ''); // ✅ NOVO: Prioridade
                    // Apreensão
                    $('#inputApreensao').val(response.data.Apreensao || '');

                    // ✅ FIX: Só carregar envolvidos do JSON legado se NÃO houver BOE.
                    // Quando há BOE, carregarVinculosDoBoe() (chamado abaixo) é a fonte de verdade.
                    // Carregar dos dois causava "fantasmas": o JSON não reflete trocas de papel
                    // feitas via /boe/vinculos/adicionar, e o backup de manuais restaurava esses nomes.
                    const _boeCheck = response.data.BOE || response.data.boe || '';
                    if (!_boeCheck) {
                        this.carregarEnvolvidos(response.data);
                    }

                    // ✅ NOVO: Capturar is_owner da resposta e bloquear/desbloquear formulário
                    this.isOwner = response.data.is_owner !== undefined ? response.data.is_owner : true;
                    this.ownerName = response.data.owner_name || null;
                    if (this.isOwner) {
                        this.desbloquearCamposFormulario();
                        $('#btnSalvar').prop('disabled', true); // ✅ Desabilita Salvar (já existe, deve usar Editar)
                        $('#btnEditar').prop('disabled', false);
                        $('#btnExcluir').prop('disabled', false);
                    } else {
                        this.bloquearCamposFormulario();
                        $('#btnSalvar').prop('disabled', true);
                        $('#btnEditar').prop('disabled', true);
                        $('#btnExcluir').prop('disabled', true);
                    }

                    // ✅ CORREÇÃO: Garantir que pegamos o BOE independente de maiúscula/minúscula
                    const boeValue = response.data.BOE || response.data.boe;

                    console.log('✅ FORMULÁRIO INÍCIO PREENCHIDO - BOE:', boeValue, '| isOwner:', this.isOwner);
                    console.log('✅ ENVOLVIDOS CARREGADOS:', this.envolvidos);

                    // ✅✅✅ CORREÇÃO: USAR O SISTEMA DE VÍNCULOS COM FALLBACK
                    if (window.carregarCondutorVinculado) {
                        console.log('🎯 Sistema de vínculos disponível, carregando condutor...');
                        window.carregarCondutorVinculado(boeValue);
                    } else {
                        console.log('🔄 Sistema de vínculos não carregado, usando fallback...');
                        this.carregarVinculosFallback(boeValue);
                    }

                    // Polling de sugestões (só para o dono)
                    this.iniciarPollingSugestoes(boeValue);

                    // Auto-resize do campo Apreensão após carregar dados
                    if (typeof autoResizeApreensao === 'function') {
                        setTimeout(autoResizeApreensao, 100);
                    }
                    if (typeof atualizarContadorItens === 'function') {
                        atualizarContadorItens(response.data.Apreensao);
                    }

                    window.scrollTo({ top: 0, behavior: 'smooth' });

                    // ✅ Carregar todos vínculos para chips (vitimas/autores/testemunhas)
                    this.carregarVinculosDoBoe(boeValue);

                    // ✅ Tarefas e Andamento (% de completude do procedimento)
                    if (window.TarefasAndamento) {
                        window.TarefasAndamento.carregar(id);
                    }

                    // ✅ Fallback: se não houver BOE, conciliar nomes com base de dados
                    if (!boeValue) {
                        this.conciliarEnvolvidosBD(['vitimas', 'autores', 'testemunhas', 'condutores']);
                    }

                } else {
                    this.mostrarErro(response.message);
                }
            },
            error: (xhr) => {
                this.mostrarErro('Erro ao carregar registro: ' + (xhr.responseJSON?.message || 'Erro desconhecido'));
            }
        });
    },

    // ✅ NOVO: Mostrar banner de modo somente-leitura quando não é dono
    mostrarBannerPropriedade: function () {
        $('#bannerPropriedade').remove(); // Remove banner anterior se existir
        if (!this.isOwner && this.ownerName) {
            const banner = $(`
                <div id="bannerPropriedade" class="alert mb-2 d-flex align-items-center gap-2" 
                     style="background: linear-gradient(135deg, #f0a500 0%, #e07b00 100%); border:none; border-radius:10px; color:#fff; font-size:0.85rem; padding: 8px 14px;">
                    <i class="bi bi-shield-lock-fill fs-5"></i>
                    <div>
                        <strong>Modo Colaborador</strong> — Este procedimento pertence a <strong>${this.ownerName}</strong>.
                        Você pode <em>sugerir novos envolvidos</em>, mas não pode editar ou excluir dados existentes.
                    </div>
                </div>
            `);
            // Inserir no início do formulário principal
            const target = $('#formInicio').length ? $('#formInicio') : $('.card-body').first();
            target.prepend(banner);
        }
    },

    // ✅ NOVO: Bloquear todos os campos textuais do formulário para não-donos
    bloquearCamposFormulario: function () {
        const campos = [
            '#inputData','#inputDataComp','#inputDataExt','#inputBOE','#inputBOEPM',
            '#inputIP','#inputDelegado','#inputEscrivao','#inputDelegacia','#inputCidade',
            '#inputPolicial1','#inputPolicial2','#inputDPResp','#inputCidResp',
            '#inputBelResp','#inputEscrResp','#inputDataFato','#inputDataInstauracao',
            '#inputHoraFato','#inputEndFato','#inputMeiosEmpregados','#inputMotivacao',
            '#inputIncidenciaPenal','#inputComarca','#inputStatus','#inputPrioridade',
            '#inputApreensao'
        ];
        campos.forEach(id => {
            $(id).prop('readonly', true).css({ 'background': 'rgba(0,0,0,0.05)', 'cursor': 'not-allowed', 'opacity': '0.75' });
        });
        // Desabilitar botão Salvar/Editar mas manter botão de Adicionar Envolvido
        $('#btnSalvar').prop('disabled', true);
        $('#btnEditar').prop('disabled', true);
        $('#btnExcluir').prop('disabled', true);
        // Tooltip informativo
        $('#btnSalvar').attr('title', 'Apenas o responsável pode salvar alterações neste procedimento.');
        console.log('🔒 [Propriedade] Formulário bloqueado para não-dono.');
    },

    // ✅ NOVO: Desbloquear campos quando é o dono
    desbloquearCamposFormulario: function () {
        const campos = [
            '#inputData','#inputDataComp','#inputDataExt','#inputBOE','#inputBOEPM',
            '#inputIP','#inputDelegado','#inputEscrivao','#inputDelegacia','#inputCidade',
            '#inputPolicial1','#inputPolicial2','#inputDPResp','#inputCidResp',
            '#inputBelResp','#inputEscrResp','#inputDataFato','#inputDataInstauracao',
            '#inputHoraFato','#inputEndFato','#inputMeiosEmpregados','#inputMotivacao',
            '#inputIncidenciaPenal','#inputComarca','#inputStatus','#inputPrioridade',
            '#inputApreensao'
        ];
        campos.forEach(id => {
            $(id).prop('readonly', false).css({ 'background': '', 'cursor': '', 'opacity': '' });
        });
        $('#bannerPropriedade').remove();
        console.log('🔓 [Propriedade] Formulário desbloqueado para o dono.');
    },

    // ✅ NOVA FUNÇÃO FALLBACK PARA VÍNCULOS
    carregarVinculosFallback: function (boe) {
        if (!boe || boe === 'N/A') return;

        console.log('🔄 [FALLBACK] Carregando vínculos do BOE:', boe);

        // ✅ CARREGAR CONDUTOR VIA FALLBACK
        $.ajax({
            url: "/boe/vinculos/buscar-condutor/" + encodeURIComponent(boe),
            method: 'GET',
            success: (response) => {
                if (response.success && response.data) {
                    console.log('✅ [FALLBACK] CONDUTOR ENCONTRADO:', response.data.Nome);
                    this.preencherCondutorFallback(response.data);
                } else {
                    console.log('ℹ️ [FALLBACK] Nenhum condutor vinculado');
                }
            },
            error: (xhr) => {
                console.error('❌ [FALLBACK] Erro ao buscar condutor:', xhr);
            }
        });
    },

    // ✅ FUNÇÃO PARA PREENCHER CONDUTOR MANUALMENTE
    preencherCondutorFallback: function (dados) {
        console.log('🔄 [FALLBACK] Preenchendo condutor...');

        // Mudar para aba do condutor PRIMEIRO
        $('#abasPrincipais a[href="#aba-condutor"]').tab('show');

        // Preencher formulário
        $('#condutor_id').val(dados.IdCad || '');
        $('#inputNomeCondutor').val(dados.Nome || '');
        $('#inputAlcunha').val(dados.Alcunha || '');

        // Data de nascimento
        if (dados.Nascimento) {
            const dataNasc = new Date(dados.Nascimento);
            if (!isNaN(dataNasc.getTime())) {
                $('#inputDataNascimento').val(dataNasc.toLocaleDateString('pt-BR'));
                this.calcularIdadeCondutorFallback(dataNasc);
            }
        }

        $('#inputEstadoCivil').val(dados.EstCivil || '');
        $('#inputNaturalidade').val(dados.Naturalidade || '');
        $('#inputInstrucao').val(dados.Instrucao || '');
        $('#inputRG').val(dados.RG || '');
        $('#inputCPF').val(dados.CPF || '');
        $('#inputTelefone').val(dados.Telefone || '');
        $('#inputProfissao').val(dados.Profissao || '');
        $('#inputMae').val(dados.Mae || '');
        $('#inputPai').val(dados.Pai || '');
        $('#inputEndereco').val(dados.Endereco || '');

        // Habilitar botões
        $('#btnEditarCondutor, #btnExcluirCondutor').prop('disabled', false);

        console.log('✅ [FALLBACK] Condutor preenchido com sucesso!');

        // Voltar para aba inicial após 1 segundo
        setTimeout(() => {
            $('#abasPrincipais a[href="#aba-inicio"]').tab('show');
        }, 1000);
    },

    // ✅ CALCULAR IDADE PARA FALLBACK
    calcularIdadeCondutorFallback: function (dataNascimento) {
        const hoje = new Date();
        const idade = hoje.getFullYear() - dataNascimento.getFullYear();
        const mesAtual = hoje.getMonth();
        const mesNasc = dataNascimento.getMonth();

        if (mesAtual < mesNasc || (mesAtual === mesNasc && hoje.getDate() < dataNascimento.getDate())) {
            $('#inputIdade').val(idade - 1);
        } else {
            $('#inputIdade').val(idade);
        }
    },

    // ✅ NOVO: MONITORAMENTO DE SUGESTÕES (POLLING 30S)
    iniciarPollingSugestoes: function (boe) {
        this.pararPollingSugestoes();
        if (!boe || !this.isOwner) return;

        console.log('⏰ [Polling] Iniciado monitoramento de sugestões para BOE:', boe);
        this.pollingSugestoes = setInterval(() => {
            // Apenas atualiza se o BOE no campo ainda for o mesmo e a aba ativa for a de APFD
            const boeAtual = $('#inputBOE').val();
            if (boeAtual === boe && this.isOwner) {
                console.log('🔄 [Polling] Verificando novas sugestões...');
                // Faz o fetch silencioso (sem flags visíveis se possível, ou apenas atualiza chips)
                this.atualizarApenasVinculos(boe);
            }
        }, 30000); // 30 segundos
    },

    pararPollingSugestoes: function () {
        if (this.pollingSugestoes) {
            clearInterval(this.pollingSugestoes);
            this.pollingSugestoes = null;
            console.log('🛑 [Polling] Monitoramento parado.');
        }
    },

    atualizarApenasVinculos: function (boe) {
        $.ajax({
            url: "/boe/vinculos/listar/" + encodeURIComponent(boe),
            method: 'GET',
            success: (response) => {
                if (response.success && response.data) {
                    const data = response.data;
                    const mapVinculo = (p) => ({
                        nome: p.Nome || p.nome || '',
                        vinculo_id: p.vinculo_id,
                        pessoa_id: p.IdCad || p.id,
                        status_aprovacao: p.status_aprovacao || 'aprovado',
                        criado_por_nome: p.criado_por_nome || null,
                        tem_oitiva: p.tem_oitiva || false
                    });

                    const mergeVinculos = (tipo, novosDb) => {
                        const localEnvolvidos = [ ...(this.envolvidos[tipo] || []) ];
                        const localVinculosMap = {};
                        (this.vinculos[tipo] || []).forEach(v => {
                            if(v && v.nome) localVinculosMap[v.nome] = v;
                        });

                        const dbNomes = new Set(novosDb.map(v => v.nome));
                        const novosVinculos = [];
                        const novosEnvolvidos = [];

                        // 1. Manter os chips locais (manuais) não salvos no BD
                        localEnvolvidos.forEach(nome => {
                            if (!dbNomes.has(nome)) {
                                novosEnvolvidos.push(nome);
                                novosVinculos.push(localVinculosMap[nome] || { nome: nome });
                            }
                        });

                        // 2. Adicionar os do BD
                        novosDb.forEach(v => {
                            novosEnvolvidos.push(v.nome);
                            novosVinculos.push(v);
                        });

                        this.envolvidos[tipo] = novosEnvolvidos;
                        this.vinculos[tipo] = novosVinculos;
                    };

                    mergeVinculos('vitimas', (data.vitimas || []).map(mapVinculo));
                    mergeVinculos('autores', (data.autores || []).map(mapVinculo));
                    mergeVinculos('testemunhas', (data.testemunhas || []).map(mapVinculo));
                    mergeVinculos('condutores', (data.condutor || []).map(mapVinculo));
                    mergeVinculos('outros', (data.outros || []).map(mapVinculo));

                    this.atualizarChips('vitimas');
                    this.atualizarChips('autores');
                    this.atualizarChips('testemunhas');
                    this.atualizarChips('condutores');
                    this.atualizarChips('outros');
                }
            }
        });
    },

    novoRegistro: function () {
        this.currentId = null;
        this.pararPollingSugestoes();
        this.resetForms();
        this.preencherDataAtual();
        $('#btnSalvar').prop('disabled', false); // ✅ Reabilita Salvar para novo registro
        $('#btnEditar').prop('disabled', true);
        $('#btnExcluir').prop('disabled', true);
    },

    salvarRegistro: function (confirmarBoe) {
        if (!this.validarCamposObrigatorios()) return;

        const $btn = $('#btnSalvar');
        const originalHtml = $btn.html();
        $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Salvando...');

        // ✅ NOVO: Preparar dados dos envolvidos
        this.prepararDadosEnvolvidos();

        let hfSalvar = $('#inputHoraFato').val();
        if (hfSalvar && hfSalvar.length >= 5) { $('#inputHoraFato').val(hfSalvar.substring(0, 5)); }
        let hfEditar = $('#inputHoraFato').val();
        if (hfEditar && hfEditar.length >= 5) { $('#inputHoraFato').val(hfEditar.substring(0, 5)); }
        const formData = $('#formInicio').serializeArray();
        const formDocumentos = $('#formDocumentos').serializeArray();
        const formApreensao = $('#formApreensao').serializeArray();
        const allData = formData.concat(formDocumentos, formApreensao);

        if (confirmarBoe) {
            allData.push({ name: 'confirmar_boe', value: '1' });
        }

        $.ajax({
            url: rotas.inicio.salvar,
            method: "POST",
            data: allData,
            success: (response) => {
                if (response.success) {
                    this.currentId = response.id || this.currentId;
                    this.mostrarSucesso('Registro salvo com sucesso!');

                    this.dadosImportados = {};

                    // Atualiza botões
                    $btn.prop('disabled', true).html(originalHtml);
                    this.atualizarEstadoBotoes(); // ✅ Sincroniza estado (Habilita Editar, Desabilita Salvar)
                    $('#btnExcluir').prop('disabled', false);

                    // ✅ FIX: Recarregar vínculos do banco após salvar.
                    // NÃO chamar /boe/vinculos/salvar separadamente — os vínculos já foram
                    // criados pelo InicioController.salvar() via vincularNomesAoBoe().
                    // A chamada extra com condutor_id causava "condutores fantasmas".
                    const boePos = $('#inputBOE').val();
                    if (boePos) {
                        this.carregarVinculosDoBoe(boePos);
                    }

                    if (window.TarefasAndamento && this.currentId) {
                        window.TarefasAndamento.carregar(this.currentId);
                    }

                    // === ADICIONA O NOVO REGISTRO NA GRID ===
                    const boe = $('#inputBOE').val().trim() || '';
                    const boePm = $('#inputBOEPM').val().trim() || '-';
                    const ip = $('#inputIP').val().trim() || '';
                    const status = $('#inputStatus').val().trim() || '-';
                    const prioridade = $('#inputPrioridade').val().trim() || '';
                    const id = this.currentId;

                    const tbody = $('#gridResultados tbody');

                    // Se a tabela tem mensagem de "nenhum" ou está vazia, limpa para adicionar
                    if (tbody.find('td[colspan]').length || tbody.text().includes('Nenhum')) {
                        tbody.empty();
                    }

                    // Cria a nova linha com TODAS as 7 colunas (igual ao carregarGrid)
                    const novaLinha = `
                        <tr>
                            <td>${boe}</td>
                            <td>${boePm}</td>
                            <td>${ip}</td>
                            <td class="text-center">${status}</td>
                            <td class="text-center">
                                ${prioridade ?
                            `<span class="badge ${prioridade.includes('ALTA') ? 'bg-danger' :
                                prioridade.includes('MEDIA') ? 'bg-warning text-dark' :
                                    prioridade.includes('BAIXA') ? 'bg-success' : 'bg-secondary'}">
                                       ${prioridade}</span>`
                            : '-'}
                            </td>
                            <td class="text-center">
                                <span class="badge bg-secondary"><i class="bi bi-person-fill"></i> ${$('.system-user').text().replace('Usuário: ', '').trim().split(' ')[0] || 'Sistema'}</span>
                            </td>
                            <td class="text-center">
                                <button type="button" class="btn btn-sm btn-success btn-selecionar" data-id="${id}">
                                    Selecionar
                                </button>
                            </td>
                        </tr>
                    `;

                    // Adiciona no topo (mais recente)
                    tbody.prepend(novaLinha);

                    // Destaque temporário (opcional)
                    tbody.find('tr:first').addClass('table-success');
                    setTimeout(() => tbody.find('tr:first').removeClass('table-success'), 2000);

                    // ==============================

                    $('#btnEditar').prop('disabled', false);
                    $('#btnExcluir').prop('disabled', false);
                } else {
                    this.mostrarErro(response.message || 'Erro ao salvar');
                    $('#btnSalvar').prop('disabled', false).html('<i class="bi bi-save"></i> Salvar');
                }
            },
            error: (xhr) => {
                const resp = xhr.responseJSON || {};
                if (resp.code === 'BOE_DUPLICADO') {
                    window.confirmarBoeDuplicado(resp.message, resp.procedimentos, () => {
                        this.salvarRegistro(true);
                    });
                    $('#btnSalvar').prop('disabled', false).html('<i class="bi bi-save"></i> Salvar');
                    return;
                }
                const mensagem = resp.message || 'Erro ao salvar | Boletim de Ocorrência já cadastrado no sistema!';
                this.mostrarErro(mensagem);
                $('#btnSalvar').prop('disabled', false).html('<i class="bi bi-save"></i> Salvar');
            }
        });
    },

    editarRegistro: function (confirmarBoe) {
        if (!this.currentId) {
            this.mostrarErro('Nenhum registro selecionado para editar.');
            return;
        }
        if (!this.validarCamposObrigatorios()) return;

        const $btn = $('#btnEditar');
        const originalHtml = $btn.html();
        $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Salvando...');

        // ✅ NOVO: Preparar dados dos envolvidos
        this.prepararDadosEnvolvidos();

        const formData = $('#formInicio').serializeArray();
        const formDocumentos = $('#formDocumentos').serializeArray();
        const formApreensao = $('#formApreensao').serializeArray();
        const allData = formData.concat(formDocumentos, formApreensao);

        if (confirmarBoe) {
            allData.push({ name: 'confirmar_boe', value: '1' });
        }
        
        // ✅ CORREÇÃO: Utilizar Method Spoofing do Laravel.
        // Enviar arrays (como autores[]) via HTTP PUT direto causa falha no parse do PHP,
        // o que resultava no backend recebendo arrays vazios e apagando os chips (pruning).
        allData.push({ name: '_method', value: 'PUT' });

        $.ajax({
            url: `${rotas.inicio.atualizar}/${this.currentId}`,
            method: "POST",
            data: allData,
            success: (response) => {
                if (response.success) {
                    this.mostrarSucesso('Registro atualizado com sucesso!');
                    this.carregarGrid();
                    this.atualizarEstadoBotoes(); // ✅ Sincroniza estado
                    if (window.TarefasAndamento && this.currentId) {
                        window.TarefasAndamento.carregar(this.currentId);
                    }
                    $btn.html(originalHtml);
                } else {
                    this.mostrarErro(response.message);
                    $('#btnEditar').prop('disabled', false).html('<i class="bi bi-pencil-square"></i> Editar');
                }
            },
            error: (xhr) => {
                const resp = xhr.responseJSON || {};
                if (resp.code === 'BOE_DUPLICADO') {
                    window.confirmarBoeDuplicado(resp.message, resp.procedimentos, () => {
                        this.editarRegistro(true);
                    });
                    $('#btnEditar').prop('disabled', false).html('<i class="bi bi-pencil-square"></i> Editar');
                    return;
                }
                this.mostrarErro('Erro ao editar: ' + (resp.message || 'Erro desconhecido'));
                $('#btnEditar').prop('disabled', false).html('<i class="bi bi-pencil-square"></i> Editar');
            }
        });
    },

    confirmarExclusao: function () {
        if (!this.currentId) {
            this.mostrarErro('Selecione um registro para excluir!');
            return;
        }

        window.confirmarExclusaoGenerica('Tem certeza que deseja excluir este registro?', () => {
            const $btn = $('#btnConfirmarExclusaoGenerico'); // Botão do modal genérico
            const originalHtml = $btn.html();
            $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Excluindo...');

            // ✅ REFATORAÇÃO: Função para continuar exclusão após vínculos
            const continuarExclusao = () => {
                $.ajax({
                    url: `${rotas.inicio.excluir}/${this.currentId}`,
                    method: "DELETE",
                    data: { _token: $('meta[name="csrf-token"]').attr('content') },
                    success: (response) => {
                        if (response.success) {
                            $('#modalConfirmacaoGenerico').modal('hide');
                            this.mostrarSucesso('Registro excluído com sucesso!');
                            this.resetForms();
                            this.currentId = null;
                            // Botões já são resetados em resetForms

                            // Remove a linha do registro excluído
                            // Nota: registroId não está definido aqui no escopo original, usar this.currentId se possível ou capturar antes
                            // Mas como currentId é nullado acima, precisamos capturar antes.
                            // Vamos corrigir isso capturando o ID antes.
                        } else {
                            this.mostrarErro(response.message);
                        }
                    },
                    error: (xhr) => {
                        this.mostrarErro('Erro ao excluir: ' + (xhr.responseJSON?.message || 'Erro desconhecido'));
                    },
                    complete: () => {
                        $btn.prop('disabled', false).html(originalHtml);
                    }
                });
            };

            // Captura ID para uso no callback
            const registroId = this.currentId;
            const boe = $('#inputBOE').val().trim();

            // Redefinindo continuarExclusao para usar registroId capturado e corrigir lógica de UI
            const continuarExclusaoCorrigido = () => {
                $.ajax({
                    url: `${rotas.inicio.excluir}/${registroId}`,
                    method: "DELETE",
                    data: { _token: $('meta[name="csrf-token"]').attr('content') },
                    success: (response) => {
                        if (response.success) {
                            $('#modalConfirmacaoGenerico').modal('hide');
                            this.mostrarSucesso('Registro excluído com sucesso!');
                            this.resetForms();
                            this.currentId = null;

                            // Remove a linha do registro excluído
                            $(`button.btn-selecionar[data-id="${registroId}"]`).closest('tr').remove();

                            // Se a tabela ficar vazia
                            if ($('#gridResultados tbody tr').length === 0) {
                                $('#gridResultados tbody').html('<tr><td colspan="7" class="text-center">Nenhum registro encontrado.</td></tr>');
                            }

                            // Recarrega apenas se houver pesquisa ativa e a grid estiver vazia
                            const termoPesquisa = $('#inputPesquisa').val(); // Assumindo seletor, ou usar variável global se existir
                            if (termoPesquisa && $('#gridResultados tbody tr td').text().includes('Nenhum')) {
                                this.carregarGrid();
                            }
                        } else {
                            this.mostrarErro(response.message);
                        }
                    },
                    error: (xhr) => {
                        this.mostrarErro('Erro ao excluir: ' + (xhr.responseJSON?.message || 'Erro desconhecido'));
                    },
                    complete: () => {
                        $btn.prop('disabled', false).html(originalHtml);
                    }
                });
            };

            // ✅ PRIMEIRO EXCLUI TODOS OS VÍNCULOS DO BOE
            if (boe && boe !== 'N/A') {
                console.log('🗑️ Excluindo todos os vínculos do BOE antes de excluir registro...');

                $.ajax({
                    url: '/boe/vinculos/excluir-todos/' + encodeURIComponent(boe),
                    method: 'DELETE',
                    data: {
                        _token: $('meta[name="csrf-token"]').attr('content')
                    },
                    success: (response) => {
                        if (response.success) {
                            console.log('✅ Vínculos excluídos com sucesso, agora excluindo registro...');
                        } else {
                            // ✅ 404 É NORMAL - Não havia vínculos para excluir
                            console.log('ℹ️ Nenhum vínculo encontrado para excluir (situação normal)');
                        }
                        // Continua com a exclusão normal do registro
                        continuarExclusaoCorrigido();
                    },
                    error: (xhr) => {
                        // ✅ TRATA 404 COMO SITUAÇÃO NORMAL (não havia vínculos)
                        if (xhr.status === 404) {
                            console.log('ℹ️ Nenhum vínculo encontrado para excluir (404 - situação normal)');
                        } else {
                            console.log('⚠️ Erro ao excluir vínculos, continuando exclusão do registro...');
                        }
                        // Mesmo com erro, continua com a exclusão do registro
                        continuarExclusaoCorrigido();
                    }
                });
            } else {
                continuarExclusaoCorrigido();
            }
        });
    },

    limparFormularios: function () {
        this.currentId = null;
        this.pararPollingSugestoes();
        this.resetForms();
        this.preencherDataAtual();
        $('#btnSalvar').prop('disabled', false);
        $('#btnEditar').prop('disabled', true);
        $('#btnExcluir').prop('disabled', true);
    },

    resetForms: function () {
        console.log('🧹 Iniciando limpeza do formulário...');

        // 1. Limpar Envolvidos (Arrays e Chips)
        try {
            if (window.envolvidosChips) {
                if (window.envolvidosChips.vitimas && Array.isArray(window.envolvidosChips.vitimas)) window.envolvidosChips.vitimas.length = 0;
                if (window.envolvidosChips.autores && Array.isArray(window.envolvidosChips.autores)) window.envolvidosChips.autores.length = 0;
                if (window.envolvidosChips.testemunhas && Array.isArray(window.envolvidosChips.testemunhas)) window.envolvidosChips.testemunhas.length = 0;
                if (window.envolvidosChips.condutores && Array.isArray(window.envolvidosChips.condutores)) window.envolvidosChips.condutores.length = 0;
                if (window.envolvidosChips.outros && Array.isArray(window.envolvidosChips.outros)) window.envolvidosChips.outros.length = 0;
            }

            // Limpar visualmente os containers
            ['chipsVitimas', 'chipsAutores', 'chipsTestemunhas', 'chipsCondutores', 'chipsOutros'].forEach(id => {
                const el = document.getElementById(id);
                if (el) el.innerHTML = '';
            });

            // Limpar campos específicos do condutor/outro
            $('#inputCondutor').val('');
            $('#inputOutro').val('');
            // ✅ FIX: Limpar IDs ocultos para evitar "vazamento" entre registros
            $('#condutor_id').val('');

            // Limpar envolvidos internos do app
            this.envolvidos = { vitimas: [], autores: [], testemunhas: [], condutores: [], outros: [] };
            this.vinculos = { vitimas: [], autores: [], testemunhas: [], condutores: [], outros: [] };

            this.atualizarChips('vitimas');
            this.atualizarChips('autores');
            this.atualizarChips('testemunhas');
            this.atualizarChips('condutores');
            this.atualizarChips('outros');

        } catch (e) {
            console.error('Erro ao limpar envolvidos:', e);
        }

        // ✅ FIX: zerar o texto do BOE importado do registro anterior. Sem isso, ao abrir
        // outro procedimento sem reimportar o BOE, o Gerador de Prompts/Copilot enviava o
        // histórico do procedimento ANTIGO (vazamento de dados entre ocorrências).
        try {
            if (window.OcorrenciasApp) {
                window.OcorrenciasApp.textoBoeImportado = '';
                window.OcorrenciasApp.textoBoeImportadoBoe = '';
            }
        } catch (e) {
            console.error('Erro ao limpar texto do BOE importado:', e);
        }

        // 2. Limpar Formulários Padrão
        try {
            const fInicio = $('#formInicio')[0];
            if (fInicio && typeof fInicio.reset === 'function') fInicio.reset();

            const fDocs = $('#formDocumentos')[0];
            if (fDocs && typeof fDocs.reset === 'function') fDocs.reset();

            // Força bruta para limpar Dados Complementares (garantia extra)
            $('#formDocumentos input, #formDocumentos select, #formDocumentos textarea').val('');

            // Limpa explicitamente campos críticos que podem ter máscaras ou plugins
            $('#inputDataFato').val('');
            $('#inputDataInstauracao').val('');
            $('#inputHoraFato').val('');
            $('#inputStatus').val('');
            $('#inputPrioridade').val('');
            $('#inputApreensao').val(''); // Textarea dentro do formDocumentos

        } catch (e) {
            console.error('Erro ao resetar formulários HTML:', e);
        }

        // 3. Resetar Data Principal (APFD | IP)
        try {
            // Limpa explicitamente antes de preencher
            $('#inputData').val('').trigger('input');

            // Preenche com a data atual
            this.preencherDataAtual();

            console.log('✅ Data atual redefinida com sucesso.');
        } catch (e) {
            console.error('Erro ao redefinir data atual:', e);
            // Fallback de emergência
            const hoje = new Date().toLocaleDateString('pt-BR');
            $('#inputData').val(hoje);
        }

        if (window.TarefasAndamento && typeof window.TarefasAndamento.limpar === 'function') {
            window.TarefasAndamento.limpar();
        }

        console.log('✨ Limpeza concluída.');
    },

    validarCamposObrigatorios: function () {
        const required = [
            { sel: '#inputData', label: 'Data' },
            { sel: '#inputDelegado', label: 'Delegado' },
            { sel: '#inputDelegacia', label: 'Delegacia' },
            { sel: '#inputBOE', label: 'BOE' },
            { sel: '#inputIncidenciaPenal', label: 'Incidência Penal' }
        ];
        const missing = required.filter(r => !$(r.sel).val());
        if (missing.length) {
            const nomes = missing.map(m => m.label).join(', ');
            const msg = `Preencha: ${nomes}`;
            this.mostrarErro(msg);
            missing.forEach(r => this.realcarCampoInvalido(r.sel, `Informe ${r.label}`));
            return false;
        }
        return true;
    },

    preencherDatasAutomaticamente: function (data) {
        if (!data || data.length !== 10) return; // ✅ VALIDAR DATA COMPLETA

        let dataObj;
        if (data) {
            const partes = data.split('/');
            if (partes.length === 3 && partes[0] && partes[1] && partes[2]) {
                const dia = parseInt(partes[0]), mes = parseInt(partes[1]), ano = parseInt(partes[2]);
                if (!isNaN(dia) && !isNaN(mes) && !isNaN(ano)) {
                    dataObj = new Date(ano, mes - 1, dia);
                }
            }
            if (!dataObj || isNaN(dataObj.getTime())) {
                dataObj = new Date();
                $('#inputData').val(dataInput);
            }
        } else {
            dataObj = new Date();
        }
        const dataCompleta = dataObj.toLocaleDateString('pt-BR', {
            day: 'numeric', month: 'long', year: 'numeric'
        });
        $('#inputDataComp').val(dataCompleta);
        const diasExtenso = ["", "Um", "Dois", "Três", "Quatro", "Cinco", "Seis", "Sete", "Oito", "Nove", "Dez",
            "Onze", "Doze", "Treze", "Quatorze", "Quinze", "Dezesseis", "Dezessete", "Dezoito", "Dezenove", "Vinte",
            "Vinte e Um", "Vinte e Dois", "Vinte e Três", "Vinte e Quatro", "Vinte e Cinco", "Vinte e Seis", "Vinte e Sete",
            "Vinte e Oito", "Vinte e Nove", "Trinta", "Trinta e Um"];
        const anosExtenso = {
            2025: "Dois Mil Vinte e Cinco",
            2024: "Dois Mil Vinte e Quatro",
            2023: "Dois Mil Vinte e Três"
        };
        const dia = dataObj.getDate();
        const mes = dataObj.toLocaleDateString('pt-BR', { month: 'long' });
        const ano = dataObj.getFullYear();
        const diaPorExtenso = diasExtenso[dia];
        const anoPorExtenso = anosExtenso[ano] || ano;
        const dataExtenso = `${diaPorExtenso} dias do mês de ${mes.charAt(0).toUpperCase() + mes.slice(1)} do ano de ${anoPorExtenso} (${dataObj.toLocaleDateString('pt-BR')})`;
        $('#inputDataExt').val(dataExtenso);
    },

    preencherDataAtual: function () {
        $('#inputData').val(new Date().toLocaleDateString('pt-BR'));
        this.preencherDatasAutomaticamente($('#inputData').val());
    },

    realcarCampoInvalido: function (selector, mensagem) {
        const el = $(selector);
        if (!el.length) return;
        el.addClass('is-invalid');
        if (mensagem) el.attr('title', mensagem);
        el.off('input._val').on('input._val', function () {
            $(this).removeClass('is-invalid').removeAttr('title');
        });
        const node = el.get(0);
        if (node && node.scrollIntoView) node.scrollIntoView({ behavior: 'smooth', block: 'center' });
        el.focus();
    },

    // Global Modal Helpers removidos. Agora residentes exclusivamente em public/js/core.js
    // MAS expostos como proxy para retrocompatibilidade no OcorrenciasApp para evitar silent errors
    mostrarErro: function(mensagem) {
        if (typeof window.mostrarErro === 'function') {
            window.mostrarErro(mensagem);
        } else {
            console.error(mensagem);
            alert(mensagem);
        }
    },
    
    mostrarSucesso: function(mensagem) {
        if (typeof window.mostrarSucesso === 'function') {
            window.mostrarSucesso(mensagem);
        } else {
            console.log(mensagem);
            alert(mensagem);
        }
    }
};

// Inicializa a aplicação quando o documento estiver pronto
$(document).ready(function () {
    OcorrenciasApp.init();

    // ✅ FIX: Garantir que a barra de rolagem seja restaurada após fechar modais
    $(document).on('hidden.bs.modal', '.modal', function () {
        const modalId = $(this).attr('id');

        // Remove a classe modal-open se não houver outros modais abertos
        if ($('.modal:visible').length === 0) {
            $('body').removeClass('modal-open').css({
                'overflow': 'auto',
                'overflow-y': 'auto',
                'padding-right': '0'
            });
        }
    });

    // ✅ FIX: Garantir que a rolagem funcione mesmo quando modais são abertos
    $(document).on('shown.bs.modal', '.modal', function () {
        $('body').css('overflow-y', 'auto');
    });

    // ==========================================
    // Lógica do Gerador de Prompts (Depoimentos)
    // ==========================================
    
    // Ação do botão 📋 no chip (btn-prompt-chip)
    $(document).on('click', '.btn-prompt-chip', function(e) {
        e.preventDefault();
        e.stopPropagation(); // Previne editar o chip
        
        let $chip = $(this).closest('.chip-envolvido');
        let nome = $chip.find('span').first().text().trim(); // Pega apenas o nome
        let tipoPlural = $(this).data('tipo');
        
        // Mapear plural para papel único
        let tipoMap = {
            'vitimas': 'VITIMA',
            'autores': 'AUTOR',
            'testemunhas': 'TESTEMUNHA',
            'condutores': 'CONDUTOR',
            'outros': 'OUTRO'
        };
        let papel = tipoMap[tipoPlural] || 'OUTRO';

        let boe = $('#inputBOE').val();
        let boePM = $('#inputBOEPM').val();
        
        let numeroBo = boe || boePM;

        if(!numeroBo) {
            OcorrenciasApp.mostrarErro("Você precisa importar um BOE ou BO PM primeiro.");
            return;
        }

        // 1. Mostrar estado de carregamento e atualizar cabeçalho do modal (modo chip individual)
        $('#modalPromptGeneratorLabel').html('<i class="bi bi-magic me-2"></i>Gerador de Prompt e Roteiro de Perguntas (IA)');
        $('#promptModalLabelEscopo').text('Envolvido Selecionado:');
        $('#promptModalNomePessoa').text(nome);
        $('#promptModalPapelPessoa').text(papel);
        $('#blocoSelectTipoPrompt').show();
        $('#wrapperTextareaPrompt').show();
        $('#btnTogglePromptTecnico').hide();
        $('#labelTextareaPrompt').html('<i class="bi bi-card-text me-2 text-success"></i>3. Prompt Gerado (Pronto para copiar):');
        $('#btnAtualizarPromptManual').show();
        $('#btnCopiarPrompt').show();
        $('#btnExecutarPromptIA').html('<i class="bi bi-robot me-1"></i> Gerar com Nossa IA');
        $('#tituloResultadoIA').html('<i class="bi bi-clipboard2-check-fill me-1"></i>Resultado Gerado pela Inteligência Artificial');
        $('#selectTipoPrompt').html('<option value="">Carregando prompts...</option>').prop('disabled', true);
        $('#textareaPromptGerado').val('Aguarde, analisando acervo e gerando prompt...');
        $('#badgeTipoCrimePrompt').text('Analisando...');
        $('#avisoHistoricoFaltando').hide();
        $('#btnCopiarPrompt').prop('disabled', true);
        $('#btnExecutarPromptIA').prop('disabled', true);
        $('#containerRespostaIA').hide();
        $('#boxRespostaIA').empty();
        $('#btnCopiarRespostaIA').hide();

        // Reinicia as fontes a cada abertura: BOE ligado e NENHUMA oitiva marcada.
        // Sem isso, checkboxes de um envolvido/BOE anterior ficavam no modal e eram reaproveitados.
        $('#chkPromptIncluirBoe').prop('checked', true);
        $('#chkPromptIncluirEnvolvidos').prop('checked', true);
        $('#containerOitivasDisponiveis').html('<small class="text-muted italic"><i class="bi bi-info-circle"></i> Carregando oitivas realizadas...</small>');

        // Armazena dados atuais pra requisições de change/regeneration
        $('#modalPromptGenerator').data('current-boe', numeroBo)
                                 .data('current-nome', nome)
                                 .data('current-papel', papel)
                                 .data('auto-marcar-oitivas', false);

        $('#modalPromptGenerator').modal('show');

        // 2. Chamar a API
        gerarPromptApi(numeroBo, nome, papel, null);
    });

    // ==========================================
    // Painel Executivo Dedicado: Auditoria Técnica do Procedimento
    // ==========================================
    let audRequestSeq = 0;

    function coletarOitivasLocaisFormulario() {
        const oitivasLocais = [];
        if (typeof OcorrenciasApp !== 'undefined' && OcorrenciasApp.envolvidos && OcorrenciasApp.vinculos) {
            ['condutores', 'vitimas', 'autores', 'testemunhas', 'outros'].forEach(tipoArr => {
                const nomes = OcorrenciasApp.envolvidos[tipoArr] || [];
                const vincs = OcorrenciasApp.vinculos[tipoArr] || [];
                nomes.forEach((nomeEnv, idx) => {
                    const v = vincs[idx];
                    const pId = v ? (v.pessoa_id || 0) : 0;
                    const pPapelMap = { 'condutores': 'CONDUTOR', 'vitimas': 'VITIMA', 'autores': 'AUTOR', 'testemunhas': 'TESTEMUNHA', 'outros': 'OUTRO' };
                    const pPapel = pPapelMap[tipoArr] || 'ENVOLVIDO';
                    const chave = `${pId}_${pPapel}`;
                    let textoOitivaLocal = (v && v.detalhes && v.detalhes.interrogatorio) ? v.detalhes.interrogatorio : '';
                    if (v && (v.tem_oitiva || textoOitivaLocal)) {
                        oitivasLocais.push({ chave, pessoa_id: pId, nome: nomeEnv, papel: pPapel, texto: textoOitivaLocal });
                    }
                });
            });
        }
        return oitivasLocais;
    }

    function atualizarPillsEscopoAuditoria() {
        const incBoe = $('#chkAudIncluirBoe').is(':checked');
        const incEnv = $('#chkAudIncluirEnvolvidos').is(':checked');
        const totalOit = $('#audContainerOitivas .chk-aud-oitiva').length;
        const marcadasOit = $('#audContainerOitivas .chk-aud-oitiva:checked').length;

        $('#audPillBoe').toggleClass('active', incBoe);
        $('#audPillEnvolvidos').toggleClass('active', incEnv);
        $('#audPillOitivas').toggleClass('active', marcadasOit > 0);
        $('#audCountOitivas').text(totalOit === 0 ? '0 Oitivas gravadas' : `${marcadasOit} de ${totalOit} Oitiva(s)`);
    }

    function mostrarEstadoProntoAuditoria() {
        $('#audViewportParecer').html(`
            <div class="card border-0 shadow-sm p-4 text-center my-3" style="border-radius: 10px;">
                <div class="mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 52px; height: 52px; border-radius: 12px; background: #eff6ff; color: #1d4ed8; font-size: 1.5rem;">
                    <i class="bi bi-shield-check"></i>
                </div>
                <h6 class="fw-bold text-dark mb-1">Acervo Pronto para Auditoria Técnica</h6>
                <p class="text-muted small mb-3 mx-auto" style="max-width: 520px;">
                    Verifique a base selecionada na barra superior (ou clique em <strong>Ajustar Fontes</strong> para filtrar oitivas específicas) e inicie a revisão quando desejar.
                </p>
                <div>
                    <button type="button" class="btn btn-primary fw-semibold px-4 py-2 shadow-sm btn-aud-iniciar-centro" style="background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 100%); border: none; border-radius: 8px;">
                        <i class="bi bi-play-fill me-1"></i>Iniciar Auditoria dos Autos
                    </button>
                </div>
            </div>
        `);
    }

    function mostrarLoadingAuditoria(subtexto) {
        $('#audViewportParecer').html(`
            <div class="card border-0 shadow-sm p-4 text-center my-3" style="border-radius: 10px;">
                <div class="mb-3">
                    <span class="spinner-border text-primary" style="width: 2rem; height: 2rem;" role="status"></span>
                </div>
                <h6 class="fw-bold text-dark mb-1">Elaborando Parecer Técnico de Fechamento</h6>
                <p class="text-muted small mb-3">${subtexto || 'Cruzando histórico da ocorrência, partes qualificadas e termos de oitiva colhidos...'}</p>
                <div class="d-flex justify-content-center flex-wrap gap-3">
                    <span class="aud-step-dot"><i class="bi bi-file-earmark-check text-primary"></i> Exame do BOE</span>
                    <span class="aud-step-dot"><i class="bi bi-diagram-3 text-primary"></i> Confronto de Oitivas</span>
                    <span class="aud-step-dot"><i class="bi bi-clipboard2-pulse text-primary"></i> Diligências & Materialidade</span>
                </div>
            </div>
        `);
    }

    function renderizarParecerAuditoriaHtml(texto) {
        const limpo = (texto || '').trim();
        if (!limpo) return '<div class="alert alert-warning mb-0">Nenhum conteúdo retornado.</div>';

        // Divide pelas seções "### ..."
        const partes = limpo.split(/^###\s+/m).map(s => s.trim()).filter(Boolean);
        if (partes.length <= 1 && !/^###\s+/m.test(limpo)) {
            return `<div class="aud-section-card">${formatarRespostaIaHtml(limpo)}</div>`;
        }

        const metaSecoes = [
            { match: /PESSOAS|OUVIDAS/i, icon: 'bi-person-lines-fill', tone: '', color: '#2563eb' },
            { match: /CONTRADI|ABERTO/i, icon: 'bi-intersect', tone: 'tone-amber', color: '#d97706' },
            { match: /DILIG|PER[IÍ]CIA|DOCUMENTO/i, icon: 'bi-clipboard2-pulse', tone: 'tone-indigo', color: '#4f46e5' },
            { match: /MATERIALIDADE|AUTORIA|BRECHA/i, icon: 'bi-shield-exclamation', tone: 'tone-crimson', color: '#dc2626' },
            { match: /VEREDITO|PRONTID|PRIORIT/i, icon: 'bi-patch-check-fill', tone: 'tone-verdict', color: '#059669' }
        ];

        let html = '';
        partes.forEach((bloco, idx) => {
            const linhas = bloco.split('\n');
            const tituloRaw = (linhas.shift() || '').replace(/\*\*/g, '').trim();
            const corpoLinhas = linhas.map(l => l.trim()).filter(Boolean);

            // Se for texto introdutório antes do primeiro ###, ignora se for curto ou mostra discreto
            if (idx === 0 && !/^\d+\./.test(tituloRaw) && partes.length > 2 && corpoLinhas.length === 0) {
                return;
            }

            let cfg = metaSecoes.find(m => m.match.test(tituloRaw)) || { icon: 'bi-card-checklist', tone: '', color: '#2563eb' };
            const escTitulo = $('<div>').text(tituloRaw).html();

            let corpoHtml = '';
            corpoLinhas.forEach(linha => {
                let esc = $('<div>').text(linha.replace(/^[-•*]\s*/, '')).html();
                esc = esc.replace(/\*\*(.+?)\*\*/g, '<strong class="text-dark">$1</strong>');
                if (/^[-•*]/.test(linha)) {
                    corpoHtml += `<div class="aud-bullet">${esc}</div>`;
                } else {
                    corpoHtml += `<p class="mb-2 small text-dark" style="font-size:0.9rem; line-height:1.55;">${esc}</p>`;
                }
            });

            if (!corpoHtml) {
                corpoHtml = '<div class="text-muted small">Sem observações adicionais.</div>';
            }

            html += `
                <div class="aud-section-card ${cfg.tone}">
                    <div class="aud-section-title">
                        <i class="bi ${cfg.icon}" style="color: ${cfg.color}; font-size: 1rem;"></i>
                        <span>${escTitulo}</span>
                    </div>
                    <div>${corpoHtml}</div>
                </div>
            `;
        });

        return html || `<div class="aud-section-card">${formatarRespostaIaHtml(limpo)}</div>`;
    }

    function carregarEExecutarAuditoria(numeroBo, preservarSelecaoOitivas, dispararAnaliseIA) {
        const seq = ++audRequestSeq;
        const incluirBoe = $('#chkAudIncluirBoe').is(':checked');
        const incluirEnv = $('#chkAudIncluirEnvolvidos').is(':checked');

        const chks = $('#audContainerOitivas .chk-aud-oitiva');
        const oitivasSelecionadas = [];
        if (preservarSelecaoOitivas && chks.length > 0) {
            chks.filter(':checked').each(function() { oitivasSelecionadas.push($(this).val()); });
        }

        $('#btnAudReanalisar').prop('disabled', true);
        if (dispararAnaliseIA) {
            $('#btnAudCopiarParecer, #btnAudImprimirParecer').hide();
            $('#btnAudReanalisar').show().html('<span class="spinner-border spinner-border-sm me-1"></span>Auditando...');
            mostrarLoadingAuditoria('Compilando peças do procedimento e iniciando revisão técnica...');
        }

        $.ajax({
            url: '/prompt/gerar',
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            data: {
                boe: numeroBo,
                nome: 'PROCEDIMENTO COMPLETO',
                papel: 'PROCEDIMENTO',
                tipo_prompt: 'roteiro_perguntas',
                incluir_boe: incluirBoe ? 1 : 0,
                incluir_envolvidos: incluirEnv ? 1 : 0,
                oitivas_ids: JSON.stringify(oitivasSelecionadas),
                texto_boe_raw: (window.OcorrenciasApp && window.OcorrenciasApp.textoBoeImportado) ? window.OcorrenciasApp.textoBoeImportado : '',
                texto_boe_raw_boe: (window.OcorrenciasApp && window.OcorrenciasApp.textoBoeImportadoBoe) ? window.OcorrenciasApp.textoBoeImportadoBoe : '',
                oitivas_locais: JSON.stringify(coletarOitivasLocaisFormulario())
            },
            success: function(resp) {
                if (seq !== audRequestSeq) return;
                if (!resp.success) {
                    $('#btnAudReanalisar').prop('disabled', false);
                    $('#audViewportParecer').html(`<div class="alert alert-danger mb-0">${resp.message || 'Falha ao montar dados da auditoria.'}</div>`);
                    return;
                }

                // Na primeira abertura, se houver oitivas e ainda não tínhamos renderizado os chips, marca todas e refaz a compilação 1 vez antes de chamar a IA
                const listaOit = Array.isArray(resp.oitivas_disponiveis) ? resp.oitivas_disponiveis : [];
                if (!preservarSelecaoOitivas) {
                    if (listaOit.length === 0) {
                        $('#audContainerOitivas').html('<small class="text-muted">Nenhuma oitiva gravada neste procedimento até o momento.</small>');
                    } else {
                        let htmlChips = '';
                        listaOit.forEach(o => {
                            const idChk = 'aud_oit_' + String(o.chave).replace(/[^A-Za-z0-9_-]/g, '_');
                            htmlChips += `
                                <label class="aud-oitiva-chip" for="${idChk}">
                                    <input class="form-check-input mt-0 chk-aud-oitiva aud-fonte-trigger" type="checkbox" id="${idChk}" value="${o.chave}" checked>
                                    <span class="fw-semibold text-dark">${$('<div>').text(o.nome).html()}</span>
                                    <span class="badge bg-secondary-subtle text-secondary-emphasis">${$('<div>').text(o.papel).html()}</span>
                                </label>
                            `;
                        });
                        $('#audContainerOitivas').html(htmlChips);
                    }
                    atualizarPillsEscopoAuditoria();

                    if (listaOit.length > 0) {
                        carregarEExecutarAuditoria(numeroBo, true, dispararAnaliseIA);
                        return;
                    }
                } else {
                    atualizarPillsEscopoAuditoria();
                }

                $('#textareaAudPromptRaw').val(resp.prompt);

                if (!dispararAnaliseIA) {
                    $('#btnAudReanalisar').prop('disabled', false);
                    return;
                }

                mostrarLoadingAuditoria('Analisando autos, cruzando depoimentos e verificando diligências pendentes...');
                $('#btnAudReanalisar').html('<span class="spinner-border spinner-border-sm me-1"></span>Auditando...');

                $.ajax({
                    url: '/prompt/executar-ia',
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                    timeout: 110000,
                    data: { prompt: resp.prompt },
                    success: function(iaResp) {
                        if (seq !== audRequestSeq) return;
                        $('#btnAudReanalisar').prop('disabled', false).html('<i class="bi bi-arrow-clockwise me-1"></i>Reanalisar Autos');
                        if (iaResp.success && iaResp.resposta) {
                            $('#audViewportParecer').data('parecer-puro', iaResp.resposta).html(renderizarParecerAuditoriaHtml(iaResp.resposta));
                            $('#btnAudCopiarParecer, #btnAudImprimirParecer').show();
                            const agora = new Date().toLocaleTimeString('pt-BR', { hour: '2-digit', minute: '2-digit' });
                            $('#audTimestampStatus').html(`<i class="bi bi-check2-all text-success me-1"></i>Parecer atualizado às ${agora}`);
                        } else {
                            $('#audViewportParecer').html(`<div class="alert alert-danger mb-0"><i class="bi bi-exclamation-triangle me-2"></i>${iaResp.message || 'Não foi possível concluir a análise.'}</div>`);
                        }
                    },
                    error: function(xhr) {
                        if (seq !== audRequestSeq) return;
                        $('#btnAudReanalisar').prop('disabled', false).html('<i class="bi bi-arrow-clockwise me-1"></i>Reanalisar Autos');
                        let msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Falha temporária ao comunicar com o motor de análise.';
                        $('#audViewportParecer').html(`<div class="alert alert-danger mb-0"><i class="bi bi-exclamation-triangle me-2"></i>${msg}</div>`);
                    }
                });
            },
            error: function(xhr) {
                if (seq !== audRequestSeq) return;
                $('#btnAudReanalisar').prop('disabled', false);
                let msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Erro ao carregar dados do procedimento.';
                $('#audViewportParecer').html(`<div class="alert alert-danger mb-0">${msg}</div>`);
            }
        });
    }

    $(document).on('click', '#btnAuditoriaProcedimento', function(e) {
        e.preventDefault();

        const boe = ($('#inputBOE').val() || '').trim();
        const boePM = ($('#inputBOEPM').val() || '').trim();
        const numeroBo = boe || boePM;

        if (!numeroBo) {
            OcorrenciasApp.mostrarErro("Você precisa importar um BOE ou BO PM primeiro.");
            return;
        }

        const ipNum = ($('#inputIP').val() || '').trim();
        const delegacia = ($('#inputDelegacia').val() || '').trim();
        const partesSub = [`BOE ${numeroBo}`];
        if (ipNum && ipNum !== '0000.0000.000000-00') partesSub.push(`IP ${ipNum}`);
        if (delegacia) partesSub.push(delegacia);

        $('#audModalSubtitulo').text(partesSub.join('  •  '));
        $('#chkAudIncluirBoe').prop('checked', true);
        $('#chkAudIncluirEnvolvidos').prop('checked', true);
        $('#audContainerOitivas').html('<small class="text-muted">Carregando...</small>');
        $('#drawerFontesAuditoria, #drawerPromptAuditoria').hide();
        $('#btnAudCopiarParecer, #btnAudImprimirParecer, #btnAudReanalisar').hide();
        $('#audTimestampStatus').html('<i class="bi bi-shield-lock me-1"></i>Uso interno — Polícia Judiciária');
        $('#audViewportParecer').removeData('parecer-puro');
        mostrarEstadoProntoAuditoria();
        $('#modalAuditoriaProcedimento').data('current-boe', numeroBo).modal('show');

        carregarEExecutarAuditoria(numeroBo, false, false);
    });

    $(document).on('click', '.btn-aud-iniciar-centro', function() {
        const boe = $('#modalAuditoriaProcedimento').data('current-boe');
        if (boe) carregarEExecutarAuditoria(boe, true, true);
    });

    $(document).on('click', '#btnToggleFontesAuditoria', function() {
        $('#drawerPromptAuditoria').hide();
        $('#drawerFontesAuditoria').slideToggle(150);
    });

    $(document).on('click', '#btnTogglePromptAuditoria', function() {
        $('#drawerFontesAuditoria').hide();
        $('#drawerPromptAuditoria').slideToggle(150);
    });

    $(document).on('change', '.aud-fonte-trigger', function() {
        const boe = $('#modalAuditoriaProcedimento').data('current-boe');
        if (boe) carregarEExecutarAuditoria(boe, true, false);
    });

    $(document).on('click', '#btnAudMarcarTodasOitivas', function() {
        const chks = $('#audContainerOitivas .chk-aud-oitiva');
        if (!chks.length) return;
        const algumDesmarcado = chks.filter(':not(:checked)').length > 0;
        chks.prop('checked', algumDesmarcado);
        const boe = $('#modalAuditoriaProcedimento').data('current-boe');
        if (boe) carregarEExecutarAuditoria(boe, true, false);
    });

    $(document).on('click', '#btnAudReanalisar', function() {
        const boe = $('#modalAuditoriaProcedimento').data('current-boe');
        if (boe) carregarEExecutarAuditoria(boe, true, true);
    });

    $(document).on('click', '#btnAudCopiarParecer', function() {
        const texto = $('#audViewportParecer').data('parecer-puro') || $('#audViewportParecer').text();
        if (!texto) return;
        const $btn = $(this);
        navigator.clipboard.writeText(texto).then(() => {
            $btn.html('<i class="bi bi-check-lg me-1"></i>Copiado!');
            setTimeout(() => $btn.html('<i class="bi bi-clipboard-check me-1"></i>Copiar Parecer'), 2200);
        });
    });

    $(document).on('click', '#btnAudCopiarPromptRaw', function() {
        const texto = $('#textareaAudPromptRaw').val();
        if (!texto) return;
        const $btn = $(this);
        navigator.clipboard.writeText(texto).then(() => {
            $btn.html('<i class="bi bi-check-lg me-1"></i>Copiado!');
            setTimeout(() => $btn.html('<i class="bi bi-clipboard me-1"></i>Copiar Prompt'), 2200);
        });
    });

    $(document).on('click', '#btnAudImprimirParecer', function() {
        const subtitulo = $('#audModalSubtitulo').text();
        const htmlCards = $('#audViewportParecer').html();
        const win = window.open('', '_blank', 'width=900,height=750');
        if (!win) return;
        win.document.write(`<!DOCTYPE html><html lang="pt-BR"><head><meta charset="utf-8"><title>Parecer de Auditoria — ${subtitulo}</title>
            <style>
                body { font-family: 'Segoe UI', Arial, sans-serif; color: #0f172a; margin: 28px; }
                .hdr { border-bottom: 2px solid #1e3a8a; padding-bottom: 10px; margin-bottom: 18px; }
                .hdr h2 { margin: 0; font-size: 17px; color: #0f172a; text-transform: uppercase; }
                .hdr div { font-size: 12px; color: #475569; margin-top: 4px; }
                .aud-section-card { border: 1px solid #cbd5e1; border-left: 4px solid #1e3a8a; border-radius: 6px; padding: 12px 15px; margin-bottom: 12px; page-break-inside: avoid; }
                .aud-section-title { font-weight: 700; font-size: 12.5px; text-transform: uppercase; margin-bottom: 8px; color: #0f172a; }
                .aud-bullet { padding-left: 12px; margin-bottom: 5px; font-size: 13px; line-height: 1.5; position: relative; }
                .aud-bullet::before { content: "•"; position: absolute; left: 0; color: #334155; }
            </style></head><body>
            <div class="hdr"><h2>Auditoria Técnica de Fechamento do Procedimento</h2><div>${subtitulo} — Gerado em ${new Date().toLocaleString('pt-BR')}</div></div>
            ${htmlCards}
            <script>window.onload = function(){ window.print(); };<\/script></body></html>`);
        win.document.close();
    });

    // Quando o usuário alterna fontes de informação ou tipo de prompt
    $(document).on('change', '#selectTipoPrompt, #chkPromptIncluirBoe, #chkPromptIncluirEnvolvidos, .chk-oitiva-fonte', function() {
        dispararRegeracaoPrompt();
    });

    // Marcar / Desmarcar todas as oitivas
    $(document).on('click', '#btnPromptMarcarTodasOitivas', function() {
        const checkboxes = $('.chk-oitiva-fonte');
        if (checkboxes.length === 0) return;
        const algumDesmarcado = checkboxes.filter(':not(:checked)').length > 0;
        checkboxes.prop('checked', algumDesmarcado);
        dispararRegeracaoPrompt();
    });

    // Botão de Regerar Manual
    $(document).on('click', '#btnAtualizarPromptManual', function() {
        dispararRegeracaoPrompt();
    });

    function dispararRegeracaoPrompt() {
        let boe = $('#modalPromptGenerator').data('current-boe');
        let nome = $('#modalPromptGenerator').data('current-nome');
        let papel = $('#modalPromptGenerator').data('current-papel');
        let tipoSelecionado = $('#selectTipoPrompt').val();

        $('#textareaPromptGerado').val('Atualizando prompt com as fontes selecionadas...');
        $('#btnCopiarPrompt').prop('disabled', true);
        $('#btnExecutarPromptIA').prop('disabled', true);
        $('#containerRespostaIA').hide();
        $('#boxRespostaIA').empty();
        $('#btnCopiarRespostaIA').hide();

        gerarPromptApi(boe, nome, papel, tipoSelecionado);
    }

    // Função para chamar o endpoint
    let promptRequestSeq = 0;
    function gerarPromptApi(boe, nome, papel, tipoPrompt) {
        const meuSeq = ++promptRequestSeq; // descarta respostas antigas que cheguem fora de ordem
        const incluirBoe = $('#chkPromptIncluirBoe').is(':checked');

        // Lista EXPLICITA de oitivas marcadas. Vai como JSON string porque o jQuery descarta
        // array vazio na serializacao do $.ajax: "desmarquei todas" chegaria como campo ausente
        // e o backend nao conseguiria distinguir de "ainda nao renderizou os checkboxes".
        // Campo ausente = todas (compatibilidade); "[]" = nenhuma marcada.
        const checkboxesRenderizados = $('#containerOitivasDisponiveis').find('.chk-oitiva-fonte').length > 0;
        const oitivasSelecionadas = [];
        if (checkboxesRenderizados) {
            $('.chk-oitiva-fonte:checked').each(function() {
                oitivasSelecionadas.push($(this).val());
            });
        }

        // 🎯 Coletar oitivas já preenchidas localmente no formulário (caso ainda não salvas no BD)
        const oitivasLocais = [];
        if (typeof OcorrenciasApp !== 'undefined' && OcorrenciasApp.envolvidos && OcorrenciasApp.vinculos) {
            ['condutores', 'vitimas', 'autores', 'testemunhas', 'outros'].forEach(tipoArr => {
                const nomes = OcorrenciasApp.envolvidos[tipoArr] || [];
                const vincs = OcorrenciasApp.vinculos[tipoArr] || [];
                nomes.forEach((nomeEnv, idx) => {
                    const v = vincs[idx];
                    const pId = v ? (v.pessoa_id || 0) : 0;
                    const pPapelMap = { 'condutores': 'CONDUTOR', 'vitimas': 'VITIMA', 'autores': 'AUTOR', 'testemunhas': 'TESTEMUNHA', 'outros': 'OUTRO' };
                    const pPapel = pPapelMap[tipoArr] || 'ENVOLVIDO';
                    const chave = `${pId}_${pPapel}`;

                    // Verificar se tem texto no editor/cache local
                    let textoOitivaLocal = '';
                    if (v && v.detalhes && v.detalhes.interrogatorio) {
                        textoOitivaLocal = v.detalhes.interrogatorio;
                    }
                    
                    if (v && (v.tem_oitiva || textoOitivaLocal)) {
                        oitivasLocais.push({
                            chave: chave,
                            pessoa_id: pId,
                            nome: nomeEnv,
                            papel: pPapel,
                            texto: textoOitivaLocal
                        });
                    }
                });
            });
        }

        $.ajax({
            url: '/prompt/gerar',
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            data: {
                boe: boe,
                nome: nome,
                papel: papel,
                tipo_prompt: tipoPrompt,
                incluir_boe: incluirBoe ? 1 : 0,
                // Lista de envolvidos vinculados (chips): fonte opcional, ligada por padrao.
                incluir_envolvidos: $('#chkPromptIncluirEnvolvidos').is(':checked') ? 1 : 0,
                // SEMPRE explicito: a IA so cruza o que esta marcado. Na abertura do modal
                // (checkboxes ainda nao renderizados) vai "[]" = somente o BOE.
                oitivas_ids: JSON.stringify(oitivasSelecionadas),
                texto_boe_raw: (window.OcorrenciasApp && window.OcorrenciasApp.textoBoeImportado)
                    ? window.OcorrenciasApp.textoBoeImportado : '',
                // BOE dono do texto acima: o backend descarta se não bater com o BOE do prompt.
                texto_boe_raw_boe: (window.OcorrenciasApp && window.OcorrenciasApp.textoBoeImportadoBoe)
                    ? window.OcorrenciasApp.textoBoeImportadoBoe : '',
                oitivas_locais: JSON.stringify(oitivasLocais)
            },
            success: function(resp) {
                if (meuSeq !== promptRequestSeq) return; // resposta obsoleta
                if(resp.success) {
                    $('#textareaPromptGerado').val(resp.prompt);
                    $('#btnCopiarPrompt').prop('disabled', false).html('<i class="bi bi-clipboard me-1"></i> Copiar Prompt').removeClass('btn-success btn-outline-primary').addClass('btn-primary');
                    $('#btnExecutarPromptIA').prop('disabled', false);
                    
                    if(!resp.tem_historico) {
                        $('#avisoHistoricoFaltando').show();
                    } else {
                        $('#avisoHistoricoFaltando').hide();
                    }

                    let badges = '';
                    if(resp.is_transito) badges += '<span class="badge bg-warning text-dark me-1">CRIME DE TRÂNSITO</span>';
                    if(resp.is_pm) badges += '<span class="badge bg-primary me-1">POLICIAL MILITAR</span>';
                    $('#badgeTipoCrimePrompt').html(badges);

                    // Atualizar lista visual de oitivas disponíveis (se retornada pelo servidor)
                    const autoMarcarTodas = Boolean($('#modalPromptGenerator').data('auto-marcar-oitivas'));
                    let dispararRegeracaoComTodas = false;

                    if (resp.oitivas_disponiveis && Array.isArray(resp.oitivas_disponiveis)) {
                        let htmlOitivas = '';
                        if (resp.oitivas_disponiveis.length === 0) {
                            htmlOitivas = '<small class="text-muted"><i class="bi bi-info-circle me-1"></i>Nenhuma oitiva gravada neste procedimento ainda.</small>';
                        } else {
                            resp.oitivas_disponiveis.forEach(o => {
                                const chave = o.chave;
                                // Padrao DESMARCADO nos chips; na Auditoria do Procedimento marca todas automaticamente na abertura.
                                const jaEstavaMarcado = $('#containerOitivasDisponiveis .chk-oitiva-fonte')
                                    .filter(function() { return this.value === String(chave); })
                                    .is(':checked');
                                const checkedAttr = (autoMarcarTodas || jaEstavaMarcado) ? 'checked' : '';
                                const idChk = 'chk_oitiva_' + String(chave).replace(/[^A-Za-z0-9_-]/g, '_');
                                htmlOitivas += `
                                    <div class="form-check form-check-inline mb-1 me-3">
                                        <input class="form-check-input chk-oitiva-fonte" type="checkbox" id="${idChk}" value="${chave}" ${checkedAttr}>
                                        <label class="form-check-label small fw-semibold" for="${idChk}">
                                            🟢 <strong>${o.nome}</strong> (${o.papel})
                                        </label>
                                    </div>
                                `;
                            });
                            if (autoMarcarTodas) {
                                dispararRegeracaoComTodas = true;
                            }
                        }
                        $('#containerOitivasDisponiveis').html(htmlOitivas);
                    }

                    if (autoMarcarTodas) {
                        $('#modalPromptGenerator').data('auto-marcar-oitivas', false);
                    }

                    // Povoar o seletor apenas se for a primeira carga ou se mudou o tipo
                    let options = '';
                    resp.templates_disponiveis.forEach(t => {
                        let selected = (t.id === resp.tipo_usado) ? 'selected' : '';
                        options += `<option value="${t.id}" ${selected}>${t.titulo}</option>`;
                    });
                    $('#selectTipoPrompt').html(options).prop('disabled', false);

                    if (dispararRegeracaoComTodas) {
                        dispararRegeracaoPrompt();
                    } else if ($('#modalPromptGenerator').data('auto-executar-ia')) {
                        $('#modalPromptGenerator').data('auto-executar-ia', false);
                        $('#btnExecutarPromptIA').trigger('click');
                    }
                } else {
                    $('#textareaPromptGerado').val("Erro retornado: " + resp.message);
                }
            },
            error: function(xhr) {
                if (meuSeq !== promptRequestSeq) return; // resposta obsoleta
                let msg = 'Erro desconhecido';
                if(xhr.responseJSON && xhr.responseJSON.message) msg = xhr.responseJSON.message;
                $('#textareaPromptGerado').val("ERRO AO GERAR: " + msg);
                $('#selectTipoPrompt').prop('disabled', false);
            }
        });
    }

    // Ação de copiar o texto
    $('#btnCopiarPrompt').on('click', function() {
        let textArea = document.getElementById('textareaPromptGerado');
        textArea.select();
        textArea.setSelectionRange(0, 99999); // Para mobile
        
        try {
            document.execCommand('copy');
            $(this).removeClass('btn-primary btn-outline-primary').addClass('btn-success').html('<i class="bi bi-check-lg"></i> Copiado!');
            setTimeout(() => {
                $(this).removeClass('btn-success').addClass('btn-primary').html('<i class="bi bi-clipboard me-1"></i> Copiar Prompt');
            }, 2500);
        } catch(err) {
            alert('Falha ao tentar copiar o texto.');
        }
    });

    function formatarRespostaIaHtml(texto) {
        const escapado = $('<div>').text(texto || '').html();
        return escapado
            .replace(/^---$/gm, '<hr class="my-2 border-secondary-subtle">')
            .replace(/^###\s+(.+)$/gm, '<h6 class="fw-bold text-primary mt-3 mb-1 border-bottom pb-1">$1</h6>')
            .replace(/^##\s+(.+)$/gm, '<h5 class="fw-bold text-dark mt-3 mb-2">$1</h5>')
            .replace(/^(\d+\.)\s+(.+)$/gm, '<div class="mt-2"><strong>$1</strong> $2</div>')
            .replace(/^-\s+(.+)$/gm, '<div class="ms-3 my-1"><i class="bi bi-dot text-primary"></i> $1</div>')
            .replace(/\*\*(.+?)\*\*/g, '<strong>$1</strong>')
            .replace(/\n/g, '<br>');
    }

    // Executa o prompt diretamente com a IA do sistema
    $(document).on('click', '#btnExecutarPromptIA', function() {
        const promptTexto = ($('#textareaPromptGerado').val() || '').trim();
        if (!promptTexto || promptTexto.length < 10) {
            alert('Aguarde o prompt ser montado antes de enviar para a IA.');
            return;
        }

        const $btn = $(this);
        const isAuditoria = $('#modalPromptGenerator').data('current-papel') === 'PROCEDIMENTO';
        const htmlOriginal = isAuditoria
            ? '<i class="bi bi-arrow-clockwise me-1"></i> Reanalisar Procedimento'
            : '<i class="bi bi-robot me-1"></i> Gerar com Nossa IA';

        $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span> Analisando...');
        $('#btnCopiarRespostaIA').hide();
        $('#containerRespostaIA').show();
        $('#boxRespostaIA').html('<div class="text-muted py-4 text-center"><span class="spinner-border spinner-border-sm text-success me-2"></span>Analisando autos e elaborando parecer técnico. Aguarde alguns segundos...</div>');

        $.ajax({
            url: '/prompt/executar-ia',
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            timeout: 110000,
            data: { prompt: promptTexto },
            success: function(resp) {
                $btn.prop('disabled', false).html(htmlOriginal);
                if (resp.success && resp.resposta) {
                    $('#boxRespostaIA').data('texto-puro', resp.resposta).html(formatarRespostaIaHtml(resp.resposta));
                    $('#btnCopiarRespostaIA').show();
                    const el = document.getElementById('containerRespostaIA');
                    if (el && el.scrollIntoView) el.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                } else {
                    $('#boxRespostaIA').html('<div class="text-danger"><i class="bi bi-exclamation-triangle me-1"></i>' + (resp.message || 'Erro ao gerar resposta.') + '</div>');
                }
            },
            error: function(xhr) {
                $btn.prop('disabled', false).html(htmlOriginal);
                let msg = 'Erro de comunicação com a IA.';
                if (xhr.responseJSON && xhr.responseJSON.message) msg = xhr.responseJSON.message;
                $('#boxRespostaIA').html('<div class="text-danger"><i class="bi bi-exclamation-triangle me-1"></i>' + msg + '</div>');
            }
        });
    });

    $(document).on('click', '#btnCopiarRespostaIA', function() {
        const texto = $('#boxRespostaIA').data('texto-puro') || $('#boxRespostaIA').text();
        if (!texto) return;
        const $btn = $(this);
        if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(texto).then(() => {
                $btn.html('<i class="bi bi-check-lg me-1"></i>Copiado!');
                setTimeout(() => $btn.html('<i class="bi bi-clipboard me-1"></i>Copiar Resposta'), 2500);
            });
        } else {
            const ta = document.createElement('textarea');
            ta.value = texto;
            document.body.appendChild(ta);
            ta.select();
            document.execCommand('copy');
            document.body.removeChild(ta);
            $btn.html('<i class="bi bi-check-lg me-1"></i>Copiado!');
            setTimeout(() => $btn.html('<i class="bi bi-clipboard me-1"></i>Copiar Resposta'), 2500);
        }
    });

});

