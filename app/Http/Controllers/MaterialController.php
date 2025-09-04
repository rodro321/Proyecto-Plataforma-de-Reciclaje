<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MaterialController extends Controller
{
    public function index()
    {
        $materiales = DB::table('TIPO_MATERIAL')->get();
        return view('admin.materiales.index', compact('materiales'));
    }

    public function create()
    {
        return view('admin.materiales.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre_tipo_material' => 'required|string|max:100|unique:TIPO_MATERIAL,nombre_tipo_material',
            'puntos_kg' => 'required|integer|min:0',
            'factor_ambiental' => 'required|numeric|min:0'
        ]);

        try {
            DB::table('TIPO_MATERIAL')->insert([
                'nombre_tipo_material' => $request->nombre_tipo_material,
                'puntos_kg' => $request->puntos_kg,
                'factor_ambiental' => $request->factor_ambiental
            ]);

            return redirect()->route('admin.materiales.index')
                   ->with('success', 'Material creado exitosamente');
        } catch (\Exception $e) {
            return back()->withInput()
                   ->with('error', 'Error al crear material: ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        $material = DB::table('TIPO_MATERIAL')
                     ->where('id_tipo_material', $id)
                     ->first();

        if (!$material) {
            return back()->with('error', 'Material no encontrado');
        }

        return view('admin.materiales.edit', compact('material'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nombre_tipo_material' => 'required|string|max:100|unique:TIPO_MATERIAL,nombre_tipo_material,'.$id.',id_tipo_material',
            'puntos_kg' => 'required|integer|min:0',
            'factor_ambiental' => 'required|numeric|min:0'
        ]);

        try {
            DB::table('TIPO_MATERIAL')
              ->where('id_tipo_material', $id)
              ->update([
                  'nombre_tipo_material' => $request->nombre_tipo_material,
                  'puntos_kg' => $request->puntos_kg,
                  'factor_ambiental' => $request->factor_ambiental
              ]);

            return redirect()->route('admin.materiales.index')
                   ->with('success', 'Material actualizado exitosamente');
        } catch (\Exception $e) {
            return back()->withInput()
                   ->with('error', 'Error al actualizar material: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            $uso = DB::table('MATERIAL_ACEPTADO')
                    ->where('id_material', $id)
                    ->exists();

            if ($uso) {
                return back()->with('error', 'No se puede eliminar, el material está asignado a puntos de reciclaje');
            }

            DB::table('TIPO_MATERIAL')
              ->where('id_tipo_material', $id)
              ->delete();

            return redirect()->route('admin.materiales.index')
                   ->with('success', 'Material eliminado exitosamente');
        } catch (\Exception $e) {
            return back()->with('error', 'Error al eliminar material: ' . $e->getMessage());
        }
    }
}