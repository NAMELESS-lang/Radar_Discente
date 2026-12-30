<?php

use App\Http\Controllers\ObservacaoController;
use Illuminate\Support\Facades\Route;

Route::name('observacao.')->middleware('auth')->group(function () {
    Route::controller(ObservacaoController::class)->group(function () {

        Route::post('/cadastrarobservacao', 'cadastrarObservacao')->name('cadastrar');

        Route::put('/atualizarobservacao', 'atualizarObservacao')->name('atualizar');

        Route::delete('/deletarobservacao', 'deletarObservacao')->name('deletar');

        Route::get('/listarobservacoesporaluno', 'listarObservacoesPorAluno')->name('listar_por_aluno');

        Route::get('/listarminhasobservacoes', 'listarMinhasObservacoes')->name('listar_minhas');

        Route::get('/listartipo', 'listarPorTipo')->name('listar_tipo');

        Route::get('/buscarobservacaoporid/{id}', 'buscarId')->whereNumber('id')->name('buscar_id');

        Route::get('/editarobservacao/{id}', 'editarObservacao')->whereNumber('id')->name('editar');

    });
});