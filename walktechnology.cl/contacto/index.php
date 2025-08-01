<?php
    $title = "Contacto"; $section = "contacto";
    $extract_get = 0; $extract_post = 1; $extract_order=null;
    require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/header.php';
?>

<body style="background: url(<?=$assetsLink?>images/panoramic-planetfrom-view-bg.jpg) no-repeat center top; background-size: cover; background-attachment: fixed;">
	<!-- STARTING BREADCRUMB -->
		<div class="breadcrumb desktop-only">
            Estás en: &nbsp; <a href="/" class="white-font wf-hover bold">INICIO</a> &nbsp; >  &nbsp; CONTACTO
		</div>
	<!-- /end BREADCRUMB -->

	<div class="mobile-only"> <!--Mobile Margin -->
		<br>
	</div>
    
    <div class="container">
        <h1>¡CONTÁCTANOS!</h1>
        <div class="grid-x grid-padding-x" style="opacity: 0.89;">
            <div class="large-6 medium-12 cell" style="background-color: rgba(199,199,199,.55);"><form action="" method="post">
                <label>¿En qué te podemos ayudar?
                    <textarea placeholder="Escribe aquí tu mensaje" name="mensaje" rows="4" required autofocus></textarea>
                </label>
                
                <label>¿Cómo te llamas?<br><?php
                    if ($enable_dashboard == true) {
                        $name = mb_strtoupper(getName(getAccountId(),null));
                        $disabled = "disabled";
                        echo'<input type="hidden" name="mode" value="1">';
                    } else{ $name=null; $disabled=null; }
                    ?><input type="text" name="name" placeholder="Escribe aquí tu nombre" value="<?=$name?>" <?=$disabled?>>
                </label>
                
                <label>Por último, ¿cómo prefieres que respondamos tu mensaje?
                    <input type="radio" id="radio1" name="replyWay" value="call" checked>
                    <label style="width: 50%; font-size: 1em;" class="mob-w-100p" for="radio1">Llamada telefónica</label>
                    <input type="radio" id="radio2" name="replyWay" value="email">
                    <label style="width: 50%; font-size: 1em;" class="mob-w-100p" for="radio2">Correo electrónico</label>
                    
                    <input type="text" name="replyTo" placeholder="Escribe aquí tu teléfono o e-mail" required>
                </label>
                
                <div id="hp">
                    <label>Dejar esto en blanco</label>
                    <input type="text" id="dejarenblanco" name="dejarenblanco" />
                    <label>No cambiar esto</label>
                    <input type="text" value="http://" name="nocambiar" />
                </div>

                <input class="button secondary searcherbtns-formato w-100p" type="submit" value="Enviar Mensaje">
            </form></div>
            <div class="large-6 medium-12 cell mob-marg-top-20px">
                <div class="icon-circle"><img src="<?=$assetsLink?>images/whatsapp.svg" style="width: 30px;"></div>
                <h4><b>Whatsapp</b></h4>
                <h5 style="margin-top: -7px;"><a href="whatsapp:56936233740" class="white-font wf-hover">+56 9 3623 3740</a></h5><br>
                
                <div class="icon-circle">&nbsp;<img src="<?=$assetsLink?>images/facebook-f.svg" style="height: 30px;">&nbsp;</div>
                <h4><b>Facebook</b></h4>
                <h5 style="margin-top: -7px;"><a href="https://www.facebook.com/walktechnology" class="white-font wf-hover">@walktechnology</a></h5><br>
                
                <div class="icon-circle"><img src="<?=$assetsLink?>images/instagram.svg" style="height: 30px;"></div>
                <h4><b>Instagram</b></h4>
                <h5 style="margin-top: -7px;"><a href="https://www.instagram.com/walktechnology" class="white-font wf-hover">@walktechnology</a></h5><br>
                
                <div class="icon-circle"><img src="<?=$assetsLink?>images/twitter.svg" style="height: 30px;"></div>
                <h4><b>Twitter</b></h4>
                <h5 style="margin-top: -7px;"><a href="https://www.twitter.com/walktechnology" class="white-font wf-hover">@walktechnology</a></h5><br>
                
                <div class="icon-circle"><img src="<?=$assetsLink?>images/phone-alt.svg" style="height: 30px;"></div>
                <h4><b>Call Center</b></h4>
                <h5 style="margin-top: -7px;"><a href="tel:936233740" class="white-font wf-hover">+56 9 3623 3740</a></h5>
            </div>
        </div>
    </div>
</body>

<?php require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/footer.php'; ?>