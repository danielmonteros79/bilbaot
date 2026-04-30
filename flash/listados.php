<html>
<head>
<style type="text/css">
<!--
.Estilo1 {
	font-family: Arial, Helvetica, sans-serif;
	font-size: 12px;
}
-->
</style>
</head>
<body>
<?php
	
    include("../includes/conex.php");
   
	$SQLValor = "SELECT * FROM distribuidores WHERE id_provincia = '" . $_GET['ID'] . "'"; 
	
    $QValor = mysql_query($SQLValor,$conex) or die("sentencia invalida"); 


?>
<table border="0" cellspacing="1" cellpadding="5">
   <tr class="Estilo1" bgcolor="#CCCCCC">
  <td>Nombre</td>
  <td class="negro11">Dirección</td>
  <td class="negro11">Ciudad</td>
  <td class="negro11">Codigo Postal</td>
  <td class="negro11">Telefono</td>
  <td class="negro11">Email</td>
  <td class="negro11">Fax</td>
  </tr>

<?

    $xml = "";
	
    while($CValores = mysql_fetch_array($QValor)){
	
        $xml.="<tr class='Estilo1'><td>" . $CValores['nombre'] . "&nbsp;</td>";
        $xml.="<td>" . $CValores['direccion'] . "&nbsp;</td>";
        $xml.="<td>" . $CValores['ciudad'] . "&nbsp;</td>";
        $xml.="<td>" . $CValores['cod_postal'] . "&nbsp;</td>";
        $xml.="<td>" . $CValores['telefono'] . "&nbsp;</td>";
        $xml.="<td><a heref='mailto:" . $CValores['email'] . "'>" . $CValores['email'] . "</a></td>";
        $xml.="<td>" . $CValores['fax'] . "&nbsp;</td></tr>";

    }
	
    echo $xml;
	
?> 
  
</table>
</body>
</html>