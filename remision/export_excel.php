<?php
$fecha=date('d_m_y');
require_once("Class.php");
header("content-type: application/vnd.ms-excel");
header("content-disposition: attachment; filename = reporte_$fecha.xls");

$alumnos= new agenda();
$reg_alumnos = $alumnos-> listarTodos();

?>

<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>INGRESO vph</title>
</head>
<body>
Desde: <?php echo $_SESSION['vdesde']; ?>
<p>
Hasta: <?php echo $_SESSION['vhasta']; ?>


<table border="1">
<thead>


<tr>
	<th width="20"> id</th>
    <th width="150">Barrido faseII</th>
    <th width="150">Ips vacunadora</th>
    <th width="150">Tipo identificaci&oacute;n de la madre</th>
    <th width="150">N&uacute;mero de identificacion de la madre</th>
    <th width="150">Primer apellido de la madre</th>
    <th width="150">Segundo apellido de la madre</th>
    <th width="150">Primer nombre de la madre</th>
    <th width="150">Segundo nombre de la madre</th>
    <th width="150">Instituci&oacute;n educativa</th>
    <th width="20">Tipo identificaci&oacute;n</th>
    <th width="100">Identificaci&oacute;n</th>
    <th width="50">Fecha nacimiento</th>
    <th width="20">Edad</th>
    <th width="100">Primer apellido</th>
    <th width="100">Segundo Apellido</th>
    <th width="100">Primer Nombre</th>
    <th width="100">Segundo Nombre</th>
    <th width="100">Municipio residencia</th>
    <th width="100">R&eacute;gimen</th>
    <th width="100">Aseguradora</th>
    <th width="100">Direcci&oacute;n</th>
    <th width="100">Tel&eacute;fono</th>
    <th width="20">Dosis</th>
    <th width="100">Fecha aplicaci&oacute;n</th>
    <th width="100">Fecha registro</th>
    <th width="100">Usuario</th>
  </tr>
  </thead>
  <tfoot>
  </tfoot>
 <tbody>
 
 <?php
  if(isset ($reg_alumnos))
  {
  for ($i = 0; $i < count ($reg_alumnos); $i++ )
   {
  ?>
  
<tr>
	<th> <?php echo $reg_alumnos[$i] ["id"]; ?></th>
    <td> <?php echo $reg_alumnos[$i] ["Barrido_faseII"]; ?></td>
    <td> <?php echo $reg_alumnos[$i] ["Ips_vacunadora"]; ?></td>
    <td> <?php echo $reg_alumnos[$i] ["Tipo_id_madre"]; ?></td>
    <td> <?php echo $reg_alumnos[$i] ["Identificacion_madre"]; ?></td>
    <td> <?php echo $reg_alumnos[$i] ["Apellido1_madre"]; ?></td>
    <td> <?php echo $reg_alumnos[$i] ["Apellido2_madre"]; ?></td>
    <td> <?php echo $reg_alumnos[$i] ["Nombre1_madre"]; ?></td>
    <td> <?php echo $reg_alumnos[$i] ["Nombre2_madre"]; ?></td>
    <td> <?php echo $reg_alumnos[$i] ["Institucion_educativa"]; ?></td>
    <td> <?php echo $reg_alumnos[$i] ["Tipo_identificacion"]; ?></td>
    <td> <?php echo $reg_alumnos[$i] ["Identificacion"]; ?></td>
    <td> <?php echo $reg_alumnos[$i] ["Fecha_nacimiento"]; ?></td>
    <td> <?php echo $reg_alumnos[$i] ["Edad"]; ?></td>
    <td> <?php echo $reg_alumnos[$i] ["Apellido1"]; ?></td>
    <td> <?php echo $reg_alumnos[$i] ["Apellido2"]; ?></td>
    <td> <?php echo $reg_alumnos[$i] ["Nombre1"]; ?></td>
    <td> <?php echo $reg_alumnos[$i] ["Nombre2"]; ?></td>
    <td> <?php echo $reg_alumnos[$i] ["Municipio_residencia"]; ?></td>
    <td> <?php echo $reg_alumnos[$i] ["Regimen"]; ?></td>
       <td> <?php echo $reg_alumnos[$i] ["Aseguradora"]; ?></td>
        <td> <?php echo $reg_alumnos[$i] ["Direccion"]; ?></td>
        <td> <?php echo $reg_alumnos[$i] ["Telefono"]; ?></td>
        <td> <?php echo $reg_alumnos[$i] ["Dosis"]; ?></td>
        <td> <?php echo $reg_alumnos[$i] ["Fecha_aplicacion"]; ?></td>
        <td> <?php echo $reg_alumnos[$i] ["Fecha_registro"]; ?></td>
        <td> <?php echo $reg_alumnos[$i] ["Usuario"]; ?></td>
  
  <?php
  }
  }
  ?>
  </tbody>
  </table>
   
  </body>
  