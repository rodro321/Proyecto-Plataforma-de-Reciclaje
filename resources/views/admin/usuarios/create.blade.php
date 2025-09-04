@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Registrar Nuevo Usuario</h2>
    <form action="{{ route('admin.usuarios.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label>Nombre:</label>
            <input type="text" name="nombre" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Correo:</label>
            <input type="email" name="correo" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Contraseña:</label>
            <input type="password" name="contrasenia" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Roles:</label>
            <select name="roles[]" class="form-select" multiple required>
                @foreach($roles as $rol)
                <option value="{{ $rol->id_rol }}">{{ $rol->rol_nombre }}</option>
                @endforeach
            </select>
        </div>
<div class="mb-3">
    <label>Dirección (opcional):</label>
    <input type="text" name="direccion" class="form-control">
</div>

<div class="mb-3">
    <label>Teléfono (opcional):</label>
    <input type="number" name="telefono" class="form-control">
</div>
        <button type="submit" class="btn btn-primary">Guardar</button>
        <a href="{{ route('admin.usuarios.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
@endsection