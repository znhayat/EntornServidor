@extends('layouts.app')

@section('header')
    <h2>Afegir pel·lícula</h2>
@endsection

@section('content')
<form action="{{ route('movies.store') }}" method="POST">
    @csrf

    <label for="title">Títol</label>
    <input type="text" name="title" id="title" value="{{ old('title') }}" required>

    <label for="synopsis">Sinopsi</label>
    <textarea name="synopsis" id="synopsis">{{ old('synopsis') }}</textarea>

    <div>
        <label>Gèneres</label><br>
        @foreach($genres as $genre)
            <input type="checkbox" name="genre_ids[]" value="{{ $genre->id }}"> {{ $genre->name }}
        @endforeach
    </div>

    <div>
        <label>Providers</label><br>
        @foreach($providers as $provider)
            <input type="checkbox" name="provider_ids[]" value="{{ $provider->id }}"> {{ $provider->name }}
        @endforeach
    </div>

    <div>
        <label>Cast</label><br>
        @foreach($casts as $cast)
            <input type="checkbox" name="cast_ids[]" value="{{ $cast->id }}"> {{ $cast->name }}
        @endforeach
    </div>

    <div style="margin-top:1rem;">
        <a href="{{ route('movies.index') }}" class="btn btn-secondary">Cancel·lar</a>
        <button type="submit" class="btn btn-primary">Guardar</button>
    </div>
</form>
@endsection
