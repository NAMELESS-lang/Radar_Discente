<?php

use App\Http\Controllers\DisciplinaController;
use Illuminate\Support\Facades\Route;

Route::name('disciplina.')->middleware(['auth','eAdministrador'])->group(function () {
    Route::controller(DisciplinaController::class)->group(function () {

        Route::post('/cadastrardisciplina', 'cadastrarDisciplina')->name('cadastrar');

        Route::put('/atualizardisciplina', 'atualizarDisciplina')->name('atualizar');

        Route::delete('/deletardisciplina', 'deletarDisciplina')->name('deletar');

        Route::get('/listardisciplinas', 'listarDisciplinas')->name('listar');

        Route::get('/buscardisciplinapornome', 'buscarNome')->name('buscar_nome');

        Route::get('/buscardisciplinaporid/{id}', 'buscarId')->whereNumber('id')->name('buscar_id');

    });
});