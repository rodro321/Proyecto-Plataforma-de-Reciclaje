@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>{{ __('Recompensas') }}</h1>
        <a href="{{ route('admin.recompensas.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> {{ __('Nueva Recompensa') }}
        </a>
    </div>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>{{ __('Nombre') }}</th>
                <th>{{ __('Descripción') }}</th>
                <th>{{ __('Costo en Puntos') }}</th>
                <th>{{ __('Stock') }}</th> {{-- Nueva columna --}}
                <th>{{ __('Fecha de Expiración') }}</th>
                <th>{{ __('Tipo') }}</th>
                <th>{{ __('Acciones') }}</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($recompensas as $recompensa)
                <tr>
                    <td>{{ $recompensa->id_recompensa }}</td>
                    <td>{{ $recompensa->nombre }}</td>
                    <td>{{ $recompensa->descripcion }}</td>
                    <td>{{ $recompensa->costo_puntos }}</td>
                    <td>{{ $recompensa->stock ?? '-' }}</td> {{-- Mostrar stock --}}
                    <td>{{ $recompensa->fecha_expiracion ? \Carbon\Carbon::parse($recompensa->fecha_expiracion)->format('d/m/Y') : '-' }}
                    </td>
                    <td>
                        @if ($recompensa->tipo_recompensa === 'donacion')
                            <span class="badge bg-info text-dark">Donación</span>
                        @elseif ($recompensa->tipo_recompensa === 'descuento')
                            <span class="badge bg-success">Descuento</span>
                        @else
                            <span class="badge bg-secondary">Ninguno</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('admin.recompensas.edit', $recompensa->id_recompensa) }}"
                            class="btn btn-warning btn-sm">
                            <i class="fas fa-edit"></i>
                        </a>
                        <button class="btn btn-danger btn-sm btn-eliminar" data-id="{{ $recompensa->id_recompensa }}">
                            <i class="fas fa-trash-alt"></i>
                        </button>
                        <form id="form-eliminar-{{ $recompensa->id_recompensa }}"
                            action="{{ route('admin.recompensas.destroy', $recompensa->id_recompensa) }}" method="POST"
                            style="display:none;">
                            @csrf
                            @method('delete')
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center">{{ __('No hay recompensas registradas.') }}</td>
                    {{-- Cambiar a 8 columnas --}}
                </tr>
            @endforelse
        </tbody>

    </table>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const botonesEliminar = document.querySelectorAll('.btn-eliminar');
            botonesEliminar.forEach(function(boton) {
                boton.addEventListener('click', function() {
                    const id = this.getAttribute('data-id');
                    if (confirm('¿Seguro que deseas eliminar esta recompensa?')) {
                        const form = document.getElementById('form-eliminar-' + id);
                        if (form) {
                            form.submit();
                        }
                    }
                });
            });
        });
    </script>
@endpush
