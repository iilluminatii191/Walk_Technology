<?php
if (isset($_COOKIE['walker_session'])){
    if (isset($chgTo) OR isset($_GET['chgTo'])){
        $extract_get = 1; $extract_post = 0; $extract_order="core"; $modulo[1] = "zonas";
        require_once dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/core.php';

        #Cambio de Zona
            $chgTo = htmlspecialchars($chgTo);
            $chgTo = mysqli_real_escape_string($authBD, $chgTo);
            $chanchito = $chgTo; //😜😆

            $wid = htmlspecialchars(convert_uudecode($_COOKIE['walker_session']));
            $wid = mysqli_real_escape_string($authBD, $wid);

            mysqli_query($authBD, "UPDATE walkers_id SET zone='$chanchito' WHERE wi='$wid'");

        #Redirección
            if (isset($return_to)) {
                if ($return_to != false){ header('Location: '.base64_decode($return_to)); }
            } else{ header('Location: /'); }
    } else{ echo "Error: Internal fail!s1"; }
} else{ echo "Error: Internal fail!s2"; }
?>