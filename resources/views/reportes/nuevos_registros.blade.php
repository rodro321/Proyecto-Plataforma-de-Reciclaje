@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Nuevos Registros de Reciclaje</h1>

    <div class="table-responsive mt-4">
        <table class="table table-striped">
            <thead>
                <tr style="background-color: #0277BD; color: white;">
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Correo</th>
                    <th>Total reciclado (kg)</th>
                    <th>Puntos</th>
                </tr>
            </thead>
            <tbody>
                @foreach($reporte as $item)
                <tr>
                    <td>{{ $item->id_usuario}}</td>
                    <td>{{ $item->nombre }}</td>
                    <td>{{ $item->correo }}</td>
                    <td>{{ number_format($item->total_material_reciclado, 2) }}</td>
                    <td>{{ number_format($item->puntos, 0) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<style>
    .table tbody tr:hover {
        background-color: #E3F2FD !important;
    }
</style>
@endsection
