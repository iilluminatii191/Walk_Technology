<?php if (empty(@$_GET['wk']) OR empty(@$_GET['id']) OR empty(@$_GET['mr']) OR empty($_POST)){ exit(); }
if (empty(@$_POST['mensaje'])){ exit('<script>alert("Debes escribir un mensaje para poder comunicarte.");</script>'); }

//Conexión al núcelo
$modulo[1]="accounts"; $modulo[2]="messages"; $modulo[3]="profiles"; $modulo[4]="mailing";
require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/core.php';

//VERIFICAR PERMISOS
$fupdate=null;
require "koala.php";

//DEFINICIÓN DE LOS DATOS A ENVIAR
$_POST['asunto']="POSTULACIÓN AL PUESTO \"".mb_strtoupper($thisWork['cargo']).'"';

//ENVIAR MENSAJE
$fromInside=true; require $_SERVER['DOCUMENT_ROOT']."/profile/sendMessage.php"; ?>