<?php
session_start();

$basePath = __DIR__ . '/';
require_once $basePath . 'Core/Database.php';
require_once $basePath . 'Core/Auth.php';
require_once $basePath . 'Utils/Security.php';

Security::setSecurityHeaders();

if (!isset($_POST['txt_tipo']) || empty($_POST['txt_tipo'])) {
    header('Location: index.php');
    exit;
}

$_SESSION['hid_tipo'] = $_POST['txt_tipo'];

$db = new Database();
$usuarios = $db->fetchAll(
    "SELECT login FROM usuarios WHERE tipo = ? ORDER BY login ASC",
    [$_POST['txt_tipo']]
);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Autenticación - Remisiones</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
        }
        .login-card {
            max-width: 450px;
            width: 100%;
        }
        .card {
            border: none;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.15);
        }
        .header-card {
            background: linear-gradient(135deg, #1a5276 0%, #2980b9 100%);
            color: white;
            border-radius: 20px 20px 0 0;
            padding: 40px 30px;
            text-align: center;
        }
        .header-card h1 {
            font-size: 1.4rem;
            font-weight: 700;
            margin-bottom: 5px;
        }
        .header-card h2 {
            font-size: 1rem;
            font-weight: 400;
            opacity: 0.9;
        }
        .header-card h3 {
            font-size: 1.2rem;
            font-weight: 600;
            margin-top: 15px;
        }
        .body-card {
            padding: 40px 30px;
        }
        .form-label {
            font-weight: 600;
            color: #333;
        }
        .form-control, .form-select {
            border-radius: 10px;
            padding: 12px 15px;
            border: 2px solid #e9ecef;
        }
        .form-control:focus, .form-select:focus {
            border-color: #1a5276;
            box-shadow: 0 0 0 0.2rem rgba(26, 82, 118, 0.15);
        }
        .btn-login {
            background: linear-gradient(135deg, #1a5276 0%, #2980b9 100%);
            color: white;
            border: none;
            padding: 14px;
            font-size: 1.1rem;
            font-weight: 600;
            border-radius: 10px;
            transition: all 0.3s ease;
        }
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(26, 82, 118, 0.4);
            color: white;
        }
        .user-type-badge {
            background: #e8f4fc;
            color: #1a5276;
            padding: 8px 20px;
            border-radius: 20px;
            font-weight: 600;
            display: inline-block;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="login-card">
                <div class="card">
                    <div class="header-card">
                        <h1><i class="bi bi-building"></i> MUNICIPIO DE ENVIGADO</h1>
                        <h2>Secretaría de Salud</h2>
                        <h3><i class="bi bi-person-lock"></i> Autenticación</h3>
                    </div>
                    <div class="body-card">
                        <div class="text-center">
                            <span class="user-type-badge">
                                <i class="bi bi-building me-2"></i><?= Security::escape($_POST['txt_tipo']) ?>
                            </span>
                        </div>
                        <form id="form1" name="form1" method="post" action="Principal.php">
                            <div class="mb-4">
                                <label class="form-label">Usuario:</label>
                                <select name="txt_usuario" id="txt_usuario" class="form-select" required>
                                    <option value="">Seleccione usuario...</option>
                                    <?php foreach ($usuarios as $usuario): ?>
                                        <option value="<?= Security::escape($usuario['login']) ?>">
                                            <?= Security::escape($usuario['login']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="mb-4">
                                <label class="form-label">Contraseña:</label>
                                <input type="password" name="txt_clave" class="form-control" placeholder="Ingrese su contraseña" required>
                            </div>
                            <input type="hidden" name="hid_tipo" id="hid_tipo" value="<?= Security::escape($_POST['txt_tipo']) ?>">
                            <button type="submit" class="btn btn-login w-100">
                                <i class="bi bi-box-arrow-in-right me-2"></i> Iniciar Sesión
                            </button>
                        </form>
                        <div class="text-center mt-4">
                            <a href="index.php" class="text-muted">
                                <i class="bi bi-arrow-left"></i> Cambiar entidad
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
