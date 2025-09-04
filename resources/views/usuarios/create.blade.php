@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header">
        <h5>{{ isset($usuario) ? 'Editar' : 'Crear' }} Usuario</h5>
    </div>
    <div class="card-body">
        <form action="{{ isset($usuario) ? route('usuarios.update', $usuario->id_usuario) : route('usuarios.store') }}" method="POST">
            @csrf
            @if(isset($usuario))
            @method('PUT')
            @endif

            <div class="mb-3">
                <label class="form-label">Nombre completo</label>
                <input type="text" name="nombre" class="form-control" value="{{ $usuario->nombre ?? old('nombre') }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Correo electrónico</label>
                <input type="email" name="correo" class="form-control" value="{{ $usuario->correo ?? old('correo') }}" required>
            </div>

            @unless(isset($usuario))
            <div class="mb-3">
                <label class="form-label">Contraseña</label>
                <input type="password" name="contrasenia" class="form-control" required>
            </div>
            @endunless

            <div class="mb-3">
    <label class="form-label">Roles</label>
    @foreach($roles as $rol)
    <div class="form-check">
        <input class="form-check-input" type="checkbox" name="roles[]" value="{{ $rol->id_rol }}"
            @if(isset($usuario) @if($usuario->roles->contains('id_rol', $rol->id_rol))) checked @endif @endif>
        <label class="form-check-label">{{ $rol->rol_nombre }}</label>
    </div>
    @endforeach
</div>
                @endforeach
            </div>

            <button type="submit" class="btn btn-primary">
                {{ isset($usuario) ? 'Actualizar' : 'Guardar' }}
            </button>
        </form>
    </div>
</div>
@endsection