<?php $makemeRequest=true;

$tp=$_GET['d']; $tp++;
if ($tp == 2){ $msgTitle="Cotización"; }
elseif ($tp == 3){ $msgTitle="Negociación"; }

$_GET['od']=$_GET['rq'];
require $_SERVER["DOCUMENT_ROOT"]."/account/dashboard/tracking/order-detail/pikmin.php";?>