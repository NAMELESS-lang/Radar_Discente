<?php

use App\Http\Controllers\LoginController;
use Illuminate\Support\Facades\Route;
Route::name('instituicaoEnsino.')->group(function () {
    Route::controller(LoginController::class)->group(function () {
        Route::post('/login', 'authenticate')->name('login');

        Route::post('/logout', 'logout')->middleware('auth')->name('logout');
    });
});

?>