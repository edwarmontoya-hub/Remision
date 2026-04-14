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
mysqli_select_db($remision, $database_remision);

$editFormAction = "Ingreso_exitoso_remision.php"; 

if(empty($_POST["Identificacion"])) 
	$identificacion = $_GET["vid"];
else
	$identificacion = $_POST["Identificacion"];

$query_Recordset1 = "SELECT * FROM tbl_usuario WHERE Identificacion='".$identificacion."'";
$Recordset1 = mysqli_query($remision, $query_Recordset1) or die(mysql_error());
$row_Recordset1 = mysqli_fetch_assoc($Recordset1);
$totalRows_Recordset1 = mysqli_num_rows($Recordset1);
$cantReg = $totalRows_Recordset1;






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
       <td width="188" align="right" nowrap="nowrap"><div align="left"><strong><?php echo utf8_encode('Tipo identificación:')?></strong></div></td>
       <td><input type="text" name="Tipo_id" id="Tipo_id" value="<?php echo $row_Recordset1['Tipo_id']; ?>" readOnly="readOnly" size="32" style="text-transform:uppercase" onKeyUp="javascript:this.value=this.value.toUpperCase();" title="Tipo_id"/>
   </tr>
        
      <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong><?php echo utf8_encode('Identificación:')?></strong></div></td>
      <td><input type="text" name="Identificacion" id="Identificacion" value="<?php echo $row_Recordset1['Identificacion']; ?>" readOnly="readOnly" size="32" style="text-transform:uppercase" onKeyUp="javascript:this.value=this.value.toUpperCase();" title="Identificacion"/>
   </tr>
               
       <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong><?php echo utf8_encode('Primer nombre:')?></strong></div></td>
     <!-- <td><input type="text" name="Primer_nombre" id="Primer_nombre" value="" size="32" style="text-transform:uppercase" onKeyUp="javascript:this.value=this.value.toUpperCase();" title="PRIMER NOMBRE"/>  -->
     <td><input type="text" name="Primer_nombre" id="Primer_nombre" value="<?php echo $row_Recordset1['Primer_nombre']; ?>"  readOnly="readOnly" size="32" style="text-transform:uppercase" onKeyUp="javascript:this.value=this.value.toUpperCase();"title="PRIMER NOMBRE"/>
        </td>
    </tr>
    
    <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong><?php echo utf8_encode('Segundo nombre:')?></strong></div></td> 
     <!-- <td><input type="text" name="Segundo_nombre" id="Segundo_nombre" value="" size="32" style="text-transform:uppercase" onKeyUp="javascript:this.value=this.value.toUpperCase();" title="SEGUNDO NOMBRE"/></td> -->
	  <td><input type="text" name="Segundo_nombre" id="Segundo_nombre" value="<?php echo $row_Recordset1['Segundo_nombre']; ?>" readOnly="readOnly" size="32" style="text-transform:uppercase" onKeyUp="javascript:this.value=this.value.toUpperCase();" title="SEGUNDO NOMBRE"/></td>
    </tr>
        
    <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong><?php echo utf8_encode('Primer apellido:')?></strong></div></td>

            <td><input type="text" name="Primer_apellido" id="Primer_apellido" value="<?php echo $row_Recordset1['Primer_apellido']; ?>" readOnly="readOnly" size="32" style="text-transform:uppercase" onKeyUp="javascript:this.value=this.value.toUpperCase();" title="PRIMER APELLIDO" /> 
        </td>
  
    </tr>
    <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong><?php echo utf8_encode('Segundo apellido:')?></strong></div></td>
            <td><input type="text" name="Segundo_apellido" id="Segundo_apellido" value="<?php echo $row_Recordset1['Segundo_apellido']; ?>" readOnly="readOnly" size="32" style="text-transform:uppercase" onKeyUp="javascript:this.value=this.value.toUpperCase();" title="SEGUNDO APELLIDO"/></td>
    </tr>
      
      <tr valign="baseline">
       <td width="188" align="right" nowrap="nowrap"><div align="left"><strong><?php echo utf8_encode('Sexo:')?></strong></div></td>
      <td><input type="text" name="Sexo" id="Sexo" value="<?php echo $row_Recordset1['Sexo']; ?>" readOnly="readOnly" size="10" style="text-transform:uppercase" onKeyUp="javascript:this.value=this.value.toUpperCase();" title="Sexo"/></td>
    </tr>
      
       <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong><?php echo utf8_encode('Fecha de nacimiento:')?></strong></div></td>
     <td><input type="date" id="Fecha_nacimiento" name="Fecha_nacimiento" value="<?php echo $row_Recordset1['Fecha_nacimiento']; ?>"  readOnly="readOnly" size="25" style="text-transform:uppercase" onKeyUp="javascript:this.value=this.value.toUpperCase();" title="FECHA DE NACIMIENTO"/> 
       </td>
    </tr> 

    <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong><?php echo utf8_encode('Identificacion del cotizante:')?></strong></div></td>
     <td><input type="text" name="Identificacion_cotizante" id="Identificacion_cotizante" value="<?php echo $row_Recordset1['Identificacion_cotizante']; ?>"  readOnly="readOnly" size="32" style="text-transform:uppercase" onKeyUp="javascript:this.value=this.value.toUpperCase();" title="Identificacion_cotizante"/></td>
    </tr>
     
        <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong><?php echo utf8_encode('Dirección:')?></strong></div></td>
     <td><input type="text" name="Direccion" id="Direccion" value="<?php echo $row_Recordset1['Direccion']; ?>" readOnly="readOnly" size="32" style="text-transform:uppercase" onKeyUp="javascript:this.value=this.value.toUpperCase();" title="Direccion"/></td>
    </tr>
       
           <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong><?php echo utf8_encode('Telefono:')?></strong></div></td>
     <td><input type="text" name="Telefono" id="Telefono" value="<?php echo $row_Recordset1['Telefono']; ?>" readOnly="readOnly" size="32" style="text-transform:uppercase" onKeyUp="javascript:this.value=this.value.toUpperCase();" title="Telefono"/></td>
    </tr>
       
       <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong><?php echo utf8_encode('Celular:')?></strong></div></td>
     <td><input type="text" name="Celular" id="Celular" value="<?php echo $row_Recordset1['Celular']; ?>" readOnly="readOnly" size="32" style="text-transform:uppercase" onKeyUp="javascript:this.value=this.value.toUpperCase();" title="Celular"/></td>
    </tr>
    
     <tr valign="baseline">
       <td width="188" align="right" nowrap="nowrap"><div align="left"><strong><?php echo utf8_encode('Barrio:')?></strong></div></td>
     
      <td><input type="text" name="Barrio" id="Barrio" value="<?php echo $row_Recordset1['Barrio']; ?>"  readOnly="readOnly" size="32" style="text-transform:uppercase" onKeyUp="javascript:this.value=this.value.toUpperCase();" title="Celular"/></td>
    </tr>

  <table align="center">
     <div align="center"><strong>INGRESO DE REMISIONES</strong></div>
    <tr valign="baseline">
       <td width="204" align="right" nowrap="nowrap"><div align="left"><strong><?php echo utf8_encode('Tipo identificación:')?></strong></div></td>
     
      <td><input type="text" name="Tipo_id" id="Tipo_id" value="<?php echo $row_Recordset1['Tipo_id']; ?>" readOnly="readOnly" size="32" style="text-transform:uppercase" onKeyUp="javascript:this.value=this.value.toUpperCase();" title="Tipo_id"/>
   </tr>
    
        <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong><?php echo utf8_encode('N&uacute;mero identificación:')?></strong></div></td>
    <td><input type="text" name="Identificacion" id="Identificacion" value="<?php echo $row_Recordset1['Identificacion']; ?>" readOnly="readOnly" size="32" style="text-transform:uppercase" onKeyUp="javascript:this.value=this.value.toUpperCase();" title="Identificacion"/>
   </tr>
       
        <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong><?php echo utf8_encode('Fecha de captación:')?></strong></div></td>

          <td><input type="date" id="Fecha_visita" name="Fecha_visita" value="" onBlur="Fedad(); document.getElementById('Edad').value = Fedad(); " size="25" title="Fecha_visita"/> 
        <span class="Estilo1">*</span></td>
    </tr> 
  
   <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong><?php echo utf8_encode('Fecha de digitacion:')?></strong></div></td>

          <td><input type="date" id="Fecha_digitacion" name="Fecha_digitacion" value="" onBlur="Fedad(); document.getElementById('Edad').value = Fedad(); " size="25" title="Fecha_digitacion"/> 
        <span class="Estilo1">*</span></td>
    </tr> 
  
       </tr>
    <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong><?php echo utf8_encode('Edad:')?></strong></div></td>
      <!--<td><input type="text" id="Edad" readonly="readonly" name="Edad" value="" size="32" title="EDAD" /></td>  -->
      <td><input type="text" id="Edad" name="Edad" value="" readonly="readonly" size="10" title="EDAD" />
      <span class="Estilo1">*</span></td> 
    </tr>
       
       <tr valign="baseline">
       <td width="204" align="right" nowrap="nowrap"><div align="left"><strong><?php echo utf8_encode('Programa:')?></strong></div></td>
      <td width="192"><select name="Programa" id="Programa" title="Programa">
      <option value="Empresa saludable">Empresa saludable</option>
	  <option value="Barrio saludable">Barrio saludable</option>
	  <option value="Escuela saludable">Escuela saludable</option>
	  <option value="Programa Salud Oral">Programa Salud Oral</option>
	 <option value="Cuidadores">Cuidadores</option>
      <option value="programa familia">programa familia</option>
	  <option value="Entorno saludable">Entorno saludable</option>
	  <option value="Entorno saludable">Programa ECNT</option>
	  <option value="Entorno saludable">Institución Saludable</option>
	  <option value="Entorno saludable">Programa AIEPI</option>
	  <option value="Entorno saludable">Organización Saludable</option>

     <option value="" selected> </option>                     
      </select>
        <span class="Estilo1">*</span></td>
    </tr>
       
        <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong><?php echo utf8_encode('Institución educativa:')?></strong></div></td>
     <!-- <td><input type="text" name="Primer_nombre" id="Primer_nombre" value="" size="32" style="text-transform:uppercase" onKeyUp="javascript:this.value=this.value.toUpperCase();" title="PRIMER NOMBRE"/>  -->
     <td><input type="text" name="Institucion_educativa" id="Institucion_educativa" value="" size="32" title="INSTITUCION EDUCATIVA"/>
        
    </tr>
         <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong><?php echo utf8_encode('Grado:')?></strong></div></td>
     <!-- <td><input type="text" name="Primer_nombre" id="Primer_nombre" value="" size="32" style="text-transform:uppercase" onKeyUp="javascript:this.value=this.value.toUpperCase();" title="PRIMER NOMBRE"/>  -->
     <td><input type="text" name="Grado" id="Grado" value="" size="10" title="GRADO"/>
        
    </tr>
	     
       <tr valign="baseline">
       <td width="204" align="right" nowrap="nowrap"><div align="left"><strong><?php echo utf8_encode('Regimen:')?></strong></div></td>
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
       <td width="188" align="right" nowrap="nowrap"><div align="left"><strong><?php echo utf8_encode('Aseguradora:')?></strong></div></td>
     
		<td width="208"><select name="Aseguradora" id="Aseguradora" value="<?php echo $row_Recordset1['Aseguradora'];?>" title="Aseguradora"/>
       	   <?php  
              $consulta= "SELECT * FROM `eps` WHERE `Estado`='Activo' order by nombre_eps asc";

              $resultado = mysqli_query($remision, $consulta) or die('La consulta fall&oacute;: ' . mysql_error());
               echo " <option value=\"".$row_Recordset1['Aseguradora']."\">".$row_Recordset1['Aseguradora']."</option>\n";
			  while($linea = mysqli_fetch_array($resultado))
			  { 
		      echo " <option value=\"".$linea[1]."\">".$linea[1]."</option>\n";
			  }
			  ?> 
		</select> 
    	    <span class="Estilo1">*</span> </td>    
	   </tr>
	   
	   </table>
       
 <table align="center">
       
       <td nowrap="nowrap" align="center"> <div align="center"><strong><?php echo utf8_encode('PROGRAMAS DE DETECCIÓN TEMPRANA Y PROTECCIÓN ESPECÍFICA:')?></strong></div></td>
       
	 <tr valign="baseline">
          <td nowrap="nowrap" align="right"><div align="left"><?php echo utf8_encode('1. Atención en salud primera Infancia (8 días a 5 años):')?></div></td>
          <td><select input type="text" name="Aten_prim_infa" id="Aten_prim_infa" value="" title="Aten_prim_infa"> 
	      <option></option>
          <?php  
              $consulta= "SELECT * FROM Remision_pyp_ingreso order by descripcion asc";
             $resultado = mysqli_query($remision, $consulta) or die('La consulta fall&oacute;: ' . mysql_error());
              while($linea = mysqli_fetch_array($resultado)){ 
		      echo " <option value=\"".$linea[1]."\">".$linea[1]."</option>\n";
              } 
              ?> 
      </select>      
  </tr>

	 <tr valign="baseline">
          <td nowrap="nowrap" align="right"><div align="left"><?php echo utf8_encode('2. Programa AIEPI (IRA - EDA) < 5 años:')?></div></td>
          <td><select input type="text" name="Pro_AIEPI" id="Pro_AIEPI" value="" title="Pro_AIEPI"> 
	      <option></option>
          <?php  
              $consulta= "SELECT * FROM Remision_pyp_ingreso order by descripcion asc";
              $resultado = mysqli_query($remision, $consulta) or die('La consulta fall&oacute;: ' . mysql_error());
              while($linea = mysqli_fetch_array($resultado)){ 
		      echo " <option value=\"".$linea[1]."\">".$linea[1]."</option>\n";
              } 
              ?> 
      </select>      
  </tr>

	 <tr valign="baseline">
          <td nowrap="nowrap" align="right"><div align="left"><?php echo utf8_encode('3. Atención en salud a la Infancia (6 a 11 años):')?></div></td>
          <td><select input type="text" name="Aten_Infancia" id="Aten_Infancia" value="" title="Aten_Infancia"> 
	      <option></option>
          <?php  
              $consulta= "SELECT * FROM Remision_pyp_ingreso order by descripcion asc";
              $resultado = mysqli_query($remision, $consulta) or die('La consulta fall&oacute;: ' . mysql_error());
              while($linea = mysqli_fetch_array($resultado)){ 
		      echo " <option value=\"".$linea[1]."\">".$linea[1]."</option>\n";
              } 
              ?> 
      </select>      
  </tr>
	 <tr valign="baseline">
          <td nowrap="nowrap" align="right"><div align="left"><?php echo utf8_encode('4. Atención en salud a la Adolescencia (12 a 17 años):')?></div></td>
          <td><select input type="text" name="Aten_Adolescente" id="Aten_Adolescente" value="" title="Aten_Adolescente"> 
	      <option></option>
          <?php  
              $consulta= "SELECT * FROM Remision_pyp_ingreso order by descripcion asc";
              $resultado = mysqli_query($remision, $consulta) or die('La consulta fall&oacute;: ' . mysql_error());
              while($linea = mysqli_fetch_array($resultado)){ 
		      echo " <option value=\"".$linea[1]."\">".$linea[1]."</option>\n";
              } 
              ?> 
      </select>      
  </tr>
  
   <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><?php echo utf8_encode('5. Detección temprana de alteraciones del joven (18 a 29 años):')?></div></td>
      <td><select input type="text" name="Joven" id="Joven" value="" title="Joven">    
	<option></option>
	 <?php  
              $consulta= "SELECT * FROM Remision_pyp_ingreso order by descripcion asc";
             $resultado = mysqli_query($remision, $consulta) or die('La consulta fall&oacute;: ' . mysql_error());
              while($linea = mysqli_fetch_array($resultado)){ 
		      echo " <option value=\"".$linea[1]."\">".$linea[1]."</option>\n";
              } 
              ?> 
      </select> 
     </tr> 
  
   <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><?php echo utf8_encode('6. Atención en salud a la Adultez (29 a 59 años):')?></div></td>
      <td><select input type="text" name="Aten_adultez" id="Aten_adultez" value="" title="Aten_adultez"> 
	<option></option>
	<?php  
              $consulta= "SELECT * FROM Remision_pyp_ingreso order by descripcion asc";
              $resultado = mysqli_query($remision, $consulta) or die('La consulta fall&oacute;: ' . mysql_error());
              while($linea = mysqli_fetch_array($resultado)){ 
		      echo " <option value=\"".$linea[1]."\">".$linea[1]."</option>\n";
              } 
              ?> 
      </select>       
  </tr>
   <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><?php echo utf8_encode('7. Atención en salud a la Vejez (60 años y mas):')?></div></td>
      <td><select input type="text" name="Adulto" id="Adulto" value="" title="Adulto"> 
	<option></option>
	<?php  
              $consulta= "SELECT * FROM Remision_pyp_ingreso order by descripcion asc";
             $resultado = mysqli_query($remision, $consulta) or die('La consulta fall&oacute;: ' . mysql_error());
              while($linea = mysqli_fetch_array($resultado)){ 
		      echo " <option value=\"".$linea[1]."\">".$linea[1]."</option>\n";
              } 
              ?> 
      </select>       
  </tr>
  
  <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><?php echo utf8_encode('8. Atención en planificación familiar y anticoncepción (14 a 59 años para las mujeres y  de 14 en adelante para los hombres):')?></div></td> 
	  <td><select input type="text" name="Planificacion" id="Planificacion" value="" title="Planificacion"> 
    <option></option>
	  <?php  
              $consulta= "SELECT * FROM Remision_pyp_ingreso order by descripcion asc";
              $resultado = mysqli_query($remision, $consulta) or die('La consulta fall&oacute;: ' . mysql_error());
              while($linea = mysqli_fetch_array($resultado)){ 
		      echo " <option value=\"".$linea[1]."\">".$linea[1]."</option>\n";
              } 
              ?> 
      </select>     
  </tr>
  
  <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><?php echo utf8_encode('9. Atención para Cuidado prenatal:')?></div></td>
      <td><select input type="text" name="Embarazo" id="Embarazo" value="" title="Embarazo"> 
	<option></option>
	 <?php  
              $consulta= "SELECT * FROM Remision_pyp_ingreso order by descripcion asc";
             $resultado = mysqli_query($remision, $consulta) or die('La consulta fall&oacute;: ' . mysql_error());
              while($linea = mysqli_fetch_array($resultado)){ 
		      echo " <option value=\"".$linea[1]."\">".$linea[1]."</option>\n";
              } 
              ?> 
      </select>    
  </tr>
  
  <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><?php echo utf8_encode('10. Detección temprana de alteraciones de cuello uterino (25 a 69 años) y Tamizaje de oportunidad (después de los 20 según factores de riesgo):')?></div></td>
      <td><select input type="text" name="Cuello_uterino" id="Cuello_uterino" value="" title="Cuello_uterino"> 
    <option></option>
	  <?php  
              $consulta= "SELECT * FROM Remision_pyp_ingreso order by descripcion asc";
              $resultado = mysqli_query($remision, $consulta) or die('La consulta fall&oacute;: ' . mysql_error());
              while($linea = mysqli_fetch_array($resultado)){ 
		      echo " <option value=\"".$linea[1]."\">".$linea[1]."</option>\n";
              } 
              ?> 
      </select> 
  </tr>

  <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><?php echo utf8_encode('11. Detección temprana de cáncer de próstata (a partir de los 50 cada 2 años):')?></div></td>
      <td><select input type="text" name="Dete_cancer_pros" id="Dete_cancer_pros" value="" title="Dete_cancer_pros"> 
    <option></option>
	  <?php  
              $consulta= "SELECT * FROM Remision_pyp_ingreso order by descripcion asc";
              $resultado = mysqli_query($remision, $consulta) or die('La consulta fall&oacute;: ' . mysql_error());
              while($linea = mysqli_fetch_array($resultado)){ 
		      echo " <option value=\"".$linea[1]."\">".$linea[1]."</option>\n";
              } 
              ?> 
      </select> 
  </tr>
  
	 <tr valign="baseline">
          <td nowrap="nowrap" align="right"><div align="left"><?php echo utf8_encode('12.Detección temprana de cáncer de colon (> 45 años cada 5 años):')?></div></td>
          <td><select input type="text" name="Dete_cancer_colon" id="Dete_cancer_colon" value="" title="Dete_cancer_colon"> 
	      <option></option>
          <?php  
              $consulta= "SELECT * FROM Remision_pyp_ingreso order by descripcion asc";
             $resultado = mysqli_query($remision, $consulta) or die('La consulta fall&oacute;: ' . mysql_error());
              while($linea = mysqli_fetch_array($resultado)){ 
		      echo " <option value=\"".$linea[1]."\">".$linea[1]."</option>\n";
              } 
              ?> 
      </select>      
  </tr>

  <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><?php echo utf8_encode('13. Atención en Salud Bucal:')?></div></td>
      <td><select input type="text" name="Salud_oral" id="Salud_oral" value="" title="Salud_oral"> 
    <option></option>
	  <?php  
              $consulta= "SELECT * FROM Remision_pyp_ingreso order by descripcion asc";
              $resultado = mysqli_query($remision, $consulta) or die('La consulta fall&oacute;: ' . mysql_error());
              while($linea = mysqli_fetch_array($resultado)){ 
		      echo " <option value=\"".$linea[1]."\">".$linea[1]."</option>\n";
              } 
              ?> 
      </select>  
  </tr>

  <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><?php echo utf8_encode('14. Vacunación según esquema:')?></div></td>
      <td><select input type="text" name="Vacunacion" id="Vacunacion" value="" title="Vacunacion"> 
	<option></option>
	 <?php  
              $consulta= "SELECT * FROM Remision_pyp_ingreso order by descripcion asc";
              $resultado = mysqli_query($remision, $consulta) or die('La consulta fall&oacute;: ' . mysql_error());
              while($linea = mysqli_fetch_array($resultado)){ 
		      echo " <option value=\"".$linea[1]."\">".$linea[1]."</option>\n";
              } 
              ?> 
      </select>        
  </tr>
  
    <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><?php echo utf8_encode('15. Valoración de alteraciones agudeza visual:')?></div></td>
      <td><select input type="text" name="Agudeza_visual" id="Agudeza_visual" value="" title="Agudeza_visual"> 
    <option></option>
	  <?php  
              $consulta= "SELECT * FROM Remision_pyp_ingreso order by descripcion asc";
             $resultado = mysqli_query($remision, $consulta) or die('La consulta fall&oacute;: ' . mysql_error());
              while($linea = mysqli_fetch_array($resultado)){ 
		      echo " <option value=\"".$linea[1]."\">".$linea[1]."</option>\n";
              } 
              ?> 
      </select>  
  </tr>
  
   <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><?php echo utf8_encode('16.Detección temprana de alteraciones de mama (40 años y mas examen clinico y apartir de los 50 mamografia cada 2 años):')?></div></td>
      <td><select input type="text" name="Alteraciones_mama" id="Alteraciones_mama" value="" title="Alteraciones_mama"> 
    <option></option>
	  <?php  
              $consulta= "SELECT * FROM Remision_pyp_ingreso order by descripcion asc";
              $resultado = mysqli_query($remision, $consulta) or die('La consulta fall&oacute;: ' . mysql_error());
              while($linea = mysqli_fetch_array($resultado)){ 
		      echo " <option value=\"".$linea[1]."\">".$linea[1]."</option>\n";
              } 
              ?> 
      </select> 
     
  </tr>
  
  <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><?php echo utf8_encode('17. Adicciones:')?></div></td>
      <td><select input type="text" name="Aseguradora_adicciones" id="Aseguradora_adicciones" value="" title="Aseguradora_adicciones"> 
    <option></option>
	  <?php  
              $consulta= "SELECT * FROM Remision_pyp_ingreso order by descripcion asc";
              $resultado = mysqli_query($remision, $consulta) or die('La consulta fall&oacute;: ' . mysql_error());
              while($linea = mysqli_fetch_array($resultado)){ 
		      echo " <option value=\"".$linea[1]."\">".$linea[1]."</option>\n";
              } 
              ?> 
      </select> 
     
  </tr>
  
  <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><?php echo utf8_encode('18. Atención en salud mental EAPB:')?></div></td>
      <td><select input type="text" name="Aseguradora_salud_mental" id="Aseguradora_salud_mental" value="" title="Aseguradora_salud_mental"> 
    <option></option>
	  <?php  
              $consulta= "SELECT * FROM Remision_pyp_ingreso order by descripcion asc";
            $resultado = mysqli_query($remision, $consulta) or die('La consulta fall&oacute;: ' . mysql_error());
              while($linea = mysqli_fetch_array($resultado)){ 
		      echo " <option value=\"".$linea[1]."\">".$linea[1]."</option>\n";
              } 
              ?> 
      </select> 
     
  </tr>
  
  <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><?php echo utf8_encode('19. Programa Cardiovascular EAPB:')?></div></td>
      <td><select input type="text" name="Programa_cardio" id="Programa_cardio" value="" title="Programa_cardio"> 
    <option></option>
	  <?php  
              $consulta= "SELECT * FROM Remision_pyp_ingreso order by descripcion asc";
             $resultado = mysqli_query($remision, $consulta) or die('La consulta fall&oacute;: ' . mysql_error());
              while($linea = mysqli_fetch_array($resultado)){ 
		      echo " <option value=\"".$linea[1]."\">".$linea[1]."</option>\n";
              } 
              ?> 
      </select> 
     
  </tr>
  
   </tr>
         <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong><?php echo utf8_encode('Observacion:')?></strong></div></td>
     <!-- <td><input type="text" name="Primer_nombre" id="Primer_nombre" value="" size="32" style="text-transform:uppercase" onKeyUp="javascript:this.value=this.value.toUpperCase();" title="PRIMER NOMBRE"/>  -->
     <td><input type="text" name="Observacion_ingreso_aseguradora" id="Observacion_ingreso_aseguradora" value="" size="100" title="Observacion_ingreso_aseguradora"/>
        
    </tr>
  
     <td nowrap="nowrap" align="center"> <div align="center" class="Estilo2"><?php echo utf8_encode('SECRETARIA DE SALUD:')?></div></td>
    
          <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><?php echo utf8_encode('20. Sumate a la vida, prevencion del suicidio (ideacion o intento):')?></div></td>
      <td><select input type="text" name="Salud_mental" id="Salud_mental" value="" title="Salud_mental"> 
    <option></option>
	  <?php  
              $consulta= "SELECT * FROM Remision_secretaria_ingreso order by descripcion asc";
              $resultado = mysqli_query($remision, $consulta) or die('La consulta fall&oacute;: ' . mysql_error());
              while($linea = mysqli_fetch_array($resultado)){ 
		      echo " <option value=\"".$linea[1]."\">".$linea[1]."</option>\n";
              } 
			  ?> 
      </select> 
     </tr>
  
      <tr valign="baseline">
        <td nowrap="nowrap" align="right"><div align="left"><?php echo utf8_encode('21. Consumo sustancias psicoactivas y/o abuso OH:')?></div></td>
      <td><select input type="text" name="Adicciones" id="Adicciones" value="" title="Adicciones"> 
    <option></option>
	  <?php  
              $consulta= "SELECT * FROM Remision_secretaria_ingreso order by descripcion asc";
             $resultado = mysqli_query($remision, $consulta) or die('La consulta fall&oacute;: ' . mysql_error());
              while($linea = mysqli_fetch_array($resultado)){ 
		      echo " <option value=\"".$linea[1]."\">".$linea[1]."</option>\n";
              } 
			  ?> 
      </select>       
  </tr>     

      <tr valign="baseline">
        <td nowrap="nowrap" align="right"><div align="left"><?php echo utf8_encode('22. Asesoría psiquiátrica paciente descompesando sin SGSSS.:')?></div></td>
      <td><select input type="text" name="Ases_psiqui_pac_sin_SGSSS" id="Ases_psiqui_pac_sin_SGSSS" value="" title="Ases_psiqui_pac_sin_SGSSS"> 
    <option></option>
	  <?php  
              $consulta= "SELECT * FROM Remision_secretaria_ingreso order by descripcion asc";
            $resultado = mysqli_query($remision, $consulta) or die('La consulta fall&oacute;: ' . mysql_error());
              while($linea = mysqli_fetch_array($resultado)){ 
		      echo " <option value=\"".$linea[1]."\">".$linea[1]."</option>\n";
              } 
			  ?> 
      </select>       
  </tr>     

	<tr valign="baseline">
        <td nowrap="nowrap" align="right"><div align="left"><?php echo utf8_encode('23. Sin SGSSS:')?></div></td>
      <td><select input type="text" name="Sin_sgsss" id="Sin_sgsss" value="" title="Sin_sgsss"> 
    <option></option>
	  <?php  
              $consulta= "SELECT * FROM Remision_secretaria_ingreso order by descripcion asc";
             $resultado = mysqli_query($remision, $consulta) or die('La consulta fall&oacute;: ' . mysql_error());
              while($linea = mysqli_fetch_array($resultado)){ 
		      echo " <option value=\"".$linea[1]."\">".$linea[1]."</option>\n";
              } 
			  ?> 
      </select>    
	</tr>

	<tr valign="baseline">
        <td nowrap="nowrap" align="right"><div align="left"><?php echo utf8_encode('24. Infestación de Roedores (Comunidad):')?></div></td>
      <td><select input type="text" name="Roedores" id="Roedores" value="" title="Roedores"> 
    <option></option>
	  <?php  
              $consulta= "SELECT * FROM Remision_secretaria_ingreso order by descripcion asc";
            $resultado = mysqli_query($remision, $consulta) or die('La consulta fall&oacute;: ' . mysql_error());
              while($linea = mysqli_fetch_array($resultado)){ 
		      echo " <option value=\"".$linea[1]."\">".$linea[1]."</option>\n";
              } 
			  ?> 
      </select> 
  </tr>

	<tr valign="baseline">
        <td nowrap="nowrap" align="right"><div align="left"><?php echo utf8_encode('25. Vectores:')?></div></td>
      <td><select input type="text" name="Vectores" id="Vectores" value="" title="Vectores"> 
    <option></option>
	  <?php  
              $consulta= "SELECT * FROM Remision_secretaria_ingreso order by descripcion asc";
             $resultado = mysqli_query($remision, $consulta) or die('La consulta fall&oacute;: ' . mysql_error());
              while($linea = mysqli_fetch_array($resultado)){ 
		      echo " <option value=\"".$linea[1]."\">".$linea[1]."</option>\n";
              } 
			  ?> 
      </select> 
	</tr>

	<tr valign="baseline">
        <td nowrap="nowrap" align="right"><div align="left"><?php echo utf8_encode('26. Sintomático Respiratorio (TB):')?></div></td>
      <td><select input type="text" name="Sintom_respiratorio" id="Sintom_respiratorio" value="" title="Sintom_respiratorio"> 
    <option></option>
	  <?php  
              $consulta= "SELECT * FROM Remision_secretaria_ingreso order by descripcion asc";
             $resultado = mysqli_query($remision, $consulta) or die('La consulta fall&oacute;: ' . mysql_error());
              while($linea = mysqli_fetch_array($resultado)){ 
		      echo " <option value=\"".$linea[1]."\">".$linea[1]."</option>\n";
              } 
			  ?> 
      </select> 
	</tr>

	<tr valign="baseline">
        <td nowrap="nowrap" align="right"><div align="left"><?php echo utf8_encode('27. Curso de Manipulación de alimentos *periodos de inscripcion:')?></div></td>
      <td><select input type="text" name="Manipulacion_alimentos" id="Manipulacion_alimentos" value="" title="Manipulacion_alimentos"> 
    <option></option>
	  <?php  
              $consulta= "SELECT * FROM Remision_secretaria_ingreso order by descripcion asc";
             $resultado = mysqli_query($remision, $consulta) or die('La consulta fall&oacute;: ' . mysql_error());
              while($linea = mysqli_fetch_array($resultado)){ 
		      echo " <option value=\"".$linea[1]."\">".$linea[1]."</option>\n";
              } 
			  ?> 
      </select> 
	</tr>
       
	       
	   <tr valign="baseline">
        <td nowrap="nowrap" align="right"><div align="left"><?php echo utf8_encode('28.Curso de Bioseguridad *periodos de inscripcion:')?></div></td>
      <td><select input type="text" name="Bioseguridad" id="Bioseguridad" value="" title="Bioseguridad"> 
   <option></option>
	  <?php  
              $consulta= "SELECT * FROM Remision_secretaria_ingreso order by descripcion asc";
              $resultado = mysqli_query($remision, $consulta) or die('La consulta fall&oacute;: ' . mysql_error());
              while($linea = mysqli_fetch_array($resultado)){ 
		      echo " <option value=\"".$linea[1]."\">".$linea[1]."</option>\n";
              } 
			  ?> 
      </select> 
       
  </tr>

	   <tr valign="baseline">
        <td nowrap="nowrap" align="right"><div align="left"><?php echo utf8_encode('29. Deficientes condiciones higiénico sanitarias y/o humedades graves en viviendas:')?></div></td>
      <td><select input type="text" name="Defi_con_hig_san_hume" id="Defi_con_hig_san_hume" value="" title="Defi_con_hig_san_hume"> 
   <option></option>
	  <?php  
              $consulta= "SELECT * FROM Remision_secretaria_ingreso order by descripcion asc";
             $resultado = mysqli_query($remision, $consulta) or die('La consulta fall&oacute;: ' . mysql_error());
              while($linea = mysqli_fetch_array($resultado)){ 
		      echo " <option value=\"".$linea[1]."\">".$linea[1]."</option>\n";
              } 
			  ?> 
      </select> 
       
  </tr>

	   <tr valign="baseline">
        <td nowrap="nowrap" align="right"><div align="left"><?php echo utf8_encode('30. Vacunación antirrábica caninos y felinos:')?></div></td>
      <td><select input type="text" name="Vacu_anti_can_fel" id="Vacu_anti_can_fel" value="" title="Vacu_anti_can_fel"> 
   <option></option>
	  <?php  
              $consulta= "SELECT * FROM Remision_secretaria_ingreso order by descripcion asc";
             $resultado = mysqli_query($remision, $consulta) or die('La consulta fall&oacute;: ' . mysql_error());
              while($linea = mysqli_fetch_array($resultado)){ 
		      echo " <option value=\"".$linea[1]."\">".$linea[1]."</option>\n";
              } 
			  ?> 
      </select> 
       
  </tr>
	
	<tr valign="baseline">
        <td nowrap="nowrap" align="right"><div align="left"><?php echo utf8_encode('31. Red de lactancia materna:')?></div></td>
      <td><select input type="text" name="Red_lactancia" id="Red_lactancia" value="" title="Red_lactancia"> 
    <option></option>
	 <?php  
              $consulta= "SELECT * FROM Remision_secretaria_ingreso order by descripcion asc";
              $resultado = mysqli_query($remision, $consulta) or die('La consulta fall&oacute;: ' . mysql_error());
              while($linea = mysqli_fetch_array($resultado)){ 
		      echo " <option value=\"".$linea[1]."\">".$linea[1]."</option>\n";
              } 
			  ?> 
      </select>  
  </tr>

  <tr valign="baseline">
        <td nowrap="nowrap" align="right"><div align="left"><?php echo utf8_encode('32. Programa CAMI, Complemetación Alimentaria Materno Infantil.:')?></div></td>
      <td><select input type="text" name="Progra_CAMI" id="Progra_CAMI" value="" title="Progra_CAMI"> 
   <option></option>
	 <?php  
              $consulta= "SELECT * FROM Remision_secretaria_ingreso order by descripcion asc";
              $resultado = mysqli_query($remision, $consulta) or die('La consulta fall&oacute;: ' . mysql_error());
              while($linea = mysqli_fetch_array($resultado)){ 
		      echo " <option value=\"".$linea[1]."\">".$linea[1]."</option>\n";
              } 
			  ?> 
      </select>        
  </tr>

   <tr valign="baseline">
        <td nowrap="nowrap" align="right"><div align="left"><?php echo utf8_encode('33. Salud Visual (periodo de inscripcion):')?></div></td>
      <td><select input type="text" name="Ver_mejor" id="Ver_mejor" value="" title="Ver_mejor"> 
   <option></option>
	  <?php  
              $consulta= "SELECT * FROM Remision_secretaria_ingreso order by descripcion asc";
             $resultado = mysqli_query($remision, $consulta) or die('La consulta fall&oacute;: ' . mysql_error());
              while($linea = mysqli_fetch_array($resultado)){ 
		      echo " <option value=\"".$linea[1]."\">".$linea[1]."</option>\n";
              } 
			  ?> 
      </select> 
   </tr>

  <tr valign="baseline">
        <td nowrap="nowrap" align="right"><div align="left"><?php echo utf8_encode('34. Salud Oral (periodo de inscripcion):')?></div></td>
      <td><select input type="text" name="Sonreir_mejor" id="Sonreir_mejor" value="" title="Sonreir_mejor"> 
   <option></option>
	  <?php  
              $consulta= "SELECT * FROM Remision_secretaria_ingreso order by descripcion asc";
             $resultado = mysqli_query($remision, $consulta) or die('La consulta fall&oacute;: ' . mysql_error());
              while($linea = mysqli_fetch_array($resultado)){ 
		      echo " <option value=\"".$linea[1]."\">".$linea[1]."</option>\n";
              } 
			  ?> 
      </select> 
   </tr>


   <tr valign="baseline">
        <td nowrap="nowrap" align="right"><div align="left"><?php echo utf8_encode('36. Centro de Ayudas Sociales (Equipos locomocion y pañales):')?></div></td>
      <td><select input type="text" name="Ayuda_social" id="Ayuda_social" value="" title="Ayuda_social"> 
   <option></option>
	  <?php  
              $consulta= "SELECT * FROM Remision_secretaria_ingreso order by descripcion asc";
             $resultado = mysqli_query($remision, $consulta) or die('La consulta fall&oacute;: ' . mysql_error());
              while($linea = mysqli_fetch_array($resultado)){ 
		      echo " <option value=\"".$linea[1]."\">".$linea[1]."</option>\n";
              } 
			  ?> 
      </select> 
   </tr>
   
    <tr valign="baseline">
        <td nowrap="nowrap" align="right"><div align="left"><?php echo utf8_encode('37. Red cuidadores (zonas 3, 6, 7, 8 y 9) *periodos de inscripcion:')?></div></td>
      <td><select input type="text" name="Red_cuidadores" id="Red_cuidadores" value="" title="Red_cuidadores"> 
   <option></option>
	  <?php  
              $consulta= "SELECT * FROM Remision_secretaria_ingreso order by descripcion asc";
             $resultado = mysqli_query($remision, $consulta) or die('La consulta fall&oacute;: ' . mysql_error());
              while($linea = mysqli_fetch_array($resultado)){ 
		      echo " <option value=\"".$linea[1]."\">".$linea[1]."</option>\n";
              } 
			  ?> 
      </select> 
   </tr>

    <tr valign="baseline">
        <td nowrap="nowrap" align="right"><div align="left"><?php echo utf8_encode('40. Certificacion de Discapacidad:')?></div></td>
      <td><select input type="text" name="Cer_Discapacidad" id="Cer_Discapacidad" value="" title="Cer_Discapacidad"> 
   <option></option>
	  <?php  
              $consulta= "SELECT * FROM Remision_secretaria_ingreso order by descripcion asc";
             $resultado = mysqli_query($remision, $consulta) or die('La consulta fall&oacute;: ' . mysql_error());
              while($linea = mysqli_fetch_array($resultado)){ 
		      echo " <option value=\"".$linea[1]."\">".$linea[1]."</option>\n";
              } 
			  ?> 
      </select> 
   </tr>
   
         <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong><?php echo utf8_encode('Observacion:')?></strong></div></td>
     <!-- <td><input type="text" name="Primer_nombre" id="Primer_nombre" value="" size="32" style="text-transform:uppercase" onKeyUp="javascript:this.value=this.value.toUpperCase();" title="PRIMER NOMBRE"/>  -->
     <td><input type="text" name="Observacion_ingreso_salud" id="Observacion_ingreso_salud" value="" size="100" title="Observacion_ingreso_salud"/>
        
    </tr>
  
     <td nowrap="nowrap" align="center"> <div align="center" class="Estilo2"><?php echo utf8_encode('HMUA')?></div></td>
  
  <tr valign="baseline">
        <td nowrap="nowrap" align="right"><div align="left"><?php echo utf8_encode('35. Programa de Enfer Cron PIC (HTA,DM,EPOC,Obesidad):')?></div></td>
      <td><select input type="text" name="Enfermedad_cronica" id="Enfermedad_cronica" value="" title="Enfermedad_cronica"> 
   <option></option>
	 <?php  
              $consulta= "SELECT * FROM Remision_secretaria_ingreso order by descripcion asc";
             $resultado = mysqli_query($remision, $consulta) or die('La consulta fall&oacute;: ' . mysql_error());
              while($linea = mysqli_fetch_array($resultado)){ 
		      echo " <option value=\"".$linea[1]."\">".$linea[1]."</option>\n";
              } 
			  ?> 
      </select>        
  </tr>

   
    <tr valign="baseline">
        <td nowrap="nowrap" align="right"><div align="left"><?php echo utf8_encode('38. Pruebas rápidas VIH- Sífilis- HB (HsH-TRANS-TS)- PIC:')?></div></td>
      <td><select input type="text" name="Prue_rap_VIH_Sif_HB" id="Prue_rap_VIH_Sif_HB" value="" title="Prue_rap_VIH_Sif_HB"> 
   <option></option>
	  <?php  
              $consulta= "SELECT * FROM Remision_secretaria_ingreso order by descripcion asc";
              $resultado = mysqli_query($remision, $consulta) or die('La consulta fall&oacute;: ' . mysql_error());
              while($linea = mysqli_fetch_array($resultado)){ 
		      echo " <option value=\"".$linea[1]."\">".$linea[1]."</option>\n";
              } 
			  ?> 
      </select> 
   </tr>

    <tr valign="baseline">
        <td nowrap="nowrap" align="right"><div align="left"><?php echo utf8_encode('39. Asesorías en SSyR - PIC:')?></div></td>
      <td><select input type="text" name="Ase_SSyR_PIC" id="Ase_SSyR_PIC" value="" title="Ase_SSyR_PIC"> 
   <option></option>
	  <?php  
              $consulta= "SELECT * FROM Remision_secretaria_ingreso order by descripcion asc";
              $resultado = mysqli_query($remision, $consulta) or die('La consulta fall&oacute;: ' . mysql_error());
              while($linea = mysqli_fetch_array($resultado)){ 
		      echo " <option value=\"".$linea[1]."\">".$linea[1]."</option>\n";
              } 
			  ?> 
      </select> 
   </tr>

  <td nowrap="nowrap" align="center"> <div align="center" class="Estilo2"><?php echo utf8_encode('SECRETARIA DE EDUCACIÓN')?></div></td>
  
  <tr valign="baseline">
        <td nowrap="nowrap" align="right"><div align="left"><?php echo utf8_encode('41. Educación: Programa de Atencion Integral a la Primera Infancia (< 5 años).:')?></div></td>
      <td><select input type="text" name="Educacion_primaria" id="Educacion_primaria" value="" title="Educacion_primaria"> 
   <option></option>
	  <?php  
              $consulta= "SELECT * FROM Remision_secretaria_ingreso order by descripcion asc";
            $resultado = mysqli_query($remision, $consulta) or die('La consulta fall&oacute;: ' . mysql_error());
              while($linea = mysqli_fetch_array($resultado)){ 
		      echo " <option value=\"".$linea[1]."\">".$linea[1]."</option>\n";
              } 
			  ?> 
      </select> 
       
  </tr>
       
        <tr valign="baseline">
        <td nowrap="nowrap" align="right"><div align="left"><?php echo utf8_encode('42.Educacion regular de transicion a once (6 ños a 16 años).:')?></div></td>
      <td><select input type="text" name="Educacion_secundaria" id="Educacion_secundaria" value="" title="Educacion_secundaria"> 
   <option></option>
	  <?php  
              $consulta= "SELECT * FROM Remision_secretaria_ingreso order by descripcion asc";
              $resultado = mysqli_query($remision, $consulta) or die('La consulta fall&oacute;: ' . mysql_error());
              while($linea = mysqli_fetch_array($resultado)){ 
		      echo " <option value=\"".$linea[1]."\">".$linea[1]."</option>\n";
              } 
			  ?> 
      </select> 
      
  </tr>

        <tr valign="baseline">
        <td nowrap="nowrap" align="right"><div align="left"><?php echo utf8_encode('43.Educación Ciclos Lectivos Especiales (CLEI): adultos o personas en condicion de extra edad.:')?></div></td>
      <td><select input type="text" name="Edu_cic_lec_esp" id="Edu_cic_lec_esp" value="" title="Edu_cic_lec_esp"> 
   <option></option>
	  <?php  
              $consulta= "SELECT * FROM Remision_secretaria_ingreso order by descripcion asc";
             $resultado = mysqli_query($remision, $consulta) or die('La consulta fall&oacute;: ' . mysql_error());
              while($linea = mysqli_fetch_array($resultado)){ 
		      echo " <option value=\"".$linea[1]."\">".$linea[1]."</option>\n";
              } 
			  ?> 
      </select> 
      
  </tr>
       
	      <td nowrap="nowrap" align="center"> <div align="center" class="Estilo2"><?php echo utf8_encode('SECRETARIA DE DESARROLLO ECONOMICO')?></div></td>
       
        <tr valign="baseline">
        <td nowrap="nowrap" align="right"><div align="left"><?php echo utf8_encode('44. Formación para el emprendimiento:')?></div></td>
      <td><select input type="text" name="Emprendimiento" id="Emprendimiento" value="" title="Emprendimiento"> 
   <option></option>
	  <?php  
              $consulta= "SELECT * FROM Remision_secretaria_ingreso order by descripcion asc";
              $resultado = mysqli_query($remision, $consulta) or die('La consulta fall&oacute;: ' . mysql_error());
              while($linea = mysqli_fetch_array($resultado)){ 
		      echo " <option value=\"".$linea[1]."\">".$linea[1]."</option>\n";
              } 
			  ?> 
      </select> 
      
  </tr>
       
        <tr valign="baseline">
        <td nowrap="nowrap" align="right"><div align="left"><?php echo utf8_encode('45. Capacitación para el empleo:')?></div></td>
      <td><select input type="text" name="Cap_empleo" id="Cap_empleo" value="" title="Cap_empleo"> 
   <option></option>
	  <?php  
              $consulta= "SELECT * FROM Remision_secretaria_ingreso order by descripcion asc";
             $resultado = mysqli_query($remision, $consulta) or die('La consulta fall&oacute;: ' . mysql_error());
              while($linea = mysqli_fetch_array($resultado)){ 
		      echo " <option value=\"".$linea[1]."\">".$linea[1]."</option>\n";
              } 
			  ?> 
      </select> 
      
  </tr>
       
        <tr valign="baseline">
        <td nowrap="nowrap" align="right"><div align="left"><?php echo utf8_encode('46. Agencia pública de empleo (Intermediación laboral):')?></div></td>
      <td><select input type="text" name="Age_empleo" id="Age_empleo" value="" title="Age_empleo"> 
   <option></option>
	  <?php  
              $consulta= "SELECT * FROM Remision_secretaria_ingreso order by descripcion asc";
             $resultado = mysqli_query($remision, $consulta) or die('La consulta fall&oacute;: ' . mysql_error());
              while($linea = mysqli_fetch_array($resultado)){ 
		      echo " <option value=\"".$linea[1]."\">".$linea[1]."</option>\n";
              } 
			  ?> 
      </select> 
      
  </tr>
          
        <tr valign="baseline">
        <td nowrap="nowrap" align="right"><div align="left"><?php echo utf8_encode('47. Círculos solidarios (microfinanzas para emprendedores):')?></div></td>
      <td><select input type="text" name="Cir_solidarios" id="Cir_solidarios" value="" title="Cir_solidarios"> 
   <option></option>
	  <?php  
              $consulta= "SELECT * FROM Remision_secretaria_ingreso order by descripcion asc";
             $resultado = mysqli_query($remision, $consulta) or die('La consulta fall&oacute;: ' . mysql_error());
              while($linea = mysqli_fetch_array($resultado)){ 
		      echo " <option value=\"".$linea[1]."\">".$linea[1]."</option>\n";
              } 
			  ?> 
      </select> 
      
  </tr>
    
	   <td nowrap="nowrap" align="center"> <div align="center" class="Estilo2"><?php echo utf8_encode('SECRETARIA DE LA MUJER')?></div></td>

	    <tr valign="baseline">
        <td nowrap="nowrap" align="right"><div align="left"><?php echo utf8_encode('48.Secretaría de la Mujer: Asesoría jurídica y psicológica con enfoque de género (mujeres violentadas):')?></div></td>
      <td><select input type="text" name="Sec_muj_asesoria" id="Sec_muj_asesoria" value="" title="Sec_muj_asesoria"> 
   <option></option>
	  <?php  
              $consulta= "SELECT * FROM Remision_secretaria_ingreso order by descripcion asc";
              $resultado = mysqli_query($remision, $consulta) or die('La consulta fall&oacute;: ' . mysql_error());
              while($linea = mysqli_fetch_array($resultado)){ 
		      echo " <option value=\"".$linea[1]."\">".$linea[1]."</option>\n";
              } 
			  ?> 
      </select> 
     
  </tr>
	   
	    <tr valign="baseline">
        <td nowrap="nowrap" align="right"><div align="left"><?php echo utf8_encode('49. Embarazo en adolescente:')?></div></td>
      <td><select input type="text" name="Embarazo_adolescente" id="Embarazo_adolescente" value="" title="Embarazo_adolescente"> 
   <option></option>
	  <?php  
              $consulta= "SELECT * FROM Remision_secretaria_ingreso order by descripcion asc";
             $resultado = mysqli_query($remision, $consulta) or die('La consulta fall&oacute;: ' . mysql_error());
              while($linea = mysqli_fetch_array($resultado)){ 
		      echo " <option value=\"".$linea[1]."\">".$linea[1]."</option>\n";
              } 
			  ?> 
      </select> 
     
  </tr>
	   
        <tr valign="baseline">
        <td nowrap="nowrap" align="right"><div align="left"><?php echo utf8_encode('50. Empoderamiento y autonomía económica de las mujeres (víctimas de violencia - madres cabeza de familia):')?></div></td>
      <td><select input type="text" name="Empoderamiento_mujer" id="Empoderamiento_mujer" value="" title="Empoderamiento_mujer"> 
   <option></option>
	  <?php  
              $consulta= "SELECT * FROM Remision_secretaria_ingreso order by descripcion asc";
              $resultado = mysqli_query($remision, $consulta) or die('La consulta fall&oacute;: ' . mysql_error());
              while($linea = mysqli_fetch_array($resultado)){ 
		      echo " <option value=\"".$linea[1]."\">".$linea[1]."</option>\n";
              } 
			  ?> 
      </select> 
      
  </tr>
      
 <td nowrap="nowrap" align="center"> <div align="center" class="Estilo2"><b><?php echo utf8_encode('SECRETARIA DE BIENESTAR SOCIAL')?></b></div></td>
       
    <tr valign="baseline">
        <td nowrap="nowrap" align="right"><div align="left"><?php echo utf8_encode('51. Comedores  comunitarios:')?></div></td>
      <td><select input type="text" name="Comedores" id="Comedores" value="" title="Comedores"> 
   <option></option>
	  <?php  
              $consulta= "SELECT * FROM Remision_secretaria_ingreso order by descripcion asc";
             $resultado = mysqli_query($remision, $consulta) or die('La consulta fall&oacute;: ' . mysql_error());
              while($linea = mysqli_fetch_array($resultado)){ 
		      echo " <option value=\"".$linea[1]."\">".$linea[1]."</option>\n";
              } 
			  ?> 
      </select> 
      
  </tr>
       
    <tr valign="baseline">
        <td nowrap="nowrap" align="right"><div align="left"><?php echo utf8_encode('52. Programa Discapacidad:')?></div></td>
      <td><select input type="text" name="Discapacidad" id="Discapacidad" value="" title="Discapacidad"> 
   <option></option>
	  <?php  
              $consulta= "SELECT * FROM Remision_secretaria_ingreso order by descripcion asc";
              $resultado = mysqli_query($remision, $consulta) or die('La consulta fall&oacute;: ' . mysql_error());
              while($linea = mysqli_fetch_array($resultado)){ 
		      echo " <option value=\"".$linea[1]."\">".$linea[1]."</option>\n";
              } 
			  ?> 
      </select> 
       
   </tr>

    <tr valign="baseline">
        <td nowrap="nowrap" align="right"><div align="left"><?php echo utf8_encode('53.Encuesta SISBEN:')?></div></td>
      <td><select input type="text" name="Encuesta_SISBEN" id="Encuesta_SISBEN" value="" title="Encuesta_SISBEN"> 
   <option></option>
	  <?php  
              $consulta= "SELECT * FROM Remision_secretaria_ingreso order by descripcion asc";
             $resultado = mysqli_query($remision, $consulta) or die('La consulta fall&oacute;: ' . mysql_error());
              while($linea = mysqli_fetch_array($resultado)){ 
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
mysqli_free_result($Recordset1);
?>
