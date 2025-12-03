@extends('layouts.app')

@section('header')
    <h2>Gèneres</h2>
@endsection

@section('content')
<div style="margin-bottom:1rem; text-align:right;">
    <a href="{{ route('genres.create') }}" class="btn btn-primary">Afegir gènere</a>
</div>

@if($genres->count())
    <table>
        <thead>
            <tr>
                <th>Nom</th>
                <th>Accions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($genres as $genre)
                <tr>
                    <td>{{ $genre->name }}</td>
                    <td>
                        <a href="{{ route('genres.edit', $genre->id) }}" class="btn btn-warning">Editar</a>
                        <form action="{{ route('genres.destroy', $genre->id) }}" method="POST" style="display:inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div style="margin-top:1rem;">
        {{ $genres->links() }}
    </div>
@else
    <p>No hi ha gèneres registrats.</p>
@endif
@endsection
