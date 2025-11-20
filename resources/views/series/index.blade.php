@extends('layouts.app')

@section('header')
    <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
        Series
    </h2>
@endsection

@section('content')
<div class="flex justify-end mb-4">
    <a href="{{ route('series.create') }}" class="btn btn-primary">Añadir serie</a>
</div>

@if($series->count())
    <table class="table">
        <thead>
            <tr>
                <th>Título</th>
                <th>Temporadas</th>
                <th>Episodios</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($series as $serie)
                <tr>
                    <td>{{ $serie->title }}</td>
                    <td>{{ $serie->seasons }}</td>
                    <td>{{ $serie->episodes }}</td>
                    <td class="space-x-2">
                        <a href="{{ route('series.edit', $serie->id) }}" class="btn btn-warning">Editar</a>
                        <form action="{{ route('series.destroy', $serie->id) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="mt-4">
        {{ $series->links() }}
    </div>
@else
    <p class="text-gray-500 dark:text-gray-400">No hay series registradas.</p>
@endif
@endsection
