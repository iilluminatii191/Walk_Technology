<?php
$section = "carrier_wrk"; $extract_get = 1; $extract_post = 1; $extract_order="core"; $sombra_var = 1;
$header = false; $searchead=true;
$modulo[1]="analytics"; $modulo[2]="security"; $modulo[3]="accounts"; $modulo[4]="zonas";
$modulo[5]="trabajos"; $modulo[6]="uploader"; $modulo[7]="profiles";
require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/core.php';

if (isset($rid) && is_numeric(decode($rid)) && decode($rid) > 0) {
    $header = true;

    if ($_POST && $mode == "postular" ) {
        $tid = mysqli_real_escape_string($alienBD, htmlspecialchars(decode($rid)));
        $myAcid=getAccountId();

        $thisWrk = mysqli_fetch_assoc(mysqli_query($alienBD, "SELECT zonas, empleador, estado, cargo, salario, divisa_salario, exactitud_salario, tiempo_salario, tipo_contrato, resumen, fecha_pub, requisitos, descripciones, postulantes FROM trabajos WHERE tid='$tid' FOR UPDATE"));

        if ($thisWrk['estado'] != 1){ echo'<script>alert("Las postulaciones para este puesto ya cerraron 😭.");</script>'; }

        if ($myAcid == $thisWrk['empleador']) {
            echo'<script>alert("No puedes postular a tu propia oferta de trabajo.");</script>';
        } else{
            $postulantes=json_decode($thisWrk['postulantes'], true, 512, JSON_BIGINT_AS_STRING);
            $okPostulacion=true;

            //VERIFICAR QUE NO HAYA POSTULADO ANTES
            if (!empty($postulantes)){
                foreach ($postulantes as $key => $postulante){
                    if ($postulante['id'] == $myAcid){
                        echo'<script>alert("Ya postulaste a este puesto. No puedes postular nuevamente.");</script>';
                        $okPostulacion=false;

                        break;
                    }
                }
                $lastPostulante=array_key_last($postulantes);
            } else{ $lastPostulante=0; }

            //AGREGAR POSTULACIÓN
            if ($okPostulacion == true){
                $show_curriculum = 1;
                if (!empty($_FILES['curriculum'])){
                    uploadCurriculum($_FILES['curriculum']);
                } elseif (isset($authCurriculumShow) && $authCurriculumShow == 0) {
                    $show_curriculum = 0;
                }

                $keyPostulante=$lastPostulante+1;
                $postulantes[$keyPostulante]['id']=$myAcid; //id postulante
                $postulantes[$keyPostulante]['fp']=$fecha_actual; //fecha postulación
                $postulantes[$keyPostulante]['fc']=null; //fecha cierre
                $postulantes[$keyPostulante]['st']=0; //estado
                $postulantes[$keyPostulante]['ms']=htmlspecialchars($mensaje); //mensaje del postulante
                $postulantes[$keyPostulante]['sc']=$show_curriculum; //show curriculum
                $newPostulantes=mysqli_real_escape_string($alienBD, json_encode($postulantes));

                if (mysqli_query($alienBD, "UPDATE trabajos SET postulantes='$newPostulantes' WHERE tid='$tid'")){
                    $thisWrk['postulantes']=json_encode($postulantes);
                } else{
                    echo'<script>alert("Ha ocurrido un error al postular 😭. Por favor intenta nuevamente más tarde.");</script>';
                }
            }
        }
    }

} else{ header("Location: /"); }

$tid = mysqli_real_escape_string($alienBD, htmlspecialchars(decode($rid)));
if (!isset($thisWrk)){
    $thisWrk = mysqli_fetch_assoc(mysqli_query($alienBD, "SELECT zonas, empleador, estado, cargo, salario, divisa_salario, exactitud_salario, tiempo_salario, tipo_contrato, resumen, fecha_pub, requisitos, descripciones, postulantes FROM trabajos WHERE tid='$tid'"));
}

if (!empty($thisWrk) && $thisWrk['estado'] == 1 OR !empty($thisWrk) && $thisWrk['estado'] == 3){
    if ($header == true){
        $title = $thisWrk['cargo']; require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/header.php';
    }

    echo'
    <body class="lightdark-bg" style="background: linear-gradient(rgb(30 40 123 / 38%),rgb(37 0 217 / 60%)), url('.$assetsLink.'images/159067.jpg); background-repeat: no-repeat;background-size: cover;background-attachment: fixed;">
        <div class="grid-x oneside-shadowcontainer">
            <div class="large-3 medium-12 small-12 shadow-oneside" style="background-color: #4e02ba; margin-bottom: 0; opacity: .8;">';
                $profileData=getProfileInfo($thisWrk['empleador'], 1);

                $get1Cat=mysqli_fetch_assoc(mysqli_query($alienBD, "SELECT cat_id FROM trab_categories WHERE wid='$tid' LIMIT 1"));
                if (empty($get1Cat)){ $hImg=profileImg($profileData); }
                else{
                    $catId=$get1Cat['cat_id'];
                    $catInfo=mysqli_fetch_assoc(mysqli_query($alienBD, "SELECT imagen FROM categorias WHERE cid='$catId'"));
                    if (!empty(@$catInfo['imagen'])){ $hImg=$catImg_dir.$catInfo['imagen']; }
                    else{ $hImg=profileImg($profileData); }
                } echo'
                <div class="holder-head" style="background-image: url('.$hImg.');">
                    <div class="sombra-inv hh-padding" style="opacity: 1;">
                        '.ucwords($thisWrk['cargo']).'
                    </div>
                </div>
                
                <p class="he-title">Ofrecido por...</p>
                <!-- terminar perfiles -->
                <div class="he-tcontent">
                    <div class="grid-x">
                        <div class="small-4"><img src="'.profileImg($profileData).'" style="max-width: 100%;"></div>
                        <div class="small-8" style="padding-left: 10px;">
                            <h5 class="bold marg-0">'.profileShowName($profileData, null, $thisWrk['empleador']).'</h5>
                            <a class="white-font bold-hover" href="/profile/?id='.encode($thisWrk['empleador']).'">Ver perfil del contratante</a>
                        </div>
                    </div>
                </div>';
                
                if (!empty($thisWrk['estado'])) {
                    echo'<p class="he-title">Disponibilidad</p>';

                    if ($thisWrk['estado'] == 1) {
                        $disp = "Disponible"; $dimg = "check-solid";
                    } elseif ($thisWrk['estado'] == 3) {
                        $disp = "No disponible"; $dimg = "times";
                    }

                    echo'<div class="he-tcontent"><img src="'.$assetsLink.'images/'.$dimg.'.svg" style="height: 18px; display: inline-block;">&nbsp;<h5 class="bold marg-0" style="display: inline-block;">'.$disp.'</h5></div>';
                } echo'
                
                <p class="he-title">Ubicación</p>
                <p class="he-tcontent">';
                    $zzonas=json_decode($thisWrk['zonas'], true, 512, JSON_BIGINT_AS_STRING);
                    if (!empty($zzonas)){ $zCounter = 0;
                        foreach ($zzonas as $x => $zid){
                            if ($zid >= 0){ //$thisZone['estado'] == 1 AND 
                                $zCounter += 1;
                                if ($zCounter > 1) { $pre=" | "; } else{ $pre=null; }

                                #consultar la zona y hacerle echo
                                if (!isset($zonas[$zid])){ $zonas[$zid]=getJustZoneName($zid); }
                                echo $pre . $zonas[$zid];
                            }
                        }
                    }
                    //$getWrkZones = mysqli_query($alienBD, "SELECT zona, estado FROM ts_zonas WHERE holder_id='$tid' AND holder=3"); while ($thisZone = mysqli_fetch_assoc($getWrkZones)) {}
                echo'</p>
                
                <p class="he-title">Puesto publicado el...</p>
                <p class="he-tcontent">' . date("d/m/Y", strtotime($thisWrk['fecha_pub'])) . '</p>';
                
                if (!empty($thisWrk['salario'])) {
                    echo '<p class="he-title">Salario</p>
                    <p class="he-tcontent">' . job($thisWrk, "salario") . '</p>';
                }

                if (!empty($thisWrk['tipo_contrato'])) {
                    echo '<p class="he-title">Tipo de Contrato</p>
                    <p class="he-tcontent">' . job($thisWrk, "tipoContrato") . '</p>';
                }

                echo '<p class="he-title">Requisitos</p>
                <div class="he-tcontent">
                    <ul class="check-list">';
                        $reqs=json_decode($thisWrk['requisitos'], true, 512, JSON_BIGINT_AS_STRING);
                        if (!empty($reqs)){
                            foreach ($reqs as $key => $rd){
                                echo '<li>'.$rd['r'].'</li>';
                            }
                        } else{
                            echo '<li>Sin requisitos</li>';
                        } echo'
                    </ul>
                </div>
            </div>
            <div class="large-9 medium-12 small-12" style="background: #18002d85;">
                <div class="desktop-only" style="margin: 28px;">
                    Estás en: &nbsp; <a href="/" class="white-font wf-hover bold">INICIO</a> &nbsp; > &nbsp; <a href="/search/works/?ref=wrkholder" class="white-font wf-hover bold">TRABAJOS</a> &nbsp; > &nbsp; '.mb_strtoupper($thisWrk['cargo']).'
                </div>
                <div class="medium-container">
                    <div class="grid-x">
                        <div class="large-8 medium-12">';
                            if (!empty($profileData['profile_bio'])){ echo'
                                <h3>Sobre <a class="white-font bold wf-hover" href="/profile/?id='.encode($thisWrk['empleador']).'">'.profileShowName($profileData, null, $thisWrk['empleador']).'</a></h3>
                                <div class="explain-pargin">'.nl2br($profileData['profile_bio']).'</div>';
                            } echo'

                            <h3>Resumen del Puesto</h3>
                            <div class="explain-pargin">'.nl2br($thisWrk['resumen']).'</div>';
                            
                            $desc=json_decode($thisWrk['descripciones'], true, 512, JSON_BIGINT_AS_STRING);
                            if (!empty($desc)){
                                foreach ($desc as $key => $rc){
                                    if (!empty($rc['t']) && !empty($rc['c'])){
                                        echo '<div class="acordeon change-Scrolldown">
                                            <input type="radio" name="f-acordeons" id="f'.$key.'" checked>
                                            <label for="f'.$key.'" class="acordeon-titulo">
                                                <h5 class="marg-0" style="display: inline-block;">'.trim($rc['t']).'</h5>
                                                <img src="'.$assetsLink.'images/chevron-circle-down.svg" class="toReplace ac-lab-down">
                                            </label>
                                            <div class="acordeon-content explain-pargin">
                                                '.nl2br($rc['c']).'
                                            </div>
                                        </div>';
                                    }
                                }
                            } echo'
                        </div>
                        <div class="large-4 medium-12" style="padding: 9px;">';
                        if ($thisWrk['estado'] == 1) { echo'
                            <h4 id="label-postular">POSTULAR A ESTE PUESTO</h4>'; $f = null;

                            if ($enable_dashboard == true){
                                if (!isset($myAcid)){ $myAcid=getAccountId(); }
                                $postulacionEnviada = false;

                                $postulantes=json_decode($thisWrk['postulantes'], true, 512, JSON_BIGINT_AS_STRING);
                                if (!empty($postulantes)){
                                    foreach ($postulantes as $key => $postulante){
                                        if ($postulante['id'] == $myAcid){
                                            $postulacionEnviada = true;
                                            $pstRes=$postulante; unset($postulante);
                                            break;
                                        }
                                    }
                                }

                                echo'<form action="?rid='.$rid.'&mode=postular" method="post" enctype="multipart/form-data">'; $f=1;
                            }

                            echo '<div class="sumside-cart">';

                            if ($enable_dashboard == true) {
                                if ($postulacionEnviada == true){
                                    echo'<div class="in-pargin">
                                        <label style="line-height: 24px;">';
                                        $btnXtra = null;

                                        if ($pstRes['st'] == 0) {
                                            echo 'Ya enviaste tu postulación para este puesto, pronto recibirás noticias.<br><br>Recuerda revisar que el número de teléfono y/o correo electrónico que tienes registrado en tu cuenta sean válidos.';
                                        } elseif ($pstRes['st'] == 1) {
                                            echo '<b>¡Felicitaciones!</b>, fuiste elegido para ocupar este puesto.<br><br>Recuerda revisar tu bandeja de correo electrónico y estar atent@ al teléfono.';
                                        } elseif ($pstRes['st'] == 2) {
                                            echo '<b>El empleador quiere más información sobre ti</b>.<br><br>Recuerda revisar tu correo electrónico y estar atent@ al teléfono.<br><br><em>El puesto aún se encuentra en etapa de selección, por lo que esto no quiere decir ni asegura que te hayan escogido para el puesto.</em>';
                                        } elseif ($pstRes['st'] == 3 OR $thisWrk['estado'] == 2 OR $thisWrk['estado'] == 3) {
                                            echo 'Lo sentimos 😢, no has sido seleccionado para ocupar este cargo.<br><br>Sin embargo, ¡no te desanimes!, oprime el siguiente botón para buscar más ofertas laborales:';
                                            $btnXtra = '<a href="/search/works/" class="button secondary bold w-100p marg-0" style="font-size: 1.24em;">BUSCAR MÁS TRABAJOS</a>';
                                        }

                                    echo '</label></div>' . $btnXtra;
                                } elseif ($myAcid == $thisWrk['empleador']){
                                    if (empty($postulantes)){ $postulantes=array(); } echo'
                                    <div class="in-pargin">
                                        <label style="line-height: 24px;"><center>
                                            <h4 class="marg-0" style="font-family: Titillium-Bold;">'.count($postulantes).' postulantes.</h4>
                                            <a href="/account/dashboard/network/trabajos/ofertas/p3/?actMode='.urlencode(base64_encode("update")).'&rid='.urlencode($_GET['rid']).'" class="h5">Ver postulantes</a>
                                        </center></label>
                                    </div>
                                    <script>document.getElementById("label-postular").setAttribute("style", "display: none;");</script>';
                                } else{
                                    echo '<div class="in-pargin">
                                    <label class="bold" style="line-height: 21px;">
                                        Adjunta tu curriculum
                                        <a class="tipDoor">
                                            <img src="'.$assetsLink.'images/question-circle-white.svg">
                                            <span class="dark-font tipContent">El archivo no debe superar los 10MB.</span>
                                        </a>
                                        <input type="file" name="curriculum[]">
                                    </label>
                                    <label class="bold" style="line-height: 21px;">
                                        Escribe algún mensaje al empleador (opcional)
                                        <textarea name="mensaje" id="" rows="5" placeholder="Escribe aquí (opcional)"></textarea>
                                    </label>
                                    </div>
                                    <input type="submit" class="button secondary bold w-100p marg-0" style="font-size: 1.24em;" value="ENVIAR POSTULACIÓN">';
                                }
                            } else{
                                echo'<div class="in-pargin">
                                    <label style="line-height: 24px;">
                                        Debes haber iniciado sesión para poder enviar tu postulación.<br><br>
                                        Si no tienes una cuenta, la puedes crear a continuación (¡ES <b><u>GRATIS</u></b>!).
                                    </label>
                                </div>
                                <a href="/account/?redir_to='.urlencode(base64_encode($_SERVER['REQUEST_URI'])).'" class="button secondary bold w-100p marg-0" style="font-size: 1.24em;">INICIAR SESIÓN / REGISTRARME</a>';
                            }
                            echo '</div>'; if ($f==1){ echo'</form>'; }
                        } else{
                            echo'<div class="sumside-cart">
                                <div class="in-pargin">
                                    <label style="line-height: 24px;">
                                        Lo sentimos, este puesto de trabajo ya <b><u>no se encuentra disponible</u></b> 😢.
                                    </label>
                                </div>
                            </div>';
                        } echo'

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </body>';

} else{ header("Location: /"); }
require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/footer.php'; ?>