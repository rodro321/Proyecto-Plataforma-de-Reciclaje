@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Estado del Sistema</h2>
    
    <div class="row mt-4">
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">Usuarios</div>
                <div class="card-body">
                    <p>Total: {{ $usuarios }}</p>
                    <p>Administradores: {{ $admins }}</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">Transacciones</div>
                <div class="card-body">
                    <p>Registros reciclaje: {{ $registros }}</p>
                    <p>Canjes: {{ $canjes }}</p>
                </div>
            </div>
        </div>
    </div>
    
    <h4 class="mt-4">Últimos 5 Registros</h4>
    <table class="table">
        <!-- Tabla con datos de muestra -->
    </table>
</div>
@endsection