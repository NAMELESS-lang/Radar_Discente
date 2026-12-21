<?php

use App\Http\Controllers\CursoController;
use Illuminate\Support\Facades\Route;

Route::name('curso.')->middleware(['auth','eAdministrador'])->group(function () {
    Route::controller(CursoController::class)->group(function () {

        Route::post('/cadastrarcurso', 'cadastrarCurso')->name('cadastrar');

        Route::put('/atualizarcurso', 'atualizarCurso')->name('atualizar');

        Route::delete('/deletarcurso', 'deletarCurso')->name('deletar');

        Route::get('/listarcursos', 'listarCursos')->name('listar');

        Route::get('/buscarcursopornome', 'buscarCursoPorNome')->name('buscar_nome');

        Route::get('/buscarcursoporid/{id}', 'buscarId')->whereNumber('id')->name('buscar_id');

    });
});