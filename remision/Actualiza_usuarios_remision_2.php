<?php

session_start();
require_once('Connections/remision.php');
mysqli_select_db($remision, $database_remision);



$updateSQL = utf8_decode("UPDATE tbl_usuario SET 
									
									Identificacion='".$_POST["Identificacion"]."', 
									Tipo_id='".$_POST["Tipo_id"]."',
									Primer_nombre='".$_POST["Primer_nombre"]."',
									Segundo_nombre='".$_POST["Segundo_nombre"]."',
									Primer_apellido='".$_POST["Primer_apellido"]."',
									Segundo_apellido='".$_POST["Segundo_apellido"]."',
									Sexo='".$_POST["Sexo"]."',
									Fecha_nacimiento='".$_POST["Fecha_nacimiento"]."',
									Identificacion_cotizante='".$_POST["Identificacion_cotizante"]."',
									Direccion='".$_POST["Direccion"]."',
									Telefono='".$_POST["Telefono"]."',
									Celular='".$_POST["Celular"]."',
									Barrio='".$_POST["Barrio"]."'WHERE Identificacion=".$_POST["Identificacion"]);
									
//echo $updateSQL;

$Result1 = mysqli_query($remision, $updateSQL) or die(mysql_error());



echo "Actualización exitosa!";

?>

<form id="actualizado" name="actualizado" action="Principal.php" method="post">
	<input type="submit" id="ok" name="ok" value="Volver">
</form>
