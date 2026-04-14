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
		document.getElementById('Roedores').disabled = ''; // habilitado
		document.getElementById('Vectores').disabled = ''; // habilitado
		document.getElementById('Sintom_respiratorio').disabled = ''; // habilitado

		document.getElementById('Manipulacion_alimentos').disabled = ''; // habilitado
		document.getElementById('Bioseguridad').disabled = ''; // habilitado
		document.getElementById('Defi_con_hig_san_hume').disabled = ''; // habilitado		
		document.getElementById('Vacu_anti_can_fel').disabled = ''; // habilitado		
		
		// segundo y despues de que esten habilitados, se hace el submit
		document.form1.submit();
	}
		
</script>
</head>

<?php

session_start();

require_once('Connections/remision.php');

mysqli_select_db($remision, $database_remision);
$editFormAction = "Actualiza_remision_2_vigcon.php";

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
      <td nowrap="nowrap" align="right"><div align="left"><strong><?php echo utf8_encode('Teléfono:')?></strong></div></td>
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
  
   <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong><?php echo utf8_encode('Fecha de digitación:')?></strong></div></td>

          <td><input type="date" id="Fecha_digitacion" name="Fecha_digitacion" value="<?php echo $row_Recordset1['Fecha_digitacion']; ?>" readonly="readonly" onBlur="Fedad(); document.getElementById('Edad').value = Fedad(); " size="25" title="Fecha_digitacion"/> 
        
    </tr> 
  
       </tr>
    <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong><?php echo utf8_encode('Edad:')?></strong></div></td>
      <!--<td><input type="text" id="Edad" readonly="readonly" name="Edad" value="" size="32" title="EDAD" /></td>  -->
      <td><input type="text" id="Edad" name="Edad" value="<?php echo $row_Recordset1['Edad']; ?>" readonly="readonly" size="10" title="EDAD" />
      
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

     <td nowrap="nowrap" align="center"> <div align="center" class="Estilo2"><?php echo utf8_encode('SECRETARIA DE SALUD - CONTROL DE FACTORES DE RIESGO:')?></div></td>
       
       
	    <tr valign="baseline">
        <td nowrap="nowrap" align="right"><div align="left"><?php echo utf8_encode('24. Infestación de Roedores (Comunidad):')?></div></td>
		<td>
      <select onChange="('<?php echo date("Y-m-d"); ?>'); document.getElementById('F_Roedores').value= '<?php echo date("Y-m-d"); ?>';" name="Roedores" id="Roedores" <?php if (trim($row_Recordset1['Roedores']) == "" or trim($row_Recordset1['Roedores']) == "Atendido" or trim($row_Recordset1['Roedores']) == "Fallecido" or trim($row_Recordset1['Roedores']) == "No aplica" or trim($row_Recordset1['Roedores']) == "Renuente" or trim($row_Recordset1['Roedores']) == "Teléfono fuera de servicio") echo "disabled='disabled'" ; else echo "";?> value="<?php echo $row_Recordset1['Roedores']; ?>"   title="Roedores"> 
	  <?php  
              $consulta= "SELECT * FROM Remision_secretaria order by descripcion asc";
              $resultado = mysqli_query($remision, $consulta) or die('La consulta fall&oacute;: ' . mysql_error());
              echo " <option value=\"".$row_Recordset1['Roedores']."\">".$row_Recordset1['Roedores']."</option>\n";
			  while($linea = mysqli_fetch_array($resultado)){ 
		       echo " <option value=\"".$linea[1]."\">".$linea[1]."</option>\n";		
              } 
			  ?> 
      </select> 
	 <td nowrap="nowrap" align="=right"> <div align="left"> <strong><?php echo utf8_encode('Fecha:')?></strong> </div></td>
      <td> <input type="date" id="F_Roedores" name="F_Roedores" readonly=readonly <?php if (trim($row_Recordset1['Roedores']) == "") echo "disabled='disabled'"; else echo ""; ?> value ="<?php echo $row_Recordset1['F_Roedores']; ?>" size="32" style="text-transform:uppercase" onkeyup="javascript:this.value=this.value.toUpperCarse();" title="Fecha Roedores" />
      <span class="Estilo1"></span></td>
  </tr>
	     <tr valign="baseline">
        <td nowrap="nowrap" align="right"><div align="left"><?php echo utf8_encode('25. Vectores:')?></div></td>
		<td>
      <select onChange="('<?php echo date("Y-m-d"); ?>'); document.getElementById('F_Vectores').value= '<?php echo date("Y-m-d"); ?>';" name="Vectores" id="Vectores" <?php if (trim($row_Recordset1['Vectores']) == "" or trim($row_Recordset1['Vectores']) == "Atendido" or trim($row_Recordset1['Vectores']) == "Fallecido" or trim($row_Recordset1['Vectores']) == "No aplica" or trim($row_Recordset1['Vectores']) == "Renuente" or trim($row_Recordset1['Vectores']) == "Teléfono fuera de servicio") echo "disabled='disabled'" ; else echo "";?> value="<?php echo $row_Recordset1['Vectores']; ?>"   title="Vectores"> 
	  <?php  
              $consulta= "SELECT * FROM Remision_secretaria order by descripcion asc";
              $resultado = mysqli_query($remision, $consulta) or die('La consulta fall&oacute;: ' . mysql_error());
              echo " <option value=\"".$row_Recordset1['Vectores']."\">".$row_Recordset1['Vectores']."</option>\n";
			  while($linea = mysqli_fetch_array($resultado)){ 
		       echo " <option value=\"".$linea[1]."\">".$linea[1]."</option>\n";		
              } 
			  ?> 
      </select> 
	 <td nowrap="nowrap" align="=right"> <div align="left"> <strong><?php echo utf8_encode('Fecha:')?></strong> </div></td>
      <td> <input type="date" id="F_Vectores" name="F_Vectores" readonly=readonly <?php if (trim($row_Recordset1['Vectores']) == "") echo "disabled='disabled'"; else echo ""; ?> value ="<?php echo $row_Recordset1['F_Vectores']; ?>" size="32" style="text-transform:uppercase" onkeyup="javascript:this.value=this.value.toUpperCarse();" title="Fecha Vectores" />
      <span class="Estilo1"></span></td>
  </tr>

	   <tr valign="baseline">
        <td nowrap="nowrap" align="right"><div align="left"><?php echo utf8_encode('26. Sintomático Respiratorio (TB):')?></div></td>
		<td>
      <select onChange="('<?php echo date("Y-m-d"); ?>'); document.getElementById('F_Sintom_respiratorio').value= '<?php echo date("Y-m-d"); ?>';" name="Sintom_respiratorio" id="Sintom_respiratorio" <?php if (trim($row_Recordset1['Sintom_respiratorio']) == "" or trim($row_Recordset1['Sintom_respiratorio']) == "Atendido" or trim($row_Recordset1['Sintom_respiratorio']) == "Fallecido" or trim($row_Recordset1['Sintom_respiratorio']) == "No aplica" or trim($row_Recordset1['Sintom_respiratorio']) == "Renuente" or trim($row_Recordset1['Sintom_respiratorio']) == "Teléfono fuera de servicio") echo "disabled='disabled'" ; else echo "";?> value="<?php echo $row_Recordset1['Sintom_respiratorio']; ?>"   title="Sintom_respiratorio"> 
	  
	  <?php  
              $consulta= "SELECT * FROM Remision_secretaria order by descripcion asc";
              $resultado = mysqli_query($remision, $consulta) or die('La consulta fall&oacute;: ' . mysql_error());
              echo " <option value=\"".$row_Recordset1['Sintom_respiratorio']."\">".$row_Recordset1['Sintom_respiratorio']."</option>\n";
			  while($linea = mysqli_fetch_array($resultado)){ 
		       echo " <option value=\"".$linea[1]."\">".$linea[1]."</option>\n";		
              } 
			  ?> 
      </select> 
      
	 <td nowrap="nowrap" align="=right"> <div align="left"> <strong><?php echo utf8_encode('Fecha:')?></strong> </div></td>
      <td> <input type="date" id="F_Sintom_respiratorio" name="F_Sintom_respiratorio" readonly=readonly <?php if (trim($row_Recordset1['Sintom_respiratorio']) == "") echo "disabled='disabled'"; else echo ""; ?> value ="<?php echo $row_Recordset1['F_Sintom_respiratorio']; ?>" size="32" style="text-transform:uppercase" onkeyup="javascript:this.value=this.value.toUpperCarse();" title="Fecha Sintom_respiratorio" />
      <span class="Estilo1"></span></td>
	 
  </tr>	  
<tr valign="baseline">
        <td nowrap="nowrap" align="right"><div align="left"><?php echo utf8_encode('27. Curso de Manipulación de alimentos *periodos de inscripcion:')?></div></td>
		<td>
      <select onChange="('<?php echo date("Y-m-d"); ?>'); document.getElementById('F_Manipulacion_alimentos').value= '<?php echo date("Y-m-d"); ?>';" name="Manipulacion_alimentos" id="Manipulacion_alimentos" <?php if (trim($row_Recordset1['Manipulacion_alimentos']) == "" or trim($row_Recordset1['Manipulacion_alimentos']) == "Atendido" or trim($row_Recordset1['Manipulacion_alimentos']) == "Fallecido" or trim($row_Recordset1['Manipulacion_alimentos']) == "No aplica" or trim($row_Recordset1['Manipulacion_alimentos']) == "Renuente" or trim($row_Recordset1['Manipulacion_alimentos']) == "Teléfono fuera de servicio") echo "disabled='disabled'" ; else echo "";?> value="<?php echo $row_Recordset1['Manipulacion_alimentos']; ?>"   title="Manipulacion_alimentos"> 
	  <?php  
              $consulta= "SELECT * FROM Remision_secretaria order by descripcion asc";
              $resultado = mysqli_query($remision, $consulta) or die('La consulta fall&oacute;: ' . mysql_error());
              echo " <option value=\"".$row_Recordset1['Manipulacion_alimentos']."\">".$row_Recordset1['Manipulacion_alimentos']."</option>\n";
			  while($linea = mysqli_fetch_array($resultado)){ 
		       echo " <option value=\"".$linea[1]."\">".$linea[1]."</option>\n";		
              } 
			  ?> 
      </select> 
      
	 <td nowrap="nowrap" align="=right"> <div align="left"> <strong><?php echo utf8_encode('Fecha:')?></strong> </div></td>
      <td> <input type="date" id="F_Manipulacion_alimentos" name="F_Manipulacion_alimentos" readonly=readonly <?php if (trim($row_Recordset1['Manipulacion_alimentos']) == "") echo "disabled='disabled'"; else echo ""; ?> value ="<?php echo $row_Recordset1['F_Manipulacion_alimentos']; ?>" size="32" style="text-transform:uppercase" onkeyup="javascript:this.value=this.value.toUpperCarse();" title="Fecha Manipulacion_alimentos" />
      <span class="Estilo1"></span></td>
  </tr>	  
	   <tr valign="baseline">
        <td nowrap="nowrap" align="right"><div align="left"><?php echo utf8_encode('28. Curso de Bioseguridad *periodos de inscripcion:')?></div></td>
		<td>
      <select onChange="('<?php echo date("Y-m-d"); ?>'); document.getElementById('F_Bioseguridad').value= '<?php echo date("Y-m-d"); ?>';" name="Bioseguridad" id="Bioseguridad" <?php if (trim($row_Recordset1['Bioseguridad']) == "" or trim($row_Recordset1['Bioseguridad']) == "Atendido" or trim($row_Recordset1['Bioseguridad']) == "Fallecido" or trim($row_Recordset1['Bioseguridad']) == "No aplica" or trim($row_Recordset1['Bioseguridad']) == "Renuente" or trim($row_Recordset1['Bioseguridad']) == "Teléfono fuera de servicio") echo "disabled='disabled'" ; else echo "";?> value="<?php echo $row_Recordset1['Bioseguridad']; ?>"   title="Bioseguridad"> 
	  <?php  
              $consulta= "SELECT * FROM Remision_secretaria order by descripcion asc";
              $resultado = mysqli_query($remision, $consulta) or die('La consulta fall&oacute;: ' . mysql_error());
              echo " <option value=\"".$row_Recordset1['Bioseguridad']."\">".$row_Recordset1['Bioseguridad']."</option>\n";
			  while($linea = mysqli_fetch_array($resultado)){ 
		       echo " <option value=\"".$linea[1]."\">".$linea[1]."</option>\n";		
              } 
			  ?> 
      </select> 
	 <td nowrap="nowrap" align="=right"> <div align="left"> <strong><?php echo utf8_encode('Fecha:')?></strong> </div></td>
      <td> <input type="date" id="F_Bioseguridad" name="F_Bioseguridad" readonly=readonly <?php if (trim($row_Recordset1['Bioseguridad']) == "") echo "disabled='disabled'"; else echo ""; ?> value ="<?php echo $row_Recordset1['F_Bioseguridad']; ?>" size="32" style="text-transform:uppercase" onkeyup="javascript:this.value=this.value.toUpperCarse();" title="Fecha Bioseguridad" />
      <span class="Estilo1"></span></td>
  </tr>	 
	     <tr valign="baseline">
        <td nowrap="nowrap" align="right"><div align="left"><?php echo utf8_encode('29. Deficientes condiciones higiénico sanitarias y/o humedades graves en viviendas:')?></div></td>
		<td>
      <select onChange="('<?php echo date("Y-m-d"); ?>'); document.getElementById('F_Defi_con_hig_san_hume').value= '<?php echo date("Y-m-d"); ?>';" name="Defi_con_hig_san_hume" id="Defi_con_hig_san_hume" <?php if (trim($row_Recordset1['Defi_con_hig_san_hume']) == "" or trim($row_Recordset1['Defi_con_hig_san_hume']) == "Atendido" or trim($row_Recordset1['Defi_con_hig_san_hume']) == "Fallecido" or trim($row_Recordset1['Defi_con_hig_san_hume']) == "No aplica" or trim($row_Recordset1['Defi_con_hig_san_hume']) == "Renuente" or trim($row_Recordset1['Defi_con_hig_san_hume']) == "Teléfono fuera de servicio") echo "disabled='disabled'" ; else echo "";?> value="<?php echo $row_Recordset1['Defi_con_hig_san_hume']; ?>"   title="Defi_con_hig_san_hume"> 
	  <?php  
              $consulta= "SELECT * FROM Remision_secretaria order by descripcion asc";
              $resultado = mysqli_query($remision, $consulta) or die('La consulta fall&oacute;: ' . mysql_error());
              echo " <option value=\"".$row_Recordset1['Defi_con_hig_san_hume']."\">".$row_Recordset1['Defi_con_hig_san_hume']."</option>\n";
			  while($linea = mysqli_fetch_array($resultado)){ 
		       echo " <option value=\"".$linea[1]."\">".$linea[1]."</option>\n";		
              } 
			  ?> 
      </select> 
	 <td nowrap="nowrap" align="=right"> <div align="left"> <strong><?php echo utf8_encode('Fecha:')?></strong> </div></td>
      <td> <input type="date" id="F_Defi_con_hig_san_hume" name="F_Defi_con_hig_san_hume" readonly=readonly <?php if (trim($row_Recordset1['Defi_con_hig_san_hume']) == "") echo "disabled='disabled'"; else echo ""; ?> value ="<?php echo $row_Recordset1['F_Defi_con_hig_san_hume']; ?>" size="32" style="text-transform:uppercase" onkeyup="javascript:this.value=this.value.toUpperCarse();" title="Fecha Defi_con_hig_san_hume" />
      <span class="Estilo1"></span></td>
  </tr>
	     <tr valign="baseline">
        <td nowrap="nowrap" align="right"><div align="left"><?php echo utf8_encode('30. Vacunación antirrábica caninos y felinos:')?></div></td>
		<td>
      <select onChange="('<?php echo date("Y-m-d"); ?>'); document.getElementById('F_Vacu_anti_can_fel').value= '<?php echo date("Y-m-d"); ?>';" name="Vacu_anti_can_fel" id="Vacu_anti_can_fel" <?php if (trim($row_Recordset1['Vacu_anti_can_fel']) == "" or trim($row_Recordset1['Vacu_anti_can_fel']) == "Atendido" or trim($row_Recordset1['Vacu_anti_can_fel']) == "Fallecido" or trim($row_Recordset1['Vacu_anti_can_fel']) == "No aplica" or trim($row_Recordset1['Vacu_anti_can_fel']) == "Renuente" or trim($row_Recordset1['Vacu_anti_can_fel']) == "Teléfono fuera de servicio") echo "disabled='disabled'" ; else echo "";?> value="<?php echo $row_Recordset1['Vacu_anti_can_fel']; ?>"   title="Vacu_anti_can_fel"> 
	  <?php  
              $consulta= "SELECT * FROM Remision_secretaria order by descripcion asc";
              $resultado = mysqli_query($remision, $consulta) or die('La consulta fall&oacute;: ' . mysql_error());
              echo " <option value=\"".$row_Recordset1['Vacu_anti_can_fel']."\">".$row_Recordset1['Vacu_anti_can_fel']."</option>\n";
			  while($linea = mysqli_fetch_array($resultado)){ 
		       echo " <option value=\"".$linea[1]."\">".$linea[1]."</option>\n";		
              } 
			  ?> 
      </select> 
	 <td nowrap="nowrap" align="=right"> <div align="left"> <strong><?php echo utf8_encode('Fecha:')?></strong> </div></td>
      <td> <input type="date" id="F_Vacu_anti_can_fel" name="F_Vacu_anti_can_fel" readonly=readonly <?php if (trim($row_Recordset1['Vacu_anti_can_fel']) == "") echo "disabled='disabled'"; else echo ""; ?> value ="<?php echo $row_Recordset1['F_Vacu_anti_can_fel']; ?>" size="32" style="text-transform:uppercase" onkeyup="javascript:this.value=this.value.toUpperCarse();" title="Fecha Vacu_anti_can_fel" />
      <span class="Estilo1"></span></td>
  </tr>
 	   <tr valign="baseline">	  
  <td nowrap="nowrap" align="=right"> <div align="left"> <strong><?php echo utf8_encode('Observaciones:')?></strong> </div></td>
	  <td> <textarea input id="Observacion_factores_riesgo" name="Observacion_factores_riesgo" value="<?php echo $row_Recordset1['Observacion_factores_riesgo']; ?>" cols="65" rows="5" size="70" maxlength="255" title="Observacion_factores_riesgo"> <?php echo $row_Recordset1['Observacion_factores_riesgo'];?> </textarea>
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
