<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Recompensa extends Model
{
    protected $table = 'RECOMPENSA';

    protected $primaryKey = 'id_recompensa';

    // Opcional si quieres manejar fechas automáticamente, o si tu tabla no tiene timestamps:
    public $timestamps = false;
    // Recompensa.php

    public function donacion()
    {
        return $this->hasOne(Donacion::class, 'id_recompensa');
    }

    public function descuento()
    {
        return $this->hasOne(Descuento::class, 'id_recompensa');
    }
}
