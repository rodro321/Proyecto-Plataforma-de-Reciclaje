@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Impacto ambiental por tipo de material</h2>

    @if(isset($usuario))
        <h5 class="mb-4">Usuario: <strong>{{ $usuario->nombre }} {{ $usuario->apellido }}</strong></h5>
    @endif

    <div class="row">
        <!-- Tabla -->
        <div class="col-md-6">
            @if(count($resultados) > 0)
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr style="background-color: #2E7D32 !important; color: white !important;">
                            <th>Tipo de material</th>
                            <th>Kg reciclado</th>
                            <th>CO₂ reducido (kg)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $totalKg = 0;
                            $totalCO2 = 0;
                        @endphp
                        @foreach($resultados as $item)
                            @php
                                $totalKg += $item->total_kg_reciclado;
                                $totalCO2 += $item->total_reduccion_co2;
                            @endphp
                            <tr>
                                <td>{{ $item->tipo_material }}</td>
                                <td>{{ number_format($item->total_kg_reciclado, 2) }}</td>
                                <td>{{ number_format($item->total_reduccion_co2, 2) }}</td>
                            </tr>
                        @endforeach
                        <tr style="font-weight: bold; background-color: #E0F2F1;">
                            <td>Total</td>
                            <td>{{ number_format($totalKg, 2) }}</td>
                            <td>{{ number_format($totalCO2, 2) }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            @else
                <div class="alert alert-info">Este usuario no tiene registros de reciclaje.</div>
            @endif
        </div>

        <!-- Gráfico tipo pastel -->
        <div class="col-md-6">
            @if(count($resultados) > 0)
            <div class="card border-0 shadow-sm">
                <div class="card-body p-3">
                    <div style="height: 350px; position: relative;">
                        <canvas id="graficoImpacto"></canvas>
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>

    <a href="{{ route('admin.reporte.usuarios.lista') }}" class="btn btn-secondary mt-4">← Volver</a>
</div>
@endsection

@push('scripts')
@if(count($resultados) > 0)
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const ctx = document.getElementById('graficoImpacto').getContext('2d');
        const labels = {!! json_encode(collect($resultados)->pluck('tipo_material')) !!};
        const data = {!! json_encode(collect($resultados)->pluck('total_kg_reciclado')) !!};

        new Chart(ctx, {
            type: 'pie',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Kg reciclado',
                    data: data,
                    backgroundColor: [
                        '#4CAF50',
                        '#2196F3',
                        '#FFC107',
                        '#FF5722',
                        '#9C27B0',
                        '#00BCD4',
                        '#8BC34A',
                        '#E91E63',
                        '#3F51B5'
                    ],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    title: {
                        display: true,
                        text: 'Distribución de materiales reciclados (kg)'
                    },
                    legend: {
                        position: 'bottom'
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return `${context.label}: ${context.raw} kg`;
                            }
                        }
                    }
                }
            }
        });
    });
</script>
@endif
@endpush

<style>
    .table tbody tr:hover {
        background-color: #F1F8E9 !important;
    }
</style>
