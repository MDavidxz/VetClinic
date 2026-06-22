@extends('layouts.app')

@section('titulo', 'Agendar Cita')

@section('contenido')
    <h1 style="color: #1e293b;">Agendar Nueva Cita</h1>
    
    <div style="background: white; padding: 30px; border-radius: 15px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); max-width: 500px;">
        <form method="POST" action="/citas/guardar" style="display: flex; flex-direction: column; gap: 15px;">
            @csrf
            
            <label style="font-weight: bold; color: #64748b;">Seleccionar Mascota:</label>
            <select name="paciente_id" required style="padding: 10px; border-radius: 5px; border: 1px solid #cbd5e1;">
                <option value="">-- Elige un paciente --</option>
                @foreach($mascotas as $mascota)
                    <option value="{{ $mascota->id }}">{{ $mascota->nombre_mascota }} ({{ $mascota->especie }})</option>
                @endforeach
            </select>

            <label style="font-weight: bold; color: #64748b;">Fecha y Hora:</label>
            <input type="datetime-local" name="fecha_hora" required style="padding: 10px; border-radius: 5px; border: 1px solid #cbd5e1;">

            <label style="font-weight: bold; color: #64748b;">Motivo de la consulta:</label>
            <input type="text" name="motivo" placeholder="Ej: Vacunación anual" required style="padding: 10px; border-radius: 5px; border: 1px solid #cbd5e1;">

            <button type="submit" style="background-color: #10b981; color: white; padding: 12px; border: none; border-radius: 8px; font-weight: bold; cursor: pointer; margin-top: 10px;">
                Guardar Cita
            </button>
        </form>
    </div>
@endsection
