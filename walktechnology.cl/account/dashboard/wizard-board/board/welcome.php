<!DOCTYPE html>
<html>
<head><?php
	$disableAlienBd=true; $notModulos=true;
	require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/core.php';
	?><meta charset="utf-8">
	<meta name="viewport" content="user-scalable=no, width=device-width, initial-scale=1">
	<meta http-equiv="content-type" content="text/html; charset=utf-8"/>
	<link rel="stylesheet" type="text/css" href="<?=$assetsLink?>css/matrix.css">
</head>
<body class="centr-centro-pag w-100p" style="font-size: 1.69em; font-family: Titillium-Bold !important; height: 100vh;"><?php
	if ($_GET['w'] == 1){ $que="pedido"; }
	elseif ($_GET['w'] == 2){ $que="envío"; }
	?>Para comenzar, selecciona un <?=@$que?>...
</body>
</html>