<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>USUARIOS</title>
<?php 
session_start();
require_once('Connections/remision.php');
mysql_select_db($database_remision, $remision);
echo "USUARIO:".$_SESSION['vusuario'];
//echo "Mes seleccionado:".$_POST['cbo_mes'];
if (!Empty($_POST['Identificacion'])) $_SESSION["Identificacion"] = $_POST['Identificacion'];
ECHO "<br> NUMERO DE IDENTIFICACION:".$_SESSION["Identificacion"]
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
$query_Recordset1 = "SELECT * FROM tbl_usuario_vacunacion where Identificacion='".$_SESSION['Identificacion']."'";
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
<form id="forma1" name="forma1" method="POST" action="Actualiza_usuarios_vacunacion.php">
<table border="1" align="center">
  <tr>
   <td>Identificacion</td>
    <td>Tipo_id</td>
    <td>Identificacion</td>
    <td>Fecha_nacimiento</td>
    <td>Sexo</td>
    <td>Primer_nombre</td>
    <td>Segundo_nombre</td>
    <td>Primer_apellido</td>
    <td>Segundo_apellido</td>
    <td>Regimen</td>
    <td>Aseguradora</td>
    <td>Etnia</td>
    <td>Departamento_nac</td>
    <td>Municipio_nac</td>
    <td>Departamento_res</td>
    <td>Municipio_res</td>
    <td>Area_res</td>
    <td>Barrio</td>
    <td>Direccion</td>
    <td>Telefono</td>
    <td>Celular</td>
    <td>Telefono2</td>
    <td>Con_desplaz</td>
    <td>Con_discap</td>
    <td>Estudia</td>
    <td>Escolaridad</td>
    <td>Correo</td>   
   </tr>
  <?php do { ?>
    <tr>
 <td>
<a href="javascript:enviar(<?php echo $row_Recordset1['Identificacion']; ?>)"> <?php echo $row_Recordset1['Identificacion']; ?>&nbsp; </a>
</td> 
      <td><?php echo $row_Recordset1['Tipo_id']; ?></td>
      <td><?php echo $row_Recordset1['Identificacion']; ?></td>
      <td><?php echo $row_Recordset1['Fecha_nacimiento']; ?></td>
      <td><?php echo $row_Recordset1['Sexo']; ?></td>
      <td><?php echo $row_Recordset1['Primer_nombre']; ?></td>
      <td><?php echo $row_Recordset1['Segundo_nombre']; ?></td>
      <td><?php echo $row_Recordset1['Primer_apellido']; ?></td>
      <td><?php echo $row_Recordset1['Segundo_apellido']; ?></td>
      <td><?php echo $row_Recordset1['Regimen']; ?></td>
      <td><?php echo $row_Recordset1['E_Aseguradora']; ?></td>
      <td><?php echo $row_Recordset1['Etnia']; ?></td>
      <td><?php echo $row_Recordset1['Departamento_nac']; ?></td>
      <td><?php echo $row_Recordset1['Municipio_nac']; ?></td>
      <td><?php echo $row_Recordset1['Departamento_res']; ?></td>
      <td><?php echo $row_Recordset1['Municipio_res']; ?></td>
      <td><?php echo $row_Recordset1['Area_res']; ?></td>
      <td><?php echo $row_Recordset1['Barrio']; ?></td>
      <td><?php echo $row_Recordset1['Direccion']; ?></td>
      <td><?php echo $row_Recordset1['Telefono']; ?></td>
      <td><?php echo $row_Recordset1['Celular']; ?></td>
      <td><?php echo $row_Recordset1['Telefono2']; ?></td>
      <td><?php echo $row_Recordset1['Con_desplaz']; ?></td>
      <td><?php echo $row_Recordset1['Con_discap']; ?></td>
      <td><?php echo $row_Recordset1['Estudia']; ?></td>
      <td><?php echo $row_Recordset1['Escolaridad']; ?></td>
      <td><?php echo $row_Recordset1['Correo']; ?></td>
    </tr>
    <?php } while ($row_Recordset1 = mysql_fetch_assoc($Recordset1)); ?>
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
$query_Recordset1 = "SELECT * FROM tbl_usuario_vacunacion where Identificacion='".$_SESSION['Identificacion']."'";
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
 <p><a href="Ingreso_usuario_vacunacion.php">Ingresar Usuario</a></p>
 <a href="Ingresar_vacunacion.php" target="_parent">Ingresar Remisiones</a></p>
