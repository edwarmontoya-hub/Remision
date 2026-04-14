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

echo "EDUCACIÓN";

	
	
	
	
	$sql = "SELECT * FROM tbl_remision as a, tbl_usuario as b where a.Identificacion = b.Identificacion and 
(
a.`Educacion_primaria`= 'Remitido' or a.`Educacion_secundaria` = 'Remitido' or a.`Edu_cic_lec_esp` = 'Remitido'
or a.`Educacion_primaria`= 'No contesta' or a.`Educacion_secundaria` = 'No contesta' or a.`Edu_cic_lec_esp` = 'No contesta'
or a.`Educacion_primaria`= 'No hay disponibilidad del servicio en la fecha' or a.`Educacion_secundaria` = 'No hay disponibilidad del servicio en la fecha' or a.`Edu_cic_lec_esp` = 'No hay disponibilidad del servicio en la fecha'
or a.`Educacion_primaria`= 'No hay disponibilidad del subsidio' or a.`Educacion_secundaria` = 'No hay disponibilidad del subsidio' or a.`Edu_cic_lec_esp` = 'No hay disponibilidad del subsidio'
or a.`Educacion_primaria`= 'No se encuentra' or a.`Educacion_secundaria` = 'No se encuentra' or a.`Edu_cic_lec_esp` = 'No se encuentra'
or a.`Educacion_primaria`= 'Queda en lista de espera' or a.`Educacion_secundaria` = 'Queda en lista de espera' or a.`Edu_cic_lec_esp` = 'Queda en lista de espera'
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
  
    <td>41. Educación: Programa de Atencion Integral a la Primera Infancia (< 5 años).</td>
	<td>Fecha Educación: Programa de Atencion Integral a la Primera Infancia (< 5 años).</td>
  

    <td>42. Educacion regular de transicion a once (6 ños a 16 años).</td>
	<td>Fecha Educacion regular de transicion a once (6 ños a 16 años).</td>
    <td>43. Educación Ciclos Lectivos Especiales (CLEI): adultos o personas en condicion de extra edad.</td>
	<td>Fecha Educación Ciclos Lectivos Especiales (CLEI): adultos o personas en condicion de extra edad.</td>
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
	 
     <td><?php echo $linea['Educacion_primaria']; ?></td>
	 <td><?php echo $linea['F_Educacion_primaria']; ?></td>
	 
     <td><?php echo $linea['Educacion_secundaria']; ?></td>
	 <td><?php echo $linea['F_Educacion_secundaria']; ?></td>
	 
     <td><?php echo $linea['Edu_cic_lec_esp']; ?></td>
	 <td><?php echo $linea['F_Edu_cic_lec_esp']; ?></td>
	 
     <td><?php echo $linea['Observacion_educacion']; ?></td>        
		
        </tr>
        <?php
    } 
	
?>

    </table>

 <p><p><p><a href="/remisiones/principal.php">principal</a></p>
</body>
</html>
