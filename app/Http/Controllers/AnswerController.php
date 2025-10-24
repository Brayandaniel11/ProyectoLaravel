<?php

namespace App\Http\Controllers;

use App\Models\Answer;
use App\Models\Question;
use Illuminate\Http\Request;

class AnswerController extends Controller
{
    public function store(Request $request, $questionId)
    {
        // Validar los datos
        $request->validate([
            'body' => 'required|string|min:10',
        ]);

        // Encontrar la pregunta
        $question = Question::findOrFail($questionId);

        // Crear la respuesta asociada a la pregunta
        $answer = new Answer([
            'body' => $request->body,
            'user_id' => auth()->id(),
        ]);

        // Guardar la respuesta en la base de datos
        $question->answers()->save($answer);

        // Redirigir al detalle de la pregunta con un mensaje de éxito
        return redirect()->route('questions.show', $questionId)
                         ->with('success', 'Respuesta publicada correctamente.');
    }
}
