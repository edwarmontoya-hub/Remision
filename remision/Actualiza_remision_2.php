<?php

session_start();

require_once('Connections/remision.php');
mysqli_select_db($remision, $database_remision);




$updateSQL = "UPDATE tbl_remision SET 	
					Programa='".$_POST["Programa"]."',
					Institucion_educativa='".$_POST["Institucion_educativa"]."',
					Grado='".$_POST["Grado"]."',
					Regimen='".$_POST["Regimen"]."',
					Aseguradora='".$_POST["Aseguradora"]."',
					Aten_prim_infa='".$_POST["Aten_prim_infa"]."',
					Pro_AIEPI='".$_POST["Pro_AIEPI"]."',

					Aten_Infancia='".$_POST["Aten_Infancia"]."',
					Aten_Adolescente='".$_POST["Aten_Adolescente"]."',
				 	Joven='".$_POST["Joven"]."', 
					Aten_adultez='".$_POST["Aten_adultez"]."',
					Adulto='".$_POST["Adulto"]."',
					Planificacion='".$_POST["Planificacion"]."',
					Embarazo='".$_POST["Embarazo"]."',
					Cuello_uterino='".$_POST["Cuello_uterino"]."',
					Dete_cancer_pros='".$_POST["Dete_cancer_pros"]."',
					Dete_cancer_colon='".$_POST["Dete_cancer_colon"]."',

					Salud_oral='".$_POST["Salud_oral"]."',
					Vacunacion='".$_POST["Vacunacion"]."',
					Agudeza_visual='".$_POST["Agudeza_visual"]."',
					Alteraciones_mama='".$_POST["Alteraciones_mama"]."',
					Aseguradora_adicciones='".$_POST["Aseguradora_adicciones"]."',
					Aseguradora_salud_mental='".$_POST["Aseguradora_salud_mental"]."',
					Programa_cardio='".$_POST["Programa_cardio"]."',
					Observacion_ingreso_aseguradora='".$_POST["Observacion_ingreso_aseguradora"]."',				
					Salud_mental='".$_POST["Salud_mental"]."',
					Adicciones='".$_POST["Adicciones"]."',
					Ases_psiqui_pac_sin_SGSSS='".$_POST["Ases_psiqui_pac_sin_SGSSS"]."',
					Sin_sgsss='".$_POST["Sin_sgsss"]."',
					Roedores='".$_POST["Roedores"]."',
					Vectores='".$_POST["Vectores"]."',
					Sintom_respiratorio='".$_POST["Sintom_respiratorio"]."',
					Manipulacion_alimentos='".$_POST["Manipulacion_alimentos"]."',
					Bioseguridad='".$_POST["Bioseguridad"]."',
					Defi_con_hig_san_hume='".$_POST["Defi_con_hig_san_hume"]."',
					Vacu_anti_can_fel='".$_POST["Vacu_anti_can_fel"]."',
					Red_lactancia='".$_POST["Red_lactancia"]."',
					Progra_CAMI='".$_POST["Progra_CAMI"]."',
					Ver_mejor='".$_POST["Ver_mejor"]."',
					Sonreir_mejor='".$_POST["Sonreir_mejor"]."',
					Ayuda_social='".$_POST["Ayuda_social"]."',
					Red_cuidadores='".$_POST["Red_cuidadores"]."',
					Cer_Discapacidad='".$_POST["Cer_Discapacidad"]."',

					Observacion_ingreso_salud='".$_POST["Observacion_ingreso_salud"]."',
					
					Enfermedad_cronica='".$_POST["Enfermedad_cronica"]."',
					Prue_rap_VIH_Sif_HB='".$_POST["Prue_rap_VIH_Sif_HB"]."',
					Ase_SSyR_PIC='".$_POST["Ase_SSyR_PIC"]."',
					
					Educacion_primaria='".$_POST["Educacion_primaria"]."',
					Educacion_secundaria='".$_POST["Educacion_secundaria"]."',
					Edu_cic_lec_esp='".$_POST["Edu_cic_lec_esp"]."',
					
					Emprendimiento='".$_POST["Emprendimiento"]."',
					Cap_empleo='".$_POST["Cap_empleo"]."',
					Age_empleo='".$_POST["Age_empleo"]."',
					Cir_solidarios='".$_POST["Cir_solidarios"]."',
					
					Sec_muj_asesoria='".$_POST["Sec_muj_asesoria"]."',
					
					Embarazo_adolescente='".$_POST["Embarazo_adolescente"]."',
					Empoderamiento_mujer='".$_POST["Empoderamiento_mujer"]."',
					
					Comedores='".$_POST["Comedores"]."',
					Discapacidad='".$_POST["Discapacidad"]."',
					Encuesta_SISBEN='".$_POST["Encuesta_SISBEN"]."' WHERE Id=".$_POST["Id"];
					
					
//echo $updateSQL;

$Result1 = mysqli_query($remision, $updateSQL) or die(mysql_error());

echo "Actualizaci&oacuten exitosa!";

?>

<form id="actualizado" name="actualizado" action="Principal.php" method="post">
	<input type="submit" id="ok" name="ok" value="Volver">
</form>
