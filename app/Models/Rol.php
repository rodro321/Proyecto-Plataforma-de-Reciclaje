<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rol extends Model
{
    protected $connection = 'sqlsrv';
    protected $table = 'ROL';
    protected $primaryKey = 'id_rol';
    public $timestamps = false;

    protected $fillable = ['rol_nombre'];
}