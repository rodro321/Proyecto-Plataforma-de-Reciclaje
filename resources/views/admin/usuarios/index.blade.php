@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Gestión de Usuarios</h5>
            <a href="{{ route('admin.usuarios.create') }}" class="btn btn-success btn-sm">
                <i class="fas fa-plus"></i> Nuevo Usuario
            </a>
        </div>
        <div class="card-body">
            <!-- Buscador -->
            <form action="{{ route('admin.usuarios.index') }}" method="GET" class="mb-4">
                <div class="input-group">
                    <input type="text" name="search" class="form-control" placeholder="Buscar por nombre...">
                    <button type="submit" class="btn btn-primary">Buscar</button>
                </div>
            </form>

            <!-- Tabla de Usuarios -->
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Correo</th>
                        <th>Teléfono</th> <!-- Columna nueva -->
                        <th>Dirección</th> <!-- Columna nueva -->
                        <th>Puntos</th>
                        <th>Roles</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($usuarios as $usuario)
                    <tr>
                        <td>{{ $usuario->nombre }}</td>
                        <td>{{ $usuario->correo }}</td>
                        <td>{{ $usuario->telefono ?? 'N/A' }}</td> <!-- Datos de teléfono -->
                        <td>{{ $usuario->direccion ?? 'N/A' }}</td> <!-- Datos de dirección -->
                        <td>{{ $usuario->puntos }}</td>
                        <td>
                            @foreach(explode(', ', $usuario->roles) as $rol)
                                <span class="badge bg-primary">{{ $rol }}</span>
                            @endforeach
                        </td>
                        <td>
                            <!-- Botón Editar -->
                            <a href="{{ route('admin.usuarios.edit', $usuario->id_usuario) }}" class="btn btn-warning btn-sm">
                                <i class="fas fa-edit"></i>
                            </a>
                            
                            <!-- Botón Eliminar -->
                            <form action="{{ route('admin.usuarios.destroy', $usuario->id_usuario) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar usuario?')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection