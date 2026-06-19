<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VetClinic - Iniciar Sesión</title>
    <style>
        /* El césped: Fondo limpio como la app original */
        body {
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #eef8f9;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        /* La formación titular: La tarjeta principal */
        .login-container {
            background-color: white;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.08);
            width: 100%;
            max-width: 400px;
            padding: 40px 30px;
            text-align: center;
            position: relative;
            overflow: hidden;
            border-top: 5px solid #13b69d; /* El verde característico de VetClinic */
        }

        /* Decoración sutil en las esquinas imitando el diseño de la app */
        .login-container::after {
            content: '';
            position: absolute;
            bottom: -50px;
            left: -50px;
            width: 150px;
            height: 150px;
            background: linear-gradient(135deg, rgba(19, 182, 157, 0.1) 0%, rgba(14, 165, 233, 0.1) 100%);
            transform: rotate(45deg);
            z-index: 1;
        }

        .content-wrapper {
            position: relative;
            z-index: 2;
        }

        /* Título con el azul marino corporativo */
        h1 {
            color: #1e293b;
            font-size: 28px;
            margin: 0 0 5px 0;
            font-weight: 800;
        }

        p.subtitle {
            color: #64748b;
            font-size: 15px;
            margin-bottom: 30px;
        }

        .input-group {
            margin-bottom: 20px;
            text-align: left;
        }

        .input-group input {
            width: 100%;
            padding: 14px 15px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 15px;
            box-sizing: border-box;
            outline: none;
            transition: border-color 0.3s;
            color: #1e293b;
        }

        .input-group input:focus {
            border-color: #13b69d;
        }

        /* El Jugador Estrella: Botón con los colores oficiales y efecto 3D */
        .btn-ingresar {
            background: linear-gradient(90deg, #13b69d 0%, #0ea5e9 100%);
            color: white;
            width: 100%;
            padding: 15px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            margin-bottom: 20px;
        }

        /* Efecto al pasar el cursor (sangrado hacia el frente) */
        .btn-ingresar:hover {
            transform: scale(1.03) translateY(-2px);
            box-shadow: 0 8px 15px rgba(19, 182, 157, 0.3);
        }

        .links {
            font-size: 14px;
        }

        .links a {
            color: #0ea5e9;
            text-decoration: none;
            font-weight: bold;
            display: block;
            margin-bottom: 10px;
        }

        .links a:hover {
            text-decoration: underline;
        }

        .text-dark {
            color: #64748b;
        }
    </style>
</head>
<body>

    <div class="login-container">
        <div class="content-wrapper">
            
            <h1>VetClinic</h1>
            <p class="subtitle">Accede a tu panel de gestión</p>

            <form action="#" method="POST">
                @csrf 

                <div class="input-group">
                    <input type="text" name="usuario" placeholder="Usuario" required pattern="[A-Za-z0-9_]{3,20}" title="Solo letras, números o guion bajo. Sin espacios ni puntos.">
                </div>

                <div class="input-group">
                    <input type="password" name="contrasena" placeholder="Contraseña" required minlength="8" pattern="(?=.*\d)(?=.*[a-zA-Z])(?=.*[\W_]).{8,}" title="Mínimo 8 caracteres. Debe incluir letras, números y al menos un carácter especial (@, #, $).">
                </div>

                <button type="submit" class="btn-ingresar">INGRESAR</button>
            </form>

            <div class="links">
                <a href="#">¿Olvidó su contraseña?</a>
                <span class="text-dark">¿Nuevo paciente? <a href="#" style="display:inline;">Regístrate aquí</a></span>
            </div>
        </div>
    </div>

</body>
</html>
