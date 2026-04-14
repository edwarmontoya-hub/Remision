<?php
$skipAuth = true;
$pageTitle = 'Buscar Usuario para Remisión';
$pageIcon = 'bi-person-search';

require_once('Connections/remision.php');
require_once('Utils/AuthHelper.php');
requireAuth();

// Obtener listas para combos
$sql_barrios = "SELECT DISTINCT Codigo, descripcion FROM barrios ORDER BY descripcion";
$result_barrios = mysqli_query($remision, $sql_barrios);
$barrios = [];
while ($row = mysqli_fetch_assoc($result_barrios)) {
    $barrios[] = $row;
}

$sexos = ['M' => 'Masculino', 'F' => 'Femenino'];
$tipos_id = ['CC' => 'Cédula de Ciudadanía', 'TI' => 'Tarjeta de Identidad', 'RC' => 'Registro Civil', 'CE' => 'Cédula de Extranjería', 'PA' => 'Pasaporte'];

$identificacion = $_POST['Identificacion'] ?? ($_GET['id'] ?? '');
$usuario = null;
$remisiones = [];

if ($identificacion) {
    $sql = "SELECT * FROM tbl_usuario WHERE Identificacion = ?";
    $stmt = $remision->prepare($sql);
    if ($stmt) {
        $stmt->bind_param("s", $identificacion);
        $stmt->execute();
        $result = $stmt->get_result();
        $usuario = $result->fetch_assoc();
        $stmt->close();
        
        if ($usuario) {
            $sql_rem = "SELECT * FROM tbl_remision WHERE Identificacion = ? ORDER BY Id DESC";
            $stmt2 = $remision->prepare($sql_rem);
            if ($stmt2) {
                $stmt2->bind_param("s", $identificacion);
                $stmt2->execute();
                $result2 = $stmt2->get_result();
                while ($row = $result2->fetch_assoc()) {
                    $remisiones[] = $row;
                }
                $stmt2->close();
            }
        } else {
            header("Location: Ingreso_usuario_remision.php?id=" . urlencode($identificacion));
            exit;
        }
    }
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
        .btn-success {
            background: var(--color-verde);
            border: none;
        }
        .btn-success:hover {
            background: var(--color-naranja);
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--color-naranja);
            box-shadow: 0 0 0 0.2rem rgba(235, 119, 17, 0.2);
        }
        .form-control, .form-select {
            border-radius: 10px;
            padding: 10px 15px;
        }
        .info-label {
            color: var(--color-naranja);
            font-weight: 600;
        }
        .table {
            border-radius: 10px;
            overflow: hidden;
        }
        .table thead th {
            background: var(--color-naranja);
            color: white;
            border: none;
        }
        .table tbody tr:hover {
            background: #f8f9fa;
        }
        .readonly-field {
            background-color: #e9ecef !important;
        }
        .badge-programa {
            background: var(--color-verde);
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
        <?php if ($identificacion && !$usuario): ?>
        <div class="alert alert-warning">
            <i class="bi bi-exclamation-triangle me-2"></i>
            No se encontró usuario con esa identificación.
        </div>
        <?php endif; ?>

        <div class="card mb-4">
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

        <?php if ($usuario): ?>
        
        <form action="guardar_usuario.php" method="POST">
	    <input type="hidden" name="id" value="<?= htmlspecialchars($usuario['Id'] ?? '') ?>">
	    <input type="hidden" name="Identificacion_original" value="<?= htmlspecialchars($usuario['Identificacion'] ?? '') ?>">
            
            <div class="card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-person me-2"></i>Datos del Usuario</span>
                    <button type="submit" class="btn btn-light btn-sm">
                        <i class="bi bi-save me-1"></i>Guardar Cambios
                    </button>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label">Tipo ID:</label>
                            <select name="Tipo_id" class="form-select" disabled>
                                <option value="">Seleccione...</option>
                                <?php foreach ($tipos_id as $cod => $nom): ?>
                                    <option value="<?= $cod ?>" <?= ($usuario['Tipo_id'] ?? '') == $cod ? 'selected' : '' ?>><?= $nom ?></option>
                                <?php endforeach; ?>
                            </select>
		           <input type="hidden" name="Tipo_id" value="<?= htmlspecialchars($usuario['Tipo_id'] ?? '') ?>">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Número ID:</label>
                            <input type="text" class="form-control readonly-field" value="<?= htmlspecialchars($usuario['Identificacion'] ?? '') ?>" readonly>
                	    <input type="hidden" name="Identificacion" value="<?= htmlspecialchars($usuario['Identificacion'] ?? '') ?>">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Primer Nombre:</label>
                            <input type="text" name="Primer_nombre" class="form-control" value="<?= htmlspecialchars($usuario['Primer_nombre'] ?? '') ?>">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Segundo Nombre:</label>
                            <input type="text" name="Segundo_nombre" class="form-control" value="<?= htmlspecialchars($usuario['Segundo_nombre'] ?? '') ?>">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Primer Apellido:</label>
                            <input type="text" name="Primer_apellido" class="form-control" value="<?= htmlspecialchars($usuario['Primer_apellido'] ?? '') ?>">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Segundo Apellido:</label>
                            <input type="text" name="Segundo_apellido" class="form-control" value="<?= htmlspecialchars($usuario['Segundo_apellido'] ?? '') ?>">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Sexo:</label>
                            <select name="Sexo" class="form-select">
                                <option value="">Seleccione...</option>
                                <?php foreach ($sexos as $cod => $nom): ?>
                                    <option value="<?= $cod ?>" <?= ($usuario['Sexo'] ?? '') == $cod ? 'selected' : '' ?>><?= $nom ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Fecha Nac.:</label>
                            <input type="date" name="Fecha_nacimiento" class="form-control" value="<?= htmlspecialchars($usuario['Fecha_nacimiento'] ?? '') ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Dirección:</label>
                            <input type="text" name="Direccion" class="form-control" value="<?= htmlspecialchars($usuario['Direccion'] ?? '') ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Teléfono:</label>
                            <input type="text" name="Telefono" class="form-control" value="<?= htmlspecialchars($usuario['Telefono'] ?? '') ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Celular:</label>
                            <input type="text" name="Celular" class="form-control" value="<?= htmlspecialchars($usuario['Celular'] ?? '') ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Barrio:</label>
                            <select name="Barrio" class="form-select">
                                <option value="">Seleccione...</option>
                                <?php foreach ($barrios as $b): ?>
                                    <option value="<?= $b['Codigo'] ?>" <?= ($usuario['Barrio'] ?? '') == $b['Codigo'] ? 'selected' : '' ?>><?= $b['descripcion'] ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">ID Cotizante:</label>
                            <input type="text" name="Identificacion_cotizante" class="form-control" value="<?= htmlspecialchars($usuario['Identificacion_cotizante'] ?? '') ?>">
                        </div>
                    </div>
                </div>
            </div>
        </form>

        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-file-earmark-medical me-2"></i>Remisiones del Usuario</span>
                <a href="Ingreso_datos_remision.php?id=<?= urlencode($usuario['Identificacion']) ?>" class="btn btn-light btn-sm">
                    <i class="bi bi-plus-circle me-1"></i>Nueva Remisión
                </a>
            </div>
            <div class="card-body">
                <?php if (empty($remisiones)): ?>
                    <p class="text-muted text-center mb-0">
                        <i class="bi bi-inbox" style="font-size: 2rem;"></i><br>
                        No hay remisiones registradas para este usuario.
                    </p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover table-sm">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Tipo ID</th>
                                    <th>Identificación</th>
                                    <th>Fecha Visita</th>
                                    <th>Edad</th>
                                    <th>Programa</th>
                                    <th>Institución Educativa</th>
                                    <th>Grado</th>
                                    <th>Crecimiento y Desarrollo</th>
                                    <th>Joven</th>
                                    <th>Adulto</th>
                                    <th>Planificación</th>
                                    <th>Embarazo</th>
                                    <th>Cuello Uterino</th>
                                    <th>Salud Oral</th>
                                    <th>Vacunación</th>
                                    <th>Agudeza Visual</th>
                                    <th>Alteraciones Mama</th>
                                    <th>Salud Mental</th>
                                    <th>Adicciones</th>
                                    <th>Duplicidad Afiliación</th>
                                    <th>Sin SGSSS</th>
                                    <th>Roedores</th>
                                    <th>Vectores</th>
                                    <th>Manipulación Alimentos</th>
                                    <th>Red Lactancia</th>
                                    <th>Cuidadores</th>
                                    <th>PANI Gestantes</th>
                                    <th>MANA</th>
                                    <th>Obras Públicas</th>
                                    <th>Educación Primaria</th>
                                    <th>Educación Secundaria</th>
                                    <th>Emprendimiento</th>
                                    <th>Formulación Proyectos</th>
                                    <th>Asesoría Jurídica</th>
                                    <th>Embarazo Adolescente</th>
                                    <th>Comedores</th>
                                    <th>Discapacidad</th>
                                    <th>Adulto Mayor</th>
                                    <th>Subsidio Adulto</th>
                                    <th>Fauna Silvestre</th>
                                    <th>Asesoría Ambiente</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($remisiones as $r): ?>
                                <tr>
                                    <td><?= $r['Id'] ?></td>
                                    <td><?= htmlspecialchars($r['Tipo_id'] ?? '') ?></td>
                                    <td><?= htmlspecialchars($r['Identificacion'] ?? '') ?></td>
                                    <td><?= $r['Fecha_visita'] ? date('d/m/Y', strtotime($r['Fecha_visita'])) : '' ?></td>
                                    <td><?= $r['Edad'] ?? '' ?></td>
                                    <td><?= htmlspecialchars($r['Programa'] ?? '') ?></td>
                                    <td><?= htmlspecialchars($r['Institucion_educativa'] ?? '') ?></td>
                                    <td><?= htmlspecialchars($r['Grado'] ?? '') ?></td>
                                    <td><?= htmlspecialchars($r['Crecimiento_desarrollo'] ?? '') ?></td>
                                    <td><?= htmlspecialchars($r['Joven'] ?? '') ?></td>
                                    <td><?= htmlspecialchars($r['Adulto'] ?? '') ?></td>
                                    <td><?= htmlspecialchars($r['Planificacion'] ?? '') ?></td>
                                    <td><?= htmlspecialchars($r['Embarazo'] ?? '') ?></td>
                                    <td><?= htmlspecialchars($r['Cuello_uterino'] ?? '') ?></td>
                                    <td><?= htmlspecialchars($r['Salud_oral'] ?? '') ?></td>
                                    <td><?= htmlspecialchars($r['Vacunacion'] ?? '') ?></td>
                                    <td><?= htmlspecialchars($r['Agudeza_visual'] ?? '') ?></td>
                                    <td><?= htmlspecialchars($r['Alteraciones_mama'] ?? '') ?></td>
                                    <td><?= htmlspecialchars($r['Salud_mental'] ?? '') ?></td>
                                    <td><?= htmlspecialchars($r['Adicciones'] ?? '') ?></td>
                                    <td><?= htmlspecialchars($r['Duplicidad_afiliacion'] ?? '') ?></td>
                                    <td><?= htmlspecialchars($r['Sin_sgsss'] ?? '') ?></td>
                                    <td><?= htmlspecialchars($r['Roedores'] ?? '') ?></td>
                                    <td><?= htmlspecialchars($r['Vectores'] ?? '') ?></td>
                                    <td><?= htmlspecialchars($r['Manipulacion_alimentos'] ?? '') ?></td>
                                    <td><?= htmlspecialchars($r['Red_lactancia'] ?? '') ?></td>
                                    <td><?= htmlspecialchars($r['Cuidadores'] ?? '') ?></td>
                                    <td><?= htmlspecialchars($r['Pani_gestantes'] ?? '') ?></td>
                                    <td><?= htmlspecialchars($r['Mana'] ?? '') ?></td>
                                    <td><?= htmlspecialchars($r['Obras_publicas'] ?? '') ?></td>
                                    <td><?= htmlspecialchars($r['Educacion_primaria'] ?? '') ?></td>
                                    <td><?= htmlspecialchars($r['Educacion_secundaria'] ?? '') ?></td>
                                    <td><?= htmlspecialchars($r['Emprendimiento'] ?? '') ?></td>
                                    <td><?= htmlspecialchars($r['Formulacion_proyecto'] ?? '') ?></td>
                                    <td><?= htmlspecialchars($r['Asesoria_juridica'] ?? '') ?></td>
                                    <td><?= htmlspecialchars($r['Embarazo_adolescente'] ?? '') ?></td>
                                    <td><?= htmlspecialchars($r['Comedores'] ?? '') ?></td>
                                    <td><?= htmlspecialchars($r['Discapacidad'] ?? '') ?></td>
                                    <td><?= htmlspecialchars($r['Adulto_mayor'] ?? '') ?></td>
                                    <td><?= htmlspecialchars($r['Subsidio_adulto'] ?? '') ?></td>
                                    <td><?= htmlspecialchars($r['Fauna_silvestre'] ?? '') ?></td>
                                    <td><?= htmlspecialchars($r['Asesoria_ambiente'] ?? '') ?></td>
                                    <td>
                                        <a href="Actualiza_remision.php?id=<?= $r['Id'] ?>" class="btn btn-sm btn-primary">
                                            <i class="bi bi-eye"></i> Ver
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        
        <?php endif; ?>
    </main>

    <footer class="text-center py-4 mt-5 text-muted">
        <p>&copy; <?= date('Y') ?> Municipio de Envigado - Secretaría de Salud</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
