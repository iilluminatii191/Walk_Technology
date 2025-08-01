<?php
    $title = "Iniciar Sesión"; $section = "login"; $js[1]="zepto";
    $extract_get = 0; $extract_post = 0; $extract_order="core";
    if ($_POST && isset($_COOKIE['walker_session'])) {
        $modulo[1]="analytics"; $modulo[2]="accounts"; $modulo[3]="transactions"; $modulo[4]="mailing";
        require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/core.php';

        if (isset($_POST['walker'])) {
            $walker = $_POST['walker'];
            if (validar_email($walker) == true){
                $account_id = walkerSearchMail(mb_strtolower($walker), true);
                if (!empty($account_id)){ //Verifica si el usuario está registrado
                    if ($account_id['tipo'] == 1){ //si el correo está vinculado a una empresa
                        $error = "No puedes iniciar sesión con la cuenta de una empresa.";
                    } else{ //permitir inicio de sesion
                        $putPassword = true; $account_id=$account_id['wid'];
                        $account = login_reg(1, mb_strtolower($walker), $account_id); //número de inicio de sesión
                    }
                } else{ //Derivación a crear la cuenta
                    $punch_bus_link = null;
                    if (isset($_GET['redir_to'])){ $punch_bus_link="&redir_to=".urlencode($_GET['redir_to']); }
                    header('Location: signup/?walker='.$walker.$punch_bus_link);
                }
            } else{
                $error = "El e-mail introducido es inválido.";
            }
        } elseif (isset($_POST['pass']) OR (!empty(@$_POST['code']) && !empty(@$_POST['newPass']) && !empty(@$_POST['checkNewPass']))) { //si envía contraseña ($account es un distractor, es el número de inicio de sesión en realidad)
            if (!isset($_POST['mail']) OR !isset($_POST['account'])){ exit(); }
            $walker = $_POST['mail']; //para recordarle el correo (para la gui)
            $account=$_POST['account']; $pass=@$_POST['pass'];

            #CAMBIAR CONTRASEÑA (SI APLICA)
            if (!empty(@$_POST['code']) && !empty(@$_POST['newPass']) && !empty(@$_POST['checkNewPass'])){
                #VERIFICAR QUE LA SESIÓN NO ESTÉ INICIADA
                if (validar_email($walker) == false){ exit(); } else{
                    $acc=walkerSearchMail(mb_strtolower($walker), false);
                    if (empty($acc)){ $error = "Lo sentimos, ha ocurrido un error interno. Por favor intenta nuevamente."; }

                    #VERIFICAR QUE EL EMAIL CON EL QUE SE INTENTA INICIAR SESIÓN ES EL MISMO AL QUE SE LE INTENTA CAMBIAR LA CLAVE
                    $lregMail = login_reg("get_email", $_POST['account'], null);
                    if ($lregMail != $walker){ header("Location: /"); exit(); }

                    if (session_logged($_COOKIE['walker_session'])){ header("Location: /"); exit(); }
                }

                #VERIFICAR CÓDIGO
                if (!isset($error)){
                    $acc=mysqli_real_escape_string($accBD, htmlspecialchars($acc));
                    $res=mysqli_fetch_assoc(mysqli_query($accBD, "SELECT id, code, date FROM temp_confirmation_codes WHERE account='$acc' ORDER BY id DESC LIMIT 1"));
                    if (empty($res)){
                        $error="Lo sentimos, para reintentar cambiar la clave deberás solicitar un nuevo código.";
                    } else{
                        if (strtotime($res['date']) > strtotime($fecha_actual)){
                            $error="El código ingresado expiró. Solicita uno nuevo.";
                        } else{
                            if ($res['code'] == $_POST['code']){
                                #VERIFICAR QUE LAS CONTRASEÑAS NUEVAS COINCIDAN
                                if ($_POST['newPass'] == $_POST['checkNewPass']){
                                    #CAMBIAR CONTRASEÑA
                                    $okPass = password_hash($_POST['newPass'], PASSWORD_DEFAULT);
                                    $mPass=mysqli_real_escape_string($accBD, $okPass);
                                    if (mysqli_query($accBD, "UPDATE accounts SET pass='$mPass' WHERE wid='$acc'")){
                                        #NOTIFICAR AL CLIENTE DEL CAMBIO DE CONTRASEÑA
                                            $data['to']=$acc; sendmail(17, $data);

                                        #ORIENTAR VARIABLES PARA PERMITIR INICIAR SESIÓN
                                            $pass=$_POST['newPass'];
                                    }
                                } else{
                                    $error="Lo sentimos, las claves que ingresaste no coinciden. Por seguridad deberás solicitar un nuevo código.";
                                    $putPassword = true; //para que vuelva a introducir la contraseña
                                }
                            } else{
                                $error="El código ingresado es incorrecto. Solicita un nuevo código.";
                            }
                        }

                        #ELIMINAR CÓDIGO
                        $codeId=$res['id'];
                        mysqli_query($accBD, "DELETE FROM temp_confirmation_codes WHERE id='$codeId'");
                    }
                }
            }

            #INICIAR SESIÓN
            if (verify_password($account, $pass) == true) {
                $account_id = walkerSearchMail(mb_strtolower($walker), false);
                $visitorId=mysqli_real_escape_string($accBD, getWalkerId());
                $getCart=mysqli_fetch_assoc(mysqli_query($accBD, "SELECT content FROM temp_carts WHERE walker_id='$visitorId'"));
                if (login_reg(2, $account, $account_id) == true) { //account es el número de inicio de sesión
                    #SI HABÍA CARRO TEMPORAL, PASARLO AL DE LA CUENTA Y ELIMINAR EL OTRO
                        if (!empty($getCart)) {
                            #OBTENER CARROS
                            $tempCart=json_decode($getCart['content'], true, 512, JSON_BIGINT_AS_STRING);
                            $onaccountCart=getCart();

                            #COMBINAR CARRO NUEVO CON EL QUE YA HABÍA EN LA CUENTA
                            $lastKey=array_key_last($tempCart);
                            if (!empty($onaccountCart[0])){
                                foreach ($onaccountCart[0] as $cartKey => $ct){
                                    $lastKey++; $tempCart[$lastKey]=$ct;
                                }
                            }

                            #ACTUALIZAR CARRO DE LA CUENTA
                            $tempCart=mysqli_real_escape_string($accBD, json_encode($tempCart));
                            if (mysqli_query($accBD, "UPDATE accounts SET cart='$tempCart' WHERE wid='$account_id'")){
                                #ELIMINAR CARRO TEMPORAL
                                mysqli_query($accBD, "DELETE FROM temp_carts WHERE walker_id='$visitorId'");
                            }
                        }

                    #REDIRECCIÓN
                    if (isset($_GET['redir_to'])) {
                        header('Location: '.base64_decode($_GET['redir_to']));
                        exit();
                    } else{
                        header('Location: dashboard/');
                    }
                } else{
                    $error_gui = true;
                }
            } else{
                $putPassword = true; //para que vuelva a introducir la contraseña
                $account = $account; //para recordarle el número de inicio de sesión
                if (!isset($error)){ $error = "La contraseña ingresada es inválida."; }
            }
        } else{
            $error = "Error desconocido";
        }
    }

    require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/header.php';
?>

<body class="theme-hub">
	<!-- STARTING BREADCRUMB -->
		<div class="breadcrumb desktop-only">
            Estás en: &nbsp; <a href="/" class="white-font wf-hover bold">INICIO</a> &nbsp; >  &nbsp; INICIAR SESIÓN
		</div>
	<!-- /end BREADCRUMB -->

	<div class="mobile-only"> <!--Mobile Margin -->
		<br><br>
	</div>
    
    <div class="container mob-apply-containerv2">
        <h1 id="title">INICIAR SESIÓN</h1>
        <div class="grid-x grid-padding-x">
            <div class="large-7 medium-12 cell white-bg" style="height: 100%;"><?php
                if (isset($putPassword)){ echo'
                    <form action="" method="post" id="formMaster">
                        <label><h4 id="subtitle" class="dark-font" style="margin: 8px 0px 17px 0px;">Ahora escribe tu contraseña...</h4>
                            <h5 class="dark-font">'.$walker.' <a href="">[Modificar correo]</a></h5>
                            <div id="normalPass">
                                <input class="shadow" name="pass" type="password" placeholder="Escribe aquí la contraseña de tu cuenta" required autofocus>
                            </div>
                            <div id="recoverPass" style="display: none;">
                                <ul class="dark-font" style="margin-bottom: 0 !important;"><li>A continuación escribe el código que te enviamos:</li></ul>
                                <input class="shadow" id="makeMe1" name="code" type="number" placeholder="Escribe el código de seguridad">

                                <ul class="dark-font" style="margin-bottom: 0 !important;"><li>Ahora escribe una nueva contraseña:</li></ul>
                                <input class="shadow" id="makeMe2" name="newPass" type="password" placeholder="Escribe la nueva contraseña">

                                <ul class="dark-font" style="margin-bottom: 0 !important;"><li>Confirma la nueva contraseña:</li></ul>
                                <input class="shadow" id="makeMe3" name="checkNewPass" type="password" placeholder="Repite la nueva contraseña">
                            </div>
                            <input type="hidden" name="account" value="'.$account.'">
                            <input type="hidden" name="mail" value="'.$walker.'">
                        </label>';

                        if (isset($error)) { echo'<h5 style="color: red;">'.$error.'</h5>'; } echo'
                        
                        <input id="btnSubmit" class="button primary searcherbtns-formato w-100p" type="submit" value="INICIAR SESIÓN">
                        <center id="btnRecover"><a onclick="recoverPass()" class="dark-font df-hover bold-hover" style="font-size: 1.13em; margin-top: -15px;"><img src="'.$assetsLink.'images/key.svg" style="height: 20px; margin-top: -5px;"> &nbsp;OLVIDÉ MI CONTRASEÑA<br><br></a></center>
                        <center id="loading" style="display: none;"><span class="dark-font" style="font-size: 1.13em; margin-top: -15px;"><img src="'.$assetsLink.'infinity-loader.svg" style="height: 40px; margin-top: -5px;"> &nbsp;CARGANDO...<br><br></span></center>
                        <!--<center id="success" style="display: none;"><span class="dark-font" style="font-size: 1.13em; margin-top: -15px;"><img src="'.$assetsLink.'images/check-circle-dark.svg" style="height: 20px; margin-top: -5px;"> &nbsp;Por favor revisa tu correo electrónico y sigue las instrucciones que acabamos de enviar para recuperar la clave<br><br></span></center>-->
                    </form>'; //password-recovery/?walker='.$account.' ?>
                    <div id="uva"></div>
                    <script id="bananas">
                        function recoverPass(){
                            $.ajax({
                                type: 'POST', 
                                url: 'recoverPass.php?feel',
                                data: $('#formMaster').serialize(),
                                beforeSend: function () {
                                    document.getElementById("btnRecover").setAttribute("style", "display: none;");
                                    document.getElementById("loading").removeAttribute("style");
                                },
                                success: function (data){
                                    $("#uva").html(data);
                                },
                                error: function (data){
                                    alert("Lo sentimos, ha ocurrido un error de conexión. Por favor intenta nuevamente.");
                                    window.history.back(-1);
                                }
                            });
                        }
                    </script><?php
                } elseif (isset($error_gui)) { echo'
                    <label><h3 class="dark-font" style="margin: 8px 0px 5px 0px;"><img src="'.$assetsLink.'images/times-circle.svg" style="height: 33px;"><b>&nbsp;Ups!, por alguna razón nuestros sistemas han fallado</b></h3>
                        <h5 class="dark-font">Por favor cierra el navegador e intenta todo nuevamente. Si el problema persiste, por favor <a href="/contacto/" class="dark-font df-hover bold">contáctanos</a>.</h5>
                        <a href="/account/" class="button primary" style="font-size: 1.11em; margin-top: 19px;">INTENTAR NUEVAMENTE</a>
                    </label>';
                } else{ echo'
                    <form action="" method="post">
                        <label><h4 class="dark-font" style="margin: 8px 0px 5px 0px;">Indícanos cuál es tu e-mail</h4>
                            <input class="shadow" type="text" name="walker" placeholder="Escribe aquí tu e-mail" required>
                        </label>';

                        if (isset($error)) { echo'<h5 style="color: red;" id="errortxt">'.$error.'</h5>'; } echo'

                        <input class="button primary searcherbtns-formato w-100p" type="submit" value="SIGUIENTE">
                    </form>';
                }
            ?></div>
            <div class="large-5 medium-12 cell mob-marg-top-20px">
                <div class="card shadow white-font mix5-bg">
                    <h3 class="title">CÓMO FUNCIONA</h3>
                    <div class="grid-x grid-padding-x" style="width: 100%;">
                        <div class="medium-2 small-12 cell">
                            <div class="step">
                                <span class="holder">PASO</span>
                                <span class="no">1</span>
                            </div>
                        </div>
                        <div class="medium-10 small-12 cell">
                            <span class="stp-title">IDENTIFICATE</span>
                            <span class="stp-description">Escribe el E-Mail con el que te registraste. Si nunca te has registrado, procederás a crear una cuenta.</span>
                        </div>
                        <div class="medium-2 small-12 cell">
                            <div class="step">
                                <span class="holder">PASO</span>
                                <span class="no">2</span>
                            </div>
                        </div>
                        <div class="medium-10 small-12 cell">
                            <span class="stp-title">CONFIRMA LOS DATOS</span>
                            <span class="stp-description">Si ya tenías una cuenta, te pediremos que escribas la contraseña; de lo contrario, te indicaremos las instrucciones para crear la cuenta.</span>
                        </div>
                        <div class="medium-2 small-12 cell">
                            <div class="step">
                                <span class="holder">PASO</span>
                                <span class="no">3</span>
                            </div>
                        </div>
                        <div class="medium-10 small-12 cell">
                            <span class="stp-title">¡LISTO!</span>
                            <span class="stp-description">Si no puedes iniciar sesión, <a href="/contacto/" class="white-font wf-hover">contáctanos</a> y juntos solucionaremos el problema 😉.</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

<?php require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/footer.php'; ?>