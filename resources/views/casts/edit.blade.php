@extends('layouts.app')

@section('header')
    <h2>Editar actor/actriu: {{ $cast->name }}</h2>
@endsection

@section('content')
<form action="{{ route('casts.update', $cast->id) }}" method="POST">
    @csrf
    @method('PUT')

    <label for="name">Nom</label>
    <input type="text" id="name" name="name" value="{{ old('name', $cast->name) }}" required>

    <label for="birthdate">Data de naixement</label>
    <input type="date" id="birthdate" name="birthdate" value="{{ old('birthdate', $cast->birthdate) }}">

    <label for="photo_url">URL de la foto</label>
    <input type="text" id="photo_url" name="photo_url" value="{{ old('photo_url', $cast->photo_url) }}">

    <div style="margin-top:1rem;">
        <a href="{{ route('casts.index') }}" class="btn btn-secondary">Cancel·lar</a>
        <button type="submit" class="btn btn-warning">Actualitzar</button>
    </div>
</form>
@endsection
