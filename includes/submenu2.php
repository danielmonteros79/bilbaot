<?
	$metodo="_" . $_SERVER['REQUEST_METHOD'];//Saco el metodo por el que se pasan las variables
	$pos = ${$metodo}['pos'];

	/***************************************************************
	* Saco los valores de las posiciones de los <td> de los submenus
	***************************************************************/

	$lineas_blancas_pre = $pos * 2;
	$lineas_blancas_post = $numero_pestanas - $lineas_blancas_pre;
if ($cat_suport != ''){
	$sql2 = "SELECT * FROM soporte WHERE id_padre = " . $cat_suport;
	$rsql2 = mysql_query($sql2,$conex);
	$j=0;
	while ($fsql2=mysql_fetch_row($rsql2)){
		$array_subcat2[] = "<span class='blanco_11'>";
		if ($j == 0){
			$array_subcat2[] .= "<img src='imagenes/flechita3.gif' width='12' height='11'>";
		}
		$array_subcat2[] .= "<a href='#' onClick='document.formu_catsuport.cat_suport2.value=" . $fsql2[0] . ";document.formu_catsuport.submit()'";
		if ($cat_suport2 != $fsql2[0]){
			$array_subcat2[] .= " class='grisrojo11'";
		}
		$array_subcat2[] .=">" . $fsql2[3] . "</a></span><span class='grisrojo_11'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span>";
		$j++;
	}	
	if (count($array_subcat2) > 0){
		//muestro el submenu
		echo "<table width='675' height='21' border='0' cellpadding='0' cellspacing='0'>";
		echo "<tr align='center' bgcolor='#ffffff'>";
		
		for ($i=0;$i<$pos;$i++){
			echo "<td height='1' width='80' bgcolor='#7A2920'></td>";
			echo "<td height='1' width='5' bgcolor='#7A2920'></td>";
		}
		echo "<td height='1' width='80' bgcolor='#7A2920'></td>";
		for ($i=0;$i<$lineas_blancas_post;$i++){
			echo "<td height=1 width=80 bgcolor='#ffffff' class='pixel'>&nbsp;</td>";
		}
		echo "<tr align='center'>";
		echo "<td width='28' height='20' align='left' valign='middle' bgcolor='#9A1000'>&nbsp;</td>";
		echo "<td height='20' colspan=" . $pos * 2 . " align='left' valign='middle' bgcolor='#9A1000'>";
		
		echo "<form name='formu_catsuport' method='post'><input type='hidden' name='pag' value='soporte'><input type='hidden' name='pos' value=" . $pos . "><input type=hidden name='idu' value=" . $idu . "><input type='hidden' name='cat_suport' value=" . $cat_suport . "><input type='hidden' name='cat_suport2' value=''></form>";
		for ($i=0;$i<count($array_subcat2);$i++){
			echo $array_subcat2[$i];
		}
		echo "</td>";
		echo "</tr>";
		if ($cat_suport2 != ''){
				echo "<tr align='center'><td bgcolor='#FFFFFF'>&nbsp;</td>";
				echo "<td bgcolor='#FFFFFF'>&nbsp;</td>";
				echo "<td>&nbsp;</td>";
				echo "<td align='left' valign='middle'>&nbsp;</td>";
				echo "<td align='left' valign='middle'>";
				
				/*************************************************
				* Hago la consulta para las ultimas subcategorias
				*************************************************/
				$sql3 = "SELECT * FROM soporte WHERE id_padre = " . $cat_suport2;
				$rsql3 = mysql_query($sql3,$conex);
				echo "<form name='formu_catsuport2' method='post'><input type='hidden' name='pag' value='soporte'><input type='hidden' name='pos' value=" . $pos . "><input type=hidden name='idu' value=" . $idu . "><input type='hidden' name='cat_suport' value=" . $cat_suport . "><input type='hidden' name='cat_suport2' value=" . $cat_suport2 . "><input type='hidden' name='cat_suport3' value=''></form>";
				while ($fsql3=mysql_fetch_row($rsql3)){
					echo "<a href='#' onClick='document.formu_catsuport2.cat_suport3.value=" . $fsql3[0] . ";document.formu_catsuport2.submit()' class='guinda11'>" . $fsql3[3] . "</a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
				}	
				echo "</td></tr>";
			}
			echo "</table>";
	}
}
else{
	if ($cat_distrib != ''){
		$sql2 = "SELECT * FROM categorias WHERE id_padre = " . $cat_distrib;
		$rsql2 = mysql_query($sql2,$conex);
		$j=0;
		while ($fsql2=mysql_fetch_row($rsql2)){
			$tiene=0;
			//Tengo que filtrar aquellas categorias que tienen distribuidores o que sus categorias hijas tengan distribuidores
			$sql_comp = "SELECT * FROM distribuidores_categorias WHERE id_categoria = " . $fsql2[0];
			$rsql_comp = mysql_query($sql_comp,$conex);
			if (mysql_num_rows($rsql_comp) > 0){
				$tiene = 1;
			}
			else{
				$sql_comp2 = "SELECT * FROM categorias INNER JOIN distribuidores_categorias ON categorias.id = distribuidores_categorias.id_categoria WHERE categorias.id_padre = " . $fsql2[0];
				$rsql_comp2 = mysql_query($sql_comp2,$conex);
				if (mysql_num_rows($rsql_comp2) > 0){
					$tiene = 1;
				}
				else{
					$sql_comp3 = "SELECT * FROM categorias WHERE id_padre = " . $fsql2[0];
					$rsql_comp3 = mysql_query($sql_comp3,$conex);
					while ($fsql_comp3=mysql_fetch_row($rsql_comp3)){
						if ($tiene == 0){
							$sql_comp4 = "SELECT * FROM categorias INNER JOIN distribuidores_categorias ON categorias.id = distribuidores_categorias.id_categoria WHERE categorias.id_padre = " . $fsql_comp3[0];
							$rsql_comp4 = mysql_query($sql_comp4,$conex);
							if (mysql_num_rows($rsql_comp4) > 0){
								$tiene = 1;	
							}
						}
					}
				}
			}
			if ($tiene == 1){
				$array_subcat2[] = "<span class='blanco_11'>";
				if ($j == 0){
					$array_subcat2[] .= "<img src='imagenes/flechita3.gif' width='12' height='11'>";
				}
				$array_subcat2[] .= "<a href='#' onClick='document.formu_catdistrib.cat_distrib2.value=" . $fsql2[0] . ";document.formu_catdistrib.submit()'";
				if ($cat_distrib2 != $fsql2[0]){
					$array_subcat2[] .= " class='grisrojo11'";
				}
				$array_subcat2[] .=">" . $fsql2[3] . "</a></span><span class='grisrojo_11'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span>";
				$j++;
			}
		}	
		if (count($array_subcat2) > 0){
			//muestro el submenu
			echo "<table width='675' height='21' border='0' cellpadding='0' cellspacing='0'>";
			echo "<tr align='center' bgcolor='#ffffff'>";
			
			for ($i=0;$i<$pos;$i++){
				echo "<td height='1' width='80' bgcolor='#7A2920'></td>";
				echo "<td height='1' width='5' bgcolor='#7A2920'></td>";
			}
			echo "<td height='1' width='80' bgcolor='#7A2920'></td>";
			for ($i=0;$i<$lineas_blancas_post;$i++){
				echo "<td height=1 width=80 bgcolor='#ffffff' class='pixel'>&nbsp;</td>";
			}
			echo "<tr align='center'>";
			echo "<td width='28' height='20' align='left' valign='middle' bgcolor='#9A1000'>&nbsp;</td>";
			echo "<td height='20' colspan=" . $pos * 2 . " align='left' valign='middle' bgcolor='#9A1000'>";
			
			echo "<form name='formu_catdistrib' method='post'><input type='hidden' name='pag' value='distribuidores'><input type='hidden' name='pos' value=" . $pos . "><input type=hidden name='idu' value=" . $idu . "><input type='hidden' name='cat_distrib' value=" . $cat_distrib . "><input type='hidden' name='cat_distrib2' value=''></form>";
			for ($i=0;$i<count($array_subcat2);$i++){
				echo $array_subcat2[$i];
			}
			echo "</td>";
			echo "</tr>";
			if ($cat_distrib2 != ''){
				$sql4 = "SELECT * FROM categorias WHERE id_padre = " . $cat_distrib2;
				$rsql4 = mysql_query($sql4,$conex);
				$j=0;
				while ($fsql4=mysql_fetch_row($rsql4)){
					$tiene=0;
					//Tengo que filtrar aquellas categorias que tienen distribuidores o que sus categorias hijas tengan distribuidores
					$sql_comp = "SELECT * FROM distribuidores_categorias WHERE id_categoria = " . $fsql4[0];
					$rsql_comp = mysql_query($sql_comp,$conex);
					if (mysql_num_rows($rsql_comp) > 0){
						$tiene = 1;
					}
					else{
						$sql_comp2 = "SELECT * FROM categorias INNER JOIN distribuidores_categorias ON categorias.id = distribuidores_categorias.id_categoria WHERE categorias.id_padre = " . $fsql4[0];
						$rsql_comp2 = mysql_query($sql_comp2,$conex);
						if (mysql_num_rows($rsql_comp2) > 0){
							$tiene = 1;
						}
					}
					if ($tiene == 1){
						$array_subcat3[] = "<span class='blanco_11'>";
						if ($j == 0){
							$array_subcat3[] .= "<img src='imagenes/flechita3.gif' width='12' height='11'>";
						}
						$array_subcat3[] .= "<a href='#' onClick='document.formu_catdistrib2.cat_distrib3.value=" . $fsql4[0] . ";document.formu_catdistrib2.submit()'";
						if ($cat_distrib3 != $fsql4[0]){
							$array_subcat3[] .= " class='grisrojo11'";
						}
						$array_subcat3[] .=">" . $fsql4[3] . "</a></span><span class='grisrojo_11'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span>";
						$j++;
					}
				}
				if (count($array_subcat3) > 0){
					echo "<tr align='center' bgcolor='#ffffff'>";
				
					for ($i=0;$i<$pos;$i++){
						echo "<td height='1' width='80' bgcolor='#7A2920'></td>";
						echo "<td height='1' width='5' bgcolor='#7A2920'></td>";
					}
					echo "<td height='1' width='80' bgcolor='#7A2920'></td>";
					for ($i=0;$i<$lineas_blancas_post;$i++){
						echo "<td height=1 width=80 bgcolor='#ffffff' class='pixel'>&nbsp;</td>";
					}
					echo "<tr align='center'>";
					echo "<td width='28' height='20' align='left' valign='middle' bgcolor='#9A1000'>&nbsp;</td>";
					echo "<td height='20' colspan=" . $pos * 2 . " align='left' valign='middle' bgcolor='#9A1000'>";
					
					echo "<form name='formu_catdistrib2' method='post'><input type='hidden' name='pag' value='distribuidores'><input type='hidden' name='pos' value=" . $pos . "><input type=hidden name='idu' value=" . $idu . "><input type='hidden' name='cat_distrib' value=" . $cat_distrib . "><input type='hidden' name='cat_distrib2' value=" . $cat_distrib2 . "><input type='hidden' name='cat_distrib3' value=''></form>";
					for ($i=0;$i<count($array_subcat3);$i++){
						echo $array_subcat3[$i];
					}
					echo "</td>";
					echo "</tr>";
				}
			}
			if ($cat_distrib3 != ''){
				echo "<tr align='center'><td bgcolor='#FFFFFF'>&nbsp;</td>";
				echo "<td bgcolor='#FFFFFF'>&nbsp;</td>";
				echo "<td>&nbsp;</td>";
				echo "<td align='left' valign='middle'>&nbsp;</td>";
				echo "<td align='left' valign='middle'>";
				
				/*************************************************
				* Hago la consulta para las ultimas subcategorias
				*************************************************/
				$sql3 = "SELECT * FROM categorias WHERE id_padre = " . $cat_distrib3;
				$rsql3 = mysql_query($sql3,$conex);
				echo "<form name='formu_catdistrib3' method='post'><input type='hidden' name='pag' value='distribuidores'><input type='hidden' name='pos' value=" . $pos . "><input type=hidden name='idu' value=" . $idu . "><input type='hidden' name='cat_distrib' value=" . $cat_distrib . "><input type='hidden' name='cat_distrib2' value=" . $cat_distrib2 . "><input type='hidden' name='cat_distrib3' value=" . $cat_distrib3 . "><input type='hidden' name='cat_distrib4' value=''></form>";
				while ($fsql3=mysql_fetch_row($rsql3)){
					$sql_comp = "SELECT * FROM distribuidores_categorias WHERE id_categoria = " . $fsql3[0];
					$rsql_comp = mysql_query($sql_comp,$conex);
					if (mysql_num_rows($rsql_comp) > 0){
						echo "<a href='#' onClick='document.formu_catdistrib3.cat_distrib4.value=" . $fsql3[0] . ";document.formu_catdistrib3.submit()' class='guinda11'>" . $fsql3[3] . "</a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
					}
				}	
				echo "</td></tr>";
			}
			echo "</table>";
		}
	}
	else{
		if ($cat != '' && $idu != 1){
			$sql2 = "SELECT * FROM categorias WHERE id_padre = " . $cat;
			$rsql2 = mysql_query($sql2,$conex);
			$j=0;
			while ($fsql2=mysql_fetch_row($rsql2)){
				$array_subcat2[] = "<span class='blanco_11'>";
				if ($j == 0){
					$array_subcat2[] .= "<img src='imagenes/flechita3.gif' width='12' height='11'>";
				}
				$array_subcat2[] .= "<a href='#' onClick='document.formu_cat.cat2.value=" . $fsql2[0] . ";document.formu_cat.submit()'";
				if ($cat2 != $fsql2[0]){
					$array_subcat2[] .= " class='grisrojo11'";
				}
				$array_subcat2[] .=">" . $fsql2[3] . "</a></span><span class='grisrojo_11'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span>";
				$j++;
			}
			
			if (count($array_subcat2) > 0){
				//muestro el submenu
				echo "<table width='675' height='31' border='0' cellpadding='0' cellspacing='0'>";
				echo "<tr align='center'>";
				for ($i=0;$i<$lineas_blancas_pre;$i++){
					echo "<td height='1' bgcolor='#FFFFFF'></td>";
				}
				echo "<td height='1' bgcolor='#9A1000'></td>";
				echo "<td height='1' colspan='2' align='left' valign='middle' bgcolor='#7A2920'></td></tr>";
				
				echo "<tr align='center'>";
				for ($i=0;$i<$lineas_blancas_pre - 1;$i++){
					echo "<td width='80' height='20' bgcolor='#FFFFFF'>&nbsp;</td>";
					echo "<td width='5' height='20' bgcolor='#FFFFFF'>&nbsp;</td>";
				}
				
				echo "<td width='80' height='20' bgcolor='#9A1000'>&nbsp;</td>";
				echo "<td width='28' height='20' align='left' valign='middle' bgcolor='#9A1000'>&nbsp;</td>";
				echo "<td height='20' align='left' valign='middle' bgcolor='#9A1000'>";
				echo "<form name='formu_cat' method='post'><input type='hidden' name='pag' value='categorias'><input type='hidden' name='pos' value=" . $pos . "><input type=hidden name='idu' value=" . $idu . "><input type='hidden' name='cat' value=" . $cat . "><input type='hidden' name='cat2' value=''></form>";
				for ($i=0;$i<count($array_subcat2);$i++){
					echo $array_subcat2[$i];
				}
				echo "</td></tr>";

				if ($cat2 != ''){
					echo "<tr align='center'><td bgcolor='#FFFFFF'>&nbsp;</td>";
					echo "<td bgcolor='#FFFFFF'>&nbsp;</td>";
					echo "<td>&nbsp;</td>";
					echo "<td align='left' valign='middle'>&nbsp;</td>";
					echo "<td align='left' valign='middle'>";
					
					/*************************************************
					* Hago la consulta para las ultimas subcategorias
					*************************************************/
					$sql3 = "SELECT * FROM categorias WHERE id_padre = " . $cat2;
					$rsql3 = mysql_query($sql3,$conex);
					echo "<form name='formu_cat2' method='post'><input type='hidden' name='pag' value='categorias'><input type='hidden' name='pos' value=" . $pos . "><input type=hidden name='idu' value=" . $idu . "><input type='hidden' name='cat' value=" . $cat . "><input type='hidden' name='cat2' value=" . $cat2 . "><input type='hidden' name='cat3' value=''></form>";
					while ($fsql3=mysql_fetch_row($rsql3)){
						echo "<a href='#' onClick='document.formu_cat2.cat3.value=" . $fsql3[0] . ";document.formu_cat2.submit()' class='guinda11'>" . $fsql3[3] . "</a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
					}	
					echo "</td></tr>";
				}
				echo "</table>";
			}
		}
	}
}
?>