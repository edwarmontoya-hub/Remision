<?php

session_start();

require_once('Connections/remision.php');

mysqli_select_db($remision, $database_remision);

// se evalua con empty la variable porque como en el formulario esta la condicion de que si trae vacio el campo quede disable, por lo tanto no trae el valor para hacer el update. 
if (empty($_POST["Ver_mejor"])) $ve = ""; else $ve = $_POST["Ver_mejor"];
if (empty($_POST["F_Ver_mejor"])) $Fve = ""; else $Fve = $_POST["F_Ver_mejor"];

if (empty($_POST["Sonreir_mejor"])) $so = ""; else $so = $_POST["Sonreir_mejor"];
if (empty($_POST["F_Sonreir_mejor"])) $Fso = ""; else $Fso = $_POST["F_Sonreir_mejor"];

if (empty($_POST["Observacion_gestion_servicios"])) $ogs = ""; else $ogs = $_POST["Observacion_gestion_servicios"];

$updateSQL = "UPDATE tbl_remision SET 	Ver_mejor='".$ve."', 
										F_Ver_mejor='".$Fve."', 
										Sonreir_mejor='".$so."', 
										F_Sonreir_mejor='".$Fso."', 
										
										Observacion_gestion_servicios='".$ogs."'										
 									WHERE Id=".$_POST["Id"];

$Result1 = mysqli_query($remision, $updateSQL) or die(mysql_error());

echo "Actualizaci&oacuten exitosa!";

?>

<form id="actualizado" name="actualizado" action="Principal.php" method="post">
	<input type="submit" id="ok" name="ok" value="Volver">
</form>
