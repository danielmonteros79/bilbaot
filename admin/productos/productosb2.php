<?
	include ('includes/configure.php'); //Meto el archivo de configuracion
	$oculto=$_POST['oculto'];
	if (!isset($oculto)){
		$oculto=1;
	}
?>

<table border=0 cellspacing=0 cellpadding=0><tr><td height='10px'></td></tr></table><table border=0 cellspacing=1 cellpadding=0 bgcolor='#ffffff'><tr><td><table border=0 cellspacing=5 cellpadding=2>
<?
$idu=$_GET['idu'];

$consulta = consulta('imagenes_productos', 'SELECT', 'id_producto', '=', $idu, '', '');
$resultado = mysql_query($consulta,$conex);
while ($fila=mysql_fetch_row($resultado)){
	$ruta_categorias[]= "../imagenes/subidas/" . $fila[2];
	$array_categorias[]= $fila[0];
}

//Borro los registros, y los archivos de imagenes correspondientes

//$mensaje= " Se ha borrado correctamente.";
	$consulta=consulta(TABLA, 'DELETE', 'id', '=', $idu, '', '');
	if	($resultado=mysql_query($consulta,$conex)){
		for ($i=0;$i<count($array_categorias);$i++){
			$consulta3="DELETE FROM imagenes_productos WHERE id=" . $array_categorias[$i];
			if ($resultado3=mysql_query($consulta3,$conex)){
				if (file_exists($ruta_categorias[$i])){
					unlink($ruta_categorias[$i]);
				}
			}
		}
		$mensaje= " Se ha borrado correctamente.";
	}
	else{
		$mensaje= " Se ha producido un error, vuelvelo a intentar.";
		$error=1;
	}
	echo "<tr><td height='5'></td></tr><tr><td class='negro_12'>&nbsp;$mensaje</td></tr><tr><td height='5'></td></tr>";
				if ($error==1){
					echo "<tr><td align=right><a href='?pag=" . DIRECTORIO ."/" . PREFIJO ."b&idu=$idu' class='pagi'><img src='" . DIR_IMAGENES . "/" . IMAGEN_ATRAS ."' border=0></a></td></tr>";
				}
				else{
				echo "<tr><td align=right><a href='?pag=" . DIRECTORIO ."/" . PREFIJO . "' class='pagi'><img src='" . DIR_IMAGENES . "/" . IMAGEN_ACEPTAR ."' border=0></a></td></tr>";
				}
				echo "</table></td></tr></table>";

	?>