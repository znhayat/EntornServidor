@extends('layout')

@section('content')
    <h1>Afegir nou proveïdor</h1>
    <form action="{{ route('providers.store') }}" method="POST">
        @csrf
        <label for="name">Nom:</label>
        <input type="text" id="name" name="name" required><br>

        <label for="logo_url">URL del logo:</label>
        <input type="text" id="logo_url" name="logo_url"><br>

        <input type="submit" value="Afegir proveïdor">
    </form>
@endsection
