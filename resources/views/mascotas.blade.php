@extends('layouts.app')

@section('titulo', 'Mascotas')

@section('contenido')
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
        <div>
            <h1 style="margin: 0; color: #1e293b;">Mascotas</h1>
            <p style="color: #64748b;">Gestión de pacientes registrados</p>
        </div>
        <button style="background-color: #0ea5e9; color: white; border: none; padding: 10px 20px; border-radius: 8px; font-weight: bold; cursor: pointer;">
            + Nueva Mascota
        </button>
    </div>

    <div style="display: flex; flex-wrap: wrap; gap: 20px;">
        
        @foreach($mascotas as $mascota)
            <div style="background: white; border-radius: 15px; width: 250px; overflow: hidden; box-shadow: 0 4px 6px rgba(0,0,0,0.05); text-align: center; border: 1px solid #e2e8f0;">
                
                <div style="background-color: #10b981; color: white; padding: 20px; text-align: right; font-size: 14px;">
                    <p style="margin: 5px 0;"><strong>ESPECIE:</strong> {{ $mascota->especie }}</p>
                    <p style="margin: 5px 0;"><strong>RAZA:</strong> {{ $mascota->raza }}</p>
                    <p style="margin: 5px 0;"><strong>EDAD:</strong> {{ $mascota->edad }} años</p>
                </div>
                
                <div style="padding: 15px;">
                    <h2 style="margin: 0; color: #1e293b; font-size: 24px;">{{ $mascota->nombre_mascota }}</h2>
                </div>

            </div>
        @endforeach

    </div>
@endsection