@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Gestión de Puntos de Reciclaje</h5>
            <a href="{{ route('admin.puntos.create') }}" class="btn btn-success btn-sm">
                <i class="fas fa-plus"></i> Nuevo Punto
            </a>
        </div>
        <div class="card-body">
            <!-- Buscador -->
            <form action="{{ route('admin.puntos.index') }}" method="GET" class="mb-4">
                <div class="input-group">
                    <input type="text" name="search" class="form-control" placeholder="Buscar por nombre...">
                    <button type="submit" class="btn btn-primary">Buscar</button>
                </div>
            </form>

            <!-- Tabla de Puntos -->
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Nombre</th>
                            <th>Dirección</th>
                            <th>Horario</th>
                            <th>Materiales Aceptados</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($puntos as $punto)
                        <tr>
                            <td>{{ $punto->nombre_punto }}</td>
                            <td>{{ $punto->direccion }}</td>
                            <td>
                                @php
                                    $horaApertura = $punto->hora_abierto ? substr($punto->hora_abierto, 0, 5) : '--:--';
                                    $horaCierre = $punto->hora_cerrado ? substr($punto->hora_cerrado, 0, 5) : '--:--';
                                @endphp
                                {{ $horaApertura }} - {{ $horaCierre }}
                            </td>
                            <td>
                                @foreach($punto->materiales as $material)
                                    <span class="badge bg-info">{{ $material }}</span>
                                @endforeach
                            </td>
                            <td>
                                <!-- Botón Editar -->
                                <a href="{{ route('admin.puntos.edit', $punto->id_punto) }}" class="btn btn-warning btn-sm">
                                    <i class="fas fa-edit"></i>
                                </a>
                                
                                <!-- Botón Eliminar -->
                                <form action="{{ route('admin.puntos.destroy', $punto->id_punto) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar este punto de reciclaje?')">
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
</div>
@endsection