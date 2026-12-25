<?php

use App\Http\Controllers\InstituicaoEnsinoController;
use Illuminate\Support\Facades\Route;

Route::name('instituicao.')->middleware(['auth', 'eAdministrador'])->group(function () {
    Route::controller(InstituicaoEnsinoController::class)->group(function () {
        Route::post('/cadastrarinstituicao', 'cadastrarInstituicaoEnsino')->name('cadastrar');
        Route::put('/atualizarinstituicao', 'atualizarInstituicaoEnsino')->name('atualizar');
        Route::delete('/deletarinstituicao', 'deletarInstituicaoEnsino')->name('deletar');
        Route::get('/listarinstituicoes', 'listarInstituicaoEnsino')->name('listar');
        Route::get('/buscarinstituicaopornome', 'buscarInstituicaoEnsinoNome')->name('buscar_nome');
    });
});
