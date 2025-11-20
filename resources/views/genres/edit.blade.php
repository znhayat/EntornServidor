@extends('layout')

@section('content')
    <h1>Editar gènere</h1>
    <form action="{{ route('genres.update', $genre->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label for="name">Nom del gènere:</label>
        <input type="text" id="name" name="name" value="{{ $genre->name }}" required><br>

        <input type="submit" value="Actualitzar">
    </form>
@endsection
