@extends('layouts.app')

@section('header')
    <h2>Actors i actrius</h2>
@endsection

@section('content')
<div style="margin-bottom:1rem; text-align:right;">
    <a href="{{ route('casts.create') }}" class="btn btn-primary">Afegir actor/actriu</a>
</div>

@if($casts->count())
    <table>
        <thead>
            <tr>
                <th>Nom</th>
                <th>Data de naixement</th>
                <th>Foto</th>
                <th>Accions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($casts as $cast)
                <tr>
                    <td>{{ $cast->name }}</td>
                    <td>{{ $cast->birthdate }}</td>
                    <td>
                        @if($cast->photo_url)
                            <img src="{{ $cast->photo_url }}" alt="Foto {{ $cast->name }}" style="height:50px; border-radius:6px;">
                        @else
                            <span>Sense foto</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('casts.edit', $cast->id) }}" class="btn btn-warning">Editar</a>
                        <form action="{{ route('casts.destroy', $cast->id) }}" method="POST" style="display:inline">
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
        {{ $casts->links() }}
    </div>
@else
    <p>No hi ha actors/actrius registrats.</p>
@endif
@endsection
