<?php

use App\Http\Controllers\FuncaoController;
use Illuminate\Support\Facades\Route;

Route::get('/',[FuncaoController::class, 'cadastrarFuncao']);