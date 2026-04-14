
<html>
<head>
<title>REPORTE REMISIONES</title>
</head>

<body>

<?php
echo "INFORME POR USUARIO";

//echo "xxx:".$_POST["destino"];

if ($_POST["destino"] == "Excel") header("Content-Disposition: attachment; filename=export.xls");







//require_once('Connections/remision.php');
	require_once('../Connections/remision.php');
	mysql_select_db($database_remision, $remision);
	

	$fecha_inicial = date("Y-m-d", strtotime($_POST['fecha_inicio']));
	$fecha_final = date("Y-m-d", strtotime($_POST['fecha_fin']));
		
	
	
	
	$sql = "SELECT u.* , r.*
			FROM tbl_usuario u, tbl_remision r
		
			WHERE  u.identificacion = r.identificacion and r.Fecha_digitacion BETWEEN '$fecha_inicial' AND  '$fecha_final'";
			 
		
	  
			 
			 
			 //echo "xxx:" '$fecha';
			 
			 
	// 			AND r.Joven = ".$_POST["Combo_Joven"]."
	//----WHERE  u.identificacion = r.identificacion and (betwen r.Fecha_digitacion >= '$fecha_inicial' and r.Fecha_digitacion <= '$fecha_final')
	//WHERE  u.identificacion = r.identificacion and r.Fecha_digitacion BETWEEN '$fecha_inicial' AND  '$fecha_final'";
	//	WHERE  u.identificacion = r.identificacion and r.Fecha_digitacion BETWEEN '2016-02-17' AND  '2016-02-21'";
	//---ORDER BY u.Identificacion";
	//WHERE  u.identificacion = r.identificacion AND r.Fecha_digitacion >= '2016-02-18' AND r.Fecha_digitacion <= '2016-02-21'";
	// WHERE u.Identificacion = r.Identificacion and r.Identificacion = ".$_POST["IDENTIFICACION"]." and r.Crecimiento_desarrollo = 'Remitido'
	$regs = mysql_query($sql, $remision) or die(mysql_error());
	//$fila = mysql_fetch_assoc($regs);
	//$numRegs = mysql_num_rows($regs);
	
		//$sql = "SELECT u.identificacion, u.Primer_nombre, u.Primer_apellido, r.Crecimiento_desarrollo, r.Joven
		//	FROM tbl_usuario u, tbl_remision r
		//	 WHERE u.Identificacion = r.Identificacion and r.Identificacion = ".$_POST["IDENTIFICACION"]."
		//	 ORDER BY u.Primer_nombre";



	?>
    
<?xml version="1.0"?>
<?mso-application progid="Excel.Sheet"?>
<Workbook xmlns="urn:schemas-microsoft-com:office:spreadsheet"
 xmlns:o="urn:schemas-microsoft-com:office:office"
 xmlns:x="urn:schemas-microsoft-com:office:excel"
 xmlns:ss="urn:schemas-microsoft-com:office:spreadsheet"
 xmlns:html="http://www.w3.org/TR/REC-html40">
 <DocumentProperties xmlns="urn:schemas-microsoft-com:office:office">
  <Author>Martin Alonso Diaz Restrepo - Salud</Author>
  <LastAuthor>Martin Alonso Diaz Restrepo - Salud</LastAuthor>
  <Created>2016-10-03T22:43:34Z</Created>
  <Version>15.00</Version>
 </DocumentProperties>
 <OfficeDocumentSettings xmlns="urn:schemas-microsoft-com:office:office">
  <AllowPNG/>
 </OfficeDocumentSettings>
 <ExcelWorkbook xmlns="urn:schemas-microsoft-com:office:excel">
  <WindowHeight>12435</WindowHeight>
  <WindowWidth>28800</WindowWidth>
  <WindowTopX>0</WindowTopX>
  <WindowTopY>0</WindowTopY>
  <ProtectStructure>False</ProtectStructure>
  <ProtectWindows>False</ProtectWindows>
 </ExcelWorkbook>
 <Styles>
  <Style ss:ID="Default" ss:Name="Normal">
   <Alignment ss:Vertical="Bottom"/>
   <Borders/>
   <Font ss:FontName="Calibri" x:Family="Swiss" ss:Size="11" ss:Color="#000000"/>
   <Interior/>
   <NumberFormat/>
   <Protection/>
  </Style>
 </Styles>
 <Worksheet ss:Name="Hoja1">




    <table border="1" cellpadding="4" cellspacing="0">
    <row>
    	<cell>TIPO DE IDENTIFICACIÓN</cell>
		<cell>NUMERO DE IDENTIFICACIÓN</cell>
        <cell>PRIMER NOMBRE</cell>
		<cell>SEGUNDO NOMBRE</cell>
        <cell>PRIMER APELLIDO</cell>
		<cell>SEGUNDO APELLIDO</cell>
		<cell>SEXO</cell>
		<cell>FECHA DE NACIMIENTO</cell>
		<cell>IDENTIFICACION DEL COTIZANTE</cell>
		<cell>DIRECCION</cell>
		<cell>TELEFONO</cell>
		<cell>CELULAR</cell>
		<cell>BARRIO</cell>
		<cell>Fecha de captación</cell>
		<cell>Fecha de digitación</cell>
		<cell>Edad</cell>
		<cell>Programa</cell>
		<cell>Institucion educativa</cell>
		<cell>Grado</cell>
		<cell>Regimen</cell>
		<cell>Aseguradora</cell>
		<cell>1. Detección de alteraciones del crecimiento y desarrollo < de 10 años</cell>
		<cell>Fecha actualización detección de alteraciones del crecimiento y desarrollo < de 10 años</cell>
		
		<cell>2. Detección temprana de las alteraciones del joven sano de 10 a 29 años</cell>
		<cell>Fecha actualización detección temprana de las alteraciones del joven sano de 10 a 29 años</cell>
		
		<cell>3. Detección de las alteraciones del adulto</cell>
		<cell>Fecha actualización detección de las alteraciones del adulto</cell>
		
		
		<cell>4. Atención en planificación familiar a hombres y mujeres</cell>
		<cell>Fecha actualización atención en planificación familiar a hombres y mujeres</cell>
		
		
		<cell>5. Detección temprana de las alteraciones del embarazo</cell>
		<cell>Fecha actualización detección temprana de las alteraciones del embarazo</cell>
		
		
		<cell>6. Detección temprana de las alteraciones del cuello uterino</cell>
		<cell>Fecha actualización detección temprana de las alteraciones del cuello uterino</cell>
		
		
		<cell>7. Atención preventiva en salud bucal</cell>
		<cell>Fecha actualización atención preventiva en salud bucal</cell>
		
		<cell>8. Vacunación</cell>
		<cell>Fecha actualización vacunación</cell>
		
		
		<cell>9. Detección temprana de las alteraciones de la agudeza visual (4-11-16-45-55-65 y mas de 65 años</cell>
		<cell>Fecha actualización detección temprana de las alteraciones de la agudeza visual (4-11-16-45-55-65 y mas de 65 años</cell>
		
		<cell>10. Detección temprana de las alteraciones de la mama</cell>
		<cell>Fecha actualización detección temprana de las alteraciones de la mama</cell>
		
		<cell>11. APS Salud Mental</cell>
		<cell>Fecha actualización APS Salud Mental</cell>
		
		<cell>12. Adicciones</cell>
		<cell>Fecha actualización Adicciones</cell>
		
		<cell>13. Sin SGSSS</cell>
		<cell>Fecha actualización Sin SGSSS</cell>
		
		<cell>14. Roedores</cell>
		<cell>Fecha actualización Roedores</cell>
		
		<cell>15. Vectores</cell>
		<cell>Fecha actualización Vectores</cell>
		
		<cell>16. Manipulacion de aplimentos</cell>
		<cell>Fecha actualización Manipulacion de aplimentos</cell>
		
		<cell>17. Bioseguridad</cell>
		<cell>Fecha actualización Bioseguridad</cell>
		
		<cell>18. Red lactancia Municipal</cell>
		<cell>Fecha actualización Red lactancia Municipal</cell>
		
		<cell>19. Programas de enfermedades cronicas (HTA, DM, EPOC, Osteoartulares)</cell>
		<cell>Fecha actualización Programas de enfermedades cronicas (HTA, DM, EPOC, Osteoartulares)</cell>
		
		<cell>20. PANI Gestantes</cell>
		<cell>Fecha actualización PANI Gestantes</cell>
		
		<cell>21. MANA entre 6 meses y < 6 años</cell>
		<cell>Fecha actualización MANA entre 6 meses y < 6 años</cell>
		
		<cell>22. Obras públicas</cell>
		<cell>Fecha actualización Obras públicas</cell>
		
		<cell>23. Primaria</cell>
		<cell>Fecha actualización Primaria</cell>
		
		<cell>24. Secundaria</cell>
		<cell>Fecha actualización Secundaria</cell>
		
		<cell>25. Formación para el emprendimiento</cell>
		<cell>Fecha actualización Formación para el emprendimiento</cell>
		
		<cell>26. Formulación de proyectos productivos</cell>
		<cell>Fecha actualización Formulación de proyectos productivos</cell>
		
		<cell>27. Embarazo en adolescente</cell>
		<cell>Fecha actualización Embarazo en adolescente</cell>
		
		<cell>28. Asesoría jurídica enfoque de genero</cell>
		<cell>Fecha actualización Asesoría jurídica enfoque de genero</cell>
		
		<cell>29. Comedores</cell>
		<cell>Fecha actualización Comedores</cell>
		
		<cell>30. Programa Discapacidad</cell>
		<cell>Fecha actualización Programa Discapacidad</cell>
		
		<cell>31. Programa Adulto mayor</cell>
		<cell>Fecha actualización Programa Adulto mayor</cell>
		
		<cell>32. Subsidio adulto mayor</cell>
		<cell>Fecha actualización Subsidio adulto mayor</cell>
		
		<cell>33. Fauna silvestre</cell>
		<cell>Fecha actualización Fauna silvestre</cell>
		
		<cell>34. Asesoría y asistencia agropecuaria</cell>
		<cell>Fecha actualización Asesoría y asistencia agropecuaria</cell>
		
		
		
       
    </row>
        
    <?php
	
	while($linea = mysql_fetch_array($regs))
	{ 
		?>
        <row>
    	<cell><?php echo $linea["Tipo_id"] ?></cell>
		<cell><?php echo $linea["Identificacion"] ?></cell>
        <cell><?php echo $linea["Primer_nombre"] ?></cell>
		<cell><?php echo $linea["Segundo_nombre"] ?></cell>
		<cell><?php echo $linea["Primer_apellido"] ?></cell>
		<cell><?php echo $linea["Segundo_apellido"] ?></cell>
		<cell><?php echo $linea["Sexo"] ?></cell>
		<cell><?php echo $linea["Fecha_nacimiento"] ?></cell>
		<cell><?php echo $linea["Identificacion_cotizante"] ?></cell>
		<cell><?php echo $linea["Direccion"] ?></cell>
		<cell><?php echo $linea["Telefono"] ?></cell>
		<cell><?php echo $linea["Celular"] ?></cell>
		<cell><?php echo $linea["Barrio"] ?></cell>
		<cell><?php echo $linea["Fecha_visita"] ?></cell>
		<cell><?php echo $linea["Fecha_digitacion"] ?></cell>
		<cell><?php echo $linea["Edad"] ?></cell>
		<cell><?php echo $linea["Programa"] ?></cell>
		<cell><?php echo $linea["Institucion_educativa"] ?></cell>
		<cell><?php echo $linea["Grado"] ?></cell>
		<cell><?php echo $linea["Regimen"] ?></cell>
		<cell><?php echo $linea["Aseguradora"] ?></cell>
		<cell><?php echo $linea["Crecimiento_desarrollo"] ?></cell>
		<cell><?php echo $linea["F_Crecimiento_desarrollo"] ?></cell>
		<cell><?php echo $linea["Joven"] ?></cell>
		<cell><?php echo $linea["F_Joven"] ?></cell>
		<cell><?php echo $linea["Adulto"] ?></cell>
		<cell><?php echo $linea["F_Adulto"] ?></cell>
		<cell><?php echo $linea["Planificacion"] ?></cell>
		<cell><?php echo $linea["F_Planificacion"] ?></cell>
		<cell><?php echo $linea["Embarazo"] ?></cell>
		<cell><?php echo $linea["F_Embarazo"] ?></cell>
		<cell><?php echo $linea["Cuello_uterino"] ?></cell>
		<cell><?php echo $linea["F_Cuello_uterino"] ?></cell>
		<cell><?php echo $linea["Salud_oral"] ?></cell>
		<cell><?php echo $linea["F_Salud_oral"] ?></cell>
		<cell><?php echo $linea["Vacunacion"] ?></cell>
		<cell><?php echo $linea["F_Vacunacion"] ?></cell>
		<cell><?php echo $linea["Agudeza_visual"] ?></cell>
		<cell><?php echo $linea["F_Agudeza_visual"] ?></cell>
		<cell><?php echo $linea["Alteraciones_mama"] ?></cell>
		<cell><?php echo $linea["F_Alteraciones_mama"] ?></cell>
		<cell><?php echo $linea["Salud_mental"] ?></cell>
		<cell><?php echo $linea["F_Salud_mental"] ?></cell>
		<cell><?php echo $linea["Adicciones"] ?></cell>
		<cell><?php echo $linea["F_Adicciones"] ?></cell>
		<cell><?php echo $linea["Sin_sgsss"] ?></cell>
		<cell><?php echo $linea["F_Sin_sgsss"] ?></cell>
		<cell><?php echo $linea["Roedores"] ?></cell>
		<cell><?php echo $linea["F_Roedores"] ?></cell>
		<cell><?php echo $linea["Vectores"] ?></cell>
		<cell><?php echo $linea["F_Vectores"] ?></cell>
		<cell><?php echo $linea["Manipulacion_alimentos"] ?></cell>
		<cell><?php echo $linea["F_Manipulacion_alimentos"] ?></cell>
		<cell><?php echo $linea["Red_lactancia"] ?></cell>
		<cell><?php echo $linea["F_Red_lactancia"] ?></cell>
		<cell><?php echo $linea["Enfermedad_cronica"] ?></cell>
		<cell><?php echo $linea["F_Enfermedad_cronica"] ?></cell>
		<cell><?php echo $linea["Pani_gestantes"] ?></cell>
		<cell><?php echo $linea["F_Pani_gestantes"] ?></cell>
		<cell><?php echo $linea["Mana"] ?></cell>
		<cell><?php echo $linea["F_Mana"] ?></cell>
		<cell><?php echo $linea["Bioseguridad"] ?></cell>
		<cell><?php echo $linea["F_Bioseguridad"] ?></cell>
		<cell><?php echo $linea["Obras_publicas"] ?></cell>
		<cell><?php echo $linea["F_Obras_publicas"] ?></cell>
		<cell><?php echo $linea["Educacion_primaria"] ?></cell>
		<cell><?php echo $linea["F_Educacion_primaria"] ?></cell>
		<cell><?php echo $linea["Educacion_secundaria"] ?></cell>
		<cell><?php echo $linea["F_Educacion_secundaria"] ?></cell>
		<cell><?php echo $linea["Emprendimiento"] ?></cell>
		<cell><?php echo $linea["F_Emprendimiento"] ?></cell>
		<cell><?php echo $linea["Formulacion_proyecto"] ?></cell>
		<cell><?php echo $linea["F_Formulacion_proyecto"] ?></cell>
		<cell><?php echo $linea["Embarazo_adolescente"] ?></cell>
		<cell><?php echo $linea["F_Embarazo_adolescente"] ?></cell>
		<cell><?php echo $linea["Asesoria_juridica"] ?></cell>
		<cell><?php echo $linea["F_Asesoria_juridica"] ?></cell>
		<cell><?php echo $linea["Comedores"] ?></cell>
		<cell><?php echo $linea["F_Comedores"] ?></cell>
		<cell><?php echo $linea["Discapacidad"] ?></cell>
		<cell><?php echo $linea["F_Discapacidad"] ?></cell>
		<cell><?php echo $linea["Adulto_mayor"] ?></cell>
		<cell><?php echo $linea["F_Adulto_mayor"] ?></cell>
		<cell><?php echo $linea["Subsidio_adulto"] ?></cell>
		<cell><?php echo $linea["F_Subsidio_adulto"] ?></cell>
		<cell><?php echo $linea["fauna_silvestre"] ?></cell>
		<cell><?php echo $linea["F_fauna_silvestre"] ?></cell>
		<cell><?php echo $linea["Asesoria_ambiente"] ?></cell>
		<cell><?php echo $linea["F_Asesoria_ambiente"] ?></cell>
		
		
       
        </row>
        <?php
    } 


	
?>

    </table>
<p>


 <p><p><p><a href="/remisiones/principal.php">principal</a></p>
</body>
</html>






