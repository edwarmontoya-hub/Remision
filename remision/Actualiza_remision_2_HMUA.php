<?php

session_start();

require_once('Connections/remision.php');

mysqli_select_db($remision, $database_remision);

// se evalua con empty la variable porque como en el formulario esta la condicion de que si trae vacio el campo quede disable, por lo tanto no trae el valor para hacer el update. 
if (empty($_POST["Enfermedad_cronica"])) $ec = ""; else $ec = $_POST["Enfermedad_cronica"];
if (empty($_POST["F_Enfermedad_cronica"])) $Fec = ""; else $Fec = $_POST["F_Enfermedad_cronica"];

if (empty($_POST["Prue_rap_VIH_Sif_HB"])) $em = ""; else $em = $_POST["Prue_rap_VIH_Sif_HB"];
if (empty($_POST["F_Prue_rap_VIH_Sif_HB"])) $Fem = ""; else $Fem = $_POST["F_Prue_rap_VIH_Sif_HB"];

if (empty($_POST["Ase_SSyR_PIC"])) $as = ""; else $as = $_POST["Ase_SSyR_PIC"];
if (empty($_POST["F_Ase_SSyR_PIC"])) $Fas = ""; else $Fas = $_POST["F_Ase_SSyR_PIC"];


if (empty($_POST["Observacion_HMUA"])) $osp = ""; else $osp = $_POST["Observacion_HMUA"];

$updateSQL = "UPDATE tbl_remision SET 	Enfermedad_cronica='".$ec."', 
										F_Enfermedad_cronica='".$Fec."', 
										
										Prue_rap_VIH_Sif_HB='".$em."', 
										F_Prue_rap_VIH_Sif_HB='".$Fem."', 
										
										Ase_SSyR_PIC='".$as."', 
										F_Ase_SSyR_PIC='".$Fas."', 

										
										Observacion_HMUA='".$osp."' 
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
