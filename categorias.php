<?
/**************************************
* Recojo las variables
**************************************/
$metodo="_" . $_SERVER['REQUEST_METHOD'];//Saco el metodo por el que se pasan las variables

/***********************************
* Hago la consulta
***********************************/
if ($cat == '' || $idu == 1){
	$sql = "SELECT * FROM categorias WHERE id = " . $idu;
}
else{
	if ($cat2 == ''){
		$sql = "SELECT * FROM categorias WHERE id = " . $cat;
	}
	else{
		if ($cat3 == ''){
			$sql = "SELECT * FROM categorias WHERE id = " . $cat2;
		}
		else{
			$sql = "SELECT * FROM categorias WHERE id = " . $cat3;
		}
	}
}
$rsql = mysql_query($sql,$conex);
$fsql = mysql_fetch_row($rsql);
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
            <td width="95" height="252" align="left" valign="bottom"><br>
            </td>
            <td width="305" align="right" class="negro_12"><table width="150" border="0" cellspacing="0" cellpadding="0">
                <tr>
                  <td height="37" align="left" valign="bottom" class="guinda_18"><?=$fsql[3];?></td>
                </tr>
                <tr>
                  <td bgcolor="#660000" height="2"></td>
                </tr>
              </table>
                <p class="negro_12">
				<?
				/*************************************************
				* Mostrar el texto de la categoria
				*************************************************/

				if ($idu == 1){
					if ($cat == 0){
						echo $fsql[4];
					}
					else{
						echo $fsql[5];
					}
				}
				else{
					if ($cat3 != ''){
						echo "<form name='formu_ficha' method='post'><input type='hidden' name='pag' value='productos'><input type='hidden' name='pos' value=" . $pos . "><input type='hidden' name='idu' value=" . $idu . "><input type='hidden' name='cat' value=" . $cat . "><input type='hidden' name='cat2' value=" . $cat2 . "><input type='hidden' name='cat3' value=" . $cat3 . "></form>";
						echo "<script language='javascript'>setTimeout('document.formu_ficha.submit()',0)</script>";
					}
					else{
						echo $fsql[4];
					}
				}
				?>
				</p>
                <p class="negro_12">&nbsp;</p></td>
            <td width="25" height="252"><table width="25" border="0" cellspacing="0" cellpadding="0">
                <tr>
                  <td height="37" class="guinda_18">&nbsp;</td>
                </tr>
                <tr>
                  <td bgcolor="#660000" height="2"></td>
                </tr>
            </table></td>
            <td width="250" height="252" valign="top"><table width="250" border="0" cellspacing="0" cellpadding="0">
                <tr>
                  <td height="37" align='left'>
				  <?
				  /********************************************************
					* Hago una SQL para ver si la categoria, tiene productos
					********************************************************/
					if ($cat == '' || $idu == 1){
						$sql_prod = "SELECT * FROM productos WHERE id_categoria = " . $idu;
					}
					else{
						if ($cat2 == ''){
							$sql_prod = "SELECT * FROM productos WHERE id_categoria = " . $cat;
						}
						else{
							if ($cat3 == ''){
								$sql_prod = "SELECT * FROM productos WHERE id_categoria = " . $cat2;
							}
							else{
								$sql_prod = "SELECT * FROM productos WHERE id_categoria = " . $cat3;
							}
						}
					}
					$rsql_prod = mysql_query($sql_prod,$conex);
					$num_prod = mysql_num_rows($rsql_prod);
					if ($num_prod > 0){
						echo "<form name='formu_prod' method='post'><input type='hidden' name='pag' value='productos'><input type='hidden' name='pos' value=" . $pos . "><input type='hidden' name='idu' value=" . $idu . "><input type='hidden' name='cat' value=" . $cat . "><input type='hidden' name='cat2' value=" . $cat2 . "><input type='hidden' name='cat3' value=" . $cat3 . "></form>";
						echo "<a href='#' onClick='document.formu_prod.submit()' class='guinda11'>Ver Productos</a><br>";
					}
				  ?>
				  </td>
                </tr>
                <tr>
                  <td bgcolor="#660000" height="2"></td>
                </tr>
				<!-- aquí van las imagenes de la categoria seleccionada -->
				<?
				if ($cat == '' || $idu == 1){
					$sql_imag = "SELECT * FROM imagenes_categorias WHERE id_categoria = " . $idu;
				}
				else{
					if ($cat2 == ''){
						$sql_imag = "SELECT * FROM imagenes_categorias WHERE id_categoria = " . $cat;
					}
					else{
						if ($cat3 == ''){
							$sql_imag = "SELECT * FROM imagenes_categorias WHERE id_categoria = " . $cat2;
						}
						else{
							$sql_imag = "SELECT * FROM imagenes_categorias WHERE id_categoria = " . $cat3;
						}		
					}
				}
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
					echo "<tr><td height='5'></td></tr>";
				}
				?>
            </table></td>
          </tr>
        </table></td>