@section('content')
<div class="container">
    <h2 class="text-center mb-4">Mapa de Puntos de Reciclaje</h2>
    <div id="map" style="height: 600px; width: 100%;"></div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const puntos = @json($puntos, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        
        const map = L.map('map').setView([-17.3935, -66.1570], 13);
        
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);
        
        // Verificar datos en consola
        console.log('Puntos recibidos:', puntos);
        
        puntos.forEach(punto => {
            if (!punto.latitud || !punto.longitud) {
                console.error('Punto sin coordenadas:', punto);
                return;
            }
            
            const popupContent = `
                <b>${punto.nombre_punto}</b><br>
                <i class="fas fa-map-marker-alt"></i> ${punto.direccion}<br>
                <i class="fas fa-clock"></i> ${punto.hora_abierto} - ${punto.hora_cerrado}<br>
                <i class="fas fa-recycle"></i> Materiales: 
                ${punto.materiales.length ? punto.materiales.join(', ') : 'No especificados'}
            `;
            
            L.marker([punto.latitud, punto.longitud])
             .addTo(map)
             .bindPopup(popupContent);
        });
    });
</script>
@endsection