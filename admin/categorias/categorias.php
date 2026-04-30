<?

	include ('includes/configure.php'); //Meto el archivo de configuracion

?>
<table border=0 cellspacing=2 cellpadding=0 width=100%><tr>
<?
/**********************************************************
	* Se recogen las variables pasadas, para filtrar el SELECT
	* (t) $t = 0; ---> significa las que estan SIN finalizar
	* (t) $t = 1; --->     "       "      " FINALIZADAS
	* (t) $t = 2; --->     "       "      " TODAS.  
	* $orden ---> indica por que campo se quiere ordenar, 
	* si no existe, se ordena por ID asc.
	*
	* $numnot --> indica la pagina que se esta pidiendo, para 
	* la paginacion
	* 
	* $empresa --> indica si se quiere filtrar por empresas
	**********************************************************/
		$metodo= "_" . $_SERVER['REQUEST_METHOD']; //Sacamos el metodo por el que se han enviado los datos
		$orden=${$metodo}['orden'];
		$numnot=${$metodo}["numnot"];
		if ($numnot == ''){
			$numnot=1;
		}
		$nivel=${$metodo}["nivel"];
		$cont=0;
	////////////////////////////////////////////////////
		if (!isset($orden)){
			$orden=ORDEN_X_DEFECTO;
		}
		if (isset($nivel) && $nivel != 0){
			$campol="id_nivel";
			$limitador = "=";
			$condicionl=$nivel;
			$consulta=consulta('niveles', 'SELECT', 'id', '=', $nivel, '', '');
			$resultado=mysql_query($consulta, $conex);
			$fila=mysql_fetch_row($resultado);
			$textom .= ' ' . $fila[1];
			mysql_free_result($resultado);
		}
		else{
			$campol="";
			$limitador = "";
			$condicionl='';
			$seg_condicion= "";
			$textom .= ' Todas';
		}

		$array_listado=split(';', LISTADO_CAMPOS_CON);
		$array_datos=split(';', LISTADO_MUESTRA_CAMPOS_CON);

		$campos=split(';', CAMPOS2);
		$names=split(';', NAMES2);
		$types=split(';', TYPES2);
		$valores=split(';', VALORES2);


		echo "<form name=formu1 method=get action='" . $HTTP_SERVER_VARS['SCRIPT_NAME'] ."'><td class=negro_12 colspan=". count($array_listado) ."><b>Mostrar: </b>";

		for ($i=0;$i<count($campos);$i++){
			echo "$campos[$i] ";
			$caja=dibuja($names[$i],$types[$i],$valores[$i]);
			echo $caja . "&nbsp;&nbsp;&nbsp;&nbsp;";
			if (substr($caja,1,6) == "select"){
				$sql=consulta('niveles', 'SELECT', '', '','','','');
				$rsql=mysql_query($sql,$conex);
				echo "<option value=0>Elige nivel</option><option value=0>Todos</option>";
				while($f=mysql_fetch_row($rsql)){
					echo "<option value=$f[0]>$f[1]</option>";
				}
				echo "</select>";
			}
		}
		echo "<input type='hidden' name='pag' value='categorias/categorias'></td></form></tr>";



		////////////////////////////////////
		
	

		/********************************************************************************
		* Hago la paginacion
		* function paginacion ($numnot, $campo='', $valor='', $innerjoin='', $distinct='')
		*
		*
		*********************************************************************************/
		$paginada= paginacion ($numnot, $campol, $limitador, $condicionl);
		
		//el orden de los datos pasados es el siguiente: $inize;$finize;$inicio;$final;$num_paginas;$num_total
		$arraydatos=split(';', $paginada);
		if ($arraydatos[5] == 0){
			$mensaje1 .="No hay resultados</td><td><a href='?pag=" . DIRECTORIO ."/" . PREFIJO ."a'><img src='" . DIR_IMAGENES . "/" . IMAGEN_A ."' border=0></a>&nbsp;&nbsp;";
		}
		else{
			$mensaje1 .="Del " . $arraydatos[0] . " al " . $arraydatos[1] . " de " . $arraydatos[5] . "</td><td><a href='?pag=" . DIRECTORIO ."/" . PREFIJO ."a'><img src='" . DIR_IMAGENES . "/" . IMAGEN_A ."' border=0></a>&nbsp;&nbsp;";
		}

		//Muestro los nombres de las columnas segun sea necesario
		echo "<tr><td class='negro_12' colspan=" .count($array_listado) ." ><b>Mostrando: $textom</b></td></tr>";
		echo "<tr><td class='negro_12' colspan=" .count($array_listado) .">$mensaje1</td></tr><tr>";
		
		for ($i=0;$i<count($array_listado);$i++){
			echo "<td class='negro_12'><b>" .$array_listado[$i] ."</b></td>";
		}
		echo "<td class='negro_12'><b>Acciones</b></td></tr>";
		///////////////////////
		//Se hace la consulta// 
		///////////////////////
		
		$consulta=consulta(TABLA, 'SELECT', $campol, $limitador, $condicionl, $orden, 'ASC');
				$resultado=mysql_query($consulta,$conex);
				$j=0;
				while ($fila=mysql_fetch_row($resultado)){
					if ($cont >= $arraydatos[2] && $cont < $arraydatos[3]){
						echo "<tr>";
						$i=0;
						while ($i < count($array_listado)){
								$z=$array_datos[$i];
								$dato=$fila[$z];
								if ($z==1){
									$consulta2=consulta('niveles','SELECT','id','=',$dato,'','');
									$resultado2=mysql_query($consulta2,$conex);
									$fila2=mysql_fetch_row($resultado2);
									$dato=$fila2[1];
									if ($dato == ''){
										$dato = " - ";
									}
								}
								if ($z == 2){
									$consulta2=consulta('categorias','SELECT','id','=',$dato,'','');
									$resultado2=mysql_query($consulta2,$conex);
									$fila2=mysql_fetch_row($resultado2);
									$dato=$fila2[3];
									if ($dato == ''){
										$dato = " - ";
									}
								}
							
							echo "<td class='negro_12'>";
							echo $dato . "</td>";
							$i++;
						}
						echo "<td width='150px'><a href='?pag=" . DIRECTORIO ."/" . PREFIJO ."m&idu=$fila[0]'><img src='" . DIR_IMAGENES . "/" . IMAGEN_M ."' border=0></a>&nbsp;&nbsp;";
						if ($fila[2] != 0){
							echo "<a href='?pag=" . DIRECTORIO ."/" . PREFIJO ."b&idu=$fila[0]'><img src='" . DIR_IMAGENES . "/" . IMAGEN_B ."' border=0></a>";
						}
						echo "</td></tr>";
					}
					$j++;
					$cont++;
				}
				//Saco el numero de paginas
				echo "<tr><td class=paginado align=center colspan=" . count($array_listado) . ">";
						for ($pagina=1;$pagina <= $arraydatos[4];$pagina++){
							if ($pagina == $numnot){
							echo "$pagina | ";
							}
							else{
							echo "<a href='?pag=" . DIRECTORIO . "/" . PREFIJO ."&numnot=$pagina&nivel=$nivel' class='paginado'>$pagina</a> | ";
							}
						}
						echo "</td></tr>";
				
?>
</table>