@extends('layouts.app')

@section('content')
    <div class="container-fluid min-vh-100 d-flex align-items-center bg-gradient-green py-5">
        <div class="row justify-content-center align-items-center w-100">
            {{-- Imagen ilustrativa --}}
            <div class="col-md-6 text-center mb-4 mb-md-0">
                <img src="{{ asset('/image/reciclaje.png') }}" 
                     alt="Reciclaje" 
                     class="img-fluid shadow-lg rounded-4 animate-float"
                     style="max-height: 420px;">
            </div>

            {{-- Texto principal --}}
            <div class="col-md-6 text-center text-md-start px-4">
                <h1 class="display-4 fw-bold text-success mb-3 text-shadow">
                    ¡Bienvenido a nuestra <br> Plataforma de Reciclaje!
                </h1>
                <p class="lead text-muted mb-4">
                    Ayuda al planeta reciclando materiales y <span class="fw-semibold text-success">gana recompensas</span> 
                    por tu compromiso ambiental. <br> 
                    Registra tus reciclajes, encuentra puntos verdes y canjea premios 🌍♻️
                </p>

                @if (auth()->user()->hasRole('usuario'))
                    <a href="{{ route('materiales.create') }}" 
                       class="btn btn-gradient btn-lg px-5 py-3 rounded-pill fw-semibold shadow">
                        <i class="bi bi-recycle me-2"></i> Empezar a Reciclar
                    </a>
                @endif
            </div>
        </div>
    </div>
@endsection

@push('styles')
<style>
    /* Fondo degradado */
    .bg-gradient-green {
        background: linear-gradient(135deg, #eafaf1, #d4f6e5, #c0f0db);
    }

    /* Título con sombra */
    .text-shadow {
        text-shadow: 0 2px 6px rgba(0,0,0,0.15);
    }

    /* Animación flotante para la imagen */
    .animate-float {
        animation: float 4s ease-in-out infinite;
    }

    @keyframes float {
        0% { transform: translateY(0px); }
        50% { transform: translateY(-12px); }
        100% { transform: translateY(0px); }
    }

    /* Botón degradado */
    .btn-gradient {
        background: linear-gradient(135deg, #28a745, #20c997);
        border: none;
        color: #fff !important;
        transition: all 0.3s ease;
    }

    .btn-gradient:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 18px rgba(0,0,0,0.25);
    }
</style>
@endpush
