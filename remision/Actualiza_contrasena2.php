<p align="center"><B>MUNICIPIO DE ENVIGADO</B></p>
<p align="center"><B>SECRETAR&IacuteA DE SALUD</B></p>
<p align="center"><B>FORMULARIO REMISIONES</B></p>

<?php

session_start();
require_once('Connections/remision.php');
mysqli_select_db($remision, $database_remision);




$updateSQL = utf8_decode("UPDATE usuarios SET login='".$_POST["login"]."',
									clave='".$_POST["clave"]."' WHERE login='".$_POST["login"]."'");

									
									
									
									
//echo $updateSQL;

$Result1 = mysqli_query($remision, $updateSQL) or die(mysql_error());

echo "Actualizaci&oacuten de contrase&ntildea exitosa!";

?>



<form id="actualizado" name="actualizado" action="ingreso_contrasena.php" method="post">
	<input type="submit" id="ok" name="ok" value="Volver">
</form>
