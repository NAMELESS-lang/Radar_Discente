<?php

use App\Http\Controllers\LoginController;
use Illuminate\Support\Facades\Route;
Route::name('acesso.')->group(function () {
    Route::controller(LoginController::class)->group(function () {

        Route::get('/paginalogin')->name('paginalogin');

        Route::post('/login', 'authenticate')->name('login');

        Route::post('/logout', 'logout')->middleware('auth')->name('logout');
    });
});

?>