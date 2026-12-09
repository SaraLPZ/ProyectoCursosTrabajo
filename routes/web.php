<?php

use App\Http\Controllers\AulaController;
use App\Http\Controllers\CursoController;
use App\Http\Controllers\EdicionController;
use App\Http\Controllers\ProfesorController;
use App\Http\Controllers\SoftwareMaterialesController;
use App\Http\Controllers\TodoController;
use App\Http\Controllers\TurnoController;
use Illuminate\Support\Facades\Route;

Route::inertia('/', 'Welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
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
});

require __DIR__.'/settings.php';
