<table width="779" height="130" border="0" cellpadding="0" cellspacing="0" bgcolor="#FFFFFF">
      <tr>
        <td width="104" height="130" rowspan="2" bgcolor="#C01115" valign="bottom"><a href="index.php"><img src="imagenes/cab_logo.gif" width="104" height="130" border="0"></a></td>
        <td width="422" height="90" align="right" valign="top" bgcolor="#C01115"><br></td>
        <td width="258" align="center" valign="top" bgcolor="#C01115"><br>
            <span class="logo_blanco">BILBAO</span><span class="logo_negro">TRADING</span></td>
      </tr>
      <tr>
        <td height="40" colspan="2" valign="bottom" bgcolor="#C01115"><table width="675" height="40" border="0" cellpadding="0" cellspacing="0" bgcolor="#7A2920">
          <tr align="center">
		  <? include("menu.php"); ?>
            <!--  -->
          </tr>
		  <? if($pag != 'ultima'){
			  include("submenu.php");
		  }?>
        </table></td>
      </tr>
      <? if ($idu == ''){ ?>
	  <tr>
        <td height="5" bgcolor="#FFFFFF"></td>
        <td height="5" colspan="2" valign="bottom" bgcolor="#FFFFFF"></td>
      </tr>
	  <? } ?>
    </table>