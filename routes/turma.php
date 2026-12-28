<?php

use App\Http\Controllers\TurmaController;
use Illuminate\Support\Facades\Route;

Route::name('turma.')->middleware(['auth','eAdministrador'])->group(function () {
    Route::controller(TurmaController::class)->group(function () {

        Route::post('/cadastrarturma', 'cadastrarTurma')->name('cadastrar');

        Route::get('editarTurma','editarTurma')->name('editar');

        Route::put('/atualizarturma', 'atualizarTurma')->name('atualizar');

        Route::delete('/deletarturma', 'deletarTurma')->name('deletar');

        Route::get('/listarturmas', 'listarTurmas')->name('listar');

        Route::get('/buscar','buscarTurma')->name('buscar');

        Route::get('/buscarturmapornome', 'buscarNome')->name('buscar_nome');

        Route::get('/buscarturmapornumero', 'buscarNumero')->name('buscar_numero');

        Route::post('/vinculardrofessordisciplina','vincularProfessorDisciplina')->name('vincular');

        Route::delete('/excluirvinculoprofessordisciplina','excluirVinculoProfessorDisciplina')->name('excluir_vinculo');

    });
});