@extends('layout')

@section('content')
    <h1>Llista de Proveïdors</h1>
    <a href="{{ route('providers.create') }}">Afegir proveïdor</a>
    <ul>
        @foreach($providers as $provider)
            <li>
                <strong>{{ $provider->name }}</strong><br>
                <a href="{{ route('providers.edit', $provider->id) }}">Editar</a> |
                <form action="{{ route('providers.destroy', $provider->id) }}" method="POST" style="display:inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Eliminar</button>
                </form>
            </li>
        @endforeach
    </ul>
@endsection
