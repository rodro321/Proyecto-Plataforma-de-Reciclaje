@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Registrar Tipo de Material</h1>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.Tipos_Material.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label for="nombre_tipo_material">Nombre del tipo de material</label>
            <input type="text" class="form-control" name="nombre_tipo_material" value="{{ old('nombre_tipo_material') }}" required>
        </div>

        <div class="form-group">
            <label for="puntos_kg">Puntos por kg</label>
            <input type="number" class="form-control" name="puntos_kg" value="{{ old('puntos_kg') }}" required>
        </div>

        <div class="form-group">
            <label for="factor_ambiental">Factor ambiental</label>
            <input type="number" step="0.01" class="form-control" name="factor_ambiental" value="{{ old('factor_ambiental') }}" required>
        </div>

        <button type="submit" class="btn btn-success mt-3">Registrar</button>
        <a href="{{ route('admin.Tipos_Material.index') }}" class="btn btn-secondary mt-3">Cancelar</a>
    </form>
</div>
@endsection
