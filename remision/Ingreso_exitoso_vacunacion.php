<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<?php 
session_start();

require_once('Connections/remision.php');
if (!function_exists("GetSQLValueString")) {
function GetSQLValueString($theValue, $theType, $theDefinedValue = "", $theNotDefinedValue = "") 
{
  $theValue = get_magic_quotes_gpc() ? stripslashes($theValue) : $theValue;

  $theValue = function_exists("mysql_real_escape_string") ? mysql_real_escape_string($theValue) : mysql_escape_string($theValue);

  switch ($theType) {
    case "text":
      $theValue = ($theValue != "") ? "'" . $theValue . "'" : "NULL";
      break;    
    case "long":
    case "int":
      $theValue = ($theValue != "") ? intval($theValue) : "NULL";
      break;
    case "double":
      $theValue = ($theValue != "") ? "'" . doubleval($theValue) . "'" : "NULL";
      break;
    case "date":
      $theValue = ($theValue != "") ? "'" . $theValue . "'" : "NULL";
      break;
    case "defined":
      $theValue = ($theValue != "") ? $theDefinedValue : $theNotDefinedValue;
      break;
  }
  return $theValue;
}
}
mysql_select_db($database_remision, $remision);

if ((isset($_POST["MM_insert"])) && ($_POST["MM_insert"] == "form1")) 
{
  $insertSQL = sprintf  ("INSERT INTO tbl_remision 
						(Tipo_id, 
						Identificacion,
						Fecha_visita,
						Fecha_digitacion,
						Edad,
						Programa,
						Institucion_educativa,
						Grado,
						Regimen,
						Aseguradora,
						Aten_prim_infa,
						Aten_Infancia,
						Aten_Adolescente,
						Joven,
						Aten_adultez,
						Adulto,
						Planificacion,
						Embarazo,
						Cuello_uterino,
						Dete_cancer_pros,
						Salud_oral,
						Vacunacion, 
						Agudeza_visual,
						Alteraciones_mama, 
						Aseguradora_adicciones,
						Aseguradora_salud_mental,
						Observacion_ingreso_aseguradora,
						Programa_cardio,
						Salud_mental, 
						Adicciones, 
						Ases_psiqui_pac_sin_SGSSS, 
						Sin_sgsss,
						Roedores,
						Vectores,
						Cas_sospe_den_zika_chi,
						Sintom_respiratorio,
						Manipulacion_alimentos,
						Bioseguridad,
						Defi_con_hig_san_hume,
						Vacu_anti_can_fel,
						Red_lactancia,
						Enfermedad_cronica,
						Progra_CAMI,
						Ver_mejor,
						Sonreir_mejor,
						Ayuda_social,
						Red_cuidadores,
						Prue_rap_VIH_Sif_HB,
						Ase_SSyR_PIC,
						Observacion_ingreso_salud,
						Obras_publicas, 
						Educacion_primaria, 
						Educacion_secundaria, 
						Edu_cic_lec_esp, 
						Emprendimiento, 
						Formulacion_proyecto, 
						Sec_muj_vio_gen, 
						Asesoria_juridica, 
						Embarazo_adolescente, 
						Comedores, 
						Discapacidad)
						VALUES 
						(%s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s,
						%s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, 
						%s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, 
						%s, %s, %s, %s, %s, %s, %s, %s)",
                       GetSQLValueString($_POST['Tipo_id'], "text"),
                       GetSQLValueString($_POST['Identificacion'], "text"),
                       GetSQLValueString($_POST['Fecha_visita'], "date"),
					   GetSQLValueString($_POST['Fecha_digitacion'], "date"),
					   GetSQLValueString($_POST['Edad'], "text"),
					   GetSQLValueString($_POST['Programa'], "text"),
					   GetSQLValueString($_POST['Institucion_educativa'], "text"),
                       GetSQLValueString($_POST['Grado'], "text"),
					   GetSQLValueString($_POST['Regimen'], "text"),
					   GetSQLValueString($_POST['Aseguradora'], "text"),
                       GetSQLValueString($_POST['Aten_prim_infa'], "text"),
                       GetSQLValueString($_POST['Aten_Infancia'], "text"),
                       GetSQLValueString($_POST['Aten_Adolescente'], "text"),
                       GetSQLValueString($_POST['Joven'], "text"),
                       GetSQLValueString($_POST['Aten_adultez'], "text"),
                       GetSQLValueString($_POST['Adulto'], "text"),
                       GetSQLValueString($_POST['Planificacion'], "text"),
                       GetSQLValueString($_POST['Embarazo'], "text"),
                       GetSQLValueString($_POST['Cuello_uterino'], "text"),
                       GetSQLValueString($_POST['Dete_cancer_pros'], "text"),
                       GetSQLValueString($_POST['Salud_oral'], "text"),
                       GetSQLValueString($_POST['Vacunacion'], "text"),
					   GetSQLValueString($_POST['Agudeza_visual'], "text"),
                       GetSQLValueString($_POST['Alteraciones_mama'], "text"),
					   GetSQLValueString($_POST['Aseguradora_adicciones'], "text"),
					   GetSQLValueString($_POST['Aseguradora_salud_mental'], "text"),
					   GetSQLValueString($_POST['Observacion_ingreso_aseguradora'], "text"),
					   GetSQLValueString($_POST['Programa_cardio'], "text"),
					   GetSQLValueString($_POST['Salud_mental'], "text"),
					   GetSQLValueString($_POST['Adicciones'], "text"),
					   GetSQLValueString($_POST['Ases_psiqui_pac_sin_SGSSS'], "text"),
					   GetSQLValueString($_POST['Sin_sgsss'], "text"),
					   GetSQLValueString($_POST['Roedores'], "text"),
					   GetSQLValueString($_POST['Vectores'], "text"),
					   GetSQLValueString($_POST['Cas_sospe_den_zika_chi'], "text"),
					   GetSQLValueString($_POST['Sintom_respiratorio'], "text"),
   					   GetSQLValueString($_POST['Manipulacion_alimentos'], "text"),
   					   GetSQLValueString($_POST['Bioseguridad'], "text"),
   					   GetSQLValueString($_POST['Defi_con_hig_san_hume'], "text"),
   					   GetSQLValueString($_POST['Vacu_anti_can_fel'], "text"),
  					   GetSQLValueString($_POST['Red_lactancia'], "text"),
   					   GetSQLValueString($_POST['Enfermedad_cronica'], "text"),
   					   GetSQLValueString($_POST['Progra_CAMI'], "text"),
					   GetSQLValueString($_POST['Ver_mejor'], "text"),
					   GetSQLValueString($_POST['Sonreir_mejor'], "text"),
					   GetSQLValueString($_POST['Ayuda_social'], "text"),
					   GetSQLValueString($_POST['Red_cuidadores'], "text"),
					   GetSQLValueString($_POST['Prue_rap_VIH_Sif_HB'], "text"),
					   GetSQLValueString($_POST['Ase_SSyR_PIC'], "text"),
					   GetSQLValueString($_POST['Observacion_ingreso_salud'], "text"),
					   GetSQLValueString($_POST['Obras_publicas'], "text"),
 					   GetSQLValueString($_POST['Educacion_primaria'], "text"),
					   GetSQLValueString($_POST['Educacion_secundaria'], "text"),
					   GetSQLValueString($_POST['Edu_cic_lec_esp'], "text"),
					   GetSQLValueString($_POST['Emprendimiento'], "text"),
   					   GetSQLValueString($_POST['Formulacion_proyecto'], "text"),
   					   GetSQLValueString($_POST['Sec_muj_vio_gen'], "text"),
					   GetSQLValueString($_POST['Asesoria_juridica'], "text"),
                       GetSQLValueString($_POST['Embarazo_adolescente'], "text"),   					  
   					   GetSQLValueString($_POST['Comedores'], "text"),
					   GetSQLValueString($_POST['Discapacidad'], "text"));
//echo "insertSQL:".$insertSQL;

}
$Result1 = mysql_query($insertSQL, $remision) or die(mysql_error());

 ?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Documento sin t&iacute;tulo</title>
</head>

<body>
<p>El registro ya se encuentra insertado</p>
<!--<p><a href="Nuevo.php" target="_blank">pagina principal </a></p>  -->
<p><a href="Principal.php" target="_parent">Principal</a></p>

</body>
</html>
