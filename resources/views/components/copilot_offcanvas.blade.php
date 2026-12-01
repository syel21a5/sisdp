@php
    $uCopilot = Auth::user();
    $uPerms = $uCopilot->permissions ?? [];
    $isSuperCopilot = $uCopilot && (in_array($uCopilot->username, ['vandeleys.silva', 'admin']) || ($uCopilot->nivel_acesso ?? '') === 'administrador');
    $canRenderCopilot = $isSuperCopilot || (isset($uPerms['copilot_ia']) ? (bool)$uPerms['copilot_ia'] : true);
@endphp
@if($canRenderCopilot)
<!-- Offcanvas do Assistente IA Sisdepol (Police Copilot Executive Pro) -->
<div class="offcanvas offcanvas-start" tabindex="-1" id="offcanvasCopilot" aria-labelledby="offcanvasCopilotLabel"
     style="width: 480px; max-width: 95vw; background-color: #0f172a; color: #f8fafc; border-right: 1px solid #334155; box-shadow: 12px 0 40px rgba(0, 0, 0, 0.45); z-index: 1060;">
    
    <!-- Cabeçalho Dark Navy Institucional -->
    <div class="offcanvas-header d-flex justify-content-between align-items-center py-2 px-3"
         style="background: #1e293b; border-bottom: 2px solid #0284c7;">
        <div class="d-flex align-items-center gap-2">
            <div class="d-flex align-items-center justify-content-center rounded-3 shadow-sm text-white"
                 style="width: 36px; height: 36px; background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%); box-shadow: 0 0 10px rgba(2, 132, 199, 0.4);">
                <i class="bi bi-robot fs-5"></i>
            </div>
            <div>
                <h6 class="offcanvas-title mb-0 fw-bold text-white d-flex align-items-center gap-2" id="offcanvasCopilotLabel" style="font-size: 1rem; letter-spacing: 0.3px;">
                    Assistente Policial IA
                    <span class="badge rounded-pill bg-info text-dark fw-bold" style="font-size: 0.65rem;">ATIVO</span>
                </h6>
                <small class="text-secondary-emphasis d-block" style="font-size: 0.73rem; color: #94a3b8 !important;">Operações & Cartório SISDEPOL</small>
            </div>
        </div>
        <div class="d-flex align-items-center gap-1">
            <button type="button" class="btn btn-sm text-light px-2 py-1" id="btnCopilotClear" title="Nova Conversa / Limpar"
                    style="font-size: 0.76rem; background: rgba(255,255,255,0.08); border: 1px solid rgba(255,255,255,0.15); border-radius: 6px;">
                <i class="bi bi-arrow-counterclockwise me-1"></i>Limpar
            </button>
            <button type="button" class="btn-close btn-close-white ms-1" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
    </div>

    <!-- Barra de Ações Rápidas (Compacta no Topo) -->
    <div class="py-2 px-3" style="background: #182234; border-bottom: 1px solid #334155;">
        <div class="text-secondary fw-bold mb-1 d-flex align-items-center justify-content-between" style="font-size: 0.68rem; text-transform: uppercase; letter-spacing: 0.5px; color: #94a3b8 !important;">
            <span><i class="bi bi-lightning-charge-fill text-warning me-1"></i>Ações Rápidas:</span>
            <span class="badge" style="background: rgba(2, 132, 199, 0.2); color: #38bdf8; border: 1px solid rgba(56, 189, 248, 0.3); font-size: 0.62rem;">1 clique</span>
        </div>
        <div class="d-flex flex-wrap gap-1">
            <button type="button" class="btn btn-sm btn-copilot-quick" data-prompt="Faça um resumo executivo deste fato em 3 tópicos diretos.">
                📋 Resumo do Fato
            </button>
            <button type="button" class="btn btn-sm btn-copilot-quick" data-prompt="Quais perguntas devo fazer na oitiva do autor considerando os fatos do BOE?">
                ❓ Perguntas Autor
            </button>
            <button type="button" class="btn btn-sm btn-copilot-quick" data-prompt="Analise a tipificação penal e requisitos para fiança ou arbitramento com base na ocorrência.">
                ⚖️ Tipificação & Fiança
            </button>
            <button type="button" class="btn btn-sm btn-copilot-quick" data-prompt="Quais peças e termos processuais prioritários devem ser gerados agora para este caso?">
                📑 Peças Necessárias
            </button>
        </div>
    </div>

    <div class="offcanvas-body d-flex flex-column p-0" style="background-color: #0b1120;">

        <!-- Área de Digitação & Status ELEVADA (Logo acima das mensagens para visibilidade imediata) -->
        <div class="p-2 px-3 border-bottom shadow-sm" style="background: #1e293b; border-color: #334155 !important;">
            <form id="copilotForm" class="m-0">
                <div class="input-group rounded-3 overflow-hidden shadow-sm" style="border: 1px solid #475569;">
                    <textarea class="form-control" id="copilotInput" rows="2"
                              placeholder="Pergunte sobre o fato, peça termos ou mande comandos..."
                              onfocus="if(!this.dataset.origPlaceholder) this.dataset.origPlaceholder = this.placeholder; this.placeholder = '';"
                              onblur="if(this.dataset.origPlaceholder) this.placeholder = this.dataset.origPlaceholder;"
                              style="background: #0f172a; color: #f8fafc; border: none; resize: none; font-size: 0.88rem; padding: 8px 12px; line-height: 1.4;"
                              required></textarea>
                    <button class="btn px-3 fw-bold d-flex align-items-center justify-content-center" type="submit" id="btnCopilotSend"
                            style="background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%); color: #fff; border: none; transition: all 0.2s;"
                            title="Enviar comando (Enter)">
                        <i class="bi bi-send-fill fs-5"></i>
                    </button>
                </div>
                <div class="d-flex justify-content-between align-items-center mt-1 px-1">
                    <span style="font-size: 0.72rem; color: #10b981;">
                        <i class="bi bi-shield-lock-fill me-1"></i>Ambiente Seguro SISDEPOL
                    </span>
                    <span style="font-size: 0.72rem; color: #94a3b8;">
                        Enter para enviar
                    </span>
                </div>
            </form>
        </div>

        <!-- Área de Conversação (Cards com Contraste Slate/Dark Moderno) -->
        <div id="copilotChatBox" class="flex-grow-1 p-3"
             style="overflow-y: auto; display: flex; flex-direction: column; gap: 12px; background-color: #0b1120;">
            
            <!-- Mensagem de Boas-Vindas da IA -->
            <div class="d-flex align-items-start gap-2">
                <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0 text-white shadow-sm"
                     style="width: 30px; height: 30px; background: #0284c7; font-size: 0.85rem;">
                    🛡️
                </div>
                <div class="copilot-bubble copilot-bubble-ai p-3 rounded-3 shadow-sm flex-grow-1"
                     style="font-size: 0.88rem; line-height: 1.45;">
                    <p class="mb-1 fw-bold text-info"><i class="bi bi-shield-check me-1"></i>Assistente Policial Inteligente Ativo</p>
                    <p class="mb-1 text-slate-200">Estou conectado aos dados da ocorrência, envolvidos, cartório e histórico do BOE.</p>
                    <p class="mb-0 text-muted" style="font-size: 0.8rem; color: #94a3b8 !important;">Converse sobre o caso, tire dúvidas jurídicas ou peça para gerar ofícios/laudos sob medida para um ou mais envolvidos.</p>
                </div>
            </div>

        </div>

    </div>
</div>
@endif
