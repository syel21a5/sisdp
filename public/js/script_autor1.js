// script_autor1.js - VERSÃO CORRIGIDA PARA VALORES ACIMA DE 999
$(document).ready(function () {
    // === Configuração global de CSRF ===
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    // === MÁSCARAS PARA OS CAMPOS ===
    $('#inputDataNascimentoAutor1').mask('00/00/0000');
    $('#inputCPFAutor1').mask('000.000.000-00', { reverse: true });
    $('#inputTelefoneAutor1').mask('(00) 00000-0000');
    $('#inputFiancaAutor1').mask('#.##0,00', {
        reverse: true,
        translation: {
            '#': { pattern: /[0-9]/, recursive: true }
        },
        onKeyPress: function (value, e, field, options) {
            // Dispara a conversão para extenso enquanto digita
            setTimeout(function () {
                const valorFianca = $('#inputFiancaAutor1').val().trim();
                if (valorFianca) {
                    const valorExtenso = converterValorParaExtenso(valorFianca);
                    $('#inputFiancaExtAutor1').val(valorExtenso);
                }
            }, 100);
        }
    });

    // === VARIÁVEL GLOBAL ===
    let currentAutor1Id = null;

    // === FUNÇÃO PARA CONVERTER VALOR PARA EXTENSO (CORRIGIDA) ===
    function converterValorParaExtenso(valor) {
        if (!valor || valor === '0,00' || valor === '0') {
            return '';
        }

        // Remove formatação e converte para número
        const valorNumerico = parseFloat(valor.replace(/\./g, '').replace(',', '.'));

        if (isNaN(valorNumerico) || valorNumerico <= 0) {
            return '';
        }

        // Função interna para converter números (CORRIGIDA PARA MILHARES)
        function numeroParaExtenso(numero) {
            if (numero === 0) return 'zero';

            const unidades = ['', 'um', 'dois', 'três', 'quatro', 'cinco', 'seis', 'sete', 'oito', 'nove'];
            const dezAteDezenove = ['dez', 'onze', 'doze', 'treze', 'quatorze', 'quinze', 'dezesseis', 'dezessete', 'dezoito', 'dezenove'];
            const dezenas = ['', '', 'vinte', 'trinta', 'quarenta', 'cinquenta', 'sessenta', 'setenta', 'oitenta', 'noventa'];
            const centenas = ['', 'cento', 'duzentos', 'trezentos', 'quatrocentos', 'quinhentos', 'seiscentos', 'setecentos', 'oitocentos', 'novecentos'];

            let extenso = '';

            // MILHARES
            if (numero >= 1000) {
                const milhares = Math.floor(numero / 1000);
                if (milhares === 1) {
                    extenso += 'mil';
                } else {
                    extenso += numeroParaExtenso(milhares) + ' mil';
                }
                numero %= 1000;
                if (numero > 0) extenso += ' ';
            }

            // CENTENAS
            if (numero >= 100) {
                const c = Math.floor(numero / 100);
                if (numero === 100) {
                    extenso += 'cem';
                } else {
                    extenso += centenas[c];
                }
                numero %= 100;
                if (numero > 0) extenso += ' e ';
            }

            // DEZENAS E UNIDADES
            if (numero >= 10 && numero <= 19) {
                extenso += dezAteDezenove[numero - 10];
            } else if (numero >= 20) {
                const d = Math.floor(numero / 10);
                const u = numero % 10;
                extenso += dezenas[d];
                if (u > 0) extenso += ' e ' + unidades[u];
            } else if (numero > 0) {
                extenso += unidades[numero];
            }

            return extenso;
        }

        // Separa reais e centavos
        const reais = Math.floor(valorNumerico);
        const centavos = Math.round((valorNumerico - reais) * 100);

        let resultado = '';

        // Converte reais
        if (reais > 0) {
            if (reais === 1) {
                resultado = numeroParaExtenso(reais) + ' real';
            } else {
                resultado = numeroParaExtenso(reais) + ' reais';
            }
        }

        // Converte centavos
        if (centavos > 0) {
            if (resultado) resultado += ' e ';
            if (centavos === 1) {
                resultado += numeroParaExtenso(centavos) + ' centavo';
            } else {
                resultado += numeroParaExtenso(centavos) + ' centavos';
            }
        }

        // Capitaliza a primeira letra
        return resultado.charAt(0).toUpperCase() + resultado.slice(1);
    }

    // ✅ FUNÇÃO CORRIGIDA: SALVAR VÍNCULO BOE-AUTOR1
    function salvarVinculoBoeAutor1() {
        const boe = $('#inputBOE').val().trim();
        const autor1Id = currentAutor1Id || $('#autor1_id').val();

        console.log('💾 SALVANDO VÍNCULO BOE-AUTOR1:', { boe, autor1Id });

        if (!boe || boe === 'N/A' || !autor1Id) {
            console.log('⚠️ Dados insuficientes para salvar vínculo:', { boe, autor1Id });
            return;
        }

        $.ajax({
            url: '/boe/vinculos/salvar',
            method: 'POST',
            data: {
                boe: boe,
                autor1_id: autor1Id,
                _token: $('meta[name="csrf-token"]').attr('content')
            },
            success: function (response) {
                if (response.success) {
                    console.log('✅ VÍNCULO AUTOR1 SALVO COM SUCESSO:', response);
                } else {
                    console.error('❌ ERRO AO SALVAR VÍNCULO AUTOR1:', response.message);
                }
            },
            error: function (xhr) {
                console.error('❌ ERRO AJAX AO SALVAR VÍNCULO AUTOR1:', xhr.responseJSON);
            }
        });
    }

    // ✅ FUNÇÃO CORRIGIDA: EXCLUIR VÍNCULO ESPECÍFICO DO AUTOR1
    function excluirVinculoBoeAutor1() {
        const boe = $('#inputBOE').val().trim();

        if (!boe || boe === 'N/A') {
            console.log('⚠️ BOE não disponível para excluir vínculo autor1');
            return;
        }

        console.log('🗑️ EXCLUINDO VÍNCULO AUTOR1 DO BOE:', boe);

        $.ajax({
            url: '/boe/vinculos/excluir-autor1/' + encodeURIComponent(boe),
            method: 'DELETE',
            data: {
                _token: $('meta[name="csrf-token"]').attr('content')
            },
            success: function (response) {
                if (response.success) {
                    console.log('✅ VÍNCULO AUTOR1 EXCLUÍDO COM SUCESSO');
                } else {
                    console.log('ℹ️ Vínculo autor1 não encontrado ou já excluído');
                }
            },
            error: function (xhr) {
                console.error('❌ ERRO AO EXCLUIR VÍNCULO AUTOR1:', xhr.responseJSON);
            }
        });
    }

    // === FUNÇÕES AUXILIARES ===
    function calcularIdade(dataNascimento) {
        if (!dataNascimento) return '';
        const partes = dataNascimento.split('/');
        if (partes.length !== 3) return '';
        const nascimento = new Date(`${partes[2]}-${partes[1]}-${partes[0]}`);
        if (isNaN(nascimento)) return '';
        const hoje = new Date();
        let idade = hoje.getFullYear() - nascimento.getFullYear();
        const m = hoje.getMonth() - nascimento.getMonth();
        if (m < 0 || (m === 0 && hoje.getDate() < nascimento.getDate())) idade--;
        return idade;
    }

    function validarCPF(cpf) {
        if (!cpf) return false;
        const limpo = cpf.replace(/[^\d]+/g, '');
        if (limpo === '00000000000') return true;
        if (limpo === '' || limpo.length !== 11 || /^(\d)\1+$/.test(limpo)) return false;
        let soma = 0;
        for (let i = 0; i < 9; i++) soma += parseInt(limpo.charAt(i)) * (10 - i);
        let resto = 11 - (soma % 11);
        if (resto === 10 || resto === 11) resto = 0;
        if (resto !== parseInt(limpo.charAt(9))) return false;
        soma = 0;
        for (let i = 0; i < 10; i++) soma += parseInt(limpo.charAt(i)) * (11 - i);
        resto = 11 - (soma % 11);
        if (resto === 10 || resto === 11) resto = 0;
        if (resto !== parseInt(limpo.charAt(10))) return false;
        return true;
    }

    // === EVENTOS ===
    $('#inputDataNascimentoAutor1').on('change', function () {
        $('#inputIdadeAutor1').val(calcularIdade($(this).val()));
    });

    // ✅ EVENTO: CONVERSÃO AUTOMÁTICA DA FIANÇA
    $('#inputFiancaAutor1').on('input change blur', function () {
        const valorFianca = $(this).val().trim();

        if (valorFianca) {
            const valorExtenso = converterValorParaExtenso(valorFianca);
            $('#inputFiancaExtAutor1').val(valorExtenso);
        } else {
            $('#inputFiancaExtAutor1').val('');
        }
    });

    // === GRID DE PESQUISA DE AUTOR1 ===
    function carregarGridAutor1(filtro, termo) {
        if (!termo) {
            $('#tabelaResultadosAutor1 tbody').html('<tr><td colspan="6" class="py-4 text-center text-muted"><i class="bi bi-search text-primary fs-5 d-block mb-1"></i><span style="font-size: 0.85rem;">Digite um termo acima e clique em <strong>Pesquisar</strong> para consultar a base de cadastros.</span></td></tr>');
            return;
        }

        $.ajax({
            url: rotas.autor1.pesquisar,
            method: "POST",
            data: {
                filtro: filtro,
                termo: termo
            },
            success: function (response) {
                const tbody = $('#tabelaResultadosAutor1 tbody').empty();
                if (response.data && response.data.length > 0) {
                    response.data.forEach(function (item) {
                        const maeHtml = item.Mae ? `<span class="text-secondary" style="font-size: 0.83rem;">${item.Mae}</span>` : '<span class="text-muted small">-</span>';
                        const rgHtml = item.RG ? `<span class="badge-rg">${item.RG}</span>` : '<span class="text-muted small">-</span>';
                        const cpfHtml = item.CPF ? `<span class="badge-cpf">${item.CPF}</span>` : '<span class="text-muted small">-</span>';
                        const row = `
                            <tr>
                                <td><div class="fw-bold text-dark" style="font-size: 0.85rem;">${item.Nome || ''}</div></td>
                                <td>${maeHtml}</td>
                                <td><span class="text-secondary" style="font-size: 0.83rem;">${item.Alcunha || '<span class="text-muted small">-</span>'}</span></td>
                                <td>${rgHtml}</td>
                                <td>${cpfHtml}</td>
                                <td class="text-center">
                                    <button type="button" class="btn btn-sm btn-primary btn-selecionar-autor1 px-2 py-1 shadow-xs fw-semibold" data-id="${item.IdCad}" title="Selecionar e preencher este cadastro">
                                        <i class="bi bi-check2-circle me-1"></i> Selecionar
                                    </button>
                                </td>
                            </tr>
                        `;
                        tbody.append(row);
                    });
                } else {
                    tbody.append('<tr><td colspan="6" class="py-4 text-center text-muted"><i class="bi bi-exclamation-circle text-warning fs-5 d-block mb-1"></i><span style="font-size: 0.85rem;">Nenhum autor/investigado localizado com o termo informado.</span></td></tr>');
                }
            },
            error: function (xhr) {
                const erro = xhr.responseJSON?.message || 'Erro na pesquisa';
                $('#tabelaResultadosAutor1 tbody').html('<tr><td colspan="6" class="py-4 text-center text-danger"><i class="bi bi-x-circle fs-5 d-block mb-1"></i><span style="font-size: 0.85rem;">' + erro + '</span></td></tr>');
                console.error('Erro na pesquisa:', xhr);
            }
        });
    }

    $('#btnPesquisarAutor1').click(function () {
        carregarGridAutor1($('#filtroAutor1').val(), $('#termoPesquisaAutor1').val().trim());
    });

    // Máscara de CPF no campo de pesquisa de autor
    $('#termoPesquisaAutor1').on('input', function() {
        if ($('#filtroAutor1').val() !== 'CPF') return;
        let val = $(this).val().replace(/\D/g, '').substring(0, 11);
        if (val.length > 0) {
            val = val.replace(/(\d{3})(\d)/, '$1.$2')
                     .replace(/(\d{3}\.\d{3})(\d)/, '$1.$2')
                     .replace(/(\d{3}\.\d{3}\.\d{3})(\d{1,2})$/, '$1-$2');
            $(this).val(val);
        }
    });
    $('#filtroAutor1').on('change', function() {
        const c = $('#termoPesquisaAutor1');
        c.val('');
        if ($(this).val() === 'CPF') { c.attr('maxlength', 14).attr('placeholder', '000.000.000-00'); }
        else { c.removeAttr('maxlength').attr('placeholder', 'Digite para pesquisar...'); }
    });

    // === SELEÇÃO DE AUTOR1 DA GRID ===
    $(document).on('click', '.btn-selecionar-autor1', function () {
        const id = $(this).data('id');
        currentAutor1Id = id;

        $.ajax({
            url: rotas.autor1.buscar + '/' + id,
            method: 'GET',
            success: function (response) {
                if (response.success) {
                    const c = response.data;
                    $('#autor1_id').val(c.IdCad);
                    $('#inputNomeAutor1').val(c.Nome || '');
                    $('#inputAlcunhaAutor1').val(c.Alcunha || '');

                    if (c.Nascimento) {
                        const partes = c.Nascimento.split('-');
                        if (partes.length === 3) {
                            $('#inputDataNascimentoAutor1').val(`${partes[2]}/${partes[1]}/${partes[0]}`);
                        } else {
                            $('#inputDataNascimentoAutor1').val(c.Nascimento);
                        }
                    } else {
                        $('#inputDataNascimentoAutor1').val('');
                    }

                    $('#inputIdadeAutor1').val(calcularIdade($('#inputDataNascimentoAutor1').val()));
                    $('#inputEstadoCivilAutor1').val(c.EstCivil || '');
                    $('#inputNaturalidadeAutor1').val(c.Naturalidade || '');
                    $('#inputProfissaoAutor1').val(c.Profissao || '');
                    $('#inputInstrucaoAutor1').val(c.Instrucao || '');
                    $('#inputRGAutor1').val(c.RG || '');
                    $('#inputCPFAutor1').val(c.CPF || '').trigger('input');
                    $('#inputTelefoneAutor1').val(c.Telefone || '(00) 00000-0000').trigger('input');
                    $('#inputMaeAutor1').val(c.Mae || '');
                    $('#inputPaiAutor1').val(c.Pai || '');
                    $('#inputEnderecoAutor1').val(c.Endereco || '');

                    // Dados Complementares
                    $('#inputTipoPenalAutor1').val(c.TipoPenal || '');
                    $('#inputFiancaAutor1').val(c.Fianca ? parseFloat(c.Fianca).toFixed(2) : '');
                    $('#inputFiancaExtAutor1').val(c.FiancaExt || '');
                    $('#inputFiancaPagoAutor1').prop('checked', !!c.FiancaPago);
                    $('#inputParenteAutor1').val(c.Parente || '');
                    $('#inputFamiliaAutor1').val(c.Familia || '');
                    $('#inputAdvogadoAutor1').val(c.Advogado || '');
                    $('#inputJuizMandadoAutor1').val(c.JuizMandado || '');
                    $('#inputComarcaMandadoAutor1').val(c.ComarcaMandado || '');
                    $('#inputNmandadoAutor1').val(c.Nmandado || '');
                    $('#inputDataMandadoAutor1').val(c.DataMandado || '');
                    $('#inputRecolherAutor1').val(c.Recolher || '');
                    $('#inputOfJuizAutor1').val(c.OfJuiz || '');
                    $('#inputOfPromotorAutor1').val(c.OfPromotor || '');
                    $('#inputOfDefensorAutor1').val(c.OfDefensor || '');
                    $('#inputOfCustodiaAutor1').val(c.OfCustodia || '');

                    // ✅ DISPARA CONVERSÃO DA FIANÇA EXISTENTE
                    $('#inputFiancaAutor1').trigger('input');

                    setFiancaBadge($('#inputFiancaPagoAutor1').prop('checked', !!c.FiancaPago).is(':checked'));
                    $('#btnEditarAutor1, #btnExcluirAutor1').prop('disabled', false);

                    // ✅ SALVAR VÍNCULO AO SELECIONAR AUTOR1 DA GRID
                    // ℹ️ NÃO salva vínculo aqui — apenas preenche. O chip é criado pelo botão Add.

                    // ✅ FOTO INSTANTÂNEA (sem AJAX extra)
                    $imgPreview.attr('src', c.foto_url || '/images/b_PCPE.png');
                } else {
                    mostrarErro(response.message || 'Erro ao buscar autor');
                }
            },
            error: function (xhr) {
                mostrarErro('Erro ao carregar autor: ' + (xhr.responseJSON?.message || 'Erro desconhecido'));
            }
        });
    });

    // ✅ FUNÇÃO PARA PREENCHER AUTOR1 VINCULADA (EXTERNA)
    window.preencherAutor1Vinculada = function (dados) {
        console.log('🔄 PREENCHENDO AUTOR1 DO VÍNCULO:', dados);

        currentAutor1Id = dados.IdCad;

        $('#autor1_id').val(dados.IdCad || '');
        $('#inputNomeAutor1').val(dados.Nome || '');
        $('#inputAlcunhaAutor1').val(dados.Alcunha || '');

        if (dados.Nascimento) {
            const dataNasc = new Date(dados.Nascimento);
            if (!isNaN(dataNasc.getTime())) {
                $('#inputDataNascimentoAutor1').val(dataNasc.toLocaleDateString('pt-BR'));

                // Calcular idade inline
                const hoje = new Date();
                let idade = hoje.getFullYear() - dataNasc.getFullYear();
                const m = hoje.getMonth() - dataNasc.getMonth();
                if (m < 0 || (m === 0 && hoje.getDate() < dataNasc.getDate())) {
                    idade--;
                }
                $('#inputIdadeAutor1').val(idade);
            }
        }

        $('#inputEstadoCivilAutor1').val(dados.EstCivil || dados.estado_civil || '');
        $('#inputNaturalidadeAutor1').val(dados.Naturalidade || dados.naturalidade || '');
        $('#inputProfissaoAutor1').val(dados.Profissao || dados.profissao || '');
        $('#inputInstrucaoAutor1').val(dados.Instrucao || dados.instrucao || dados.escolaridade || '');
        $('#inputRGAutor1').val(dados.RG || dados.rg || '');
        $('#inputCPFAutor1').val(dados.CPF || dados.cpf || '').trigger('input');
        // Preenche com (00) 00000-0000 se vazio, conforme solicitado
        $('#inputTelefoneAutor1').val(dados.Telefone || dados.telefone || '(00) 00000-0000').trigger('input');
        $('#inputMaeAutor1').val(dados.Mae || dados.mae || '');
        $('#inputPaiAutor1').val(dados.Pai || dados.pai || '');
        $('#inputEnderecoAutor1').val(dados.Endereco || dados.endereco || '');

        // Dados Complementares
        $('#inputTipoPenalAutor1').val(dados.TipoPenal || '');
        $('#inputFiancaAutor1').val(dados.Fianca ? parseFloat(dados.Fianca).toFixed(2) : '');
        $('#inputFiancaExtAutor1').val(dados.FiancaExt || '');
        $('#inputFiancaPagoAutor1').prop('checked', !!dados.FiancaPago);
        $('#inputParenteAutor1').val(dados.Parente || '');
        $('#inputFamiliaAutor1').val(dados.Familia || '');
        $('#inputAdvogadoAutor1').val(dados.Advogado || '');
        $('#inputJuizMandadoAutor1').val(dados.JuizMandado || '');
        $('#inputComarcaMandadoAutor1').val(dados.ComarcaMandado || '');
        $('#inputNmandadoAutor1').val(dados.Nmandado || '');
        $('#inputDataMandadoAutor1').val(dados.DataMandado || '');
        $('#inputRecolherAutor1').val(dados.Recolher || '');
        $('#inputOfJuizAutor1').val(dados.OfJuiz || '');
        $('#inputOfPromotorAutor1').val(dados.OfPromotor || '');
        $('#inputOfDefensorAutor1').val(dados.OfDefensor || '');
        $('#inputOfCustodiaAutor1').val(dados.OfCustodia || '');

        // ✅ DISPARA CONVERSÃO DA FIANÇA EXISTENTE
        $('#inputFiancaAutor1').trigger('input');

        setFiancaBadge($('#inputFiancaPagoAutor1').prop('checked', !!dados.FiancaPago).is(':checked'));
        $('#btnEditarAutor1, #btnExcluirAutor1').prop('disabled', false);

        console.log('✅ AUTOR1 VINCULADA PREENCHIDA - ID:', currentAutor1Id);

        // ✅ FOTO INSTANTÂNEA (sem AJAX extra)
        $imgPreview.attr('src', dados.foto_url || '/images/b_PCPE.png');
    };

    // === LIMPAR / NOVO AUTOR1 ===
    $('#btnNovoAutor1, #btnLimparAutor1').click(function () {
        currentAutor1Id = null;
        $('#formAutor1')[0].reset();
        $('#formDadosComplementares')[0].reset();
        $('#inputIdadeAutor1').val('');
        $('#inputDataMandadoAutor1').val('');
        $('#btnEditarAutor1, #btnExcluirAutor1').prop('disabled', true);

        // ✅ REMOVIDO: Excluir vínculo ao criar novo autor (conflitava com sistema de chips)
        // excluirVinculoBoeAutor1();
    });

    // === CRUD: SALVAR E EDITAR ===
    function enviarFormularioAutor1(url, metodo) {
        const cpf = $('#inputCPFAutor1').val();
        if (!validarCPF(cpf)) {
            mostrarErro('<strong>CPF:</strong> CPF inválido ou incompleto.');
            return;
        }

        // Serializa ambos os formulários
        const formPessoal = $('#formAutor1').serializeArray();
        const formComplementar = $('#formDadosComplementares').serializeArray();

        // Combina os dados dos dois formulários
        const dataObj = {};
        formPessoal.forEach(function (item) { dataObj[item.name] = item.value; });
        formComplementar.forEach(function (item) { dataObj[item.name] = item.value; });

        // Normaliza campo de fiança paga (checkbox)
        dataObj.FiancaPago = $('#inputFiancaPagoAutor1').is(':checked') ? 1 : 0;

        // Formata a fiança para decimal
        if (dataObj.Fianca) {
            dataObj.Fianca = parseFloat(dataObj.Fianca.replace(/\./g, '').replace(',', '.'));
        }

        if (metodo === 'PUT') {
            dataObj._method = 'PUT';
        }

        $('#btnSalvarAutor1, #btnEditarAutor1').prop('disabled', true);

        $.ajax({
            url: url,
            type: 'POST',
            data: dataObj,
            success: function (response) {
                if (response.success) {
                    currentAutor1Id = response.id || currentAutor1Id;
                    $('#autor1_id').val(currentAutor1Id || '');
                    mostrarSucesso(metodo === 'PUT' ? 'Autor atualizado com sucesso!' : 'Autor salvo com sucesso!');

                    // ✅ SALVAR VÍNCULO APÓS SALVAR/EDITAR AUTOR1
                    setTimeout(salvarVinculoBoeAutor1, 500);
                    // ✅ SALVAR DADOS COMPLEMENTARES POR PROCEDIMENTO (apfd_pessoas_detalhes)
                    salvarDadosComplementaresAutorPorProcedimento(currentAutor1Id);

                    // Atualizar grid
                    const nome = ($('#inputNomeAutor1').val() || '').trim();
                    const mae = ($('#inputMaeAutor1').val() || '').trim();
                    const alcunha = ($('#inputAlcunhaAutor1').val() || '').trim();
                    const rg = ($('#inputRGAutor1').val() || '').trim();
                    const cpfFormatado = ($('#inputCPFAutor1').val() || '').trim();
                    const id = currentAutor1Id;
                    const $tbody = $('#tabelaResultadosAutor1 tbody');

                    const maeHtml = mae ? `<span class="text-secondary" style="font-size: 0.83rem;">${mae}</span>` : '<span class="text-muted small">-</span>';
                    const alcunhaHtml = alcunha ? `<span class="text-secondary" style="font-size: 0.83rem;">${alcunha}</span>` : '<span class="text-muted small">-</span>';
                    const rgHtml = rg ? `<span class="badge-rg">${rg}</span>` : '<span class="text-muted small">-</span>';
                    const cpfHtml = cpfFormatado ? `<span class="badge-cpf">${cpfFormatado}</span>` : '<span class="text-muted small">-</span>';

                    if (metodo === 'POST') {
                        if ($tbody.find('td[colspan]').length || $tbody.text().includes('Nenhum') || $tbody.text().includes('Digite um termo')) {
                            $tbody.empty();
                        }

                        const $novaLinha = $(`
                            <tr class="table-success">
                                <td><div class="fw-bold text-dark" style="font-size: 0.85rem;">${nome}</div></td>
                                <td>${maeHtml}</td>
                                <td>${alcunhaHtml}</td>
                                <td>${rgHtml}</td>
                                <td>${cpfHtml}</td>
                                <td class="text-center">
                                    <button type="button" class="btn btn-sm btn-primary btn-selecionar-autor1 px-2 py-1 shadow-xs fw-semibold" data-id="${id}" title="Selecionar e preencher este cadastro">
                                        <i class="bi bi-check2-circle me-1"></i> Selecionar
                                    </button>
                                </td>
                            </tr>
                        `);

                        $tbody.prepend($novaLinha);
                        setTimeout(() => $novaLinha.removeClass('table-success'), 2000);
                    } else {
                        const $btn = $(`button.btn-selecionar-autor1[data-id="${id}"]`);
                        if ($btn.length) {
                            const $tr = $btn.closest('tr');
                            $tr.find('td').eq(0).html(`<div class="fw-bold text-dark" style="font-size: 0.85rem;">${nome}</div>`);
                            $tr.find('td').eq(1).html(maeHtml);
                            $tr.find('td').eq(2).html(alcunhaHtml);
                            $tr.find('td').eq(3).html(rgHtml);
                            $tr.find('td').eq(4).html(cpfHtml);
                            $tr.addClass('table-success');
                            setTimeout(() => $tr.removeClass('table-success'), 2000);
                        } else {
                            if ($tbody.find('td[colspan]').length || $tbody.text().includes('Nenhum') || $tbody.text().includes('Digite um termo')) {
                                $tbody.empty();
                            }
                            const $novaLinha = $(`
                                <tr class="table-success">
                                    <td><div class="fw-bold text-dark" style="font-size: 0.85rem;">${nome}</div></td>
                                    <td>${maeHtml}</td>
                                    <td>${alcunhaHtml}</td>
                                    <td>${rgHtml}</td>
                                    <td>${cpfHtml}</td>
                                    <td class="text-center">
                                        <button type="button" class="btn btn-sm btn-primary btn-selecionar-autor1 px-2 py-1 shadow-xs fw-semibold" data-id="${id}" title="Selecionar e preencher este cadastro">
                                            <i class="bi bi-check2-circle me-1"></i> Selecionar
                                        </button>
                                    </td>
                                </tr>
                            `);
                            $tbody.prepend($novaLinha);
                            setTimeout(() => $novaLinha.removeClass('table-success'), 2000);
                        }
                    }

                    $('#btnEditarAutor1, #btnExcluirAutor1').prop('disabled', false);
                } else {
                    mostrarErro(response.message || 'Erro ao processar');
                }
            },
            error: function (xhr) {
                const messages = [];
                if (xhr.status === 422) {
                    const errors = xhr.responseJSON?.errors;
                    if (errors) {
                        for (const field in errors) {
                            errors[field].forEach(function (msg) {
                                if (msg.toLowerCase().includes('cpf') && msg.toLowerCase().includes('cadastrado')) {
                                    messages.push('Já existe um registro com esse CPF.');
                                } else {
                                    messages.push('<strong>' + field + ':</strong> ' + msg);
                                }
                            });
                        }
                    } else if (xhr.responseJSON?.message) {
                        const msg = xhr.responseJSON.message;
                        messages.push(msg.toLowerCase().includes('cpf') && msg.toLowerCase().includes('cadastrado') ? 'Já existe um registro com esse CPF.' : msg);
                    }
                } else {
                    messages.push(xhr.responseJSON?.message || 'Erro ao processar');
                }
                mostrarErro(messages.join('<br>'));
            },
            complete: function () {
                $('#btnSalvarAutor1, #btnEditarAutor1').prop('disabled', false);
            }
        });
    }

    $('#btnSalvarAutor1').click(function () {
        enviarFormularioAutor1(rotas.autor1.salvar, 'POST');
    });

    $('#btnEditarAutor1').click(function () {
        const nome = $('#inputNomeAutor1').val().trim();
        const autor1Id = $('#autor1_id').val() || currentAutor1Id;

        if (!nome) {
            mostrarErro('Preencha o nome do autor antes de editar!');
            return;
        }

        if (!autor1Id) {
            mostrarErro('Selecione um autor para editar!');
            return;
        }

        console.log('✏️ EDITANDO AUTOR1 ID:', autor1Id);
        currentAutor1Id = autor1Id;
        enviarFormularioAutor1(rotas.autor1.atualizar + '/' + autor1Id, 'PUT');
    });

    // === ATALHO DIRETO: INTIMAR ESTE AUTOR/INVESTIGADO ===
    $('#btnIntimarAutor1').click(function () {
        const nome = $('#inputNomeAutor1').val()?.trim();
        if (!nome) {
            mostrarErro('Preencha ou selecione um autor/investigado antes de intimar!');
            return;
        }

        const telefone = $('#inputTelefoneAutor1').val()?.trim() || '';
        const endereco = $('#inputEnderecoAutor1').val()?.trim() || '';
        const boe = $('#inputBOE').val()?.trim() || '';
        const condicao = 'INVESTIGADO';

        const params = new URLSearchParams({
            nome: nome,
            telefone: telefone,
            endereco: endereco,
            boe: boe,
            condicao: condicao
        });

        window.open('/intimacao?' + params.toString(), '_blank');
    });

    // === CRUD: EXCLUIR ===
    // === CRUD: EXCLUIR ===
    $('#btnExcluirAutor1').click(function () {
        const autor1Id = $('#autor1_id').val() || currentAutor1Id;

        if (!autor1Id) {
            mostrarErro('Selecione um autor para excluir!');
            return;
        }

        window.confirmarExclusaoGenerica('Tem certeza que deseja excluir este autor?', function () {
            const autor1Id = $('#autor1_id').val() || currentAutor1Id;
            if (!autor1Id) return;

            const termoPesquisa = $('#termoPesquisaAutor1').val().trim();
            const filtro = $('#filtroAutor1').val();
            const boe = $('#inputBOE').val().trim();

            if (boe && boe !== 'N/A') {
                $.ajax({
                    url: '/boe/vinculos/excluir-autor1/' + encodeURIComponent(boe),
                    method: 'DELETE',
                    data: {
                        _token: $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function (responseVinculo) {
                        console.log(responseVinculo.success ? '✅ VÍNCULO EXCLUÍDO' : 'ℹ️ Vínculo não encontrado');
                        excluirRegistroAutor1();
                    },
                    error: function (xhr) {
                        console.error('❌ ERRO AO EXCLUIR VÍNCULO:', xhr.responseJSON);
                        excluirRegistroAutor1();
                    }
                });
            } else {
                excluirRegistroAutor1();
            }

            function excluirRegistroAutor1() {
                $.ajax({
                    url: rotas.autor1.excluir + '/' + autor1Id,
                    method: 'DELETE',
                    data: { _token: $('meta[name="csrf-token"]').attr('content') },
                    success: function (response) {
                        if (response.success) {
                            $('#modalConfirmacaoGenerico').modal('hide');
                            mostrarSucesso('Autor excluído com sucesso!');

                            $('#formAutor1')[0].reset();
                            $('#formDadosComplementares')[0].reset();
                            $('#inputIdadeAutor1').val('');
                            $('#inputDataMandadoAutor1').val('');
                            $('#btnEditarAutor1, #btnExcluirAutor1').prop('disabled', true);
                            currentAutor1Id = null;

                            $(`button.btn-selecionar-autor1[data-id="${autor1Id}"]`).closest('tr').remove();

                            if ($('#tabelaResultadosAutor1 tbody tr').length === 0) {
                                $('#tabelaResultadosAutor1 tbody').html('<tr><td colspan="6" class="text-center">Nenhum autor encontrado.</td></tr>');
                            }

                            if (termoPesquisa && $('#tabelaResultadosAutor1 tbody tr td').text().includes('Nenhum')) {
                                carregarGridAutor1(filtro, termoPesquisa);
                            }
                        } else {
                            mostrarErro(response.message);
                        }
                    },
                    error: function (xhr) {
                        mostrarErro('Erro ao excluir: ' + (xhr.responseJSON?.message || 'Erro desconhecido'));
                    }
                });
            }
        });
    });

    // === FUNÇÕES DE MODAL ===
    // Usam window.mostrarSucesso e window.mostrarErro definidos em script.js

    function setFiancaBadge(checked) {
        const $b = $('#badgeFiancaPagoAutor1');
        if (!$b.length) return;
        if (checked) {
            $b.text('PAGA').removeClass('bg-secondary bg-danger').addClass('bg-success');
        } else {
            $b.text('NÃO PAGA').removeClass('bg-secondary bg-success').addClass('bg-danger');
        }
    }
    $('#inputFiancaPagoAutor1').on('change', function () {
        setFiancaBadge($(this).is(':checked'));
    });

    // === IMPRESSÃO DE DOCUMENTOS AUTOR1 (ASYNC VERSION) ===
    $('#btnImprimirDocumentoAutor1').click(async function () {
        const nome = $('#inputNomeAutor1').val();
        const documentoSelecionado = $('#termoDocumentoAutor1').val().trim().toUpperCase();

        if (!nome) {
            mostrarErro('Por favor, preencha o nome do autor.');
            return;
        }
        if (!documentoSelecionado) {
            mostrarErro('Por favor, selecione ou digite o nome do documento.');
            return;
        }

        if (typeof rotasImpressaoAutor1 === 'undefined') {
            mostrarErro('Rotas de impressão não configuradas.');
            return;
        }

        if (!rotasImpressaoAutor1[documentoSelecionado]) {
            mostrarErro(`Documento "${documentoSelecionado}" não está configurado!`);
            return;
        }

        const originalBtnText = $(this).html();
        $(this).html('<span class="spinner-border spinner-border-sm"></span> Gerando...').prop('disabled', true);

        try {
            // ✅ CAPTURA CENTRALIZADA E ROBUSTA (Chips + Formulários)
            let dados = DocumentoService.capturarDadosGlobais();

            // ✅ SOBREPOSIÇÃO COM DADOS ATUAIS DA ABA (Garante que o que foi digitado agora seja usado)
            const dadosAtuaisAutor = {
                nome: $('#inputNomeAutor1').val(),
                alcunha: ($('#inputAlcunhaAutor1').val() || '').toUpperCase(),
                nascimento: $('#inputDataNascimentoAutor1').val(),
                idade: $('#inputIdadeAutor1').val(),
                rg: $('#inputRGAutor1').val(),
                cpf: $('#inputCPFAutor1').val(),
                mae: ($('#inputMaeAutor1').val() || '').toUpperCase(),
                pai: ($('#inputPaiAutor1').val() || '').toUpperCase(),
                endereco: ($('#inputEnderecoAutor1').val() || '').toUpperCase(),
                profissao: ($('#inputProfissaoAutor1').val() || '').toUpperCase(),
                naturalidade: ($('#inputNaturalidadeAutor1').val() || '').toUpperCase(),
                estcivil: ($('#inputEstadoCivilAutor1').val() || '').toUpperCase(),
                instrucao: ($('#inputInstrucaoAutor1').val() || '').toUpperCase(),
                telefone: $('#inputTelefoneAutor1').val(),
                // Dados específicos de autor
                tipopenal: ($('#inputTipoPenalAutor1').val() || ''),
                fianca: $('#inputFiancaAutor1').val(),
                fianca_ext: ($('#inputFiancaExtAutor1').val() || '').toUpperCase(),
                fianca_pago: $('#inputFiancaPagoAutor1').is(':checked'),
                nmandado: $('#inputNmandadoAutor1').val(),
                datamandado: $('#inputDataMandadoAutor1').val(),
                parente: ($('#inputParenteAutor1').val() || '').toUpperCase(),
                familia: ($('#inputFamiliaAutor1').val() || '').toUpperCase(),
                advogado: ($('#inputAdvogadoAutor1').val() || '').toUpperCase()
            };

            // Mescla no objeto principal e também no objeto autor1 para compatibilidade
            Object.assign(dados, dadosAtuaisAutor);
            dados.autor1 = dadosAtuaisAutor;

            const rota = rotasImpressaoAutor1[documentoSelecionado];
            console.log('🚀 Enviando para DocumentoService:', { documentoSelecionado, dados });

            // Usa o DocumentoService para gerar (trata POST e Cache automaticamente)
            DocumentoService.gerar(rota, dados);

        } catch (error) {
            console.error(error);
            mostrarErro('Erro ao preparar documento: ' + error.message);
        } finally {
            $(this).html(originalBtnText).prop('disabled', false);
        }
    });

    // === AUTOCOMPLETE PARA DOCUMENTOS ===
    (function () {
        const documentos = [
            "TERMO DE INTERROGATORIO",
            "AAFAI - AUTOR",
            "APFD - AUTOR",
            "NOTA DE CULPA",
            "NOTA DE CIENCIA - GARANTIAS CONSTITUCIONAIS",
            "AUTO DE APRESENTACAO E APREENSAO",
            "TERMO DE RESTITUICAO",
            "TERMO DE RENUNCIA E DESISTENCIA DE REPRESENTACAO",
            "TERMO DE REPRESENTACAO",
            "TERMO DE COMPROMISSO",
            "TERMO DE LIBERACAO DE MENOR - INFRATOR",
            "LAUDO TRAUMATOLOGICO",
            "LAUDO TRAUMATOLOGICO IML",
            "CERTIDAO DE ASSINATURA INDIVIDUAL",
            "CERTIDAO NADA CONSTA POLICIA AGIL",
            "AUTO CIRCUNSTACIADO - AUTOR",
            "PERICIA PAPILOSCOPICA EM PESSOA",
            "COMUNICACAO DE APFD",
            "COMUNICACAO DE APFD - UNICO OFICIO",
            "MANDADO DE PRISAO - OFICIOS",
            "MANDADO DE PRISAO - OFICIO FAMILIA",
            "APFD - OFICIO FAMILIA",
            "MANDADO DE PRISAO - RECOLHIMENTO"
        ];

        let selectedIndex = -1;
        let sugestoesAtuais = [];
        const $inputDocumento = $('#termoDocumentoAutor1');
        const $sugestoesContainer = $('#sugestoesDocumentosAutor1');

        function filtrarSugestoes(termo) {
            if (!termo) return [];
            termo = termo.toUpperCase();
            return documentos.filter(doc => doc.toUpperCase().includes(termo));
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
                });

                $sugestoesContainer.append($item);
            });

            $sugestoesContainer.show();
        }

        $inputDocumento.on('input', function () {
            mostrarSugestoes(filtrarSugestoes($(this).val().trim()));
        });

        $inputDocumento.on('keydown', function (e) {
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

        $(document).on('click', function (e) {
            if (!$inputDocumento.is(e.target) &&
                !$sugestoesContainer.is(e.target) &&
                !$sugestoesContainer.has(e.target).length) {
                $sugestoesContainer.hide();
            }
        });

        $inputDocumento.on('blur', function () {
            setTimeout(() => $sugestoesContainer.hide(), 150);
        });
    })();

    // ==========================================
    // LÓGICA DE FOTOS E GALERIA DO AUTOR1
    // ==========================================
    const $btnUpload = $('#btnUploadFotoAutor1');
    const $inputFoto = $('#inputFotoAutor1');
    const $imgPreview = $('#previewFotoAutor1');
    const $btnGaleria = $('#btnGaleriaAutor1');

    let cropperInstance = null;

    $btnUpload.click(function() {
        const idAutor = currentAutor1Id || $('#autor1_id').val();
        if (!idAutor) {
            alert('Por favor, salve ou selecione o Autor primeiro!');
            return;
        }
        $inputFoto.click();
    });

    // Função que abre o modal de recorte
    function abrirModalRecorte(imageURL) {
        const idAutor = currentAutor1Id || $('#autor1_id').val();
        if (!idAutor) {
            alert('Por favor, salve ou selecione o Autor primeiro antes de colar uma foto!');
            return;
        }
        
        $('#imageToCrop').attr('src', imageURL);
        $('#modalCropEnvolvido').modal('show');
    }

    // Quando o arquivo é selecionado
    $inputFoto.change(function(e) {
        const file = this.files[0];
        if (!file) return;

        const reader = new FileReader();
        reader.onload = function(event) {
            abrirModalRecorte(event.target.result);
        };
        reader.readAsDataURL(file);
        
        // Limpar o input para permitir selecionar a mesma imagem se cancelar
        $inputFoto.val('');
    });

    // Captura o CTRL + V em qualquer lugar da tela
    $(window).on('paste', function(e) {
        // Verifica se a aba de dados pessoais do Autor está visível
        if (!$('#dados-autor1').hasClass('active')) return;

        const items = (e.originalEvent.clipboardData || e.clipboardData).items;
        for (let i = 0; i < items.length; i++) {
            if (items[i].type.indexOf('image') === 0) {
                const blob = items[i].getAsFile();
                const reader = new FileReader();
                reader.onload = function(event) {
                    abrirModalRecorte(event.target.result);
                };
                reader.readAsDataURL(blob);
                e.preventDefault(); // Evita colar o texto ou imagem em inputs
                break;
            }
        }
    });

    // Inicializa ou destrói o Cropper quando o modal abre/fecha
    $('#modalCropEnvolvido').on('shown.bs.modal', function() {
        const image = document.getElementById('imageToCrop');
        if (cropperInstance) {
            cropperInstance.destroy();
        }
        cropperInstance = new Cropper(image, {
            aspectRatio: 3 / 4, // Formato Retrato (Mugshot)
            viewMode: 1,
            autoCropArea: 0.9,
            minContainerHeight: 400
        });
    }).on('hidden.bs.modal', function() {
        if (cropperInstance) {
            cropperInstance.destroy();
            cropperInstance = null;
        }
        $('#imageToCrop').attr('src', '');
    });

    // Ao confirmar o corte, envia para o backend
    $('#btnConfirmCrop').click(function() {
        if (!cropperInstance) return;

        const idAutor = currentAutor1Id || $('#autor1_id').val();
        const $btnConfirm = $(this);
        $btnConfirm.prop('disabled', true).html('<i class="spinner-border spinner-border-sm"></i> Salvando...');

        cropperInstance.getCroppedCanvas({
            maxWidth: 800,
            maxHeight: 1066
        }).toBlob(function(blob) {
            const formData = new FormData();
            formData.append('foto', blob, 'pasted_image.jpg'); // O nome não importa tanto
            formData.append('tipo_envolvido', 'Autor');
            formData.append('envolvido_id', idAutor);

            $.ajax({
                url: '/envolvidos-fotos',
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    if(response.success) {
                        $imgPreview.attr('src', response.data.url);
                        window.mostrarSucesso('Foto recortada e salva com sucesso!');
                        $('#modalCropEnvolvido').modal('hide');
                    }
                },
                error: function(xhr) {
                    window.mostrarErro('Erro ao fazer upload da foto.');
                },
                complete: function() {
                    $btnConfirm.prop('disabled', false).html('<i class="bi bi-crop"></i> Cortar e Salvar');
                }
            });
        }, 'image/jpeg', 0.85); // Salva como JPG com 85% de qualidade
    });

    // Função para carregar a foto ao selecionar autor da grid
    window.carregarFotoPerfilAutor = function(autorId) {
        console.log('📸 carregarFotoPerfilAutor CHAMADA com ID:', autorId);
        $.ajax({
            url: '/envolvidos-fotos',
            method: 'GET',
            data: { tipo_envolvido: 'Autor', envolvido_id: autorId },
            success: function(response) {
                console.log('📸 Resposta da API de fotos:', JSON.stringify(response));
                if(response.success && response.data && response.data.length > 0) {
                    const principal = response.data.find(f => f.is_principal == 1) || response.data[0];
                    console.log('📸 Foto principal encontrada, URL:', principal.url);
                    // Pré-carrega a imagem para transição suave
                    const img = new Image();
                    img.onload = function() {
                        $imgPreview.attr('src', principal.url);
                    };
                    img.src = principal.url;
                } else {
                    console.log('📸 Nenhuma foto encontrada para este autor');
                    $imgPreview.attr('src', '/images/b_PCPE.png');
                }
            },
            error: function(xhr) {
                console.error('📸 ERRO ao buscar fotos:', xhr.status, xhr.responseText);
                $imgPreview.attr('src', '/images/b_PCPE.png');
            }
        });
    }

    // Carregar foto automaticamente se a página iniciar com um autor preenchido
    // Usa um timeout maior para garantir que os vínculos tiveram tempo de preencher o formulário
    setTimeout(() => {
        const idInicial = currentAutor1Id || $('#autor1_id').val();
        if (idInicial) {
            console.log('📸 Auto-carregando foto do autor inicial:', idInicial);
            window.carregarFotoPerfilAutor(idInicial);
        }
    }, 2000);

    $('#btnNovoAutor1, #btnLimparAutor1').click(function () {
        $imgPreview.attr('src', '/images/b_PCPE.png');
    });

    // === DADOS COMPLEMENTARES POR PROCEDIMENTO (apfd_pessoas_detalhes) ===
    function coletarDadosComplementaresAutor1() {
        let fiancaVal = ($('#inputFiancaAutor1').val() || '').trim();
        if (fiancaVal) {
            const num = parseFloat(fiancaVal.replace(/\./g, '').replace(',', '.'));
            fiancaVal = isNaN(num) ? '' : num.toFixed(2);
        }
        return {
            TipoPenal: ($('#inputTipoPenalAutor1').val() || '').trim(),
            Nmandado: ($('#inputNmandadoAutor1').val() || '').trim(),
            DataMandado: ($('#inputDataMandadoAutor1').val() || '').trim(),
            Fianca: fiancaVal,
            FiancaExt: ($('#inputFiancaExtAutor1').val() || '').trim(),
            FiancaPago: $('#inputFiancaPagoAutor1').is(':checked') ? 1 : 0,
            Parente: ($('#inputParenteAutor1').val() || '').trim(),
            Familia: ($('#inputFamiliaAutor1').val() || '').trim(),
            Advogado: ($('#inputAdvogadoAutor1').val() || '').trim()
        };
    }

    function preencherDadosComplementaresAutor1(dc) {
        if (!dc || typeof dc !== 'object') {
            $('#inputTipoPenalAutor1, #inputNmandadoAutor1, #inputDataMandadoAutor1, #inputFiancaAutor1, #inputFiancaExtAutor1, #inputParenteAutor1, #inputFamiliaAutor1, #inputAdvogadoAutor1').val('');
            $('#inputFiancaPagoAutor1').prop('checked', false);
            setFiancaBadge(false);
            return;
        }
        $('#inputTipoPenalAutor1').val(dc.TipoPenal || dc.tipopenal || '');
        $('#inputNmandadoAutor1').val(dc.Nmandado || dc.nmandado || '');
        $('#inputDataMandadoAutor1').val(dc.DataMandado || dc.datamandado || '');

        let fianca = dc.Fianca || dc.fianca || '';
        if (fianca !== '' && !isNaN(parseFloat(String(fianca).replace(',', '.')))) {
            const num = parseFloat(String(fianca).replace(',', '.'));
            fianca = num > 0 ? num.toFixed(2).replace('.', ',').replace(/\d(?=(\d{3})+\,)/g, '$&.') : '';
        }
        $('#inputFiancaAutor1').val(fianca).trigger('input');
        if (dc.FiancaExt || dc.fianca_ext) {
            $('#inputFiancaExtAutor1').val(dc.FiancaExt || dc.fianca_ext);
        } else if (!fianca) {
            $('#inputFiancaExtAutor1').val('');
        }

        const pago = (dc.FiancaPago == 1 || dc.FiancaPago === true || dc.fianca_pago == 1 || dc.fianca_pago === true);
        $('#inputFiancaPagoAutor1').prop('checked', pago);
        setFiancaBadge(pago);

        $('#inputParenteAutor1').val(dc.Parente || dc.parente || '');
        $('#inputFamiliaAutor1').val(dc.Familia || dc.familia || '');
        $('#inputAdvogadoAutor1').val(dc.Advogado || dc.advogado || '');
    }

    function salvarDadosComplementaresAutorPorProcedimento(pessoaId) {
        const boe = ($('#inputBOE').val() || '').trim();
        if (!boe || boe === 'N/A' || !pessoaId) return;

        const dadosComp = coletarDadosComplementaresAutor1();

        $.ajax({
            url: '/apfd/detalhes/salvar',
            type: 'POST',
            data: {
                boe: boe,
                pessoa_id: pessoaId,
                papel: 'AUTOR',
                dados_complementares: dadosComp
            },
            success: function (resp) {
                if (resp && resp.success && window.OcorrenciasApp && OcorrenciasApp.vinculos && Array.isArray(OcorrenciasApp.vinculos.autores)) {
                    const vinc = OcorrenciasApp.vinculos.autores.find(v => String(v.pessoa_id) === String(pessoaId));
                    if (vinc) {
                        vinc.detalhes = Object.assign({}, vinc.detalhes || {}, dadosComp);
                        if (typeof OcorrenciasApp.sincronizarComChipsModule === 'function') {
                            OcorrenciasApp.sincronizarComChipsModule();
                        }
                    }
                }
            },
            error: function (xhr) {
                console.warn('⚠️ Falha ao salvar dados complementares do Autor por procedimento:', xhr.responseJSON?.message || xhr.status);
            }
        });
    }

    function carregarDadosComplementaresAutorPorProcedimento(pessoaId) {
        const boe = ($('#inputBOE').val() || '').trim();
        if (!boe || boe === 'N/A' || !pessoaId) return;

        $.ajax({
            url: `/apfd/detalhes/por-boe/${encodeURIComponent(boe)}/${pessoaId}/AUTOR`,
            type: 'GET',
            success: function (resp) {
                if (resp && resp.success && resp.data) {
                    preencherDadosComplementaresAutor1(resp.data.dados_complementares || null);
                }
            }
        });
    }

    // Intercepta qualquer busca de Autor (/autor1/buscar/{id}) — chip ou grid — para carregar os dados complementares DESTE BOE
    $(document).ajaxSuccess(function (event, xhr, settings) {
        if (settings && settings.url && settings.url.indexOf('/autor1/buscar/') !== -1) {
            const match = settings.url.match(/\/autor1\/buscar\/(\d+)/);
            if (match && match[1]) {
                const pid = match[1];
                setTimeout(function () {
                    carregarDadosComplementaresAutorPorProcedimento(pid);
                }, 80);
            }
        }
    });

    // A Galeria agora é gerenciada de forma unificada pelo script fotos_envolvidos.js

});
