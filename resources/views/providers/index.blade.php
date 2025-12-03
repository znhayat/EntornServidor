@extends('layouts.app')

@section('header')
    <h2>Proveïdors</h2>
@endsection

@section('content')
<div style="margin-bottom:1rem; text-align:right;">
    <a href="{{ route('providers.create') }}" class="btn btn-primary">Afegir proveïdor</a>
</div>

@if($providers->count())
    <table>
        <thead>
            <tr>
                <th>Nom</th>
                <th>Logo</th>
                <th>Accions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($providers as $provider)
                <tr>
                    <td>{{ $provider->name }}</td>
                    <td>
                        @if($provider->logo_url)
                            <img src="{{ $provider->logo_url }}" alt="Logo {{ $provider->name }}" style="height:40px; border-radius:6px;">
                        @else
                            <span>Sense logo</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('providers.edit', $provider->id) }}" class="btn btn-warning">Editar</a>
                        <form action="{{ route('providers.destroy', $provider->id) }}" method="POST" style="display:inline">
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
        {{ $providers->links() }}
    </div>
@else
    <p>No hi ha proveïdors registrats.</p>
@endif
@endsection
