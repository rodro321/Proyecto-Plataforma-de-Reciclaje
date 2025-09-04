<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\MapaController;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\TipoMaterialController;
use App\Http\Controllers\RecompensaController;
use App\Http\Controllers\RegistroController;
use App\Http\Controllers\PuntoReciclajeController;
use App\Http\Controllers\ReporteController;
use App\Http\Controllers\RolController;



// Ruta pública
Route::get('/', function () {
    return view('welcome');
})->name('inicio');

// Rutas de autenticación (registro personalizado)
Auth::routes(['register' => false]);
Route::post('/register', [RegisterController::class, 'register'])->name('register');
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register.show');

// Rutas protegidas por autenticación
Route::middleware(['auth'])->group(function () {
    // Dashboard principal
    Route::get('/home', [HomeController::class, 'index'])->name('home');

    // Módulo de materiales (combinando ambas versiones)
    Route::prefix('materiales')->group(function () {
        // Rutas para registro de materiales
        Route::get('/registro', [RegistroController::class, 'create'])->name('materiales.create');
        Route::post('/registro', [RegistroController::class, 'store'])->name('materiales.store');
        Route::get('/materiales-por-punto/{id}', [RegistroController::class, 'obtenerMaterialesPorPunto']);
    });

    // Módulo de mapa
    Route::get('/mapa', [MapaController::class, 'index'])->name('mapa');

    // Módulo de recompensas (combinando ambas versiones)
    Route::prefix('recompensas')->group(function () {
        // Rutas para usuario normal
        Route::get('/canje', [RecompensaController::class, 'canje'])->name('recompensas.canje');
        Route::post('/canjear/{id_recompensa}', [RecompensaController::class, 'canjear'])->name('recompensas.canjear');
    });

    // Estadísticas de usuario (de tu compañero)
    Route::get('/usuario/estadisticas', [UsuarioController::class, 'estadisticas'])
        ->name('usuario.estadisticas');

    // Panel de administración
    Route::prefix('admin')->name('admin.')->group(function () {
        // Dashboard
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

        // Gestión de puntos (usando tu versión con resource)
        Route::resource('puntos', PuntoReciclajeController::class)->except(['show']);

        // Gestión de recompensas (CRUD completo - versión de tu compañero)
        Route::prefix('recompensas')->group(function () {
            Route::get('/', [RecompensaController::class, 'index'])->name('recompensas.index');
            Route::get('/crear', [RecompensaController::class, 'create'])->name('recompensas.create');
            Route::post('/', [RecompensaController::class, 'store'])->name('recompensas.store');
            Route::get('/{id}/editar', [RecompensaController::class, 'edit'])->name('recompensas.edit');
            Route::put('/{id}', [RecompensaController::class, 'update'])->name('recompensas.update');
            Route::delete('/{id}', [RecompensaController::class, 'destroy'])->name('recompensas.destroy');
        });

        // CRUD de tipos de material (de tu compañero)
        Route::prefix('Tipos_Material')->group(function () {
            Route::get('/', [TipoMaterialController::class, 'index'])->name('Tipos_Material.index');
            Route::get('/create', [TipoMaterialController::class, 'create'])->name('Tipos_Material.create');
            Route::post('/', [TipoMaterialController::class, 'store'])->name('Tipos_Material.store');
            Route::get('/{id}/edit', [TipoMaterialController::class, 'edit'])->name('Tipos_Material.edit');
            Route::put('/{id}', [TipoMaterialController::class, 'update'])->name('Tipos_Material.update');
            Route::delete('/{id}', [TipoMaterialController::class, 'destroy'])->name('Tipos_Material.destroy');
        });

        // Gestión de usuarios (CRUD completo - versión combinada)
        Route::prefix('usuarios')->group(function () {
            Route::get('/', [UsuarioController::class, 'index'])->name('usuarios.index');
            Route::get('/crear', [UsuarioController::class, 'create'])->name('usuarios.create');
            Route::post('/', [UsuarioController::class, 'store'])->name('usuarios.store');
            Route::get('/{id}/editar', [UsuarioController::class, 'edit'])->name('usuarios.edit');
            Route::put('/{usuario}', [UsuarioController::class, 'update'])->name('usuarios.update');
            Route::delete('/{id}', [UsuarioController::class, 'destroy'])->name('usuarios.destroy');
        });

        //Route::get('/reportes', [ReporteController::class, 'index'])->name('reportes.index');


        //Rutas para Reportes
        Route::get('reportes', [ReporteController::class, 'index'])->name('reportes.index');
        Route::get('reportes/actividad', [ReporteController::class, 'actividadReciclaje'])->name('reportes.actividad');
        Route::get('reportes/impacto', [ReporteController::class, 'impactoAmbiental'])->name('reportes.impacto');
        Route::get('reportes/actividad-usuarios', [ReporteController::class, 'actividadUsuarios'])->name('reportes.actividad_usuarios');
        Route::get('reportes/recompensas', [ReporteController::class, 'recompensasCanjeadas'])->name('reportes.recompensas');
        Route::get('reportes/puntos-material', [ReporteController::class, 'puntosPorMaterial'])->name('reportes.puntos_material');
        Route::get('reportes/ranking', [ReporteController::class, 'rankingPuntos'])->name('reportes.ranking');
        Route::get('reportes/tipos_recompensas', [ReporteController::class, 'tiposRecompensas'])->name('reportes.tipos_recompensas');
        Route::get('reportes/nuevos_registros', [ReporteController::class, 'nuevosRegistros'])->name('reportes.nuevos_registros');
        Route::get('reportes/impacto_punto', [ReporteController::class, 'impactoPorPunto'])->name('reportes.impacto_punto');
        Route::get('reportes/mensual', [ReporteController::class, 'reporteMensual'])->name('reportes.mensual');
        Route::get('reportes/materiales_impacto', [ReporteController::class, 'materialesImpacto'])->name('reportes.materiales_impacto');
        //
        Route::get('/reportes/usuarios', [ReporteController::class, 'listaResumenUsuarios'])->name('reporte.usuarios.lista');
        Route::get('/reportes/impacto-usuario/{id}', [ReporteController::class, 'impactoPorMaterial'])->name('reporte.impacto.usuario');


        //crud de roles;
        Route::prefix('roles')->group(function () {
            Route::get('/', [RolController::class, 'index'])->name('roles.index');
            Route::get('/crear', [RolController::class, 'create'])->name('roles.create');
            Route::post('/', [RolController::class, 'store'])->name('roles.store');
            Route::get('/{id}/editar', [RolController::class, 'edit'])->name('roles.edit');
            Route::put('/{id}', [RolController::class, 'update'])->name('roles.update');
            Route::delete('/{id}', [RolController::class, 'destroy'])->name('roles.destroy');
        });
    });
});
