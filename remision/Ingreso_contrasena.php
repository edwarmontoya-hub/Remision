<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Secretaría de Salud - Remisiones</title>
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
        .btn-primary {
            background: var(--orange);
            border-color: var(--orange);
        }
        .btn-primary:hover {
            background: var(--green);
            border-color: var(--green);
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="bi bi-hospital"></i> Secretaría de Salud - Remisiones
            </a>
        </div>
    </nav>
    <div class="color-bar"></div>

    <div class="container mt-4">
        <div class="page-header">
            <h2 class="mb-0"><i class="bi bi-key"></i> Búsqueda de Contraseña</h2>
        </div>

        <div class="row">
            <div class="col-md-6 offset-md-3">
                <div class="card">
                    <div class="card-body">
                        <form id="form1" name="form1" method="post" action="Listar_contrasena.php">
                            <div class="mb-3">
                                <label for="txt_login" class="form-label">Usuario:</label>
                                <select class="form-select" name="txt_login" id="txt_login" title="Usuario">
                                    <option value="">Seleccione un usuario</option>
                                    <?php  
                                    session_start();
                                    require_once('Connections/remision.php');
                                    mysqli_select_db($remision, $database_remision);
                                    
                                    $consulta = "SELECT login FROM usuarios ORDER BY login ASC";
                                    $resultado = mysqli_query($remision, $consulta) or die('La consulta fall&oacute;: ' . mysqli_error($remision));
                                    while($linea = mysqli_fetch_array($resultado)){ 
                                        echo " <option value=\"".htmlspecialchars($linea[0])."\">".htmlspecialchars($linea[0])."</option>\n";
                                    } 
                                    mysqli_free_result($resultado);
                                    ?>
                                </select>
                            </div>
                            <div class="d-grid gap-2">
                                <button type="submit" name="btn_ok" class="btn btn-primary">
                                    <i class="bi bi-send"></i> Enviar
                                </button>
                                <a href="Principal.php" class="btn btn-outline-secondary">
                                    <i class="bi bi-arrow-left"></i> Volver al inicio
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>