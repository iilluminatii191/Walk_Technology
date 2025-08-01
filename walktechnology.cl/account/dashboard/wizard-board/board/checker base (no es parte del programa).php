<?php
#ANALISAR QUE EL POST SEA UNA PETICIÓN VÁLIDA
if (empty($_GET)){ exit(); }
//if ( !( isset($_POST['']) OR isset($_POST['']) OR isset($_POST['']) OR isset($_POST['']) ) ){ exit(); }

#REALIZAR CONEXIÓN Y CHEQUEO DE LA SESIÓN
$extract_get = 0; $extract_post = 0; $extract_order="core"; $useOrdersDB=true;
$modulo[1]="accounts"; $modulo[2]="transactions";
require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/core.php';

    if(session_logged($_COOKIE['walker_session']) == false){ exit(); } $a = getAccountId();
    if (!is_null($a)){
        echo "banana";
    } else{
        exit('<script> alert("Ha ocurrido un error. Cierra todas las ventanas y vuelve a iniciar sesión."); </script>');
    }
?>