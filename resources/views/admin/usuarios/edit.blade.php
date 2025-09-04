@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Editar Usuario: {{ $usuario->nombre }}</h2>
    <form action="{{ route('admin.usuarios.update', $usuario->id_usuario) }}" method="POST">
        @csrf
        @method('PUT')
        
        {{-- Mostrar errores de validación aquí --}}
        @if($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif
        {{-- Fin de mostrar errores --}}
        
        <div class="mb-3">
            <label>Nombre:</label>
            <input type="text" name="nombre" class="form-control" value="{{ $usuario->nombre }}" required>
        </div>
        
        <div class="mb-3">
            <label>Correo:</label>
            <input type="email" name="correo" class="form-control" value="{{ $usuario->correo }}" required>
        </div>
        
        <div class="mb-3">
            <label>Dirección:</label>
            <input type="text" name="direccion" class="form-control" value="{{ $usuario->direccion ?? '' }}">
        </div>
        
        <div class="mb-3">
            <label>Teléfono:</label>
            <input type="text" name="telefono" class="form-control" value="{{ $usuario->telefono ?? '' }}">
        </div>
        
        <div class="mb-3">
            <label>Roles:</label>
            <select name="roles[]" class="form-select" multiple required>
                @foreach($roles as $rol)
                <option value="{{ $rol->id_rol }}" {{ in_array($rol->id_rol, $rolesAsignados) ? 'selected' : '' }}>
                    {{ $rol->rol_nombre }}
                </option>
                @endforeach
            </select>
        </div>
        
        <button type="submit" class="btn btn-primary">Guardar</button>
        <a href="{{ route('admin.usuarios.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
@endsection