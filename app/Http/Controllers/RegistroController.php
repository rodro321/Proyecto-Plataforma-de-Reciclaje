<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class RegistroController extends Controller
{
    public function create()
    {
        $puntos = DB::table('PUNTO_RECICLAJE')->get();
        return view('materiales.registro', compact('puntos'))->with('materiales', []);
    }

    public function obtenerMaterialesPorPunto($id)
    {
        $materiales = DB::table('TIPO_MATERIAL as tm')
            ->join('MATERIAL_ACEPTADO as ma', 'tm.id_tipo_material', '=', 'ma.id_material')
            ->where('ma.id_punto', $id)
            ->select('tm.id_tipo_material', 'tm.nombre_tipo_material')
            ->get();

        return response()->json($materiales);
    }


    public function store(Request $request)
{
    $request->validate([
        'id_punto' => 'required|integer',
        'nombre' => 'required|string|max:100',
        'tipo_material' => 'required|integer',
        'peso' => 'required|numeric|min:0.01',
    ]);

    $id_usuario = Auth::user()->id_usuario;
    $id_punto = $request->input('id_punto');
    $nombre = $request->input('nombre');
    $tipo_material = $request->input('tipo_material');
    $peso = $request->input('peso');

    try {
        $sql = "
            DECLARE @resultado INT;
            EXEC sp_registro_material
                @id_usuario = ?,
                @id_punto = ?,
                @nombre = ?,
                @tipo_material = ?,
                @peso = ?,
                @resultado = @resultado OUTPUT;
            SELECT @resultado as resultado;
        ";

        $result = DB::select($sql, [
            $id_usuario,
            $id_punto,
            $nombre,
            $tipo_material,
            $peso
        ]);

        $resultado = $result[0]->resultado ?? 0;

        if ($resultado == 1) {
            return back()->with('success', 'Material registrado correctamente.');
        } elseif ($resultado == 2) {
            return back()->with('error', 'Material no aceptado.');
        } else {
            return back()->with('error', 'Error desconocido al realizar el registro.');
        }
    } catch (\Exception $e) {
        return back()->with('error', 'Error en el registro: ' . $e->getMessage())->withInput();
    }
}

}
