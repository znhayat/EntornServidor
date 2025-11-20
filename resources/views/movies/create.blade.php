@extends('layouts.app')

@section('header')
    <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
        Afegir pel·lícula
    </h2>
@endsection

@section('content')
<form action="{{ route('movies.store') }}" method="POST" class="space-y-4">
    @csrf

    <div>
        <label for="title" class="form-label">Títol</label>
        <input type="text" name="title" id="title" class="form-input" required>
    </div>

    <div>
        <label for="synopsis" class="form-label">Sinopsi</label>
        <textarea name="synopsis" id="synopsis" class="form-textarea"></textarea>
    </div>

    <div class="flex justify-end gap-2">
        <a href="{{ route('movies.index') }}" class="btn btn-outline">Cancel·lar</a>
        <button type="submit" class="btn btn-primary">Guardar</button>
    </div>
</form>
@endsection
