<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<?php 

session_start();
require_once('Connections/remision.php');
mysqli_select_db($remision, $database_remision);

$Tipo_id = $_POST['Tipo_id'] ?? '';
$Identificacion = $_POST['Identificacion'] ?? '';
$Fecha_visita = $_POST['Fecha_visita'] ?? '';
$Fecha_digitacion = $_POST['Fecha_digitacion'] ?? '';
$Edad = $_POST['Edad'] ?? '';
$Programa = $_POST['Programa'] ?? '';
$Institucion_educativa = $_POST['Institucion_educativa'] ?? '';
$Grado = $_POST['Grado'] ?? '';
$Regimen = $_POST['Regimen'] ?? '';
$Aseguradora = $_POST['Aseguradora'] ?? '';
$Observacion_ingreso_aseguradora = $_POST['Observacion_ingreso_aseguradora'] ?? '';
$Observacion_ingreso_salud = $_POST['Observacion_ingreso_salud'] ?? '';

$insertSQL = "INSERT INTO tbl_remision 
						(Tipo_id, 
						Identificacion,
						Fecha_visita,
						Fecha_digitacion,
						Edad,
						Programa,
						Institucion_educativa,
						Grado,
						Regimen,
						Aseguradora,
						Aten_prim_infa,
						Pro_AIEPI,
						Aten_Infancia,
						Aten_Adolescente,
						Joven,
						Aten_adultez,
						Adulto,
						Planificacion,
						Embarazo,
						Cuello_uterino,
						Dete_cancer_pros,
						Dete_cancer_colon,
						Salud_oral,
						Vacunacion, 
						Agudeza_visual,
						Alteraciones_mama, 
						Aseguradora_adicciones,
						Aseguradora_salud_mental,
						Observacion_ingreso_aseguradora,
						Programa_cardio,
						Salud_mental, 
						Adicciones, 
						Ases_psiqui_pac_sin_SGSSS, 
						Sin_sgsss,
						Roedores,
						Vectores,
						Sintom_respiratorio,
						Manipulacion_alimentos,
						Bioseguridad,
						Defi_con_hig_san_hume,
						Vacu_anti_can_fel,
						Red_lactancia,
						Enfermedad_cronica,
						Progra_CAMI,
						Ver_mejor,
						Sonreir_mejor,
						Ayuda_social,
						Red_cuidadores,
						Prue_rap_VIH_Sif_HB,
						Ase_SSyR_PIC,
						Cer_Discapacidad,
						Observacion_ingreso_salud,
						Educacion_primaria, 
						Educacion_secundaria, 
						Edu_cic_lec_esp, 
						Emprendimiento, 
						Cap_empleo, 
						Age_empleo, 
						Cir_solidarios, 
						Sec_muj_asesoria, 
						Embarazo_adolescente, 
						Empoderamiento_mujer, 
						Comedores, 
						Discapacidad,
						Encuesta_SISBEN)
						VALUES  
			
					('".$Tipo_id."',
					'".$Identificacion."',
					'".$Fecha_visita."',
					'".$Fecha_digitacion."',
					'".$Edad."',
					'".$Programa."',
					'".$Institucion_educativa."',
					'".$Grado."',
					'".$Regimen."',
					'".$Aseguradora."',
					'".($_POST['Aten_prim_infa'] ?? '')."',
					'".($_POST['Pro_AIEPI'] ?? '')."',
					'".($_POST['Aten_Infancia'] ?? '')."',
					'".($_POST['Aten_Adolescente'] ?? '')."',
					'".($_POST['Joven'] ?? '')."',
					'".($_POST['Aten_adultez'] ?? '')."',
					'".($_POST['Adulto'] ?? '')."',
					'".($_POST['Planificacion'] ?? '')."',
					'".($_POST['Embarazo'] ?? '')."',
					'".($_POST['Cuello_uterino'] ?? '')."',
					'".($_POST['Dete_cancer_pros'] ?? '')."',
					'".($_POST['Dete_cancer_colon'] ?? '')."',
					'".($_POST['Salud_oral'] ?? '')."',
					'".($_POST['Vacunacion'] ?? '')."',
					'".($_POST['Agudeza_visual'] ?? '')."',
					'".($_POST['Alteraciones_mama'] ?? '')."',
					'".($_POST['Aseguradora_adicciones'] ?? '')."',
					'".($_POST['Aseguradora_salud_mental'] ?? '')."',
					'".$Observacion_ingreso_aseguradora."',
					'".($_POST['Programa_cardio'] ?? '')."',
					'".($_POST['Salud_mental'] ?? '')."',
					'".($_POST['Adicciones'] ?? '')."',
					'".($_POST['Ases_psiqui_pac_sin_SGSSS'] ?? '')."',
					'".($_POST['Sin_sgsss'] ?? '')."',
					'".($_POST['Roedores'] ?? '')."',
					'".($_POST['Vectores'] ?? '')."',
					'".($_POST['Sintom_respiratorio'] ?? '')."',
					'".($_POST['Manipulacion_alimentos'] ?? '')."',
					'".($_POST['Bioseguridad'] ?? '')."',
					'".($_POST['Defi_con_hig_san_hume'] ?? '')."',
					'".($_POST['Vacu_anti_can_fel'] ?? '')."',
					'".($_POST['Red_lactancia'] ?? '')."',
					'".($_POST['Enfermedad_cronica'] ?? '')."',
					'".($_POST['Progra_CAMI'] ?? '')."',
					'".($_POST['Ver_mejor'] ?? '')."',
					'".($_POST['Sonreir_mejor'] ?? '')."',
					'".($_POST['Ayuda_social'] ?? '')."',
					'".($_POST['Red_cuidadores'] ?? '')."',
					'".($_POST['Prue_rap_VIH_Sif_HB'] ?? '')."',
					'".($_POST['Ase_SSyR_PIC'] ?? '')."',
					'".($_POST['Cer_Discapacidad'] ?? '')."',
					'".$Observacion_ingreso_salud."',
					'".($_POST['Educacion_primaria'] ?? '')."',
					'".($_POST['Educacion_secundaria'] ?? '')."',
					'".($_POST['Edu_cic_lec_esp'] ?? '')."',
					'".($_POST['Emprendimiento'] ?? '')."',
						'".($_POST['Cap_empleo'] ?? '')."',
						'".($_POST['Age_empleo'] ?? '')."',
						'".($_POST['Cir_solidarios'] ?? '')."',
						'".($_POST['Sec_muj_asesoria'] ?? '')."',
						'".($_POST['Embarazo_adolescente'] ?? '')."',
						'".($_POST['Empoderamiento_mujer'] ?? '')."',
						'".($_POST['Comedores'] ?? '')."',
						'".($_POST['Discapacidad'] ?? '')."',
						'".($_POST['Encuesta_SISBEN'] ?? '')."')";
						
$Result1 = mysqli_query($remision, $insertSQL) or die(mysqli_error($remision));

 ?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Remisión Guardada - Sistema de Remisiones</title>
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
        </div>
    </nav>

    <div class="container py-5">
        <div class="text-center">
            <i class="bi bi-check-circle-fill text-success" style="font-size: 4rem;"></i>
            <h2 class="mt-3">¡Remisión guardada exitosamente!</h2>
            <p class="lead">Los datos de la remisión han sido almacenados correctamente.</p>
            <div class="mt-4">
                <a href="Busca_usuarios_remision.php" class="btn btn-primary">
                    <i class="bi bi-search me-2"></i>Buscar otra remisión
                </a>
                <a href="Principal.php" class="btn btn-secondary">
                    <i class="bi bi-house me-2"></i>Volver al inicio
                </a>
            </div>
        </div>
    </div>

    <footer class="text-center py-4 mt-5 text-muted">
        <p>&copy; <?= date('Y') ?> Municipio de Envigado - Secretaría de Salud</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
</html>
