<?php
$skipAuth = true;
$pageTitle = 'Ingresar Usuario Vacunación';
$pageIcon = 'bi-syringe';

require_once('Connections/remision.php');
require_once('Utils/AuthHelper.php');
requireAuth();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ingresar Usuario Vacunación - Secretaría de Salud</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        :root {
            --orange: #EB7711;
            --green: #008400;
        }
        .navbar {
            background: linear-gradient(90deg, var(--orange) 0%, var(--green) 100%) !important;
        }
        .color-bar {
            height: 5px;
            background: linear-gradient(90deg, var(--orange) 0%, var(--green) 100%);
        }
        .page-header {
            background: linear-gradient(90deg, var(--orange) 0%, var(--green) 100%);
            color: white;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="color-bar"></div>
    
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="Principal.php">
                <img src="assets/escudo.png" alt="Escudo" style="max-height: 35px; margin-right: 10px; filter: brightness(0) invert(1);">
                <span>Secretaría de Salud - Remisiones</span>
            </a>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="page-header">
            <h2 class="mb-0"><i class="bi bi-syringe"></i> Ingresar Usuario Vacunación</h2>
        </div>

        <div class="card">
            <div class="card-body">
                <form id="mes" name="mes" action="Actualiza_usuarios_vacunacion.php" method="post">
                    <div class="mb-3">
                        <label for="Identificacion" class="form-label">
                            <i class="bi bi-person-vcard me-2"></i><strong>IDENTIFICACIÓN</strong>:
                        </label>
                        <input type="text" name="Identificacion" id="Identificacion" class="form-control" value="" title="NÚMERO DE IDENTIFICACIÓN">
                    </div>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-search me-2"></i>Consultar
                    </button>
                </form>
                
                <hr>
                
                <a href="Principal.php" class="btn btn-secondary">
                    <i class="bi bi-house me-2"></i>Volver al inicio
                </a>
            </div>
        </div>
    </div>

    <footer class="text-center py-4 mt-4 text-muted">
        <p>&copy; <?= date('Y') ?> Municipio de Envigado - Secretaría de Salud</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>