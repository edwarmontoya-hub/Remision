<?php
$skipAuth = true;
$pageTitle = 'Usuario Vacunación Guardado';
$pageIcon = 'bi-check-circle';

require_once('Connections/remision.php');
require_once('Utils/AuthHelper.php');
requireAuth();

session_start();

mysqli_select_db($remision, $database_remision);

$Tipo_id = $_POST['Tipo_id'] ?? '';
$Identificacion = $_POST['Identificacion'] ?? '';
$Fecha_nacimiento = $_POST['Fecha_nacimiento'] ?? '';
$Sexo = $_POST['Sexo'] ?? '';
$Primer_nombre = $_POST['Primer_nombre'] ?? '';
$Segundo_nombre = $_POST['Segundo_nombre'] ?? '';
$Primer_apellido = $_POST['Primer_apellido'] ?? '';
$Segundo_apellido = $_POST['Segundo_apellido'] ?? '';
$Regimen = $_POST['Regimen'] ?? '';
$E_Aseguradora = $_POST['E_Aseguradora'] ?? '';
$Etnia = $_POST['Etnia'] ?? '';
$Departamento_nac = $_POST['Departamento_nac'] ?? '';
$Municipio_nac = $_POST['Municipio_nac'] ?? '';
$Departamento_res = $_POST['Departamento_res'] ?? '';
$Municipio_res = $_POST['Municipio_res'] ?? '';
$Area_res = $_POST['Area_res'] ?? '';
$Barrio = $_POST['Barrio'] ?? '';
$Direccion = $_POST['Direccion'] ?? '';
$Telefono = $_POST['Telefono'] ?? '';
$Celular = $_POST['Celular'] ?? '';
$Telefono2 = $_POST['Telefono2'] ?? '';
$Con_desplaz = $_POST['Con_desplaz'] ?? '';
$Con_discap = $_POST['Con_discap'] ?? '';
$Estudia = $_POST['Estudia'] ?? '';
$Escolaridad = $_POST['Escolaridad'] ?? '';
$Correo = $_POST['Correo'] ?? '';
$Biologico = $_POST['Biologico'] ?? '';
$Asistio = $_POST['Asistio'] ?? '';
$Observacion = $_POST['Observacion'] ?? '';
$Dosis = $_POST['Dosis'] ?? '';

if ((isset($_POST["MM_insert"])) && ($_POST["MM_insert"] == "form1")) 
{
    $insertSQL = "INSERT INTO tbl_usuario_vacunacion 
        (Tipo_id, Identificacion, Fecha_nacimiento, Sexo, Primer_nombre, Segundo_nombre, Primer_apellido,
        Segundo_apellido, Regimen, E_Aseguradora, Etnia, Departamento_nac, Municipio_nac, Departamento_res, 
        Municipio_res, Area_res, Barrio, Direccion, Telefono, Celular, Telefono2, Con_desplaz, Con_discap, 
        Estudia, Escolaridad, Correo, Biologico, Asistio, Observacion, Dosis) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    
    $stmt = $remision->prepare($insertSQL);
    if ($stmt) {
        $stmt->bind_param(
            "ssssssssssssssssssssssssssssss",
            $Tipo_id, $Identificacion, $Fecha_nacimiento, $Sexo, $Primer_nombre, $Segundo_nombre,
            $Primer_apellido, $Segundo_apellido, $Regimen, $E_Aseguradora, $Etnia, $Departamento_nac,
            $Municipio_nac, $Departamento_res, $Municipio_res, $Area_res, $Barrio, $Direccion, $Telefono,
            $Celular, $Telefono2, $Con_desplaz, $Con_discap, $Estudia, $Escolaridad, $Correo, $Biologico,
            $Asistio, $Observacion, $Dosis
        );
        $stmt->execute();
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Usuario Vacunación Guardado - Secretaría de Salud</title>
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
            <h2 class="mb-0"><i class="bi bi-check-circle"></i> Usuario de Vacunación Guardado</h2>
        </div>

        <div class="card">
            <div class="card-body text-center">
                <i class="bi bi-check-circle-fill text-success" style="font-size: 4rem;"></i>
                <h3 class="mt-3">¡Registro guardado exitosamente!</h3>
                <p class="lead">Los datos del usuario de vacunación han sido almacenados correctamente.</p>
                
                <div class="mt-4">
                    <a href="Principal.php" class="btn btn-primary">
                        <i class="bi bi-house me-2"></i>Volver al inicio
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