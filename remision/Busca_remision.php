<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />

<html>
<style type="text/css">
<!--
.Estilo1 {color: #FF0000}
-->
</style>
<body>
<head>
<script language="javascript" type="application/javascript">

	function alerta(objeto)
	{
		if (objeto.value == "")
		{
			titulo = objeto.title;
			alert('Debe seleccionar o ingresar un valor en ' + titulo);
			objeto.focus();
		}
	}
	
	function validar()
	{

		if (document.getElementById('Identificacion').value == "")
		{
			alerta(document.getElementById('Identificaci?n no puede ser vac?a'));
					return false;
		}
		document.form1.submit();
	}
		
</script>
</head>

<?php
session_start();

require_once('Connections/remision.php');

mysqli_select_db($remision, $database_remision);
$editFormAction = "Actualiza_remision_3.php";

$query_Recordset1 = "SELECT * FROM tbl_remision WHERE Id='".$_POST["recordID"]."'";
$Recordset1 = mysqli_query($remision, $query_Recordset1) or die(mysql_error());
$row_Recordset1 = mysqli_fetch_assoc($Recordset1);
$totalRows_Recordset1 = mysqli_num_rows($Recordset1);
?><!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>INGRESO DE USUARIOS</title>
</head>
<body>
<p>&nbsp;</p>
<form action="<?php echo $editFormAction; ?>" method="post" name="form1" id="form1">
    
  <table align="center">
   
   <div align="center"><strong>INGRESO DE REMISIONES</strong></div>
 
  <table align="center">
     
      <tr valign="baseline">
       <td width="188" align="right" nowrap="nowrap"><div align="left"><strong><?php echo utf8_encode('Id:')?></strong></div></td>
     
      <td><input type="text" name="Id" id="Id" value="<?php echo $row_Recordset1['Id']; ?>" readOnly="readOnly" size="10" style="text-transform:uppercase" onKeyUp="javascript:this.value=this.value.toUpperCase();" title="Id"/>
   </tr>
     
   <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong><?php echo utf8_encode('Fecha de captación:')?></strong></div></td>

          <td><input type="date" id="Fecha_visita" name="Fecha_visita" value="<?php echo $row_Recordset1['Fecha_visita']; ?>" readonly="readonly" onBlur="Fedad(); document.getElementById('Edad').value = Fedad(); " size="10" title="Fecha_visita"/> 
        <span class="Estilo1">*</span></td>
    </tr> 
  
  <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong><?php echo utf8_encode('Fecha de digitación:')?></strong></div></td>

          <td><input type="date" id="Fecha_digitacion" name="Fecha_digitacion" value="<?php echo $row_Recordset1['Fecha_digitacion']; ?>" readonly="readonly" onBlur="Fedad(); document.getElementById('Edad').value = Fedad(); " size="10" title="Fecha_digitacion"/> 
        <span class="Estilo1">*</span></td>
    </tr> 
  
       </tr>
    <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong><?php echo utf8_encode('Edad:')?></strong></div></td>
      <!--<td><input type="text" id="Edad" readonly="readonly" name="Edad" value="" size="32" title="EDAD" /></td>  -->
      <td><input type="text" id="Edad" name="Edad" value="<?php echo $row_Recordset1['Edad']; ?>" readonly="readonly" size="10" title="EDAD" />
      <span class="Estilo1">*</span></td> 
    </tr>
       
       <tr valign="baseline">
       <td width="188" align="right" nowrap="nowrap"><div align="left"><strong><?php echo utf8_encode('Programa:')?></strong></div></td>
      <td width="208"><select name="Programa" id="Programa" value="" title="Programa">
	   <option value="<?php echo $row_Recordset1['Programa']; ?>"> <?php echo $row_Recordset1['Programa']; ?> </option> 
	 <option value="Empresa saludable">Empresa saludable</option>
	  <option value="Barrio saludable">Barrio saludable</option>
	  <option value="Escuela saludable Hábitos">Escuela saludable - Hábitos</option>     
	  <option value="Programa Salud Oral">Programa Salud Oral</option>
	 <option value="Cuidadores">Cuidadores</option>
      <option value="programa familia">programa familia</option>
	  <option value="Programa ECNT">Programa ECNT</option>
	  <option value="Institución Saludable">Institución Saludable</option>
	  <option value="Programa AIEPI">Programa AIEPI</option>
	  <option value="Programa SSYR - VIH">Programa SSYR - VIH</option>   
	  <option value="Desparasitación">Desparasitación</option>   
	  <option value="Programa salud visual">Programa salud visual</option>   
	  <option value="Gestión">Gestión</option>   
	  <option value="Discapacidad">Discapacidad</option>   
	  <option value="Otros programas del PIC">Otros programas del PIC</option>   
	  <option value="Salud mental y adicciones">Salud mental y adicciones</option>   
	  <option value="CDI">CDI</option>   

                  
      </select>
        <span class="Estilo1">*</span></td>
    </tr>
       
        <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong><?php echo utf8_encode('Institución educativa:')?></strong></div></td>
   <td><input type="text" id="Institucion_educativa" name="Institucion_educativa" value="<?php echo $row_Recordset1['Institucion_educativa']; ?>"  size="30" title="Institucion_educativa" />
            
    </tr>
         <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong><?php echo utf8_encode('Grado:')?></strong></div></td>
     <td><input type="text" id="Grado" name="Grado" value="<?php echo $row_Recordset1['Grado']; ?>"  size="10" title="Grado" />
    </tr>
	
	</tr>
         <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong><?php echo utf8_encode('Regimen:')?></strong></div></td>
      <td width="208"><select name="Regimen" id="Regimen" title="REGIMEN">
      <option value="<?php echo $row_Recordset1['Regimen']; ?>"> <?php echo $row_Recordset1['Regimen']; ?> </option>  
	  
	  <option value="Contributivo">Contributivo</option>
      <option value="Subsidiado">Subsidiado</option>
      <option value="Pobre sin subsidio">Pobre sin subsidio</option>
      <option value="Especial">Especial</option>
      <option value="Particular">Particular</option>
	  
            </select>
        <span class="Estilo1">*</span></td>
    </tr>
	
	    <tr valign="baseline">
     <td nowrap="nowrap" align="right"><div align="left"><strong><?php echo utf8_encode('Aseguradora:')?></strong></div></td>
           <td><select input type="text" name="Aseguradora" id="Aseguradora" value="<?php echo $row_Recordset1['Aseguradora']; ?>" title="Aseguradora"> 
		   <?php  
              $consulta= "SELECT * FROM EPS order by nombre_eps asc";
              $resultado = mysqli_query($remision, $consulta) or die('La consulta fall&oacute;: ' . mysql_error());
			  echo " <option value=\"".$row_Recordset1['Aseguradora']."\">".$row_Recordset1['Aseguradora']."</option>\n";
              while($linea = mysqli_fetch_array($resultado)){ 
		      echo " <option value=\"".$linea[1]."\">".$linea[1]."</option>\n";
			   } 
			  ?> 
			  
      </select> 
        <span class="Estilo1">*</span>   </td>   
    
   </tr>
	   
	   </table>
   	   
        <table align="center">
       
       <td nowrap="nowrap" align="center"> <div align="center"><strong><?php echo utf8_encode('PROGRAMAS DE DETECCIÓN TEMPRANA Y PROTECCIÓN ESPECÍFICA:')?></strong></div></td>
     
	   </tr>
         <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong><?php echo utf8_encode('1. Atención en salud primera Infancia (8 días a 5 años):')?></strong></div></td>
		<td width="208"><select name="Aten_prim_infa" id="Aten_prim_infa" title="Aten_prim_infa">
		<option value="<?php echo $row_Recordset1['Aten_prim_infa']; ?>"> <?php echo $row_Recordset1['Aten_prim_infa']; ?> </option>  
	  	<option value=""></option>
		<option value="Atendido">Atendido</option>
		<option value="Cita asignada">Cita asignada</option>
		<option value="No contesta">No contesta</option>
		<option value="Desafiliado o retirado">Desafiliado o retirado</option>
		<option value="Teléfono fuera de servicio">Teléfono fuera de servicio</option>
		<option value="No vive en la vivienda">No vive en la vivienda</option>
		<option value="Suspendido por falta de pago">Suspendido por falta de pago</option>
		<option value="No aplica">No aplica</option>
		<option value="Documento de identidad errado">Documento de identidad errado</option>
		<option value="No se encuentra">No se encuentra</option>
		<option value="Renuente">Renuente</option>
		<option value="Cita no aceptada por dificultad en desplazamiento por discapacidad">Cita no aceptada por dificultad en desplazamiento por discapacidad</option>
		<option value="Fallecido">Fallecido</option>
		<option value="Cita no cumplida">Cita no cumplida</option>
		<option value="No pertenece a la EPS">No pertenece a la EPS</option>
		<option value="Este usuario no consulta en esta IPS">Este usuario no consulta en esta IPS</option>
		
        </select>
       </tr>
	   
         <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong><?php echo utf8_encode('2. Programa AIEPI (IRA - EDA) < 5 años')?></strong></div></td>
		<td width="208"><select name="Pro_AIEPI" id="Pro_AIEPI" title="Pro_AIEPI">
		<option value="<?php echo $row_Recordset1['Pro_AIEPI']; ?>"> <?php echo $row_Recordset1['Pro_AIEPI']; ?> </option>  
	  	<option value=""></option>
		<option value="Atendido">Atendido</option>
		<option value="Cita asignada">Cita asignada</option>
		<option value="No contesta">No contesta</option>
		<option value="Desafiliado o retirado">Desafiliado o retirado</option>
		<option value="Teléfono fuera de servicio">Teléfono fuera de servicio</option>
		<option value="No vive en la vivienda">No vive en la vivienda</option>
		<option value="Suspendido por falta de pago">Suspendido por falta de pago</option>
		<option value="No aplica">No aplica</option>
		<option value="Documento de identidad errado">Documento de identidad errado</option>
		<option value="No se encuentra">No se encuentra</option>
		<option value="Renuente">Renuente</option>
		<option value="Cita no aceptada por dificultad en desplazamiento por discapacidad">Cita no aceptada por dificultad en desplazamiento por discapacidad</option>
		<option value="Fallecido">Fallecido</option>
		<option value="Cita no cumplida">Cita no cumplida</option>
		<option value="No pertenece a la EPS">No pertenece a la EPS</option>
		<option value="Este usuario no consulta en esta IPS">Este usuario no consulta en esta IPS</option>
        </select>
       </tr>
	   
	   </tr>  

         <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong><?php echo utf8_encode('3. Atención en salud a la Infancia (6 a 11 años)')?></strong></div></td>
		<td width="208"><select name="Aten_Infancia" id="Aten_Infancia" title="Aten_Infancia">
		<option value="<?php echo $row_Recordset1['Aten_Infancia']; ?>"> <?php echo $row_Recordset1['Aten_Infancia']; ?> </option>  
	  	<option value=""></option>
		<option value="Atendido">Atendido</option>
		<option value="Cita asignada">Cita asignada</option>
		<option value="No contesta">No contesta</option>
		<option value="Desafiliado o retirado">Desafiliado o retirado</option>
		<option value="Teléfono fuera de servicio">Teléfono fuera de servicio</option>
		<option value="No vive en la vivienda">No vive en la vivienda</option>
		<option value="Suspendido por falta de pago">Suspendido por falta de pago</option>
		<option value="No aplica">No aplica</option>
		<option value="Documento de identidad errado">Documento de identidad errado</option>
		<option value="No se encuentra">No se encuentra</option>
		<option value="Renuente">Renuente</option>
		<option value="Cita no aceptada por dificultad en desplazamiento por discapacidad">Cita no aceptada por dificultad en desplazamiento por discapacidad</option>
		<option value="Fallecido">Fallecido</option>
		<option value="Cita no cumplida">Cita no cumplida</option>
		<option value="No pertenece a la EPS">No pertenece a la EPS</option>
		<option value="Este usuario no consulta en esta IPS">Este usuario no consulta en esta IPS</option>
        </select>
       </tr>
	   
	   </tr>
         <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong><?php echo utf8_encode('4. Atención en salud a la Adolescencia (12 a 17 años):')?></strong></div></td>
		<td width="208"><select name="Aten_Adolescente" id="Aten_Adolescente" title="Aten_Adolescente">
		<option value="<?php echo $row_Recordset1['Aten_Adolescente']; ?>"> <?php echo $row_Recordset1['Aten_Adolescente']; ?> </option>  
	  	<option value=""></option>
		<option value="Atendido">Atendido</option>
		<option value="Cita asignada">Cita asignada</option>
		<option value="No contesta">No contesta</option>
		<option value="Desafiliado o retirado">Desafiliado o retirado</option>
		<option value="Teléfono fuera de servicio">Teléfono fuera de servicio</option>
		<option value="No vive en la vivienda">No vive en la vivienda</option>
		<option value="Suspendido por falta de pago">Suspendido por falta de pago</option>
		<option value="No aplica">No aplica</option>
		<option value="Documento de identidad errado">Documento de identidad errado</option>
		<option value="No se encuentra">No se encuentra</option>
		<option value="Renuente">Renuente</option>
		<option value="Cita no aceptada por dificultad en desplazamiento por discapacidad">Cita no aceptada por dificultad en desplazamiento por discapacidad</option>
		<option value="Fallecido">Fallecido</option>
		<option value="Cita no cumplida">Cita no cumplida</option>
		<option value="No pertenece a la EPS">No pertenece a la EPS</option>
		<option value="Este usuario no consulta en esta IPS">Este usuario no consulta en esta IPS</option>
        </select>
       </tr>
	   
	   </tr>
         <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong><?php echo utf8_encode('5. Detección temprana de alteraciones del joven (18 a 29 años):')?></strong></div></td>
		<td width="208"><select name="Joven" id="Joven" title="Joven">
		<option value="<?php echo $row_Recordset1['Joven']; ?>"> <?php echo $row_Recordset1['Joven']; ?> </option>  
	  	<option value=""></option>
		<option value="Atendido">Atendido</option>
		<option value="Cita asignada">Cita asignada</option>
		<option value="No contesta">No contesta</option>
		<option value="Desafiliado o retirado">Desafiliado o retirado</option>
		<option value="Teléfono fuera de servicio">Teléfono fuera de servicio</option>
		<option value="No vive en la vivienda">No vive en la vivienda</option>
		<option value="Suspendido por falta de pago">Suspendido por falta de pago</option>
		<option value="No aplica">No aplica</option>
		<option value="Documento de identidad errado">Documento de identidad errado</option>
		<option value="No se encuentra">No se encuentra</option>
		<option value="Renuente">Renuente</option>
		<option value="Cita no aceptada por dificultad en desplazamiento por discapacidad">Cita no aceptada por dificultad en desplazamiento por discapacidad</option>
		<option value="Fallecido">Fallecido</option>
		<option value="Cita no cumplida">Cita no cumplida</option>
		<option value="No pertenece a la EPS">No pertenece a la EPS</option>
		<option value="Este usuario no consulta en esta IPS">Este usuario no consulta en esta IPS</option>
        </select>
       </tr>
	   
	   </tr>
         <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong><?php echo utf8_encode('6. Atención en salud a la Adultez (29 a 59 años):')?></strong></div></td>
		<td width="208"><select name="Aten_adultez" id="Aten_adultez" title="Aten_adultez">
		<option value="<?php echo $row_Recordset1['Aten_adultez']; ?>"> <?php echo $row_Recordset1['Aten_adultez']; ?> </option>  
	  	<option value=""></option>
		<option value="Atendido">Atendido</option>
		<option value="Cita asignada">Cita asignada</option>
		<option value="No contesta">No contesta</option>
		<option value="Desafiliado o retirado">Desafiliado o retirado</option>
		<option value="Teléfono fuera de servicio">Teléfono fuera de servicio</option>
		<option value="No vive en la vivienda">No vive en la vivienda</option>
		<option value="Suspendido por falta de pago">Suspendido por falta de pago</option>
		<option value="No aplica">No aplica</option>
		<option value="Documento de identidad errado">Documento de identidad errado</option>
		<option value="No se encuentra">No se encuentra</option>
		<option value="Renuente">Renuente</option>
		<option value="Cita no aceptada por dificultad en desplazamiento por discapacidad">Cita no aceptada por dificultad en desplazamiento por discapacidad</option>
		<option value="Fallecido">Fallecido</option>
		<option value="Cita no cumplida">Cita no cumplida</option>
		<option value="No pertenece a la EPS">No pertenece a la EPS</option>
		<option value="Este usuario no consulta en esta IPS">Este usuario no consulta en esta IPS</option>
        </select>
       </tr>
	   
	   </tr>
         <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong><?php echo utf8_encode('7. Atención en salud a la Vejez (60 años y mas):')?></strong></div></td>
		<td width="208"><select name="Adulto" id="Adulto" title="Adulto">
		<option value="<?php echo $row_Recordset1['Adulto']; ?>"> <?php echo $row_Recordset1['Adulto']; ?> </option>  
	  	<option value=""></option>
		<option value="Atendido">Atendido</option>
		<option value="Cita asignada">Cita asignada</option>
		<option value="No contesta">No contesta</option>
		<option value="Desafiliado o retirado">Desafiliado o retirado</option>
		<option value="Teléfono fuera de servicio">Teléfono fuera de servicio</option>
		<option value="No vive en la vivienda">No vive en la vivienda</option>
		<option value="Suspendido por falta de pago">Suspendido por falta de pago</option>
		<option value="No aplica">No aplica</option>
		<option value="Documento de identidad errado">Documento de identidad errado</option>
		<option value="No se encuentra">No se encuentra</option>
		<option value="Renuente">Renuente</option>
		<option value="Cita no aceptada por dificultad en desplazamiento por discapacidad">Cita no aceptada por dificultad en desplazamiento por discapacidad</option>
		<option value="Fallecido">Fallecido</option>
		<option value="Cita no cumplida">Cita no cumplida</option>
		<option value="No pertenece a la EPS">No pertenece a la EPS</option>
		<option value="Este usuario no consulta en esta IPS">Este usuario no consulta en esta IPS</option>
        </select>
       </tr>
	   
	   </tr>
         <tr valign="baseline">
		<td nowrap="nowrap" align="right"><div align="left"><strong><?php echo utf8_encode('8. Atención en planificación familiar y anticoncepción (14 a 59 años para las mujeres y  de 14 en adelante para los hombres):')?></strong></div></td>
		<td width="208"><select name="Planificacion" id="Planificacion" title="Planificacion">
		<option value="<?php echo $row_Recordset1['Planificacion']; ?>"> <?php echo $row_Recordset1['Planificacion']; ?> </option>  
	  	<option value=""></option>
		<option value="Atendido">Atendido</option>
		<option value="Cita asignada">Cita asignada</option>
		<option value="No contesta">No contesta</option>
		<option value="Desafiliado o retirado">Desafiliado o retirado</option>
		<option value="Teléfono fuera de servicio">Teléfono fuera de servicio</option>
		<option value="No vive en la vivienda">No vive en la vivienda</option>
		<option value="Suspendido por falta de pago">Suspendido por falta de pago</option>
		<option value="No aplica">No aplica</option>
		<option value="Documento de identidad errado">Documento de identidad errado</option>
		<option value="No se encuentra">No se encuentra</option>
		<option value="Renuente">Renuente</option>
		<option value="Cita no aceptada por dificultad en desplazamiento por discapacidad">Cita no aceptada por dificultad en desplazamiento por discapacidad</option>
		<option value="Fallecido">Fallecido</option>
		<option value="Cita no cumplida">Cita no cumplida</option>
		<option value="No pertenece a la EPS">No pertenece a la EPS</option>
		<option value="Este usuario no consulta en esta IPS">Este usuario no consulta en esta IPS</option>
        </select>
       </tr>
	   
       </tr>
         <tr valign="baseline">
		<td nowrap="nowrap" align="right"><div align="left"><strong><?php echo utf8_encode('9. Atención para Cuidado prenatal:')?></strong></div></td>
		<td width="208"><select name="Embarazo" id="Embarazo" title="Embarazo">
		<option value="<?php echo $row_Recordset1['Embarazo']; ?>"> <?php echo $row_Recordset1['Embarazo']; ?> </option>  
	  	<option value=""></option>
		<option value="Atendido">Atendido</option>
		<option value="Cita asignada">Cita asignada</option>
		<option value="No contesta">No contesta</option>
		<option value="Desafiliado o retirado">Desafiliado o retirado</option>
		<option value="Teléfono fuera de servicio">Teléfono fuera de servicio</option>
		<option value="No vive en la vivienda">No vive en la vivienda</option>
		<option value="Suspendido por falta de pago">Suspendido por falta de pago</option>
		<option value="No aplica">No aplica</option>
		<option value="Documento de identidad errado">Documento de identidad errado</option>
		<option value="No se encuentra">No se encuentra</option>
		<option value="Renuente">Renuente</option>
		<option value="Cita no aceptada por dificultad en desplazamiento por discapacidad">Cita no aceptada por dificultad en desplazamiento por discapacidad</option>
		<option value="Fallecido">Fallecido</option>
		<option value="Cita no cumplida">Cita no cumplida</option>
		<option value="No pertenece a la EPS">No pertenece a la EPS</option>
		<option value="Este usuario no consulta en esta IPS">Este usuario no consulta en esta IPS</option>
        </select>
       </tr>
	   
        </tr>
         <tr valign="baseline">
		<td nowrap="nowrap" align="right"><div align="left"><strong><?php echo utf8_encode('10. Detección temprana de alteraciones de cuello uterino (25 a 69 años) y Tamizaje de oportunidad (después de los 20 según factores de riesgo):')?></strong></div></td>
		<td width="208"><select name="Cuello_uterino" id="Cuello_uterino" title="Cuello_uterino">
		<option value="<?php echo $row_Recordset1['Cuello_uterino']; ?>"> <?php echo $row_Recordset1['Cuello_uterino']; ?> </option>  
	  	<option value=""></option>
		<option value="Atendido">Atendido</option>
		<option value="Cita asignada">Cita asignada</option>
		<option value="No contesta">No contesta</option>
		<option value="Desafiliado o retirado">Desafiliado o retirado</option>
		<option value="Teléfono fuera de servicio">Teléfono fuera de servicio</option>
		<option value="No vive en la vivienda">No vive en la vivienda</option>
		<option value="Suspendido por falta de pago">Suspendido por falta de pago</option>
		<option value="No aplica">No aplica</option>
		<option value="Documento de identidad errado">Documento de identidad errado</option>
		<option value="No se encuentra">No se encuentra</option>
		<option value="Renuente">Renuente</option>
		<option value="Cita no aceptada por dificultad en desplazamiento por discapacidad">Cita no aceptada por dificultad en desplazamiento por discapacidad</option>
		<option value="Fallecido">Fallecido</option>
		<option value="Cita no cumplida">Cita no cumplida</option>
		<option value="No pertenece a la EPS">No pertenece a la EPS</option>
		<option value="Este usuario no consulta en esta IPS">Este usuario no consulta en esta IPS</option>
        </select>
       </tr>
       
	   </tr>
         <tr valign="baseline">
		<td nowrap="nowrap" align="right"><div align="left"><strong><?php echo utf8_encode('11. Detección temprana de cáncer de próstata (a partir de los 50 cada 2 años):')?></strong></div></td>
		<td width="208"><select name="Dete_cancer_pros" id="Dete_cancer_pros" title="Dete_cancer_pros">
		<option value="<?php echo $row_Recordset1['Dete_cancer_pros']; ?>"> <?php echo $row_Recordset1['Dete_cancer_pros']; ?> </option>  
	  	<option value=""></option>
		<option value="Atendido">Atendido</option>
		<option value="Cita asignada">Cita asignada</option>
		<option value="No contesta">No contesta</option>
		<option value="Desafiliado o retirado">Desafiliado o retirado</option>
		<option value="Teléfono fuera de servicio">Teléfono fuera de servicio</option>
		<option value="No vive en la vivienda">No vive en la vivienda</option>
		<option value="Suspendido por falta de pago">Suspendido por falta de pago</option>
		<option value="No aplica">No aplica</option>
		<option value="Documento de identidad errado">Documento de identidad errado</option>
		<option value="No se encuentra">No se encuentra</option>
		<option value="Renuente">Renuente</option>
		<option value="Cita no aceptada por dificultad en desplazamiento por discapacidad">Cita no aceptada por dificultad en desplazamiento por discapacidad</option>
		<option value="Fallecido">Fallecido</option>
		<option value="Cita no cumplida">Cita no cumplida</option>
		<option value="No pertenece a la EPS">No pertenece a la EPS</option>
		<option value="Este usuario no consulta en esta IPS">Este usuario no consulta en esta IPS</option>
        </select>
       </tr>
       
	   </tr>

         <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong><?php echo utf8_encode('12.Detección temprana de cáncer de colon (> 45 años cada 5 años)')?></strong></div></td>
		<td width="208"><select name="Dete_cancer_colon" id="Dete_cancer_colon" title="Dete_cancer_colon">
		<option value="<?php echo $row_Recordset1['Dete_cancer_colon']; ?>"> <?php echo $row_Recordset1['Dete_cancer_colon']; ?> </option>  
	  	<option value=""></option>
		<option value="Atendido">Atendido</option>
		<option value="Cita asignada">Cita asignada</option>
		<option value="No contesta">No contesta</option>
		<option value="Desafiliado o retirado">Desafiliado o retirado</option>
		<option value="Teléfono fuera de servicio">Teléfono fuera de servicio</option>
		<option value="No vive en la vivienda">No vive en la vivienda</option>
		<option value="Suspendido por falta de pago">Suspendido por falta de pago</option>
		<option value="No aplica">No aplica</option>
		<option value="Documento de identidad errado">Documento de identidad errado</option>
		<option value="No se encuentra">No se encuentra</option>
		<option value="Renuente">Renuente</option>
		<option value="Cita no aceptada por dificultad en desplazamiento por discapacidad">Cita no aceptada por dificultad en desplazamiento por discapacidad</option>
		<option value="Fallecido">Fallecido</option>
		<option value="Cita no cumplida">Cita no cumplida</option>
		<option value="No pertenece a la EPS">No pertenece a la EPS</option>
		<option value="Este usuario no consulta en esta IPS">Este usuario no consulta en esta IPS</option>
        </select>
       </tr>
	   
	   </tr>

         <tr valign="baseline">
		<td nowrap="nowrap" align="right"><div align="left"><strong><?php echo utf8_encode('13. Atención en Salud Bucal:')?></strong></div></td>
		<td width="208"><select name="Salud_oral" id="Salud_oral" title="Salud_oral">
		<option value="<?php echo $row_Recordset1['Salud_oral']; ?>"> <?php echo $row_Recordset1['Salud_oral']; ?> </option>  
	  	<option value=""></option>
		<option value="Atendido">Atendido</option>
		<option value="Cita asignada">Cita asignada</option>
		<option value="No contesta">No contesta</option>
		<option value="Desafiliado o retirado">Desafiliado o retirado</option>
		<option value="Teléfono fuera de servicio">Teléfono fuera de servicio</option>
		<option value="No vive en la vivienda">No vive en la vivienda</option>
		<option value="Suspendido por falta de pago">Suspendido por falta de pago</option>
		<option value="No aplica">No aplica</option>
		<option value="Documento de identidad errado">Documento de identidad errado</option>
		<option value="No se encuentra">No se encuentra</option>
		<option value="Renuente">Renuente</option>
		<option value="Cita no aceptada por dificultad en desplazamiento por discapacidad">Cita no aceptada por dificultad en desplazamiento por discapacidad</option>
		<option value="Fallecido">Fallecido</option>
		<option value="Cita no cumplida">Cita no cumplida</option>
		<option value="No pertenece a la EPS">No pertenece a la EPS</option>
		<option value="Este usuario no consulta en esta IPS">Este usuario no consulta en esta IPS</option>
        </select>
       </tr>
  
       </tr>
         <tr valign="baseline">
		<td nowrap="nowrap" align="right"><div align="left"><strong><?php echo utf8_encode('14. Vacunación según esquema:')?></strong></div></td>
		<td width="208"><select name="Vacunacion" id="Vacunacion" title="Vacunacion">
		<option value="<?php echo $row_Recordset1['Vacunacion']; ?>"> <?php echo $row_Recordset1['Vacunacion']; ?> </option>  
	  	<option value=""></option>
		<option value="Atendido">Atendido</option>
		<option value="Cita asignada">Cita asignada</option>
		<option value="No contesta">No contesta</option>
		<option value="Desafiliado o retirado">Desafiliado o retirado</option>
		<option value="Teléfono fuera de servicio">Teléfono fuera de servicio</option>
		<option value="No vive en la vivienda">No vive en la vivienda</option>
		<option value="Suspendido por falta de pago">Suspendido por falta de pago</option>
		<option value="No aplica">No aplica</option>
		<option value="Documento de identidad errado">Documento de identidad errado</option>
		<option value="No se encuentra">No se encuentra</option>
		<option value="Renuente">Renuente</option>
		<option value="Cita no aceptada por dificultad en desplazamiento por discapacidad">Cita no aceptada por dificultad en desplazamiento por discapacidad</option>
		<option value="Fallecido">Fallecido</option>
		<option value="Cita no cumplida">Cita no cumplida</option>
		<option value="No pertenece a la EPS">No pertenece a la EPS</option>
		<option value="Este usuario no consulta en esta IPS">Este usuario no consulta en esta IPS</option>
        </select>
       </tr>

	  </tr>
         <tr valign="baseline">
		<td nowrap="nowrap" align="right"><div align="left"><strong><?php echo utf8_encode('15. Valoración de alteraciones agudeza visual:')?></strong></div></td>
		<td width="208"><select name="Agudeza_visual" id="Agudeza_visual" title="Agudeza_visual">
		<option value="<?php echo $row_Recordset1['Agudeza_visual']; ?>"> <?php echo $row_Recordset1['Agudeza_visual']; ?> </option>  
	  	<option value=""></option>
		<option value="Atendido">Atendido</option>
		<option value="Cita asignada">Cita asignada</option>
		<option value="No contesta">No contesta</option>
		<option value="Desafiliado o retirado">Desafiliado o retirado</option>
		<option value="Teléfono fuera de servicio">Teléfono fuera de servicio</option>
		<option value="No vive en la vivienda">No vive en la vivienda</option>
		<option value="Suspendido por falta de pago">Suspendido por falta de pago</option>
		<option value="No aplica">No aplica</option>
		<option value="Documento de identidad errado">Documento de identidad errado</option>
		<option value="No se encuentra">No se encuentra</option>
		<option value="Renuente">Renuente</option>
		<option value="Cita no aceptada por dificultad en desplazamiento por discapacidad">Cita no aceptada por dificultad en desplazamiento por discapacidad</option>
		<option value="Fallecido">Fallecido</option>
		<option value="Cita no cumplida">Cita no cumplida</option>
		<option value="No pertenece a la EPS">No pertenece a la EPS</option>
		<option value="Este usuario no consulta en esta IPS">Este usuario no consulta en esta IPS</option>
        </select>
       </tr>

       </tr>
         <tr valign="baseline">
		<td nowrap="nowrap" align="right"><div align="left"><strong><?php echo utf8_encode('16. Detección temprana de alteraciones de mama (40 años y más examen clínico y a partir de los 50 mamografía cada 2 años):')?></strong></div></td>
		<td width="208"><select name="Alteraciones_mama" id="Alteraciones_mama" title="Alteraciones_mama">
		<option value="<?php echo $row_Recordset1['Alteraciones_mama']; ?>"> <?php echo $row_Recordset1['Alteraciones_mama']; ?> </option>  
	  	<option value=""></option>
		<option value="Atendido">Atendido</option>
		<option value="Cita asignada">Cita asignada</option>
		<option value="No contesta">No contesta</option>
		<option value="Desafiliado o retirado">Desafiliado o retirado</option>
		<option value="Teléfono fuera de servicio">Teléfono fuera de servicio</option>
		<option value="No vive en la vivienda">No vive en la vivienda</option>
		<option value="Suspendido por falta de pago">Suspendido por falta de pago</option>
		<option value="No aplica">No aplica</option>
		<option value="Documento de identidad errado">Documento de identidad errado</option>
		<option value="No se encuentra">No se encuentra</option>
		<option value="Renuente">Renuente</option>
		<option value="Cita no aceptada por dificultad en desplazamiento por discapacidad">Cita no aceptada por dificultad en desplazamiento por discapacidad</option>
		<option value="Fallecido">Fallecido</option>
		<option value="Cita no cumplida">Cita no cumplida</option>
		<option value="No pertenece a la EPS">No pertenece a la EPS</option>
		<option value="Este usuario no consulta en esta IPS">Este usuario no consulta en esta IPS</option>
        </select>
       </tr>

	</tr>
         <tr valign="baseline">
		<td nowrap="nowrap" align="right"><div align="left"><strong><?php echo utf8_encode('17. Adicciones:')?></strong></div></td>
		<td width="208"><select name="Aseguradora_adicciones" id="Aseguradora_adicciones" title="Aseguradora_adicciones">
		<option value="<?php echo $row_Recordset1['Aseguradora_adicciones']; ?>"> <?php echo $row_Recordset1['Aseguradora_adicciones']; ?> </option>  
	  	<option value=""></option>
		<option value="Atendido">Atendido</option>
		<option value="Cita asignada">Cita asignada</option>
		<option value="No contesta">No contesta</option>
		<option value="Desafiliado o retirado">Desafiliado o retirado</option>
		<option value="Teléfono fuera de servicio">Teléfono fuera de servicio</option>
		<option value="No vive en la vivienda">No vive en la vivienda</option>
		<option value="Suspendido por falta de pago">Suspendido por falta de pago</option>
		<option value="No aplica">No aplica</option>
		<option value="Documento de identidad errado">Documento de identidad errado</option>
		<option value="No se encuentra">No se encuentra</option>
		<option value="Renuente">Renuente</option>
		<option value="Cita no aceptada por dificultad en desplazamiento por discapacidad">Cita no aceptada por dificultad en desplazamiento por discapacidad</option>
		<option value="Fallecido">Fallecido</option>
		<option value="Cita no cumplida">Cita no cumplida</option>
		<option value="No pertenece a la EPS">No pertenece a la EPS</option>
		<option value="Este usuario no consulta en esta IPS">Este usuario no consulta en esta IPS</option>
        </select>
       </tr>       

	   </tr>
         <tr valign="baseline">
		<td nowrap="nowrap" align="right"><div align="left"><strong><?php echo utf8_encode('18. Atención en salud mental EAPB:')?></strong></div></td>
		<td width="208"><select name="Aseguradora_salud_mental" id="Aseguradora_salud_mental" title="Aseguradora_salud_mental">
		<option value="<?php echo $row_Recordset1['Aseguradora_salud_mental']; ?>"> <?php echo $row_Recordset1['Aseguradora_salud_mental']; ?> </option>  
	  	<option value=""></option>
		<option value="Atendido">Atendido</option>
		<option value="Cita asignada">Cita asignada</option>
		<option value="No contesta">No contesta</option>
		<option value="Desafiliado o retirado">Desafiliado o retirado</option>
		<option value="Teléfono fuera de servicio">Teléfono fuera de servicio</option>
		<option value="No vive en la vivienda">No vive en la vivienda</option>
		<option value="Suspendido por falta de pago">Suspendido por falta de pago</option>
		<option value="No aplica">No aplica</option>
		<option value="Documento de identidad errado">Documento de identidad errado</option>
		<option value="No se encuentra">No se encuentra</option>
		<option value="Renuente">Renuente</option>
		<option value="Cita no aceptada por dificultad en desplazamiento por discapacidad">Cita no aceptada por dificultad en desplazamiento por discapacidad</option>
		<option value="Fallecido">Fallecido</option>
		<option value="Cita no cumplida">Cita no cumplida</option>
		<option value="No pertenece a la EPS">No pertenece a la EPS</option>
		<option value="Este usuario no consulta en esta IPS">Este usuario no consulta en esta IPS</option>
        </select>
       </tr>       
	   
         <tr valign="baseline">
		<td nowrap="nowrap" align="right"><div align="left"><strong><?php echo utf8_encode('19. Programa Cardiovascular EAPB:')?></strong></div></td>
		<td width="208"><select name="Programa_cardio" id="Programa_cardio" title="Programa_cardio">
		<option value="<?php echo $row_Recordset1['Programa_cardio']; ?>"> <?php echo $row_Recordset1['Programa_cardio']; ?> </option>  
	  	<option value=""></option>
		<option value="Atendido">Atendido</option>
		<option value="Cita asignada">Cita asignada</option>
		<option value="No contesta">No contesta</option>
		<option value="Desafiliado o retirado">Desafiliado o retirado</option>
		<option value="Teléfono fuera de servicio">Teléfono fuera de servicio</option>
		<option value="No vive en la vivienda">No vive en la vivienda</option>
		<option value="Suspendido por falta de pago">Suspendido por falta de pago</option>
		<option value="No aplica">No aplica</option>
		<option value="Documento de identidad errado">Documento de identidad errado</option>
		<option value="No se encuentra">No se encuentra</option>
		<option value="Renuente">Renuente</option>
		<option value="Cita no aceptada por dificultad en desplazamiento por discapacidad">Cita no aceptada por dificultad en desplazamiento por discapacidad</option>
		<option value="Fallecido">Fallecido</option>
		<option value="Cita no cumplida">Cita no cumplida</option>
		<option value="No pertenece a la EPS">No pertenece a la EPS</option>
		<option value="Este usuario no consulta en esta IPS">Este usuario no consulta en esta IPS</option>
        </select>
       </tr>       
	   <tr valign="baseline">
         <td nowrap="nowrap" align="right"><div align="left"><strong><?php echo utf8_encode('Observacion Ingreso Aseguradoras:')?></strong></div></td>
                 <td> <textarea readonly input id="Observacion_ingreso_aseguradora" name="Observacion_ingreso_aseguradora" value="<?php echo $row_Recordset1['Observacion_ingreso_aseguradora']; ?>" cols="65" rows="5" size="70" maxlength="255" title="Observacion_ingreso_aseguradora"> <?php echo $row_Recordset1['Observacion_ingreso_aseguradora'];?> </textarea>   
       </tr>
	   
	   <tr valign="baseline">
         <td nowrap="nowrap" align="right"><div align="left"><strong><?php echo utf8_encode('Observacion Respuesta Aseguradoras:')?></strong></div></td>
                 <td> <textarea input id="Observacion_aseguradora" name="Observacion_aseguradora" value="<?php echo $row_Recordset1['Observacion_aseguradora']; ?>" cols="65" rows="5" size="70" maxlength="255" title="Observacion_aseguradora"> <?php echo $row_Recordset1['Observacion_aseguradora'];?> </textarea>   
       </tr>
	   
	    <td nowrap="nowrap" align="center"> <div align="center"><strong><?php echo utf8_encode('SECRETARIA DE SALUD:')?></strong></div></td>
	   
	  </tr>
         <tr valign="baseline">
		<td nowrap="nowrap" align="right"><div align="left"><strong><?php echo utf8_encode('20. Sumate a la vida, prevencion del suicidio (ideacion o intento):')?></strong></div></td>
		<td width="208"><select name="Salud_mental" id="Salud_mental" title="Salud_mental">
		<option value="<?php echo $row_Recordset1['Salud_mental']; ?>"> <?php echo $row_Recordset1['Salud_mental']; ?> </option>  
	  	<option value=""></option>
		<option value="Atendido">Atendido</option>
		<option value="Queda en lista de espera">Queda en lista de espera</option>
		<option value="No hay disponibilidad del subsidio">No hay disponibilidad del subsidio</option>
		<option value="No hay disponibilidad del servicio en la fecha">No hay disponibilidad del servicio en la fecha</option>
		<option value="No contesta">No contesta</option>
		<option value="No aplica">No aplica</option>
		<option value="Teléfono fuera de servicios">Teléfono fuera de servicios</option>
		<option value="No vive en la vivienda">No vive en la vivienda</option>
		<option value="No se encuentra">No se encuentra</option>
		<option value="Fallecido">Fallecido</option>
		<option value="Renuente">Renuente</option>
		
        </select>
       </tr>       
	   
	  </tr>
         <tr valign="baseline">
		<td nowrap="nowrap" align="right"><div align="left"><strong><?php echo utf8_encode('21. Consumo sustancias psicoactivas y/o abuso OH:')?></strong></div></td>
		<td width="208"><select name="Adicciones" id="Adicciones" title="Adicciones">
		<option value="<?php echo $row_Recordset1['Adicciones']; ?>"> <?php echo $row_Recordset1['Adicciones']; ?> </option>  
	  	<option value=""></option>
		<option value="Atendido">Atendido</option>
		<option value="Queda en lista de espera">Queda en lista de espera</option>
		<option value="No hay disponibilidad del subsidio">No hay disponibilidad del subsidio</option>
		<option value="No hay disponibilidad del servicio en la fecha">No hay disponibilidad del servicio en la fecha</option>
		<option value="No contesta">No contesta</option>
		<option value="No aplica">No aplica</option>
		<option value="Teléfono fuera de servicios">Teléfono fuera de servicios</option>
		<option value="No vive en la vivienda">No vive en la vivienda</option>
		<option value="No se encuentra">No se encuentra</option>
		<option value="Fallecido">Fallecido</option>
		<option value="Renuente">Renuente</option>
        </select>
       </tr> 

	   </tr>
         <tr valign="baseline">
		<td nowrap="nowrap" align="right"><div align="left"><strong><?php echo utf8_encode('22. Asesoría en Salud Mental:')?></strong></div></td>
		<td width="208"><select name="Ases_psiqui_pac_sin_SGSSS" id="Ases_psiqui_pac_sin_SGSSS" title="Ases_psiqui_pac_sin_SGSSS">
		<option value="<?php echo $row_Recordset1['Ases_psiqui_pac_sin_SGSSS']; ?>"> <?php echo $row_Recordset1['Ases_psiqui_pac_sin_SGSSS']; ?> </option>  
	  	<option value=""></option>
		<option value="Atendido">Atendido</option>
		<option value="Queda en lista de espera">Queda en lista de espera</option>
		<option value="No hay disponibilidad del subsidio">No hay disponibilidad del subsidio</option>
		<option value="No hay disponibilidad del servicio en la fecha">No hay disponibilidad del servicio en la fecha</option>
		<option value="No contesta">No contesta</option>
		<option value="No aplica">No aplica</option>
		<option value="Teléfono fuera de servicios">Teléfono fuera de servicios</option>
		<option value="No vive en la vivienda">No vive en la vivienda</option>
		<option value="No se encuentra">No se encuentra</option>
		<option value="Fallecido">Fallecido</option>
		<option value="Renuente">Renuente</option>
        </select>
       </tr> 

	   </tr>
         <tr valign="baseline">
		<td nowrap="nowrap" align="right"><div align="left"><strong><?php echo utf8_encode('23. Sin SGSSS:')?></strong></div></td>
		<td width="208"><select name="Sin_sgsss" id="Sin_sgsss" title="Sin_sgsss">
		<option value="<?php echo $row_Recordset1['Sin_sgsss']; ?>"> <?php echo $row_Recordset1['Sin_sgsss']; ?> </option>  
	  	<option value=""></option>
		<option value="Atendido">Atendido</option>
		<option value="Queda en lista de espera">Queda en lista de espera</option>
		<option value="No hay disponibilidad del subsidio">No hay disponibilidad del subsidio</option>
		<option value="No hay disponibilidad del servicio en la fecha">No hay disponibilidad del servicio en la fecha</option>
		<option value="No contesta">No contesta</option>
		<option value="No aplica">No aplica</option>
		<option value="Teléfono fuera de servicios">Teléfono fuera de servicios</option>
		<option value="No vive en la vivienda">No vive en la vivienda</option>
		<option value="No se encuentra">No se encuentra</option>
		<option value="Fallecido">Fallecido</option>
		<option value="Renuente">Renuente</option>
        </select>
       </tr>

	   </tr>
         <tr valign="baseline">
		<td nowrap="nowrap" align="right"><div align="left"><strong><?php echo utf8_encode('24. Infestación de Roedores (Comunidad):')?></strong></div></td>
		<td width="208"><select name="Roedores" id="Roedores" title="Roedores">
		<option value="<?php echo $row_Recordset1['Roedores']; ?>"> <?php echo $row_Recordset1['Roedores']; ?> </option>  
	  	<option value=""></option>
		<option value="Atendido">Atendido</option>
		<option value="Queda en lista de espera">Queda en lista de espera</option>
		<option value="No hay disponibilidad del subsidio">No hay disponibilidad del subsidio</option>
		<option value="No hay disponibilidad del servicio en la fecha">No hay disponibilidad del servicio en la fecha</option>
		<option value="No contesta">No contesta</option>
		<option value="No aplica">No aplica</option>
		<option value="Teléfono fuera de servicios">Teléfono fuera de servicios</option>
		<option value="No vive en la vivienda">No vive en la vivienda</option>
		<option value="No se encuentra">No se encuentra</option>
		<option value="Fallecido">Fallecido</option>
		<option value="Renuente">Renuente</option>
        </select>
       </tr>
	   
	   </tr>
         <tr valign="baseline">
		<td nowrap="nowrap" align="right"><div align="left"><strong><?php echo utf8_encode('25. Vectores:')?></strong></div></td>
		<td width="208"><select name="Vectores" id="Vectores" title="Vectores">
		<option value="<?php echo $row_Recordset1['Vectores']; ?>"> <?php echo $row_Recordset1['Vectores']; ?> </option>  
	  	<option value=""></option>
		<option value="Atendido">Atendido</option>
		<option value="Queda en lista de espera">Queda en lista de espera</option>
		<option value="No hay disponibilidad del subsidio">No hay disponibilidad del subsidio</option>
		<option value="No hay disponibilidad del servicio en la fecha">No hay disponibilidad del servicio en la fecha</option>
		<option value="No contesta">No contesta</option>
		<option value="No aplica">No aplica</option>
		<option value="Teléfono fuera de servicios">Teléfono fuera de servicios</option>
		<option value="No vive en la vivienda">No vive en la vivienda</option>
		<option value="No se encuentra">No se encuentra</option>
		<option value="Fallecido">Fallecido</option>
		<option value="Renuente">Renuente</option>
        </select>
       </tr>       
    
       </tr>
         <tr valign="baseline">
		<td nowrap="nowrap" align="right"><div align="left"><strong><?php echo utf8_encode('26. Sintomático Respiratorio (TB):')?></strong></div></td>
		<td width="208"><select name="Sintom_respiratorio" id="Sintom_respiratorio" title="Sintom_respiratorio">
		<option value="<?php echo $row_Recordset1['Sintom_respiratorio']; ?>"> <?php echo $row_Recordset1['Sintom_respiratorio']; ?> </option>  
	  	<option value=""></option>
		<option value="Atendido">Atendido</option>
		<option value="Queda en lista de espera">Queda en lista de espera</option>
		<option value="No hay disponibilidad del subsidio">No hay disponibilidad del subsidio</option>
		<option value="No hay disponibilidad del servicio en la fecha">No hay disponibilidad del servicio en la fecha</option>
		<option value="No contesta">No contesta</option>
		<option value="No aplica">No aplica</option>
		<option value="Teléfono fuera de servicios">Teléfono fuera de servicios</option>
		<option value="No vive en la vivienda">No vive en la vivienda</option>
		<option value="No se encuentra">No se encuentra</option>
		<option value="Fallecido">Fallecido</option>
		<option value="Renuente">Renuente</option>
        </select>
       </tr>       
    
       </tr>
         <tr valign="baseline">
		<td nowrap="nowrap" align="right"><div align="left"><strong><?php echo utf8_encode('27. Curso de Manipulación de alimentos *periodos de inscripcion:')?></strong></div></td>
		<td width="208"><select name="Manipulacion_alimentos" id="Manipulacion_alimentos" title="Manipulacion_alimentos">
		<option value="<?php echo $row_Recordset1['Manipulacion_alimentos']; ?>"> <?php echo $row_Recordset1['Manipulacion_alimentos']; ?> </option>  
	  	<option value=""></option>
		<option value="Atendido">Atendido</option>
		<option value="Queda en lista de espera">Queda en lista de espera</option>
		<option value="No hay disponibilidad del subsidio">No hay disponibilidad del subsidio</option>
		<option value="No hay disponibilidad del servicio en la fecha">No hay disponibilidad del servicio en la fecha</option>
		<option value="No contesta">No contesta</option>
		<option value="No aplica">No aplica</option>
		<option value="Teléfono fuera de servicios">Teléfono fuera de servicios</option>
		<option value="No vive en la vivienda">No vive en la vivienda</option>
		<option value="No se encuentra">No se encuentra</option>
		<option value="Fallecido">Fallecido</option>
		<option value="Renuente">Renuente</option>
        </select>
       </tr>       
	 
       </tr>
         <tr valign="baseline">
		<td nowrap="nowrap" align="right"><div align="left"><strong><?php echo utf8_encode('28. Curso de Bioseguridad *periodos de inscripcion:')?></strong></div></td>
		<td width="208"><select name="Bioseguridad" id="Bioseguridad" title="Bioseguridad">
		<option value="<?php echo $row_Recordset1['Bioseguridad']; ?>"> <?php echo $row_Recordset1['Bioseguridad']; ?> </option>  
	  	<option value=""></option>
		<option value="Atendido">Atendido</option>
		<option value="Queda en lista de espera">Queda en lista de espera</option>
		<option value="No hay disponibilidad del subsidio">No hay disponibilidad del subsidio</option>
		<option value="No hay disponibilidad del servicio en la fecha">No hay disponibilidad del servicio en la fecha</option>
		<option value="No contesta">No contesta</option>
		<option value="No aplica">No aplica</option>
		<option value="Teléfono fuera de servicios">Teléfono fuera de servicios</option>
		<option value="No vive en la vivienda">No vive en la vivienda</option>
		<option value="No se encuentra">No se encuentra</option>
		<option value="Fallecido">Fallecido</option>
		<option value="Renuente">Renuente</option>
        </select>
       </tr>     
	
       </tr>
         <tr valign="baseline">
		<td nowrap="nowrap" align="right"><div align="left"><strong><?php echo utf8_encode('29. Deficientes condiciones higiénico sanitarias y/o humedades graves en viviendas:')?></strong></div></td>
		<td width="208"><select name="Defi_con_hig_san_hume" id="Defi_con_hig_san_hume" title="Defi_con_hig_san_hume">
		<option value="<?php echo $row_Recordset1['Defi_con_hig_san_hume']; ?>"> <?php echo $row_Recordset1['Defi_con_hig_san_hume']; ?> </option>  
	  	<option value=""></option>
		<option value="Atendido">Atendido</option>
		<option value="Queda en lista de espera">Queda en lista de espera</option>
		<option value="No hay disponibilidad del subsidio">No hay disponibilidad del subsidio</option>
		<option value="No hay disponibilidad del servicio en la fecha">No hay disponibilidad del servicio en la fecha</option>
		<option value="No contesta">No contesta</option>
		<option value="No aplica">No aplica</option>
		<option value="Teléfono fuera de servicios">Teléfono fuera de servicios</option>
		<option value="No vive en la vivienda">No vive en la vivienda</option>
		<option value="No se encuentra">No se encuentra</option>
		<option value="Fallecido">Fallecido</option>
		<option value="Renuente">Renuente</option>
        </select>
       </tr>     
	
       </tr>
         <tr valign="baseline">
		<td nowrap="nowrap" align="right"><div align="left"><strong><?php echo utf8_encode('30. Vacunación antirrábica caninos y felinos:')?></strong></div></td>
		<td width="208"><select name="Vacu_anti_can_fel" id="Vacu_anti_can_fel" title="Vacu_anti_can_fel">
		<option value="<?php echo $row_Recordset1['Vacu_anti_can_fel']; ?>"> <?php echo $row_Recordset1['Vacu_anti_can_fel']; ?> </option>  
	  	<option value=""></option>
		<option value="Atendido">Atendido</option>
		<option value="Queda en lista de espera">Queda en lista de espera</option>
		<option value="No hay disponibilidad del subsidio">No hay disponibilidad del subsidio</option>
		<option value="No hay disponibilidad del servicio en la fecha">No hay disponibilidad del servicio en la fecha</option>
		<option value="No contesta">No contesta</option>
		<option value="No aplica">No aplica</option>
		<option value="Teléfono fuera de servicios">Teléfono fuera de servicios</option>
		<option value="No vive en la vivienda">No vive en la vivienda</option>
		<option value="No se encuentra">No se encuentra</option>
		<option value="Fallecido">Fallecido</option>
		<option value="Renuente">Renuente</option>
        </select>
       </tr>     
	
       </tr>
         <tr valign="baseline">
		<td nowrap="nowrap" align="right"><div align="left"><strong><?php echo utf8_encode('31. Red de lactancia materna:')?></strong></div></td>
		<td width="208"><select name="Red_lactancia" id="Red_lactancia" title="Red_lactancia">
		<option value="<?php echo $row_Recordset1['Red_lactancia']; ?>"> <?php echo $row_Recordset1['Red_lactancia']; ?> </option>  
	  	<option value=""></option>
		<option value="Atendido">Atendido</option>
		<option value="Queda en lista de espera">Queda en lista de espera</option>
		<option value="No hay disponibilidad del subsidio">No hay disponibilidad del subsidio</option>
		<option value="No hay disponibilidad del servicio en la fecha">No hay disponibilidad del servicio en la fecha</option>
		<option value="No contesta">No contesta</option>
		<option value="No aplica">No aplica</option>
		<option value="Teléfono fuera de servicios">Teléfono fuera de servicios</option>
		<option value="No vive en la vivienda">No vive en la vivienda</option>
		<option value="No se encuentra">No se encuentra</option>
		<option value="Fallecido">Fallecido</option>
		<option value="Renuente">Renuente</option>
        </select>
       </tr>       
    
	    </tr>
         <tr valign="baseline">
		<td nowrap="nowrap" align="right"><div align="left"><strong><?php echo utf8_encode('32. Programa CAMI, Complemetación Alimentaria Materno Infantil.:')?></strong></div></td>
		<td width="208"><select name="Progra_CAMI" id="Progra_CAMI" title="Progra_CAMI">
		<option value="<?php echo $row_Recordset1['Progra_CAMI']; ?>"> <?php echo $row_Recordset1['Progra_CAMI']; ?> </option>  
	  	<option value=""></option>
		<option value="Atendido">Atendido</option>
		<option value="Queda en lista de espera">Queda en lista de espera</option>
		<option value="No hay disponibilidad del subsidio">No hay disponibilidad del subsidio</option>
		<option value="No hay disponibilidad del servicio en la fecha">No hay disponibilidad del servicio en la fecha</option>
		<option value="No contesta">No contesta</option>
		<option value="No aplica">No aplica</option>
		<option value="Teléfono fuera de servicios">Teléfono fuera de servicios</option>
		<option value="No vive en la vivienda">No vive en la vivienda</option>
		<option value="No se encuentra">No se encuentra</option>
		<option value="Fallecido">Fallecido</option>
		<option value="Renuente">Renuente</option>
        </select>
       </tr>       
    
	    </tr>

         <tr valign="baseline">
		<td nowrap="nowrap" align="right"><div align="left"><strong><?php echo utf8_encode('33. Salud Visual (periodo de inscripcion):')?></strong></div></td>
		<td width="208"><select name="Ver_mejor" id="Ver_mejor" title="Ver_mejor">
		<option value="<?php echo $row_Recordset1['Ver_mejor']; ?>"> <?php echo $row_Recordset1['Ver_mejor']; ?> </option>  
	  	<option value=""></option>
		<option value="Atendido">Atendido</option>
		<option value="Queda en lista de espera">Queda en lista de espera</option>
		<option value="No hay disponibilidad del subsidio">No hay disponibilidad del subsidio</option>
		<option value="No hay disponibilidad del servicio en la fecha">No hay disponibilidad del servicio en la fecha</option>
		<option value="No contesta">No contesta</option>
		<option value="No aplica">No aplica</option>
		<option value="Teléfono fuera de servicios">Teléfono fuera de servicios</option>
		<option value="No vive en la vivienda">No vive en la vivienda</option>
		<option value="No se encuentra">No se encuentra</option>
		<option value="Fallecido">Fallecido</option>
		<option value="Renuente">Renuente</option>
        </select>
       </tr>       
	   
	   </tr>
         <tr valign="baseline">
		<td nowrap="nowrap" align="right"><div align="left"><strong><?php echo utf8_encode('34. Salud Oral (periodo de inscripcion):')?></strong></div></td>
		<td width="208"><select name="Sonreir_mejor" id="Sonreir_mejor" title="Sonreir_mejor">
		<option value="<?php echo $row_Recordset1['Sonreir_mejor']; ?>"> <?php echo $row_Recordset1['Sonreir_mejor']; ?> </option>  
	  	<option value=""></option>
		<option value="Atendido">Atendido</option>
		<option value="Queda en lista de espera">Queda en lista de espera</option>
		<option value="No hay disponibilidad del subsidio">No hay disponibilidad del subsidio</option>
		<option value="No hay disponibilidad del servicio en la fecha">No hay disponibilidad del servicio en la fecha</option>
		<option value="No contesta">No contesta</option>
		<option value="No aplica">No aplica</option>
		<option value="Teléfono fuera de servicios">Teléfono fuera de servicios</option>
		<option value="No vive en la vivienda">No vive en la vivienda</option>
		<option value="No se encuentra">No se encuentra</option>
		<option value="Fallecido">Fallecido</option>
		<option value="Renuente">Renuente</option>
        </select>
       </tr>      
	   
	</tr>
         <tr valign="baseline">
		<td nowrap="nowrap" align="right"><div align="left"><strong><?php echo utf8_encode('36. Centro de Ayudas Sociales (Equipos locomocion y pañales):')?></strong></div></td>
		<td width="208"><select name="Ayuda_social" id="Ayuda_social" title="Ayuda_social">
		<option value="<?php echo $row_Recordset1['Ayuda_social']; ?>"> <?php echo $row_Recordset1['Ayuda_social']; ?> </option>  
	  	<option value=""></option>
		<option value="Atendido">Atendido</option>
		<option value="Queda en lista de espera">Queda en lista de espera</option>
		<option value="No hay disponibilidad del subsidio">No hay disponibilidad del subsidio</option>
		<option value="No hay disponibilidad del servicio en la fecha">No hay disponibilidad del servicio en la fecha</option>
		<option value="No contesta">No contesta</option>
		<option value="No aplica">No aplica</option>
		<option value="Teléfono fuera de servicios">Teléfono fuera de servicios</option>
		<option value="No vive en la vivienda">No vive en la vivienda</option>
		<option value="No se encuentra">No se encuentra</option>
		<option value="Fallecido">Fallecido</option>
		<option value="Renuente">Renuente</option>
        </select>
       </tr> 
	
	</tr>
         <tr valign="baseline">
		<td nowrap="nowrap" align="right"><div align="left"><strong><?php echo utf8_encode('37. Red cuidadores (zonas 3, 6, 7, 8 y 9) *periodos de inscripcion:')?></strong></div></td>
		<td width="208"><select name="Red_cuidadores" id="Red_cuidadores" title="Red_cuidadores">
		<option value="<?php echo $row_Recordset1['Red_cuidadores']; ?>"> <?php echo $row_Recordset1['Red_cuidadores']; ?> </option>  
	  	<option value=""></option>
		<option value="Atendido">Atendido</option>
		<option value="Queda en lista de espera">Queda en lista de espera</option>
		<option value="No hay disponibilidad del subsidio">No hay disponibilidad del subsidio</option>
		<option value="No hay disponibilidad del servicio en la fecha">No hay disponibilidad del servicio en la fecha</option>
		<option value="No contesta">No contesta</option>
		<option value="No aplica">No aplica</option>
		<option value="Teléfono fuera de servicios">Teléfono fuera de servicios</option>
		<option value="No vive en la vivienda">No vive en la vivienda</option>
		<option value="No se encuentra">No se encuentra</option>
		<option value="Fallecido">Fallecido</option>
		<option value="Renuente">Renuente</option>
        </select>
       </tr> 
	
	</tr>

         <tr valign="baseline">
		<td nowrap="nowrap" align="right"><div align="left"><strong><?php echo utf8_encode('40. Certificacion de Discapacidad:')?></strong></div></td>
		<td width="208"><select name="Cer_Discapacidad" id="Cer_Discapacidad" title="Cer_Discapacidad">
		<option value="<?php echo $row_Recordset1['Cer_Discapacidad']; ?>"> <?php echo $row_Recordset1['Cer_Discapacidad']; ?> </option>  
	  	<option value=""></option>
		<option value="Atendido">Atendido</option>
		<option value="Queda en lista de espera">Queda en lista de espera</option>
		<option value="No hay disponibilidad del subsidio">No hay disponibilidad del subsidio</option>
		<option value="No hay disponibilidad del servicio en la fecha">No hay disponibilidad del servicio en la fecha</option>
		<option value="No contesta">No contesta</option>
		<option value="No aplica">No aplica</option>
		<option value="Teléfono fuera de servicios">Teléfono fuera de servicios</option>
		<option value="No vive en la vivienda">No vive en la vivienda</option>
		<option value="No se encuentra">No se encuentra</option>
		<option value="Fallecido">Fallecido</option>
		<option value="Renuente">Renuente</option>
        </select>
       </tr> 
	
	</tr>

	<tr valign="baseline">
         <td nowrap="nowrap" align="right"><div align="left"><strong><?php echo utf8_encode('Observacion Ingreso Secretaria de Salud:')?></strong></div></td>
                 <td> <textarea readonly input id="Observacion_ingreso_salud" name="Observacion_ingreso_salud" value="<?php echo $row_Recordset1['Observacion_ingreso_salud']; ?>" cols="65" rows="5" size="70" maxlength="255" title="Observacion_ingreso_salud"> <?php echo $row_Recordset1['Observacion_ingreso_salud'];?> </textarea>   
   </tr>
	
	   <td nowrap="nowrap" align="center"> <div align="center"><strong>HMUA:</strong></div></td>
	  
         <tr valign="baseline">
		<td nowrap="nowrap" align="right"><div align="left"><strong><?php echo utf8_encode('35. Programa de Enfer Cron PIC (HTA,DM,EPOC,Obesidad):')?></strong></div></td>
		<td width="208"><select name="Enfermedad_cronica" id="Enfermedad_cronica" title="Enfermedad_cronica">
		<option value="<?php echo $row_Recordset1['Enfermedad_cronica']; ?>"> <?php echo $row_Recordset1['Enfermedad_cronica']; ?> </option>  
	  	<option value=""></option>
		<option value="Atendido">Atendido</option>
		<option value="Queda en lista de espera">Queda en lista de espera</option>
		<option value="No hay disponibilidad del subsidio">No hay disponibilidad del subsidio</option>
		<option value="No hay disponibilidad del servicio en la fecha">No hay disponibilidad del servicio en la fecha</option>
		<option value="No contesta">No contesta</option>
		<option value="No aplica">No aplica</option>
		<option value="Teléfono fuera de servicios">Teléfono fuera de servicios</option>
		<option value="No vive en la vivienda">No vive en la vivienda</option>
		<option value="No se encuentra">No se encuentra</option>
		<option value="Fallecido">Fallecido</option>
		<option value="Renuente">Renuente</option>
        </select>
       </tr>       
    
     </tr>
         <tr valign="baseline">
		<td nowrap="nowrap" align="right"><div align="left"><strong><?php echo utf8_encode('38. Pruebas rápidas VIH- Sífilis- HB (HsH-TRANS-TS)- PIC:')?></strong></div></td>
		<td width="208"><select name="Prue_rap_VIH_Sif_HB" id="Prue_rap_VIH_Sif_HB" title="Prue_rap_VIH_Sif_HB">
		<option value="<?php echo $row_Recordset1['Prue_rap_VIH_Sif_HB']; ?>"> <?php echo $row_Recordset1['Prue_rap_VIH_Sif_HB']; ?> </option>  
	  	<option value=""></option>
		<option value="Atendido">Atendido</option>
		<option value="Queda en lista de espera">Queda en lista de espera</option>
		<option value="No hay disponibilidad del subsidio">No hay disponibilidad del subsidio</option>
		<option value="No hay disponibilidad del servicio en la fecha">No hay disponibilidad del servicio en la fecha</option>
		<option value="No contesta">No contesta</option>
		<option value="No aplica">No aplica</option>
		<option value="Teléfono fuera de servicios">Teléfono fuera de servicios</option>
		<option value="No vive en la vivienda">No vive en la vivienda</option>
		<option value="No se encuentra">No se encuentra</option>
		<option value="Fallecido">Fallecido</option>
		<option value="Renuente">Renuente</option>
        </select>
       </tr>       
    
     </tr>
         <tr valign="baseline">
		<td nowrap="nowrap" align="right"><div align="left"><strong><?php echo utf8_encode('39. Asesorías en SSyR - PIC:')?></strong></div></td>
		<td width="208"><select name="Ase_SSyR_PIC" id="Ase_SSyR_PIC" title="Ase_SSyR_PIC">
		<option value="<?php echo $row_Recordset1['Ase_SSyR_PIC']; ?>"> <?php echo $row_Recordset1['Ase_SSyR_PIC']; ?> </option>  
	  	<option value=""></option>
		<option value="Atendido">Atendido</option>
		<option value="Queda en lista de espera">Queda en lista de espera</option>
		<option value="No hay disponibilidad del subsidio">No hay disponibilidad del subsidio</option>
		<option value="No hay disponibilidad del servicio en la fecha">No hay disponibilidad del servicio en la fecha</option>
		<option value="No contesta">No contesta</option>
		<option value="No aplica">No aplica</option>
		<option value="Teléfono fuera de servicios">Teléfono fuera de servicios</option>
		<option value="No vive en la vivienda">No vive en la vivienda</option>
		<option value="No se encuentra">No se encuentra</option>
		<option value="Fallecido">Fallecido</option>
		<option value="Renuente">Renuente</option>
        </select>
       </tr>       
    
     </tr>
	
	  <td nowrap="nowrap" align="center"> <div align="center"><strong><?php echo utf8_encode('SECRETARIA DE EDUCACIÓN:')?></strong></div></td>
       
       </tr>
        <tr valign="baseline">
		<td nowrap="nowrap" align="right"><div align="left"><strong><?php echo utf8_encode('41. Educación: Programa de Atencion Integral a la Primera Infancia (< 5 años).:')?></strong></div></td>
		<td width="208"><select name="Educacion_primaria" id="Educacion_primaria" title="Educacion_primaria">
		<option value="<?php echo $row_Recordset1['Educacion_primaria']; ?>"> <?php echo $row_Recordset1['Educacion_primaria']; ?> </option>  
	  	<option value=""></option>
		<option value="Atendido">Atendido</option>
		<option value="Queda en lista de espera">Queda en lista de espera</option>
		<option value="No hay disponibilidad del subsidio">No hay disponibilidad del subsidio</option>
		<option value="No hay disponibilidad del servicio en la fecha">No hay disponibilidad del servicio en la fecha</option>
		<option value="No contesta">No contesta</option>
		<option value="No aplica">No aplica</option>
		<option value="Teléfono fuera de servicios">Teléfono fuera de servicios</option>
		<option value="No vive en la vivienda">No vive en la vivienda</option>
		<option value="No se encuentra">No se encuentra</option>
		<option value="Fallecido">Fallecido</option>
		<option value="Renuente">Renuente</option>
        </select>
       </tr>    
      
	  </tr>
        <tr valign="baseline">
		<td nowrap="nowrap" align="right"><div align="left"><strong><?php echo utf8_encode('42. Educacion regular de transicion a once (6 ños a 16 años).:')?></strong></div></td>
		<td width="208"><select name="Educacion_secundaria" id="Educacion_secundaria" title="Educacion_secundaria">
		<option value="<?php echo $row_Recordset1['Educacion_secundaria']; ?>"> <?php echo $row_Recordset1['Educacion_secundaria']; ?> </option>  
	  	<option value=""></option>
		<option value="Atendido">Atendido</option>
		<option value="Queda en lista de espera">Queda en lista de espera</option>
		<option value="No hay disponibilidad del subsidio">No hay disponibilidad del subsidio</option>
		<option value="No hay disponibilidad del servicio en la fecha">No hay disponibilidad del servicio en la fecha</option>
		<option value="No contesta">No contesta</option>
		<option value="No aplica">No aplica</option>
		<option value="Teléfono fuera de servicios">Teléfono fuera de servicios</option>
		<option value="No vive en la vivienda">No vive en la vivienda</option>
		<option value="No se encuentra">No se encuentra</option>
		<option value="Fallecido">Fallecido</option>
		<option value="Renuente">Renuente</option>
        </select>
       </tr>
	  </tr>
        <tr valign="baseline">
		<td nowrap="nowrap" align="right"><div align="left"><strong><?php echo utf8_encode('43. Educación Ciclos Lectivos Especiales (CLEI): adultos o personas en condicion de extra edad.:')?></strong></div></td>
		<td width="208"><select name="Edu_cic_lec_esp" id="Edu_cic_lec_esp" title="Edu_cic_lec_esp">
		<option value="<?php echo $row_Recordset1['Edu_cic_lec_esp']; ?>"> <?php echo $row_Recordset1['Edu_cic_lec_esp']; ?> </option>  
	  	<option value=""></option>
		<option value="Atendido">Atendido</option>
		<option value="Queda en lista de espera">Queda en lista de espera</option>
		<option value="No hay disponibilidad del subsidio">No hay disponibilidad del subsidio</option>
		<option value="No hay disponibilidad del servicio en la fecha">No hay disponibilidad del servicio en la fecha</option>
		<option value="No contesta">No contesta</option>
		<option value="No aplica">No aplica</option>
		<option value="Teléfono fuera de servicios">Teléfono fuera de servicios</option>
		<option value="No vive en la vivienda">No vive en la vivienda</option>
		<option value="No se encuentra">No se encuentra</option>
		<option value="Fallecido">Fallecido</option>
		<option value="Renuente">Renuente</option>
        </select>
       </tr>
	  </tr>
     
        <td nowrap="nowrap" align="center"> <div align="center"><strong><?php echo utf8_encode('SECRETARIA DE DESARROLLO ECONOMICO:')?></strong></div></td>
       
	  </tr>
        <tr valign="baseline">
		<td nowrap="nowrap" align="right"><div align="left"><strong><?php echo utf8_encode('44. Formación para el emprendimiento:')?></strong></div></td>
		<td width="208"><select name="Emprendimiento" id="Emprendimiento" title="Emprendimiento">
		<option value="<?php echo $row_Recordset1['Emprendimiento']; ?>"> <?php echo $row_Recordset1['Emprendimiento']; ?> </option>  
	  	<option value=""></option>
		<option value="Atendido">Atendido</option>
		<option value="Queda en lista de espera">Queda en lista de espera</option>
		<option value="No hay disponibilidad del subsidio">No hay disponibilidad del subsidio</option>
		<option value="No hay disponibilidad del servicio en la fecha">No hay disponibilidad del servicio en la fecha</option>
		<option value="No contesta">No contesta</option>
		<option value="No aplica">No aplica</option>
		<option value="Teléfono fuera de servicios">Teléfono fuera de servicios</option>
		<option value="No vive en la vivienda">No vive en la vivienda</option>
		<option value="No se encuentra">No se encuentra</option>
		<option value="Fallecido">Fallecido</option>
		<option value="Renuente">Renuente</option>
        </select>
       </tr>

	  </tr>
        <tr valign="baseline">
		<td nowrap="nowrap" align="right"><div align="left"><strong><?php echo utf8_encode('45. Capacitación para el empleo:')?></strong></div></td>
		<td width="208"><select name="Cap_empleo" id="Cap_empleo" title="Cap_empleo">
		<option value="<?php echo $row_Recordset1['Cap_empleo']; ?>"> <?php echo $row_Recordset1['Cap_empleo']; ?> </option>  
	  	<option value=""></option>
		<option value="Atendido">Atendido</option>
		<option value="Queda en lista de espera">Queda en lista de espera</option>
		<option value="No hay disponibilidad del subsidio">No hay disponibilidad del subsidio</option>
		<option value="No hay disponibilidad del servicio en la fecha">No hay disponibilidad del servicio en la fecha</option>
		<option value="No contesta">No contesta</option>
		<option value="No aplica">No aplica</option>
		<option value="Teléfono fuera de servicios">Teléfono fuera de servicios</option>
		<option value="No vive en la vivienda">No vive en la vivienda</option>
		<option value="No se encuentra">No se encuentra</option>
		<option value="Fallecido">Fallecido</option>
		<option value="Renuente">Renuente</option>
        </select>
       </tr>

        <tr valign="baseline">
		<td nowrap="nowrap" align="right"><div align="left"><strong><?php echo utf8_encode('46. Agencia pública de empleo (Intermediación laboral):')?></strong></div></td>
		<td width="208"><select name="Age_empleo" id="Age_empleo" title="Age_empleo">
		<option value="<?php echo $row_Recordset1['Age_empleo']; ?>"> <?php echo $row_Recordset1['Age_empleo']; ?> </option>  
	  	<option value=""></option>
		<option value="Atendido">Atendido</option>
		<option value="Queda en lista de espera">Queda en lista de espera</option>
		<option value="No hay disponibilidad del subsidio">No hay disponibilidad del subsidio</option>
		<option value="No hay disponibilidad del servicio en la fecha">No hay disponibilidad del servicio en la fecha</option>
		<option value="No contesta">No contesta</option>
		<option value="No aplica">No aplica</option>
		<option value="Teléfono fuera de servicios">Teléfono fuera de servicios</option>
		<option value="No vive en la vivienda">No vive en la vivienda</option>
		<option value="No se encuentra">No se encuentra</option>
		<option value="Fallecido">Fallecido</option>
		<option value="Renuente">Renuente</option>
        </select>
       </tr>

        <tr valign="baseline">
		<td nowrap="nowrap" align="right"><div align="left"><strong><?php echo utf8_encode('47. Círculos solidarios (microfinanzas para emprendedores):')?></strong></div></td>
		<td width="208"><select name="Cir_solidarios" id="Cir_solidarios" title="Cir_solidarios">
		<option value="<?php echo $row_Recordset1['Cir_solidarios']; ?>"> <?php echo $row_Recordset1['Cir_solidarios']; ?> </option>  
	  	<option value=""></option>
		<option value="Atendido">Atendido</option>
		<option value="Queda en lista de espera">Queda en lista de espera</option>
		<option value="No hay disponibilidad del subsidio">No hay disponibilidad del subsidio</option>
		<option value="No hay disponibilidad del servicio en la fecha">No hay disponibilidad del servicio en la fecha</option>
		<option value="No contesta">No contesta</option>
		<option value="No aplica">No aplica</option>
		<option value="Teléfono fuera de servicios">Teléfono fuera de servicios</option>
		<option value="No vive en la vivienda">No vive en la vivienda</option>
		<option value="No se encuentra">No se encuentra</option>
		<option value="Fallecido">Fallecido</option>
		<option value="Renuente">Renuente</option>
        </select>
       </tr>
	   
		 <td nowrap="nowrap" align="center"> <div align="center"><strong><?php echo utf8_encode('SECRETARIA DE LA MUJER:')?></strong></div></td>
		
       </tr>
        <tr valign="baseline">
		<td nowrap="nowrap" align="right"><div align="left"><strong><?php echo utf8_encode('48.Secretaría de la Mujer: Asesoría jurídica y psicológica con enfoque de género (mujeres violentadas):')?></strong></div></td>
		<td width="208"><select name="Sec_muj_asesoria" id="Sec_muj_asesoria" title="Sec_muj_asesoria">
		<option value="<?php echo $row_Recordset1['Sec_muj_asesoria']; ?>"> <?php echo $row_Recordset1['Sec_muj_asesoria']; ?> </option>  
	  	<option value=""></option>
		<option value="Atendido">Atendido</option>
		<option value="Queda en lista de espera">Queda en lista de espera</option>
		<option value="No hay disponibilidad del subsidio">No hay disponibilidad del subsidio</option>
		<option value="No hay disponibilidad del servicio en la fecha">No hay disponibilidad del servicio en la fecha</option>
		<option value="No contesta">No contesta</option>
		<option value="No aplica">No aplica</option>
		<option value="Teléfono fuera de servicios">Teléfono fuera de servicios</option>
		<option value="No vive en la vivienda">No vive en la vivienda</option>
		<option value="No se encuentra">No se encuentra</option>
		<option value="Fallecido">Fallecido</option>
		<option value="Renuente">Renuente</option>
        </select>
       </tr>
      
      </tr>
        <tr valign="baseline">
		<td nowrap="nowrap" align="right"><div align="left"><strong><?php echo utf8_encode('49. Embarazo en adolescente:')?></strong></div></td>
		<td width="208"><select name="Embarazo_adolescente" id="Embarazo_adolescente" title="Embarazo_adolescente">
		<option value="<?php echo $row_Recordset1['Embarazo_adolescente']; ?>"> <?php echo $row_Recordset1['Embarazo_adolescente']; ?> </option>  
	  	<option value=""></option>
		<option value="Atendido">Atendido</option>
		<option value="Queda en lista de espera">Queda en lista de espera</option>
		<option value="No hay disponibilidad del subsidio">No hay disponibilidad del subsidio</option>
		<option value="No hay disponibilidad del servicio en la fecha">No hay disponibilidad del servicio en la fecha</option>
		<option value="No contesta">No contesta</option>
		<option value="No aplica">No aplica</option>
		<option value="Teléfono fuera de servicios">Teléfono fuera de servicios</option>
		<option value="No vive en la vivienda">No vive en la vivienda</option>
		<option value="No se encuentra">No se encuentra</option>
		<option value="Fallecido">Fallecido</option>
		<option value="Renuente">Renuente</option>
        </select>
       </tr>
      
      </tr>
        <tr valign="baseline">
		<td nowrap="nowrap" align="right"><div align="left"><strong><?php echo utf8_encode('50. Empoderamiento y autonomía económica de las mujeres (víctimas de violencia - madres cabeza de familia):')?></strong></div></td>
		<td width="208"><select name="Empoderamiento_mujer" id="Empoderamiento_mujer" title="Empoderamiento_mujer">
		<option value="<?php echo $row_Recordset1['Empoderamiento_mujer']; ?>"> <?php echo $row_Recordset1['Empoderamiento_mujer']; ?> </option>  
	  	<option value=""></option>
		<option value="Atendido">Atendido</option>
		<option value="Queda en lista de espera">Queda en lista de espera</option>
		<option value="No hay disponibilidad del subsidio">No hay disponibilidad del subsidio</option>
		<option value="No hay disponibilidad del servicio en la fecha">No hay disponibilidad del servicio en la fecha</option>
		<option value="No contesta">No contesta</option>
		<option value="No aplica">No aplica</option>
		<option value="Teléfono fuera de servicios">Teléfono fuera de servicios</option>
		<option value="No vive en la vivienda">No vive en la vivienda</option>
		<option value="No se encuentra">No se encuentra</option>
		<option value="Fallecido">Fallecido</option>
		<option value="Renuente">Renuente</option>
        </select>
       </tr>
	   
        <td nowrap="nowrap" align="center"> <div align="center"><strong><?php echo utf8_encode('SECRETARIA DE BIENESTAR SOCIAL:')?></strong></div></td>
      
	</tr>
        <tr valign="baseline">
		<td nowrap="nowrap" align="right"><div align="left"><strong><?php echo utf8_encode('51. Comedores  comunitarios:')?></strong></div></td>
		<td width="208"><select name="Comedores" id="Comedores" title="Comedores">
		<option value="<?php echo $row_Recordset1['Comedores']; ?>"> <?php echo $row_Recordset1['Comedores']; ?> </option>  
	  	<option value=""></option>
		<option value="Atendido">Atendido</option>
		<option value="Queda en lista de espera">Queda en lista de espera</option>
		<option value="No hay disponibilidad del subsidio">No hay disponibilidad del subsidio</option>
		<option value="No hay disponibilidad del servicio en la fecha">No hay disponibilidad del servicio en la fecha</option>
		<option value="No contesta">No contesta</option>
		<option value="No aplica">No aplica</option>
		<option value="Teléfono fuera de servicios">Teléfono fuera de servicios</option>
		<option value="No vive en la vivienda">No vive en la vivienda</option>
		<option value="No se encuentra">No se encuentra</option>
		<option value="Fallecido">Fallecido</option>
		<option value="Renuente">Renuente</option>
        </select>
       </tr>

	  </tr>
        <tr valign="baseline">
		<td nowrap="nowrap" align="right"><div align="left"><strong><?php echo utf8_encode('52. Programa Discapacidad:')?></strong></div></td>
		<td width="208"><select name="Discapacidad" id="Discapacidad" title="Discapacidad">
		<option value="<?php echo $row_Recordset1['Discapacidad']; ?>"> <?php echo $row_Recordset1['Discapacidad']; ?> </option>  
	  	<option value=""></option>
		<option value="Atendido">Atendido</option>
		<option value="Queda en lista de espera">Queda en lista de espera</option>
		<option value="No hay disponibilidad del subsidio">No hay disponibilidad del subsidio</option>
		<option value="No hay disponibilidad del servicio en la fecha">No hay disponibilidad del servicio en la fecha</option>
		<option value="No contesta">No contesta</option>
		<option value="No aplica">No aplica</option>
		<option value="Teléfono fuera de servicios">Teléfono fuera de servicios</option>
		<option value="No vive en la vivienda">No vive en la vivienda</option>
		<option value="No se encuentra">No se encuentra</option>
		<option value="Fallecido">Fallecido</option>
		<option value="Renuente">Renuente</option>
        </select>
       </tr>

    </tr>

        <tr valign="baseline">
		<td nowrap="nowrap" align="right"><div align="left"><strong><?php echo utf8_encode('53.Encuesta SISBEN:')?></strong></div></td>
		<td width="208"><select name="Encuesta_SISBEN" id="Encuesta_SISBEN" title="Encuesta_SISBEN">
		<option value="<?php echo $row_Recordset1['Encuesta_SISBEN']; ?>"> <?php echo $row_Recordset1['Encuesta_SISBEN']; ?> </option>  
	  	<option value=""></option>
		<option value="Atendido">Atendido</option>
		<option value="Queda en lista de espera">Queda en lista de espera</option>
		<option value="No hay disponibilidad del subsidio">No hay disponibilidad del subsidio</option>
		<option value="No hay disponibilidad del servicio en la fecha">No hay disponibilidad del servicio en la fecha</option>
		<option value="No contesta">No contesta</option>
		<option value="No aplica">No aplica</option>
		<option value="Teléfono fuera de servicios">Teléfono fuera de servicios</option>
		<option value="No vive en la vivienda">No vive en la vivienda</option>
		<option value="No se encuentra">No se encuentra</option>
		<option value="Fallecido">Fallecido</option>
		<option value="Renuente">Renuente</option>
        </select>
       </tr>

<tr valign="baseline">
      <td nowrap="nowrap" align="right">&nbsp;</td>
    <td><input type="submit" value="ACTUALIZAR REGISTRO" />    </tr>
  </table>
  <input type="hidden" name="MM_insert" value="form1" />
</form>
  <p><a href="Principal.php">principal</a></p>

</body>
</html>
<?php
mysqli_free_result($Recordset1);
?>
