@extends('layouts.app')

@section('content')
    <div class="container">
        <h1>Ver Reportes</h1>
        <div class="card-body p-4">
            <div class="list-group">
                <a href="{{ route('admin.reportes.actividad') }}" class="list-group-item list-group-item-action">
                    <i class="fas fa-recycle me-2 text-success"></i> Reporte de Actividad Total de Reciclaje
                </a>
                <a href="{{ route('admin.reportes.impacto') }}" class="list-group-item list-group-item-action">
                    <i class="fas fa-leaf me-2 text-success"></i> Reporte de Impacto Ambiental
                </a>
                <a href="{{ route('admin.reportes.recompensas') }}" class="list-group-item list-group-item-action">
                    <i class="fas fa-gift me-2 text-success"></i> Reporte de Recompensas Canjeadas
                </a>
                <a href="{{ route('admin.reportes.tipos_recompensas') }}" class="list-group-item list-group-item-action">
                    <i class="fas fa-tags me-2 text-success"></i> Reporte de Canjes y Beneficios
                </a>
                <a href="{{ route('admin.reportes.puntos_material') }}" class="list-group-item list-group-item-action">
                    <i class="fas fa-cubes me-2 text-success"></i> Reporte de Puntos de Reciclaje por Tipo de Material
                </a>
                <a href="{{ route('admin.reportes.materiales_impacto') }}" class="list-group-item list-group-item-action">
                    <i class="fas fa-chart-pie me-2 text-success"></i> Reporte Reduccion C02 por Tipo de Material
                </a>
                <a href="{{ route('admin.reportes.impacto_punto') }}" class="list-group-item list-group-item-action">
                    <i class="fas fa-map-marker-alt me-2 text-success"></i> Reporte Ambiental por Punto de Reciclaje
                </a>
                <a href="{{ route('admin.reportes.actividad_usuarios') }}" class="list-group-item list-group-item-action">
                    <i class="fas fa-users me-2 text-success"></i> Reporte de Actividad de Usuarios
                </a>
                <a href="{{ route('admin.reportes.ranking') }}" class="list-group-item list-group-item-action">
                    <i class="fas fa-trophy me-2 text-success"></i> Reporte de Puntos por Usuario (Ranking)
                </a>
                <a href="{{ route('admin.reporte.usuarios.lista') }}" class="list-group-item list-group-item-action">
                    <i class="fas fa-chart-pie me-2 text-success"></i> Reporte de Tipos de material Por usuario
                </a>
                <a href="{{ route('admin.reportes.nuevos_registros') }}" class="list-group-item list-group-item-action">
                    <i class="fas fa-user-plus me-2 text-success"></i> Reporte de Nuevos Registros de Reciclaje
                </a>
                <a href="{{ route('admin.reportes.mensual') }}" class="list-group-item list-group-item-action">
                    <i class="fas fa-chart-bar me-2 text-success"></i> Reporte Ultimos Mensual de Reciclaje
                </a>
            </div>
        </div>
    </div>
@endsection
