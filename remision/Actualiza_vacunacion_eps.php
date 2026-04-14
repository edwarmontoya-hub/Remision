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
		document.getElementById('Aten_Infancia').disabled = ''; // habilitado
		document.getElementById('Aten_Adolescente').disabled = ''; // habilitado
		document.getElementById('Joven').disabled = ''; // habilitado
		document.getElementById('Aten_adultez').disabled = ''; // habilitado
		document.getElementById('Adulto').disabled = ''; // habilitado
		document.getElementById('Planificacion').disabled = ''; // habilitado
		document.getElementById('Embarazo').disabled = ''; // habilitado
		document.getElementById('Cuello_uterino').disabled = ''; // habilitado
		document.getElementById('Dete_cancer_pros').disabled = ''; // habilitado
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
mysql_select_db($database_remision, $remision);
$editFormAction = "Actualiza_vacunacion_2_eps.php";
$query_Recordset1 = "SELECT * FROM tbl_vacunacion as a, tbl_usuario_vacunacion as b WHERE a.Identificacion = b.Identificacion and Id='".$_POST["recordID"]."'";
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
  <table align="center">
   <div align="center"><strong>INGRESO DE INFORMACION</strong></div>
   <table align="center">
       <tr valign="baseline">
       <td width="188" align="right" nowrap="nowrap"><div align="left"><strong>Id:</strong></div></td>
      <td><input type="text" name="Id" id="Id" value="<?php echo $row_Recordset1['Id']; ?>" readOnly="readOnly" size="10" style="text-transform:uppercase" onKeyUp="javascript:this.value=this.value.toUpperCase();" title="Id"/>
   </tr>
	 <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong>Tipo de identificación:</strong></div></td>
   <td><input type="text" id="Tipo_id" name="Tipo_id" value="<?php echo $row_Recordset1['Tipo_id']; ?>" readonly="readonly" size="10" title="Tipo_id" />
    </tr>
	 <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong>Número de identificación:</strong></div></td>
   <td><input type="text" id="Identificacion" name="Identificacion" value="<?php echo $row_Recordset1['Identificacion']; ?>" readonly="readonly" size="20" title="Identificacion" />
    </tr>
	 <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong>Fecha de nacimiento:</strong></div></td>
          <td><input type="date" id="Fecha_nacimiento" name="Fecha_nacimiento" value="<?php echo $row_Recordset1['Fecha_nacimiento']; ?>" readonly="readonly" onBlur="Fedad(); document.getElementById('Edad').value = Fedad(); " size="25" title="Fecha_nacimiento"/> 
      </tr> 
	 <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong>Sexo:</strong></div></td>
   <td><input type="text" id="Sexo" name="Sexo" value="<?php echo $row_Recordset1['Sexo']; ?>" readonly="readonly" size="10" title="Sexo" />    
    </tr>
	 <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong>Primer nombre:</strong></div></td>
   <td><input type="text" id="Primer_nombre" name="Primer_nombre" value="<?php echo $row_Recordset1['Primer_nombre']; ?>" readonly="readonly" size="25" title="Primer_nombre" />
    </tr>
	  <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong>Segundo nombre:</strong></div></td>
   <td><input type="text" id="Segundo_nombre" name="Segundo_nombre" value="<?php echo $row_Recordset1['Segundo_nombre']; ?>" readonly="readonly" size="25" title="Segundo_nombre" />
    </tr>
	  <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong>Primer apellido:</strong></div></td>
   <td><input type="text" id="Primer_apellido" name="Primer_apellido" value="<?php echo $row_Recordset1['Primer_apellido']; ?>" readonly="readonly" size="25" title="Primer_apellido" />
    </tr>
	<tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong>Segundo apellido:</strong></div></td>
   <td><input type="text" id="Segundo_apellido" name="Segundo_apellido" value="<?php echo $row_Recordset1['Segundo_apellido']; ?>" readonly="readonly" size="25" title="Segundo_apellido" />
    </tr>
	 <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong>Régimen:</strong></div></td>
   <td><input type="text" id="Regimen" name="Regimen" value="<?php echo $row_Recordset1['Regimen']; ?>" readonly="readonly" size="20" title="Regimen" />    
    </tr>
	 <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong>Aseguradora:</strong></div></td>
   <td><input type="text" id="E_Aseguradora" name="E_Aseguradora" value="<?php echo $row_Recordset1['E_Aseguradora']; ?>" readonly="readonly" size="30" title="E_Aseguradora" />    
    </tr>
	 <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong>Etnia:</strong></div></td>
   <td><input type="text" id="Etnia" name="Etnia" value="<?php echo $row_Recordset1['Etnia']; ?>" readonly="readonly" size="30" title="Etnia" />    
    </tr>
	 <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong>Departamento de nacimiento:</strong></div></td>
   <td><input type="text" id="Departamento_nac" name="Departamento_nac" value="<?php echo $row_Recordset1['Departamento_nac']; ?>" readonly="readonly" size="15" title="Departamento_nac" />    
    </tr>
	 <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong>Municipio de nacimiento:</strong></div></td>
   <td><input type="text" id="Municipio_nac" name="Municipio_nac" value="<?php echo $row_Recordset1['Municipio_nac']; ?>" readonly="readonly" size="15" title="Municipio_nac" />    
    </tr>
	 <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong>Departamento de residencia:</strong></div></td>
   <td><input type="text" id="Departamento_res" name="Departamento_res" value="<?php echo $row_Recordset1['Departamento_res']; ?>" readonly="readonly" size="15" title=" Departamento_res " />    
    </tr>
	 <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong>Municipio de residencia:</strong></div></td>
   <td><input type="text" id="Municipio_res" name="Municipio_res" value="<?php echo $row_Recordset1['Municipio_res']; ?>" readonly="readonly" size="15" title="Municipio_res" />    
    </tr>
	 <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong>Area de residencia:</strong></div></td>
   <td><input type="text" id="Area_res" name="Area_res" value="<?php echo $row_Recordset1['Area_res']; ?>" readonly="readonly" size="15" title="Area_res" />    
    </tr>
<tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong>Barrio:</strong></div></td>
   <td><input type="text" id="Barrio" name="Barrio" value="<?php echo $row_Recordset1['Barrio']; ?>" readonly="readonly" size="40" title="Barrio" />    
    </tr>
	 <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong>Dirección:</strong></div></td>
   <td><input type="text" id="Direccion" name="Direccion" value="<?php echo $row_Recordset1['Direccion']; ?>" readonly="readonly" size="40" title="Direccion" />    
    </tr>
	 
	 <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong>Telefono:</strong></div></td>
   <td><input type="text" id="Telefono" name="Telefono" value="<?php echo $row_Recordset1['Telefono']; ?>" readonly="readonly" size="15" title="Telefono" />    
    </tr>
	 <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong>Celular:</strong></div></td>
   <td><input type="text" id="Celular" name="Celular" value="<?php echo $row_Recordset1['Celular']; ?>" readonly="readonly" size="15" title="Celular" />    
    </tr>
	 <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong>Telefono 2:</strong></div></td>
   <td><input type="text" id="Telefono2" name="Telefono2" value="<?php echo $row_Recordset1['Telefono2']; ?>" readonly="readonly" size="15" title="Telefono2" />    
    </tr>
	 <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong>Condición de desplazamiento:</strong></div></td>
   <td><input type="text" id="Con_desplaz" name="Con_desplaz" value="<?php echo $row_Recordset1['Con_desplaz']; ?>" readonly="readonly" size="5" title="Con_desplaz" />    
    </tr>
	 <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong>Condición de discapacidad:</strong></div></td>
   <td><input type="text" id="Con_discap" name="Con_discap" value="<?php echo $row_Recordset1['Con_discap']; ?>" readonly="readonly" size="5" title="Con_discap" />    
    </tr>
	 <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong>Estudia:</strong></div></td>
   <td><input type="text" id="Estudia" name="Estudia" value="<?php echo $row_Recordset1['Estudia']; ?>" readonly="readonly" size="5" title="Estudia" />    
    </tr>
	 <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong>Escolaridad:</strong></div></td>
   <td><input type="text" id="Escolaridad" name="Escolaridad" value="<?php echo $row_Recordset1['Escolaridad']; ?>" readonly="readonly" size="20" title="Escolaridad" />    
    </tr>
	 <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong>Correo:</strong></div></td>
   <td><input type="text" id="Correo" name="Correo" value="<?php echo $row_Recordset1['Correo']; ?>" readonly="readonly" size="40" title="Correo" />    
    </tr>
	   </table>
<table align="center">
       <td nowrap="nowrap" align="center"> <div align="center"><strong>DATOS DE LA VACUNACION:</strong></div></td>
   <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong>Fecha de la vacuna:</strong></div></td>
          <td><input type="date" id="Fecha_vacuna" name="Fecha_vacuna" value="<?php echo $row_Recordset1['Fecha_vacuna']; ?>" onBlur="Fedad(); document.getElementById('Edad').value = Fedad(); " size="15" title="Fecha_vacuna"/> 
    </tr> 
    <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong>Edad:</strong></div></td>
      <!--<td><input type="text" id="Edad" readonly="readonly" name="Edad" value="" size="10" title="EDAD" /></td>  -->
      <td><input type="text" id="Edad" name="Edad" value="<?php echo $row_Recordset1['Edad']; ?>" size="10" title="EDAD" />
    </tr>
       <tr valign="baseline">
       <td width="188" align="right" nowrap="nowrap"><div align="left"><strong>Asistió:</strong></div></td>
       <td><input type="text" id="Asistio" name="Asistio" value="<?php echo $row_Recordset1['Asistio']; ?>" size="5" title="Asistio" />
	  <!--<td width="208"><select name="Asistio" id="Asistio" value="" title="Asistio">
      <option value="Si">Si</option>
      <option value="No">No</option>
     <option value="<?php echo $row_Recordset1['Asistio']; ?>" </option>                     
      </select>
        <span class="Estilo1">*</span></td>   -->
    </tr>
        <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong>Institución aplicacion:</strong></div></td>
   <td><input type="text" id="Institucion_aplicacion" name="Institucion_aplicacion" value="<?php echo $row_Recordset1['Institucion_aplicacion']; ?>" size="50" title="Institucion_aplicacion" />
    </tr>
<tr valign="baseline">	  
  <td nowrap="nowrap" align="=right"> <div align="left"> <strong>Usuario institución:</strong> </div></td>
   <td><input type="text" id="Aseguradora" name="Aseguradora" value="<?php echo $row_Recordset1['Aseguradora']; ?>" size="20" title="Aseguradora" />
    </tr>
<tr valign="baseline">	  
  <td nowrap="nowrap" align="=right"> <div align="left"> <strong>Etapa:</strong> </div></td>
   <td><input type="text" id="Etapa" name="Etapa" value="<?php echo $row_Recordset1['Etapa']; ?>" size="20" title="Etapa" />
    </tr>
<tr valign="baseline">	  
  <td nowrap="nowrap" align="=right"> <div align="left"> <strong>Laboratorio:</strong> </div></td>
   <td><input type="text" id="Laboratorio" name="Laboratorio" value="<?php echo $row_Recordset1['Laboratorio']; ?>" size="20" title="Laboratorio" />
    </tr>
<tr valign="baseline">	  
  <td nowrap="nowrap" align="=right"> <div align="left"> <strong>Dosis:</strong> </div></td>
   <td><input type="text" id="Dosis" name="Dosis" value="<?php echo $row_Recordset1['Dosis']; ?>" size="20" title="Dosis" />
    </tr>
<tr valign="baseline">	  
  <td nowrap="nowrap" align="=right"> <div align="left"> <strong>Lote de la vacuna:</strong> </div></td>
   <td><input type="text" id="Lote_vac" name="Lote_vac" value="<?php echo $row_Recordset1['Lote_vac']; ?>" size="20" title="Lote_vac" />
    </tr>
<tr valign="baseline">	  
  <td nowrap="nowrap" align="=right"> <div align="left"> <strong>Jeringa:</strong> </div></td>
   <td><input type="text" id="Jeringa" name="Jeringa" value="<?php echo $row_Recordset1['Jeringa']; ?>" size="20" title="Jeringa" />
    </tr>
<tr valign="baseline">	  
  <td nowrap="nowrap" align="=right"> <div align="left"> <strong>Lote de la jeringa:</strong> </div></td>
   <td><input type="text" id="Lote_jer" name="Lote_jer" value="<?php echo $row_Recordset1['Lote_jer']; ?>" size="20" title="Lote_jer" />
    </tr>
<tr valign="baseline">	  
  <td nowrap="nowrap" align="=right"> <div align="left"> <strong>Tipo de carné:</strong> </div></td>
   <td><input type="text" id="Tipo_carne" name="Tipo_carne" value="<?php echo $row_Recordset1['Tipo_carne']; ?>" size="20" title="Tipo_carne" />
    </tr>
<tr valign="baseline">	  
  <td nowrap="nowrap" align="=right"> <div align="left"> <strong>Esquema completo:</strong> </div></td>
   <td><input type="text" id="Esquema_comp" name="Esquema_comp" value="<?php echo $row_Recordset1['Esquema_comp']; ?>" size="20" title="Esquema_comp" />
    </tr>
<tr valign="baseline">	  
  <td nowrap="nowrap" align="=right"> <div align="left"> <strong>Sintomas reportados:</strong> </div></td>
	  <td> <textarea input id="Sintomas_reportados" name="Sintomas_reportados" value="<?php echo $row_Recordset1['Sintomas_reportados']; ?>" cols="65" rows="5" size="70" maxlength="255" title="Observacion"> <?php echo $row_Recordset1['Sintomas_reportados'];?> </textarea>
		 </td>
  </tr>
<tr valign="baseline">	  
  <td nowrap="nowrap" align="=right"> <div align="left"> <strong>Nombres y apellidos del vacunador:</strong> </div></td>
   <td><input type="text" id="Nom_ape_vacunador" name="Nom_ape_vacunador" value="<?php echo $row_Recordset1['Nom_ape_vacunador']; ?>" size="60" title="Nom_ape_vacunador" />
    </tr>
   <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong>Fecha de la próxima vacuna:</strong></div></td>
          <td><input type="date" id="Fecha_proxima_vac" name="Fecha_proxima_vac" value="<?php echo $row_Recordset1['Fecha_proxima_vac']; ?>" onBlur="Fedad(); document.getElementById('Edad').value = Fedad(); " size="25" title="Fecha_proxima_vac"/> 
    </tr> 
<tr valign="baseline">	  
  <td nowrap="nowrap" align="=right"> <div align="left"> <strong>Observaciones:</strong> </div></td>
	  <td> <textarea input id="Observacion" name="Observacion" value="<?php echo $row_Recordset1['Observacion']; ?>" cols="65" rows="5" size="70" maxlength="255" title="Observacion"> <?php echo $row_Recordset1['Observacion'];?> </textarea>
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
mysql_free_result($Recordset1);
?>
