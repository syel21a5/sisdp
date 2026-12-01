<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>SisDP - Administração</title>

    <!-- Favicon Online - Emoji de Policial -->
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>👮</text></svg>">

    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    
    <!-- DataTables Bootstrap 5 CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    
    <!-- jQuery UI CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.css">

    <!-- CSS Unificado SISDEPOL & Dark Mode -->
    <link rel="stylesheet" href="{{ asset('css/dark_mode.css') }}?v={{ time() }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}?v={{ time() }}_copilot">

    @stack('styles')

    <style>
        body {
            display: flex !important;
            flex-direction: column !important;
            min-height: 100vh;
            background-color: #121212 !important;
            margin: 0 !important;
            padding: 0 !important;
            width: 100% !important;
        }
        .navbar-custom {
            background-color: #0f172a !important;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            padding: 0.65rem 0;
            width: 100% !important;
            flex-shrink: 0;
        }
        .navbar-custom .container,
        .navbar-custom .container-fluid {
            background-color: transparent !important;
            padding-left: 1rem !important;
            padding-right: 1rem !important;
            padding-top: 0 !important;
            padding-bottom: 0 !important;
            margin-top: 0 !important;
            margin-bottom: 0 !important;
            border-radius: 0 !important;
            box-shadow: none !important;
            border: none !important;
        }
        main.container {
            flex: 1 0 auto;
            width: 100%;
            max-width: 1260px;
            margin-left: auto !important;
            margin-right: auto !important;
        }
        .navbar-brand {
            font-weight: 700;
            font-size: 1.25rem;
            color: #ffffff !important;
            letter-spacing: -0.3px;
        }
        .navbar-brand i {
            color: #3b82f6;
        }
        .nav-link-custom {
            font-weight: 500;
            color: #94a3b8 !important;
            padding: 0.45rem 1rem !important;
            border-radius: 8px;
            transition: all 0.15s ease-in-out;
            font-size: 0.95rem;
        }
        .nav-link-custom:hover {
            color: #ffffff !important;
            background-color: rgba(255, 255, 255, 0.06);
        }
        .nav-user-badge {
            color: #94a3b8;
            font-size: 0.85rem;
            font-weight: 500;
        }
        .btn-logout {
            border: 1px solid #ef4444;
            color: #f87171 !important;
            background: transparent;
            padding: 0.35rem 0.85rem;
            border-radius: 8px;
            font-size: 0.85rem;
            font-weight: 600;
            transition: all 0.15s ease-in-out;
        }
        .btn-logout:hover {
            background: #ef4444;
            color: #ffffff !important;
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-dark navbar-custom mb-4 shadow-sm">

        <div class="container" style="max-width: 1260px;">

            <a class="navbar-brand d-flex align-items-center gap-2" href="{{ url('/wf-geral') }}">

                <i class="bi bi-shield-lock-fill"></i> SisDP

            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">

                <span class="navbar-toggler-icon"></span>

            </button>

            <div class="collapse navbar-collapse" id="navbarNav">

                <!-- Menu ao lado do SisDP -->
                <ul class="navbar-nav me-auto align-items-center gap-1 ms-3">

                    <li class="nav-item">

                        <a class="nav-link nav-link-custom" href="{{ url('/wf-geral') }}">

                            <i class="bi bi-house me-1"></i> Início

                        </a>

                    </li>

                    <!-- Mostrar links apenas para administradores -->
                    @auth

                        @if(Auth::user()->nivel_acesso === 'administrador')

                            <li class="nav-item">
                                <a class="nav-link nav-link-custom" href="{{ route('usuarios.index') }}">
                                    <i class="bi bi-people me-1"></i> Usuários
                                </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link nav-link-custom" href="{{ route('administrativo.auditoria') }}">
                                    <i class="bi bi-list-ul me-1"></i> Auditoria
                                </a>
                            </li>

                        @endif

                    @endauth

                </ul>

                <!-- Ações Direita (Assistente IA + Usuário + Sair) -->
                <div class="d-flex align-items-center gap-3">

                    @auth
                        @php
                            $userApp = Auth::user();
                            $permsApp = $userApp->permissions ?? [];
                            $isSuperApp = in_array($userApp->username, ['vandeleys.silva', 'admin']) || (($userApp->nivel_acesso ?? '') === 'administrador');
                            $canCopilotApp = $isSuperApp || (isset($permsApp['copilot_ia']) ? (bool)$permsApp['copilot_ia'] : true);
                        @endphp

                        @if($canCopilotApp)
                            <button type="button" class="btn btn-sm btn-sidebar-ai d-flex align-items-center gap-2 px-3 py-1 shadow-sm"
                                    data-bs-toggle="offcanvas" data-bs-target="#offcanvasCopilot" aria-controls="offcanvasCopilot"
                                    style="border-radius: 8px; font-weight: 700; font-size: 0.82rem; height: 34px;"
                                    title="Abrir Assistente Policial Inteligente (Copilot)">
                                <i class="bi bi-robot" style="font-size: 1.05rem; color: #38bdf8;"></i>
                                <span>Assistente IA</span>
                            </button>
                        @endif

                        <span class="nav-user-badge d-none d-md-inline">
                            <i class="bi bi-person-circle me-1 text-primary"></i> {{ Auth::user()->nome ?? Auth::user()->username }}
                        </span>
                    @endauth

                    <form action="{{ route('logout') }}" method="POST" class="d-inline m-0">

                        @csrf

                        <button type="submit" class="btn btn-logout d-inline-flex align-items-center gap-1">

                            <i class="bi bi-box-arrow-right"></i> Sair

                        </button>

                    </form>

                </div>

            </div>

        </div>

    </nav>





    <main class="container">

        <!-- Mensagens de Alerta -->

        @if(session('success'))

            <div class="alert alert-success alert-dismissible fade show">

                <i class="bi bi-check-circle"></i> {{ session('success') }}

                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>

            </div>

        @endif



        @if(session('error'))

            <div class="alert alert-danger alert-dismissible fade show">

                <i class="bi bi-exclamation-circle"></i> {{ session('error') }}

                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>

            </div>

        @endif



        @if($errors->any())

            <div class="alert alert-danger alert-dismissible fade show">

                <i class="bi bi-exclamation-triangle"></i>

                <ul class="mb-0">

                    @foreach($errors->all() as $error)

                        <li>{{ $error }}</li>

                    @endforeach

                </ul>

                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>

            </div>

        @endif



        @yield('content')

    @include('partials.modal_reconhecimento')

    </main>



    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>

    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>


    <!-- JS Central do Sistema -->
    <script src="{{ asset('js/core.js') }}?v={{ time() }}"></script>
    <script src="{{ asset('js/DocumentoService.js') }}?v={{ time() }}"></script>

    @stack('scripts')

    <script>

        // Fechar alertas automaticamente após 5 segundos

        document.addEventListener('DOMContentLoaded', function() {

            const alerts = document.querySelectorAll('.alert');

            alerts.forEach(function(alert) {

                setTimeout(function() {

                    const bsAlert = new bootstrap.Alert(alert);

                    bsAlert.close();

                }, 5000);

            });

        });

    </script>

    @auth
        @if($canCopilotApp ?? false)
            @include('components.copilot_offcanvas')
            <script src="{{ asset('js/copilot.js') }}?v={{ time() }}"></script>
        @endif
    @endauth

</body>

</html>

