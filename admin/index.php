<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<title>Bilbao Trading</title>
<style type="text/css">
<!--
-->
</style>
<link href="css/estilos.css" rel="stylesheet" type="text/css">
<style type="text/css">
<!--
body {
	background-color: #660000;
}
-->
</style></head>
<? include ("includes/conex.php"); ?>
<body marginheight="0" marginwidth="0" topmargin="0" leftmargin="0" rightmargin="0" bottommargin="0">
<table width="100%" height="90%"  border="0" align="center" cellpadding="0" cellspacing="0">
  <!-- Inicio cabecera -->
  <tr>
    <td align="center" valign="middle">
		<? include ("includes/header.php"); ?>
  <!-- Fin cabecera -->
<table width="779" height="283" border="0" cellpadding="0" cellspacing="0" bgcolor="881415">
<tr valign="top">

	<? 
	$error="";
				 $user=$_POST["usuario"];
				 $passwd=$_POST["password"];

				 if (isset($user)){
					 if (isset($passwd)){
						 //Si hay usuario y contraseña, hacemos la consulta
							$user=trim($user);
							$passwd=trim($passwd);
							$passwd=md5($passwd);
							$consulta="SELECT * from usuarios where usuario = '$user' and password = '$passwd'";
							$resultado=mysql_query($consulta,$conex);
							$numres=mysql_num_rows($resultado);
								//Vemos si es correcto
								if ($numres > 0){
									$fila=mysql_fetch_row($resultado);
									//Para securizar esto, he generado al meter los usuarios un codigo de 8 digitos que es el que pasamos ahora
									echo "<form name=formu method=post action='index2.php'><input type=hidden name=id value=$fila[0]><input type=hidden name=codigo value=$fila[6]></form>";
									echo "<script language=javascript>document.formu.submit()</script>";
								}
								else{
									$error = $error . "El usuario o la contraseña es incorrecta <br>";
								}
					 }
					 else{
						 $error = $error . "La contraseña está vacia <br>";
					 }
					 
				 }
	?>
	<td valign="top" align="center"><form name=formu1 method=post action='index.php'>
<table border=0 cellspacing=0 cellpadding=0 bgcolor='#C01115' width=400><tr><td colspan=2 bgcolor='#660000' class='blanco_11'>Acceso usuarios</td></tr>
<tr><td colspan=2 height=20>&nbsp;</td></tr>
<tr><td class='negro_12'>Usuario</td><td><input type=text name='usuario'></td></tr>
<tr><td class='negro_12'>Contraseña</td><td><input type=password name='password'></td></tr>
<tr><td colspan=2 align=right><input type=submit value='Entrar'></td></tr>
<tr><td colspan=2 class='blanco_21'><?= $error; ?></td></tr> 
</table>
</form></td>
</tr></table>
</td></tr></table>
</BODY>
</HTML>
