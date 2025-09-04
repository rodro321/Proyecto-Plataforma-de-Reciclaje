<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Models\TipoMaterial;

class TipoMaterialController extends Controller
{
    public function index()
    {
        $tipos = DB::select('EXEC sp_listar_tipos_material');
        return view('Tipos_Material.index', compact('tipos'));
    }


    public function create()
    {
        return view('Tipos_Material.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre_tipo_material' => 'required|string|max:100',
            'puntos_kg' => 'required|integer',
            'factor_ambiental' => 'required|numeric',
        ]);

        DB::statement('EXEC sp_añadir_tipo_material ?, ?, ?', [
            $request->nombre_tipo_material,
            $request->puntos_kg,
            $request->factor_ambiental
        ]);

        return redirect()->route('admin.Tipos_Material.index')->with('success', 'Tipo de material creado correctamente.');
    }

    public function edit($id)
    {
        $resultado = DB::select('EXEC sp_obtener_tipo_material ?', [$id]);

        if (empty($resultado)) {
            abort(404);
        }

        $tipo = $resultado[0];
        return view('Tipos_Material.edit', compact('tipo'));
    }


    public function update(Request $request, $id)
    {
        $request->validate([
            'nombre_tipo_material' => 'required|string|max:100',
            'puntos_kg' => 'required|integer',
            'factor_ambiental' => 'required|numeric',
        ]);

        DB::statement('EXEC sp_actualizar_tipo_material ?, ?, ?, ?', [
            $id,
            $request->nombre_tipo_material,
            $request->puntos_kg,
            $request->factor_ambiental
        ]);

        return redirect()->route('admin.Tipos_Material.index')->with('success', 'Tipo de material actualizado.');
    }

    public function destroy($id)
    {
        DB::statement('EXEC sp_eliminar_tipo_material ?', [$id]);
        return redirect()->route('admin.Tipos_Material.index')->with('success', 'Tipo de material eliminado.');
    }
}
