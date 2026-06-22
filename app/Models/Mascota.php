<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mascota extends Model
{
    protected $fillable = ['cliente_id', 'nombre', 'especie', 'raza', 'edad', 'foto'];

    public function cliente() {
        return $this->belongsTo(Cliente::class);
    }
}
