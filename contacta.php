<?
/**************************************
* Recojo las variables
**************************************/
$metodo="_" . $_SERVER['REQUEST_METHOD'];//Saco el metodo por el que se pasan las variables

$pais = ${$metodo}['pais'];
if ($pais == ''){
	$pais = 1;
}
//******************************
$relleno = ${$metodo}['relleno'];
$nombre = ${$metodo}['nombre'];
$email = ${$metodo}['email'];
$telefono = ${$metodo}['telefono'];
$direccion = ${$metodo}['direccion'];
$ciudad = ${$metodo}['ciudad'];
$consulta = ${$metodo}['consulta'];
$provincia = ${$metodo}['provincia'];
/***********************************
* Hago la consulta
***********************************/

?>

<!--foto izquierda-->
        <td width="104">
		<?
		$imagenes_columnas = array ("imagenes/izq_1quienes.gif","imagenes/izq_2instrumentos.jpg","imagenes/izq_3sonido.jpg","imagenes/izq_4video.jpg","imagenes/izq_5decoracion.jpg","imagenes/izq_1quienes.gif","imagenes/izq_6soporte.jpg","imagenes/izq_1quienes.gif");
		?>
		<img src=<?=$imagenes_columnas[$pos];?> width="104" height="311"></td>
        <td width="675" height="283" align="right">
		<!--fin foto izquierda-->
		<?
		if ($cat != ''){
			include ("includes/submenu2.php");
		}
		?>
		
<!--menú-->
		<!--fin menú-->
        <!--contenido-->
		<br>
        <table width="675" height="252" border="0" cellpadding="0" cellspacing="0" bgcolor="#FFFFFF">
          <tr valign="top">
            <td width="95" height="252" align="left" valign="bottom"><br>
            </td>
            <td width="305" align="right" class='negro_12'><table width="150" border="0" cellspacing="0" cellpadding="0">
                <tr>
                  <td height="37" align="left" valign="bottom" class="guinda_18">Contacta</td>
                </tr>
                <tr>
                  <td bgcolor="#660000" height="2"></td>
                </tr>
              </table>
                <p class="negro_12">
				<?
				if ($relleno == ''){
				?>
				<table border='0' cellspacing='0' cellpadding='0' width='305'>
				<form name='formu_pais' method='post'><input type='hidden' name='pag' value='contacta'><input type='hidden' name='idu' value=<?=$idu;?>><input type='hidden' name='pos' value=<?=$pos;?>><input type='hidden' name='pais' value=''><input type='hidden' name='nombre' value=''><input type='hidden' name='email' value=''><input type='hidden' name='telefono' value=''><input type='hidden' name='direccion' value=''><input type='hidden' name='ciudad' value=''><input type='hidden' name='consulta' value=''></form>
				<form name='formu_contacta' method='post'><input type='hidden' name='pag' value='contacta'><input type='hidden' name='idu' value=<?=$idu;?>><input type='hidden' name='pos' value=<?=$pos;?>><input type='hidden' name='relleno' value=1>
				<tr><td class='negro_12'><b>* Nombre:</b></td><td><input type='text' size='25' name='nombre' value=<?=$nombre;?>></td></tr>
				<tr><td class='negro_12'><b>* Email:</b></td><td><input type='text' size='25' name='email' value=<?=$email;?>></td></tr>
				<tr><td class='negro_12'><b>Telefono:</b></td><td><input type='text' size='15' name='telefono' value=<?=$telefono;?>></td></tr>
				<tr><td class='negro_12'><b>Direccion:</b></td><td><input type='text' size='25' name='direccion' value=<?=$direccion;?>></td></tr>
				<tr><td class='negro_12'><b>Ciudad:</b></td><td><input type='text' size='25' name='ciudad' value=<?=$ciudad;?>></td></tr>
				<tr><td class='negro_12'><b>Pais:</b></td><td><select name='pais' onChange='document.formu_pais.pais.value=document.formu_contacta.pais.value;document.formu_pais.nombre.value=document.formu_contacta.nombre.value;document.formu_pais.email.value=document.formu_contacta.email.value;document.formu_pais.telefono.value=document.formu_contacta.telefono.value;document.formu_pais.direccion.value=document.formu_contacta.direccion.value;document.formu_pais.ciudad.value=document.formu_contacta.ciudad.value;document.formu_pais.consulta.value=document.formu_contacta.consulta.value;document.formu_pais.submit()'>
				<?
					$sql_pais = "SELECT * FROM paises ORDER BY nombre ASC";
					$rsql_pais = mysql_query($sql_pais,$conex);
					while ($fsql_pais=mysql_fetch_row($rsql_pais)){
						echo "<option value=" . $fsql_pais[0]; 
						if ($fsql_pais[0] == $pais){
							echo " selected";
						}
						echo ">" . $fsql_pais[1] . "</option>";
					}
				?>				
				</select></td></tr>
				<tr><td class='negro_12'><b>Provincia:</b></td><td><select name='provincia'>
				<?
					$sql_pais = "SELECT * FROM provincias WHERE id_pais = " . $pais . " ORDER BY nombre ASC";
					$rsql_pais = mysql_query($sql_pais,$conex);
					while ($fsql_pais=mysql_fetch_row($rsql_pais)){
						echo "<option value=" . $fsql_pais[0]; 
						echo ">" . $fsql_pais[2] . "</option>";
					}
				?>				
				</select></td></tr>
				<tr><td class='negro_12'><b>Consulta:</b></td><td><textarea name='consulta' cols='22' rows='5'><?=$consulta;?></textarea></td></tr>
				<tr><td colspan='2' align='center'><input type='submit' class='botones' value='Enviar'></td></tr>
				</form>
				</table>
				<?
				}
				else{
					//Primero la comprobacion de los campos requeridos
					$error = 0;
					if ($nombre == ''){
						$error = 1;
						$sms = "El campo nombre no puede estar vacío.";
					}
					if ($error == 0){
						if (ereg("^[_a-zA-Z0-9-]+(\.[_a-zA-Z0-9-]+)*@+([_a-zA-Z0-9-]+\.)*[a-zA-Z0-9-]{2,200}\.[a-zA-Z]{2,6}$", $email ) ) {
							$error=0;
						}
						else {
							$error = 1;
	   						$sms= "El email introducido no es valido, por favor rellene este campo.";
						} 
					}
					if ($error == 0){

						//******************************************
						//Mando un correo a la persona encargada de recibirlos
						$destino="rcalzado@infortelecom.es"; //
						$asunto="Formulario de Contacto";
						
						$mensaje="<html><body><table border=0><tr><td><b>Nombre</b> " . $nombre . "</td></tr><tr><td><b>E-mail</b> " . $email . "</td></tr><tr><td><b>Telefono</b> " . $telefono . "</td></tr><tr><td><b>Direccion</b> " . $direccion . "</td></tr><tr><td><b>Ciudad</b> " . $ciudad . "</td></tr>";
						$sql_pais = "SELECT * FROM paises INNER JOIN provincias ON paises.id = provincias.id_pais WHERE provincias.id = " . $provincia;
						$rsql_pais = mysql_query($sql_pais,$conex);
						$fsql_pais = mysql_fetch_row($rsql_pais);
						$mensaje .= "<tr><td><b>Provincia</b> " . $fsql_pais[4] . "</td></tr><tr><td><b>Pais</b> " . $fsql_pais[1] . "</td></tr><tr><td><b>Consulta</b> " . nl2br($consulta) . "</td></tr></table></body></html>";

						// Para enviar correo HTML, la cabecera Content-type debe definirse
						$cabeceras  = 'MIME-Version: 1.0' . "\r\n";
						$cabeceras .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";

						// Cabeceras adicionales
						//$cabeceras .= 'To: Maria <maria@example.com>, Kelly <kelly@example.com>' . "\r\n";
						$cabeceras .= "From: " . $nombre . " <". $email . ">" . "\r\n";
						//$cabeceras .= 'Cc: archivo@example.com' . "\r\n";
						//$cabeceras .= 'Bcc: chequeo@example.com' . "\r\n";

						// Enviarlo
						if (mail($destino, $asunto, $mensaje, $cabeceras)){
							echo "El formulario se ha remitido correctamente a " . $destino . ".<br>&nbsp;<br>En breve recibirá una respuesta a la dirección facilitada " . $email . ".<br>&nbsp;<br>Gracias por su mensaje.";
						}
						else{
							echo "<form name='formu_contacta' method='post'><input type='hidden' name='pag' value='contacta'><input type='hidden' name='idu' value=" . $idu . "><input type='hidden' name='pos' value=" . $pos . "></form>";
							echo "Se ha producido un error y no se ha podido enviar el formulario.<br>&nbsp;<br><a href='#' onClick='document.formu_contacta.submit()' class='guinda11'>Vuelva a intentarlo</a>";
						}
					}
					else{
						echo "<form name='formu_contacta' method='post'><input type='hidden' name='pag' value='contacta'><input type='hidden' name='idu' value=" . $idu . "><input type='hidden' name='pos' value=" . $pos . "><input type='hidden' name='pais' value=" . $pais . "><input type='hidden' name='nombre' value=" . $nombre . "><input type='hidden' name='email' value=" . $email . "><input type='hidden' name='telefono' value=" . $telefono . "><input type='hidden' name='direccion' value=" . $direccion . "><input type='hidden' name='ciudad' value=" . $ciudad . "><input type='hidden' name='consulta' value=" . $consulta . "></form>";
						echo $sms . "<br>&nbsp;<br><a href='#' onClick='document.formu_contacta.submit()' class='guinda11'>Volver</a>";
					}
				}
				?>
				</p>
                <p class="negro_12">&nbsp;</p></td>
            <td width="25" height="252"><table width="25" border="0" cellspacing="0" cellpadding="0">
                <tr>
                  <td height="37" class="guinda_18">&nbsp;</td>
                </tr>
                <tr>
                  <td bgcolor="#660000" height="2"></td>
                </tr>
            </table></td>
            <td width="250" height="252" valign="top"><table width="250" border="0" cellspacing="0" cellpadding="0">
                <tr>
                  <td height="37" class="guinda_18">&nbsp;</td>
                </tr>
                <tr>
                  <td bgcolor="#660000" height="2"></td>
                </tr>
				<!-- aquí van las imagenes de la categoria seleccionada -->
				<tr><td valign='top'><img src='imagenes/fot_1quienes.jpg' border='0'></td></tr>
				<tr><td height='5'></td></tr>
				<tr><td class='negro_12'><b>Bilbao Trading S.A.</b><br>Plaza de Francisco Morano, 3<br>28005 Madrid<br>Tel. +34  91 364 49 70<br>Fax:. +34  91 364 49 71</td></tr>

            </table></td>
          </tr>
        </table></td>