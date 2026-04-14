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
		document.getElementById('Ayuda_social').disabled = ''; // habilitado
		document.getElementById('Red_cuidadores').disabled = ''; // habilitado
		document.getElementById('Cer_Discapacidad').disabled = ''; // habilitado

		// segundo y despues de que esten habilitados, se hace el submit
		document.form1.submit();
	}
		
</script>
</head>

<?php

session_start();

require_once('Connections/remision.php');

mysqli_select_db($remision, $database_remision);
$editFormAction = "Actualiza_remision_2_spublica.php";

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
	  
       <td width="188" align="right" nowrap="nowrap"><div align="left"><strong><?php echo utf8_encode('Id:')?></strong></div></td>
     
      <td><input type="text" name="Id" id="Id" value="<?php echo $row_Recordset1['Id']; ?>" readOnly="readOnly" size="10" style="text-transform:uppercase" onKeyUp="javascript:this.value=this.value.toUpperCase();" title="Id"/>
   </tr>
	
	 <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong><?php echo utf8_encode('Tipo de identificación:')?></strong></div></td>
   <td><input type="text" id="Tipo_id" name="Tipo_id" value="<?php echo $row_Recordset1['Tipo_id']; ?>" readonly="readonly" size="10" title="Tipo_id" />
            
    </tr>
	 
	 <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong><?php echo utf8_encode('Número de identificación:')?></strong></div></td>
   <td><input type="text" id="Identificacion" name="Identificacion" value="<?php echo $row_Recordset1['Identificacion']; ?>" readonly="readonly" size="10" title="Identificacion" />
            
    </tr>
	 
	 <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong><?php echo utf8_encode('Primer nombre:')?></strong></div></td>
   <td><input type="text" id="Primer_nombre" name="Primer_nombre" value="<?php echo $row_Recordset1['Primer_nombre']; ?>" readonly="readonly" size="25" title="Primer_nombre" />
            
    </tr>
	 
	  <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong><?php echo utf8_encode('Segundo nombre:')?></strong></div></td>
   <td><input type="text" id="Segundo_nombre" name="Segundo_nombre" value="<?php echo $row_Recordset1['Segundo_nombre']; ?>" readonly="readonly" size="25" title="Segundo_nombre" />
            
    </tr>
	
	  <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong><?php echo utf8_encode('Primer apellido:')?></strong></div></td>
   <td><input type="text" id="Primer_apellido" name="Primer_apellido" value="<?php echo $row_Recordset1['Primer_apellido']; ?>" readonly="readonly" size="25" title="Primer_apellido" />
            
    </tr>
	
	<tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong><?php echo utf8_encode('Segundo apellido:')?></strong></div></td>
   <td><input type="text" id="Segundo_apellido" name="Segundo_apellido" value="<?php echo $row_Recordset1['Segundo_apellido']; ?>" readonly="readonly" size="25" title="Segundo_apellido" />
    </tr>
	 
	 <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong><?php echo utf8_encode('Sexo:')?></strong></div></td>
   <td><input type="text" id="Sexo" name="Sexo" value="<?php echo $row_Recordset1['Sexo']; ?>" readonly="readonly" size="10" title="Sexo" />    
    </tr>
	 
	 <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong><?php echo utf8_encode('Fecha de nacimiento:')?></strong></div></td>

          <td><input type="date" id="Fecha_nacimiento" name="Fecha_nacimiento" value="<?php echo $row_Recordset1['Fecha_nacimiento']; ?>" readonly="readonly" onBlur="Fedad(); document.getElementById('Edad').value = Fedad(); " size="25" title="Fecha_nacimiento"/> 
      </tr> 
	 
	 <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong><?php echo utf8_encode('Identificación del cotizante:')?></strong></div></td>
   <td><input type="text" id="Identificacion_cotizante" name="Identificacion_cotizante" value="<?php echo $row_Recordset1['Identificacion_cotizante']; ?>" readonly="readonly" size="15" title="Identificacion_cotizante" />    
    </tr>
	 
	 <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong><?php echo utf8_encode('Dirección:')?></strong></div></td>
   <td><input type="text" id="Direccion" name="Direccion" value="<?php echo $row_Recordset1['Direccion']; ?>" readonly="readonly" size="30" title="Direccion" />    
    </tr>
	 
	 <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong><?php echo utf8_encode('Telefono:')?></strong></div></td>
   <td><input type="text" id="Telefono" name="Telefono" value="<?php echo $row_Recordset1['Telefono']; ?>" readonly="readonly" size="15" title="Telefono" />    
    </tr>
	
	 <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong><?php echo utf8_encode('Celular:')?></strong></div></td>
   <td><input type="text" id="Celular" name="Celular" value="<?php echo $row_Recordset1['Celular']; ?>" readonly="readonly" size="15" title="Celular" />    
    </tr>
	 
<tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong><?php echo utf8_encode('Barrio:')?></strong></div></td>
   <td><input type="text" id="Barrio" name="Barrio" value="<?php echo $row_Recordset1['Barrio']; ?>" readonly="readonly" size="15" title="Barrio" />    
    </tr>
	 
   <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong><?php echo utf8_encode('Fecha de captación:')?></strong></div></td>

          <td><input type="date" id="Fecha_visita" name="Fecha_visita" value="<?php echo $row_Recordset1['Fecha_visita']; ?>" readonly="readonly" onBlur="Fedad(); document.getElementById('Edad').value = Fedad(); " size="25" title="Fecha_visita"/> 
        
    </tr> 
  
       </tr>
    <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong><?php echo utf8_encode('Edad:')?></strong></div></td>
      <!--<td><input type="text" id="Edad" readonly="readonly" name="Edad" value="" size="32" title="EDAD" /></td>  -->
      <td><input type="text" id="Edad" name="Edad" value="<?php echo $row_Recordset1['Edad']; ?>" readonly="readonly" size="10" title="EDAD" />
      
    </tr>
	
	 <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong><?php echo utf8_encode('Fecha de digitación:')?></strong></div></td>

          <td><input type="date" id="Fecha_digitacion" name="Fecha_digitacion" value="<?php echo $row_Recordset1['Fecha_digitacion']; ?>" readonly="readonly" onBlur="Fedad(); document.getElementById('Edad').value = Fedad(); " size="25" title="Fecha_digitacion"/> 
        
    </tr> 
       
       <tr valign="baseline">
       <td width="188" align="right" nowrap="nowrap"><div align="left"><strong><?php echo utf8_encode('Programa:')?></strong></div></td>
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
      <td nowrap="nowrap" align="right"><div align="left"><strong><?php echo utf8_encode('Institución educativa:')?></strong></div></td>
   <td><input type="text" id="Institucion_educativa" name="Institucion_educativa" value="<?php echo $row_Recordset1['Institucion_educativa']; ?>" readonly="readonly" size="25" title="Institucion_educativa" />
            
    </tr>
         <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong><?php echo utf8_encode('Grado:')?></strong></div></td>
     <td><input type="text" id="Grado" name="Grado" value="<?php echo $row_Recordset1['Grado']; ?>" readonly="readonly" size="10" title="Grado" />
    </tr>
	
	</tr>
         <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong><?php echo utf8_encode('Régimen:')?></strong></div></td>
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
     <td nowrap="nowrap" align="right"><div align="left"><strong><?php echo utf8_encode('Aseguradora:')?></strong></div></td>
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
       
       <td nowrap="nowrap" align="center"> <div align="center" class="Estilo2"><?php echo utf8_encode('SECRETARIA DE SALUD - SALUD PUBLICA:')?></div></td>
	   
	   <!------------------>
	   <tr valign="baseline">
        <td nowrap="nowrap" align="right"><div align="left"><?php echo utf8_encode('36. Centro de Ayudas Sociales (Equipos locomocion y pañales):')?></div></td>
		<td>
      <select onChange="('<?php echo date("Y-m-d"); ?>'); document.getElementById('F_Ayuda_social').value= '<?php echo date("Y-m-d"); ?>';" name="Ayuda_social" id="Ayuda_social" <?php if (trim($row_Recordset1['Ayuda_social']) == "" or trim($row_Recordset1['Ayuda_social']) == "Atendido" or trim($row_Recordset1['Ayuda_social']) == "Fallecido" or trim($row_Recordset1['Ayuda_social']) == "No aplica" or trim($row_Recordset1['Ayuda_social']) == "Renuente" or trim($row_Recordset1['Ayuda_social']) == "Teléfono fuera de servicio") echo "disabled='disabled'" ; else echo "";?> value="<?php echo $row_Recordset1['Ayuda_social']; ?>"   title="Ayuda_social"> 
	  
	  <?php  
              $consulta= "SELECT * FROM Remision_secretaria order by descripcion asc";
              $resultado = mysqli_query($remision, $consulta) or die('La consulta fall&oacute;: ' . mysql_error());
              echo " <option value=\"".$row_Recordset1['Ayuda_social']."\">".$row_Recordset1['Ayuda_social']."</option>\n";
			  while($linea = mysqli_fetch_array($resultado)){ 
		       echo " <option value=\"".$linea[1]."\">".$linea[1]."</option>\n";		
              } 
			  ?> 
      </select> 
      
	 <td nowrap="nowrap" align="=right"> <div align="left"> <strong><?php echo utf8_encode('Fecha:')?></strong> </div></td>
      <td> <input type="date" id="F_Ayuda_social" name="F_Ayuda_social" readonly=readonly <?php if (trim($row_Recordset1['Ayuda_social']) == "") echo "disabled='disabled'"; else echo ""; ?> value ="<?php echo $row_Recordset1['F_Ayuda_social']; ?>" size="32" style="text-transform:uppercase" onkeyup="javascript:this.value=this.value.toUpperCarse();" title="Fecha Ayuda_social" />
      <span class="Estilo1"></span></td>
	 
  </tr>	  
	   
	   <!------------------>
	   <!------------------>
	   <tr valign="baseline">
        <td nowrap="nowrap" align="right"><div align="left"><?php echo utf8_encode('37. Red cuidadores (zonas 3, 6, 7, 8 y 9) *periodos de inscripcion:')?></div></td>
		<td>
      <select onChange="('<?php echo date("Y-m-d"); ?>'); document.getElementById('F_Red_cuidadores').value= '<?php echo date("Y-m-d"); ?>';" name="Red_cuidadores" id="Red_cuidadores" <?php if (trim($row_Recordset1['Red_cuidadores']) == "" or trim($row_Recordset1['Red_cuidadores']) == "Atendido" or trim($row_Recordset1['Red_cuidadores']) == "Fallecido" or trim($row_Recordset1['Red_cuidadores']) == "No aplica" or trim($row_Recordset1['Red_cuidadores']) == "Renuente" or trim($row_Recordset1['Red_cuidadores']) == "Teléfono fuera de servicio") echo "disabled='disabled'" ; else echo "";?> value="<?php echo $row_Recordset1['Red_cuidadores']; ?>"   title="Red_cuidadores"> 
	  
	  <?php  
              $consulta= "SELECT * FROM Remision_secretaria order by descripcion asc";
              $resultado = mysqli_query($remision, $consulta) or die('La consulta fall&oacute;: ' . mysql_error());
              echo " <option value=\"".$row_Recordset1['Red_cuidadores']."\">".$row_Recordset1['Red_cuidadores']."</option>\n";
			  while($linea = mysqli_fetch_array($resultado)){ 
		       echo " <option value=\"".$linea[1]."\">".$linea[1]."</option>\n";		
              } 
			  ?> 
      </select> 
      
	 <td nowrap="nowrap" align="=right"> <div align="left"> <strong><?php echo utf8_encode('Fecha:')?></strong> </div></td>
      <td> <input type="date" id="F_Red_cuidadores" name="F_Red_cuidadores" readonly=readonly <?php if (trim($row_Recordset1['Red_cuidadores']) == "") echo "disabled='disabled'"; else echo ""; ?> value ="<?php echo $row_Recordset1['F_Red_cuidadores']; ?>" size="32" style="text-transform:uppercase" onkeyup="javascript:this.value=this.value.toUpperCarse();" title="Fecha Red_cuidadores" />
      <span class="Estilo1"></span></td>
	 
  </tr>	  
	   
	   

	   <tr valign="baseline">
        <td nowrap="nowrap" align="right"><div align="left"><?php echo utf8_encode('40. Certificacion de Discapacidad:')?></div></td>
		<td>
      <select onChange="('<?php echo date("Y-m-d"); ?>'); document.getElementById('F_Cer_Discapacidad').value= '<?php echo date("Y-m-d"); ?>';" name="Cer_Discapacidad" id="Cer_Discapacidad" <?php if (trim($row_Recordset1['Cer_Discapacidad']) == "" or trim($row_Recordset1['Cer_Discapacidad']) == "Atendido" or trim($row_Recordset1['Cer_Discapacidad']) == "Fallecido" or trim($row_Recordset1['Cer_Discapacidad']) == "No aplica" or trim($row_Recordset1['Cer_Discapacidad']) == "Renuente" or trim($row_Recordset1['Cer_Discapacidad']) == "Teléfono fuera de servicio") echo "disabled='disabled'" ; else echo "";?> value="<?php echo $row_Recordset1['Cer_Discapacidad']; ?>"   title="Cer_Discapacidad"> 
	  
	  <?php  
              $consulta= "SELECT * FROM Remision_secretaria order by descripcion asc";
              $resultado = mysqli_query($remision, $consulta) or die('La consulta fall&oacute;: ' . mysql_error());
              echo " <option value=\"".$row_Recordset1['Cer_Discapacidad']."\">".$row_Recordset1['Cer_Discapacidad']."</option>\n";
			  while($linea = mysqli_fetch_array($resultado)){ 
		       echo " <option value=\"".$linea[1]."\">".$linea[1]."</option>\n";		
              } 
			  ?> 
      </select> 
      
	 <td nowrap="nowrap" align="=right"> <div align="left"> <strong><?php echo utf8_encode('Fecha:')?></strong> </div></td>
      <td> <input type="date" id="F_Cer_Discapacidad" name="F_Cer_Discapacidad" readonly=readonly <?php if (trim($row_Recordset1['Cer_Discapacidad']) == "") echo "disabled='disabled'"; else echo ""; ?> value ="<?php echo $row_Recordset1['F_Cer_Discapacidad']; ?>" size="32" style="text-transform:uppercase" onkeyup="javascript:this.value=this.value.toUpperCarse();" title="Fecha Cer_Discapacidad" />
      <span class="Estilo1"></span></td>
	 
  </tr>	  
	   
	   
	   
	     <tr valign="baseline">	  
  <td nowrap="nowrap" align="=right"> <div align="left"> <strong><?php echo utf8_encode('Observaciones de Ingreso:')?></strong> </div></td>
      
	  <td> <textarea readonly input id="Observacion_ingreso_salud" name="Observacion_ingreso_salud" value="<?php echo $row_Recordset1['Observacion_ingreso_salud']; ?>" cols="65" rows="5" size="70" maxlength="255" title="Observacion_ingreso_salud"> <?php echo $row_Recordset1['Observacion_ingreso_salud'];?> </textarea>
		
	 </td>
     
  </tr>  
	   
	    <tr valign="baseline">	  
  <td nowrap="nowrap" align="=right"> <div align="left"> <strong><?php echo utf8_encode('Observaciones:')?></strong> </div></td>
      
	  <td> <textarea input id="Observacion_salud_publica" name="Observacion_salud_publica" value="<?php echo $row_Recordset1['Observacion_salud_publica']; ?>" cols="65" rows="5" size="70" maxlength="255" title="Observacion_salud_publica"> <?php echo $row_Recordset1['Observacion_salud_publica'];?> </textarea>
		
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
