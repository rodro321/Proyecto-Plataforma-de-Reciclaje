@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Editar Material</h5>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('admin.materiales.update', $material->id_tipo_material) }}">
                @csrf
                @method('PUT')
                
                <div class="mb-3">
                    <label for="nombre_tipo_material" class="form-label">Nombre del Material *</label>
                    <input type="text" class="form-control" id="nombre_tipo_material" 
                           name="nombre_tipo_material" value="{{ $material->nombre_tipo_material }}" required>
                </div>
                
                <div class="mb-3">
                    <label for="puntos_kg" class="form-label">Puntos por Kg *</label>
                    <input type="number" class="form-control" id="puntos_kg" 
                           name="puntos_kg" min="0" value="{{ $material->puntos_kg }}" required>
                </div>
                
                <div class="mb-3">
                    <label for="factor_ambiental" class="form-label">Factor Ambiental *</label>
                    <input type="number" step="0.01" class="form-control" id="factor_ambiental" 
                           name="factor_ambiental" min="0" value="{{ $material->factor_ambiental }}" required>
                </div>
                
                <div class="d-flex justify-content-between">
                    <a href="{{ route('admin.materiales.index') }}" class="btn btn-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-primary">Actualizar</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection