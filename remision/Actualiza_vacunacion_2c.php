<?php

session_start();

require_once('Connections/remision.php');
mysql_select_db($database_remision, $remision);

$updateSQL = "UPDATE tbl_remision SET 	
					Programa='".$_POST["Programa"]."',
					Institucion_educativa='".$_POST["Institucion_educativa"]."',
					Grado='".$_POST["Grado"]."',
					Regimen='".$_POST["Regimen"]."',
					Aseguradora='".$_POST["Aseguradora"]."',
					Crecimiento_desarrollo='".$_POST["Crecimiento_desarrollo"]."',
				 	Joven='".$_POST["Joven"]."', 
					Adulto='".$_POST["Adulto"]."',
					Planificacion='".$_POST["Planificacion"]."',
					Embarazo='".$_POST["Embarazo"]."',
					Cuello_uterino='".$_POST["Cuello_uterino"]."',
					Salud_oral='".$_POST["Salud_oral"]."',
					Vacunacion='".$_POST["Vacunacion"]."',
					Agudeza_visual='".$_POST["Agudeza_visual"]."',
					Alteraciones_mama='".$_POST["Alteraciones_mama"]."',
					Aseguradora_adicciones='".$_POST["Aseguradora_adicciones"]."',
					Aseguradora_salud_mental='".$_POST["Aseguradora_salud_mental"]."',
					Observacion_ingreso_aseguradora='".$_POST["Observacion_ingreso_aseguradora"]."',
					
					Salud_mental='".$_POST["Salud_mental"]."',
					Adicciones='".$_POST["Adicciones"]."',
					Sin_sgsss='".$_POST["Sin_sgsss"]."',
					Roedores='".$_POST["Roedores"]."',
					Vectores='".$_POST["Vectores"]."',
					Manipulacion_alimentos='".$_POST["Manipulacion_alimentos"]."',
					Red_lactancia='".$_POST["Red_lactancia"]."',
					Enfermedad_cronica='".$_POST["Enfermedad_cronica"]."',
					Pani_gestantes='".$_POST["Pani_gestantes"]."',
					Mana='".$_POST["Mana"]."',
					Bioseguridad='".$_POST["Bioseguridad"]."',
					Ver_mejor='".$_POST["Ver_mejor"]."',
					Sonreir_mejor='".$_POST["Sonreir_mejor"]."',
					Ayuda_social='".$_POST["Ayuda_social"]."',
					Red_cuidadores='".$_POST["Red_cuidadores"]."',
					Familias_seismil='".$_POST["Familias_seismil"]."',
					Embarazo_menos_19_anos='".$_POST["Embarazo_menos_19_anos"]."',
					Observacion_ingreso_salud='".$_POST["Observacion_ingreso_salud"]."',
					
					Obras_publicas='".$_POST["Obras_publicas"]."',
					Educacion_primaria='".$_POST["Educacion_primaria"]."',
					Educacion_secundaria='".$_POST["Educacion_secundaria"]."',
					Emprendimiento='".$_POST["Emprendimiento"]."',
					Formulacion_proyecto='".$_POST["Formulacion_proyecto"]."',
					Embarazo_adolescente='".$_POST["Embarazo_adolescente"]."',
					Asesoria_juridica='".$_POST["Asesoria_juridica"]."',
					Comedores='".$_POST["Comedores"]."',
					Discapacidad='".$_POST["Discapacidad"]."',
					Adulto_mayor='".$_POST["Adulto_mayor"]."',
					Subsidio_adulto='".$_POST["Subsidio_adulto"]."',
					Observacion_ingreso_bienestar='".$_POST["Observacion_ingreso_bienestar"]."',
					
					fauna_silvestre='".$_POST["fauna_silvestre"]."',
					Asesoria_ambiente='".$_POST["Asesoria_ambiente"]."' WHERE Id=".$_POST["Id"];
					
					
					
						
						
						
//echo $updateSQL;

$Result1 = mysql_query($updateSQL, $remision) or die(mysql_error());

echo "Actualización exitosa!";

?>

<form id="actualizado" name="actualizado" action="Principal.php" method="post">
	<input type="submit" id="ok" name="ok" value="Volver">
</form>
