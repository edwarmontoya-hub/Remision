<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistema de Remisiones')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        :root {
            --color-naranja: #EB7711;
            --color-verde: #008400;
        }
        .navbar {
            background: linear-gradient(135deg, var(--color-naranja) 0%, var(--color-verde) 100%) !important;
        }
        .color-bar {
            height: 6px;
            background: linear-gradient(90deg, var(--color-naranja) 0%, var(--color-verde) 100%);
        }
        .sidebar {
            min-height: calc(100vh - 52px);
            background: #f8f9fa;
            border-right: 1px solid #dee2e6;
        }
        .sidebar .nav-link {
            color: #333;
            padding: 10px 15px;
            border-radius: 5px;
            margin: 2px 0;
        }
        .sidebar .nav-link:hover, .sidebar .nav-link.active {
            background: var(--color-naranja);
            color: white;
        }
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }
        .btn-primary {
            background: var(--color-naranja);
            border: none;
        }
        .btn-primary:hover {
            background: var(--color-verde);
        }
    </style>
    @yield('styles')
</head>
<body>
    <div class="color-bar"></div>
    
    @if(session('login_user'))
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{ route('dashboard') }}">
                <i class="bi bi-hospital"></i> Sistema de Remisiones
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <span class="nav-link">{{ session('login_user') }}</span>
                    </li>
                    <li class="nav-item">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="btn btn-link nav-link">
                                <i bi bi-box-arrow-right></i> Cerrar sesión
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    
    <div class="container-fluid">
        <div class="row">
            <nav class="col-md-2 d-none d-md-block sidebar py-3">
                <div class="nav flex-column">
                    <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#menuAdmin" aria-expanded="false">
                        <i class="bi bi-shield-lock"></i> Administración
                        <i class="bi bi-chevron-down float-end"></i>
                    </a>
                    <div class="collapse nav flex-column ms-3" id="menuAdmin">
                        <a class="nav-link" href="{{ route('cambiar-contrasena') }}">
                            <i class="bi bi-key"></i> Cambiar mi Contraseña
                        </a>
                        <a class="nav-link" href="{{ route('listar-contrasena') }}">
                            <i class="bi bi-key-fill"></i> Actualizar Contraseña
                        </a>
                    </div>
                    <hr>
                    <a class="nav-link" href="{{ route('remisiones.index') }}">
                        <i class="bi bi-file-text"></i> Remisiones
                    </a>
                    <a class="nav-link" href="{{ route('remisiones.buscar-actualizar') }}">
                        <i class="bi bi-pencil-square"></i> Actualizar Remisión
                    </a>
                    <a class="nav-link" href="{{ route('usuarios.index') }}">
                        <i class="bi bi-people"></i> Usuarios
                    </a>
                    <a class="nav-link" href="{{ route('remisiones.buscar') }}">
                        <i class="bi bi-search"></i> Buscar
                    </a>
                    <a class="nav-link" href="{{ route('remisiones.estadisticas') }}">
                        <i class="bi bi-graph-up"></i> Estadísticas
                    </a>
                </div>
            </nav>
            
            <main class="col-md-10 ms-sm-auto px-4 py-3">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                
                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                
                @yield('content')
            </main>
        </div>
    </div>
    @else
        @yield('content')
    @endif

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        Swal.setDefaults({
            confirmButtonText: 'Aceptar',
            cancelButtonText: 'Cancelar',
            confirmButtonColor: '#EB7711'
        });
    </script>
    @yield('scripts')
</body>
</html>