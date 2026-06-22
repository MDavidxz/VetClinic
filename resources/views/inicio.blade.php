@extends('layouts.app')

@section('titulo', 'Inicio')

@section('contenido')
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
        <div>
            <h1 style="margin: 0; color: #1e293b;">Inicio</h1>
            <p style="color: #64748b;">Bienvenido al panel de gestión</p>
        </div>
        <a href="/citas/nueva" style="text-decoration: none;">
    <button style="background-color: #0ea5e9; color: white; border: none; padding: 10px 20px; border-radius: 8px; font-weight: bold; cursor: pointer;">
        + Nueva Cita
    </button>
</a>
    </div>

    <div style="display: flex; gap: 20px; margin-bottom: 30px;">
        <div style="background: white; padding: 20px; border-radius: 10px; width: 50%; box-shadow: 0 4px 6px rgba(0,0,0,0.05);">
            <p style="color: #64748b; font-weight: bold; font-size: 12px;">CITAS PARA HOY</p>
            <h2 style="color: #0ea5e9; font-size: 36px; margin: 10px 0 0 0;">5</h2>
        </div>
        <div style="background: white; padding: 20px; border-radius: 10px; width: 50%; box-shadow: 0 4px 6px rgba(0,0,0,0.05);">
            <p style="color: #64748b; font-weight: bold; font-size: 12px;">PACIENTES REGISTRADOS</p>
            <h2 style="color: #10b981; font-size: 36px; margin: 10px 0 0 0;">142</h2>
        </div>
    </div>
@endsection