<?php
if (!empty($_POST) && !empty($_GET['f'])){
    $extract_get = 0; $extract_post = 0; $extract_order="core";
    $modulo[1] = "security"; $modulo[2] = "zonas"; $modulo[3] = "dinero"; $modulo[4] = "sell-items";
    $modulo[5]="accounts"; require_once dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/core.php';

    echo'<script>setInterval(refreshOffers(), 5500);'; //5500 son milisegundos
} else{
	echo "Ha ocurrido un error";
}

?>