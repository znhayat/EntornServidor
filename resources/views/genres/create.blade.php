@extends('layouts.app')

@section('header')
    <h2>Crear gènere</h2>
@endsection

@section('content')
<form method="POST" action="{{ route('genres.store') }}">
    @csrf

    <label for="name">Nom del gènere</label>
    <input type="text" id="name" name="name" value="{{ old('name') }}" required>

    <div style="margin-top:1rem;">
        <a href="{{ route('genres.index') }}" class="btn btn-secondary">Cancel·lar</a>
        <button type="submit" class="btn btn-primary">Guardar</button>
    </div>
</form>
@endsection
