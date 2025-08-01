<?php

if (!empty(@$_GET['pl'])){
	if (!empty(@$_GET['f'])){ $auth="&auth=".urlencode($_GET['f']); }
	header("Location: https://paylink.walktechnology.cl/?k=".urlencode($_GET['pl']).@$auth);
} elseif (!empty(@$_GET['otqr'])){
	header("Location: https://www.walktechnology.cl/account/dashboard/tracking/ot-detail/?rq=".urlencode($_GET['otqr'])."&extAuth=qr");
} else{ header("Location: /"); }

?>