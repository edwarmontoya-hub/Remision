<?php

session_start();

require_once('Connections/agenda.php');
mysql_select_db($database_agenda, $agenda);


$updateSQL = "UPDATE vacunacion SET Identificacion='".$_POST["Identificacion"]."', 
									Tipo_identificacion='".$_POST["Tipo_identificacion"]."',
									Municipio_nacimiento='".$_POST["Municipio_nacimiento"]."',
									Institucion_parto='".$_POST["Institucion_parto"]."',
									Fecha_nacimiento='".$_POST["Fecha_nacimiento"]."',
									Sexo='".$_POST["Sexo"]."',
									Nombre1='".$_POST["Nombre1"]."',
									Nombre2='".$_POST["Nombre2"]."',
									Apellido1='".$_POST["Apellido1"]."',
									Apellido2='".$_POST["Apellido2"]."',
									Regimen='".$_POST["Regimen"]."',
									Aseguradora='".$_POST["Aseguradora"]."',
									Area='".$_POST["Area"]."',
									Barrio='".$_POST["Barrio"]."',
									Direccion='".$_POST["Direccion"]."',
									Telefono='".$_POST["Telefono"]."',
									Tipo_id_madre='".$_POST["Tipo_id_madre"]."',
									Identificacion_madre='".$_POST["Identificacion_madre"]."',
									Nombre1_madre='".$_POST["Nombre1_madre"]."',
									Nombre2_madre='".$_POST["Nombre2_madre"]."',
									Apellido1_madre='".$_POST["Apellido1_madre"]."',
									Mes_nacimiento='".$_POST["Mes_nacimiento"]."',
									POLIO_1='".$_POST["POLIO_1"]."',
									PENTA_1='".$_POST["PENTA_1"]."',
									ROTA_1='".$_POST["ROTA_1"]."',
									NEUM_1='".$_POST["NEUM_1"]."',
									NOVEDAD_2meses='".$_POST["NOVEDAD_2meses"]."',
									POLIO_2='".$_POST["POLIO_2"]."',
									PENTA_2='".$_POST["PENTA_2"]."',
									ROTA_2='".$_POST["ROTA_2"]."',
									NEUM_2='".$_POST["NEUM_2"]."',
									NOVEDAD_4meses='".$_POST["NOVEDAD_4meses"]."',
									POLIO_3='".$_POST["POLIO_3"]."',
									PENTA_3='".$_POST["PENTA_3"]."',
									NOVEDAD_6meses='".$_POST["NOVEDAD_6meses"]."',
									SRP='".$_POST["SRP"]."',
									HEP_A='".$_POST["HEP_A"]."',
									FIEBRE_A='".$_POST["FIEBRE_A"]."',
									NEUMO_R1='".$_POST["NEUMO_R1"]."',
									INFLUENZA_1='".$_POST["INFLUENZA_1"]."',
									INFLUENZA_2='".$_POST["INFLUENZA_2"]."',
									NOVEDAD_AÑO='".$_POST["NOVEDAD_AÑO"]."',
									NOVEDAD_GENERAL='".$_POST["NOVEDAD_GENERAL"]."',
									Usuario='".$_POST["Usuario"]."' WHERE id=".$_POST["Codigo"];
									
									
									
									
									
									
//echo $updateSQL;

$Result1 = mysql_query($updateSQL, $agenda) or die(mysql_error());

echo "Actualización exitosa!";

?>

<form id="actualizado" name="actualizado" action="Listar_Registros_vacunacion.php" method="post">
	<input type="submit" id="ok" name="ok" value="Volver">
</form>
