<?
/**************************************
* Recojo las variables
**************************************/
$metodo="_" . $_SERVER['REQUEST_METHOD'];//Saco el metodo por el que se pasan las variables

/***********************************
* Hago la consulta
***********************************/
if ($cat == '' || $idu == 1){
	$sql_prod = "SELECT * FROM productos WHERE id_categoria = " . $idu;
	$sql = "SELECT * FROM categorias WHERE id = " . $idu;
}
else{
	if ($cat2 == ''){
		$sql_prod = "SELECT * FROM productos WHERE id_categoria = " . $cat;
		$sql = "SELECT * FROM categorias WHERE id = " . $cat;
	}
	else{
		if ($cat3 == ''){
			$sql_prod = "SELECT * FROM productos WHERE id_categoria = " . $cat2;
			$sql = "SELECT * FROM categorias WHERE id = " . $cat2;
		}
		else{
			$sql_prod = "SELECT * FROM productos WHERE id_categoria = " . $cat3;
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
            <td width="305" align="right"><table width="150" border="0" cellspacing="0" cellpadding="0">
                <tr>
                  <td height="37" align="left" valign="bottom" class="guinda_18">Productos<br><?=$fsql[3];?></td>
                </tr>
                <tr>
                  <td bgcolor="#660000" height="2"></td>
                </tr>
              </table>
                <p class="negro_12"></p>
				<table border='0' cellspacing='0' cellpadding='0' width='305'>
				<form name='formu_productos' method='post'><input type='hidden' name='pag' value='ficha'><input type='hidden' name='pos' value=<?=$pos;?>><input type='hidden' name='idu' value=<?=$idu;?>><input type='hidden' name='cat' value=<?=$cat;?>><input type='hidden' name='cat2' value=<?=$cat2;?>><input type='hidden' name='cat3' value=<?=$cat3;?>><input type='hidden' name='prod' value=''></form>
				<?
				$rsql_prod = mysql_query($sql_prod,$conex);
				while ($fsql_prod=mysql_fetch_row($rsql_prod)){
					$sql_imag = "SELECT * FROM imagenes_productos WHERE id_producto = " . $fsql_prod[0] . " ORDER BY id ASC";
					$rsql_imag = mysql_query($sql_imag,$conex);
					if (mysql_num_rows($rsql_imag) > 0){
						$fsql_imag = mysql_fetch_row($rsql_imag);
						$ruta= "imagenes/subidas/" . $fsql_imag[2];
						list($width, $height) = getimagesize($ruta);
						if ($width < 150){
							$ancho = $width;
						}
						else{
							$ancho = 150;
						}
						$imagen = "<img src='imagenes/subidas/" . $fsql_imag[2] . "' border='0' width='" . $ancho . "'>";
					}
					else{
						$imagen = "<img src='imagenes/nodisponible.gif' border='0' width='150'>";
					}
					
					echo "<tr><td width='12' height='16' align=left><img src='imagenes/flechita3.gif' border='0' width='12' height='11'></td><td class='negro_12' align=left>" . $fsql_prod[2] . "</td><td rowspan=2>" . $imagen . "</td></tr>";
					echo "<tr><td class='negro_12' valign=top colspan='2'><a href='#' onClick='document.formu_productos.prod.value=" . $fsql_prod[0] . ";document.formu_productos.submit()' class='guinda11'>Ver Ficha</a></td></tr>";
				}
				
				?>
				</table>
				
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
                  <td height="37" class="guinda_18">&nbsp;</td>
                </tr>
                <tr>
                  <td bgcolor="#660000" height="2"></td>
                </tr>
				<!-- aquí van las imagenes de la categoria seleccionada -->
				
				
				<tr><td valign='top'>&nbsp;</td></tr>
				
				
            </table></td>
          </tr>
        </table></td>