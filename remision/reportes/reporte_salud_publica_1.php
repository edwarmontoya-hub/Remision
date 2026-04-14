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

echo "SALUD PÚBLICA";

		
	$sql = "SELECT * FROM tbl_remision as a, tbl_usuario as b where a.Identificacion = b.Identificacion and 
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
		
		<td>36. Centro de Ayudas Sociales (Equipos locomoción y pañales)</td>
		<td>Fecha Centro de Ayudas Sociales (Equipos locomoción y pañales)</td>
		<td>37. Red cuidadores (zonas 3, 6, 7, 8 y 9) *periodos de inscripción</td>
		<td>Fecha Red cuidadores (zonas 3, 6, 7, 8 y 9) *periodos de inscripción</td>
		<td>40. Certificacion de Discapacidad</td>
		<td>Fecha Certificacion de Discapacidad </td>

		<td>Observación Respuesta Secretaria de Salud - Salud Publica</td>
		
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
	
		<td><?php echo $linea["Ayuda_social"] ?></td>
		<td><?php echo $linea["F_Ayuda_social"] ?></td>
		<td><?php echo $linea["Red_cuidadores"] ?></td>
		<td><?php echo $linea["F_Red_cuidadores"] ?></td>
		<td><?php echo $linea["Cer_Discapacidad"] ?></td>
		<td><?php echo $linea["F_Cer_Discapacidad"] ?></td>

		<td><?php echo $linea["Observacion_salud_publica"] ?></td>
       
        </tr>
        <?php
    } 

	
?>

    </table>

 <p><p><p><a href="/remisiones/principal.php">principal</a></p>
</body>
</html>
