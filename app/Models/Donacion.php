<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Donacion extends Model
{
    protected $table = 'DONACIONES'; // Nombre correcto de la tabla

    protected $primaryKey = 'id_donacion';

    public $timestamps = false;

    protected $fillable = [
        'id_recompensa',
        'nombre_organizacion',
    ];

    public function recompensa()
    {
        return $this->belongsTo(Recompensa::class, 'id_recompensa');
    }
}
