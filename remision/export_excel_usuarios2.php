<?php
$fecha=date('d_m_y');
require_once("Class_usuarios2.php");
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
Aseguradora: <?php echo $_SESSION['vusuario']; ?>

<table border="1">
<thead>




<tr>

   
   <th width="150">Tipo Identificacion</th>
   <th width="150">Identificacion</th>
   <th width="150">Primer Nombre</th>
   <th width="150">Segundo Nombre</th>
   <th width="150">Primer Apellido</th>
   <th width="150">Segundo Apellido</th>
   <th width="150">Sexo</th>
   <th width="150">Fecha nacimiento</th>
   <th width="150">Identificacion cotizante</th>
   <th width="150">Direccion</th>
   <th width="150">Telefono</th>
   <th width="150">Celular</th>
   <th width="150">Barrio</th>
  

   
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
	<th> <?php echo $reg_alumnos[$i] ["Tipo_id"]; ?></th>
   	<td> <?php echo $reg_alumnos[$i] ["Identificacion"]; ?></td>
 	 <td> <?php echo $reg_alumnos[$i] ["Primer_nombre"]; ?></td>
 	<td> <?php echo $reg_alumnos[$i] ["Segundo_nombre"]; ?></td>
	<td> <?php echo $reg_alumnos[$i] ["Primer_apellido"]; ?></td>
 	<td> <?php echo $reg_alumnos[$i] ["Segundo_apellido"]; ?></td>
 	<td> <?php echo $reg_alumnos[$i] ["Sexo"]; ?></td>
 	<td> <?php echo $reg_alumnos[$i] ["Fecha_nacimiento"]; ?></td>
	<td> <?php echo $reg_alumnos[$i] ["Identificacion_cotizante"]; ?></td>
	<td> <?php echo $reg_alumnos[$i] ["Direccion"]; ?></td>
    	<td> <?php echo $reg_alumnos[$i] ["Telefono"]; ?></td>
    	<td> <?php echo $reg_alumnos[$i] ["Celular"]; ?></td>
    	<td> <?php echo $reg_alumnos[$i] ["Barrio"]; ?></td>
   	

  <?php
  }
  }
  ?>
  </tbody>
  </table>
   
  </body>
  