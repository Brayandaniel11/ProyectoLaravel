@extends('layouts.app')

@section('content')
    <h1>{{ $question->title }}</h1>
    <p><strong>Por:</strong> {{ $question->user->name }}</p>
    <p>{{ $question->body }}</p>

    <a href="{{ route('home') }}">Volver al inicio</a>
@endsection
