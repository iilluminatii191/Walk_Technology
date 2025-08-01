<?php
#####################################################
##   EL ANÁLISIS INICIAL ES EL IMPORTANTE, MODIFICAR!!   ##
#####################################################

#ANALISAR QUE EL POST SEA UNA PETICIÓN VÁLIDA
if (empty(@$_GET['z'])){ exit(); }
if (empty($_POST)){ exit(); } if (!isset($_POST['urgencia']) OR !isset($_POST['elevatorpitch'])){ exit(); }
if (empty(trim($_POST['elevatorpitch']))){
    echo'<script> alert("Escribe los argumentos que quieres enviar para continuar."); </script>';
}

#REALIZAR CONEXIÓN Y CHEQUEO DE LA SESIÓN
$extract_get = 0; $extract_post = 0; $extract_order="core"; $useOrdersDB=true;
$modulo[1]="accounts"; $modulo[2]="mailing";
require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/core.php';
if (!is_numeric(decode($_GET['z']))){ exit(); }

function kill(){ global $assetsLink;
    exit('<hr><center>
        <img src="'.$assetsLink.'images/times-circle-white.svg" style="height: 43px; margin-top: 14px;">
        <p style="font-family: Titillium-Bold;margin: 0;font-size: 1.9em;margin-top: -7px;">Ocurrió un error 😭</p>
        <p style="font-size: 1.2em;font-style: italic;margin-top: -3px;">Reinicia la página y vuelve a intentarlo.<br><br>Si el problema persiste, <a href="/contacto/" class="white-font wf-hover"><u>contáctanos</u></a> para elevarlo manualmente</p>
    </center>');
}

    #CHEQUEO DE SESIÓN
    if(session_logged($_COOKIE['walker_session']) == false){ exit(); } $a = getAccountId();
    if (!empty(@$_GET['bus']) && !empty(@$_GET['bridge'])) {
        $aa=accId_BP(@$_GET['bus'], @$_GET['bridge']);
    } else{ $aa=$a; }

    #SI LA SESIÓN ES VÁLIDA...
    if (!is_null($a)){
        #VERIFICAR QUE NO SE HAYA ELEVADO ANTES
            $hilo=mysqli_real_escape_string($accBD, htmlspecialchars(decode($_GET['z'])));

            $g=mysqli_fetch_assoc(mysqli_query($accBD, "SELECT emisor_type, emisor, destinatario, asunto, intervencion FROM msg_center WHERE msg_id='$hilo'"));
            if (empty($g)){ kill(); }
            $oldIntv=json_decode($g['intervencion'], true, 512, JSON_BIGINT_AS_STRING);
            if (!empty($oldIntv)){ kill(); } //si hay algo en el historico de la intervención, es porque no se ha elevado (y si se elevó, se borraron los datos por alguna razón)
            if ($g['emisor_type'] == 0){ exit('<script> alert("Lo sentimos, no podemos elevar este mensaje...\n\nSi requieres de todas formas nuestra asistencia, contáctanos para revisar cómo podemos ayudar."); </script>'); }

        #ACTUALIZAR HILO (EN EL APARTADO PROPIO DE LA ELEVACIÓN)
            //PREPARAR DATOS
                $urgencia=$_POST['urgencia'];
                if ($urgencia == 1){ $urgencia=2; } //medianamente urgente
                elseif ($urgencia == 2){ $urgencia=1; } //urgente
                else{ $urgencia=3; } //por si llega otro valor o simplemente no llega

                $argumento=mysqli_real_escape_string($accBD, htmlspecialchars(trim($_POST['elevatorpitch'])));

                $intervencion=array();
                $intervencion[0]['dt']=$fecha_actual;
                $intervencion[0]['xc']=null; //ejecutivo asignado (sin asignar)
                $intervencion[0]['u']=$aa; $intervencion[0]['ur']=$a;
                $intervencion=mysqli_real_escape_string($accBD, json_encode($intervencion));

            //EJECUTAR
                mysqli_query($accBD, "UPDATE msg_center SET elevated='$urgencia', argumento='$argumento', intervencion='$intervencion' WHERE msg_id='$hilo'");
                if (mysqli_error($accBD)){ kill();}

        #NOTIFICAR AMBOS PARTICIPANTES
            $mailDat['asunto']=$g['asunto'];

            $mailDat['to']=$g['emisor']; sendMail(20, $mailDat); //THIS MAN
            $mailDat['to']=$g['destinatario']; sendMail(20, $mailDat); //THE OTHER MAN

        #INDICAR ÉXITO O FRACASO
            exit('<script> document.getElementById("wa").innerHTML=\'\'; </script><center>
                <img src="'.$assetsLink.'images/check-circle.svg" style="height: 43px; margin-top: 14px;">
                <p style="font-family: Titillium-Bold;margin: 0;font-size: 1.9em;margin-top: -7px;">¡Listo!</p>
                <p style="font-size: 1.2em;font-style: italic;margin-top: -3px;line-height: 25px;">Se elevó el mensaje, revisaremos el caso a la brevedad posible</p>
            </center>');
    } else{
        exit('<script> alert("Ha ocurrido un error. Cierra todas las ventanas y vuelve a iniciar sesión."); </script>');
    }
?>