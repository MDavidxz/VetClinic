<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        
        \App\Models\Cita::truncate();
        \App\Models\Mascota::truncate();
        \App\Models\Cliente::truncate();
        
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $cliente = \App\Models\Cliente::create([
            'nombre_completo' => 'Juan Pérez',
            'telefono' => '77712345',
            'email' => 'juan.perez@email.com'
        ]);

        $mascota = \App\Models\Mascota::create([
            'cliente_id' => $cliente->id,
            'nombre' => 'Max',
            'especie' => 'Perro',
            'raza' => 'Golden Retriever'
        ]);

        \App\Models\Cita::create([
            'mascota_id' => $mascota->id,
            'fecha' => now()->toDateString(),
            'hora' => '09:00:00',
            'motivo' => 'Vacunación anual'
        ]);
    }
}