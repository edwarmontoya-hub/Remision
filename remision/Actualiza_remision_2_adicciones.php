<?php

session_start();


require_once('Connections/remision.php');

mysqli_select_db($remision, $database_remision);


// se evalua con empty la variable porque como en el formulario esta la condicion de que si trae vacio el campo quede disable, por lo tanto no trae el valor para hacer el update. 

if (empty($_POST["Salud_mental"])) $sm = ""; else $sm = $_POST["Salud_mental"];
if (empty($_POST["F_Salud_mental"])) $Fsm = ""; else $Fsm = $_POST["F_Salud_mental"];

if (empty($_POST["Adicciones"])) $ad = ""; else $ad = $_POST["Adicciones"];
if (empty($_POST["F_Adicciones"])) $Fad = ""; else $Fad = $_POST["F_Adicciones"];

if (empty($_POST["Ases_psiqui_pac_sin_SGSSS"])) $ad = ""; else $ad = $_POST["Ases_psiqui_pac_sin_SGSSS"];
if (empty($_POST["F_ Ases_psiqui_pac_sin_SGSSS"])) $Fad = ""; else $Fad = $_POST["F_ Ases_psiqui_pac_sin_SGSSS"];

if (empty($_POST["Observacion_adicciones"])) $oad = ""; else $oad = $_POST["Observacion_adicciones"];

$updateSQL = "UPDATE tbl_remision SET 	Salud_mental='".$sm."', 
										F_Salud_mental='".$Fsm."', 
										Adicciones='".$ad."',									
										F_Adicciones='".$Fad."',	
										Ases_psiqui_pac_sin_SGSSS='".$ad."',									
										F_Ases_psiqui_pac_sin_SGSSS='".$Fad."',	

										Observacion_adicciones='".$oad."'
										WHERE Id=".$_POST["Id"];

//Update que se utiliza sin el empty
//$updateSQL = "UPDATE tbl_remision SET 	Salud_mental='".$_POST["Salud_mental"]."', 
//										Adicciones='".$_POST["Adicciones"]."'
//										WHERE Id=".$_POST["Id"];
						
//echo $updateSQL;

$Result1 = mysqli_query($remision, $updateSQL) or die(mysql_error());

echo "Actualizaci&oacuten exitosa!";

?>

<form id="actualizado" name="actualizado" action="Principal.php" method="post">
	<input type="submit" id="ok" name="ok" value="Volver">
</form>
