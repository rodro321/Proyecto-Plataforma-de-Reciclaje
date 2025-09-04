@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Crear Nuevo Rol</h1>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.roles.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label for="rol_nombre">Nombre del Rol</label>
            <input type="text" name="rol_nombre" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-success mt-2">Crear</button>
        <a href="{{ route('admin.roles.index') }}" class="btn btn-secondary mt-2">Volver</a>
    </form>
</div>
@endsection
