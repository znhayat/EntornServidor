@extends('layouts.app')

@section('header')
    <h2>Sèries</h2>
@endsection

@section('content')
<div style="margin-bottom:1rem; text-align:right;">
    <a href="{{ route('series.create') }}" class="btn btn-primary">Afegir sèrie</a>
</div>

@if($series->count())
    <table>
        <thead>
            <tr>
                <th>Títol</th>
                <th>Temporades</th>
                <th>Episodis</th>
                <th>Accions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($series as $serie)
                <tr>
                    <td>{{ $serie->title }}</td>
                    <td>{{ $serie->seasons }}</td>
                    <td>{{ $serie->episodes }}</td>
                    <td>
                        <a href="{{ route('series.edit', $serie->id) }}" class="btn btn-warning">Editar</a>
                        <form action="{{ route('series.destroy', $serie->id) }}" method="POST" style="display:inline">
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
        {{ $series->links() }}
    </div>
@else
    <p>No hi ha sèries registrades.</p>
@endif
@endsection
