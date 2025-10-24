@extends('layouts.app')

@section('content')
    <h1>Crear Pregunta</h1>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('questions.store') }}" method="POST">
        @csrf
        <div>
            <label for="title">Título</label>
            <input type="text" id="title" name="title" value="{{ old('title') }}" required>
                <small>{{ $message }}</small>
            @enderror
        </div>

        <div>
            <label for="body">Contenido</label>
            <textarea id="body" name="body" rows="6" required>{{ old('body') }}</textarea>
            @error('body')
                <small>{{ $message }}</small>
            @enderror
        </div>

        <button type="submit">Publicar Pregunta</button>
    </form>
@endsection
