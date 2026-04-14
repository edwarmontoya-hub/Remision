<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>INGRESO vph</title>
</head>
<?php
session_start();
session_destroy();
//session_destroy();
 header('Access-Control-Allow-Origin: *'); 
?>
<body>

INGRESO
<form id="form1" name="form1" method="post" action="principal.php">
  
  <label>Usuario
  <input type="text" name="txt_usuario" />
  </label>
  
  <label><br />
  <br />
  Contraseña
  <input type="password" name="txt_clave" />
  </label>


  <label>
  <input type="submit" name="btn_ok" value="Enviar" />
  </label>
</form>
</body>
</html>
