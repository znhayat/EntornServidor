@extends('layout')

@section('content')
    <h1>Llista de Gèneres</h1>
    <a href="{{ route('genres.create') }}">Afegir gènere</a>
    <ul>
        @foreach($genres as $genre)
            <li>
                <strong>{{ $genre->name }}</strong><br>
                <a href="{{ route('genres.edit', $genre->id) }}">Editar</a> |
                <form action="{{ route('genres.destroy', $genre->id) }}" method="POST" style="display:inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Eliminar</button>
                </form>
            </li>
        @endforeach
    </ul>
@endsection
