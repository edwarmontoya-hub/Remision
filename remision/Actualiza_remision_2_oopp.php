<?php

session_start();

require_once('Connections/remision.php');
mysql_select_db($database_remision, $remision);

// se evalua con empty la variable porque como en el formulario esta la condicion de que si trae vacio el campo quede disable, por lo tanto no trae el valor para hacer el update. 
if (empty($_POST["Obras_publicas"])) $op = ""; else $op = $_POST["Obras_publicas"];
if (empty($_POST["F_Obras_publicas"])) $Fop = ""; else $Fop = $_POST["F_Obras_publicas"];

if (empty($_POST["Observacion_obras_publicas"])) $aop = ""; else $aop = $_POST["Observacion_obras_publicas"];

$updateSQL = "UPDATE tbl_remision SET 	Obras_publicas='".$op."', 
										F_Obras_publicas='".$Fop."', 
										Observacion_obras_publicas='".$aop."' 
										
										WHERE Id=".$_POST["Id"];

//Update que se utiliza sin el empty
//$updateSQL = "UPDATE tbl_remision SET 	Obras_publicas='".$_POST["Obras_publicas"]."' WHERE Id=".$_POST["Id"];
						
//echo $updateSQL;

$Result1 = mysql_query($updateSQL, $remision) or die(mysql_error());

echo "Actualización exitosa!";

?>

<form id="actualizado" name="actualizado" action="Principal.php" method="post">
	<input type="submit" id="ok" name="ok" value="Volver">
</form>
