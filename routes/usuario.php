<?php

use App\Http\Controllers\UsuarioController;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

Route::name('usuario.')->middleware(['auth','eAdministrador'])->group(function () {
    Route::controller(UsuarioController::class)->group(function () {

        Route::post('/cadastrarusuario', 'cadastrarUsuario')->name('cadastrar');

        Route::put('/atualizarusuario', 'atualizarUsuario')->name('atualizar');

        Route::get('/editarusuario','editarUsuario')->name('editar');

        Route::delete('/deletarusuario', 'deletarUsuario')->name('deletar');

        Route::get('/listarusuarios', 'listarUsuarios')->name('listar');
        
        Route::get('/buscar', function(Request $request){

            if ($request->filled('nome')) {

                return redirect()->route('usuario.buscar_nome', [
                    'nome' => $request->nome
                ]);

            }

            if ($request->filled('email')) {

                return redirect()->route('usuario.buscar_email', [
                    'email' => $request->email
                ]);

            }

            return redirect()->route('gerenciar.usuarios');

        })->name('buscar');

        Route::get('/buscarusuariopornome', 'buscarNome')->name('buscar_nome');

        Route::get('/buscarusuarioporemail', 'buscarEmail')->name('buscar_email');

    });
});