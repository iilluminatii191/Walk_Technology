<?php $here = "messages"; $js[1] = "zepto"; $deleteHubContainer=true; require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/dashboard-header.php'; ?>
<!-- CUERPO -->
<div class="medium-container mob-apply-containerv2">
    <div class="grid-x">
        <div class="large-8 small-12">
            <h2 style="font-family: Titillium-Bold;">MIS MENSAJES</h2>
        </div>
        <!--<div class="large-4 small-12 centr-centro-pag">
            <a href="new/?<?=$bedge_cadena?>" class="button secondary searcherbtns-formato w-100p marg-0" style="border-radius: 30px;">Escribir nuevo mensaje a</a>
        </div>-->
    </div>

    <div class="grid-x"><?php $sinLeer="theme-medium"; $leido="dark-bg";
    $get=mysqli_query($accBD, "SELECT msg_id, emisor_type, emisor, destinatario, asunto, mensajes, elevated, i_solved FROM msg_center WHERE destinatario='$account' OR emisor='$account' ORDER BY last_mod_date DESC");
    while ($thing=mysqli_fetch_assoc($get)){ $ok=true;
        $mensajes=json_decode($thing['mensajes'], true, 512, JSON_BIGINT_AS_STRING);
        $lastMsg=array_reverse($mensajes, true); $msgKey=key($lastMsg);
        $link="alt/?thread=".encode($thing['msg_id'])."&$bedge_cadena";

        if ($thing['destinatario'] == $account){ $rol="to"; }
        elseif ($thing['emisor_type'] == 1 && $thing['emisor'] == $account){ $rol="from"; }

        //echo $lastMsg[$msgKey]['by']."-".$rol;
        if ($rol == "to" && $lastMsg[$msgKey]['by'] == "to"){ $ok="Visto"; $no="Enviado"; $pp=1; } //sender
        elseif ($rol == "from" && $lastMsg[$msgKey]['by'] == "from"){ $ok="Visto"; $no="Enviado"; $pp=1; } //s
        else{ $ok="Leído"; $no="Sin leer"; } //receptor

        if (empty($thing['asunto'])){ $asunto="Sin asunto"; }
        else{ $asunto=$thing['asunto']; }

        if ($thing['elevated'] > 0 && $thing['i_solved'] == 0){ //si hay intervención, y mientras esté activa...
            $asunto='<span style="color: red;margin-top: -7px !important;display: inline-block;line-height: 0px !important;font-size: 1.26em;"> &#9679;</span> &nbsp;'.$asunto;
        }

        if (@$lastMsg[$msgKey]['visto'] == true){
            $estadoColor=$leido; $estadoName='<img src="'.$assetsLink.'images/check-double.svg" style="height: 23px;">&nbsp; '.$ok; $carta="envelope-open-text";
        } else{
            $estadoColor=$sinLeer; $estadoName='<img src="'.$assetsLink.'images/check.svg" style="height: 23px;">&nbsp; '.$no; $carta="envelope";
            if (@$pp == true){ $carta="paper-plane"; unset($pp); }
        }

        $dateBruto=$lastMsg[$msgKey]['date']; $fechaMsg=strtotime(date("d-m-Y", strtotime($dateBruto)));
        $fechaNow = strtotime(date("d-m-Y",time()));
        if ($fechaMsg == $fechaNow){ $showDate=date("H:i", strtotime($dateBruto))."hrs."; }
        else{ $showDate=date("d/m/Y", strtotime($dateBruto)); } echo'

        <div class="medium-6 small-12 card white-font marg-0" style="padding: 23px/*14px*/ /*3px*/9px 0 /*3px*/9px;">
            <div class="grid-x grid-padding-x '.$estadoColor.'" style="padding: 9px;border-radius: 10px;">
                <a href="'.$link.'" class="large-1 small-2 centr-centro-pag">
                    <img src="'.$assetsLink.'images/'.$carta.'.svg" style="height: 27px;">
                </a>
                <div class="large-7 small-7 cell">
                    <a href="'.$link.'" class="white-font"><h4 class="marg-0" style="font-family: Titillium-Bold; line-height: 23px;">'.$asunto.'</h4>
                    <!--Enviado por: <a href="/profile/?id=" class="wf-hover cursiva h5">Hannss</a>-->
                    <div class="ellipsis-break">'.str_replace("<br>"," ",trim($lastMsg[$msgKey]['msg'])).'</div></a>
                </div>
                <div class="large-4 small-3 right-align">
                    <a href="'.$link.'" class="white-font">
                        <h6 class="marg-0">'.$showDate.'</h6>
                        <h4 class="marg-0" style="line-height: 23px;">'.$estadoName.'</h4>
                    </a>
                </div>
            </div>
        </div>';
    }
//$json[1]['msg']="Holo sr. banana"; $json[1]['date']=$fecha_actual; $json[1]['visto']=false;
//echo json_encode($json);
    if (!isset($ok)){ echo'
        <div class="small-12">
            <br class="mobile-only">
            <span class="center h2 displayBlock marg-0" style="font-family: Titillium-Bold;">Hmmm...</span>
            <span class="center h3 displayBlock" style="line-height: 30px;">Parece que no tienes mensajes 🧐</span>
        </div>';
    }
    ?></div>
    <br class="small-only">
</div>
<!-- FIN DEL CUERPO -->
</div></div> </body>
<?php $disableCartBtn=true; require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/footer.php'; ?>