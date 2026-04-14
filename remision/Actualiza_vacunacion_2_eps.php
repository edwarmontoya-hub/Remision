<?php

session_start();


require_once('Connections/remision.php');
mysql_select_db($database_remision, $remision);

//--- se evalua con empty la variable porque como en el formulario esta la condicion de que si trae vacio el campo quede disable, por lo tanto no trae el valor para hacer el update. 
if (empty($_POST["Crecimiento_desarrollo"]))$cd = ""; else $cd = $_POST["Crecimiento_desarrollo"];
if (empty($_POST["F_Crecimiento_desarrollo"]))$Fcd = ""; else $Fcd = $_POST["F_Crecimiento_desarrollo"];

if (empty($_POST["Joven"])) $jo = ""; else $jo = $_POST["Joven"];
if (empty($_POST["F_Joven"])) $Fjo = ""; else $Fjo = $_POST["F_Joven"];

if (empty($_POST["Adulto"])) $ad = ""; else $ad = $_POST["Adulto"];
if (empty($_POST["F_Adulto"])) $Fad = ""; else $Fad = $_POST["F_Adulto"];

if (empty($_POST["Planificacion"])) $pl = ""; else $pl = $_POST["Planificacion"];
if (empty($_POST["F_Planificacion"])) $Fpl = ""; else $Fpl = $_POST["F_Planificacion"];

if (empty($_POST["Embarazo"])) $em = ""; else $em = $_POST["Embarazo"];
if (empty($_POST["F_Embarazo"])) $Fem = ""; else $Fem = $_POST["F_Embarazo"];

if (empty($_POST["Cuello_uterino"])) $cu = ""; else $cu = $_POST["Cuello_uterino"];
if (empty($_POST["F_Cuello_uterino"])) $Fcu = ""; else $Fcu = $_POST["F_Cuello_uterino"];

if (empty($_POST["Salud_oral"])) $so = ""; else $so = $_POST["Salud_oral"];
if (empty($_POST["F_Salud_oral"])) $Fso = ""; else $Fso = $_POST["F_Salud_oral"];

if (empty($_POST["Vacunacion"])) $va = ""; else $va = $_POST["Vacunacion"];
if (empty($_POST["F_Vacunacion"])) $Fva = ""; else $Fva = $_POST["F_Vacunacion"];

if (empty($_POST["Agudeza_visual"])) $av = ""; else $av = $_POST["Agudeza_visual"];
if (empty($_POST["F_Agudeza_visual"])) $Fav = ""; else $Fav = $_POST["F_Agudeza_visual"];


if (empty($_POST["Alteraciones_mama"])) $am = ""; else $am = $_POST["Alteraciones_mama"];
if (empty($_POST["F_Alteraciones_mama"])) $Fam = ""; else $Fam = $_POST["F_Alteraciones_mama"];


if (empty($_POST["Aseguradora_adicciones"])) $dc = ""; else $dc = $_POST["Aseguradora_adicciones"];
if (empty($_POST["F_Aseguradora_adicciones"])) $Fdc = ""; else $Fdc = $_POST["F_Aseguradora_adicciones"];

if (empty($_POST["Aseguradora_salud_mental"])) $sm = ""; else $sm = $_POST["Aseguradora_salud_mental"];
if (empty($_POST["F_Aseguradora_salud_mental"])) $Fsm = ""; else $Fsm = $_POST["F_Aseguradora_salud_mental"];

if (empty($_POST["Observacion_ingreso_aseguradora"])) $ob = ""; else $ob = $_POST["Observacion_ingreso_aseguradora"];




if (empty($_POST["Observacion_aseguradora"])) $oa = ""; else $oa = $_POST["Observacion_aseguradora"];



$updateSQL = "UPDATE tbl_remision SET 	Crecimiento_desarrollo='".$cd."',
										F_Crecimiento_desarrollo='".$Fcd."',
				 	Joven='".$jo."', 
					F_Joven='".$Fjo."',
					
					Adulto='".$ad."',
					F_Adulto='".$Fad."',
					
					Planificacion='".$pl."',
					F_Planificacion='".$Fpl."',
					
					Embarazo='".$em."',
					F_Embarazo='".$Fem."',
					
					Cuello_uterino='".$cu."',
					F_Cuello_uterino='".$Fcu."',
					
					Salud_oral='".$so."',
					F_Salud_oral='".$Fso."',
					
					Vacunacion='".$va."',
					F_Vacunacion='".$Fva."',
					
					Agudeza_visual='".$av."',
					F_Agudeza_visual='".$Fav."',
					
					Alteraciones_mama='".$am."', 
					F_Alteraciones_mama='".$Fam."', 
					
					Aseguradora_adicciones='".$dc."', 
					F_Aseguradora_adicciones='".$Fdc."', 
					
					Aseguradora_salud_mental='".$sm."', 
					F_Aseguradora_salud_mental='".$Fsm."', 
					
					Observacion_ingreso_aseguradora='".$ob."', 
					
					
					
					Observacion_aseguradora='".$oa."' 
					
					WHERE Id=".$_POST["Id"];

//Update que se utiliza sin el empty



//$updateSQL = "UPDATE tbl_remision SET 
//					Crecimiento_desarrollo='".$_POST["Crecimiento_desarrollo"]."',
//				 	Joven='".$_POST["Joven"]."', 
//					Adulto='".$_POST["Adulto"]."',
//					Planificacion='".$_POST["Planificacion"]."',
//					Embarazo='".$_POST["Embarazo"]."',
//					Cuello_uterino='".$_POST["Cuello_uterino"]."',
//					Salud_oral='".$_POST["Salud_oral"]."',
//					Vacunacion='".$_POST["Vacunacion"]."',
//					Agudeza_visual='".$_POST["Agudeza_visual"]."',
//					Alteraciones_mama='".$_POST["Alteraciones_mama"]."' WHERE Id=".$_POST["Id"];
						
//echo $updateSQL;

$Result1 = mysql_query($updateSQL, $remision) or die(mysql_error());

echo "Actualización exitosa!";

?>

<form id="actualizado" name="actualizado" action="Principal.php" method="post">
	<input type="submit" id="ok" name="ok" value="Volver">
</form>
