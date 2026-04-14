<?php
$fecha=date('d_m_y');
require_once("Class_remision2.php");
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

   <th width="30">Id</th>
   <th width="150">Tipo Identificacion</th>
   <th width="150">Identificacion</th>
   <th width="150">Fecha visita</th>
   <th width="150">Fecha Digitacion</th>
   <th width="150">Edad</th>
   <th width="150">Programa</th>
   <th width="150">Institucion educativa</th>
   <th width="150">Grado</th>
   <th width="150">Regimen</th>
   <th width="150">Aseguradora</th>
   <th width="150">Crecimiento y desarrollo</th>
   <th width="150">Joven</th>
   <th width="150">Adulto</th>
   <th width="100">Planificacion</th>
   <th width="100">Embarazo</th>
   <th width="100">Cuello uterino</th>
   <th width="100">Salud Oral</th>
   <th width="100">Vacunacion</th>
	<th width="150">Agudeza Visual</th>
	<th width="150">Alteraciones mama</th>
	<th width="150">Aseguradora adicciones</th>
	<th width="150">F Aseguradora Adicciones</th>
	<th width="150">Aseguradora Salud Mental</th>
	<th width="150">FAseguradora Salud Mental</th>
    <th width="100">Observaciones Ingreso Aseguradora</th>
    <th width="100">Salud Mental</th>
    <th width="100">Adicciones</th>
    <th width="100">Sin SGSSS</th>
    <th width="100">Roedores</th>
    <th width="100">Vectores</th>
    <th width="100">Manipulacion alimentos</th>
    <th width="100">Bioseguridad</th>
    <th width="100">Red Lactancia</th>
    <th width="100">Enfermedad cronica</th>
    <th width="100">Pani gestantes</th>
    <th width="100">Mana</th>
    <th width="100">Ver Mejor</th>
   <th width="100">Fecha ver mejor</th>
    <th width="100">Sonreir mejor</th>
    <th width="100">Fecha Sonreir mejor</th
    <th width="100">Observacion gestion de servicios</th>
    <th width="100">Ayuda Social</th>
    <th width="100">Fecha Ayuda Social</th>
   <th width="100">Red cuidadores</th>
    <th width="100">F Red cuidadores</th>
    <th width="100">Seis mil familias</th>
    <th width="100">fecha Seis mil familias</th>
    <th width="100">Observaciones Seis mil familias</th>
    <th width="100">Embarazo menos de 19 años</th>
    <th width="100">F Embarazo menos de 19 años</th>
    <th width="100">Observacion ingreso a salud</th>
    <th width="100">Obras Publicas</th>
    <th width="100">Educacion Primaria</th>
    <th width="100">Educacion secundaria</th>
    <th width="100">Emprendimiento</th>
    <th width="100">Formulacion proyecto</th>
    <th width="100">Asesoria juridica</th>
    <th width="100">Embarazo adolescente</th>
    <th width="150">Comedores</th>
	<th width="150">Discapacidad</th>

	<th width="150">Adulto mayor</th>
	<th width="150">Subsidio Adulto</th>
	<th width="150">Observacoion ingreso bienestar</th>


	<th width="150">Fauna silvestre</th>
	<th width="150">Asesoria Ambiente</th>
<th width="150">F crecimiento y desarrollo</th>
	<th width="150">Fecha Joven</th>
	<th width="150">Fecha Adulto</th>
	<th width="150">Fecha Planificacion</th>
	<th width="150">Fecha Embarazo</th>
	<th width="150">Fecha cuello uterino</th>
	<th width="150">Fecha Salud oral</th>
	<th width="150">Fecha vacunacion</th>
	<th width="150">Fecha Agudeza visual</th>
	<th width="150">Fecha alteraciones del a mama</th>
	<th width="150">Fecha salud mental</th>
	<th width="150">Fecha adicciones</th>
	<th width="150">Fecha sin SGSSS</th>
	<th width="150">Fecha roedores</th>
<th width="150">Fecha Vectores</th>
	<th width="150">Fecha Manipulacion de alimentos</th>
	<th width="150">Fecha bioseguridad</th>
	<th width="150">Fecha Red Lactancia</th>
	<th width="150">Fecha Enfermedad cronica</th>
	<th width="150">Fecha pani gestantes</th>
	<th width="150">Fecha mana</th>
	<th width="150">Fecha Obras Publicas</th>
	<th width="150">Fecha Educacion primaria</th>
	<th width="150">Fecha Educacion secundaria</th>
	<th width="150">Fecha emprendimiento</th>
	<th width="150">Fecha formulacion proyecto</th>
	<th width="150">Fecha asesoria juridica</th>
	<th width="150">Fecha embarazo edolescente</th>
	<th width="150">Fecha Comedores</th>
	<th width="150">Fecha Discapacidad</th>
	<th width="150">Fecha Adulto Mayor</th>
	<th width="150">Fecha subsidio adulto</th>
	<th width="150">Fecha fauna silvestre</th>
	<th width="150">Fecha asesoria ambiente</th>
	<th width="150">Observacion aseguradora</th>
	<th width="150">Observacion Dllo economico</th>
	<th width="150">Observacion Bienestar social</th>
	<th width="150">Observacion educacion</th>
	<th width="150">Observacion equidad</th>
	<th width="150">Observacion Ambiente</th>
	<th width="150">Observacion Obras Publicas</th>
	<th width="150">Observacion Adicciones</th>
	<th width="150">Observacion Aseguramiento</th>
	<th width="150">Observacion factores riesgo</th>
	<th width="150">Observacion Salud Publica</th>
	<th width="150">Observacion Seguridad alimentaria</th>



   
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
	<th> <?php echo $reg_alumnos[$i] ["Id"]; ?></th>
   	<td> <?php echo $reg_alumnos[$i] ["Tipo_id"]; ?></td>
 	 <td> <?php echo $reg_alumnos[$i] ["Identificacion"]; ?></td>
 	<td> <?php echo $reg_alumnos[$i] ["Fecha_visita"]; ?></td>
	<td> <?php echo $reg_alumnos[$i] ["Fecha_digitacion"]; ?></td>
 	<td> <?php echo $reg_alumnos[$i] ["Edad"]; ?></td>
 	<td> <?php echo $reg_alumnos[$i] ["Programa"]; ?></td>
 	<td> <?php echo $reg_alumnos[$i] ["Institucion_educativa"]; ?></td>
	<td> <?php echo $reg_alumnos[$i] ["Grado"]; ?></td>
	<td> <?php echo $reg_alumnos[$i] ["Regimen"]; ?></td>
    	<td> <?php echo $reg_alumnos[$i] ["Aseguradora"]; ?></td>
    	<td> <?php echo $reg_alumnos[$i] ["Crecimiento_desarrollo"]; ?></td>
    	<td> <?php echo $reg_alumnos[$i] ["Joven"]; ?></td>
   	<td> <?php echo $reg_alumnos[$i] ["Adulto"]; ?></td>
    	<td> <?php echo $reg_alumnos[$i] ["Planificacion"]; ?></td>
    	<td> <?php echo $reg_alumnos[$i] ["Embarazo"]; ?></td>
    	<td> <?php echo $reg_alumnos[$i] ["Cuello_uterino"]; ?></td>
   	<td> <?php echo $reg_alumnos[$i] ["Salud_oral"]; ?></td>
    	<td> <?php echo $reg_alumnos[$i] ["Vacunacion"]; ?></td>
    	<td> <?php echo $reg_alumnos[$i] ["Agudeza_visual"]; ?></td>
	<td> <?php echo $reg_alumnos[$i] ["Alteraciones_mama"]; ?></td>
	<td> <?php echo $reg_alumnos[$i] ["Aseguradora_adicciones"]; ?></td>
	<td> <?php echo $reg_alumnos[$i] ["F_Aseguradora_adicciones"]; ?></td>
	<td> <?php echo $reg_alumnos[$i] ["Aseguradora_salud_mental"]; ?></td>
	<td> <?php echo $reg_alumnos[$i] ["F_Aseguradora_salud_mental"]; ?></td>
   	<td> <?php echo $reg_alumnos[$i] ["Observacion_ingreso_aseguradora"]; ?></td>
    	<td> <?php echo $reg_alumnos[$i] ["Salud_mental"]; ?></td>
    	<td> <?php echo $reg_alumnos[$i] ["Adicciones"]; ?></td>
     	<td> <?php echo $reg_alumnos[$i] ["Sin_sgsss"]; ?></td>
      <td> <?php echo $reg_alumnos[$i] ["Roedores"]; ?></td>
      <td> <?php echo $reg_alumnos[$i] ["Vectores"]; ?></td>
	<td> <?php echo $reg_alumnos[$i] ["Manipulacion_alimentos"]; ?></td>
	<td> <?php echo $reg_alumnos[$i] ["Bioseguridad"]; ?></td>
	<td> <?php echo $reg_alumnos[$i] ["Red_lactancia"]; ?></td>
	<td> <?php echo $reg_alumnos[$i] ["Enfermedad_cronica"]; ?></td>
	<td> <?php echo $reg_alumnos[$i] ["Pani_gestantes"]; ?></td>
	<td> <?php echo $reg_alumnos[$i] ["Mana"]; ?></td>
	<td> <?php echo $reg_alumnos[$i] ["Ver_mejor"]; ?></td>
	<td> <?php echo $reg_alumnos[$i] ["F_Ver_mejor"]; ?></td>
	<td> <?php echo $reg_alumnos[$i] ["Sonreir_mejor"]; ?></td>
	<td> <?php echo $reg_alumnos[$i] ["F_Sonreir_mejor"]; ?></td>
	<td> <?php echo $reg_alumnos[$i] ["Observacion_gestion_servicios"]; ?></td>
	<td> <?php echo $reg_alumnos[$i] ["Ayuda_social"]; ?></td>
	<td> <?php echo $reg_alumnos[$i] ["F_Ayuda_social"]; ?></td>
	<td> <?php echo $reg_alumnos[$i] ["Red_cuidadores"]; ?></td>
	<td> <?php echo $reg_alumnos[$i] ["F_Red_cuidadores"]; ?></td>
	<td> <?php echo $reg_alumnos[$i] ["Familias_seismil"]; ?></td>
	<td> <?php echo $reg_alumnos[$i] ["F_Familias_seismil"]; ?></td>
	<td> <?php echo $reg_alumnos[$i] ["Observacion_seis_mil_familias"]; ?></td>
	<td> <?php echo $reg_alumnos[$i] ["Embarazo_menos_19_anos"]; ?></td>
	<td> <?php echo $reg_alumnos[$i] ["F_Embarazo_menos_19_anos"]; ?></td>
	<td> <?php echo $reg_alumnos[$i] ["Observacion_ingreso_salud"]; ?></td>
	<td> <?php echo $reg_alumnos[$i] ["Obras_publicas"]; ?></td>
	<td> <?php echo $reg_alumnos[$i] ["Educacion_primaria"]; ?></td>
	<td> <?php echo $reg_alumnos[$i] ["Educacion_secundaria"]; ?></td>
	<td> <?php echo $reg_alumnos[$i] ["Emprendimiento"]; ?></td>
	<td> <?php echo $reg_alumnos[$i] ["Formulacion_proyecto"]; ?></td>
	<td> <?php echo $reg_alumnos[$i] ["Asesoria_juridica"]; ?></td>
	<td> <?php echo $reg_alumnos[$i] ["Embarazo_adolescente"]; ?></td>
	<td> <?php echo $reg_alumnos[$i] ["Comedores"]; ?></td>
	<td> <?php echo $reg_alumnos[$i] ["Discapacidad"]; ?></td>
	<td> <?php echo $reg_alumnos[$i] ["Adulto_mayor"]; ?></td>
	<td> <?php echo $reg_alumnos[$i] ["Subsidio_adulto"]; ?></td>
	<td> <?php echo $reg_alumnos[$i] ["Observacion_ingreso_bienestar"]; ?></td>
	<td> <?php echo $reg_alumnos[$i] ["fauna_silvestre"]; ?></td>
	<td> <?php echo $reg_alumnos[$i] ["Asesoria_ambiente"]; ?></td>
	<td> <?php echo $reg_alumnos[$i] ["F_Crecimiento_desarrollo"]; ?></td>
	<td> <?php echo $reg_alumnos[$i] ["F_Joven"]; ?></td>
	<td> <?php echo $reg_alumnos[$i] ["F_Adulto"]; ?></td>
	<td> <?php echo $reg_alumnos[$i] ["F_Planificacion"]; ?></td>        
  
	<td> <?php echo $reg_alumnos[$i] ["F_Embarazo"]; ?></td>        
	<td> <?php echo $reg_alumnos[$i] ["F_Cuello_uterino"]; ?></td>        
	<td> <?php echo $reg_alumnos[$i] ["F_Salud_oral"]; ?></td>        
	<td> <?php echo $reg_alumnos[$i] ["F_Vacunacion"]; ?></td>        
	<td> <?php echo $reg_alumnos[$i] ["F_Agudeza_visual"]; ?></td>        
	<td> <?php echo $reg_alumnos[$i] ["F_Alteraciones_mama"]; ?></td>        
	<td> <?php echo $reg_alumnos[$i] ["F_Salud_mental"]; ?></td>        
	<td> <?php echo $reg_alumnos[$i] ["F_Adicciones"]; ?></td>        
	<td> <?php echo $reg_alumnos[$i] ["F_Sin_sgsss"]; ?></td>        
	<td> <?php echo $reg_alumnos[$i] ["F_Roedores"]; ?></td>        
	<td> <?php echo $reg_alumnos[$i] ["F_Vectores"]; ?></td>        
	<td> <?php echo $reg_alumnos[$i] ["F_Manipulacion_alimentos"]; ?></td>        
	<td> <?php echo $reg_alumnos[$i] ["F_Bioseguridad"]; ?></td>        
	<td> <?php echo $reg_alumnos[$i] ["F_Red_lactancia"]; ?></td>        
	<td> <?php echo $reg_alumnos[$i] ["F_Enfermedad_cronica"]; ?></td>        
	<td> <?php echo $reg_alumnos[$i] ["F_Pani_gestantes"]; ?></td>        
	<td> <?php echo $reg_alumnos[$i] ["F_Mana"]; ?></td>        
	<td> <?php echo $reg_alumnos[$i] ["F_Obras_publicas"]; ?></td>        
	<td> <?php echo $reg_alumnos[$i] ["F_Educacion_primaria"]; ?></td>        
	<td> <?php echo $reg_alumnos[$i] ["F_Educacion_secundaria"]; ?></td>        

	<td> <?php echo $reg_alumnos[$i] ["F_Emprendimiento"]; ?></td>        
	<td> <?php echo $reg_alumnos[$i] ["F_Formulacion_proyecto"]; ?></td>        
	<td> <?php echo $reg_alumnos[$i] ["F_Asesoria_juridica"]; ?></td>        
	<td> <?php echo $reg_alumnos[$i] ["F_Embarazo_adolescente"]; ?></td>        
	<td> <?php echo $reg_alumnos[$i] ["F_Comedores"]; ?></td>        
	<td> <?php echo $reg_alumnos[$i] ["F_Discapacidad"]; ?></td>        
	<td> <?php echo $reg_alumnos[$i] ["F_Adulto_mayor"]; ?></td>        
	<td> <?php echo $reg_alumnos[$i] ["F_Subsidio_adulto"]; ?></td>        
	<td> <?php echo $reg_alumnos[$i] ["F_fauna_silvestre"]; ?></td>        
	<td> <?php echo $reg_alumnos[$i] ["F_Asesoria_ambiente"]; ?></td>       

	<td> <?php echo $reg_alumnos[$i] ["Observacion_aseguradora"]; ?></td>       
	<td> <?php echo $reg_alumnos[$i] ["Observacion_dllo_economico"]; ?></td>       
	<td> <?php echo $reg_alumnos[$i] ["Observacion_bienestar_social"]; ?></td>       
	<td> <?php echo $reg_alumnos[$i] ["Observacion_educacion"]; ?></td>       
	<td> <?php echo $reg_alumnos[$i] ["Observacion_equidad"]; ?></td>       
	<td> <?php echo $reg_alumnos[$i] ["Observacion_ambiente"]; ?></td>       
	<td> <?php echo $reg_alumnos[$i] ["Observacion_obras_publicas"]; ?></td>       
	<td> <?php echo $reg_alumnos[$i] ["Observacion_adicciones"]; ?></td>       
	<td> <?php echo $reg_alumnos[$i] ["Observacion_aseguramiento"]; ?></td>       
	<td> <?php echo $reg_alumnos[$i] ["Observacion_factores_riesgo"]; ?></td>       
	<td> <?php echo $reg_alumnos[$i] ["Observacion_salud_publica"]; ?></td>       
	<td> <?php echo $reg_alumnos[$i] ["Observacion_seg_alimentaria"]; ?></td>       


  <?php
  }
  }
  ?>
  </tbody>
  </table>
   
  </body>
  