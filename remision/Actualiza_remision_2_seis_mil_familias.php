<?php

session_start();

require_once('Connections/remision.php');
mysql_select_db($database_remision, $remision);

// se evalua con empty la variable porque como en el formulario esta la condicion de que si trae vacio el campo quede disable, por lo tanto no trae el valor para hacer el update. 
if (empty($_POST["Familias_seismil"])) $fm = ""; else $fm = $_POST["Familias_seismil"];
if (empty($_POST["F_Familias_seismil"])) $Ffm = ""; else $Ffm = $_POST["F_Familias_seismil"];


if (empty($_POST["Observacion_seis_mil_familias"])) $ofm = ""; else $ofm = $_POST["Observacion_seis_mil_familias"];



$updateSQL = "UPDATE tbl_remision SET 	Familias_seismil='".$fm."', 
										F_Familias_seismil='".$Ffm."', 
										
										Observacion_seis_mil_familias='".$ofm."'										
 									WHERE Id=".$_POST["Id"];
						

//Update que se utiliza sin el empty						
//$updateSQL = "UPDATE tbl_remision SET 	Red_lactancia='".$_POST["Red_lactancia"]."', 
//										Pani_gestantes='".$_POST["Pani_gestantes"]."', 
//										Mana='".$_POST["Mana"]."' 
// 								WHERE Id=".$_POST["Id"];
						
//echo $updateSQL;

$Result1 = mysql_query($updateSQL, $remision) or die(mysql_error());


echo "Actualización exitosa!";


?>

<form id="actualizado" name="actualizado" action="Principal.php" method="post">
	<input type="submit" id="ok" name="ok" value="Volver">
</form>
