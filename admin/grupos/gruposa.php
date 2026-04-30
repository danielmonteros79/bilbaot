<?
	include ('includes/configure.php'); //Meto el archivo de configuracion
	

?>

<table border=0 cellspacing=3 cellpadding=0 width='100%'></form><form name=formu enctype="multipart/form-data" method=post action='?pag=<? echo DIRECTORIO ."/" . PREFIJO ."a2"; ?>'>
<tr><td colspan='2' height='5px'></td></tr>
<?
//Recojo los datos si es que estoy de vuelta
$a=$HTTP_POST_VARS;
	$t=0;
		foreach($a as $k => $v) {
			$array_nombres[$t]=$k;
			$array_valores[$t]=trim($v);
			
			$t++;

		}
//Dibujo la primera parte del formulario
	$campos=split(';', CAMPOS);
	$names=split(';', NAMES);
	$types=split(';', TYPES);
	$validaciones=split(';', VALIDACIONES);
	$numero=count($campos);
	$salto=0;
	for ($i=0;$i<$numero;$i++){
		if ($salto == 0){
			echo "<tr>";
		}
		if ($salto < 2){
			echo "<td class='negro_12' valign=top>";
			if ($validaciones[$i] != 0){
				echo "*&nbsp;";
			}

			echo $campos[$i] . "</td><td class='negro_12' valign=top>";
			$pasado=0;
			for ($z=0;$z<$t && $pasado == 0;$z++){
				if($names[$i] == $array_nombres[$z]){
					$pasado=1;
				}
				else{
					$pasado=0;
				}
			}
			if ($pasado == 1){
				$caja=dibuja($names[$i],$types[$i],$array_valores[$z-1]);
			}
			else{
				$caja=dibuja($names[$i],$types[$i],'');
			}

			echo "$caja";
			
			/*if (substr($caja,1,6) == "select"){	
					if ($names[$i] == "id_tipo"){
						$consulta=consulta('tipos_contrato', 'SELECT', '', '', '', 'nombre', 'ASC');
						$linea=1;
					}
					if ($names[$i] == "id_cliente"){
						$consulta=consulta('clientes', 'SELECT', 'id_tipo', '=', '1', 'nombre', 'ASC');
						$linea=1;
					}
					if ($names[$i] == "id_hosting"){
						$consulta=consulta('hosting','SELECT','','','','nombre', 'ASC');
						$linea=1;
					}
					$resultado=mysql_query($consulta, $conex);
					if ($names[$i] == 'id_tipo'){
						while ($fila=mysql_fetch_row($resultado)){
							echo "<option ";
							if ($fila[0] == $id_tipo){
								echo "selected ";
							}
							echo "value=$fila[0]>" .$fila[$linea] . "</option>";
						}
					}
					else{
						while ($fila=mysql_fetch_row($resultado)){
							echo "<option ";
							echo "value=$fila[0]>" .$fila[$linea] . "</option>";
						}
					}
			echo "</select>";
			}*/
		echo "</td>";
		$salto++;
		}
		if ($salto > 1){
			echo "</tr>";
			$salto=0;
		}
	}
	//Ahora dibujo la segunda parte del formulario
	echo "<tr><td colspan=2 height=5></td></tr><tr><td colspan=2 class='negro_12'>&nbsp;<b>PERMISOS</b></td></tr>";
	//Ahora saco la segunda parte del formulario que es la relativa a los permisos
	//saco las paginas que hay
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
								echo "<td class='negro_12'><input type=checkbox name='" . $name . "'>&nbsp;" .  $texto . "</td>";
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
	
	//Hago la consulta para sacar las propiedades según el tipo de contrato
	

	echo "<tr><td colspan=4 height='10px'></td></tr><tr><td colspan=4 align='right'><a href='?pag=" . DIRECTORIO . "/" . PREFIJO ."'><img src='" . DIR_IMAGENES . "/" . IMAGEN_CANCELAR ."' border=0></a><a href='#' onClick='document.formu.submit()'><img src='" . DIR_IMAGENES . "/" . IMAGEN_ACEPTAR ."' border=0></a></td></form></td></tr>";
	

	?>
	</table>