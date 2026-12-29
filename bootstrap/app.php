<?php

use App\Http\Middleware\eAdministrador;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        using: function() {
            Route::middleware('web')
            ->group(base_path('routes/instituicao_ensino.php'));
        }
    )
    ->withRouting(
        web: [__DIR__.'/../routes/login.php',__DIR__.'/../routes/usuario.php',__DIR__.'/../routes/web.php',__DIR__.'/../routes/funcao.php', __DIR__.'/../routes/instituicao_ensino.php',
        __DIR__.'/../routes/disciplina.php',__DIR__.'/../routes/turma.php',__DIR__.'/../routes/curso.php',__DIR__.'/../routes/aluno.php',__DIR__.'/../routes/observacao.php'],
    )
    ->withMiddleware(function (Middleware $middleware): void {
            $middleware->validateCsrfTokens(except: [
                'cadastrarinstituicaoensino',
                'deletarinstituicaoensino',
                'atualizarinstituicaoensino',
                'cadastrarfuncao',
                'atualizarfuncao',
                'deletarfuncao',
                'cadastrarusuario',
                'atualizarusuario',
                'deletarusuario',
                'cadastrarconvite',
                'atualizarconvite',
                'deletarconvite',
                'cadastrarcurso',
                'atualizarcurso',
                'deletarcurso',
                'cadastrarturma',
                'atualizarturma',
                'deletarturma',
                'cadastraraluno',
                'atualizaraluno',
                'deletaraluno',
                'cadastrardisciplina',
                'atualizardisciplina',
                'deletardisciplina',
                'cadastrarpreconselho',
                'atualizarpreconselho',
                'deletarpreconselho',
                'cadastrarobservacao',
                'atualizarobservacao',
                'deletarobservacao'
        ]);
        $middleware->alias([
        'eAdministrador' => \App\Http\Middleware\eAdministrador::class,
        'eConselheiroDaTurma' => \App\Http\Middleware\eConselheiroDaTurma::class,
    ]);
    })
    
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
