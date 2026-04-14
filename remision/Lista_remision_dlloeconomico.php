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
//$query_Recordset1 = "SELECT * FROM tbl_remision where Identificacion='".$_SESSION['Identificacion']."'";
//$query_Recordset1 = "SELECT * FROM tbl_remision where Aseguradora='".$_SESSION['vusuario']."'";
//$query_Recordset1 = "SELECT * FROM tbl_remision where Aseguradora='".$_SESSION['vusuario']."' and (`Crecimiento_desarrollo` = 'Remitido'or `Joven` = 'Remitido' or `Adulto` = 'Remitido' or `Planificacion`= 'Remitido' or `Embarazo`= 'Remitido' or `Cuello_uterino`= 'Remitido' or `Salud_oral`= 'Remitido' or `Vacunacion`= 'Remitido' or `Agudeza_visual`= 'Remitido' or `Alteraciones_mama`= 'Remitido')";
$query_Recordset1 = "SELECT * FROM tbl_remision as a, tbl_usuario as b where a.Identificacion = b.Identificacion and 

(a.`Emprendimiento`= 'Remitido' or a.`Cap_empleo` = 'Remitido' 
or a.`Emprendimiento`= 'No contesta' or a.`Cap_empleo` = 'No contesta' or a.`Age_empleo` = 'No contesta' or a.`Cir_solidarios` = 'No contesta'
or a.`Emprendimiento`= 'No hay disponibilidad del servicio en la fecha' or a.`Cap_empleo` = 'No hay disponibilidad del servicio en la fecha' or a.`Age_empleo` = 'No hay disponibilidad del servicio en la fecha' or a.`Cir_solidarios` = 'No hay disponibilidad del servicio en la fecha'
or a.`Emprendimiento`= 'No hay disponibilidad del subsidio' or a.`Cap_empleo` = 'No hay disponibilidad del subsidio' or a.`Age_empleo` = 'No hay disponibilidad del subsidio' or a.`Cir_solidarios` = 'No hay disponibilidad del subsidio'

or a.`Emprendimiento`= 'No se encuentra' or a.`Cap_empleo` = 'No se encuentra' or a.`Age_empleo` = 'No se encuentra' or a.`Cir_solidarios` = 'No se encuentra'

or a.`Emprendimiento`= 'Queda en lista de espera' or a.`Cap_empleo` = 'Queda en lista de espera' or a.`Age_empleo` = 'Queda en lista de espera' or a.`Cir_solidarios` = 'Queda en lista de espera'

)";
//$query_Recordset1 = "SELECT * FROM `tbl_remision` WHERE Aseguradora='".$_SESSION['vusuario']."' and `Crecimiento_desarrollo` = 'Remitido' or `Joven` = 'Remitido' or `Adulto` = 'Remitido' or `Planificacion`= 'Remitido' or `Embarazo`= 'Remitido' or `Cuello_uterino`= 'Remitido' or `Salud_oral`= 'Remitido' or `Vacunacion`= 'Remitido' or `Agudeza_visual`= 'Remitido' or `Alteraciones_mama`= 'Remitido'";


$Recordset1 = mysqli_query($remision, $query_Recordset1) or die(mysql_error());
$row_Recordset1 = mysqli_fetch_assoc($Recordset1);

If ($row_Recordset1 == NULL)
	
	{
		echo "No hay datos";
		
	}
	else
	{		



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

</head>

<body>
<form id="forma1" name="forma1" method="POST" action="Actualiza_remision_dlloeconomico.php">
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
   
      <td><?php echo utf8_encode('44. Formación para el emprendimiento')?></td>
	  <td><?php echo utf8_encode('Fecha Formación para el emprendimiento')?></td>
     <td><?php echo utf8_encode('45. Capacitación para el empleo')?></td>
	 <td><?php echo utf8_encode('Fecha Formulación de proyectos productivos')?></td>
     <td><?php echo utf8_encode('46. Agencia pública de empleo (Intermediación laboral)')?></td>
	 <td><?php echo utf8_encode('Fecha Formulación de proyectos productivos')?></td>
     <td><?php echo utf8_encode('47. Círculos solidarios (microfinanzas para emprendedores)')?></td>
	 <td><?php echo utf8_encode('Fecha Formulación de proyectos productivos')?></td>

     <td><?php echo utf8_encode('Observaciones')?></td>
	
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
	
     <td><?php echo $row_Recordset1['Emprendimiento']; ?></td>
	 <td><?php echo $row_Recordset1['F_Emprendimiento']; ?></td>
    
	<td><?php echo $row_Recordset1['Cap_empleo']; ?></td>
	<td><?php echo $row_Recordset1['F_Cap_empleo']; ?></td>
	<td><?php echo $row_Recordset1['Age_empleo']; ?></td>
	<td><?php echo $row_Recordset1['F_Age_empleo']; ?></td>
	<td><?php echo $row_Recordset1['Cir_solidarios']; ?></td>
	<td><?php echo $row_Recordset1['F_Cir_solidarios']; ?></td>

	<td><?php echo $row_Recordset1['Observacion_dllo_economico']; ?></td>
      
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
