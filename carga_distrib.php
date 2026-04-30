<?
include ("includes/conex.php");
$sql = "SELECT * FROM distribuidores WHERE id > 96";
$rsql = mysql_query($sql,$conex);
while ($fsql=mysql_fetch_row($rsql)){
	$sql2="INSERT INTO distribuidores_categorias (id_categoria,id_distribuidor) VALUES (14 ," . $fsql[0] . ")";
	if ($rsql2=mysql_query($sql2,$conex)){
		echo "El cliente " . $fsql[1] . " CORRECTO.<br>";
	}
	else{
		echo "<font color='#ff0000'>El cliente " . $fsql[1] . " INCORRECTO.</font><br>";
	}
}
?>