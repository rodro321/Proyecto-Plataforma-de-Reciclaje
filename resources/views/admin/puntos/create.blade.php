@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-header"><h5>Crear Nuevo Punto de Reciclaje</h5></div>
        <div class="card-body">
            <form method="POST" action="{{ route('admin.puntos.store') }}">
                @csrf

                <!-- Nombre y Dirección -->
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="nombre_punto" class="form-label">Nombre</label>
                        <input type="text" class="form-control" id="nombre_punto" name="nombre_punto" required>
                    </div>
                    <div class="col-md-6">
                        <label for="direccion" class="form-label">Dirección</label>
                        <input type="text" class="form-control" id="direccion" name="direccion" required>
                    </div>
                </div>

                <!-- Coordenadas -->
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Latitud</label>
                        <input type="number" step="0.000001" class="form-control" id="latitud" name="latitud" readonly>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Longitud</label>
                        <input type="number" step="0.000001" class="form-control" id="longitud" name="longitud" readonly>
                    </div>
                </div>

                <!-- Botón mapa -->
                <button type="button" class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#mapModal">
                    <i class="fas fa-map-marker-alt"></i> Seleccionar Ubicación
                </button>

                <!-- Modal -->
                <div class="modal fade" id="mapModal" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Seleccione la ubicación</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body p-0">
                                <div id="selectionMap" style="height:500px; width:100%;"></div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                                <button type="button" class="btn btn-primary" id="confirmLocation">Confirmar</button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Horarios -->
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label>Hora apertura</label>
                        <input type="time" class="form-control" name="hora_abierto" required>
                    </div>
                    <div class="col-md-6">
                        <label>Hora cierre</label>
                        <input type="time" class="form-control" name="hora_cerrado" required>
                    </div>
                </div>

                <!-- Materiales -->
                <div class="mb-3">
                    <label>Materiales Aceptados</label>
                    <div class="row">
                        @foreach($materiales as $material)
                        <div class="col-md-4">
                            <div class="form-check">
                                <input type="checkbox" class="form-check-input" name="materiales[]" value="{{ $material->id_tipo_material }}" id="material{{ $material->id_tipo_material }}">
                                <label class="form-check-label" for="material{{ $material->id_tipo_material }}">
                                    {{ $material->nombre_tipo_material }}
                                </label>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('admin.puntos.index') }}" class="btn btn-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-primary">Guardar</button>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<style>
    .leaflet-container { border-radius: 0.5rem; z-index: 0; }
</style>
@endpush

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const defaultLat = -17.3935;
    const defaultLng = -66.1570;
    let map = null;
    let marker = null;

    const mapModal = document.getElementById('mapModal');

    mapModal.addEventListener('shown.bs.modal', () => {
        if (!map) {
            map = L.map('selectionMap').setView([defaultLat, defaultLng], 15);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; OpenStreetMap contributors'
            }).addTo(map);

            marker = L.marker([defaultLat, defaultLng], { draggable: true }).addTo(map);

            marker.on('dragend', e => updateCoordinates(e.target.getLatLng()));
            map.on('click', e => {
                marker.setLatLng(e.latlng);
                updateCoordinates(e.latlng);
            });

            updateCoordinates(marker.getLatLng());
        }

        setTimeout(() => {
            map.invalidateSize();
            map.setView(marker.getLatLng(), map.getZoom());
        }, 300);
    });

    function updateCoordinates(latlng) {
        document.getElementById('latitud').value = latlng.lat;
        document.getElementById('longitud').value = latlng.lng;
    }

    document.getElementById('confirmLocation').addEventListener('click', () => {
        updateCoordinates(marker.getLatLng());
        bootstrap.Modal.getInstance(mapModal).hide();
    });
});
</script>
@endpush
