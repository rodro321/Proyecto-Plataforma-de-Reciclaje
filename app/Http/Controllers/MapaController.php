<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class MapaController extends Controller
{
    public function index()
    {
        // Obtener materiales aceptados agrupados por punto
        $materialesRaw = DB::table('MATERIAL_ACEPTADO as ma')
            ->join('TIPO_MATERIAL as tm', 'ma.id_material', '=', 'tm.id_tipo_material')
            ->select('ma.id_punto', 'tm.nombre_tipo_material')
            ->get();

        // Agrupar materiales por id_punto en un arreglo
        $materialesPorPunto = [];
        foreach ($materialesRaw as $row) {
            $materialesPorPunto[$row->id_punto][] = $row->nombre_tipo_material;
        }

        // Obtener puntos de reciclaje y agregar formatos
        $puntos = DB::table('PUNTO_RECICLAJE')->get()->map(function ($p) use ($materialesPorPunto) {
            $p->hora_abierto = substr($p->hora_abierto, 0, 5);
            $p->hora_cerrado = substr($p->hora_cerrado, 0, 5);
            $p->latitud = (float) $p->latitud;
            $p->longitud = (float) $p->longitud;

            // Convertir a array
            $arrayP = (array) $p;

            // Asignar materiales, si no tiene se asigna arreglo vacío
            $arrayP['materiales'] = $materialesPorPunto[$p->id_punto] ?? [];

            return $arrayP;
        })->toArray(); // Convertir toda la colección a array plano

        // Enviar datos a la vista
        return view('mapa', ['puntos' => $puntos]);
    }
}
