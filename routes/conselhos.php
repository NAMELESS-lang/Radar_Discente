<?php

use App\Http\Controllers\ConselhoController;
use Illuminate\Support\Facades\Route;

Route::name('conselho.')->group(function () {
    Route::controller(ConselhoController::class)->group(function () {

        Route::post('/cadastrarconselho', 'cadastrarConselho')->name('cadastrar');

        Route::put('/atualizarconselho', 'atualizarConselho')->name('atualizar');

        Route::delete('/deletarconselho', 'deletarConselho')->name('deletar');

        Route::get('/listarconselhos', 'listarConselhos')->name('listar');

        Route::get('/buscarconselhopordata', 'buscarData')->name('buscar_data');

        Route::get('/buscarconselhoporano', 'buscarAno')->name('buscar_ano');

        Route::get('/buscarconselhoporid/{id}', 'buscarId')->whereNumber('id')->name('buscar_id');

    });
});