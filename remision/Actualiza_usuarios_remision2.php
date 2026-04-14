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

$query_Recordset1 = "SELECT * FROM tbl_remision where Identificacion='".$_SESSION['Identificacion']."'";
$Recordset1 = mysqli_query($remision, $query_Recordset1) or die(mysql_error());
$row_Recordset1 = mysqli_fetch_assoc($Recordset1);
$totalRows_Recordset1 = mysqli_num_rows($Recordset1);





?><!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Documento sin t&iacute;tulo</title>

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

 
 



<form id="forma1" name="forma1" method="POST" action="Actualiza_remision.php">
<table border="1" align="center">
  <tr>
  
   <td> <?php echo utf8_encode('Id')?></td>
    <td> <?php echo utf8_encode('Tipo identificación')?></td>
    <td> <?php echo utf8_encode('Identificacion')?></td>
	<td> <?php echo utf8_encode('Fecha de captación')?></td>
	<td> <?php echo utf8_encode('Fecha de Digitacion')?></td>
    <td> <?php echo utf8_encode('Edad')?></td>
    <td> <?php echo utf8_encode('Programa')?></td>
    <td> <?php echo utf8_encode('Institucion educativa')?></td>
    <td> <?php echo utf8_encode('Grado')?></td>
	<td> <?php echo utf8_encode('Regimen')?></td>
	<td> <?php echo utf8_encode('Aseguradora')?></td>
    <td> <?php echo utf8_encode('1. Detección de alteraciones del crecimiento y desarrollo < de 10 años')?></td>
    <td> <?php echo utf8_encode('2. Detección temprana de las alteraciones del joven sano de 10 a 29 años')?></td>
    <td> <?php echo utf8_encode('3. Detección de las alteraciones del adulto')?></td>
    <td> <?php echo utf8_encode('4. Atención en planificación familiar a hombres y mujeres')?></td>
    <td> <?php echo utf8_encode('5. Detección temprana de las alteraciones del embarazo')?></td>
    <td> <?php echo utf8_encode('6. Detección temprana de las alteraciones del cuello uterino')?></td>
    <td> <?php echo utf8_encode('7. Atención preventiva en salud bucal')?></td>
    <td> <?php echo utf8_encode('8. Vacunación')?></td>
    <td> <?php echo utf8_encode('9. Detección temprana de las alteraciones de la agudeza visual (4-11-16-45-55-65 y mas de 65 años')?></td>
    <td> <?php echo utf8_encode('10. Detección temprana de las alteraciones de la mama')?></td>
	<td> <?php echo utf8_encode('Adicciones')?></td>
	<td> <?php echo utf8_encode('Salud Mental')?></td>
	<td> <?php echo utf8_encode('Observaciones Aseguradora')?></td>
	
	<td> <?php echo utf8_encode('11. APS Salud Mental')?></td>
    <td> <?php echo utf8_encode('12. Adicciones')?></td>
    <td> <?php echo utf8_encode('13. Sin SGSSS')?></td>
    <td> <?php echo utf8_encode('14. Roedores')?></td>
    <td> <?php echo utf8_encode('15. Vectores')?></td>
    <td> <?php echo utf8_encode('16. Manipulacion de aplimentos')?></td>
    <td> <?php echo utf8_encode('17. Red lactancia Municipal')?></td>
	<td> <?php echo utf8_encode('18. Programas de enfermedades cronicas (HTA, DM, EPOC, Osteoartulares)')?></td>
    <td> <?php echo utf8_encode('19. PANI Gestantes')?></td>
    <td> <?php echo utf8_encode('20. MANA entre 6 meses y < 6 años')?></td>
	<td> <?php echo utf8_encode('21. Bioseguridad')?></td>
	<td> <?php echo utf8_encode('Ver mejor ')?></td>
	<td> <?php echo utf8_encode('Sonreir mejor ')?></td>
	<td> <?php echo utf8_encode('Ayuda social ')?></td>
	<td> <?php echo utf8_encode('Red cuidadores ')?></td>
	<td> <?php echo utf8_encode('6000 Familias ')?></td>
	<td> <?php echo utf8_encode('Embarazada menor de 19 años ')?></td>
	<td> <?php echo utf8_encode('Observacion Secretaria de Salud ')?></td>
	
	
	<td> <?php echo utf8_encode('22. Obras públicas')?></td>
    <td> <?php echo utf8_encode('23. Primaria')?></td>
    <td> <?php echo utf8_encode('24. Secundaria')?></td>
    <td> <?php echo utf8_encode('25. Formación para el emprendimiento')?></td>
    <td> <?php echo utf8_encode('26. Formulación de proyectos productivos')?></td>
    <td> <?php echo utf8_encode('27. Embarazo en adolescente')?></td>
	<td> <?php echo utf8_encode('28. Asesoría jurídica enfoque de genero')?></td>
    <td> <?php echo utf8_encode('29. Comedores')?></td>
    <td> <?php echo utf8_encode('30. Programa Discapacidad')?></td>
    <td> <?php echo utf8_encode('31. Programa Adulto mayor')?></td>
    <td> <?php echo utf8_encode('32. Subsidio adulto mayor')?></td>
   <td> <?php echo utf8_encode('Observacion Secretaria de Bienestar Social: ')?></td>
   
   <td> <?php echo utf8_encode('33. Fauna silvestre')?></td>
    <td> <?php echo utf8_encode('34. Asesoría y asistencia agropecuaria')?></td>
	 	
	
	
	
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
	  
	  
	  <td><?php echo $row_Recordset1['Crecimiento_desarrollo']; ?>&nbsp; </td>
      <td><?php echo $row_Recordset1['Joven']; ?>&nbsp; </td>
      <td><?php echo $row_Recordset1['Adulto']; ?>&nbsp; </td>
      <td><?php echo $row_Recordset1['Planificacion']; ?>&nbsp; </td>
      <td><?php echo $row_Recordset1['Embarazo']; ?>&nbsp; </td>
      <td><?php echo $row_Recordset1['Cuello_uterino']; ?>&nbsp; </td>
      <td><?php echo $row_Recordset1['Salud_oral']; ?>&nbsp; </td>
      <td><?php echo $row_Recordset1['Vacunacion']; ?>&nbsp; </td>
      <td><?php echo $row_Recordset1['Agudeza_visual']; ?>&nbsp; </td>
      <td><?php echo $row_Recordset1['Alteraciones_mama']; ?>&nbsp; </td>
	  <td><?php echo $row_Recordset1['Aseguradora_adicciones']; ?>&nbsp; </td>
	  <td><?php echo $row_Recordset1['Aseguradora_salud_mental']; ?>&nbsp; </td>
	  <td><?php echo $row_Recordset1['Observacion_ingreso_aseguradora']; ?>&nbsp; </td>
	    
      <td><?php echo $row_Recordset1['Salud_mental']; ?>&nbsp; </td>
      <td><?php echo $row_Recordset1['Adicciones']; ?>&nbsp; </td>
      <td><?php echo $row_Recordset1['Sin_sgsss']; ?>&nbsp; </td>
      <td><?php echo $row_Recordset1['Roedores']; ?>&nbsp; </td>
      <td><?php echo $row_Recordset1['Vectores']; ?>&nbsp; </td>
      <td><?php echo $row_Recordset1['Manipulacion_alimentos']; ?>&nbsp; </td>
      <td><?php echo $row_Recordset1['Red_lactancia']; ?>&nbsp; </td>
      <td><?php echo $row_Recordset1['Enfermedad_cronica']; ?>&nbsp; </td>
	  <td><?php echo $row_Recordset1['Pani_gestantes']; ?>&nbsp; </td>
      <td><?php echo $row_Recordset1['Mana']; ?>&nbsp; </td>
	  <td><?php echo $row_Recordset1['Bioseguridad']; ?>&nbsp; </td>
	  <td><?php echo $row_Recordset1['Ver_mejor']; ?>&nbsp; </td>
	  <td><?php echo $row_Recordset1['Sonreir_mejor']; ?>&nbsp; </td>
	  <td><?php echo $row_Recordset1['Ayuda_social']; ?>&nbsp; </td>
	  <td><?php echo $row_Recordset1['Red_cuidadores']; ?>&nbsp; </td>
	  <td><?php echo $row_Recordset1['Familias_seismil']; ?>&nbsp; </td>
	  <td><?php echo $row_Recordset1['Embarazo_menos_19_anos']; ?>&nbsp; </td>
	  <td><?php echo $row_Recordset1['Observacion_ingreso_salud']; ?>&nbsp; </td>
  
      <td><?php echo $row_Recordset1['Obras_publicas']; ?>&nbsp; </td>
      <td><?php echo $row_Recordset1['Educacion_primaria']; ?>&nbsp; </td>
      <td><?php echo $row_Recordset1['Educacion_secundaria']; ?>&nbsp; </td>
      <td><?php echo $row_Recordset1['Emprendimiento']; ?>&nbsp; </td>
      <td><?php echo $row_Recordset1['Formulacion_proyecto']; ?>&nbsp; </td>
      <td><?php echo $row_Recordset1['Embarazo_adolescente']; ?>&nbsp; </td>     
	 <td><?php echo $row_Recordset1['Asesoria_juridica']; ?>&nbsp; </td>
      <td><?php echo $row_Recordset1['Comedores']; ?>&nbsp; </td>
      <td><?php echo $row_Recordset1['Discapacidad']; ?>&nbsp; </td>
      <td><?php echo $row_Recordset1['Adulto_mayor']; ?>&nbsp; </td>
      <td><?php echo $row_Recordset1['Subsidio_adulto']; ?>&nbsp; </td>
	  <td><?php echo $row_Recordset1['Observacion_ingreso_bienestar']; ?>&nbsp; </td>

      <td><?php echo $row_Recordset1['fauna_silvestre']; ?>&nbsp; </td>
      <td><?php echo $row_Recordset1['Asesoria_ambiente']; ?>&nbsp; </td>
                                   
                        
                     
      
      
      
    </tr>
    <?php } while ($row_Recordset1 = mysqli_fetch_assoc($Recordset1)); ?>
    
    <tr>
    <td><a href="Ingreso_datos_remision.php?vid=<?php echo $_SESSION["Identificacion"]; ?>">Nuevo</a></td>
    <td colspan="39"></td>
    </tr>
    
    
</table>

<!-- cierra DIV -->
</div>   

<input type="hidden" id="recordID" name="recordID" VALUE="<?php echo $row_Recordset1['Identificacion']; ?>" >

</form>

<?php require_once('Connections/remision.php'); ?>
<?php



mysqli_select_db($remision, $database_remision);

$query_Recordset1 = "SELECT * FROM tbl_remision where Identificacion='".$_SESSION['Identificacion']."'";
$Recordset1 = mysqli_query($remision, $query_Recordset1) or die(mysql_error());
$row_Recordset1 = mysqli_fetch_assoc($Recordset1);
$totalRows_Recordset1 = mysqli_num_rows($Recordset1);



mysqli_free_result($Recordset1);
?>



 <p><a href="Principal.php">principal</a></p>
 






