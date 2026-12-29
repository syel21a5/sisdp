/**
 * DocumentoService.js
 * Centraliza a lógica de geração de documentos (PDF/Editor) do SisDP.
 * Resolve o problema de URLs Longas (Erro 414) usando POST + Cache Session.
 */
const DocumentoService = {

    /**
     * ✅ CAMPOS QUE DEVEM SER CAIXA ALTA (Requisito Legal)
     */
    _camposUpperCase: ['nome', 'alcunha', 'mae', 'pai', 'profissao', 'naturalidade', 'estcivil', 'instrucao', 'endereco'],

    /**
     * 🎯 SALVA OITIVA: grava o texto da oitiva de um envolvido (pessoa + BOE)
     * no banco (apfd_pessoas_detalhes.interrogatorio).
     * Usado pelo botão "SALVAR OITIVA" dos editores de depoimento/interrogatório/declaração.
     * Se não tiver _pessoa_id, resolve pelo nome + BOE automaticamente.
     * @param {Object} dados - dadosParaImpressao do editor.
     * @param {string} conteudoHtml - HTML do editor.
     * @param {string} campoConteudoId - id do elemento que contém a oitiva digitada.
     */
    salvarOitiva: function (dados, conteudoHtml, campoConteudoId) {
        let pessoaId = dados._pessoa_id || '';
        const boe = dados._boe || dados.boe || '';
        let papel = dados._papel || '';
        const nome = dados.nome || '';

        console.log('🔍 [OITIVA] salvarOitiva:', { pessoaId, boe, papel, nome });

        if (!boe || !nome) {
            alert('⚠️ Não foi possível salvar: falta o nº do BOE ou o nome da pessoa no editor.');
            return;
        }

        // Agora salvamos o documento HTML INTEIRO (snapshot 100% fiel)
        // Isso evita bugs de regex e perda de formatações nas pontas do texto
        let textoOitiva = conteudoHtml.trim();
        console.log('✅ [OITIVA] HTML completo capturado (' + textoOitiva.length + ' chars)');

        const limpo = textoOitiva.replace(/<[^>]*>/g, '').trim();
        if (!limpo || limpo.toUpperCase().includes('ESCREVER AQUI')) {
            alert('✍️ Digite o texto da oitiva antes de salvar.');
            return;
        }

        // Se não tem pessoa_id, resolve pelo nome + BOE
        if (!pessoaId || !papel) {
            $.ajax({
                url: '/boe/resolver-pessoa',
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                data: { boe: boe, nome: nome, _token: $('meta[name="csrf-token"]').attr('content') },
                success: function (resp) {
                    if (resp && resp.success) {
                        _gravarOitiva(resp.pessoa_id, boe, papel || resp.papel || 'VITIMA', textoOitiva);
                    } else {
                        alert('❌ ' + ((resp && resp.message) || 'Não foi possível identificar a pessoa no BOE.'));
                    }
                },
                error: function (xhr) {
                    console.error('❌ [OITIVA] Erro resolver-pessoa:', xhr.responseText);
                    alert('❌ Não foi possível identificar a pessoa. Verifique o console (F12).');
                }
            });
        } else {
            _gravarOitiva(pessoaId, boe, papel, textoOitiva);
        }
    },

    /**
     * ✅ MAPA DE ALIASES para encontrar campos independente do nome
     */
    _mapCampos: {
        'nome': ['Nome', 'nome', 'name'],
        'alcunha': ['Alcunha', 'alcunha', 'apelido', 'Apelido'],
        'nascimento': ['Nascimento', 'nascimento', 'data_nascimento', 'DataNascimento'],
        'idade': ['Idade', 'idade'],
        'rg': ['RG', 'rg', 'Rg'],
        'cpf': ['CPF', 'cpf', 'Cpf'],
        'pai': ['Pai', 'pai'],
        'mae': ['Mae', 'mae', 'Mãe'],
        'endereco': ['Endereco', 'endereco', 'Endereço', 'endereço'],
        'profissao': ['Profissao', 'profissao', 'Profissão', 'profissão'],
        'naturalidade': ['Naturalidade', 'naturalidade'],
        'estcivil': ['EstCivil', 'estcivil', 'estado_civil', 'EstadoCivil'],
        'instrucao': ['Instrucao', 'instrucao', 'Instrução', 'grau_instrucao', 'escolaridade', 'Escolaridade'],
        'telefone': ['Telefone', 'telefone', 'tel'],
        'tipopenal': ['TipoPenal', 'tipopenal', 'tipo_penal', 'incidencia_penal'],
        'fianca': ['Fianca', 'fianca', 'Fiança'],
        'fianca_ext': ['FiancaExt', 'fianca_ext', 'Fiança_ext'],
        'fianca_pago': ['FiancaPago', 'fianca_pago'],
        'id': ['id', 'IdCad', 'pessoa_id']
    },

    /**
     * ✅ Extrai um valor de um objeto tentando múltiplos nomes de campo
     */
    _extrairValor: function(obj, campo) {
        if (!obj) return '';
        const aliases = this._mapCampos[campo] || [campo];
        for (const alias of aliases) {
            const val = obj[alias];
            if (val !== undefined && val !== null && String(val).trim() !== '') {
                let resultado = String(val).trim();
                if (this._camposUpperCase.includes(campo)) {
                    resultado = resultado.toUpperCase();
                }
                return resultado;
            }
        }
        return '';
    },

    /**
     * ✅ Normaliza um objeto de pessoa (chip ou form data) para formato padrão
     */
    _normalizarPessoa: function(envolvidoChip) {
        if (!envolvidoChip) return {};

        // 1. Extrair dados do chip (pode vir como array de {name,value} ou objeto)
        let chipDados = {};
        if (envolvidoChip.dados) {
            if (Array.isArray(envolvidoChip.dados)) {
                envolvidoChip.dados.forEach(f => {
                    if (f.name && f.value !== undefined) chipDados[f.name] = f.value;
                });
            } else if (typeof envolvidoChip.dados === 'object') {
                chipDados = { ...envolvidoChip.dados };
            }
        }

        // 2. Mesclar propriedades diretas do chip (SEM sobrescrever com 'dados')
        Object.keys(envolvidoChip).forEach(key => {
            if (key !== 'dados' && key !== '$$hashKey') {
                chipDados[key] = envolvidoChip[key];
            }
        });

        // 3. Normalizar cada campo usando o mapa de aliases
        const norm = {};
        const camposPessoa = ['id', 'nome', 'alcunha', 'nascimento', 'idade', 'rg', 'cpf',
            'pai', 'mae', 'endereco', 'profissao', 'naturalidade', 'estcivil',
            'instrucao', 'telefone', 'tipopenal', 'fianca', 'fianca_ext', 'fianca_pago'];

        camposPessoa.forEach(campo => {
            norm[campo] = this._extrairValor(chipDados, campo);
        });

        // 4. Normalizar data de nascimento (YYYY-MM-DD → DD/MM/YYYY)
        if (norm.nascimento && norm.nascimento.includes('-')) {
            const p = norm.nascimento.split('-');
            if (p.length === 3) norm.nascimento = `${p[2]}/${p[1]}/${p[0]}`;
        }

        // 5. CÁLCULO AUTOMÁTICO DE IDADE (Se tiver nascimento mas não tiver idade)
        if (norm.nascimento && (!norm.idade || norm.idade === 'NÃO INFORMADO')) {
            const partes = norm.nascimento.split('/');
            if (partes.length === 3) {
                const dia = parseInt(partes[0]);
                const mes = parseInt(partes[1]);
                const ano = parseInt(partes[2]);
                
                if (!isNaN(dia) && !isNaN(mes) && !isNaN(ano)) {
                    const hoje = new Date();
                    const nasc = new Date(ano, mes - 1, dia);
                    let idade = hoje.getFullYear() - nasc.getFullYear();
                    const m = hoje.getMonth() - nasc.getMonth();
                    if (m < 0 || (m === 0 && hoje.getDate() < nasc.getDate())) {
                        idade--;
                    }
                    if (idade >= 0 && idade < 150) {
                        norm.idade = String(idade);
                    }
                }
            }
        }

        return norm;
    },

    /**
     * ✅ Lê dados de um envolvido diretamente dos campos do formulário (fallback)
     * @param {string} tipo - 'Autor1', 'Vitima1', 'Testemunha1', 'Condutor', 'Outro'
     */
    _lerFormularioEnvolvido: function(tipo) {
        // O Condutor usa IDs sem sufixo (#inputAlcunha) exceto o nome (#inputNomeCondutor)
        const isCondutor = tipo === 'Condutor';
        const isOutro = tipo === 'Outro';
        const sufixo = isCondutor ? '' : tipo;

        const lerCampo = (prefixo, sufx) => {
            const el = $(`#${prefixo}${sufx}`);
            return el.length ? (el.val() || '').trim() : '';
        };

        const nomeSufixo = isCondutor ? 'Condutor' : (isOutro ? 'Outro' : tipo);
        const resultado = {
            nome: lerCampo('inputNome', nomeSufixo),
            alcunha: lerCampo('inputAlcunha', sufixo),
            nascimento: lerCampo('inputDataNascimento', sufixo),
            idade: lerCampo('inputIdade', sufixo),
            rg: lerCampo('inputRG', sufixo),
            cpf: lerCampo('inputCPF', sufixo),
            mae: lerCampo('inputMae', sufixo),
            pai: lerCampo('inputPai', sufixo),
            endereco: lerCampo('inputEndereco', sufixo),
            profissao: lerCampo('inputProfissao', sufixo),
            naturalidade: lerCampo('inputNaturalidade', sufixo),
            estcivil: lerCampo('inputEstadoCivil', sufixo),
            instrucao: lerCampo('inputInstrucao', sufixo),
            telefone: lerCampo('inputTelefone', sufixo),
            tipopenal: lerCampo('inputTipoPenal', sufixo),
            fianca: lerCampo('inputFianca', sufixo),
            fianca_ext: lerCampo('inputFiancaExt', sufixo),
            fianca_pago: (function() {
                // Tenta checkbox ou select para fiança pago
                const cb = $(`#inputFiancaPago${sufixo}`);
                if (cb.length) {
                    if (cb.is(':checkbox')) return cb.is(':checked');
                    return cb.val() === '1' || cb.val() === 'true';
                }
                return false;
            })()
        };

        // Aplicar CAIXA ALTA
        this._camposUpperCase.forEach(campo => {
            if (resultado[campo]) resultado[campo] = resultado[campo].toUpperCase();
        });

        // Normalizar data de nascimento
        if (resultado.nascimento && resultado.nascimento.includes('-')) {
            const p = resultado.nascimento.split('-');
            if (p.length === 3) resultado.nascimento = `${p[2]}/${p[1]}/${p[0]}`;
        }

        return resultado;
    },

    /**
     * ✅ Mescla dois objetos de pessoa: B preenche campos vazios de A
     */
    _mesclarPessoa: function(base, fallback) {
        if (!fallback) return base || {};
        if (!base) return fallback || {};
        const resultado = { ...base };
        Object.keys(fallback).forEach(campo => {
            if ((!resultado[campo] || resultado[campo].trim() === '') && fallback[campo] && fallback[campo].trim() !== '') {
                resultado[campo] = fallback[campo];
            }
        });
        return resultado;
    },

    /**
     * Coleta todos os dados globais do sistema (Chips + Campos do Formulário)
     * Centraliza a lógica de normalização e CAIXA ALTA.
     */
    capturarDadosGlobais: function() {
        console.log('🔍 [DocumentoService] Capturando dados globais...');

        const dados = {
            data: $('#inputData').val() || '',
            data_comp: $('#inputDataComp').val() || '',
            data_ext: $('#inputDataExt').val() || '',
            cidade: ($('#inputCidade').val() || '').toUpperCase(),
            delegado: ($('#inputDelegado').val() || '').toUpperCase(),
            escrivao: ($('#inputEscrivao').val() || '').toUpperCase(),
            delegacia: ($('#inputDelegacia').val() || '').toUpperCase(),
            boe: $('#inputBOE').val() || '',
            apreensao: $('#inputApreensao').val() || '',
            ip: $('#inputIP').val() || '',
            boe_pm: $('#inputBOEPM').val() || '',
            policial_1: ($('#inputPolicial1').val() || '').toUpperCase(),
            policial_2: ($('#inputPolicial2').val() || '').toUpperCase(),
            local_fato: ($('#inputEndFato').val() || '').toUpperCase(),
            hora_fato: $('#inputHoraFato').val() || '',
            natureza: ($('#inputIncidenciaPenal').val() || ''),
            incidencia_penal: ($('#inputIncidenciaPenal').val() || ''),
            data_fato: (() => {
                const d = $('#inputDataFato').val();
                if (d && d.includes('-')) {
                    const p = d.split('-');
                    return `${p[2]}/${p[1]}/${p[0]}`;
                }
                return d || '';
            })()
        };

        dados.vitimas = [];
        dados.autores = [];
        dados.testemunhas = [];
        dados.outros = [];
        dados.condutores = [];
        dados.condutor = null;

        // ==========================================
        // FASE 1: Ler dados dos CHIPS (fonte primária)
        // ==========================================
        if (window.envolvidosChips) {
            // Condutores
            (window.envolvidosChips.condutores || []).forEach((c, i) => {
                const n = this._normalizarPessoa(c);
                if (n.nome) {
                    dados.condutores.push(n);
                    if (i === 0) {
                        dados.condutor = n;
                    }
                }
            });
            // Vítimas
            (window.envolvidosChips.vitimas || []).forEach((v, i) => {
                const n = this._normalizarPessoa(v);
                if (n.nome) {
                    dados.vitimas.push(n);
                    dados[`vitima${i + 1}`] = n;
                }
            });
            // Autores
            (window.envolvidosChips.autores || []).forEach((a, i) => {
                const n = this._normalizarPessoa(a);
                if (n.nome) {
                    dados.autores.push(n);
                    dados[`autor${i + 1}`] = n;
                }
            });
            // Testemunhas
            (window.envolvidosChips.testemunhas || []).forEach((t, i) => {
                const n = this._normalizarPessoa(t);
                if (n.nome) {
                    dados.testemunhas.push(n);
                    dados[`testemunha${i + 1}`] = n;
                }
            });
            // Outros
            (window.envolvidosChips.outros || []).forEach(o => {
                const n = this._normalizarPessoa(o);
                if (n.nome) dados.outros.push(n);
            });
        }

        // ==========================================
        // FASE 1.5: Fallback/Mescla — JSON estruturado extraído do BOE (Infopol/IA)
        // Caso os chips estejam vazios ou com campos faltando, complementa com dadosImportados
        // ==========================================
        const mapaImportados = (window.OcorrenciasApp && window.OcorrenciasApp.dadosImportados)
            ? window.OcorrenciasApp.dadosImportados
            : (dados.envolvidos_detalhes || null);

        if (mapaImportados && typeof mapaImportados === 'object') {
            const buscarImportadoPorNome = (nomeAlvo) => {
                if (!nomeAlvo) return null;
                if (window.OcorrenciasApp && typeof window.OcorrenciasApp.obterDadosImportadosPorNome === 'function') {
                    const achado = window.OcorrenciasApp.obterDadosImportadosPorNome(nomeAlvo);
                    if (achado) return this._normalizarPessoa(achado);
                }
                const normNome = String(nomeAlvo).trim().toUpperCase();
                const direto = mapaImportados[nomeAlvo] || mapaImportados[normNome]
                    || Object.values(mapaImportados).find(d => d && String(d.nome || d.Nome || '').trim().toUpperCase() === normNome);
                return direto ? this._normalizarPessoa(direto) : null;
            };

            // Se não havia chips populados, tenta montar a partir das listas do OcorrenciasApp.envolvidos
            if (window.OcorrenciasApp && window.OcorrenciasApp.envolvidos) {
                const env = window.OcorrenciasApp.envolvidos;
                const popularSeVazio = (listaNomes, arrDestino, prefixoChave) => {
                    if (dados[arrDestino].length === 0 && Array.isArray(listaNomes)) {
                        listaNomes.forEach((nm, idx) => {
                            const imp = buscarImportadoPorNome(nm) || this._normalizarPessoa({ nome: nm });
                            if (imp && imp.nome) {
                                dados[arrDestino].push(imp);
                                if (prefixoChave) dados[`${prefixoChave}${idx + 1}`] = imp;
                            }
                        });
                    }
                };
                popularSeVazio(env.autores, 'autores', 'autor');
                popularSeVazio(env.vitimas, 'vitimas', 'vitima');
                popularSeVazio(env.testemunhas, 'testemunhas', 'testemunha');
                popularSeVazio(env.condutores, 'condutores', null);
                if (!dados.condutor && dados.condutores.length > 0) dados.condutor = dados.condutores[0];
                popularSeVazio(env.outros, 'outros', null);
            }

            // Mesclar: chips têm prioridade, mas JSON importado complementa campos vazios (CPF, RG, endereço, etc.)
            const enriquecerLista = (arrKey, prefixoChave) => {
                dados[arrKey] = (dados[arrKey] || []).map((item, idx) => {
                    const imp = buscarImportadoPorNome(item && item.nome);
                    const mesclado = imp ? this._mesclarPessoa(item, imp) : item;
                    if (prefixoChave) dados[`${prefixoChave}${idx + 1}`] = mesclado;
                    return mesclado;
                });
            };
            enriquecerLista('autores', 'autor');
            enriquecerLista('vitimas', 'vitima');
            enriquecerLista('testemunhas', 'testemunha');
            enriquecerLista('condutores', null);
            if (dados.condutores.length > 0) dados.condutor = dados.condutores[0];
            enriquecerLista('outros', null);
        }

        // ==========================================
        // FASE 2: FALLBACK — Ler campos do formulário
        // Se os chips não tinham dados, tenta pegar dos inputs visíveis
        // ==========================================
        const tiposEnvolvido = [
            { tipo: 'Autor', max: 3, arr: 'autores', key: 'autor' },
            { tipo: 'Vitima', max: 3, arr: 'vitimas', key: 'vitima' },
            { tipo: 'Testemunha', max: 3, arr: 'testemunhas', key: 'testemunha' }
        ];

        tiposEnvolvido.forEach(cfg => {
            for (let i = 1; i <= cfg.max; i++) {
                const sufixo = cfg.tipo + i;
                const chave = cfg.key + i;
                const dadosForm = this._lerFormularioEnvolvido(sufixo);

                if (dadosForm.nome) {
                    const idx = i - 1;
                    if (dados[cfg.arr][idx]) {
                        // Chip existe: mescla (form preenche vazios do chip)
                        dados[cfg.arr][idx] = this._mesclarPessoa(dados[cfg.arr][idx], dadosForm);
                        dados[chave] = dados[cfg.arr][idx];
                    } else {
                        // Chip não existe: usa form como fonte
                        dados[cfg.arr].push(dadosForm);
                        dados[chave] = dadosForm;
                    }
                }
            }
        });

        // Condutor fallback
        const condutorForm = this._lerFormularioEnvolvido('Condutor');
        if (condutorForm.nome) {
            if (dados.condutor) {
                dados.condutor = this._mesclarPessoa(dados.condutor, condutorForm);
            } else {
                dados.condutor = condutorForm;
                dados.condutores.push(condutorForm);
            }
        }

        // Outro fallback
        const outroForm = this._lerFormularioEnvolvido('Outro');
        if (outroForm.nome) {
            if (dados.outros.length === 0) {
                dados.outros.push(outroForm);
            } else {
                dados.outros[0] = this._mesclarPessoa(dados.outros[0], outroForm);
            }
        }

        // Copiar nome principal (condutor tem prioridade, depois primeiro autor)
        if (dados.condutor && dados.condutor.nome) {
            Object.assign(dados, dados.condutor);
        } else if (dados.autores.length > 0 && dados.autores[0].nome) {
            Object.assign(dados, dados.autores[0]);
        } else if (dados.vitimas.length > 0 && dados.vitimas[0].nome) {
            Object.assign(dados, dados.vitimas[0]);
        }

        dados.lista_vitimas = dados.vitimas;

        console.log('✅ [DocumentoService] Dados globais capturados:', {
            condutores: dados.condutores.length,
            autores: dados.autores.length,
            vitimas: dados.vitimas.length,
            testemunhas: dados.testemunhas.length
        });

        return dados;
    },
    /**
     * Gera um documento salvando os dados no backend e abrindo a rota com UUID.
     * @param {string} urlBase - A URL da rota (ex: /apfd-condutor/--DADOS--)
     * @param {Object} dados - O objeto com todos os dados do formulário
     */
    gerar: function(urlBase, dados) {
        if (!urlBase || !dados) {
            console.error('DocumentoService: URL ou Dados ausentes.');
            return;
        }

        console.log('📤 [DocumentoService] Iniciando geração dinâmica para:', urlBase);

        // Verifica se é uma requisição para abrir o Editor (Usa cache via UUID)
        if (urlBase.includes('--DADOS--')) {
            this.gerarEditorComCache(urlBase, dados);
        } else {
            // É uma requisição para gerar o PDF Final via POST
            this.enviarPostPdfFormulario(urlBase, dados);
        }
    },

    /**
     * Envia os dados para a sessão usando AJAX, depois abre a URL final
     */
    gerarEditorComCache: function(urlBase, dados) {
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                title: 'Preparando Documento...',
                text: 'Aguarde um momento enquanto organizamos os dados.',
                allowOutsideClick: false,
                didOpen: () => { Swal.showLoading(); }
            });
        }

        $.ajax({
            url: '/documentos/salvar-sessao',
            type: 'POST',
            data: JSON.stringify(dados),
            contentType: 'application/json',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                if (response.success && response.uuid) {
                    console.log('✅ [DocumentoService] Sessão criada:', response.uuid);
                    const urlFinal = urlBase.replace('--DADOS--', response.uuid);
                    
                    if (typeof Swal !== 'undefined') Swal.close();
                    
                    window.open(urlFinal, "_blank");
                } else {
                    this.tratarErro('O servidor não retornou um identificador válido.');
                }
            }.bind(this),
            error: function(xhr) {
                console.error('❌ [DocumentoService] Erro Ajax:', xhr.responseText);
                this.tratarErro('Erro de conexão com o servidor ao preparar o documento.');
            }.bind(this)
        });
    },

    /**
     * Gera e submete um formulário dinâmico para as Rotas POST (Geração de PDF)
     */
    enviarPostPdfFormulario: function(url, dados) {
        console.log('📄 [DocumentoService] Submetendo dados para gerar PDF (POST):', url);
        
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = url;
        form.target = '_blank';
        
        // CSRF Token do Laravel
        const tokenStr = $('meta[name="csrf-token"]').attr('content');
        if (tokenStr) {
            const csrfInput = document.createElement('input');
            csrfInput.type = 'hidden';
            csrfInput.name = '_token';
            csrfInput.value = tokenStr;
            form.appendChild(csrfInput);
        }
        
        // Inserir inputs invisíveis com os dados
        for (const key in dados) {
            if (dados.hasOwnProperty(key)) {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = key;
                
                // Tratar objetos (ex: lista de vítimas) para enviar como string JSON
                if (dados[key] !== null && typeof dados[key] === 'object') {
                    input.value = JSON.stringify(dados[key]);
                } else {
                    input.value = dados[key] || '';
                }
                
                form.appendChild(input);
            }
        }
        
        document.body.appendChild(form);
        form.submit();
        
        // Limpeza do DOM após o envio
        setTimeout(() => document.body.removeChild(form), 100);
    },

    tratarErro: function(msg) {
        if (typeof Swal !== 'undefined') {
            Swal.fire('Atenção', msg, 'error');
        } else {
            alert(msg);
        }
    },

    /**
     * Inicializa o TinyMCE com configurações padrão para todos os documentos.
     * @param {string} selector - Seletor do elemento (ex: '#editor')
     * @param {Function} onPrint - Função a ser chamada ao clicar em Gerar PDF
     */
    initTinyMCE: function(selector, onPrint, onSave) {
        tinymce.init({
            selector: selector,
            language: 'pt_BR',
            language_url: 'https://cdn.jsdelivr.net/npm/tinymce-i18n@23.10.9/langs6/pt_BR.js',
            promotion: false,
            branding: false,
            min_height: 800,
            statusbar: false, // Oculta toda a barra inferior (Alt+0, contagem de palavras e caminho HTML) que polui a tela
            plugins: 'advlist autolink lists link image charmap preview anchor pagebreak searchreplace wordcount visualblocks visualchars code fullscreen insertdatetime media table help',
            toolbar: 'undo redo | pastetext removeformat | bold italic underline strikethrough | alignleft aligncenter alignright alignjustify | table bullist numlist outdent indent | link image | pagebreak charmap fullscreen | gerarpdf' + (onSave ? ' | salvaroitiva' : ''),
            menubar: 'file edit view insert format tools table help',
            font_size_formats: '8pt 10pt 12pt 14pt 18pt 24pt 36pt',
            
            // ✅ CONFIGURAÇÕES DE COLAGEM (MÁGICA CONTRA O WORD)
            paste_as_text: false, // Permite manter negrito/tabelas
            paste_postprocess: function(plugin, args) {
                // args.node é o fragmento invisível com os dados do Word antes de ir pro editor
                var elementos = args.node.querySelectorAll("*");
                for (var i = 0; i < elementos.length; i++) {
                    // Removemos apenas as formatações chatas do Word que quebram o layout
                    elementos[i].style.fontFamily = "";
                    elementos[i].style.fontSize = "";
                    elementos[i].style.lineHeight = "";
                    elementos[i].style.color = "";
                    elementos[i].style.backgroundColor = "";
                    elementos[i].style.margin = ""; // Remove margens malucas de parágrafos
                }
            },
            
            content_style: `
                html {
                    background-color: #e0e0e0;
                }
                body { 
                    font-family: Arial, sans-serif; 
                    font-size: 12.5pt; 
                    line-height: 1.6; 
                    padding: 30px 60px; 
                    max-width: 850px;
                    margin: 20px auto;
                    background-color: #ffffff;
                    box-shadow: 0 0 15px rgba(0,0,0,0.15);
                } 
                p { margin: 0.3em 0 }
                
                /* Visualização de Quebra de Página no Editor */
                .mce-pagebreak {
                    cursor: default;
                    display: block;
                    border: 0;
                    width: 100%;
                    height: 5px;
                    border-top: 2px dashed #999;
                    margin-top: 30px;
                    margin-bottom: 30px;
                    page-break-before: always;
                }
                
                .mce-pagebreak::after {
                    content: "--- QUEBRA DE PÁGINA ---";
                    display: block;
                    text-align: center;
                    font-size: 10pt;
                    color: #666;
                    margin-top: 5px;
                    font-style: italic;
                }
            `,
            setup: function(editor) {
                // ✅ A marcação cyan ("ESCREVER AQUI...") é só um guia visual de onde escrever.
                // Assim que o usuário digita ou cola, o fundo cyan é removido para o texto
                // digitado/colado não herdar a cor da marcação.
                const limparMarcacaoGuia = function () {
                    try {
                        const body = editor.getBody();
                        const todos = body.querySelectorAll('*');
                        for (let i = 0; i < todos.length; i++) {
                            const bg = todos[i].style && todos[i].style.backgroundColor;
                            if (bg && /cyan|rgb\s*\(\s*0\s*,\s*255\s*,\s*255\s*\)|#0ff|#00ffff/i.test(bg)) {
                                todos[i].style.backgroundColor = '';
                            }
                        }
                    } catch (e) { /* silencioso */ }
                };
                editor.on('input', limparMarcacaoGuia);
                editor.on('PastePostProcess', limparMarcacaoGuia);

                editor.ui.registry.addButton('gerarpdf', {
                    text: 'GERAR PDF',
                    icon: 'document-properties',
                    tooltip: 'Gerar Documento Oficial em PDF',
                    onAction: function (_) {
                        if (typeof salvarOitivaBotao === 'function') salvarOitivaBotao();
                        if (onPrint) onPrint();
                    }
                });

                editor.ui.registry.addButton('gerardocx', {
                    text: 'GERAR WORD (.DOCX)',
                    icon: 'new-document',
                    tooltip: 'Gerar Documento Editável para Microsoft Word',
                    onAction: function (_) {
                        if (typeof window.printDocx === 'function') {
                            window.printDocx();
                        } else if (typeof printDocx === 'function') {
                            printDocx();
                        } else {
                            alert('A geração de DOCX não está disponível para este documento.');
                        }
                    }
                });

                editor.ui.registry.addButton('salvaroitiva', {
                    text: 'SALVAR OITIVA',
                    icon: 'save',
                    tooltip: 'Salvar o texto desta oitiva no banco (vinculado à pessoa e a este BOE)',
                    onAction: function (_) {
                        if (onSave) onSave();
                        else alert('O salvamento da oitiva não está disponível para este documento.');
                    }
                });

                editor.on('init', function() {
                    const aplicarEstiloBotao = () => {
                        const btns = document.querySelectorAll('.tox-tbtn');
                        btns.forEach(btn => {
                            if(btn.innerText.includes('GERAR PDF')){
                                btn.style.background = 'linear-gradient(135deg, #059669 0%, #10b981 100%)';
                                btn.style.color = '#ffffff';
                                btn.style.fontWeight = '700';
                                btn.style.fontSize = '12px';
                                btn.style.letterSpacing = '0.6px';
                                btn.style.padding = '6px 18px';
                                btn.style.borderRadius = '20px';
                                btn.style.width = 'auto';
                                btn.style.height = '34px';
                                btn.style.minWidth = 'fit-content';
                                btn.style.marginLeft = 'auto';
                                btn.style.border = 'none';
                                btn.style.boxShadow = '0 3px 10px rgba(16, 185, 129, 0.35)';
                                btn.style.transition = 'all 0.25s ease';
                                btn.style.cursor = 'pointer';

                                btn.onmouseenter = function() {
                                    btn.style.background = 'linear-gradient(135deg, #047857 0%, #059669 100%)';
                                    btn.style.boxShadow = '0 5px 14px rgba(16, 185, 129, 0.45)';
                                    btn.style.transform = 'translateY(-1px)';
                                };
                                btn.onmouseleave = function() {
                                    btn.style.background = 'linear-gradient(135deg, #059669 0%, #10b981 100%)';
                                    btn.style.boxShadow = '0 3px 10px rgba(16, 185, 129, 0.35)';
                                    btn.style.transform = 'translateY(0)';
                                };

                                const iconContainer = btn.querySelector('.tox-icon');
                                if(iconContainer) iconContainer.style.marginRight = '6px';
                                const iconPath = btn.querySelector('.tox-icon svg');
                                if(iconPath) iconPath.style.fill = '#ffffff';
                            }
                            if(btn.innerText.includes('SALVAR OITIVA')){
                                btn.style.background = 'linear-gradient(135deg, #2563eb 0%, #3b82f6 100%)';
                                btn.style.color = '#ffffff';
                                btn.style.fontWeight = '700';
                                btn.style.fontSize = '12px';
                                btn.style.letterSpacing = '0.6px';
                                btn.style.padding = '6px 18px';
                                btn.style.borderRadius = '20px';
                                btn.style.width = 'auto';
                                btn.style.height = '34px';
                                btn.style.minWidth = 'fit-content';
                                btn.style.marginLeft = '8px';
                                btn.style.border = 'none';
                                btn.style.boxShadow = '0 3px 10px rgba(59, 130, 246, 0.35)';
                                btn.style.transition = 'all 0.25s ease';
                                btn.style.cursor = 'pointer';

                                const iconContainer = btn.querySelector('.tox-icon');
                                if(iconContainer) iconContainer.style.marginRight = '6px';
                                const iconPath = btn.querySelector('.tox-icon svg');
                                if(iconPath) iconPath.style.fill = '#ffffff';
                            }
                        });
                    };
                    setTimeout(aplicarEstiloBotao, 300);
                    setTimeout(aplicarEstiloBotao, 1000);
                });
            }
        });
    }
};

/**
 * 🎯 Função interna: grava a oitiva no banco (apfd_pessoas_detalhes.interrogatorio)
 */
function _gravarOitiva(pessoaId, boe, papel, textoOitiva) {
    console.log('📤 [OITIVA] _gravarOitiva enviando:', { pessoaId, boe, papel, textoLength: textoOitiva.length, preview: textoOitiva.substring(0, 80) });
    $.ajax({
        url: '/apfd/detalhes/salvar',
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
        data: {
            cadprincipal_id: 0,
            pessoa_id: pessoaId,
            papel: papel,
            boe: boe,
            interrogatorio: textoOitiva,
            _token: $('meta[name="csrf-token"]').attr('content')
        },
        success: function (resp) {
            console.log('✅ [OITIVA] Oitiva salva no banco:', resp);
            if (resp && resp.success) {
                // Notificar outras abas (tela principal) para atualizar os chips
                try {
                    const channel = new BroadcastChannel('sisdepol_events');
                    channel.postMessage({ type: 'oitiva_salva', boe: boe });
                } catch(e) {}
                
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Salvo com sucesso!',
                        text: 'O documento foi salvo. Você pode reabrir pelo botão 📝 no chip.',
                        timer: 3000,
                        showConfirmButton: false
                    });
                } else {
                    alert('✅ Oitiva salva com sucesso! Você pode reabrir pelo botão 📝 no chip.');
                }
            } else {
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'error',
                        title: 'Erro ao salvar',
                        text: ((resp && resp.message) || 'Ocorreu um erro inesperado ao salvar.')
                    });
                } else {
                    alert('❌ ' + ((resp && resp.message) || 'Erro ao salvar a oitiva.'));
                }
            }
        },
        error: function (xhr) {
            console.error('❌ [OITIVA] Falha ao salvar:', xhr.responseText);
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    icon: 'error',
                    title: 'Falha na comunicação',
                    text: 'Não foi possível conectar ao servidor para salvar.'
                });
            } else {
                alert('❌ Falha na comunicação com o servidor ao salvar oitiva.');
            }
        }
    });
}
