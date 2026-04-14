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
	
	function enviar()
	{

		if (document.getElementById('Identificacion').value == "")
		{
			alerta(document.getElementById('Identificaci?n no puede ser vac?a'));
					return false;
		}
		
		// primero se habilita todos los combos para que no tenga problema para la actualizacion, teniendo en cuenta que en el campo se coloca disabel cuando no se necesita actualizar
		document.getElementById('Aten_prim_infa').disabled = ''; // habilitado
		document.getElementById('Pro_AIEPI').disabled = ''; // habilitado

		document.getElementById('Aten_Infancia').disabled = ''; // habilitado
		document.getElementById('Aten_Adolescente').disabled = ''; // habilitado
		document.getElementById('Joven').disabled = ''; // habilitado
		document.getElementById('Aten_adultez').disabled = ''; // habilitado
		document.getElementById('Adulto').disabled = ''; // habilitado
		document.getElementById('Planificacion').disabled = ''; // habilitado
		document.getElementById('Embarazo').disabled = ''; // habilitado
		document.getElementById('Cuello_uterino').disabled = ''; // habilitado
		document.getElementById('Dete_cancer_pros').disabled = ''; // habilitado
		document.getElementById('Dete_cancer_colon').disabled = ''; // habilitado

		document.getElementById('Salud_oral').disabled = ''; // habilitado
		document.getElementById('Vacunacion').disabled = ''; // habilitado
		document.getElementById('Agudeza_visual').disabled = ''; // habilitado
		document.getElementById('Alteraciones_mama').disabled = ''; // habilitado
		document.getElementById('Aseguradora_adicciones').disabled = ''; // habilitado
		document.getElementById('Aseguradora_salud_mental').disabled = ''; // habilitado
		document.getElementById('Programa_cardio').disabled = ''; // habilitado
		document.getElementById('Observacion_ingreso_aseguradora').disabled = ''; // habilitado
		document.getElementById('Observacion_aseguradora').disabled = ''; // habilitado
		
		// segundo y despues de que esten habilitados, se hace el submit
		document.form1.submit();
	}
		
</script>
</head>

<?php
session_start();

require_once('Connections/remision.php');
mysqli_select_db($remision, $database_remision);

$editFormAction = "Actualiza_remision_2_eps.php";

$query_Recordset1 = "SELECT * FROM tbl_remision as a, tbl_usuario as b WHERE a.Identificacion = b.Identificacion and Id='".$_POST["recordID"]."'";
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
       <td width="188" align="right" nowrap="nowrap"><div align="left"><strong><?php echo utf8_encode('Id:') ?> </strong></div></td>
     
      <td><input type="text" name="Id" id="Id" value="<?php echo $row_Recordset1['Id']; ?>" readOnly="readOnly" size="10" style="text-transform:uppercase" onKeyUp="javascript:this.value=this.value.toUpperCase();" title="Id"/>
   </tr>
     
	 
	 <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong><?php echo utf8_encode('Tipo de identificación:') ?></strong></div></td>
   <td><input type="text" id="Tipo_id" name="Tipo_id" value="<?php echo $row_Recordset1['Tipo_id']; ?>" readonly="readonly" size="10" title="Tipo_id" />
            
    </tr>
	 
	 <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong><?php echo utf8_encode('Número de identificación:') ?></strong></div></td>
   <td><input type="text" id="Identificacion" name="Identificacion" value="<?php echo $row_Recordset1['Identificacion']; ?>" readonly="readonly" size="10" title="Identificacion" />
            
    </tr>
	 
	 <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong><?php echo utf8_encode('Primer nombre:') ?></strong></div></td>
   <td><input type="text" id="Primer_nombre" name="Primer_nombre" value="<?php echo $row_Recordset1['Primer_nombre']; ?>" readonly="readonly" size="25" title="Primer_nombre" />
            
    </tr>
	 
	  <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong><?php echo utf8_encode('Segundo nombre:') ?></strong></div></td>
   <td><input type="text" id="Segundo_nombre" name="Segundo_nombre" value="<?php echo $row_Recordset1['Segundo_nombre']; ?>" readonly="readonly" size="25" title="Segundo_nombre" />
            
    </tr>
	
	  <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong><?php echo utf8_encode('Primer apellido:') ?></strong></div></td>
   <td><input type="text" id="Primer_apellido" name="Primer_apellido" value="<?php echo $row_Recordset1['Primer_apellido']; ?>" readonly="readonly" size="25" title="Primer_apellido" />
            
    </tr>
	
	<tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong><?php echo utf8_encode('Segundo apellido:') ?></strong></div></td>
   <td><input type="text" id="Segundo_apellido" name="Segundo_apellido" value="<?php echo $row_Recordset1['Segundo_apellido']; ?>" readonly="readonly" size="25" title="Segundo_apellido" />
    </tr>
	 
	 <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong><?php echo utf8_encode('Sexo:') ?></strong></div></td>
   <td><input type="text" id="Sexo" name="Sexo" value="<?php echo $row_Recordset1['Sexo']; ?>" readonly="readonly" size="10" title="Sexo" />    
    </tr>
	 
	 <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong><?php echo utf8_encode('Fecha de nacimiento:') ?></strong></div></td>

          <td><input type="date" id="Fecha_nacimiento" name="Fecha_nacimiento" value="<?php echo $row_Recordset1['Fecha_nacimiento']; ?>" readonly="readonly" onBlur="Fedad(); document.getElementById('Edad').value = Fedad(); " size="25" title="Fecha_nacimiento"/> 
      </tr> 
	 
	 <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong><?php echo utf8_encode('Identificacion del cotizante:') ?></strong></div></td>
   <td><input type="text" id="Identificacion_cotizante" name="Identificacion_cotizante" value="<?php echo $row_Recordset1['Identificacion_cotizante']; ?>" readonly="readonly" size="15" title="Identificacion_cotizante" />    
    </tr>
	 
	 <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong><?php echo utf8_encode('Dirección:') ?></strong></div></td>
   <td><input type="text" id="Direccion" name="Direccion" value="<?php echo $row_Recordset1['Direccion']; ?>" readonly="readonly" size="30" title="Direccion" />    
    </tr>
	 
	 <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong><?php echo utf8_encode('Teléfono:') ?></strong></div></td>
   <td><input type="text" id="Telefono" name="Telefono" value="<?php echo $row_Recordset1['Telefono']; ?>" readonly="readonly" size="15" title="Telefono" />    
    </tr>
	
	 <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong><?php echo utf8_encode('Celular:') ?></strong></div></td>
   <td><input type="text" id="Celular" name="Celular" value="<?php echo $row_Recordset1['Celular']; ?>" readonly="readonly" size="15" title="Celular" />    
    </tr>
	 
<tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong><?php echo utf8_encode('Barrio:') ?></strong></div></td>
   <td><input type="text" id="Barrio" name="Barrio" value="<?php echo $row_Recordset1['Barrio']; ?>" readonly="readonly" size="15" title="Barrio" />    
    </tr>
	 
   <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong><?php echo utf8_encode('Fecha de captación:') ?></strong></div></td>

          <td><input type="date" id="Fecha_visita" name="Fecha_visita" value="<?php echo $row_Recordset1['Fecha_visita']; ?>" readonly="readonly" onBlur="Fedad(); document.getElementById('Edad').value = Fedad(); " size="25" title="Fecha_visita"/> 
        
    </tr> 
  
  <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong><?php echo utf8_encode('Fecha de digitación:') ?></strong></div></td>

          <td><input type="date" id="Fecha_digitacion" name="Fecha_digitacion" value="<?php echo $row_Recordset1['Fecha_digitacion']; ?>" readonly="readonly" onBlur="Fedad(); document.getElementById('Edad').value = Fedad(); " size="25" title="Fecha_digitacion"/> 
        
    </tr> 
  
       </tr>
    <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong>Edad:</strong></div></td>
      <!--<td><input type="text" id="Edad" readonly="readonly" name="Edad" value="" size="32" title="EDAD" /></td>  -->
      <td><input type="text" id="Edad" name="Edad" value="<?php echo $row_Recordset1['Edad']; ?>" readonly="readonly" size="10" title="EDAD" />
      
    </tr>
       
       <tr valign="baseline">
       <td width="188" align="right" nowrap="nowrap"><div align="left"><strong>Programa:</strong></div></td>
       <td><input type="text" id="Programa" name="Programa" value="<?php echo $row_Recordset1['Programa']; ?>" readonly="readonly" size="25" title="Programa" />
	  <!--<td width="208"><select name="Programa" id="Programa" readOnly="readOnly" value="" title="Programa">
      <option value="Cero caries">Cero caries</option>
	 <option value="Cuidadores">Cuidadores</option>
      <option value="programa familia">programa familia</option>
     <option value="<?php echo $row_Recordset1['Programa']; ?>" </option>                     
      </select>
        <span class="Estilo1">*</span></td>   -->
    </tr>
       
        <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong><?php echo utf8_encode('Institución educativa:') ?></strong></div></td>
   <td><input type="text" id="Institucion_educativa" name="Institucion_educativa" value="<?php echo $row_Recordset1['Institucion_educativa']; ?>" readonly="readonly" size="25" title="Institucion_educativa" />
            
    </tr>
         <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong><?php echo utf8_encode('Grado:') ?></strong></div></td>
     <td><input type="text" id="Grado" name="Grado" value="<?php echo $row_Recordset1['Grado']; ?>" readonly="readonly" size="10" title="Grado" />
    </tr>
	
	</tr>
         <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong><?php echo utf8_encode('Régimen:') ?></strong></div></td>
	  <td><input type="text" id="Regimen" name="Regimen" value="<?php echo $row_Recordset1['Regimen']; ?>" readonly="readonly" size="25" title="Regimen" />
      
	  <!-- <td width="208"><select name="Regimen" id="Regimen" readOnly="readOnly" title="REGIMEN">
      <option value="Contributivo">Contributivo</option>
      <option value="Subsidiado">Subsidiado</option>
      <option value="Pobre sin subsidio">Pobre sin subsidio</option>
      <option value="Especial">Especial</option>
      <option value="Particular">Particular</option>
	   <option value="<?php echo $row_Recordset1['Regimen']; ?>" </option>   
            </select>
        <span class="Estilo1">*</span></td>   -->
    </tr>
	
	    <tr valign="baseline">
     <td nowrap="nowrap" align="right"><div align="left"><strong><?php echo utf8_encode('Aseguradora:') ?></strong></div></td>
           <td><input type="text" id="Aseguradora" name="Aseguradora" value="<?php echo $row_Recordset1['Aseguradora']; ?>" readonly="readonly" size="25" title="Aseguradora" />
		   <!--<?php  
           //   $consulta= "SELECT * FROM EPS order by nombre_eps asc";
            //  $resultado = mysql_query($consulta) or die('La consulta fall&oacute;: ' . mysql_error());
			 // echo " <option value=\"".$row_Recordset1['Aseguradora']."\">".$row_Recordset1['Aseguradora']."</option>\n";
             // while($linea = mysql_fetch_array($resultado)){ 
		     // echo " <option value=\"".$linea[1]."\">".$linea[1]."</option>\n";
			 //  } 
			 // ?>  
			  
      </select> 
        <span class="Estilo1">*</span>   </td>   
    -->
   </tr>
	   
	   </table>

 <table align="center">
       
       <td nowrap="nowrap" align="center"> <div align="center"><strong><?php echo utf8_encode('PROGRAMAS DE DETECCIÓN TEMPRANA Y PROTECCIÓN ESPECÍFICA') ?></strong></div></td>
       
   <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><?php echo utf8_encode('1. Atención en salud primera Infancia (8 días a 5 años):') ?></div></td>
   <td>
    <select onChange="('<?php echo date("Y-m-d"); ?>'); document.getElementById('F_Aten_prim_infa').value= '<?php echo date("Y-m-d"); ?>';" name="Aten_prim_infa" id="Aten_prim_infa" <?php if (trim($row_Recordset1['Aten_prim_infa']) == "" or trim($row_Recordset1['Aten_prim_infa']) == "Atendido" or trim($row_Recordset1['Aten_prim_infa']) == "Cita no aceptada por dificultad en desplazamiento por discapacidad" or trim($row_Recordset1['Aten_prim_infa']) == "Cita no cumplida" or trim($row_Recordset1['Aten_prim_infa']) == "Desafiliado o retirado" or trim($row_Recordset1['Aten_prim_infa']) == "Suspendido por falta de pago" or trim($row_Recordset1['Aten_prim_infa']) == "Fallecido" or trim($row_Recordset1['Aten_prim_infa']) == "No aplica" or trim($row_Recordset1['Aten_prim_infa']) == "No pertenece a la EPS" or trim($row_Recordset1['Aten_prim_infa']) == "No vive en la vivienda" or trim($row_Recordset1['Aten_prim_infa']) == "Renuente" or trim($row_Recordset1['Aten_prim_infa']) == "Teléfono fuera de servicio") echo "disabled='disabled'" ; else echo "";?> value="<?php echo $row_Recordset1['Aten_prim_infa']; ?>"   title="Aten_prim_infa"> 
   	          <?php  
              $consulta= "SELECT * FROM Remision_pyp order by descripcion asc";
              $resultado = mysqli_query($remision, $consulta) or die('La consulta fall&oacute;: ' . mysql_error());
             echo " <option value=\"".$row_Recordset1['Aten_prim_infa']."\">".$row_Recordset1['Aten_prim_infa']."</option>\n";
              while($linea = mysqli_fetch_array($resultado)){ 
			 echo " <option value=\"".$linea[1]."\">".$linea[1]."</option>\n";		      
			  } 
              ?> 
  </select> 
   <td nowrap="nowrap" align="=right"> <div align="left"> <strong>Fecha:</strong> </div></td>
      <td> <input type="date" id="F_Aten_prim_infa" name="F_Aten_prim_infa" readonly=readonly <?php if (trim($row_Recordset1['Aten_prim_infa']) == "") echo "disabled='disabled'"; else echo ""; ?> value ="<?php echo $row_Recordset1['F_Aten_prim_infa']; ?>" size="32" style="text-transform:uppercase" onkeyup="javascript:this.value=this.value.toUpperCarse();" title="Fecha Aten_prim_infa" />
      <span class="Estilo1"></span></td>
</tr>

   <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><?php echo utf8_encode('2. Programa AIEPI (IRA - EDA) < 5 años:') ?></div></td>
   <td>
    <select onChange="('<?php echo date("Y-m-d"); ?>'); document.getElementById('F_Pro_AIEPI').value= '<?php echo date("Y-m-d"); ?>';" name="Pro_AIEPI" id="Pro_AIEPI" <?php if (trim($row_Recordset1['Pro_AIEPI']) == "" or trim($row_Recordset1['Pro_AIEPI']) == "Atendido" or trim($row_Recordset1['Pro_AIEPI']) == "Cita no aceptada por dificultad en desplazamiento por discapacidad" or trim($row_Recordset1['Pro_AIEPI']) == "Cita no cumplida" or trim($row_Recordset1['Pro_AIEPI']) == "Desafiliado o retirado" or trim($row_Recordset1['Pro_AIEPI']) == "Suspendido por falta de pago" or trim($row_Recordset1['Pro_AIEPI']) == "Fallecido" or trim($row_Recordset1['Pro_AIEPI']) == "No aplica" or trim($row_Recordset1['Pro_AIEPI']) == "No pertenece a la EPS" or trim($row_Recordset1['Pro_AIEPI']) == "No vive en la vivienda" or trim($row_Recordset1['Pro_AIEPI']) == "Renuente" or trim($row_Recordset1['Pro_AIEPI']) == "Teléfono fuera de servicio") echo "disabled='disabled'" ; else echo "";?> value="<?php echo $row_Recordset1['Pro_AIEPI']; ?>"   title="Pro_AIEPI"> 
   	          <?php  
              $consulta= "SELECT * FROM Remision_pyp order by descripcion asc";
              $resultado = mysqli_query($remision, $consulta) or die('La consulta fall&oacute;: ' . mysql_error());
             echo " <option value=\"".$row_Recordset1['Pro_AIEPI']."\">".$row_Recordset1['Pro_AIEPI']."</option>\n";
              while($linea = mysqli_fetch_array($resultado)){ 
			 echo " <option value=\"".$linea[1]."\">".$linea[1]."</option>\n";		      
			  } 
              ?> 
  </select> 
   <td nowrap="nowrap" align="=right"> <div align="left"> <strong>Fecha:</strong> </div></td>
      <td> <input type="date" id="F_Pro_AIEPI" name="F_Pro_AIEPI" readonly=readonly <?php if (trim($row_Recordset1['Pro_AIEPI']) == "") echo "disabled='disabled'"; else echo ""; ?> value ="<?php echo $row_Recordset1['F_Pro_AIEPI']; ?>" size="32" style="text-transform:uppercase" onkeyup="javascript:this.value=this.value.toUpperCarse();" title="Fecha Pro_AIEPI" />
      <span class="Estilo1"></span></td>
</tr>

   <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><?php echo utf8_encode('3. Atención en salud a la Infancia (6 a 11 años):') ?></div></td>
   <td>
    <select onChange="('<?php echo date("Y-m-d"); ?>'); document.getElementById('F_Aten_Infancia').value= '<?php echo date("Y-m-d"); ?>';" name="Aten_Infancia" id="Aten_Infancia" <?php if (trim($row_Recordset1['Aten_Infancia']) == "" or trim($row_Recordset1['Aten_Infancia']) == "Atendido" or trim($row_Recordset1['Aten_Infancia']) == "Cita no aceptada por dificultad en desplazamiento por discapacidad" or trim($row_Recordset1['Aten_Infancia']) == "Cita no cumplida" or trim($row_Recordset1['Aten_Infancia']) == "Desafiliado o retirado" or trim($row_Recordset1['Aten_Infancia']) == "Suspendido por falta de pago" or trim($row_Recordset1['Aten_Infancia']) == "Fallecido" or trim($row_Recordset1['Aten_Infancia']) == "No aplica" or trim($row_Recordset1['Aten_Infancia']) == "No pertenece a la EPS" or trim($row_Recordset1['Aten_Infancia']) == "No vive en la vivienda" or trim($row_Recordset1['Aten_Infancia']) == "Renuente" or trim($row_Recordset1['Aten_Infancia']) == "Teléfono fuera de servicio") echo "disabled='disabled'" ; else echo "";?> value="<?php echo $row_Recordset1['Aten_Infancia']; ?>"   title="Aten_Infancia"> 
   	          <?php  
              $consulta= "SELECT * FROM Remision_pyp order by descripcion asc";
              $resultado = mysqli_query($remision, $consulta) or die('La consulta fall&oacute;: ' . mysql_error());
             echo " <option value=\"".$row_Recordset1['Aten_Infancia']."\">".$row_Recordset1['Aten_Infancia']."</option>\n";
              while($linea = mysqli_fetch_array($resultado)){ 
			 echo " <option value=\"".$linea[1]."\">".$linea[1]."</option>\n";		      
			  } 
              ?> 
  </select> 
   <td nowrap="nowrap" align="=right"> <div align="left"> <strong>Fecha:</strong> </div></td>
      <td> <input type="date" id="F_Aten_Infancia" name="F_Aten_Infancia" readonly=readonly <?php if (trim($row_Recordset1['Aten_Infancia']) == "") echo "disabled='disabled'"; else echo ""; ?> value ="<?php echo $row_Recordset1['F_Aten_Infancia']; ?>" size="32" style="text-transform:uppercase" onkeyup="javascript:this.value=this.value.toUpperCarse();" title="Fecha Aten_Infancia" />
      <span class="Estilo1"></span></td>
</tr>       

   <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><?php echo utf8_encode('4. Atención en salud a la Adolescencia (12 a 17 años):') ?></div></td>
   <td>
    <select onChange="('<?php echo date("Y-m-d"); ?>'); document.getElementById('F_Aten_Adolescente').value= '<?php echo date("Y-m-d"); ?>';" name="Aten_Adolescente" id="Aten_Adolescente" <?php if (trim($row_Recordset1['Aten_Adolescente']) == "" or trim($row_Recordset1['Aten_Adolescente']) == "Atendido" or trim($row_Recordset1['Aten_Adolescente']) == "Cita no aceptada por dificultad en desplazamiento por discapacidad" or trim($row_Recordset1['Aten_Adolescente']) == "Cita no cumplida" or trim($row_Recordset1['Aten_Adolescente']) == "Desafiliado o retirado" or trim($row_Recordset1['Aten_Adolescente']) == "Suspendido por falta de pago" or trim($row_Recordset1['Aten_Adolescente']) == "Fallecido" or trim($row_Recordset1['Aten_Adolescente']) == "No aplica" or trim($row_Recordset1['Aten_Adolescente']) == "No pertenece a la EPS" or trim($row_Recordset1['Aten_Adolescente']) == "No vive en la vivienda" or trim($row_Recordset1['Aten_Adolescente']) == "Renuente" or trim($row_Recordset1['Aten_Adolescente']) == "Teléfono fuera de servicio") echo "disabled='disabled'" ; else echo "";?> value="<?php echo $row_Recordset1['Aten_Adolescente']; ?>"   title="Aten_Adolescente"> 
   	          <?php  
              $consulta= "SELECT * FROM Remision_pyp order by descripcion asc";
              $resultado = mysqli_query($remision, $consulta) or die('La consulta fall&oacute;: ' . mysql_error());
             echo " <option value=\"".$row_Recordset1['Aten_Adolescente']."\">".$row_Recordset1['Aten_Adolescente']."</option>\n";
              while($linea = mysqli_fetch_array($resultado)){ 
			 echo " <option value=\"".$linea[1]."\">".$linea[1]."</option>\n";		      
			  } 
              ?> 
  </select> 
   <td nowrap="nowrap" align="=right"> <div align="left"> <strong>Fecha:</strong> </div></td>
      <td> <input type="date" id="F_Aten_Adolescente" name="F_Aten_Adolescente" readonly=readonly <?php if (trim($row_Recordset1['Aten_Adolescente']) == "") echo "disabled='disabled'"; else echo ""; ?> value ="<?php echo $row_Recordset1['F_Aten_Adolescente']; ?>" size="32" style="text-transform:uppercase" onkeyup="javascript:this.value=this.value.toUpperCarse();" title="Fecha Aten_Adolescente" />
      <span class="Estilo1"></span></td>
</tr>
	 
	      <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><?php echo utf8_encode('5. Detección temprana de alteraciones del joven (18 a 29 años):') ?></div></td>
         <td><select onChange="('<?php echo date("Y-m-d"); ?>'); document.getElementById('F_Joven').value= '<?php echo date("Y-m-d"); ?>';" name="Joven" id="Joven" <?php if (trim($row_Recordset1['Joven']) == "" or trim($row_Recordset1['Joven']) == "Atendido" or trim($row_Recordset1['Joven']) == "Cita no aceptada por dificultad en desplazamiento por discapacidad" or trim($row_Recordset1['Joven']) == "Cita no cumplida" or trim($row_Recordset1['Joven']) == "Desafiliado o retirado" or trim($row_Recordset1['Joven']) == "Suspendido por falta de pago" or trim($row_Recordset1['Joven']) == "Fallecido" or trim($row_Recordset1['Joven']) == "No aplica" or trim($row_Recordset1['Joven']) == "No pertenece a la EPS" or trim($row_Recordset1['Joven']) == "No vive en la vivienda" or trim($row_Recordset1['Joven']) == "Renuente" or trim($row_Recordset1['Joven']) == "Teléfono fuera de servicio") echo "disabled='disabled'"; else echo ""; ?>value="<?php echo $row_Recordset1['Joven']; ?>"   title="Joven"> 
      <?php  
              $consulta= "SELECT * FROM Remision_pyp order by descripcion asc";
              $resultado = mysqli_query($remision, $consulta) or die('La consulta fall&oacute;: ' . mysql_error());
              echo " <option value=\"".$row_Recordset1['Joven']."\">".$row_Recordset1['Joven']."</option>\n";
			  while($linea = mysqli_fetch_array($resultado)){ 
		      echo " <option value=\"".$linea[1]."\">".$linea[1]."</option>\n";		
              } 
              ?> 
      </select> 
             <td nowrap="nowrap" align="=right"> <div align="left"> <strong>Fecha:</strong> </div></td>
      <td> <input type="date" id="F_Joven" readonly=readonly name="F_Joven"  <?php if (trim($row_Recordset1['Joven']) == "") echo "disabled='disabled'"; else echo ""; ?> value ="<?php echo $row_Recordset1['F_Joven']; ?>" size="32" style="text-transform:uppercase" onkeyup="javascript:this.value=this.value.toUpperCarse();" title="Fecha Joven" />
      </td>
  </tr>
       
        <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><?php echo utf8_encode('6. Atención en salud a la Adultez (29 a 59 años):') ?></div></td>
      <td><select onChange="('<?php echo date("Y-m-d"); ?>'); document.getElementById('F_Aten_adultez').value= '<?php echo date("Y-m-d"); ?>';" name="Aten_adultez" id="Aten_adultez" <?php if (trim($row_Recordset1['Aten_adultez']) == "" or trim($row_Recordset1['Aten_adultez']) == "Atendido" or trim($row_Recordset1['Aten_adultez']) == "Cita no aceptada por dificultad en desplazamiento por discapacidad" or trim($row_Recordset1['Aten_adultez']) == "Cita no cumplida" or trim($row_Recordset1['Aten_adultez']) == "Desafiliado o retirado" or trim($row_Recordset1['Aten_adultez']) == "Suspendido por falta de pago" or trim($row_Recordset1['Aten_adultez']) == "Fallecido" or trim($row_Recordset1['Aten_adultez']) == "No aplica" or trim($row_Recordset1['Aten_adultez']) == "No pertenece a la EPS" or trim($row_Recordset1['Aten_adultez']) == "No vive en la vivienda" or trim($row_Recordset1['Aten_adultez']) == "Renuente" or trim($row_Recordset1['Aten_adultez']) == "Teléfono fuera de servicio") echo "disabled='disabled'"; else echo ""; ?>value="<?php echo $row_Recordset1['Aten_adultez']; ?>" title="Aten_adultez"> 
      <?php  
              $consulta= "SELECT * FROM Remision_pyp order by descripcion asc";
              $resultado = mysqli_query($remision, $consulta) or die('La consulta fall&oacute;: ' . mysql_error());
             echo " <option value=\"".$row_Recordset1['Aten_adultez']."\">".$row_Recordset1['Aten_adultez']."</option>\n";
			  while($linea = mysqli_fetch_array($resultado)){ 
   			  echo " <option value=\"".$linea[1]."\">".$linea[1]."</option>\n";		
              } 
              ?> 
      </select> 
       <td nowrap="nowrap" align="=right"> <div align="left"> <strong>Fecha:</strong> </div></td>
      <td> <input type="date" id="F_Aten_adultez" readonly=readonly name="F_Aten_adultez" <?php if (trim($row_Recordset1['Aten_adultez']) == "") echo "disabled='disabled'"; else echo ""; ?> value ="<?php echo $row_Recordset1['F_Aten_adultez']; ?>" size="32" style="text-transform:uppercase" onkeyup="javascript:this.value=this.value.toUpperCarse();" title="Fecha Aten_adultez" />
      </td>
  </tr>

        <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><?php echo utf8_encode('7. Atención en salud a la Vejez (60 años y mas):') ?></div></td>
      <td><select onChange="('<?php echo date("Y-m-d"); ?>'); document.getElementById('F_Adulto').value= '<?php echo date("Y-m-d"); ?>';" name="Adulto" id="Adulto" <?php if (trim($row_Recordset1['Adulto']) == "" or trim($row_Recordset1['Adulto']) == "Atendido" or trim($row_Recordset1['Adulto']) == "Cita no aceptada por dificultad en desplazamiento por discapacidad" or trim($row_Recordset1['Adulto']) == "Cita no cumplida" or trim($row_Recordset1['Adulto']) == "Desafiliado o retirado" or trim($row_Recordset1['Adulto']) == "Suspendido por falta de pago" or trim($row_Recordset1['Adulto']) == "Fallecido" or trim($row_Recordset1['Adulto']) == "No aplica" or trim($row_Recordset1['Adulto']) == "No pertenece a la EPS" or trim($row_Recordset1['Adulto']) == "No vive en la vivienda" or trim($row_Recordset1['Adulto']) == "Renuente" or trim($row_Recordset1['Adulto']) == "Teléfono fuera de servicio") echo "disabled='disabled'"; else echo ""; ?>value="<?php echo $row_Recordset1['Adulto']; ?>" title="Adulto"> 
      <?php  
              $consulta= "SELECT * FROM Remision_pyp order by descripcion asc";
              $resultado = mysqli_query($remision, $consulta) or die('La consulta fall&oacute;: ' . mysql_error());
             echo " <option value=\"".$row_Recordset1['Adulto']."\">".$row_Recordset1['Adulto']."</option>\n";
			  while($linea = mysqli_fetch_array($resultado)){ 
   			  echo " <option value=\"".$linea[1]."\">".$linea[1]."</option>\n";		
              } 
              ?> 
      </select> 
       <td nowrap="nowrap" align="=right"> <div align="left"> <strong>Fecha:</strong> </div></td>
      <td> <input type="date" id="F_Adulto" readonly=readonly name="F_Adulto" <?php if (trim($row_Recordset1['Adulto']) == "") echo "disabled='disabled'"; else echo ""; ?> value ="<?php echo $row_Recordset1['F_Adulto']; ?>" size="32" style="text-transform:uppercase" onkeyup="javascript:this.value=this.value.toUpperCarse();" title="Fecha Adulto" />
      </td>
  </tr>
       
  <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><?php echo utf8_encode('8. Atención en planificación familiar y anticoncepción (14 a 59 años para las mujeres y  de 14 en adelante para los hombres):') ?></div></td>
      <td><select onChange="('<?php echo date("Y-m-d"); ?>'); document.getElementById('F_Planificacion').value= '<?php echo date("Y-m-d"); ?>';" name="Planificacion" id="Planificacion" <?php if (trim($row_Recordset1['Planificacion']) == "" or trim($row_Recordset1['Planificacion']) == "Atendido" or trim($row_Recordset1['Planificacion']) == "Cita no aceptada por dificultad en desplazamiento por discapacidad" or trim($row_Recordset1['Planificacion']) == "Cita no cumplida" or trim($row_Recordset1['Planificacion']) == "Desafiliado o retirado" or trim($row_Recordset1['Planificacion']) == "Suspendido por falta de pago" or trim($row_Recordset1['Planificacion']) == "Fallecido" or trim($row_Recordset1['Planificacion']) == "No aplica" or trim($row_Recordset1['Planificacion']) == "No pertenece a la EPS" or trim($row_Recordset1['Planificacion']) == "No vive en la vivienda" or trim($row_Recordset1['Planificacion']) == "Renuente" or trim($row_Recordset1['Planificacion']) == "Teléfono fuera de servicio") echo "disabled='disabled'"; else echo ""; ?>value="<?php echo $row_Recordset1['Planificacion']; ?>" title="Planificacion"> 
      <?php  
              $consulta= "SELECT * FROM Remision_pyp order by descripcion asc";
              $resultado = mysqli_query($remision, $consulta) or die('La consulta fall&oacute;: ' . mysql_error());
              echo " <option value=\"".$row_Recordset1['Planificacion']."\">".$row_Recordset1['Planificacion']."</option>\n";
			  while($linea = mysqli_fetch_array($resultado)){ 
		   	  echo " <option value=\"".$linea[1]."\">".$linea[1]."</option>\n";		
              } 
              ?> 
      </select> 
     <td nowrap="nowrap" align="=right"> <div align="left"> <strong>Fecha:</strong> </div></td>
      <td> <input type="date" id="F_Planificacion" readonly=readonly name="F_Planificacion"  <?php if (trim($row_Recordset1['Planificacion']) == "") echo "disabled='disabled'"; else echo ""; ?> value ="<?php echo $row_Recordset1['F_Planificacion']; ?>" size="32" style="text-transform:uppercase" onkeyup="javascript:this.value=this.value.toUpperCarse();" title="Fecha Planificacion" />
      </td>
  </tr>
       
<tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><?php echo utf8_encode('9. Atención para Cuidado prenatal:') ?></div></td>
      <td><select onChange="('<?php echo date("Y-m-d"); ?>'); document.getElementById('F_Embarazo').value= '<?php echo date("Y-m-d"); ?>';" name="Embarazo" id="Embarazo" <?php if (trim($row_Recordset1['Embarazo']) == "" or trim($row_Recordset1['Embarazo']) == "Atendido" or trim($row_Recordset1['Embarazo']) == "Cita no aceptada por dificultad en desplazamiento por discapacidad" or trim($row_Recordset1['Embarazo']) == "Cita no cumplida" or trim($row_Recordset1['Embarazo']) == "Desafiliado o retirado" or trim($row_Recordset1['Embarazo']) == "Suspendido por falta de pago" or trim($row_Recordset1['Embarazo']) == "Fallecido" or trim($row_Recordset1['Embarazo']) == "No aplica" or trim($row_Recordset1['Embarazo']) == "No pertenece a la EPS" or trim($row_Recordset1['Embarazo']) == "No vive en la vivienda" or trim($row_Recordset1['Embarazo']) == "Renuente" or trim($row_Recordset1['Embarazo']) == "Teléfono fuera de servicio") echo "disabled='disabled'"; else echo ""; ?>value="<?php echo $row_Recordset1['Embarazo']; ?>" title="Embarazo"> 
      <?php  
              $consulta= "SELECT * FROM Remision_pyp order by descripcion asc";
              $resultado = mysqli_query($remision, $consulta) or die('La consulta fall&oacute;: ' . mysql_error());
             echo " <option value=\"".$row_Recordset1['Embarazo']."\">".$row_Recordset1['Embarazo']."</option>\n";
			 while($linea = mysqli_fetch_array($resultado)){ 
		       echo " <option value=\"".$linea[1]."\">".$linea[1]."</option>\n";		
              } 
              ?> 
      </select> 
<td nowrap="nowrap" align="=right"> <div align="left"> <strong>Fecha:</strong> </div></td>
      <td> <input type="date" id="F_Embarazo" readonly=readonly name="F_Embarazo"  <?php if (trim($row_Recordset1['Embarazo']) == "") echo "disabled='disabled'"; else echo ""; ?> value ="<?php echo $row_Recordset1['F_Embarazo']; ?>" size="32" style="text-transform:uppercase" onkeyup="javascript:this.value=this.value.toUpperCarse();" title="Fecha Embarazo" />
      </td>
  </tr>

<tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><?php echo utf8_encode('10. Detección temprana de alteraciones de cuello uterino (25 a 69 años) y Tamizaje de oportunidad (después de los 20 según factores de riesgo):') ?></div></td>
      <td><select onChange="('<?php echo date("Y-m-d"); ?>'); document.getElementById('F_Cuello_uterino').value= '<?php echo date("Y-m-d"); ?>';" name="Cuello_uterino" id="Cuello_uterino" <?php if (trim($row_Recordset1['Cuello_uterino']) == "" or trim($row_Recordset1['Cuello_uterino']) == "Atendido" or trim($row_Recordset1['Cuello_uterino']) == "Cita no aceptada por dificultad en desplazamiento por discapacidad" or trim($row_Recordset1['Cuello_uterino']) == "Cita no cumplida" or trim($row_Recordset1['Cuello_uterino']) == "Desafiliado o retirado" or trim($row_Recordset1['Cuello_uterino']) == "Suspendido por falta de pago" or trim($row_Recordset1['Cuello_uterino']) == "Fallecido" or trim($row_Recordset1['Cuello_uterino']) == "No aplica" or trim($row_Recordset1['Cuello_uterino']) == "No pertenece a la EPS" or trim($row_Recordset1['Cuello_uterino']) == "No vive en la vivienda" or trim($row_Recordset1['Cuello_uterino']) == "Renuente" or trim($row_Recordset1['Cuello_uterino']) == "Teléfono fuera de servicio") echo "disabled='disabled'"; else echo ""; ?>value="<?php echo $row_Recordset1['Cuello_uterino']; ?>" title="Cuello_uterino"> 
      <?php  
              $consulta= "SELECT * FROM Remision_pyp order by descripcion asc";
              $resultado = mysqli_query($remision, $consulta) or die('La consulta fall&oacute;: ' . mysql_error());
             echo " <option value=\"".$row_Recordset1['Cuello_uterino']."\">".$row_Recordset1['Cuello_uterino']."</option>\n";
			  while($linea = mysqli_fetch_array($resultado)){ 
		     echo " <option value=\"".$linea[1]."\">".$linea[1]."</option>\n";		
              } 
              ?> 
      </select> 
<td nowrap="nowrap" align="=right"> <div align="left"> <strong>Fecha:</strong> </div></td>
      <td> <input type="date" id="F_Cuello_uterino" readonly=readonly name="F_Cuello_uterino" <?php if (trim($row_Recordset1['Cuello_uterino']) == "") echo "disabled='disabled'"; else echo ""; ?> value ="<?php echo $row_Recordset1['F_Cuello_uterino']; ?>" size="32" style="text-transform:uppercase" onkeyup="javascript:this.value=this.value.toUpperCarse();" title="Fecha Cuello_uterino" />
      </td>
  </tr>

     <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><?php echo utf8_encode('11. Detección temprana de cáncer de próstata (a partir de los 50 cada 2 años):') ?></div></td>
      <td><select onChange="('<?php echo date("Y-m-d"); ?>'); document.getElementById('F_Dete_cancer_pros').value= '<?php echo date("Y-m-d"); ?>';" name="Dete_cancer_pros" id="Dete_cancer_pros" <?php if (trim($row_Recordset1['Dete_cancer_pros']) == "" or trim($row_Recordset1['Dete_cancer_pros']) == "Atendido" or trim($row_Recordset1['Dete_cancer_pros']) == "Cita no aceptada por dificultad en desplazamiento por discapacidad" or trim($row_Recordset1['Dete_cancer_pros']) == "Cita no cumplida" or trim($row_Recordset1['Dete_cancer_pros']) == "Desafiliado o retirado" or trim($row_Recordset1['Dete_cancer_pros']) == "Suspendido por falta de pago" or trim($row_Recordset1['Dete_cancer_pros']) == "Fallecido" or trim($row_Recordset1['Dete_cancer_pros']) == "No aplica" or trim($row_Recordset1['Dete_cancer_pros']) == "No pertenece a la EPS" or trim($row_Recordset1['Dete_cancer_pros']) == "No vive en la vivienda" or trim($row_Recordset1['Dete_cancer_pros']) == "Renuente" or trim($row_Recordset1['Dete_cancer_pros']) == "Teléfono fuera de servicio") echo "disabled='disabled'"; else echo ""; ?> value="<?php echo $row_Recordset1['Dete_cancer_pros']; ?>" title="Dete_cancer_pros"> 
      <?php  
              $consulta= "SELECT * FROM Remision_pyp order by descripcion asc";
              $resultado = mysqli_query($remision, $consulta) or die('La consulta fall&oacute;: ' . mysql_error());
            echo " <option value=\"".$row_Recordset1['Dete_cancer_pros']."\">".$row_Recordset1['Dete_cancer_pros']."</option>\n";
		      while($linea = mysqli_fetch_array($resultado)){ 
		   	 echo " <option value=\"".$linea[1]."\">".$linea[1]."</option>\n";		
              } 
              ?> 
      </select> 
<td nowrap="nowrap" align="=right"> <div align="left"> <strong>Fecha:</strong> </div></td>
      <td> <input type="date" id="F_Dete_cancer_pros" readonly=readonly name="F_Dete_cancer_pros" <?php if (trim($row_Recordset1['Dete_cancer_pros']) == "") echo "disabled='disabled'"; else echo ""; ?> value ="<?php echo $row_Recordset1['F_Dete_cancer_pros']; ?>" size="32" style="text-transform:uppercase" onkeyup="javascript:this.value=this.value.toUpperCarse();" title="Fecha Dete_cancer_pros" />
      </td>
   </tr>

     <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><?php echo utf8_encode('12. Detección temprana de cáncer de colon (> 45 años cada 5 años):') ?></div></td>
      <td><select onChange="('<?php echo date("Y-m-d"); ?>'); document.getElementById('F_Dete_cancer_colon').value= '<?php echo date("Y-m-d"); ?>';" name="Dete_cancer_colon" id="Dete_cancer_colon" <?php if (trim($row_Recordset1['Dete_cancer_colon']) == "" or trim($row_Recordset1['Dete_cancer_colon']) == "Atendido" or trim($row_Recordset1['Dete_cancer_colon']) == "Cita no aceptada por dificultad en desplazamiento por discapacidad" or trim($row_Recordset1['Dete_cancer_colon']) == "Cita no cumplida" or trim($row_Recordset1['Dete_cancer_colon']) == "Desafiliado o retirado" or trim($row_Recordset1['Dete_cancer_colon']) == "Suspendido por falta de pago" or trim($row_Recordset1['Dete_cancer_colon']) == "Fallecido" or trim($row_Recordset1['Dete_cancer_colon']) == "No aplica" or trim($row_Recordset1['Dete_cancer_colon']) == "No pertenece a la EPS" or trim($row_Recordset1['Dete_cancer_colon']) == "No vive en la vivienda" or trim($row_Recordset1['Dete_cancer_colon']) == "Renuente" or trim($row_Recordset1['Dete_cancer_colon']) == "Teléfono fuera de servicio") echo "disabled='disabled'"; else echo ""; ?> value="<?php echo $row_Recordset1['Dete_cancer_colon']; ?>" title="Dete_cancer_colon"> 
      <?php  
              $consulta= "SELECT * FROM Remision_pyp order by descripcion asc";
              $resultado = mysqli_query($remision, $consulta) or die('La consulta fall&oacute;: ' . mysql_error());
            echo " <option value=\"".$row_Recordset1['Dete_cancer_colon']."\">".$row_Recordset1['Dete_cancer_colon']."</option>\n";
		      while($linea = mysqli_fetch_array($resultado)){ 
		   	 echo " <option value=\"".$linea[1]."\">".$linea[1]."</option>\n";		
              } 
              ?> 
      </select> 
<td nowrap="nowrap" align="=right"> <div align="left"> <strong>Fecha:</strong> </div></td>
      <td> <input type="date" id="F_Dete_cancer_colon" readonly=readonly name="F_Dete_cancer_colon" <?php if (trim($row_Recordset1['Dete_cancer_colon']) == "") echo "disabled='disabled'"; else echo ""; ?> value ="<?php echo $row_Recordset1['F_Dete_cancer_colon']; ?>" size="32" style="text-transform:uppercase" onkeyup="javascript:this.value=this.value.toUpperCarse();" title="Fecha Dete_cancer_colon" />
      </td>
   </tr>
       
     <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"> <?php echo utf8_encode('13. Atención en Salud Bucal:') ?></div></td>
      <td><select onChange="('<?php echo date("Y-m-d"); ?>'); document.getElementById('F_Salud_oral').value= '<?php echo date("Y-m-d"); ?>';" name="Salud_oral" id="Salud_oral" <?php if (trim($row_Recordset1['Salud_oral']) == "" or trim($row_Recordset1['Salud_oral']) == "Atendido" or trim($row_Recordset1['Salud_oral']) == "Cita no aceptada por dificultad en desplazamiento por discapacidad" or trim($row_Recordset1['Salud_oral']) == "Cita no cumplida" or trim($row_Recordset1['Salud_oral']) == "Desafiliado o retirado" or trim($row_Recordset1['Salud_oral']) == "Suspendido por falta de pago" or trim($row_Recordset1['Salud_oral']) == "Fallecido" or trim($row_Recordset1['Salud_oral']) == "No aplica" or trim($row_Recordset1['Salud_oral']) == "No pertenece a la EPS" or trim($row_Recordset1['Salud_oral']) == "No vive en la vivienda" or trim($row_Recordset1['Salud_oral']) == "Renuente" or trim($row_Recordset1['Salud_oral']) == "Teléfono fuera de servicio") echo "disabled='disabled'"; else echo ""; ?> value="<?php echo $row_Recordset1['Salud_oral']; ?>" title="Salud_oral"> 
      <?php  
              $consulta= "SELECT * FROM Remision_pyp order by descripcion asc";
              $resultado = mysqli_query($remision, $consulta) or die('La consulta fall&oacute;: ' . mysql_error());
            echo " <option value=\"".$row_Recordset1['Salud_oral']."\">".$row_Recordset1['Salud_oral']."</option>\n";
		      while($linea = mysqli_fetch_array($resultado)){ 
		   	 echo " <option value=\"".$linea[1]."\">".$linea[1]."</option>\n";		
              } 
              ?> 
      </select> 
<td nowrap="nowrap" align="=right"> <div align="left"> <strong>Fecha:</strong> </div></td>
      <td> <input type="date" id="F_Salud_oral" readonly=readonly name="F_Salud_oral" <?php if (trim($row_Recordset1['Salud_oral']) == "") echo "disabled='disabled'"; else echo ""; ?> value ="<?php echo $row_Recordset1['F_Salud_oral']; ?>" size="32" style="text-transform:uppercase" onkeyup="javascript:this.value=this.value.toUpperCarse();" title="Fecha Salud_oral" />
      </td>
  </tr>
       
       <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"> <?php echo utf8_encode('14. Vacunación según esquema:') ?></div></td>
      <td><select onChange="('<?php echo date("Y-m-d"); ?>'); document.getElementById('F_Vacunacion').value= '<?php echo date("Y-m-d"); ?>';" name="Vacunacion" id="Vacunacion" <?php if (trim($row_Recordset1['Vacunacion']) == "" or trim($row_Recordset1['Vacunacion']) == "Atendido" or trim($row_Recordset1['Vacunacion']) == "Cita no aceptada por dificultad en desplazamiento por discapacidad" or trim($row_Recordset1['Vacunacion']) == "Cita no cumplida" or trim($row_Recordset1['Vacunacion']) == "Desafiliado o retirado" or trim($row_Recordset1['Vacunacion']) == "Suspendido por falta de pago" or trim($row_Recordset1['Vacunacion']) == "Fallecido" or trim($row_Recordset1['Vacunacion']) == "No aplica" or trim($row_Recordset1['Vacunacion']) == "No pertenece a la EPS" or trim($row_Recordset1['Vacunacion']) == "No vive en la vivienda" or trim($row_Recordset1['Vacunacion']) == "Renuente" or trim($row_Recordset1['Vacunacion']) == "Teléfono fuera de servicio") echo "disabled='disabled'"; else echo ""; ?> value="<?php echo $row_Recordset1['Vacunacion']; ?>" title="Vacunacion"> 
      <?php  
              $consulta= "SELECT * FROM Remision_pyp order by descripcion asc";
              $resultado = mysqli_query($remision, $consulta) or die('La consulta fall&oacute;: ' . mysql_error());
              echo " <option value=\"".$row_Recordset1['Vacunacion']."\">".$row_Recordset1['Vacunacion']."</option>\n";
			  while($linea = mysqli_fetch_array($resultado)){ 
		      echo " <option value=\"".$linea[1]."\">".$linea[1]."</option>\n";		
              } 
              ?> 
      </select> 
<td nowrap="nowrap" align="=right"> <div align="left"> <strong>Fecha:</strong> </div></td>
      <td> <input type="date" id="F_Vacunacion" readonly=readonly name="F_Vacunacion" <?php if (trim($row_Recordset1['Vacunacion']) == "") echo "disabled='disabled'"; else echo ""; ?> value ="<?php echo $row_Recordset1['F_Vacunacion']; ?>" size="32" style="text-transform:uppercase" onkeyup="javascript:this.value=this.value.toUpperCarse();" title="Fecha Vacunacion" />
      </td>
  </tr>
       
         <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"> <?php echo utf8_encode('15. Valoración de alteraciones agudeza visual:') ?></div></td>
      <td><select onChange="('<?php echo date("Y-m-d"); ?>'); document.getElementById('F_Agudeza_visual').value= '<?php echo date("Y-m-d"); ?>';" name="Agudeza_visual" id="Agudeza_visual" <?php if (trim($row_Recordset1['Agudeza_visual']) == "" or trim($row_Recordset1['Agudeza_visual']) == "Atendido" or trim($row_Recordset1['Agudeza_visual']) == "Cita no aceptada por dificultad en desplazamiento por discapacidad" or trim($row_Recordset1['Agudeza_visual']) == "Cita no cumplida" or trim($row_Recordset1['Agudeza_visual']) == "Desafiliado o retirado" or trim($row_Recordset1['Agudeza_visual']) == "Suspendido por falta de pago" or trim($row_Recordset1['Agudeza_visual']) == "Fallecido" or trim($row_Recordset1['Agudeza_visual']) == "No aplica" or trim($row_Recordset1['Agudeza_visual']) == "No pertenece a la EPS" or trim($row_Recordset1['Agudeza_visual']) == "No vive en la vivienda" or trim($row_Recordset1['Agudeza_visual']) == "Renuente" or trim($row_Recordset1['Agudeza_visual']) == "Teléfono fuera de servicio") echo "disabled='disabled'"; else echo ""; ?> value="<?php echo $row_Recordset1['Agudeza_visual']; ?>" title="Agudeza_visual"> 
      <?php  
              $consulta= "SELECT * FROM Remision_pyp order by descripcion asc";
              $resultado = mysqli_query($remision, $consulta) or die('La consulta fall&oacute;: ' . mysql_error());
              echo " <option value=\"".$row_Recordset1['Agudeza_visual']."\">".$row_Recordset1['Agudeza_visual']."</option>\n";
			  while($linea = mysqli_fetch_array($resultado)){ 
		       echo " <option value=\"".$linea[1]."\">".$linea[1]."</option>\n";		
              } 
              ?> 
      </select> 
<td nowrap="nowrap" align="=right"> <div align="left"> <strong>Fecha:</strong> </div></td>
      <td> <input type="date" id="F_Agudeza_visual" readonly=readonly name="F_Agudeza_visual" <?php if (trim($row_Recordset1['Agudeza_visual']) == "") echo "disabled='disabled'"; else echo ""; ?>  value ="<?php echo $row_Recordset1['F_Agudeza_visual']; ?>" size="32" style="text-transform:uppercase" onkeyup="javascript:this.value=this.value.toUpperCarse();" title="Fecha Agudeza_visual" />
      </td>
  </tr>
              
         <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"> <?php echo utf8_encode('16. Detección temprana de alteraciones de mama (40 años y mas examen clinico y apartir de los 50 mamografia cada 2 años):') ?></div></td>
       <td><select onChange="('<?php echo date("Y-m-d"); ?>'); document.getElementById('F_Alteraciones_mama').value= '<?php echo date("Y-m-d"); ?>';" name="Alteraciones_mama" id="Alteraciones_mama" <?php if (trim($row_Recordset1['Alteraciones_mama']) == "" or trim($row_Recordset1['Alteraciones_mama']) == "Atendido" or trim($row_Recordset1['Alteraciones_mama']) == "Cita no aceptada por dificultad en desplazamiento por discapacidad" or trim($row_Recordset1['Alteraciones_mama']) == "Cita no cumplida" or trim($row_Recordset1['Alteraciones_mama']) == "Desafiliado o retirado" or trim($row_Recordset1['Alteraciones_mama']) == "Suspendido por falta de pago" or trim($row_Recordset1['Alteraciones_mama']) == "Fallecido" or trim($row_Recordset1['Alteraciones_mama']) == "No aplica" or trim($row_Recordset1['Alteraciones_mama']) == "No pertenece a la EPS" or trim($row_Recordset1['Alteraciones_mama']) == "No vive en la vivienda" or trim($row_Recordset1['Alteraciones_mama']) == "Renuente" or trim($row_Recordset1['Alteraciones_mama']) == "Teléfono fuera de servicio") echo "disabled='disabled'"; else echo ""; ?> value="<?php echo $row_Recordset1['Alteraciones_mama']; ?>" title="Alteraciones_mama"> 
      <?php  
              $consulta= "SELECT * FROM Remision_pyp order by descripcion asc";
              $resultado = mysqli_query($remision, $consulta) or die('La consulta fall&oacute;: ' . mysql_error());
             echo " <option value=\"".$row_Recordset1['Alteraciones_mama']."\">".$row_Recordset1['Alteraciones_mama']."</option>\n";
			  while($linea = mysqli_fetch_array($resultado)){ 
		     echo " <option value=\"".$linea[1]."\">".$linea[1]."</option>\n";		
              } 
              ?> 
      </select> 
     <td nowrap="nowrap" align="=right"> <div align="left"> <strong>Fecha:</strong> </div></td>
      <td> <input type="date" id="F_Alteraciones_mama" readonly=readonly name="F_Alteraciones_mama" <?php if (trim($row_Recordset1['Alteraciones_mama']) == "") echo "disabled='disabled'"; else echo ""; ?> value ="<?php echo $row_Recordset1['F_Alteraciones_mama']; ?>" size="32" style="text-transform:uppercase" onkeyup="javascript:this.value=this.value.toUpperCarse();" title="Fecha Alteraciones_mama" />
      </td>
  </tr>
	 
	      <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><?php echo utf8_encode('17. Adicciones:') ?></div></td>
       <td><select onChange="('<?php echo date("Y-m-d"); ?>'); document.getElementById('F_Aseguradora_adicciones').value= '<?php echo date("Y-m-d"); ?>';" name="Aseguradora_adicciones" id="Aseguradora_adicciones" <?php if (trim($row_Recordset1['Aseguradora_adicciones']) == "" or trim($row_Recordset1['Aseguradora_adicciones']) == "Atendido" or trim($row_Recordset1['Aseguradora_adicciones']) == "Cita no aceptada por dificultad en desplazamiento por discapacidad" or trim($row_Recordset1['Aseguradora_adicciones']) == "Cita no cumplida" or trim($row_Recordset1['Aseguradora_adicciones']) == "Desafiliado o retirado" or trim($row_Recordset1['Aseguradora_adicciones']) == "Suspendido por falta de pago" or trim($row_Recordset1['Aseguradora_adicciones']) == "Fallecido" or trim($row_Recordset1['Aseguradora_adicciones']) == "No aplica" or trim($row_Recordset1['Aseguradora_adicciones']) == "No pertenece a la EPS" or trim($row_Recordset1['Aseguradora_adicciones']) == "No vive en la vivienda" or trim($row_Recordset1['Aseguradora_adicciones']) == "Renuente" or trim($row_Recordset1['Aseguradora_adicciones']) == "Teléfono fuera de servicio") echo "disabled='disabled'"; else echo ""; ?> value="<?php echo $row_Recordset1['Aseguradora_adicciones']; ?>" title="Aseguradora_adicciones"> 
      <?php  
              $consulta= "SELECT * FROM Remision_pyp order by descripcion asc";
              $resultado = mysqli_query($remision, $consulta) or die('La consulta fall&oacute;: ' . mysql_error());
             echo " <option value=\"".$row_Recordset1['Aseguradora_adicciones']."\">".$row_Recordset1['Aseguradora_adicciones']."</option>\n";
			  while($linea = mysqli_fetch_array($resultado)){ 
		     echo " <option value=\"".$linea[1]."\">".$linea[1]."</option>\n";		
              } 
              ?> 
      </select> 
<td nowrap="nowrap" align="=right"> <div align="left"> <strong>Fecha:</strong> </div></td>
      <td> <input type="date" id="F_Aseguradora_adicciones" readonly=readonly name="F_Aseguradora_adicciones" <?php if (trim($row_Recordset1['Aseguradora_adicciones']) == "") echo "disabled='disabled'"; else echo ""; ?> value ="<?php echo $row_Recordset1['F_Aseguradora_adicciones']; ?>" size="32" style="text-transform:uppercase" onkeyup="javascript:this.value=this.value.toUpperCarse();" title="Fecha Aseguradora_adicciones" />
      </td>
  </tr>

	      <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><?php echo utf8_encode('18. Atención en salud mental EAPB:') ?></div></td>
       <td><select onChange="('<?php echo date("Y-m-d"); ?>'); document.getElementById('F_Aseguradora_salud_mental').value= '<?php echo date("Y-m-d"); ?>';" name="Aseguradora_salud_mental" id="Aseguradora_salud_mental" <?php if (trim($row_Recordset1['Aseguradora_salud_mental']) == "" or trim($row_Recordset1['Aseguradora_salud_mental']) == "Atendido" or trim($row_Recordset1['Aseguradora_salud_mental']) == "Cita no aceptada por dificultad en desplazamiento por discapacidad" or trim($row_Recordset1['Aseguradora_salud_mental']) == "Cita no cumplida" or trim($row_Recordset1['Aseguradora_salud_mental']) == "Desafiliado o retirado" or trim($row_Recordset1['Aseguradora_salud_mental']) == "Suspendido por falta de pago" or trim($row_Recordset1['Aseguradora_salud_mental']) == "Fallecido" or trim($row_Recordset1['Aseguradora_salud_mental']) == "No aplica" or trim($row_Recordset1['Aseguradora_salud_mental']) == "No pertenece a la EPS" or trim($row_Recordset1['Aseguradora_salud_mental']) == "No vive en la vivienda" or trim($row_Recordset1['Aseguradora_salud_mental']) == "Renuente" or trim($row_Recordset1['Aseguradora_salud_mental']) == "Teléfono fuera de servicio") echo "disabled='disabled'"; else echo ""; ?> value="<?php echo $row_Recordset1['Aseguradora_salud_mental']; ?>" title="Aseguradora_salud_mental"> 
      <?php  
              $consulta= "SELECT * FROM Remision_pyp order by descripcion asc";
              $resultado = mysqli_query($remision, $consulta) or die('La consulta fall&oacute;: ' . mysql_error());
             echo " <option value=\"".$row_Recordset1['Aseguradora_salud_mental']."\">".$row_Recordset1['Aseguradora_salud_mental']."</option>\n";
			  while($linea = mysqli_fetch_array($resultado)){ 
		     echo " <option value=\"".$linea[1]."\">".$linea[1]."</option>\n";		
              } 
              ?> 
      </select> 
<td nowrap="nowrap" align="=right"> <div align="left"> <strong>Fecha:</strong> </div></td>
      <td> <input type="date" id="F_Aseguradora_salud_mental" readonly=readonly name="F_Aseguradora_salud_mental" <?php if (trim($row_Recordset1['Aseguradora_salud_mental']) == "") echo "disabled='disabled'"; else echo ""; ?> value ="<?php echo $row_Recordset1['F_Aseguradora_salud_mental']; ?>" size="32" style="text-transform:uppercase" onkeyup="javascript:this.value=this.value.toUpperCarse();" title="Fecha Aseguradora_salud_mental" />
      </td>
  </tr>

	      <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><?php echo utf8_encode('19. Programa Cardiovascular EAPB:') ?></div></td>
       <td><select onChange="('<?php echo date("Y-m-d"); ?>'); document.getElementById('F_Programa_cardio').value= '<?php echo date("Y-m-d"); ?>';" name="Programa_cardio" id="Programa_cardio" <?php if (trim($row_Recordset1['Programa_cardio']) == "" or trim($row_Recordset1['Programa_cardio']) == "Atendido" or trim($row_Recordset1['Programa_cardio']) == "Cita no aceptada por dificultad en desplazamiento por discapacidad" or trim($row_Recordset1['Programa_cardio']) == "Cita no cumplida" or trim($row_Recordset1['Programa_cardio']) == "Desafiliado o retirado" or trim($row_Recordset1['Programa_cardio']) == "Suspendido por falta de pago" or trim($row_Recordset1['Programa_cardio']) == "Fallecido" or trim($row_Recordset1['Programa_cardio']) == "No aplica" or trim($row_Recordset1['Programa_cardio']) == "No pertenece a la EPS" or trim($row_Recordset1['Programa_cardio']) == "No vive en la vivienda" or trim($row_Recordset1['Programa_cardio']) == "Renuente" or trim($row_Recordset1['Programa_cardio']) == "Teléfono fuera de servicio") echo "disabled='disabled'"; else echo ""; ?> value="<?php echo $row_Recordset1['Programa_cardio']; ?>" title="Programa_cardio"> 
      <?php  
              $consulta= "SELECT * FROM Remision_pyp order by descripcion asc";
              $resultado = mysqli_query($remision, $consulta) or die('La consulta fall&oacute;: ' . mysql_error());
             echo " <option value=\"".$row_Recordset1['Programa_cardio']."\">".$row_Recordset1['Programa_cardio']."</option>\n";
			  while($linea = mysqli_fetch_array($resultado)){ 
		     echo " <option value=\"".$linea[1]."\">".$linea[1]."</option>\n";		
              } 
              ?> 
      </select> 
<td nowrap="nowrap" align="=right"> <div align="left"> <strong>Fecha:</strong> </div></td>
      <td> <input type="date" id="F_Programa_cardio" readonly=readonly name="F_Programa_cardio" <?php if (trim($row_Recordset1['Programa_cardio']) == "") echo "disabled='disabled'"; else echo ""; ?> value ="<?php echo $row_Recordset1['F_Programa_cardio']; ?>" size="32" style="text-transform:uppercase" onkeyup="javascript:this.value=this.value.toUpperCarse();" title="Fecha Programa_cardio" />
      </td>
  </tr>
	  
<tr valign="baseline">	  
  <td nowrap="nowrap" align="=right"> <div align="left"> <strong>Observaciones Ingreso:</strong> </div></td>
	  <td> <textarea readOnly input id="Observacion_ingreso_aseguradora" name="Observacion_ingreso_aseguradora" value="<?php echo $row_Recordset1['Observacion_ingreso_aseguradora']; ?>" cols="65" rows="5" size="70" maxlength="255" title="Observacion_ingreso_aseguradora"> <?php echo $row_Recordset1['Observacion_ingreso_aseguradora'];?> </textarea>
	 </td>
  </tr>
<tr valign="baseline">	  
  <td nowrap="nowrap" align="=right"> <div align="left"> <strong>Observaciones Respuesta:</strong> </div></td>
	  <td> <textarea input id="Observacion_aseguradora" name="Observacion_aseguradora" value="<?php echo $row_Recordset1['Observacion_aseguradora']; ?>" cols="65" rows="5" size="70" maxlength="255" title="Observacion_aseguradora"> <?php echo $row_Recordset1['Observacion_aseguradora'];?> </textarea>
		 </td>
  </tr>
  
 <tr valign="baseline">
      <td nowrap="nowrap" align="right">&nbsp;</td>
    <td><input type="button" onClick="enviar()" value="ACTUALIZAR REGISTRO" />    </tr>
  </table>
  <input type="hidden" name="MM_insert" value="form1" />
</form>
  <p><a href="Principal.php">principal</a></p>
  
</body>
</html>
<?php
mysqli_free_result($Recordset1);
?>
