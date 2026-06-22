<?php

namespace App\Http\Controllers;

use App\Models\Cita;
use App\Models\Cliente;
use Illuminate\Http\Request;

class CitaController extends Controller
{
    public function index()
    {
        $totalPacientes = Cliente::count();
        $citasHoy = Cita::whereDate('fecha', now()->toDateString())->count();
        
        $citasDelDia = Cita::whereDate('fecha', now()->toDateString())
                           ->with('mascota.cliente') 
                           ->get();

        return view('dashboard', compact('totalPacientes', 'citasHoy', 'citasDelDia'));
    }
}
