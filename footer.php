<?php if (!isset($_GET['iframe'])){ ?>
<footer class="dark-bg" style="background: linear-gradient(45deg, #4a00b0c9/*#4a00b0c7*/, #290062d1); border-top-left-radius: 29px; border-top-right-radius: 29px;">
	<div class="last-container">
		<div class="grid-x grid-padding-x" style="width: 100%;">
			<div class="large-3 medium-12 cell">
				<center>
					<a href="/"><img src="<?=$assetsLink?>logo/logo.png" style="width: 99%; max-width: 400px;"></a><br>
					Compra, vende, conoce, asesórate, obtén empleos y mucho más solo en Walk Technology.
				</center>
			</div>
			<div class="large-3 medium-12 cell">
				<a class="mobile-only"><br><br><br></a>
				<h4><b>ENLACES ÚTILES</b></h4>
				<a href="/" class="footer-link">INICIO</a>
				<a href="/pages/beneficios/" class="footer-link">BENEFICIOS</a>
				<a href="/pages/nosotros/" class="footer-link">SOBRE NOSOTROS</a>
				<a href="/contacto/" class="footer-link">CONTACTO</a>
				<a href="/account/" class="footer-link">INICIAR SESIÓN / REGISTRARME</a>
				<a href="/pages/emprende/" class="footer-link">EMPRENDER EN WALK</a>
				<a href="/pages/comisiones/" class="footer-link">COMISIONES</a>
				<!--<a href="/pages/.html" class="footer-link">AYUDA</a>-->
				<a href="/pages/convenios/" class="footer-link">CONVENIOS</a>
				<!--<a href="/" class="footer-link">PRENSA Y COMUNICADOS</a>-->
			</div>
			<div class="large-3 medium-12 cell">
				<a class="mobile-only"><br><br><br></a>
				<h4><b>CONTÁCTANOS</b></h4>
				<a href="https://wa.me/<?=$info['whatsapp']?>" class="footer-link-inline"><img src="<?=$assetsLink?>images/whatsapp.svg" style="height: 20px;"> +<?=$info['whatsapp']?></a><br>
				<a href="https://www.facebook.com/<?=$info['facebook']?>/" class="footer-link-inline"><img src="<?=$assetsLink?>images/facebook-f.svg" style="height: 20px;"> @<?=$info['facebook']?></a><br>
				<a href="https://www.instagram.com/<?=$info['instagram']?>/" class="footer-link-inline"><img src="<?=$assetsLink?>images/instagram.svg" style="height: 20px;"> @<?=$info['instagram']?></a><br>
				<a href="https://www.twitter.com/<?=$info['twitter']?>/" class="footer-link-inline"><img src="<?=$assetsLink?>images/twitter.svg" style="height: 20px;"> @<?=$info['twitter']?></a><br><br>
				
				<a href="mailto:<?=$info['correo']?>" class="footer-link-inline"><img src="<?=$assetsLink?>images/envelope.svg" style="height: 20px;"> <?=$info['correo']?></a><br><br>

				<!--<a href="tel:<?=$info['callcenter']?>" class="footer-link-inline"><img src="<?=$assetsLink?>images/phone-alt.svg" style="height: 20px;"> +<?=$info['callcenter']?></a><br>
				<?=nl2br($info['horario_callcenter'])?>-->
			</div>
			<div class="large-3 medium-12 cell">
				<a class="mobile-only"><br><br><br></a>
				<h4><b>NEWSLETTER</b></h4>
				SUSCRIBETE ¡Y recibe lo que estabas buscando!<br>
				<form action="/newsletter/" method="post" style="margin-top: 4px;">
					<input type="email" name="newsletter_mail" placeholder="yo@mimail.com" style="margin: 0; border-top-left-radius: 7px; border-top-right-radius: 7px;">
					<input class="button primary" type="submit" value="SUSCRIBIRME" style="width: 100%; border-bottom-left-radius: 7px; border-bottom-right-radius: 7px;">
				</form>
			</div>
		</div>
	</div>

	<hr>
	<div class="ending-container">
		<div class="grid-x grid-padding-x" style="width: 100%;">
			<div class="large-6 medium-12 cell">
				©2019-<?=date('Y')?> <?=$info['razon_social']?>, Chile.
			</div>
			<div class="large-6 medium-12 cell right-align">
				Hecho con ❤ en la Araucanía
			</div>
		</div>
	</div>
</footer> <?php
}

#Registro en el log de Visitas
	if (!isset($prev_cookie)) {
		$post_info = json_encode($_POST); $get_info = json_encode($_GET); if (!isset($ref)){ $ref = "0"; }
		$analyticsBD = new MySQLi("localhost", "root", "Banana4998_", "walk_analytics"); $analyticsBD->set_charset('utf8');

		$wid=mysqli_real_escape_string($analyticsBD, htmlspecialchars(convert_uudecode($_COOKIE['walker_session'])));

		mysqli_query($analyticsBD, "INSERT INTO walkers_log (wi, fecha, section, ref, post_info, get_info) VALUES ('$wid', '$fecha_actual', '$section', '$ref', '$post_info', '$get_info')");
	}

#Botón de acceso al carro
	if (!isset($disableCartBtn)){ //!isset($bedge_cadena)
		if ($enable_dashboard == true){
			$accId = getAccountId();
			$getCart = mysqli_fetch_assoc(mysqli_query($accBD, "SELECT cart FROM accounts WHERE wid='$accId'"));
			$cart = json_decode($getCart['cart'], true, 512, JSON_BIGINT_AS_STRING);
		} else{
			$wid=mysqli_real_escape_string($accBD, getWalkerId());
			$getCart = mysqli_query($accBD, "SELECT content FROM temp_carts WHERE walker_id='$wid'");
			if (!empty($getCart) && mysqli_num_rows($getCart)){
				$mCart = mysqli_fetch_assoc($getCart);
				$cart = json_decode($mCart['content'], true, 512, JSON_BIGINT_AS_STRING);
			} else{ $cart = null; }
		}
		
		if (!empty($cart)){ echo'<a href="/transac-flow/cart/" class="toCart-btn">COMPLETAR MI PEDIDO</a>'; }
	}

#Liberación de Recursos de la Base de Datos
	if(!empty($alienBD) && !isset($disableKillAlien)){ mysqli_close($alienBD); }

#Asistente
	if ($enable_dashboard == true){
		//echo'<a href="/transac-flow/cart/" class="asistant"><img src="'.$assetsLink.'images/asistente.png"></a>';
	}
?>
</html><?php exit(); /*por alguna razón hay secciones como en los mensajes que algo queda procesando... para evitar fuga de recursos, el footer termina la ejecución de todo aquí*/ ?>