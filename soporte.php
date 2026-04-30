<?
/**************************************
* Recojo las variables
**************************************/
$metodo="_" . $_SERVER['REQUEST_METHOD'];//Saco el metodo por el que se pasan las variables

/************************************
* Comprobacion login usuario
************************************/
$error="";
$user=$_POST["usuario"];
$passwd=$_POST["password"];
if (isset($user)){
	if (isset($passwd)){
		//Si hay usuario y contraseña, hacemos la consulta
		$user=trim($user);
		$passwd=trim($passwd);
		$passwd=md5($passwd);
		$consulta="SELECT * from socios where usuario = '$user' and password = '$passwd'";
		$resultado=mysql_query($consulta,$conex);
		$numres=mysql_num_rows($resultado);
		//Vemos si es correcto
		if ($numres > 0){
			$fila=mysql_fetch_row($resultado);
			//Para securizar esto, he generado al meter los usuarios un codigo de 8 digitos que es el que pasamos ahora
			echo "<form name='formu_access' method=post><input type='hidden' name='pag' value='soporte'><input type=hidden name=id value=$fila[0]><input type=hidden name=codigo value=$fila[12]><input type=hidden name=idu value=" . $idu . "><input type=hidden name=pos value=" . $pos . "></form>";
			echo "<script language=javascript>document.formu_access.submit()</script>";
		}
		else{
			$error = $error . "El usuario o la contraseña es incorrecta <br>";
		}
	}
	else{
		$error = $error . "La contraseña está vacia <br>";
	}		 
}



/***********************************
* Hago la consulta
***********************************/

?>

<!--foto izquierda-->
        <td width="104">
		<?
		$imagenes_columnas = array ("imagenes/izq_1quienes.gif","imagenes/izq_2instrumentos.jpg","imagenes/izq_3sonido.jpg","imagenes/izq_4video.jpg","imagenes/izq_5decoracion.jpg","imagenes/izq_1quienes.gif","imagenes/izq_6soporte.jpg","imagenes/izq_1quienes.gif");
		?>
		<img src=<?=$imagenes_columnas[$pos];?> width="104" height="311"></td>
        <td width="675" height="283" align="left">
		<!--fin foto izquierda-->
		<?
		if ($cat_suport != ''){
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
                  <td height="37" align="left" valign="bottom" class="guinda_18">Soporte</td>
                </tr>
                <tr>
                  <td bgcolor="#660000" height="2"></td>
                </tr>
              </table>
				<?
				if ($_SESSION['valor_bt'] != ''){
					if ($cat_suport == ''){
						echo "<p class='negro_12'>Bienvenid@ <b>" . $_SESSION['nombre_bt'] . "</b>. Mediante el menú de arriba podrá navegar por las distintas categorias y descargar los manuales que desee.</p>";
						
					}
					else{
						if ($cat_suport2 == ''){
							$sql = "SELECT * FROM soporte WHERE id = " . $cat_suport;
						}
						else{
							if ($cat_suport3 == ''){
								$sql = "SELECT * FROM soporte WHERE id = " . $cat_suport2;
							}
							else{
								$sql = "SELECT * FROM soporte WHERE id = " . $cat_suport3;
							}
						}
						$rsql = mysql_query($sql,$conex);
						$fsql = mysql_fetch_row($rsql);
						echo "<p class='guinda_18'>" . $fsql[3] . "</p>";
						echo "<p class='negro_12'>" . $fsql[4] . "</p>";
					}
					
				?>
				<p class="negro_12">&nbsp;</p></td>
            <td width="25" height="252"><table width="25" border="0" cellspacing="0" cellpadding="0">
                <tr>
                  <td height="37" class="guinda_18">&nbsp;</td>
                </tr>
                <tr>
                  <td bgcolor="#660000" height="2"></td>
                </tr>
            </table>
			<?
				}
			
				else{
				?>
				<!-- aqui va el formulario para el caso que no se haya logueado -->
				<table width="305"  border="0" cellspacing="0" cellpadding="1">
				<form name='formu_soporte' method='post'><input type='hidden' name='pag' value='soporte'><input type='hidden' name='idu' value=<?=$idu;?>><input type='hidden' name='pos' value=<?=$pos;?>>
				<tr align="right">
                  <td width="192" class="negro_12">Usuario:</td>
                  <td width="12">&nbsp;</td>
                  <td width="95"><input name="usuario" type="text" size="15" maxlength="10"></td>
                </tr>
                <tr align="right">
                  <td width="192" height="10"></td>
                  <td height="10"></td>
                  <td width="95" height="10"></td>
                </tr>
                <tr align="right">
                  <td class="negro_12">Contraseña:</td>
                  <td>&nbsp;</td>
                  <td><input name="password" type="password" size="15" maxlength="10"></td>
                </tr>
				<tr align="right">
                  <td>&nbsp;</td>
                  <td>&nbsp;</td>
                  <td>&nbsp;</td>
                </tr>
                <tr align="right">
                  <td width="192">&nbsp;</td>
                  <td>&nbsp;</td>
                  <td width="95"><input name="Submit" type="submit" class="botones" value="enviar"></td>
                </tr>
				</form>
				<tr align="right">
                  <td colspan=3 class='grisrojo_11'><?=$error;?></td>
                </tr>
              </table>
			  <!-- fin formulario -->
                <p class="negro_12">&nbsp;</p></td>
            <td width="25" height="252"><table width="25" border="0" cellspacing="0" cellpadding="0">
                <tr>
                  <td height="37" class="guinda_18">&nbsp;</td>
                </tr>
                <tr>
                  <td bgcolor="#660000" height="2"></td>
                </tr>
            </table>
			<?
				}
			?>
			</td>
            <td width="250" height="252" valign="top"><table width="250" border="0" cellspacing="0" cellpadding="0">
                <tr>
                  <td height="37" class="guinda_18">&nbsp;</td>
                </tr>
                <tr>
                  <td bgcolor="#660000" height="2"></td>
                </tr>
				<!-- aquí van las imagenes de la categoria seleccionada -->
				<?
				if ($_SESSION['valor_bt'] != ''){
					//aqui se van a mostrar las descargas
					if ($cat_suport == ''){
						//$sql_imag = "SELECT * FROM imagenes_categorias WHERE id_categoria = " . $idu;
					}
					else{
						if ($cat_suport2 == ''){
							$sql_desc = "SELECT * FROM descargas WHERE id_soporte = " . $cat_suport;
						}
						else{
							if ($cat_suport3 == ''){
								$sql_desc = "SELECT * FROM descargas WHERE id_soporte = " . $cat_suport2;
							}
							else{
								$sql_desc = "SELECT * FROM descargas WHERE id_soporte = " . $cat_suport3;
							}
						}
						$rsql_desc = mysql_query($sql_desc,$conex);
						if (mysql_num_rows($rsql_desc) > 0){
							echo "<tr><td class='guinda_18'>Descargas</td></tr>";
							echo "<tr><td height='10'></td></tr>";

							while ($fsql_desc=mysql_fetch_row($rsql_desc)){
								$ruta="descargas/". $fsql_desc[4];
								echo "<tr><td><img src='imagenes/flechita3.gif' width='12' height='11'>&nbsp;&nbsp;<a href='#' onClick='archivo(\"" . $ruta . "\")' class='guinda11'>" . $fsql_desc[3] . "</a></td></tr>";
								echo "<tr><td height='5'></td></tr>";
							}
						}
					} 
					?>
				<tr>
				
				</tr>
					<?
				}
				else{
				?>
				<tr>
				<td valign="top"><img src="imagenes/fot_6soporte.jpg" width="250" height="160"></td>
				</tr>
				<?
					}
				?>
            </table></td>
          </tr>
        </table></td>