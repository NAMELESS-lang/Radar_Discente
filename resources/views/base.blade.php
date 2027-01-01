<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield ('tituloPagina')</title>
    <link rel="stylesheet" href="{{ asset('css/bootstrap.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
</head>

<style>
    :root {
    --sidebar-width: 230px;
    --sidebar-width-collapsed: 80px;
    }

    body {
        overflow-x: hidden;
        background-color: var(--bs-body-bg);
    }

    /* Menu lateral */
    .sidebar {
        width: var(--sidebar-width);
        height: 100vh;
        background-color: var(--bs-primary);
        transition: width 0.3s ease;
        z-index: 1000;
    }

    /* Menu lateral recolhido */
    .sidebar.collapsed {
        width: var(--sidebar-width-collapsed);
    }

    /* Links do menu */
    .sidebar-link {
        color: rgba(255, 255, 255, 0.85);
        transition: background-color 0.2s ease;
        border-radius: 6px;
        margin: 4px 16px;
        white-space: nowrap;
        overflow: hidden;
    }

    /* Mouse sobre os links */
    .sidebar-link:hover {
        background-color: rgba(255, 255, 255, 0.12);
        color: white;
    }

    /* Link selecionado */
    .sidebar-link.active {
        color: white;
        background-color: rgba(255, 255, 255, 0.18);
    }

    /* Título do sistema */
    .logo-text {
        color: white;
        white-space: nowrap;
        transition: opacity 0.3s ease;
    }

    /* Textos secundários */
    .sidebar .text-muted {
        color: rgba(255, 255, 255, 0.65) !important;
    }

    /* Área do perfil */
    .profile-section {
        border-top: 1px solid rgba(255, 255, 255, 0.2);
    }

    /* Conteúdo principal */
    .main-content {
        margin-left: var(--sidebar-width);

        width: calc(100% - var(--sidebar-width));

        min-width: 0;
        min-height: 100vh;

        background-color: var(--bs-body-bg);

        padding: 20px;

        transition: margin-left 0.3s ease, width 0.3s ease;
    }

    /* Conteúdo quando a sidebar estiver recolhida */
    .sidebar.collapsed ~ .main-content {
        margin-left: var(--sidebar-width-collapsed);

        width: calc(100% - var(--sidebar-width-collapsed));
    }

    /* Botão de recolher */
    .toggle-btn {
        position: absolute;
        right: -15px;
        top: 20px;

        background-color: white;
        color: var(--bs-primary);

        border-radius: 50%;
        width: 30px;
        height: 30px;
        border: none;

        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.15);

        z-index: 100;
        cursor: pointer;

        transition: transform 0.3s ease;
    }

    /* Girar a seta */
    .collapsed .toggle-btn {
        transform: rotate(180deg);
    }

    /* Ocultar textos ao recolher */
    .collapsed .hide-on-collapse,
    .collapsed .logo-text,
    .collapsed .profile-info {
        display: none;
    }

    /* Centralizar links recolhidos */
    .collapsed .sidebar-link {
        text-align: center;
        padding: 1rem !important;
        margin: 4px 8px;
    }

    /* Remover margem dos ícones */
    .collapsed .sidebar-link i {
        margin: 0 !important;
    }

    /* Ajustar o perfil recolhido */
    .collapsed .profile-section {
        padding: 10px !important;
    }

    /* Container do conteúdo principal */
    .main-content .container-fluid {
        width: 100%;
        max-width: 100%;
    }
</style>
<body>
    <div class="d-flex">
    <nav class="sidebar d-flex flex-column flex-shrink-0 position-fixed bg-primary">
        <button class="toggle-btn" onclick="toggleSidebar()">
            <i class="bi bi-arrow-left"></i>
        </button>

        <div class="p-4">
            <h4 class="logo-text fw-bold mb-0">Radar Discente</h4>
        </div>

        <div class="nav flex-column">
            <a href="#" class="sidebar-link active text-decoration-none p-3">
                <i class="fas fa-home me-3"></i>
                <span class="hide-on-collapse">Dashboard</span>
            </a>
            <a href="#" class="sidebar-link text-decoration-none p-3">
                <i class="fas fa-chart-bar me-3"></i>
                <span class="hide-on-collapse">Analytics</span>
            </a>
            <a href="#" class="sidebar-link text-decoration-none p-3">
                <i class="fas fa-users me-3"></i>
                <span class="hide-on-collapse">Customers</span>
            </a>

            <a href="#" class="sidebar-link text-decoration-none p-3">
                <i class="fas fa-box me-3"></i>
                <span class="hide-on-collapse">Products</span>
            </a>
            <a href="#" class="sidebar-link text-decoration-none p-3">
                <i class="fas fa-gear me-3"></i>
                <span class="hide-on-collapse">Settings</span>
            </a>
            
        </div>

        <div class="profile-section mt-auto p-4">
            <div class="d-flex align-items-center">
                <div class="ms-3 profile-info">
                    <h6 class="text-white mb-0">Alex Morgan</h6>
                    <small class="text-muted">Admin</small>
                </div>
            </div>
        </div>
    </nav>

    <main class="main-content">
        <div class="container-fluid">
             <div id="rowMensagem" class="row mt-3">
            @if($errors->any())

            <div class="alert alert-danger">

                @foreach($errors->all() as $erro)

                    <p class="mb-0">{{ $erro }}</p>

                @endforeach

            </div>

        @endif
            @if(session('mensagem'))

                <div class="col-12 d-flex justify-content-center mt-3">

                    <div class="alert alert-dismissible alert-success
                                col-12 col-md-10 col-lg-8">

                        <button type="button"
                                class="btn-close"
                                data-bs-dismiss="alert"
                                aria-label="Fechar">
                        </button>

                        <p class="mb-0">{{ session('mensagem') }}</p>

                    </div>

                </div>

            @endif

            @if($errors->any())

                <div class="col-12 d-flex justify-content-center mt-3">

                    <div class="alert alert-dismissible alert-danger
                                col-12 col-md-10 col-lg-8">

                        <button type="button"
                                class="btn-close"
                                data-bs-dismiss="alert"
                                aria-label="Fechar">
                        </button>

                        @foreach($errors->all() as $erro)

                            <p class="mb-0">{{ $erro }}</p>

                        @endforeach

                    </div>

                </div>

            @endif

        </div>
        <!-- Conteúdo principal -->
        <div class="row">
            <div class="col-12">
                @yield ('conteudoPrincipal')
            </div>
        </div>

        <!-- Rodapé -->
        <div class="row">
            <div class="col-12">
            </div>
        </div>
        </div>
    </main>

    <script>
        function toggleSidebar() {
            const sidebar = document.querySelector('.sidebar');
            sidebar.classList.toggle('collapsed');
        }
    </script>
</div>
</body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script> 
@yield('scripts')
</script>
</html>
