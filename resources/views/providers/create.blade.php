@extends('layouts.app')

@section('header')
    <h2>Afegir nou proveïdor</h2>
@endsection

@section('content')
<form action="{{ route('providers.store') }}" method="POST">
    @csrf

    <label for="name">Nom</label>
    <input type="text" id="name" name="name" value="{{ old('name') }}" required>

    <label for="logo_url">URL del logo</label>
    <input type="text" id="logo_url" name="logo_url" value="{{ old('logo_url') }}">

    <div style="margin-top:1rem;">
        <a href="{{ route('providers.index') }}" class="btn btn-secondary">Cancel·lar</a>
        <button type="submit" class="btn btn-primary">Guardar</button>
    </div>
</form>
@endsection
