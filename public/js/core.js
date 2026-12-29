/**
 * core.js - Centralização de Utilitários Globais do SisDP
 * Este arquivo deve ser carregado em TODAS as páginas após o jQuery, Bootstrap e SweetAlert2.
 */

// === CONFIGURAÇÃO GLOBAL DO AJAX ===
// Garante que o Token CSRF do Laravel seja enviado em todas as requisições AJAX automaticamente
$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});

// === GLOBAL MODAL HELPERS (Centralizado) ===
window.sucessoTimer = window.sucessoTimer || null;
window.mostrarSucesso = function (mensagem) {
    if (window.sucessoTimer) clearTimeout(window.sucessoTimer);

    // Remove qualquer modal antigo para evitar conflitos
    $('#modalSucessoDynamic').remove();
    $('#modalSucesso').remove(); 
    $('.modal-backdrop').remove(); 

    const dynamicModalId = 'modalSucessoDynamic';

    // HTML do Modal Profissional de Sucesso
    const modalHtml = `
        <div class="modal fade" id="${dynamicModalId}" tabindex="-1" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
            <div class="modal-dialog modal-dialog-centered modal-sm"> <!-- Modal Pequeno e Centralizado -->
                <div class="modal-content border-0 shadow-lg rounded-4" style="overflow: hidden;">
                    <div class="modal-header bg-success text-white border-0 justify-content-center py-3">
                        <h5 class="modal-title fw-bold"><i class="bi bi-check-circle-fill me-2"></i>Sucesso</h5>
                    </div>
                    <div class="modal-body text-center p-4">
                        <div class="mb-3">
                            <i class="bi bi-check-circle text-success" style="font-size: 4rem; display: block; animation: bounceIn 0.5s;"></i>
                        </div>
                        <h6 id="${dynamicModalId}Msg" class="fw-bold text-secondary mb-3 fs-6">${mensagem || 'Operação realizada com sucesso!'}</h6>
                        <button type="button" class="btn btn-success w-100 rounded-pill fw-bold shadow-sm" data-bs-dismiss="modal">OK</button>
                    </div>
                </div>
            </div>
        </div>
        <style>
            @keyframes bounceIn {
                0% { opacity: 0; transform: scale(0.3); }
                50% { opacity: 1; transform: scale(1.05); }
                70% { transform: scale(0.9); }
                100% { transform: scale(1); }
            }
        </style>
    `;

    $('body').append(modalHtml);

    const modalEl = document.getElementById(dynamicModalId);
    const modal = new bootstrap.Modal(modalEl, {
        backdrop: 'static',
        keyboard: false,
        focus: true
    });

    modal.show();

    // Auto-fechar após 3 segundos para fluidez
    window.sucessoTimer = setTimeout(() => {
        modal.hide();
    }, 3000);
};

window.erroTimer = window.erroTimer || null;
window.mostrarErro = function (mensagem) {
    if (window.erroTimer) clearTimeout(window.erroTimer);

    // Remove qualquer modal antigo
    $('#modalErroDynamic').remove();
    $('#modalErro').remove(); 
    $('.modal-backdrop').remove();

    const errorModalId = 'modalErroDynamic';

    // HTML do Modal Profissional de Erro
    const modalHtml = `
        <div class="modal fade" id="${errorModalId}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-sm">
                <div class="modal-content border-0 shadow-lg rounded-4" style="overflow: hidden;">
                    <div class="modal-header bg-danger text-white border-0 justify-content-center py-3">
                        <h5 class="modal-title fw-bold"><i class="bi bi-exclamation-triangle-fill me-2"></i>Erro</h5>
                    </div>
                    <div class="modal-body text-center p-4">
                        <div class="mb-3">
                            <i class="bi bi-x-circle text-danger" style="font-size: 4rem; display: block; animation: shake 0.5s;"></i>
                        </div>
                        <h6 id="${errorModalId}Msg" class="fw-bold text-secondary mb-3 fs-6">${mensagem || 'Ocorreu um erro inesperado.'}</h6>
                        <button type="button" class="btn btn-danger w-100 rounded-pill fw-bold shadow-sm" data-bs-dismiss="modal">Fechar</button>
                    </div>
                </div>
            </div>
        </div>
        <style>
            @keyframes shake {
                0% { transform: translateX(0); }
                25% { transform: translateX(-5px); }
                50% { transform: translateX(5px); }
                75% { transform: translateX(-5px); }
                100% { transform: translateX(0); }
            }
        </style>
    `;

    $('body').append(modalHtml);

    const modalEl = document.getElementById(errorModalId);
    const modal = new bootstrap.Modal(modalEl, {
        focus: true
    });

    modal.show();
};

window.alertaTimer = window.alertaTimer || null;
window.mostrarAlerta = function (mensagem, titulo = 'Atenção') {
    if (window.alertaTimer) clearTimeout(window.alertaTimer);

    // Remove qualquer modal antigo
    $('#modalAlertaDynamic').remove();
    $('#modalAlertaGenerico').remove();
    $('.modal-backdrop').remove();

    const alertModalId = 'modalAlertaDynamic';

    // HTML do Modal Profissional de Alerta/Atenção
    const modalHtml = `
        <div class="modal fade" id="${alertModalId}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-sm">
                <div class="modal-content border-0 shadow-lg rounded-4" style="overflow: hidden;">
                    <div class="modal-header bg-warning text-dark border-0 justify-content-center py-3">
                        <h5 class="modal-title fw-bold"><i class="bi bi-exclamation-triangle-fill me-2"></i>${titulo}</h5>
                    </div>
                    <div class="modal-body text-center p-4">
                        <div class="mb-3">
                            <i class="bi bi-exclamation-circle text-warning" style="font-size: 4rem; display: block; animation: pulse 1s infinite;"></i>
                        </div>
                        <h6 id="${alertModalId}Msg" class="fw-bold text-secondary mb-3 fs-6">${mensagem || 'Atenção necessária.'}</h6>
                        <button type="button" class="btn btn-warning w-100 rounded-pill fw-bold shadow-sm text-dark" data-bs-dismiss="modal">Entendi</button>
                    </div>
                </div>
            </div>
        </div>
        <style>
            @keyframes pulse {
                0% { transform: scale(1); }
                50% { transform: scale(1.1); }
                100% { transform: scale(1); }
            }
        </style>
    `;

    $('body').append(modalHtml);

    const modalEl = document.getElementById(alertModalId);
    const modal = new bootstrap.Modal(modalEl, {
        focus: true
    });

    modal.show();
};

// Alias para compatibilidade
window.mostrarAtencao = window.mostrarAlerta;

window.confirmarExclusaoGenerica = function (mensagem, callback) {
    // Remove qualquer modal antigo
    $('#modalConfirmacaoGenerico').remove();
    $('.modal-backdrop').remove();

    const modalId = 'modalConfirmacaoGenerico';
    const modalHtml = `
        <div class="modal fade" id="${modalId}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-sm">
                <div class="modal-content border-0 shadow-lg rounded-4" style="overflow: hidden;">
                    <div class="modal-header bg-danger text-white border-0 justify-content-center py-3">
                        <h5 class="modal-title fw-bold"><i class="bi bi-trash3-fill me-2"></i>Excluir</h5>
                    </div>
                    <div class="modal-body text-center p-4">
                        <div class="mb-3">
                            <i class="bi bi-question-circle text-danger" style="font-size: 4rem; display: block; animation: pulse 1s infinite;"></i>
                        </div>
                        <h6 class="fw-bold text-secondary mb-3 fs-6">${mensagem}</h6>
                        <div class="d-flex justify-content-center gap-2">
                            <button type="button" class="btn btn-secondary rounded-pill fw-bold shadow-sm" data-bs-dismiss="modal">Cancelar</button>
                            <button type="button" id="btnConfirmarExclusaoGenerico" class="btn btn-danger rounded-pill fw-bold shadow-sm">Excluir</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <style>
            @keyframes pulse {
                0% { transform: scale(1); }
                50% { transform: scale(1.1); }
                100% { transform: scale(1); }
            }
        </style>
    `;

    $('body').append(modalHtml);
    const modalEl = document.getElementById(modalId);
    const modal = new bootstrap.Modal(modalEl, { focus: true });
    modal.show();

    $('#btnConfirmarExclusaoGenerico').off('click').on('click', function () {
        if (typeof callback === 'function') {
            callback();
        }
        modal.hide();
    });
};

// === CONFIRMAÇÃO DE BOE DUPLICADO (múltiplos IPs no mesmo BOE) ===
window.confirmarBoeDuplicado = function (mensagem, procedimentos, callback) {
    // Remove qualquer modal antigo
    $('#modalConfirmacaoBoeDuplicado').remove();
    $('.modal-backdrop').remove();

    const modalId = 'modalConfirmacaoBoeDuplicado';

    // Monta a lista de procedimentos existentes
    let listaHtml = '';
    if (Array.isArray(procedimentos) && procedimentos.length) {
        listaHtml = '<div class="text-start mx-auto mb-3" style="max-width: 320px;">' +
            '<div class="fw-bold text-secondary small mb-2"><i class="bi bi-folder2-open me-1"></i>Procedimentos já vinculados a este BOE:</div>' +
            '<ul class="list-unstyled mb-0">';
        procedimentos.forEach(function (p) {
            const ip = p.ip || '—';
            const data = p.data ? String(p.data).substring(0, 10) : '—';
            listaHtml += `<li class="d-flex align-items-center gap-2 py-1 border-bottom border-light">` +
                `<i class="bi bi-file-earmark-text text-warning"></i>` +
                `<span class="fw-bold small">IP ${ip}</span>` +
                `<span class="text-muted small ms-auto">${data}</span></li>`;
        });
        listaHtml += '</ul></div>';
    }

    const modalHtml = `
        <div class="modal fade" id="${modalId}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow-lg rounded-4" style="overflow: hidden;">
                    <div class="modal-header bg-warning text-dark border-0 justify-content-center py-3">
                        <h5 class="modal-title fw-bold"><i class="bi bi-exclamation-triangle-fill me-2"></i>BOE já cadastrado</h5>
                    </div>
                    <div class="modal-body text-center p-4">
                        <div class="mb-3">
                            <i class="bi bi-files text-warning" style="font-size: 4rem; display: block; animation: pulse 1s infinite;"></i>
                        </div>
                        <h6 class="fw-bold text-secondary mb-3 fs-6">${mensagem}</h6>
                        ${listaHtml}
                        <p class="small text-muted mb-3">Um mesmo BOE pode ter mais de um IP (desmembramento de inquérito).</p>
                        <div class="d-flex justify-content-center gap-2">
                            <button type="button" class="btn btn-secondary rounded-pill fw-bold shadow-sm" data-bs-dismiss="modal">Cancelar</button>
                            <button type="button" id="btnConfirmarBoeDuplicado" class="btn btn-warning rounded-pill fw-bold shadow-sm text-dark">Cadastrar mesmo assim</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <style>
            @keyframes pulse {
                0% { transform: scale(1); }
                50% { transform: scale(1.1); }
                100% { transform: scale(1); }
            }
        </style>
    `;

    $('body').append(modalHtml);
    const modalEl = document.getElementById(modalId);
    const modal = new bootstrap.Modal(modalEl, { focus: true });
    modal.show();

    $('#btnConfirmarBoeDuplicado').off('click').on('click', function () {
        if (typeof callback === 'function') {
            callback();
        }
        modal.hide();
    });
};

// Modal component helper: permite acessar o título tanto por #idTitulo quanto por #idLabel
$(document).ready(function() {
    $('[id$="Label"]').each(function() {
        const id = $(this).attr('id');
        if (id && id.endsWith('Label')) {
            const idTitulo = id.replace(/Label$/, 'Titulo');
            if (!$('#' + idTitulo).length) {
                $(this).addClass('modal-titulo-ref').attr('data-alias-id', idTitulo);
            }
        }
    });
});
$(document).ready(function() {
    $(document).on('focus', 'input[placeholder], textarea[placeholder]', function() {
        const $el = $(this);
        const originalPlaceholder = $el.attr('placeholder');
        if (originalPlaceholder) {
            $el.data('saved-placeholder', originalPlaceholder);
            $el.attr('placeholder', '');
        }
    });

    $(document).on('blur', 'input, textarea', function() {
        const $el = $(this);
        const savedPlaceholder = $el.data('saved-placeholder');
        if (savedPlaceholder && !$el.attr('placeholder')) {
            $el.attr('placeholder', savedPlaceholder);
        }
    });
});

// === RESET / LIMPEZA DE TEMA DARK LEGADO ===
$(document).ready(function() {
    // Garante que o tema padrão claro permaneça ativo e remove qualquer resquício antigo
    $('html').removeAttr('data-bs-theme');
    if (localStorage.getItem('sisdp_theme')) {
        localStorage.removeItem('sisdp_theme');
    }
});

// === HELPER GLOBAL PARA SELEÇÃO INTELIGENTE DE <SELECT> (ESTADO CIVIL / ESCOLARIDADE) ===
window.selecionarSelectInteligente = function(selectorOrEl, valorBruto) {
    const $sel = $(selectorOrEl);
    if (!$sel.length) return;
    if (!valorBruto || typeof valorBruto !== 'string' || !valorBruto.trim()) {
        $sel.val('');
        return;
    }

    const norm = (s) => String(s || '')
        .normalize('NFD')
        .replace(/[\u0300-\u036f]/g, '')
        .replace(/[º°\.]/g, '')
        .replace(/\s+/g, ' ')
        .trim()
        .toUpperCase();

    let vNorm = norm(valorBruto);
    if (['NAO INFORMADO', 'DESCONHECIDO', 'NAO CONSTA', 'NI', 'N/A'].includes(vNorm)) {
        $sel.val('');
        return;
    }

    // Sinônimos comuns de boletins policiais (PCPE / PMPE)
    if (/AMASIAD|UNIAO ESTAVEL|COMPANHEIR|CONVIVENT/.test(vNorm)) vNorm = 'UNIAO ESTAVEL';
    else if (/SOLTEIR/.test(vNorm)) vNorm = 'SOLTEIRO(A)';
    else if (/CASAD/.test(vNorm)) vNorm = 'CASADO(A)';
    else if (/DIVORCIAD/.test(vNorm)) vNorm = 'DIVORCIADO(A)';
    else if (/VIUV/.test(vNorm)) vNorm = 'VIUVO(A)';
    else if (/SEPARAD|DESQUITAD/.test(vNorm)) vNorm = 'SEPARADO(A)';
    else if (/ANALFABET|SEM INSTRUCAO|NAO ALFABETIZAD/.test(vNorm)) vNorm = 'ANALFABETO';
    else if (/POS[\s\-]?GRAD|ESPECIALIZACAO|MESTRAD|DOUTORAD/.test(vNorm)) vNorm = 'POS-GRADUACAO';
    else if (/3.*GRAU|SUPERIOR|UNIVERSIT|GRADUACAO/.test(vNorm)) vNorm = /INCOMPLET/.test(vNorm) ? 'SUPERIOR INCOMPLETO' : 'SUPERIOR COMPLETO';
    else if (/2.*GRAU|MEDIO|COLEGIAL|TECNIC/.test(vNorm)) vNorm = /INCOMPLET/.test(vNorm) ? 'MEDIO INCOMPLETO' : 'MEDIO COMPLETO';
    else if (/1.*GRAU|FUNDAMENTAL|PRIMARI|GINASI/.test(vNorm)) vNorm = /INCOMPLET/.test(vNorm) ? 'FUNDAMENTAL INCOMPLETO' : 'FUNDAMENTAL COMPLETO';
    else if (/ALFABETIZAD|LE E ESCREVE/.test(vNorm)) vNorm = 'FUNDAMENTAL INCOMPLETO';

    // 1. Tenta valor exato primeiro
    if ($sel.find(`option[value="${valorBruto.replace(/"/g, '\\"')}"]`).length) {
        $sel.val(valorBruto);
        return;
    }

    // 2. Match normalizado (sem acento e case-insensitive) contra value ou texto da option
    let matchedVal = '';
    $sel.find('option').each(function() {
        const optVal = $(this).val();
        if (!optVal) return;
        if (norm(optVal) === vNorm || norm($(this).text()) === vNorm) {
            matchedVal = optVal;
            return false;
        }
    });

    $sel.val(matchedVal);
};

// === FORMATADOR GLOBAL DE OBJETOS APREENDIDOS ===
// Permite que qualquer página do sistema formate a string bagunçada do banco/API
window.formatarObjetosApreendidos = function(texto) {
    if (!texto) return '';

    // Só converte " / " em quebra de linha quando separa múltiplos objetos distintos (preserva "AUTOMOVEL / VW / CROSS FOX")
    if (texto.indexOf('\n') === -1 && texto.indexOf(' / ') !== -1) {
        texto = texto.replace(/\s+\/\s+(?=(?:CELULAR|VEICULO|VEÍCULO|ARMA|DROGA|ENTORPECENTE|DOCUMENTO|VALOR|DINHEIRO|MOEDA|CARTAO|CARTÃO|FACA|OBJETO)\b)/gi, '\n');
    }

    // Categorias conhecidas para forçar quebra de linha antes, caso o texto venha 100% colado sem Enter
    const categorias = [
        'CELULAR', 'VEICULO', 'VEÍCULO', 'OUTRO', 'OUTROS', 'ARMA', 'ARMA DE FOGO', 'ARMA BRANCA',
        'DROGA', 'ENTORPECENTE', 'DOCUMENTO', 'VALOR', 'DINHEIRO', 'MOEDA', 'TELEFONE', 'MUNICAO', 'MUNIÇÃO',
        'OBJETO', 'OBJETOS', 'ELETROELETRONICO', 'VESTUARIO', 'ACESSORIO', 'EQUIPAMENTO', 'FACA', 'REVOLVER', 'PISTOLA'
    ];
    categorias.forEach(cat => {
        const regex = new RegExp('([^\\n])\\s*\\b(' + cat + ')\\s*-\\s*(?!\\d)', 'gi');
        texto = texto.replace(regex, '$1\n$2 - ');
    });

    const linhas = texto.split('\n');
    const linhasFormatadas = [];

    linhas.forEach(linha => {
        let l = linha.trim();
        if (!l) return;

        // Ignora linhas marcadas explicitamente como não apreendidas
        if (/Objeto\s+apreendido:\s*N[ãa]o/i.test(l)) return;

        // Remove marcadores antigos do início
        l = l.replace(/^[-*•\s]+/, '');

        // Tenta extrair o cabeçalho e os atributos preservando nomes com hífen antes das chaves conhecidas
        let parts = l.match(/^(.+?)\s+-\s+(?=(?:Marca\/Modelo|Marca|Mod|Cor|Qtd|Quantidade|Desc|Descri[çc][ãa]o|S[ée]rie|IMEI1|IMEI2|Placa|Chassi):)(.+)$/i)
                 || l.match(/^([^-]+)\s*-\s*(.+)$/);
        
        if (parts) {
            let titulo = parts[1].trim();
            let resto = parts[2].trim();
            let attrs = {};
            
            // Lista de chaves geradas pelo boe_extractor.py
            const keys = ['Marca/Modelo', 'Marca', 'Mod', 'Cor', 'Qtd', 'Quantidade', 'Desc', 'Descrição', 'Série', 'IMEI1', 'IMEI2', 'Placa', 'Chassi'];
            const regexChaves = new RegExp('\\b(' + keys.join('|') + '):\\s*', 'gi');
            
            let tokens = resto.split(regexChaves);
            
            if (tokens.length > 1) {
                if (tokens[0].trim()) attrs['Detalhes'] = tokens[0].trim().replace(/,\s*$/, '');
                
                for (let i = 1; i < tokens.length; i += 2) {
                    let k = tokens[i].toUpperCase();
                    let v = (tokens[i+1] || '').trim();
                    // Remove a vírgula solta que separava a próxima chave
                    v = v.replace(/,\s*$/, '').trim();
                    attrs[k] = v;
                }
            } else {
                attrs['Detalhes'] = resto;
            }

            // Monta uma frase corrida natural!
            let desc = (attrs['DESC'] || attrs['DESCRIÇÃO'] || attrs['DETALHES'] || '').trim();
            if (desc.match(/^NÃO INFORMADO$|^NAO INFORMADO$|^N\/A$/i)) desc = '';

            let sentence = "";
            
            // Se a descrição for longa (provavelmente já foi digitada pelo policial no formato completo)
            // ex: "01 (UM) APARELHO CELULAR MOTOROLA..."
            if (desc.length > 15) {
                sentence = desc;
                
                // Anexa chaves importantes se elas foram extraídas separadamente mas faltaram no texto principal
                if (attrs['IMEI1'] && !sentence.includes(attrs['IMEI1'])) sentence += `, IMEI ${attrs['IMEI1']}`;
                if (attrs['IMEI2'] && !sentence.includes(attrs['IMEI2'])) sentence += `, IMEI ${attrs['IMEI2']}`;
                if (attrs['PLACA'] && !sentence.includes(attrs['PLACA'])) sentence += `, PLACA ${attrs['PLACA']}`;
                if (attrs['CHASSI'] && !sentence.includes(attrs['CHASSI'])) sentence += `, CHASSI ${attrs['CHASSI']}`;
                if (attrs['SÉRIE'] && !sentence.includes(attrs['SÉRIE'])) sentence += `, SÉRIE ${attrs['SÉRIE']}`;
                
            } else {
                // Se a descrição for curta ou não existir, o sistema constrói a frase em texto corrido!
                let qtd = attrs['QTD'] || attrs['QUANTIDADE'] || '1';
                if (qtd === '1' || qtd === '1,0') qtd = '01 (UM)';
                else if (qtd === '2' || qtd === '2,0') qtd = '02 (DOIS)';
                
                let obj = titulo.toUpperCase();
                let marca = attrs['MARCA'] || '';
                let mod = attrs['MOD'] || attrs['MARCA/MODELO'] || '';
                let cor = attrs['COR'] || '';
                
                let partes = [];
                partes.push(`${qtd} ${obj}`);
                if (marca && !marca.match(/NÃO|NAO/i)) partes.push(`MARCA ${marca}`);
                if (mod && !mod.match(/NÃO|NAO/i)) partes.push(`MODELO ${mod}`);
                if (cor && !cor.match(/NÃO|NAO/i)) partes.push(`COR ${cor}`);
                if (attrs['PLACA']) partes.push(`PLACA ${attrs['PLACA']}`);
                if (attrs['CHASSI']) partes.push(`CHASSI ${attrs['CHASSI']}`);
                if (attrs['SÉRIE']) partes.push(`SÉRIE ${attrs['SÉRIE']}`);
                if (attrs['IMEI1']) partes.push(`IMEI ${attrs['IMEI1']}`);
                if (attrs['IMEI2']) partes.push(`IMEI ${attrs['IMEI2']}`);
                
                sentence = partes.join(", ");
                if (desc) {
                    sentence += ". " + desc;
                }
            }
            
            // Garante que comece com letra maiúscula e acabe bem
            sentence = sentence.charAt(0).toUpperCase() + sentence.slice(1);
            
            linhasFormatadas.push("- " + sentence);
        } else {
            // Se não bater no padrão "Objeto - Detalhes", apenas limpa as redundâncias antigas e mostra
            l = l.replace(/Mod:\s*NÃO\s*INFORMADO,?\s*/gi, '')
                 .replace(/Cor:\s*NÃO\s*INFORMADO,?\s*/gi, '')
                 .replace(/Marca:\s*NÃO\s*INFORMADO,?\s*/gi, '');
            if (l.trim()) linhasFormatadas.push(`- ${l.trim()}`);
        }
    });

    return linhasFormatadas.join('\n\n');
};

// ==========================================
// MÓDULO: MODAL GLOBAL DE RECONHECIMENTO FOTOGRÁFICO
// ==========================================

let modalGlobalReconhecimento = null;
let imagensGlobaisSelecionadas = [];
let dadosPendentesReconhecimento = null;
let rotaPendenteReconhecimento = null;
let fotoUploadDataUrl = null;

$(document).ready(function() {
    if ($('#modalGlobalReconhecimento').length) {
        modalGlobalReconhecimento = new bootstrap.Modal(document.getElementById('modalGlobalReconhecimento'));
    }

    $('#globalUploadFotoReal').on('change', function(e) {
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(event) {
                fotoUploadDataUrl = event.target.result;
                $('#globalPreviewFotoReal').attr('src', fotoUploadDataUrl).show();
            }
            reader.readAsDataURL(file);
        } else {
            fotoUploadDataUrl = null;
            $('#globalPreviewFotoReal').hide();
        }
    });
});

window.abrirModalReconhecimentoFotografico = function(rota, dados) {
    if (!modalGlobalReconhecimento) {
        console.error("Modal global não encontrado na DOM.");
        DocumentoService.gerar(rota, dados);
        return;
    }

    rotaPendenteReconhecimento = rota;
    dadosPendentesReconhecimento = dados;

    imagensGlobaisSelecionadas = [];
    fotoUploadDataUrl = null;
    $('#globalUploadFotoReal').val('');
    $('#globalPreviewFotoReal').hide();
    $('#globalResultadoBuscaImagens').html('<div class="col-12 text-center text-muted py-4">Selecione os filtros acima e clique em "Filtrar" para buscar suspeitos.</div>');
    atualizarBotaoGerarAuto();

    modalGlobalReconhecimento.show();
};

window.globalBuscarImagensAlbum = function() {
    const dadosFiltro = {
        termo: $('#global_filtro_termo').val(),
        sexo: $('#global_filtro_sexo').val(),
        cor_pele: $('#global_filtro_cor_pele').val(),
        cabelo: $('#global_filtro_cabelo').val(),
    };

    $('#globalResultadoBuscaImagens').html('<div class="col-12 text-center py-4"><div class="spinner-border text-primary" role="status"></div></div>');

    $.ajax({
        url: '/api/album-suspeitos/pesquisar',
        method: 'GET',
        data: dadosFiltro,
        success: function(response) {
            if (response.success) {
                globalRenderizarImagens(response.data);
            }
        },
        error: function(xhr) {
            $('#globalResultadoBuscaImagens').html('<div class="col-12 text-center text-danger">Erro ao buscar imagens.</div>');
        }
    });
};

window.globalRenderizarImagens = function(imagens) {
    const container = $('#globalResultadoBuscaImagens');
    container.empty();

    if (imagens.length === 0) {
        container.html('<div class="col-12 text-center text-muted py-4">Nenhuma imagem encontrada.</div>');
        return;
    }

    imagens.forEach(function(img) {
        const isSelected = imagensGlobaisSelecionadas.find(i => i.id === img.id) ? 'border-primary border-4' : '';
        const card = `
            <div class="col-md-3 mb-3">
                <div class="card h-100 cursor-pointer ${isSelected}" 
                     data-id="${img.id}" 
                     data-url="${img.foto_url}"
                     onclick="globalToggleSelecaoImagem(this)">
                    <img src="${img.foto_url}" class="card-img-top" style="height: 120px; object-fit: cover;">
                    <div class="card-body p-1 text-center" style="font-size: 11px;">
                        <strong>${img.nome || 'N/I'}</strong>
                    </div>
                </div>
            </div>
        `;
        container.append(card);
    });
    
    if($('style:contains(".cursor-pointer")').length === 0){
        $('<style>.cursor-pointer { cursor: pointer; }</style>').appendTo('head');
    }
};

window.globalToggleSelecaoImagem = function(elemento) {
    const card = $(elemento);
    const id = card.data('id');
    const url = card.data('url');

    const index = imagensGlobaisSelecionadas.findIndex(i => i.id === id);

    if (index > -1) {
        imagensGlobaisSelecionadas.splice(index, 1);
        card.removeClass('border-primary border-4');
    } else {
        if (imagensGlobaisSelecionadas.length >= 4) {
            alert('Você pode selecionar no máximo 4 imagens do álbum.');
            return;
        }
        imagensGlobaisSelecionadas.push({ id: id, url: url });
        card.addClass('border-primary border-4');
    }

    atualizarBotaoGerarAuto();
};

function atualizarBotaoGerarAuto() {
    $('#globalCountSelecionadas').text(imagensGlobaisSelecionadas.length);
}

window.globalGerarAutoReconhecimento = function() {
    let urlsFinais = [];

    if (fotoUploadDataUrl) {
        urlsFinais.push(fotoUploadDataUrl);
    }

    imagensGlobaisSelecionadas.forEach(img => {
        if (urlsFinais.length < 4) {
            urlsFinais.push(img.url);
        }
    });

    dadosPendentesReconhecimento.imagens_selecionadas = urlsFinais;

    DocumentoService.gerar(rotaPendenteReconhecimento, dadosPendentesReconhecimento);
    modalGlobalReconhecimento.hide();
};
