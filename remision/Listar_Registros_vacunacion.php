<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>USUARIOS</title>

<?php 
session_start();


require_once('Connections/agenda.php');

mysql_select_db($database_agenda, $agenda);

echo "USUARIO:".$_SESSION['vusuario'];


//echo "Mes seleccionado:".$_POST['cbo_mes'];


if (!Empty($_POST['cbo_mes'])) $_SESSION["mes"] = $_POST['cbo_mes'];

ECHO "<br> MES DE NACIMIENTO:".$_SESSION["mes"]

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

mysql_select_db($database_agenda, $agenda);
$query_Recordset1 = "SELECT * FROM vacunacion where Usuario='".$_SESSION["vusuario"]."' AND Mes_nacimiento='".$_SESSION['mes']."'";
$query_limit_Recordset1 = sprintf("%s LIMIT %d, %d", $query_Recordset1, $startRow_Recordset1, $maxRows_Recordset1);
$Recordset1 = mysql_query($query_limit_Recordset1, $agenda) or die(mysql_error());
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
<form id="forma1" name="forma1" method="POST" action="Actualiza_vacunacion.php">
<table border="1" align="center">
  <tr>
    <td>id</td>
    <td>Tipo Identificacion</td>
    <td>Identificacion</td>
    <td>Municipio Nacimiento</td>
    <td>Institucion atención del parto</td>
    <td>Fecha de nacimiento</td>
    <td>Sexo</td>
    <td>Primer nombre</td>
    <td>Segundo nombre</td>
    <td>Primer apellido</td>
    <td>Segundo apellido</td>
    <td>Regimem</td>
    <td>Aseguradora</td>
    <td>Área</td>
    <td>Barrio</td>
    <td>Dirección</td>
    <td>Telefono</td>
    <td>Tipo identificación Madre</td>
    <td>Identificacion Madre</td>
    <td>Primer nombre Madre</td>
    <td>Segundo nombre Madre</td>
    <td>Primer apellido Madre</td>
    <td>Segundo apellido Madre</td>
    <td>Mes del nacimiento</td>
	<td>POLIO 1</td>
	<td>PENTA 1</td>
	<td>ROTA 1</td>
	<td>NEUM 1</td>
	<td>Novedad vacunacion de los 2 meses</td>
	<td>POLIO 2</td>
	<td>PENTA 2</td>
	<td>ROTA 2</td>
	<td>NEUM 2</td>
	<td>Novedad 4 meses</td>
	<td>POLIO 3</td>
	<td>PENTA 3</td>
	<td>Novedad 6 meses</td>
	<td>SRP</td>
	<td>HEP A</td>
	<td>FIEBRE AMARILLA</td>
	<td>NEUMO R1</td>
	<td>INFLUENZA 1</td>
	<td>INFLUENZA 2</td>
	<td>Novedad año</td>
	<td>Novedad General</td>
	<td>Usuario</td>
   </tr>
  <?php do { ?>
    <tr>
 <td>

<a href="javascript:enviar(<?php echo $row_Recordset1['id']; ?>)"> <?php echo $row_Recordset1['id']; ?>&nbsp; </a>

 </td> 
      
      <td><?php echo $row_Recordset1['Tipo_identificacion']; ?></td>
      <td><?php echo $row_Recordset1['Identificacion']; ?></td>
      <td><?php echo $row_Recordset1['Municipio_nacimiento']; ?></td>
      <td><?php echo $row_Recordset1['Institucion_parto']; ?></td>
      <td><?php echo $row_Recordset1['Fecha_nacimiento']; ?></td>
      <td><?php echo $row_Recordset1['Sexo']; ?></td>
      <td><?php echo $row_Recordset1['Nombre1']; ?></td>
      <td><?php echo $row_Recordset1['Nombre2']; ?></td>
      <td><?php echo $row_Recordset1['Apellido1']; ?></td>
      <td><?php echo $row_Recordset1['Apellido2']; ?></td>
      <td><?php echo $row_Recordset1['Regimen']; ?></td>
      <td><?php echo $row_Recordset1['Aseguradora']; ?></td>
      <td><?php echo $row_Recordset1['Area']; ?></td>
      <td><?php echo $row_Recordset1['Barrio']; ?></td>
      <td><?php echo $row_Recordset1['Direccion']; ?></td>
      <td><?php echo $row_Recordset1['Telefono']; ?></td>
      <td><?php echo $row_Recordset1['Tipo_id_madre']; ?></td>
      <td><?php echo $row_Recordset1['Identificacion_madre']; ?></td>
      <td><?php echo $row_Recordset1['Nombre1_madre']; ?></td>
      <td><?php echo $row_Recordset1['Nombre2_madre']; ?></td>
      <td><?php echo $row_Recordset1['Apellido1_madre']; ?></td>
      <td><?php echo $row_Recordset1['Apellido2_madre']; ?></td>
      <td><?php echo $row_Recordset1['Mes_nacimiento']; ?></td>
      <td><?php echo $row_Recordset1['POLIO_1']; ?></td>
      <td><?php echo $row_Recordset1['PENTA_1']; ?></td>
      <td><?php echo $row_Recordset1['ROTA_1']; ?></td>
      <td><?php echo $row_Recordset1['NEUM_1']; ?></td>
      <td><?php echo $row_Recordset1['NOVEDAD_2meses']; ?></td>
      <td><?php echo $row_Recordset1['POLIO_2']; ?></td>
      <td><?php echo $row_Recordset1['PENTA_2']; ?></td>
      <td><?php echo $row_Recordset1['ROTA_2']; ?></td>
      <td><?php echo $row_Recordset1['NEUM_2']; ?></td>
      <td><?php echo $row_Recordset1['NOVEDAD_4meses']; ?></td>
      <td><?php echo $row_Recordset1['POLIO_3']; ?></td>
      <td><?php echo $row_Recordset1['PENTA_3']; ?></td>
      <td><?php echo $row_Recordset1['NOVEDAD_6meses']; ?></td>
      <td><?php echo $row_Recordset1['SRP']; ?></td>
      <td><?php echo $row_Recordset1['HEP_A']; ?></td>
      <td><?php echo $row_Recordset1['FIEBRE_A']; ?></td>
      <td><?php echo $row_Recordset1['NEUMO_R1']; ?></td>
	  <td><?php echo $row_Recordset1['INFLUENZA_1']; ?></td>
	  <td><?php echo $row_Recordset1['INFLUENZA_2']; ?></td>
	  <td><?php echo $row_Recordset1['NOVEDAD_AÑO']; ?></td>
	  <td><?php echo $row_Recordset1['NOVEDAD_GENERAL']; ?></td>
	  <td><?php echo $row_Recordset1['Usuario']; ?></td>

                               
                        
                     
      
      
      
    </tr>
    <?php } while ($row_Recordset1 = mysql_fetch_assoc($Recordset1)); ?>
</table>

<input type="hidden" id="recordID" name="recordID" VALUE=<?php echo $row_Recordset1['id']; ?> >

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
<?php require_once('Connections/agenda.php'); ?>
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

mysql_select_db($database_agenda, $agenda);
$query_Recordset1 = "SELECT * FROM vacunacion where Usuario='".$_SESSION["vusuario"]."'";
$query_limit_Recordset1 = sprintf("%s LIMIT %d, %d", $query_Recordset1, $startRow_Recordset1, $maxRows_Recordset1);
$Recordset1 = mysql_query($query_limit_Recordset1, $agenda) or die(mysql_error());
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