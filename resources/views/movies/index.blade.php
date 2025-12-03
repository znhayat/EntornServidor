@extends('layouts.app')

@section('header')
    <h2>Llista de pel·lícules</h2>
@endsection

@section('content')
<div style="margin-bottom:1rem; text-align:right;">
    @if(Auth::user()->role === 'admin')
        <a href="{{ route('movies.create') }}" class="btn btn-primary">Afegir nova pel·lícula</a>
    @endif
</div>

@if($movies->count())
    <table class="table">
        <thead>
            <tr>
                <th>Títol</th>
                <th>Sinopsi</th>
                {{-- <th>Gèneres</th> --}}
                {{-- <th>Providers</th> --}}
                {{-- <th>Cast</th> --}}
                <th>Accions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($movies as $movie)
                <tr>
                    <td>{{ $movie->title }}</td>
                    <td>{{ $movie->synopsis }}</td>
                    {{--
                    <td>
                        @foreach($movie->genres as $genre)
                            <span class="badge bg-info">{{ $genre->name }}</span>
                        @endforeach
                    </td>
                    <td>
                        @foreach($movie->providers as $provider)
                            <span class="badge bg-success">{{ $provider->name }}</span>
                        @endforeach
                    </td>
                    <td>
                        @foreach($movie->casts as $cast)
                            <span class="badge bg-secondary">{{ $cast->name }}</span>
                        @endforeach
                    </td>
                    --}}
                    <td>
                        @if(Auth::user()->role === 'admin')
                            <a href="{{ route('movies.edit', $movie->id) }}" class="btn btn-warning btn-sm">Editar</a>
                            <form action="{{ route('movies.destroy', $movie->id) }}" method="POST" style="display:inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Eliminar</button>
                            </form>
                        @endif
                    </td>
                </tr>  
            @endforeach 
        </tbody>
    </table>

    <div style="margin-top:1rem;">
        {{ $movies->links() }}
    </div>
@else
    <p>No hi ha pel·lícules registrades.</p>
@endif
@endsection