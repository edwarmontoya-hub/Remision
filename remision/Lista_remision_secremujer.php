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
$query_Recordset1 = "SELECT * FROM tbl_remision as a, tbl_usuario as b where a.Identificacion = b.Identificacion and (

a.`Embarazo_adolescente`= 'Remitido' or a.`Empoderamiento_mujer` = 'Remitido' or a.`Sec_muj_asesoria` = 'Remitido'
or a.`Embarazo_adolescente`= 'No contesta' or a.`Empoderamiento_mujer` = 'No contesta' or a.`Sec_muj_asesoria` = 'No contesta'
or a.`Embarazo_adolescente`= 'No hay disponibilidad del servicio en la fecha' or a.`Empoderamiento_mujer` = 'No hay disponibilidad del servicio en la fecha' or a.`Sec_muj_asesoria` =  'No hay disponibilidad del servicio en la fecha'
or a.`Embarazo_adolescente`= 'No hay disponibilidad del subsidio' or a.`Empoderamiento_mujer` = 'No hay disponibilidad del subsidio' or a.`Sec_muj_asesoria` =  'No hay disponibilidad del subsidio'
or a.`Embarazo_adolescente`= 'No se encuentra' or a.`Empoderamiento_mujer` = 'No se encuentra' or a.`Sec_muj_asesoria` = 'No se encuentra'
or a.`Embarazo_adolescente`= 'Queda en lista de espera' or a.`Empoderamiento_mujer` = 'Queda en lista de espera' or a.`Sec_muj_asesoria` = 'Queda en lista de espera'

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
<form id="forma1" name="forma1" method="POST" action="Actualiza_remision_secremujer.php">
<table border="1" align="center">
  <tr>
  
   <td><?php echo utf8_encode('Id')?></td>
    <td><?php echo utf8_encode('Tipo identificación')?></td>
    <td><?php echo utf8_encode('Identificación')?></td>
	<td><?php echo utf8_encode('Primer nombre')?></td>
	<td><?php echo utf8_encode('Segundo nombre')?></td>
	<td><?php echo utf8_encode('Primer apellido')?></td>
	<td><?php echo utf8_encode('Segundo apellido')?></td>
	<td><?php echo utf8_encode('Sexo')?></td>
	<td><?php echo utf8_encode('Fecha_nacimiento')?></td>
	<td><?php echo utf8_encode('Identificación cotizante')?></td>
	<td><?php echo utf8_encode('Dirección')?></td>
	<td><?php echo utf8_encode('Teléfono')?></td>
	<td><?php echo utf8_encode('Celular')?></td>
	<td><?php echo utf8_encode('Barrio')?></td>
	<td><?php echo utf8_encode('Fecha de captación')?></td>
	<td><?php echo utf8_encode('Fecha de digitación')?></td>
    <td><?php echo utf8_encode('Edad')?></td>
    <td><?php echo utf8_encode('Programa')?></td>
    <td><?php echo utf8_encode('Institución educativa')?></td>
    <td><?php echo utf8_encode('Grado')?></td>
	<td><?php echo utf8_encode('Regimen')?></td>
	<td><?php echo utf8_encode('Aseguradora')?></td>

    <td><?php echo utf8_encode('48.Secretaría de la Mujer: Asesoría jurídica y psicológica con enfoque de género (mujeres violentadas)')?></td>
	<td><?php echo utf8_encode('Fecha Secretaría de la Mujer: Asesoría jurídica y psicológica con enfoque de género (mujeres violentadas)')?></td>
  
    <td><?php echo utf8_encode('49. Embarazo en adolescente')?></td>
	<td><?php echo utf8_encode('Fecha Embarazo en adolescente')?></td>
	
	<td><?php echo utf8_encode('50. Empoderamiento y autonomía económica de las mujeres (víctimas de violencia - madres cabeza de familia)')?></td>
	<td><?php echo utf8_encode('Fecha Empoderamiento y autonomía económica de las mujeres (víctimas de violencia - madres cabeza de familia)')?></td>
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
	 <td><?php echo $row_Recordset1['Sec_muj_asesoria']; ?></td>     
	 <td><?php echo $row_Recordset1['F_Sec_muj_asesoria']; ?></td>     
	 <td><?php echo $row_Recordset1['Embarazo_adolescente']; ?></td>     
	 <td><?php echo $row_Recordset1['F_Embarazo_adolescente']; ?></td>     
	 <td><?php echo $row_Recordset1['Empoderamiento_mujer']; ?></td>
	 <td><?php echo $row_Recordset1['F_Empoderamiento_mujer']; ?></td>
                        
       <td><?php echo $row_Recordset1['Observacion_equidad']; ?></td>               
      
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
