@extends('layouts.app')

@section('content')
    <div class="container">
        <h2>Crear Recompensa</h2>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.recompensas.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label for="nombre" class="form-label">Nombre:</label>
                <input type="text" name="nombre" class="form-control" value="{{ old('nombre') }}" required>
            </div>

            <div class="mb-3">
                <label for="descripcion" class="form-label">Descripción:</label>
                <textarea name="descripcion" class="form-control" required>{{ old('descripcion') }}</textarea>
            </div>

            <div class="mb-3">
                <label for="costo_puntos" class="form-label">Costo en puntos:</label>
                <input type="number" name="costo_puntos" class="form-control" value="{{ old('costo_puntos') }}" required>
            </div>

            <div class="mb-3">
                <label for="stock" class="form-label">Stock:</label>
                <input type="number" name="stock" class="form-control" value="{{ old('stock', 0) }}" min="0"
                    required>
            </div>


            <div class="mb-3">
                <label for="fecha_expiracion" class="form-label">Fecha de expiración:</label>
                <input type="date" name="fecha_expiracion" class="form-control" value="{{ old('fecha_expiracion') }}"
                    required>
            </div>

            <div class="mb-3">
                <label for="tipo" class="form-label">Tipo de recompensa:</label>
                <select name="tipo" id="tipo" class="form-select" onchange="mostrarCampos()" required>
                    <option value="ninguno" {{ old('tipo') === 'ninguno' ? 'selected' : '' }}>Ninguno</option>
                    <option value="donacion" {{ old('tipo') === 'donacion' ? 'selected' : '' }}>Donación</option>
                    <option value="descuento" {{ old('tipo') === 'descuento' ? 'selected' : '' }}>Descuento</option>
                </select>
            </div>

            {{-- Campos para Donación --}}
            <div id="campos-donacion" style="display: none;">
                <div class="mb-3">
                    <label for="nombre_organizacion" class="form-label">Nombre de la organización:</label>
                    <input type="text" name="nombre_organizacion" class="form-control"
                        value="{{ old('nombre_organizacion') }}">
                </div>
            </div>

            {{-- Campos para Descuento --}}
            <div id="campos-descuento" style="display: none;">
                <div class="mb-3">
                    <label for="cantidad_descuento" class="form-label">Cantidad de descuento (%):</label>
                    <input type="number" name="cantidad_descuento" class="form-control"
                        value="{{ old('cantidad_descuento') }}">
                </div>
                <div class="mb-3">
                    <label for="fecha_inicio_descuento" class="form-label">Fecha de inicio del descuento:</label>
                    <input type="date" name="fecha_inicio_descuento" class="form-control"
                        value="{{ old('fecha_inicio_descuento') }}">
                </div>
                <div class="mb-3">
                    <label for="fecha_final_descuento" class="form-label">Fecha final del descuento:</label>
                    <input type="date" name="fecha_final_descuento" class="form-control"
                        value="{{ old('fecha_final_descuento') }}">
                </div>
            </div>

            <button type="submit" class="btn btn-primary">Guardar Recompensa</button>
        </form>
    </div>

    {{-- Script para mostrar u ocultar campos según tipo --}}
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
