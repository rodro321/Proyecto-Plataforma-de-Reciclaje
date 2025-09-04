<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Plataforma de Reciclaje')</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

    @stack('styles')

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #c1ebd2;
            color: #212529;
        }

        /* Navbar */
        .navbar.bg-success {
            background: linear-gradient(135deg, #218838, #1aa179);
        }

        .navbar .nav-link {
            color: #fff;
            font-weight: 500;
            transition: all 0.2s ease-in-out;
        }

        .navbar .nav-link:hover {
            color: #d4f7e3;
            text-decoration: underline;
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 1.4rem;
        }

        /* Contenido principal */
        main.container {
            background-color: #ffffff;
            border-radius: 1rem;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
            padding: 2rem;
            margin-top: 2rem;
            margin-bottom: 2rem;
        }

        /* Cards */
        .card {
            border-radius: 1rem;
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.08);
            transition: none; /* Desactivamos transform para evitar parpadeo del mapa */
        }

        /* Footer */
        footer {
            background: linear-gradient(135deg, #1aa179, #218838);
            color: #fff;
            font-weight: 500;
        }

        footer a {
            color: #ffc107;
            text-decoration: underline;
        }

        /* Badge puntos */
        .badge-points {
            background: linear-gradient(135deg, #ffc107, #ffcd39);
            color: #212529;
            font-weight: 600;
            border-radius: 50px;
            padding: 0.4em 0.8em;
        }

        @media (min-width: 768px) {
            main.container {
                padding: 3rem;
            }
        }
    </style>
</head>

<body class="d-flex flex-column min-vh-100">
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-success shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                <i class="fas fa-recycle me-2"></i>EcoPlataforma
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('home') }}">
                            <i class="fas fa-home me-1"></i> Inicio
                        </a>
                    </li>

                    @auth
                        @if(auth()->user()->hasRole('usuario'))
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('materiales.create') }}">
                                    <i class="fas fa-dumpster me-1"></i> Registrar Material
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('recompensas.canje') }}">
                                    <i class="fas fa-gift me-1"></i> Canje Recompensas
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('mapa') }}">
                                    <i class="fas fa-map me-1"></i> Mapa
                                </a>
                            </li>
                        @endif

                        @if(auth()->user()->hasRole('Administrador'))
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('admin.usuarios.index') }}">
                                    <i class="fas fa-user me-1"></i> Usuarios
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('admin.roles.index') }}">
                                    <i class="fas fa-user-shield me-1"></i> Roles
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('admin.puntos.index') }}">
                                    <i class="fas fa-map me-1"></i> Puntos de reciclaje
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('admin.Tipos_Material.index') }}">
                                    <i class="fas fa-box me-1"></i> Tipos de Material
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('admin.recompensas.index') }}">
                                    <i class="fas fa-trophy me-1"></i> Recompensas
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('admin.reportes.index') }}">
                                    <i class="fas fa-chart-bar me-1"></i> Reportes
                                </a>
                            </li>
                        @endif

                        @if(auth()->user()->hasRole('analista'))
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('admin.reportes.index') }}">
                                    <i class="fas fa-chart-bar me-1"></i> Reportes
                                </a>
                            </li>
                        @endif
                    @endauth
                </ul>

                <ul class="navbar-nav ms-auto">
                    @auth
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" role="button" data-bs-toggle="dropdown">
                                <i class="fas fa-user-circle me-1"></i> {{ auth()->user()->correo }}
                                @if(auth()->user()->hasRole('usuario'))
                                    <span class="badge bg-warning text-dark ms-2">
                                        <i class="fas fa-coins me-1"></i> {{ auth()->user()->puntos }} pts
                                    </span>
                                @endif
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                @if(auth()->user()->hasRole('usuario'))
                                    <li>
                                        <a class="dropdown-item" href="{{ route('usuario.estadisticas') }}">
                                            <i class="fas fa-user-gear me-1"></i> Mi Perfil
                                        </a>
                                    </li>
                                @endif
                                <li>
                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="dropdown-item">
                                            <i class="fas fa-sign-out-alt me-1"></i> Cerrar sesión
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link btn btn-navbar text-white" href="{{ route('login') }}">
                                <i class="fas fa-user me-1"></i> Login
                            </a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <!-- Contenido principal -->
    <main class="container flex-grow-1">
        @include('partials.alerts')
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="mt-auto py-3 text-center">
        &copy; {{ date('Y') }} Plataforma de Reciclaje
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>

</html>
