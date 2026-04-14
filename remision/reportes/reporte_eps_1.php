<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />

<title>REPORTE REMISIONES</title>
</head>

<body>

<?php
//echo "INFORME POR USUARIO";

if ($_POST["destino"] == "Excel") header("Content-Disposition: attachment; filename=export.xls");
session_start();
	require_once('../Connections/remision.php');
	
	mysqli_select_db($remision, $database_remision);

echo "ASEGURADORA: ".$_SESSION['vusuario'];

	
	$sql = "SELECT * FROM tbl_remision as a, tbl_usuario as b where a.Aseguradora='".$_SESSION['vusuario']."' and a.Identificacion = b.Identificacion and (
a.`Aten_prim_infa` = 'Remitido' or a.`Aten_Infancia` = 'Remitido' or a.`Aten_Adolescente`= 'Remitido' or a.`Joven` = 'Remitido' or a.`Aten_adultez` = 'Remitido' or a.`Adulto` = 'Remitido' or a.`Planificacion`= 'Remitido' or a.`Embarazo`= 'Remitido' or a.`Cuello_uterino`= 'Remitido' or a.`Dete_cancer_pros`= 'Remitido' or a.`Salud_oral`= 'Remitido' or a.`Vacunacion`= 'Remitido' or a.`Agudeza_visual`= 'Remitido' or a.`Alteraciones_mama`= 'Remitido' or a.`Aseguradora_adicciones`= 'Remitido' or a.`Aseguradora_salud_mental`= 'Remitido' or a.`Pro_AIEPI`= 'Remitido' or a.`Dete_cancer_colon`= 'Remitido' or a.`Programa_cardio`= 'Remitido' or
a.`Aten_prim_infa` = 'Cita asignada' or a.`Aten_Infancia` = 'Cita asignada' or a.`Aten_Adolescente`= 'Cita asignada' or a.`Joven` = 'Cita asignada' or a.`Aten_adultez` = 'Cita asignada' or a.`Adulto` = 'Cita asignada' or a.`Planificacion`= 'Cita asignada' or a.`Embarazo`= 'Cita asignada' or a.`Cuello_uterino`= 'Cita asignada' or a.`Dete_cancer_pros`= 'Cita asignada' or a.`Salud_oral`= 'Cita asignada' or a.`Vacunacion`= 'Cita asignada' or a.`Agudeza_visual`= 'Cita asignada' or a.`Alteraciones_mama`= 'Cita asignada' or a.`Aseguradora_adicciones`= 'Cita asignada' or a.`Aseguradora_salud_mental`= 'Cita asignada' or a.`Pro_AIEPI`= 'Cita asignada' or a.`Dete_cancer_colon`= 'Cita asignada' or a.`Programa_cardio`= 'Cita asignada' or
a.`Aten_prim_infa` =  'Documento de identidad errado' or a.`Aten_Infancia` =  'Documento de identidad errado' or a.`Aten_Adolescente`=  'Documento de identidad errado' or a.`Joven` =  'Documento de identidad errado' or a.`Aten_adultez` =  'Documento de identidad errado' or a.`Adulto` =  'Documento de identidad errado' or a.`Planificacion`=  'Documento de identidad errado' or a.`Embarazo`=  'Documento de identidad errado' or a.`Cuello_uterino`=  'Documento de identidad errado' or a.`Dete_cancer_pros`=  'Documento de identidad errado' or a.`Salud_oral`=  'Documento de identidad errado' or a.`Vacunacion`=  'Documento de identidad errado' or a.`Agudeza_visual`=  'Documento de identidad errado' or a.`Alteraciones_mama`=  'Documento de identidad errado' or a.`Aseguradora_adicciones`=  'Documento de identidad errado' or a.`Aseguradora_salud_mental`=  'Documento de identidad errado' or a.`Pro_AIEPI`= 'Documento de identidad errado' or a.`Dete_cancer_colon`= 'Documento de identidad errado' or a.`Programa_cardio`= 'Documento de identidad errado' or
a.`Aten_prim_infa` = 'No contesta' or a.`Aten_Infancia` = 'No contesta' or a.`Aten_Adolescente`= 'No contesta' or a.`Joven` = 'No contesta' or a.`Aten_adultez` = 'No contesta' or a.`Adulto` = 'No contesta' or a.`Planificacion`= 'No contesta' or a.`Embarazo`= 'No contesta' or a.`Cuello_uterino`= 'No contesta' or a.`Dete_cancer_pros`= 'No contesta' or a.`Salud_oral`= 'No contesta' or a.`Vacunacion`= 'No contesta' or a.`Agudeza_visual`= 'No contesta' or a.`Alteraciones_mama`= 'No contesta' or a.`Aseguradora_adicciones`= 'No contesta' or a.`Aseguradora_salud_mental`= 'No contesta' or a.`Pro_AIEPI`= 'No contesta' or a.`Dete_cancer_colon`= 'No contesta' or a.`Programa_cardio`= 'No contesta' or
a.`Aten_prim_infa` = 'Este usuario no consulta en esta IPS' or a.`Aten_Infancia` = 'Este usuario no consulta en esta IPS' or a.`Aten_Adolescente`= 'Este usuario no consulta en esta IPS' or a.`Joven` = 'Este usuario no consulta en esta IPS' or a.`Aten_adultez` = 'Este usuario no consulta en esta IPS' or a.`Adulto` = 'Este usuario no consulta en esta IPS' or a.`Planificacion`= 'Este usuario no consulta en esta IPS' or a.`Embarazo`= 'Este usuario no consulta en esta IPS' or a.`Cuello_uterino`= 'Este usuario no consulta en esta IPS' or a.`Dete_cancer_pros`= 'Este usuario no consulta en esta IPS' or a.`Salud_oral`= 'Este usuario no consulta en esta IPS' or a.`Vacunacion`= 'Este usuario no consulta en esta IPS' or a.`Agudeza_visual`= 'Este usuario no consulta en esta IPS' or a.`Alteraciones_mama`= 'Este usuario no consulta en esta IPS' or a.`Aseguradora_adicciones`= 'Este usuario no consulta en esta IPS' or a.`Aseguradora_salud_mental`= 'Este usuario no consulta en esta IPS' or a.`Pro_AIEPI`= 'Este usuario no consulta en esta IPS' or a.`Dete_cancer_colon`= 'Este usuario no consulta en esta IPS' or a.`Programa_cardio`= 'Este usuario no consulta en esta IPS' or

a.`Aten_prim_infa` = 'No se encuentra' or a.`Aten_Infancia` = 'No se encuentra' or a.`Aten_Adolescente`= 'No se encuentra' or a.`Joven` = 'No se encuentra' or a.`Aten_adultez` = 'No se encuentra' or a.`Adulto` = 'No se encuentra' or a.`Planificacion`= 'No se encuentra' or a.`Embarazo`= 'No se encuentra' or a.`Cuello_uterino`= 'No se encuentra' or a.`Dete_cancer_pros`= 'No se encuentra' or a.`Salud_oral`= 'No se encuentra' or a.`Vacunacion`= 'No se encuentra' or a.`Agudeza_visual`= 'No se encuentra' or a.`Alteraciones_mama`= 'No se encuentra' or a.`Aseguradora_adicciones`= 'No se encuentra' or a.`Aseguradora_salud_mental`= 'No se encuentra' or a.`Pro_AIEPI`= 'No se encuentra' or a.`Dete_cancer_colon`= 'No se encuentra'or a.`Programa_cardio`= 'No se encuentra')";
	//$row_Recordset1 = mysql_fetch_assoc($sql)
	$regs = mysqli_query($remision, $sql) or die(mysql_error());
	?>
	
	<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
	
	
	
        <table border="1" cellpadding="4" cellspacing="0">
    <tr>
	
	
    <td>Tipo identificación</td>
    <td>Identificacion</td>
	
	<td>Primer nombre</td>
	<td>Segundo nombre</td>
	<td>Primer apellido</td>
	<td>Segundo apellido</td>
	<td>Sexo</td>
	<td>Fecha_nacimiento</td>
	<td>Identificacion cotizante</td>
	<td>Dirección</td>
	<td>Teléfono</td>
	<td>Celular</td>
	<td>Barrio</td>
	<td>Fecha de captación</td>
	<td>Fecha de digitación</td>
    <td>Edad</td>
    <td>Programa</td>
    <td>Institucion educativa</td>
    <td>Grado</td>
	<td>Regimen</td>
	<td>Aseguradora</td>
    <td>1. Atención en salud primera Infancia (8 días a 5 años)</td>
    <td>Fecha Atención en salud primera Infancia (8 días a 5 años)</td>
    <td>2. Programa AIEPI (IRA - EDA) < 5 años </td>
    <td>Fecha Programa AIEPI (IRA - EDA) < 5 años </td>

    <td>3. Atención en salud a la Infancia (6 a 11 años)</td>
    <td>Fecha Atención en salud a la Infancia (6 a 11 años)</td>
    <td>4. Atención en salud a la Adolescencia (12 a 17 años)</td>
    <td>Fecha Atención en salud a la Adolescencia (12 a 17 años)</td>
    <td>5. Detección temprana de alteraciones del joven (18 a 29 años)</td>
    <td>Fecha Detección temprana de alteraciones del joven (18 a 29 años)</td>
    <td>6. Atención en salud a la Adultez (29 a 59 años)</td>
    <td>Fecha Atención en salud a la Adultez (29 a 59 años)</td>
    <td>7. Atención en salud a la Vejez (60 años y mas)</td>
    <td>Fecha Atención en salud a la Vejez (60 años y mas)</td>
    <td>8. Atención en planificación familiar y anticoncepción (14 a 59 años para las mujeres y  de 14 en adelante para los hombres)</td>
    <td>Fecha Atención en planificación familiar y anticoncepción (14 a 59 años para las mujeres y  de 14 en adelante para los hombres)</td>
    <td>9. Atención para Cuidado prenatal</td>
    <td>Fecha Atención para Cuidado prenatal</td>
    <td>10. Detección temprana de alteraciones de cuello uterino (25 a 69 años) y Tamizaje de oportunidad (después de los 20 según factores de riesgo)</td>
    <td>Fecha Detección temprana de alteraciones de cuello uterino (25 a 69 años) y Tamizaje de oportunidad (después de los 20 según factores de riesgo)</td>
    <td>11. Detección temprana de cáncer de próstata (a partir de los 50 cada 2 años) </td>
    <td>Fecha Detección temprana de cáncer de próstata (a partir de los 50 cada 2 años) </td>
    <td>12. Detección temprana de cáncer de colon (> 45 años cada 5 años)</td>
    <td>Fecha Detección temprana de cáncer de colon (> 45 años cada 5 años) </td>

    <td>13. Atención en Salud Bucal</td>
    <td>Fecha Atención en Salud Bucal</td>
    <td>14. Vacunación según esquema</td>
    <td>Fecha Vacunación según esquema</td>
    <td>15. Valoración de alteraciones agudeza visual</td>
    <td>Fecha Valoración de alteraciones agudeza visual</td>
    <td>16. Detección temprana de alteraciones de mama (40 años y más examen clínico y a partir de los 50 mamografía cada 2 años)</td>
    <td>Fecha Detección temprana de alteraciones de mama (40 años y más examen clínico y a partir de los 50 mamografía cada 2 años)</td>
	 <td>17. Adicciones</td>
    <td>Fecha Adicciones</td>
	<td>18. Atención en salud mental EAPB</td>
    <td>Fecha Atención en salud mental EAPB</td>
<td>19. Programa Cardiovascular EAPB</td>
    <td>Fecha Programa Cardiovascular EAPB</td>
  <td>Observaciones Ingreso</td>  
	<td>Observaciones Respuesta</td>
    </tr>
    <?php
	while($linea = mysqli_fetch_array($regs))
	{ 
		?>
        <tr>
    	<td><?php echo $linea['Tipo_id']; ?></td>
     <td><?php echo $linea['Identificacion']; ?></td>
	 <td><?php echo $linea['Primer_nombre']; ?></td>
	 <td><?php echo $linea['Segundo_nombre']; ?></td>
	 <td><?php echo $linea['Primer_apellido']; ?></td>
	 <td><?php echo $linea['Segundo_apellido']; ?></td>
	 <td><?php echo $linea['Sexo']; ?></td>
	 <td><?php echo $linea['Fecha_nacimiento']; ?></td>
	 <td><?php echo $linea['Identificacion_cotizante']; ?></td>
	 <td><?php echo $linea['Direccion']; ?></td>
	 <td><?php echo $linea['Telefono']; ?></td>
	 <td><?php echo $linea['Celular']; ?></td>
	 <td><?php echo $linea['Barrio']; ?></td>
	 <td><?php echo $linea['Fecha_visita']; ?></td>
	 <td><?php echo $linea['Fecha_digitacion']; ?></td>
	 <td><?php echo $linea['Edad']; ?></td>
     <td><?php echo $linea['Programa']; ?></td>
     <td><?php echo $linea['Institucion_educativa']; ?></td>
     <td><?php echo $linea['Grado']; ?></td>
	 <td><?php echo $linea['Regimen']; ?></td>
	 <td><?php echo $linea['Aseguradora']; ?></td>
	 <td><?php echo $linea['Aten_prim_infa']; ?></td>
     <td><?php echo $linea['F_Aten_prim_infa']; ?></td>
     <td><?php echo $linea['Pro_AIEPI']; ?></td>
     <td><?php echo $linea['F_Pro_AIEPI']; ?></td>

<td><?php echo $linea['Aten_Infancia']; ?></td>
     <td><?php echo $linea['F_Aten_Infancia']; ?></td>
<td><?php echo $linea['Aten_Adolescente']; ?></td>
     <td><?php echo $linea['F_Aten_Adolescente']; ?></td>
     <td><?php echo $linea['Joven']; ?></td>
     <td><?php echo $linea['F_Joven']; ?></td>
     <td><?php echo $linea['Aten_adultez']; ?></td>
     <td><?php echo $linea['F_Aten_adultez']; ?></td>
     <td><?php echo $linea['Adulto']; ?></td>
     <td><?php echo $linea['F_Adulto']; ?></td>
     <td><?php echo $linea['Planificacion']; ?></td>
     <td><?php echo $linea['F_Planificacion']; ?></td>
     <td><?php echo $linea['Embarazo']; ?></td>
      <td><?php echo $linea['F_Embarazo']; ?></td>
      <td><?php echo $linea['Cuello_uterino']; ?></td>
    <td><?php echo $linea['F_Cuello_uterino']; ?></td>
      <td><?php echo $linea['Dete_cancer_pros']; ?></td>
    <td><?php echo $linea['F_Dete_cancer_pros']; ?></td>
     <td><?php echo $linea['Dete_cancer_colon']; ?></td>
     <td><?php echo $linea['F_Dete_cancer_colon']; ?></td>

     <td><?php echo $linea['Salud_oral']; ?></td>
    <td><?php echo $linea['F_Salud_oral']; ?></td>
     <td><?php echo $linea['Vacunacion']; ?></td>
    <td><?php echo $linea['F_Vacunacion']; ?></td>
     <td><?php echo $linea['Agudeza_visual']; ?></td>
     <td><?php echo $linea['F_Agudeza_visual']; ?></td>
     <td><?php echo $linea['Alteraciones_mama']; ?></td>
    <td><?php echo $linea['F_Alteraciones_mama']; ?></td>
	 <td><?php echo $linea['Aseguradora_adicciones']; ?></td>
    <td><?php echo $linea['F_Aseguradora_adicciones']; ?></td>
	 <td><?php echo $linea['Aseguradora_salud_mental']; ?></td>
    <td><?php echo $linea['F_Aseguradora_salud_mental']; ?></td>
	 <td><?php echo $linea['Programa_cardio']; ?></td>
    <td><?php echo $linea['F_Programa_cardio']; ?></td>
	<td><?php echo $linea['Observacion_ingreso_aseguradora']; ?></td>
	<td><?php echo $linea['Observacion_aseguradora']; ?></td>
        </tr>
        <?php
    } 
?>
    </table>

 <p><p><p><a href="/remisiones/principal.php">principal</a></p>
</body>
</html>
