@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Tipos de Material</h1>
    <a href="{{ route('admin.Tipos_Material.create') }}" class="btn btn-primary mb-3">Nuevo tipo</a>

    <!--
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    -->
    <table class="table">
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Puntos/kg</th>
                <th>Factor Ambiental</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($tipos as $tipo)
            <tr>
                <td>{{ $tipo->nombre_tipo_material }}</td>
                <td>{{ $tipo->puntos_kg }}</td>
                <td>{{ $tipo->factor_ambiental }}</td>
                <td>
                    <a href="{{ route('admin.Tipos_Material.edit', $tipo->id_tipo_material) }}" class="btn btn-sm btn-warning">Editar</a>
                    <form action="{{ route('admin.Tipos_Material.destroy', $tipo->id_tipo_material) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger" onclick="return confirm('¿Eliminar este tipo?')">Eliminar</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
