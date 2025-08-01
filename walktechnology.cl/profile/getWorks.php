<?php echo '<script>';
if (empty($_GET['wn'])){ exit('alert("Ha ocurrido un error interno. Cierra todo y vuelve a acceder a la página.");</script>'); }

//Conexión al núcelo
$modulo[1]="accounts"; $modulo[2]="profiles"; $modulo[3]="trabajos"; $modulo[4]="minifier";
require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/core.php';

//Realizar consulta
$wn=mysqli_real_escape_string($alienBD, htmlspecialchars(decode($_GET['wn'])));
$works=mysqli_query($alienBD, "SELECT tid, cargo, salario, divisa_salario, exactitud_salario, tiempo_salario, tipo_contrato FROM trabajos WHERE empleador='$wn' AND estado=1");

//Mostrar resultados
echo 'document.getElementById("landingSide").setAttribute("style", "display: none !important;");'.PHP_EOL;
echo 'document.getElementById("workerSide").removeAttribute("style");'.PHP_EOL;
//echo 'document.getElementById("odin").setAttribute("style", "background-color: rgb(58 0 222 / 21%);");'.PHP_EOL;

if (mysqli_num_rows($works) > 0){
	$f='<div class="grid-x grid-padding-x">';
	while ($w=mysqli_fetch_assoc($works)){
		$f.=jobParser($w, "directNoSeller", $w['tid'], "large-4 medium-6 small-12 cell", true);
	}
	$f.='</div>';
	echo 'document.getElementById("workerSideCT").innerHTML=\''.minify_html($f).'\';';
} else{
	echo 'document.getElementById("workerSideCT").innerHTML=\'<br><br><center><h3 style="font-family: Titillium-Bold;">Este perfil no tiene puestos de trabajos disponibles 😭</h3></center>\';';
}
echo '</script>';
?>