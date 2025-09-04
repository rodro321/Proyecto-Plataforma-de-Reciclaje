<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReporteController extends Controller
{
    public function index()
    {
        return view('reportes.index');
    }

    public function actividadReciclaje(Request $request)
    {
        [$inicio, $fin] = $this->getFechaRango($request);

        $resultados = DB::select('EXEC sp_ReporteActividadReciclaje ?, ?', [$inicio, $fin]);
        $totalKg = array_sum(array_column($resultados, 'total_kg_reciclado'));
        $totalPuntos = array_sum(array_column($resultados, 'total_puntos'));

        return view('reportes.actividad', [
            'reporte' => $resultados,
            'totalKg' => $totalKg,
            'totalPuntos' => $totalPuntos,
            'fechaInicio' => $inicio,
            'fechaFin' => $fin,
        ]);
    }

    public function impactoAmbiental(Request $request)
    {
        [$inicio, $fin] = $this->getFechaRango($request);

        $resultados = DB::select('EXEC sp_ReporteImpactoAmbiental ?, ?', [$inicio, $fin]);
        $totalCo2 = array_sum(array_column($resultados, 'total_co2_reducido'));

        return view('reportes.impacto', [
            'reporte' => $resultados,
            'totalCo2' => $totalCo2,
            'fechaInicio' => $inicio,
            'fechaFin' => $fin,
        ]);
    }

    public function actividadUsuarios(Request $request)
    {
        [$inicio, $fin] = $this->getFechaRango($request);

        $resultados = DB::select('EXEC sp_ReporteActividadUsuarios ?, ?', [$inicio, $fin]);

        $totalKg = array_sum(array_column($resultados, 'total_kg_reciclado'));
        $totalCo2 = array_sum(array_column($resultados, 'total_co2_reducido'));

        return view('reportes.actividad_usuarios', [
            'reporte' => $resultados,
            'totalKg' => $totalKg,
            'totalCo2' => $totalCo2,
            'fechaInicio' => $inicio,
            'fechaFin' => $fin,
        ]);
    }

    public function recompensasCanjeadas(Request $request)
    {
        [$inicio, $fin] = $this->getFechaRango($request);

        $resultados = DB::select('EXEC sp_ReporteRecompensasCanjeadas ?, ?', [$inicio, $fin]);
        $totalCanjes = array_sum(array_column($resultados, 'veces_canjeada'));
        $totalPuntos = array_sum(array_column($resultados, 'total_puntos_gastados'));

        return view('reportes.recompensas', [
            'reporte' => $resultados,
            'totalCanjes' => $totalCanjes,
            'totalPuntos' => $totalPuntos,
            'fechaInicio' => $inicio,
            'fechaFin' => $fin,
        ]);
    }

    public function puntosPorMaterial(Request $request)
    {
        [$inicio, $fin] = $this->getFechaRango($request);

        $resultados = DB::select('EXEC sp_ReportePuntosPorTipoMaterial ?, ?', [$inicio, $fin]);
        $totalPuntosAsignados = array_sum(array_column($resultados, 'puntos_asignados'));
        $totalPuntosGenerados = array_sum(array_column($resultados, 'puntos_generados'));

        return view('reportes.puntos_material', [
            'reporte' => $resultados,
            'totalPuntosAsignados' => $totalPuntosAsignados,
            'totalPuntosGenerados' => $totalPuntosGenerados,
            'fechaInicio' => $inicio,
            'fechaFin' => $fin,
        ]);
    }

    public function rankingPuntos(Request $request)
    {
        [$inicio, $fin] = $this->getFechaRango($request);

        $resultados = DB::select('EXEC sp_ReportePuntosPorUsuario ?, ?', [$inicio, $fin]);
        $promedioPuntos = count($resultados) > 0
            ? array_sum(array_column($resultados, 'puntos_totales')) / count($resultados)
            : 0;

        return view('reportes.ranking', [
            'reporte' => $resultados,
            'promedioPuntos' => $promedioPuntos,
            'fechaInicio' => $inicio,
            'fechaFin' => $fin,
        ]);
    }

    public function tiposRecompensas(Request $request)
    {
        [$inicio, $fin] = $this->getFechaRango($request);

        $resultados = DB::select('EXEC sp_ReporteTiposRecompensasCanjeadas ?, ?', [$inicio, $fin]);
        $totalCanjes = array_sum(array_column($resultados, 'numero_canjes'));
        $totalPuntosCanjeados = array_sum(array_column($resultados, 'puntos_canjeados'));

        return view('reportes.tipos_recompensas', [
            'reporte' => $resultados,
            'totalCanjes' => $totalCanjes,
            'totalPuntosCanjeados' => $totalPuntosCanjeados,
            'fechaInicio' => $inicio,
            'fechaFin' => $fin,
        ]);
    }

    public function nuevosRegistros()
    {
        $resultados = DB::select('EXEC sp_ReporteNuevosRegistrosReciclaje');

        return view('reportes.nuevos_registros', [
            'reporte' => $resultados
        ]);
    }

    private function getFechaRango(Request $request)
    {
        $inicio = $request->input('fecha_inicio');
        $fin = $request->input('fecha_fin');

        $fechaInicio = $this->esFechaValida($inicio) ? $inicio : null;
        $fechaFin = $this->esFechaValida($fin) ? $fin : null;

        return [$fechaInicio, $fechaFin];
    }

    private function esFechaValida($fecha)
    {
        return $fecha && preg_match('/^\d{4}-\d{2}-\d{2}$/', $fecha);
    }

    public function impactoPorPunto(Request $request)
    {
        $id_punto = $request->input('id_punto');

        // Obtener todos los puntos para llenar el select
        $puntos = DB::table('PUNTO_RECICLAJE')->select('id_punto', 'nombre_punto')->get();

        $reporte = [];

        if ($id_punto) {
            // Aquí llamas a tu procedimiento almacenado
            $reporte = DB::select('EXEC sp_reporte_ambiental_punto ?', [$id_punto]);
        }

        return view('reportes.impacto_punto', [
            'puntos' => $puntos,
            'reporte' => $reporte,
        ]);
    }

    public function reporteMensual()
    {
        $reporteMensual = DB::select('EXEC sp_reporte_mensual');

        $labelsReporteMensual = [];
        $dataKgReciclados = [];
        $dataPuntosGenerados = [];
        foreach ($reporteMensual as $item) {
            $labelsReporteMensual[] = $item->mes;
            $dataKgReciclados[] = $item->kg_reciclados;
            $dataPuntosGenerados[] = $item->puntos_generados;
        }

        return view('reportes.reporte_mensual', [
            'labelsReporteMensual' => $labelsReporteMensual,
            'dataKgReciclados' => $dataKgReciclados,
            'dataPuntosGenerados' => $dataPuntosGenerados,
        ]);
    }

    public function reporteMaterialesImpacto()
    {
        $topMateriales = DB::select('EXEC sp_reporte_materiales_mas_reciclados');
        $impactoMaterial = DB::select('EXEC sp_reporte_ambiental_material');

        return view('reportes.materiales_impacto', [
            'topMateriales' => $topMateriales,
            'impactoMaterial' => $impactoMaterial,
        ]);
    }

    public function materialesImpacto()
    {
        $materialesMasReciclados = DB::select('EXEC sp_reporte_materiales_mas_reciclados');
        $impactoMaterial = DB::select('EXEC sp_reporte_ambiental_material');

        return view('reportes.materiales_impacto', [
            'materialesMasReciclados' => $materialesMasReciclados,
            'impactoMaterial' => $impactoMaterial,
        ]);
    }

    public function listaResumenUsuarios()
    {
        $usuarios = DB::select('EXEC sp_reporte_resumen_usuarios');
        return view('reportes.lista_usuarios', compact('usuarios'));
    }

    public function impactoPorMaterial($id)
    {
        $resultados = DB::select('EXEC sp_reporte_impacto_usuario_materiales ?', [$id]);
        return view('reportes.grafico_usuario', compact('resultados'));
    }
}
