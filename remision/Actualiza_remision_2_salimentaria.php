<?php

session_start();

require_once('Connections/remision.php');

mysqli_select_db($remision, $database_remision);

// se evalua con empty la variable porque como en el formulario esta la condicion de que si trae vacio el campo quede disable, por lo tanto no trae el valor para hacer el update. 
if (empty($_POST["Red_lactancia"])) $rl = ""; else $rl = $_POST["Red_lactancia"];
if (empty($_POST["F_Red_lactancia"])) $Frl = ""; else $Frl = $_POST["F_Red_lactancia"];

if (empty($_POST["Progra_CAMI"])) $pg = ""; else $pg = $_POST["Progra_CAMI"];
if (empty($_POST["F_Progra_CAMI"])) $Fpg = ""; else $Fpg = $_POST["F_Progra_CAMI"];

if (empty($_POST["Observacion_seg_alimentaria"])) $osa = ""; else $osa = $_POST["Observacion_seg_alimentaria"];

$updateSQL = "UPDATE tbl_remision SET 	Red_lactancia='".$rl."', 
										F_Red_lactancia='".$Frl."', 
										Progra_CAMI='".$pg."', 
										F_Progra_CAMI='".$Fpg."', 
										Observacion_seg_alimentaria='".$osa."'										
 									WHERE Id=".$_POST["Id"];
						

//Update que se utiliza sin el empty						
//$updateSQL = "UPDATE tbl_remision SET 	Red_lactancia='".$_POST["Red_lactancia"]."', 
//										Progra_CAMI='".$_POST["Progra_CAMI"]."', 
//										Mana='".$_POST["Mana"]."' 
// 								WHERE Id=".$_POST["Id"];
						
//echo $updateSQL;

$Result1 = mysqli_query($remision, $updateSQL) or die(mysql_error());

echo "Actualizaci&oacuten exitosa!";

?>

<form id="actualizado" name="actualizado" action="Principal.php" method="post">
	<input type="submit" id="ok" name="ok" value="Volver">
</form>
