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

        <div class="sidebar-section-title">INTELIGÊNCIA & FERRAMENTAS</div>

        @if($hasMenuAccess && $canRelatorios)
        <li>
            <div class="sidebar-group-card">
                <button class="menu-toggle" type="button" onclick="toggleSubmenu('relatorios-submenu')">
                    <span><i class="bi bi-bar-chart-line-fill"></i> Relatórios & Consultas</span>
                    <i class="bi bi-chevron-down ms-auto" style="font-size: 0.75rem;"></i>
                </button>
                <ul class="sidebar-submenu" id="relatorios-submenu">
                    <li>
                        <a href="{{ url('/relatorios/procedimentos') }}">
                            <i class="bi bi-list-check"></i> Procedimentos
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('consulta.pessoa.index') }}" class="{{ in_array($currentRoute, ['consulta.pessoa.index', 'consulta.pessoa.detalhes']) ? 'active' : '' }}">
                            <i class="bi bi-person-badge-fill"></i> Antecedentes
                        </a>
                    </li>
                    @if($canAuditoriaChips || (Auth::check() && Auth::user()->nivel_acesso === 'administrador'))
                    <li>
                        <a href="{{ route('administrativo.auditoria_chips') }}" style="color: #f59e0b !important;">
                            <i class="bi bi-diagram-3-fill"></i> Auditoria Chips
                        </a>
                    </li>
                    @endif
                </ul>
            </div>
        </li>
        @endif

        @if($hasMenuAccess || $canInfopol || $canArquivosOffline)
        <li>
            <div class="sidebar-group-card">
                <button class="menu-toggle" type="button" onclick="toggleSubmenu('ferramentas-submenu')">
                    <span><i class="bi bi-grid-fill text-info"></i> Ferramentas & Sistemas</span>
                    <i class="bi bi-chevron-down ms-auto" style="font-size: 0.75rem;"></i>
                </button>
                <ul class="sidebar-submenu" id="ferramentas-submenu">
                    @if($hasMenuAccess)
                    <li>
                        <a href="{{ route('crimes.ciberneticos') }}" class="{{ str_contains($currentRoute, 'ciberneticos') ? 'active' : '' }}">
                            <i class="bi bi-shield-lock-fill text-info"></i> Crimes Cibernéticos
                        </a>
                    </li>
                    @endif
                    @if($canInfopol)
                    <li>
                        <a href="{{ route('infopol.index') }}" target="_blank" style="color: #38bdf8 !important;">
                            <i class="bi bi-cloud-arrow-down-fill" style="color: #38bdf8;"></i> Sincronização SDS
                        </a>
                    </li>
                    @endif
                    @if($canArquivosOffline)
                    <li>
                        <a href="{{ route('arquivos.offline') }}" target="_blank" id="linkArquivosOffline" class="d-flex align-items-center justify-content-between {{ $currentRoute == 'arquivos.offline' ? 'active' : '' }}" title="Abrir Central de Arquivos Offline (PC) em nova aba">
                            <span><i class="bi bi-pc-display" style="color: #a7f3d0;"></i> Arquivos Offline</span>
                            <span class="badge bg-secondary ms-1" id="badgeAgenteLocalStatus" style="font-size: 0.62rem;">Offline</span>
                        </a>
                    </li>
                    @endif
                </ul>
            </div>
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
<script defer src="{{ asset('js/documentos_locais.js') }}?v={{ time() }}_tab"></script>
@endif
