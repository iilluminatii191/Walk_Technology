<?php
#####################################################
##   EL ANÁLISIS INICIAL ES EL IMPORTANTE, MODIFICAR!!   ##
#####################################################

#ANALISAR QUE EL POST SEA UNA PETICIÓN VÁLIDA
if (empty(@$_GET['id']) OR empty(@$_GET['thread']) OR !is_numeric($_GET['id'])){ exit(); }
if (empty($_POST)){ exit(); } if (empty(@$_POST['reply'])){ exit(); }
if (empty(trim($_POST['reply']))){ exit(); }

#REALIZAR CONEXIÓN Y CHEQUEO DE LA SESIÓN
$extract_get = 0; $extract_post = 0; $extract_order="core"; $useOrdersDB=true;
$modulo[1]="accounts"; $modulo[2]="mailing"; $modulo[3]="profiles";
require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/core.php';
if (!is_numeric(decode($_GET['thread']))){ exit(); }

function kill(){ global $_GET;
    exit('<script>
        document.getElementById("msgIntv'.$_GET['id'].'").innerHTML=\'<span class="msg-from-message">Ha ocurrido un error al enviar este mensaje 😭, intenta nuevamente<br><br>Si el problema persiste, <a href="/contacto/" class="white-font wf-hover"><u>contáctanos</u></a>.</span>\';
    </script>');
}

    #CHEQUEO DE SESIÓN
    if(session_logged($_COOKIE['walker_session']) == false){ exit(); } $a = getAccountId();
    if (!empty(@$_GET['bus']) && !empty(@$_GET['bridge'])) {
        $aa=accId_BP(@$_GET['bus'], @$_GET['bridge']);
    } else{ $aa=$a; }

    #SI LA SESIÓN ES VÁLIDA...
    if (!is_null($a)){
        #VERIFICAR QUE SE HAYA ELEVADO
            $hilo=mysqli_real_escape_string($accBD, htmlspecialchars(decode($_GET['thread'])));

            $g=mysqli_fetch_assoc(mysqli_query($accBD, "SELECT emisor_type, emisor, destinatario, asunto, intervencion, elevated, i_solved FROM msg_center WHERE msg_id='$hilo'"));
            if (empty($g)){ kill(); }
            $intervencion=json_decode($g['intervencion'], true, 512, JSON_BIGINT_AS_STRING);
            if (empty($intervencion)){ kill(); } //si hay algo en el historico de la intervención, es porque no se ha elevado (y si se elevó, se borraron los datos por alguna razón)
            if ($g['emisor_type'] == 0){ exit('<script> alert("Hmm, ha ocurrido un error interno al verificar ciertos detalles... *sistema explotando.\n\nContáctanos indicando el error ETN0."); </script>'); }

        #ACTUALIZAR HILO (EN EL APARTADO PROPIO DE LA ELEVACIÓN)
            //PREPARAR DATOS
                $NewKy=array_key_last($intervencion)+1;
                $intervencion[$NewKy]['dt']=$fecha_actual;
                $intervencion[$NewKy]['u']=$aa; $intervencion[$NewKy]['ur']=$a;
                $intervencion[$NewKy]['mg']=htmlspecialchars(trim($_POST['reply']));
                $intervencion=mysqli_real_escape_string($accBD, json_encode($intervencion));

            //EJECUTAR
                mysqli_query($accBD, "UPDATE msg_center SET intervencion='$intervencion' WHERE msg_id='$hilo'");
                if (mysqli_error($accBD)){ kill();}

        #NOTIFICAR AMBOS PARTICIPANTES
            $mailDat['asunto']=$g['asunto'];
            $mailDat['interventor']=directProfileName($aa);
            $mailDat['reply']=htmlspecialchars(trim($_POST['reply']));

            $mailDat['to']=$g['emisor']; sendMail(21, $mailDat); //THIS MAN
            $mailDat['to']=$g['destinatario']; sendMail(21, $mailDat); //THE OTHER MAN

        #FINALIZAR ?>
            <script>
                document.getElementById("msgIntv<?=$_GET['id']?>").innerHTML='<span class="msg-from-message"><?=preg_replace("/[\r\n|\n|\r]+/", "<br>", trim(str_replace("'", "\'", trim($_POST['reply']))))?></span>';
                document.getElementById("intvNewMSG").value="";
                document.getElementById("intvNewMSG").focus();
            </script><?php exit();
    } else{
        exit('<script> alert("Ha ocurrido un error. Cierra todas las ventanas y vuelve a iniciar sesión."); </script>');
    }
?>