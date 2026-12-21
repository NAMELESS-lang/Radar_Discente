<?php

use App\Http\Controllers\FuncaoController;
use Illuminate\Support\Facades\Route;

Route::name('funcao.')->middleware(['auth','eAdministrador'])->group(function () {
    Route::controller(FuncaoController::class)->group(function () {

        Route::post('/cadastrarfuncao', 'cadastrarFuncao')->name('cadastrar');

        Route::put('/atualizarfuncao', 'atualizarFuncao')->name('atualizar');

        Route::delete('/deletarfuncao', 'deletarFuncao')->name('deletar');

        Route::get('/listarfuncoes', 'listarFuncoes')->name('listar');

        Route::get('/buscarfuncaopornome', 'buscarFuncaoNome')->name('buscar_nome');

    });
});