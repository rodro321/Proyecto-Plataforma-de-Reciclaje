<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PuntoReciclajeController extends Controller
{
    public function index()
    {
        try {
            $puntos = DB::table('PUNTO_RECICLAJE')
                ->select('*')
                ->get()
                ->map(function($punto) {
                    $punto->materiales = DB::table('MATERIAL_ACEPTADO')
                        ->join('TIPO_MATERIAL', 'MATERIAL_ACEPTADO.id_material', '=', 'TIPO_MATERIAL.id_tipo_material')
                        ->where('MATERIAL_ACEPTADO.id_punto', $punto->id_punto)
                        ->pluck('nombre_tipo_material')
                        ->toArray();

                    $punto->latitud = (float)$punto->latitud;
                    $punto->longitud = (float)$punto->longitud;

                    return $punto;
                });

            return view('admin.puntos.index', compact('puntos'));
        } catch (\Exception $e) {
            return back()->withError("Error al cargar puntos: " . $e->getMessage());
        }
    }

    public function create()
    {
        $materiales = DB::table('TIPO_MATERIAL')->get();
        return view('admin.puntos.create', compact('materiales'));
    }

    public function store(Request $request)
{
    $validated = $request->validate([
        'nombre_punto' => 'required|string|max:100',
        'direccion' => 'required|string|max:100',
        'latitud' => 'required|numeric|between:-90,90',
        'longitud' => 'required|numeric|between:-180,180',
        'hora_abierto' => 'required|date_format:H:i',
        'hora_cerrado' => 'required|date_format:H:i|after:hora_abierto',
        'materiales' => 'required|array|min:1',
        'materiales.*' => 'exists:TIPO_MATERIAL,id_tipo_material'
    ]);

    try {
        DB::beginTransaction();

        // Insertar punto de reciclaje SIN los timestamps
        $id_punto = DB::table('PUNTO_RECICLAJE')->insertGetId([
            'nombre_punto' => $validated['nombre_punto'],
            'direccion' => $validated['direccion'],
            'latitud' => (float)$validated['latitud'],
            'longitud' => (float)$validated['longitud'],
            'hora_abierto' => $validated['hora_abierto'],
            'hora_cerrado' => $validated['hora_cerrado']
            // Eliminamos created_at y updated_at
        ]);

        // Insertar materiales aceptados (versión optimizada)
        $materialesData = array_map(function($material_id) use ($id_punto) {
            return [
                'id_punto' => $id_punto,
                'id_material' => $material_id
            ];
        }, $validated['materiales']);

        DB::table('MATERIAL_ACEPTADO')->insert($materialesData);

        DB::commit();

        return redirect()->route('admin.puntos.index')
               ->with('success', 'Punto creado exitosamente');

    } catch (\Exception $e) {
        DB::rollBack();
        Log::error('Error al crear punto: ' . $e->getMessage(), [
            'exception' => $e,
            'request' => $request->all()
        ]);

        return back()
               ->withInput()
               ->with('error', 'Error al crear punto: ' . $e->getMessage());
    }
}

    public function edit($id)
    {
        $punto = DB::table('PUNTO_RECICLAJE')->where('id_punto', $id)->first();
        $materiales = DB::table('TIPO_MATERIAL')->get();
        $materialesSeleccionados = DB::table('MATERIAL_ACEPTADO')
            ->where('id_punto', $id)
            ->pluck('id_material')
            ->toArray();

        return view('admin.puntos.edit', compact('punto', 'materiales', 'materialesSeleccionados'));
    }

   public function update(Request $request, $id)
{
    $request->validate([
        'nombre_punto' => 'required|string|max:100',
        'direccion' => 'required|string|max:100',
        'latitud' => 'nullable|numeric',
        'longitud' => 'nullable|numeric',
        'hora_abierto' => 'nullable|date_format:H:i',
        'hora_cerrado' => 'nullable|date_format:H:i',
        'materiales' => 'required|array'
    ]);

    try {
        DB::beginTransaction();

        // Actualización del punto (código existente)
        $puntoActual = DB::table('PUNTO_RECICLAJE')->where('id_punto', $id)->first();
        $latitud = $request->latitud ?? $puntoActual->latitud;
        $longitud = $request->longitud ?? $puntoActual->longitud;
        $horaAbierto = $request->hora_abierto ?: $puntoActual->hora_abierto;
        $horaCerrado = $request->hora_cerrado ?: $puntoActual->hora_cerrado;

        $resultado = DB::select(
            "EXEC sp_actualizar_punto_reciclaje ?, ?, ?, ?, ?, ?, ?",
            [
                $id,
                $request->nombre_punto,
                $request->direccion,
                $latitud,
                $longitud,
                $horaAbierto,
                $horaCerrado
            ]
        );

        if ($resultado[0]->Resultado != 1) {
            throw new \Exception($resultado[0]->Mensaje);
        }

        // Sincronización MEJORADA de materiales
        $materialesActuales = DB::table('MATERIAL_ACEPTADO')
            ->where('id_punto', $id)
            ->pluck('id_material')
            ->map(function ($item) { return (int)$item; })
            ->toArray();

        $materialesNuevos = array_map('intval', $request->materiales);

        Log::debug('Materiales actuales:', $materialesActuales);
        Log::debug('Materiales nuevos:', $materialesNuevos);

        // Eliminar materiales que ya no están
        $aEliminar = array_diff($materialesActuales, $materialesNuevos);
        if (!empty($aEliminar)) {
            DB::table('MATERIAL_ACEPTADO')
                ->where('id_punto', $id)
                ->whereIn('id_material', $aEliminar)
                ->delete();
        }

        // Añadir nuevos materiales (VERSIÓN SIMPLIFICADA)
        foreach ($materialesNuevos as $materialId) {
            DB::table('MATERIAL_ACEPTADO')->updateOrInsert(
                ['id_punto' => $id, 'id_material' => $materialId],
                ['id_punto' => $id, 'id_material' => $materialId]
            );
        }

        DB::commit();
        return redirect()->route('admin.puntos.index')
               ->with('success', 'Punto actualizado exitosamente');

    } catch (\Exception $e) {
        DB::rollBack();
        Log::error('Error al actualizar punto: ' . $e->getMessage());
        return back()->withInput()
               ->with('error', 'Error al actualizar punto: ' . $e->getMessage());
    }
}

    public function destroy($id)
    {
        try {
            DB::beginTransaction();

            // Eliminar materiales aceptados primero
            //DB::table('MATERIAL_ACEPTADO')->where('id_punto', $id)->delete();

            // Eliminar el punto
            //DB::table('PUNTO_RECICLAJE')->where('id_punto', $id)->delete();
            DB::statement('EXEC sp_eliminar_punto_reciclaje ?', [$id]);
            DB::commit();
            return redirect()->route('admin.puntos.index')->with('success', 'Punto eliminado exitosamente');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error al eliminar punto: ' . $e->getMessage());
        }
    }
}
