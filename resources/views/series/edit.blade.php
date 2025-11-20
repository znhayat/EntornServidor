@extends('layouts.app')

@section('header')
    <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
        Editar serie: {{ $serie->title }}
    </h2>
@endsection

@section('content')
<form method="POST" action="{{ route('series.update', $serie->id) }}" class="space-y-4">
    @csrf
    @method('PUT')

    <div>
        <label class="block text-sm font-medium mb-1">Título</label>
        <input name="title" class="form-input" value="{{ old('title', $serie->title) }}" />
    </div>

    <div>
        <label class="block text-sm font-medium mb-1">Sinopsis</label>
        <textarea name="synopsis" class="form-textarea">{{ old('synopsis', $serie->synopsis) }}</textarea>
    </div>

    <div class="grid grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium mb-1">Temporadas</label>
            <input name="seasons" class="form-input" value="{{ old('seasons', $serie->seasons) }}" />
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Episodios</label>
            <input name="episodes" class="form-input" value="{{ old('episodes', $serie->episodes) }}" />
        </div>
    </div>

    <div>
        <label class="block text-sm font-medium mb-1">Poster URL</label>
        <input name="poster_url" class="form-input" value="{{ old('poster_url', $serie->poster_url) }}" />
    </div>

    <div class="flex justify-end gap-2">
        <a href="{{ route('series.index') }}" class="btn">Cancelar</a>
        <button type="submit" class="btn btn-warning">Actualizar</button>
    </div>
</form>
@endsection
