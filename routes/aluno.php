<?php

use App\Http\Controllers\AlunoController;
use Illuminate\Support\Facades\Route;

Route::name('aluno.')->middleware(['auth', 'eAdministrador'])->group(function () {
    Route::controller(AlunoController::class)->group(function () {
        Route::post('/cadastraraluno', 'cadastrarAluno')->name('cadastrar');
        Route::put('/atualizaraluno', 'atualizarAluno')->name('atualizar');
        Route::delete('/deletaraluno', 'deletarAluno')->name('deletar');
        Route::get('/buscaraluno', 'buscarAluno')->name('buscar');
        Route::get('/listaralunosporturmahome','listarAlunosPorTurmaHome')->name('listar_home');
    });
});
