<?php

use App\Http\Controllers\TurmaController;
use Illuminate\Support\Facades\Route;

Route::name('turma.')->middleware(['auth','eAdministrador'])->group(function () {
    Route::controller(TurmaController::class)->group(function () {

        Route::post('/cadastrarturma', 'cadastrarTurma')->name('cadastrar');

        Route::put('/atualizarturma', 'atualizarTurma')->name('atualizar');

        Route::delete('/deletarturma', 'deletarTurma')->name('deletar');

        Route::get('/listarturmas', 'listarTurmas')->name('listar');

        Route::get('/buscarturmapornome', 'buscarNome')->name('buscar_nome');

        Route::get('/buscarturmapornumero', 'buscarNumero')->name('buscar_numero');

        Route::get('/buscarturmaporid/{id}', 'buscarId')->whereNumber('id')->name('buscar_id');

    });
});