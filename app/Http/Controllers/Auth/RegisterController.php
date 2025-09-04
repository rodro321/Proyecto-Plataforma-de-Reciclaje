<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class RegisterController extends Controller
{
    /**
     * Muestra el formulario de registro
     */
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    /**
     * Procesa el registro
     */
    public function register(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:100',
            'correo' => 'required|email|unique:USUARIO,correo',
            'contrasenia' => 'required|min:6|confirmed',
            'direccion' => 'nullable|string',
            'telefono' => 'nullable|numeric'
        ]);

        try {
            DB::beginTransaction();

            // Registrar usuario con rol por defecto (2 = usuario normal)
            $result = DB::select(
                "EXEC sp_registro_usuario ?, ?, ?, ?, ?, ?", 
                [
                    $request->nombre,
                    $request->correo,
                    Hash::make($request->contrasenia),
                    $request->direccion,
                    $request->telefono,
                    0 // puntos iniciales
                ]
            );

            if (empty($result)) {
                throw new \Exception("El procedimiento no retornó resultados");
            }

            $idUsuario = $result[0]->id_usuario;

            if ($idUsuario <= 0) {
                throw new \Exception("Error al registrar usuario");
            }

            // Asignar rol de usuario normal (ID 1)
            DB::statement(
                "EXEC sp_asignar_rol_usuario @id_usuario = ?, @id_rol = ?",
                [$idUsuario, 1] // Rol 1 = usuario normal
            );

            DB::commit();

            return redirect()->route('login')
                ->with('success', '¡Registro exitoso! Por favor inicia sesión.');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Error en registro: " . $e->getMessage());
            return back()->with('error', 'Error al registrarse: ' . $e->getMessage())
                        ->withInput();
        }
    }
}