@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Impacto Ambiental por Punto de Reciclaje</h1>

    <div class="mb-3">
        <form method="GET" action="{{ route('admin.reportes.impacto_punto') }}">
            <label for="id_punto" class="form-label"><strong>Seleccione Punto de Reciclaje:</strong></label>
            <select name="id_punto" id="id_punto" class="form-select" onchange="this.form.submit()">
                <option value="">-- Seleccione un punto --</option>
                @foreach($puntos as $punto)
                    <option value="{{ $punto->id_punto }}" {{ (request('id_punto') == $punto->id_punto) ? 'selected' : '' }}>
                        {{ $punto->nombre_punto }}
                    </option>
                @endforeach
            </select>
        </form>
    </div>

    @if($reporte && count($reporte) > 0)
        <div class="alert alert-info mb-3" style="background-color: #E3F2FD; border-color: #BBDEFB; color: #1B5E20;">
            <strong>Punto:</strong> {{ $reporte[0]->Punto_reciclaje ?? 'N/A' }}
        </div>

        <div class="row">
            <div class="col-md-6">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr style="background-color: #1976D2 !important; color: white !important;">
                                <th>Tipo de Material</th>
                                <th>Total Kg Reciclado</th>
                                <th>Total CO₂ Reducido (kg)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($reporte as $item)
                                <tr>
                                    <td>{{ $item->tipo_material }}</td>
                                    <td>{{ number_format($item->total_kg_reciclado, 2) }}</td>
                                    <td>{{ number_format($item->total_reduccion_co2, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-3">
                        <div style="height: 300px; position: relative;">
                            <canvas id="impactoChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @else
        <p>Seleccione un punto para ver su impacto ambiental.</p>
    @endif
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        @if($reporte && count($reporte) > 0)
            const ctx = document.getElementById('impactoChart').getContext('2d');
            const materiales = @json(array_column($reporte, 'tipo_material'));
            const co2s = @json(array_column($reporte, 'total_reduccion_co2'));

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
                            labels: { font: { size: 14 }, padding: 15 }
                        },
                        tooltip: {
                            bodyFont: { size: 14 },
                            callbacks: {
                                label: function(context) {
                                    const total = co2s.reduce((a, b) => a + b, 0);
                                    const porcentaje = total ? Math.round((context.raw / total) * 100) : 0;
                                    return ` ${context.label}: ${context.raw.toFixed(2)} kg (${porcentaje}%)`;
                                }
                            }
                        }
                    },
                    animation: { animateScale: true }
                }
            });
        @endif
    });
</script>
@endpush

<style>
    .table tbody tr:hover {
        background-color: #E3F2FD !important;
    }
</style>
@endsection
