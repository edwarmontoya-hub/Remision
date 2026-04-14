<!-- <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" /> -->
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
	function ok()
	{
	//	if (Fedad() < 9 || Fedad() > 19)
	//	{
	//		
	//		alert('Edad incorrecta');
	//	document.getElementById('Fecha_aplicacion').focus();
	//		return false;
	//	}
		if (document.getElementById('Tipo_id').value == "")
		{
			alerta(document.getElementById('Tipo_id'));
					return false;
		}
		if (document.getElementById('Identificacion').value == "")
		{
			alerta(document.getElementById('Identificacion'));
						return false;
		}
		if (document.getElementById('Primer_nombre').value == "")
		{
			alerta(document.getElementById('Primer_nombre'));
						return false;
		}
		if (document.getElementById('Primer_apellido').value == "")
		{
			alerta(document.getElementById('Primer_apellido'));
						return false;
		}
		if (document.getElementById('Sexo').value == "")
		{
			alerta(document.getElementById('Sexo'));
						return false;
		}
		if (document.getElementById('Fecha_nacimiento').value == "")
		{
			alerta(document.getElementById('Fecha_nacimiento'));
						return false;
		}
		if (document.getElementById('Fecha_nacimiento').value == "0000-00-00")
		{
			alerta(document.getElementById('Fecha_nacimiento'));
						return false;
		}
		if (document.getElementById('Regimen').value == "")
		{
			alerta(document.getElementById('Regimen'));
						return false;
		}
		if (document.getElementById('E_Aseguradora').value == "" && document.getElementById('E_Aseguradora').value == "")
		{
			alerta(document.getElementById('E_Aseguradora'));
						return false;
		}
		if (document.getElementById('Etnia').value == "")
		{
			alerta(document.getElementById('Etnia'));
						return false;
		}
		if (document.getElementById('Direccion').value == "")
		{
			alerta(document.getElementById('Direccion'));
						return false;
		}
		if (document.getElementById('Telefono').value == "" && document.getElementById('Telefono').value == "")
		{
			alerta(document.getElementById('Telefono'));
						return false;
		}
		if (document.getElementById('Celular').value == "" && document.getElementById('Celular').value == "")
		{
			alerta(document.getElementById('Celular'));
						return false;
		}
		if (document.getElementById('Barrio').value == "" && document.getElementById('Barrio').value == "")
		{
			alerta(document.getElementById('Barrio'));
						return false;
		}
		if (document.getElementById('Correo').value == "" && document.getElementById('Correo').value == "")
		{
			alerta(document.getElementById('Correo'));
						return false;
		}
		if (document.getElementById('Biologico').value == "" && document.getElementById('Biologico').value == "")
		{
			alerta(document.getElementById('Biologico'));
						return false;
		}
		if (document.getElementById('Dosis').value == "" && document.getElementById('Dosis').value == "")
		{
			alerta(document.getElementById('Dosis'));
						return false;
		}
		if (document.getElementById('Asistio').value == "" && document.getElementById('Asistio').value == "")
		{
			alerta(document.getElementById('Asistio'));
						return false;
		}
	//	if (document.getElementById('Apellido1').value == "")
	//	{
	//	alerta(document.getElementById('Apellido1'));
	//				return false;
	//	}
	//	if (document.getElementById('Nombre1').value == "")
	//	{
	//		alerta(document.getElementById('Nombre1'));
	//					return false;
	//	}
	//	if (document.getElementById('Municipio_residencia').value == "")
	//	{
	//		alerta(document.getElementById('Municipio_residencia'));
	//					return false;
	//	}
	//	if (document.getElementById('provincia').value == "")
	//	{
	//		alerta(document.getElementById('provincia'));
	//					return false;
	//	}
	//	if (document.getElementById('municipio').value == "")
	//	{
	//		alerta(document.getElementById('municipio'));
	//					return false;
	//	}
	//  if (document.getElementById('Direccion').value == "")
	//	{
	//		alerta(document.getElementById('Direccion'));
	//					return false;
	//	}
	//	if (document.getElementById('Telefono').value == "")
	//	{
	//		alerta(document.getElementById('Telefono'));
	//					return false;
	//	}
	//	if (document.getElementById('Dosis').value == "")
	//	{
	//		alerta(document.getElementById('Dosis'));
	//					return false;
	//	}
	//	if (document.getElementById('Fecha_aplicacion').value == "")
	//	{
	//		alerta(document.getElementById('Fecha_aplicacion'));
	//					return false;
	//	}
		document.form1.submit();
	}
	//function Fedad(){
	//	fecha = new Date(document.getElementById('Fecha_nacimiento').value);
	//	hoy = new Date(document.getElementById('Fecha_aplicacion').value);
	//	ed = parseInt((hoy -fecha)/365/24/60/60/1000);
	//	if (isNaN(ed)) return null; else return ed;
	//}
//	funcion validar_identificacion()
//	{
//		$Identificacion = $_POST["Identificacion"]; 
//		$nuevo_usuario=mysql_query("select Identificacion from tbl_usuario_vacunacion where Identificacion='$Identificacion'"); 
//		if(mysql_num_rows($nuevo_usuario)>0) 
//		{ 
//		ALERT (' existe duplicidad'); 
//		} 
//	}
</script>
</head>
<?php
//session_start();
require_once('Connections/remision.php');
mysql_select_db($database_remision, $remision);
$editFormAction = $_SERVER['PHP_SELF'];
 $editFormAction = "Ingreso_exitoso_usuario_vacunacion.php";
if (isset($_SERVER['QUERY_STRING'])) {
  $editFormAction .= "?" . htmlentities($_SERVER['QUERY_STRING']);
}
//$query_Recordset1 = "SELECT * FROM tbl_usuario_vacunacion";

$query_Recordset1 ="SELECT * FROM tbl_usuario_vacunacion WHERE Identificacion='".$_POST["Identificacion"]."'";
$Recordset1 = mysql_query($query_Recordset1, $remision) or die(mysql_error());
$row_Recordset1 = mysql_fetch_assoc($Recordset1);
$totalRows_Recordset1 = mysql_num_rows($Recordset1);
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>INGRESO DE USUARIOS</title>
</head>
<body>
<p>&nbsp;</p>
<form action="<?php echo $editFormAction; ?>" method="post" name="form1" id="form1">
   <P>
  <div align="center"><strong>INGRESO DE USUARIOS PARA COVID 19</strong></div>
 
  <table align="center">
   
    <tr valign="baseline">
       <td width="188" align="right" nowrap="nowrap"><div align="left"><strong>Tipo identificaci&oacute;n:</strong></div></td>
      <td width="208"><select name="Tipo_id" title="TIPO DE IDENTIFICACIÓN" id="Tipo_id" value="<?php echo $row_Recordset1['Tipo_id'];?>" />
 <option <?php if($row_Recordset1['Tipo_id']=="") echo "selected='selected'"; ?> value=""></option>
      <option <?php if($row_Recordset1['Tipo_id']=="DE") echo "selected='selected'"; ?> value="DE">Documento Extranjero</option>
      <option <?php if($row_Recordset1['Tipo_id']=="NV") echo "selected='selected'"; ?> value="NV">Nacido Vivo</option>
      <option <?php if($row_Recordset1['Tipo_id']=="RC") echo "selected='selected'"; ?> value="RC">Registro civil</option>
      <option <?php if($row_Recordset1['Tipo_id']=="TI") echo "selected='selected'"; ?> value="TI">Tarjeta de identidad</option>
      <option <?php if($row_Recordset1['Tipo_id']=="CC") echo "selected='selected'"; ?> value="CC">Cedula de ciudadan&iacute;a</option>
       <option <?php if($row_Recordset1['Tipo_id']=="CE") echo "selected='selected'"; ?> value="CE">Cedula de extranjeria</option>
       <option <?php if($row_Recordset1['Tipo_id']=="PA") echo "selected='selected'"; ?> value="PA">Pasaporte</option>
       <option <?php if($row_Recordset1['Tipo_id']=="PE") echo "selected='selected'"; ?> value="PE">Permiso especial de permanencia</option>
      </select>      </td>
         </tr>
        <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong>N&uacute;mero identificaci&oacute;n:</strong></div></td>
       <td><input type="text" name="Identificacion" id="Identificacion" value="<?php if ($row_Recordset1['Identificacion'] == "") echo $_POST["Identificacion"]; else echo $_POST["Identificacion"]; ?>" size="32" title="NÚMERO DE IDENTIFICACIÓN"/>
        <span class="Estilo1">*</span></td>
    </tr>
       <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong>Fecha de nacimiento:</strong></div></td>
     <td><input type="date" id="Fecha_nacimiento" name="Fecha_nacimiento" value="" onBlur="Fedad(); document.getElementById('Edad').value = Fedad(); " size="32" title="FECHA DE NACIMIENTO"/> 
<!--		<input type="date" id="Fecha_nacimiento" name="Fecha_nacimiento" value="" size="32" title="FECHA DE NACIMIENTO"/>-->
        <span class="Estilo1">*</span></td>
    </tr>
      <tr valign="baseline">
       <td width="188" align="right" nowrap="nowrap"><div align="left"><strong>Sexo:</strong></div></td>
      <td width="208"><select name="Sexo" id="Sexo" title="SEXO">
      <option value="M">Masculino</option>
      <option value="F">Femenino</option>
      <option value="" selected> </option>                      
      </select>
        <span class="Estilo1">*</span></td>
    </tr> 
       <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong>Primer nombre:</strong></div></td>
     <!-- <td><input type="text" name="Primer_nombre" id="Primer_nombre" value="" size="32" style="text-transform:uppercase" onKeyUp="javascript:this.value=this.value.toUpperCase();" title="PRIMER NOMBRE"/>  -->
     <td><input type="text" name="Primer_nombre" id="Primer_nombre" value="" "size="32" title="PRIMER NOMBRE"/>
        <span class="Estilo1">*</span></td>
    </tr>
    <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong>Segundo nombre:</strong></div></td> 
     <!-- <td><input type="text" name="Segundo_nombre" id="Segundo_nombre" value="" size="32" style="text-transform:uppercase" onKeyUp="javascript:this.value=this.value.toUpperCase();" title="SEGUNDO NOMBRE"/></td> -->
	  <td><input type="text" name="Segundo_nombre" id="Segundo_nombre" value="" size="32" title="SEGUNDO NOMBRE"/></td>
    </tr>
    <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong>Primer apellido:</strong></div></td>
<!--      <td><input type="text" name="Primer_apellido" id="Primer_apellido" value="" size="32" style="text-transform:uppercase" onKeyUp="javascript:this.value=this.value.toUpperCase();" title="PRIMER APELLIDO" /> -->
            <td><input type="text" name="Primer_apellido" id="Primer_apellido" value="" size="32" title="PRIMER APELLIDO" /> 
        <span class="Estilo1">*</span></td>
    </tr>
    <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong>Segundo apellido:</strong></div></td>
<!--      <td><input type="text" name="Segundo_apellido" id="Segundo_apellido" value="" size="32" style="text-transform:uppercase" onKeyUp="javascript:this.value=this.value.toUpperCase();" title="SEGUNDO APELLIDO"/></td> -->
            <td><input type="text" name="Segundo_apellido" id="Segundo_apellido" value="" size="32" title="SEGUNDO APELLIDO"/></td>
    </tr>
      <tr valign="baseline">
       <td width="188" align="right" nowrap="nowrap"><div align="left"><strong>Régimen:</strong></div></td>
      <td width="208"><select name="Regimen" id="Regimen" title="REGIMEN">
      <option value="Contributivo">Contributivo</option>
      <option value="Especial">Especial</option>
      <option value="Excepcion">Excepcion</option>
      <option value="No asegurado">No asegurado</option>
      <option value="Subsidiado">Subsidiado</option>
      <option value="" selected> </option>                      
      </select>
        <span class="Estilo1">*</span></td>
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
      <td width="208"><select name="Etnia" id="Etnia" title="ETNIA">
       <option <?php if($row_Recordset1['Etnia']=="Indígena") echo "selected='selected'"; ?> value="Indígena">Indígena</option>
      <option <?php if($row_Recordset1['Etnia']=="Gitano") echo "selected='selected'"; ?> value="Gitano">Gitano</option>
      <option <?php if($row_Recordset1['Etnia']=="Raizal") echo "selected='selected'"; ?> value="Raizal">Raizal</option>
      <option <?php if($row_Recordset1['Etnia']=="Palenquero") echo "selected='selected'"; ?> value="Palenquero">Palenquero</option>
       <option <?php if($row_Recordset1['Etnia']=="Negro") echo "selected='selected'"; ?> value="Negro">Negro, Mulato o Afrocolombiano</option>
       <option <?php if($row_Recordset1['Etnia']=="Sin") echo "selected='selected'"; ?> value="Sin">Sin pertenencia étnica</option>
      <option value="" selected> </option>                      
		</select> 
    	    <span class="Estilo1">*</span> </td>    
	   </tr>

         <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong>Departamento de nacimiento:</strong></div></td>
      <td><input type="text" name="Departamento_nac" id="Departamento_nac" value="" size="32" title="DEPARTAMENTO DE NACIMIENTO"> </td>
          </tr>
         <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong>Municipio de nacimiento:</strong></div></td>
      <td><input type="text" name="Municipio_nac" id="Municipio_nac" value="" size="32" title="MUNICIPIO DE NACIMIENTO"> </td>
          </tr>
         <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong>Departamento de residencia:</strong></div></td>
      <td><input type="text" name="Departamento_res" id="Departamento_res" value="" size="32" title="DEPARTAMENTO DE RESIDENCIA"> </td>
          </tr>
         <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong>Municipio de residencia:</strong></div></td>
      <td><input type="text" name="Municipio_res" id="Municipio_res" value="" size="32" title="MUNICIPIO DE RESIDENCIA"> </td>
          </tr>

      <tr valign="baseline">
       <td width="188" align="right" nowrap="nowrap"><div align="left"><strong>Area de residencia:</strong></div></td>
      <td width="208"><select name="Area_res" id="Area_res" title="AREA DE RESIDENCIA">
       <option <?php if($row_Recordset1['Area_res']=="Cabecera") echo "selected='selected'"; ?> value="Cabecera">Cabecera</option>
      <option <?php if($row_Recordset1['Area_res']=="Centro Poblado") echo "selected='selected'"; ?> value="Centro Poblado">Centro Poblado</option>
      <option <?php if($row_Recordset1['Area_res']=="Rural") echo "selected='selected'"; ?> value="Rural">Rural</option>
      <option value="" selected> </option>                      
		</select> 

	   </tr>


      <tr valign="baseline">
        <td nowrap="nowrap" align="right"><div align="left"><strong>Barrio:</strong></div></td>
      <td><select input type="text" name="Barrio" id="Barrio" value="" title="Barrio"> 
      <?php  
              $consulta= "SELECT * FROM barrios order by descripcion asc";
              $resultado = mysql_query($consulta) or die('La consulta fall&oacute;: ' . mysql_error());
              while($linea = mysql_fetch_array($resultado)){ 
		      echo " <option value=\"".$linea[1]."\">".$linea[1]."</option>\n";
              } 
			  ?> 
      </select> 
        <span class="Estilo1">*</span>   </td>   
  </tr>

        <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong>Direcci&oacute;n:</strong></div></td>
      <td><input type="text" name="Direccion" id="Direccion" value="" size="32" style="text-transform:uppercase" onKeyUp="javascript:this.value=this.value.toUpperCase();" title="DIRECCI?N"/> 
        <span class="Estilo1">*</span></td>
    </tr>
    <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong>Tel&eacute;fono:</strong></div></td>
      <td><input type="text" name="Telefono"  id="Telefono" value="" size="32" title="TEL?FONO"/> 
      <span class="Estilo1">*</span></td>
    </tr>
       <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong>Celular:</strong></div></td>
      <td><input type="text" name="Celular"  id="Celular" value="" size="32" title="CELULAR"/>
      <span class="Estilo1">*</span></td>
    </tr>
         <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong>Teléfono 2:</strong></div></td>
      <td><input type="text" name="Telefono2" id="Telefono2" value="" size="32" title="TELEFONO 2"> </td>
          </tr>

      <tr valign="baseline">
       <td width="188" align="right" nowrap="nowrap"><div align="left"><strong>Condición de desplazamiento:</strong></div></td>
      <td width="208"><select name="Con_desplaz" id="Con_desplaz" title="CONDICION DE DESPLAZAMIENTO">
       <option <?php if($row_Recordset1['Con_desplaz']=="Si") echo "selected='selected'"; ?> value="Si">Si</option>
      <option <?php if($row_Recordset1['Con_desplaz']=="No") echo "selected='selected'"; ?> value="No">No</option>
      <option value="" selected> </option>                      
		</select> 
	   </tr>

      <tr valign="baseline">
       <td width="188" align="right" nowrap="nowrap"><div align="left"><strong>Condición de discapacidad:</strong></div></td>
      <td width="208"><select name="Con_discap" id="Con_discap" title="CONDICION DE DISCAPACIDAD">
       <option <?php if($row_Recordset1['Con_discap']=="Si") echo "selected='selected'"; ?> value="Si">Si</option>
      <option <?php if($row_Recordset1['Con_discap']=="No") echo "selected='selected'"; ?> value="No">No</option>
      <option value="" selected> </option>                      
		</select> 
	   </tr>

      <tr valign="baseline">
       <td width="188" align="right" nowrap="nowrap"><div align="left"><strong>Estudia:</strong></div></td>
      <td width="208"><select name="Estudia" id="Estudia" title="ESTUDIA">
       <option <?php if($row_Recordset1['Estudia']=="Si") echo "selected='selected'"; ?> value="Si">Si</option>
      <option <?php if($row_Recordset1['Estudia']=="No") echo "selected='selected'"; ?> value="No">No</option>
      <option value="" selected> </option>                      
		</select> 
	   </tr>


         <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong>Escolaridad:</strong></div></td>
      <td><input type="text" name="Escolaridad" id="Escolaridad" value="" size="32" title="ESCOLARIDAD"> </td>
          </tr>
         <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong>Correo:</strong></div></td>
      <td><input type="text" name="Correo" id="Correo" value="" size="32" title="CORREO">
      <span class="Estilo1">*</span></td>
          </tr>

      <tr valign="baseline">
       <td width="188" align="right" nowrap="nowrap"><div align="left"><strong>Biológico aplicado?:</strong></div></td>
      <td width="208"><select name="Biologico" id="Biologico" title="BIOLOGICO">
       <option <?php if($row_Recordset1['Biologico']=="PFIZER") echo "selected='selected'"; ?> value="PFIZER">PFIZER</option>
      <option <?php if($row_Recordset1['Biologico']=="SINOVAC") echo "selected='selected'"; ?> value="SINOVAC">SINOVAC</option>
      <option <?php if($row_Recordset1['Biologico']=="ASTRAZENECA") echo "selected='selected'"; ?> value="ASTRAZENECA">ASTRAZENECA</option>
      <option <?php if($row_Recordset1['Biologico']=="MODERNA") echo "selected='selected'"; ?> value="MODERNA">MODERNA</option>
      <option <?php if($row_Recordset1['Biologico']=="JANSSEN") echo "selected='selected'"; ?> value="JANSSEN">JANSSEN</option>
      <option <?php if($row_Recordset1['Biologico']=="INFLUENZA") echo "selected='selected'"; ?> value="INFLUENZA">INFLUENZA</option>
      <option value="" selected> </option>                      
		</select> 
	   </tr>

   <tr valign="baseline">
       <td width="188" align="right" nowrap="nowrap"><div align="left"><strong>Dosis aplicada?:</strong></div></td>
      <td width="208"><select name="Dosis" id="Dosis" title="DOSIS">
       <option <?php if($row_Recordset1['Dosis']=="PRIMERA") echo "selected='selected'"; ?> value="PRIMERA">PRIMERA</option>
      <option <?php if($row_Recordset1['Dosis']=="SEGUNDA") echo "selected='selected'"; ?> value="SEGUNDA">SEGUNDA</option>
      <option <?php if($row_Recordset1['Dosis']=="UNICA") echo "selected='selected'"; ?> value="UNICA">UNICA</option>
      <option <?php if($row_Recordset1['Dosis']=="REFUERZO") echo "selected='selected'"; ?> value="REFUERZO">REFUERZO</option>
        <option value="" selected> </option>                      
		</select> 
	   </tr>

      <tr valign="baseline">
       <td width="188" align="right" nowrap="nowrap"><div align="left"><strong>Asistió?:</strong></div></td>
      <td width="208"><select name="Asistio" id="Asistio" title="ASISTIO">
       <option <?php if($row_Recordset1['Asistio']=="Si") echo "selected='selected'"; ?> value="Si">Si</option>
      <option <?php if($row_Recordset1['Asistio']=="No") echo "selected='selected'"; ?> value="No">No</option>
      <option value="" selected> </option>                      
		</select> 
	   </tr>


         <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong>Observacion:</strong></div></td>
      <td><input type="text" name="Observacion" id="Observacion" value="" size="100" title="OBSERVACION"> </td>
          </tr>

       <tr valign="baseline">
      <td nowrap="nowrap" align="right">&nbsp;</td>
    <td><input type="button" value="Ingreso de registro" onClick="ok()" />    </tr>
  </table>
  <input type="hidden" name="MM_insert" value="form1" />
</form>
  <p><a href="Principal.php">principal</a></p>
</body>
</html>
<?php
mysql_free_result($Recordset1);
?>
