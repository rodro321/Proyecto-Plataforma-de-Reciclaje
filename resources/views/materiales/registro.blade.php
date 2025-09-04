@extends('layouts.app')

@section('content')
    <div class="container mt-5">
        <div class="card shadow-lg border-0 rounded-4">
            <div class="card-body p-5">
                {{-- Encabezado --}}
                <div class="text-center mb-4">
                    <h2 class="fw-bold text-primary">
                        <i class="bi bi-recycle me-2"></i> Registrar Material Reciclable
                    </h2>
                    <p class="text-muted">Completa la información para registrar un nuevo material ♻️</p>
                </div>

                <!--
                @if (session('success'))
                    <div class="alert alert-success my-3">{{ session('success') }}</div>
                @endif
                -->
                <!--
                @if (session('error'))
                    <div class="alert alert-danger my-3">{{ session('error') }}</div>
                @endif
                -->

                <form action="{{ route('materiales.store') }}" method="POST" novalidate>
                    @csrf

                    {{-- Punto de reciclaje --}}
                    <div class="mb-3">
                        <label for="id_punto" class="form-label fw-semibold">
                            <i class="bi bi-geo-alt-fill me-1 text-success"></i> Punto de reciclaje
                        </label>
                        <select name="id_punto" id="id_punto"
                                class="form-select form-select-lg rounded-3 shadow-sm @error('id_punto') is-invalid @enderror"
                                required>
                            <option value="">Seleccione un punto</option>
                            @foreach ($puntos as $punto)
                                <option value="{{ $punto->id_punto }}" {{ old('id_punto') == $punto->id_punto ? 'selected' : '' }}>
                                    {{ $punto->nombre_punto }} - {{ $punto->direccion }}
                                </option>
                            @endforeach
                        </select>
                        @error('id_punto')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Nombre del material --}}
                    <div class="mb-3">
                        <label for="nombre" class="form-label fw-semibold">
                            <i class="bi bi-box-seam me-1 text-warning"></i> Nombre del material
                        </label>
                        <input type="text" name="nombre" id="nombre"
                               class="form-control form-control-lg rounded-3 shadow-sm @error('nombre') is-invalid @enderror"
                               value="{{ old('nombre') }}" required maxlength="100" placeholder="Ej: Botellas plásticas">
                        @error('nombre')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Tipo de material --}}
                    <div class="mb-3">
                        <label for="tipo_material" class="form-label fw-semibold">
                            <i class="bi bi-tags-fill me-1 text-info"></i> Tipo de material
                        </label>
                        <select name="tipo_material" id="tipo_material"
                                class="form-select form-select-lg rounded-3 shadow-sm @error('tipo_material') is-invalid @enderror"
                                required disabled>
                            <option value="">Seleccione un tipo</option>
                            @foreach ($materiales as $material)
                                <option value="{{ $material->id_tipo_material }}" {{ old('tipo_material') == $material->id_tipo_material ? 'selected' : '' }}>
                                    {{ $material->nombre_tipo_material }}
                                </option>
                            @endforeach
                        </select>
                        @error('tipo_material')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Peso --}}
                    <div class="mb-4">
                        <label for="peso" class="form-label fw-semibold">
                            <i class="bi bi-speedometer2 me-1 text-danger"></i> Peso (kg)
                        </label>
                        <input type="number" step="0.01" name="peso" id="peso"
                               class="form-control form-control-lg rounded-3 shadow-sm @error('peso') is-invalid @enderror"
                               value="{{ old('peso') }}" required min="0.01" placeholder="Ej: 2.50">
                        @error('peso')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Botón --}}
                    <div class="d-grid">
                        <button type="submit" class="btn btn-gradient btn-lg rounded-pill fw-bold">
                            <i class="bi bi-check2-circle me-2"></i> Registrar Material
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        const tipoMaterialSelect = document.getElementById('tipo_material');
        const puntoSelect = document.getElementById('id_punto');

        puntoSelect.addEventListener('change', function() {
            const puntoId = this.value;

            tipoMaterialSelect.disabled = true;
            tipoMaterialSelect.innerHTML = '<option value="">Cargando tipos...</option>';

            if (puntoId) {
                fetch(`/materiales/materiales-por-punto/${puntoId}`)
                    .then(response => response.json())
                    .then(data => {
                        tipoMaterialSelect.disabled = false;
                        tipoMaterialSelect.innerHTML = '<option value="">Seleccione un tipo</option>';
                        data.forEach(material => {
                            const option = document.createElement('option');
                            option.value = material.id_tipo_material;
                            option.textContent = material.nombre_tipo_material;

                            if (option.value === "{{ old('tipo_material') }}") {
                                option.selected = true;
                            }

                            tipoMaterialSelect.appendChild(option);
                        });
                    })
                    .catch(error => {
                        tipoMaterialSelect.disabled = true;
                        tipoMaterialSelect.innerHTML = '<option value="">Error al cargar tipos</option>';
                        console.error('Error al obtener materiales:', error);
                    });
            } else {
                tipoMaterialSelect.disabled = true;
                tipoMaterialSelect.innerHTML = '<option value="">Seleccione un tipo</option>';
            }
        });

        document.addEventListener('DOMContentLoaded', function() {
            const oldPuntoId = "{{ old('id_punto') }}";

            if (oldPuntoId) {
                puntoSelect.value = oldPuntoId;
                puntoSelect.dispatchEvent(new Event('change'));
            }
        });
    </script>
@endsection

@push('styles')
<style>
    /* Botón con gradiente */
    .btn-gradient {
        background: linear-gradient(135deg, #0d6efd, #20c997);
        border: none;
        color: #fff;
        transition: all 0.3s ease;
    }
    .btn-gradient:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 16px rgba(0,0,0,0.15);
    }

    /* Inputs y selects */
    .form-control, .form-select {
        border: 1px solid #e0e0e0;
        padding: 0.75rem 1rem;
    }
    .form-control:focus, .form-select:focus {
        border-color: #20c997;
        box-shadow: 0 0 0 0.2rem rgba(32,201,151,0.25);
    }
</style>
@endpush
