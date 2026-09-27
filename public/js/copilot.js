/**
 * Sisdepol AI Copilot - Versão Moderna Policial
 * Gerencia o chat inteligente, ações rápidas e automação de termos com IA
 */

document.addEventListener('DOMContentLoaded', function () {
    const chatBox = document.getElementById('copilotChatBox');
    const copilotForm = document.getElementById('copilotForm');
    const copilotInput = document.getElementById('copilotInput');
    const btnCopilotSend = document.getElementById('btnCopilotSend');
    const btnCopilotClear = document.getElementById('btnCopilotClear');

    if (!chatBox || !copilotForm || !copilotInput) {
        return; // Sai silenciosamente se a página atual não possuir o chat
    }

    let conversationHistory = [];

    // Botão Limpar / Nova Conversa
    if (btnCopilotClear) {
        btnCopilotClear.addEventListener('click', function() {
            const firstMessage = chatBox.firstElementChild;
            chatBox.innerHTML = '';
            if (firstMessage) {
                chatBox.appendChild(firstMessage);
            }
            conversationHistory = [];
        });
    }

    // Atalhos Rápidos (Prompt Chips)
    document.querySelectorAll('.btn-copilot-quick').forEach(button => {
        button.addEventListener('click', function() {
            const prompt = this.getAttribute('data-prompt');
            if (prompt) {
                copilotInput.value = prompt;
                copilotForm.dispatchEvent(new Event('submit'));
            }
        });
    });

    // Função para renderizar mensagens com formatação e markdown leve
    function formatarTextoMarkdown(text, isRawHtml = false) {
        if (!text) return '';
        if (isRawHtml) return text; // Permite cards e HTML nativo
        let html = text
            .replace(/&/g, "&amp;")
            .replace(/</g, "&lt;")
            .replace(/>/g, "&gt;");

        // Negrito **texto**
        html = html.replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>');
        // Itálico *texto*
        html = html.replace(/\*(.*?)\*/g, '<em>$1</em>');
        // Quebras de linha
        html = html.replace(/\n/g, '<br>');

        return html;
    }

    // Adiciona uma mensagem na conversa
    function addMessage(text, isUser = false, isActionCard = false) {
        const row = document.createElement('div');
        row.className = 'd-flex align-items-start gap-2 ' + (isUser ? 'justify-content-end' : '');

        if (isUser) {
            row.innerHTML = `
                <div class="copilot-bubble copilot-bubble-user p-2 px-3 rounded-3"
                     style="max-width: 85%; font-size: 0.88rem; line-height: 1.45;">
                    ${formatarTextoMarkdown(text, false)}
                </div>
                <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0 text-white"
                     style="width: 28px; height: 28px; background: #2563eb; font-size: 0.8rem;">
                    <i class="bi bi-person-fill"></i>
                </div>
            `;
        } else {
            row.innerHTML = `
                <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0 text-white"
                     style="width: 28px; height: 28px; background: #0284c7; font-size: 0.85rem;">
                    🛡️
                </div>
                <div class="copilot-bubble copilot-bubble-ai p-3 rounded-3 shadow-sm flex-grow-1"
                     style="max-width: 88%; font-size: 0.88rem; line-height: 1.45;">
                    ${formatarTextoMarkdown(text, isActionCard)}
                </div>
            `;
        }

        chatBox.appendChild(row);
        chatBox.scrollTop = chatBox.scrollHeight;
    }

    // Indicador visual de processamento
    function addLoading() {
        const div = document.createElement('div');
        div.className = 'd-flex align-items-start gap-2';
        div.id = 'copilotLoading';
        div.innerHTML = `
            <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                 style="width: 28px; height: 28px; background: #1e3a8a; border: 1px solid #3b82f6; font-size: 0.8rem;">
                🛡️
            </div>
            <div class="copilot-bubble copilot-bubble-ai p-2 px-3 rounded-3 d-flex align-items-center gap-2"
                 style="font-size: 0.85rem; color: #93c5fd;">
                <div class="spinner-border spinner-border-sm text-info" role="status">
                    <span class="visually-hidden">Analisando...</span>
                </div>
                <span>Analisando contexto policial...</span>
            </div>
        `;
        chatBox.appendChild(div);
        chatBox.scrollTop = chatBox.scrollHeight;
    }

    function removeLoading() {
        const loading = document.getElementById('copilotLoading');
        if (loading) loading.remove();
    }

    // Tecla Enter para enviar
    copilotInput.addEventListener('keydown', function (e) {
        if (e.key === 'Enter' && !e.shiftKey) {
            e.preventDefault();
            copilotForm.dispatchEvent(new Event('submit'));
        }
    });

    // Envio do formulário
    copilotForm.addEventListener('submit', function (e) {
        e.preventDefault();

        const message = copilotInput.value.trim();
        if (!message) return;

        addMessage(message, true);
        copilotInput.value = '';

        const contexto = montarContexto();
        const historyToSend = [...conversationHistory];
        conversationHistory.push({ role: 'user', content: message });

        addLoading();
        copilotInput.disabled = true;
        btnCopilotSend.disabled = true;

        const csrfTokenEl = document.querySelector('meta[name="csrf-token"]');
        const csrfToken = csrfTokenEl ? csrfTokenEl.getAttribute('content') : '';

        fetch('/api/copilot/chat', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },
            body: JSON.stringify({
                message: message,
                context: contexto,
                history: historyToSend
            })
        })
        .then(response => response.json())
        .then(data => {
            removeLoading();
            copilotInput.disabled = false;
            btnCopilotSend.disabled = false;
            copilotInput.focus();

            if (data.success) {
                conversationHistory.push({ role: 'assistant', content: data.reply || '' });

                if (data.tool_call) {
                    executarComando(data.tool_call, data.reply);
                } else {
                    addMessage(data.reply);
                }
            } else {
                conversationHistory.pop();
                addMessage('⚠️ Atenção: ' + (data.error || 'Não foi possível processar a resposta no momento.'));
            }
        })
        .catch(error => {
            removeLoading();
            copilotInput.disabled = false;
            btnCopilotSend.disabled = false;
            conversationHistory.pop();
            addMessage('⚠️ Falha de comunicação com o servidor policial.');
            console.error('Copilot Error:', error);
        });
    });

    // Coleta rica de todo o contexto disponível na tela
    function montarContexto() {
        let boeText = '';
        const boeEl = document.getElementById('inputBOE') || document.getElementById('inputNrBOE');
        if (boeEl) boeText = boeEl.value;

        // Histórico textual do BOE (se houver campo na tela ou memória)
        let historicoBoe = '';
        const histEl = document.getElementById('inputHistorico') || document.getElementById('historico_ocorrencia');
        if (histEl) historicoBoe = histEl.value;
        if (!historicoBoe && window.OcorrenciasApp && window.OcorrenciasApp.textoBoeImportado) {
            historicoBoe = window.OcorrenciasApp.textoBoeImportado;
        }

        // Apreensões
        let apreensaoText = '';
        const apreensaoEl = document.getElementById('inputApreensao');
        if (apreensaoEl) apreensaoText = apreensaoEl.value;

        // Crime / Tipificação
        let tipificacao = '';
        const crimeEl = document.getElementById('inputIncidenciaPenal') || document.getElementById('inputTipificacao');
        if (crimeEl) tipificacao = crimeEl.value;

        let envolvidosInfo = {};
        if (window.envolvidosChips) {
            Object.keys(window.envolvidosChips).forEach(tipo => {
                if (window.envolvidosChips[tipo] && window.envolvidosChips[tipo].length > 0) {
                    envolvidosInfo[tipo] = window.envolvidosChips[tipo].map(chip => {
                        return {
                            nome: chip.nome,
                            id: chip.id || chip.pessoa_id,
                            papel: tipo
                        };
                    });
                }
            });
        } else if (window.OcorrenciasApp && window.OcorrenciasApp.envolvidos) {
            envolvidosInfo = window.OcorrenciasApp.envolvidos;
        }

        return {
            boe_numero: boeText,
            boe: historicoBoe,
            apreensao: apreensaoText,
            tipificacao: tipificacao,
            envolvidos: envolvidosInfo
        };
    }

    // Execução da ferramenta acionada pela IA
    function executarComando(toolCall, textoInformativo) {
        if (toolCall.name === 'consultar_antecedentes') {
            try {
                const args = JSON.parse(toolCall.arguments);
                const termo = args.termo || '';
                const pessoas = args.pessoas || [];

                if (pessoas.length === 0) {
                    addMessage(`Nenhum registro de antecedentes encontrado para **"${termo}"**.`);
                    return;
                }

                let html = `
                    <div class="mb-2">${formatarTextoMarkdown(textoInformativo || 'Ficha de Antecedentes & Procedimentos:')}</div>
                    <div class="d-flex flex-column gap-2">
                `;

                pessoas.forEach(p => {
                    const badgeAlerta = p.total_registros > 0 
                        ? `<span class="badge bg-danger text-white px-2 py-1"><i class="bi bi-exclamation-triangle-fill me-1"></i>${p.total_registros} ocorrência(s)</span>`
                        : `<span class="badge bg-success text-white px-2 py-1"><i class="bi bi-check-circle-fill me-1"></i>Sem registros</span>`;

                    html += `
                        <div class="copilot-action-card">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <div>
                                    <div class="fw-bold text-white fs-6"><i class="bi bi-person-fill text-info me-1"></i>${p.nome}</div>
                                    <small style="color: #94a3b8;">CPF: ${p.cpf} | Mãe: ${p.mae}</small>
                                </div>
                                ${badgeAlerta}
                            </div>
                    `;

                    if (p.procedimentos && p.procedimentos.length > 0) {
                        html += `<div class="d-flex flex-column gap-1 mt-1 border-top pt-2" style="border-color: rgba(255,255,255,0.1) !important;">`;
                        p.procedimentos.forEach(proc => {
                            let corPapel = proc.papel === 'AUTOR' ? 'text-danger' : (proc.papel === 'VITIMA' ? 'text-success' : 'text-info');
                            html += `
                                <div class="d-flex align-items-center justify-content-between py-1 px-2 rounded" style="background: rgba(0,0,0,0.2); font-size: 0.76rem;">
                                    <div>
                                        <strong class="${corPapel}">${proc.papel}</strong> no BOE <span class="font-monospace text-white">${proc.boe}</span>
                                        <div style="color: #cbd5e1;">${proc.crime}</div>
                                    </div>
                                    ${proc.id ? `<button type="button" class="btn btn-xs btn-outline-primary btn-copilot-abrir-boe py-0 px-2" style="font-size: 0.7rem;" data-id="${proc.id}" data-boe="${proc.boe}"><i class="bi bi-folder2-open"></i> Abrir</button>` : ''}
                                </div>
                            `;
                        });
                        html += `</div>`;
                    }

                    html += `</div>`;
                });

                html += `</div>`;
                addMessage(html, false, true);

                // Ativa os botões de carregar BOE direto da ficha de antecedentes
                document.querySelectorAll('.btn-copilot-abrir-boe').forEach(btn => {
                    btn.onclick = function() {
                        const id = this.getAttribute('data-id');
                        const boeNum = this.getAttribute('data-boe');
                        if (window.OcorrenciasApp && typeof window.OcorrenciasApp.carregarDadosRegistro === 'function') {
                            window.OcorrenciasApp.carregarDadosRegistro(id);
                            addMessage(`✅ Procedimento do BOE **${boeNum}** carregado no formulário!`);
                        }
                    };
                });

            } catch (err) {
                console.error('Erro ao consultar antecedentes:', err);
                addMessage('⚠️ Falha ao exibir antecedentes: ' + err.message);
            }
            return;
        }

        if (toolCall.name === 'listar_procedimentos') {
            try {
                const args = JSON.parse(toolCall.arguments);
                const termo = args.termo || '';
                const resultados = args.resultados || [];

                if (resultados.length === 0) {
                    addMessage(`Nenhum procedimento encontrado com o termo **"${termo}"** no banco de dados.`);
                    return;
                }

                let listHtml = `
                    <div class="mb-2">${formatarTextoMarkdown(textoInformativo || 'Procedimentos localizados:')}</div>
                    <div class="d-flex flex-column gap-2">
                `;

                resultados.forEach(item => {
                    listHtml += `
                        <div class="copilot-action-card d-flex align-items-center justify-content-between">
                            <div>
                                <div class="fw-bold text-white fs-6">
                                    <i class="bi bi-file-earmark-text-fill text-info me-1"></i>BOE: ${item.boe}
                                </div>
                                <div style="font-size: 0.76rem; color: #94a3b8;">
                                    <span>IP: ${item.ip}</span> | <span>Data: ${item.data}</span>
                                </div>
                                <div style="font-size: 0.74rem; color: #cbd5e1;" class="text-truncate" style="max-width: 250px;">
                                    ${item.crime}
                                </div>
                            </div>
                            <button type="button" class="btn btn-sm btn-primary fw-bold btn-copilot-abrir-boe shadow-sm" data-id="${item.id}" data-boe="${item.boe}">
                                <i class="bi bi-folder2-open me-1"></i>Abrir
                            </button>
                        </div>
                    `;
                });

                listHtml += `</div>`;
                addMessage(listHtml, false, true);

                // Ativa os cliques nos botões de abrir
                document.querySelectorAll('.btn-copilot-abrir-boe').forEach(btn => {
                    btn.onclick = function() {
                        const id = this.getAttribute('data-id');
                        const boeNum = this.getAttribute('data-boe');
                        if (window.OcorrenciasApp && typeof window.OcorrenciasApp.carregarDadosRegistro === 'function') {
                            window.OcorrenciasApp.carregarDadosRegistro(id);
                            addMessage(`✅ Procedimento do BOE **${boeNum}** carregado no formulário!`);
                        }
                    };
                });

            } catch (err) {
                console.error('Erro ao listar procedimentos:', err);
                addMessage('⚠️ Falha ao renderizar lista: ' + err.message);
            }
            return;
        }

        if (toolCall.name === 'carregar_procedimento') {
            try {
                const args = JSON.parse(toolCall.arguments);
                const boe = (args.boe || '').trim();

                if (!boe) {
                    addMessage('⚠️ Nenhum número de BOE informado para carregar.');
                    return;
                }

                // Card de Carregamento
                const cardHtml = `
                    <div class="mb-1">${formatarTextoMarkdown(textoInformativo || 'Buscando procedimento...')}</div>
                    <div class="copilot-action-card d-flex align-items-center justify-content-between mt-2">
                        <div>
                            <div class="fw-bold text-white fs-6"><i class="bi bi-folder-symlink text-warning me-1"></i>BOE: ${boe}</div>
                            <small class="text-muted">Carregando dados no formulário...</small>
                        </div>
                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-1">
                            <span class="spinner-border spinner-border-sm me-1" role="status"></span>Buscando
                        </span>
                    </div>
                `;
                addMessage(cardHtml, false, true);

                const rotaBuscarPorBoe = (window.rotas && window.rotas.inicio && window.rotas.inicio.buscarPorBoe) 
                    ? `${window.rotas.inicio.buscarPorBoe}/${encodeURIComponent(boe)}`
                    : `/inicio/buscar-por-boe/${encodeURIComponent(boe)}`;

                fetch(rotaBuscarPorBoe)
                    .then(res => res.json())
                    .then(data => {
                        if (data.success && data.data && data.data.id) {
                            if (window.OcorrenciasApp && typeof window.OcorrenciasApp.carregarDadosRegistro === 'function') {
                                window.OcorrenciasApp.carregarDadosRegistro(data.data.id);
                                
                                // Alterna para a primeira aba (Dados Principais) e faz scroll suave até o topo do form
                                const tabInicio = document.querySelector('#abasPrincipais a[href="#inicio"]');
                                if (tabInicio) {
                                    const tabInstance = bootstrap.Tab.getInstance(tabInicio) || new bootstrap.Tab(tabInicio);
                                    tabInstance.show();
                                }
                                
                                addMessage(`✅ Procedimento do BOE **${boe}** carregado com sucesso no formulário! Todos os campos e envolvidos estão prontos.`);
                            } else {
                                addMessage(`⚠️ Procedimento localizado (ID: ${data.data.id}), mas o inicializador da tela não está disponível.`);
                            }
                        } else {
                            addMessage(`⚠️ ${data.message || 'Nenhum procedimento encontrado com o BOE informado.'}`);
                        }
                    })
                    .catch(err => {
                        console.error('Erro ao buscar BOE via Copilot:', err);
                        addMessage(`⚠️ Erro ao consultar o BOE ${boe} no banco de dados.`);
                    });

            } catch (err) {
                console.error('Erro ao processar carregar_procedimento:', err);
                addMessage('⚠️ Falha ao tentar carregar procedimento: ' + err.message);
            }
            return;
        }

        if (toolCall.name === 'abrir_editor') {
            try {
                const args = JSON.parse(toolCall.arguments);
                const pessoaId = args.pessoa_id;
                const tipoTermo = args.tipo_termo;

                // Card de Ação Interativa
                const cardHtml = `
                    <div class="mb-1">${formatarTextoMarkdown(textoInformativo || 'Documento identificado:')}</div>
                    <div class="copilot-action-card d-flex align-items-center justify-content-between mt-2">
                        <div>
                            <div class="fw-bold text-white fs-6"><i class="bi bi-file-earmark-text text-info me-1"></i>${tipoTermo}</div>
                            <small class="text-muted">Ação processual autorizada</small>
                        </div>
                        <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1">
                            <i class="bi bi-check-circle me-1"></i>Abrindo...
                        </span>
                    </div>
                `;
                addMessage(cardHtml, false, true);

                // Determinar papel da pessoa
                let papelOriginal = '';
                if (window.envolvidosChips) {
                    for (const [papel, lista] of Object.entries(window.envolvidosChips)) {
                        const encontrou = lista.find(p => String(p.id || p.pessoa_id) === String(pessoaId));
                        if (encontrou) {
                            papelOriginal = papel.charAt(0).toUpperCase() + papel.slice(1);
                            if (papelOriginal.endsWith('s')) papelOriginal = papelOriginal.slice(0, -1);
                            break;
                        }
                    }
                }
                if (!papelOriginal) papelOriginal = 'Outro';

                const boe = (document.getElementById('inputBOE') ? document.getElementById('inputBOE').value : (document.getElementById('inputNrBOE') ? document.getElementById('inputNrBOE').value : ''));

                // Execução real da abertura do documento
                if (typeof window.abrirEditorOitiva === 'function') {
                    window.abrirEditorOitiva(tipoTermo, boe, pessoaId, papelOriginal, '');
                } else if (window.OcorrenciasApp && typeof window.OcorrenciasApp.abrirEditorOitiva === 'function') {
                    window.OcorrenciasApp.abrirEditorOitiva(tipoTermo, boe, pessoaId, papelOriginal, '');
                } else if (typeof rotasImpressaoInicio !== 'undefined' && rotasImpressaoInicio[tipoTermo] && window.OcorrenciasApp && typeof window.OcorrenciasApp.imprimirDocumentoInicio === 'function') {
                    window.OcorrenciasApp.imprimirDocumentoInicio(tipoTermo);
                } else if (typeof window.abrirDocumento === 'function') {
                    window.abrirDocumento(tipoTermo, pessoaId);
                } else {
                    console.warn('⚠️ [Copilot] Nenhuma função compatível de abertura encontrada para:', tipoTermo);
                }
            } catch (err) {
                console.error('Erro ao executar toolCall:', err);
                addMessage('⚠️ Erro ao acionar o documento: ' + err.message);
            }
        }
    }
});
