<?
/**************************************
* Recojo las variables
**************************************/
$metodo="_" . $_SERVER['REQUEST_METHOD'];//Saco el metodo por el que se pasan las variables

/***********************************
* Hago la consulta
***********************************/

$sql = "SELECT * FROM productos WHERE id = " . $prod;

$rsql = mysql_query($sql,$conex);
$fsql = mysql_fetch_row($rsql);
$lon_texto = round(strlen($fsql[3]) / 305);


?>

<!--foto izquierda-->
        <td width="104">
		<?
		$imagenes_columnas = array ("imagenes/izq_1quienes.gif","imagenes/izq_2instrumentos.jpg","imagenes/izq_3sonido.jpg","imagenes/izq_4video.jpg","imagenes/izq_5decoracion.jpg");
		?>
		<img src=<?=$imagenes_columnas[$pos];?> width="104" height="311"></td>
        <td width="675" height="283" align="right">
		<!--fin foto izquierda-->
		<?
		if ($cat != ''){
			include ("includes/submenu2.php");
		}
		?>
		
<!--menú-->
		<!--fin menú-->
        <!--contenido-->
		<br>
        <table width="675" height="252" border="0" cellpadding="0" cellspacing="0" bgcolor="#FFFFFF">
          <tr valign="top">
            <td width="15" align="left" valign="bottom"><br>
            </td>
            <td width="385" align="right" class='negro_12'><table width="150" border="0" cellspacing="0" cellpadding="0">
                <tr>
                  <td height="37" align="left" valign="bottom" class="guinda_18"><?=$fsql[2];?></td>
                </tr>
                <tr>
                  <td bgcolor="#660000" height="2"></td>
                </tr>
              </table>
              </td>
            <td width="25"><table width="25" border="0" cellspacing="0" cellpadding="0">
                <tr>
                  <td height="37" class="guinda_18">&nbsp;</td>
                </tr>
                <tr>
                  <td bgcolor="#660000" height="2"></td>
                </tr>
            </table></td>
            <td width="240" valign="top" align='center'><table width="240" border="0" cellspacing="0" cellpadding="0">
                <tr>
                  <td height="37" class="guinda_18">&nbsp;</td>
                </tr>
                <tr>
                  <td bgcolor="#660000" height="2"></td>
                </tr>
				<!-- aquí van las imagenes de la categoria seleccionada -->
				<?
				/*$sql_imag = "SELECT * FROM imagenes_productos WHERE id_producto = " . $prod;
				
				$rsql_imag = mysql_query($sql_imag,$conex);
				while ($fsql_imag = mysql_fetch_row($rsql_imag)){
					$ruta= "imagenes/" . $fsql_imag[2];
					list($width, $height) = getimagesize($ruta);
					if ($width < 250){
						$ancho = $width;
					}
					else{
						$ancho = 250;
					}
					echo "<tr><td valign='top'><img src='imagenes/" . $fsql_imag[2] . "' width='" . $ancho . "' border='0'></td></tr>";
					echo "<tr><td height='" . $lon_texto . "'></td></tr>";
				}*/
				?>
            </table></td>
			<td width="10" valign="top" align='center'><table width="10" border="0" cellspacing="0" cellpadding="0">
                <tr>
                  <td height="37" class="guinda_18">&nbsp;</td>
                </tr>
                <tr>
                  <td bgcolor="#660000" height="2"></td>
                </tr>
				</table></td>
          </tr>
		  <tr>
		  <td width="15" align="left" valign="bottom"><br>
          </td>
		  <td width="650" align="left" class='negro_12' colspan='3'>
			<?
			/********************************************
			* Maquetación Ficha v 1.0
			* 18/05/07
			********************************************/
			$texto = $fsql[3];
			//1º contar numero de imagenes que hay en $fsql[3]

			$n_imagenes = substr_count($fsql[3], '<img');
			$pos_imagen=0;
			for ($i=0;$i<$n_imagenes;$i++){
				$pos_imagen = strpos($fsql[3],'<img',$pos_imagen + 1);
				$exist=0;
				$cont=0;
				$imagen = "";
				for ($j=$pos_imagen;$exist == 0;$j++){
					
					$ch=substr($fsql[3],$j,1);
					if($ch == ">") {
						$exist =1;
						$posf_imagen = $j++;
					}
					else{
						$exist =0;
					}
					$imagen .= $ch;
					$cont++;
				}
				$imagen_a = substr($fsql[3],$pos_imagen,$cont);
				$pos_src = strpos($imagen_a,'src="');
				$exist =0;
				$cont=5;
				for ($j=$pos_src + 5;$exist == 0;$j++){
					$ch=substr($imagen_a,$j,1);
					if($ch == "\"") {
						$exist =1;
						$posf_src = $j++;
					}
					else{
						$exist =0;
					}
					//$imagen_src .= $ch;
					$cont++;
				}
				$imagen_a2 = substr($imagen_a,$pos_src,$cont);
				$array_imagen_a = explode('"',$imagen_a2);
				$ruta= $array_imagen_a[1];
				list($width, $height) = getimagesize($ruta);
				if ($width < 400){
						$ancho = $width;
					}
				else{
					$ancho = 400;
				}
				if ($i == 0){
					//Siendo la primera imagen lo que vamos a hacer es ponerla dentro de una tabla con dos <td>, uno para la imagen y otro para la tabla especificaciones (si existe claro)

					$pos_tabla = strpos($fsql[3],'<table');
					if ($pos_tabla === false){
						$texto = str_replace($imagen, "<img src='" . $ruta . "' width='" . $ancho . "' border='0'>", $texto);
					}
					else{
						$pos_fin_tabla = strpos($fsql[3],'</table');
						$pos_fin_tabla += 8;
						$exist = 0;
						for ($j=$pos_tabla;$exist == 0;$j++){
							$ch=substr($fsql[3],$j,1);
							if($ch == ">") {
								$exist =1;
								$posf_tabla = $j++;
							}
							else{
								$exist =0;
							}
							$tabla .= $ch;
							$cont++;
						}
						$contenido_tabla = $pos_fin_tabla - $posf_tabla;
						$contenido_tabla_fuera = $pos_fin_tabla - $pos_tabla;
						$tabla_nueva = "<table border='0' cellspacing='1' cellpadding='1' bgcolor='#FFE2E2'";
						if ($contenido_tabla > 1800){
							$tabla_nueva .= " width='100%'";
						}
						$tabla_nueva .= "><tr><td colspan='2' class='negro_12' align='center'><b>ESPECIFICACIONES</b></td></tr>";
						
						$tabla_vieja_fuera = substr($fsql[3],$pos_tabla,$contenido_tabla_fuera);//Esto es lo que se va a quitar
						
						$tabla_vieja = substr($fsql[3],$posf_tabla + 1,$contenido_tabla - 1);
						$tabla_nueva .= $tabla_vieja . "</td></tr></table>";
						$texto = str_replace($tabla_vieja_fuera, "", $texto);
						if ($contenido_tabla <= 1800){
							$texto = str_replace($imagen, "<table border='0' cellspacing='2' cellpadding='2'><tr><td valign='top'><img src='" . $ruta . "' width='" . $ancho . "' border='0'></td><td>" . $tabla_nueva, $texto);
						}
						else{
							$texto = str_replace($imagen, "<table border='0' cellspacing='2' cellpadding='2'><tr><td valign='top'><img src='" . $ruta . "' width='" . $ancho . "' border='0'></td></tr><tr><td>" . $tabla_nueva, $texto);
						}
						//Quito el strong de delante de la tabla 
						$texto = str_replace("<strong><span style=\"color: windowtext;\"><table","<table",$texto);
						$texto = str_replace("<strong><span style=\"COLOR: windowtext\"><table","<table",$texto);
						$texto = str_replace("</table></span></strong>","</table>",$texto);
						//
					}
				}
				else{
					$texto = str_replace($imagen, "<img src='" . $ruta . "' width='" . $ancho . "' border='0'>", $texto);
				}
			}
			$texto = limpia_cadena($texto);
			echo $texto;
			?>
              </td>
			  <td width='10'></td>
			</tr>
        </table></td>