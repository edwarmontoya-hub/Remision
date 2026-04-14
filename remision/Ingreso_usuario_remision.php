<?php
$skipAuth = true;
$pageTitle = 'Ingreso de Usuario para Remisión';
$pageIcon = 'bi-person-plus';

require_once('Connections/remision.php');
require_once('Utils/AuthHelper.php');
requireAuth();

mysqli_select_db($remision, $database_remision);

$editFormAction = "Ingreso_exitoso_usuario_remision.php";

$identificacion = $_GET['id'] ?? ($_POST['Identificacion'] ?? '');
$query_Recordset1 = "SELECT * FROM tbl_usuario WHERE Identificacion='" . $identificacion . "'";
$Recordset1 = mysqli_query($remision, $query_Recordset1) or die(mysqli_error($remision));
$row_Recordset1 = mysqli_fetch_assoc($Recordset1);
$totalRows_Recordset1 = mysqli_num_rows($Recordset1);
$cantReg = $totalRows_Recordset1;

$sql_barrios = "SELECT DISTINCT Codigo, descripcion FROM barrios ORDER BY descripcion";
$result_barrios = mysqli_query($remision, $sql_barrios);
$barrios = [];
while ($row = mysqli_fetch_assoc($result_barrios)) {
    $barrios[] = $row;
}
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
        .required-field::after {
            content: " *";
            color: red;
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
        <form action="<?= $editFormAction ?>" method="POST" name="form1" id="form1" autocomplete="off">
            <div class="card">
                <div class="card-header">
                    <i class="bi bi-person me-2"></i>Datos del Usuario
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label required-field">Tipo Identificación:</label>
                            <select name="Tipo_id" id="Tipo_id" class="form-select">
                                <option value="" selected>Seleccione...</option>
                                <option value="NV">Nacido Vivo</option>
                                <option value="RC">Registro Civil</option>
                                <option value="TI">Tarjeta de Identidad</option>
                                <option value="CC">Cédula de Ciudadanía</option>
                                <option value="CE">Cédula de Extranjería</option>
                                <option value="CD">Carné Diplomático</option>
                                <option value="AS">Adulto sin Identificación</option>
                                <option value="MS">Menor sin Identificación</option>
                                <option value="SC">Salvoconducto</option>
                                <option value="PE">Permiso Especial de Permanencia</option>
                                <option value="PT">Permiso por Protección Temporal</option>
                                <option value="PA">Pasaporte</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label required-field">Número Identificación:</label>
                            <input type="text" name="Identificacion" id="Identificacion" class="form-control" value="<?= htmlspecialchars($identificacion) ?>" readonly>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label required-field">Primer Nombre:</label>
                            <input type="text" name="Primer_nombre" id="Primer_nombre" class="form-control" style="text-transform: uppercase;">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Segundo Nombre:</label>
                            <input type="text" name="Segundo_nombre" id="Segundo_nombre" class="form-control" style="text-transform: uppercase;">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label required-field">Primer Apellido:</label>
                            <input type="text" name="Primer_apellido" id="Primer_apellido" class="form-control" style="text-transform: uppercase;">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Segundo Apellido:</label>
                            <input type="text" name="Segundo_apellido" id="Segundo_apellido" class="form-control" style="text-transform: uppercase;">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label required-field">Sexo:</label>
                            <select name="Sexo" id="Sexo" class="form-select">
                                <option value="" selected>Seleccione...</option>
                                <option value="M">Masculino</option>
                                <option value="F">Femenino</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label required-field">Fecha de Nacimiento:</label>
                            <input type="date" name="Fecha_nacimiento" id="Fecha_nacimiento" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Identificación del Cotizante:</label>
                            <input type="text" name="Identificacion_cotizante" id="Identificacion_cotizante" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label required-field">Dirección:</label>
                            <input type="text" name="Direccion" id="Direccion" class="form-control" style="text-transform: uppercase;">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label required-field">Teléfono:</label>
                            <input type="text" name="Telefono" id="Telefono" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Celular:</label>
                            <input type="text" name="Celular" id="Celular" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label required-field">Barrio:</label>
                            <select name="Barrio" id="Barrio" class="form-select">
                                <option value="" selected>Seleccione...</option>
                                <?php foreach ($barrios as $b): ?>
                                    <option value="<?= $b['descripcion'] ?>"><?= $b['descripcion'] ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-2"></i>Guardar
                </button>
                <a href="Principal.php" class="btn btn-secondary">
                    <i class="bi bi-x-circle me-2"></i>Cancelar
                </a>
            </div>

            <input type="hidden" name="MM_insert" value="form1">
        </form>
    </main>

    <footer class="text-center py-4 mt-5 text-muted">
        <p>&copy; <?= date('Y') ?> Municipio de Envigado - Secretaría de Salud</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function ok() {
            if (document.getElementById('Tipo_id').value == "") {
                alert('Debe seleccionar el tipo de identificación');
                return false;
            }
            if (document.getElementById('Identificacion').value == "") {
                alert('Debe ingresar el número de identificación');
                return false;
            }
            if (document.getElementById('Primer_nombre').value == "") {
                alert('Debe ingresar el primer nombre');
                return false;
            }
            if (document.getElementById('Primer_apellido').value == "") {
                alert('Debe ingresar el primer apellido');
                return false;
            }
            if (document.getElementById('Sexo').value == "") {
                alert('Debe seleccionar el sexo');
                return false;
            }
            if (document.getElementById('Fecha_nacimiento').value == "") {
                alert('Debe seleccionar la fecha de nacimiento');
                return false;
            }
            if (document.getElementById('Direccion').value == "") {
                alert('Debe ingresar la dirección');
                return false;
            }
            if (document.getElementById('Telefono').value == "" && document.getElementById('Celular').value == "") {
                alert('Debe ingresar al menos un teléfono o celular');
                return false;
            }
            if (document.getElementById('Barrio').value == "") {
                alert('Debe seleccionar el barrio');
                return false;
            }
            document.form1.submit();
        }

        document.querySelector('form').addEventListener('submit', function(e) {
            e.preventDefault();
            ok();
        });
    </script>
</body>
</html>
<?php
mysqli_free_result($Recordset1);
?>
