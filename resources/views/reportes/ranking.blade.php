@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Ranking</h1>

        <div class="mb-3">
            <form method="GET" action="{{ route('admin.reportes.ranking') }}" class="row g-3">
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

    <div class="alert alert-success mb-3" style="background-color: #E8F5E9; border-color: #C8E6C9; color: #1B5E20;">
        <strong>Promedio general de puntos:</strong> {{ number_format($promedioPuntos, 2) }}
    </div>

    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr style="background-color: #2E7D32 !important; color: white !important;">
                    <th class="text-center">Puesto</th>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Correo</th>
                    <th>Puntos totales</th>
                    <th>Promedio de puntos</th>
                </tr>
            </thead>
            <tbody>
                @foreach($reporte as $index => $item)
                @php
                    $claseFila = '';
                    if ($index == 0) $claseFila = 'oro';
                    elseif ($index == 1) $claseFila = 'plata';
                    elseif ($index == 2) $claseFila = 'bronce';
                    elseif ($index < 10) $claseFila = 'top10';
                @endphp
                <tr class="{{ $claseFila }}">
                    <td class="text-center"><strong>{{ $index + 1 }}</strong></td>
                    <td>{{ $item->id_usuario }}</td>
                    <td>{{ $item->nombre }}</td>
                    <td>{{ $item->correo }}</td>
                    <td>{{ number_format($item->puntos_totales, 0) }}</td>
                    <td>{{ number_format($item->promedio_puntos, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<style>
.oro td {
    background-color: #FFD700 !important;
    color: #000 !important;
    font-weight: bold;
}

.plata td {
    background-color: #C0C0C0 !important;
    color: #000 !important;
    font-weight: bold;
}

.bronce td {
    background-color: #CD7F32 !important;
    color: #fff !important;
    font-weight: bold;
}

.top10 td {
    background-color: #E8F5E9 !important;
    color: #1B5E20 !important;
}
</style>
@endsection
