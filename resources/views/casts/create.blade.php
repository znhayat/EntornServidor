@extends('layout')

@section('content')
    <h1>Afegir nou actor/actriu</h1>
    <form action="{{ route('casts.store') }}" method="POST">
        @csrf
        <label for="name">Nom:</label>
        <input type="text" id="name" name="name" required><br>

        <label for="birthdate">Data de naixement:</label>
        <input type="date" id="birthdate" name="birthdate"><br>

        <label for="photo_url">URL de la foto:</label>
        <input type="text" id="photo_url" name="photo_url"><br>

        <input type="submit" value="Afegir actor/actriu">
    </form>
@endsection
