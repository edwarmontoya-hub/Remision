<?php
$skipAuth = true;
$pageTitle = 'Sistema de Remisiones';
$pageIcon = 'bi-house';

require_once('Connections/remision.php');
require_once('Utils/AuthHelper.php');
requireAuth();

$user = getCurrentUser();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?> - Secretaría de Salud Envigado</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --color-naranja: #EB7711;
            --color-verde: #008400;
        }
        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #e0e5ec 100%);
            min-height: 100vh;
        }
        .navbar {
            background: linear-gradient(135deg, var(--color-naranja) 0%, var(--color-verde) 100%) !important;
        }
        .color-bar {
            height: 6px;
            background: linear-gradient(90deg, var(--color-naranja) 0%, var(--color-verde) 100%);
        }
        .page-header {
            background: linear-gradient(135deg, var(--color-naranja) 0%, var(--color-verde) 100%);
            color: white;
            padding: 40px 0;
            margin-bottom: 40px;
        }
        .page-header h1 {
            font-size: 2rem;
            font-weight: 700;
        }
        .module-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            height: 100%;
        }
        .module-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 50px rgba(0,0,0,0.15);
        }
        .module-card .card-header {
            background: linear-gradient(135deg, var(--color-naranja) 0%, var(--color-verde) 100%);
            color: white;
            border-radius: 15px 15px 0 0 !important;
            font-weight: 600;
            padding: 15px 20px;
        }
        .module-card .card-body {
            padding: 20px;
        }
        .module-icon {
            font-size: 2.5rem;
            color: var(--color-naranja);
            margin-bottom: 15px;
        }
        .module-link {
            display: block;
            padding: 10px 0;
            color: #333;
            text-decoration: none;
            border-bottom: 1px solid #f0f0f0;
            transition: all 0.2s ease;
        }
        .module-link:last-child {
            border-bottom: none;
        }
        .module-link:hover {
            color: var(--color-naranja);
            padding-left: 10px;
        }
        .module-link i {
            margin-right: 8px;
        }
    </style>
</head>
<body>
    <div class="color-bar"></div>
    
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="Principal.php">
                <img src="assets/escudo.png" alt="Escudo" style="max-height: 35px; margin-right: 10px; filter: brightness(0) invert(1);">
                <span>Secretaría de Salud Envigado</span>
            </a>
            <div class="d-flex align-items-center">
                <span class="text-white me-3">
                    <i class="bi bi-person-circle"></i> <?= htmlspecialchars($user) ?>
                </span>
                <a href="logout.php" class="btn btn-outline-light btn-sm">
                    <i class="bi bi-box-arrow-right"></i> Cerrar Sesión
                </a>
            </div>
        </div>
    </nav>

    <div class="page-header">
        <div class="container text-center">
            <img src="assets/escudo.png" alt="Escudo" style="max-height: 80px; margin-bottom: 15px; filter: brightness(0) invert(1);">
            <h1><i class="bi bi-building me-2"></i>MUNICIPIO DE ENVIGADO</h1>
            <p class="mb-0 opacity-75">Secretaría de Salud</p>
        </div>
    </div>

    <main class="container pb-5">
        <div class="row g-4">
            <div class="col-md-6 col-lg-4">
                <div class="card module-card">
                    <div class="card-header">
                        <i class="bi bi-people me-2"></i>Gestión de Usuarios
                    </div>
                    <div class="card-body">
                        <div class="module-icon text-center">
                            <i class="bi bi-person-badge"></i>
                        </div>
                        <a href="Busca_usuarios_remision.php" class="module-link">
                            <i class="bi bi-search"></i>Buscar Usuario
                        </a>
                        <a href="Ingresar_usuario.php" class="module-link">
                            <i class="bi bi-person-plus"></i>Ingresar Nuevo Usuario
                        </a>
                        <a href="Listar_Registros_usuarios_remision.php" class="module-link">
                            <i class="bi bi-list-ul"></i>Listar Usuarios
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="card module-card">
                    <div class="card-header">
                        <i class="bi bi-file-earmark-medical me-2"></i>Remisiones
                    </div>
                    <div class="card-body">
                        <div class="module-icon text-center">
                            <i class="bi bi-file-text"></i>
                        </div>
                        <a href="Busca_remision.php" class="module-link">
                            <i class="bi bi-search"></i>Buscar Remisión
                        </a>
                        <a href="Ingreso_datos_remision.php" class="module-link">
                            <i class="bi bi-plus-circle"></i>Nueva Remisión
                        </a>
                        <a href="Listar_remision.php" class="module-link">
                            <i class="bi bi-list-ul"></i>Listar Remisiones
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="card module-card">
                    <div class="card-header">
                        <i class="bi bi-shield-syringe me-2"></i>Vacunación
                    </div>
                    <div class="card-body">
                        <div class="module-icon text-center">
                            <i class="bi bi-bandaid"></i>
                        </div>
                        <a href="Buscar_usuario_vacunacion.php" class="module-link">
                            <i class="bi bi-search"></i>Buscar Usuario
                        </a>
                        <a href="Ingresar_usuario_vacunacion.php" class="module-link">
                            <i class="bi bi-person-plus"></i>Nuevo Registro
                        </a>
                        <a href="Listar_Registros_usuarios_vacunacion.php" class="module-link">
                            <i class="bi bi-list-ul"></i>Listar Registros
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="card module-card">
                    <div class="card-header">
                        <i class="bi bi-graph-up me-2"></i>Reportes
                    </div>
                    <div class="card-body">
                        <div class="module-icon text-center">
                            <i class="bi bi-bar-chart"></i>
                        </div>
                        <a href="reportes/Reporte0.php" class="module-link">
                            <i class="bi bi-file-earmark-bar-graph"></i>Reportes Generales
                        </a>
                        <a href="reportes/estadisticas.php" class="module-link">
                            <i class="bi bi-pie-chart"></i>Estadísticas
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="card module-card">
                    <div class="card-header">
                        <i class="bi bi-download me-2"></i>Exportación
                    </div>
                    <div class="card-body">
                        <div class="module-icon text-center">
                            <i class="bi bi-file-excel"></i>
                        </div>
                        <a href="export_excel_remisiones2.php" class="module-link">
                            <i class="bi bi-file-earmark-excel"></i>Exportar Remisiones
                        </a>
                        <a href="export_excel_usuarios2.php" class="module-link">
                            <i class="bi bi-file-earmark-excel"></i>Exportar Usuarios
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="card module-card">
                    <div class="card-header">
                        <i class="bi bi-gear me-2"></i>Configuración
                    </div>
                    <div class="card-body">
                        <div class="module-icon text-center">
                            <i class="bi bi-sliders"></i>
                        </div>
                        <a href="configurar_usuarios.php" class="module-link">
                            <i class="bi bi-people"></i>Administrar Usuarios
                        </a>
                        <a href="cambiar_clave.php" class="module-link">
                            <i class="bi bi-key"></i>Cambiar Contraseña
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <footer class="text-center py-4 mt-5 text-muted">
        <div class="container">
            <p class="mb-1">
                <strong>Municipio de Envigado</strong> - Secretaría de Salud
            </p>
            <p class="small">&copy; <?= date('Y') ?> - Sistema de Remisiones</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
