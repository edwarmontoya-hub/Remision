<?php

session_start();

require_once('Connections/remision.php');

mysqli_select_db($remision, $database_remision);

// se evalua con empty la variable porque como en el formulario esta la condicion de que si trae vacio el campo quede disable, por lo tanto no trae el valor para hacer el update. 

if (empty($_POST["Roedores"])) $ro = ""; else $ro = $_POST["Roedores"];
if (empty($_POST["F_Roedores"])) $Fro = ""; else $Fro = $_POST["F_Roedores"];


if (empty($_POST["Vectores"])) $ve = ""; else $ve = $_POST["Vectores"];
if (empty($_POST["F_Vectores"])) $Fve = ""; else $Fve = $_POST["F_Vectores"];

if (empty($_POST["Sintom_respiratorio"])) $ec = ""; else $ec = $_POST["Sintom_respiratorio"];
if (empty($_POST["F_Sintom_respiratorio"])) $Fec = ""; else $Fec = $_POST["F_Sintom_respiratorio"];

if (empty($_POST["Manipulacion_alimentos"])) $ma = ""; else $ma = $_POST["Manipulacion_alimentos"];
if (empty($_POST["F_Manipulacion_alimentos"])) $Fma = ""; else $Fma = $_POST["F_Manipulacion_alimentos"];

if (empty($_POST["Bioseguridad"])) $bi = ""; else $bi = $_POST["Bioseguridad"];
if (empty($_POST["F_Bioseguridad"])) $Fbi = ""; else $Fbi = $_POST["F_Bioseguridad"];

if (empty($_POST["Defi_con_hig_san_hume"])) $hh = ""; else $hh = $_POST["Defi_con_hig_san_hume"];
if (empty($_POST["F_Defi_con_hig_san_hume"])) $Fhh = ""; else $Fhh = $_POST["F_Defi_con_hig_san_hume"];

if (empty($_POST["Vacu_anti_can_fel"])) $va = ""; else $va = $_POST["Vacu_anti_can_fel"];
if (empty($_POST["F_Vacu_anti_can_fel"])) $Fva = ""; else $Fva = $_POST["F_Vacu_anti_can_fel"];

if (empty($_POST["Observacion_factores_riesgo"])) $ofr = ""; else $ofr = $_POST["Observacion_factores_riesgo"];

$updateSQL = "UPDATE tbl_remision SET 	Roedores='".$ro."', 
										F_Roedores='".$Fro."', 
										Vectores='".$ve."', 
										F_Vectores='".$Fve."', 
                                                                                                                                              Sintom_respiratorio='".$ec."', 
										F_Sintom_respiratorio='".$Fec."', 

										Manipulacion_alimentos='".$ma."', 	
										F_Manipulacion_alimentos='".$Fma."', 
										Bioseguridad='".$bi."', 
										F_Bioseguridad='".$Fbi."', 
										Defi_con_hig_san_hume='".$hh."', 
										F_Defi_con_hig_san_hume='".$Fhh."', 
										Vacu_anti_can_fel='".$va."', 
										F_Vacu_anti_can_fel='".$Fva."', 
										Observacion_factores_riesgo='".$ofr."'
 									WHERE Id=".$_POST["Id"];

//Update que se utiliza sin el empty
//$updateSQL = "UPDATE tbl_remision SET 	Roedores='".$_POST["Roedores"]."', 
//										Vectores='".$_POST["Vectores"]."', 
//										Manipulacion_alimentos='".$_POST["Manipulacion_alimentos"]."' 
// 									WHERE Id=".$_POST["Id"];
						
//echo $updateSQL;

$Result1 = mysqli_query($remision, $updateSQL) or die(mysql_error());
//$Result1 = mysql_query($updateSQL, $remision) or die(mysql_error());

echo "Actualizaci&oacuten exitosa!";

?>

<form id="actualizado" name="actualizado" action="Principal.php" method="post">
	<input type="submit" id="ok" name="ok" value="Volver">
</form>
