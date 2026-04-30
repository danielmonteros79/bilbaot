<table width="779" height="130" border="0" cellpadding="0" cellspacing="0" bgcolor="#FFFFFF">
    <tr>
		<td width="104" height="130" bgcolor="C01115"><img src="imagenes/cab_logo.gif" width="104" height="130"></td>
		<td width="422" height="90" align="right" valign="top" bgcolor="C01115"><br></td>
		<td width="258" align="center" valign="top" bgcolor="C01115"><br>
		<span class="logo_blanco">BILBAO</span><span class="logo_negro">TRADING</span><br>&nbsp;<br><span class="logo_blanco">Panel de </span><span class="logo_negro">Administración</span></td>
    </tr>
	<tr>
	<td bgcolor="#881415" class="blanco_11" align="center"><? echo date("d/m/Y"); ?></td>
	<td bgcolor="#881415" colspan=2 align="right" class="blanco_11">
	<? 
	if (isset($_SESSION['id'])){
		echo "Bienvenid@ " . $_SESSION['nombre'] . "&nbsp;&nbsp;<a href='salir.php'><img src='imagenes/cerrar.gif' border=0></a>&nbsp;&nbsp;";
	}

	?>
		<!-- <td height="5" bgcolor="FFFFFF"></td>
		<td height="5" colspan="2" valign="bottom" bgcolor="FFFFFF"></td> -->
	</tr>
</table>
    