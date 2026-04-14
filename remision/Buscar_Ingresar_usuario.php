<?php
$skipAuth = true;
$pageTitle = 'Buscar Ingresar Usuario';
$pageIcon = 'bi-person-plus';

require_once('Connections/remision.php');
require_once('Utils/AuthHelper.php');
requireAuth();

$identificacion = $_POST['Identificacion'] ?? '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?> - Sistema de Remisiones</title>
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
            padding: 30px 0;
            margin-bottom: 30px;
        }
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
        }
        .card-header {
            background: linear-gradient(135deg, var(--color-naranja) 0%, var(--color-verde) 100%);
            color: white;
            border-radius: 15px 15px 0 0 !important;
        }
        .btn-primary {
            background: var(--color-naranja);
            border: none;
        }
        .btn-primary:hover {
            background: var(--color-verde);
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--color-naranja);
            box-shadow: 0 0 0 0.2rem rgba(235, 119, 17, 0.2);
        }
        .form-control, .form-select {
            border-radius: 10px;
            padding: 10px 15px;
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
                <a href="logout.php" class="btn btn-outline-light btn-sm">
                    <i class="bi bi-box-arrow-right"></i> Cerrar Sesión
                </a>
            </div>
        </div>
    </nav>

    <div class="page-header">
        <div class="container">
            <h1><i class="<?= $pageIcon ?>"></i> <?= $pageTitle ?></h1>
            <a href="Principal.php" class="text-white"><i class="bi bi-arrow-left"></i> Volver al menú principal</a>
        </div>
    </div>

    <main class="container pb-5">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-search me-2"></i>Buscar Usuario
            </div>
            <div class="card-body">
                <form method="POST" action="Busca_usuarios_remision.php" class="row g-3">
                    <div class="col-md-8">
                        <label class="form-label">Número de Identificación:</label>
                        <input type="text" name="Identificacion" class="form-control" 
                               value="<?= htmlspecialchars($identificacion ?? '') ?>" required>
                    </div>
                    <div class="col-md-4 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-search me-2"></i>Buscar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </main>

    <footer class="text-center py-4 mt-5 text-muted">
        <p>&copy; <?= date('Y') ?> Municipio de Envigado - Secretaría de Salud</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
