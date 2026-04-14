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

echo "ADICCIONES";

		
	$sql = "SELECT * FROM tbl_remision as a, tbl_usuario as b where a.Identificacion = b.Identificacion and 
(

a.`Salud_mental`= 'Remitido' or a.`Adicciones` = 'Remitido' or a.`Ases_psiqui_pac_sin_SGSSS` = 'Remitido'
or a.`Salud_mental`= 'No contesta' or a.`Adicciones` = 'No contesta' or a.`Ases_psiqui_pac_sin_SGSSS` = 'No contesta'
or a.`Salud_mental`= 'No hay disponibilidad del servicio en la fecha' or a.`Adicciones` = 'No hay disponibilidad del servicio en la fecha' or a.`Ases_psiqui_pac_sin_SGSSS` = 'No hay disponibilidad del servicio en la fecha'
or a.`Salud_mental`= 'No hay disponibilidad del subsidio' or a.`Adicciones` = 'No hay disponibilidad del subsidio' or a.`Ases_psiqui_pac_sin_SGSSS` = 'No hay disponibilidad del subsidio'
or a.`Salud_mental`= 'No se encuentra' or a.`Adicciones` = 'No se encuentra' or a.`Ases_psiqui_pac_sin_SGSSS` = 'No se encuentra'
or a.`Salud_mental`= 'Queda en lista de espera' or a.`Adicciones` = 'Queda en lista de espera' or a.`Ases_psiqui_pac_sin_SGSSS` = 'Queda en lista de espera'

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
  
	<td>20. Sumate a la vida, prevencion del suicidio (ideacion o intento)</td>
	<td>Fecha Sumate a la vida, prevencion del suicidio (ideacion o intento)</td>
    	
	<td> 21. Consumo sustancias psicoactivas y/o abuso OH</td>
	<td>Fecha Consumo sustancias psicoactivas y/o abuso OH</td>

	<td>22. Asesoría psiquiátrica paciente descompesando sin SGSSS.</td>
	<td>Fecha Asesoría psiquiátrica paciente descompesando sin SGSSS.</td>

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
	 
     <td><?php echo $linea['Salud_mental']; ?></td>
	 <td><?php echo $linea['F_Salud_mental']; ?></td>
	 
     <td><?php echo $linea['Adicciones']; ?></td>
	 <td><?php echo $linea['F_Adicciones']; ?></td>

     <td><?php echo $linea['Ases_psiqui_pac_sin_SGSSS']; ?></td>
	 <td><?php echo $linea['F_Ases_psiqui_pac_sin_SGSSS']; ?></td>
	  
        <td><?php echo $linea['Observacion_adicciones']; ?></td>                            
                   
        </tr>
        <?php
    } 
	
?>

    </table>

 <p><p><p><a href="/remisiones/principal.php">principal</a></p>
</body>
</html>
