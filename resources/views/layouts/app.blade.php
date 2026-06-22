<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VetClinic - @yield('titulo')</title>
</head>
<body style="display: flex; margin: 0; font-family: sans-serif; background-color: #f3f4f6;">

    <aside style="width: 250px; background-color: white; height: 100vh; padding: 20px; box-shadow: 2px 0 5px rgba(0,0,0,0.1);">
        <div style="background-color: #0d9488; color: white; padding: 15px; border-radius: 10px; text-align: center; margin-bottom: 30px;">
            <h2 style="margin: 0;">🐾 VetClinic</h2>
        </div>
        <nav style="display: flex; flex-direction: column; gap: 15px;">
            <a href="/inicio" style="text-decoration: none; color: #374151; font-weight: bold;">🏠 Inicio</a>
            <a href="/clientes" style="text-decoration: none; color: #374151; font-weight: bold;">👥 Clientes</a>
            <a href="/mascotas" style="text-decoration: none; color: #374151; font-weight: bold;">🐶 Mascotas</a>
            <a href="/citas" style="text-decoration: none; color: #374151; font-weight: bold;">📅 Citas</a>
            <a href="/configuracion" style="text-decoration: none; color: #374151; font-weight: bold;">⚙️ Configuración</a>
        </nav>
    </aside>

    <main style="flex: 1; padding: 40px;">
        @yield('contenido')
    </main>

</body>
</html>