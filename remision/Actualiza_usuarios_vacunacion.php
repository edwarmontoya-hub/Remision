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
mysql_select_db($database_remision, $remision);
$editFormAction = "Actualiza_usuarios_vacunacion_2.php"; 


$query_Recordset1 = "SELECT * FROM tbl_usuario_vacunacion WHERE Identificacion='".$_POST["Identificacion"]."'";
$Recordset1 = mysql_query($query_Recordset1, $remision) or die(mysql_error());
$row_Recordset1 = mysql_fetch_assoc($Recordset1);
$totalRows_Recordset1 = mysql_num_rows($Recordset1);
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
       <td width="188" align="right" nowrap="nowrap"><div align="left"><strong>Tipo identificaci&oacute;n:</strong></div></td>
      <td width="208"><select name="Tipo_id" id="Tipo_id" value="<?php echo $row_Recordset1['Tipo_id'];?>" />
      <option <?php if($row_Recordset1['Tipo_id']=="DE") echo "selected='selected'"; ?> value="DE">Documento Extranjero</option>
      <option <?php if($row_Recordset1['Tipo_id']=="NV") echo "selected='selected'"; ?> value="NV">Nacido Vivo</option>
      <option <?php if($row_Recordset1['Tipo_id']=="RC") echo "selected='selected'"; ?> value="RC">Registro civil</option>
      <option <?php if($row_Recordset1['Tipo_id']=="TI") echo "selected='selected'"; ?> value="TI">Tarjeta de identidad</option>
      <option <?php if($row_Recordset1['Tipo_id']=="CC") echo "selected='selected'"; ?> value="CC">Cedula de ciudadan&iacute;a</option>
       <option <?php if($row_Recordset1['Tipo_id']=="CE") echo "selected='selected'"; ?> value="CE">Cedula de extranjeria</option>
       <option <?php if($row_Recordset1['Tipo_id']=="PA") echo "selected='selected'"; ?> value="PA">Pasaporte</option>
       <option <?php if($row_Recordset1['Tipo_id']=="PE") echo "selected='selected'"; ?> value="PE">Permiso Especial de Permanencia</option>
      </select>      </td>
         </tr>
      <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong>Identificación:</strong></div></td>
      <td><input type="text" name="Identificacion" id="Identificacion" value="<?php echo $row_Recordset1['Identificacion']; ?>" readOnly="readOnly" size="32" style="text-transform:uppercase" onKeyUp="javascript:this.value=this.value.toUpperCase();" title="Identificacion"/>
   </tr>
       <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong>Fecha de nacimiento:</strong></div></td>
     <td><input type="date" id="Fecha_nacimiento" name="Fecha_nacimiento" value="<?php echo $row_Recordset1['Fecha_nacimiento']; ?>"  size="32" style="text-transform:uppercase" onKeyUp="javascript:this.value=this.value.toUpperCase();" title="FECHA DE NACIMIENTO"/> 
        <span class="Estilo1">*</span></td>
    </tr>
      <tr valign="baseline">
       <td width="188" align="right" nowrap="nowrap"><div align="left"><strong>Sexo:</strong></div></td>
      <td width="208"><select name="Sexo" id="Sexo" value="<?php echo $row_Recordset1['Sexo'];?>" />
      <option <?php if($row_Recordset1['Sexo']=="M") echo "selected='selected'"; ?> value="M">Masculino</option>
      <option <?php if($row_Recordset1['Sexo']=="F") echo "selected='selected'"; ?> value="F">Femenino</option>
      </select>      </td>
         </tr>
       <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong>Primer nombre:</strong></div></td>
     <!-- <td><input type="text" name="Primer_nombre" id="Primer_nombre" value="" size="32" style="text-transform:uppercase" onKeyUp="javascript:this.value=this.value.toUpperCase();" title="PRIMER NOMBRE"/>  -->
     <td><input type="text" name="Primer_nombre" id="Primer_nombre" value="<?php echo $row_Recordset1['Primer_nombre']; ?>"  size="32" style="text-transform:uppercase" onKeyUp="javascript:this.value=this.value.toUpperCase();"title="PRIMER NOMBRE"/>
        <span class="Estilo1">*</span></td>
    </tr>
    <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong>Segundo nombre:</strong></div></td> 
     <!-- <td><input type="text" name="Segundo_nombre" id="Segundo_nombre" value="" size="32" style="text-transform:uppercase" onKeyUp="javascript:this.value=this.value.toUpperCase();" title="SEGUNDO NOMBRE"/></td> -->
	  <td><input type="text" name="Segundo_nombre" id="Segundo_nombre" value="<?php echo $row_Recordset1['Segundo_nombre']; ?>"  size="32" style="text-transform:uppercase" onKeyUp="javascript:this.value=this.value.toUpperCase();" title="SEGUNDO NOMBRE"/></td>
    </tr>
    <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong>Primer apellido:</strong></div></td>
            <td><input type="text" name="Primer_apellido" id="Primer_apellido" value="<?php echo $row_Recordset1['Primer_apellido']; ?>"  size="32" style="text-transform:uppercase" onKeyUp="javascript:this.value=this.value.toUpperCase();" title="PRIMER APELLIDO" /> 
        <span class="Estilo1">*</span></td>
    </tr>
    <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong>Segundo apellido:</strong></div></td>
            <td><input type="text" name="Segundo_apellido" id="Segundo_apellido" value="<?php echo $row_Recordset1['Segundo_apellido']; ?>"  size="32" style="text-transform:uppercase" onKeyUp="javascript:this.value=this.value.toUpperCase();" title="SEGUNDO APELLIDO"/></td>
    </tr>

      <tr valign="baseline">
       <td width="188" align="right" nowrap="nowrap"><div align="left"><strong>Régimen:</strong></div></td>
      <td width="208"><select name="Regimen" id="Regimen" value="<?php echo $row_Recordset1['Regimen'];?>" />
      <option <?php if($row_Recordset1['Regimen']=="Contributivo") echo "selected='selected'"; ?> value="Contributivo">Contributivo</option>
      <option <?php if($row_Recordset1['Regimen']=="Especial") echo "selected='selected'"; ?> value="Especial">Especial</option>
      <option <?php if($row_Recordset1['Regimen']=="Excepcion") echo "selected='selected'"; ?> value="Excepcion">Excepcion</option>
      <option <?php if($row_Recordset1['Regimen']=="No asegurado") echo "selected='selected'"; ?> value="No asegurado">No asegurado</option>
      <option <?php if($row_Recordset1['Regimen']=="Subsidiado") echo "selected='selected'"; ?> value="Subsidiado">Subsidiado</option>
      </select>      </td>
         </tr>
	   <tr valign="baseline">
       <td width="188" align="right" nowrap="nowrap"><div align="left"><strong>Aseguradora:</strong></div></td>
     
		<td width="208"><select name="E_Aseguradora" id="E_Aseguradora" value="<?php echo $row_Recordset1['E_Aseguradora'];?>" title="E_Aseguradora"/>
       	   <?php  
              $consulta= "SELECT * FROM `eps` WHERE `Estado`='Activo' order by nombre_eps asc";

              $resultado = mysql_query($consulta) or die('La consulta fall&oacute;: ' . mysql_error());
               echo " <option value=\"".$row_Recordset1['E_Aseguradora']."\">".$row_Recordset1['E_Aseguradora']."</option>\n";
			  while($linea = mysql_fetch_array($resultado))
			  { 
		      echo " <option value=\"".$linea[1]."\">".$linea[1]."</option>\n";
			  }
			  ?> 
		</select> 
    	    <span class="Estilo1">*</span> </td>    
	   </tr>

      <tr valign="baseline">
       <td width="188" align="right" nowrap="nowrap"><div align="left"><strong>Etnia:</strong></div></td>
      <td width="208"><select name="Etnia" id="Etnia" value="<?php echo $row_Recordset1['Etnia'];?>" />
      <option <?php if($row_Recordset1['Etnia']=="Indígena") echo "selected='selected'"; ?> value="Indígena">Indígena</option>
      <option <?php if($row_Recordset1['Etnia']=="Gitano") echo "selected='selected'"; ?> value="Gitano">Gitano</option>
      <option <?php if($row_Recordset1['Etnia']=="Raizal") echo "selected='selected'"; ?> value="Raizal">Raizal</option>
      <option <?php if($row_Recordset1['Etnia']=="Palenquero") echo "selected='selected'"; ?> value="Palenquero">Palenquero</option>
       <option <?php if($row_Recordset1['Etnia']=="Negro") echo "selected='selected'"; ?> value="Negro">Negro, Mulato o Afrocolombiano</option>
       <option <?php if($row_Recordset1['Etnia']=="Sin") echo "selected='selected'"; ?> value="Sin">Sin pertenencia étnica</option>
      </select>      </td>
         </tr>

    <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong> Departamento de nacimiento:</strong></div></td>
     <td><input type="text" name="Departamento_nac" id="Departamento_nac" value="<?php echo $row_Recordset1['Departamento_nac']; ?>"  size="32" style="text-transform:uppercase" onKeyUp="javascript:this.value=this.value.toUpperCase();" title="Departamento_nac"/></td>
    </tr>
    <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong> Municipio de nacimiento:</strong></div></td>
     <td><input type="text" name="Municipio_nac" id="Municipio_nac" value="<?php echo $row_Recordset1['Municipio_nac']; ?>"  size="32" style="text-transform:uppercase" onKeyUp="javascript:this.value=this.value.toUpperCase();" title="Municipio_nac"/></td>
    </tr>
    <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong> Departamento de residencia:</strong></div></td>
     <td><input type="text" name="Departamento_res" id="Departamento_res" value="<?php echo $row_Recordset1['Departamento_res']; ?>"  size="32" style="text-transform:uppercase" onKeyUp="javascript:this.value=this.value.toUpperCase();" title="Departamento_res"/></td>
    </tr>
    <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong> Municipio de residencia:</strong></div></td>
     <td><input type="text" name="Municipio_res" id="Municipio_res" value="<?php echo $row_Recordset1['Municipio_res']; ?>"  size="32" style="text-transform:uppercase" onKeyUp="javascript:this.value=this.value.toUpperCase();" title="Municipio_res"/></td>
    </tr>

      <tr valign="baseline">
       <td width="188" align="right" nowrap="nowrap"><div align="left"><strong>Area de residencia:</strong></div></td>
      <td width="208"><select name="Area_res" id="Area_res" value="<?php echo $row_Recordset1['Area_res'];?>" />
      <option <?php if($row_Recordset1['Area_res']=="Cabecera") echo "selected='selected'"; ?> value="Cabecera">Cabecera</option>
      <option <?php if($row_Recordset1['Area_res']=="Centro Poblado") echo "selected='selected'"; ?> value="Centro Poblado">Centro Poblado</option>
      <option <?php if($row_Recordset1['Area_res']=="Rural") echo "selected='selected'"; ?> value="Rural">Rural</option>
      </select>      </td>
         </tr>

     <tr valign="baseline">
       <td width="188" align="right" nowrap="nowrap"><div align="left"><strong>Barrio:</strong></div></td>
      <td width="208"><select name="Barrio" id="Barrio" value="<?php echo $row_Recordset1['Barrio'];?>" title="Barrio"/>
       <?php  
              $consulta= "SELECT * FROM barrios order by descripcion asc";
              $resultado = mysql_query($consulta) or die('La consulta fall&oacute;: ' . mysql_error());
               echo " <option value=\"".$row_Recordset1['Barrio']."\">".$row_Recordset1['Barrio']."</option>\n";
			  while($linea = mysql_fetch_array($resultado)){ 
		      echo " <option value=\"".$linea[1]."\">".$linea[1]."</option>\n";
              }
mysql_free_result($Recordset1);
			  ?> 
      </select>      
         </tr>

        <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong>Dirección:</strong></div></td>
     <td><input type="text" name="Direccion" id="Direccion" value="<?php echo $row_Recordset1['Direccion']; ?>"  size="32" style="text-transform:uppercase" onKeyUp="javascript:this.value=this.value.toUpperCase();" title="Direccion"/></td>
    </tr>
           <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong>Telefono:</strong></div></td>
     <td><input type="text" name="Telefono" id="Telefono" value="<?php echo $row_Recordset1['Telefono']; ?>"  size="32" style="text-transform:uppercase" onKeyUp="javascript:this.value=this.value.toUpperCase();" title="Telefono"/></td>
    </tr>
       <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong>Celular:</strong></div></td>
     <td><input type="text" name="Celular" id="Celular" value="<?php echo $row_Recordset1['Celular']; ?>"  size="32" style="text-transform:uppercase" onKeyUp="javascript:this.value=this.value.toUpperCase();" title="Celular"/></td>
    </tr>
           <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong>Telefono 2:</strong></div></td>
     <td><input type="text" name="Telefono2" id="Telefono2" value="<?php echo $row_Recordset1['Telefono2']; ?>"  size="32" style="text-transform:uppercase" onKeyUp="javascript:this.value=this.value.toUpperCase();" title="Telefono2"/></td>
    </tr>

      <tr valign="baseline">
       <td width="188" align="right" nowrap="nowrap"><div align="left"><strong>Condición de desplazamiento:</strong></div></td>
      <td width="208"><select name="Con_desplaz" id="Con_desplaz" value="<?php echo $row_Recordset1['Con_desplaz'];?>" />
      <option <?php if($row_Recordset1['Con_desplaz']=="Si") echo "selected='selected'"; ?> value="Si">Si</option>
      <option <?php if($row_Recordset1['Con_desplaz']=="No") echo "selected='selected'"; ?> value="No">No</option>
      </select>      </td>
         </tr>

 
      <tr valign="baseline">
       <td width="188" align="right" nowrap="nowrap"><div align="left"><strong>Condición de discapacidad:</strong></div></td>
      <td width="208"><select name="Con_discap" id="Con_discap" value="<?php echo $row_Recordset1['Con_discap'];?>" />
      <option <?php if($row_Recordset1['Con_discap']=="Si") echo "selected='selected'"; ?> value="Si">Si</option>
      <option <?php if($row_Recordset1['Con_discap']=="No") echo "selected='selected'"; ?> value="No">No</option>
      </select>      </td>
         </tr>

      <tr valign="baseline">
       <td width="188" align="right" nowrap="nowrap"><div align="left"><strong>Estudia:</strong></div></td>
      <td width="208"><select name="Estudia" id="Estudia" value="<?php echo $row_Recordset1['Estudia'];?>" />
      <option <?php if($row_Recordset1['Estudia']=="Si") echo "selected='selected'"; ?> value="Si">Si</option>
      <option <?php if($row_Recordset1['Estudia']=="No") echo "selected='selected'"; ?> value="No">No</option>
      <option <?php if($row_Recordset1['Estudia']=="") echo "selected='selected'"; ?> value=""></option>
      </select>      </td>
         </tr>

  
       <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong>Escolaridad:</strong></div></td>
     <td><input type="text" name="Escolaridad" id="Escolaridad" value="<?php echo $row_Recordset1['Escolaridad']; ?>"  size="32" style="text-transform:uppercase" onKeyUp="javascript:this.value=this.value.toUpperCase();" title="Escolaridad"/></td>
    </tr>

       <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong>Correo:</strong></div></td>
     <td><input type="text" name="Correo" id="Correo" value="<?php echo $row_Recordset1['Correo']; ?>"  size="32" style="text-transform:uppercase" onKeyUp="javascript:this.value=this.value.toUpperCase();" title="Correo"/></td>
    </tr>

<tr valign="baseline">
       <td width="188" align="right" nowrap="nowrap"><div align="left"><strong>Biológico aplicado?:</strong></div></td>
      <td width="208"><select name="Biologico" id="Biologico" value="<?php echo $row_Recordset1['Biologico'];?>" />
      <option <?php if($row_Recordset1['Biologico']=="PFIZER") echo "selected='selected'"; ?> value="PFIZER">PFIZER</option>
      <option <?php if($row_Recordset1['Biologico']=="SINOVAC") echo "selected='selected'"; ?> value="SINOVAC">SINOVAC</option>
      <option <?php if($row_Recordset1['Biologico']=="ASTRAZENECA") echo "selected='selected'"; ?> value="ASTRAZENECA">ASTRAZENECA</option>
      <option <?php if($row_Recordset1['Biologico']=="MODERNA") echo "selected='selected'"; ?> value="MODERNA">MODERNA</option>
      <option <?php if($row_Recordset1['Biologico']=="JANSSEN") echo "selected='selected'"; ?> value="JANSSEN">JANSSEN</option>
      <option <?php if($row_Recordset1['Biologico']=="INFLUENZA") echo "selected='selected'"; ?> value="INFLUENZA">INFLUENZA</option>
      </select>      </td>
         </tr>

<tr valign="baseline">
       <td width="188" align="right" nowrap="nowrap"><div align="left"><strong>Dosis aplicada?:</strong></div></td>
      <td width="208"><select name="Dosis" id="Dosis" value="<?php echo $row_Recordset1['Dosis'];?>" />
      <option <?php if($row_Recordset1['Dosis']=="PRIMERA") echo "selected='selected'"; ?> value="PRIMERA">PRIMERA</option>
      <option <?php if($row_Recordset1['Dosis']=="SEGUNDA") echo "selected='selected'"; ?> value="SEGUNDA">SEGUNDA</option>
      <option <?php if($row_Recordset1['Dosis']=="UNICA") echo "selected='selected'"; ?> value="UNICA">UNICA</option>
      <option <?php if($row_Recordset1['Dosis']=="REFUERZO") echo "selected='selected'"; ?> value="REFUERZO">REFUERZO</option>
      </select>      </td>
         </tr>

      <tr valign="baseline">
       <td width="188" align="right" nowrap="nowrap"><div align="left"><strong>Asistió?:</strong></div></td>
      <td width="208"><select name="Asistio" id="Asistio" value="<?php echo $row_Recordset1['Asistio'];?>" />
      <option <?php if($row_Recordset1['Asistio']=="Si") echo "selected='selected'"; ?> value="Si">Si</option>
      <option <?php if($row_Recordset1['Asistio']=="No") echo "selected='selected'"; ?> value="No">No</option>
      </select>      </td>
         </tr>


       <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong>Observación:</strong></div></td>
     <td><input type="text" name="Observacion" id="Observacion" value="<?php echo $row_Recordset1['Observacion']; ?>"  size="32" style="text-transform:uppercase" onKeyUp="javascript:this.value=this.value.toUpperCase();" title="Observacion"/></td>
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

// include "Actualiza_usuarios_vacunacion2.php";
	}  // cierra if ($cantReg > 0)
	else
	{
	// INGRESO
   include "Ingreso_usuario_vacunacion.php";
	}
	//include "Actualiza_usuarios_vacunacion2.php";
?>
</body>
</html>
