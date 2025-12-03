@extends('layouts.app')

@section('header')
    <h2>Editar sèrie: {{ $serie->title }}</h2>
@endsection

@section('content')
<form method="POST" action="{{ route('series.update', $serie->id) }}">
    @csrf
    @method('PUT')

    <label for="title">Títol</label>
    <input type="text" id="title" name="title" value="{{ old('title', $serie->title) }}" required>

    <label for="synopsis">Sinopsi</label>
    <textarea id="synopsis" name="synopsis">{{ old('synopsis', $serie->synopsis) }}</textarea>

    <label for="seasons">Temporades</label>
    <input type="number" id="seasons" name="seasons" value="{{ old('seasons', $serie->seasons) }}">

    <label for="episodes">Episodis</label>
    <input type="number" id="episodes" name="episodes" value="{{ old('episodes', $serie->episodes) }}">

    <label for="poster_url">Poster URL</label>
    <input type="text" id="poster_url" name="poster_url" value="{{ old('poster_url', $serie->poster_url) }}">

    <div style="margin-top:1rem;">
        <a href="{{ route('series.index') }}" class="btn btn-secondary">Cancel·lar</a>
        <button type="submit" class="btn btn-warning">Actualitzar</button>
    </div>
</form>
@endsection
