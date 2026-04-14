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

echo "HMUA";

		
	$sql = "SELECT * FROM tbl_remision as a, tbl_usuario as b where a.Identificacion = b.Identificacion and 
(
a.`Enfermedad_cronica`= 'Remitido'
or a.`Enfermedad_cronica`= 'No contesta'
or a.`Enfermedad_cronica`= 'No hay disponibilidad del servicio en la fecha'
or a.`Enfermedad_cronica`= 'No hay disponibilidad del subsidio'
or a.`Enfermedad_cronica`= 'No se encuentra'
or a.`Enfermedad_cronica`= 'Queda en lista de espera'

or a.`Prue_rap_VIH_Sif_HB`= 'Remitido'
or a.`Prue_rap_VIH_Sif_HB`= 'No contesta'
or a.`Prue_rap_VIH_Sif_HB`= 'No hay disponibilidad del servicio en la fecha'
or a.`Prue_rap_VIH_Sif_HB`= 'No hay disponibilidad del subsidio'
or a.`Prue_rap_VIH_Sif_HB`= 'No se encuentra'
or a.`Prue_rap_VIH_Sif_HB`= 'Queda en lista de espera'

or a.`Ase_SSyR_PIC`= 'Remitido'
or a.`Ase_SSyR_PIC`= 'No contesta'
or a.`Ase_SSyR_PIC`= 'No hay disponibilidad del servicio en la fecha'
or a.`Ase_SSyR_PIC`= 'No hay disponibilidad del subsidio'
or a.`Ase_SSyR_PIC`= 'No se encuentra'
or a.`Ase_SSyR_PIC`= 'Queda en lista de espera'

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
		
	<td>35. Programa de Enfer Cron PIC (HTA,DM,EPOC,Obesidad)</td>
	<td>Fecha Programa de Enfer Cron PIC (HTA,DM,EPOC,Obesidad)</td>
	<td>38. Pruebas rápidas VIH- Sífilis- HB (HsH-TRANS-TS)- PIC</td>
	<td>Fecha Pruebas rápidas VIH- Sífilis- HB (HsH-TRANS-TS)- PIC</td>
	<td>39. Asesorías en SSyR - PIC</td>
	<td>Fecha Asesorías en SSyR - PIC</td>
		<td>Observación Respuesta HMUA</td>
		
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
	
	<td><?php echo $linea["Enfermedad_cronica"] ?></td>
		<td><?php echo $linea["F_Enfermedad_cronica"] ?></td>
		<td><?php echo $linea["Prue_rap_VIH_Sif_HB"] ?></td>
		<td><?php echo $linea["F_Prue_rap_VIH_Sif_HB"] ?></td>
		<td><?php echo $linea["Ase_SSyR_PIC"] ?></td>
		<td><?php echo $linea["F_Ase_SSyR_PIC"] ?></td>
		<td><?php echo $linea["Observacion_HMUA"] ?></td>
       
        </tr>
        <?php
    } 
	
?>

    </table>

 <p><p><p><a href="/remisiones/principal.php">principal</a></p>
</body>
</html>
