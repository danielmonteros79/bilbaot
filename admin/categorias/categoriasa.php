<?
	include ('includes/configure.php'); //Meto el archivo de configuracion
	
	$oculto=$_POST['oculto'];
	if (!isset($oculto)){
		$oculto=1;
	}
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
<link type="text/css" rel="stylesheet" title="blue-look" href="../skins/blue-look/skin.css">
<link type="text/css" rel="alternate stylesheet" title="green-look" href="../skins/green-look/skin.css">
<link type="text/css" rel="alternate stylesheet" title="xp-blue" href="../skins/xp-blue/skin.css">
<link type="text/css" rel="alternate stylesheet" title="xp-green" href="../skins/xp-green/skin.css">
<link type="text/css" rel="alternate stylesheet" title="inditreuse" href="../skins/inditreuse/skin.css">
<link type="text/css" rel="alternate stylesheet" title="blue-metallic" href="../skins/blue-metallic/skin.css">
<form name=formix method=post action='?pag=<? echo DIRECTORIO ."/" . PREFIJO ."a"; ?>'><input type=hidden name=oculto></form><form name=formu method=post action='?pag=<? echo DIRECTORIO ."/" . PREFIJO ."a2"; ?>'><!-- ?pag=<? echo DIRECTORIO ."/" . PREFIJO ."a2"; ?>' -->
<table border=0 cellspacing=3 cellpadding=0>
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
			if ($names[$i] != 'texto_i'){
				echo $campos[$i];
			}
			echo "</td><td class='negro_12' valign=top";
			if ($names[$i] == "texto_e" || $names[$i] == "texto_i"){
				echo " colspan=3";
			}
			echo ">";
			$pasado=0;
			for ($z=0;$z<$t && $pasado == 0;$z++){
				if($names[$i] == $array_nombres[$z]){
					$pasado=1;
				}
				else{
					$pasado=0;
				}
			}
			if ($names[$i] == "id_nivel"){
				$caja=dibuja($names[$i],$types[$i],' onChange="document.formix.oculto.value=document.formu.'.$names[$i] . '.value;document.formix.submit();"');
			}
			else{
				if ($pasado == 1){
					$caja=dibuja($names[$i],$types[$i],$array_valores[$z-1]);
				}
				else{
					$caja=dibuja($names[$i],$types[$i],'');
				}
			}
			if ($names[$i] != 'texto_i'){
				echo "$caja";
			}
			
			if (substr($caja,1,6) == "select"){	
					if ($names[$i] == "id_nivel"){
						$consulta=consulta('niveles', 'SELECT', '', '', '', 'id', 'ASC');
						$linea=1;
					}
					if ($names[$i] == "id_padre"){
						$oculto2 = $oculto - 1 ;
						$consulta=consulta('categorias', 'SELECT', 'id_nivel', '=', $oculto2, 'id', 'ASC');
						$linea=3;
					}
					$resultado=mysql_query($consulta, $conex);
					if ($names[$i] == 'id_padre'){
						$numerate=mysql_num_rows($resultado);
					}
					if ($names[$i] == "id_padre" && $oculto2 == 0){
						echo "<option value=0>Ninguno</option>";
					}
					while ($fila=mysql_fetch_row($resultado)){
						echo "<option ";
						if ($names[$i] == "id_nivel"){
							if ($fila[0] == $oculto){
								echo "selected ";
							}
						}
						echo "value=$fila[0]>" .$fila[$linea] . "</option>";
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
			echo "</tr>";
			$salto=0;
		}
	}
	//Ahora dibujo la segunda parte del formulario
	
	//Hago la consulta para sacar las propiedades según el tipo de contrato
	?>
	<?
if ($numerate > 0 || $oculto2 == 0){
	echo "<tr><td colspan=4 height='10px'></td></tr><tr><td colspan=4 align='right'><input type='button' value='Cancelar' onClick='document.location.href=\"?pag=categorias/categorias\"'>&nbsp;<input type='submit'></td></tr>";//<a href='?pag=" . DIRECTORIO . "/" . PREFIJO ."'><img src='" . DIR_IMAGENES . "/" . IMAGEN_CANCELAR ."' border=0></a><a href='#' onClick='submit()'><img src='" . DIR_IMAGENES . "/" . IMAGEN_ACEPTAR ."' border=0></a>
}
else{
	echo "<tr><td colspan=4 class='negro_12'>Para añadir categorias de este nivel tiene que haber una categoria superior de la que dependa</td></tr>";
}
	

	?>
	</table></form>