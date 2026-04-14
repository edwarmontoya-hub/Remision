<?php

session_start();

require_once('Connections/remision.php');
mysqli_select_db($remision, $database_remision);

// se evalua con empty la variable porque como en el formulario esta la condicion de que si trae vacio el campo quede disable, por lo tanto no trae el valor para hacer el update. 

if (empty($_POST["Ayuda_social"])) $as = ""; else $as = $_POST["Ayuda_social"];
if (empty($_POST["F_Ayuda_social"])) $Fas = ""; else $Fas = $_POST["F_Ayuda_social"];

if (empty($_POST["Red_cuidadores"])) $cu = ""; else $cu = $_POST["Red_cuidadores"];
if (empty($_POST["F_Red_cuidadores"])) $Fcu = ""; else $Fcu = $_POST["F_Red_cuidadores"];

if (empty($_POST["Cer_Discapacidad"])) $cd = ""; else $cd = $_POST["Cer_Discapacidad"];
if (empty($_POST["F_Cer_Discapacidad"])) $Fcd = ""; else $Fcd = $_POST["F_Cer_Discapacidad"];

if (empty($_POST["Observacion_salud_publica"])) $osp = ""; else $osp = $_POST["Observacion_salud_publica"];

$updateSQL = "UPDATE tbl_remision SET	Ayuda_social='".$as."', 
										F_Ayuda_social='".$Fas."', 
										
										Red_cuidadores='".$cu."', 
										F_Red_cuidadores='".$Fcu."', 

										Cer_Discapacidad='".$cd."', 
										F_Cer_Discapacidad='".$Fcd."', 
										
										Observacion_salud_publica='".$osp."' 
 									WHERE Id=".$_POST["Id"];

//Update que se utiliza sin el empty
//$updateSQL = "UPDATE tbl_remision SET 	Enfermedad_cronica='".$_POST["Enfermedad_cronica"]."' 
// 									WHERE Id=".$_POST["Id"];
						
//echo $updateSQL;

$Result1 = mysqli_query($remision, $updateSQL) or die(mysql_error());

echo "Actualizaci&oacuten exitosa!";

?>

<form id="actualizado" name="actualizado" action="Principal.php" method="post">
	<input type="submit" id="ok" name="ok" value="Volver">
</form>
