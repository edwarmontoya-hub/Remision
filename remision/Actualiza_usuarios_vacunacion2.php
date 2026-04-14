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
$maxRows_Recordset1 = 10000;
$pageNum_Recordset1 = 0;
if (isset($_GET['pageNum_Recordset1'])) {
  $pageNum_Recordset1 = $_GET['pageNum_Recordset1'];
}
$startRow_Recordset1 = $pageNum_Recordset1 * $maxRows_Recordset1;
mysql_select_db($database_remision, $remision);
$query_Recordset1 = "SELECT * FROM tbl_vacunacion where Identificacion='".$_SESSION['Identificacion']."'";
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
<style type="text/css"> #header { position: fixed; background-color: #ffff00; height: 100px; } #container { margin-top: 100px; } </style> 
</head>
<body>
<!-- 
Es para hacer la tabla con desplegables para arriba y los lados  -->
 <div align="center" id="tabla" style="width:90%; height:400; position:static; overflow:auto">  
<form id="forma1" name="forma1" method="POST" action="Actualiza_vacunacionc.php">
<table border="1" align="center">
  <tr>
   <td>Id</td>
    <td>Tipo identificación</td>
    <td>Identificacion</td>
    <td>Fecha de vacunación</td>
    <td>Edad</td>
    <td>Institucion aplicadora</td>
    <td>Etapa</td>
    <td>Laboratorio</td>
    <td>Dosis</td>
    <td>Lote de la vacuna</td>
    <td>Tipo de Jeringa</td>
    <td>Lote de Jeringa</td>
    <td>Tipo de carné</td>
    <td>Esquema completo?</td>
    <td>Causa de no aplicación de la vacuna</td>
    <td>Sintomas reportados</td>
    <td>Nombres y Apellidos del vacunador</td>
    <td>Fecha de la próxima vacuna</td>
    <td>Observacion</td>
<!--    <td>Aseguradora</td> -->
    <td>Asisitió?</td>
   </tr>
  <?php do { ?>
    <tr>
 <td>

<a href="javascript:enviar(<?php echo $row_Recordset1['Id']; ?>)"> <?php echo $row_Recordset1['Id']; ?>&nbsp; </a>
 </td> 
     <td><?php echo $row_Recordset1['Tipo_id']; ?>&nbsp; </td>
      <td><?php echo $row_Recordset1['Identificacion']; ?>&nbsp; </td>
	  <td><?php echo $row_Recordset1['Fecha_vacuna']; ?>&nbsp; </td>
	  <td><?php echo $row_Recordset1['Edad']; ?>&nbsp; </td>
      <td><?php echo $row_Recordset1['Institucion_aplicacion']; ?>&nbsp; </td>
      <td><?php echo $row_Recordset1['Etapa']; ?>&nbsp; </td>
	  <td><?php echo $row_Recordset1['Laboratorio']; ?>&nbsp; </td>
	  <td><?php echo $row_Recordset1['Dosis']; ?>&nbsp; </td>
      <td><?php echo $row_Recordset1['Lote_vac']; ?>&nbsp; </td>
      <td><?php echo $row_Recordset1['Jeringa']; ?>&nbsp; </td>
      <td><?php echo $row_Recordset1['Lote_jer']; ?>&nbsp; </td>
      <td><?php echo $row_Recordset1['Tipo_carne']; ?>&nbsp; </td>
      <td><?php echo $row_Recordset1['Esquema_comp']; ?>&nbsp; </td>
      <td><?php echo $row_Recordset1['Causa_no_apl']; ?>&nbsp; </td>
      <td><?php echo $row_Recordset1['Sintomas_reportados']; ?>&nbsp; </td>
      <td><?php echo $row_Recordset1['Nom_ape_vacunador']; ?>&nbsp; </td>
      <td><?php echo $row_Recordset1['Fecha_proxima_vac']; ?>&nbsp; </td>
	  <td><?php echo $row_Recordset1['Observacion']; ?>&nbsp; </td>
<!--	  <td><?php echo $row_Recordset1['Aseguradora']; ?>&nbsp; </td> -->
	  <td><?php echo $row_Recordset1['Asistio']; ?>&nbsp; </td>
    </tr>
    <?php } while ($row_Recordset1 = mysql_fetch_assoc($Recordset1)); ?>
    <tr>
    <td><a href="Ingreso_datos_vacunacion.php?vid=<?php echo $_SESSION["Identificacion"]; ?>">Nuevo</a></td>
    <td colspan="39"></td>
    </tr>
    
    
</table>
<!-- cierra DIV -->
</div>   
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
$query_Recordset1 = "SELECT * FROM tbl_vacunacion where Identificacion='".$_SESSION['Identificacion']."'";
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
