<?php
$skipAuth = true;
$pageTitle = 'Ingreso de Nueva Remisión';
$pageIcon = 'bi-plus-circle';

require_once('Connections/remision.php');
require_once('Utils/AuthHelper.php');
requireAuth();

mysqli_select_db($remision, $database_remision);

$editFormAction = "Ingreso_exitoso_remision.php";

$identificacion = $_GET['id'] ?? ($_POST['Identificacion'] ?? '');
$query_Recordset1 = "SELECT * FROM tbl_usuario WHERE Identificacion='" . $identificacion . "'";
$Recordset1 = mysqli_query($remision, $query_Recordset1) or die(mysqli_error($remision));
$row_Recordset1 = mysqli_fetch_assoc($Recordset1);
$totalRows_Recordset1 = mysqli_num_rows($Recordset1);

$sql_eps = "SELECT DISTINCT nombre_eps FROM eps WHERE Estado = 'Activo' ORDER BY nombre_eps";
$result_eps = mysqli_query($remision, $sql_eps);
$eps_list = [];
while ($row = mysqli_fetch_assoc($result_eps)) {
    $eps_list[] = $row['nombre_eps'];
}

function getValue($row, $key) {
    return isset($row[$key]) ? htmlspecialchars($row[$key]) : '';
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
            padding: 20px 0;
            margin-bottom: 20px;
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
            padding: 8px 12px;
        }
        .section-header {
            background: var(--color-verde);
            color: white;
            padding: 10px 15px;
            border-radius: 10px;
            margin: 20px 0 15px 0;
            font-weight: bold;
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
            <a href="Busca_usuarios_remision.php" class="text-white"><i class="bi bi-arrow-left"></i> Volver</a>
        </div>
    </div>

    <main class="container pb-5">
        <form action="<?= $editFormAction ?>" method="POST" name="form1" id="form1">
            <input type="hidden" name="Tipo_id" value="<?= getValue($row_Recordset1, 'Tipo_id') ?>">
            <input type="hidden" name="Primer_nombre" value="<?= getValue($row_Recordset1, 'Primer_nombre') ?>">
            <input type="hidden" name="Segundo_nombre" value="<?= getValue($row_Recordset1, 'Segundo_nombre') ?>">
            <input type="hidden" name="Primer_apellido" value="<?= getValue($row_Recordset1, 'Primer_apellido') ?>">
            <input type="hidden" name="Segundo_apellido" value="<?= getValue($row_Recordset1, 'Segundo_apellido') ?>">
            <input type="hidden" name="Sexo" value="<?= getValue($row_Recordset1, 'Sexo') ?>">
            <input type="hidden" name="Fecha_nacimiento" value="<?= getValue($row_Recordset1, 'Fecha_nacimiento') ?>">
            <input type="hidden" name="Identificacion_cotizante" value="<?= getValue($row_Recordset1, 'Identificacion_cotizante') ?>">
            <input type="hidden" name="Direccion" value="<?= getValue($row_Recordset1, 'Direccion') ?>">
            <input type="hidden" name="Telefono" value="<?= getValue($row_Recordset1, 'Telefono') ?>">
            <input type="hidden" name="Celular" value="<?= getValue($row_Recordset1, 'Celular') ?>">
            <input type="hidden" name="Barrio" value="<?= getValue($row_Recordset1, 'Barrio') ?>">
            
            <div class="card mb-4">
                <div class="card-header">
                    <i class="bi bi-person me-2"></i>Datos del Usuario
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Tipo Identificación:</label>
                            <input type="text" class="form-control" value="<?= getValue($row_Recordset1, 'Tipo_id') ?>" readonly>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Identificación:</label>
                            <input type="text" name="Identificacion" class="form-control" value="<?= getValue($row_Recordset1, 'Identificacion') ?>" readonly>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Identificación Cotizante:</label>
                            <input type="text" class="form-control" value="<?= getValue($row_Recordset1, 'Identificacion_cotizante') ?>" readonly>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Dirección:</label>
                            <input type="text" class="form-control" value="<?= getValue($row_Recordset1, 'Direccion') ?>" readonly>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Teléfono:</label>
                            <input type="text" class="form-control" value="<?= getValue($row_Recordset1, 'Telefono') ?>" readonly>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Celular:</label>
                            <input type="text" class="form-control" value="<?= getValue($row_Recordset1, 'Celular') ?>" readonly>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Barrio:</label>
                            <input type="text" class="form-control" value="<?= getValue($row_Recordset1, 'Barrio') ?>" readonly>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header">
                    <i class="bi bi-info-circle me-2"></i>Datos de la Remisión
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Fecha de Captación:</label>
                            <input type="date" name="Fecha_visita" id="Fecha_visita" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Fecha de Digitación:</label>
                            <input type="date" name="Fecha_digitacion" id="Fecha_digitacion" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Edad:</label>
                            <input type="text" name="Edad" id="Edad" class="form-control" readonly>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Programa:</label>
                            <select name="Programa" id="Programa" class="form-select" required>
                                <option value="">Seleccione...</option>
                                <option value="Empresa saludable">Empresa saludable</option>
                                <option value="Barrio saludable">Barrio saludable</option>
                                <option value="Escuela saludable - Hábitos">Escuela saludable - Hábitos</option>
                                <option value="Programa Salud Oral">Programa Salud Oral</option>
                                <option value="Cuidadores">Cuidadores</option>
                                <option value="Programa familia">Programa familia</option>
                                <option value="Programa ECNT">Programa ECNT</option>
                                <option value="Institución Saludable">Institución Saludable</option>
                                <option value="Programa AIEPI">Programa AIEPI</option>
                                <option value="Programa SSYR - VIH">Programa SSYR - VIH</option>
                                <option value="Desparasitación">Desparasitación</option>
                                <option value="Programa salud visual">Programa salud visual</option>
                                <option value="Gestión">Gestión</option>
                                <option value="Discapacidad">Discapacidad</option>
                                <option value="Otros programas del PIC">Otros programas del PIC</option>
                                <option value="Salud mental y adicciones">Salud mental y adicciones</option>
                                <option value="Programa EBS">Programa EBS</option>
                                <option value="CDI">CDI</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Institución Educativa:</label>
                            <input type="text" name="Institucion_educativa" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Grado:</label>
                            <input type="text" name="Grado" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Régimen:</label>
                            <select name="Regimen" id="Regimen" class="form-select" required>
                                <option value="">Seleccione...</option>
                                <option value="Contributivo">Contributivo</option>
                                <option value="Subsidiado">Subsidiado</option>
                                <option value="Pobre sin subsidio">Pobre sin subsidy</option>
                                <option value="Especial">Especial</option>
                                <option value="Particular">Particular</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Aseguradora:</label>
                            <select name="Aseguradora" id="Aseguradora" class="form-select" required>
                                <option value="">Seleccione...</option>
                                <?php foreach ($eps_list as $eps): ?>
                                    <option value="<?= $eps ?>"><?= $eps ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <?php
            $opciones = ['', 'Remitido'];
            ?>

            <div class="card mb-4">
                <div class="card-header">
                    <i class="bi bi-heart-pulse me-2"></i>Programas de Detección Temprana y Protección Específica
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-sm">
                            <tbody>
                                <?php
                                $programas_pyp = [
                                    'Aten_prim_infa' => '1. Atención en salud primera Infancia (8 días a 5 años)',
                                    'Pro_AIEPI' => '2. Programa AIEPI (IRA - EDA) < 5 años',
                                    'Aten_Infancia' => '3. Atención en salud a la Infancia (6 a 11 años)',
                                    'Aten_Adolescente' => '4. Atención en salud a la Adolescencia (12 a 17 años)',
                                    'Joven' => '5. Detección temprana de alteraciones del joven (18 a 29 años)',
                                    'Aten_adultez' => '6. Atención en salud a la Adultez (29 a 59 años)',
                                    'Adulto' => '7. Atención en salud a la Vejez (60 años y más)',
                                    'Planificacion' => '8. Atención en planificación familiar y anticoncepción',
                                    'Embarazo' => '9. Atención para Cuidado prenatal',
                                    'Cuello_uterino' => '10. Detección temprana de alteraciones de cuello uterino',
                                    'Dete_cancer_pros' => '11. Detección temprana de cáncer de prostata',
                                    'Dete_cancer_colon' => '12. Detección temprana de cáncer de colon',
                                    'Salud_oral' => '13. Atención en Salud Bucal',
                                    'Vacunacion' => '14. Vacunación según esquema',
                                    'Agudeza_visual' => '15. Valoración de alteraciones agudeza visual',
                                    'Alteraciones_mama' => '16. Detección temprana de alteraciones de mama',
                                    'Aseguradora_adicciones' => '17. Adicciones',
                                    'Aseguradora_salud_mental' => '18. Atención en salud mental EAPB',
                                    'Programa_cardio' => '19. Programa Cardiovascular EAPB'
                                ];
                                foreach ($programas_pyp as $key => $label): ?>
                                <tr>
                                    <td style="width: 70%;"><?= $label ?></td>
                                    <td>
                                        <select name="<?= $key ?>" class="form-select form-select-sm">
                                            <option value="">Seleccione...</option>
                                            <?php foreach ($opciones as $opcion): ?>
                                            <option value="<?= $opcion ?>"><?= $opcion ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                                <tr>
                                    <td>Observaciones Ingreso:</td>
                                    <td><input type="text" name="Observacion_ingreso_aseguradora" class="form-control form-control-sm"></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header">
                    <i class="bi bi-hospital me-2"></i>Secretaría de Salud
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-sm">
                            <tbody>
                                <?php
                                $programas_ss = [
                                    'Salud_mental' => '20. Sumate a la vida, prevención del suicidio',
                                    'Adicciones' => '21. Consumo sustancias psicoactivas y/o abuso OH',
                                    'Ases_psiqui_pac_sin_SGSSS' => '22. Asesoría en Salud Mental',
                                    'Sin_sgsss' => '23. Sin SGSSS',
                                    'Roedores' => '24. Infestación de Roedores',
                                    'Vectores' => '25. Vectores',
                                    'Sintom_respiratorio' => '26. Sintomático Respiratorio (TB)',
                                    'Manipulacion_alimentos' => '27. Curso de Manipulación de alimentos',
                                    'Bioseguridad' => '28. Curso de Bioseguridad',
                                    'Defi_con_hig_san_hume' => '29. Deficientes condiciones higiénico sanitarias',
                                    'Vacu_anti_can_fel' => '30. Vacunación antirrábica caninos y felinos',
                                    'Red_lactancia' => '31. Red de lactancia materna',
                                    'Progra_CAMI' => '32. Programa CAMI',
                                    'Ver_mejor' => '33. Salud Visual',
                                    'Sonreir_mejor' => '34. Salud Oral',
                                    'Enfermedad_cronica' => '35. Programa de Enfer Cron PIC',
                                    'Ayuda_social' => '36. Centro de Ayudas Sociales',
                                    'Red_cuidadores' => '37. Red cuidadores',
                                    'Prue_rap_VIH_Sif_HB' => '38. Pruebas rápidas VIH-Sífilis-HB',
                                    'Ase_SSyR_PIC' => '39. Asesorías en SSyR - PIC',
                                    'Cer_Discapacidad' => '40. Certificación de Discapacidad'
                                ];
                                foreach ($programas_ss as $key => $label): ?>
                                <tr>
                                    <td style="width: 70%;"><?= $label ?></td>
                                    <td>
                                        <select name="<?= $key ?>" class="form-select form-select-sm">
                                            <option value="">Seleccione...</option>
                                            <?php foreach ($opciones as $opcion): ?>
                                            <option value="<?= $opcion ?>"><?= $opcion ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                                <tr>
                                    <td>Observación:</td>
                                    <td><input type="text" name="Observacion_ingreso_salud" class="form-control form-control-sm"></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header">
                    <i class="bi bi-book me-2"></i>Secretaría de Educación
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-sm">
                            <tbody>
                                <?php
                                $programas_edu = [
                                    'Educacion_primaria' => '41. Educación: Programa de Atencion Integral a la Primera Infancia',
                                    'Educacion_secundaria' => '42. Educación regular de transición a once',
                                    'Edu_cic_lec_esp' => '43. Educación Ciclos Lectivos Especiales (CLEI)'
                                ];
                                foreach ($programas_edu as $key => $label): ?>
                                <tr>
                                    <td style="width: 70%;"><?= $label ?></td>
                                    <td>
                                        <select name="<?= $key ?>" class="form-select form-select-sm">
                                            <option value="">Seleccione...</option>
                                            <?php foreach ($opciones as $opcion): ?>
                                            <option value="<?= $opcion ?>"><?= $opcion ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header">
                    <i class="bi bi-briefcase me-2"></i>Secretaría de Desarrollo Económico
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-sm">
                            <tbody>
                                <?php
                                $programas_de = [
                                    'Emprendimiento' => '44. formación para el emprendimiento',
                                    'Cap_empleo' => '45. Capacitación para el empleo',
                                    'Age_empleo' => '46. Agencia pública de empleo',
                                    'Cir_solidarios' => '47. Círculos solidarios'
                                ];
                                foreach ($programas_de as $key => $label): ?>
                                <tr>
                                    <td style="width: 70%;"><?= $label ?></td>
                                    <td>
                                        <select name="<?= $key ?>" class="form-select form-select-sm">
                                            <option value="">Seleccione...</option>
                                            <?php foreach ($opciones as $opcion): ?>
                                            <option value="<?= $opcion ?>"><?= $opcion ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header">
                    <i class="bi bi-person-heart me-2"></i>Secretaría de la Mujer
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-sm">
                            <tbody>
                                <?php
                                $programas_sm = [
                                    'Sec_muj_asesoria' => '48. Secretaría de la Mujer: Asesoría jurídica y psicológica',
                                    'Embarazo_adolescente' => '49. Embarazo en adolescente',
                                    'Empoderamiento_mujer' => '50. Empoderamiento y autonomía económica de las mujeres'
                                ];
                                foreach ($programas_sm as $key => $label): ?>
                                <tr>
                                    <td style="width: 70%;"><?= $label ?></td>
                                    <td>
                                        <select name="<?= $key ?>" class="form-select form-select-sm">
                                            <option value="">Seleccione...</option>
                                            <?php foreach ($opciones as $opcion): ?>
                                            <option value="<?= $opcion ?>"><?= $opcion ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header">
                    <i class="bi bi-people me-2"></i>Secretaría de Bienestar Social
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-sm">
                            <tbody>
                                <?php
                                $programas_bs = [
                                    'Comedores' => '51. Comedores comunitarios',
                                    'Discapacidad' => '52. Programa Discapacidad',
                                    'Encuesta_SISBEN' => '53. Encuesta SISBEN'
                                ];
                                foreach ($programas_bs as $key => $label): ?>
                                <tr>
                                    <td style="width: 70%;"><?= $label ?></td>
                                    <td>
                                        <select name="<?= $key ?>" class="form-select form-select-sm">
                                            <option value="">Seleccione...</option>
                                            <?php foreach ($opciones as $opcion): ?>
                                            <option value="<?= $opcion ?>"><?= $opcion ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header">
                    <i class="bi bi-briefcase me-2"></i>Secretaría de Desarrollo Económico
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-sm">
                            <tbody>
                                <?php
                                $programas_de = [
                                    'Emprendimiento' => '44. Formación para el emprendimiento',
                                    'Cap_empleo' => '45. Capacitación para el empleo',
                                    'Age_empleo' => '46. Agencia pública de empleo',
                                    'Cir_solidarios' => '47. Círculos solidarios'
                                ];
                                foreach ($programas_de as $key => $label): ?>
                                <tr>
                                    <td style="width: 70%;"><?= $label ?></td>
                                    <td>
                                        <select name="<?= $key ?>" class="form-select form-select-sm">
                                            <option value="">Seleccione...</option>
                                            <?php foreach ($opciones as $opcion): ?>
                                            <option value="<?= $opcion ?>"><?= $opcion ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header">
                    <i class="bi bi-person-heart me-2"></i>Secretaría de la Mujer
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-sm">
                            <tbody>
                                <?php
                                $programas_sm = [
                                    'Sec_muj_asesoria' => '48. Secretaría de la Mujer: Asesoría jurídica y psicológica',
                                    'Embarazo_adolescente' => '49. Embarazo en adolescente',
                                    'Empoderamiento_mujer' => '50. Empoderamiento y autonomía económica de las mujeres'
                                ];
                                foreach ($programas_sm as $key => $label): ?>
                                <tr>
                                    <td style="width: 70%;"><?= $label ?></td>
                                    <td>
                                        <select name="<?= $key ?>" class="form-select form-select-sm">
                                            <option value="">Seleccione...</option>
                                            <?php foreach ($opciones as $opcion): ?>
                                            <option value="<?= $opcion ?>"><?= $opcion ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header">
                    <i class="bi bi-people me-2"></i>Secretaría de Bienestar Social
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-sm">
                            <tbody>
                                <?php
                                $programas_bs = [
                                    'Comedores' => '51. Comedores comunitarios',
                                    'Discapacidad' => '52. Programa Discapacidad',
                                    'Encuesta_SISBEN' => '53. Encuesta SISBEN'
                                ];
                                foreach ($programas_bs as $key => $label): ?>
                                <tr>
                                    <td style="width: 70%;"><?= $label ?></td>
                                    <td>
                                        <select name="<?= $key ?>" class="form-select form-select-sm">
                                            <option value="">Seleccione...</option>
                                            <?php foreach ($opciones as $opcion): ?>
                                            <option value="<?= $opcion ?>"><?= $opcion ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-2"></i>Guardar Remisión
                </button>
                <a href="Busca_usuarios_remision.php" class="btn btn-secondary">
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
        function Fedad() {
            var fecha = new Date(document.getElementById('Fecha_nacimiento').value);
            var hoy = new Date(document.getElementById('Fecha_visita').value);
            if (fecha && hoy && !isNaN(fecha) && !isNaN(hoy)) {
                var ed = parseInt((hoy - fecha) / 365 / 24 / 60 / 60 / 1000);
                if (!isNaN(ed)) {
                    document.getElementById('Edad').value = ed;
                    return ed;
                }
            }
            return null;
        }

        document.getElementById('Fecha_visita').addEventListener('change', Fedad);
    </script>
</body>
</html>
<?php
mysqli_free_result($Recordset1);
?>
