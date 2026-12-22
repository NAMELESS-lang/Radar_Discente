<?php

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
        web: [__DIR__.'/../routes/login.php',__DIR__.'/../routes/usuario.php',__DIR__.'/../routes/web.php'],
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
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
