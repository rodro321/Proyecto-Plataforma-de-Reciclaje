@extends('layouts.app')

@section('content')
    <div class="container">
        {{-- Encabezado --}}
        <div class="text-center mb-5">
            <h2 class="fw-bold text-success">
                <i class="bi bi-gift-fill"></i> Canje de Recompensas
            </h2>
            <p class="text-muted">Convierte tus puntos en premios exclusivos 🎁</p>
        </div>

        <!--
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        -->
        <!--
        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif
        -->
        <!--
        @auth
            <div class="alert alert-info">
                <i class="bi bi-person-circle"></i> Hola, {{ auth()->user()->nombre }}.
                Tienes <strong>{{ auth()->user()->puntos }}</strong> puntos disponibles.
            </div>
        @endauth
        -->

        {{-- Grid de recompensas --}}
        <div class="row g-4">
            @forelse ($recompensas as $recompensa)
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden">
                        {{-- Imagen --}}
                        <!--
                        @if (!empty($recompensa->imagen))
                            <img src="{{ asset('storage/' . $recompensa->imagen) }}" 
                                 class="card-img-top object-fit-cover" 
                                 style="height: 200px;" 
                                 alt="{{ $recompensa->nombre }}">
                        @else
                            <img src="https://via.placeholder.com/300x200?text=Recompensa" 
                                 class="card-img-top object-fit-cover" 
                                 style="height: 200px;" 
                                 alt="Sin imagen">
                        @endif
                        -->

                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title fw-bold text-dark">{{ $recompensa->nombre }}</h5>
                            <p class="card-text text-muted flex-grow-1">{{ $recompensa->descripcion }}</p>

                            {{-- Badges --}}
                            <div class="mb-3">
                                <span class="badge bg-success me-2">
                                    <i class="bi bi-box-seam"></i> Stock: {{ $recompensa->stock }}
                                </span>
                                <span class="badge bg-warning text-dark">
                                    <i class="bi bi-coin"></i> {{ $recompensa->costo_puntos }} puntos
                                </span>
                            </div>

                            {{-- Botón --}}
                            <form action="{{ route('recompensas.canjear', ['id_recompensa' => $recompensa->id_recompensa]) }}"
                                  method="POST" class="mt-auto">
                                @csrf
                                <button type="submit" class="btn btn-gradient w-100 py-2 fw-bold">
                                    <i class="bi bi-gift me-2"></i> Canjear
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <p class="text-center fst-italic text-muted">
                    No hay recompensas disponibles para canjear.
                </p>
            @endforelse
        </div>
    </div>
@endsection

@push('styles')
    <style>
        /* Botón con gradiente */
        .btn-gradient {
            background: linear-gradient(135deg, #28a745, #20c997);
            border: none;
            color: #fff;
            border-radius: 12px;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .btn-gradient:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.15);
        }

        /* Cards */
        .card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .card:hover {
            transform: translateY(-6px);
            box-shadow: 0 12px 24px rgba(0, 0, 0, 0.15);
        }

        /* Imagen centrada */
        .object-fit-cover {
            object-fit: cover;
        }
    </style>
@endpush
