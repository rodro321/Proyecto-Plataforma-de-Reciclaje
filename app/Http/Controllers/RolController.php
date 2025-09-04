<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RolController extends Controller
{
    //
    public function index()
    {
        $roles = DB::table('ROL')->get();
        return view('admin.roles.index', compact('roles'));
    }

    public function create()
    {
        return view('admin.roles.create');
    }

    public function store(Request $request)
    {
        $request->validate(['rol_nombre' => 'required|string|max:100']);

        DB::statement('EXEC sp_crear_rol ?', [$request->rol_nombre]);

        return redirect()->route('admin.roles.index')->with('success', 'Rol creado correctamente');
    }

    public function edit($id)
    {
        $rol = DB::table('ROL')->where('id_rol', $id)->first();
        $usuarios = DB::table('USUARIO')->get(); // para mostrar usuarios y permitir cambiar su rol
        return view('admin.roles.edit', compact('rol', 'usuarios'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'rol_nombre' => 'required|string|max:100',
            'id_usuario' => 'nullable|integer',
        ]);

        try {
            // Actualizar el nombre del rol
            DB::statement('EXEC sp_actualizar_nombre_rol @id_rol = ?, @nuevo_nombre = ?', [
                $id,
                $request->rol_nombre,
            ]);

            // Si también se envió un usuario, actualizar el rol del usuario
            /**
            if ($request->filled('id_usuario')) {
                DB::statement('EXEC sp_actualizar_rol_usuario ?, ?', [$id, $request->id_usuario]);
            }
            */

            return redirect()->route('admin.roles.index')->with('success', 'Rol actualizado correctamente');
        } catch (\Exception $e) {
            return redirect()->back()->withErrors('Error al actualizar el rol: ' . $e->getMessage());
        }
    }


    public function destroy($id)
    {
        DB::statement('EXEC sp_eliminar_rol ?', [$id]);
        return redirect()->route('admin.roles.index')->with('success', 'Rol eliminado');
    }
}
