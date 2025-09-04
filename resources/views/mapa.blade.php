@extends('layouts.app')

@section('content')
<div class="container my-5">
    <h2 class="text-center mb-4 fw-bold">Mapa de Puntos de Reciclaje en Cochabamba</h2>
    <div id="map" class="map-container"></div>
</div>
@endsection

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<style>
    .map-container {
        height: 600px;
        width: 100%;
        border-radius: 15px;
        box-shadow: 0 6px 18px rgba(0,0,0,0.15);
    }
    .leaflet-popup-content {
        font-size: 0.95rem;
    }
    .badge-material {
        background-color: #28a745;
        color: white;
        margin-right: 3px;
        font-size: 0.8rem;
    }
</style>
@endpush

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
const puntos = @json($puntos);

const map = L.map('map').setView([-17.3935, -66.1570], 13);
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);

puntos.forEach(p => {
    const materialesHTML = (p.materiales && p.materiales.length > 0) ?
        p.materiales.map(m => `<span class="badge-material">${m}</span>`).join('') :
        "<em>No especificado</em>";

    const contenido = `
        <strong>${p.nombre_punto}</strong><br>
        ${p.direccion}<br>
        <strong>Horario:</strong> ${p.hora_abierto} - ${p.hora_cerrado}<br>
        <strong>Materiales aceptados:</strong><br>
        ${materialesHTML}
    `;

    L.marker([p.latitud, p.longitud]).addTo(map).bindPopup(contenido);
});
</script>
@endpush
