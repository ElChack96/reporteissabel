<?php

use App\Http\Controllers\Admin\User\UserController;
use App\Http\Controllers\Administrativo\Decano\DecanoController as AdministrativoDecanoController;
use App\Http\Controllers\Administrativo\Direccion\DirectorController as AdministrativoDirectorController;
use App\Http\Controllers\Administrativo\Vicerrector\VicerrectorController as AdministrativoVicerrectorController;
use App\Http\Controllers\Docente\DocenteController;
use App\Http\Controllers\PlanEstudioCursoController;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return redirect()->route('home');
});



Route::middleware(['auth'])->group(function () {
    Route::controller(UserController::class)->group(function () {
        Route::prefix('admin')->group(function () {
            Route::prefix('usuarios')->group(function () {
                Route::get('/', [UserController::class, 'index'])->name('admin.usuarios')->middleware('permission:1.1.1');
                Route::get('/service/lista-usuarios', [UserController::class, 'serviceListaUsuarios'])->name('admin.usuarios.service.lista-usuarios')->middleware('permission:1.1.1');
                Route::post('/service/get-usuario', [UserController::class, 'serviceGetUsuario'])->name('admin.usuarios.service.get-usuario')->middleware('permission:1.1.1');
                Route::post('/service/update-usuario', [UserController::class, 'updateUser'])->name('admin.usuarios.service.update-usuario')->middleware('permission:1.1.1');
                Route::get('/permisos', [UserController::class, 'permisos'])->name('admin.usuarios.permisos')->middleware('permission:1.1.2');
                Route::post('/permisos/buscar', [UserController::class, 'buscarPermisos'])->name('admin.usuarios.permisos.buscar')->middleware('permission:1.1.2');
                Route::post('/permisos/guardar', [UserController::class, 'guardarPermisos'])->name('admin.usuarios.permisos.guardar')->middleware('permission:1.1.2');
            });
        });
    });
  

});
    




Route::middleware(['auth'])->group(function () {
    Route::controller(PlanEstudioCursoController::class)->group(function () {
        Route::get('/plan-estudio-cursos', [PlanEstudioCursoController::class, 'vistaPlanEstudioCursos'])->name('plan-estudio-cursos.index')->middleware('permission:1.1.1');
        Route::get('/lista-facultades', [PlanEstudioCursoController::class, 'listaFacultades'])->name('lista-facultades')->middleware('permission:1.1.1');
        Route::get('/lista-especialidades', [PlanEstudioCursoController::class, 'listaEspecialidades'])->name('lista-especialidades')->middleware('permission:1.1.1');
        //OBTENER LOS n_codplan  SEGUN EL PLAN DE ESTUDIO, FACULTAD Y ESPECIALIDAD
        Route::get('/lista-n_codplan', [PlanEstudioCursoController::class, 'listaN_codplan'])->name('lista-n_codplan')->middleware('permission:1.1.1');
        //OBTENER LOS CURSOS SEGUN EL PLAN DE ESTUDIO, FACULTAD Y ESPECIALIDAD
        Route::get('/lista-cursos', [PlanEstudioCursoController::class, 'listaCursos'])->name('lista-cursos')->middleware('permission:1.1.1');
        //TOGGLE ESTADO DEL CURSO (ACTIVAR/DESACTIVAR)
        Route::post('/toggle-estado-curso', [PlanEstudioCursoController::class, 'toggleEstadoCurso'])->name('toggle-estado-curso')->middleware('permission:1.1.1');

    });
    Route::controller(DocenteController::class)->group(function () {
        Route::get('/docente/datos', [DocenteController::class, 'vistaDatos'])->name('docente.datos')->middleware('permission:1.1.1');
    });

});



Auth::routes();

// Ruta personalizada para manejar login/registro unificado
Route::post('/auth-handler', [App\Http\Controllers\Auth\LoginController::class, 'handleAuth'])->name('auth.handler');

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');


