<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<!-- <meta http-equiv="Content-Type" content="text/html; charset=utf-8" /> -->
<title>REPORTE REMISIONES</title>
</head>

<body>

<?php
echo "INFORME POR USUARIO";
//echo "xxx:".$_POST["destino"];

if ($_POST["destino"] == "Excel") header("Content-Disposition: attachment; filename=export.xls");

	require_once('../Connections/remision.php');
	mysqli_select_db($remision, $database_remision);
	

	$sql = "SELECT DISTINCT u.Tipo_id, u.Identificacion, u.Primer_nombre, u.Segundo_nombre, u.Primer_apellido, u.Segundo_apellido, u.Sexo, u.Fecha_nacimiento, u.Identificacion_cotizante, u.Direccion, u.Telefono, u.Celular, u.Barrio
			FROM tbl_usuario u
			 WHERE u.Identificacion = ".$_POST["IDENTIFICACION"]."
			 ORDER BY u.Primer_nombre";
	// 			AND r.Joven = ".$_POST["Combo_Joven"]."
	// WHERE u.Identificacion = r.Identificacion and r.Identificacion = ".$_POST["IDENTIFICACION"]." and r.Crecimiento_desarrollo = 'Remitido'
	
	$regs = mysqli_query($remision, $sql) or die('La consulta fall&oacute;: ' . mysql_error());
	//$fila = mysql_fetch_assoc($regs);
	//$numRegs = mysql_num_rows($regs);
	
		//$sql = "SELECT u.identificacion, u.Primer_nombre, u.Primer_apellido, r.Crecimiento_desarrollo, r.Joven
		//	FROM tbl_usuario u, tbl_remision r
		//	 WHERE u.Identificacion = r.Identificacion and r.Identificacion = ".$_POST["IDENTIFICACION"]."
		//	 ORDER BY u.Primer_nombre";
	?>
    
    <table border="1" cellpadding="4" cellspacing="0">
    <tr>
    	<td>TIPO DE IDENTIFICACIÓN</td>
		<td>NUMERO DE IDENTIFICACIÓN</td>
        <td>PRIMER NOMBRE</td>
		<td>SEGUNDO NOMBRE</td>
        <td>PRIMER APELLIDO</td>
		<td>SEGUNDO APELLIDO</td>
		<td>SEXO</td>
		<td>FECHA DE NACIMIENTO</td>
		<td>IDENTIFICACION DEL COTIZANTE</td>
		<td>DIRECCION</td>
		<td>TELEFONO</td>
		<td>CELULAR</td>
		<td>BARRIO</td>
		
    </tr>
        
    <?php
	
	while($linea = mysqli_fetch_array($regs))
	{ 
		?>
        <tr>
    	<td><?php echo $linea["Tipo_id"] ?></td>
		<td><?php echo $linea["Identificacion"] ?></td>
        <td><?php echo $linea["Primer_nombre"] ?></td>
		<td><?php echo $linea["Segundo_nombre"] ?></td>
		<td><?php echo $linea["Primer_apellido"] ?></td>
		<td><?php echo $linea["Segundo_apellido"] ?></td>
		<td><?php echo $linea["Sexo"] ?></td>
		<td><?php echo $linea["Fecha_nacimiento"] ?></td>
		<td><?php echo $linea["Identificacion_cotizante"] ?></td>
		<td><?php echo $linea["Direccion"] ?></td>
		<td><?php echo $linea["Telefono"] ?></td>
		<td><?php echo $linea["Celular"] ?></td>
		<td><?php echo $linea["Barrio"] ?></td>
		
        </tr>
        <?php
    } 
	
?>

    </table>
<p>

<?php

if ($_POST["destino"] == "Excel") header("Content-Disposition: attachment; filename=export.xls");

	require_once('../Connections/remision.php');
	mysqli_select_db($remision, $database_remision);
	
	$sql = "SELECT u.identificacion, r.*
			FROM tbl_usuario u, tbl_remision r
			 WHERE u.Identificacion = r.Identificacion and r.Identificacion = ".$_POST["IDENTIFICACION"]."
			 ORDER BY u.Primer_nombre";
	// 			AND r.Joven = ".$_POST["Combo_Joven"]."
	// WHERE u.Identificacion = r.Identificacion and r.Identificacion = ".$_POST["IDENTIFICACION"]." and r.Crecimiento_desarrollo = 'Remitido'
	$regs = mysqli_query($remision, $sql) or die('La consulta fall&oacute;: ' . mysql_error());
	//$fila = mysql_fetch_assoc($regs);
	//$numRegs = mysql_num_rows($regs);
	
	?>
    
    <table border="1" cellpadding="4" cellspacing="0">
    <tr>
	
	<B>DETALLE DE REMISIONES POR USUARIO </B>
	
	<td>Fecha de captación</td>
		<td>Fecha de digitación</td>
		<td>Edad</td>
		<td>Programa</td>
		<td>Institucion educativa</td>
		<td>Grado</td>
		<td>Regimen</td>
		<td>Aseguradora</td>
		
		<!--Aseguradoras -->
		
		<td>1. Atención en salud primera Infancia (8 dias a 5 años)</td>
		<td>Fecha actualización Atención en salud primera Infancia (8 dias a 5 años)</td>
  <td>2. Programa AIEPI (IRA - EDA) < 5 años</td>
		<td>Fecha Programa AIEPI (IRA - EDA)</td>

		<td>3. Atención en salud a la Infancia (6 a 11 años)</td>
		<td>Fecha actualización Atención en salud a la Infancia (6 a 11 años)</td>
		<td>4. Atención en salud a la Adolescencia (12 a 17 años)</td>
		<td>Fecha actualización Atención en salud a la Adolescencia (12 a 17 años)</td>
		<td>5. Detección temprana de alteraciones del joven (18 a 29 años)</td>
		<td>Fecha actualización Detección temprana de alteraciones del joven (18 a 29 años)</td>
		<td>6. Atención en salud a la Adultez (29 a 59 años)</td>
		<td>Fecha actualización Atención en salud a la Adultez (29 a 59 años)</td>
		<td>7. Atención en salud a la Vejez (60 años y mas)</td>
		<td>Fecha actualización Atención en salud a la Vejez (60 años y mas)</td>
		<td>8. Atención en planificación familiar y anticoncepción (14 a 59 años para las mujeres y  de 14 en adelante para los hombres)</td>
		<td>Fecha actualización Atención en planificación familiar y anticoncepción (14 a 59 años para las mujeres y  de 14 en adelante para los hombres)</td>
		<td>9. Atención para Cuidado prenatal</td>
		<td>Fecha actualización Atención para Cuidado prenatal</td>
		<td>10. Detección temprana de alteraciones de cuello uterino (25 a 69 años) y Tamizaje de oportunidad (después de los 20 según factores de riesgo)</td>
		<td>Fecha actualización Detección temprana de alteraciones de cuello uterino (25 a 69 años) y Tamizaje de oportunidad (después de los 20 según factores de riesgo)</td>
		<td>11. Detección temprana de cáncer de próstata (a partir de los 50 cada 2 años)</td>
		<td>Fecha actualización Detección temprana de cáncer de próstata (a partir de los 50 cada 2 años)</td>
    <td>12.Detección temprana de cáncer de colon (> 45 años cada 5 años)</td>
		<td>Fecha Detección temprana de cáncer de colon (> 45 años cada 5 años)</td>
    <td>13. Atención en Salud Bucal</td>
		<td>Fecha actualización Atención en Salud Bucal</td>
		<td>14. Vacunación según esquema</td>
		<td>Fecha actualización Vacunación según esquema</td>
		<td>15. Valoración de alteraciones agudeza visual</td>
		<td>Fecha actualización Valoración de alteraciones agudeza visual</td>
		<td>16. Detección temprana de alteraciones de mama (40 años y más examen clínico y a partir de los 50 mamografía cada 2 años)</td>
		<td>Fecha actualización Detección temprana de alteraciones de mama (40 años y más examen clínico y a partir de los 50 mamografía cada 2 años)</td>
		<td>17. Adicciones</td>
		<td>Fecha actualización Adicciones</td>
		<td>18. Atención en salud mental EAPB</td>
		<td>Fecha actualización Atención en salud mental EAPB</td>
		<td>19. Programa Cardiovascular EAPB</td>
		<td>Fecha actualización Programa Cardiovascular EAPB</td>
		<td>Observación Ingreso Aseguradora</td>
		<td>Observación Respuesta Aseguradora</td>
		
		<!--Secretaria de Salud Adicciones -->
		<td>20. Sumate a la vida, prevencion del suicidio (ideacion o intento)</td>
		<td>Fecha actualización Sumate a la vida, prevencion del suicidio (ideacion o intento)</td>
		<td>21. Consumo sustancias psicoactivas y/o abuso OH</td>
		<td>Fecha actualización Consumo sustancias psicoactivas y/o abuso OH</td>
		<td>22. Asesoría en Salud Mental</td>
		<td>Fecha actualización Asesoría psiquiátrica paciente descompesando sin SGSSS.</td>
		<td>Observación Respuesta Secretaria de Salud - Adicciones</td>
		
		<!--Secretaria de Salud Aseguramiento -->
		<td>23. Sin SGSSS</td>
		<td>Fecha actualización Sin SGSSS</td>
		<td>Observación Respuesta Secretaria de Salud - Aseguramiento</td>
		
		<!--Secretaria de Salud Control de factores de riesgo -->
		<td>24. Infestación de Roedores (Comunidad)</td>
		<td>Fecha actualización Infestación de Roedores (Comunidad)</td>
		<td>25. Vectores</td>
		<td>Fecha actualización Vectores</td>
	<td>26. Sintomático Respiratorio (TB)</td>
		<td>Fecha Sintomático Respiratorio (TB)</td>
		<td>27. Curso de Manipulación de alimentos *periodos de inscripcion</td>
		<td>Fecha actualización Curso de Manipulación de alimentos *periodos de inscripcion</td>
		<td>28. Curso de Bioseguridad *periodos de inscripcion</td>
		<td>Fecha actualización Curso de Bioseguridad *periodos de inscripcion</td>
		<td>29. Deficientes condiciones higiénico sanitarias y/o humedades graves en viviendas</td>
		<td>Fecha actualización Deficientes condiciones higiénico sanitarias y/o humedades graves en viviendas</td>
		<td>30. Vacunación antirrábica caninos y felinos</td>
		<td>Fecha actualización Vacunación antirrábica caninos y felinos</td>
		<td>Observación Respuesta Secretaria de Salud - Control de Factores de Riesgo</td>
		
		<!--Secretaria de Salud Seguridad Alimentaria -->
		<td>31. Red de lactancia materna</td>
		<td>Fecha actualización Red de lactancia materna</td>
		<td>32. Programa CAMI, Complemetación Alimentaria Materno Infantil.</td>
		<td>Fecha actualización Programa CAMI, Complemetación Alimentaria Materno Infantil.</td>
		<td>Observación Respuesta Secretaria de Salud - Seguridad Alimentaria</td>

		<!--Secretaria de Salud Gestion de servicios -->
		<td>33. Salud Visual (periodo de inscripcion)</td>
		<td>Fecha actualización Salud Visual (periodo de inscripcion)</td>
		<td>34. Salud Oral (periodo de inscripcion)</td>
		<td>Fecha actualización Salud Oral (periodo de inscripcion)</td>
		<td>Observación Respuesta Secretaria de Salud - Gestion de Servicios en Salud</td>
		
		<!--Secretaria de Salud Salud Publica -->
		<td>36. Centro de Ayudas Sociales (Equipos locomocion y pañales)</td>
		<td>Fecha actualización Centro de Ayudas Sociales (Equipos locomocion y pañales)</td>
		<td>37. Red cuidadores (zonas 3, 6, 7, 8 y 9) *periodos de inscripcion</td>
		<td>Fecha actualización Red cuidadores (zonas 3, 6, 7, 8 y 9) *periodos de inscripcion</td>
	<td>40. Certificacion de Discapacidad</td>
		<td>Fecha Certificacion de Discapacidad</td>

		<td>Observación Respuesta Secretaria de Salud - Salud Publica</td>
		
		<!--HMUA -->
		<td>35. Programa de Enfer Cron PIC (HTA,DM,EPOC,Obesidad)</td>
		<td>Fecha actualización Programa de Enfer Cron PIC (HTA,DM,EPOC,Obesidad)</td>
		<td>38. Pruebas rápidas VIH- Sífilis- HB (HsH-TRANS-TS)- PIC</td>
		<td>Fecha actualización Pruebas rápidas VIH- Sífilis- HB (HsH-TRANS-TS)- PIC</td>
		<td>39. Asesorías en SSyR - PIC</td>
		<td>Fecha actualización Asesorías en SSyR - PIC</td>

		<td>Observación Respuesta HMUA</td>
		
		<!--Secretaria Educacion -->
		<td>41. Educación: Programa de Atencion Integral a la Primera Infancia (< 5 años).</td>
		<td>Fecha actualización Educación: Programa de Atencion Integral a la Primera Infancia (< 5 años).</td>
		<td>42. Educacion regular de transicion a once (6 ños a 16 años).</td>
		<td>Fecha actualización Educacion regular de transicion a once (6 ños a 16 años).</td>
		<td>43. Educación Ciclos Lectivos Especiales (CLEI): adultos o personas en condicion de extra edad.</td>
		<td>Fecha actualización Educación Ciclos Lectivos Especiales (CLEI): adultos o personas en condicion de extra edad.</td>
		<td>Observación de respuesta Secretaría de Educación</td>
		
		<!--Secretaria Desarrollo Economico -->
		<td>44. Formación para el emprendimiento</td>
		<td>Fecha actualización Formación para el emprendimiento</td>
    <td>45. Capacitación para el empleo</td>
		<td>Fecha Capacitación para el empleo </td>
    <td>46. Agencia pública de empleo (Intermediación laboral)</td>
		<td>Fecha Agencia pública de empleo (Intermediación laboral)</td>
    <td>47. Círculos solidarios (microfinanzas para emprendedores)</td>
		<td>Fecha Círculos solidarios (microfinanzas para emprendedores)</td>
		<td>Observación respuesta Secretaría de Desarrollo Economico</td>
		
		<!--Secretaria de la mujer -->
    <td>48.Secretaría de la Mujer: Asesoría jurídica y psicológica con enfoque de género (mujeres violentadas)</td>
		<td>Fecha Secretaría de la Mujer: Asesoría jurídica y psicológica con enfoque de género (mujeres violentadas)</td>
		<td>49. Embarazo en adolescente</td>
		<td>Fecha actualización Embarazo en adolescente</td>
    <td>50. Empoderamiento y autonomía económica de las mujeres (víctimas de violencia - madres cabeza de familia)</td>
		<td>Fecha Empoderamiento y autonomía económica de las mujeres (víctimas de violencia - madres cabeza de familia)</td>
		<td>Observación respuesta Secretaría de Equidad de Genero</td>
		
		<!--Secretaria Bienestar social -->
		<td>51. Comedores  comunitarios</td>
		<td>Fecha actualización Comedores  comunitarios</td>
		<td>52. Programa Discapacidad</td>
		<td>Fecha actualización Programa Discapacidad</td>
    <td>53. Encuesta SISBEN</td>
		<td>Fecha Encuesta SISBEN</td>

		<td>Observación Respuesta Secretaría de Bienestar Social</td>
       
    </tr>
        
    <?php
	
	while($linea = mysqli_fetch_array($regs))
	{ 
		?>
        <tr>
    	<td><?php echo $linea["Fecha_visita"] ?></td>
		<td><?php echo $linea["Fecha_digitacion"] ?></td>
		<td><?php echo $linea["Edad"] ?></td>
		<td><?php echo $linea["Programa"] ?></td>
		<td><?php echo $linea["Institucion_educativa"] ?></td>
		<td><?php echo $linea["Grado"] ?></td>
		<td><?php echo $linea["Regimen"] ?></td>
		<td><?php echo $linea["Aseguradora"] ?></td>
		
		<td><?php echo $linea["Aten_prim_infa"] ?></td>
		<td><?php echo $linea["F_Aten_prim_infa"] ?></td>
		<td><?php echo $linea["Pro_AIEPI"] ?></td>
		<td><?php echo $linea["F_Pro_AIEPI"] ?></td>

		<td><?php echo $linea["Aten_Infancia"] ?></td>
		<td><?php echo $linea["F_Aten_Infancia"] ?></td>
		<td><?php echo $linea["Aten_Adolescente"] ?></td>
		<td><?php echo $linea["F_Aten_Adolescente"] ?></td>
		<td><?php echo $linea["Joven"] ?></td>
		<td><?php echo $linea["F_Joven"] ?></td>
		<td><?php echo $linea["Aten_adultez"] ?></td>
		<td><?php echo $linea["F_Aten_adultez"] ?></td>
		<td><?php echo $linea["Adulto"] ?></td>
		<td><?php echo $linea["F_Adulto"] ?></td>
		<td><?php echo $linea["Planificacion"] ?></td>
		<td><?php echo $linea["F_Planificacion"] ?></td>
		<td><?php echo $linea["Embarazo"] ?></td>
		<td><?php echo $linea["F_Embarazo"] ?></td>
		<td><?php echo $linea["Cuello_uterino"] ?></td>
		<td><?php echo $linea["F_Cuello_uterino"] ?></td>
		<td><?php echo $linea["Dete_cancer_pros"] ?></td>
		<td><?php echo $linea["F_Dete_cancer_pros"] ?></td>
		<td><?php echo $linea["Dete_cancer_colon"] ?></td>
		<td><?php echo $linea["F_Dete_cancer_colon"] ?></td>

		<td><?php echo $linea["Salud_oral"] ?></td>
		<td><?php echo $linea["F_Salud_oral"] ?></td>
		<td><?php echo $linea["Vacunacion"] ?></td>
		<td><?php echo $linea["F_Vacunacion"] ?></td>
		<td><?php echo $linea["Agudeza_visual"] ?></td>
		<td><?php echo $linea["F_Agudeza_visual"] ?></td>
		<td><?php echo $linea["Alteraciones_mama"] ?></td>
		<td><?php echo $linea["F_Alteraciones_mama"] ?></td>
		<td><?php echo $linea["Aseguradora_adicciones"] ?></td>
		<td><?php echo $linea["F_Aseguradora_adicciones"] ?></td>
		<td><?php echo $linea["Aseguradora_salud_mental"] ?></td>
		<td><?php echo $linea["F_Aseguradora_salud_mental"] ?></td>
		<td><?php echo $linea["Programa_cardio"] ?></td>
		<td><?php echo $linea["F_Programa_cardio"] ?></td>
		<td><?php echo $linea["Observacion_ingreso_aseguradora"] ?></td>
		<td><?php echo $linea["Observacion_aseguradora"] ?></td>
		
			<!--Secretaria de Salud Adicciones -->
		<td><?php echo $linea["Salud_mental"] ?></td>
		<td><?php echo $linea["F_Salud_mental"] ?></td>
		<td><?php echo $linea["Adicciones"] ?></td>
		<td><?php echo $linea["F_Adicciones"] ?></td>
		<td><?php echo $linea["Ases_psiqui_pac_sin_SGSSS"] ?></td>
		<td><?php echo $linea["F_Ases_psiqui_pac_sin_SGSSS"] ?></td>
		<td><?php echo $linea["Observacion_adicciones"] ?></td>
		
			<!--Secretaria de Salud Aseguramiento -->
		<td><?php echo $linea["Sin_sgsss"] ?></td>
		<td><?php echo $linea["F_Sin_sgsss"] ?></td>
		<td><?php echo $linea["Observacion_aseguramiento"] ?></td>
		
		<!--Secretaria de Salud Control de factores de riesgo -->
		<td><?php echo $linea["Roedores"] ?></td>
		<td><?php echo $linea["F_Roedores"] ?></td>
		<td><?php echo $linea["Vectores"] ?></td>
		<td><?php echo $linea["F_Vectores"] ?></td>

		<td><?php echo $linea["Sintom_respiratorio"] ?></td>
		<td><?php echo $linea["F_Sintom_respiratorio"] ?></td>
		<td><?php echo $linea["Manipulacion_alimentos"] ?></td>
		<td><?php echo $linea["F_Manipulacion_alimentos"] ?></td>
		<td><?php echo $linea["Bioseguridad"] ?></td>
		<td><?php echo $linea["F_Bioseguridad"] ?></td>
		<td><?php echo $linea["Defi_con_hig_san_hume"] ?></td>
		<td><?php echo $linea["F_Defi_con_hig_san_hume"] ?></td>
		<td><?php echo $linea["Vacu_anti_can_fel"] ?></td>
		<td><?php echo $linea["F_Vacu_anti_can_fel"] ?></td>
		<td><?php echo $linea["Observacion_factores_riesgo"] ?></td>

		<!--Secretaria de Salud Seguridad Alimentaria -->
		<td><?php echo $linea["Red_lactancia"] ?></td>
		<td><?php echo $linea["F_Red_lactancia"] ?></td>
		<td><?php echo $linea["Progra_CAMI"] ?></td>
		<td><?php echo $linea["F_Progra_CAMI"] ?></td>
		<td><?php echo $linea["Observacion_seg_alimentaria"] ?></td>
		
		<!--Secretaria de Salud Gestion de servicios -->
		<td><?php echo $linea["Ver_mejor"] ?></td>
		<td><?php echo $linea["F_Ver_mejor"] ?></td>
		<td><?php echo $linea["Sonreir_mejor"] ?></td>
		<td><?php echo $linea["F_Sonreir_mejor"] ?></td>
		<td><?php echo $linea["Observacion_gestion_servicios"] ?></td>
		
		<!--Secretaria de Salud Salud Publica -->
		<td><?php echo $linea["Ayuda_social"] ?></td>
		<td><?php echo $linea["F_Ayuda_social"] ?></td>
		<td><?php echo $linea["Red_cuidadores"] ?></td>
		<td><?php echo $linea["F_Red_cuidadores"] ?></td>
		<td><?php echo $linea["Cer_Discapacidad"] ?></td>
		<td><?php echo $linea["F_Cer_Discapacidad"] ?></td>

		<td><?php echo $linea["Observacion_salud_publica"] ?></td>
		
		
		<!--HMUA -->
		<td><?php echo $linea["Enfermedad_cronica"] ?></td>
		<td><?php echo $linea["F_Enfermedad_cronica"] ?></td>
		<td><?php echo $linea["Prue_rap_VIH_Sif_HB"] ?></td>
		<td><?php echo $linea["F_Prue_rap_VIH_Sif_HB"] ?></td>
		<td><?php echo $linea["Ase_SSyR_PIC"] ?></td>
		<td><?php echo $linea["F_Ase_SSyR_PIC"] ?></td>
		<td><?php echo $linea["Observacion_HMUA"] ?></td>
		
		<!--Educacion -->
		<td><?php echo $linea["Educacion_primaria"] ?></td>
		<td><?php echo $linea["F_Educacion_primaria"] ?></td>
		<td><?php echo $linea["Educacion_secundaria"] ?></td>
		<td><?php echo $linea["F_Educacion_secundaria"] ?></td>
		<td><?php echo $linea["Edu_cic_lec_esp"] ?></td>
		<td><?php echo $linea["F_Edu_cic_lec_esp"] ?></td>
		<td><?php echo $linea["Observacion_educacion"] ?></td>
		
<!--Desarrollo Economico -->
		<td><?php echo $linea["Emprendimiento"] ?></td>
		<td><?php echo $linea["F_Emprendimiento"] ?></td>
		<td><?php echo $linea["Cap_empleo"] ?></td>
		<td><?php echo $linea["F_Cap_empleo"] ?></td>
		<td><?php echo $linea["Age_empleo"] ?></td>
		<td><?php echo $linea["F_Age_empleo"] ?></td>

		<td><?php echo $linea["Cir_solidarios"] ?></td>
		<td><?php echo $linea["F_Cir_solidarios"] ?></td>

		<td><?php echo $linea["Observacion_dllo_economico"] ?></td>

<!-- Secrretaria de la Mujer-->
		<td><?php echo $linea["Sec_muj_asesoria"] ?></td>
		<td><?php echo $linea["F_Sec_muj_asesoria"] ?></td>
		<td><?php echo $linea["Embarazo_adolescente"] ?></td>
		<td><?php echo $linea["F_Embarazo_adolescente"] ?></td>
		<td><?php echo $linea["Empoderamiento_mujer"] ?></td>
		<td><?php echo $linea["F_Empoderamiento_mujer"] ?></td>
		<td><?php echo $linea["Observacion_equidad"] ?></td>
		
		<!--Bienestar social -->
		<td><?php echo $linea["Comedores"] ?></td>
		<td><?php echo $linea["F_Comedores"] ?></td>
		<td><?php echo $linea["Discapacidad"] ?></td>
		<td><?php echo $linea["F_Discapacidad"] ?></td>
		<td><?php echo $linea["Encuesta_SISBEN"] ?></td>
		<td><?php echo $linea["F_Encuesta_SISBEN"] ?></td>
		<td><?php echo $linea["Observacion_bienestar_social"] ?></td>
		
        </tr>
        <?php
    } 
	
?>

    </table>
 <p><p><p><a href="/remisiones/principal.php">principal</a></p>
</body>
</html>
