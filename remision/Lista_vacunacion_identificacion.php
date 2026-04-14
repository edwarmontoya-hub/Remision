<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>USUARIOS</title>
<?php 
session_start();
require_once('Connections/remision.php');

mysql_select_db($database_remision, $remision);
echo "USUARIO:".$_SESSION['vusuario'];
//echo "Mes seleccionado:".$_POST['cbo_mes'];
if (!Empty($_POST['Identificacion'])) $_SESSION["Identificacion"] = $_POST['Identificacion'];
//ECHO "<br> NUMERO DE IDENTIFICACION:".$_SESSION['Identificacion'];
ECHO "<br> NUMERO DE IDENTIFICACION:".$_POST['Identificacion'];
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
//$query_Recordset1 = "SELECT * FROM tbl_vacunacion where Identificacion='".$_SESSION['Identificacion']."'";
//$query_Recordset1 = "SELECT * FROM tbl_vacunacion where Aseguradora='".$_SESSION['vusuario']."'";
//$query_Recordset1 = "SELECT * FROM tbl_vacunacion where Aseguradora='".$_SESSION['vusuario']."';
$query_Recordset1 = "SELECT * FROM tbl_vacunacion as a, tbl_usuario_vacunacion as b 
where a.Aseguradora='".$_SESSION['vusuario']."' and a.Identificacion = b.Identificacion and a.Identificacion = '".$_SESSION['Identificacion']."' and 
(b.`Municipio_res` = 'ENVIGADO')";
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
<form id="forma1" name="forma1" method="POST" action="Actualiza_vacunacion_eps.php">
<table border="1" align="center">
  <tr>
   <td>Id</td>
    <td>Tipo identificación</td>
    <td>Identificacion</td>
	<td>Fecha_nacimiento</td>
	<td>Sexo</td>
	<td>Primer nombre</td>
	<td>Segundo nombre</td>
	<td>Primer apellido</td>
	<td>Segundo apellido</td>
	<td>Régimen</td>
	<td>Entidad Aseguradora</td>
	<td>Etnia</td>
	<td>Departamento de nacimiento</td>
	<td>Municipio de nacimiento</td>
	<td>Departamento de residencia</td>
	<td>Municipio de Residencia</td>
	<td>Area de residencia</td>
	<td>Barrio</td>
	<td>Dirección</td>
	<td>Teléfono</td>
	<td>Celular</td>
	<td>Teléfono 2</td>
    <td>Con_desplaz</td>
    <td>Con_discap</td>
    <td>Estudia</td>
    <td>Escolaridad</td>
    <td>Correo</td>   
	<td>Fecha de la vacuna</td>
    <td>Edad</td>
    <td>Asisitió?</td>
    <td>Institución aplicacion</td>
    <td>Usuario institución</td>
    <td>Etapa</td>
    <td>Laboratorio</td>
    <td>Dosis</td>
    <td>Lote vacuna</td>
    <td>Jeringa</td>
    <td>Lote Jeringa</td>
    <td>Tipo de carné</td>
    <td>Esquema completo</td>
    <td>Causa de no aplicación vacuna</td>
    <td>Sintomas reportados</td>
    <td>Nombres y apellidos de vacunador</td>
    <td>Fecha de próxima vacuna</td>
    <td>Observacion</td>
   </tr>
  <?php do { ?>
    <tr>
 <td>
<a href="javascript:enviar(<?php echo $row_Recordset1['Id']; ?>)"> <?php echo $row_Recordset1['Id']; ?>&nbsp; </a>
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
	 <td><?php echo $row_Recordset1['Fecha_vacuna']; ?></td>
	 <td><?php echo $row_Recordset1['Edad']; ?></td>
     <td><?php echo $row_Recordset1['Asistio']; ?></td>
     <td><?php echo $row_Recordset1['Institucion_aplicacion']; ?></td>
     <td><?php echo $row_Recordset1['Aseguradora']; ?></td>
	 <td><?php echo $row_Recordset1['Etapa']; ?></td>
	 <td><?php echo $row_Recordset1['Laboratorio']; ?></td>
	 <td><?php echo $row_Recordset1['Dosis']; ?></td>
     <td><?php echo $row_Recordset1['Lote_vac']; ?></td>
<td><?php echo $row_Recordset1['Jeringa']; ?></td>
     <td><?php echo $row_Recordset1['Lote_jer']; ?></td>
<td><?php echo $row_Recordset1['Tipo_carne']; ?></td>
     <td><?php echo $row_Recordset1['Esquema_comp']; ?></td>
     <td><?php echo $row_Recordset1['Causa_no_apl']; ?></td>
     <td><?php echo $row_Recordset1['Sintomas_reportados']; ?></td>
     <td><?php echo $row_Recordset1['Nom_ape_vacunador']; ?></td>
     <td><?php echo $row_Recordset1['Fecha_proxima_vac']; ?></td>
     <td><?php echo $row_Recordset1['Observacion']; ?></td>
    </tr>
    <?php } while ($row_Recordset1 = mysql_fetch_assoc($Recordset1)); ?>
    <!--<tr>
    <td><a href="Ingreso_datos_vacunacion.php?vid=<?php echo $_SESSION["Identificacion"]; ?>">Nuevo</a></td>
    <td colspan="39"></td>
    </tr>
    -->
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
//$query_Recordset1 = "SELECT * FROM tbl_vacunacion where Identificacion='".$_SESSION['Identificacion']."'";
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
