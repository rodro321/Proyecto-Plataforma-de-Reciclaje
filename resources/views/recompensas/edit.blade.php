@extends('layouts.app')

@section('content')
    <div class="container">
        <h1>Editar Recompensa</h1>

        <form action="{{ route('admin.recompensas.update', $recompensa->id_recompensa) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="nombre" class="form-label">Nombre</label>
                <input id="nombre" type="text" name="nombre" class="form-control @error('nombre') is-invalid @enderror"
                    required maxlength="100" value="{{ old('nombre', $recompensa->nombre) }}">
                @error('nombre')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="descripcion" class="form-label">Descripción</label>
                <textarea id="descripcion" name="descripcion" class="form-control @error('descripcion') is-invalid @enderror"
                    rows="4" required>{{ old('descripcion', $recompensa->descripcion) }}</textarea>
                @error('descripcion')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="costo_puntos" class="form-label">Costo en Puntos</label>
                <input id="costo_puntos" type="number" name="costo_puntos"
                    class="form-control @error('costo_puntos') is-invalid @enderror" min="0" required
                    value="{{ old('costo_puntos', $recompensa->costo_puntos) }}">
                @error('costo_puntos')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="stock" class="form-label">Stock</label>
                <input id="stock" type="number" name="stock"
                    class="form-control @error('stock') is-invalid @enderror" min="0" required
                    value="{{ old('stock', $recompensa->stock ?? 0) }}">
                @error('stock')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>


            <div class="mb-3">
                <label for="fecha_expiracion" class="form-label">Fecha de Expiración</label>
                <input id="fecha_expiracion" type="date" name="fecha_expiracion"
                    class="form-control @error('fecha_expiracion') is-invalid @enderror" required
                    value="{{ old('fecha_expiracion', substr($recompensa->fecha_expiracion, 0, 10)) }}">
                @error('fecha_expiracion')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="tipo" class="form-label">Tipo de Recompensa</label>
                <select id="tipo" name="tipo" class="form-select @error('tipo') is-invalid @enderror" required
                    onchange="mostrarCampos()">
                    <option value="ninguno" {{ old('tipo', $tipo) == 'ninguno' ? 'selected' : '' }}>Ninguno</option>
                    <option value="donacion" {{ old('tipo', $tipo) == 'donacion' ? 'selected' : '' }}>Donación</option>
                    <option value="descuento" {{ old('tipo', $tipo) == 'descuento' ? 'selected' : '' }}>Descuento</option>
                </select>
                @error('tipo')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Donación --}}
            <div id="campos-donacion" style="display:none;">
                <div class="mb-3">
                    <label for="nombre_organizacion" class="form-label">Nombre de Organización</label>
                    <input id="nombre_organizacion" type="text" name="nombre_organizacion"
                        class="form-control @error('nombre_organizacion') is-invalid @enderror" maxlength="100"
                        value="{{ old('nombre_organizacion', $relacion->nombre_organizacion ?? '') }}">
                    @error('nombre_organizacion')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            {{-- Descuento --}}
            <div id="campos-descuento" style="display:none;">
                <div class="mb-3">
                    <label for="cantidad_descuento" class="form-label">Cantidad de Descuento (%)</label>
                    <input id="cantidad_descuento" type="number" name="cantidad_descuento"
                        class="form-control @error('cantidad_descuento') is-invalid @enderror" min="1" max="100"
                        value="{{ old('cantidad_descuento', $relacion->cantidad_descuento ?? '') }}">
                    @error('cantidad_descuento')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="fecha_inicio_descuento" class="form-label">Fecha Inicio Descuento</label>
                    <input id="fecha_inicio_descuento" type="date" name="fecha_inicio_descuento"
                        class="form-control @error('fecha_inicio_descuento') is-invalid @enderror"
                        value="{{ old('fecha_inicio_descuento', isset($relacion->fecha_inicio_descuento) ? substr($relacion->fecha_inicio_descuento, 0, 10) : '') }}">
                    @error('fecha_inicio_descuento')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="fecha_final_descuento" class="form-label">Fecha Final Descuento</label>
                    <input id="fecha_final_descuento" type="date" name="fecha_final_descuento"
                        class="form-control @error('fecha_final_descuento') is-invalid @enderror"
                        value="{{ old('fecha_final_descuento', isset($relacion->fecha_final_descuento) ? substr($relacion->fecha_final_descuento, 0, 10) : '') }}">
                    @error('fecha_final_descuento')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <button type="submit" class="btn btn-primary">Actualizar</button>
            <a href="{{ route('admin.recompensas.index') }}" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>

    <script>
        function mostrarCampos() {
            var tipo = document.getElementById('tipo').value;

            var camposDonacion = document.querySelectorAll('#campos-donacion input');
            var camposDescuento = document.querySelectorAll('#campos-descuento input');

            document.getElementById('campos-donacion').style.display = (tipo === 'donacion') ? 'block' : 'none';
            document.getElementById('campos-descuento').style.display = (tipo === 'descuento') ? 'block' : 'none';

            camposDonacion.forEach(input => input.disabled = (tipo !== 'donacion'));
            camposDescuento.forEach(input => input.disabled = (tipo !== 'descuento'));
        }

        // Ejecutar al cargar la página
        document.addEventListener("DOMContentLoaded", function() {
            mostrarCampos();
        });
    </script>
@endsection
