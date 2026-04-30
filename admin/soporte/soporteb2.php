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
		$consulta2=consulta('descargas', 'SELECT', 'id_soporte', '=', $fila[0], '','');
		$resultado2=mysql_query($consulta2,$conex);
		while ($fila2=mysql_fetch_row($resultado2)){
			$ruta_categorias[]= "../descargas/" . $fila2[4];
			$array_categorias[]= $fila2[0];
		}
	}
}
	mysql_free_result($resultado);
//Ahora saco las imagenes de la categoria que se desea eliminar, y también las de los productos que pertenecen a esta categoria
$consulta = consulta('descargas', 'SELECT', 'id_soporte', '=', $idu, '', '');
$resultado = mysql_query($consulta,$conex);
while ($fila=mysql_fetch_row($resultado)){
	$ruta_categorias[]= "../descargas/" . $fila[4];
	$array_categorias[]= $fila[0];
}


//Borro los registros, y los archivos de descargas correspondientes

//$mensaje= " Se ha borrado correctamente.";
	$consulta=consulta(TABLA, 'DELETE', 'id', '=', $idu, '', '');
	if	($resultado=mysql_query($consulta,$conex)){
		$consulta2="DELETE FROM soporte WHERE id_padre = " . $idu;
		if ($resultado2=mysql_query($consulta2,$conex)){
			for ($i=0;$i<count($array_categorias);$i++){
				$consulta3="DELETE FROM descargas WHERE id=" . $array_categorias[$i];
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