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

echo "DESARROLLO ECONOMICO";

		
	$sql = "SELECT * FROM tbl_remision as a, tbl_usuario as b where a.Identificacion = b.Identificacion and 
 (a.`Emprendimiento`= 'Remitido' or a.`Cap_empleo` = 'Remitido' 
or a.`Emprendimiento`= 'No contesta' or a.`Cap_empleo` = 'No contesta' or a.`Age_empleo` = 'No contesta' or a.`Cir_solidarios` = 'No contesta'
or a.`Emprendimiento`= 'No hay disponibilidad del servicio en la fecha' or a.`Cap_empleo` = 'No hay disponibilidad del servicio en la fecha' or a.`Age_empleo` = 'No hay disponibilidad del servicio en la fecha' or a.`Cir_solidarios` = 'No hay disponibilidad del servicio en la fecha'
or a.`Emprendimiento`= 'No hay disponibilidad del subsidio' or a.`Cap_empleo` = 'No hay disponibilidad del subsidio' or a.`Age_empleo` = 'No hay disponibilidad del subsidio' or a.`Cir_solidarios` = 'No hay disponibilidad del subsidio'

or a.`Emprendimiento`= 'No se encuentra' or a.`Cap_empleo` = 'No se encuentra' or a.`Age_empleo` = 'No se encuentra' or a.`Cir_solidarios` = 'No se encuentra'

or a.`Emprendimiento`= 'Queda en lista de espera' or a.`Cap_empleo` = 'Queda en lista de espera' or a.`Age_empleo` = 'Queda en lista de espera' or a.`Cir_solidarios` = 'Queda en lista de espera'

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
   
     <td>44. Formación para el emprendimiento</td>
	 <td>Fecha Formación para el emprendimiento</td>
    <td>45. Capacitación para el empleo</td>
	<td>Fecha Capacitación para el empleo</td>
    <td>46. Agencia pública de empleo (Intermediación laboral)</td>
	<td>Fecha Agencia pública de empleo (Intermediación laboral)</td>
    <td>47. Círculos solidarios (microfinanzas para emprendedores)</td>
	<td>Fecha Círculos solidarios (microfinanzas para emprendedores)</td>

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
	
     <td><?php echo $linea['Emprendimiento']; ?></td>
	 <td><?php echo $linea['F_Emprendimiento']; ?></td>
    
	<td><?php echo $linea['Cap_empleo']; ?></td>
	<td><?php echo $linea['F_Cap_empleo']; ?></td>
	<td><?php echo $linea['Age_empleo']; ?></td>
	<td><?php echo $linea['F_Age_empleo']; ?></td>
	<td><?php echo $linea['Cir_solidarios']; ?></td>
	<td><?php echo $linea['F_Cir_solidarios']; ?></td>

	<td><?php echo $linea['Observacion_dllo_economico']; ?></td>
		
        </tr>
        <?php
    } 
	
?>

    </table>

 <p><p><p><a href="/remisiones/principal.php">principal</a></p>
</body>
</html>
