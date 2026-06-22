<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cita extends Model
{
    // Asegurate de que esta línea esté bien indentada (con espacios antes)
    protected $fillable = ['mascota_id', 'fecha', 'hora', 'motivo', 'estado'];

    public function mascota() 
    {
        return $this->belongsTo(Mascota::class);
    }
}
