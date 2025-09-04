<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Descuento extends Model
{
    protected $table = 'DESCUENTOS'; // Nombre correcto de la tabla

    protected $primaryKey = 'id_descuentos';

    public $timestamps = false;

    protected $fillable = [
        'id_recompensa',
        'cantidad_descuento',
        'fecha_inicio_descuento',
        'fecha_final_descuento',
    ];

    public function recompensa()
    {
        return $this->belongsTo(Recompensa::class, 'id_recompensa');
    }
}
