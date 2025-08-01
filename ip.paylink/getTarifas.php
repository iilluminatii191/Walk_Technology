<?php if (empty($_POST)){ exit(); }
require dirname($_SERVER['DOCUMENT_ROOT'], 1).'/paylink.walktechnology.com' . '/core.php';
$acc=mysqli_real_escape_string($alienBD, htmlspecialchars($_POST['acc']));

#OBTENER Y DEVOLVER ARRAY CON TARIFAS
	echo json_encode(checkAccTarifas($acc));
?>