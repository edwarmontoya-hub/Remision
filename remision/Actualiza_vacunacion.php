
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

require_once('Connections/agenda.php');

mysql_select_db($database_agenda, $agenda);
$editFormAction = "Actualiza_vacunacion_2.php"; // $_SERVER['PHP_SELF'];
//$editFormAction = "actualizacion_exitosa_vacunacion.php";


$query_Recordset1 = "SELECT * FROM vacunacion WHERE id='".$_POST["recordID"]."'";
$Recordset1 = mysql_query($query_Recordset1, $agenda) or die(mysql_error());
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
      <td nowrap="nowrap" align="right"><div align="left"><strong>Código:</strong></div></td>
      <td><input type="text" name="Codigo" readOnly="readOnly" id="Codigo" value="<?php echo $row_Recordset1['id']; ?>" readOnly="readOnly" size="32" style="text-transform:uppercase" onKeyUp="javascript:this.value=this.value.toUpperCase();" title="Id"/>
   </tr>
  
   <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong>Tipo Identificación:</strong></div></td>
      <td><input type="text" name="Tipo_identificacion" readOnly="readOnly" id="Tipo_identificacion" value="<?php echo $row_Recordset1['Tipo_identificacion']; ?>" readOnly="readOnly" size="32" style="text-transform:uppercase" onKeyUp="javascript:this.value=this.value.toUpperCase();" title="Tipo Identificacion"/>
   </tr>
  
   <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong>Identificación:</strong></div></td>
      <td><input type="text" name="Identificacion" id="Identificacion" value="<?php echo $row_Recordset1['Identificacion']; ?>" readOnly="readOnly" size="32" style="text-transform:uppercase" onKeyUp="javascript:this.value=this.value.toUpperCase();" title="Identificacion"/>
   </tr>
  
   <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong>Municipio Nacimiento:</strong></div></td>
      <td><input type="text" name="Municipio_nacimiento" id="Municipio_nacimiento" value="<?php echo $row_Recordset1['Municipio_nacimiento']; ?>" readOnly="readOnly" size="32" style="text-transform:uppercase" onKeyUp="javascript:this.value=this.value.toUpperCase();" title="Municipio Nacimiento"/>
   </tr>
  
   <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong>Institución atención del parto:</strong></div></td>
      <td><input type="text" name="Institucion_parto" id="Institucion_parto" value="<?php echo $row_Recordset1['Institucion_parto'];?>" readOnly="readOnly" size="70" style="text-transform:uppercase" onKeyUp="javascript:this.value=this.value.toUpperCase();" title="Institucion atenci?n del parto"/>
   </tr>
  
    <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong>Fecha de nacimiento:</strong></div></td>
      <td><input type="date" id="Fecha_nacimiento" name="Fecha_nacimiento" value="<?php echo $row_Recordset1['Fecha_nacimiento'];?>"  readOnly="readOnly" size="32" title="Fecha de nacimiento"/> 
     </tr>
   
    <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong>Sexo:</strong></div></td>
      <td><input type="text" name="Sexo" id="Sexo" value="<?php echo $row_Recordset1['Sexo'];?>" readOnly="readOnly" size="32" style="text-transform:uppercase" onKeyUp="javascript:this.value=this.value.toUpperCase();" title="Sexo"/>
    </tr>
     
      <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong>Primer Nombre:</strong></div></td>
      <td><input type="text" name="Nombre1" id="Nombre1" value="<?php echo $row_Recordset1['Nombre1'];?>" readOnly="readOnly" size="32" style="text-transform:uppercase" onKeyUp="javascript:this.value=this.value.toUpperCase();" title="Nombre1"/>
     </tr>
     
     <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong>segundo Nombre:</strong></div></td>
      <td><input type="text" name="Nombre2" id="Nombre2" value="<?php echo $row_Recordset1['Nombre2'];?>" readOnly="readOnly" size="32" style="text-transform:uppercase" onKeyUp="javascript:this.value=this.value.toUpperCase();" title="Nombre2"/>
     </tr>
   
    <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong>Primer apellido:</strong></div></td>
      <td><input type="text" name="Apellido1" id="Apellido1" value="<?php echo $row_Recordset1['Apellido1'];?>" readOnly="readOnly" size="32" style="text-transform:uppercase" onKeyUp="javascript:this.value=this.value.toUpperCase();" title="Apellido1"/>
     </tr>

    <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong>Segundo apellido:</strong></div></td>
      <td><input type="text" name="Apellido2" id="Apellido2" value="<?php echo $row_Recordset1['Apellido2'];?>" readOnly="readOnly" size="32" style="text-transform:uppercase" onKeyUp="javascript:this.value=this.value.toUpperCase();" title="Apellido2"/>
     </tr>
   
   
    <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong>Régimen:</strong></div></td>
     <td><input type="text" name="Regimen" id="Regimen" value="<?php echo $row_Recordset1['Regimen'];?>" readOnly="readOnly" size="32" style="text-transform:uppercase" onKeyUp="javascript:this.value=this.value.toUpperCase();" title="Regimen"/>
    </tr>
     
     
      <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong>Aseguradora:</strong></div></td>
    <td><input type="text" name="Aseguradora" id="Aseguradora" value="<?php echo $row_Recordset1['Aseguradora'];?>" readOnly="readOnly" size="32" style="text-transform:uppercase" onKeyUp="javascript:this.value=this.value.toUpperCase();" title="Aseguradora"/>
     </tr>

     <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong>Área:</strong></div></td>
      <td><input type="text" name="Area" id="Area" value="<?php echo $row_Recordset1['Area'];?>" size="32" readOnly="readOnly" style="text-transform:uppercase" onKeyUp="javascript:this.value=this.value.toUpperCase();" title="Area"/>
     </tr>

 <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong>Barrio:</strong></div></td>
      <td><input type="text" name="Barrio" id="Barrio" value="<?php echo $row_Recordset1['Barrio'];?>" readOnly="readOnly" size="32" style="text-transform:uppercase" onKeyUp="javascript:this.value=this.value.toUpperCase();" title="Barrio"/>
     </tr>


 <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong>Dirección:</strong></div></td>
      <td><input type="text" name="Direccion" id="Direccion" value="<?php echo $row_Recordset1['Direccion'];?>" readOnly="readOnly" size="32" style="text-transform:uppercase" onKeyUp="javascript:this.value=this.value.toUpperCase();" title="Direccion"/>
     </tr>
     
 <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong>Teléfono:</strong></div></td>
      <td><input type="text" name="Telefono" id="Telefono" value="<?php echo $row_Recordset1['Telefono'];?>" readOnly="readOnly" size="32" style="text-transform:uppercase" onKeyUp="javascript:this.value=this.value.toUpperCase();" title="Telefono"/>
     </tr>
   
    </table>
  <P>  
  <div align="center"><strong>DATOS DE LA MADRE</strong></div>
  <table align="center">
   
   
   
   
   <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong>Tipo identificación de la madre:</strong></div></td>
      <td><input type="text" name="Tipo_id_madre" id="Tipo_id_madre" value="<?php echo $row_Recordset1['Tipo_id_madre'];?>" readOnly="readOnly" size="32" style="text-transform:uppercase" onKeyUp="javascript:this.value=this.value.toUpperCase();" title="Tipo_id_madre"/>
     </tr>
   
   <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong>Identificación de la madre:</strong></div></td>
     <td><input type="text" name="Identificacion_madre" id="Identificacion_madre" value="<?php echo $row_Recordset1['Identificacion_madre'];?>" readOnly="readOnly" size="32" style="text-transform:uppercase" onKeyUp="javascript:this.value=this.value.toUpperCase();" title="Identificacion_madre"/>
   </tr>
   
   
    <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong>Primer nombre de la madre:</strong></div></td>
     <td><input type="text" name="Nombre1_madre" id="Nombre1_madre" value="<?php echo $row_Recordset1['Nombre1_madre'];?>" readOnly="readOnly" size="32" style="text-transform:uppercase" onKeyUp="javascript:this.value=this.value.toUpperCase();" title="Nombre1_madre"/>
     </tr>
   
    <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong>Segundo nombre de la madre:</strong></div></td>
      <td><input type="text" name="Nombre2_madre" id="Nombre2_madre" value="<?php echo $row_Recordset1['Nombre2_madre'];?>" readOnly="readOnly" size="32" style="text-transform:uppercase" onKeyUp="javascript:this.value=this.value.toUpperCase();" title="Nombre2_madre"/>
    </tr>

    <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong>Primer apellido de la madre:</strong></div></td>
     <td><input type="text" name="Apellido1_madre" id="Apellido1_madre" value="<?php echo $row_Recordset1['Apellido1_madre'];?>" readOnly="readOnly" size="32" style="text-transform:uppercase" onKeyUp="javascript:this.value=this.value.toUpperCase();" title="Apellido1_madre"/>
     </tr>
   
   <tr valign="baseline">
     <td nowrap="nowrap" align="right"><div align="left"><strong>Segundo apellido de la madre:</strong></div></td>
     <td><input type="text" name="Apellido2_madre" id="Apellido2_madre" value="<?php echo $row_Recordset1['Apellido2_madre'];?>" readOnly="readOnly" size="32" style="text-transform:uppercase" onKeyUp="javascript:this.value=this.value.toUpperCase();" title="Apellido2_madre"/>
   </tr>
      </table>
       <P>  
  <div align="center"><strong>VACUNACIÓN</strong></div>
  <table align="center">
      
      
     <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong>Mes de nacimiento:</strong></div></td>
      <td><input type="text" name="Mes_nacimiento" id="Mes_nacimiento" value="<?php echo $row_Recordset1['Mes_nacimiento'];?>" readOnly="readOnly" size="32" style="text-transform:uppercase" onKeyUp="javascript:this.value=this.value.toUpperCase();" title="Mes_nacimiento"/>
     </tr>
     
     
     <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong>POLIO 1:</strong></div></td>
      <td><input type="date" id="POLIO_1" name="POLIO_1" value="<?php echo $row_Recordset1['POLIO_1'];?>" size="32" title="POLIO_1"/> 
     </tr>
     
     <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong>PENTA 1:</strong></div></td>
      <td><input type="date" id="PENTA_1" name="PENTA_1" value="<?php echo $row_Recordset1['PENTA_1'];?>" size="32" title="PENTA_1"/> 
     </tr>
     
     <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong>ROTA 1:</strong></div></td>
      <td><input type="date" id="ROTA_1" name="ROTA_1" value="<?php echo $row_Recordset1['ROTA_1'];?>" size="32" title="ROTA_1"/> 
     </tr>
     
           
      <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong>NEUM 1:</strong></div></td>
      <td><input type="date" id="NEUM_1" name="NEUM_1" value="<?php echo $row_Recordset1['NEUM_1'];?>" size="32" title="NEUM_1"/> 
     </tr>
     
   <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong>Novedad vacunación de los 2 meses:</strong></div></td>
     <td>
     <select name="NOVEDAD_2meses" id="NOVEDAD_2meses" value="<?php echo $row_Recordset1['NOVEDAD_2meses'];?>"/>
      <option <?php if($row_Recordset1['NOVEDAD_2meses']=="Cambio de Datos Personales") echo "selected='selected'"; ?> value="Cambio de Datos Personales">Cambio de Datos Personales</option>
      <option <?php if($row_Recordset1['NOVEDAD_2meses']=="Cambio de EPS") echo "selected='selected'"; ?>value="Cambio de EPS">Cambio de EPS</option>
      <option <?php if($row_Recordset1['NOVEDAD_2meses']=="Duplicidad de Usuario") echo "selected='selected'"; ?>value="Duplicidad de Usuario">Duplicidad de Usuario</option> 
      <option <?php if($row_Recordset1['NOVEDAD_2meses']=="Esquema Atrasado") echo "selected='selected'"; ?>value="Esquema Atrasado">Esquema Atrasado</option>
      <option <?php if($row_Recordset1['NOVEDAD_2meses']=="Esquema Completo ADECUADO PARA LA EDAD") echo "selected='selected'"; ?>value="Esquema Completo ADECUADO PARA LA EDAD">Esquema Completo ADECUADO PARA LA EDAD</option>
      <option <?php if($row_Recordset1['NOVEDAD_2meses']=="Esquema completo NO ADECUADO PARA LA EDAD") echo "selected='selected'"; ?>value="Esquema completo NO ADECUADO PARA LA EDAD">Esquema completo NO ADECUADO PARA LA EDAD</option>  
      <option <?php if($row_Recordset1['NOVEDAD_2meses']=="Fallecido") echo "selected='selected'"; ?>value="Fallecido">Fallecido</option>  
      <option <?php if($row_Recordset1['NOVEDAD_2meses']=="No aplica vacunación por tratamiento medico") echo "selected='selected'"; ?>value="No aplica vacunación por tratamiento medico">No aplica vacunación por tratamiento medico</option>  
      <option <?php if($row_Recordset1['NOVEDAD_2meses']=="No le interesa las vacunas del PAI") echo "selected='selected'"; ?>value="No le interesa las vacunas del PAI">No le interesa las vacunas del PAI</option>  
      <option <?php if($row_Recordset1['NOVEDAD_2meses']=="No quiere suministrar datos") echo "selected='selected'"; ?>value="No quiere suministrar datos">No quiere suministrar datos</option>  
      <option <?php if($row_Recordset1['NOVEDAD_2meses']=="No vive en este domicilio") echo "selected='selected'"; ?>value="No vive en este domicilio">No vive en este domicilio</option>  
      <option <?php if($row_Recordset1['NOVEDAD_2meses']=="Recuperación de datos telefónicamente") echo "selected='selected'"; ?>value="Recuperación de datos telefónicamente">Recuperación de datos telefónicamente</option>  
      <option <?php if($row_Recordset1['NOVEDAD_2meses']=="Renuencia a la vacunación") echo "selected='selected'"; ?>value="Renuencia a la vacunación">Renuencia a la vacunación</option>  
      <option <?php if($row_Recordset1['NOVEDAD_2meses']=="Se cita para captura de datos desde el carnet") echo "selected='selected'"; ?>value="Se cita para captura de datos desde el carnet">Se cita para captura de datos desde el carnet</option>  
      <option <?php if($row_Recordset1['NOVEDAD_2meses']=="Se cita para vacunación") echo "selected='selected'"; ?>value="Se cita para vacunación">Se cita para vacunación</option>  
       <option <?php if($row_Recordset1['NOVEDAD_2meses']=="Se deja mensaje con un familiar o conocido") echo "selected='selected'"; ?>value="Se deja mensaje con un familiar o conocido">Se deja mensaje con un familiar o conocido</option>  
      <option <?php if($row_Recordset1['NOVEDAD_2meses']=="") echo "selected='selected'"; ?>value=""> </option>                      
      </select>
</td>
       </tr>
   
   
   
   
   
   
   <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong>POLIO 2:</strong></div></td>
      <td><input type="date" id="POLIO_2" name="POLIO_2" value="<?php echo $row_Recordset1['POLIO_2'];?>"  size="32" title="POLIO_2"/> 
     </tr>

   <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong>PENTA 2:</strong></div></td>
      <td><input type="date" id="PENTA_2" name="PENTA_2" value="<?php echo $row_Recordset1['PENTA_2'];?>"  size="32" title="PENTA_2"/> 
     </tr>
   
    <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong>ROTA 2:</strong></div></td>
      <td><input type="date" id="ROTA_2" name="ROTA_2" value="<?php echo $row_Recordset1['ROTA_2'];?>"  size="32" title="ROTA_2"/> 
     </tr>

    <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong>NEUM 2:</strong></div></td>
      <td><input type="date" id="NEUM_2" name="NEUM_2" value="<?php echo $row_Recordset1['NEUM_2'];?>"  size="32" title="NEUM_2"/> 
     </tr>

   <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong>Novedad vacunación de los 4 meses:</strong></div></td>
      <td>
      <select name="NOVEDAD_4meses" id="NOVEDAD_4meses" value="<?php echo $row_Recordset1['NOVEDAD_4meses'];?>"/>
       <option <?php if($row_Recordset1['NOVEDAD_4meses']=="Cambio de Datos Personales") echo "selected='selected'"; ?> value="Cambio de Datos Personales">Cambio de Datos Personales</option>
      <option <?php if($row_Recordset1['NOVEDAD_4meses']=="Cambio de EPS") echo "selected='selected'"; ?>value="Cambio de EPS">Cambio de EPS</option>
      <option <?php if($row_Recordset1['NOVEDAD_4meses']=="Duplicidad de Usuario") echo "selected='selected'"; ?>value="Duplicidad de Usuario">Duplicidad de Usuario</option> 
      <option <?php if($row_Recordset1['NOVEDAD_4meses']=="Esquema Atrasado") echo "selected='selected'"; ?>value="Esquema Atrasado">Esquema Atrasado</option>
      <option <?php if($row_Recordset1['NOVEDAD_4meses']=="Esquema Completo ADECUADO PARA LA EDAD") echo "selected='selected'"; ?>value="Esquema Completo ADECUADO PARA LA EDAD">Esquema Completo ADECUADO PARA LA EDAD</option>
      <option <?php if($row_Recordset1['NOVEDAD_4meses']=="Esquema completo NO ADECUADO PARA LA EDAD") echo "selected='selected'"; ?>value="Esquema completo NO ADECUADO PARA LA EDAD">Esquema completo NO ADECUADO PARA LA EDAD</option>  
      <option <?php if($row_Recordset1['NOVEDAD_4meses']=="Fallecido") echo "selected='selected'"; ?>value="Fallecido">Fallecido</option>  
      <option <?php if($row_Recordset1['NOVEDAD_4meses']=="No aplica vacunación por tratamiento medico") echo "selected='selected'"; ?>value="No aplica vacunación por tratamiento medico">No aplica vacunación por tratamiento medico</option>  
      <option <?php if($row_Recordset1['NOVEDAD_4meses']=="No le interesa las vacunas del PAI") echo "selected='selected'"; ?>value="No le interesa las vacunas del PAI">No le interesa las vacunas del PAI</option>  
      <option <?php if($row_Recordset1['NOVEDAD_4meses']=="No quiere suministrar datos") echo "selected='selected'"; ?>value="No quiere suministrar datos">No quiere suministrar datos</option>  
      <option <?php if($row_Recordset1['NOVEDAD_4meses']=="No vive en este domicilio") echo "selected='selected'"; ?>value="No vive en este domicilio">No vive en este domicilio</option>  
      <option <?php if($row_Recordset1['NOVEDAD_4meses']=="Recuperación de datos telefónicamente") echo "selected='selected'"; ?>value="Recuperación de datos telefónicamente">Recuperación de datos telefónicamente</option>  
      <option <?php if($row_Recordset1['NOVEDAD_4meses']=="Renuencia a la vacunación") echo "selected='selected'"; ?>value="Renuencia a la vacunación">Renuencia a la vacunación</option>  
      <option <?php if($row_Recordset1['NOVEDAD_4meses']=="Se cita para captura de datos desde el carnet") echo "selected='selected'"; ?>value="Se cita para captura de datos desde el carnet">Se cita para captura de datos desde el carnet</option>  
      <option <?php if($row_Recordset1['NOVEDAD_4meses']=="Se cita para vacunación") echo "selected='selected'"; ?>value="Se cita para vacunación">Se cita para vacunación</option>  
       <option <?php if($row_Recordset1['NOVEDAD_4meses']=="Se deja mensaje con un familiar o conocido") echo "selected='selected'"; ?>value="Se deja mensaje con un familiar o conocido">Se deja mensaje con un familiar o conocido</option>  
      <option <?php if($row_Recordset1['NOVEDAD_4meses']=="") echo "selected='selected'"; ?>value=""> </option>
      </select>
      </td>
       </tr>
    
	 <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong>POLIO 3:</strong></div></td>
      <td><input type="date" id="POLIO_3" name="POLIO_3" value="<?php echo $row_Recordset1['POLIO_3'];?>"  size="32" title="POLIO_3"/> 
     </tr>

	 <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong>PENTA 3:</strong></div></td>
      <td><input type="date" id="PENTA_3" name="PENTA_3" value="<?php echo $row_Recordset1['PENTA_3'];?>"  size="32" title="PENTA_3"/> 
     </tr>

	<tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong>Novedad vacunación de los 6 meses:</strong></div></td>
      <td><select name="NOVEDAD_6meses" id="NOVEDAD_6meses" value="<?php echo $row_Recordset1['NOVEDAD_6meses'];?>" />

      <option <?php if($row_Recordset1['NOVEDAD_6meses']=="Cambio de Datos Personales") echo "selected='selected'"; ?> value="Cambio de Datos Personales">Cambio de Datos Personales</option>
      <option <?php if($row_Recordset1['NOVEDAD_6meses']=="Cambio de EPS") echo "selected='selected'"; ?>value="Cambio de EPS">Cambio de EPS</option>
      <option <?php if($row_Recordset1['NOVEDAD_6meses']=="Duplicidad de Usuario") echo "selected='selected'"; ?>value="Duplicidad de Usuario">Duplicidad de Usuario</option> 
      <option <?php if($row_Recordset1['NOVEDAD_6meses']=="Esquema Atrasado") echo "selected='selected'"; ?>value="Esquema Atrasado">Esquema Atrasado</option>
      <option <?php if($row_Recordset1['NOVEDAD_6meses']=="Esquema Completo ADECUADO PARA LA EDAD") echo "selected='selected'"; ?>value="Esquema Completo ADECUADO PARA LA EDAD">Esquema Completo ADECUADO PARA LA EDAD</option>
      <option <?php if($row_Recordset1['NOVEDAD_6meses']=="Esquema completo NO ADECUADO PARA LA EDAD") echo "selected='selected'"; ?>value="Esquema completo NO ADECUADO PARA LA EDAD">Esquema completo NO ADECUADO PARA LA EDAD</option>  
      <option <?php if($row_Recordset1['NOVEDAD_6meses']=="Fallecido") echo "selected='selected'"; ?>value="Fallecido">Fallecido</option>  
      <option <?php if($row_Recordset1['NOVEDAD_6meses']=="No aplica vacunación por tratamiento medico") echo "selected='selected'"; ?>value="No aplica vacunación por tratamiento medico">No aplica vacunación por tratamiento medico</option>  
      <option <?php if($row_Recordset1['NOVEDAD_6meses']=="No le interesa las vacunas del PAI") echo "selected='selected'"; ?>value="No le interesa las vacunas del PAI">No le interesa las vacunas del PAI</option>  
      <option <?php if($row_Recordset1['NOVEDAD_6meses']=="No quiere suministrar datos") echo "selected='selected'"; ?>value="No quiere suministrar datos">No quiere suministrar datos</option>  
      <option <?php if($row_Recordset1['NOVEDAD_6meses']=="No vive en este domicilio") echo "selected='selected'"; ?>value="No vive en este domicilio">No vive en este domicilio</option>  
      <option <?php if($row_Recordset1['NOVEDAD_6meses']=="Recuperación de datos telefónicamente") echo "selected='selected'"; ?>value="Recuperación de datos telefónicamente">Recuperación de datos telefónicamente</option>  
      <option <?php if($row_Recordset1['NOVEDAD_6meses']=="Renuencia a la vacunación") echo "selected='selected'"; ?>value="Renuencia a la vacunación">Renuencia a la vacunación</option>  
      <option <?php if($row_Recordset1['NOVEDAD_6meses']=="Se cita para captura de datos desde el carnet") echo "selected='selected'"; ?>value="Se cita para captura de datos desde el carnet">Se cita para captura de datos desde el carnet</option>  
      <option <?php if($row_Recordset1['NOVEDAD_6meses']=="Se cita para vacunación") echo "selected='selected'"; ?>value="Se cita para vacunación">Se cita para vacunación</option>  
       <option <?php if($row_Recordset1['NOVEDAD_6meses']=="Se deja mensaje con un familiar o conocido") echo "selected='selected'"; ?>value="Se deja mensaje con un familiar o conocido">Se deja mensaje con un familiar o conocido</option>  
      <option <?php if($row_Recordset1['NOVEDAD_6meses']=="") echo "selected='selected'"; ?>value=""> </option>

      </select>
      </td>
       </tr>
   
   
   
	<tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong>SRP:</strong></div></td>
      <td><input type="date" id="SRP" name="SRP" value="<?php echo $row_Recordset1['SRP'];?>"  size="32" title="SRP"/> 
     </tr>

<tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong>HEPATITIS A:</strong></div></td>
      <td><input type="date" id="HEP_A" name="HEP_A" value="<?php echo $row_Recordset1['HEP_A'];?>"  size="32" title="HEP_A"/> 
     </tr>

<tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong>FIEBRE AMARILLA:</strong></div></td>
      <td><input type="date" id="FIEBRE_A" name="FIEBRE_A" value="<?php echo $row_Recordset1['FIEBRE_A'];?>"  size="32" title="FIEBRE_A"/> 
     </tr>

<tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong>NEUMO R1:</strong></div></td>
      <td><input type="date" id="NEUMO_R1" name="NEUMO_R1" value="<?php echo $row_Recordset1['NEUMO_R1'];?>"  size="32" title="NEUMO_R1"/> 
     </tr>
     
     <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong>INFLUENZA 1:</strong></div></td>
      <td><input type="date" id="INFLUENZA_1" name="INFLUENZA_1" value="<?php echo $row_Recordset1['INFLUENZA_1'];?>"  size="32" title="INFLUENZA_1"/> 
     </tr>

     <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong>INFLUENZA_2:</strong></div></td>
      <td><input type="date" id="INFLUENZA_2" name="INFLUENZA_2" value="<?php echo $row_Recordset1['INFLUENZA_2'];?>"  size="32" title="INFLUENZA_2"/> 
     </tr>


	<tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong>Novedad vacunación del año:</strong></div></td>
      <td><select name="NOVEDAD_AÑO" id="NOVEDAD_AÑO" value="<?php echo $row_Recordset1['NOVEDAD_AÑO'];?>" />
     
      <option <?php if($row_Recordset1['NOVEDAD_AÑO']=="Cambio de Datos Personales") echo "selected='selected'"; ?> value="Cambio de Datos Personales">Cambio de Datos Personales</option>
      <option <?php if($row_Recordset1['NOVEDAD_AÑO']=="Cambio de EPS") echo "selected='selected'"; ?>value="Cambio de EPS">Cambio de EPS</option>
      <option <?php if($row_Recordset1['NOVEDAD_AÑO']=="Duplicidad de Usuario") echo "selected='selected'"; ?>value="Duplicidad de Usuario">Duplicidad de Usuario</option> 
      <option <?php if($row_Recordset1['NOVEDAD_AÑO']=="Esquema Atrasado") echo "selected='selected'"; ?>value="Esquema Atrasado">Esquema Atrasado</option>
      <option <?php if($row_Recordset1['NOVEDAD_AÑO']=="Esquema Completo ADECUADO PARA LA EDAD") echo "selected='selected'"; ?>value="Esquema Completo ADECUADO PARA LA EDAD">Esquema Completo ADECUADO PARA LA EDAD</option>
      <option <?php if($row_Recordset1['NOVEDAD_AÑO']=="Esquema completo NO ADECUADO PARA LA EDAD") echo "selected='selected'"; ?>value="Esquema completo NO ADECUADO PARA LA EDAD">Esquema completo NO ADECUADO PARA LA EDAD</option>  
      <option <?php if($row_Recordset1['NOVEDAD_AÑO']=="Fallecido") echo "selected='selected'"; ?>value="Fallecido">Fallecido</option>  
      <option <?php if($row_Recordset1['NOVEDAD_AÑO']=="No aplica vacunación por tratamiento medico") echo "selected='selected'"; ?>value="No aplica vacunación por tratamiento medico">No aplica vacunación por tratamiento medico</option>  
      <option <?php if($row_Recordset1['NOVEDAD_AÑO']=="No le interesa las vacunas del PAI") echo "selected='selected'"; ?>value="No le interesa las vacunas del PAI">No le interesa las vacunas del PAI</option>  
      <option <?php if($row_Recordset1['NOVEDAD_AÑO']=="No quiere suministrar datos") echo "selected='selected'"; ?>value="No quiere suministrar datos">No quiere suministrar datos</option>  
      <option <?php if($row_Recordset1['NOVEDAD_AÑO']=="No vive en este domicilio") echo "selected='selected'"; ?>value="No vive en este domicilio">No vive en este domicilio</option>  
      <option <?php if($row_Recordset1['NOVEDAD_AÑO']=="Recuperación de datos telefónicamente") echo "selected='selected'"; ?>value="Recuperación de datos telefónicamente">Recuperación de datos telefónicamente</option>  
      <option <?php if($row_Recordset1['NOVEDAD_AÑO']=="Renuencia a la vacunación") echo "selected='selected'"; ?>value="Renuencia a la vacunación">Renuencia a la vacunación</option>  
      <option <?php if($row_Recordset1['NOVEDAD_AÑO']=="Se cita para captura de datos desde el carnet") echo "selected='selected'"; ?>value="Se cita para captura de datos desde el carnet">Se cita para captura de datos desde el carnet</option>  
      <option <?php if($row_Recordset1['NOVEDAD_AÑO']=="Se cita para vacunación") echo "selected='selected'"; ?>value="Se cita para vacunación">Se cita para vacunación</option>  
       <option <?php if($row_Recordset1['NOVEDAD_AÑO']=="Se deja mensaje con un familiar o conocido") echo "selected='selected'"; ?>value="Se deja mensaje con un familiar o conocido">Se deja mensaje con un familiar o conocido</option>  
      <option <?php if($row_Recordset1['NOVEDAD_AÑO']=="") echo "selected='selected'"; ?>value=""> </option>

      </select>
      </td>
         </tr>
  
     
   <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong>Novedad:</strong></div></td>
      <td><input type="text" name="NOVEDAD_GENERAL" id="NOVEDAD_GENERAL" value="<?php echo $row_Recordset1['NOVEDAD_GENERAL'];?>" size="70" style="text-transform:uppercase" onKeyUp="javascript:this.value=this.value.toUpperCase();" title="NOVEDAD_GENERAL"/>
     </tr>

      <tr valign="baseline">
      <td nowrap="nowrap" align="right"><div align="left"><strong>USUARIO:</strong></div></td>
      <td><input type="text" name="Usuario" id="Usuario" value="<?php echo $row_Recordset1['Usuario'];?>" readOnly="readOnly" size="32" style="text-transform:uppercase" onKeyUp="javascript:this.value=this.value.toUpperCase();" title="Usuario"/>
     </tr>    
    
     
    
    <tr valign="baseline">
      <td nowrap="nowrap" align="right">&nbsp;</td>
    <td><input type="submit" value="ACTUALIZAR REGISTRO" />    </tr>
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

