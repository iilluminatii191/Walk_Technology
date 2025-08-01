<?php
$numOD=34; $coddat[0]='0112345678912343';
require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/core.php';
$html = '
<html>
<head>
	<style>
		.barcode {
			padding: 1.5mm;
			margin: 0;
			vertical-align: top;
			color: #000000;
		}
		.barcodecell {
			text-align: center;
			vertical-align: middle;
			padding: 0;
		}
		.small-2{ width: 2.5cm; float: right; }
		.small-3{ width: 3.75cm; float: right; }
		.small-4{ width: 5cm; float: right; }
		.small-8{ width: 10cm; float: right; }
	</style>
	<title>Etiqueta de Envío</title>
	<link rel="stylesheet" type="text/css" href="'.$assetsLink.'css/matrix.css">
</head>
<body style="background: white; color: black;">
				<!--<p class="center-align bold marg-0" style="background: black; color: white; font-size: 1.07em; position: fixed; rotate: -90; margin-top: 2.5cm;">Códs. Internos</p>-->
	<div style="width: 15cm; height: 10cm; background: ghostwhite;">
		<div class="w-100p" style="display: flex !important;">
			<div class="small-2 center-align" style="text-align: center;">
				<img src="'.$assetsLink.'logo/logo.png" style="margin: 4px; margin-top: 10px;">
			</div>
			<div class="small-4" style="line-height: .45cm;">
				<div class="w-100p">
					<div style="width: 60%; float: left;">
						<p class="marg-0" style="font-size: .8em;"><b>Dimensiones</b></p>
						<p class="marg-0" style="margin-top: -3px;"><em>13x3x14cm.</em></p>
					</div>
					<div style="width: 30%; float: left;">
						<p class="marg-0" style="font-size: .8em;"><b>Peso</b></p>
						<p class="marg-0" style="margin-top: -3px;"><em>110g.</em></p>
					</div>
				</div>
				<p class="marg-0" style="font-size: .84em; line-height: .33cm;"><b>Obs.:</b> Tirar el cordel fuerte o gritar aló</p>
			</div>
			<div class="small-4" style="line-height: .45cm;">
				<p class="marg-0" style="font-size: .8em;"><b>Remitente</b></p>
				<p class="marg-0" style="font-size: 1.07em; margin-top: -3px;">Marcela López</p>
				<p class="marg-0" style="font-size: .87em; margin-top: -1px;">+56 9 9847 3918</p>
				<span>Caldera, III Región</span>
			</div>
			<div class="small-2 center-align" style="text-align: center;">
				<div style="padding: 4px; padding-top: 10px;">
					<!-- PARA CUANDO NO HAY IMÁGEN: -->
					<p class="marg-0" style="line-height: .37cm;">PALTA EXPRESS</p>
				</div>
			</div>

			
			<div class="small-4" style="border-top: solid 1px black; height: 6.3cm;">
				<div style="margin: 5px;">
					<img src="'.$assetsLink.'images/map-pin-black.svg" style="height: 0.47cm;"> <b style="font-size: .85em;">Destinatario</b>
					<p style="font-family: Titillium-Light !important; margin-top: -3px; margin-bottom: 0; font-size: 1.34em; line-height: .55cm; letter-spacing: .7px;">ROSA DE LAS MERCEDES</p>
					<p style="margin-top: 1px; font-size: 1.14em; margin-bottom: 0;">+56 9 7849 8860</p>

					<hr style="margin-bottom: 0;">

					<b style="font-size: .85em; margin-top: 0.5px;">Dirección</b><br>
					<p class="marg-0" style="font-size: 1.34em; line-height: .65cm; margin-top: -3px;">Av. El Sultán #1850</p>
					<p class="marg-0" style="font-size: 1.14em; line-height: .65cm; margin-top: -2px;">Temuco, IX Región</p>
				</div>
			</div>
			<div class="small-8">
				<p class="w-100p center-align bold marg-0" style="background: black; color: white; letter-spacing: 1px; font-size: 1.4em;">
					PALTA PRIORITY
				</p>

				<div style="width: 3%; background: transparent; line-height: .63cm; font-size: .4em; float: left;">
					<br><br><br><br><br><br><br><br><br>
				</div>
				<div style="width: 97%; float: left;"><br>
					<!-- CÓDIGO PRINCIPAL -->
					<div style="text-align: center;">
						<barcode code="'.$coddat[0].'" type="EAN128C" class="barcode" size="1.35" height="0.75" />
						'.$coddat[0].'
					</div>

					<!-- BLOQUE X3 CÓDIGO/DATO -->
					<!-- BLOQUE X3 DATOS -->

					<br><br>
					<div style="margin-right: 9px;"><hr class="marg-0"></div>
					<div class="center-align" style="margin-top: 4px;">
						Código de Bulto (para uso en Walk Technology)
						<barcode code="0-34-1-1" type="C128A" class="barcode" height="0.69" /><br>
						0-34-1-1
					</div>
				</div>
			</div>

			<div class="small-4 right-align" style="border-top: solid 1px black;">
				<div style="padding: 4px;">
					<div class="left-align" style="width: 70%; float: left; font-size: .8em; line-height: .36cm;">
						<div style="width: 5%; float: left;"><br></div>
						<div style="width: 95%; float: left;">
							Revisa los detalles de esta orden de flete escaneando el siguiente código QR
						</div>
					</div>
					<div style="width: 30%; float: left;">
						<barcode code="https://www.walktechnology.cl/s?otqr='.$numOD.'" type="QR" class="barcode" size="0.55" error="M" disableborder="1" />
					</div>
				</div>
			</div>
			<div class="small-4 center-align" style="padding-top: 12px; border-top: solid 1px black;">
				<p class="marg-0" style="font-size: .96em;">©2021 Walk</p>
				<p class="marg-0" style="font-size: .83em;">Technology, Chile</p>
			</div>
			<div class="small-4" style="border-top: solid 1px black;">
				<div style="padding: 4px;">
					<p style="font-size: 1.37em; margin: 0; margin-top: 2px;">Bulto 1</p>
					<p class="marg-0" style="font-size: 1.1em; margin-top: -3px;">de 15</p>
				</div>
			</div>
		</div>
	</div>
	<!--<pagebreak />-->

</body>
</html>';

//require_once $_SERVER['DOCUMENT_ROOT'] . '/bootstrap.php';
require_once dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/modulos/librerias/pdf/autoload.php';

$defaultConfig = (new Mpdf\Config\ConfigVariables())->getDefaults();
$fontDirs = $defaultConfig['fontDir'];

$defaultFontConfig = (new Mpdf\Config\FontVariables())->getDefaults();
$fontData = $defaultFontConfig['fontdata'];

$mpdf = new \Mpdf\Mpdf([
	'margin_left' => 30,
	'margin_right' => 30,
	'margin_top' => 11,
	'margin_bottom' => 11,
	'margin_header' => 11,
	'margin_footer' => 10,
	'showBarcodeNumbers' => FALSE,
	'fontDir' => array_merge($fontDirs, [
        $assetsLink.'fonts/',
    ])
]);

try {
	$mpdf->SetAuthor("Walker Bot");
	$mpdf->useSubstitutions = false;
	$mpdf->WriteHTML($html);
	$mpdf->SetJS('this.print();'); //acciona el output de impresión del navegador (por alguna razón no aparece en el chromium edge, pero sí en mozilla y supongo que chrome)
} catch (\Mpdf\MpdfException $e) {
	die ($e->getMessage());
}

$mpdf->Output();