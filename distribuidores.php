<?
/**************************************
* Recojo las variables
**************************************/
$metodo="_" . $_SERVER['REQUEST_METHOD'];//Saco el metodo por el que se pasan las variables
$distrib = ${$metodo}['distrib'];
$numnot = ${$metodo}['numnot'];
$cont=0;
define('LIMITE', 10);
if ($numnot == ''){
	$numnot = 1;
}
$provincia = ${$metodo}['provincia'];
$sql_anad = "";
//$mensaje = "Viendo: Todos";
if ($provincia != '' && $provincia != 0){
	$sql_anad = " AND distribuidores.id_provincia = " . $provincia;
}
/***********************************
* Hago la consulta
***********************************/
if ($cat_distrib == ''){
	//$sql = "SELECT * FROM categorias WHERE id = " . $idu;
	//SELECT * FROM distribuidores INNER JOIN distribuidores_categorias ON distribuidores.id = distribuidores_categorias.id_distribuidor WHERE distribuidores_categorias.id_categoria = 
}
else{
	$campol = "distribuidores_categorias.id_categoria";
	$limitador = "=";
	$segunda = $sql_anad;
	$innerjoin = " INNER JOIN distribuidores_categorias ON distribuidores.id = distribuidores_categorias.id_distribuidor";
	$tabla = "distribuidores";
	if ($cat_distrib2 == ''){
		$sql = "SELECT * FROM distribuidores INNER JOIN distribuidores_categorias ON distribuidores.id = distribuidores_categorias.id_distribuidor WHERE distribuidores_categorias.id_categoria = " . $cat_distrib . $sql_anad . " ORDER BY distribuidores.nombre ASC";
		$condicionl = $cat_distrib;
		$sql_cat = "SELECT * FROM categorias WHERE id = " . $cat_distrib;
	}
	else{
		if ($cat_distrib3 == ''){
			$sql = "SELECT * FROM distribuidores INNER JOIN distribuidores_categorias ON distribuidores.id = distribuidores_categorias.id_distribuidor WHERE distribuidores_categorias.id_categoria = " . $cat_distrib2 . $sql_anad . " ORDER BY distribuidores.nombre ASC";
			$condicionl = $cat_distrib2;
			$sql_cat = "SELECT * FROM categorias WHERE id = " . $cat_distrib2;
		}
		else{
			if ($cat_distrib4 == ''){
				$sql = "SELECT * FROM distribuidores INNER JOIN distribuidores_categorias ON distribuidores.id = distribuidores_categorias.id_distribuidor WHERE distribuidores_categorias.id_categoria = " . $cat_distrib3 . $sql_anad . " ORDER BY distribuidores.nombre ASC";			
				$condicionl = $cat_distrib3;
				$sql_cat = "SELECT * FROM categorias WHERE id = " . $cat_distrib3;
			}
			else{
				$sql = "SELECT * FROM distribuidores INNER JOIN distribuidores_categorias ON distribuidores.id = distribuidores_categorias.id_distribuidor WHERE distribuidores_categorias.id_categoria = " . $cat_distrib4 . $sql_anad . " ORDER BY distribuidores.nombre ASC";
				$condicionl = $cat_distrib4;
				$sql_cat = "SELECT * FROM categorias WHERE id = " . $cat_distrib4;
			}
		}
	}
	$rsql = mysql_query($sql,$conex);
	$paginada= paginacion ($numnot, $campol, $limitador, $condicionl, $segunda, $innerjoin,'',$tabla);
	$arraydatos=split(';', $paginada);
	if ($arraydatos[5] == 0){
		$mensaje1 .="No hay resultados";
	}
	else{
		$mensaje1 .="Del " . $arraydatos[0] . " al " . $arraydatos[1] . " de " . $arraydatos[5] . "";
	}
	$nsql = mysql_num_rows($rsql);
	$nohay = 1;
	$rsql_cat = mysql_query($sql_cat,$conex);
	$fsql_cat = mysql_fetch_row($rsql_cat);
	if (strlen($fsql_cat[3]) >= 20){
		$string=split(" ",$fsql_cat[3]);
		$string_ok = substr_replace($string[0],'.',1,strlen($string[0]));
		$categoria = $string_ok . " " . $string[1];
	}
	else{
		$categoria = $fsql_cat[3];
	}
}

?>

<!--foto izquierda-->
        <td width="104">
		<?
		$imagenes_columnas = array ("imagenes/izq_1quienes.gif","imagenes/izq_2instrumentos.jpg","imagenes/izq_3sonido.jpg","imagenes/izq_4video.jpg","imagenes/izq_5decoracion.jpg","imagenes/izq_1quienes.gif","imagenes/izq_6soporte.jpg","imagenes/izq_1quienes.gif");
		?>
		<img src=<?=$imagenes_columnas[$pos];?> width="104" height="311"></td>
        <td width="675" height="283" align="right">
		<!--fin foto izquierda-->
		<?
		if ($cat_distrib != ''){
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
                  <td height="37" align="left" valign="bottom" class="guinda_18">Distribuidores<br><?=$categoria;?></td>
                </tr>
                <tr>
                  <td bgcolor="#660000" height="2"></td>
                </tr>
              </table>
                <p class="negro_12">
				<table border='0' cellspacing='0' cellpadding='0' width='305'>
				<?
				if ($nsql > 0 || $provincia != ''){
				?>
				<form name='formu_d2' method='post'><input type='hidden' name='pag' value='distribuidores'><input type='hidden' name='pos' value=<?=$pos;?>><input type='hidden' name='idu' value=<?=$idu;?>><input type='hidden' name='cat_distrib' value=<?=$cat_distrib;?>><input type='hidden' name='cat_distrib2' value=<?=$cat_distrib2;?>><input type='hidden' name='cat_distrib3' value=<?=$cat_distrib3;?>><input type='hidden' name='cat_distrib4' value=<?=$cat_distrib4;?>>
				<tr><td class='negro_12' align='left' colspan=2><b>Provincia</b>&nbsp;&nbsp;<select name='provincia' onChange='document.formu_d2.submit()'><option value='0'>- Todas -</option>
				<?
				$sql_provincia = "SELECT * FROM provincias WHERE id_pais = 1 ORDER BY nombre ASC";
				$rsql_provincia = mysql_query($sql_provincia,$conex);
				while ($fsql_provincia=mysql_fetch_row($rsql_provincia)){
					echo "<option value=" . $fsql_provincia[0];
					if ($fsql_provincia[0] == $provincia){
						echo " selected";
						//$mensaje = "Viendo: " . $fsql_provincia[2];
					}
					echo ">" . $fsql_provincia[2] . "</option>";
				}
				echo "</select>";
				?>
				</td></tr></form>
				
				<tr><td height=10></td></tr>
				<tr><td class="negro_12" colspan='2' align=left><?=$mensaje1;?></td></tr>
				<form name='formu_d' method='post'><input type='hidden' name='pag' value='distribuidores'><input type='hidden' name='pos' value=<?=$pos;?>><input type='hidden' name='idu' value=<?=$idu;?>><input type='hidden' name='cat_distrib' value=<?=$cat_distrib;?>><input type='hidden' name='cat_distrib2' value=<?=$cat_distrib2;?>><input type='hidden' name='cat_distrib3' value=<?=$cat_distrib3;?>><input type='hidden' name='cat_distrib4' value=<?=$cat_distrib4;?>><input type='hidden' name='distrib' value=''><input type='hidden' name='provincia' value=<?=$provincia;?>><input type='hidden' name='numnot' value=<?=$numnot;?>></form>
				<?
				//echo $sql;
				if ($cat_distrib != ''){
					while($fsql = mysql_fetch_row($rsql)){
						if ($cont >= $arraydatos[2] && $cont < $arraydatos[3]){
							echo "<tr><td width='12'><img src='imagenes/flechita3.gif' width='12' height='11'></td><td class='negro_12' align=left height=21><a href='#' onClick='document.formu_d.distrib.value=" . $fsql[0] . ";document.formu_d.submit()' class='guinda11'>" . $fsql[1] . "</a></td></tr>";
							echo "<tr><td colspan='2' height='10'></td></tr>";
						}
						$cont++;
					}
				}
				
				//Saco el numero de paginas
				echo "<tr><td align=center colspan=2 height='31'><span class='paginado'>";
				echo "<form name='f_paginada' method='post'><input type='hidden' name='pag' value='distribuidores'><input type='hidden' name='pos' value=" .$pos . "><input type='hidden' name='idu' value=" . $idu . "><input type='hidden' name='cat_distrib' value=" . $cat_distrib . "><input type='hidden' name='cat_distrib2' value=" . $cat_distrib2 . "><input type='hidden' name='cat_distrib3' value=" . $cat_distrib3 . "><input type='hidden' name='cat_distrib4' value=" . $cat_distrib4 . "><input type='hidden' name='distrib' value=''><input type='hidden' name='provincia' value=" . $provincia . "><input type='hidden' name='numnot' value=''></form>";
				for ($pagina=1;$pagina <= $arraydatos[4];$pagina++){
					if ($pagina == $numnot){
						echo "$pagina | ";
					}
					else{
						echo "<a href='#' onClick='document.f_paginada.numnot.value=" . $pagina . ";document.f_paginada.submit()' class='paginado'>$pagina</a> | ";
					}
				}
				echo "</span></td></tr>";
				}
				else{
					$sql_hay = "SELECT DISTINCT distribuidores_categorias.id_categoria, categorias.id_nivel, categorias.id_padre, categorias.nombre FROM distribuidores_categorias INNER JOIN categorias ON distribuidores_categorias.id_categoria = categorias.id";
					$rsql_hay = mysql_query($sql_hay,$conex);
					echo "<form name='formu_hay' method='post'><input type='hidden' name='pag' value='distribuidores'><input type='hidden' name='pos' value=" .$pos . "><input type='hidden' name='idu' value=" . $idu . "><input type='hidden' name='cat_distrib' value=''><input type='hidden' name='cat_distrib2' value=''><input type='hidden' name='cat_distrib3' value=''><input type='hidden' name='cat_distrib4' value=''><input type='hidden' name='distrib' value=''></form>";
					while ($fsql_hay=mysql_fetch_row($rsql_hay)){
						$enlace ="";
						switch($fsql_hay[1]){
							case 1:
								$enlace .= "document.formu_hay.cat_distrib.value=" . $fsql_hay[0];
							break;
							case 2:
								$enlace .= "document.formu_hay.cat_distrib.value=" . $fsql_hay[2];
								$enlace .= ";document.formu_hay.cat_distrib2.value=" . $fsql_hay[0];
							break;
							case 3:
								$sql_comp = "SELECT * FROM categorias WHERE id = " . $fsql_hay[2];
								$rsql_comp = mysql_query($sql_comp,$conex);
								$fsql_comp = mysql_fetch_row($rsql_comp);
								$enlace .= "document.formu_hay.cat_distrib.value=" . $fsql_comp[2];
								$enlace .= ";document.formu_hay.cat_distrib2.value=" . $fsql_hay[2];
								$enlace .= ";document.formu_hay.cat_distrib3.value=" . $fsql_hay[0];
							break;
							case 4:
								$sql_comp = "SELECT * FROM categorias WHERE id = " . $fsql_hay[2];
								$rsql_comp = mysql_query($sql_comp,$conex);
								$fsql_comp = mysql_fetch_row($rsql_comp);

								$sql_comp2 = "SELECT * FROM categorias WHERE id = " . $fsql_comp[2];
								$rsql_comp2 = mysql_query($sql_comp2,$conex);
								$fsql_comp2 = mysql_fetch_row($rsql_comp2);
								$enlace .= "document.formu_hay.cat_distrib.value=" . $fsql_comp2[0];
								$enlace .= ";document.formu_hay.cat_distrib2.value=" . $fsql_comp[2];
								$enlace .= ";document.formu_hay.cat_distrib3.value=" . $fsql_hay[2];
								$enlace .= ";document.formu_hay.cat_distrib4.value=" . $fsql_hay[0];
							break;
						}
						$texto_hay .= "<a href='#' onClick='" . $enlace . ";document.formu_hay.submit()' class='guinda11'>" . $fsql_hay[3] . "</a><br>&nbsp;<br> ";
						
					}
					//$texto_hay = substr($texto_hay,0,strlen($texto_hay)-11);
					echo "<tr><td colspan=2 class='negro_12'>No hay distribuidores para este apartado, hay distribuidores en los apartados:</td></tr>";
					echo "<tr><td colspan='2'><br>" . $texto_hay . "</td></tr>";
				}
				?>
				</table>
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
                  <td height="37" class="guinda_18">&nbsp;</td>
                </tr>
                <tr>
                  <td bgcolor="#660000" height="2"></td>
                </tr>
				<tr><td height='5'></td></tr>
				<tr><td align='left'>
				<!-- aquí van la descripcion de la categoria -->
				<?
				if ($distrib != ''){
					echo "<table border='0' cellspacing='0' cellpadding='0' width='250'>";
					$sql_dis = "SELECT * FROM distribuidores WHERE id = " . $distrib;
					$rsql_dis = mysql_query($sql_dis,$conex);
					$fsql_dis = mysql_fetch_row($rsql_dis);

					$sql_prov = "SELECT * FROM provincias INNER JOIN paises ON provincias.id_pais = paises.id WHERE provincias.id = " . $fsql_dis[5];
					$rsql_prov = mysql_query($sql_prov);
					$fsql_prov = mysql_fetch_row($rsql_prov);
					echo "<tr><td><img src='imagenes/flechita3.gif' width='12' height='11'></td><td class='negro_12'><b>" . $fsql_dis[1] . "</b></td></tr>";
					echo "<tr><td></td><td class='negro_12'><b>Direccion:</b> " . $fsql_dis[2] . "</td></tr>";
					echo "<tr><td></td><td class='negro_12'>" . $fsql_dis[4] . " " . $fsql_dis[3] . "</td></tr>";
					echo "<tr><td></td><td class='negro_12'>" . $fsql_prov[2] . " - " . $fsql_prov[4] . "</td></tr>";
					echo "<tr><td></td><td class='negro_12'><b>Telf:</b> " . $fsql_dis[6] . "</td></tr>";
					echo "<tr><td></td><td class='negro_12'><b>Fax:</b> " . $fsql_dis[8] . "</td></tr>";
					echo "<tr><td></td><td class='negro_12'><b>Email:</b> " . $fsql_dis[7] . "</td></tr>";
					echo "</table>";
				}
				?>
				</td></tr>
				
            </table></td>
          </tr>
        </table></td>