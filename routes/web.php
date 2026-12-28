<?php

use App\Http\Controllers\AlunoController;
use App\Http\Controllers\DisciplinaController;
use App\Http\Controllers\FuncaoController;
use App\Http\Controllers\InstituicaoEnsinoController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\TurmaController;
use App\Http\Controllers\CursoController;
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\eAdministrador;


Route::view('/home','base')->name('home');

Route::get('/paginahomeadmin', function(TurmaController $controller){

    $turmas = $controller->listarTurmas();

    return view('pagina_home_admin', ['turmas' => $turmas]);

})->middleware(['auth', 'eAdministrador'])->name('homeAdmin');

Route::name('gerenciar.')->middleware(['auth'])->group(function () {

    // Páginas de Administrador
    Route::middleware('eAdministrador')->group(function () {
        Route::get('/gerenciaralunos', [AlunoController::class, 'gerenciarAlunos'])->name('alunos');

        Route::get('/gerenciarturmas', [TurmaController::class, 'gerenciarTurmas'])->name('turmas');
        
        Route::get('/gerenciarinstituicoes', [InstituicaoEnsinoController::class, 'gerenciarInstituicaoEnsino'])->name('instituicoes');

        Route::get('/gerenciarfuncoes', [FuncaoController::class,'gerenciarFuncoes'])->name('funcoes');

        Route::get('/gerenciarchamados', function () {
            return view('welcome');
        })->name('chamados');

        Route::get('/gerenciardiscplinas', [DisciplinaController::class,'gerenciarDisciplinas'])->name('disciplinas');

        Route::get('/gerenciarobservacoes', function () {
            return view('welcome');
        })->name('observacoes');

        Route::get('/gerenciarcursos', [CursoController::class,'gerenciarCursos'])->name('cursos');

        Route::get('/gerenciarusuarios', [UsuarioController::class,'gerenciarUsuario'])->name('usuarios');

        Route::get('/gerenciarpreconselhos', function () {
            return view('welcome');
        })->name('pre_conselhos');
});
});
