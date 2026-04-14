<?php

session_start();

require_once('Connections/remision.php');

mysqli_select_db($remision, $database_remision);

// se evalua con empty la variable porque como en el formulario esta la condicion de que si trae vacio el campo quede disable, por lo tanto no trae el valor para hacer el update. 
if (empty($_POST["Sec_muj_asesoria"])) $am = ""; else $ea = $_POST["Sec_muj_asesoria"];
if (empty($_POST["F_Sec_muj_asesoria"])) $Fam = ""; else $Fea = $_POST["F_Sec_muj_asesoria"];

if (empty($_POST["Embarazo_adolescente"])) $ea = ""; else $ea = $_POST["Embarazo_adolescente"];
if (empty($_POST["F_Embarazo_adolescente"])) $Fea = ""; else $Fea = $_POST["F_Embarazo_adolescente"];

if (empty($_POST["Empoderamiento_mujer"])) $em = ""; else $em = $_POST["Empoderamiento_mujer"];
if (empty($_POST["F_Empoderamiento_mujer"])) $Fem = ""; else $Fem = $_POST["F_Empoderamiento_mujer"];

if (empty($_POST["Observacion_equidad"])) $oeq = ""; else $oeq = $_POST["Observacion_equidad"];

$updateSQL = "UPDATE tbl_remision SET 	Sec_muj_asesoria='".$am."', 
										F_Sec_muj_asesoria='".$Fam."', 
										Embarazo_adolescente='".$ea."', 
										F_Embarazo_adolescente='".$Fea."', 
										Empoderamiento_mujer='".$em."',
										F_Empoderamiento_mujer='".$Fem."',
										Observacion_equidad='".$oeq."'
										WHERE Id=".$_POST["Id"];

//Update que se utiliza sin el empty
//$updateSQL = "UPDATE tbl_remision SET 	Embarazo_adolescente='".$_POST["Embarazo_adolescente"]."', 
//										Asesoria_juridica='".$_POST["Asesoria_juridica"]."'
//										WHERE Id=".$_POST["Id"];
						
//echo $updateSQL;

$Result1 = mysqli_query($remision, $updateSQL) or die(mysql_error());

echo "Actualizaci&oacuten exitosa!";

?>

<form id="actualizado" name="actualizado" action="Principal.php" method="post">
	<input type="submit" id="ok" name="ok" value="Volver">
</form>
