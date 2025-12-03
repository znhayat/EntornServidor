@extends('layouts.app')

@section('header')
    <h2>Editar proveïdor: {{ $provider->name }}</h2>
@endsection

@section('content')
<form action="{{ route('providers.update', $provider->id) }}" method="POST">
    @csrf
    @method('PUT')

    <label for="name">Nom</label>
    <input type="text" id="name" name="name" value="{{ old('name', $provider->name) }}" required>

    <label for="logo_url">URL del logo</label>
    <input type="text" id="logo_url" name="logo_url" value="{{ old('logo_url', $provider->logo_url) }}">

    <div style="margin-top:1rem;">
        <a href="{{ route('providers.index') }}" class="btn btn-secondary">Cancel·lar</a>
        <button type="submit" class="btn btn-warning">Actualitzar</button>
    </div>
</form>
@endsection
