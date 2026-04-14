
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />

<html>
<style type="text/css">
<!--
.Estilo1 {color: #FF0000}
.Estilo2 {font-weight: bold}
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
	
	
	function ok()
	{
	
	if (document.getElementById('Fecha_visita').value == "")
		{
			alerta(document.getElementById('Fecha_visita'));
					return false;
		}
		
	if (document.getElementById('Fecha_digitacion').value == "")
		{
			alerta(document.getElementById('Fecha_digitacion'));
					return false;
		}
		
	if (document.getElementById('Edad').value == "")
		{
			alerta(document.getElementById('Edad'));
					return false;
		}
	
	
	if (document.getElementById('Regimen').value == "")
		{
		alerta(document.getElementById('Regimen'));
					return false;
		}

				
	if (document.getElementById('Aseguradora').value == "")
		{
		alerta(document.getElementById('Aseguradora'));
					return false;
		}
	
	
	
	if (document.getElementById('Programa').value == "")
		{
			alerta(document.getElementById('Programa'));
					return false;
		}
	
	
	if (document.getElementById('Programa').value == "Cero caries" && document.getElementById('Institucion_educativa').value == "")
		{
			alerta(document.getElementById('Institucion_educativa'));
					return false;
		}
	if (document.getElementById('Programa').value == "Cuidadores" && document.getElementById('Institucion_educativa').value == "")
		{
			alerta(document.getElementById('Institucion_educativa'));
					return false;
		}
	
	if (document.getElementById('Programa').value == "Escuela saludable" && document.getElementById('Institucion_educativa').value == "")
		{
			alerta(document.getElementById('Institucion_educativa'));
					return false;
		}
	
	
	
	
	if (document.getElementById('Programa').value == "Cero caries" && document.getElementById('Grado').value == "")
		{
			alerta(document.getElementById('Grado'));
					return false;
		}
	if (document.getElementById('Programa').value == "Cuidadores" && document.getElementById('Grado').value == "")
		{
			alerta(document.getElementById('Grado'));
					return false;
		}
	
	if (document.getElementById('Programa').value == "Escuela saludable" && document.getElementById('Grado').value == "")
		{
			alerta(document.getElementById('Grado'));
					return false;
		}
	


	document.form1.submit();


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

function Fedad(){
	fecha = new Date(document.getElementById('Fecha_nacimiento').value);
	hoy = new Date(document.getElementById('Fecha_visita').value);
	ed = parseInt((hoy -fecha)/365/24/60/60/1000);
	if (isNaN(ed)) return null; else return ed;
}


		
</script>
</head>

<?php
session_start();

require_once('Connections/remision.php');

mysql_select_db($database_remision, $remision);
$editFormAction = "Ingreso_exitoso_remision.php"; 

if(empty($_POST["Identificacion"])) 
	$identificacion = $_GET["vid"];
else
	$identificacion = $_POST["Identificacion"];


$query_Recordset1 = "SELECT * FROM tbl_usuario WHERE Identificacion='".$identificacion."'";
$Recordset1 = mysql_query($query_Recordset1, $remision) or die(mysql_error());
$row_Recordset1 = mysql_fetch_assoc($Recordset1);
$totalRows_Recordset1 = mysql_num_rows($Recordset1);


?><!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>INGRESO DE USUARIOS</title>
</head>
<body>
<p>&nbsp;</p>
<form action="<?php echo $editFormAction; ?>" method="post" name="form1" id="form1">
   <P>
  <div align="center"><strong>DATOS DEL USUARIO</strong></div>
 
  <table align="center">
  
   <tr valign="baseline">
       <td width="188" align="right" nowrap="nowrap"><div align="left"><strong>Tipo identificaci&oacute;n:</strong></div></td>
       <td><input type="text" name="Tipo_id" id="Tipo_id" value="<?php echo $row_Recordset1['Tipo_id']; ?>" readOnly="readOnly" size="32" style="text-transform:uppercase" onKeyUp="javascript:this.value=this.value.toUpperCase();" title="Tipo_id"/>
   </tr>
       
       
  
        
      <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong>Identificación:</strong></div></td>
      <td><input type="text" name="Identificacion" id="Identificacion" value="<?php echo $row_Recordset1['Identificacion']; ?>" readOnly="readOnly" size="32" style="text-transform:uppercase" onKeyUp="javascript:this.value=this.value.toUpperCase();" title="Identificacion"/>
   </tr>
    
    
           
       <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong>Primer nombre:</strong></div></td>
     <!-- <td><input type="text" name="Primer_nombre" id="Primer_nombre" value="" size="32" style="text-transform:uppercase" onKeyUp="javascript:this.value=this.value.toUpperCase();" title="PRIMER NOMBRE"/>  -->
     <td><input type="text" name="Primer_nombre" id="Primer_nombre" value="<?php echo $row_Recordset1['Primer_nombre']; ?>"  readOnly="readOnly" size="32" style="text-transform:uppercase" onKeyUp="javascript:this.value=this.value.toUpperCase();"title="PRIMER NOMBRE"/>
        </td>
    </tr>
    
    <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong>Segundo nombre:</strong></div></td> 
     <!-- <td><input type="text" name="Segundo_nombre" id="Segundo_nombre" value="" size="32" style="text-transform:uppercase" onKeyUp="javascript:this.value=this.value.toUpperCase();" title="SEGUNDO NOMBRE"/></td> -->
	  <td><input type="text" name="Segundo_nombre" id="Segundo_nombre" value="<?php echo $row_Recordset1['Segundo_nombre']; ?>" readOnly="readOnly" size="32" style="text-transform:uppercase" onKeyUp="javascript:this.value=this.value.toUpperCase();" title="SEGUNDO NOMBRE"/></td>
    </tr>
    
    
    
    <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong>Primer apellido:</strong></div></td>

            <td><input type="text" name="Primer_apellido" id="Primer_apellido" value="<?php echo $row_Recordset1['Primer_apellido']; ?>" readOnly="readOnly" size="32" style="text-transform:uppercase" onKeyUp="javascript:this.value=this.value.toUpperCase();" title="PRIMER APELLIDO" /> 
        </td>
  
    </tr>
    <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong>Segundo apellido:</strong></div></td>
            <td><input type="text" name="Segundo_apellido" id="Segundo_apellido" value="<?php echo $row_Recordset1['Segundo_apellido']; ?>" readOnly="readOnly" size="32" style="text-transform:uppercase" onKeyUp="javascript:this.value=this.value.toUpperCase();" title="SEGUNDO APELLIDO"/></td>
    </tr>
       
      
      
      
      <tr valign="baseline">
       <td width="188" align="right" nowrap="nowrap"><div align="left"><strong>Sexo:</strong></div></td>
      <td><input type="text" name="Sexo" id="Sexo" value="<?php echo $row_Recordset1['Sexo']; ?>" readOnly="readOnly" size="10" style="text-transform:uppercase" onKeyUp="javascript:this.value=this.value.toUpperCase();" title="Sexo"/></td>
    </tr>
  
      
       <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong>Fecha de nacimiento:</strong></div></td>
     <td><input type="date" id="Fecha_nacimiento" name="Fecha_nacimiento" value="<?php echo $row_Recordset1['Fecha_nacimiento']; ?>"  readOnly="readOnly" size="25" style="text-transform:uppercase" onKeyUp="javascript:this.value=this.value.toUpperCase();" title="FECHA DE NACIMIENTO"/> 
       </td>
    </tr> 
       
       
      
       

    <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong>Identificacion del cotizante:</strong></div></td>
     <td><input type="text" name="Identificacion_cotizante" id="Identificacion_cotizante" value="<?php echo $row_Recordset1['Identificacion_cotizante']; ?>"  readOnly="readOnly" size="32" style="text-transform:uppercase" onKeyUp="javascript:this.value=this.value.toUpperCase();" title="Identificacion_cotizante"/></td>
    </tr>
     
        <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong>Dirección:</strong></div></td>
     <td><input type="text" name="Direccion" id="Direccion" value="<?php echo $row_Recordset1['Direccion']; ?>" readOnly="readOnly" size="32" style="text-transform:uppercase" onKeyUp="javascript:this.value=this.value.toUpperCase();" title="Direccion"/></td>
    </tr>
       
           <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong>Telefono:</strong></div></td>
     <td><input type="text" name="Telefono" id="Telefono" value="<?php echo $row_Recordset1['Telefono']; ?>" readOnly="readOnly" size="32" style="text-transform:uppercase" onKeyUp="javascript:this.value=this.value.toUpperCase();" title="Telefono"/></td>
    </tr>
       
       <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong>Celular:</strong></div></td>
     <td><input type="text" name="Celular" id="Celular" value="<?php echo $row_Recordset1['Celular']; ?>" readOnly="readOnly" size="32" style="text-transform:uppercase" onKeyUp="javascript:this.value=this.value.toUpperCase();" title="Celular"/></td>
    </tr>
    
    
    
     <tr valign="baseline">
       <td width="188" align="right" nowrap="nowrap"><div align="left"><strong>Barrio:</strong></div></td>
     
      <td><input type="text" name="Barrio" id="Barrio" value="<?php echo $row_Recordset1['Barrio']; ?>"  readOnly="readOnly" size="32" style="text-transform:uppercase" onKeyUp="javascript:this.value=this.value.toUpperCase();" title="Celular"/></td>
    </tr>
   
   
   
 
  <table align="center">
     <div align="center"><strong>INGRESO DE REMISIONES</strong></div>
    <tr valign="baseline">
       <td width="204" align="right" nowrap="nowrap"><div align="left"><strong>Tipo identificaci&oacute;n:</strong></div></td>
     
      <td><input type="text" name="Tipo_id" id="Tipo_id" value="<?php echo $row_Recordset1['Tipo_id']; ?>" readOnly="readOnly" size="32" style="text-transform:uppercase" onKeyUp="javascript:this.value=this.value.toUpperCase();" title="Tipo_id"/>
   </tr>
     
     
     
    
        <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong>N&uacute;mero identificaci&oacute;n:</strong></div></td>
    <td><input type="text" name="Identificacion" id="Identificacion" value="<?php echo $row_Recordset1['Identificacion']; ?>" readOnly="readOnly" size="32" style="text-transform:uppercase" onKeyUp="javascript:this.value=this.value.toUpperCase();" title="Identificacion"/>
   </tr>
        
      
         
       
        <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong>Fecha de captación:</strong></div></td>

          <td><input type="date" id="Fecha_visita" name="Fecha_visita" value="" onBlur="Fedad(); document.getElementById('Edad').value = Fedad(); " size="25" title="Fecha_visita"/> 
        <span class="Estilo1">*</span></td>
    </tr> 
  
   <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong>Fecha de digitacion:</strong></div></td>

          <td><input type="date" id="Fecha_digitacion" name="Fecha_digitacion" value="" onBlur="Fedad(); document.getElementById('Edad').value = Fedad(); " size="25" title="Fecha_digitacion"/> 
        <span class="Estilo1">*</span></td>
    </tr> 
  
  
  
       </tr>
    <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong>Edad:</strong></div></td>
      <!--<td><input type="text" id="Edad" readonly="readonly" name="Edad" value="" size="32" title="EDAD" /></td>  -->
      <td><input type="text" id="Edad" name="Edad" value="" readonly="readonly" size="10" title="EDAD" />
      <span class="Estilo1">*</span></td> 
    </tr>
       
       <tr valign="baseline">
       <td width="204" align="right" nowrap="nowrap"><div align="left"><strong>Programa:</strong></div></td>
      <td width="192"><select name="Programa" id="Programa" title="Programa">
      <option value="Empresa saludable">Empresa saludable</option>
	  <option value="Barrio saludable">Barrio saludable</option>
	  <option value="Escuela saludable">Escuela saludable</option>
	  <option value="Cero caries">Cero caries</option>
	 <option value="Cuidadores">Cuidadores</option>
      <option value="programa familia">programa familia</option>
	  <option value="Entorno saludable">Entorno saludable</option>
     <option value="" selected> </option>                     
      </select>
        <span class="Estilo1">*</span></td>
    </tr>
       
        <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong>Institución educativa:</strong></div></td>
     <!-- <td><input type="text" name="Primer_nombre" id="Primer_nombre" value="" size="32" style="text-transform:uppercase" onKeyUp="javascript:this.value=this.value.toUpperCase();" title="PRIMER NOMBRE"/>  -->
     <td><input type="text" name="Institucion_educativa" id="Institucion_educativa" value="" size="32" title="INSTITUCION EDUCATIVA"/>
        
    </tr>
         <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong>Grado:</strong></div></td>
     <!-- <td><input type="text" name="Primer_nombre" id="Primer_nombre" value="" size="32" style="text-transform:uppercase" onKeyUp="javascript:this.value=this.value.toUpperCase();" title="PRIMER NOMBRE"/>  -->
     <td><input type="text" name="Grado" id="Grado" value="" size="10" title="GRADO"/>
        
    </tr>
	
	     
       <tr valign="baseline">
       <td width="204" align="right" nowrap="nowrap"><div align="left"><strong>Regimen:</strong></div></td>
      <td width="192"><select name="Regimen" id="Regimen" title="Regimen">
      <option value="Contributivo">Contributivo</option>
	  <option value="Subsidiado">Subsidiado</option>
	  <option value="Especial">Especial</option>
	  <option value="Vinculado">Vinculado</option>
	  <option value="Particular">Particular</option>
	  <option value="" selected> </option>                     
      </select>
        <span class="Estilo1">*</span></td>  
    </tr>
   
	
       
	   
	   
	   <tr valign="baseline">
       <td width="188" align="right" nowrap="nowrap"><div align="left"><strong>Aseguradora:</strong></div></td>
     
		<td width="208"><select name="Aseguradora" id="Aseguradora" value="<?php echo $row_Recordset1['Aseguradora'];?>" title="Aseguradora"/>
       	   <?php  
              $consulta= "SELECT * FROM `eps` WHERE `Estado`='Activo' order by nombre_eps asc";

              $resultado = mysql_query($consulta) or die('La consulta fall&oacute;: ' . mysql_error());
               echo " <option value=\"".$row_Recordset1['Aseguradora']."\">".$row_Recordset1['Aseguradora']."</option>\n";
			  while($linea = mysql_fetch_array($resultado))
			  { 
		      echo " <option value=\"".$linea[1]."\">".$linea[1]."</option>\n";
			  }
			  ?> 
		</select> 
    	    <span class="Estilo1">*</span> </td>    
	   </tr>
  
	   
	   
	   </table>
       
       
 <table align="center">
       
       <td nowrap="nowrap" align="center"> <div align="center"><strong>PROGRAMAS DE DETECCIÓN TEMPRANA Y PROTECCIÓN ESPECÍFICA:</strong></div></td>
       
       
	 <tr valign="baseline">
          <td nowrap="nowrap" align="right"><div align="left">1. Detección de alteraciones del crecimiento y desarrollo < de 10 a&ntilde;os:</div></td>
          <td><select input type="text" name="Crecimiento_desarrollo" id="Crecimiento_desarrollo" value="" title="Crecimiento_desarrollo"> 
	      <option></option>
          <?php  
              $consulta= "SELECT * FROM Remision_pyp_ingreso order by descripcion asc";
              $resultado = mysql_query($consulta) or die('La consulta fall&oacute;: ' . mysql_error());
              while($linea = mysql_fetch_array($resultado)){ 
		      echo " <option value=\"".$linea[1]."\">".$linea[1]."</option>\n";
              } 
              ?> 
      </select>      
  </tr>
  
   <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left">2. Detección temprana de las alteraciones del joven sano de 10 a 29 a&ntilde;os:</div></td>
      <td><select input type="text" name="Joven" id="Joven" value="" title="Joven">    
	<option></option>
	 <?php  
              $consulta= "SELECT * FROM Remision_pyp_ingreso order by descripcion asc";
              $resultado = mysql_query($consulta) or die('La consulta fall&oacute;: ' . mysql_error());
              while($linea = mysql_fetch_array($resultado)){ 
		      echo " <option value=\"".$linea[1]."\">".$linea[1]."</option>\n";
              } 
              ?> 
      </select> 
     </tr> 
  
   <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left">3. Detección de las alteraciones del adulto:</div></td>
      <td><select input type="text" name="Adulto" id="Adulto" value="" title="Adulto"> 
	<option></option>
	<?php  
              $consulta= "SELECT * FROM Remision_pyp_ingreso order by descripcion asc";
              $resultado = mysql_query($consulta) or die('La consulta fall&oacute;: ' . mysql_error());
              while($linea = mysql_fetch_array($resultado)){ 
		      echo " <option value=\"".$linea[1]."\">".$linea[1]."</option>\n";
              } 
              ?> 
      </select>       
  </tr>
  
  <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left">4. Atención en planificación familiar a hombres y mujeres:</div></td> 
	  <td><select input type="text" name="Planificacion" id="Planificacion" value="" title="Planificacion"> 
    <option></option>
	  <?php  
              $consulta= "SELECT * FROM Remision_pyp_ingreso order by descripcion asc";
              $resultado = mysql_query($consulta) or die('La consulta fall&oacute;: ' . mysql_error());
              while($linea = mysql_fetch_array($resultado)){ 
		      echo " <option value=\"".$linea[1]."\">".$linea[1]."</option>\n";
              } 
              ?> 
      </select>     
  </tr>
  
  <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left">5. Detección temprana de las alteraciones del embarazo:</div></td>
      <td><select input type="text" name="Embarazo" id="Embarazo" value="" title="Embarazo"> 
	<option></option>
	 <?php  
              $consulta= "SELECT * FROM Remision_pyp_ingreso order by descripcion asc";
              $resultado = mysql_query($consulta) or die('La consulta fall&oacute;: ' . mysql_error());
              while($linea = mysql_fetch_array($resultado)){ 
		      echo " <option value=\"".$linea[1]."\">".$linea[1]."</option>\n";
              } 
              ?> 
      </select>    
  </tr>
  
  <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left">6. Detección temprana de las alteraciones del cuello uterino:</div></td>
      <td><select input type="text" name="Cuello_uterino" id="Cuello_uterino" value="" title="Cuello_uterino"> 
    <option></option>
	  <?php  
              $consulta= "SELECT * FROM Remision_pyp_ingreso order by descripcion asc";
              $resultado = mysql_query($consulta) or die('La consulta fall&oacute;: ' . mysql_error());
              while($linea = mysql_fetch_array($resultado)){ 
		      echo " <option value=\"".$linea[1]."\">".$linea[1]."</option>\n";
              } 
              ?> 
      </select> 
  </tr>
  
  <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left">7. Atención preventiva en salud bucal:</div></td>
      <td><select input type="text" name="Salud_oral" id="Salud_oral" value="" title="Salud_oral"> 
    <option></option>
	  <?php  
              $consulta= "SELECT * FROM Remision_pyp_ingreso order by descripcion asc";
              $resultado = mysql_query($consulta) or die('La consulta fall&oacute;: ' . mysql_error());
              while($linea = mysql_fetch_array($resultado)){ 
		      echo " <option value=\"".$linea[1]."\">".$linea[1]."</option>\n";
              } 
              ?> 
      </select>  
  </tr>
  
  <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left">8. Vacunación:</div></td>
      <td><select input type="text" name="Vacunacion" id="Vacunacion" value="" title="Vacunacion"> 
	<option></option>
	 <?php  
              $consulta= "SELECT * FROM Remision_pyp_ingreso order by descripcion asc";
              $resultado = mysql_query($consulta) or die('La consulta fall&oacute;: ' . mysql_error());
              while($linea = mysql_fetch_array($resultado)){ 
		      echo " <option value=\"".$linea[1]."\">".$linea[1]."</option>\n";
              } 
              ?> 
      </select>        
  </tr>
  
    <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left">9. Detección temprana de las alteraciones de la agudeza visual (4-11-16-45-55-65 y mas de 65 a&ntilde;os):</div></td>
      <td><select input type="text" name="Agudeza_visual" id="Agudeza_visual" value="" title="Agudeza_visual"> 
    <option></option>
	  <?php  
              $consulta= "SELECT * FROM Remision_pyp_ingreso order by descripcion asc";
              $resultado = mysql_query($consulta) or die('La consulta fall&oacute;: ' . mysql_error());
              while($linea = mysql_fetch_array($resultado)){ 
		      echo " <option value=\"".$linea[1]."\">".$linea[1]."</option>\n";
              } 
              ?> 
      </select>  
  </tr>
  
   <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left">10. Detección temprana de las alteraciones de la mama:</div></td>
      <td><select input type="text" name="Alteraciones_mama" id="Alteraciones_mama" value="" title="Alteraciones_mama"> 
    <option></option>
	  <?php  
              $consulta= "SELECT * FROM Remision_pyp_ingreso order by descripcion asc";
              $resultado = mysql_query($consulta) or die('La consulta fall&oacute;: ' . mysql_error());
              while($linea = mysql_fetch_array($resultado)){ 
		      echo " <option value=\"".$linea[1]."\">".$linea[1]."</option>\n";
              } 
              ?> 
      </select> 
     
  </tr>
  
  <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left">Adicciones:</div></td>
      <td><select input type="text" name="Aseguradora_adicciones" id="Aseguradora_adicciones" value="" title="Aseguradora_adicciones"> 
    <option></option>
	  <?php  
              $consulta= "SELECT * FROM Remision_pyp_ingreso order by descripcion asc";
              $resultado = mysql_query($consulta) or die('La consulta fall&oacute;: ' . mysql_error());
              while($linea = mysql_fetch_array($resultado)){ 
		      echo " <option value=\"".$linea[1]."\">".$linea[1]."</option>\n";
              } 
              ?> 
      </select> 
     
  </tr>
  
  <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left">Salud Mental:</div></td>
      <td><select input type="text" name="Aseguradora_salud_mental" id="Aseguradora_salud_mental" value="" title="Aseguradora_salud_mental"> 
    <option></option>
	  <?php  
              $consulta= "SELECT * FROM Remision_pyp_ingreso order by descripcion asc";
              $resultado = mysql_query($consulta) or die('La consulta fall&oacute;: ' . mysql_error());
              while($linea = mysql_fetch_array($resultado)){ 
		      echo " <option value=\"".$linea[1]."\">".$linea[1]."</option>\n";
              } 
              ?> 
      </select> 
     
  </tr>
  
  
   </tr>
         <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong>Observacion:</strong></div></td>
     <!-- <td><input type="text" name="Primer_nombre" id="Primer_nombre" value="" size="32" style="text-transform:uppercase" onKeyUp="javascript:this.value=this.value.toUpperCase();" title="PRIMER NOMBRE"/>  -->
     <td><input type="text" name="Observacion_ingreso_aseguradora" id="Observacion_ingreso_aseguradora" value="" size="100" title="Observacion_ingreso_aseguradora"/>
        
    </tr>
  
 
  
  
  
  
  
  
  
     <td nowrap="nowrap" align="center"> <div align="center" class="Estilo2">SECRETARIA DE SALUD:</div></td>
    
          <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left">11. APS Salud Mental:</div></td>
      <td><select input type="text" name="Salud_mental" id="Salud_mental" value="" title="Salud_mental"> 
    <option></option>
	  <?php  
              $consulta= "SELECT * FROM Remision_secretaria_ingreso order by descripcion asc";
              $resultado = mysql_query($consulta) or die('La consulta fall&oacute;: ' . mysql_error());
              while($linea = mysql_fetch_array($resultado)){ 
		      echo " <option value=\"".$linea[1]."\">".$linea[1]."</option>\n";
              } 
			  ?> 
      </select> 
     </tr>
  
      <tr valign="baseline">
        <td nowrap="nowrap" align="right"><div align="left">12. Adicciones:</div></td>
      <td><select input type="text" name="Adicciones" id="Adicciones" value="" title="Adicciones"> 
    <option></option>
	  <?php  
              $consulta= "SELECT * FROM Remision_secretaria_ingreso order by descripcion asc";
              $resultado = mysql_query($consulta) or die('La consulta fall&oacute;: ' . mysql_error());
              while($linea = mysql_fetch_array($resultado)){ 
		      echo " <option value=\"".$linea[1]."\">".$linea[1]."</option>\n";
              } 
			  ?> 
      </select>       
  </tr>     

	<tr valign="baseline">
        <td nowrap="nowrap" align="right"><div align="left">13. Sin SGSSS:</div></td>
      <td><select input type="text" name="Sin_sgsss" id="Sin_sgsss" value="" title="Sin_sgsss"> 
    <option></option>
	  <?php  
              $consulta= "SELECT * FROM Remision_secretaria_ingreso order by descripcion asc";
              $resultado = mysql_query($consulta) or die('La consulta fall&oacute;: ' . mysql_error());
              while($linea = mysql_fetch_array($resultado)){ 
		      echo " <option value=\"".$linea[1]."\">".$linea[1]."</option>\n";
              } 
			  ?> 
      </select>    
	</tr>

	<tr valign="baseline">
        <td nowrap="nowrap" align="right"><div align="left">14. Roedores (comunidad):</div></td>
      <td><select input type="text" name="Roedores" id="Roedores" value="" title="Roedores"> 
    <option></option>
	  <?php  
              $consulta= "SELECT * FROM Remision_secretaria_ingreso order by descripcion asc";
              $resultado = mysql_query($consulta) or die('La consulta fall&oacute;: ' . mysql_error());
              while($linea = mysql_fetch_array($resultado)){ 
		      echo " <option value=\"".$linea[1]."\">".$linea[1]."</option>\n";
              } 
			  ?> 
      </select> 
  </tr>

	<tr valign="baseline">
        <td nowrap="nowrap" align="right"><div align="left">15. Vectores:</div></td>
      <td><select input type="text" name="Vectores" id="Vectores" value="" title="Vectores"> 
    <option></option>
	  <?php  
              $consulta= "SELECT * FROM Remision_secretaria_ingreso order by descripcion asc";
              $resultado = mysql_query($consulta) or die('La consulta fall&oacute;: ' . mysql_error());
              while($linea = mysql_fetch_array($resultado)){ 
		      echo " <option value=\"".$linea[1]."\">".$linea[1]."</option>\n";
              } 
			  ?> 
      </select> 
	</tr>
	
	<tr valign="baseline">
        <td nowrap="nowrap" align="right"><div align="left">16. Manipulación de alimentos:</div></td>
      <td><select input type="text" name="Manipulacion_alimentos" id="Manipulacion_alimentos" value="" title="Manipulacion_alimentos"> 
    <option></option>
	  <?php  
              $consulta= "SELECT * FROM Remision_secretaria_ingreso order by descripcion asc";
              $resultado = mysql_query($consulta) or die('La consulta fall&oacute;: ' . mysql_error());
              while($linea = mysql_fetch_array($resultado)){ 
		      echo " <option value=\"".$linea[1]."\">".$linea[1]."</option>\n";
              } 
			  ?> 
      </select> 
	</tr>
       
	       
	   <tr valign="baseline">
        <td nowrap="nowrap" align="right"><div align="left">17. Bioseguridad:</div></td>
      <td><select input type="text" name="Bioseguridad" id="Bioseguridad" value="" title="Bioseguridad"> 
   <option></option>
	  <?php  
              $consulta= "SELECT * FROM Remision_secretaria_ingreso order by descripcion asc";
              $resultado = mysql_query($consulta) or die('La consulta fall&oacute;: ' . mysql_error());
              while($linea = mysql_fetch_array($resultado)){ 
		      echo " <option value=\"".$linea[1]."\">".$linea[1]."</option>\n";
              } 
			  ?> 
      </select> 
       
  </tr>
	
	
	
	
	
	<tr valign="baseline">
        <td nowrap="nowrap" align="right"><div align="left">18. Red lactancia Municipal:</div></td>
      <td><select input type="text" name="Red_lactancia" id="Red_lactancia" value="" title="Red_lactancia"> 
    <option></option>
	 <?php  
              $consulta= "SELECT * FROM Remision_secretaria_ingreso order by descripcion asc";
              $resultado = mysql_query($consulta) or die('La consulta fall&oacute;: ' . mysql_error());
              while($linea = mysql_fetch_array($resultado)){ 
		      echo " <option value=\"".$linea[1]."\">".$linea[1]."</option>\n";
              } 
			  ?> 
      </select>  
  </tr>

  <tr valign="baseline">
        <td nowrap="nowrap" align="right"><div align="left">19. Programas de enfermedades cronicas (HTA, DM, EPOC, Osteoartulares):</div></td>
      <td><select input type="text" name="Enfermedad_cronica" id="Enfermedad_cronica" value="" title="Enfermedad_cronica"> 
   <option></option>
	 <?php  
              $consulta= "SELECT * FROM Remision_secretaria_ingreso order by descripcion asc";
              $resultado = mysql_query($consulta) or die('La consulta fall&oacute;: ' . mysql_error());
              while($linea = mysql_fetch_array($resultado)){ 
		      echo " <option value=\"".$linea[1]."\">".$linea[1]."</option>\n";
              } 
			  ?> 
      </select>        
  </tr>

  <tr valign="baseline">
        <td nowrap="nowrap" align="right"><div align="left">20. PANI Gestantes:</div></td>
      <td><select input type="text" name="Pani_gestantes" id="Pani_gestantes" value="" title="Pani_gestantes"> 
   <option></option>
	  <?php  
              $consulta= "SELECT * FROM Remision_secretaria_ingreso order by descripcion asc";
              $resultado = mysql_query($consulta) or die('La consulta fall&oacute;: ' . mysql_error());
              while($linea = mysql_fetch_array($resultado)){ 
		      echo " <option value=\"".$linea[1]."\">".$linea[1]."</option>\n";
              } 
			  ?> 
      </select> 
     </tr>
  
  <tr valign="baseline">
        <td nowrap="nowrap" align="right"><div align="left">21. MANA entre 6 meses y < 6 años:</div></td>
      <td><select input type="text" name="Mana" id="Mana" value="" title="Mana"> 
   <option></option>
	  <?php  
              $consulta= "SELECT * FROM Remision_secretaria_ingreso order by descripcion asc";
              $resultado = mysql_query($consulta) or die('La consulta fall&oacute;: ' . mysql_error());
              while($linea = mysql_fetch_array($resultado)){ 
		      echo " <option value=\"".$linea[1]."\">".$linea[1]."</option>\n";
              } 
			  ?> 
      </select> 
   </tr>
  
   
   
   <tr valign="baseline">
        <td nowrap="nowrap" align="right"><div align="left">Ver mejor:</div></td>
      <td><select input type="text" name="Ver_mejor" id="Ver_mejor" value="" title="Ver_mejor"> 
   <option></option>
	  <?php  
              $consulta= "SELECT * FROM Remision_secretaria_ingreso order by descripcion asc";
              $resultado = mysql_query($consulta) or die('La consulta fall&oacute;: ' . mysql_error());
              while($linea = mysql_fetch_array($resultado)){ 
		      echo " <option value=\"".$linea[1]."\">".$linea[1]."</option>\n";
              } 
			  ?> 
      </select> 
   </tr>
   
  

  <tr valign="baseline">
        <td nowrap="nowrap" align="right"><div align="left">Sonreir mejor:</div></td>
      <td><select input type="text" name="Sonreir_mejor" id="Sonreir_mejor" value="" title="Sonreir_mejor"> 
   <option></option>
	  <?php  
              $consulta= "SELECT * FROM Remision_secretaria_ingreso order by descripcion asc";
              $resultado = mysql_query($consulta) or die('La consulta fall&oacute;: ' . mysql_error());
              while($linea = mysql_fetch_array($resultado)){ 
		      echo " <option value=\"".$linea[1]."\">".$linea[1]."</option>\n";
              } 
			  ?> 
      </select> 
   </tr>
   
   
   
   <tr valign="baseline">
        <td nowrap="nowrap" align="right"><div align="left">Ayuda social:</div></td>
      <td><select input type="text" name="Ayuda_social" id="Ayuda_social" value="" title="Ayuda_social"> 
   <option></option>
	  <?php  
              $consulta= "SELECT * FROM Remision_secretaria_ingreso order by descripcion asc";
              $resultado = mysql_query($consulta) or die('La consulta fall&oacute;: ' . mysql_error());
              while($linea = mysql_fetch_array($resultado)){ 
		      echo " <option value=\"".$linea[1]."\">".$linea[1]."</option>\n";
              } 
			  ?> 
      </select> 
   </tr>
   
   
   
    <tr valign="baseline">
        <td nowrap="nowrap" align="right"><div align="left">Red cuidadores:</div></td>
      <td><select input type="text" name="Red_cuidadores" id="Red_cuidadores" value="" title="Red_cuidadores"> 
   <option></option>
	  <?php  
              $consulta= "SELECT * FROM Remision_secretaria_ingreso order by descripcion asc";
              $resultado = mysql_query($consulta) or die('La consulta fall&oacute;: ' . mysql_error());
              while($linea = mysql_fetch_array($resultado)){ 
		      echo " <option value=\"".$linea[1]."\">".$linea[1]."</option>\n";
              } 
			  ?> 
      </select> 
   </tr>
   
    <tr valign="baseline">
        <td nowrap="nowrap" align="right"><div align="left">6000 Familias:</div></td>
      <td><select input type="text" name="Familias_seismil" id="Familias_seismil" value="" title="Familias_seismil"> 
   <option></option>
	  <?php  
              $consulta= "SELECT * FROM Remision_secretaria_ingreso order by descripcion asc";
              $resultado = mysql_query($consulta) or die('La consulta fall&oacute;: ' . mysql_error());
              while($linea = mysql_fetch_array($resultado)){ 
		      echo " <option value=\"".$linea[1]."\">".$linea[1]."</option>\n";
              } 
			  ?> 
      </select> 
   </tr>
   
   
    <tr valign="baseline">
        <td nowrap="nowrap" align="right"><div align="left">Embarazada menor de 19 años:</div></td>
      <td><select input type="text" name="Embarazo_menos_19_anos" id="Embarazo_menos_19_anos" value="" title="Embarazo_menos_19_anos"> 
   <option></option>
	  <?php  
              $consulta= "SELECT * FROM Remision_secretaria_ingreso order by descripcion asc";
              $resultado = mysql_query($consulta) or die('La consulta fall&oacute;: ' . mysql_error());
              while($linea = mysql_fetch_array($resultado)){ 
		      echo " <option value=\"".$linea[1]."\">".$linea[1]."</option>\n";
              } 
			  ?> 
      </select> 
   </tr>
   
    </tr>
         <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong>Observacion:</strong></div></td>
     <!-- <td><input type="text" name="Primer_nombre" id="Primer_nombre" value="" size="32" style="text-transform:uppercase" onKeyUp="javascript:this.value=this.value.toUpperCase();" title="PRIMER NOMBRE"/>  -->
     <td><input type="text" name="Observacion_ingreso_salud" id="Observacion_ingreso_salud" value="" size="100" title="Observacion_ingreso_salud"/>
        
    </tr>
   
    
   
  
     <td nowrap="nowrap" align="center"> <div align="center" class="Estilo2">SECRETARIA DE OBRAS PUBLICAS</div></td>
  
  <tr valign="baseline">
        <td nowrap="nowrap" align="right"><div align="left">22. Obras públicas:</div></td>
      <td><select input type="text" name="Obras_publicas" id="Obras_publicas" value="" title="Obras_publicas"> 
   <option></option>
	  <?php  
              $consulta= "SELECT * FROM Remision_secretaria_ingreso order by descripcion asc";
              $resultado = mysql_query($consulta) or die('La consulta fall&oacute;: ' . mysql_error());
              while($linea = mysql_fetch_array($resultado)){ 
		      echo " <option value=\"".$linea[1]."\">".$linea[1]."</option>\n";
              } 
			  ?> 
      </select> 
       
  </tr>
  
  <td nowrap="nowrap" align="center"> <div align="center" class="Estilo2">SECRETARIA DE EDUCACION</div></td>
  
  <tr valign="baseline">
        <td nowrap="nowrap" align="right"><div align="left">23. Primaria:</div></td>
      <td><select input type="text" name="Educacion_primaria" id="Educacion_primaria" value="" title="Educacion_primaria"> 
   <option></option>
	  <?php  
              $consulta= "SELECT * FROM Remision_secretaria_ingreso order by descripcion asc";
              $resultado = mysql_query($consulta) or die('La consulta fall&oacute;: ' . mysql_error());
              while($linea = mysql_fetch_array($resultado)){ 
		      echo " <option value=\"".$linea[1]."\">".$linea[1]."</option>\n";
              } 
			  ?> 
      </select> 
       
  </tr>
       
        <tr valign="baseline">
        <td nowrap="nowrap" align="right"><div align="left">24. Secundaria:</div></td>
      <td><select input type="text" name="Educacion_secundaria" id="Educacion_secundaria" value="" title="Educacion_secundaria"> 
   <option></option>
	  <?php  
              $consulta= "SELECT * FROM Remision_secretaria_ingreso order by descripcion asc";
              $resultado = mysql_query($consulta) or die('La consulta fall&oacute;: ' . mysql_error());
              while($linea = mysql_fetch_array($resultado)){ 
		      echo " <option value=\"".$linea[1]."\">".$linea[1]."</option>\n";
              } 
			  ?> 
      </select> 
      
  </tr>
       
	      <td nowrap="nowrap" align="center"> <div align="center" class="Estilo2">SECRETARIA DE DESARROLLO ECONOMICO</div></td>
       
        <tr valign="baseline">
        <td nowrap="nowrap" align="right"><div align="left">25. Formación para el emprendimiento:</div></td>
      <td><select input type="text" name="Emprendimiento" id="Emprendimiento" value="" title="Emprendimiento"> 
   <option></option>
	  <?php  
              $consulta= "SELECT * FROM Remision_secretaria_ingreso order by descripcion asc";
              $resultado = mysql_query($consulta) or die('La consulta fall&oacute;: ' . mysql_error());
              while($linea = mysql_fetch_array($resultado)){ 
		      echo " <option value=\"".$linea[1]."\">".$linea[1]."</option>\n";
              } 
			  ?> 
      </select> 
      
  </tr>
       
        <tr valign="baseline">
        <td nowrap="nowrap" align="right"><div align="left">26. Formulación de proyectos productivos:</div></td>
      <td><select input type="text" name="Formulacion_proyecto" id="Formulacion_proyecto" value="" title="Formulacion_proyecto"> 
   <option></option>
	  <?php  
              $consulta= "SELECT * FROM Remision_secretaria_ingreso order by descripcion asc";
              $resultado = mysql_query($consulta) or die('La consulta fall&oacute;: ' . mysql_error());
              while($linea = mysql_fetch_array($resultado)){ 
		      echo " <option value=\"".$linea[1]."\">".$linea[1]."</option>\n";
              } 
			  ?> 
      </select> 
      
  </tr>
       
	   <td nowrap="nowrap" align="center"> <div align="center" class="Estilo2">SECRETARIA DE EQUIDAD DE GENERO</div></td>
	   
	    <tr valign="baseline">
        <td nowrap="nowrap" align="right"><div align="left">27. Embarazo en adolescente:</div></td>
      <td><select input type="text" name="Embarazo_adolescente" id="Embarazo_adolescente" value="" title="Embarazo_adolescente"> 
   <option></option>
	  <?php  
              $consulta= "SELECT * FROM Remision_secretaria_ingreso order by descripcion asc";
              $resultado = mysql_query($consulta) or die('La consulta fall&oacute;: ' . mysql_error());
              while($linea = mysql_fetch_array($resultado)){ 
		      echo " <option value=\"".$linea[1]."\">".$linea[1]."</option>\n";
              } 
			  ?> 
      </select> 
     
  </tr>
	   
	   
        <tr valign="baseline">
        <td nowrap="nowrap" align="right"><div align="left">28. Asesoría jurídica enfoque diferencial:</div></td>
      <td><select input type="text" name="Asesoria_juridica" id="Asesoria_juridica" value="" title="Asesoria_juridica"> 
   <option></option>
	  <?php  
              $consulta= "SELECT * FROM Remision_secretaria_ingreso order by descripcion asc";
              $resultado = mysql_query($consulta) or die('La consulta fall&oacute;: ' . mysql_error());
              while($linea = mysql_fetch_array($resultado)){ 
		      echo " <option value=\"".$linea[1]."\">".$linea[1]."</option>\n";
              } 
			  ?> 
      </select> 
      
  </tr>
      
 <td nowrap="nowrap" align="center"> <div align="center" class="Estilo2"><b>SECRETARIA DE BIENESTAR SOCIAL</b></div></td>
       
       
    <tr valign="baseline">
        <td nowrap="nowrap" align="right"><div align="left">29. Comedores:</div></td>
      <td><select input type="text" name="Comedores" id="Comedores" value="" title="Comedores"> 
   <option></option>
	  <?php  
              $consulta= "SELECT * FROM Remision_secretaria_ingreso order by descripcion asc";
              $resultado = mysql_query($consulta) or die('La consulta fall&oacute;: ' . mysql_error());
              while($linea = mysql_fetch_array($resultado)){ 
		      echo " <option value=\"".$linea[1]."\">".$linea[1]."</option>\n";
              } 
			  ?> 
      </select> 
      
  </tr>
       
    <tr valign="baseline">
        <td nowrap="nowrap" align="right"><div align="left">30. Programa Discapacidad:</div></td>
      <td><select input type="text" name="Discapacidad" id="Discapacidad" value="" title="Discapacidad"> 
   <option></option>
	  <?php  
              $consulta= "SELECT * FROM Remision_secretaria_ingreso order by descripcion asc";
              $resultado = mysql_query($consulta) or die('La consulta fall&oacute;: ' . mysql_error());
              while($linea = mysql_fetch_array($resultado)){ 
		      echo " <option value=\"".$linea[1]."\">".$linea[1]."</option>\n";
              } 
			  ?> 
      </select> 
       
  </tr>
 
  <tr valign="baseline">
        <td nowrap="nowrap" align="right"><div align="left">31. Programa Adulto mayor:</div></td>
      <td><select input type="text" name="Adulto_mayor" id="Adulto_mayor" value="" title="Adulto_mayor"> 
   <option></option>
	  <?php  
              $consulta= "SELECT * FROM Remision_secretaria_ingreso order by descripcion asc";
              $resultado = mysql_query($consulta) or die('La consulta fall&oacute;: ' . mysql_error());
              while($linea = mysql_fetch_array($resultado)){ 
		      echo " <option value=\"".$linea[1]."\">".$linea[1]."</option>\n";
              } 
			  ?> 
      </select> 
        
  </tr>
 
 <tr valign="baseline">
        <td nowrap="nowrap" align="right"><div align="left">32. Subsidio adulto mayor:</div></td>
      <td><select input type="text" name="Subsidio_adulto" id="Subsidio_adulto" value="" title="Subsidio_adulto"> 
   <option></option>
	  <?php  
              $consulta= "SELECT * FROM Remision_secretaria_ingreso order by descripcion asc";
              $resultado = mysql_query($consulta) or die('La consulta fall&oacute;: ' . mysql_error());
              while($linea = mysql_fetch_array($resultado)){ 
		      echo " <option value=\"".$linea[1]."\">".$linea[1]."</option>\n";
              } 
			  ?> 
      </select> 
     
  </tr>

  
  
   </tr>
         <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong>Observacion:</strong></div></td>
     <!-- <td><input type="text" name="Primer_nombre" id="Primer_nombre" value="" size="32" style="text-transform:uppercase" onKeyUp="javascript:this.value=this.value.toUpperCase();" title="PRIMER NOMBRE"/>  -->
     <td><input type="text" name="Observacion_ingreso_bienestar" id="Observacion_ingreso_bienestar" value="" size="100" title="Observacion_ingreso_bienestar"/>
        
    </tr>
  
  
  
<td nowrap="nowrap" align="center"> <div align="center" class="Estilo2">SECRETARIA DE MEDIO AMBIENTE</div></td>
       

 <tr valign="baseline">
        <td nowrap="nowrap" align="right"><div align="left">33. Fauna silvestre:</div></td>
      <td><select input type="text" name="fauna_silvestre" id="fauna_silvestre" value="" title="fauna_silvestre"> 
   <option></option>
	  <?php  
              $consulta= "SELECT * FROM Remision_secretaria_ingreso order by descripcion asc";
              $resultado = mysql_query($consulta) or die('La consulta fall&oacute;: ' . mysql_error());
              while($linea = mysql_fetch_array($resultado)){ 
		      echo " <option value=\"".$linea[1]."\">".$linea[1]."</option>\n";
              } 
			  ?> 
      </select> 
       
  </tr>
 
 
 <tr valign="baseline">
        <td nowrap="nowrap" align="right"><div align="left">34. Asesoría y asistencia agropecuaria:</div></td>
      <td><select input type="text" name="Asesoria_ambiente" id="Asesoria_ambiente" value="" title="Asesoria_ambiente"> 
      <option></option>
	  <?php  
              $consulta= "SELECT * FROM Remision_secretaria_ingreso order by descripcion asc";
              $resultado = mysql_query($consulta) or die('La consulta fall&oacute;: ' . mysql_error());
              while($linea = mysql_fetch_array($resultado)){ 
		      echo " <option value=\"".$linea[1]."\">".$linea[1]."</option>\n";
              } 
			  ?> 
      </select> 
        
  </tr>
 

	  
  
	
	 
	  
	 
 
 
       
       
       <tr valign="baseline">
      <td nowrap="nowrap" align="right">&nbsp;</td>
    <td><input type="button" value="Ingreso de registro" onClick="ok()" />    </tr>
       
       
  </table>
<!--  <input	type="button" onclick="calcular_edad('04/29/1975');"> -->
  <input type="hidden" name="MM_insert" value="form1" />
</form>
  <p><a href="Principal.php">principal</a></p>

   
   
   
 

</body>
</html>
<?php
mysql_free_result($Recordset1);
?>

