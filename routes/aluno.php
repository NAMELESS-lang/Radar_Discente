<?php

use App\Http\Controllers\AlunoController;
use Illuminate\Support\Facades\Route;

Route::name('aluno.')->middleware(['auth','eAdministrador'])->group(function () {
    Route::controller(AlunoController::class)->group(function () {

        Route::post('/cadastraraluno', 'cadastrarAluno')->name('cadastrar');

        Route::put('/atualizaraluno', 'atualizarAluno')->name('atualizar');

        Route::delete('/deletaraluno', 'deletarAluno')->name('deletar');

        Route::get('/listaralunos', 'listarAlunos')->name('listar');

        Route::get('/buscaralunopornome', 'buscarNome')->name('buscar_nome');

        Route::get('/buscaralunopormatricula', 'buscarMatricula')->name('buscar_matricula');

        Route::get('/buscaralunoporid/{id}', 'buscarId')->whereNumber('id')->name('buscar_id');

        Route::get('/listaralunosporturma', 'listarAlunosPorTurma')->name('listar_por_turma');

    });
});