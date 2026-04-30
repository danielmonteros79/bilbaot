<?
/**************************************
* Recojo las variables
**************************************/
$metodo="_" . $_SERVER['REQUEST_METHOD'];//Saco el metodo por el que se pasan las variables
$posicion = ${$metodo}['posicion'];
/***********************************
* Hago la consulta
***********************************/
$sql = "SELECT * FROM categorias WHERE id = " . $idefix;

$rsql = mysql_query($sql,$conex);
$fsql = mysql_fetch_row($rsql);
?>

<!--foto izquierda-->
<form name='formu_hora' method='post'><input type='hidden' name='pag' value='ultima'><input type='hidden' name='idefix' value=''><input type='hidden' name='posicion' value=''></form>
        <td width="415" height="283" valign="top"><table width="415" border="0" cellspacing="0" cellpadding="0">
          <tr align="right">
            <td width="25" align="right" valign="top">&nbsp;</td>
            <td width="80" align="left" class="guinda_11">&uacute;ltima hora: </td>

			<?
			//Saco las categorias padres, menos la id=1
			$sql_menu = "SELECT * FROM categorias WHERE id_padre=0 AND id != 1 ORDER BY id ASC";
			$rsql_menu = mysql_query($sql_menu,$conex);
			$j=0;
			while ($fsql_menu=mysql_fetch_row($rsql_menu)){
				$nombre = str_replace(" ","<br>",$fsql_menu[3]);
				echo "<td width='50' height='40' align='left' valign='middle' class='rojo_11'>";
				$destino[$j] = "document.formu_hora.idefix.value=" . $fsql_menu[0] . ";document.formu_hora.posicion.value=" . $j .";document.formu_hora.submit()";
				if ($fsql_menu[0] != $idefix){
					echo "<a href='#' onClick='document.formu_hora.idefix.value=" . $fsql_menu[0] . ";document.formu_hora.posicion.value=" . $j . ";document.formu_hora.submit()' class='negro11'>" . $nombre ."</a>";
				}
				else{
					echo $nombre;
				}
				echo "</td>";
				$j++;
			}
			?>
          </tr>
          <tr>
            <td height="1"></td>
            <td height="1" colspan="5" bgcolor="#999999"></td>
          </tr>
          <tr>
            <td width="25" height="0">&nbsp;</td>
            <td width="80" height="0">&nbsp;</td>
            <td width="95" height="0" align="left" valign="top">&nbsp;</td>
            <td width="85" height="0" align="left" valign="top">&nbsp;</td>
            <td width="50" height="0" align="left" valign="top">&nbsp;</td>
            <td width="80" height="0" align="left" valign="top">&nbsp;</td>
          </tr>
        </table>
        <table width="415" border="0" cellspacing="0" cellpadding="0">
            <tr align="right">
              <td align="right" valign="top">&nbsp;</td>
            <td width="305" align="left" class="negro_17"><?=$fsql[3]; ?></td>
            <td width="50" height="40" align="left" valign="top">&nbsp;</td>
          </tr>
            <tr>
              <td>&nbsp;</td>
              <td width="305" align="left"><P class="negro_12"><?=$fsql[4]; ?></P></td>
              <td width="50" height="40" align="left" valign="top">&nbsp;</td>
          </tr>
            <tr>
              <td>&nbsp;</td>
              <td width="305">&nbsp;</td>
              <td width="50" height="25" align="left" valign="top">&nbsp;</td>
          </tr>
        </table></td>
		<?
			$flotilla = array("imagenes/1_instrumentos_on.gif","imagenes/2_sonido_on.gif","imagenes/2_video_on.gif","imagenes/3_decoracion_off.gif");
			$area = array("66,0,210,162","2,67,66,157","210,51,302,187","29,187,279,241");
			
		?>
		
		<td width="364" valign="bottom"><img src=<?=$flotilla[$posicion];?> width="300" height="240" border="0" usemap="#Map"></td>
      </tr>
    </table></td>
  </tr>
</table>
<map name="Map">
	<?
	for ($i=0;$i<$j;$i++){
		echo "<area shape='rect' coords=" . $area[$i];
		if ($i != $posicion){
			echo " href='#' onClick=" . $destino[$i];
		}
		echo ">";
	}
	?>
</map>