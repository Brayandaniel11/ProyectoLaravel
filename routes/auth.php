<?php

// Asegúrate de importar los controladores correctamente
use App\Http\Controllers\PageController;
use App\Http\Controllers\QuestionController;
use App\Http\Controllers\AnswerController;
use App\Http\Controllers\Auth\LoginController;  // Importa el LoginController

// Ruta de inicio (si el usuario no está logueado, se redirige a login)
Route::get('/', [PageController::class, 'home'])->name('home');  // Redirige a la página de login o dashboard si el usuario está autenticado
Route::get('/question/{question}', [QuestionController::class, 'show'])->name('question.show');

// Rutas de autenticación
Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');  // Muestra el formulario de login
Route::post('login', [LoginController::class, 'login']);  // Maneja el login
Route::post('logout', [LoginController::class, 'logout'])->name('logout');  // Maneja el logout

// Rutas protegidas por autenticación
Route::middleware('auth')->group(function () {
    // Ruta para crear una nueva pregunta
    Route::get('/questions/create', [QuestionController::class, 'create'])->name('questions.create');
    Route::post('/questions', [QuestionController::class, 'store'])->name('questions.store');

    // Ruta para responder una pregunta
    Route::post('/answers/{question}', [AnswerController::class, 'store'])->name('answers.store');

    // Ruta para eliminar una pregunta
    Route::delete('/questions/{question}', [QuestionController::class, 'destroy'])->name('questions.destroy');

    // (Opcional si agregas la funcionalidad de editar/actualizar más adelante)
    // Route::get('/questions/{question}/edit', [QuestionController::class, 'edit'])->name('questions.edit');
    // Route::put('/questions/{question}', [QuestionController::class, 'update'])->name('questions.update');
});
