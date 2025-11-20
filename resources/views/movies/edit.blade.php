@extends('layouts.app')

@section('header')
    <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
        Editar pel·lícula: {{ $movie->title }}
    </h2>
@endsection

@section('content')
<form action="{{ route('movies.update', $movie->id) }}" method="POST" class="space-y-4">
    @csrf
    @method('PUT')

    <div>
        <label for="title" class="form-label">Títol</label>
        <input type="text" name="title" id="title" class="form-input" value="{{ old('title', $movie->title) }}" required>
    </div>

    <div>
        <label for="synopsis" class="form-label">Sinopsi</label>
        <textarea name="synopsis" id="synopsis" class="form-textarea">{{ old('synopsis', $movie->synopsis) }}</textarea>
    </div>

    <div class="flex justify-end gap-2">
        <a href="{{ route('movies.index') }}" class="btn btn-outline">Cancel·lar</a>
        <button type="submit" class="btn btn-warning">Actualitzar</button>
    </div>
</form>
@endsection
