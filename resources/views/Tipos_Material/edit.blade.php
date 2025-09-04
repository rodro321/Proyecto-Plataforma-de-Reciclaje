@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Editar Tipo de Material</h1>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.Tipos_Material.update', $tipo->id_tipo_material) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="nombre_tipo_material">Nombre del tipo de material</label>
            <input type="text" class="form-control" name="nombre_tipo_material" value="{{ old('nombre_tipo_material', $tipo->nombre_tipo_material) }}" required>
        </div>

        <div class="form-group">
            <label for="puntos_kg">Puntos por kg</label>
            <input type="number" class="form-control" name="puntos_kg" value="{{ old('puntos_kg', $tipo->puntos_kg) }}" required>
        </div>

        <div class="form-group">
            <label for="factor_ambiental">Factor ambiental</label>
            <input type="number" step="0.01" class="form-control" name="factor_ambiental" value="{{ old('factor_ambiental', $tipo->factor_ambiental) }}" required>
        </div>

        <button type="submit" class="btn btn-primary mt-3">Actualizar</button>
        <a href="{{ route('admin.Tipos_Material.index') }}" class="btn btn-secondary mt-3">Cancelar</a>
    </form>
</div>
@endsection
