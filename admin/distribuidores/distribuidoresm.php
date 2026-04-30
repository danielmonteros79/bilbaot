<?
	include ('includes/configure.php'); //Meto el archivo de configuracion
	
	$oculto=$_POST['oculto'];
	$metodo="_" . $_SERVER['REQUEST_METHOD'];
	$idu=${$metodo}['idu'];
	$id=${$metodo}['id'];

	$categoriaa=${$metodo}['categoriaa'];
	$sql_prev = "SELECT provincias.id_pais FROM distribuidores INNER JOIN provincias ON distribuidores.id_provincia = provincias.id WHERE distribuidores.id = " . $idu;
	$rsql_prev=mysql_query($sql_prev,$conex);
	$fsql_prev=mysql_fetch_row($rsql_prev);
	$pais=$fsql_prev[0];
	
	if ($oculto == ''){
		$oculto = $pais;
	}

	/*********************************
	* Borra fichero pasado
	*
	*********************************/
	if (isset($id)){
		$consulta_borra="DELETE from distribuidores_categorias where id = " . $id;
		if ($resultado_borra=mysql_query($consulta_borra,$conex)){
			$sms = "<tr><td class='negro_12'>Se ha eliminado correctamente</td></tr>";
		}
		else{
			$sms ="<tr><td class='negro_12'>No se ha podido eliminar.</td></tr>";
		}
		
	}
	/************************************
	* Inserta categoria al distribuidor
	*
	*************************************/
	if (isset($categoriaa)){
		$consulta_anade="INSERT INTO distribuidores_categorias (id_categoria, id_distribuidor) VALUES (" . $categoriaa . "," . $idu . ")";
		if ($resultado_anade=mysql_query($consulta_anade,$conex)){
			$sms = "<tr><td class='negro_12'> Se ha añadido correctamente</td></tr>";
		}
		else{
			$sms ="<tr><td class='negro_12'> No se ha podido añadir.</td></tr>";
		}
		
	}
?>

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
		
		
		//Dibujo la parte del formulario correspondiente a las categorias que distribuye
echo "<table border=0 cellspacing=3 cellpadding=0 width='100%'>";
echo "<tr><td colspan=2 class='negro_12'><b>" . $sms . "</b></td></tr>";
echo "<tr><td colspan=2 class='negro_12'><b>Categorias que distribuye:</b></td></tr>";
echo "<tr><td colspan=2><table border=0 cellspacing=0 cellpadding=0>";

		$consulta_archivos="SELECT * from distribuidores_categorias where id_distribuidor=" . $idu ;
		$resultado_archivos=mysql_query($consulta_archivos,$conex);
		$salto2=0;
		while ($fila_archivos=mysql_fetch_row($resultado_archivos)){
			if ($salto2 == 0){
				echo "<tr>";
			}
			$sql_categorias = "SELECT nombre FROM categorias WHERE id = " . $fila_archivos[1];
			$rsql_categorias= mysql_query($sql_categorias,$conex);
			$fsql_categorias=mysql_fetch_row($rsql_categorias);
			echo "<td class='negro_12'>" . $fsql_categorias[0] ."</td><td><a href='?pag=" . DIRECTORIO . "/" . PREFIJO ."m&idu=". $idu ."&id=". $fila_archivos[0] ."'><img src='" . DIR_IMAGENES . "/" . IMAGEN_B ."' border=0></a>&nbsp; | &nbsp; </td>";
			$salto2++;
			if ($salto2 > 5){
				echo "</tr>";
				$salto2=0;
			}
			$lista_categorias .= $fila_archivos[1] . ", ";
		}
		echo "</table></td></tr>";//<tr><td><img src='..imagenes/hggfgf.gif' width='50'></td></tr>
		echo "<tr><td height=10 colspan=2></td></tr>";
		echo "<tr><form name='formua' method=post action='?pag=" . DIRECTORIO . "/" . PREFIJO . "m'><td><select name='categoriaa'>";
		$lista_categorias = substr($lista_categorias,0,strlen($lista_categorias) -2);
		if ($lista_categorias != ''){
			$sql_2="SELECT * FROM categorias WHERE id NOT IN (" . $lista_categorias . ") ORDER BY nombre ASC";
		}
		else{
			$sql_2="SELECT * FROM categorias ORDER BY nombre ASC";
		}
		$rsql_2=mysql_query($sql_2,$conex);
		while($fsql_2=mysql_fetch_row($rsql_2)){
			echo "<option value=" . $fsql_2[0] . ">" . $fsql_2[3] . "</option>";
		}
		echo "</select>";
		echo "</td><td><input type=hidden name=idu value=" . $idu ."><a href='#' onClick='document.formua.submit()'><img src='" . DIR_IMAGENES . "/" . IMAGEN_ACEPTAR ."' border=0></a></td></form></tr>";

		echo "<tr><td colspan=2><hr></td></tr></table>";

?>
<table border=0 cellspacing=3 cellpadding=0 width='100%'><tr><td colspan=2 height='10px'></td></tr>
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