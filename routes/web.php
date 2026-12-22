<?php

use Illuminate\Support\Facades\Route;

Route::view('/home','base')->name('home');

Route::name('gerenciar.')->middleware(['auth'])->group(function () {

    // Páginas de Administrador
    Route::middleware('eAdministrador')->group(function () {
        Route::get('/gerenciaralunos', function () {
            return view('welcome');
        })->name('aluno');

        Route::get('/gerenciarturmas', function () {
            return view('welcome');
        })->name('turmas');
        
        Route::get('/gerenciarinstituicoes', function () {
            return view('welcome');
        })->name('instituicoes');

        Route::get('/gerenciarfuncoes', function () {
            return view('welcome');
        })->name('funcoes');

        Route::get('/gerenciarchamados', function () {
            return view('welcome');
        })->name('chamados');

        Route::get('/gerenciarobservacoes', function () {
            return view('welcome');
        })->name('observacoes');

        Route::get('/gerenciarcursos', function () {
            return view('welcome');
        })->name('cursos');

        Route::get('/gerenciarusuarios', function () {
            return view('welcome');
        })->name('usuarios');

        Route::get('/gerenciarpreconselhos', function () {
            return view('welcome');
        })->name('pre_conselhos');
});
});
