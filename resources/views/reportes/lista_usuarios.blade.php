@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Resumen de Reciclaje por Usuario</h2>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID Usuario</th>
                <th>Nombre</th>
                <th>Correo</th>
                <th>Total Kg Reciclado</th>
                <th>Total CO₂ Reducido</th>
                <th>Ver Detalle</th>
            </tr>
        </thead>
        <tbody>
            @foreach($usuarios as $usuario)
                <tr>
                    <td>{{ $usuario->id_usuario }}</td>
                    <td>{{ $usuario->nombre }}</td>
                    <td>{{ $usuario->correo }}</td>
                    <td>{{ number_format($usuario->total_kg_reciclado, 2) }} kg</td>
                    <td>{{ number_format($usuario->total_co2_reducido, 2) }} kg</td>
                    <td>
                        <a href="{{ route('admin.reporte.impacto.usuario', $usuario->id_usuario) }}" class="btn btn-sm btn-primary">
                            Ver
                        </a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
