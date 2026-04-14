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

(a.`Roedores`= 'Remitido' or a.`Vectores` = 'Remitido' or a.`Manipulacion_alimentos` = 'Remitido' or a.`Bioseguridad` = 'Remitido' or a.`Defi_con_hig_san_hume` = 'Remitido' or a.`Vacu_anti_can_fel` = 'Remitido'
or a.`Roedores`= 'No contesta' or a.`Vectores` = 'No contesta' or a.`Manipulacion_alimentos` = 'No contesta' or a.`Bioseguridad` = 'No contesta' or a.`Defi_con_hig_san_hume` = 'No contesta' or a.`Vacu_anti_can_fel` = 'No contesta'
or a.`Roedores`= 'No hay disponibilidad del servicio en la fecha' or a.`Vectores` = 'No hay disponibilidad del servicio en la fecha' or a.`Manipulacion_alimentos` = 'No hay disponibilidad del servicio en la fecha' or a.`Bioseguridad` = 'No hay disponibilidad del servicio en la fecha' or a.`Defi_con_hig_san_hume` = 'No hay disponibilidad del servicio en la fecha' or a.`Vacu_anti_can_fel` = 'No hay disponibilidad del servicio en la fecha'
or a.`Roedores`= 'No hay disponibilidad del subsidio' or a.`Vectores` = 'No hay disponibilidad del subsidio' or a.`Manipulacion_alimentos` = 'No hay disponibilidad del subsidio' or a.`Bioseguridad` = 'No hay disponibilidad del subsidio' or a.`Defi_con_hig_san_hume` = 'No hay disponibilidad del subsidio' or a.`Vacu_anti_can_fel` = 'No hay disponibilidad del subsidio'
or a.`Roedores`= 'No se encuentra' or a.`Vectores` = 'No se encuentra' or a.`Manipulacion_alimentos` = 'No se encuentra' or a.`Bioseguridad` = 'No se encuentra' or a.`Defi_con_hig_san_hume` = 'No se encuentra' or a.`Vacu_anti_can_fel` = 'No se encuentra'
or a.`Roedores`= 'Queda en lista de espera' or a.`Vectores` = 'Queda en lista de espera' or a.`Manipulacion_alimentos` = 'Queda en lista de espera' or a.`Bioseguridad` = 'Queda en lista de espera' or a.`Defi_con_hig_san_hume` = 'Queda en lista de espera' or a.`Vacu_anti_can_fel` = 'Queda en lista de espera' or
a.`Sintom_respiratorio`= 'Remitido'
or a.`Sintom_respiratorio`= 'No contesta'
or a.`Sintom_respiratorio`= 'No hay disponibilidad del servicio en la fecha'
or a.`Sintom_respiratorio`= 'No hay disponibilidad del subsidio'
or a.`Sintom_respiratorio`= 'No se encuentra'
or a.`Sintom_respiratorio`= 'Queda en lista de espera')";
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
<form id="forma1" name="forma1" method="POST" action="Actualiza_remision_vigcon.php">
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
	<td><?php echo utf8_encode('24. Infestación de Roedores (Comunidad)')?></td>
	<td><?php echo utf8_encode('Fecha Infestación de Roedores (Comunidad)')?></td>
    <td><?php echo utf8_encode('25. Vectores')?></td>
	<td><?php echo utf8_encode('Fecha Vectores')?></td>
	<td><?php echo utf8_encode('26. Sintomático Respiratorio (TB)')?></td>
	<td><?php echo utf8_encode('Fecha Sintomático Respiratorio (TB)')?></td>
    <td><?php echo utf8_encode('27. Curso de Manipulación de alimentos *periodos de inscripcion')?></td>
	<td><?php echo utf8_encode('Fecha Curso de Manipulación de alimentos *periodos de inscripcion')?></td>
    <td><?php echo utf8_encode('28. Curso de Bioseguridad *periodos de inscripcion')?></td>   
	<td><?php echo utf8_encode('Fecha Curso de Bioseguridad *periodos de inscripcion')?></td>   
    <td><?php echo utf8_encode('29. Deficientes condiciones higiénico sanitarias y/o humedades graves en viviendas')?></td>   
	<td><?php echo utf8_encode('Fecha Deficientes condiciones higiénico sanitarias y/o humedades graves en viviendas ')?></td>   
    <td><?php echo utf8_encode('30. Vacunación antirrábica caninos y felinos')?></td>   
	<td><?php echo utf8_encode('Fecha Vacunación antirrábica caninos y felinos')?></td>   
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
	 <td><?php echo $row_Recordset1['Roedores']; ?></td>
	 <td><?php echo $row_Recordset1['F_Roedores']; ?></td>
     <td><?php echo $row_Recordset1['Vectores']; ?></td>
	 <td><?php echo $row_Recordset1['F_Vectores']; ?></td>
     <td><?php echo $row_Recordset1['Sintom_respiratorio']; ?></td>
	 <td><?php echo $row_Recordset1['F_Sintom_respiratorio']; ?></td>

     <td><?php echo $row_Recordset1['Manipulacion_alimentos']; ?></td>
	 <td><?php echo $row_Recordset1['F_Manipulacion_alimentos']; ?></td>
	 <td><?php echo $row_Recordset1['Bioseguridad']; ?></td>
	 <td><?php echo $row_Recordset1['F_Bioseguridad']; ?></td>
	 <td><?php echo $row_Recordset1['Defi_con_hig_san_hume']; ?></td>
	 <td><?php echo $row_Recordset1['F_Defi_con_hig_san_hume']; ?></td>
	 <td><?php echo $row_Recordset1['Vacu_anti_can_fel']; ?></td>
	 <td><?php echo $row_Recordset1['F_Vacu_anti_can_fel']; ?></td>
        <td><?php echo $row_Recordset1['Observacion_factores_riesgo']; ?></td>    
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
