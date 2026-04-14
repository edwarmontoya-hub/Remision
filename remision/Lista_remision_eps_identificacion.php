<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>USUARIOS</title>

<?php 
session_start();

require_once('Connections/remision.php');
mysqli_select_db($remision, $database_remision);

echo "USUARIO:".$_SESSION['vusuario'];

//echo "Mes seleccionado:".$_POST['cbo_mes'];

if (!Empty($_POST['Identificacion'])) $_SESSION["Identificacion"] = $_POST['Identificacion'];

//ECHO "<br> NUMERO DE IDENTIFICACION:".$_SESSION['Identificacion'];

ECHO "<br> NUMERO DE IDENTIFICACION:".$_POST['Identificacion'];

?>

<?php


mysqli_select_db($remision, $database_remision);
//$query_Recordset1 = "SELECT * FROM tbl_remision where Identificacion='".$_SESSION['Identificacion']."'";
//$query_Recordset1 = "SELECT * FROM tbl_remision where Aseguradora='".$_SESSION['vusuario']."'";
//$query_Recordset1 = "SELECT * FROM tbl_remision where Aseguradora='".$_SESSION['vusuario']."' and (`Aten_prim_infa` = 'Remitido' or `Aten_Infancia` = 'Remitido' or `Aten_Adolescente`= 'Remitido' or `Joven` = 'Remitido' or  `Aten_adultez` = 'Remitido' or `Adulto` = 'Remitido' or `Planificacion`= 'Remitido' or `Embarazo`= 'Remitido' or `Cuello_uterino`= 'Remitido' or `Dete_cancer_pros`= 'Remitido' or `Salud_oral`= 'Remitido' or `Vacunacion`= 'Remitido' or `Agudeza_visual`= 'Remitido' or `Alteraciones_mama`= 'Remitido' or `Aseguradora_adicciones`= 'Remitido' or `Aseguradora_salud_mental`= 'Remitido' or `Pro_AIEPI`= 'Remitido' or `Dete_cancer_colon`= 'Remitido')";
$query_Recordset1 = "SELECT * FROM tbl_remision as a, tbl_usuario as b 
where a.Aseguradora='".$_SESSION['vusuario']."' and a.Identificacion = b.Identificacion and a.Identificacion = '".$_SESSION['Identificacion']."' and 
(a.`Aten_prim_infa` = 'Remitido' or a.`Aten_Infancia` = 'Remitido' or a.`Aten_Adolescente`= 'Remitido' or a.`Joven` = 'Remitido' or a.`Aten_adultez` = 'Remitido' or a.`Adulto` = 'Remitido' or a.`Planificacion`= 'Remitido' or a.`Embarazo`= 'Remitido' or a.`Cuello_uterino`= 'Remitido' or a.`Dete_cancer_pros`= 'Remitido' or a.`Salud_oral`= 'Remitido' or a.`Vacunacion`= 'Remitido' or a.`Agudeza_visual`= 'Remitido' or a.`Alteraciones_mama`= 'Remitido' or a.`Aseguradora_adicciones`= 'Remitido' or a.`Aseguradora_salud_mental`= 'Remitido' or a.`Pro_AIEPI`= 'Remitido' or a.`Dete_cancer_colon`= 'Remitido' or a.`Programa_cardio`= 'Remitido' or
a.`Aten_prim_infa` = 'Cita asignada' or a.`Aten_Infancia` = 'Cita asignada' or a.`Aten_Adolescente`= 'Cita asignada' or a.`Joven` = 'Cita asignada' or a.`Aten_adultez` = 'Cita asignada' or a.`Adulto` = 'Cita asignada' or a.`Planificacion`= 'Cita asignada' or a.`Embarazo`= 'Cita asignada' or a.`Cuello_uterino`= 'Cita asignada' or a.`Dete_cancer_pros`= 'Cita asignada' or a.`Salud_oral`= 'Cita asignada' or a.`Vacunacion`= 'Cita asignada' or a.`Agudeza_visual`= 'Cita asignada' or a.`Alteraciones_mama`= 'Cita asignada' or a.`Aseguradora_adicciones`= 'Cita asignada' or a.`Aseguradora_salud_mental`= 'Cita asignada' or a.`Pro_AIEPI`= 'Cita asignada' or a.`Dete_cancer_colon`= 'Cita asignada' or a.`Programa_cardio`= 'Cita asignada' or
a.`Aten_prim_infa` =  'Documento de identidad errado' or a.`Aten_Infancia` =  'Documento de identidad errado' or a.`Aten_Adolescente`=  'Documento de identidad errado' or a.`Joven` =  'Documento de identidad errado' or  `Aten_adultez` =  'Documento de identidad errado' or a.`Adulto` =  'Documento de identidad errado' or a.`Planificacion`=  'Documento de identidad errado' or a.`Embarazo`=  'Documento de identidad errado' or a.`Cuello_uterino`=  'Documento de identidad errado' or a.`Dete_cancer_pros`=  'Documento de identidad errado' or a.`Salud_oral`=  'Documento de identidad errado' or a.`Vacunacion`=  'Documento de identidad errado' or a.`Agudeza_visual`=  'Documento de identidad errado' or a.`Alteraciones_mama`=  'Documento de identidad errado' or a.`Aseguradora_adicciones`=  'Documento de identidad errado' or a.`Aseguradora_salud_mental`=  'Documento de identidad errado' or a.`Pro_AIEPI`= 'Documento de identidad errado' or a.`Dete_cancer_colon`= 'Documento de identidad errado' or a.`Programa_cardio`= 'Documento de identidad errado' or
a.`Aten_prim_infa` = 'No contesta' or a.`Aten_Infancia` = 'No contesta' or a.`Aten_Adolescente`= 'No contesta' or a.`Joven` = 'No contesta' or a.`Aten_adultez` = 'No contesta' or a.`Adulto` = 'No contesta' or a.`Planificacion`= 'No contesta' or a.`Embarazo`= 'No contesta' or a.`Cuello_uterino`= 'No contesta' or a.`Dete_cancer_pros`= 'No contesta' or a.`Salud_oral`= 'No contesta' or a.`Vacunacion`= 'No contesta' or a.`Agudeza_visual`= 'No contesta' or a.`Alteraciones_mama`= 'No contesta' or a.`Aseguradora_adicciones`= 'No contesta' or a.`Aseguradora_salud_mental`= 'No contesta' or a.`Pro_AIEPI`= 'No contesta' or a.`Dete_cancer_colon`= 'No contesta' or a.`Programa_cardio`= 'No contesta' or
a.`Aten_prim_infa` = 'Este usuario no consulta en esta IPS' or a.`Aten_Infancia` = 'Este usuario no consulta en esta IPS' or a.`Aten_Adolescente`= 'Este usuario no consulta en esta IPS' or a.`Joven` = 'Este usuario no consulta en esta IPS' or a.`Aten_adultez` = 'Este usuario no consulta en esta IPS' or a.`Adulto` = 'Este usuario no consulta en esta IPS' or a.`Planificacion`= 'Este usuario no consulta en esta IPS' or a.`Embarazo`= 'Este usuario no consulta en esta IPS' or a.`Cuello_uterino`= 'Este usuario no consulta en esta IPS' or a.`Dete_cancer_pros`= 'Este usuario no consulta en esta IPS' or a.`Salud_oral`= 'Este usuario no consulta en esta IPS' or a.`Vacunacion`= 'Este usuario no consulta en esta IPS' or a.`Agudeza_visual`= 'Este usuario no consulta en esta IPS' or a.`Alteraciones_mama`= 'Este usuario no consulta en esta IPS' or a.`Aseguradora_adicciones`= 'Este usuario no consulta en esta IPS' or a.`Aseguradora_salud_mental`= 'Este usuario no consulta en esta IPS' or a.`Pro_AIEPI`= 'Este usuario no consulta en esta IPS' or a.`Dete_cancer_colon`= 'Este usuario no consulta en esta IPS' or a.`Programa_cardio`= 'Este usuario no consulta en esta IPS' or

a.`Aten_prim_infa` = 'No se encuentra' or a.`Aten_Infancia` = 'No se encuentra' or a.`Aten_Adolescente`= 'No se encuentra' or a.`Joven` = 'No se encuentra' or a.`Aten_adultez` = 'No se encuentra' or a.`Adulto` = 'No se encuentra' or a.`Planificacion`= 'No se encuentra' or a.`Embarazo`= 'No se encuentra' or a.`Cuello_uterino`= 'No se encuentra' or a.`Dete_cancer_pros`= 'No se encuentra' or a.`Salud_oral`= 'No se encuentra' or a.`Vacunacion`= 'No se encuentra' or a.`Agudeza_visual`= 'No se encuentra' or a.`Alteraciones_mama`= 'No se encuentra' or a.`Aseguradora_adicciones`= 'No se encuentra' or a.`Aseguradora_salud_mental`= 'No se encuentra' or a.`Pro_AIEPI`= 'No se encuentra' or a.`Dete_cancer_colon`= 'No se encuentra' or a.`Programa_cardio`= 'No se encuentra')";

//$query_Recordset1 = "SELECT * FROM `tbl_remision` WHERE Aseguradora='".$_SESSION['vusuario']."' and `Crecimiento_desarrollo` = 'Remitido' or `Joven` = 'Remitido' or `Adulto` = 'Remitido' or `Planificacion`= 'Remitido' or `Embarazo`= 'Remitido' or `Cuello_uterino`= 'Remitido' or `Salud_oral`= 'Remitido' or `Vacunacion`= 'Remitido' or `Agudeza_visual`= 'Remitido' or `Alteraciones_mama`= 'Remitido'";

$Recordset1 = mysqli_query($remision, $query_Recordset1) or die(mysql_error());
$row_Recordset1 = mysqli_fetch_assoc($Recordset1);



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

</head>

<body>
<form id="forma1" name="forma1" method="POST" action="Actualiza_remision_eps.php">
<table border="1" align="center">
  <tr>
  
  
  
    <td><?php echo utf8_encode('Id')?></td>
     <td><?php echo utf8_encode('Tipo identificación')?></td>
     <td><?php echo utf8_encode('Identificacion')?></td>
	
	 <td><?php echo utf8_encode('Primer nombre')?></td>
	 <td><?php echo utf8_encode('Segundo nombre')?></td>
	 <td><?php echo utf8_encode('Primer apellido')?></td>
	 <td><?php echo utf8_encode('Segundo apellido')?></td>
	 <td><?php echo utf8_encode('Sexo')?></td>
	 <td><?php echo utf8_encode('Fecha_nacimiento')?></td>
	 <td><?php echo utf8_encode('Identificacion cotizante')?></td>
	 <td><?php echo utf8_encode('Dirección')?></td>
	 <td><?php echo utf8_encode('Teléfono')?></td>
	 <td><?php echo utf8_encode('Celular')?></td>
	 <td><?php echo utf8_encode('Barrio')?></td>
		
	 <td><?php echo utf8_encode('Fecha de captación')?></td>
	 <td><?php echo utf8_encode('Fecha de digitación')?></td>
     <td><?php echo utf8_encode('Edad')?></td>
     <td><?php echo utf8_encode('Programa')?></td>
     <td><?php echo utf8_encode('Institucion educativa')?></td>
     <td><?php echo utf8_encode('Grado')?></td>
	 <td><?php echo utf8_encode('Regimen')?></td>
	 <td><?php echo utf8_encode('Aseguradora')?></td>
     <td><?php echo utf8_encode('1. Atención en salud primera Infancia (8 días a 5 años)')?></td>
     <td><?php echo utf8_encode('Fecha Atención en salud primera Infancia (8 días a 5 años)')?></td>
     <td><?php echo utf8_encode('2. Programa AIEPI (IRA - EDA) < 5 años')?></td>
     <td><?php echo utf8_encode('Fecha Programa AIEPI (IRA - EDA) < 5 años ')?></td>

     <td><?php echo utf8_encode('3. Atención en salud a la Infancia (6 a 11 años)')?></td>
     <td><?php echo utf8_encode('Fecha Atención en salud a la Infancia (6 a 11 años)')?></td>
     <td><?php echo utf8_encode('4. Atención en salud a la Adolescencia (12 a 17 años)')?></td>
     <td><?php echo utf8_encode('Fecha Atención en salud a la Adolescencia (12 a 17 años)')?></td>
     <td><?php echo utf8_encode('5. Detección temprana de alteraciones del joven (18 a 29 años)')?></td>
     <td><?php echo utf8_encode('Fecha Detección temprana de alteraciones del joven (18 a 29 años)')?></td>
     <td><?php echo utf8_encode('6. Atención en salud a la Adultez (29 a 59 años)')?></td>
     <td><?php echo utf8_encode('Fecha Atención en salud a la Adultez (29 a 59 años)')?></td>
     <td><?php echo utf8_encode('7. Atención en salud a la Vejez (60 años y mas)')?></td>
     <td><?php echo utf8_encode('Fecha Atención en salud a la Vejez (60 años y mas)')?></td>
     <td><?php echo utf8_encode('8. Atención en planificación familiar y anticoncepción (14 a 59 años para las mujeres y  de 14 en adelante para los hombres)')?></td>
     <td><?php echo utf8_encode('Fecha Atención en planificación familiar y anticoncepción (14 a 59 años para las mujeres y  de 14 en adelante para los hombres)')?></td>
     <td><?php echo utf8_encode('9. Atención para Cuidado prenatal')?></td>
     <td><?php echo utf8_encode('Fecha Atención para Cuidado prenatal')?></td>
     <td><?php echo utf8_encode('10. Detección temprana de alteraciones de cuello uterino (25 a 69 años) y Tamizaje de oportunidad (después de los 20 según factores de riesgo)')?></td>
     <td><?php echo utf8_encode('Fecha Detección temprana de alteraciones de cuello uterino (25 a 69 años) y Tamizaje de oportunidad (después de los 20 según factores de riesgo)')?></td>
     <td><?php echo utf8_encode('11. Detección temprana de cáncer de próstata (a partir de los 50 cada 2 años) ')?></td>
     <td><?php echo utf8_encode('Fecha Detección temprana de cáncer de próstata (a partir de los 50 cada 2 años) ')?></td>
     <td><?php echo utf8_encode('12. Detección temprana de cáncer de colon (> 45 años cada 5 años)')?></td>
     <td><?php echo utf8_encode('Fecha Detección temprana de cáncer de colon (> 45 años cada 5 años) ')?></td>

     <td><?php echo utf8_encode('13. Atención en Salud Bucal')?></td>
     <td><?php echo utf8_encode('Fecha Atención en Salud Bucal')?></td>
     <td><?php echo utf8_encode('14. Vacunación según esquema')?></td>
     <td><?php echo utf8_encode('Fecha Vacunación según esquema')?></td>
     <td><?php echo utf8_encode('15. Valoración de alteraciones agudeza visual')?></td>
     <td><?php echo utf8_encode('Fecha Valoración de alteraciones agudeza visual')?></td>
     <td><?php echo utf8_encode('16. Detección temprana de alteraciones de mama (40 años y más examen clínico y a partir de los 50 mamografía cada 2 años)')?></td>
     <td><?php echo utf8_encode('Fecha Detección temprana de alteraciones de mama (40 años y más examen clínico y a partir de los 50 mamografía cada 2 años)')?></td>
	  <td><?php echo utf8_encode('17. Adicciones')?></td>
     <td><?php echo utf8_encode('Fecha Adicciones')?></td>
	 <td><?php echo utf8_encode('18. Atención en salud mental EAPB')?></td>
     <td><?php echo utf8_encode('Fecha Atención en salud mental EAPB ')?></td>
 <td><?php echo utf8_encode('19. Programa Cardiovascular EAPB')?></td>
     <td><?php echo utf8_encode('Fecha Programa Cardiovascular EAPB')?></td>
   <td><?php echo utf8_encode('Observaciones Ingreso')?></td>  
	 <td><?php echo utf8_encode('Observaciones Respuesta')?></td>
  
   </tr>
  <?php do { ?>
    <tr>
 <td>

<a href="javascript:enviar(<?php echo $row_Recordset1['Id']; ?>)"> <?php echo $row_Recordset1['Id']; ?>&nbsp; </a>

 </td> 
            
     <td><?php echo $row_Recordset1['Tipo_id']; ?></td>
     <td><?php echo $row_Recordset1['Identificacion']; ?></td>
	 <td><?php echo $row_Recordset1['Primer_nombre']; ?></td>
	 <td><?php echo $row_Recordset1['Segundo_nombre']; ?></td>
	 <td><?php echo $row_Recordset1['Primer_apellido']; ?></td>
	 <td><?php echo $row_Recordset1['Segundo_apellido']; ?></td>
	 <td><?php echo $row_Recordset1['Sexo']; ?></td>
	 <td><?php echo $row_Recordset1['Fecha_nacimiento']; ?></td>
	 <td><?php echo $row_Recordset1['Identificacion_cotizante']; ?></td>
	 <td><?php echo $row_Recordset1['Direccion']; ?></td>
	 <td><?php echo $row_Recordset1['Telefono']; ?></td>
	 <td><?php echo $row_Recordset1['Celular']; ?></td>
	 <td><?php echo $row_Recordset1['Barrio']; ?></td>
	 <td><?php echo $row_Recordset1['Fecha_visita']; ?></td>
	 <td><?php echo $row_Recordset1['Fecha_digitacion']; ?></td>
	 <td><?php echo $row_Recordset1['Edad']; ?></td>
     <td><?php echo $row_Recordset1['Programa']; ?></td>
     <td><?php echo $row_Recordset1['Institucion_educativa']; ?></td>
     <td><?php echo $row_Recordset1['Grado']; ?></td>
	 <td><?php echo $row_Recordset1['Regimen']; ?></td>
	 <td><?php echo $row_Recordset1['Aseguradora']; ?></td>
	 <td><?php echo $row_Recordset1['Aten_prim_infa']; ?></td>
     <td><?php echo $row_Recordset1['F_Aten_prim_infa']; ?></td>
	 <td><?php echo $row_Recordset1['Pro_AIEPI']; ?></td>
     <td><?php echo $row_Recordset1['F_Pro_AIEPI']; ?></td>

<td><?php echo $row_Recordset1['Aten_Infancia']; ?></td>
     <td><?php echo $row_Recordset1['F_Aten_Infancia']; ?></td>
<td><?php echo $row_Recordset1['Aten_Adolescente']; ?></td>
     <td><?php echo $row_Recordset1['F_Aten_Adolescente']; ?></td>

     <td><?php echo $row_Recordset1['Joven']; ?></td>
     <td><?php echo $row_Recordset1['F_Joven']; ?></td>
     <td><?php echo $row_Recordset1['Aten_adultez']; ?></td>
     <td><?php echo $row_Recordset1['F_Aten_adultez']; ?></td>
     <td><?php echo $row_Recordset1['Adulto']; ?></td>
     <td><?php echo $row_Recordset1['F_Adulto']; ?></td>
     <td><?php echo $row_Recordset1['Planificacion']; ?></td>
     <td><?php echo $row_Recordset1['F_Planificacion']; ?></td>
     <td><?php echo $row_Recordset1['Embarazo']; ?></td>
      <td><?php echo $row_Recordset1['F_Embarazo']; ?></td>
      <td><?php echo $row_Recordset1['Cuello_uterino']; ?></td>
    <td><?php echo $row_Recordset1['F_Cuello_uterino']; ?></td>
      <td><?php echo $row_Recordset1['Dete_cancer_pros']; ?></td>
    <td><?php echo $row_Recordset1['F_Dete_cancer_pros']; ?></td>
      <td><?php echo $row_Recordset1['Dete_cancer_colon']; ?></td>
    <td><?php echo $row_Recordset1['F_Dete_cancer_colon']; ?></td>

     <td><?php echo $row_Recordset1['Salud_oral']; ?></td>
    <td><?php echo $row_Recordset1['F_Salud_oral']; ?></td>
     <td><?php echo $row_Recordset1['Vacunacion']; ?></td>
    <td><?php echo $row_Recordset1['F_Vacunacion']; ?></td>
     <td><?php echo $row_Recordset1['Agudeza_visual']; ?></td>
     <td><?php echo $row_Recordset1['F_Agudeza_visual']; ?></td>
     <td><?php echo $row_Recordset1['Alteraciones_mama']; ?></td>
    <td><?php echo $row_Recordset1['F_Alteraciones_mama']; ?></td>
	 <td><?php echo $row_Recordset1['Aseguradora_adicciones']; ?></td>
    <td><?php echo $row_Recordset1['F_Aseguradora_adicciones']; ?></td>
	 <td><?php echo $row_Recordset1['Aseguradora_salud_mental']; ?></td>
    <td><?php echo $row_Recordset1['F_Aseguradora_salud_mental']; ?></td>
	 <td><?php echo $row_Recordset1['Programa_cardio']; ?></td>
    <td><?php echo $row_Recordset1['F_Programa_cardio']; ?></td>
	<td><?php echo $row_Recordset1['Observacion_ingreso_aseguradora']; ?></td>
	<td><?php echo $row_Recordset1['Observacion_aseguradora']; ?></td>
       
    </tr>
    <?php } while ($row_Recordset1 = mysqli_fetch_assoc($Recordset1)); ?>
    
	    <?php } ?>	
	
	
    <!--<tr>
    <td><a href="Ingreso_datos_remision.php?vid=<?php echo $_SESSION["Identificacion"]; ?>">Nuevo</a></td>
    <td colspan="39"></td>
    </tr>
    -->
    
</table>

<input type="hidden" id="recordID" name="recordID" VALUE="<?php echo $row_Recordset1['Identificacion']; ?>" >

</form>

<?php require_once('Connections/remision.php'); ?>
<?php

mysqli_select_db($remision, $database_remision);

//$query_Recordset1 = "SELECT * FROM tbl_remision where Identificacion='".$_SESSION['Identificacion']."'";



$Recordset1 = mysqli_query($remision, $query_Recordset1) or die(mysql_error());
$row_Recordset1 = mysqli_fetch_assoc($Recordset1);




mysqli_free_result($Recordset1);
?>
 <p><a href="Principal.php">principal</a></p>
