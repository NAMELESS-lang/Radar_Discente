<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="../css/bootstrap.css">
</head>
<body>
    <main>
        <div class="container">
        <div class="row">
            // Logo
            <div class="col-12">
                <img class="img-fluid rounded" src="/sports-q-c-140-140-3.jpg" alt="Bike"/>
            </div>
        </div>
            // Caixa de mensagem
        <div class="row">
            <div class="col-12">
                <div class="alert theme-warning" role="alert">
                    <div>
                        <h4 class="alert-heading mb-2">Warning!</h4>
                        <p>Best check yo self, you're not looking too good. Nulla vitae elit libero, a pharetra augue. Praesent commodo cursus magna, <a href="#" class="alert-link">vel scelerisque nisl consectetur et</a>.</p>
                    </div>
                    <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
            </div>
        </div>
        // Formulário
        <div class="row">
            <div class="col-12">
                <form class="vstack gap-5">
                <div class="form-field">
                    <label for="exampleInputEmail1" class="form-label">Email address</label>
                    <input type="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" placeholder="Enter email">
                    <div id="emailHelp" class="form-text">We'll never share your email with anyone else.</div>
                </div>
                <div class="form-field">
                    <label for="exampleInputPassword1" class="form-label">Password</label>
                    <input type="password" class="form-control" id="exampleInputPassword1" placeholder="Password" autocomplete="off">
                </div>
                </form>
            </div>
        </div>
        </div>
    </main>
</body>
</html>