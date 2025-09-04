@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Actividad de Usuarios</h1>
    
        <div class="mb-3">
            <form method="GET" action="{{ route('admin.reportes.actividad_usuarios') }}" class="row g-3">
                <div class="col-md-4">
                    <label for="fecha_inicio" class="form-label"><strong>Desde:</strong></label>
                    <input type="date" name="fecha_inicio" id="fecha_inicio" class="form-control"
                        value="{{ request('fecha_inicio') }}">
                </div>
                <div class="col-md-4">
                    <label for="fecha_fin" class="form-label"><strong>Hasta:</strong></label>
                    <input type="date" name="fecha_fin" id="fecha_fin" class="form-control"
                        value="{{ request('fecha_fin') }}">
                </div>
                <div class="col-md-4 d-flex align-items-end">
                    <button type="submit" class="btn btn-success w-10">Filtrar</button>
                </div>
            </form>
        </div>

    <div class="table-responsive">
        <table class="table table-striped">
            <thead>
                <tr style="background-color: #2E7D32 !important; color: white !important;">
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Correo</th>
                    <th>Material Favorito</th>
                    <th>Total de Material Reciclado (kg)</th>
                    <th>Total de CO₂ Reducido (kg)</th>
                    <th class=>Puntos</th>
                </tr>
            </thead>
            <tbody>
                @foreach($reporte as $item)
                <tr>
                    <td>{{ $item->id_usuario }}</td>
                    <td>{{ $item->nombre }}</td>
                    <td>{{ $item->correo }}</td>
                    <td>{{ $item->material_mas_reciclado }}</td>
                    <td>{{ number_format($item->total_kg_reciclado, 2) }}</td>
                    <td>{{ number_format($item->total_co2_reducido, 2) }}</td>
                    <td>{{ number_format($item->puntos, 0) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
