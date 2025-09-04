@extends('layouts.app')

@section('title', 'Dashboard de Administrador')

@section('content')
<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        @include('admin.partials.sidebar')

        <!-- Contenido Principal -->
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Dashboard</h1>
            </div>

            <!-- Tarjetas de Estadísticas -->
            <div class="row row-cols-1 row-cols-md-3 g-4 mb-4">
                <div class="col">
                    <div class="card text-white bg-success h-100">
                        <div class="card-body">
                            <h5 class="card-title"><i class="fas fa-users"></i> Usuarios Registrados</h5>
                            <p class="card-text display-4">{{ $totalUsuarios }}</p>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card text-white bg-primary h-100">
                        <div class="card-body">
                            <h5 class="card-title"><i class="fas fa-map-marker-alt"></i> Puntos de Reciclaje</h5>
                            <p class="card-text display-4">{{ $totalPuntos }}</p>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card text-white bg-warning h-100">
                        <div class="card-body">
                            <h5 class="card-title"><i class="fas fa-recycle"></i> Reciclajes Totales</h5>
                            <p class="card-text display-4">{{ $totalReciclajes }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Gráficos -->
            <div class="row">
                <div class="col-md-6">
                    <div class="card mb-4">
                        <div class="card-header">
                            Actividad de Reciclaje por Mes
                        </div>
                        <div class="card-body">
                            <canvas id="chartActividadMensual"></canvas>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            Materiales Más Reciclados
                        </div>
                        <div class="card-body">
                            <canvas id="chartMateriales"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Gráfico de Actividad Mensual
    const ctx1 = document.getElementById('chartActividadMensual').getContext('2d');
    new Chart(ctx1, {
        type: 'line',
        data: {
            labels: @json($meses),
            datasets: [{
                label: 'Kg Reciclados',
                data: @json($kgPorMes),
                borderColor: '#4CAF50',
                tension: 0.1
            }]
        }
    });

    // Gráfico de Materiales
    const ctx2 = document.getElementById('chartMateriales').getContext('2d');
    new Chart(ctx2, {
        type: 'doughnut',
        data: {
            labels: @json($materialesNombres),
            datasets: [{
                data: @json($materialesCantidades),
                backgroundColor: ['#FF6384', '#36A2EB', '#FFCE56', '#4BC0C0', '#9966FF']
            }]
        }
    });
</script>
@endsection
@endsection