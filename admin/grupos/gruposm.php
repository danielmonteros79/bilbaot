<?
	include ('includes/configure.php'); //Meto el archivo de configuracion
	
	$oculto=$_POST['oculto'];
	$metodo="_" . $_SERVER['REQUEST_METHOD'];
	$idu=${$metodo}['idu'];
	
	
?>
<table border=0 cellspacing=3 cellpadding=0 width='100%'><tr><td colspan=2 height='10px'></td></tr>
<?
	
	$consulta=consulta(TABLA, 'SELECT', 'id', '=', $idu, '', '');
	$resultado=mysql_query($consulta,$conex);
	$fila=mysql_fetch_row($resultado);
	$nfilas=mysql_num_rows($resultado);
	if ($nfilas >0){
		
		
	//////////////////////////////
		$campos=split(';', CAMPOS);
		$names=split(';', NAMES);
		$types=split(';', TYPES);
		$columnas=split(';', COLUMNAS);
		$validaciones=split(';',VALIDACIONES);
		$numero=count($campos);
		//$empiezo=1;//normalmente es 1 ya que el id no se cuenta, pero se sumara 1 por cada campo que no se liste en el formulario, y que pille por delante del campo que se necesita.
		
		//Dibujo la primera parte del formulario que es la correspondiente a los archivos

?>
<form name=formu method=post enctype="multipart/form-data" action='?pag=<? echo DIRECTORIO ."/" . PREFIJO ."m2"; ?>'>
<?
	//dibujo el formulario
	$salto=0;
	for ($i=0;$i<$numero;$i++){
		if ($salto == 0){
			echo "<tr>";
		}
		if ($salto < 2){
			echo "<td class=negro_12 valign=top>";
			if ($validaciones[$i] != 0){
				echo "*&nbsp;";
			}
			echo $campos[$i] . "</td><td class=negro_12 valign=top>";
			$dato=$columnas[$i];
			$valor="'" .$fila[$dato] . "'";
			//Voy a controlar si se quiere imprimir o no
				$caja=dibuja($names[$i],$types[$i],$valor);
				echo "$caja";

			
				echo "</td>";
				$salto++;
		}
		if ($salto > 1){
			$salto=0;
			echo "</tr>";
		}
	}

	echo "<tr><td colspan=2 height=5></td></tr><tr><td colspan=2 class='negro_12'>&nbsp;<b>PERMISOS</b></td></tr>";
		//Ahora dibujo la segunda parte del formulario
			$directorio=getcwd();
	$dir = $directorio;

// Abrir un directorio conocido, y proceder a leer sus contenidos
if (is_dir($dir)) {
   if ($gd = opendir($dir)) {
       while (($archivo = readdir($gd)) !== false) {
          if (is_dir($archivo)){
			if ($archivo != 'css' && $archivo != 'includes' && $archivo != '.' && $archivo != '..' && $archivo != 'imagenes' && $archivo != 'xinha' && $archivo != 'niveles' && $archivo != 'niveles_soporte'){
				$ruta=$directorio . "\\" . $archivo;
				$array_directorios[]=$ruta;
			}
		}
       }
       closedir($gd);
   }
}
$salto=0;
for ($i=0;$i < count($array_directorios);$i++){
		if (is_dir($array_directorios[$i])) {
			 if ($gd = opendir($array_directorios[$i])) {
				 $mi_directorio=str_replace("\\", "/", $array_directorios[$i]);
				 $mi_adirectorio=split("/", $mi_directorio);
				 $tamano=count($mi_adirectorio);
				 
				 echo "<tr><td height='5px'></td></tr><tr><td class='negro_12' bgcolor='#C01115' colspan='2'>&nbsp;<b>" . ucfirst($mi_adirectorio[$tamano-1]) . "</b></td></tr><tr><td height='1px' bgcolor='#C01115' colspan='2'></td></tr>";
				while (($archivo = readdir($gd)) !== false) {
					if ($archivo != '.' && $archivo != '..' && $archivo != 'includes' && $archivo != 'clientesc.php' && $archivo != 'clientesc_amplia.php'){
						$array_archivo=split("\.",$archivo);
						$termino=substr($array_archivo[0], strlen($array_archivo[0]) - 1, 1);
						if ($termino != "2"){
							switch ($termino){
								case "a":
									$texto = "Añadir ";
									
									$estas=substr($array_archivo[0], 0, strlen($array_archivo[0]) - 1);
									$name=$estas . "a";
								break;
								case "b":
									$texto = "Eliminar ";
									
									$estas=substr($array_archivo[0], 0, strlen($array_archivo[0]) - 1);
									$name=$estas . "b";
								break;
								case "m":
									$texto = "Modificar ";
									
									$estas=substr($array_archivo[0], 0, strlen($array_archivo[0]) - 1);
									$name=$estas . "m";
								break;
								case "d":
									$texto = "Detalles ";
									
									$estas=substr($array_archivo[0], 0, strlen($array_archivo[0]) - 1);
									$name=$estas . "d";
								break;
								default:
									$texto = "";

									$estas=$array_archivo[0];
									$name=$estas;
								break;
							}
							//añado al texto el tipo de pagina
								if ($estas == "soporte"){
									$texto .= "Soporte";
								}
								if ($estas == "categorias"){
									$texto .= "Categorias";
								}
								if ($estas == "productos"){
									$texto .= "Productos";
								}
								if ($estas == "usuarios"){
									$texto .= "Usuarios";
								}
								if ($estas == "grupos"){
									$texto .= "Grupos";
								}
								if ($estas == "socios"){
									$texto .= "Socios";
								}
								if ($estas == "distribuidores"){
									$texto .= "Distribuidores";
								}

							if ($salto == 0){
								echo "<tr>";
							}
							if ($salto < 2){
								echo "<td class='negro_12'><input class='normal' type=checkbox name='" . $name . "'";
								$consulta3=consulta('permisos','SELECT','id_grupo','=', $idu,'','');
								$resultado3=mysql_query($consulta3,$conex);
								while ($fila3=mysql_fetch_row($resultado3)){

									if ($fila3[2] == $name){
										echo " checked";
									}
								
								}
								mysql_free_result($resultado3);
								echo ">&nbsp;" .  $texto . "</td>";
								$salto++;
							}
							if ($salto > 1){
								echo "</tr>";
								$salto=0;
							}
						}
						
					}
				}
				closedir($gd);
			 }
		}
}
	//Coloco los botones
	echo "<tr><td colspan=4><input type=hidden name=idu value=$idu><table border=0 cellspacing=5 cellpadding=0 width=100%><tr>";
	//Boton de cancelar
	echo "<td align='right'><a href='?pag=" . DIRECTORIO . "/" . PREFIJO ."'><img src='" . DIR_IMAGENES . "/" . IMAGEN_CANCELAR ."' border=0></a>";
	//Boton de imprimir
	//Boton de aceptar
	echo "<a href='#' onClick='document.formu.submit()'><img src='" . DIR_IMAGENES . "/" . IMAGEN_ACEPTAR ."' border=0></a></td></tr></table></td></tr></form>";
	}
	else{
		echo "<tr><td class=negro_12><b>Error: No has indicado que quieres modificar.</b></td></tr>";
	}
			?>
	</table>