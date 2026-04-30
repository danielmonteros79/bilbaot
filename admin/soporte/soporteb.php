<?
	include ('includes/configure.php'); //Meto el archivo de configuracion
	$oculto=$_POST['oculto'];
	if (!isset($oculto)){
		$oculto=1;
	}
?>

<table border=0 cellspacing=0 cellpadding=0><tr><td height='10px'></td></tr></table><table border=0 cellspacing=1 cellpadding=0><tr><td><table border=0 cellspacing=5 cellpadding=2><tr><td></td></tr>
<?
$idu=$_GET['idu'];
	$consulta=consulta(TABLA, 'SELECT', 'id', '=', $idu, '', '');
	$resultado=mysql_query($consulta,$conex);
	$fila=mysql_fetch_row($resultado);
	
	$consulta2 = consulta('descargas', 'SELECT', 'id_soporte', '=', $idu,'','');
	$resultado2=mysql_query($consulta2,$conex);
	$num_filas=mysql_num_rows($resultado2);

	$consulta3 = consulta(TABLA,'SELECT','id_padre','=',$idu, '','');
	$resultado3 = mysql_query($consulta3,$conex);
	$num_filas3=mysql_num_rows($resultado3);

	echo "<tr><td class='negro_12'>&nbsp;¿Seguro que deseas eliminar la categoria para soporte \" $fila[3] \" ?</td></tr>";
	if ($num_filas > 0 || $num_filas3 > 0){
		echo "<tr><td class='negro_12'><b> ¡Atención!</b></td></tr>";
		if ($num_filas > 0){
			echo "<tr><td class='negro_12'><li>&nbsp;Esta categoria contiene " . $num_filas . " descargas, que tambien se eliminaran.</td></tr>";
		}
		if ($num_filas3 > 0){
			echo "<tr><td class='negro_12'><li>&nbsp;Esta categoria tiene " . $num_filas3 . " categorias, que dependen de ella, al eliminarla se eliminarán estas, así como todas las categorias relacionadas con ellas.</td></tr>";
		}
	}
	
	echo "<tr><td align='right'><a href='?pag=" . DIRECTORIO . "/" . PREFIJO ."'><img src='" . DIR_IMAGENES . "/" . IMAGEN_CANCELAR ."' border=0></a><a href='?pag=" . DIRECTORIO . "/" . PREFIJO ."b2&idu=$idu'><img src='" . DIR_IMAGENES . "/" . IMAGEN_ACEPTAR ."' border=0></a></td></td></tr>";


	?>
</table></td></tr></table>
