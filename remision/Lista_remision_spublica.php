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
(

a.`Ayuda_social`= 'Remitido'
or a.`Ayuda_social`= 'No contesta'
or a.`Ayuda_social`= 'No hay disponibilidad del servicio en la fecha'
or a.`Ayuda_social`= 'No hay disponibilidad del subsidio'
or a.`Ayuda_social`= 'No se encuentra'
or a.`Ayuda_social`= 'Queda en lista de espera'

or a.`Red_cuidadores`= 'Remitido'
or a.`Red_cuidadores`= 'No contesta'
or a.`Red_cuidadores`= 'No hay disponibilidad del servicio en la fecha'
or a.`Red_cuidadores`= 'No hay disponibilidad del subsidio'
or a.`Red_cuidadores`= 'No se encuentra'
or a.`Red_cuidadores`= 'Queda en lista de espera'

or a.`Cer_Discapacidad`= 'Remitido'
or a.`Cer_Discapacidad`= 'No contesta'
or a.`Cer_Discapacidad`= 'No hay disponibilidad del servicio en la fecha'
or a.`Cer_Discapacidad`= 'No hay disponibilidad del subsidio'
or a.`Cer_Discapacidad`= 'No se encuentra'
or a.`Cer_Discapacidad`= 'Queda en lista de espera'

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


<script language="javascript" type="text/javascript">
	function enviar(indice)
	{
		document.getElementById("recordID").value = indice;
		document.forma1.submit();
	}
</script>

</head>

<body>
<form id="forma1" name="forma1" method="POST" action="Actualiza_remision_spublica.php">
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
 
	<td><?php echo utf8_encode('36. Centro de Ayudas Sociales (Equipos locomocion y pañales)')?></td>
	<td><?php echo utf8_encode('Fecha Centro de Ayudas Sociales (Equipos locomocion y pañales)')?></td>
    
	<td><?php echo utf8_encode('37. Red cuidadores (zonas 3, 6, 7, 8 y 9) *periodos de inscripcion')?></td>
	<td><?php echo utf8_encode('Fecha Red cuidadores (zonas 3, 6, 7, 8 y 9) *periodos de inscripcion')?></td>

	<td><?php echo utf8_encode('40. Certificacion de Discapacidad')?></td>
	<td><?php echo utf8_encode('Fecha Certificacion de Discapacidad ')?></td>
	
	<td><?php echo utf8_encode('Observaciones ingreso')?></td>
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
	 
	 <td><?php echo $row_Recordset1['Ayuda_social']; ?></td>
	 <td><?php echo $row_Recordset1['F_Ayuda_social']; ?></td>
	 
	 <td><?php echo $row_Recordset1['Red_cuidadores']; ?></td>
	 <td><?php echo $row_Recordset1['F_Red_cuidadores']; ?></td>

	 <td><?php echo $row_Recordset1['Cer_Discapacidad']; ?></td>
	 <td><?php echo $row_Recordset1['F_Cer_Discapacidad']; ?></td>
	  
	 <td><?php echo $row_Recordset1['Observacion_ingreso_salud']; ?></td>    			  
				  
    <td><?php echo $row_Recordset1['Observacion_salud_publica']; ?></td>                     
      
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
$Recordset1 = mysqli_query($remision, $query_Recordset1) or die(mysql_error());
$row_Recordset1 = mysqli_fetch_assoc($Recordset1);

mysqli_free_result($Recordset1);
?>
 <p><a href="Principal.php">principal</a></p>
