<?php
$skipAuth = true;
$pageTitle = 'Actualizar Contraseña';
$pageIcon = 'bi-key';

require_once('Connections/remision.php');
require_once('Utils/AuthHelper.php');
requireAuth();

session_start();

$editFormAction = "Actualiza_contrasena2.php";

$login = $_POST["recordID"] ?? '';
$query = "SELECT login, clave FROM usuarios WHERE login = ?";
$stmt = $remision->prepare($query);
$stmt->bind_param("s", $login);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
$stmt->close();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Actualizar Contraseña - Secretaría de Salud</title>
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
            <h2 class="mb-0"><i class="bi bi-key"></i> Actualización de Contraseña</h2>
        </div>

        <div class="card">
            <div class="card-body">
                <form action="<?php echo $editFormAction; ?>" method="post" name="form1" id="form1">
                    <div class="mb-3">
                        <label for="login" class="form-label">
                            <i class="bi bi-person me-2"></i><strong>Usuario:</strong>
                        </label>
                        <input type="text" name="login" id="login" class="form-control" value="<?php echo htmlspecialchars($row['login'] ?? ''); ?>" readonly>
                    </div>
                    
                    <div class="mb-3">
                        <label for="clave" class="form-label">
                            <i class="bi bi-lock me-2"></i><strong>Contraseña:</strong>
                        </label>
                        <input type="text" name="clave" id="clave" class="form-control" value="<?php echo htmlspecialchars($row['clave'] ?? ''); ?>" title="clave">
                    </div>
                    
                    <input type="hidden" name="MM_insert" value="form1">
                    
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save me-2"></i>Actualizar Registro
                        </button>
                        <a href="Ingreso_contrasena.php" class="btn btn-secondary">
                            <i class="bi bi-arrow-left me-2"></i>Volver
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <footer class="text-center py-4 mt-4 text-muted">
        <p>&copy; <?= date('Y') ?> Municipio de Envigado - Secretaría de Salud</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>