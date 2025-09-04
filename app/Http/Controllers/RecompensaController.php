<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

use Illuminate\Http\Request;
use App\Models\Recompensa;

class RecompensaController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function canje()
    {
        $recompensas = Recompensa::all();
        return view('recompensas.canje', compact('recompensas'));
    }


    public function canjear($id_recompensa)
    {
        $correo = Auth::user()->correo;

        $usuario = DB::table('USUARIO')->where('correo', $correo)->first();

        if (!$usuario) {
            return back()->with('error', 'Usuario no encontrado.');
        }

        $id_usuario = $usuario->id_usuario;

        // Ejecutar el procedimiento almacenado con OUTPUT y capturar el resultado
        $result = DB::select(
            'DECLARE @resultado INT;
                          EXEC sp_canje_recompensas ?, ?, @resultado OUTPUT;
                          SELECT @resultado as resultado;',
            [$id_usuario, $id_recompensa]
        );

        $resultado = $result[0]->resultado ?? 0;

        if ($resultado == 1) {
            return redirect()->route('recompensas.canje')->with('success', 'Canje realizado exitosamente.');
        } elseif ($resultado == 2) {
            return back()->with('error', 'No tienes suficientes puntos para este canje.');
        } elseif ($resultado == 3) {
            return back()->with('error', 'Usuario o recompensa inválido.');
        } elseif ($resultado == 4) {
            return back()->with('error', 'No hay stock disponible para esta recompensa.');
        } else {
            return back()->with('error', 'Error desconocido al realizar el canje.');
        }
    }



    public function index()
    {
        $recompensas = DB::table('RECOMPENSA as r')
            ->select(
                'r.id_recompensa',
                'r.nombre',
                'r.descripcion',
                'r.costo_puntos',
                'r.stock',
                'r.fecha_expiracion',
                DB::raw("CASE
            WHEN EXISTS (SELECT 1 FROM DONACIONES d WHERE d.id_recompensa = r.id_recompensa) THEN 'donacion'
            WHEN EXISTS (SELECT 1 FROM DESCUENTOS ds WHERE ds.id_recompensa = r.id_recompensa) THEN 'descuento'
            ELSE 'ninguno'
        END as tipo_recompensa")
            )
            ->get();


        return view('recompensas.index', compact('recompensas'));
    }


    // Muestra el formulario para crear una nueva recompensa
    public function create()
    {
        return view('recompensas.create', ['tipo' => 'ninguno']);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:100',
            'descripcion' => 'required|string',
            'costo_puntos' => 'required|integer',
            'fecha_expiracion' => 'required|date',
            'stock' => 'required|integer|min:0',
            'tipo' => 'required|in:ninguno,donacion,descuento',
            'nombre_organizacion' => 'required_if:tipo,donacion|string|max:100',
            'cantidad_descuento' => 'required_if:tipo,descuento|integer|min:1',
            'fecha_inicio_descuento' => 'required_if:tipo,descuento|date',
            'fecha_final_descuento' => 'required_if:tipo,descuento|date|after_or_equal:fecha_inicio_descuento',
        ]);

        // Ejecutar SP con stock incluido
        $result = DB::select('EXEC sp_añadir_recompensa ?, ?, ?, ?, ?', [
            $request->nombre,
            $request->descripcion,
            $request->costo_puntos,
            $request->fecha_expiracion,
            $request->stock,
        ]);

        $idRecompensa = $result[0]->id_recompensa ?? null;

        if (!$idRecompensa) {
            return back()->withErrors(['message' => 'No se pudo insertar la recompensa']);
        }

        // Según tipo, insertar en tabla relacionada
        if ($request->tipo == 'donacion') {
            DB::table('DONACIONES')->insert([
                'id_recompensa' => $idRecompensa,
                'nombre_organizacion' => $request->nombre_organizacion,
                // Agrega otros campos que tenga la tabla
            ]);
        } elseif ($request->tipo == 'descuento') {
            DB::table('DESCUENTOS')->insert([
                'id_recompensa' => $idRecompensa,
                'cantidad_descuento' => $request->cantidad_descuento,
                'fecha_inicio_descuento' => $request->fecha_inicio_descuento,
                'fecha_final_descuento' => $request->fecha_final_descuento,
                // Otros campos si tienes
            ]);
        }

        return redirect()->route('admin.recompensas.index')->with('success', 'Recompensa creada correctamente.');
    }






    // Muestra el formulario de edición
    public function edit($id)
    {
        $recompensa = Recompensa::findOrFail($id);

        // Obtener el tipo y relación (puede venir de otra tabla, ajustar según tu DB)
        // Ejemplo simple, asumiendo que hay relación donacion o descuento:
        $tipo = 'ninguno';
        $relacion = null;

        // Suponiendo que tienes relaciones en el modelo para donacion y descuento:
        if ($recompensa->donacion) {
            $tipo = 'donacion';
            $relacion = $recompensa->donacion;
        } elseif ($recompensa->descuento) {
            $tipo = 'descuento';
            $relacion = $recompensa->descuento;
        }

        return view('recompensas.edit', compact('recompensa', 'tipo', 'relacion'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nombre' => 'required|string|max:100',
            'descripcion' => 'required|string',
            'costo_puntos' => 'required|integer|min:0',
            'fecha_expiracion' => 'required|date',
            'stock' => 'required|integer|min:0',  // <-- Añadido stock
            'tipo' => 'required|in:ninguno,donacion,descuento',
            'nombre_organizacion' => 'required_if:tipo,donacion|string|max:100',
            'cantidad_descuento' => 'required_if:tipo,descuento|integer|min:1',
            'fecha_inicio_descuento' => 'required_if:tipo,descuento|date',
            'fecha_final_descuento' => 'required_if:tipo,descuento|date|after_or_equal:fecha_inicio_descuento',
        ]);

        // Actualizar la recompensa básica, incluyendo stock
        DB::table('RECOMPENSA')->where('id_recompensa', $id)->update([
            'nombre' => $request->nombre,
            'descripcion' => $request->descripcion,
            'costo_puntos' => $request->costo_puntos,
            'fecha_expiracion' => $request->fecha_expiracion,
            'stock' => $request->stock,  // <-- Aquí actualizamos stock
        ]);

        // Actualizar tablas relacionadas según tipo
        if ($request->tipo == 'donacion') {
            $existe = DB::table('DONACIONES')->where('id_recompensa', $id)->exists();

            if ($existe) {
                DB::table('DONACIONES')->where('id_recompensa', $id)->update([
                    'nombre_organizacion' => $request->nombre_organizacion,
                ]);
            } else {
                DB::table('DONACIONES')->insert([
                    'id_recompensa' => $id,
                    'nombre_organizacion' => $request->nombre_organizacion,
                ]);
            }

            // Eliminar descuentos si existen
            DB::table('DESCUENTOS')->where('id_recompensa', $id)->delete();
        } elseif ($request->tipo == 'descuento') {
            $existe = DB::table('DESCUENTOS')->where('id_recompensa', $id)->exists();

            if ($existe) {
                DB::table('DESCUENTOS')->where('id_recompensa', $id)->update([
                    'cantidad_descuento' => $request->cantidad_descuento,
                    'fecha_inicio_descuento' => $request->fecha_inicio_descuento,
                    'fecha_final_descuento' => $request->fecha_final_descuento,
                ]);
            } else {
                DB::table('DESCUENTOS')->insert([
                    'id_recompensa' => $id,
                    'cantidad_descuento' => $request->cantidad_descuento,
                    'fecha_inicio_descuento' => $request->fecha_inicio_descuento,
                    'fecha_final_descuento' => $request->fecha_final_descuento,
                ]);
            }

            // Eliminar donaciones si existen
            DB::table('DONACIONES')->where('id_recompensa', $id)->delete();
        } else {
            // Si es tipo "ninguno", eliminar ambas tablas relacionadas
            DB::table('DONACIONES')->where('id_recompensa', $id)->delete();
            DB::table('DESCUENTOS')->where('id_recompensa', $id)->delete();
        }

        return redirect()->route('admin.recompensas.index')->with('success', 'Recompensa actualizada correctamente.');
    }


    // Elimina una recompensa
    public function destroy($id)
    {
        $result = DB::select('
        DECLARE @resultado INT;
        EXEC sp_eliminar_recompensa ?, @resultado OUTPUT;
        SELECT @resultado AS resultado;
            ', [$id]);

        $resultado = $result[0]->resultado ?? 0;


        if ($resultado == 1) {
            return redirect()->route('admin.recompensas.index')->with('success', 'Recompensa eliminada correctamente.');
        } else {
            return back()->withErrors(['error' => 'No se pudo eliminar la recompensa.']);
        }
    }
}
