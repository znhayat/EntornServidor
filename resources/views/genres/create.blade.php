@extends('layout')

@section('content')
    <h1>Afegir nou gènere</h1>
    <form action="{{ route('genres.store') }}" method="POST">
        @csrf
        <label for="name">Nom del gènere:</label>
        <input type="text" id="name" name="name" required><br>

        <input type="submit" value="Afegir gènere">
    </form>
@endsection
