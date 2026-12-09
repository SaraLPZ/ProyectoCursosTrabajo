<?php

<<<<<<< HEAD
use App\Http\Controllers\AulaController;
use App\Http\Controllers\CursoController;
use App\Http\Controllers\EdicionController;
use App\Http\Controllers\ProfesorController;
use App\Http\Controllers\SoftwareMaterialesController;
use App\Http\Controllers\TodoController;
use App\Http\Controllers\TurnoController;
use Illuminate\Support\Facades\Route;
=======
use App\Http\Controllers\AlumnoController;
use Illuminate\Support\Facades\Route;
use App\Models\Curso;
use App\Models\Alumno;
use App\Http\Controllers\CursoController;
use App\Http\Controllers\FaltaController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\AulaController;
>>>>>>> 7f2f03c5203c4735b2166d80c9b58bd6d6342f4e

Route::inertia('/', 'Welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
<<<<<<< HEAD
    Route::inertia('dashboard', 'Dashboard')->name('dashboard');
    // Cursos
    Route::get('/cursos', [CursoController::class, 'index'])->name('cursos');

    Route::get('/cursos/create', [CursoController::class, 'create'])->name('cursos.create');

    Route::post('/cursos', [CursoController::class, 'store'])->name('cursos.store');

    Route::get('/cursos/{curso}', [CursoController::class, 'show'])->name('cursos.show');

    Route::get('/cursos/{curso}/edit', [CursoController::class, 'edit'])->name('cursos.edit');

    Route::put('/cursos/{curso}', [CursoController::class, 'update'])->name('cursos.update');

    Route::delete('/cursos/{curso}', [CursoController::class, 'destroy'])->name('cursos.destroy');

    // Profesores
    Route::get('/profesores', [ProfesorController::class, 'index'])->name('profesores');

    Route::get('/profesores/create', [ProfesorController::class, 'create'])->name('profesores.create');

    Route::post('/profesores', [ProfesorController::class, 'store'])->name('profesores.store');

    Route::get('/profesores/{profesor}/edit', [ProfesorController::class, 'edit'])->name('profesores.edit');

    Route::put('/profesores/{profesor}', [ProfesorController::class, 'update'])->name('profesores.update');

    Route::delete('/profesores/{profesor}', [ProfesorController::class, 'destroy'])->name('profesores.destroy');

    // Ediciones
    Route::get('/ediciones', [EdicionController::class, 'index'])->name('ediciones');
    Route::get('/ediciones/create', [EdicionController::class, 'create'])->name('ediciones.create');
    Route::post('/ediciones', [EdicionController::class, 'store'])->name('ediciones.store');
    Route::get('/ediciones/{edicion}', [EdicionController::class, 'show'])->name('ediciones.show');
    Route::get('/ediciones/{edicion}/edit', [EdicionController::class, 'edit'])->name('ediciones.edit');
    Route::put('/ediciones/{edicion}', [EdicionController::class, 'update'])->name('ediciones.update');

    // Aulas
    Route::get('/aulas', [AulaController::class, 'index'])->name('aulas');

    Route::get('/aulas/create', [AulaController::class, 'create'])->name('aulas.create');

    Route::post('/aulas', [AulaController::class, 'store'])->name('aulas.store');

    Route::get('/aulas/{aula}/edit', [AulaController::class, 'edit'])->name('aulas.edit');

    Route::put('/aulas/{aula}', [AulaController::class, 'update'])->name('aulas.update');

    Route::delete('/aulas/{aula}', [AulaController::class, 'destroy'])->name('aulas.destroy');

    // Turnos
    Route::get('/turnos', [TurnoController::class, 'index'])->name('turnos');

    Route::get('/turnos/create', [TurnoController::class, 'create'])->name('turnos.create');

    Route::post('/turnos', [TurnoController::class, 'store'])->name('turnos.store');

    Route::get('/turnos/{turno}/edit', [TurnoController::class, 'edit'])->name('turnos.edit');

    Route::put('/turnos/{turno}', [TurnoController::class, 'update'])->name('turnos.update');

    Route::delete('/turnos/{turno}', [TurnoController::class, 'destroy'])->name('turnos.destroy');

    // To-do
    Route::get('/todo', [TodoController::class, 'index'])->name('todo.index');

    Route::post('/todo', [TodoController::class, 'store'])->name('todo.store');

    Route::patch('/todo/{tarea}', [TodoController::class, 'update'])->name('todo.update');

    Route::delete('/todo/{tarea}', [TodoController::class, 'destroy'])->name('todo.destroy');

    // Software y materiales del pliego
    Route::get('/software-materiales', [SoftwareMaterialesController::class, 'index'])->name('pliego');

    Route::put('/cursos/{curso}/pliego', [SoftwareMaterialesController::class, 'update'])->name('cursos.pliego.update');

    Route::post('/software', [SoftwareMaterialesController::class, 'storeSoftware'])->name('software.store');

    Route::delete('/software/{software}', [SoftwareMaterialesController::class, 'destroySoftware'])->name('software.destroy');

    Route::post('/materiales', [SoftwareMaterialesController::class, 'storeMaterial'])->name('materiales.store');

    Route::delete('/materiales/{material}', [SoftwareMaterialesController::class, 'destroyMaterial'])->name('materiales.destroy');
=======

    
    Route::inertia('dashboard', 'Dashboard')->name('dashboard');
    Route::get('/cursos', [CursoController::class, 'index'])->name('cursos');
    Route::inertia('calendario', 'Calendario', [
    //'cursos' => Curso::all()
    ])->name('calendario');

    //Directo Aulas
    Route::get('/aulas', [AulaController::class, 'index'])->name('aulas');

    
    //Post de cursos para crear el curso
    Route::post('/cursos', [CursoController::class, 'store'])
    ->name('cursos.store');
    //Editar el registro
    Route::put('/cursos/{curso}', [CursoController::class, 'update'])
    ->name('cursos.update');
    //Eliminar curso
    Route::delete('/cursos/{curso}', [CursoController::class, 'destroy']);
    //Cursos Show Details
    Route::get('/cursos/{curso}/detail',[CursoController::class,'show'])->name('show');
    //Firmas alumnos semana curso
    Route::get('/cursos/{curso}/firmas', [AlumnoController::class, 'exportFirmas'])->name('cursos.firmas');

    //Alumnos
    Route::get('/alumnos',[AlumnoController::class,'index'])->name('alumnos');
    Route::post('/alumnos', [AlumnoController::class,'store'])->name('alumnos.store');
    Route::delete('/alumnos/{id_alumno}', [AlumnoController::class,'destroy'])->name('alumnos.destroy');
    //PDF para alumnos prueba
    Route::get('/alumnos/pdf', [AlumnoController::class, 'exportPdf'])->name('alumnos.pdf');
    //Previes del pdf
    Route::get('/alumnos/pdf/preview', [AlumnoController::class, 'previewPdf'])->name('alumnos.pdf.preview');
    
    //Faltas
    Route::get('/faltas', [FaltaController::class, 'index'])->name('faltas');
    Route::post('/faltas',[FaltaController::class,'store'])->name('store');
    Route::put('/faltas/{id_falta}',[FaltaController::class,'update'])->name('update');
    Route::delete('/faltas/{id_falta}',[FaltaController::class,'destroy'])->name('destroy');
    //Vistga show para ver las faltas
    Route::get('/faltas/show', [FaltaController::class, 'show'])->name('faltas.show');

    //Justificante pdf
    Route::post('/faltas/{falta}/justificante', [FaltaController::class, 'uploadJustificante'])
    ->name('faltas.justificante.upload');

    //Materiales
    Route::get('/materiales', [MaterialController::class, 'index'])->name('materiales');
});

Route::middleware('auth', 'verified', 'role:super_admin,admin')->group(function () {
    //USUARIOSS
    Route::get('/users', [UserController::class, 'index'])->name('users'); 
    //Crear usuarios
    Route::post('/users', [UserController::class, 'store'])->name('users.store');
>>>>>>> 7f2f03c5203c4735b2166d80c9b58bd6d6342f4e
});

require __DIR__.'/settings.php';
