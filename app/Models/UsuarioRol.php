<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class UsuarioRol extends Model {
    protected $connection = 'sqlsrv';
    protected $table = 'USUARIO_ROL';
    public $timestamps = false;
}