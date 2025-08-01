<?php
$disableOvniBD=true; if (empty($_POST)){ exit(); }
require dirname($_SERVER['DOCUMENT_ROOT'], 1).'/paylink.walktechnology.com' . '/core.php';
$req=mysqli_real_escape_string($moneyBD, htmlspecialchars(decode($_POST['req'])));
if (!is_numeric($req) OR $req <= 0){ exit(); }

$g=mysqli_fetch_assoc(mysqli_query($moneyBD, "SELECT amount, divisa FROM pay_requests WHERE pay_id='$req'"));
if (empty($g)){ exit(); }

echo "$".number_format(@$g['amount'], 0, ',', '.'); //." pesos" ?>