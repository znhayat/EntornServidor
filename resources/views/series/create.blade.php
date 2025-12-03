@extends('layouts.app')

@section('header')
    <h2>Crear sèrie</h2>
@endsection

@section('content')
<form method="POST" action="{{ route('series.store') }}">
    @csrf

    <label for="title">Títol</label>
    <input type="text" id="title" name="title" value="{{ old('title') }}" required>

    <label for="synopsis">Sinopsi</label>
    <textarea id="synopsis" name="synopsis">{{ old('synopsis') }}</textarea>

    <label for="seasons">Temporades</label>
    <input type="number" id="seasons" name="seasons" value="{{ old('seasons') }}">

    <label for="episodes">Episodis</label>
    <input type="number" id="episodes" name="episodes" value="{{ old('episodes') }}">

    <label for="poster_url">Poster URL</label>
    <input type="text" id="poster_url" name="poster_url" value="{{ old('poster_url') }}">

    <div style="margin-top:1rem;">
        <a href="{{ route('series.index') }}" class="btn btn-secondary">Cancel·lar</a>
        <button type="submit" class="btn btn-primary">Guardar</button>
    </div>
</form>
@endsection
