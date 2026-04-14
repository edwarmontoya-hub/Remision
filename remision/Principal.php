<?php
session_start();

$basePath = __DIR__ . '/';
require_once $basePath . 'Core/Database.php';
require_once $basePath . 'Core/Auth.php';
require_once $basePath . 'Utils/Security.php';

Security::setSecurityHeaders();

$login = $_POST['txt_usuario'] ?? ($_SESSION['vusuario'] ?? '');
$tipo = $_POST['hid_tipo'] ?? ($_SESSION['hid_tipo'] ?? '');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = $_POST['txt_clave'] ?? '';
    
    if (Auth::login($login, $password)) {
        $_SESSION['vusuario'] = $login;
        $_SESSION['vclave'] = '';
        $_SESSION['hid_tipo'] = $tipo;
        $_SESSION['auth_logged_in'] = true;
        header('Location: Principal.php');
        exit;
    } else {
        header('Location: index.php?error=1');
        exit;
    }
}

if (!isset($_SESSION['auth_logged_in']) || !$_SESSION['auth_logged_in']) {
    header('Location: index.php');
    exit;
}

$db = new Database();
$opciones = $db->fetchAll(
    "SELECT opcion, Pagina FROM usuario_opcion WHERE login = ? ORDER BY opcion",
    [$login]
);

if (empty($opciones)) {
    $opciones = [];
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Principal - Sistema de Remisiones</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --color-naranja: #EB7711;
            --color-verde: #008400;
            --color-naranja-hover: #d4690f;
            --color-verde-hover: #007000;
        }
        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #e0e5ec 100%);
            min-height: 100vh;
        }
        .header-section {
            background: linear-gradient(135deg, var(--color-naranja) 0%, var(--color-verde) 100%);
            color: white;
            padding: 40px 0;
            margin-bottom: 40px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.15);
        }
        .header-section .logo {
            max-width: 70px;
            margin-bottom: 15px;
            filter: brightness(0) invert(1);
        }
        .header-section h1 {
            font-size: 1.8rem;
            font-weight: 700;
        }
        .header-section h2 {
            font-size: 1.2rem;
            font-weight: 400;
            opacity: 0.95;
        }
        .welcome-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 30px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            border-left: 5px solid var(--color-naranja);
        }
        .welcome-card h4 {
            color: var(--color-naranja);
            font-weight: 700;
        }
        .menu-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        .menu-card .card-header {
            background: linear-gradient(135deg, var(--color-naranja) 0%, var(--color-verde) 100%);
            color: white;
            padding: 20px;
            font-weight: 600;
            font-size: 1.1rem;
        }
        .menu-item {
            padding: 18px 25px;
            border-bottom: 1px solid #f0f0f0;
            transition: all 0.3s ease;
        }
        .menu-item:last-child {
            border-bottom: none;
        }
        .menu-item:hover {
            background: #f8f9fa;
            padding-left: 35px;
        }
        .menu-item a {
            color: #333;
            text-decoration: none;
            font-weight: 500;
            display: flex;
            align-items: center;
        }
        .menu-item a:hover {
            color: var(--color-naranja);
        }
        .menu-item i {
            margin-right: 12px;
            color: var(--color-naranja);
        }
        .badge-tipo {
            background: linear-gradient(135deg, var(--color-naranja) 0%, var(--color-verde) 100%);
            color: white;
            padding: 8px 20px;
            border-radius: 20px;
            font-weight: 600;
        }
        .btn-logout {
            background: white;
            color: #dc3545;
            border: 2px solid #dc3545;
            padding: 10px 25px;
            border-radius: 25px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        .btn-logout:hover {
            background: #dc3545;
            color: white;
        }
        .color-bar {
            height: 6px;
            background: linear-gradient(90deg, var(--color-naranja) 0%, var(--color-verde) 100%);
        }
    </style>
</head>
<body>
    <div class="color-bar"></div>
    
    <nav class="navbar navbar-dark" style="background: linear-gradient(135deg, var(--color-naranja) 0%, var(--color-verde) 100%);">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="#">
                <img src="assets/escudo.png" alt="Escudo" style="max-height: 35px; margin-right: 10px; filter: brightness(0) invert(1);">
                <span>Secretaría de Salud Envigado</span>
            </a>
            <a href="logout.php" class="btn btn-outline-light btn-sm">
                <i class="bi bi-box-arrow-right me-1"></i> Cerrar Sesión
            </a>
        </div>
    </nav>

    <div class="header-section">
        <div class="container text-center">
            <img src="assets/escudo.png" alt="Escudo Envigado" class="logo">
            <h1>MUNICIPIO DE ENVIGADO</h1>
            <h2>Secretaría de Salud</h2>
        </div>
    </div>

    <main class="container">
        <div class="welcome-card text-center">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                <div>
                    <h4 class="mb-1">Bienvenido</h4>
                    <p class="mb-0 text-muted">
                        <i class="bi bi-person-circle me-2"></i>
                        <strong><?= Security::escape($login) ?></strong>
                    </p>
                </div>
                <div class="d-flex align-items-center gap-3">
                    <span class="badge-tipo">
                        <i class="bi bi-shield me-2"></i><?= Security::escape($tipo) ?>
                    </span>
                    <a href="logout.php" class="btn btn-logout">
                        <i class="bi bi-box-arrow-right me-1"></i> Cerrar Sesión
                    </a>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-8 mx-auto">
                <div class="menu-card">
                    <div class="card-header">
                        <i class="bi bi-menu-button-wide me-2"></i> Menú de Opciones
                    </div>
                    <div class="card-body p-0">
                        <?php if (!empty($opciones)): ?>
                            <?php foreach ($opciones as $opcion): ?>
                                <div class="menu-item">
                                    <a href="<?= Security::escape($opcion['Pagina']) ?>">
                                        <i class="bi bi-chevron-right"></i>
                                        <?= Security::escape($opcion['opcion']) ?>
                                    </a>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="menu-item">
                                <p class="text-muted mb-0">
                                    <i class="bi bi-info-circle me-2"></i>
                                    No hay opciones disponibles para este usuario.
                                </p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <footer class="text-center py-4 mt-5 text-muted">
        <p class="mb-0">&copy; <?= date('Y') ?> Municipio de Envigado - Secretaría de Salud</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
