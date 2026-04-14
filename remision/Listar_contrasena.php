<?php
$skipAuth = true;
$pageTitle = 'Actualización de Contraseñas';
$pageIcon = 'bi-key';

require_once('Connections/remision.php');
require_once('Utils/AuthHelper.php');
requireAuth();

mysqli_select_db($remision, $database_remision);
session_start();

if (isset($_SESSION['vlogin'])) {
    $login = $_SESSION['vlogin'];
} else {
    $login = trim($_POST["txt_login"] ?? '');
    $_SESSION['vlogin'] = $login;
}

$query = "SELECT login, clave FROM usuarios WHERE login = ?";
$stmt = $remision->prepare($query);
$stmt->bind_param("s", $login);
$stmt->execute();
$result = $stmt->get_result();
$usuarios = [];
while ($row = $result->fetch_assoc()) {
    $usuarios[] = $row;
}
$stmt->close();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Actualización de Contraseñas - Secretaría de Salud</title>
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
        .table-header {
            background: linear-gradient(90deg, var(--orange) 0%, var(--green) 100%);
            color: white;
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
            <h2 class="mb-0"><i class="bi bi-key"></i> Actualización de Contraseñas</h2>
        </div>

        <div class="card">
            <div class="card-body">
                <?php if (empty($usuarios)): ?>
                    <div class="alert alert-warning">
                        <i class="bi bi-exclamation-triangle me-2"></i>
                        No se encontraron usuarios.
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead class="table-header">
                                <tr>
                                    <th><i class="bi bi-person"></i> Login</th>
                                    <th><i class="bi bi-lock"></i> Contraseña</th>
                                    <th><i class="bi bi-gear"></i> Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($usuarios as $user): ?>
                                <tr>
                                    <td><?= htmlspecialchars($user['login']) ?></td>
                                    <td><?= htmlspecialchars($user['clave']) ?></td>
                                    <td>
                                        <form method="POST" action="Actualiza_contrasena.php" style="display:inline;">
                                            <input type="hidden" name="recordID" value="<?= htmlspecialchars($user['login']) ?>">
                                            <button type="submit" class="btn btn-sm btn-primary">
                                                <i class="bi bi-pencil"></i> Editar
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
                
                <div class="mt-3">
                    <a href="Ingreso_contrasena.php" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Volver
                    </a>
                </div>
            </div>
        </div>
    </div>

    <footer class="text-center py-4 mt-4 text-muted">
        <p>&copy; <?= date('Y') ?> Municipio de Envigado - Secretaría de Salud</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>