<?php

use App\Http\Controllers\CursoController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
});

require __DIR__.'/settings.php';

Route::middleware('auth')->group(function () {
    Route::resource('cursos', CursoController::class);
    Route::post('cursos/{curso}/matricular', [CursoController::class, 'matricular'])
        ->name('cursos.matricular');
});

Route::get('/preview-correo', fn () => new \App\Mail\MatriculaConfirmada(
    \App\Models\Estudiante::first(), \App\Models\Curso::first()
));
