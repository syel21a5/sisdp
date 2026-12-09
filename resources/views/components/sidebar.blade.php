<!-- Menu Lateral Institucional Unificado SISDEPOL -->
<div class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <div class="brand-icon">
            <i class="bi bi-shield-shaded"></i>
        </div>
        <div>
            <h5>SISDEPOL</h5>
            <small>167ª CIRCUNSCRIÇÃO</small>
        </div>
        @php
            $userPermissions = Auth::user()->permissions ?? [];
            $hasMenuAccess = isset($userPermissions['menu_lateral']) ? $userPermissions['menu_lateral'] : true;
            $canApreensao = isset($userPermissions['apreensao']) ? $userPermissions['apreensao'] : true;
            $canAdministrativo = isset($userPermissions['administrativo']) ? $userPermissions['administrativo'] : true;
            $canCelular = isset($userPermissions['celular']) ? $userPermissions['celular'] : true;
            $canVeiculo = isset($userPermissions['veiculo']) ? $userPermissions['veiculo'] : true;
            $canIntimacao = isset($userPermissions['intimacao']) ? $userPermissions['intimacao'] : true;
            $canApreensaoOutros = isset($userPermissions['apreensao_outros']) ? $userPermissions['apreensao_outros'] : true;
            $canApfd = isset($userPermissions['apfd']) ? $userPermissions['apfd'] : true;
            $canAuditoriaChips = isset($userPermissions['auditoria_chips']) ? $userPermissions['auditoria_chips'] : false;
            $canInfopol = (Auth::check() && in_array(Auth::user()->username, ['vandeleys.silva', 'admin'])) || (!empty($userPermissions['infopol']));
            $canRelatorios = isset($userPermissions['relatorios']) ? $userPermissions['relatorios'] : true;
            $isSuperAdmin = Auth::check() && (in_array(Auth::user()->username, ['vandeleys.silva', 'admin']) || (Auth::user()->nivel_acesso ?? '') === 'administrador');
            $canCopilotIa = $isSuperAdmin || (isset($userPermissions['copilot_ia']) ? (bool)$userPermissions['copilot_ia'] : true);
            $canArquivosOffline = $isSuperAdmin || !empty($userPermissions['arquivos_offline']);
            $currentRoute = Route::currentRouteName() ?? '';
        @endphp
    </div>

    <ul class="sidebar-menu">
        <div class="sidebar-section-title">PRINCIPAL</div>

        <li>
            <a href="{{ route('geral') }}" class="{{ $currentRoute == 'geral' ? 'active' : '' }}">
                <i class="bi bi-house-door-fill"></i> Home
            </a>
        </li>

        @if($hasMenuAccess && $canApfd)
            <li class="{{ !$hasMenuAccess ? 'menu-disabled' : '' }}">
                <a href="{{ route('inicio') }}" class="{{ in_array($currentRoute, ['inicio', 'ip.apfd']) ? 'active' : '' }} {{ !$hasMenuAccess ? 'permission-tooltip' : '' }}">
                    <i class="bi bi-file-earmark-text-fill"></i> Módulo APFD | IP
                </a>
            </li>
        @endif

        <div class="sidebar-section-title">CARTÓRIO & INVESTIGAÇÃO</div>

        @if($hasMenuAccess && $canAdministrativo)
            <li>
                <a href="{{ route('administrativo.index') }}" target="_blank" class="{{ str_contains($currentRoute, 'administrativo') ? 'active' : '' }}">
                    <i class="bi bi-archive-fill"></i> Administrativo
                </a>
            </li>
        @endif

        @if($hasMenuAccess && $canApreensao && ($canCelular || $canVeiculo))
            <li>
                <div class="sidebar-group-card">
                    <button class="menu-toggle" type="button" onclick="toggleSubmenu('apreensao-submenu')">
                        <span><i class="bi bi-box-seam-fill"></i> Apreensão</span>
                        <i class="bi bi-chevron-down ms-auto" style="font-size: 0.75rem;"></i>
                    </button>
                    <ul class="sidebar-submenu" id="apreensao-submenu">
                        @if($canCelular)
                            <li><a href="{{ route('celular') }}" target="_blank" class="{{ $currentRoute == 'celular' ? 'active' : '' }}"><i class="bi bi-phone-fill text-info"></i> Celulares</a></li>
                        @endif
                        @if($canVeiculo)
                            <li><a href="{{ route('veiculo') }}" target="_blank" class="{{ $currentRoute == 'veiculo' ? 'active' : '' }}"><i class="bi bi-car-front-fill text-warning"></i> Veículos</a></li>
                        @endif
                        @if($canApreensaoOutros)
                            <li><a href="#"><i class="bi bi-box-fill text-secondary"></i> Outros Itens</a></li>
                        @endif
                    </ul>
                </div>
            </li>
        @endif

        @if($hasMenuAccess && $canIntimacao)
            <li>
                <a href="{{ route('intimacao.index') }}" target="_blank" class="{{ str_contains($currentRoute, 'intimacao') ? 'active' : '' }}">
                    <i class="bi bi-envelope-paper-fill"></i> Intimação
                </a>
            </li>
        @endif

        @if($hasMenuAccess)
            <li>
                <a href="{{ route('crimes.ciberneticos') }}" class="{{ str_contains($currentRoute, 'ciberneticos') ? 'active' : '' }}">
                    <i class="bi bi-shield-lock-fill text-info"></i> Crimes Cibernéticos
                </a>
            </li>
        @endif

        <div class="sidebar-section-title">INTELIGÊNCIA & GESTÃO</div>

        @if($hasMenuAccess && $canRelatorios)
        <li class="nav-item">
            <a class="nav-link collapsed" href="#submenuRelatorios" data-bs-toggle="collapse" 
               aria-expanded="false" role="button">
                <i class="bi bi-bar-chart-line-fill"></i> Relatórios
                <i class="bi bi-chevron-down ms-auto" style="font-size: 0.75rem;"></i>
            </a>
            <div class="collapse" id="submenuRelatorios">
                <ul class="nav flex-column ms-3">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/relatorios/procedimentos') }}">
                            <i class="bi bi-list-check"></i> Procedimentos
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ in_array($currentRoute, ['consulta.pessoa.index', 'consulta.pessoa.detalhes']) ? 'active' : '' }}" href="{{ route('consulta.pessoa.index') }}">
                            <i class="bi bi-person-badge-fill"></i> Antecedentes
                        </a>
                    </li>
                    
                    @if($canAuditoriaChips || (Auth::check() && Auth::user()->nivel_acesso === 'administrador'))
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('administrativo.auditoria_chips') }}" style="color: #f59e0b !important;">
                            <i class="bi bi-diagram-3-fill"></i> Auditoria Chips
                        </a>
                    </li>
                    @endif
                </ul>
            </div>
        </li>

        @if($canInfopol)
        <li>
            <a href="{{ route('infopol.index') }}" target="_blank" style="color: #38bdf8 !important;">
                <i class="bi bi-cloud-arrow-down-fill" style="color: #38bdf8;"></i> Sincronização SDS
            </a>
        </li>
        @endif
        @endif

        @if($canArquivosOffline)
        <li>
            <a href="#" id="btnDocumentosLocais" class="d-flex align-items-center justify-content-between" title="Pesquisar e abrir arquivos PDF/DOCX no seu computador (Agente Local)">
                <span><i class="bi bi-pc-display" style="color: #a7f3d0;"></i> Arquivos Offline (PC)</span>
                <span class="badge bg-secondary ms-1" id="badgeAgenteLocalStatus" style="font-size: 0.65rem;">Offline</span>
            </a>
        </li>
        @endif

        <!-- BOTÃO ASSISTENTE IA (Exibido para usuários com permissão habilitada) -->
        @if($canCopilotIa)
        <li class="mt-3 mb-2" style="padding: 0 4px;">
            <button type="button" class="btn btn-sidebar-ai w-100" data-bs-toggle="offcanvas" data-bs-target="#offcanvasCopilot" aria-controls="offcanvasCopilot">
                <i class="bi bi-robot" style="font-size: 1.2rem; color: #38bdf8;"></i> 
                <span>Assistente IA</span>
            </button>
        </li>
        @endif
    </ul>

    <div class="sidebar-footer">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-sm btn-outline-danger w-100 fw-semibold d-flex align-items-center justify-content-center gap-2 py-2" style="border-radius: 8px;">
                <i class="bi bi-box-arrow-right"></i> Sair do Sistema
            </button>
        </form>
    </div>
</div>

@if($canArquivosOffline)
<!-- Modal Arquivos Offline (Agente Local PC) -->
<div class="modal fade" id="modalDocumentosLocais" tabindex="-1" aria-labelledby="modalDocumentosLocaisLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-dark text-white py-2">
                <h6 class="modal-title fw-bold mb-0" id="modalDocumentosLocaisLabel">
                    <i class="bi bi-pc-display me-2"></i>Arquivos Offline (Computador Local)
                </h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Fechar"></button>
            </div>
            <div class="modal-body text-dark">
                <div id="alertaAgenteOffline" class="alert alert-secondary border mb-0">
                    <div class="d-flex align-items-start gap-3">
                        <i class="bi bi-plug fs-3 text-muted"></i>
                        <div class="flex-grow-1">
                            <h6 class="fw-bold mb-1">Mini-Agente Local não detectado neste computador</h6>
                            <p class="small text-muted mb-2">
                                Para buscar e abrir PDFs, DOCs e pastas do seu PC direto pelo navegador, execute o agente local
                                (<code>scripts/agente_local/iniciar_agente.bat</code> ou <code>SysDP_AgenteLocal.exe</code>) em <code>127.0.0.1:18765</code>.
                            </p>
                            <button type="button" class="btn btn-sm btn-primary" id="btnReconectarAgente">
                                <i class="bi bi-arrow-clockwise me-1"></i> Tentar Reconectar
                            </button>
                        </div>
                    </div>
                </div>

                <div id="conteudoAgenteOnline" class="d-none">
                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="small fw-bold text-secondary text-uppercase">Pastas-Mãe Autorizadas</span>
                            <button type="button" class="btn btn-sm btn-outline-primary py-0 px-2" id="btnAdicionarPastaMae">
                                <i class="bi bi-folder-plus me-1"></i> Adicionar Pasta
                            </button>
                        </div>
                        <div id="listaPastasMaeAgente"></div>
                    </div>

                    <div class="row g-2 mb-2">
                        <div class="col-md-7">
                            <div class="input-group input-group-sm">
                                <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                                <input type="text" class="form-control" id="inputBuscaDocsLocais" placeholder="Buscar por BOE, IP, nome ou arquivo...">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <select class="form-select form-select-sm" id="selectExtDocsLocais">
                                <option value="">Todos os tipos</option>
                                <option value="pdf">Somente PDF</option>
                                <option value="word">Word (.doc / .docx)</option>
                                <option value="planilha">Excel (.xls / .xlsx)</option>
                            </select>
                        </div>
                        <div class="col-md-2 d-grid">
                            <button type="button" class="btn btn-sm btn-primary fw-semibold" id="btnBuscarDocsLocais">Buscar</button>
                        </div>
                    </div>

                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
                        <div class="d-flex flex-wrap gap-1">
                            <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-2 d-none" id="btnQuickBuscaBoeLocal"></button>
                            <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-2 d-none" id="btnQuickBuscaIpLocal"></button>
                            <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-2" id="btnQuickListarRecentesLocal">
                                <i class="bi bi-clock-history me-1"></i>Mais recentes
                            </button>
                        </div>
                        <span class="small text-muted" id="infoResultadosDocsLocais"></span>
                    </div>

                    <div class="table-responsive border rounded" style="max-height: 340px; overflow-y: auto;">
                        <table class="table table-sm table-hover mb-0">
                            <tbody id="tbodyResultadosDocsLocais">
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4 small">
                                        Digite um termo ou clique em Buscar.
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="modal-footer py-2 bg-light">
                <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Fechar</button>
            </div>
        </div>
    </div>
</div>
<script defer src="{{ asset('js/documentos_locais.js') }}?v={{ time() }}"></script>
@endif
