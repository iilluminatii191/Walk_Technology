<?php $disableOvniBD=true; if (empty($_POST)){ exit(); }
require dirname($_SERVER['DOCUMENT_ROOT'], 1).'/paylink.walktechnology.com' . '/core.php';
$ano=mysqli_real_escape_string($moneyBD, htmlspecialchars($_POST['ano']));
$mes=mysqli_real_escape_string($moneyBD, htmlspecialchars($_POST['mes']));
$acc=mysqli_real_escape_string($moneyBD, htmlspecialchars($_POST['acc']));

$parametros['what']="getMovs"; $parametros['usrId']=$acc;
$parametros['mes']=$mes; $parametros['ano']=$ano;

exit(vinedoWM("SELECT", $parametros, 0)); //la respuesta viene de inmediato en json

?>