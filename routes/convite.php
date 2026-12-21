<?php

use App\Http\Controllers\ConviteController;
use Illuminate\Support\Facades\Route;

Route::name('convite.')->middleware(['auth','eAdministrador'])->group(function () {
    Route::controller(ConviteController::class)->group(function () {

        Route::post('/cadastrarconvite', 'cadastrarConvite')->name('cadastrar');

        Route::put('/atualizarconvite', 'atualizarConvite')->name('atualizar');

        Route::delete('/deletarconvite', 'deletarConvite')->name('deletar');

        Route::get('/listarconvites', 'listarConvites')->name('listar');

        Route::get('/buscarconviteportitulo', 'buscarTitulo')->name('buscar_titulo');

        Route::get('/buscarconviteporid/{id}', 'buscarId')->whereNumber('id')->name('buscar_id');

    });
});