<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MenteSana - Iniciar Sesión</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts Roboto -->
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        body {
            font-family: 'Roboto', sans-serif;
            background-color: #E2E8F0; /* Fondo gris suave como en tu imagen 2 */
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
        }
        .login-card {
            background: #fff;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            padding: 40px;
            width: 100%;
            max-width: 400px;
        }
        .login-title {
            color: #6c757d;
            font-size: 1.1rem;
            font-weight: 400;
            text-align: center;
            margin-bottom: 30px;
        }
        .input-group-text {
            background-color: #fff;
            border-left: none;
            color: #6c757d;
        }
        .form-control {
            border-right: none;
        }
        .form-control:focus {
            box-shadow: none;
            border-color: #ced4da;
        }
        .btn-entrar {
            background-color: #3b1c6b; /* Morado oscuro como tu imagen 2 */
            color: white;
            font-weight: 500;
            padding: 10px;
            border-radius: 4px;
            border: none;
        }
        .btn-entrar:hover {
            background-color: #2b1450;
            color: white;
        }
        .forgot-password {
            color: #0d6efd;
            text-decoration: none;
            font-size: 0.9rem;
            display: inline-block;
            margin-top: 15px;
        }
        .forgot-password:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

    <div class="login-card">
        <h3 class="login-title" id="tituloLogin">Inicia sesión como alumno</h3>

        <form action="{{ route('login.post') }}" method="POST">
            @csrf

            <!-- Selector de Rol (Oculto visualmente, pero funcional para el backend) -->
            <div class="mb-3 d-none">
                <input type="radio" name="rol" id="rolAlumno" value="alumno" checked>
                <input type="radio" name="rol" id="rolDocente" value="docente">
            </div>
            
            <!-- Botones para cambiar de rol (opcional, para que sepas cómo cambia) -->
            <div class="d-flex justify-content-center gap-3 mb-3">
                <button type="button" class="btn btn-sm btn-outline-primary" onclick="cambiarRol('alumno')">Soy Alumno</button>
                <button type="button" class="btn btn-sm btn-outline-secondary" onclick="cambiarRol('docente')">Soy Docente</button>
            </div>

            <!-- Campo de Usuario / Matrícula -->
            <div class="mb-3">
                <div class="input-group">
                    <input type="text" name="identificador" class="form-control @error('identificador') is-invalid @enderror" id="identificador" value="{{ old('identificador') }}" placeholder="Usuario o Matrícula" required>
                    <span class="input-group-text">
    <i class="bi bi-person"></i>
</span>
                </div>
                @error('identificador') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
            </div>

           <!-- Campo de Contraseña con Icono de Ojo -->
<div class="mb-4">
    <div class="input-group">
        <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" id="password" placeholder="Password" required>
        <button class="btn btn-outline-secondary" type="button" id="togglePassword" style="border-left: none; background-color: white;">
            <i class="bi bi-eye" id="ojoIcon"></i>
        </button>
    </div>
    @error('password') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
</div>

            <!-- Botón de Entrar -->
            <button type="submit" class="btn btn-entrar w-100">Entrar</button>

            <!-- Enlace de Olvidé mi contraseña -->
            <a href="#" class="forgot-password">Olvidé mi contraseña</a>
        </form>
    </div>

    <script>
    // 1. Script para mostrar/ocultar contraseña
    document.getElementById('togglePassword').addEventListener('click', function() {
        const passwordInput = document.getElementById('password');
        const icon = document.getElementById('ojoIcon');
        
        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            icon.classList.remove('bi-eye');
            icon.classList.add('bi-eye-slash'); // Cambia a ojo tachado
        } else {
            passwordInput.type = 'password';
            icon.classList.remove('bi-eye-slash');
            icon.classList.add('bi-eye'); // Cambia a ojo normal
        }
    });

    // 2. Script para cambiar el título y placeholder según el rol
    function cambiarRol(rol) {
        const titulo = document.getElementById('tituloLogin');
        const identificador = document.getElementById('identificador');
        const radioAlumno = document.getElementById('rolAlumno');
        const radioDocente = document.getElementById('rolDocente');
        const btnAlumno = document.querySelector('button[onclick="cambiarRol(\'alumno\')"]');
        const btnDocente = document.querySelector('button[onclick="cambiarRol(\'docente\')"]');

        if (rol === 'alumno') {
            titulo.textContent = "Inicia sesión como alumno";
            identificador.placeholder = "Matrícula (10 dígitos)";
            radioAlumno.checked = true;
            btnAlumno.className = "btn btn-sm btn-outline-primary";
            btnDocente.className = "btn btn-sm btn-outline-secondary";
        } else {
            titulo.textContent = "Inicia sesión como docente";
            identificador.placeholder = "ID de Docente";
            radioDocente.checked = true;
            btnDocente.className = "btn btn-sm btn-outline-primary";
            btnAlumno.className = "btn btn-sm btn-outline-secondary";
        }
    }
</script>
</body>
</html>