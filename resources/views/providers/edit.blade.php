@extends('layout')

@section('content')
    <h1>Editar proveïdor</h1>
    <form action="{{ route('providers.update', $provider->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label for="name">Nom:</label>
        <input type="text" id="name" name="name" value="{{ $provider->name }}" required><br>

        <label for="logo_url">URL del logo:</label>
        <input type="text" id="logo_url" name="logo_url" value="{{ $provider->logo_url }}"><br>

        <input type="submit" value="Actualitzar">
    </form>
@endsection
