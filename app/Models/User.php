<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Support\Facades\Hash;

class User extends Authenticatable
{
    protected $connection = 'sqlsrv';  // conexion a SQL Server
    protected $table = 'USUARIO';      // nombre de la tabla en SQL
    protected $primaryKey = 'id_usuario'; // clave primaria
    public $timestamps = false;        // desactiva timestamps

    // Campos rellenables
    protected $fillable = [
        'nombre', 
        'correo',
        'contrasenia',
        'direccion',
        'telefono',
        'puntos'
    ];

    // campos ocultos
    protected $hidden = [
        'contrasenia',
        'remember_token',
    ];

    // relacion muchos a muchos con roles
    public function roles()
    {
        return $this->belongsToMany(
            Rol::class,       // Modelo relacionado
            'USUARIO_ROL',    // tabla de union
            'id_usuario',     // FK en tabla de union para este modelo
            'id_rol'          // FK en tabla de union para el modelo relacionado
        );
    }

    // verificar si usuario tiene un rol específico
    public function hasRole($roleName) {
    return $this->roles()
        ->whereRaw('LOWER(rol_nombre) = LOWER(?)', [$roleName]) 
        ->exists();
}

    //   contraseña personalizada
    public function getAuthPassword()
    {
        return $this->contrasenia;
    }

    // metodo para nombre de campo de remember token (opcional)
    public function getRememberTokenName()
    {
        return 'remember_token'; 
    }
    //   metodo para especificar el campo de email
public function getEmailForPasswordReset()
{
    return $this->correo;
}

// este para autenticacion
public function getAuthIdentifierName()
{
    return 'correo';
}
}