<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<?php 
session_start();


require_once('Connections/agenda.php');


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


mysql_select_db($database_agenda, $agenda);

if ((isset($_POST["MM_insert"])) && ($_POST["MM_insert"] == "form1")) 
{

//$sSQL="Update Clientes Set telefono='$telefono' Where nombre='$nombre'";

//   UPDATE `vacunacion` SET `id`=[value-1],`Tipo_identificacion`=[value-2],`Identificacion`=[value-3],`Municipio_nacimiento`=[value-4],`Institucion_parto`=[value-5],`Fecha_nacimiento`=[value-6],`Sexo`=[value-7],`Nombre1`=[value-8],`Nombre2`=[value-9],`Apellido1`=[value-10],`Apellido2`=[value-11],`Regimen`=[value-12],`Aseguradora`=[value-13],`Area`=[value-14],`Barrio`=[value-15],`Direccion`=[value-16],`Telefono`=[value-17],`Tipo_id_madre`=[value-18],`Identificacion_madre`=[value-19],`Nombre1_madre`=[value-20],`Nombre2_madre`=[value-21],`Apellido1_madre`=[value-22],`Apellido2_madre`=[value-23],`Mes_nacimiento`=[value-24],`POLIO_1`=[value-25],`PENTA_1`=[value-26],`ROTA_1`=[value-27],`NEUM_1`=[value-28],`NOVEDAD_2meses`=[value-29],`POLIO_2`=[value-30],`PENTA_2`=[value-31],`ROTA_2`=[value-32],`NEUM_2`=[value-33],`NOVEDAD_4meses`=[value-34],`POLIO_3`=[value-35],`PENTA_3`=[value-36],`NOVEDAD_6meses`=[value-37],`SRP`=[value-38],`HEP_A`=[value-39],`FIEBRE_A`=[value-40],`NEUMO_R1`=[value-41],`INFLUENZA_1`=[value-42],`INFLUENZA_2`=[value-43],`NOVEDAD_AÑO`=[value-44],`NOVEDAD_GENERAL`=[value-45],`Usuario`=[value-46] WHERE 1


Campos que se deben actualizar
 <td><?php echo $row_Recordset1['POLIO_1']; ?>&nbsp; </td>
      <td><?php echo $row_Recordset1['PENTA_1']; ?>&nbsp; </td>
      <td><?php echo $row_Recordset1['ROTA_1']; ?>&nbsp; </td>
      <td><?php echo $row_Recordset1['NEUM_1']; ?>&nbsp; </td>
      <td><?php echo $row_Recordset1['NOVEDAD_2meses']; ?>&nbsp; </td>
      <td><?php echo $row_Recordset1['POLIO_2']; ?>&nbsp; </td>
      <td><?php echo $row_Recordset1['PENTA_2']; ?>&nbsp; </td>
      <td><?php echo $row_Recordset1['ROTA_2']; ?>&nbsp; </td>
      <td><?php echo $row_Recordset1['NEUM_2']; ?>&nbsp; </td>
      <td><?php echo $row_Recordset1['NOVEDAD_4meses']; ?>&nbsp; </td>
      <td><?php echo $row_Recordset1['POLIO_3']; ?>&nbsp; </td>
      <td><?php echo $row_Recordset1['PENTA_3']; ?>&nbsp; </td>
      <td><?php echo $row_Recordset1['NOVEDAD_6meses']; ?>&nbsp; </td>
      <td><?php echo $row_Recordset1['SRP']; ?>&nbsp; </td>
      <td><?php echo $row_Recordset1['HEP_A']; ?>&nbsp; </td>
      <td><?php echo $row_Recordset1['FIEBRE_A']; ?>&nbsp; </td>
      <td><?php echo $row_Recordset1['NEUMO_R1']; ?>&nbsp; </td>
	  <td><?php echo $row_Recordset1['INFLUENZA_1']; ?>&nbsp; </td>
	  <td><?php echo $row_Recordset1['INFLUENZA_2']; ?>&nbsp; </td>
	  <td><?php echo $row_Recordset1['NOVEDAD_AÑO']; ?>&nbsp; </td>
	  <td><?php echo $row_Recordset1['NOVEDAD_GENERAL']; ?>&nbsp; </td>


  $insertSQL = sprintf("INSERT INTO datos (Barrido_faseII, Ips_vacunadora, Institucion_educativa, Tipo_id_madre, Identificacion_madre, Apellido1_madre, Apellido2_madre, Nombre1_madre, Nombre2_madre, Tipo_identificacion, Identificacion, Fecha_nacimiento, Edad, Apellido1, Apellido2, Nombre1, Nombre2, Municipio_residencia, Regimen, Aseguradora, Direccion, Telefono, Dosis, Fecha_aplicacion, Fecha_registro, Usuario) VALUES (%s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s)",
                       GetSQLValueString($_POST['Barrido_faseII'], "text"),
                       GetSQLValueString($_POST['Ips_vacunadora'], "text"),
                       GetSQLValueString($_POST['Institucion_educativa'], "text"),
                       GetSQLValueString($_POST['Tipo_id_madre'], "text"),
                       GetSQLValueString($_POST['Identificacion_madre'], "text"),
                       GetSQLValueString($_POST['Apellido1_madre'], "text"),
                       GetSQLValueString($_POST['Apellido2_madre'], "text"),
                       GetSQLValueString($_POST['Nombre1_madre'], "text"),
                       GetSQLValueString($_POST['Nombre2_madre'], "text"),
                       GetSQLValueString($_POST['Tipo_identificacion'], "text"),
                       GetSQLValueString($_POST['Identificacion'], "text"),
                       GetSQLValueString($_POST['Fecha_nacimiento'], "date"),
                       GetSQLValueString($_POST['Edad'], "int"),
                       GetSQLValueString($_POST['Apellido1'], "text"),
                       GetSQLValueString($_POST['Apellido2'], "text"),
                       GetSQLValueString($_POST['Nombre1'], "text"),
                       GetSQLValueString($_POST['Nombre2'], "text"),
                       GetSQLValueString($_POST['Municipio_residencia'], "text"),
                       GetSQLValueString($_POST['Regimen'], "text"),
                       GetSQLValueString($_POST['Aseguradora'], "text"),
                       GetSQLValueString($_POST['Direccion'], "text"),
                       GetSQLValueString($_POST['Telefono'], "int"),
                       GetSQLValueString($_POST['Dosis'], "int"),
                       GetSQLValueString($_POST['Fecha_aplicacion'], "date"),
                       GetSQLValueString($_POST['Fecha_registro'], "text"),
                       GetSQLValueString($_POST['Usuario'], "text"));
					   
//echo "insertSQL:".$insertSQL;

 
}
$Result1 = mysql_query($insertSQL, $agenda) or die(mysql_error());

 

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
<p><a href="Nuevo.php" target="_parent">Ingresar otro registro</a></p>
<p><a href="Principal.php" target="_parent">Principal</a></p>

</body>
</html>
