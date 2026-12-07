<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MenteSana - @yield('title')</title>

    <!-- Bootstrap 5 CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Fonts Roboto -->
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">

    <style>
        /* Paleta oficial MenteSana */
        :root {
            --ms-morado: #4A2E80;
            --ms-lila: #9B7FEA;
            --ms-lila-claro: #EEE9FF;
            --ms-oscuro: #1a1333;
            --ms-fondo: #FAFAFC;
            --ms-texto-suave: #c4b8e8;
        }
        body {
            font-family: 'Roboto', sans-serif;
            background-color: var(--ms-fondo);
        }
        .navbar-custom { background-color: var(--ms-morado); }
        .footer-custom { background-color: var(--ms-oscuro); color: white; }

        .navbar-custom .nav-link { color: rgba(255,255,255,.8) !important; border-radius: .5rem; padding: .45rem .9rem !important; }
        .navbar-custom .nav-link:hover { color: #fff !important; background: rgba(255,255,255,.1); }
        .navbar-custom .nav-link.active { color: #fff !important; background: rgba(255,255,255,.18); font-weight: 500; }
        .usuario-chip { background: rgba(255,255,255,.12); color: #fff; border-radius: 2rem; padding: .3rem .9rem; font-size: .9rem; }

        .text-ms { color: var(--ms-morado) !important; }
        .bg-ms-claro { background-color: var(--ms-lila-claro) !important; }
        .btn-ms { background-color: var(--ms-lila); border: none; color: #fff; }
        .btn-ms:hover, .btn-ms:focus { background-color: var(--ms-morado); color: #fff; }
        .btn-ms-oscuro { background-color: var(--ms-morado); border: none; color: #fff; }
        .btn-ms-oscuro:hover, .btn-ms-oscuro:focus { background-color: var(--ms-oscuro); color: #fff; }
        .btn-outline-ms { border: 1px solid var(--ms-lila); color: var(--ms-morado); background: #fff; }
        .btn-outline-ms:hover, .btn-outline-ms.active { background: var(--ms-lila-claro); color: var(--ms-morado); border-color: var(--ms-lila); }

        .card-ms { border: 0; border-radius: 1rem; box-shadow: 0 2px 12px rgba(74,46,128,.08); }
        .card-hover { transition: transform .15s ease, box-shadow .15s ease; }
        .card-hover:hover { transform: translateY(-3px); box-shadow: 0 8px 24px rgba(74,46,128,.15); }
        .hero-ms { background: linear-gradient(135deg, var(--ms-morado), var(--ms-lila)); color: #fff; border-radius: 1.25rem; }
        .icono-circulo { width: 48px; height: 48px; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; font-size: 1.4rem; background: var(--ms-lila-claro); flex-shrink: 0; }
        .stat-num { font-size: 2rem; font-weight: 700; color: var(--ms-morado); line-height: 1; }
        .form-control:focus, .form-select:focus { border-color: var(--ms-lila); box-shadow: 0 0 0 .2rem rgba(155,127,234,.25); }
        .nav-pills .nav-link.active { background-color: var(--ms-morado); }
        .nav-pills .nav-link { color: var(--ms-morado); }
        .page-link { color: var(--ms-morado); }
        .active > .page-link { background-color: var(--ms-morado); border-color: var(--ms-morado); }
    </style>
    @stack('styles')
</head>
<body class="d-flex flex-column min-vh-100">

    @php($rolActual = session('rol'))

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-custom shadow-sm mb-4 py-3">
        <div class="container">
            <a class="navbar-brand text-white fw-bold d-flex align-items-center gap-2"
               href="{{ $rolActual ? route($rolActual.'.inicio') : route('bienvenida') }}">
                🧠 MenteSana
                @if($rolActual === 'psicologo')
                    <span class="badge rounded-pill fw-normal" style="background: rgba(255,255,255,.18); font-size: .7rem;">Psicólogo</span>
                @endif
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarMain">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1">
                    @if($rolActual === 'alumno')
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('alumno.inicio') ? 'active' : '' }}" href="{{ route('alumno.inicio') }}">🏠 Inicio</a></li>
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('alumno.citas*') ? 'active' : '' }}" href="{{ route('alumno.citas') }}">📅 Citas</a></li>
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('alumno.eventos*') ? 'active' : '' }}" href="{{ route('alumno.eventos') }}">🎉 Eventos</a></li>
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('alumno.material*') ? 'active' : '' }}" href="{{ route('alumno.material') }}">📚 Material</a></li>
                    @elseif($rolActual === 'psicologo')
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('psicologo.inicio') ? 'active' : '' }}" href="{{ route('psicologo.inicio') }}">🏠 Inicio</a></li>
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('psicologo.citas.*') ? 'active' : '' }}" href="{{ route('psicologo.citas.index') }}">📅 Citas</a></li>
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('psicologo.eventos.*') ? 'active' : '' }}" href="{{ route('psicologo.eventos.index') }}">🎉 Eventos</a></li>
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('psicologo.material.*') ? 'active' : '' }}" href="{{ route('psicologo.material.index') }}">📚 Material</a></li>
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('psicologo.alumnos.*') ? 'active' : '' }}" href="{{ route('psicologo.alumnos.index') }}">🎓 Alumnos</a></li>
                    @else
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('login') ? 'active' : '' }}" href="{{ route('login') }}">Iniciar sesión</a></li>
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('registro.*') ? 'active' : '' }}" href="{{ route('registro.alumno') }}">Registrarme</a></li>
                    @endif

                    @if($rolActual && isset($usuario))
                        <li class="nav-item dropdown ms-lg-3 mt-2 mt-lg-0">
                            <a class="usuario-chip dropdown-toggle text-decoration-none d-inline-block" href="#" role="button" data-bs-toggle="dropdown">
                                👤 {{ $usuario->primer_nombre }}
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                                <li class="px-3 py-2 small text-muted">
                                    {{ $usuario->nombre }}<br>
                                    {{ $rolActual === 'alumno' ? 'Matrícula: '.$usuario->matricula : 'Clave: '.$usuario->clave_trabajador }}
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        <button class="dropdown-item text-danger">Cerrar sesión</button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @endif
                </ul>
            </div>
        </div>
    </nav>

    <!-- CONTENIDO PRINCIPAL -->
    <main class="container flex-grow-1 pb-5">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
                ✅ {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert">
                ⚠️ {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- FOOTER -->
    <footer class="footer-custom mt-auto py-4 text-center">
        <div class="container">
            <p class="mb-1 fw-bold">🧠 MenteSana</p>
            <p class="small mb-0" style="color: #c4b8e8;">Proyecto en equipo — Aplicaciones Web 2026</p>
        </div>
    </footer>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
