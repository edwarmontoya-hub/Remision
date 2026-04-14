<?php

session_start();

require_once('Connections/remision.php');

mysqli_select_db($remision, $database_remision);

// se evalua con empty la variable porque como en el formulario esta la condicion de que si trae vacio el campo quede disable, por lo tanto no trae el valor para hacer el update. 
if (empty($_POST["Emprendimiento"])) $em = ""; else $em = $_POST["Emprendimiento"];
if (empty($_POST["F_Emprendimiento"])) $Fem = ""; else $Fem = $_POST["F_Emprendimiento"];
if (empty($_POST["Cap_empleo"])) $ce = ""; else $ce = $_POST["Cap_empleo"];
if (empty($_POST["F_Cap_empleo"])) $Fce = ""; else $Fce = $_POST["F_Cap_empleo"];
if (empty($_POST["Age_empleo"])) $ae = ""; else $ae = $_POST["Age_empleo"];
if (empty($_POST["F_Age_empleo"])) $Fae = ""; else $Fae = $_POST["F_Age_empleo"];
if (empty($_POST["Cir_solidarios"])) $cs = ""; else $cs = $_POST["Cir_solidarios"];
if (empty($_POST["F_Cir_solidarios"])) $Fcs = ""; else $Fcs = $_POST["F_Cir_solidarios"];

if (empty($_POST["Observacion_dllo_economico"])) $od = ""; else $od = $_POST["Observacion_dllo_economico"];

$updateSQL = "UPDATE tbl_remision SET 	Emprendimiento='".$em."', 
										F_Emprendimiento='".$Fem."', 
										Cap_empleo='".$ce."',
										F_Cap_empleo='".$Fce."',
										Age_empleo='".$ae."',
										F_Age_empleo='".$Fae."',
										Cir_solidarios='".$cs."',
										F_Cir_solidarios='".$Fcs."',

										Observacion_dllo_economico='".$od."'
										WHERE Id=".$_POST["Id"];
			

//Update que se utiliza sin el empty
//$updateSQL = "UPDATE tbl_remision SET 	Cap_empleo='".$_POST["Cap_empleo"]."', 
//											Emprendimiento='".$_POST["Emprendimiento"]."'
//										WHERE Id=".$_POST["Id"];
			
//echo $updateSQL;

$Result1 = mysqli_query($remision, $updateSQL) or die(mysql_error());

echo "Actualizaci&oacuten exitosa!";

?>

<form id="actualizado" name="actualizado" action="Principal.php" method="post">
	<input type="submit" id="ok" name="ok" value="Volver">
</form>
