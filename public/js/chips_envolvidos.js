/**
 * SISTEMA DE CHIPS PARA MÚLTIPLOS ENVOLVIDOS
 * Permite adicionar várias vítimas, autores, testemunhas e condutores
 * usando chips azuis estilo Bootstrap
 */

console.log('🎯 Sistema de Chips de Envolvidos carregado!');

// Arrays para armazenar os envolvidos
window.envolvidosChips = {
    vitimas: [],
    autores: [],
    testemunhas: [],
    condutores: [],
    outros: []
};

// =============================================
// FUNÇÕES PARA ADICIONAR CHIPS
// =============================================

/**
 * ✅ COLABORAÇÃO EM TEMPO REAL:
 * Quando o usuário NÃO é dono, envia automaticamente uma sugestão ao servidor.
 * O chip aparece em LARANJA (pendente) para o dono validar.
 */
function sugerirVinculoEmTempoReal(nome, tipoPlural) {
    const app = window.OcorrenciasApp;
    if (!app || app.isOwner !== false) return; // Só para colaboradores

    const boe = $('#inputBOE').val();
    if (!boe) return;

    const tipoMap = {
        vitimas: 'VITIMA', autores: 'AUTOR',
        testemunhas: 'TESTEMUNHA', condutores: 'CONDUTOR', outros: 'OUTRO'
    };
    const tipo = tipoMap[tipoPlural] || 'OUTRO';

    $.ajax({
        url: '/boe/vinculos/sugerir',
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
        data: { boe, nome, tipo },
        success: (resp) => {
            if (resp.success) {
                const idx = (app.envolvidos[tipoPlural] || []).indexOf(nome);
                if (idx >= 0) {
                    app.vinculos[tipoPlural] = app.vinculos[tipoPlural] || [];
                    app.vinculos[tipoPlural][idx] = {
                        nome: nome,
                        pessoa_id: resp.pessoa_id,
                        vinculo_id: resp.vinculo_id,
                        status_aprovacao: 'pendente',
                        criado_por_nome: null
                    };
                    app.atualizarChips(tipoPlural);
                }
                console.log(`✅ [Colaboração] Sugestão enviada: ${nome} (${tipo}) no BOE ${boe}`);
            } else {
                console.warn('[Colaboração] Sugestão rejeitada pelo servidor:', resp.message);
            }
        },
        error: (xhr) => {
            console.error('[Colaboração] Erro ao sugerir:', xhr.responseJSON?.message || 'Erro desconhecido');
        }
    });
}

// ✅ NOVA FUNÇÃO: Limpar campos do formulário sem disparar eventos destrutivos
window.limparCamposEnvolvido = function(tipo) {
    console.log(`🧹 Limpando campos de: ${tipo}`);
    const seletores = {
        vitimas: ['#inputNomeVitima1', '#vitima1_id', '#inputAlcunhaVitima1', '#inputRGVitima1', '#inputCPFVitima1', '#formVitima1'],
        autores: ['#inputNomeAutor1', '#autor1_id', '#inputAlcunhaAutor1', '#inputRGAutor1', '#inputCPFAutor1', '#formAutor1'],
        testemunhas: ['#inputNomeTestemunha1', '#testemunha1_id', '#inputAlcunhaTestemunha1', '#inputRGTestemunha1', '#inputCPFTestemunha1', '#formTestemunha1'],
        condutores: ['#inputNomeCondutor', '#condutor_id', '#inputAlcunha', '#inputRG', '#inputCPF', '#inputDataNascimento', '#inputIdade', '#formCondutor'],
        outros: ['#inputNomeOutro', '#outro_id', '#inputDescricaoOutro', '#formOutro']
    };

    const ids = seletores[tipo];
    if (ids) {
        ids.forEach(s => {
            const el = $(s);
            if (el.is('form')) {
                try { el[0].reset(); } catch(e) {}
            } else {
                el.val('');
            }
        });
    }
    
    // ✅ RESET DA FOTO ao limpar campos
    const fotoMap = {
        vitimas: '#previewFotoVitima1',
        autores: '#previewFotoAutor1',
        testemunhas: '#previewFotoTestemunha1',
        condutores: '#previewFotoCondutor',
        outros: '#previewFotoOutro'
    };
    if (fotoMap[tipo]) {
        $(fotoMap[tipo]).attr('src', '/images/b_PCPE.png');
    }

    // Remove classes de validação se existirem
    $(`.is-valid, .is-invalid`).removeClass('is-valid is-invalid');
};

/**
 * Adiciona uma vítima como chip

 */
window.salvarVinculoAutomatico = function(tipoEnum, tipoArray, pessoa_id, nome) {
    const boeSelecionado = $('#inputBOE').val() ? $('#inputBOE').val().trim() : null;

    if (!window.OcorrenciasApp.envolvidos[tipoArray].includes(nome)) {
        window.OcorrenciasApp.envolvidos[tipoArray].push(nome);
        window.OcorrenciasApp.vinculos = window.OcorrenciasApp.vinculos || {};
        window.OcorrenciasApp.vinculos[tipoArray] = window.OcorrenciasApp.vinculos[tipoArray] || [];
        
        // Inserção temporária (otimista) no frontend
        const statusInicial = window.OcorrenciasApp.isOwner === false ? 'pendente' : 'aprovado';
        window.OcorrenciasApp.vinculos[tipoArray].push({ 
            nome: nome, 
            pessoa_id: pessoa_id,
            status_aprovacao: statusInicial 
        });

        // SALVAMENTO IMEDIATO no banco de dados!
        const idValido = (pessoa_id && parseInt(pessoa_id, 10) > 0 && parseInt(pessoa_id, 10) < 1000000000000)
            ? parseInt(pessoa_id, 10)
            : '';
        if (boeSelecionado && boeSelecionado !== 'N/A' && (idValido || (nome && window.OcorrenciasApp.isOwner !== false))) {
            console.log('🔄 Salvando vínculo automaticamente do botão + Add...', tipoEnum);
            $.ajax({
                url: '/boe/vinculos/adicionar',
                method: 'POST',
                data: {
                    boe: boeSelecionado,
                    pessoa_id: idValido,
                    nome: nome,
                    tipo: tipoEnum,
                    _token: $('meta[name="csrf-token"]').attr('content')
                },
                success: function (res) {
                    if (res.success) {
                        console.log('✅ Vínculo salvo automático. Recarregando vinculações...');
                        window.OcorrenciasApp.carregarVinculosDoBoe(boeSelecionado);
                    }
                }
            });
        }
    }
    window.OcorrenciasApp.atualizarChips(tipoArray);
    sugerirVinculoEmTempoReal(nome, tipoArray);
};

window.adicionarVitimaChip = function () {
    const nome = $('#inputNomeVitima1').val().trim();
    const id = $('#vitima1_id').val();

    if (!nome) {
        window.mostrarAlerta('Por favor, preencha o nome da vítima');
        return;
    }

    // Verifica se já existe
    if (window.envolvidosChips.vitimas.find(v => v.nome === nome)) {
        window.mostrarAlerta('Esta vítima já foi adicionada');
        return;
    }

    // Adiciona ao array
    const vitima = {
        id: id || Date.now(),
        nome: nome,
        alcunha: $('#inputAlcunhaVitima1').val(),
        rg: $('#inputRGVitima1').val(),
        cpf: $('#inputCPFVitima1').val(),
        idade: $('#inputIdadeVitima1').val(),
        dados: $('#formVitima1').serializeArray()
    };

    window.envolvidosChips.vitimas.push(vitima);

    // Sincroniza com OcorrenciasApp e salva vínculo automaticamente se tiver ID de banco
    if (window.OcorrenciasApp && window.OcorrenciasApp.envolvidos) {
        window.salvarVinculoAutomatico('VITIMA', 'vitimas', id, vitima.nome);
    } else {
        // Fallback
        criarChip('vitima', vitima.nome, vitima.id);
    }

        // ✅ CORREÇÃO: Limpa o formulário sem disparar o botão de exclusão legado
        window.limparCamposEnvolvido('vitimas');

    // Mensagem de sucesso
    window.mostrarSucesso('Vítima adicionada com sucesso!');
    if (window.ocTabs && typeof window.ocTabs.closeTab === 'function') {
        window.ocTabs.closeTab('tab-vitima', 'tabLinkVitima');
    }
};

/**
 * Adiciona um autor como chip
 */
window.adicionarAutorChip = function () {
    const nome = $('#inputNomeAutor1').val().trim();
    const id = $('#autor1_id').val();

    if (!nome) {
        window.mostrarAlerta('Por favor, preencha o nome do autor');
        return;
    }

    // Verifica se já existe
    if (window.envolvidosChips.autores.find(a => a.nome === nome)) {
        window.mostrarAlerta('Este autor já foi adicionado');
        return;
    }

    // Adiciona ao array
    const autor = {
        id: id || Date.now(),
        nome: nome,
        alcunha: $('#inputAlcunhaAutor1').val(),
        rg: $('#inputRGAutor1').val(),
        cpf: $('#inputCPFAutor1').val(),
        idade: $('#inputIdadeAutor1').val(),
        dados: $('#formAutor1').serializeArray()
    };

    window.envolvidosChips.autores.push(autor);

    // Sincroniza com OcorrenciasApp e salva vínculo automaticamente se tiver ID de banco
    if (window.OcorrenciasApp && window.OcorrenciasApp.envolvidos) {
        window.salvarVinculoAutomatico('AUTOR', 'autores', id, autor.nome);
    } else {
        // Fallback
        criarChip('autor', autor.nome, autor.id);
    }

    // ✅ CORREÇÃO: Limpeza não-destrutiva
    window.limparCamposEnvolvido('autores');

    // Mensagem de sucesso
    window.mostrarSucesso('Autor adicionado com sucesso!');
    if (window.ocTabs && typeof window.ocTabs.closeTab === 'function') {
        window.ocTabs.closeTab('tab-autor', 'tabLinkAutor');
    }
};

/**
 * Adiciona uma testemunha como chip
 */
window.adicionarTestemunhaChip = function () {
    const nome = $('#inputNomeTestemunha1').val().trim();
    const id = $('#testemunha1_id').val();

    if (!nome) {
        window.mostrarAlerta('Por favor, preencha o nome da testemunha');
        return;
    }

    // Verifica se já existe
    if (window.envolvidosChips.testemunhas.find(t => t.nome === nome)) {
        window.mostrarAlerta('Esta testemunha já foi adicionada');
        return;
    }

    // Adiciona ao array
    const testemunha = {
        id: id || Date.now(),
        nome: nome,
        alcunha: $('#inputAlcunhaTestemunha1').val(),
        rg: $('#inputRGTestemunha1').val(),
        cpf: $('#inputCPFTestemunha1').val(),
        idade: $('#inputIdadeTestemunha1').val(),
        dados: $('#formTestemunha1').serializeArray()
    };

    window.envolvidosChips.testemunhas.push(testemunha);

    // Sincroniza com OcorrenciasApp e salva vínculo automaticamente se tiver ID de banco
    if (window.OcorrenciasApp && window.OcorrenciasApp.envolvidos) {
        window.salvarVinculoAutomatico('TESTEMUNHA', 'testemunhas', id, testemunha.nome);
    } else {
        // Fallback
        criarChip('testemunha', testemunha.nome, testemunha.id);
    }

    // ✅ CORREÇÃO: Limpeza não-destrutiva
    window.limparCamposEnvolvido('testemunhas');

    // Mensagem de sucesso
    window.mostrarSucesso('Testemunha adicionada com sucesso!');
    if (window.ocTabs && typeof window.ocTabs.closeTab === 'function') {
        window.ocTabs.closeTab('tab-testemunha', 'tabLinkTestemunha');
    }
};

/**
 * Adiciona um condutor como chip
 */
window.adicionarCondutorChip = function () {
    const nome = $('#inputNomeCondutor').val().trim();
    const id = $('#condutor_id').val();

    if (!nome) {
        window.mostrarAlerta('Por favor, preencha o nome do condutor');
        return;
    }

    // Verifica se já existe
    if (window.envolvidosChips.condutores.find(c => c.nome === nome)) {
        window.mostrarAlerta('Este condutor já foi adicionado');
        return;
    }

    // Adiciona ao array
    const condutor = {
        id: id || Date.now(),
        nome: nome,
        alcunha: $('#inputAlcunha').val(),
        rg: $('#inputRG').val(),
        cpf: $('#inputCPF').val(),
        idade: $('#inputIdade').val(),
        dados: $('#formCondutor').serializeArray()
    };

    window.envolvidosChips.condutores.push(condutor);

    // Sincroniza com OcorrenciasApp e salva vínculo automaticamente se tiver ID de banco
    if (window.OcorrenciasApp && window.OcorrenciasApp.envolvidos) {
        window.salvarVinculoAutomatico('CONDUTOR', 'condutores', id, condutor.nome);
    } else {
        // Fallback
        criarChip('condutor', condutor.nome, condutor.id);
    }

    // ✅ CORREÇÃO: Limpeza não-destrutiva (substituindo o #btnLimparCondutor.click())
    window.limparCamposEnvolvido('condutores');

    // Mensagem de sucesso
    window.mostrarSucesso('Condutor adicionado com sucesso!');
    if (window.ocTabs && typeof window.ocTabs.closeTab === 'function') {
        window.ocTabs.closeTab('tab-condutor', 'tabLinkCondutor');
    }
};

/**
 * Adiciona um OUTRO como chip
 */
window.adicionarOutroChip = function () {
    const nome = $('#inputNomeOutro').val().trim();
    const id = $('#outro_id').val();

    if (!nome) {
        window.mostrarAlerta('Por favor, preencha o nome do envolvido');
        return;
    }

    // Verifica se já existe
    if (window.envolvidosChips.outros.find(o => o.nome === nome)) {
        window.mostrarAlerta('Este envolvido já foi adicionado');
        return;
    }

    // Adiciona ao array
    const outro = {
        id: id || Date.now(),
        nome: nome,
        alcunha: $('#inputAlcunhaOutro').val(),
        rg: $('#inputRGOutro').val(),
        cpf: $('#inputCPFOutro').val(),
        dados: $('#formOutro').serializeArray()
    };

    window.envolvidosChips.outros.push(outro);

    // Sincroniza com OcorrenciasApp e salva vínculo automaticamente se tiver ID de banco
    if (window.OcorrenciasApp && window.OcorrenciasApp.envolvidos) {
        window.salvarVinculoAutomatico('OUTRO', 'outros', id, outro.nome);
    } else {
        // Fallback
        criarChip('outro', outro.nome, outro.id);
    }

    // ✅ CORREÇÃO: Limpeza não-destrutiva
    window.limparCamposEnvolvido('outros');

    // Mensagem de sucesso
    window.mostrarSucesso('Envolvido adicionado com sucesso!');
    if (window.ocTabs && typeof window.ocTabs.closeTab === 'function') {
        window.ocTabs.closeTab('tab-outro', 'tabLinkOutro');
    }
};

// =============================================
// FUNÇÕES AUXILIARES
// =============================================

/**
 * Cria um chip visual
 */
function criarChip(tipo, nome, id) {
    // Verifica se o ID é temporário gerado pelo Date.now() (maior que 13 dígitos numéricos)
    const isTemp = (id && !isNaN(id) && parseInt(id) > 1000000000000);
    
    const bgClass = isTemp ? 'bg-warning text-dark' : 'bg-white text-dark';
    const alertIcon = isTemp ? '<i class="fas fa-exclamation-triangle text-danger me-1"></i>' : '<i class="bi bi-person-fill text-primary me-1"></i>';
    const spanText = isTemp ? `${nome.toUpperCase()} <span style="font-size:0.65rem; font-weight:bold; color: #d32f2f;">(NÃO SALVO)</span>` : `<strong>${nome.toUpperCase()}</strong>`;
    const closeBtnClass = 'btn-close';
    const tooltipText = isTemp ? 'title="Este envolvido ainda não foi salvo. Clique para editar e salvá-lo no banco."' : 'title="Clique no lápis para editar a qualificação"';

    const isAutor = (tipo === 'autor');
    const chipWrapperClass = isAutor ? 'col-6' : '';
    const chipWidthClass = isAutor ? 'w-100' : 'd-inline-flex';

    const chipInner = `
        <div class="badge ${bgClass} ${chipWidthClass} align-items-center justify-content-between gap-1 px-2 py-1 shadow-sm border" 
             data-tipo="${tipo}" data-id="${id}" style="font-size: 0.8rem; font-weight: 500; border-radius: 6px; text-align: left;" ${tooltipText}>
            <div class="d-flex align-items-center text-truncate me-1" style="min-width: 0;">
                ${alertIcon}
                <span class="text-truncate" style="letter-spacing: 0.3px;">${spanText}</span>
            </div>
            <div class="d-flex align-items-center gap-1 ps-1 border-start flex-shrink-0">
                <button type="button" class="btn btn-sm btn-outline-primary border-0 p-0" 
                        style="font-size: 0.75rem; line-height: 1;" 
                        onclick="editarChip('${tipo}', ${id})" 
                        title="Editar Qualificação">
                    <i class="bi bi-pencil-square"></i>
                </button>
                <button type="button" class="${closeBtnClass}" 
                        style="font-size: 0.55rem;" 
                        onclick="removerChip('${tipo}', ${id})"
                        title="Remover Envolvido"></button>
            </div>
        </div>
    `;

    const chip = isAutor ? $(`<div class="${chipWrapperClass}" id="chip-col-${tipo}-${id}" data-tipo="${tipo}" data-id="${id}">${chipInner}</div>`) : $(chipInner);

    // Adiciona no container apropriado
    const containers = {
        'vitima': '#chipsVitimas',
        'autor': '#chipsAutores',
        'testemunha': '#chipsTestemunhas',
        'condutor': '#chipsCondutores',
        'outro': '#chipsOutros'
    };

    $(containers[tipo]).append(chip);
}

window.ocChipConfirm = window.ocChipConfirm || null;

/**
 * Solicita confirmação para remover um chip
 */
window.removerChip = function (tipo, id) {
    window.ocChipConfirm = { source: 'chips', tipo, id };
    $('#modalConfirmacaoChip').modal('show');
};

/**
 * Edita um chip (abre o modal com os dados)
 */
window.editarChip = function (tipo, id) {
    // Busca os dados
    const arrays = {
        'vitima': window.envolvidosChips.vitimas,
        'autor': window.envolvidosChips.autores,
        'testemunha': window.envolvidosChips.testemunhas,
        'condutor': window.envolvidosChips.condutores,
        'outro': window.envolvidosChips.outros
    };

    const item = arrays[tipo].find(i => i.id == id);
    if (!item) return;

    // Preenche o formulário correspondente
    if (tipo === 'vitima') {
        item.dados.forEach(field => {
            let val = field.value;
            if (field.name.toLowerCase().includes('telefone') && (!val || val.trim() === '')) {
                val = '(00) 00000-0000';
            }
            const $el = $(`#formVitima1 [name="${field.name}"]`);
            $el.val(val);
            if (field.name.toLowerCase().includes('cpf') || field.name.toLowerCase().includes('telefone')) {
                $el.trigger('input');
            }
        });
        if (window.ocTabs && typeof window.ocTabs.ensureTab === 'function') {
            window.ocTabs.ensureTab('tab-vitima', 'Vítima', 'tabLinkVitima');
        }
    } else if (tipo === 'autor') {
        item.dados.forEach(field => {
            let val = field.value;
            if (field.name.toLowerCase().includes('telefone') && (!val || val.trim() === '')) {
                val = '(00) 00000-0000';
            }
            const $el = $(`#formAutor1 [name="${field.name}"]`);
            $el.val(val);
            if (field.name.toLowerCase().includes('cpf') || field.name.toLowerCase().includes('telefone')) {
                $el.trigger('input');
            }
        });
        if (window.ocTabs && typeof window.ocTabs.ensureTab === 'function') {
            window.ocTabs.ensureTab('tab-autor', 'Autor', 'tabLinkAutor');
        }
        
        // Carrega a foto caso seja um ID válido de banco de dados
        if (window.carregarFotoPerfilAutor) {
            if (item.id && parseInt(item.id) < 1000000000000) {
                window.carregarFotoPerfilAutor(item.id);
            } else {
                $('#previewFotoAutor1').attr('src', '/images/b_PCPE.png');
            }
        }
    } else if (tipo === 'testemunha') {
        item.dados.forEach(field => {
            let val = field.value;
            if (field.name.toLowerCase().includes('telefone') && (!val || val.trim() === '')) {
                val = '(00) 00000-0000';
            }
            const $el = $(`#formTestemunha1 [name="${field.name}"]`);
            $el.val(val);
            if (field.name.toLowerCase().includes('cpf') || field.name.toLowerCase().includes('telefone')) {
                $el.trigger('input');
            }
        });
        if (window.ocTabs && typeof window.ocTabs.ensureTab === 'function') {
            window.ocTabs.ensureTab('tab-testemunha', 'Testemunha', 'tabLinkTestemunha');
        }
    } else if (tipo === 'condutor') {
        item.dados.forEach(field => {
            let val = field.value;
            if (field.name.toLowerCase().includes('telefone') && (!val || val.trim() === '')) {
                val = '(00) 00000-0000';
            }
            const $el = $(`#formCondutor [name="${field.name}"]`);
            $el.val(val);
            if (field.name.toLowerCase().includes('cpf') || field.name.toLowerCase().includes('telefone')) {
                $el.trigger('input');
            }
        });
        if (window.ocTabs && typeof window.ocTabs.ensureTab === 'function') {
            window.ocTabs.ensureTab('tab-condutor', 'Condutor', 'tabLinkCondutor');
        }
    } else if (tipo === 'outro') {
        item.dados.forEach(field => {
            let val = field.value;
            if (field.name.toLowerCase().includes('telefone') && (!val || val.trim() === '')) {
                val = '(00) 00000-0000';
            }
            const $el = $(`#formOutro [name="${field.name}"]`);
            $el.val(val);
            if (field.name.toLowerCase().includes('cpf') || field.name.toLowerCase().includes('telefone')) {
                $el.trigger('input');
            }
        });
        if (window.ocTabs && typeof window.ocTabs.ensureTab === 'function') {
            window.ocTabs.ensureTab('tab-outro', 'Outros', 'tabLinkOutro');
        }
    }
}


// =============================================
// EVENT LISTENERS
// =============================================

$(document).ready(function () {
    console.log('🎯 Configurando event listeners dos botões Add...');

    // Botão Add Vítima
    $(document).on('click', '#btnAddVitima1ToChip', function () {
        console.log('✅ Botão Add Vítima clicado');
        window.adicionarVitimaChip();
    });

    // Botão Add Autor
    $(document).on('click', '#btnAddAutor1ToChip', function () {
        console.log('✅ Botão Add Autor clicado');
        window.adicionarAutorChip();
    });

    // Botão Add Testemunha
    $(document).on('click', '#btnAddTestemunha1ToChip', function () {
        console.log('✅ Botão Add Testemunha clicado');
        window.adicionarTestemunhaChip();
    });

    // Botão Add Condutor
    $(document).on('click', '#btnAddCondutorToChip', function () {
        console.log('✅ Botão Add Condutor clicado');
        window.adicionarCondutorChip();
    });

    // Botão Add Outro
    $(document).on('click', '#btnAddOutroToChip', function () {
        console.log('✅ Botão Add Outro clicado');
        window.adicionarOutroChip();
    });

    console.log('✅ Event listeners configurados com sucesso!');
});

// =============================================
// FUNÇÕES PARA SALVAR OS DADOS
// =============================================

/**
 * Retorna todos os envolvidos para salvar no banco
 */
window.obterEnvolvidosParaSalvar = function () {
    return {
        vitimas: window.envolvidosChips.vitimas,
        autores: window.envolvidosChips.autores,
        testemunhas: window.envolvidosChips.testemunhas,
        condutores: window.envolvidosChips.condutores,
        outros: window.envolvidosChips.outros
    };
};
