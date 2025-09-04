@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Tipos de Material</h5>
            <a href="{{ route('admin.materiales.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Nuevo Material
            </a>
        </div>
        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Puntos por Kg</th>
                            <th>Factor Ambiental</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($materiales as $material)
                        <tr>
                            <td>{{ $material->id_tipo_material }}</td>
                            <td>{{ $material->nombre_tipo_material }}</td>
                            <td>{{ $material->puntos_kg }}</td>
                            <td>{{ number_format($material->factor_ambiental, 2) }}</td>
                            <td>
                                <a href="{{ route('admin.materiales.edit', $material->id_tipo_material) }}" 
                                   class="btn btn-sm btn-warning">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.materiales.destroy', $material->id_tipo_material) }}" 
                                      method="POST" style="display:inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger"
                                            onclick="return confirm('¿Eliminar este material?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach