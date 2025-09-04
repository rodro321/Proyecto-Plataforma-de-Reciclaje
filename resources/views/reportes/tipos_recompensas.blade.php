@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Canjes y Beneficios</h1>
    
        <div class="mb-3">
            <form method="GET" action="{{ route('admin.reportes.tipos_recompensas') }}" class="row g-3">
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

    @php
        $totalPuntos = array_sum(array_column($reporte, 'puntos_canjeados'));
    @endphp


    <div class="row">
        <!-- Tabla -->
        <div class="col-md-6">
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr style="background-color: #1565C0 !important; color: white !important;">
                            <th>Tipo de recompensa</th>
                            <th>Número de canjes</th>
                            <th>Puntos canjeados</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($reporte as $item)
                        <tr>
                            <td>{{ $item->tipo_recompensa }}</td>
                            <td>{{ number_format($item->numero_canjes, 0) }}</td>
                            <td>{{ number_format($item->puntos_canjeados, 0) }}</td>
                        </tr>
                        @endforeach
                        <tr style="font-weight: bold; background-color: #E0F2F1;">
                        <td>Total</td>
                            <td>{{ number_format($totalCanjes, 0) }}</td>
                            <td>{{ number_format($totalPuntosCanjeados, 0) }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Gráfico -->
        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-3">
                    <div style="height: 300px; position: relative;">
                        <canvas id="recompensasChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const ctx = document.getElementById('recompensasChart').getContext('2d');
        const etiquetas = @json(array_column($reporte, 'tipo_recompensa'));
        const datos = @json(array_column($reporte, 'puntos_canjeados'));

        const colores = [
            '#42A5F5', '#66BB6A', '#FFA726', '#AB47BC', '#26C6DA',
            '#FF7043', '#8D6E63', '#D4E157', '#5C6BC0', '#EC407A'
        ];

        new Chart(ctx, {
            type: 'pie',
            data: {
                labels: etiquetas,
                datasets: [{
                    data: datos,
                    backgroundColor: colores,
                    borderWidth: 1,
                    borderColor: '#fff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'right',
                        labels: {
                            font: {
                                size: 14
                            },
                            padding: 15
                        }
                    },
                    tooltip: {
                        bodyFont: {
                            size: 14
                        },
                        callbacks: {
                            label: function (context) {
                                const total = {{ $totalPuntos }};
                                const valor = context.raw;
                                const porcentaje = total > 0 ? Math.round((valor / total) * 100) : 0;
                                return ` ${context.label}: ${valor} pts (${porcentaje}%)`;
                            }
                        }
                    }
                },
                animation: {
                    animateScale: true
                }
            }
        });
    });
</script>
@endpush

<style>
    .table tbody tr:hover {
        background-color: #E3F2FD !important;
    }
</style>
@endsection
