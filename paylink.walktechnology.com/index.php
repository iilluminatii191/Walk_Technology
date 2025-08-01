<?php
if (!empty($_GET['k'])){
	if (!empty(@$_GET['auth'])){ $auth="&auth=".$_GET['auth']; }
	header("Location: /payment-zone/?payId=".urlencode($_GET['k']).@$auth);
} else{
	header("Location: //www.walktechnology.com/");
}
?>