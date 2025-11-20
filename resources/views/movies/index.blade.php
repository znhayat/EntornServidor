@extends('layouts.app')

@section('header')
    <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
        Llista de pel·lícules
    </h2>
@endsection

@section('content')
<div class="flex justify-end mb-4">
    <a href="{{ route('movies.create') }}" class="btn btn-primary">Afegir nova pel·lícula</a>
</div>

@if($movies->count())
    <table class="table">
        <thead>
            <tr>
                <th>Títol</th>
                <th>Accions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($movies as $movie)
                <tr>
                    <td>{{ $movie->title }}</td>
                    <td class="space-x-2">
                        <a href="{{ route('movies.edit', $movie->id) }}" class="btn btn-warning">Editar</a>
                        <form action="{{ route('movies.destroy', $movie->id) }}" method="POST" class="inline">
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
        {{ $movies->links() }}
    </div>
@else
    <p class="text-gray-500 dark:text-gray-400">No hi ha pel·lícules registrades.</p>
@endif
@endsection
