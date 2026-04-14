<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Documento sin t&iacute;tulo</title>
</head>

<body>

<h3>Generar listado de remisiones:</h3>

<h4>Destino de la consulta:</h4>

<form id="freporte0" name="freporte0" method="post" action="reporte_fecha_digitacion_1.php">
    <input id="destino" name="destino" type="radio" value="pantalla" checked /> Pantalla
    <input id="destino" name="destino" type="radio" value="Excel"/>Excel
    <p>
	<p>
	
  Desde
  <input type="text" name="fecha_inicio" />   aaaa-mm-dd
  <p>
  Hasta
  <input type="text" name="fecha_fin" />    aaaa-mm-dd
  
  <p>
  <p>
  <p>
  
    
    
    <input type="submit" value="Generar" />

 <p><a href="/remisiones/principal.php">principal</a></p>

</form>

</body>
</html>
