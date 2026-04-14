<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<?php 
session_start();


require_once('Connections/remision.php');

mysqli_select_db($remision, $database_remision);



$insertSQL = "INSERT INTO tbl_usuario (Tipo_id, Identificacion, Primer_nombre, Segundo_nombre, Primer_apellido, Segundo_apellido, Sexo, Fecha_nacimiento, Identificacion_cotizante, Direccion, Telefono, Celular, Barrio) values 
								 

  
												('".$_POST['Tipo_id']."',
												'".$_POST['Identificacion']."',
												'".$_POST['Primer_nombre']."',
												'".$_POST['Segundo_nombre']."',
												'".$_POST['Primer_apellido']."',
												'".$_POST['Segundo_apellido']."',
												'".$_POST['Sexo']."',
												'".$_POST['Fecha_nacimiento']."',
												'".$_POST['Identificacion_cotizante']."',
												'".$_POST['Direccion']."',
												'".$_POST['Telefono']."',
												'".$_POST['Celular']."',
												'".$_POST['Barrio']."')";
  
  
  
//echo "insertSQL:".$insertSQL;


$Result1 = mysqli_query($remision, $insertSQL) or die(mysql_error());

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
