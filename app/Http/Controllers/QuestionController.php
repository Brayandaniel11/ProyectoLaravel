<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreQuestionRequest;
use App\Models\Question;
use Illuminate\Http\Request;

class QuestionController extends Controller
{
    // Mostrar formulario para crear una nueva pregunta
    public function create()
    {
        return view('questions.create');
    }

    // Guardar la pregunta en la base de datos
    public function store(StoreQuestionRequest $request)
    {
        // Crear la nueva pregunta asociada al usuario logueado
        $question = Question::create([
            'title'   => $request->title,
            'body'    => $request->body,
            'user_id' => auth()->id(),  // Usuario logueado
        ]);

        // Redirigir al detalle de la pregunta con un mensaje de confirmación
        return redirect()->route('questions.show', $question)
                         ->with('success', '¡Pregunta publicada correctamente!');
    }

    // Mostrar el detalle de la pregunta
    public function show(Question $question)
    {
        return view('questions.show', compact('question'));
    }
}

