<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="{{ asset('css/bootstrap.css') }}">
</head>
<body>
    <main class="d-flex justify-content-center align-items-center min-vh-100">
        <div class="container">
        <div class="row justify-content-center">
            <!-- Logo -->
            <div class="col-12 col-sm-10 col-md-8 col-lg-6">
                <img class="rounded mx-auto d-block w-25"  src="{{ asset('img/logo.png') }}" alt="Logo do sistema radar discente"/>
            </div>
        </div>

        <!-- Caixa de mensagem -->
        <div class="row">
            @if(session('mensagem'))
             <div class="col-12 d-flex justify-content-center">
                <div class="alert alert-dismissible alert-danger col-12 col-sm-10 col-md-8 col-lg-6">
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    <p class="mb-0">{{ session('mensagem') }}</p>
                    </div>
                </div>
            @endif
        </div>
        <!-- Formulário -->
        <div class="row">
            <div class="col-12 d-flex justify-content-center">
               <form class="col-12 col-sm-10 col-md-8 col-lg-6" method="POST" action="{{ route('acesso.login') }}">
                @csrf
                <fieldset class="border rounded shadow-sm p-4 h-100">
                    <div>
                        <label for="email" class="form-label mt-4" ><h5>Email</h5></label>
                        <input type="email" class="form-control" name="email" id="exampleInputEmail1" aria-describedby="emailHelp" placeholder="Digite seu e-mail">
                    </div>
                    <div>
                        <label for="password" class="form-label mt-4"><h5>Senha</h5></label>
                        <input type="password" class="form-control" name="password" id="exampleInputPassword1" placeholder="Digite a sua senha" autocomplete="off">
                    </div>
                    <div class="d-flex justify-content-center mt-3">
                        <button class="btn btn-lg btn-primary" type="submit">Login</button>
                    </div>
                </fieldset>
               </form>
            </div>
        </div>
        </div>
    </main>
</body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.min.js" integrity="sha384-89aa4glufciPv46aKltztWQEmk+Tu9W2RhzXr6VcnUUEub7F8+06RcL2RYLCOHUq" crossorigin="anonymous"></script>
</html>