<?
session_start();
$metodo="_" . $_SERVER['REQUEST_METHOD'];//Saco el metodo por el que se pasan las variables
$id = ${$metodo}['id'];
/********************************
* Incluyo el fichero de conexion
********************************/
include ("includes/conex.php");
include ("includes/funciones.php");

if ($id != ''){
	if (!isset($_SESSION['valor_bt'])){
		$codigo=$_POST["codigo"];
		$sql="SELECT * from socios where id=$id and codigo='$codigo'";
		$rsql=mysql_query($sql,$conex);
		$nf=mysql_num_rows($rsql);
		$f=mysql_fetch_row($rsql);
		if ($nf > 0){
			$_SESSION['valor_bt']=session_id();
			$_SESSION['id_bt']=$f[0];
			$_SESSION['nombre_bt']=$f[3] . " " . $f[4];
		}
		else{
			$intruso=1;
		}
		mysql_free_result($rsql);
	}
	else{
		$codigo=$_POST["codigo"];	
		if (isset($id)){
			if ($_SESSION['id_bt'] != $id){
				$mensaje = "he vuelto a entrar y a crearme por que id = $id";
				$sql="SELECT * from socios where id=$id and codigo='$codigo'";
				$rsql=mysql_query($sql,$conex);
				$nf=mysql_num_rows($rsql);
				$f=mysql_fetch_row($rsql);
				if ($nf > 0){
					$_SESSION['valor_bt']=session_id();
					$_SESSION['id_bt']=$f[0];
					$_SESSION['nombre_bt']=$f[3] . " " . $f[4];
				}
				else{
					$intruso=1;
				}
				mysql_free_result($rsql);
			}
		}
	}
}
?>

<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
"http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<script language='javascript'>
function archivo(documento){
	var enlace="abrir.php?archivo=" + documento +""
	document.location.href=enlace
}
</script>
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
<?
/**************************************
* Recojo las variables
**************************************/

$pag = ${$metodo}['pag'];
$idu = ${$metodo}['idu'];
$cat = ${$metodo}['cat'];
$cat2 = ${$metodo}['cat2'];
$cat3 = ${$metodo}['cat3'];
$cat_suport = ${$metodo}['cat_suport'];
$cat_suport2 = ${$metodo}['cat_suport2'];
$cat_suport3 = ${$metodo}['cat_suport3'];
$idefix = ${$metodo}['idefix'];
$prod = ${$metodo}['prod'];
$cat_distrib = ${$metodo}['cat_distrib'];
$cat_distrib2 = ${$metodo}['cat_distrib2'];
$cat_distrib3 = ${$metodo}['cat_distrib3'];
$cat_distrib4 = ${$metodo}['cat_distrib4'];

?>
<body marginheight="0" marginwidth="0" topmargin="0" leftmargin="0" rightmargin="0" bottommargin="0">
<table width="100%" height="90%"  border="0" align="center" cellpadding="0" cellspacing="0">
  <tr>
    <td align="center" valign="middle">
	<!-- cabecera -->

	<? include ("includes/header.php"); ?>

	<!-- fin cabecera -->
	<!-- cuerpo -->
    <table width="779" height="283" border="0" cellpadding="0" cellspacing="0"
	
	<?
		if ($idu == '' && $pag != "ultima"){
			echo " bgcolor='#881415'";
		}
		else{
		echo "bgcolor='#FFFFFF'";
		}
	?>
	>
      <tr valign="top">
		<!-- contenido -->
		<?
			if (isset($pag)){
				include ($pag .'.php');
			}
			else{
				include ('inicio.php');
			}
		?>
		<!-- fin contenido -->
    <?
	mysql_close($conex);
	?>
      </tr>
    </table></td>
  </tr>
</table>
</body>
</html>
