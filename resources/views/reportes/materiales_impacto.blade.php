@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Reducción del CO₂ por Tipo de Material</h1>

    <div class="row">
        <!-- Tabla del reporte -->
        <div class="col-md-6">
            <h3>Impacto Ambiental por Tipo de Material</h3>
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Tipo de Material</th>
                        <th>Total Kg reciclado</th>
                        <th>Total CO₂ reducido (kg)</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($impactoMaterial as $item)
                    <tr>
                        <td>{{ $item->tipo_material }}</td>
                        <td>{{ number_format($item->total_kg_reciclado, 2) }}</td>
                        <td>{{ number_format($item->total_reduccion_co2, 2) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Gráfico de pastel -->
        <div class="col-md-6 d-flex justify-content-center align-items-center">
            <div style="max-width: 400px; margin: auto;">
                <canvas id="chartImpactoAmbiental" width="400" height="300"></canvas>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const tiposMaterial = @json(array_column($impactoMaterial, 'tipo_material'));
    const co2Reducido = @json(array_column($impactoMaterial, 'total_reduccion_co2'));

    const colores = [
        '#36A2EB', '#FF6384', '#FFCE56', '#4BC0C0', '#9966FF',
        '#FF9F40', '#8BC34A', '#E91E63', '#00BCD4', '#FFC107'
    ];

    const ctx = document.getElementById('chartImpactoAmbiental').getContext('2d');
    new Chart(ctx, {
        type: 'pie',
        data: {
            labels: tiposMaterial,
            datasets: [{
                data: co2Reducido,
                backgroundColor: colores,
                borderColor: '#fff',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            aspectRatio: 1.2,
            plugins: {
                legend: { position: 'right' }
            }
        }
    });
});
</script>
@endpush
@endsection
