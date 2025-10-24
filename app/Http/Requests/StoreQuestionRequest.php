<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreQuestionRequest extends FormRequest
{
    public function authorize()
    {
        return true;  // Permitir a cualquier usuario logueado crear preguntas
    }

    public function rules()
    {
        return [
            'title' => 'required|string|max:255',
            'body'  => 'required|string|min:10',
        ];
    }

    public function messages()
    {
        return [
            'title.required' => 'El título es obligatorio.',
            'body.required'  => 'El contenido de la pregunta es obligatorio.',
        ];
    }
}
