<form name='formu_hora' method='post'><input type='hidden' name='pag' value='ultima'><input type='hidden' name='idefix' value=''><input type='hidden' name='posicion' value=''></form>
<td width="415" height="283" valign="bottom"><table width="415" border="0" cellspacing="0" cellpadding="0">
          <tr align="right">
            <td align="right" valign="top" class="blanco_21">&uacute;ltima hora </td>
            <td width="30" align="right">&nbsp;</td>
            <td width="240" height="40" align="left" valign="top"></td>
          </tr>

		  <?
		  /**********************************
		  * Hago la consulta para categorias
		  * padre menos id=1
		  **********************************/
			$sql_hora = "SELECT * FROM categorias WHERE id_padre = 0 AND id != 1";
			$rsql_hora = mysql_query($sql_hora,$conex);
			$j=0;
			while ($fsql_hora=mysql_fetch_row($rsql_hora)){
				$nombre = str_replace(" ", "<br>",$fsql_hora[3]);
				echo "<tr><td>&nbsp;</td><td width='30'>&nbsp;</td><td width='240' height='40' align='left' valign='top'><a href='#' onClick='document.formu_hora.idefix.value=" . $fsql_hora[0] . ";document.formu_hora.posicion.value=" . $j . ";document.formu_hora.submit()' class='negro12'>" . $nombre . "</a></td></tr>";
				$j++;
			}
		  ?>
          <tr>
            <td width="145">&nbsp;</td>
            <td width="30">&nbsp;</td>
            <td width="240">&nbsp;</td>
          </tr>
        </table></td>
        <td width="364" valign="bottom"><img src="imagenes/index_barco.gif" width="300" height="240"></td>