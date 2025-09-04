@extends('layouts.app')

@section('content')
    <div class="container">
        <h1>Recompensas Canjeadas</h1>

        <div class="mb-3">
            <form method="GET" action="{{ route('admin.reportes.recompensas') }}" class="row g-3">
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
                        <th>Número de canjes</th>
                        <th>Costo unitario</th>
                        <th>Total puntos gastados</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($reporte as $item)
                        <tr>
                            <td>{{ $item->id_recompensa }}</td>
                            <td>{{ $item->nombre }}</td>
                            <td>{{ number_format($item->veces_canjeada, 0) }}</td>
                            <td>{{ number_format($item->costo_unitario, 0) }}</td>
                            <td>{{ number_format($item->total_puntos_gastados, 0) }}</td>
                        </tr>
                    @endforeach
                    <tr style="font-weight: bold; background-color: #E0F2F1;">
                        <td>Total</td>
                        <td></td>
                        <td>{{ number_format($totalCanjes, 0) }}</td>
                        <td></td>
                        <td>{{ number_format($totalPuntos, 0) }}</td>
                    </tr>
                </tbody>

            </table>
        </div>
    </div>
@endsection
