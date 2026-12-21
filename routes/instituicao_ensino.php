<?php

use App\Http\Controllers\InstituicaoEnsinoController;
use Illuminate\Support\Facades\Route;

Route::name('instituicaoEnsino.')->middleware(['auth','eAdministrador'])->group(function () {
   Route::controller(InstituicaoEnsinoController::class)->group(function () {
    Route::post('/cadastrarinstituicaoensino', 'cadastrarInstituicaoEnsino')->name('cadastrar');
    Route::put('/atualizarinstituicaoensino', 'atualizarInstituicaoEnsino')->name('atualizar');
    Route::delete('/deletarinstituicaoensino', 'deletarInstituicaoEnsino')->name('deletar');
    Route::get('/listarinstituicaoensino', 'listarInstituicaoEnsino')->name('listar');
    Route::get('/buscarinstituicaoensinopornome', 'buscarInstituicaoEnsinoPorNome')->name('buscar_nome');
    });
});
