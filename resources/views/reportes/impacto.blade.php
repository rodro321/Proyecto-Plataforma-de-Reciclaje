@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Impacto Ambiental</h1>
    
    <div class="mb-3">
        <form method="GET" action="{{ route('admin.reportes.impacto') }}" class="row g-3">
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

    <div class="row">
        <!-- Tabla -->
        <div class="col-md-6">
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr style="background-color: #1976D2 !important; color: white !important;">
                            <th>Tipo de Material</th>
                            <th>Total CO₂ Reducido (kg)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($reporte as $item)
                        <tr>
                            <td>{{ $item->nombre_tipo_material }}</td>
                            <td>{{ number_format($item->total_co2_reducido, 2) }}</td>
                        </tr>
                        @endforeach
                        <tr style="font-weight: bold; background-color: #E0F2F1;">
                        <td>Total</td>
                            <td>{{ number_format($totalCo2, 2) }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Gráfico -->
        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-3">
                    <div style="height: 350px; position: relative;">
                        <canvas id="impactoChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('impactoChart').getContext('2d');
        const materiales = @json(array_column($reporte, 'nombre_tipo_material'));
        const co2s = @json(array_column($reporte, 'total_co2_reducido'));

        const colores = [
            '#36A2EB', '#FF6384', '#FFCE56', '#4BC0C0', '#9966FF',
            '#FF9F40', '#8BC34A', '#E91E63', '#00BCD4', '#FFC107'
        ];

        new Chart(ctx, {
            type: 'pie',
            data: {
                labels: materiales,
                datasets: [{
                    data: co2s,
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
                            label: function(context) {
                                const total = co2s.reduce((a, b) => a + b, 0);
                                const porcentaje = total ? Math.round((context.raw / total) * 100) : 0;
                                return ` ${context.label}: ${context.raw.toFixed(2)} kg (${porcentaje}%)`;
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
