<?
	$metodo="_" . $_SERVER['REQUEST_METHOD'];//Saco el metodo por el que se pasan las variables
	$pos = ${$metodo}['pos'];
	

	if ($idu != ''){

		/***************************************************************
		* Saco los valores de las posiciones de los <td> de los submenus
		***************************************************************/

		$lineas_blancas_pre = $pos * 2;
		$lineas_blancas_post = $numero_pestanas - $lineas_blancas_pre;

		/***********************
		* Hago la consulta SQL
		***********************/
		if ($idu == 1){
			$array_subcat[0] = "<span class='blanco_11'><img src='imagenes/flechita3.gif' width='12' height='11'><a href='#' onClick='document.formu.cat.value=0;document.formu.submit()'";
			if ($cat != '' && $cat != 0){
				$array_subcat[0] .= " class='grisrojo11'";
			}
			$array_subcat[0] .= ">Español</a></span><span class='grisrojo_11'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span>";

			$array_subcat[1] = "<span class='blanco_11'><a href='#' onClick='document.formu.cat.value=1;document.formu.submit()'";
			if ($cat != 1){
				$array_subcat[1] .= " class='grisrojo11'";
			}
			$array_subcat[1] .= ">English</a></span><span class='grisrojo_11'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span>";
		}
		else{
			if ($idu == -2){
				$sql = "SELECT * FROM soporte WHERE id_padre = 0";
				$rsql = mysql_query($sql,$conex);
				$j=0;
				while ($fsql=mysql_fetch_row($rsql)){
					$array_subcat[] = "<span class='blanco_11'>";
					if ($j == 0){
						$array_subcat[] .= "&nbsp;&nbsp;&nbsp;&nbsp;<img src='imagenes/flechita3.gif' width='12' height='11'>";
					}
					$array_subcat[] .= "<a href='#' onClick='document.formu_suport.cat_suport.value=" . $fsql[0] . ";document.formu_suport.submit()'";
					if ($cat_suport != $fsql[0]){
						$array_subcat[] .= " class='grisrojo11'";
					}
					$array_subcat[] .=">" . $fsql[3] . "</a></span><span class='grisrojo_11'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span>";
					$j++;
				}
			}
			else{
				if ($idu == -3){
					$sql = "SELECT * FROM distribuidores_categorias ORDER BY id_categoria ASC"; //Esta consulta sacara todos los distribuidores y por ende las categorias que distribuyen
					$rsql = mysql_query($sql,$conex);
					while ($fsql=mysql_fetch_row($rsql)){
						$existe = 0;
						$sql2 = "SELECT * FROM categorias WHERE id = " . $fsql[1];
						$rsql2 = mysql_query($sql2,$conex);
						$fsql2 = mysql_fetch_row($rsql2);
						if ($fsql2[2] == 0){//comparo para ver si es una categoria padre
							//Compruebo que esa categoria no esté ya metida en el array
							for ($z=0;$z<count($array_categoria);$z++){
								if ($existe == 0){
									if ($array_categoria[$z] == $fsql2[0]){
										$existe = 1;
									}
								}
							}
							if ($existe == 0){
								$array_categoria[] = $fsql2[0];
								$array_ncategoria[] = $fsql2[3];
							}
						}
						else{
							$sql3 = "SELECT * FROM categorias WHERE id = " . $fsql2[2];
							$rsql3 = mysql_query($sql3,$conex);
							$fsql3 = mysql_fetch_row($rsql3);
							if ($fsql3[2] == 0){
								//Compruebo que esa categoria no esté ya metida en el array
								for ($z=0;$z<count($array_categoria);$z++){
									if ($existe == 0){
										if ($array_categoria[$z] == $fsql3[0]){
											$existe = 1;
										}
									}
								}
								if ($existe == 0){
									$array_categoria[] = $fsql3[0];
									$array_ncategoria[] = $fsql3[3];
								}
							}
							else{
								$sql4 = "SELECT * FROM categorias WHERE id = " . $fsql3[2];
								$rsql4 = mysql_query($sql4,$conex);
								$fsql4 = mysql_fetch_row($rsql4);
								if ($fsql4[2] == 0){
									//Compruebo que esa categoria no esté ya metida en el array
									for ($z=0;$z<count($array_categoria);$z++){
										if ($existe == 0){
											if ($array_categoria[$z] == $fsql4[0]){
												$existe = 1;
											}
										}
									}
									if ($existe == 0){
										$array_categoria[] = $fsql4[0];
										$array_ncategoria[] = $fsql4[3];
									}
								}
								else{
									$sql5 = "SELECT * FROM categorias WHERE id = " . $fsql4[2];
									$rsql5 = mysql_query($sql5,$conex);
									$fsql5 = mysql_fetch_row($rsql5);
									if ($fsql5[2] == 0){
										//Compruebo que esa categoria no esté ya metida en el array
										for ($z=0;$z<count($array_categoria);$z++){
											if ($existe == 0){
												if ($array_categoria[$z] == $fsql5[0]){
													$existe = 1;
												}
											}
										}
										if ($existe == 0){
											$array_categoria[] = $fsql5[0];
											$array_ncategoria[] = $fsql5[3];
										}
									}
								}
							}
						}
					}

					$j=0;
					for ($i=0;$i<count($array_categoria);$i++){
						$array_subcat[] = "<span class='blanco_11'>";
						if ($j == 0){
							$array_subcat[] .= "&nbsp;&nbsp;&nbsp;&nbsp;<img src='imagenes/flechita3.gif' width='12' height='11'>";
						}
						$array_subcat[] .= "<a href='#' onClick='document.formu_distrib.cat_distrib.value=" . $array_categoria[$i] . ";document.formu_distrib.submit()'";
						if ($cat_suport != $fsql[0]){
							$array_subcat[] .= " class='grisrojo11'";
						}
						$array_subcat[] .=">" . $array_ncategoria[$i] . "</a></span><span class='grisrojo_11'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span>";
						$j++;
					}
				}
				else{
					$sql = "SELECT * FROM categorias WHERE id_padre = " . $idu;
					$rsql = mysql_query($sql,$conex);
					$j=0;
					while ($fsql=mysql_fetch_row($rsql)){
						$array_subcat[] = "<span class='blanco_11'>";
						if ($j == 0){
							$array_subcat[] .= "<img src='imagenes/flechita3.gif' width='12' height='11'>";
						}
						$array_subcat[] .= "<a href='#' onClick='document.formu.cat.value=" . $fsql[0] . ";document.formu.submit()'";
						if ($cat != $fsql[0]){
							$array_subcat[] .= " class='grisrojo11'";
						}
						$array_subcat[] .=">" . $fsql[3] . "</a></span><span class='grisrojo_11'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span>";
						$j++;
					}
				}
			}
		}

		//muestro el submenu
		if ($idu > 0){
			echo "<tr align='center'>";
			for ($i=0;$i<$lineas_blancas_pre;$i++){
				echo "<td height='5' bgcolor='#FFFFFF'></td>";
			}
			echo "<td height='5' bgcolor='#9A1000'></td>";
			echo "<td height='5' colspan='" . $lineas_blancas_post . "' bgcolor='#FFFFFF'></td></tr>";
			
			echo "<tr align='center'>";
			for ($i=0;$i<$lineas_blancas_pre;$i++){
				echo "<td height='15' bgcolor='#FFFFFF'>&nbsp;</td>";
			}
			echo "<td height='15' bgcolor='#9A1000'>&nbsp;</td>";
			echo "<td height='15' colspan='" . $lineas_blancas_post . "' align='left' valign='middle' bgcolor='#9A1000'>";
			echo "<form name='formu' method='post'><input type='hidden' name='pag' value='categorias'><input type='hidden' name='pos' value=" . $pos . "><input type=hidden name='idu' value=" . $idu . "><input type='hidden' name='cat' value=''></form>";
			for ($i=0;$i<count($array_subcat);$i++){
				echo $array_subcat[$i];
			}
			echo "</td></tr>";
		}
		else{
			if ($_SESSION['valor_bt'] != '' || $idu == -3){
				echo "<tr align='center'>";
				for ($i=0;$i<$lineas_blancas_pre;$i++){
					echo "<td height='5' bgcolor='#FFFFFF'></td>";
				}
				echo "<td height='5' bgcolor='#9A1000'></td>";
				echo "<td height='5' colspan='" . $lineas_blancas_post . "' bgcolor='#FFFFFF'></td></tr>";
				
				echo "<tr align='center'>";
				/*for ($i=0;$i<$lineas_blancas_pre;$i++){
					echo "<td height='15' bgcolor='#FFFFFF'>&nbsp;</td>";
				}
				echo "<td height='15' bgcolor='#9A1000'>&nbsp;</td>";*/
				echo "<td height='15' colspan='" . $lineas_blancas_pre . "' align='left' valign='middle' bgcolor='#9A1000'>";
				if ($idu == -2){
					echo "<form name='formu_suport' method='post'><input type='hidden' name='pag' value='soporte'><input type='hidden' name='pos' value=" . $pos . "><input type=hidden name='idu' value=" . $idu . "><input type='hidden' name='cat_suport' value=''></form>";
				}
				else{
					echo "<form name='formu_distrib' method='post'><input type='hidden' name='pag' value='distribuidores'><input type='hidden' name='pos' value=" . $pos . "><input type=hidden name='idu' value=" . $idu . "><input type='hidden' name='cat_distrib' value=''></form>";				
				}
				for ($i=0;$i<count($array_subcat);$i++){
					echo $array_subcat[$i];
				}
				echo "</td>";
				echo "<td height='15' bgcolor='#9A1000'>&nbsp;</td>";
				for ($i=0;$i<$lineas_blancas_post;$i++){
					echo "<td height='15' bgcolor='#FFFFFF'>&nbsp;</td>";
				}
				echo "</tr>";
			}
		}
	}
?>