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
mysql_select_db($database_remision, $remision);
$editFormAction = "Actualiza_vacunacion_2c.php";
$query_Recordset1 = "SELECT * FROM tbl_vacunacion WHERE Id='".$_POST["recordID"]."'";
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

   <div align="center"><strong> INGRESO DE INFORMACION </strong></div>
  <table align="center">
      <tr valign="baseline">
       <td width="188" align="right" nowrap="nowrap"><div align="left"><strong>Id:</strong></div></td>
      <td><input type="text" name="Id" id="Id" value="<?php echo $row_Recordset1['Id']; ?>" readOnly="readOnly" size="32" style="text-transform:uppercase" onKeyUp="javascript:this.value=this.value.toUpperCase();" title="Id"/>
   </tr>
   <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong>Fecha de la vacuna:</strong></div></td>
          <td><input type="date" id="Fecha_vacuna" name="Fecha_ vacuna" value="<?php echo $row_Recordset1['Fecha_ vacuna']; ?>" readonly="readonly" onBlur="Fedad(); document.getElementById('Edad').value = Fedad(); " size="25" title="Fecha_ vacuna"/> 
        <span class="Estilo1">*</span></td>
    </tr> 
    <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong>Edad:</strong></div></td>
      <!--<td><input type="text" id="Edad" readonly="readonly" name="Edad" value="" size="32" title="EDAD" /></td>  -->
      <td><input type="text" id="Edad" name="Edad" value="<?php echo $row_Recordset1['Edad']; ?>" readonly="readonly" size="10" title="EDAD" />
      <span class="Estilo1">*</span></td> 
    </tr>
       <tr valign="baseline">
       <td width="188" align="right" nowrap="nowrap"><div align="left"><strong>Asistió:</strong></div></td>
       <td><input type="text" id="Asistio" name="Asistio" value="<?php echo $row_Recordset1['Asistio']; ?>" readonly="readonly" size="25" title="Asistio" />
	  <td width="208"><select name="Asistio" id="Asistio" readOnly="readOnly" value="" title="Asistio">
      <option value="Si">Si</option>
      <option value="No">No</option>
     <option value="<?php echo $row_Recordset1['Asistio']; ?>" </option>                     
      </select>
        <span class="Estilo1">*</span></td>  
    </tr>

       <tr valign="baseline">
       <td width="188" align="right" nowrap="nowrap"><div align="left"><strong>Institución aplicacion:</strong></div></td>
      <td width="208"><select name="Institucion_ aplicacion" id="Institucion_ aplicacion" value="" title="Institucion_ aplicacion">
	   <option value="<?php echo $row_Recordset1['Institucion_ aplicación']; ?>"> <?php echo $row_Recordset1['Institucion_ aplicacion']; ?> </option> 
	 <option value="Ascodes">Ascodes</option>
	  <option value="Centro de Movilidad Vehicular SURA">Centro de Movilidad Vehicular SURA</option>
	  <option value="Comfama Cityplaza">Comfama Cityplaza</option>     
	 <option value="Comfama ESE">Comfama ESE</option>
	 <option value="Comfama Parque">Comfama Parque</option>
      <option value="Clínica de la Policía">Clínica de la Policía</option>
      <option value="HMUA Santa Gertrudis">HMUA Santa Gertrudis</option>
      <option value="Secretaría de Salud">Secretaría de Salud</option>
      <option value="Sinergia">Sinergia</option>
      <option value="Sumimedical">Sumimedical</option>              
     <option value="<?php echo $row_Recordset1['Institucion_ aplicacion']; ?>" </option>                     
     
      </select>
        <span class="Estilo1">*</span></td>
    </tr>

       <tr valign="baseline">
       <td width="188" align="right" nowrap="nowrap"><div align="left"><strong>Etapa:</strong></div></td>
       <td><input type="text" id="Etapa" name="Etapa" value="<?php echo $row_Recordset1['Etapa']; ?>" readonly="readonly" size="25" title="Etapa" />
	  <td width="208"><select name="Etapa" id="Etapa" readOnly="readOnly" value="" title="Etapa">
      <option value="Etapa1">Etapa1</option>
      <option value="Etapa2">Etapa2</option>
      <option value="Etapa3">Etapa3</option>
      <option value="Etapa4">Etapa4</option>
      <option value="Etapa5">Etapa5</option>

     <option value="<?php echo $row_Recordset1['Etapa']; ?>" </option>                     
      </select>
        <span class="Estilo1">*</span></td>
    </tr>

       <tr valign="baseline">
       <td width="188" align="right" nowrap="nowrap"><div align="left"><strong>Laboratorio:</strong></div></td>
       <td><input type="text" id="Laboratorio" name="Laboratorio" value="<?php echo $row_Recordset1['Laboratorio']; ?>" readonly="readonly" size="25" title="Laboratorio" />
	  <td width="208"><select name="Laboratorio" id="Laboratorio" readOnly="readOnly" value="" title="Laboratorio">
      <option value="Laboratorio PFIZER">Laboratorio PFIZER</option>
      <option value="Laboratorio JANSSEN">Laboratorio JANSSEN</option>
      <option value="Laboratorio ASTRAZENECA">Laboratorio ASTRAZENECA</option>
      <option value="Laboratorio GAMALEYA">Laboratorio GAMALEYA</option>
      <option value="Laboratorio SINOVAC">Laboratorio SINOVAC</option>
      <option value="Laboratorio SINOPHARM">Laboratorio SINOPHARM</option>
      <option value="Laboratorio CANSINO">Laboratorio CANSINO</option>
      <option value="Laboratorio NOVAVAX">Laboratorio NOVAVAX</option>

     <option value="<?php echo $row_Recordset1['Laboratorio']; ?>" </option>                     
      </select>
        <span class="Estilo1">*</span></td>
    </tr>

       <tr valign="baseline">
       <td width="188" align="right" nowrap="nowrap"><div align="left"><strong>Dosis:</strong></div></td>
       <td><input type="text" id="Dosis" name="Dosis" value="<?php echo $row_Recordset1['Dosis']; ?>" readonly="readonly" size="25" title="Dosis" />
	  <td width="208"><select name="Dosis" id="Dosis" readOnly="readOnly" value="" title="Dosis">
      <option value="Primera">Primera</option>
      <option value="Segunda">Segunda</option>
      <option value="Única">Única</option>

     <option value="<?php echo $row_Recordset1['Dosis']; ?>" </option>                     
      </select>
        <span class="Estilo1">*</span></td>  
    </tr>


<tr valign="baseline">	  
  <td nowrap="nowrap" align="=right"> <div align="left"> <strong>Lote de la vacuna:</strong> </div></td>
	  <td> <textarea readOnly input id="Lote_vac" name="Lote_vac" value="<?php echo $row_Recordset1['Lote_vac']; ?>" cols="65" rows="5" size="70" maxlength="255" title="Lote_vac"> <?php echo $row_Recordset1['Lote_vac'];?> </textarea>
	 </td>
  </tr>

       <tr valign="baseline">
       <td width="188" align="right" nowrap="nowrap"><div align="left"><strong>Jeringa:</strong></div></td>
       <td><input type="text" id="Jeringa" name="Jeringa" value="<?php echo $row_Recordset1[' Jeringa ']; ?>" readonly="readonly" size="25" title="Jeringa" />
	  <td width="208"><select name="Jeringa" id="Jeringa" readOnly="readOnly" value="" title="Jeringa">
      <option value="Jeringa Desechable 22G1 1/2" Autodescartables">Jeringa Desechable 22G1 1/2" Autodescartables</option>
      <option value="Jeringa Desechable 22G1 1/2" Convencional">Jeringa Desechable 22G1 1/2" Convencional</option>
      <option value="Jeringa Desechable 23G1" Autodescartables">Jeringa Desechable 23G1" Autodescartables</option>
      <option value="Jeringa Desechable 23G1" Convencional">Jeringa Desechable 23G1" Convencional</option>
     <option value="<?php echo $row_Recordset1['Jeringa']; ?>" </option>                     
      </select>
        <span class="Estilo1">*</span></td>  
    </tr>

<tr valign="baseline">	  
  <td nowrap="nowrap" align="=right"> <div align="left"> <strong>Lote de la jeringa:</strong> </div></td>
	  <td> <textarea readOnly input id="Lote_jer" name="Lote_jer" value="<?php echo $row_Recordset1['Lote_jer']; ?>" cols="65" rows="5" size="70" maxlength="255" title="Lote_jer"> <?php echo $row_Recordset1['Lote_jer'];?> </textarea>
	 </td>
  </tr>
<tr valign="baseline">	  
  <td nowrap="nowrap" align="=right"> <div align="left"> <strong>Tipo de carné:</strong> </div></td>
	  <td> <textarea readOnly input id="Tipo_carne" name="Tipo_carne" value="<?php echo $row_Recordset1['Tipo_carne']; ?>" cols="65" rows="5" size="70" maxlength="255" title="Tipo_carne"> <?php echo $row_Recordset1['Tipo_carne'];?> </textarea>
	 </td>
  </tr>

       <tr valign="baseline">
       <td width="188" align="right" nowrap="nowrap"><div align="left"><strong>Esquema completo:</strong></div></td>
       <td><input type="text" id="Esquema_comp" name="Esquema_comp" value="<?php echo $row_Recordset1['Esquema_comp']; ?>" readonly="readonly" size="25" title="Esquema_comp" />
	  <td width="208"><select name="Esquema_comp" id="Esquema_comp" readOnly="readOnly" value="" title="Esquema_comp">
      <option value="Si">Si</option>
      <option value="No">No</option>
     <option value="<?php echo $row_Recordset1['Esquema_comp']; ?>" </option>                     
      </select>
        <span class="Estilo1">*</span></td>  
    </tr>

<tr valign="baseline">	  
  <td nowrap="nowrap" align="=right"> <div align="left"> <strong>Sintomas reportados:</strong> </div></td>
	  <td> <textarea readOnly input id="Sintomas_reportados" name="Sintomas_reportados" value="<?php echo $row_Recordset1['Sintomas_reportados']; ?>" cols="65" rows="5" size="70" maxlength="255" title="Sintomas_reportados"> <?php echo $row_Recordset1['Sintomas_reportados'];?> </textarea>
	 </td>
  </tr>
<tr valign="baseline">	  
  <td nowrap="nowrap" align="=right"> <div align="left"> <strong>Nombres y apellidos del vacunador:</strong> </div></td>
	  <td> <textarea readOnly input id="Nom_ape_vacunador" name="Nom_ape_vacunador" value="<?php echo $row_Recordset1['Nom_ape_vacunador']; ?>" cols="65" rows="5" size="70" maxlength="255" title="Nom_ape_vacunador"> <?php echo $row_Recordset1['Nom_ape_vacunador'];?> </textarea>
	 </td>
  </tr>
   <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong>Fecha de la próxima vacuna:</strong></div></td>
          <td><input type="date" id="Fecha_proxima_vac" name="Fecha_proxima_vac" value="<?php echo $row_Recordset1['Fecha_proxima_vac']; ?>" readonly="readonly" onBlur="Fedad(); document.getElementById('Edad').value = Fedad(); " size="25" title="Fecha_proxima_vac"/> 
    </tr> 
<tr valign="baseline">	  
  <td nowrap="nowrap" align="=right"> <div align="left"> <strong>Observaciones:</strong> </div></td>
	  <td> <textarea input id="Observacion" name="Observacion" value="<?php echo $row_Recordset1['Observacion']; ?>" cols="65" rows="5" size="70" maxlength="255" title="Observacion"> <?php echo $row_Recordset1['Observacion'];?> </textarea>
		 </td>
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
mysql_free_result($Recordset1);
?>
