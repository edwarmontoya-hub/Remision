<?php

session_start();

require_once('Connections/remision.php');

mysqli_select_db($remision, $database_remision);
// se evalua con empty la variable porque como en el formulario esta la condicion de que si trae vacio el campo quede disable, por lo tanto no trae el valor para hacer el update. 
if (empty($_POST["Comedores"])) $co = ""; else $co = $_POST["Comedores"];
if (empty($_POST["F_Comedores"])) $Fco = ""; else $Fco = $_POST["F_Comedores"];

if (empty($_POST["Discapacidad"])) $di = ""; else $di = $_POST["Discapacidad"];
if (empty($_POST["F_Discapacidad"])) $Fdi = ""; else $Fdi = $_POST["F_Discapacidad"];

if (empty($_POST["Encuesta_SISBEN"])) $es = ""; else $es = $_POST["Encuesta_SISBEN"];
if (empty($_POST["F_Encuesta_SISBEN"])) $Fes = ""; else $Fes = $_POST["F_Encuesta_SISBEN"];

if (empty($_POST["Observacion_bienestar_social"])) $ob = ""; else $ob = $_POST["Observacion_bienestar_social"];

$updateSQL = "UPDATE tbl_remision SET 	Comedores='".$co."', 
										F_Comedores='".$Fco."', 
										
										Discapacidad='".$di."',
										F_Discapacidad='".$Fdi."',

										Encuesta_SISBEN='".$es."',
										F_Encuesta_SISBEN='".$Fes."',

										Observacion_bienestar_social='".$ob."'
										
										WHERE Id=".$_POST["Id"];
	
//Update que se utiliza sin el empty
//$updateSQL = "UPDATE tbl_remision SET 	Comedores='".$_POST["Comedores"]."', 
//										Discapacidad='".$_POST["Discapacidad"]."',
//										Adulto_mayor='".$_POST["Adulto_mayor"]."', 
//										Subsidio_adulto='".$_POST["Subsidio_adulto"]."'
//										WHERE Id=".$_POST["Id"];
	
//echo $updateSQL;

$Result1 = mysqli_query($remision, $updateSQL) or die(mysql_error());

echo "Actualizaci&oacuten exitosa!";

?>

<form id="actualizado" name="actualizado" action="Principal.php" method="post">
	<input type="submit" id="ok" name="ok" value="Volver">
</form>
