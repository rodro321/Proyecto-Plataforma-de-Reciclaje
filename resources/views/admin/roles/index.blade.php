@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Listado de Roles</h1>
    <!--
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    -->
    <a href="{{ route('admin.roles.create') }}" class="btn btn-primary mb-3">Crear Nuevo Rol</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre del Rol</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($roles as $rol)
                <tr>
                    <td>{{ $rol->id_rol }}</td>
                    <td>{{ $rol->rol_nombre }}</td>
                    <td>
                        <a href="{{ route('admin.roles.edit', $rol->id_rol) }}" class="btn btn-sm btn-warning">Editar</a>

                        <form action="{{ route('admin.roles.destroy', $rol->id_rol) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('¿Seguro que deseas eliminar este rol?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
