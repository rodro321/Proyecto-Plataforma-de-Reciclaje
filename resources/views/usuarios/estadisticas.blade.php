@extends('layouts.app')

@section('title', 'Mi Perfil')

@section('content')
<div class="container-lg my-5">
    <h1 class="mb-5 text-center fw-bold text-success">Mi Perfil</h1>

    <div class="row g-4">
        {{-- Columna izquierda --}}
        <div class="col-lg-6">
            {{-- Información personal --}}
            <div class="card shadow-sm rounded-4 mb-4">
                <div class="card-header bg-info text-white d-flex align-items-center">
                    <i class="bi bi-person-circle me-2"></i> Información personal
                </div>
                <div class="card-body d-flex align-items-center">
                    <img src="https://ui-avatars.com/api/?name={{ urlencode($usuario->nombre) }}" 
                         alt="Avatar" class="rounded-circle me-3" width="70" height="70">
                    <div>
                        <p><strong>Nombre:</strong> {{ $usuario->nombre }}</p>
                        <p><strong>Correo:</strong> {{ $usuario->correo }}</p>
                        <p><strong>Puntos acumulados:</strong> <span class="badge bg-success">{{ $usuario->puntos }}</span></p>
                        <p><strong>Dirección:</strong> {{ $usuario->direccion }}</p>
                        <p><strong>Teléfono:</strong> {{ $usuario->telefono }}</p>
                    </div>
                </div>
            </div>

            {{-- Impacto Ambiental --}}
            <div class="card shadow-sm rounded-4">
                <div class="card-header bg-success text-white d-flex align-items-center">
                    <i class="bi bi-globe2 me-2"></i> Impacto Ambiental
                </div>
                <div class="card-body">
                    <p><strong>Total Kg reciclados:</strong> {{ $impacto[0]->total_kg_reciclados ?? 0 }} kg</p>
                    <p><strong>Impacto ambiental (CO₂ eq):</strong> {{ $impacto[0]->impacto_ambiental ?? 0 }} kg CO₂</p>
                    <p><strong>Total puntos ganados:</strong> {{ $impacto[0]->total_puntos_ganados ?? 0 }} pts</p>
                </div>
            </div>
        </div>

        {{-- Columna derecha --}}
        <div class="col-lg-6">
            {{-- Gráfico de materiales --}}
            <div class="card shadow-sm rounded-4 mb-4">
                <div class="card-header bg-primary text-white d-flex align-items-center">
                    <i class="bi bi-bar-chart-fill me-2"></i> Distribución por tipo de material
                </div>
                <div class="card-body">
                    @if(count($materiales) > 0)
                        <div class="chart-container" style="position: relative; height:300px; width:100%;">
                            <canvas id="materialChart"></canvas>
                        </div>
                    @else
                        <p class="text-center text-muted fst-italic">No hay datos disponibles.</p>
                    @endif
                </div>
            </div>

            {{-- Reciclajes recientes --}}
            <div class="card shadow-sm rounded-4 mb-4">
                <div class="card-header bg-warning text-dark d-flex align-items-center">
                    <i class="bi bi-clock-history me-2"></i> Reciclajes recientes
                </div>
                <div class="card-body">
                    @if(count($reciclajes) > 0)
                        <ul class="list-group">
                            @foreach ($reciclajes as $r)
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <div>
                                        {{ $r->fecha_reciclaje }} {{ $r->hora_registro }} — 
                                        {{ $r->material }} en {{ $r->punto_reciclaje }}
                                    </div>
                                    <span class="badge bg-success rounded-pill">{{ $r->peso_kg }} kg / {{ $r->puntos_obtenidos }} pts</span>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="text-center text-muted fst-italic">No hay registros recientes.</p>
                    @endif
                </div>
            </div>

            {{-- Canjes recientes --}}
            <div class="card shadow-sm rounded-4">
                <div class="card-header bg-danger text-white d-flex align-items-center">
                    <i class="bi bi-gift-fill me-2"></i> Canjes recientes
                </div>
                <div class="card-body">
                    @if(count($canjes) > 0)
                        <ul class="list-group">
                            @foreach ($canjes as $c)
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <div>
                                        {{ $c->fecha_canje }} {{ $c->hora_canje }} — {{ $c->recompensa }}
                                    </div>
                                    <span class="badge bg-secondary rounded-pill">{{ $c->puntos_gastados }} pts</span>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="text-center text-muted fst-italic">No hay registros de canje recientes.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('materialChart').getContext('2d');
const labels = {!! json_encode(collect($materiales)->pluck('material')) !!};
const data = {!! json_encode(collect($materiales)->pluck('total_kg_reciclados')) !!};
const total = data.reduce((sum, value) => sum + parseFloat(value), 0);

new Chart(ctx, {
    type: 'pie',
    data: {
        labels: labels,
        datasets: [{
            data: data,
            backgroundColor: [
                '#28a745', '#20c997', '#198754', '#4BC0C0', '#36A2EB',
                '#8BC34A', '#66BB6A', '#81C784'
            ],
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            title: {
                display: true,
                text: 'Distribución de materiales reciclados'
            },
            legend: { position: 'bottom' },
            tooltip: {
                callbacks: {
                    label: function(context) {
                        const label = context.label || '';
                        const value = context.raw || 0;
                        const percent = (value / total * 100).toFixed(1);
                        return `${label}: ${value.toFixed(2)} kg (${percent}%)`;
                    }
                }
            }
        }
    }
});
</script>
@endpush

@push('styles')
<style>
.card {
    transition: all 0.3s ease;
    border-radius: 1rem;
}
.card:hover {
    box-shadow: 0 12px 24px rgba(0,0,0,0.18);
    transform: translateY(-4px);
}
.badge {
    font-size: 0.9rem;
}
.chart-container {
    background-color: #f8f9fa;
    border-radius: 12px;
    padding: 10px;
    box-shadow: inset 0 2px 6px rgba(0,0,0,0.05);
}
</style>
@endpush
