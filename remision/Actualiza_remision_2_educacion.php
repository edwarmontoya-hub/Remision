<?php

session_start();
require_once('Connections/remision.php');

mysqli_select_db($remision, $database_remision);

// se evalua con empty la variable porque como en el formulario esta la condicion de que si trae vacio el campo quede disable, por lo tanto no trae el valor para hacer el update. 
if (empty($_POST["Educacion_primaria"])) $ep = ""; else $ep = $_POST["Educacion_primaria"];
if (empty($_POST["F_Educacion_primaria"])) $Fep = ""; else $Fep = $_POST["F_Educacion_primaria"];

if (empty($_POST["Educacion_secundaria"])) $es = ""; else $es = $_POST["Educacion_secundaria"];
if (empty($_POST["F_Educacion_secundaria"])) $Fes = ""; else $Fes = $_POST["F_Educacion_secundaria"];

if (empty($_POST["Edu_cic_lec_esp"])) $ec = ""; else $ec = $_POST["Edu_cic_lec_esp"];
if (empty($_POST["F_Edu_cic_lec_esp"])) $Fec = ""; else $Fec = $_POST["F_Edu_cic_lec_esp"];

if (empty($_POST["Observacion_educacion"])) $oe = ""; else $oe = $_POST["Observacion_educacion"];

$updateSQL = "UPDATE tbl_remision SET 	Educacion_primaria='".$ep."', 
										F_Educacion_primaria='".$Fep."', 
										Educacion_secundaria='".$es."',
										F_Educacion_secundaria='".$Fes."',
										Edu_cic_lec_esp='".$ec."',
										F_Edu_cic_lec_esp='".$Fec."',
										Observacion_educacion='".$oe."'
										
										WHERE Id=".$_POST["Id"];

//Update que se utiliza sin el empty
//$updateSQL = "UPDATE tbl_remision SET 	Educacion_primaria='".$_POST["Educacion_primaria"]."', 
//										Educacion_secundaria='".$_POST["Educacion_secundaria"]."'
//										WHERE Id=".$_POST["Id"];
						
//echo $updateSQL;

$Result1 = mysqli_query($remision, $updateSQL) or die(mysql_error());

echo "Actualizaci&oacuten exitosa!";

?>

<form id="actualizado" name="actualizado" action="Principal.php" method="post">
	<input type="submit" id="ok" name="ok" value="Volver">
</form>
