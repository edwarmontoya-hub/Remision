<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />

<html>
<style type="text/css">
<!--
.Estilo1 {color: #FF0000}
-->
</style>
<body>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>INGRESO DE USUARIOS</title>
 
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

$editFormAction = "Actualiza_usuarios_remision_2.php"; 

$query_Recordset1 = "SELECT * FROM tbl_usuario WHERE Identificacion='".$_POST["Identificacion"]."'";
$Recordset1 = mysqli_query($remision, $query_Recordset1) or die(mysql_error());
$row_Recordset1 = mysqli_fetch_assoc($Recordset1);
$totalRows_Recordset1 = mysqli_num_rows($Recordset1);

$cantReg = $totalRows_Recordset1; // numero de registros que cumplen 1 o 0.. si es 1 actualiza , si es 0 ingresa

?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

<body>
<p>&nbsp;</p>

<?php
	
	if ($cantReg > 0)
	{
?>

<form action="<?php echo $editFormAction; ?>" method="post" name="form1" id="form1">
   <P>
  <div align="center"><strong>DATOS DEL USUARIO</strong></div>

  <table align="center">
    
   <tr valign="baseline">
       <td width="188" align="right" nowrap="nowrap"><div align="left"><strong><?php echo utf8_encode('Tipo identificación:')?></strong></div></td>
      <td width="208"><select name="Tipo_id" id="Tipo_id" value="<?php echo $row_Recordset1['Tipo_id'];?>" />
      <option <?php if($row_Recordset1['Tipo_id']=="NV") echo "selected='selected'"; ?> value="NV">Nacido Vivo</option>
      <option <?php if($row_Recordset1['Tipo_id']=="RC") echo "selected='selected'"; ?> value="RC">Registro civil</option>
      <option <?php if($row_Recordset1['Tipo_id']=="TI") echo "selected='selected'"; ?> value="TI">Tarjeta de identidad</option>
      <option <?php if($row_Recordset1['Tipo_id']=="CC") echo "selected='selected'"; ?> value="CC">Cedula de ciudadanía</option>
      <option <?php if($row_Recordset1['Tipo_id']=="CE") echo "selected='selected'"; ?> value="CE">Cedula de extranjeria</option>
      <option <?php if($row_Recordset1['Tipo_id']=="CD") echo "selected='selected'"; ?> value="CD">Carné Diplomatico</option>
      <option <?php if($row_Recordset1['Tipo_id']=="AS") echo "selected='selected'"; ?> value="AS">Adulto sin identificación</option>
      <option <?php if($row_Recordset1['Tipo_id']=="MS") echo "selected='selected'"; ?> value="MS">Menor sin identificación</option>
      <option <?php if($row_Recordset1['Tipo_id']=="SC") echo "selected='selected'"; ?> value="SC">Salvoconducto</option>
      <option <?php if($row_Recordset1['Tipo_id']=="PE") echo "selected='selected'"; ?> value="PE">Permiso Especial de Permanencia</option>
      <option <?php if($row_Recordset1['Tipo_id']=="PT") echo "selected='selected'"; ?> value="PT">Permiso por Protección Temporal</option>
      <option <?php if($row_Recordset1['Tipo_id']=="PA") echo "selected='selected'"; ?> value="PA">Pasaporte</option>
       
      </select>      </td>
         </tr>
        
      <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong><?php echo utf8_encode('Identificación:')?></strong></div></td>
      <td><input type="text" name="Identificacion" id="Identificacion" value="<?php echo $row_Recordset1['Identificacion']; ?>" readOnly="readOnly" size="32" style="text-transform:uppercase" onKeyUp="javascript:this.value=this.value.toUpperCase();" title="Identificacion"/>
   </tr>
           
       <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong><?php echo utf8_encode('Primer nombre:')?></strong></div></td>
     <!-- <td><input type="text" name="Primer_nombre" id="Primer_nombre" value="" size="32" style="text-transform:uppercase" onKeyUp="javascript:this.value=this.value.toUpperCase();" title="PRIMER NOMBRE"/>  -->
     <td><input type="text" name="Primer_nombre" id="Primer_nombre" value="<?php echo $row_Recordset1['Primer_nombre']; ?>"  size="32" style="text-transform:uppercase" onKeyUp="javascript:this.value=this.value.toUpperCase();"title="PRIMER NOMBRE"/>
        <span class="Estilo1">*</span></td>
    </tr>
    
    <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong><?php echo utf8_encode('Segundo nombre:')?></strong></div></td> 
     <!-- <td><input type="text" name="Segundo_nombre" id="Segundo_nombre" value="" size="32" style="text-transform:uppercase" onKeyUp="javascript:this.value=this.value.toUpperCase();" title="SEGUNDO NOMBRE"/></td> -->
	  <td><input type="text" name="Segundo_nombre" id="Segundo_nombre" value="<?php echo $row_Recordset1['Segundo_nombre']; ?>"  size="32" style="text-transform:uppercase" onKeyUp="javascript:this.value=this.value.toUpperCase();" title="SEGUNDO NOMBRE"/></td>
    </tr>
    
    <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong><?php echo utf8_encode('Primer apellido:')?></strong></div></td>

            <td><input type="text" name="Primer_apellido" id="Primer_apellido" value="<?php echo $row_Recordset1['Primer_apellido']; ?>"  size="32" style="text-transform:uppercase" onKeyUp="javascript:this.value=this.value.toUpperCase();" title="PRIMER APELLIDO" /> 
        <span class="Estilo1">*</span></td>
  
    </tr>
    <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong><?php echo utf8_encode('Segundo apellido:')?></strong></div></td>

            <td><input type="text" name="Segundo_apellido" id="Segundo_apellido" value="<?php echo $row_Recordset1['Segundo_apellido']; ?>"  size="32" style="text-transform:uppercase" onKeyUp="javascript:this.value=this.value.toUpperCase();" title="SEGUNDO APELLIDO"/></td>
    </tr>
      
      <tr valign="baseline">
       <td width="188" align="right" nowrap="nowrap"><div align="left"><strong><?php echo utf8_encode('Sexo:')?></strong></div></td>
      <td width="208"><select name="Sexo" id="Sexo" value="<?php echo $row_Recordset1['Sexo'];?>" />
      <option <?php if($row_Recordset1['Sexo']=="M") echo "selected='selected'"; ?> value="M">Masculino</option>
      <option <?php if($row_Recordset1['Sexo']=="F") echo "selected='selected'"; ?> value="F">Femenino</option>
       
      </select>      </td>
         </tr>
      
       <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong><?php echo utf8_encode('Fecha de nacimiento:')?></strong></div></td>
     <td><input type="date" id="Fecha_nacimiento" name="Fecha_nacimiento" value="<?php echo $row_Recordset1['Fecha_nacimiento']; ?>"  size="32" style="text-transform:uppercase" onKeyUp="javascript:this.value=this.value.toUpperCase();" title="FECHA DE NACIMIENTO"/> 
        <span class="Estilo1">*</span></td>
    </tr> 
       
     <!-- <!-- <tr valign="baseline">
       <td width="188" align="right" nowrap="nowrap"><div align="left"><strong><?php echo utf8_encode('Regimen:')?></strong></div></td>
      <td width="208"><select name="Regimen" id="Regimen" value="<?php echo $row_Recordset1['Regimen'];?>" />
      <option <?php if($row_Recordset1['Regimen']=="Contributivo") echo "selected='selected'"; ?> value="Contributivo">Contributivo</option>
      <option <?php if($row_Recordset1['Regimen']=="Subsidiado") echo "selected='selected'"; ?> value="Subsidiado">Subsidiado</option>
      <option <?php if($row_Recordset1['Regimen']=="Pobre sin subsidio") echo "selected='selected'"; ?> value="Pobre sin subsidio">Pobre sin subsidio</option>
      <option <?php if($row_Recordset1['Regimen']=="Especial") echo "selected='selected'"; ?> value="Especial">Especial</option>
      <option <?php if($row_Recordset1['Regimen']=="Particular") echo "selected='selected'"; ?> value="Particular">Particular</option>
      </select>      </td>
         </tr>
       
       </tr>
    <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong><?php echo utf8_encode('Aseguradora:')?></strong></div></td>

            <td><input type="text" name="Aseguradora" id="Aseguradora" value="<?php echo $row_Recordset1['Aseguradora']; ?>"  size="32" style="text-transform:uppercase" onKeyUp="javascript:this.value=this.value.toUpperCase();" title="Aseguradora"/></td>
    </tr> -->

    <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong><?php echo utf8_encode('Identificación del cotizante:')?></strong></div></td>
     <td><input type="text" name="Identificacion_cotizante" id="Identificacion_cotizante" value="<?php echo $row_Recordset1['Identificacion_cotizante']; ?>"  size="32" style="text-transform:uppercase" onKeyUp="javascript:this.value=this.value.toUpperCase();" title="Identificacion_cotizante"/></td>
    </tr>
     
        <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong><?php echo utf8_encode('Dirección:')?></strong></div></td>
     <td><input type="text" name="Direccion" id="Direccion" value="<?php echo $row_Recordset1['Direccion']; ?>"  size="32" style="text-transform:uppercase" onKeyUp="javascript:this.value=this.value.toUpperCase();" title="Direccion"/></td>
    </tr>
       
<tr valign="baseline">
<td nowrap="nowrap" align="right"><div align="left"><strong>Tel&eacutefono:</strong></div></td>
<td>
<input
      type="text"
      name="Telefono"
      id="Telefono"
      value="<?php echo utf8_encode ($row_Recordset1['Telefono']);?>"
      size="32"
      style="text-transform:uppercase"
      title="Telefono"
      oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10);"
      maxlength="10"
      pattern="\d{10}"
    />
</td>
</tr>


       <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong><?php echo utf8_encode('Celular:')?></strong></div></td>
     <td><input type="text" name="Celular" id="Celular" value="<?php echo $row_Recordset1['Celular']; ?>"  size="32" style="text-transform:uppercase" onKeyUp="javascript:this.value=this.value.toUpperCase();" title="Celular"/></td>
    </tr>
    
     <tr valign="baseline">
       <td width="188" align="right" nowrap="nowrap"><div align="left"><strong><?php echo utf8_encode('Barrio:')?></strong></div></td>
      <td width="208"><select name="Barrio" id="Barrio" value="<?php echo $row_Recordset1['Barrio'];?>" title="Barrio"/>
       <?php  
              $consulta= "SELECT * FROM barrios order by descripcion asc";
              $resultado = mysqli_query($remision, $consulta) or die('La consulta fall&oacute;: ' . mysql_error());
               echo " <option value=\"".$row_Recordset1['Barrio']."\">".$row_Recordset1['Barrio']."</option>\n";
			  while($linea = mysqli_fetch_array($resultado)){ 
		      echo " <option value=\"".$linea[1]."\">".$linea[1]."</option>\n";
              }
mysqli_free_result($Recordset1);
			  ?> 
      </select>      
         </tr>
   
    <tr valign="baseline">
      <td nowrap="nowrap" align="right">&nbsp;</td>
    <td><input type="submit" value="ACTUALIZAR REGISTRO" />    </tr>
  </table>
<!--  <input	type="button" onclick="calcular_edad('04/29/1975');"> -->
  <input type="hidden" name="MM_insert" value="form1" />
  <p><a href="Principal.php">principal</a></p>
</form>

<?php
	include "Actualiza_usuarios_remision2.php";
	
	}  // cierra if ($cantReg > 0)
	else
	{
	// INGRESO
   include "Ingreso_usuario_remision.php";
   
	}
	
	//include "Actualiza_usuarios_remision2.php";
?>

</body>
</html>
