<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class UsuarioController extends Controller
{
    public function index()
    {
        // Llamar al SP para listar usuarios
        $usuarios = DB::select('EXEC sp_listar_usuarios');
        return view('admin.usuarios.index', compact('usuarios'));
    }

    public function create()
    {
        $roles = DB::select('EXEC sp_listar_roles');
        return view('admin.usuarios.create', compact('roles'));
    }

    public function store(Request $request)
{
    $request->validate([
        'nombre' => 'required|string|max:100',
        'correo' => 'required|email|unique:USUARIO,correo',
        'contrasenia' => 'required|min:6',
        'roles' => 'required|array|min:1',
        'telefono' => 'nullable|numeric'
    ]);

    try {
        DB::beginTransaction();

        // 1. Registrar usuario
        $result = DB::select(
            "EXEC sp_registro_usuario ?, ?, ?, ?, ?, ?", 
            [
                $request->nombre,
                $request->correo,
                Hash::make($request->contrasenia),
                $request->direccion,
                $request->telefono,
                0 // puntos
            ]
        );

        // Corrección aplicada aquí (paréntesis completo)
        if (empty($result)) {
            throw new \Exception("El procedimiento no retornó resultados");
        }

        $idUsuario = $result[0]->id_usuario;

        if ($idUsuario <= 0) {
            throw new \Exception("Error al registrar usuario en la base de datos");
        }

        // 2. Asignar roles
        foreach ($request->roles as $idRol) {
            DB::statement(
                "EXEC sp_asignar_rol_usuario @id_usuario = ?, @id_rol = ?",
                [$idUsuario, (int)$idRol]
            );
        }

        DB::commit();

        return redirect()->route('admin.usuarios.index')
            ->with('success', '¡Usuario registrado correctamente!');

    } catch (\Exception $e) {
        DB::rollBack();
        Log::error("Error en store: " . $e->getMessage());
        return back()->with('error', 'Error al registrar: ' . $e->getMessage())
                    ->withInput();
    }
}
    public function update(Request $request, $id)
    {
        Log::info("Iniciando actualización para usuario ID: $id", $request->all());
        
        $request->validate([
            'nombre' => 'required|string|max:100',
            'correo' => 'required|email|unique:USUARIO,correo,' . $id . ',id_usuario',
            'direccion' => 'nullable|string',
            'telefono' => 'nullable|numeric',
            'roles' => 'required|array'
        ]);

        try {
            DB::beginTransaction();

            // Usar parámetros nombrados explícitamente
            $sql = "EXEC sp_actualizar_usuario 
                @id_usuario = ?, 
                @nombre = ?, 
                @correo = ?, 
                @direccion = ?, 
                @telefono = ?";
            
            DB::statement($sql, [
                $id,
                $request->nombre,
                $request->correo,
                $request->direccion ?? null,
                $request->telefono ?? null
            ]);
            Log::info("SP sp_actualizar_usuario ejecutado");

            // 2. Actualizar roles
            DB::statement('EXEC sp_eliminar_roles_usuario @id_usuario = ?', [$id]);
            Log::info("Roles eliminados");

            foreach ($request->roles as $idRol) {
                DB::insert('EXEC sp_asignar_rol_usuario @id_usuario = ?, @id_rol = ?', [$id, $idRol]);
                Log::info("Rol asignado: $idRol");
            }

            DB::commit();
            Log::info("Transacción completada");

            return redirect()->route('admin.usuarios.index')
                ->with('success', 'Usuario actualizado correctamente');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Error en actualización: " . $e->getMessage());
            return back()->with('error', 'Error al actualizar: ' . $e->getMessage())
                        ->withInput();
        }
    }

        public function destroy($id)
    {
        try {
            DB::statement('EXEC sp_eliminar_usuario ?', [$id]);
            return redirect()->route('admin.usuarios.index')
                ->with('success', 'Usuario eliminado!');
        } catch (\Exception $e) {
            return back()->with('error', 'Error al eliminar: ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        try {
            Log::debug("Cargando datos para editar usuario ID: $id");

            $usuario = DB::select('EXEC sp_datos_usuario ?', [$id]);

            if (empty($usuario)) {
                Log::error("Usuario con ID $id no encontrado");
                return redirect()->route('admin.usuarios.index')->with('error', 'Usuario no encontrado');
            }

            $usuario = $usuario[0];

            $usuario->direccion = $usuario->direccion ?? '';
            $usuario->telefono = $usuario->telefono ?? '';

            $roles = DB::select('EXEC sp_listar_roles');
            $rolesAsignados = DB::select('EXEC sp_roles_usuario ?', [$id]);
            $rolesAsignadosIds = collect($rolesAsignados)->pluck('id_rol')->toArray();

            return view('admin.usuarios.edit', [
                'usuario' => $usuario,
                'roles' => $roles,
                'rolesAsignados' => $rolesAsignadosIds
            ]);

        } catch (\Exception $e) {
            Log::error("Error en el método edit: " . $e->getMessage());
            return redirect()->route('admin.usuarios.index')
                ->with('error', 'Error al cargar el formulario de edición: ' . $e->getMessage());
        }
    }
    public function estadisticas()
    {
        $id_usuario = Auth::user()?->id_usuario;

        if (!$id_usuario) {
            return redirect()->route('home')->with('error', 'No estás autenticado.');
        }

        $usuario = DB::select('EXEC sp_datos_usuario ?', [$id_usuario]);
        if (empty($usuario)) {
            return redirect()->back()->with('error', 'No se encontró el usuario.');
        }
        $usuario = $usuario[0];

        $reciclajes = DB::select('EXEC sp_datos_reciclaje_usuario ?', [$id_usuario]);
        $canjes = DB::select('EXEC sp_datos_usuario_canje ?', [$id_usuario]);
        $impacto = DB::select('EXEC sp_reporte_impacto_usuario ?', [$id_usuario]);
        $materiales = DB::select('EXEC sp_reporte_material_usuario ?', [$id_usuario]);

        return view('usuarios.estadisticas', compact('usuario', 'reciclajes', 'canjes', 'impacto', 'materiales'));
    }
}
