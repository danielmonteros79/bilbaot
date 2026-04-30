<?
	include ('includes/configure.php'); //Meto el archivo de configuracion
	
	$oculto=$_POST['oculto'];
	$metodo="_" . $_SERVER['REQUEST_METHOD'];
	$idu=${$metodo}['idu'];
	$sql_prev = "SELECT provincias.id_pais FROM socios INNER JOIN provincias ON socios.id_provincia = provincias.id WHERE socios.id = " . $idu;
	$rsql_prev=mysql_query($sql_prev,$conex);
	$fsql_prev=mysql_fetch_row($rsql_prev);
	$pais=$fsql_prev[0];

	if ($oculto == ''){
		$oculto = $pais;
	}
	
?>
<table border=0 cellspacing=3 cellpadding=0 width='100%'><tr><td colspan=2 height='10px'></td></tr>
<?
	
	$consulta=consulta(TABLA, 'SELECT', 'id', '=', $idu, '', '');
	$resultado=mysql_query($consulta,$conex);
	$fila=mysql_fetch_row($resultado);
	$nfilas=mysql_num_rows($resultado);
	$idu_apartado=$fila[1];
	if ($nfilas >0){
				
	//////////////////////////////
		$campos=split(';', CAMPOS);
		$names=split(';', NAMES);
		$types=split(';', TYPES);
		$columnas=split(';', COLUMNAS);
		$validaciones=split(';',VALIDACIONES);
		$numero=count($campos);
		//$empiezo=1;//normalmente es 1 ya que el id no se cuenta, pero se sumara 1 por cada campo que no se liste en el formulario, y que pille por delante del campo que se necesita.
		
		//Dibujo la primera parte del formulario que es la correspondiente a los archivos

?>
<form name=formix method=post action='?pag=<? echo DIRECTORIO ."/" . PREFIJO ."m"; ?>'>
<input type=hidden name='idu' value=<?=$idu;?>>
<input type=hidden name='oculto' value=<?=$oculto;?>>
</form>
<form name=formu method=post enctype="multipart/form-data" action='?pag=<? echo DIRECTORIO ."/" . PREFIJO ."m2"; ?>'>
<?
	//dibujo el formulario
	$salto=0;
	for ($i=0;$i<$numero;$i++){
		if ($salto == 0){
			echo "<tr>";
		}
		if ($salto < 2){
			echo "<td class='negro_12' valign=top>";
			if ($validaciones[$i] != 0){
				echo "*&nbsp;";
			}
			echo $campos[$i] . "</td><td class='negro_12' valign=top>";

			$dato=$columnas[$i];
			$valor="'" .$fila[$dato] . "'";
		
			
			//Voy a controlar si se quiere imprimir o no
			if ($names[$i] == 'id_pais'){
				$caja=dibuja($names[$i],$types[$i],' onChange="document.formix.oculto.value=document.formu.'.$names[$i].'.value;document.formix.submit()"');
				//$valor=str_replace("'","",$valor);
				//$oculto=$valor;
				$valor=$oculto;
			}
			else{
				if ($names[$i] == 'id_provincia'){
					$caja=dibuja($names[$i],$types[$i],'');
					$valor=str_replace("'","",$valor);
				}
				else{
					$caja=dibuja($names[$i],$types[$i],$valor);
				}
			}
				echo "$caja";
			
			if (substr($caja,1,6) == "select"){
				if ($names[$i] == "id_pais"){
					$consulta3=consulta('paises', 'SELECT', '', '', '', 'nombre', 'ASC');
					$linea=1;
				}
				if ($names[$i] == "id_provincia"){
					$consulta3=consulta('provincias', 'SELECT', 'id_pais', '=', $oculto, 'nombre', 'ASC');
					$linea=2;
				}
				$resultado3=mysql_query($consulta3, $conex);
				while ($fila3=mysql_fetch_row($resultado3)){
					echo "<option ";
						if ($fila3[0] == $valor){
							echo "selected ";
						}
						echo "value=$fila3[0]>" .$fila3[$linea] . "</option>";
				}
				echo "</select>";
			}
			
				echo "</td>";
				$salto++;
		}
		if ($salto > 1){
			$salto=0;
			echo "</tr>";
		}
	}
	//Coloco los botones
	echo "<tr><td colspan=4><input type=hidden name=idu value=$idu><table border=0 cellspacing=5 cellpadding=0 width=100%><tr>";
	//Boton de cancelar
	echo "<td align='right'><a href='?pag=" . DIRECTORIO . "/" . PREFIJO ."'><img src='" . DIR_IMAGENES . "/" . IMAGEN_CANCELAR ."' border=0></a>";
	//Boton de imprimir
	//Boton de aceptar
	echo "<a href='#' onClick='document.formu.submit()'><img src='" . DIR_IMAGENES . "/" . IMAGEN_ACEPTAR ."' border=0></a></td></tr></table></td></tr></form>";
	}
	else{
		echo "<tr><td class=negrob>Error: No has indicado que quieres modificar.</td></tr>";
	}
			?>
	</table>