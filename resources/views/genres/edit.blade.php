@extends('layouts.app')

@section('header')
    <h2>Editar gènere: {{ $genre->name }}</h2>
@endsection

@section('content')
<form method="POST" action="{{ route('genres.update', $genre->id) }}">
    @csrf
    @method('PUT')

    <label for="name">Nom del gènere</label>
    <input type="text" id="name" name="name" value="{{ old('name', $genre->name) }}" required>

    <div style="margin-top:1rem;">
        <a href="{{ route('genres.index') }}" class="btn btn-secondary">Cancel·lar</a>
        <button type="submit" class="btn btn-warning">Actualitzar</button>
    </div>
</form>
@endsection
