@extends('layout')

@section('content')
    <h1>Llista de Cast</h1>
    <a href="{{ route('casts.create') }}">Afegir actor/actriu</a>
    <ul>
        @foreach($casts as $cast)
            <li>
                <strong>{{ $cast->name }}</strong><br>
                <a href="{{ route('casts.edit', $cast->id) }}">Editar</a> |
                <form action="{{ route('casts.destroy', $cast->id) }}" method="POST" style="display:inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Eliminar</button>
                </form>
            </li>
        @endforeach
    </ul>
@endsection
