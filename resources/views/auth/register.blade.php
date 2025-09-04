@extends('layouts.app')

@section('content')
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-lg rounded-4 overflow-hidden border-0">
                <div class="card-header bg-success text-white text-center py-4">
                    <h4 class="mb-0 fw-bold">Registro</h4>
                </div>

                <div class="card-body p-4">
                    <form method="POST" action="{{ route('register') }}">
                        @csrf

                        <div class="mb-3">
                            <label for="nombre" class="form-label">Nombre Completo</label>
                            <input id="nombre" type="text" class="form-control @error('nombre') is-invalid @enderror" 
                                   name="nombre" value="{{ old('nombre') }}" required autocomplete="name" autofocus>
                            @error('nombre')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="correo" class="form-label">Correo Electrónico</label>
                            <input id="correo" type="email" class="form-control @error('correo') is-invalid @enderror" 
                                   name="correo" value="{{ old('correo') }}" required autocomplete="email">
                            @error('correo')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="contrasenia" class="form-label">Contraseña</label>
                            <input id="contrasenia" type="password" class="form-control @error('contrasenia') is-invalid @enderror" 
                                   name="contrasenia" required autocomplete="new-password">
                            @error('contrasenia')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="contrasenia-confirm" class="form-label">Confirmar Contraseña</label>
                            <input id="contrasenia-confirm" type="password" class="form-control" 
                                   name="contrasenia_confirmation" required autocomplete="new-password">
                        </div>

                        <div class="mb-3">
                            <label for="direccion" class="form-label">Dirección</label>
                            <input id="direccion" type="text" class="form-control @error('direccion') is-invalid @enderror" 
                                   name="direccion" value="{{ old('direccion') }}" autocomplete="street-address">
                            @error('direccion')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="telefono" class="form-label">Teléfono</label>
                            <input id="telefono" type="tel" class="form-control @error('telefono') is-invalid @enderror" 
                                   name="telefono" value="{{ old('telefono') }}" autocomplete="tel">
                            @error('telefono')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="d-grid mt-4">
                            <button type="submit" class="btn btn-success btn-lg fw-bold rounded-pill">Registrarse</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
