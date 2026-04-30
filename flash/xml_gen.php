<?php
	
    include("../includes/conex.php");
   
	$SQLValor = "SELECT id_provincia FROM distribuidores GROUP BY id_provincia"; 
	
    $QValor = mysql_query($SQLValor,$conex) or die("sentencia invalida"); 

    //creamos el XML
    $xml = "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n<distribuidores>\n";
	
    while($CValores = mysql_fetch_array($QValor)){
	
	    $fecha = substr($CValores['Fecha'],0,4);
	
        $xml.="\t<distr>" . $CValores['id_provincia'] . "</distr>\n";

    }
	
    $xml.='</distribuidores>';
	
    //mostramos el XML
	
    echo $xml;
	
?> 