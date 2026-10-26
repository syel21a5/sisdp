<!-- Modal para Importação Híbrida de BOE (Texto ou PDF) -->
<div class="modal fade" id="{{ $modalId ?? 'modalImportarBoe' }}" tabindex="-1" aria-labelledby="{{ $modalId ?? 'modalImportarBoe' }}Label" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content shadow-lg border-0 rounded-4">
            <div class="modal-header border-bottom-0 pb-0">
                <h5 class="modal-title fw-bold" id="{{ $modalId ?? 'modalImportarBoe' }}Label">
                    <i class="bi bi-cloud-arrow-up-fill text-primary me-2"></i>{{ $modalTitle ?? 'Importar Histórico do BOE pelo Sistema' }}
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <div class="modal-body pt-3">
                <div class="alert alert-light border d-flex align-items-center justify-content-between py-2 px-3 mb-3 rounded-3" style="font-size: 8.5pt;">
                    <div class="d-flex align-items-center text-secondary">
                        <i class="bi bi-shield-check text-primary fs-5 me-2"></i>
                        <span>Compatível com boletins da <strong>Polícia Civil (PCPE)</strong> e <strong>Polícia Militar (PMPE)</strong>.</span>
                    </div>
                    <span class="badge bg-primary text-white px-2 py-1">
                        <i class="bi bi-cpu-fill me-1"></i>Extração Inteligente
                    </span>
                </div>

                <!-- Abas de Navegação -->
                <ul class="nav nav-pills nav-fill mb-3 p-1 bg-light border rounded-3" id="boeImportTabs{{ $suffix ?? '' }}" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active rounded-3 fw-bold text-dark" id="tab-texto{{ $suffix ?? '' }}" data-bs-toggle="tab" data-bs-target="#content-texto{{ $suffix ?? '' }}" type="button" role="tab">
                            <i class="bi bi-fonts me-2 text-primary"></i> Colar Texto
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link rounded-3 fw-bold text-dark" id="tab-pdf{{ $suffix ?? '' }}" data-bs-toggle="tab" data-bs-target="#content-pdf{{ $suffix ?? '' }}" type="button" role="tab">
                            <i class="bi bi-file-earmark-pdf-fill me-2 text-danger"></i> Enviar PDF
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link rounded-3 fw-bold text-dark" id="tab-buscar{{ $suffix ?? '' }}" data-bs-toggle="tab" data-bs-target="#content-buscar{{ $suffix ?? '' }}" type="button" role="tab">
                            <i class="bi bi-database-check me-2 text-success"></i> BOE Já Extraído
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link rounded-3 fw-bold text-dark" id="tab-infopol{{ $suffix ?? '' }}" data-bs-toggle="tab" data-bs-target="#content-infopol{{ $suffix ?? '' }}" type="button" role="tab">
                            <i class="bi bi-cloud-arrow-down-fill me-2 text-primary"></i> Buscar no Infopol
                        </button>
                    </li>
                </ul>
                
                <div class="tab-content" id="boeImportTabsContent{{ $suffix ?? '' }}">
                    <!-- Aba de Texto -->
                    <div class="tab-pane fade show active" id="content-texto{{ $suffix ?? '' }}" role="tabpanel">
                        <div class="form-floating mb-3 shadow-sm">
                            <textarea class="form-control" id="textoBoe{{ $suffix ?? '' }}" placeholder="Copie todo o texto do Boletim e cole aqui..." style="height: 250px; resize: none; border-radius: 0.75rem;"></textarea>
                            <label for="textoBoe{{ $suffix ?? '' }}" class="text-muted"><i class="bi bi-clipboard me-1"></i> Cole o conteúdo do BOE aqui...</label>
                        </div>
                    </div>
                    
                    <!-- Aba de PDF -->
                    <div class="tab-pane fade" id="content-pdf{{ $suffix ?? '' }}" role="tabpanel">
                        <div class="card bg-light border-0 shadow-sm p-4 text-center" style="border-radius: 0.75rem;">
                            <i class="bi bi-file-earmark-pdf text-danger mb-3" style="font-size: 3rem;"></i>
                            <h6 class="fw-bold">Envio de Arquivo PDF</h6>
                            <p class="text-muted small mb-4">Selecione o arquivo PDF original do Boletim de Ocorrência salvo no seu computador.</p>
                            <div>
                                <input class="form-control" type="file" id="pdfBoe{{ $suffix ?? '' }}" accept=".pdf" style="border-radius: 0.5rem;">
                            </div>
                        </div>
                    </div>

                    <!-- Aba Buscar BOE Já Extraído -->
                    <div class="tab-pane fade" id="content-buscar{{ $suffix ?? '' }}" role="tabpanel">
                        <div class="card bg-light border-0 shadow-sm p-4 text-center" style="border-radius: 0.75rem;">
                            <i class="bi bi-database-check text-success mb-3" style="font-size: 3rem;"></i>
                            <h6 class="fw-bold">Reutilizar BOE Já Processado</h6>
                            <p class="text-muted small mb-3">Digite o número do BOE que <strong>você já extraiu</strong> em outra tela (ex: IP/APFD). Os dados serão carregados automaticamente, <strong>sem precisar colar ou extrair de novo</strong>.</p>
                            <div class="input-group input-group-lg mx-auto" style="max-width: 460px;">
                                <input type="text" class="form-control" id="inputBoeBuscar{{ $suffix ?? '' }}" placeholder="Ex: 26E0257002301" style="border-radius: 0.5rem 0 0 0.5rem;">
                                <button type="button" class="btn btn-success px-4 fw-bold" id="btnBuscarBoeExtraido{{ $suffix ?? '' }}" style="border-radius: 0 0.5rem 0.5rem 0;" title="Carregar dados deste BOE">
                                    <i class="bi bi-search me-1"></i> Buscar
                                </button>
                            </div>
                            <div id="buscarBoeFeedback{{ $suffix ?? '' }}" class="mt-3 small"></div>
                        </div>
                    </div>

                    <!-- Aba Buscar no Infopol pelo Número -->
                    <div class="tab-pane fade" id="content-infopol{{ $suffix ?? '' }}" role="tabpanel">
                        <div class="card bg-light border-0 shadow-sm p-4 text-center" style="border-radius: 0.75rem;">
                            <i class="bi bi-cloud-download text-primary mb-3" style="font-size: 3rem;"></i>
                            <h6 class="fw-bold">Buscar BOE Direto no Infopol (SDS-PE)</h6>
                            <p class="text-muted small mb-3">Digite o número do BOE para <strong>baixar e importar automaticamente</strong> do sistema Infopol via conexão segura.</p>
                            <div class="input-group input-group-lg mx-auto" style="max-width: 480px;">
                                <input type="text" class="form-control" id="inputBoeInfopol{{ $suffix ?? '' }}" placeholder="Ex: 26E0257002301 ou 12E0167..." style="border-radius: 0.5rem 0 0 0.5rem;">
                                <button type="button" class="btn btn-primary text-white px-4 fw-bold" id="btnBuscarBoeInfopol{{ $suffix ?? '' }}" style="border-radius: 0 0.5rem 0.5rem 0;" title="Buscar diretamente no Infopol">
                                    <i class="bi bi-cloud-arrow-down me-1"></i> Importar do Infopol
                                </button>
                            </div>
                            <div id="infopolBoeFeedback{{ $suffix ?? '' }}" class="mt-3 small"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Barra de Progresso da IA -->
            <div id="{{ strtolower($suffix ?? '') === 'intimacao' ? 'boeProgressWrapperIntimacao' : (strtolower($suffix ?? '') === 'veiculo' ? 'veiculoProgressWrapper' : (strtolower($suffix ?? '') === 'celular' ? 'celularProgressWrapper' : 'boeProgressWrapper')) }}" class="px-4 pb-3" style="display:none;">
                <div class="d-flex justify-content-between mb-1">
                    <small class="text-primary fw-bold" id="{{ strtolower($suffix ?? '') === 'intimacao' ? 'boeProgressLabelIntimacao' : (strtolower($suffix ?? '') === 'veiculo' ? 'veiculoProgressLabel' : (strtolower($suffix ?? '') === 'celular' ? 'celularProgressLabel' : 'boeProgressLabel')) }}">🤖 Processando documento...</small>
                    <small class="text-primary fw-bold" id="{{ strtolower($suffix ?? '') === 'intimacao' ? 'boeProgressPercentIntimacao' : (strtolower($suffix ?? '') === 'veiculo' ? 'veiculoProgressPercent' : (strtolower($suffix ?? '') === 'celular' ? 'celularProgressPercent' : 'boeProgressPercent')) }}">0%</small>
                </div>
                <div class="progress" style="height: 8px; border-radius: 10px;">
                    <div id="{{ strtolower($suffix ?? '') === 'intimacao' ? 'boeProgressBarIntimacao' : (strtolower($suffix ?? '') === 'veiculo' ? 'veiculoProgressBar' : (strtolower($suffix ?? '') === 'celular' ? 'celularProgressBar' : 'boeProgressBar')) }}" class="progress-bar progress-bar-striped progress-bar-animated bg-primary" role="progressbar" style="width: 0%; border-radius: 10px;" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
                </div>
            </div>

            <div class="modal-footer bg-light border-top-0 rounded-bottom-4 d-flex justify-content-between">
                <button type="button" class="btn btn-secondary px-3 fw-semibold" style="border-radius: 0.5rem;" data-bs-dismiss="modal">Fechar</button>
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-primary px-3 fw-semibold shadow-sm" id="btnProcessarBoe{{ $suffix ?? '' }}" style="border-radius: 0.5rem;" title="Extração Rápida por Regras Nativas (Regex)">
                        <i class="bi bi-cpu me-1"></i> Motor Nativo
                    </button>
                    @php
                        $userAuth = auth()->user();
                        $canUseIa = !($userAuth && isset($userAuth->permissions['extracao_boe_ia']) && !$userAuth->permissions['extracao_boe_ia']);
                        if (isset($somenteNativo) && $somenteNativo) {
                            $canUseIa = false;
                        }
                    @endphp
                    
                    @if($canUseIa)
                        <button type="button" class="btn btn-success px-4 fw-bold shadow-sm" id="btnProcessarIA{{ $suffix ?? '' }}" style="border-radius: 0.5rem;" title="Extrair usando a Inteligência Artificial">
                            <i class="bi bi-robot text-white me-1"></i> Extrair com Inteligência Artificial <span class="badge bg-white text-success ms-1" style="font-size: 7.5pt;">RECOMENDADO</span>
                        </button>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
