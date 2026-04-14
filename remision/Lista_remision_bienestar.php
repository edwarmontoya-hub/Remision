<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>USUARIOS</title>

<?php 
session_start();

require_once('Connections/remision.php');
mysqli_select_db($remision, $database_remision);

echo "USUARIO:".$_SESSION['vusuario'];

//echo "Mes seleccionado:".$_POST['cbo_mes'];

if (!Empty($_POST['Identificacion'])) $_SESSION["Identificacion"] = $_POST['Identificacion'];

//ECHO "<br> NUMERO DE IDENTIFICACION:".$_SESSION["Identificacion"]

?>

<?php
mysqli_select_db($remision, $database_remision);

$query_Recordset1 = "SELECT * FROM tbl_remision as a, tbl_usuario as b where a.Identificacion = b.Identificacion and 
(
a.`Comedores`= 'Remitido' or a.`Discapacidad` = 'Remitido' 
or a.`Comedores`= 'No contesta' or a.`Discapacidad` = 'No contesta' 
or a.`Comedores`= 'No hay disponibilidad del servicio en la fecha' or a.`Discapacidad` = 'No hay disponibilidad del servicio en la fecha' 
or a.`Comedores`= 'No hay disponibilidad del subsidio' or a.`Discapacidad` = 'No hay disponibilidad del subsidio' 
or a.`Comedores`= 'No se encuentra' or a.`Discapacidad` = 'No se encuentra' 
or a.`Comedores`= 'Queda en lista de espera' or a.`Discapacidad` = 'Queda en lista de espera' 
or a.`Encuesta_SISBEN` = 'Remitido' or a.`Encuesta_SISBEN` = 'No contesta'
or a.`Encuesta_SISBEN` = 'No hay disponibilidad del servicio en la fecha'
or a.`Encuesta_SISBEN` = 'No hay disponibilidad del subsidio'
or a.`Encuesta_SISBEN` = 'No se encuentra'
or a.`Encuesta_SISBEN` = 'Queda en lista de espera'
)";



$Recordset1 = mysqli_query($remision, $query_Recordset1) or die(mysql_error());
$row_Recordset1 = mysqli_fetch_assoc($Recordset1);


If ($row_Recordset1 == NULL)
	
	{
		echo "No hay datos";
		
	}
	else
	{		

?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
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

</head>

<body>
<form id="forma1" name="forma1" method="POST" action="Actualiza_remision_bienestar.php">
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
	 <td><?php echo utf8_encode('Fecha de digitacion')?></td>
     <td><?php echo utf8_encode('Edad')?></td>
     <td><?php echo utf8_encode('Programa')?></td>
     <td><?php echo utf8_encode('Institucion educativa')?></td>
     <td><?php echo utf8_encode('Grado')?></td>
	 <td><?php echo utf8_encode('Regimen')?></td>
	 <td><?php echo utf8_encode('Aseguradora')?></td>
 
     <td><?php echo utf8_encode('51. Comedores  comunitarios')?></td>
	 <td><?php echo utf8_encode('Fecha Comedores  comunitarios')?></td>
	
     <td><?php echo utf8_encode('52. Programa Discapacidad')?></td>
	 <td><?php echo utf8_encode('Fecha Programa Discapacidad')?></td>

     <td><?php echo utf8_encode('53.Encuesta SISBEN')?></td>
	 <td><?php echo utf8_encode('Fecha Encuesta SISBEN')?></td>
	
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
	 
	 <td><?php echo $row_Recordset1['Comedores']; ?></td>
	 <td><?php echo $row_Recordset1['F_Comedores']; ?></td>
	 <td><?php echo $row_Recordset1['Discapacidad']; ?></td>
	 <td><?php echo $row_Recordset1['F_Discapacidad']; ?></td>
	 <td><?php echo $row_Recordset1['Encuesta_SISBEN']; ?></td>
	 <td><?php echo $row_Recordset1['F_Encuesta_SISBEN']; ?></td>
	  
	  <td><?php echo $row_Recordset1['Observacion_bienestar_social']; ?></td>
     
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

<br>

<?php require_once('Connections/remision.php'); ?>
<?php
mysqli_select_db($remision, $database_remision);

//$query_Recordset1 = "SELECT * FROM tbl_remision where Identificacion='".$_SESSION['Identificacion']."'";
$Recordset1 = mysqli_query($remision, $query_Recordset1) or die(mysql_error());
$row_Recordset1 = mysqli_fetch_assoc($Recordset1);



mysqli_free_result($Recordset1);
?>
 <p><a href="Principal.php">principal</a></p>
