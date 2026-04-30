<?
	include ('includes/configure.php'); //Meto el archivo de configuracion
	
	$oculto=$_POST['oculto'];
	$metodo="_" . $_SERVER['REQUEST_METHOD'];
	$idu=${$metodo}['idu'];
	$nombre=${$metodo}['nombre'];
	$ficherob=${$metodo}['ficherob'];
	$id=${$metodo}['id'];
	$nimagen=${$metodo}['nimagen'];

	/*********************************
	* Borra fichero pasado
	*
	*********************************/
	if (isset($ficherob)){
		$consulta_borra="DELETE from imagenes_categorias where id = " . $id;
		if ($resultado_borra=mysql_query($consulta_borra,$conex)){
			borrararchivo("../imagenes/subidas/" . $ficherob);
			$sms = "<tr><td class='negro_12'>Se ha eliminado correctamente</td></tr>";
		}
		else{
			$sms ="<tr><td class='negro_12'>No se ha podido eliminar.</td></tr>";
		}
		
	}
/********************************************************
* Recoge fichero e inserta en la tabla archivos
* relacionada con contratos
* 
*
********************************************************/
	$f=$HTTP_POST_FILES;
	$z=0;
	//recojo los valores de los archivos
		foreach ($f as $k => $v){
			$imagenes_nombre[$z]=$f[$k]['tmp_name'];
			$imagenes_nombre2[$z]=$f[$k]['name'];
			$imagenes_tamano[$z]=$f[$k]['size'];
			$imagenes_tipo[$z]=$f[$k]['type'];
			$z++;
		}
	for ($t=0;$t<$z;$t++){
		if ($imagenes_nombre[$t] != ''){
			$imagenes_nombre2[$t] = $nombre . "_" . $imagenes_nombre2[$t];
			$subidas=subirarchivo($imagenes_nombre[$t], $imagenes_nombre2[$t], $imagenes_tamano[$t], $fililla[3]);
			$cadena_subidos .= $subidas; //recojo en una cadena el resultado que devuelve la funcion, (el nombre de la imagen si se ha subido bien, o 1 si se ha subido mal)
		}
	}
	if (isset($cadena_subidos)){
		if (substr($cadena_subidos,0,2) == "1 "){
			$sms = "<tr><td class='negro_12'>No se ha podido subir por: ". $cadena_subidos . "</td></tr>";
		}
		else{
			$consulta_subir="INSERT INTO imagenes_categorias (id_categoria,imagen) values (" . $idu . ",'" . $cadena_subidos . "')";
			$resultado_subir=mysql_query($consulta_subir,$conex);
			$sms = "<tr><td class='negro_12'>Se ha subido correctamente ". $cadena_subidos . "</td></tr>";
		}
	}
	
	
?>
<?
if ($idu == 1){
?>
<script type="text/javascript">

    // You must set _editor_url to the URL (including trailing slash) where
    // where xinha is installed, it's highly recommended to use an absolute URL
    //  eg: _editor_url = "/path/to/xinha/";
    // You may try a relative URL if you wish]
    //  eg: _editor_url = "../";
    // in this example we do a little regular expression to find the absolute path.
    _editor_url  = "xinha/";
    _editor_lang = "es";      // And the language we need to use in the editor.
  </script>

 <!-- Load up the actual editor core -->
 <script type="text/javascript" src="xinha/htmlarea.js"></script>
 <script type="text/javascript" src="xinha/configuracion.js"></script>
<script type="text/javascript">

var xinha_plugins =
[
 'CharacterMap',
 'ContextMenu',
 'FullScreen',
 'ListType',
 'SpellChecker',
 'Stylist',
 'SuperClean',
 'FormOperations',
 'TableOperations'
];
/************************************************************************
 * Names of the textareas you will be turning into editors
 ************************************************************************/
var xinha_editors =
[
  'texto_e',
  'texto_i'
];
/************************************************************************
 * Initialisation function
 ************************************************************************/
function xinha_init()
{
 
  if(!HTMLArea.loadPlugins(xinha_plugins, xinha_init)) return;

  var xinha_config = new HTMLArea.Config();

  xinha_editors = HTMLArea.makeEditors(xinha_editors, xinha_config, xinha_plugins);
  xinha_editors.texto_e.config.width = '440px';
  xinha_editors.texto_e.config.height = '320px';
  xinha_editors.texto_i.config.width = '440px';
  xinha_editors.texto_i.config.height = '320px';

  HTMLArea.startEditors(xinha_editors);
}
window.onload = xinha_init;
</script>
<?
}
else{
?>
<script type="text/javascript">

    // You must set _editor_url to the URL (including trailing slash) where
    // where xinha is installed, it's highly recommended to use an absolute URL
    //  eg: _editor_url = "/path/to/xinha/";
    // You may try a relative URL if you wish]
    //  eg: _editor_url = "../";
    // in this example we do a little regular expression to find the absolute path.
    _editor_url  = "xinha/";
    _editor_lang = "es";      // And the language we need to use in the editor.
  </script>

 <!-- Load up the actual editor core -->
 <script type="text/javascript" src="xinha/htmlarea.js"></script>
 <script type="text/javascript" src="xinha/configuracion.js"></script>
<script type="text/javascript">

var xinha_plugins =
[
 'CharacterMap',
 'ContextMenu',
 'FullScreen',
 'ListType',
 'SpellChecker',
 'Stylist',
 'SuperClean',
 'FormOperations',
 'TableOperations'
];
/************************************************************************
 * Names of the textareas you will be turning into editors
 ************************************************************************/
var xinha_editors =
[
  'texto_e'
];
/************************************************************************
 * Initialisation function
 ************************************************************************/
function xinha_init()
{
 
  if(!HTMLArea.loadPlugins(xinha_plugins, xinha_init)) return;

  var xinha_config = new HTMLArea.Config();

  xinha_editors = HTMLArea.makeEditors(xinha_editors, xinha_config, xinha_plugins);
  xinha_editors.texto_e.config.width = '440px';
  xinha_editors.texto_e.config.height = '320px';
  //xinha_editors.texto_i.config.width = '440px';
  //xinha_editors.texto_i.config.height = '320px';

  HTMLArea.startEditors(xinha_editors);
}
window.onload = xinha_init;
</script>
<?
}
//Dibujo la parte del formulario correspondiente a las imagenes
echo "<table border=0 cellspacing=3 cellpadding=0 width='100%'>";
echo "<tr><td colspan=2 class='negro_12'><b>" . $sms . "</b></td></tr>";
echo "<tr><td colspan=2 class='negro_12'>Imagenes para este producto</td></tr>";
echo "<tr><td colspan=2><table border=0 cellspacing=0 cellpadding=0>";

		$consulta_archivos="SELECT * from imagenes_categorias where id_categoria=" . $idu ;
		$resultado_archivos=mysql_query($consulta_archivos,$conex);
		$salto2=0;
		while ($fila_archivos=mysql_fetch_row($resultado_archivos)){
			if ($salto2 == 0){
				echo "<tr>";
			}
			$ruta="'../imagenes/". $fila_archivos[2] . "'";
			echo "<td><a href='#' onClick='abrir2(\"foto2.php?foto=$fila_archivos[2]\")'><img src='../imagenes/subidas/" . $fila_archivos[2] . "' width=50 border=0></a></td><td><a href='?pag=" . DIRECTORIO . "/" . PREFIJO ."m&idu=". $idu ."&ficherob=".$fila_archivos[2] ."&id=". $fila_archivos[0] ."'><img src='" . DIR_IMAGENES . "/" . IMAGEN_B ."' border=0></a></td>";
			$salto2++;
			if ($salto2 > 5){
				echo "</tr>";
				$salto2=0;
			}
		}
		echo "</table></td></tr>";//<tr><td><img src='..imagenes/hggfgf.gif' width='50'></td></tr>
		echo "<tr><td height=10 colspan=2></td></tr>";
		echo "<tr><form name='formua' method=post enctype='multipart/form-data' action='?pag=" . DIRECTORIO . "/" . PREFIJO . "m'><td><input type=file name=fichero size=15><input type=hidden name=idu value=" . $idu ."><input type=hidden name=nombre value=" . $fila[3] ."></td><td><a href='#' onClick='document.formua.submit()'><img src='" . DIR_IMAGENES . "/" . IMAGEN_ACEPTAR ."' border=0></a></td></form></tr>";

		echo "<tr><td colspan=2><hr></td></tr></table>";
?>
<form name=formu method=post enctype="multipart/form-data" action='?pag=<? echo DIRECTORIO ."/" . PREFIJO ."m2"; ?>'>
<table border=0 cellspacing=3 cellpadding=0 width='100%'><tr><td colspan=2 height='10px'></td></tr>
<?
	
	$consulta=consulta(TABLA, 'SELECT', 'id', '=', $idu, '', '');
	$resultado=mysql_query($consulta,$conex);
	$fila=mysql_fetch_row($resultado);
	$nfilas=mysql_num_rows($resultado);
	$idu_nivel=$fila[2];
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

<?
	//dibujo el formulario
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
			if ($names[$i] != 'texto_i'){
				echo $campos[$i];
			}
			else{
				if ($idu == 1){
					echo $campos[$i];
				}
			}
			echo "</td><td class='negro_12' valign=top";
			if ($names[$i] == "texto_e" || $names[$i] == "texto_i"){
				echo " colspan=3";
			}
			echo ">";

			$dato=$columnas[$i];
			
			$valor="'" .$fila[$dato] . "'";
			
			
			//Voy a controlar si se quiere imprimir o no
			if ($names[$i] == 'id_nivel' || $names[$i] == 'id_padre'){
				$caja=dibuja($names[$i],$types[$i],'');
			}
			else{
				$caja=dibuja($names[$i],$types[$i],$valor);
			}
			if ($names[$i] == 'id_nivel'){
				$oculto = $fila[$dato];
			}
			if ($names[$i] != 'texto_i'){
				echo "$caja";
			}
			else{
				if ($idu == 1){
					echo $caja;
				}
			}
			
			if (substr($caja,1,6) == "select"){
				if ($names[$i] == "id_nivel"){
					$consulta3=consulta('niveles', 'SELECT', 'id', '=', $fila[$dato], 'nombre', 'ASC');
					$linea=1;
				}
				if ($names[$i] == "id_padre"){
					$oculto2 = $oculto - 1 ;
					$consulta3=consulta('categorias', 'SELECT', 'id_nivel', '=', $oculto2, 'id', 'ASC');
					$linea=3;
				}
				$resultado3=mysql_query($consulta3, $conex);
				if ($names[$i] == "id_padre" && $oculto2 == 0){
					echo "<option value=0>Ninguno</option>";
				}
				while ($fila3=mysql_fetch_row($resultado3)){
					echo "<option ";
					if ($names[$i] == 'id_padre'){
						if ($fila3[0] == $fila[2]){
							echo "selected ";
						}
					}
					else{
						if ($fila3[0] == $fila[$empiezo]){
							echo "selected ";
						}
					}
						echo "value=$fila3[0]>". $fila3[$linea] . "</option>";
				}
				echo "</select>";
			}
			if ($names[$i] == 'nombre' || $names[$i] == 'texto_e' || $names[$i] == 'texto_i'){
				$salto++;
			}
				echo "</td>";
				$salto++;
		}
		if ($salto > 1){
			$salto=0;
			echo "</tr>";
		}
	}
	//Coloco los botones
	echo "<tr><td colspan=4><input type=hidden name=idu value=$idu><input type=hidden name=idu_nivel value=$idu_nivel><table border=0 cellspacing=5 cellpadding=0 width=100%><tr>";
	//Boton de cancelar
	echo "<td align='right'><input type=button value='Cancelar' onClick='document.location.href=\"?pag=" . DIRECTORIO . "/" . PREFIJO ."\"'>";
	//Boton de imprimir
	//Boton de aceptar
	echo "<input type=submit></td></tr></table></td></tr></form>";
	}
	else{
		echo "<tr><td class='negro_12'><b>Error: No has indicado que quieres modificar.</b></td></tr>";
	}
			?>
	</table>