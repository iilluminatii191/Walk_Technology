<?php
if(!empty($_GET['draft']) && !empty($_GET['chanchito'])){
	$extract_get = 0; $extract_post = 0; $extract_order="core"; $modulo[1] = "accounts";
	require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/core.php';
	if(session_logged($_COOKIE['walker_session']) == false){ exit(); } else{
		if(checkAcc4Draft($_GET['draft'], @$_GET['bus'], @$_GET['bridge']) == true){
			$item=mysqli_real_escape_string($alienBD, htmlspecialchars($_GET['chanchito']));
			$draft=mysqli_real_escape_string($alienBD, htmlspecialchars($_GET['draft']));

			mysqli_query($alienBD, "UPDATE drafts SET item_num='$item' WHERE draft_id='$draft'");
			if($_GET['r'] == '1'){
				header("Location: ../p2/?msg=Para continuar, revisa que el producto corresponda al que quieres ofrecer.&actMode=".urlencode(base64_encode("draft"))."&draft=".urlencode($_GET['draft'])."&bus=".@$_GET['bus']."&bridge=".@$_GET['bridge']);
			} else{
				header("Location: ".base64_decode(@$_GET['map']));
			}
		} else{ exit("Credenciales inválidas."); }
	}
} else{
	exit("Acceso inválido.");
}
?>