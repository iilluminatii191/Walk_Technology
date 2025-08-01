<?php $dashboard=true;
    if (isset($notExtract)){ $extract_get = 0; $extract_post = 0; }
    else{ $extract_get = 1; $extract_post = 1; } $extract_order="core";
	$modulo[1] = "analytics"; $modulo[2] = "security"; $modulo[3] = "accounts";
    $modulo[4] = "paises"; $modulo[5] = "dates"; $modulo[6] = "zonas";
    $modulo[7] = "dinero"; $modulo[8] = "address"; $modulo[9] = "categories";
    if (isset($uploader)){ $modulo[10] = "uploader"; }
    if ($here == "profile" OR isset($modProf)){ $modulo[11] = "profiles"; } $modulo[12] = "sell-items";
    if (isset($minifier)){ $modulo[13] = "minifier"; }
    if (isset($transactions)){ $modulo[14] = "transactions"; }
    if (isset($messages)){ $modulo[15] = "messages"; }
    if (isset($trabajos)){ $modulo[16] = "trabajos"; }
	require_once dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/core.php';

    $account_id = getAccountId();

    if (isset($var)){ $var="-".$var; } else{ $var=null; }

    $title = "Mi Cuenta"; $section = "usr_dashb-".$here.$var;
    $mode = "persona"; $bedge_cadena = null; $acid=$account_id;
	if (isset($_GET['bus']) && isset($_GET['bridge']) && !empty($_GET['bus']) && !empty($_GET['bridge'])) {
        if (is_business($_GET['bus'], $_GET['bridge']) == true){
            $title = "Mi Empresa"; $section = "emp_dashb-".$here.$var;
            $mode = "business"; $child_name = getBusinessName(decode($_GET['bus']));

            $bedge_cadena = "bus=".urlencode($_GET['bus'])."&bridge=".urlencode($_GET['bridge']);
            $acid=htmlspecialchars(decode(@$_GET['bus']));
        } else{ $bus=null; $bridge=null; $bedge_cadena=null; }
	} else{ $bus=null; $bridge=null; $bedge_cadena=null; }

    $mobHead_ModeLogout=true; //habilita el botón de cerrar sesión para dispositivos móviles
	require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/header.php';
    if ($enable_dashboard == false){ header('Location: /'); }

    if(@$enfasis_color == "dark"){ $enfasis_color = "lightdark-bg"; } //"dark-bg" (lightdark es para la modificación del fondo)
    else{ $enfasis_color = "lightdark-bg"; }

    if (isset($bodyStyle)){
        if ($bodyStyle == "imageFix"){ $bodyStyle=$bsP1.$assetsLink.$bsP2.$bsP3; }
        
        $bodyStyle='style="'.$bodyStyle.'"';
    } else{ $bodyStyle=null; }

    if ($enfasis_color == "lightdark-bg" && !isset($bodyStyle)){
        $bodyStyle='style="background: linear-gradient(/*rgb(0 2 117 / 40%)*//*este fue el último, lo bajé para evitar saturación por usos prolongados del sitio rgb(0 4 255 / 40%)*/rgb(0 67 255 / 40%), rgb(0 0 0 / 60%)/*rgb(13 0 84 / 15%)*/), url('.$assetsLink.'images/6327.jpg);/*354444*/background-size: cover;background-repeat: no-repeat;background-attachment: fixed !important;background-position: center;"';
        //'style="background: linear-gradient(rgb(209 0 228 / 33%), rgb(209 0 228 / 10%)), url(/assets/images/330.jpg); background-size: cover; background-repeat: no-repeat; background-attachment: fixed !important; background-position: center;"'
        //https://image.freepik.com/free-vector/space-game-background-neon-night-alien-landscape_107791-1624.jpg
    }

    if (@$_GET['iframe'] == "board"){ $enfasis_color=""; $bodyStyle="style='background: none !important;'"; }
?>

<body class="<?=$enfasis_color?>" <?=$bodyStyle?> <?=@$bodyjs?>>
<?php if (!isset($_GET['iframe'])){ ?>
    <!-- STARTING BREADCRUMB -->
    <div class="breadcrumb desktop-only">
        Estás en: &nbsp; <a href="/" class="white-font wf-hover bold">INICIO</a> &nbsp; > &nbsp; <?php
        $aStyle = 'white-font wf-hover bold';
        if (isset($wcashMode) OR isset($ordetailMode)){ $link='<a href="/account/dashboard/?'.$bedge_cadena.'" class="'.$aStyle.'">'; $closeLink='</a>'; } else{ $link=null; $closeLink=null; }

        if ($mode == "business"){
            echo'<a href="/account/dashboard/" class="'.$aStyle.'">MI CUENTA</a> &nbsp; > &nbsp; '.$link.'EMPRESA ('.$child_name.')'.$closeLink;
        } elseif ($mode == "persona") {
            echo $link.'MI CUENTA'.$closeLink;
        }
        if (isset($wcashMode)){
            echo' &nbsp; > &nbsp; WALK WALLET';
        } elseif (isset($ordetailMode)){
            echo' &nbsp; > &nbsp; <a href="/account/dashboard/tracking/?'.$bedge_cadena.'" class="'.$aStyle.'">MIS TRANSACCIONES</a> &nbsp; > &nbsp; DETALLES DE LA TRANSACCIÓN';
        }
    ?></div>
    <!-- /end BREADCRUMB -->
<?php } ?>

    <div class="mobile-only"><br></div><?php
        $msgOK='w-100p white-bg dark-font centr-centro-pag'; $msgINV=$msgOK.' invisible';

        $actualMSG_ST=@$_GET['msg'] ? $msgOK : $msgINV;
        if (@$_GET['msg'] == null){ $_GET['msg']="🥚🐇😉"; }
        echo'<div class="'.$actualMSG_ST.'" style="padding: 18px; font-family: Titillium-Bold; margin-top: 13px; margin-bottom: -12px;" id="msgSUP">
            <img src="'.$assetsLink.'images/check-circle-dark.svg" style="height: 24px; margin-top: 3px;"> &nbsp;<span id="msgSUP_IN">'.htmlspecialchars(trim($_GET['msg'])).'</span>
        </div>'; ?>

        <script>
            function showMSG(msg){ //cheap/lite msg
                if (msg == ""){
                    msg="Ha ocurrido un ERROR interno, por favor verifica que lo que hayas hecho se haya aplicado; de no haber ocurrido intenta nuevamente.";
                }

                document.getElementById("msgSUP").setAttribute("class", "<?=$msgOK?>");
                document.getElementById("msgSUP_IN").innerHTML=msg; 
            }
        </script><?php
    
    if (!(isset($wcashMode) OR isset($ordetailMode) OR isset($disableAcHeader))) { ?>

    <div class="container mob-border0-container"> <?php
        $gridPadding = null; $mb="mob-mg-23pxtop";
        if ($mode == "business"){
            echo'<div class="medium-container mob-marg-top-30px" style="padding-bottom: 0 !important;"><a href="/account/dashboard/" class="bold-hover white-font wf-hover back-a-btn marg-0 cursiva">« Volver a Mi Cuenta Personal</a><h2>'.$child_name.'</h2></div>';
            $gridPadding = 'style="margin-top: -21px; margin-bottom: 15px;"'; $mb=null;
        }

        $account=mysqli_real_escape_string($accBD, $acid); unset($acid);
        $sandia=mysqli_fetch_assoc(mysqli_query($accBD, "SELECT cache FROM accounts WHERE wid='$account'"));
        $cache=json_decode($sandia['cache'], true, 512, JSON_BIGINT_AS_STRING); unset($sandia);

        ?><!-- SHORT INFO TILES -->
        <div class="grid-x <?=$mb?>" <?=$gridPadding?>>
            <div class="medium-6 small-12">
                <a href="/contacto/" class="">
                    <div class="thisIs-Animation white-bg dark-font shadow mob-marg0 marg-bottom-10px mob-marg-bottom-0" style="padding: 12px; margin: 23px; border-radius: 3px;">
                        <div class="grid-x">
                            <div class="small-4">
                                <img src="<?=$assetsLink?>images/user-tie.svg" style="height: 21px;">
                                &nbsp;
                                <b>Ejecutivo</b>
                            </div>
                            <div class="small-8 right-align ellipsis-break"><?php
                                if (empty(@$cache['ejecutivo']) OR empty(@$cache['ejecutivoName'])){
                                    echo "Sin asignar";
                                } else{
                                    echo @$cache['ejecutivoName'];
                                }
                            ?></div>
                        </div>
                    </div>
                </a>
            </div>
            <div class="medium-6 small-12">
                <a href="/account/dashboard/walkCash/?<?=$bedge_cadena?>">
                    <div class="thisIs-Animation white-bg dark-font shadow mob-marg0 mob-marg-top-10px marg-bottom-10px mob-marg-bottom-0" style="padding: 12px; margin: 23px; border-radius: 3px;">
                        <div class="grid-x">
                            <div class="small-6">
                                <img src="<?=$assetsLink?>images/money-bill-wave.svg" style="height: 21px;">
                                &nbsp;
                                <b>Walk Wallet</b>
                            </div>
                            <div class="small-6 right-align">
                                $ <?=number_format(@$cache['wcash'], 0, ',', '.')?>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
        </div>

        <?php if ($mode == "persona" && !(isset($wcashMode) OR isset($ordetailMode))) { ?>
            <div class="w-100p" style="padding: 23px; padding-top: 0;">
                <div class="acordeon change-Scrolldown" style="background: #46487759; border-radius: 10px;">
                    <input type="checkbox" name="f-acordeons" id="child-accounts">
                    <label for="child-accounts" onclick="callMyBusiness()" id="label-chacs" class="acordeon-titulo mix15-bg marg-0 mob-marg-top-10px" style="border-radius: 3px;">
                        Mis Empresas y Cuentas
                        <img src="<?=$assetsLink?>images/chevron-circle-down.svg" class="toReplace ac-lab-down">
                    </label>
                    <div class="acordeon-content white-font" style="font-size: 1.35em;">
                        <div class="grid-x grid-padding-x">
                            <div class="large-6 small-12 cell">
                                <a href="/account/signup/business/?f" class="button primary thirdth w-100p bold mix9-bg" style="border-radius: 13px;">
                                    <img src="<?=$assetsLink?>images/plus-circle.svg" style="height: 18px; margin-top: -4px;">
                                    &nbsp;AGREGAR UNA EMPRESA
                                </a>
                            </div>
                            <div class="large-6 small-12 cell"><!-- antes mix-10 -->
                                <a href="/pages/emprende/" class="button primary thirdth w-100p bold mix9-bg" style="border-radius: 13px; background: linear-gradient(155deg, #b400f5, #7e00ed) !important;">
                                    <img src="<?=$assetsLink?>images/life-ring.svg" style="height: 19px; margin-top: -4px;">
                                    &nbsp;SOLICITAR AYUDA PARA EMPRENDER
                                </a>
                            </div>
                        </div>

                        <div class="w-100p" id="misempresas-space">
                            <center class="w-100p" style="font-size: 1.9em; font-family: Titillium-Bold; letter-spacing: 1px;"><img src="<?=$assetsLink?>infinity-loader.svg" style="height: 93px;"><p style="margin-top: -34px; padding-bottom: 15px;">Cargando...</p></center>
                        </div>
                        <script>
                            function callMyBusiness () {
                                var solicitud = new XMLHttpRequest();
                                var data  = new FormData();

                                data.append("forMe", true);
                                solicitud.open('POST','/account/topos/callMyBusiness.php', true);
                                solicitud.send(data);

                                solicitud.addEventListener('load', function(e){
                                    document.getElementById('misempresas-space').innerHTML = e.target.responseText;
                                    document.getElementById('misempresas-space').setAttribute("class", "w-100p grid-x grid-padding-x");
                                    document.getElementById('label-chacs').removeAttribute("onclick");
                                }, false);
                            }
                        </script>
                    </div>
                </div>
            </div>
        <?php } ?>
        
        <!-- FIN TILES --><?php

        if ($mode == "business") {
            $perfil = "PERFIL DE LA EMPRESA";
            $account_root = "SOBRE LA EMPRESA";
            $billing = "PLANES Y FACTURACIÓN";
            $tracking = "COMPRAS Y VENTAS"; //TRANSACCIONES, PAGOS Y SEGUIMIENTO
            $network = "RECURSOS ADMINISTRATIVOS"; //ADMINISTRACIÓN Y RR.HH. - "EMPLEADOS, PRODUCTOS Y SERVICIOS"
        } else{
            $perfil = "MI PERFIL";
            $account_root = "MIS DATOS";
            $billing = "PLANES Y FACTURACIÓN";
            $tracking = "SEGUIMIENTO Y VENTAS"; //MIS VENTAS Y PEDIDOS (SEGUIMIENTO) //MIS TRANSACCIONES (SEGUIMIENTO)
            $network = "ADMINISTRADOR COMERCIAL";
        }

        //$normal_badge = "mix2-bg";
        //$badge_on = "theme-hover";
        $normal_badge = "light-theme";
        $badge_on = "theme-low";

        $badge_messages = $normal_badge;
        $badge_profile = $normal_badge;
        $badge_delegator = $normal_badge;
        $badge_info = $normal_badge;
        $badge_network = $normal_badge;
        $badge_tracking = $normal_badge;
        $badge_billing = $normal_badge;

        $selected_badge = "badge_" . $here;
        $$selected_badge = $badge_on;

        if ($here == "tracking" OR isset($deleteHubContainer)) { } else{
            echo '<div class="shadow theme-hub" style="opacity: .87; border-radius: 5px;">';
        }

        $badge['messages'] =
            '<a href="/account/dashboard/messages/?'.$bedge_cadena.'" class="large-3 medium-12 cell card btn-bl-hov '.$badge_messages.' white-font wf-hover center-align centr-centro-pag marg-0" style="line-height: 14px; border-top-left-radius: 5px;">
                <img src="'.$assetsLink.'images/envelope.svg" style="height: 31.75px;"> &nbsp; MENSAJES ('.intval(@$cache['msgC']).')
            </a>';
        $badge['profile'] =
            '<a href="/account/dashboard/profile/?'.$bedge_cadena.'" class="large-6 medium-12 cell card btn-bl-hov '.$badge_profile.' white-font wf-hover center-align centr-centro-pag  marg-0" style="line-height: 14px;">
                <img src="'.$assetsLink.'images/id-badge.svg" style="height: 31.75px;"> &nbsp; '.$perfil.'
            </a>';
        $badge['delegator'] =
            '<a href="/account/dashboard/delegator/?'.$bedge_cadena.'" class="large-3 medium-12 cell card btn-bl-hov '.$badge_delegator.' white-font wf-hover center-align centr-centro-pag  marg-0" style="line-height: 14px; border-top-right-radius: 5px;">
                <img src="'.$assetsLink.'images/id-card-alt.svg" style="height: 31.75px;"> &nbsp; DELEGACIÓN DE FUNCIONES
            </a>';
        $badge['info'] =
            '<a href="/account/dashboard/?'.$bedge_cadena.'" class="large-3 medium-12 cell card btn-bl-hov '.$badge_info.' white-font wf-hover center-align centr-centro-pag mobmarg-0" style="line-height: 14px;">
                <img src="'.$assetsLink.'images/star-of-life.svg" style="height: 31.75px;"> &nbsp; '.$account_root.'
            </a>';
        $badge['network'] =
            '<a href="/account/dashboard/network/?'.$bedge_cadena.'" class="large-3 medium-12 cell card btn-bl-hov '.$badge_network.' white-font wf-hover center-align centr-centro-pag mobmarg-0" style="line-height: 14px;">
                <img src="'.$assetsLink.'images/project-diagram.svg" style="height: 31.75px;"> &nbsp; '.$network.'
            </a>';
        $badge['tracking'] =
            '<a href="/account/dashboard/tracking/?'.$bedge_cadena.'" class="large-3 medium-12 cell card btn-bl-hov '.$badge_tracking.' white-font wf-hover center-align centr-centro-pag mobmarg-0" style="line-height: 14px;">
                <img src="'.$assetsLink.'images/hamsa.svg" style="height: 31.75px;"> &nbsp; '.$tracking.'
            </a>';
        $badge['billing'] =
            '<a href="/account/dashboard/billing/?'.$bedge_cadena.'" class="large-3 medium-12 cell card btn-bl-hov '.$badge_billing.' white-font wf-hover center-align centr-centro-pag mobmarg-0" style="line-height: 14px;">
                <img src="'.$assetsLink.'images/rocket.svg" style="height: 31.75px;"> &nbsp; '.$billing.'
            </a>';

        echo'<!-- CABECERA -->
        <div id="iGod"></div>
            <div class="grid-x desktop-only">'
                .$badge['messages']
                .$badge['profile']
                .$badge['delegator']
                .$badge['info'];
                if ($mode == "business"){ echo $badge['network']; } else{ echo $badge['billing']; }
                echo $badge['tracking'];
                if ($mode == "business"){ echo $badge['billing']; } else{ echo $badge['network']; } echo'
            </div>
            <div class="mobile-only-jblock">
                '.$badge[$here].'
                <div class="acordeon change-Scrolldown">
                    <input type="checkbox" name="f-acordeons" id="dshbMob">
                    <label for="dshbMob" class="acordeon-titulo center marg-0">
                        Ver Más
                        <img src="'.$assetsLink.'images/plus.svg" style="height: 19px; margin-top: -5px;">
                    </label>
                    <div class="acordeon-content marg-0">';
                        foreach ($badge as $that => $value) {
                            if ($that != $here){
                                echo $value;
                            }
                        } echo'
                    </div>
                </div>
            </div>
            <!-- FIN DE LA CABECERA -->';
    }
$disableCartBtn=true; ?>