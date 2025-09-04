@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-header"><h5>Editar Punto de Reciclaje</h5></div>
        <div class="card-body">
            <form method="POST" action="{{ route('admin.puntos.update', $punto->id_punto) }}">
                @csrf
                @method('PUT')

                <!-- Nombre y Dirección -->
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Nombre del Punto</label>
                        <input type="text" class="form-control" name="nombre_punto" value="{{ $punto->nombre_punto }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Dirección</label>
                        <input type="text" class="form-control" name="direccion" value="{{ $punto->direccion }}" required>
                    </div>
                </div>

                <!-- Coordenadas -->
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Latitud</label>
                        <input type="number" step="0.000001" class="form-control" id="latitud" name="latitud" value="{{ $punto->latitud }}" readonly>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Longitud</label>
                        <input type="number" step="0.000001" class="form-control" id="longitud" name="longitud" value="{{ $punto->longitud }}" readonly>
                    </div>
                </div>

                <!-- Botón abrir mapa -->
                <button type="button" class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#mapModal">
                    <i class="fas fa-map-marker-alt"></i> Seleccionar Ubicación
                </button>

                <!-- Modal del Mapa -->
                <div class="modal fade" id="mapModal" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Seleccione la ubicación</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body p-0">
                                <div id="selectionMap" style="height: 500px; width: 100%;"></div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                                <button type="button" class="btn btn-primary" id="confirmLocation">Confirmar Ubicación</button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Horarios -->
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label>Hora de Apertura</label>
                        <input type="time" class="form-control" name="hora_abierto" value="{{ old('hora_abierto', $punto->hora_abierto) }}">
                    </div>
                    <div class="col-md-6">
                        <label>Hora de Cierre</label>
                        <input type="time" class="form-control" name="hora_cerrado" value="{{ old('hora_cerrado', $punto->hora_cerrado) }}">
                    </div>
                </div>

                <!-- Materiales -->
                <div class="mb-3">
                    <label>Materiales Aceptados</label>
                    <div class="row">
                        @foreach($materiales as $material)
                        <div class="col-md-4">
                            <div class="form-check">
                                <input type="checkbox" class="form-check-input" name="materiales[]" value="{{ $material->id_tipo_material }}" id="material{{ $material->id_tipo_material }}"
                                    {{ in_array($material->id_tipo_material, $materialesSeleccionados) ? 'checked' : '' }}>
                                <label class="form-check-label" for="material{{ $material->id_tipo_material }}">{{ $material->nombre_tipo_material }}</label>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('admin.puntos.index') }}" class="btn btn-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-primary">Actualizar</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<style>
    #selectionMap { height: 500px; width: 100%; }
</style>
@endpush

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const currentLat = {{ $punto->latitud }};
    const currentLng = {{ $punto->longitud }};
    let map, marker;

    const mapModal = document.getElementById('mapModal');

    // Inicializar mapa una sola vez
    mapModal.addEventListener('shown.bs.modal', function() {
        if (!map) {
            map = L.map('selectionMap').setView([currentLat, currentLng], 15);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; OpenStreetMap contributors'
            }).addTo(map);

            marker = L.marker([currentLat, currentLng], { draggable: true }).addTo(map);

            marker.on('dragend', function(e) {
                updateCoordinates(e.target.getLatLng());
            });

            map.on('click', function(e) {
                marker.setLatLng(e.latlng);
                updateCoordinates(e.latlng);
            });

            updateCoordinates({lat: currentLat, lng: currentLng});
        }

        // Ajustar tamaño del mapa al mostrar modal
        setTimeout(() => {
            map.invalidateSize();
            map.setView(marker.getLatLng(), map.getZoom());
        }, 200);
    });

    function updateCoordinates(latlng) {
        document.getElementById('latitud').value = latlng.lat.toFixed(6);
        document.getElementById('longitud').value = latlng.lng.toFixed(6);
    }

    document.getElementById('confirmLocation').addEventListener('click', function() {
        const modal = bootstrap.Modal.getInstance(mapModal);
        modal.hide();
    });
});
</script>
@endpush
