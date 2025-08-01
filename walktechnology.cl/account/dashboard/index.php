<?php
$here = "info";
require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/dashboard-header.php';

$normal_status = "";
$on = "checked";
if ($mode == "business"){
    #$enc = encode("banana!!!"); $dec = decode($enc); //echo $enc . "<br><br>" . $dec;
    $child_id = decode($bus);

    if (!empty($_POST) && isset($fantasyName) && isset($razon_soc) && isset($rut) && isset($web) && isset($correo) && isset($fono) && isset($giros) && isset($birthDia) && isset($birthMes) && isset($birthAno)) {
            $correo=mysqli_real_escape_string($accBD, htmlspecialchars($correo));
            $fono=mysqli_real_escape_string($accBD, htmlspecialchars($fono));
            $rut=mysqli_real_escape_string($accBD, htmlspecialchars($rut));

            $birthDia=mysqli_real_escape_string($accBD, htmlspecialchars($birthDia));
            $birthMes=mysqli_real_escape_string($accBD, htmlspecialchars($birthMes));
            $birthAno=mysqli_real_escape_string($accBD, htmlspecialchars($birthAno));
            $newDate = $birthAno . "-" . $birthMes . "-" . $birthDia;

            $dats=array();
            $dats['nf']=htmlspecialchars($fantasyName);
            $dats['rs']=htmlspecialchars($razon_soc);
            $dats['gl']=htmlspecialchars($giros);
            $dats['wb']=htmlspecialchars($web);
            $dats=mysqli_real_escape_string($accBD, json_encode($dats));

            mysqli_query($accBD, "UPDATE accounts SET email='$correo', fono='$fono', id_data='$rut', id_type='1', dats='$dats', fecha_nacimiento='$newDate' WHERE wid='$child_id'");

            //mysqli_query($accBD, "UPDATE acc_empresa SET nom_fantasia='$fantasyName', razon_social='$razon_soc', giros='$giros', pagina='$web' WHERE acid='$child_id'");
    }

    $acc_info = mysqli_fetch_assoc(mysqli_query($accBD, "SELECT email, fono, id_data, dats, estado, fecha_nacimiento, pref_contacto, pref_uso FROM accounts WHERE wid='$child_id'"));

    //$search_data = mysqli_query($accBD, "SELECT nom_fantasia, razon_social, giros, pagina FROM acc_empresa WHERE acid='$child_id'");
    $data = json_decode($acc_info['dats'], true, 512, JSON_BIGINT_AS_STRING);; echo'

    <div class="medium-container mob-apply-containerv2">
        <form action="" method="post">
            <div class="grid-x">
                <div class="large-5 small-12">
                    <label>La empresa se llama...
                        <div class="grid-x">
                            <div class="small-12 cell" style="padding: 0 7px 0 7px;">
                                <input type="text" style="border-radius: 4px;" name="fantasyName" placeholder="Nombre de Fantasía" value="'.@$data['nf'].'">
                            </div>
                        </div>
                    </label>
                </div>
                <div class="large-7 small-12">
                    <label>La razón social es...
                        <div class="grid-x">
                            <div class="small-12 cell" style="padding: 0 7px 0 7px;">
                                <input type="text" style="border-radius: 4px;" name="razon_soc" placeholder="Ejemplo: Walk Technology Limitada" value="'.@$data['rs'].'">
                            </div>
                        </div>
                    </label>
                </div>
                <div class="large-6 small-12">
                    <label>El RUT es...
                        <div class="grid-x">
                            <div class="small-12 cell" style="padding: 0 7px 0 7px;">
                                <input type="text" style="border-radius: 4px;" name="rut" placeholder="76.345.678-9" value="'.$acc_info['id_data'].'">
                            </div>
                        </div>
                    </label>
                </div>
                <div class="large-6 small-12">
                    <label>El sitio web de la empresa es... (opcional)
                        <div class="grid-x">
                            <div class="small-12 cell" style="padding: 0 7px 0 7px;">
                                <input type="text" style="border-radius: 4px;" name="web" placeholder="www.tuempresa.com" value="'.@$data['wb'].'">
                            </div>
                        </div>
                    </label>
                </div>
                <div class="large-6 small-12">
                    <label>El correo electrónico para notificaciones es...
                        <div class="grid-x">
                            <div class="small-12 cell" style="padding: 0 7px 0 7px;">
                                <input type="email" style="border-radius: 4px;" name="correo" placeholder="user@tuempresa.com" value="'.$acc_info['email'].'" required>
                            </div>
                        </div>
                    </label>
                </div>
                <div class="large-6 small-12">
                    <label>El número de teléfono central es... (opcional)
                        <div class="grid-x">
                            <div class="small-12 cell" style="padding: 0 7px 0 7px;">
                                <input type="number" style="border-radius: 4px;" name="fono" placeholder="4521234567" value="'.$acc_info['fono'].'">
                            </div>
                        </div>
                    </label>
                </div>
                <div class="large-6 small-12">
                    <label>Sucursales/Oficinas/Centros de Retiro
                        <div class="grid-x">
                            <div class="small-12 cell" style="padding: 0 7px 0 7px;">
                                <a href="address/?'.$bedge_cadena.'" class="button secondary bold-hover w-100p dinamic_bp-btn">Administrar Sucursales</a>
                            </div>
                        </div>
                    </label>
                </div>
                <div class="large-6 small-12 cell">
                    <label>Aniversario... (opcional)
                        <div class="grid-x">
                            <div class="medium-4 small-12 cell" style="padding: 0 7px 0 7px;">
                                ' . listSelectedDate(3, $acc_info['fecha_nacimiento']) . '
                            </div>
                            <div class="medium-4 small-12 cell" style="padding: 0 7px 0 7px;">
                                ' . listSelectedDate(2, $acc_info['fecha_nacimiento']) . '
                            </div>
                            <div class="medium-4 small-12 cell" style="padding: 0 7px 0 7px;">
                                <input name="birthAno" type="number" placeholder="Año" value="' . listSelectedDate(1, $acc_info['fecha_nacimiento']) . '">
                            </div>
                        </div>
                    </label>
                </div>
                <div class="large-12 small-12">
                    <label>Giro/s
                        <div class="grid-x">
                            <div class="small-12 cell" style="padding: 0 7px 0 7px;">
                                <input type="text" style="border-radius: 4px;" name="giros" placeholder="Escribe aquí los giros registrados que posee la empresa" value="'.@$data['gl'].'">
                            </div>
                        </div>
                    </label>
                </div>
            </div><br>
            <center><button type="submit" class="button secondary searcherbtns-formato w-50p mob-w-80p" style="border-radius: 30px;margin-bottom: 0px;background: aquamarine;font-family: Titillium-Bold !important;border-top-left-radius: 7px;border-top-right-radius: 7px; margin-bottom: 19px;"><img src="'.$assetsLink.'images/check-circle-dark.svg" style="height: 24px; margin-top: -3px;">&nbsp; GUARDAR CAMBIOS</button></center>
        </form>
    </div>';

} elseif ($mode == "persona"){

    if (!empty($_POST) && isset($nombre) && isset($apaterno) && isset($amaterno) && isset($nickname) && isset($fono) && isset($idMethod) && isset($idData) && isset($birthDia) && isset($birthMes) && isset($birthAno) && isset($pais) && isset($contactPreference) && isset($useUI)) {

            $fono = mysqli_real_escape_string($accBD, htmlspecialchars($fono));
            $idData = mysqli_real_escape_string($accBD, htmlspecialchars($idData));
            $birthDia = mysqli_real_escape_string($accBD, htmlspecialchars($birthDia));
            $birthMes = mysqli_real_escape_string($accBD, htmlspecialchars($birthMes));
            $birthAno = mysqli_real_escape_string($accBD, htmlspecialchars($birthAno));

            if ($idMethod == "run") { $idMethod=0; }
            elseif ($idMethod == "passport") { $idMethod=2; }
            elseif ($idMethod == "na") { $idMethod=3; }
            else{ $idMethod=0; }

            if ($contactPreference == "mail") { $contactPreference = 0; }
            elseif ($contactPreference == "llamada") { $contactPreference = 1; }
            else{ $contactPreference = 0; }

            if ($useUI == "trabajar") { $useUI = 0; }
            elseif ($useUI == "requester") { $useUI = 1; }
            elseif ($useUI == "sell&offer") { $useUI = 2; }
            else{ $useUI = 0; }

            $newDate = $birthAno . "-" . $birthMes . "-" . $birthDia;

            $nombre = trim(htmlspecialchars($nombre));
            $apaterno = trim(htmlspecialchars($apaterno));
            $amaterno = trim(htmlspecialchars($amaterno));
            $nickname = trim(htmlspecialchars($nickname));
            $pais = trim(htmlspecialchars($pais));

            $dats=array(); $dats['nm']=$nombre; $dats['ap']=$apaterno; $dats['am']=$amaterno; $dats['nk']=$nickname; $dats['co']=$pais;
            $dats=mysqli_real_escape_string($accBD, json_encode($dats));

            mysqli_query($accBD, "UPDATE accounts SET fono='$fono', id_data='$idData', id_type='$idMethod', dats='$dats', fecha_nacimiento='$newDate', pref_contacto='$contactPreference', pref_uso='$useUI' WHERE wid='$account_id'");

            //mysqli_query($accBD, "UPDATE acc_persona SET nombres='$nombre', a_paterno='$apaterno', a_materno='$amaterno', apodo='$nickname', nacion_origen='$pais' WHERE acid='$account_id'");
    }

    $acc_info = mysqli_fetch_assoc(mysqli_query($accBD, "SELECT email, fono, id_data, id_type, dats, estado, fecha_nacimiento, pref_contacto, pref_uso FROM accounts WHERE wid='$account_id'"));
    $data=json_decode($acc_info['dats'], true, 512, JSON_BIGINT_AS_STRING);

    //$search_data = mysqli_query($accBD, "SELECT * FROM acc_persona WHERE acid='$account_id'");
    /*$data = mysqli_fetch_assoc($search_data);*/ echo'

    <div class="medium-container mob-apply-containerv2">
        <form action="" method="post">
            <div class="grid-x">
                <div class="large-9 small-12 cell">
                    <label>Me llamo...
                        <div class="grid-x">
                            <div class="medium-6 small-12 cell" style="padding: 0 7px 0 7px;">
                                <input type="text" style="border-radius: 4px;" name="nombre" placeholder="Nombres" value="'.@$data['nm'].'">
                            </div>
                            <div class="medium-3 small-12 cell" style="padding: 0 7px 0 7px;">
                                <input type="text" style="border-radius: 4px;" name="apaterno" placeholder="Apellido Paterno" value="'.@$data['ap'].'">
                            </div>
                            <div class="medium-3 small-12 cell" style="padding: 0 7px 0 7px;">
                                <input type="text" style="border-radius: 4px;" name="amaterno" placeholder="Apellido Materno" value="'.@$data['am'].'">
                            </div>
                        </div>
                    </label>
                </div>
                <div class="large-3 small-12">
                    <label>Me dicen...
                        <div class="grid-x">
                            <div class="small-12 cell" style="padding: 0 7px 0 7px;">
                                <input type="text" style="border-radius: 4px;" name="nickname" placeholder="Apodo" value="'.@$data['nk'].'">
                            </div>
                        </div>
                    </label>
                </div>
                <div class="large-6 small-12">
                    <label>Mi e-mail es...
                        <div class="grid-x">
                            <div class="small-12 cell" style="padding: 0 7px 0 7px;">
                                <input type="email" style="border-radius: 4px;" placeholder="tu@dominio.com" value="'.$acc_info['email'].'" disabled>
                            </div>
                        </div>
                    </label>
                </div>
                <div class="large-6 small-12">
                    <label>Mi número de teléfono es...
                        <div class="grid-x">
                            <div class="small-12 cell" style="padding: 0 7px 0 7px;">
                                <input type="number" style="border-radius: 4px;" name="fono" placeholder="912345678" value="'.$acc_info['fono'].'">
                            </div>
                        </div>
                    </label>
                </div>
                <div class="large-6 small-12">
                    <label>Mi número de identificación es...
                        <div class="grid-x">
                            <div class="small-12 cell" style="padding: 0 6px 0 8.2px;">';

                                $check_state_idMethod0 = $normal_status;
                                $check_state_idMethod2 = $normal_status;
                                $check_state_idMethod3 = $normal_status;

                                $checked_opt = "check_state_idMethod" . $acc_info['id_type'];
                                $$checked_opt = $on; echo'

                                <input type="radio" id="radio1" name="idMethod" value="run" '.$check_state_idMethod0.'>
                                <label style="width: 33.33%; font-size: .9em;" class="mob-w-100p" for="radio1">RUN</label>
                                <input type="radio" id="radio2" name="idMethod" value="passport" '.$check_state_idMethod2.'>
                                <label style="width: 33.33%; font-size: .9em;" class="mob-w-100p" for="radio2">Pasaporte</label>
                                <input type="radio" id="radio3" name="idMethod" value="na" '.$check_state_idMethod3.'>
                                <label style="width: 33.33%; font-size: .9em;" class="mob-w-100p" for="radio3">No tengo</label>
                            </div>
                            <div class="small-12 cell" style="padding: 0 7px 0 7px;">
                                <input type="text" style="border-radius: 4px;" name="idData" placeholder="12.345.678-9" value="'.$acc_info['id_data'].'">
                            </div>
                        </div>
                    </label>
                </div>
                <div class="large-6 small-12 cell">
                    <label>Nací el... (opcional)
                        <div class="grid-x">
                            <div class="medium-4 small-12 cell" style="padding: 0 7px 0 7px;">
                                ' . listSelectedDate(3, $acc_info['fecha_nacimiento']) . '
                            </div>
                            <div class="medium-4 small-12 cell" style="padding: 0 7px 0 7px;">
                                ' . listSelectedDate(2, $acc_info['fecha_nacimiento']) . '
                            </div>
                            <div class="medium-4 small-12 cell" style="padding: 0 7px 0 7px;">
                                <input name="birthAno" type="number" placeholder="Año" value="' . listSelectedDate(1, $acc_info['fecha_nacimiento']) . '" style="border-radius: 4px;">
                            </div>
                        </div>
                    </label>
                </div>
                <div class="large-6 small-12">
                    <label style="padding-bottom: 15px;">Prefiero que me contacten por...
                        <div class="grid-x">
                            <div class="small-12 cell" style="padding: 0 7px 0 7px;">';
                                $check_state_cp0 = $normal_status;
                                $check_state_cp1 = $normal_status;

                                $checked_opt = "check_state_cp" . $acc_info['pref_contacto'];
                                $$checked_opt = $on;  echo'
                                <input type="radio" id="cp1" name="contactPreference" value="mail" '.$check_state_cp0.'>
                                <label style="width: 50%; font-size: .9em;" class="mob-w-100p" for="cp1">Correo Electrónico</label>
                                <input type="radio" id="cp2" name="contactPreference" value="llamada" '.$check_state_cp1.'>
                                <label style="width: 50%; font-size: .9em;" class="mob-w-100p" for="cp2">Teléfono</label>
                            </div>
                        </div>
                    </label>
                </div>
                <div class="large-6 small-12">
                    <label style="padding-bottom: 15px;">Soy originario de... (opcional)
                        <div class="grid-x">
                            <div class="small-12 cell" style="padding: 0 7px 0 7px;">
                                ' . getCountrySelect_formula(@$data['co']) . '
                            </div>
                        </div>
                    </label>
                </div>
                <div class="large-12 small-12">
                    <label style="padding-bottom: 15px;">Uso Walk Technology principalmente para...
                        <div class="grid-x">
                            <div class="small-12 cell" style="padding: 0 7px 0 7px;">';
                                $check_state_usui0 = $normal_status;
                                $check_state_usui1 = $normal_status;
                                $check_state_usui2 = $normal_status;

                                $checked_opt = "check_state_usui" . $acc_info['pref_uso'];
                                $$checked_opt = $on;  echo'
                                <input type="radio" id="use1" name="useUI" value="trabajar" '.$check_state_usui0.'>
                                <label style="width: 33.33%; font-size: .9em;" class="mob-w-100p" for="use1">Trabajar (Dependiente)</label>

                                <input type="radio" id="use2" name="useUI" value="requester" '.$check_state_usui1.'>
                                <label style="width: 33.33%; font-size: .9em;" class="mob-w-100p" for="use2">Para Consumir</label>

                                <input type="radio" id="use3" name="useUI" value="sell&offer" '.$check_state_usui2.'>
                                <label style="width: 33.33%; font-size: .9em;" class="mob-w-100p" for="use3">Vender y Ofrecer</label>
                            </div>
                        </div>
                    </label>
                </div>';
                #<div class="large-12 small-12">
                #    <label style="padding-bottom: 15px;">Mi zona es... (opcional)
                #        aquí el selector de la zona
                #    </label>
                #</div>
                echo'
                <div class="large-6 small-12">
                    <label>Mis Direcciones
                        <div class="grid-x">
                            <div class="small-12 cell" style="padding: 0 7px 0 7px;">
                                <a href="address/" class="button secondary bold-hover w-100p dinamic_bp-btn">Abrir agenda de Direcciones</a>
                            </div>
                        </div>
                    </label>
                </div>
            </div><br>
            <center><button type="submit" class="button secondary searcherbtns-formato w-50p mob-w-80p" style="border-radius: 30px;margin-bottom: 0px;background: aquamarine;font-family: Titillium-Bold !important;border-top-left-radius: 7px;border-top-right-radius: 7px; margin-bottom: 19px;"><img src="'.$assetsLink.'images/check-circle-dark.svg" style="height: 24px; margin-top: -3px;">&nbsp; GUARDAR CAMBIOS</button></center>
        </form>
    </div>';
}
        ?></div>
    </div>
</body>
<?php require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/footer.php'; ?>