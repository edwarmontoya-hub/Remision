<?php
session_start();
require_once('Connections/remision.php');
mysql_select_db($database_remision, $remision);
$updateSQL = "UPDATE tbl_usuario_vacunacion SET 
	Tipo_id='".$_POST["Tipo_id"]."',
	Identificacion='".$_POST["Identificacion"]."', 
	Fecha_nacimiento='".$_POST["Fecha_nacimiento"]."',
	Sexo='".$_POST["Sexo"]."',
	Primer_nombre='".$_POST["Primer_nombre"]."',
	Segundo_nombre='".$_POST["Segundo_nombre"]."',
	Primer_apellido='".$_POST["Primer_apellido"]."',
	Segundo_apellido='".$_POST["Segundo_apellido"]."',
	Regimen='".$_POST["Regimen"]."',
	E_Aseguradora='".$_POST["E_Aseguradora"]."',
	Etnia='".$_POST["Etnia"]."',
	Departamento_nac='".$_POST["Departamento_nac"]."',
	Municipio_nac='".$_POST["Municipio_nac"]."',
	Departamento_res='".$_POST["Departamento_res"]."',
	Municipio_res='".$_POST["Municipio_res"]."',
	Area_res='".$_POST["Area_res"]."',
	Barrio='".$_POST["Barrio"]."',
	Direccion='".$_POST["Direccion"]."',
	Telefono='".$_POST["Telefono"]."',
	Celular='".$_POST["Celular"]."',
	Telefono2='".$_POST["Telefono2"]."',
	Con_desplaz='".$_POST["Con_desplaz"]."',
	Con_discap='".$_POST["Con_discap"]."',
	Estudia='".$_POST["Estudia"]."',
	Escolaridad='".$_POST["Escolaridad"]."',
	Correo='".$_POST["Correo"]."',
	Biologico='".$_POST["Biologico"]."',
	Observacion='".$_POST["Observacion"]."',
	Dosis='".$_POST["Dosis"]."',
	Asistio='".$_POST["Asistio"]."'WHERE Identificacion=".$_POST["Identificacion"];
//echo $updateSQL;
$Result1 = mysql_query($updateSQL, $remision) or die(mysql_error());
echo "Actualización exitosa!";
?>
<form id="actualizado" name="actualizado" action="Principal.php" method="post">
	<input type="submit" id="ok" name="ok" value="Volver">
</form>
