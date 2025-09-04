<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LoginController extends Controller
{
    use AuthenticatesUsers;

    protected $redirectTo = '/home';

    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        $this->middleware('auth')->only('logout');
    }

    // Especifica que usamos 'correo' en lugar de 'email'
    public function username()
    {
        return 'correo';
    }

    // Método para validar el login (sobreescribe el del trait)
    protected function validateLogin(Request $request)
    {
        $request->validate([
            $this->username() => 'required|string',  // Usa el campo 'correo'
            'password' => 'required|string',
        ]);
    }

    // Método para obtener las credenciales (opcional)
    protected function credentials(Request $request)
    {
        return [
            'correo' => $request->{$this->username()},
            'password' => $request->password,
        ];
    }

    // Registro en bitácora al login exitoso
    protected function authenticated(Request $request, $user)
    {
        DB::statement('EXEC sp_registrar_intentoLogin @correo = ?, @exitoso = ?', [
            $request->correo,
            1 // Éxito
        ]);
    }


    // Registro en bitácora al login fallido
    protected function sendFailedLoginResponse(Request $request)
    {
        DB::statement('EXEC sp_registrar_intentoLogin @correo = ?, @exitoso = ?', [
            $request->correo,
            0 // Fallo
        ]);

        throw \Illuminate\Validation\ValidationException::withMessages([
            $this->username() => [trans('auth.failed')],
        ]);
    }
}
