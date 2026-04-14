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

//echo "ASEGURADORA: ".$_SESSION['vusuario'];

echo "GESTION DE SERVICIOS EN SALUD";

		
	$sql = "SELECT * FROM tbl_remision as a, tbl_usuario as b where a.Identificacion = b.Identificacion and 
(
a.`Ver_mejor`= 'Remitido' or a.`Sonreir_mejor` = 'Remitido' 
or a.`Ver_mejor`= 'No contesta' or a.`Sonreir_mejor` = 'No contesta' 
or a.`Ver_mejor`= 'No hay disponibilidad del servicio en la fecha' or a.`Sonreir_mejor` = 'No hay disponibilidad del servicio en la fecha' 
or a.`Ver_mejor`= 'No hay disponibilidad del subsidio' or a.`Sonreir_mejor` = 'No hay disponibilidad del subsidio' 
or a.`Ver_mejor`= 'No se encuentra' or a.`Sonreir_mejor` = 'No se encuentra' 
or a.`Ver_mejor`= 'Queda en lista de espera' or a.`Sonreir_mejor` = 'Queda en lista de espera' 

)";
	
	//$row_Recordset1 = mysql_fetch_assoc($sql)
	
	$regs = mysqli_query($remision, $sql) or die(mysql_error());
	
	?>
    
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
	<td>Fecha de digitacion</td>
    <td>Edad</td>
    <td>Programa</td>
    <td>Institucion educativa</td>
    <td>Grado</td>
	<td>Regimen</td>
	<td>Aseguradora</td>
  
	    <td>33. Salud Visual (periodo de inscripcion)</td>
	   <td>Fecha Salud Visual (periodo de inscripcion)</td>
	   
		<td>34. Salud Oral (periodo de inscripcion)</td>
		<td>Fecha Salud Oral (periodo de inscripcion)</td>
   
       <td>Observaciones</td>
		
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
	
 <td><?php echo $linea['Ver_mejor']; ?></td>
	  <td><?php echo $linea['F_Ver_mejor']; ?></td>
	  
	 <td><?php echo $linea['Sonreir_mejor']; ?></td>
	 <td><?php echo $linea['F_Sonreir_mejor']; ?></td>
	  
       <td><?php echo $linea['Observacion_seg_alimentaria']; ?></td>   
		
        </tr>
        <?php
    } 
	
?>

    </table>

 <p><p><p><a href="/remisiones/principal.php">principal</a></p>
</body>
</html>
