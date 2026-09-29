<?php

use App\Http\Controllers\FuncaoController;
use Illuminate\Support\Facades\Route;

Route::prefix('funcao')->group(function(){
    Route::post('/cadastrarfuncao',[FuncaoController::class, 'cadastrarFuncao']);

    Route::get('/editarfuncao',[FuncaoController::class, 'editarFuncao']);

    Route::put('/atualizarfuncao',[FuncaoController::class, 'atualizarFuncao']);

    Route::delete('/deletarfuncao',[FuncaoController::class, 'deletarFuncao']);

    Route::get('/buscarfuncaonome',[FuncaoController::class, 'buscarFuncaoNome']);

    Route::get('/listarfuncoes',[FuncaoController::class, 'listarFuncoes']);

});