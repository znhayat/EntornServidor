@extends('layout')

@section('content')
    <h1>Editar actor/actriu</h1>
    <form action="{{ route('casts.update', $cast->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label for="name">Nom:</label>
        <input type="text" id="name" name="name" value="{{ $cast->name }}" required><br>

        <label for="birthdate">Data de naixement:</label>
        <input type="date" id="birthdate" name="birthdate" value="{{ $cast->birthdate }}"><br>

        <label for="photo_url">URL de la foto:</label>
        <input type="text" id="photo_url" name="photo_url" value="{{ $cast->photo_url }}"><br>

        <input type="submit" value="Actualitzar">
    </form>
@endsection
