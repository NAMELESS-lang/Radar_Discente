<?php

use App\Http\Controllers\UsuarioController;
use Illuminate\Support\Facades\Route;

Route::name('usuario.')->middleware(['auth', 'eAdministrador'])->group(function () {
    Route::controller(UsuarioController::class)->group(function () {
        Route::post('/cadastrarusuario', 'cadastrarUsuario')->name('cadastrar');
        Route::put('/atualizarusuario', 'atualizarUsuario')->name('atualizar');
        Route::delete('/deletarusuario', 'deletarUsuario')->name('deletar');
        Route::get('/listarusuarios', 'listarUsuarios')->name('listar');
        Route::get('/buscarUsuario', 'buscarUsuario')->name('buscarUsuario');
        Route::get('/buscarusuariopornome', 'buscarNome')->name('buscar_nome');
        Route::get('/buscarusuarioporemail', 'buscarEmail')->name('buscar_email');
    });
});
