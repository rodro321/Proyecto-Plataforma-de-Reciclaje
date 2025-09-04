<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function dashboard()
    {
        // Estadísticas
        $topRecicladores = DB::select("EXEC sp_reporte_top_recicladores");
        $totalUsuarios = count($topRecicladores); // Ejemplo ajustado

        $puntosReciclados = DB::select("EXEC sp_reporte_puntos_mas_reciclados");
        $totalPuntos = count($puntosReciclados); // Ejemplo ajustado

        $impactoTotal = DB::select("EXEC sp_reporte_impacto_total");
        $totalReciclajes = $impactoTotal[0]->kg_total_reciclados ?? 0;

        // Actividad mensual
        $actividadMensual = DB::select("EXEC sp_reporte_mensual");
        $meses = [];
        $kgPorMes = [];
        foreach ($actividadMensual as $mes) {
            $meses[] = $mes->mes;
            $kgPorMes[] = $mes->kg_reciclados;
        }

        // Materiales más reciclados
        $materiales = DB::select("EXEC sp_reporte_materiales_mas_reciclados");
        $materialesNombres = [];
        $materialesCantidades = [];
        foreach ($materiales as $material) {
            $materialesNombres[] = $material->material;
            $materialesCantidades[] = $material->kg_reciclados;
        }

        return view('admin.dashboard', compact(
            'totalUsuarios',
            'totalPuntos',
            'totalReciclajes',
            'meses',
            'kgPorMes',
            'materialesNombres',
            'materialesCantidades'
        ));
    }

public function usuarios(Request $request)
{
    if ($request->has('search')) {
        $usuarios = DB::select('EXEC sp_buscar_usuario_por_nombre ?', [$request->search]);
    } else {
        $usuarios = DB::select('EXEC sp_listar_usuarios');
    }

    return view('admin.usuarios.index', compact('usuarios'));
}

public function puntos()
{
    $puntos = DB::select('EXEC sp_reporte_ambiental_punto @id_punto = NULL');
    return view('admin.puntos.index', compact('puntos'));
}
}