<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield ('tituloPagina')</title>
    <link rel="stylesheet" href="{{ asset('css/bootstrap.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
</head>
<body>
    <main>
        <!-- nav -->
        <nav class="navbar navbar-expand-lg bg-primary" data-bs-theme="dark">
            <div class="container-fluid">
                <a class="navbar-brand">Radar Discente</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarColor01" aria-controls="navbarColor01" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarColor01">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                    @yield('linkInicio')
                    </li>
                    <li class="nav-item">
                        @yield('botaoVoltar')
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown" href="#" role="button" aria-haspopup="true" aria-expanded="false"><i class="bi bi-gear-wide-connected"></i> Gerenciar</a>
                        <div class="dropdown-menu">
                            <a class="dropdown-item" href="#">Pré-Conselhos</a>
                            <a class="dropdown-item" href="#">Observações</a>
                            @if(Auth::user()->eAdministrador())
                                <a class="dropdown-item" href="{{ route('gerenciar.usuarios') }}">Usuários</a>
                                <a class="dropdown-item" href="{{ route('gerenciar.funcoes') }}">Funções</a>
                                <a class="dropdown-item" href="{{ route('gerenciar.alunos') }}">Alunos</a>
                                <a class="dropdown-item" href="{{ route('gerenciar.turmas') }}">Turmas</a>
                                <a class="dropdown-item" href="#">Convites</a>
                                <a class="dropdown-item" href="#">Conselhos</a>
                                <a class="dropdown-item" href="{{ route('gerenciar.cursos') }}">Cursos</a>
                                <a class="dropdown-item" href="{{ route('gerenciar.disciplinas') }}">Disciplinas</a>
                                <a class="dropdown-item" href="{{ route('gerenciar.instituicoes') }}">Instituição de Ensino</a>
                            @endif
                    </li>
                </ul>
                <form class="d-flex">
                    <input class="form-control me-sm-2" type="search" placeholder="Search">
                    <button class="btn btn-secondary my-2 my-sm-0" type="submit">Search</button>
                </form>
                </div>
            </div>
        </nav>

    <div class="container">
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
</body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script> 
@yield('scripts')
</script>
</html>