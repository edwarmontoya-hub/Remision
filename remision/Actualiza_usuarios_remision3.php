<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>USUARIOS</title>

<?php 

require_once('Connections/remision.php');
mysqli_select_db($remision, $database_remision);

echo "USUARIO:".$_SESSION['vusuario'];

//echo "Mes seleccionado:".$_POST['cbo_mes'];

if (!Empty($_POST['Identificacion'])) $_SESSION["Identificacion"] = $_POST['Identificacion'];

//ECHO "<br> NUMERO DE IDENTIFICACION:".$_SESSION["Identificacion"]

?>

<?php


mysqli_select_db($remision, $database_remision);

$query_Recordset1 = utf8_decode ("SELECT * FROM tbl_remision where Identificacion='".$_SESSION['Identificacion']."'");
$Recordset1 = mysqli_query($remision, $query_Recordset1) or die(mysqli_error());
$row_Recordset1 = mysqli_fetch_assoc($Recordset1);
$totalRows_Recordset1 = mysqli_num_rows($Recordset1);


If ($row_Recordset1 == NULL)
	
	{
		echo "No hay datos";
		
	}
	else
	{		
?>

<script language="javascript" type="text/javascript">
	function enviar(indice)
	{
		document.getElementById("recordID").value = indice;
		document.forma1.submit();
	}
</script>
<style type="text/css"> #header { position: fixed; background-color: #ffff00; height: 100px; } #container { margin-top: 100px; } </style> 
</head>

<body>

<!-- 
Es para hacer la tabla con desplegables para arriba y los lados  -->
 <div align="center" id="tabla" style="width:90%; height:400; position:static; overflow:auto">  

<form id="forma1" name="forma1" method="POST" action="Busca_remision.php">
<table border="1" align="center">
  <tr>
  
   <td><?php echo utf8_encode('Id')?></td>
    <td><?php echo utf8_encode('Tipo identificación')?></td>
    <td><?php echo utf8_encode('Identificacion')?></td>
	<td><?php echo utf8_encode('Fecha de captación')?></td>
	<td><?php echo utf8_encode('Fecha de Digitacion')?></td>
    <td><?php echo utf8_encode('Edad')?></td>
    <td><?php echo utf8_encode('Programa')?></td>
    <td><?php echo utf8_encode('Institucion educativa')?></td>
    <td><?php echo utf8_encode('Grado')?></td>
	<td><?php echo utf8_encode('Regimen')?></td>
	<td><?php echo utf8_encode('Aseguradora')?></td>
    <td><?php echo utf8_encode('1. Atención en salud primera Infancia (8 dias a 5 años)')?></td>
    <td><?php echo utf8_encode('2. Programa AIEPI (IRA - EDA) < 5 años')?></td>
    <td><?php echo utf8_encode('3. Atención en salud a la Infancia (6 a 11 años)')?></td>
    <td><?php echo utf8_encode('4. Atención en salud a la Adolescencia (12 a 17 años)')?></td>
    <td><?php echo utf8_encode('5. Detección temprana de alteraciones del joven (18 a 29 años)')?></td>
    <td><?php echo utf8_encode('6. Atención en salud a la Adultez (29 a 59 años)')?></td>
    <td><?php echo utf8_encode('7. Atención en salud a la Vejez (60 años y mas)')?></td>
    <td><?php echo utf8_encode('8. Atención en planificación familiar y anticoncepción (14 a 59 años para las mujeres y  de 14 en adelante para los hombres)')?></td>
    <td><?php echo utf8_encode('9. Atención para Cuidado prenatal')?></td>
    <td><?php echo utf8_encode('10. Detección temprana de alteraciones de cuello uterino (25 a 69 años) y Tamizaje de oportunidad (después de los 20 según factores de riesgo)')?></td>
    <td><?php echo utf8_encode('11. Detección temprana de cáncer de próstata (a partir de los 50 cada 2 años)')?></td>
    <td><?php echo utf8_encode('12.Detección temprana de cáncer de colon (> 45 años cada 5 años)')?></td>
    <td><?php echo utf8_encode('13. Atención en Salud Bucal')?></td>
    <td><?php echo utf8_encode('14. Vacunación según esquema')?></td>
    <td><?php echo utf8_encode('15. Valoración de alteraciones agudeza visual')?></td>
	<td><?php echo utf8_encode('16. Detección temprana de alteraciones de mama (40 años y más examen clínico y a partir de los 50 mamografía cada 2 años)')?></td>
	<td><?php echo utf8_encode('17. Adicciones')?></td>
	<td><?php echo utf8_encode('18. Atención en salud mental EAPB')?></td>
<td><?php echo utf8_encode('19. Programa Cardiovascular EAPB')?></td>

	<td><?php echo utf8_encode('Observaciones Aseguradora')?></td>
	
    <td><?php echo utf8_encode('20. Sumate a la vida, prevencion del suicidio (ideacion o intento)')?></td>
    <td><?php echo utf8_encode('21. Consumo sustancias psicoactivas y/o abuso OH')?></td>
    <td><?php echo utf8_encode('22. Asesoría en Salud Mental')?></td>
    <td><?php echo utf8_encode('23. Sin SGSSS')?></td>
    <td><?php echo utf8_encode('24. Infestación de Roedores (Comunidad)')?></td>
    <td><?php echo utf8_encode('25. Vectores')?></td>
	<td><?php echo utf8_encode('26. Sintomático Respiratorio (TB)')?></td>
    <td><?php echo utf8_encode('27. Curso de Manipulación de alimentos *periodos de inscripcion')?></td>
    <td><?php echo utf8_encode('28. Curso de Bioseguridad *periodos de inscripcion')?></td>
	<td><?php echo utf8_encode('29. Deficientes condiciones higiénico sanitarias y/o humedades graves en viviendas')?></td>
	<td><?php echo utf8_encode('30. Vacunación antirrábica caninos y felinos')?></td>
	<td><?php echo utf8_encode('31. Red de lactancia materna ')?></td>
	<td><?php echo utf8_encode('32. Programa CAMI, Complemetación Alimentaria Materno Infantil.')?></td>
	<td><?php echo utf8_encode('33. Salud Visual (periodo de inscripcion)')?></td>
	<td><?php echo utf8_encode('34. Salud Oral (periodo de inscripcion)')?></td>
	<td><?php echo utf8_encode('35. Programa de Enfer Cron PIC (HTA,DM,EPOC,Obesidad)')?></td>
	<td><?php echo utf8_encode('36. Centro de Ayudas Sociales (Equipos locomocion y pañales)')?></td>
	<td><?php echo utf8_encode('37. Red cuidadores (zonas 3, 6, 7, 8 y 9) *periodos de inscripcion')?></td>
	<td><?php echo utf8_encode('Observaciones Secretaria de Salud ')?></td>
	<td><?php echo utf8_encode('38. Pruebas rápidas VIH- Sífilis- HB (HsH-TRANS-TS)- PIC')?></td>
	<td><?php echo utf8_encode('39. Asesorías en SSyR - PIC')?></td>
	
	<td><?php echo utf8_encode('40. Certificacion de Discapacidad')?></td>

    <td><?php echo utf8_encode('41. Educación: Programa de Atencion Integral a la Primera Infancia (< 5 años).')?></td>
    <td><?php echo utf8_encode('42. Educacion regular de transicion a once (6 ños a 16 años).')?></td>
    <td><?php echo utf8_encode('43. Educación Ciclos Lectivos Especiales (CLEI): adultos o personas en condicion de extra edad.')?></td>

     <td><?php echo utf8_encode('44. Formación para el emprendimiento')?></td>
    <td><?php echo utf8_encode('45. Capacitación para el empleo')?></td>
    <td><?php echo utf8_encode('46. Agencia pública de empleo (Intermediación laboral)')?></td>
    <td><?php echo utf8_encode('47. Círculos solidarios (microfinanzas para emprendedores)')?></td>

    <td><?php echo utf8_encode('48.Secretaría de la Mujer: Asesoría jurídica y psicológica con enfoque de género (mujeres violentadas)')?></td>
    <td><?php echo utf8_encode('49. Embarazo en adolescente')?></td>
    <td><?php echo utf8_encode('50. Empoderamiento y autonomía económica de las mujeres (víctimas de violencia - madres cabeza de familia)')?></td>

    <td><?php echo utf8_encode('51. Comedores  comunitarios')?></td>
    <td><?php echo utf8_encode('52. Programa Discapacidad')?></td>
    <td><?php echo utf8_encode('53. Encuesta SISBEN')?></td>
    
   </tr>
  <?php do { ?>
    <tr>
 <td>

<a href="javascript:enviar(<?php echo $row_Recordset1['Id']; ?>)"> <?php echo $row_Recordset1['Id']; ?>&nbsp; </a>

 </td> 
      
     <td><?php echo $row_Recordset1['Tipo_id']; ?>&nbsp; </td>
      <td><?php echo $row_Recordset1['Identificacion']; ?>&nbsp; </td>
	  <td><?php echo $row_Recordset1['Fecha_visita']; ?>&nbsp; </td>
	  <td><?php echo $row_Recordset1['Fecha_digitacion']; ?>&nbsp; </td>
	  <td><?php echo $row_Recordset1['Edad']; ?>&nbsp; </td>
      <td><?php echo $row_Recordset1['Programa']; ?>&nbsp; </td>
      <td><?php echo $row_Recordset1['Institucion_educativa']; ?>&nbsp; </td>
      <td><?php echo $row_Recordset1['Grado']; ?>&nbsp; </td>
	  <td><?php echo $row_Recordset1['Regimen']; ?>&nbsp; </td>
	  <td><?php echo $row_Recordset1['Aseguradora']; ?>&nbsp; </td>
	 <td><?php echo $row_Recordset1['Aten_prim_infa']; ?>&nbsp; </td>
	 <td><?php echo $row_Recordset1['Pro_AIEPI']; ?>&nbsp; </td>

<td><?php echo $row_Recordset1['Aten_Infancia']; ?>&nbsp; </td>
<td><?php echo $row_Recordset1['Aten_Adolescente']; ?>&nbsp; </td>
      <td><?php echo $row_Recordset1['Joven']; ?>&nbsp; </td>
     <td><?php echo $row_Recordset1['Aten_adultez']; ?>&nbsp; </td>
      <td><?php echo $row_Recordset1['Adulto']; ?>&nbsp; </td>
      <td><?php echo $row_Recordset1['Planificacion']; ?>&nbsp; </td>
      <td><?php echo $row_Recordset1['Embarazo']; ?>&nbsp; </td>
      <td><?php echo $row_Recordset1['Cuello_uterino']; ?>&nbsp; </td>
      <td><?php echo $row_Recordset1['Dete_cancer_pros']; ?>&nbsp; </td>
      <td><?php echo $row_Recordset1['Dete_cancer_colon']; ?>&nbsp; </td>

      <td><?php echo $row_Recordset1['Salud_oral']; ?>&nbsp; </td>
      <td><?php echo $row_Recordset1['Vacunacion']; ?>&nbsp; </td>
      <td><?php echo $row_Recordset1['Agudeza_visual']; ?>&nbsp; </td>
      <td><?php echo $row_Recordset1['Alteraciones_mama']; ?>&nbsp; </td>
	   <td><?php echo $row_Recordset1['Aseguradora_adicciones']; ?>&nbsp; </td>
	  <td><?php echo $row_Recordset1['Aseguradora_salud_mental']; ?>&nbsp; </td>
	 <td><?php echo $row_Recordset1['Programa_cardio']; ?>&nbsp; </td>
	  <td><?php echo $row_Recordset1['Observacion_ingreso_aseguradora']; ?>&nbsp; </td>
	  
      <td><?php echo $row_Recordset1['Salud_mental']; ?>&nbsp; </td>
      <td><?php echo $row_Recordset1['Adicciones']; ?>&nbsp; </td>
     <td><?php echo $row_Recordset1['Ases_psiqui_pac_sin_SGSSS']; ?>&nbsp; </td>
      <td><?php echo $row_Recordset1['Sin_sgsss']; ?>&nbsp; </td>
      <td><?php echo $row_Recordset1['Roedores']; ?>&nbsp; </td>
      <td><?php echo $row_Recordset1['Vectores']; ?>&nbsp; </td>
	 <td><?php echo $row_Recordset1['Sintom_respiratorio']; ?>&nbsp; </td>
      <td><?php echo $row_Recordset1['Manipulacion_alimentos']; ?>&nbsp; </td>
	  <td><?php echo $row_Recordset1['Bioseguridad']; ?>&nbsp; </td>
	 <td><?php echo $row_Recordset1['Defi_con_hig_san_hume']; ?>&nbsp; </td>
	 <td><?php echo $row_Recordset1['Vacu_anti_can_fel']; ?>&nbsp; </td>
      <td><?php echo $row_Recordset1['Red_lactancia']; ?>&nbsp; </td>
	 <td><?php echo $row_Recordset1['Progra_CAMI']; ?>&nbsp; </td>
	   <td><?php echo $row_Recordset1['Ver_mejor']; ?>&nbsp; </td>
	  <td><?php echo $row_Recordset1['Sonreir_mejor']; ?>&nbsp; </td>
      <td><?php echo $row_Recordset1['Enfermedad_cronica']; ?>&nbsp; </td>
	  <td><?php echo $row_Recordset1['Ayuda_social']; ?>&nbsp; </td>
	  <td><?php echo $row_Recordset1['Red_cuidadores']; ?>&nbsp; </td>
	  <td><?php echo $row_Recordset1['Observacion_ingreso_salud']; ?>&nbsp; </td>

      <td><?php echo $row_Recordset1['Prue_rap_VIH_Sif_HB']; ?>&nbsp; </td>
      <td><?php echo $row_Recordset1['Ase_SSyR_PIC']; ?>&nbsp; </td>
      <td><?php echo $row_Recordset1['Cer_Discapacidad']; ?>&nbsp; </td>
	  
      <td><?php echo $row_Recordset1['Educacion_primaria']; ?>&nbsp; </td>
      <td><?php echo $row_Recordset1['Educacion_secundaria']; ?>&nbsp; </td>
      <td><?php echo $row_Recordset1['Edu_cic_lec_esp']; ?>&nbsp; </td>

      <td><?php echo $row_Recordset1['Emprendimiento']; ?>&nbsp; </td>
      <td><?php echo $row_Recordset1['Cap_empleo']; ?>&nbsp; </td>
      <td><?php echo $row_Recordset1['Age_empleo']; ?>&nbsp; </td>
      <td><?php echo $row_Recordset1['Cir_solidarios']; ?>&nbsp; </td>

      <td><?php echo $row_Recordset1['Sec_muj_asesoria']; ?>&nbsp; </td>     
      <td><?php echo $row_Recordset1['Embarazo_adolescente']; ?>&nbsp; </td>     
	 <td><?php echo $row_Recordset1['Empoderamiento_mujer']; ?>&nbsp; </td>

      <td><?php echo $row_Recordset1['Comedores']; ?>&nbsp; </td>
      <td><?php echo $row_Recordset1['Discapacidad']; ?>&nbsp; </td>
      <td><?php echo $row_Recordset1['Encuesta_SISBEN']; ?>&nbsp; </td>
	  
    </tr>
    <?php 
	} 
	while ($row_Recordset1 = mysqli_fetch_assoc($Recordset1)); ?>
    <?php } ?>	
	
    <tr>
    <td><a href="Ingreso_datos_remision.php?vid=<?php echo $_SESSION["Identificacion"]; ?>">Nuevo</a></td>
    <td colspan="39"></td>
    </tr>
    
</table>

<!-- cierra DIV -->
</div>   

<input type="hidden" id="recordID" name="recordID" VALUE="<?php echo $row_Recordset1['Identificacion']; ?>" >

</form>

<br>

<?php require_once('Connections/remision.php'); ?>
<?php

mysqli_select_db($remision, $database_remision);
$query_Recordset1 = utf8_decode ("SELECT * FROM tbl_remision where Identificacion='".$_SESSION['Identificacion']."'");
$Recordset1 = mysqli_query($remision, $query_Recordset1) or die(mysql_error());
$row_Recordset1 = mysqli_fetch_assoc($Recordset1);

mysqli_free_result($Recordset1);
?>

 <p><a href="Principal.php">principal</a></p>


