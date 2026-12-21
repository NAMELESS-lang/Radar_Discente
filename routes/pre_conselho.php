<?php

use App\Http\Controllers\PreConselhoController;
use Illuminate\Support\Facades\Route;

Route::name('preConselho.')->middleware(['auth','eConselheiroDaTurma'])->group(function () {
    Route::controller(PreConselhoController::class)->group(function () {

        Route::post('/cadastrarpreconselho', 'cadastrarPreConselho')->name('cadastrar');

        Route::put('/atualizarpreconselho', 'atualizarPreConselho')->name('atualizar');

        Route::delete('/deletarpreconselho', 'deletarPreConselho')->name('deletar');

        Route::get('/listarpreconselhos', 'listarPreConselhos')->name('listar');

        Route::get('/buscarpreconselhopordata', 'buscarData')->name('buscar_data');

        Route::get('/buscarpreconselhoporid/{id}', 'buscarId')->whereNumber('id')->name('buscar_id');

    });
});