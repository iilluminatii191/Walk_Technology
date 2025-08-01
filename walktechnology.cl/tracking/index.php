<?php $section = "pubTracking"; $extract_get = 0; $extract_post = 0; $extract_order=null; $title="Seguimiento";
require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/header.php';

$amarillo="rgb(56 78 45 / 32%)"; $azul="rgb(45 66 78 / 32%)";
if (!empty(@$_GET['envio'])){
	if (!is_numeric($_GET['envio'])){
		unset($_GET['envio']); $makeAlert=true;
		$emotionFocus=$amarillo;
	} else{ $emotionFocus=$azul; }
} else{ $emotionFocus=$amarillo; }

#TRADUCCIÓN DE NÚMS. A FRASES \ el primer índice es el del idioma (0=español | 1=inglés | 2=portugués ...)
	$translatTracking[0][-2]=""; //los negativos son los problemas (rechazado por destinatario, no hay moradores, entrega reprogramada, etc.)
	$translatTracking[0][-1]="Envío anulado";
	$translatTracking[0][0]="Información del envío recibida";
	$translatTracking[0][1]="Envío confirmado por el transportista";
	$translatTracking[0][2]="Recolección agendada";
	$translatTracking[0][3]="Envío recolectado"; //también "recepcionado" sonaría bonito para combinar este y el 4, pero mejor ser más específicos
	$translatTracking[0][4]="Envío recibido"; //por ejemplo en una sucursal (tiene la misma función que el 3, pero este está enfocado en cuando el cliente entrega los bultos)
	$translatTracking[0][5]="Entrada a centro de tránsito en ";
	$translatTracking[0][6]="Salida de centro de tránsito en";
	$translatTracking[0][7]="Envío en reparto";
	$translatTracking[0][8]="Envío entregado";




?>

<body class="category-bg" style="background: linear-gradient(<?=$emotionFocus?>,rgb(6 33 46 / 60%)), url(<?=$assetsLink?>images/080821.jpg);     background-position: top !important;">
	<!-- STARTING BREADCRUMB -->
		<div class="breadcrumb desktop-only">
			Estás en: &nbsp; <a href="/" class="white-font wf-hover bold">INICIO</a> &nbsp; > &nbsp; SEGUIMIENTO DE ENVÍOS
		</div>
	<!-- /end BREADCRUMB -->
	<div class="mobile-only"><br><br><br></div><?php
	if (isset($makeAlert)){ ?>
		<script> alert("El número ingresado es inválido. Los números de seguimiento son SOLO NÚMEROS"); </script><?php
	}
    
    if (!isset($_GET['envio'])){ $containerBorder0="mob-border0-container"; }
    ?><!--Contenido-->
    <div class="container <?=@$containerBorder0?>"><?php
	    if (!isset($_GET['envio'])){ //input para escribir el número de seguimiento ?>
	    	<form action="" method="get">
		    	<br><br><h1 class="center-align" style="font-family: Titillium-Bold;">Seguimiento de Envíos</h1><br>
		    	<div class="centr-centro-pag" style="margin-bottom: 160px;">
		    		<div class="w-50p mob-w-80p">
		    			<input type="number" name="envio" style="border-radius: 5px; font-size: 1.20em;" placeholder="Escribe aquí tu número de seguimiento" required autofocus>
		    			<center><button type="submit" class="button secondary" style="border-radius: 20px;font-size: 1.14em;font-family: 'Titillium-Bold';padding: 7px 22px;margin-top: 7px;margin-bottom: 4px;opacity: .95;">Ver estado del envío &nbsp;<img src="<?=$assetsLink?>images/chevron-right.svg" style="height: 22px; margin-top: -3px;"></button></center><?php

		    			if ($enable_dashboard == true){ ?>
		    				<center class="cursiva">¿Quieres seguir un pedido?: <a href="/account/dashboard/tracking/" class="subrayado" style="    color: antiquewhite;">Ver pedidos</a></center><?php
		    			} else{ ?>
		    				<center class="cursiva">¿No tienes número de seguimiento?, consulta al remitente el número correspondiente a tu envío</center><?php
		    			}
		    		?></div>
		    	</div>
		    </form><?php
	    } else{ ?>
	    	<div class="grid-x">
	    		<div class="large-3 medium-4 small-12 centr-centro-pag">
	    			<div>
	    				<!-- ESTADO -->
			    			<center><div class="centr-centro-pag" style="height: 55px; width: 55px; border-radius: 50px; background: springgreen;">
			    				<img src="<?=$assetsLink?>images/check.svg" style="height: 22px;">
			    			</div></center>
			    			<p class="w-100p center-align" style="font-size: 1.15em;">Envío Ingresado</p>
		    			<!-- FIN DEL ESTADO -->
		    			<center><img src="<?=$assetsLink?>images/arrow-down.svg" style="height: 33px; margin-bottom: 15px;"></center>

	    				<!-- En retiro (Es un punto innecesario para ser una vista resumida, los movimientos se pueden ver justo al lado o abajo de verlo en teléfono) 
			    			<center><div class="centr-centro-pag" style="height: 55px; width: 55px; border-radius: 50px; background: springgreen;">
			    				<img src="<?=$assetsLink?>images/check.svg" style="height: 22px;">
			    			</div></center>
			    			<p class="w-100p center-align" style="font-size: 1.15em;">En Recolección</p>
		    			<center><img src="<?=$assetsLink?>images/arrow-down.svg" style="height: 33px; margin-bottom: 15px;"></center>-->

	    				<!-- ESTADO -->
			    			<center><div class="centr-centro-pag" style="height: 80px; width: 80px; border-radius: 50px; background: aliceblue;">
			    				<img src="<?=$assetsLink?>images/dolly.svg" style="height: 39px;">
			    			</div></center>
			    			<p class="w-100p center-align" style="font-size: 1.15em;">En Tránsito</p>
		    			<!-- FIN DEL ESTADO -->
		    			<center><img src="<?=$assetsLink?>images/arrow-down.svg" style="height: 33px; margin-bottom: 15px;"></center>

	    				<!-- ESTADO -->
			    			<center><div class="centr-centro-pag" style="height: 55px; width: 55px; border-radius: 50px; background: gray;">
			    				<img src="<?=$assetsLink?>images/ellipsis-h.svg" style="height: 22px;">
			    			</div></center>
			    			<p class="w-100p center-align" style="font-size: 1.15em;">Entregado</p>
		    			<!-- FIN DEL ESTADO -->
		    		</div>
	    		</div>
	    		<div class="medium-8 small-12">
	    			<h1 class="marg-0" style="font-family: Titillium-Bold;">Envío #<?=htmlspecialchars($_GET['envio'])?></h1>
	    			<hr style="margin-top: 0;">

	    			<div style="background: rgb(0 0 0 / 30%); border-radius: 11px; padding: 10px;">
		    			<p class="marg-0 bold" style="font-size: 1.27em;"><img src="<?=$assetsLink?>images/angle-double-right.svg" style="height: 33px; margin-top: -4px;">&nbsp; Movimientos</p>
		    			<div  style="font-size: 1.16em;">
			    			<!-- MOVIMIENTO -->
		                    	<div class="grid-x bold" style="margin-bottom: 15px; font-size: 1.05em;">
			                    	<div class="large-3 medium-4 small-12">
			                    		<em>07 / 08 / 2021 &nbsp;&nbsp; 21:47hrs.</em>
			                    	</div>
			                    	<div class="large-9 medium-8 small-12 centr-centro-pag" style="justify-content: flex-start !important;">
			                    		Entrada a centro de tránsito en Lautaro, Chile
			                    	</div>
			                    </div>
		                    <!-- FIN DEL MOVIMIENTO -->
		                    <!-- MOVIMIENTO -->
		                    	<div class="grid-x" style="margin-bottom: 15px;">
			                    	<div class="large-3 medium-4 small-12">
			                    		<em>07 / 08 / 2021 &nbsp;&nbsp; 18:15hrs.</em>
			                    	</div>
			                    	<div class="large-9 medium-8 small-12 centr-centro-pag" style="justify-content: flex-start !important;">
			                    		Envío recepcionado
			                    	</div>
			                    </div>
		                    <!-- FIN DEL MOVIMIENTO -->
		                    <!-- MOVIMIENTO -->
		                    	<div class="grid-x" style="margin-bottom: 15px;">
			                    	<div class="large-3 medium-4 small-12">
			                    		<em>06 / 08 / 2021 &nbsp;&nbsp; 09:54hrs.</em>
			                    	</div>
			                    	<div class="large-9 medium-8 small-12 centr-centro-pag" style="justify-content: flex-start !important;">
			                    		Recolección agendada
			                    	</div>
			                    </div>
		                    <!-- FIN DEL MOVIMIENTO -->
		                    <!-- MOVIMIENTO -->
		                    	<div class="grid-x" style="margin-bottom: 15px;">
			                    	<div class="large-3 medium-4 small-12">
			                    		<em>05 / 08 / 2021 &nbsp;&nbsp; 17:20hrs.</em>
			                    	</div>
			                    	<div class="large-9 medium-8 small-12 centr-centro-pag" style="justify-content: flex-start !important;">
			                    		Información del envío recibida
			                    	</div>
			                    </div>
		                    <!-- FIN DEL MOVIMIENTO -->
		                </div>
		            </div>

	    			<br><fieldset style="border: solid; border-radius: 2px;">
                        <legend style="font-size: 1.23em; padding: 0 3px; margin: 0; font-family: Titillium-Bold;"><img src="<?=$assetsLink?>images/info-circle.svg" style="height: 25px; margin-top: -5px;">&nbsp; Información del Envío</legend>
                        <div class=" grid-x grid-padding-x">
                        	<div class="large-4 medium-6 small-12 cell">
                        		<b>Servicio</b>
                        		<h5>Palta Express</h5>
                        	</div>
                        	<div class="large-4 medium-6 small-12 cell">
                        		<b>Origen</b>
                        		<h5>Lautaro</h5>
                        	</div>
                        	<div class="large-4 medium-6 small-12 cell">
                        		<b>Destino</b>
                        		<h5>Temuco</h5>
                        	</div>
                        </div>
                    </fieldset>
	    		</div>
	    	</div><br><?php
	    }
	?></div>
</body>

<?php require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/footer.php'; ?>