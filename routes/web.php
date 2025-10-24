<?php

// Al principio, importamos todas las clases necesarias
use App\Livewire\Settings\Appearance;
use App\Livewire\Settings\Password;
use App\Livewire\Settings\Profile;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\QuestionController;
use App\Http\Controllers\AnswerController;

// **Se incluye solo una vez 'auth.php' para las rutas de autenticación**
require __DIR__.'/auth.php';

// Ruta de inicio usando PageController
Route::get('/', [PageController::class, 'home'])->name('home');

// Ruta para el dashboard
Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// Rutas protegidas por autenticación
Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    // Configuración de usuario
    Route::get('settings/profile', Profile::class)->name('settings.profile');
    Route::get('settings/password', Password::class)->name('settings.password');
    Route::get('settings/appearance', Appearance::class)->name('settings.appearance');
    
    // Rutas para crear, almacenar y mostrar preguntas
    Route::get('/questions/create', [QuestionController::class, 'create'])->name('questions.create');
    Route::post('/questions', [QuestionController::class, 'store'])->name('questions.store');
    Route::get('/questions/{question}', [QuestionController::class, 'show'])->name('questions.show');

    // Ruta para almacenar respuestas
    Route::post('/questions/{question}/answers', [AnswerController::class, 'store'])->name('answers.store');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
