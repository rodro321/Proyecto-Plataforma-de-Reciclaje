@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                {{-- Header con gradiente --}}
                <div class="card-header bg-dark-green text-white text-center py-5">
                    <h2 class="fw-bold display-6 mb-2 text-uppercase">
                        <i class="bi bi-recycle me-2"></i> Plataforma de Reciclaje
                    </h2>
                    <p class="fst-italic fw-medium">
                        Contribuye al planeta reciclando ♻️
                    </p>
                </div>


                <div class="card-body p-5">
                    @guest
                        <div class="text-center py-4">
                            <a href="{{ route('login') }}" class="btn btn-gradient btn-lg mx-2 px-4 text-uppercase fw-semibold">
                                <i class="bi bi-box-arrow-in-right me-1"></i> Iniciar Sesión
                            </a>
                            <a href="{{ route('register') }}" class="btn btn-outline-success btn-lg mx-2 px-4 rounded-pill text-uppercase fw-semibold">
                                <i class="bi bi-person-plus-fill me-1"></i> Registrarse
                            </a>
                        </div>
                    @endguest

                    @auth
                        <div class="alert alert-success text-center fw-semibold rounded-3 mb-4 fs-5">
                            <i class="bi bi-hand-thumbs-up-fill me-1"></i>
                            ¡Bienvenido <span class="badge bg-light text-success fs-6 px-3 py-2">{{ Auth::user()->nombre }}</span>!
                        </div>
                        <div class="text-center">
                            <a href="{{ route('home') }}" class="btn btn-gradient btn-lg px-5 text-uppercase fw-semibold">
                                <i class="bi bi-speedometer2 me-2"></i> Ir al Dashboard
                            </a>
                        </div>
                    @endauth
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    /* Fondo gradiente más oscuro */
    .bg-gradient {
        background: linear-gradient(135deg, #218838, #198754);
    }

    /* Sombra para el título */
    .text-shadow {
        text-shadow: 0 2px 6px rgba(0,0,0,0.25);
    }

    /* Subtítulo más legible */
    .text-subtitle {
        font-size: 1.15rem;
        color: #f8f9fa !important; /* Blanco puro */
        text-shadow: 0 1px 4px rgba(0,0,0,0.35);
    }

    /* Botón gradiente */
    .btn-gradient {
        background: linear-gradient(135deg, #28a745, #20c997);
        border: none;
        color: #fff;
        border-radius: 50px;
        transition: all 0.3s ease;
        font-size: 1.05rem;
    }

    .btn-gradient:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 16px rgba(0,0,0,0.25);
        color: #fff;
    }

    .bg-dark-green {
    background: #14532d; /* Verde oscuro */
    }

</style>
@endpush
