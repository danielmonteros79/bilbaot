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

//Hago consulta para sacar las imagenes de las categorias que dependen de la catgeoria a eliminar y las de los productos que dpenden de estas
$consulta=consulta(TABLA, 'SELECT', 'id_padre', '=', $idu, '', '');
$resultado=mysql_query($consulta,$conex);
if (mysql_num_rows($resultado) > 0){
	while ($fila=mysql_fetch_row($resultado)){
		$consulta2=consulta('imagenes_categorias', 'SELECT', 'id_categoria', '=', $fila[0], '','');
		$resultado2=mysql_query($consulta2,$conex);
		while ($fila2=mysql_fetch_row($resultado2)){
			$ruta_categorias[]= "../imagenes/subidas/" . $fila2[2];
			$array_categorias[]= $fila2[0];
		}
		$consulta3=consulta('productos', 'SELECT','id_categoria','=',$fila[0],'','');
		$resultado3=mysql_query($consulta3,$conex);
		while ($fila3=mysql_fetch_row($resultado3)){
			$array_productos[]=$fila3[0];
			$consulta4=consulta('imagenes_productos', 'SELECT', 'id_producto', '=',$fila3[0],'','');
			$resultado4=mysql_query($consulta4,$conex);
			while ($fila4=mysql_fetch_row($resultado4)){
				$ruta_productos[]= "../imagenes/subidas/" . $fila4[2];
				$array_productos_imagenes[]=$fila4[0];
			}
		}
	}
}
	mysql_free_result($resultado);
//Ahora saco las imagenes de la categoria que se desea eliminar, y también las de los productos que pertenecen a esta categoria
$consulta = consulta('imagenes_categorias', 'SELECT', 'id_categoria', '=', $idu, '', '');
$resultado = mysql_query($consulta,$conex);
while ($fila=mysql_fetch_row($resultado)){
	$ruta_categorias[]= "../imagenes/subidas/" . $fila[2];
	$array_categorias[]= $fila[0];
}
$consulta2 = consulta('productos','SELECT', 'id_categoria','=', $idu, '','');
$resultado2 = mysql_query($consulta2,$conex);
while ($fila2=mysql_fetch_row($resultado2)){
	$array_productos[]= $fila2[0];
	$consulta3=consulta('imagenes_productos','SELECT','id_producto','=',$fila2[0],'','');
	$resultado3=mysql_query($consulta3,$conex);
	while ($fila3=mysql_fetch_row($resultado3)){
		$ruta_productos[]= "../imagenes/subidas/" . $fila3[2];
		$array_productos_imagenes[]=$fila3[0];
	}
}


//Borro los registros, y los archivos de imagenes correspondientes

//$mensaje= " Se ha borrado correctamente.";
	$consulta=consulta(TABLA, 'DELETE', 'id', '=', $idu, '', '');
	if	($resultado=mysql_query($consulta,$conex)){
		$consulta2="DELETE FROM categorias WHERE id_padre = " . $idu;
		if ($resultado2=mysql_query($consulta2,$conex)){
			for ($i=0;$i<count($array_categorias);$i++){
				$consulta3="DELETE FROM imagenes_categorias WHERE id=" . $array_categorias[$i];
				if ($resultado3=mysql_query($consulta3,$conex)){
					if (file_exists($ruta_categorias[$i])){
						unlink($ruta_categorias[$i]);
					}
				}
			}
			for ($i=0;$i<count($array_productos);$i++){
				$consulta4="DELETE FROM productos WHERE id=" . $array_productos[$i];
				$resultado4=mysql_query($consulta4,$conex);
			}
			for ($i=0;$i<count($array_productos_imagenes);$i++){
				$consulta5="DELETE FROM imagenes_productos WHERE id=" . $array_productos_imagenes[$i];
				if ($resultado5=mysql_query($consulta5,$conex)){
					if (file_exists($ruta_productos[$i])){
						unlink($ruta_productos[$i]);
					}
				}
			}
			$mensaje= " Se ha borrado correctamente.";
		}
		else{
			$mensaje= " Se ha producido un error, vuelvelo a intentar.";
			$error=1;
		}
		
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