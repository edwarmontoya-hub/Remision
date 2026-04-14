<?php

session_start();

require_once('Connections/remision.php');
mysqli_select_db($remision, $database_remision);

// se evalua con empty la variable porque como en el formulario esta la condicion de que si trae vacio el campo quede disable, por lo tanto no trae el valor para hacer el update. 
if (empty($_POST["Sin_sgsss"])) $ss = ""; else $ss = $_POST["Sin_sgsss"];
if (empty($_POST["F_Sin_sgsss"])) $Fss = ""; else $Fss = $_POST["F_Sin_sgsss"];
if (empty($_POST["Observacion_aseguramiento"])) $oas = ""; else $oas = $_POST["Observacion_aseguramiento"];



$updateSQL = "UPDATE tbl_remision SET 	Sin_sgsss='".$ss."',
										F_Sin_sgsss='".$Fss."',
										Observacion_aseguramiento='".$oas."'
										WHERE Id=".$_POST["Id"];



//Update que se utiliza sin el empty
//$updateSQL = "UPDATE tbl_remision SET 	Sin_sgsss='".$_POST["Sin_sgsss"]."' 
//										WHERE Id=".$_POST["Id"];
						
//echo $updateSQL;

$Result1 = mysqli_query($remision, $updateSQL) or die(mysql_error());

echo "Actualizaci&oacuten exitosa!";


?>

<form id="actualizado" name="actualizado" action="Principal.php" method="post">
	<input type="submit" id="ok" name="ok" value="Volver">
</form>
