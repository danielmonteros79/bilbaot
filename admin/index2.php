<?
	session_start();
	include("includes/conex.php");
	include("includes/funciones.php");
	//include("includes/configure.php");
	if (!isset($_SESSION['valor'])){
	$id=$_POST["id"];
	$codigo=$_POST["codigo"];
	$sql="SELECT * from usuarios where id=$id and codigo='$codigo'";
	$rsql=mysql_query($sql,$conex);
	$nf=mysql_num_rows($rsql);
	$f=mysql_fetch_row($rsql);
		if ($nf > 0){
			$_SESSION['valor']=session_id();
			$_SESSION['id']=$f[0];
			$_SESSION['cat']=$f[1];
			$_SESSION['nombre']=$f[2];
		}
		else{
			$intruso=1;
		}
		mysql_free_result($rsql);
	}
	else{
		$id=$_POST["id"];
		$codigo=$_POST["codigo"];	
		if (isset($id)){
		if ($_SESSION['id'] != $id){
			$mensaje = "he vuelto a entrar y a crearme por que id = $id";
			$sql="SELECT * from usuarios where id=$id and codigo='$codigo'";
			$rsql=mysql_query($sql,$conex);
			$nf=mysql_num_rows($rsql);
			$f=mysql_fetch_row($rsql);
				if ($nf > 0){
					$_SESSION['valor']=session_id();
					$_SESSION['id']=$f[0];
					$_SESSION['cat']=$f[1];
					$_SESSION['nombre']=$f[2];
				}
				else{
					$intruso=1;
				}
			mysql_free_result($rsql);
			}
		}
	}
?>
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
</style>
<script language=javascript>
function abrir2(nombre){
	window.open(nombre, 'miimagen','menubar=no,toolbar=no,location=no,resizable=no,scrollbars=no,status=no,bgcolor=#C0C0C0');
}
function archivo(documento){
	var enlace="abrir.php?archivo=" + documento +""
	//alert(enlace);
	document.location.href=enlace

}
</script>
</head>
<body marginheight="0" marginwidth="0" topmargin="0" leftmargin="0" rightmargin="0" bottommargin="0">
<?
if (isset($intruso)){
	echo "<script language=javascript>document.location.href='index.php'</script>";
}
$pag=$_GET['pag'];
?>
<table width="100%" height="90%"  border="0" align="center" cellpadding="0" cellspacing="0">
  <!-- Inicio cabecera -->
  <tr>
    <td align="center" valign="middle">
		<? include ("includes/header.php"); ?>
  <!-- Fin cabecera -->
<table width="779" height="283" border="0" cellpadding="0" cellspacing="0" bgcolor="#ffffff">
<tr valign="top">
<!-- menu -->
<td width="200" valign="top">
<? include ("includes/menu.php"); ?>
</td>
<!-- fin menu -->
<!-- contenido -->
<td width="579"><table border='0' cellspacing='0' cellpadding='0' width='579'><tr><td height='10'></td></tr>
<tr><td width='15'>&nbsp;</td><td>
<?
include ("includes/navegacion.php");
echo "</td></tr>";
echo "<tr><td height='10'></td></tr>";
echo "<tr><td width='15'>&nbsp;</td><td>";
if (isset($pag)){
	$valor=permisos($pag);
	if ($valor == 1){
		include ($pag .'.php');
	}
	else{
		include("error.php");
	}
}
else{
	include ("inicio.php");
}
echo "</td></tr></table>";
?>
</td>
<!-- fin contenido -->
</tr>
</table>
</td></tr>
</table>

</body>