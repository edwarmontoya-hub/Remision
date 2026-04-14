<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>USUARIOS</title>

<?php 

require_once('Connections/remision.php');

mysql_select_db($database_remision, $remision);

echo "USUARIO:".$_SESSION['vusuario'];


//echo "Mes seleccionado:".$_POST['cbo_mes'];


if (!Empty($_POST['Identificacion'])) $_SESSION["Identificacion"] = $_POST['Identificacion'];

//ECHO "<br> NUMERO DE IDENTIFICACION:".$_SESSION["Identificacion"]

?>

<?php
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

$currentPage = $_SERVER["PHP_SELF"];

$maxRows_Recordset1 = 10;
$pageNum_Recordset1 = 0;
if (isset($_GET['pageNum_Recordset1'])) {
  $pageNum_Recordset1 = $_GET['pageNum_Recordset1'];
}
$startRow_Recordset1 = $pageNum_Recordset1 * $maxRows_Recordset1;

mysql_select_db($database_remision, $remision);
//$query_Recordset1 = "SELECT * FROM tbl_remision as a, tbl_usuario as b  where a.Identificacion='".$_SESSION['Identificacion']."'";
$query_Recordset1 = "SELECT * FROM tbl_remision as a, tbl_usuario as b";
$query_limit_Recordset1 = sprintf("%s LIMIT %d, %d", $query_Recordset1, $startRow_Recordset1, $maxRows_Recordset1);
$Recordset1 = mysql_query($query_limit_Recordset1, $remision) or die(mysql_error());
$row_Recordset1 = mysql_fetch_assoc($Recordset1);

if (isset($_GET['totalRows_Recordset1'])) {
  $totalRows_Recordset1 = $_GET['totalRows_Recordset1'];
} else {
  $all_Recordset1 = mysql_query($query_Recordset1);
  $totalRows_Recordset1 = mysql_num_rows($all_Recordset1);
}
$totalPages_Recordset1 = ceil($totalRows_Recordset1/$maxRows_Recordset1)-1;

$queryString_Recordset1 = "";
if (!empty($_SERVER['QUERY_STRING'])) {
  $params = explode("&", $_SERVER['QUERY_STRING']);
  $newParams = array();
  foreach ($params as $param) {
    if (stristr($param, "pageNum_Recordset1") == false && 
        stristr($param, "totalRows_Recordset1") == false) {
      array_push($newParams, $param);
    }
  }
  if (count($newParams) != 0) {
    $queryString_Recordset1 = "&" . htmlentities(implode("&", $newParams));
  }
}
$queryString_Recordset1 = sprintf("&totalRows_Recordset1=%d%s", $totalRows_Recordset1, $queryString_Recordset1);
?><!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Documento sin t&iacute;tulo</title>

<script language="javascript" type="text/javascript">
	function enviar(indice)
	{
		document.getElementById("recordID").value = indice;
		document.forma1.submit();
	}
</script>

</head>

<body>
<form id="forma1" name="forma1" method="POST" action="Actualiza_remision_Sec_salud.php">
<table border="1" align="center">
  <tr>
  
   <td>Id</td>
    <td>Tipo identificacion</td>
    <td>Identificacion</td>
	<td>Primer nombre</td>
	<td>Segundo nombre</td>
	<td>Primer apellido</td>
	<td>Segundo apellido</td>
	<td>Sexo</td>
	<td>Fecha de nacimiento</td>
	<td>Identificación cotizante</td>
	<td>Dirección</td>
	<td>Teléfono</td>
	<td>Celular</td>
	<td>Barrio</td>
	<td>Fecha de captación</td>
    <td>Edad</td>
    <td>Programa</td>
    <td>Institucion educativa</td>
    <td>Grado</td>
	<td>Regimen</td>
	<td>Aseguradora</td>
    <td>1. Detección de alteraciones del crecimiento y desarrollo < de 10 años</td>
    <td>2. Detección temprana de las alteraciones del joven sano de 10 a 29 años</td>
    <td>3. Detección de las alteraciones del adulto</td>
    <td>4. Atención en planificación familiar a hombres y mujeres</td>
    <td>5. Detección temprana de las alteraciones del embarazo</td>
    <td>6. Detección temprana de las alteraciones del cuello uterino</td>
    <td>7. Atención preventiva en salud bucal</td>
    <td>8. Vacunación</td>
    <td>9. Detección temprana de las alteraciones de la agudeza visual (4-11-16-45-55-65 y mas de 65 años</td>
    <td>10. Detección temprana de las alteraciones de la mama</td>
    <td>11. APS Salud Mental</td>
    <td>12. Adicciones</td>
    <td>13. Sin SGSSS</td>
    <td>14. Roedores</td>
    <td>15. Vectores</td>
    <td>16. Manipulacion de aplimentos</td>
    <td>17. Bioseguridad</td>
	<td>17. Red lactancia Municipal</td>
	<td>19. Programa de enfermedades cronicas (HTA, DM, EPOC, Osteoartulares)</td>
	<td>20. PANI Gestantes</td>
    <td>21. MANA entre 6 meses y < 6 años</td>
	<td>22. Obras públicas</td>
    <td>23. Primaria</td>
    <td>24. Secundaria</td>
    <td>25. Formación para el emprendimiento</td>
    <td>26. Formulación de proyectos productivos</td>
	<td>27. Embarazada menor de 19 años</td>
	<td>28. Asesoria juridica enfoque de género</td>
    <td>29. Comedores</td>
    <td>30. Programa Discapacidad</td>
    <td>31. Programa Adulto mayor</td>
    <td>32. Subsidio adulto mayor</td>
    <td>33. Fauna silvestre</td>
    <td>34. Asesoría y asistencia agropecuaria</td>
    
   </tr>
  <?php do { ?>
    <tr>
 <td>

<a href="javascript:enviar(<?php echo $row_Recordset1['Id']; ?>)"> <?php echo $row_Recordset1['Id']; ?>&nbsp; </a>

 </td> 
      
      
     <td><?php echo $row_Recordset1['Tipo_id']; ?>&nbsp; </td>
      <td><?php echo $row_Recordset1['Identificacion']; ?>&nbsp; </td>
	  <td><?php echo $row_Recordset1['Primer_nombre']; ?>&nbsp; </td>
	  <td><?php echo $row_Recordset1['Segundo_nombre']; ?>&nbsp; </td>
	  <td><?php echo $row_Recordset1['Primer_apellido']; ?>&nbsp; </td>
	  <td><?php echo $row_Recordset1['Segundo_apellido']; ?>&nbsp; </td>
	  <td><?php echo $row_Recordset1['Sexo']; ?>&nbsp; </td>
	  <td><?php echo $row_Recordset1['Fecha_nacimiento']; ?>&nbsp; </td>
	  <td><?php echo $row_Recordset1['Identificacion_cotizante']; ?>&nbsp; </td>
	  <td><?php echo $row_Recordset1['Direccion']; ?>&nbsp; </td>
	  <td><?php echo $row_Recordset1['Telefono']; ?>&nbsp; </td>
	  <td><?php echo $row_Recordset1['Celular']; ?>&nbsp; </td>
	  <td><?php echo $row_Recordset1['Barrio']; ?>&nbsp; </td>
	  
      <td><?php echo $row_Recordset1['Fecha_visita']; ?>&nbsp; </td>
      <td><?php echo $row_Recordset1['Edad']; ?>&nbsp; </td>
      <td><?php echo $row_Recordset1['Programa']; ?>&nbsp; </td>
      <td><?php echo $row_Recordset1['Institucion_educativa']; ?>&nbsp; </td>
      <td><?php echo $row_Recordset1['Grado']; ?>&nbsp; </td>
	  <td><?php echo $row_Recordset1['Regimen']; ?>&nbsp; </td>
	  <td><?php echo $row_Recordset1['Aseguradora']; ?>&nbsp; </td>


      <td><?php echo $row_Recordset1['Crecimiento_desarrollo']; ?>&nbsp; </td>
      <td><?php echo $row_Recordset1['Joven']; ?>&nbsp; </td>
      <td><?php echo $row_Recordset1['Adulto']; ?>&nbsp; </td>
      <td><?php echo $row_Recordset1['Planificacion']; ?>&nbsp; </td>
      <td><?php echo $row_Recordset1['Embarazo']; ?>&nbsp; </td>
      <td><?php echo $row_Recordset1['Cuello_uterino']; ?>&nbsp; </td>
      <td><?php echo $row_Recordset1['Salud_oral']; ?>&nbsp; </td>
      <td><?php echo $row_Recordset1['Vacunacion']; ?>&nbsp; </td>
      <td><?php echo $row_Recordset1['Agudeza_visual']; ?>&nbsp; </td>
      <td><?php echo $row_Recordset1['Alteraciones_mama']; ?>&nbsp; </td>
      <td><?php echo $row_Recordset1['Salud_mental']; ?>&nbsp; </td>
      <td><?php echo $row_Recordset1['Adicciones']; ?>&nbsp; </td>
      <td><?php echo $row_Recordset1['Sin_sgsss']; ?>&nbsp; </td>
      <td><?php echo $row_Recordset1['Roedores']; ?>&nbsp; </td>
      <td><?php echo $row_Recordset1['Vectores']; ?>&nbsp; </td>
      <td><?php echo $row_Recordset1['Manipulacion_alimentos']; ?>&nbsp; </td>
      <td><?php echo $row_Recordset1['Red_lactancia']; ?>&nbsp; </td>
      <td><?php echo $row_Recordset1['Enfermedad_cronica']; ?>&nbsp; </td>
      <td><?php echo $row_Recordset1['Pani_gestantes']; ?>&nbsp; </td>
      <td><?php echo $row_Recordset1['Mana']; ?>&nbsp; </td>
	  <td><?php echo $row_Recordset1['Bioseguridad']; ?>&nbsp; </td>
      
	  <td><?php echo $row_Recordset1['Obras_publicas']; ?>&nbsp; </td>
      <td><?php echo $row_Recordset1['Educacion_primaria']; ?>&nbsp; </td>
      <td><?php echo $row_Recordset1['Educacion_secundaria']; ?>&nbsp; </td>
      <td><?php echo $row_Recordset1['Emprendimiento']; ?>&nbsp; </td>
      <td><?php echo $row_Recordset1['Formulacion_proyecto']; ?>&nbsp; </td>
      <td><?php echo $row_Recordset1['Embarazo_adolescente']; ?>&nbsp; </td>
	  <td><?php echo $row_Recordset1['Asesoria_juridica']; ?>&nbsp; </td>
      <td><?php echo $row_Recordset1['Comedores']; ?>&nbsp; </td>
      <td><?php echo $row_Recordset1['Discapacidad']; ?>&nbsp; </td>
      <td><?php echo $row_Recordset1['Adulto_mayor']; ?>&nbsp; </td>
      <td><?php echo $row_Recordset1['Subsidio_adulto']; ?>&nbsp; </td>
      <td><?php echo $row_Recordset1['fauna_silvestre']; ?>&nbsp; </td>
      <td><?php echo $row_Recordset1['Asesoria_ambiente']; ?>&nbsp; </td>
                                   
                    
                     
      
      
      
    </tr>
    <?php } while ($row_Recordset1 = mysql_fetch_assoc($Recordset1)); ?>
    
    <tr>
    <td><a href="Ingreso_datos_remision.php?vid=<?php echo $_SESSION["Identificacion"]; ?>">Nuevo</a></td>
    <td colspan="39"></td>
    </tr>
    
    
</table>

<input type="hidden" id="recordID" name="recordID" VALUE=<?php echo $row_Recordset1['Identificacion']; ?> >

</form>

<br>
<table border="0">
  <tr>
    <td><?php if ($pageNum_Recordset1 > 0) { // Show if not first page ?>
          <a href="<?php printf("%s?pageNum_Recordset1=%d%s", $currentPage, 0, $queryString_Recordset1); ?>">Primero</a>
          <?php } // Show if not first page ?>
    </td>
    <td><?php if ($pageNum_Recordset1 > 0) { // Show if not first page ?>
          <a href="<?php printf("%s?pageNum_Recordset1=%d%s", $currentPage, max(0, $pageNum_Recordset1 - 1), $queryString_Recordset1); ?>">Anterior</a>
          <?php } // Show if not first page ?>
    </td>
    <td><?php if ($pageNum_Recordset1 < $totalPages_Recordset1) { // Show if not last page ?>
          <a href="<?php printf("%s?pageNum_Recordset1=%d%s", $currentPage, min($totalPages_Recordset1, $pageNum_Recordset1 + 1), $queryString_Recordset1); ?>">Siguiente</a>
          <?php } // Show if not last page ?>
    </td>
    <td><?php if ($pageNum_Recordset1 < $totalPages_Recordset1) { // Show if not last page ?>
          <a href="<?php printf("%s?pageNum_Recordset1=%d%s", $currentPage, $totalPages_Recordset1, $queryString_Recordset1); ?>">Último</a>
          <?php } // Show if not last page ?>
    </td>
  </tr>
</table>
Registros <?php echo ($startRow_Recordset1 + 1) ?> a <?php echo min($startRow_Recordset1 + $maxRows_Recordset1, $totalRows_Recordset1) ?> de <?php echo $totalRows_Recordset1 ?>
<?php require_once('Connections/remision.php'); ?>
<?php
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

$currentPage = $_SERVER["PHP_SELF"];

$maxRows_Recordset1 = 10;
$pageNum_Recordset1 = 0;
if (isset($_GET['pageNum_Recordset1'])) {
  $pageNum_Recordset1 = $_GET['pageNum_Recordset1'];
}
$startRow_Recordset1 = $pageNum_Recordset1 * $maxRows_Recordset1;

mysql_select_db($database_remision, $remision);
$query_Recordset1 = "SELECT * FROM tbl_remision where Identificacion='".$_SESSION['Identificacion']."'";
$query_limit_Recordset1 = sprintf("%s LIMIT %d, %d", $query_Recordset1, $startRow_Recordset1, $maxRows_Recordset1);
$Recordset1 = mysql_query($query_limit_Recordset1, $remision) or die(mysql_error());
$row_Recordset1 = mysql_fetch_assoc($Recordset1);

if (isset($_GET['totalRows_Recordset1'])) {
  $totalRows_Recordset1 = $_GET['totalRows_Recordset1'];
} else {
  $all_Recordset1 = mysql_query($query_Recordset1);
  $totalRows_Recordset1 = mysql_num_rows($all_Recordset1);
}
$totalPages_Recordset1 = ceil($totalRows_Recordset1/$maxRows_Recordset1)-1;

$queryString_Recordset1 = "";
if (!empty($_SERVER['QUERY_STRING'])) {
  $params = explode("&", $_SERVER['QUERY_STRING']);
  $newParams = array();
  foreach ($params as $param) {
    if (stristr($param, "pageNum_Recordset1") == false && 
        stristr($param, "totalRows_Recordset1") == false) {
      array_push($newParams, $param);
    }
  }
  if (count($newParams) != 0) {
    $queryString_Recordset1 = "&" . htmlentities(implode("&", $newParams));
  }
}
$queryString_Recordset1 = sprintf("&totalRows_Recordset1=%d%s", $totalRows_Recordset1, $queryString_Recordset1);

mysql_free_result($Recordset1);
?>
 <p><a href="Principal.php">principal</a></p>
 






