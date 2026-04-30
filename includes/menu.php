<?
$menu .= "<form name='formu_pestanas' method='post'><input type='hidden' name='pag' value=''><input type='hidden' name='idu' value=''><input type='hidden' name='pos' value=''></form>";
$sql = "SELECT * FROM categorias WHERE id_padre = 0";
$rsql = mysql_query($sql,$conex);
$i=0;
while ($fsql=mysql_fetch_row($rsql)){
	$menu .= "<td width='80' height='40'";
	if ($idu == $fsql[0]){
		$menu .= " bgcolor='#9A1000'";
	}
	$menu .= "><a href='#' onClick='document.formu_pestanas.pag.value=\"categorias\";document.formu_pestanas.idu.value=" . $fsql[0] . ";document.formu_pestanas.pos.value=" . $i . ";document.formu_pestanas.submit()'>" . $fsql[3] . "</a></td>";
	//$menu .= "</form>";
	$menu .= "<td width='5' bgcolor='#ffffff'>&nbsp;</td>";
	$i++;
}
$menu .= "<td width='80' height='40'";
if ($idu == -1){
	$menu .= " bgcolor='#9A1000'";
}
$menu .= "><a href='#' onClick='document.formu_pestanas.pag.value=\"contacta\";document.formu_pestanas.idu.value=-1;document.formu_pestanas.pos.value=" . $i . ";document.formu_pestanas.submit()'>contacta</a></td>";
$menu .= "<td width='5' bgcolor='#ffffff'>&nbsp;</td>";
$i++;
$menu .= "<td width='80' height='40'";
if ($idu == -2){
	$menu .= " bgcolor='#9A1000'";
}
$menu .= "><a href='#' onClick='document.formu_pestanas.pag.value=\"soporte\";document.formu_pestanas.idu.value=-2;document.formu_pestanas.pos.value=" . $i . ";document.formu_pestanas.submit()'>soporte</a></td>";
$menu .= "<td width='5' bgcolor='#ffffff'>&nbsp;</td>";
$i++;
$menu .= "<td width='80' height='40'";
if ($idu == -3){
	$menu .= " bgcolor='#9A1000'";
}
$menu .= "><a href='#' onClick='document.formu_pestanas.pag.value=\"distribuidores\";document.formu_pestanas.idu.value=-3;document.formu_pestanas.pos.value=" . $i . ";document.formu_pestanas.submit()'>distribuidores</a></td>";

$numero_pestanas = $i * 2;

echo $menu;
?>