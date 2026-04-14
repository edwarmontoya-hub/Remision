<?php

session_start();

require_once('Connections/remision.php');
mysql_select_db($database_remision, $remision);


// se evalua con empty la variable porque como en el formulario esta la condicion de que si trae vacio el campo quede disable, por lo tanto no trae el valor para hacer el update.

if (empty($_POST["fauna_silvestre"])) $fs = ""; else $fs = $_POST["fauna_silvestre"];
if (empty($_POST["F_fauna_silvestre"])) $Ffs = ""; else $Ffs = $_POST["F_fauna_silvestre"];

if (empty($_POST["Asesoria_ambiente"])) $aa = ""; else $aa = $_POST["Asesoria_ambiente"];
if (empty($_POST["F_Asesoria_ambiente"])) $Faa = ""; else $Faa = $_POST["F_Asesoria_ambiente"];

if (empty($_POST["Observacion_ambiente"])) $oa = ""; else $oa = $_POST["Observacion_ambiente"];

$updateSQL = "UPDATE tbl_remision SET 	fauna_silvestre='".$fs."', 
										F_fauna_silvestre='".$Ffs."', 
										Asesoria_ambiente='".$aa."',									
										F_Asesoria_ambiente='".$Faa."',
										Observacion_ambiente='".$oa."'
										
										WHERE Id=".$_POST["Id"];


//Update que se utiliza sin el empty
//$updateSQL = "UPDATE tbl_remision SET 	fauna_silvestre='".$_POST["fauna_silvestre"]."', 
//										Asesoria_ambiente='".$_POST["Asesoria_ambiente"]."'
//										WHERE Id=".$_POST["Id"];
						
//echo $updateSQL;

$Result1 = mysql_query($updateSQL, $remision) or die(mysql_error());

echo "Actualización exitosa!";


?>

<form id="actualizado" name="actualizado" action="Principal.php" method="post">
	<input type="submit" id="ok" name="ok" value="Volver">
</form>
