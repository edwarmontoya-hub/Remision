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

echo "FACTORES DE RIESGO";


	
	$sql = "SELECT * FROM tbl_remision as a, tbl_usuario as b where a.Identificacion = b.Identificacion and 

(
a.`Sintom_respiratorio`= 'Remitido'
or a.`Sintom_respiratorio`= 'No contesta'
or a.`Sintom_respiratorio`= 'No hay disponibilidad del servicio en la fecha'
or a.`Sintom_respiratorio`= 'No hay disponibilidad del subsidio'
or a.`Sintom_respiratorio`= 'No se encuentra'
or a.`Sintom_respiratorio`= 'Queda en lista de espera' or

a.`Roedores`= 'Remitido' or a.`Vectores` = 'Remitido' or a.`Manipulacion_alimentos` = 'Remitido' or a.`Bioseguridad` = 'Remitido' or a.`Cas_sospe_den_zika_chi` = 'Remitido' or a.`Defi_con_hig_san_hume` = 'Remitido' or a.`Vacu_anti_can_fel` = 'Remitido' 
or a.`Roedores`= 'No contesta' or a.`Vectores` = 'No contesta' or a.`Manipulacion_alimentos` = 'No contesta' or a.`Bioseguridad` = 'No contesta' or a.`Defi_con_hig_san_hume` = 'No contesta' or a.`Vacu_anti_can_fel` = 'No contesta'
or a.`Roedores`= 'No hay disponibilidad del servicio en la fecha' or a.`Vectores` = 'No hay disponibilidad del servicio en la fecha' or a.`Manipulacion_alimentos` = 'No hay disponibilidad del servicio en la fecha' or a.`Bioseguridad` = 'No hay disponibilidad del servicio en la fecha' or a.`Defi_con_hig_san_hume` = 'No hay disponibilidad del servicio en la fecha' or a.`Vacu_anti_can_fel` = 'No hay disponibilidad del servicio en la fecha'

or a.`Roedores`= 'No hay disponibilidad del subsidio' or a.`Vectores` = 'No hay disponibilidad del subsidio' or a.`Manipulacion_alimentos` = 'No hay disponibilidad del subsidio' or a.`Bioseguridad` = 'No hay disponibilidad del subsidio' or a.`Defi_con_hig_san_hume` = 'No hay disponibilidad del subsidio' or a.`Vacu_anti_can_fel` = 'No hay disponibilidad del subsidio'

or a.`Roedores`= 'No se encuentra' or a.`Vectores` = 'No se encuentra' or a.`Manipulacion_alimentos` = 'No se encuentra' or a.`Bioseguridad` = 'No se encuentra' or a.`Defi_con_hig_san_hume` = 'No se encuentra' or a.`Vacu_anti_can_fel` = 'No se encuentra'

or a.`Roedores`= 'Queda en lista de espera' or a.`Vectores` = 'Queda en lista de espera' or a.`Manipulacion_alimentos` = 'Queda en lista de espera' or a.`Bioseguridad` = 'Queda en lista de espera' or a.`Defi_con_hig_san_hume` = 'Queda en lista de espera' or a.`Vacu_anti_can_fel` = 'Queda en lista de espera'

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
	
	<td>24. Infestación de Roedores (Comunidad)</td>
	<td>Fecha Infestación de Roedores (Comunidad)</td>
	
    <td>25. Vectores</td>
	<td>Fecha Vectores</td>

		<td>26. Sintomático Respiratorio (TB)</td>
		<td>Fecha Sintomático Respiratorio (TB)</td>
	
    <td>27. Curso de Manipulación de alimentos *periodos de inscripción</td>
	<td>Fecha Curso de Manipulación de alimentos *periodos de inscripción</td>
	
    <td>28. Curso de Bioseguridad *periodos de inscripción</td>   
	<td>Fecha Curso de Bioseguridad *periodos de inscripción</td>   
	
    <td>29. Deficientes condiciones higiénico sanitarias y/o humedades graves en viviendas</td>
	<td>Fecha Deficientes condiciones higiénico sanitarias y/o humedades graves en viviendas</td>
	
    <td>30. Vacunación antirrábica caninos y felinos</td>
	<td>Fecha Vacunación antirrábica caninos y felinos</td>
	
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
	 
	 <td><?php echo $linea['Roedores']; ?></td>
	 <td><?php echo $linea['F_Roedores']; ?></td>
	 
     <td><?php echo $linea['Vectores']; ?></td>
	 <td><?php echo $linea['F_Vectores']; ?></td>

	<td><?php echo $linea["Sintom_respiratorio"] ?>&nbsp;</td>
		<td><?php echo $linea["F_Sintom_respiratorio"] ?>&nbsp;</td>
	 
     <td><?php echo $linea['Manipulacion_alimentos']; ?></td>
	 <td><?php echo $linea['F_Manipulacion_alimentos']; ?></td>
	 
	 <td><?php echo $linea['Bioseguridad']; ?></td>
	 <td><?php echo $linea['F_Bioseguridad']; ?></td>

     <td><?php echo $linea['Defi_con_hig_san_hume']; ?></td>
	 <td><?php echo $linea['F_Defi_con_hig_san_hume']; ?></td>
	 
     <td><?php echo $linea['Vacu_anti_can_fel']; ?></td>
	 <td><?php echo $linea['F_Vacu_anti_can_fel']; ?></td>
	 
        <td><?php echo $linea['Observacion_factores_riesgo']; ?></td>                           
       
        </tr>
        <?php
    } 
	
?>

    </table>

 <p><p><p><a href="/remisiones/principal.php">principal</a></p>
</body>
</html>
