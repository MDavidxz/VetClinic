<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VetClinic - Inicio</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap');
        body { font-family: 'Nunito', sans-serif; background-color: #f0fdfa; }
        .bg-vet { background-color: #13b69d; }
        .text-vet { color: #13b69d; }
        .btn-efecto { transition: all 0.3s ease; }
        .btn-efecto:hover { transform: translateY(-3px); box-shadow: 0 10px 20px -5px rgba(19, 182, 157, 0.5); }
    </style>
</head>
<body class="flex h-screen overflow-hidden">

    <aside class="w-64 bg-white shadow-xl flex flex-col justify-between">
        <div>
            <div class="p-6 flex items-center space-x-3">
                <div class="bg-vet p-2 rounded-full text-white font-bold text-xl">VC</div>
                <h1 class="text-2xl font-extrabold text-slate-800">VetClinic</h1>
            </div>
            <nav class="mt-4 px-4 space-y-2">
                <a href="/dashboard" class="flex items-center px-4 py-3 bg-vet text-white rounded-xl font-bold btn-efecto"><span>🏠 Inicio</span></a>
                <a href="#" class="flex items-center px-4 py-3 text-slate-500 hover:bg-slate-50 hover:text-vet rounded-xl font-bold transition-colors"><span>👥 Clientes</span></a>
                <a href="#" class="flex items-center px-4 py-3 text-slate-500 hover:bg-slate-50 hover:text-vet rounded-xl font-bold transition-colors"><span>🐾 Mascotas</span></a>
                <a href="#" class="flex items-center px-4 py-3 text-slate-500 hover:bg-slate-50 hover:text-vet rounded-xl font-bold transition-colors"><span>📅 Citas</span></a>
                <a href="#" class="flex items-center px-4 py-3 text-slate-500 hover:bg-slate-50 hover:text-vet rounded-xl font-bold transition-colors"><span>⚙️ Configuración</span></a>
            </nav>
        </div>
        <div class="p-4 border-t border-slate-100">
            <select class="w-full mb-4 bg-slate-50 border border-slate-200 text-slate-700 text-sm rounded-lg p-2">
                <option>Administrador</option>
                <option>Recepcionista</option>
            </select>
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 rounded-full bg-orange-400 flex items-center justify-center text-white font-bold">D</div>
                <div>
                    <p class="text-sm font-bold text-slate-800">Dr. Roberto García</p>
                    <p class="text-xs text-slate-500">Administrador</p>
                </div>
            </div>
            <a href="/" class="mt-3 block text-center w-full py-2 text-xs font-bold text-red-500 hover:bg-red-50 rounded-lg transition-colors">Cerrar Sesión</a>
        </div>
    </aside>

    <main class="flex-1 p-8 overflow-y-auto">
        <div class="flex justify-between items-center mb-8">
            <div>
                <h2 class="text-3xl font-extrabold text-slate-800">Inicio</h2>
                <p class="text-slate-500 mt-1">Bienvenido al panel de gestión</p>
            </div>
            <button class="bg-vet text-white px-6 py-3 rounded-xl font-bold btn-efecto flex items-center shadow-lg shadow-teal-500/30">
                + Nueva Cita
            </button>
        </div>

        <div class="grid grid-cols-2 gap-6 mb-8">
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100 flex justify-between items-center">
                <div>
                    <p class="text-slate-400 font-bold text-sm uppercase tracking-wider mb-1">Citas para hoy</p>
                    <p class="text-5xl font-extrabold text-vet">{{ $citasHoy }}</p>
                </div>
                <div class="w-16 h-16 bg-teal-50 rounded-2xl flex items-center justify-center text-3xl">📅</div>
            </div>
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100 flex justify-between items-center">
                <div>
                    <p class="text-slate-400 font-bold text-sm uppercase tracking-wider mb-1">Pacientes Registrados</p>
                    <p class="text-5xl font-extrabold text-vet">{{ $totalPacientes }}</p>
                </div>
                <div class="w-16 h-16 bg-teal-50 rounded-2xl flex items-center justify-center text-3xl">🐾</div>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
            <div class="bg-vet text-white p-4 font-bold flex items-center text-lg">📋 Citas del día</div>
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 text-slate-500 text-sm uppercase tracking-wider">
                        <th class="p-4 font-bold border-b border-slate-100">Hora</th>
                        <th class="p-4 font-bold border-b border-slate-100">Nombre de la Mascota</th>
                        <th class="p-4 font-bold border-b border-slate-100">Dueño</th>
                        <th class="p-4 font-bold border-b border-slate-100">Motivo</th>
                    </tr>
                </thead>
                <tbody class="text-slate-700">
                    @forelse($citasDelDia as $cita)
                    <tr class="hover:bg-slate-50 transition-colors">
                        <td class="p-4 font-extrabold text-blue-600 border-b border-slate-50">{{ $cita->hora }}</td>
                        <td class="p-4 font-bold border-b border-slate-50 text-slate-800">{{ $cita->mascota->nombre }}</td>
                        <td class="p-4 border-b border-slate-50">{{ $cita->mascota->cliente->nombre_completo ?? 'Sin dueño' }}</td>
                        <td class="p-4 border-b border-slate-50">{{ $cita->motivo }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="p-4 text-center text-slate-500">No hay citas para hoy.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>