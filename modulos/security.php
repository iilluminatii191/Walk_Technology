<?php
	$meSec = true;

	function in_black_list($ip){
		global $authBD;
		$busqueda = mysqli_query($authBD, "SELECT ip, estado FROM black_list WHERE ip='$ip'");

		if (empty($resultado=mysqli_fetch_assoc($busqueda))) {
			return false;
		} else{
			if ($resultado['estado']==1 OR $resultado['estado']==3) {
				return true;
			} else{
				return false;
			}
		}
	}

	function ip2blacklist($ip){
		global $authBD, $fecha_actual, $section, $usr_agent;
		$busqueda = mysqli_query($authBD, "SELECT ip, estado FROM black_list WHERE ip='$ip'");

		if (empty($resultado=mysqli_fetch_assoc($busqueda))) {
			$cookie = convert_uudecode($_COOKIE['walker_session']);
			mysqli_query($authBD, "INSERT INTO black_list (ip, webagent, fecha_bloqueo, section, estado, wid) VALUES ('$ip', '$usr_agent', '$fecha_actual', '$section', '0', '$cookie'");
		} else{
			$status = $resultado['estado'];
			if ($status==0 OR $status['estado']==2 OR $status['estado']==3) {
				### ESTADO 0 = BLOQUEADO POR PRIMERA VEZ.
				### ESTADO 1 = PERDONADO
				### ESTADO 2 = BLOQUEADO POR PRESENTAR MAL COMPORTAMIENTO NUEVAMENTE (POSTERIOR A SER PERDONADO)
				### ESTADO 3 = DESBLOQUEO PERMANENTE. NO EJECUTAR ACCIONES
			} elseif ($status == 1) {
				mysqli_query($authBD, "UPDATE black_list SET estado=2 WHERE ip='$ip'");
				# Si estaba perdonado (estado 1, perdón inicial), lo bloquea con estado 2 (fue perdonado y vuelve a tener mal comportamiento)
			}
		}
	}

	function same_ip4acc(){
		global $authBD, $ip;

		$wid = convert_uudecode($_COOKIE['walker_session']);
		$wid = htmlspecialchars($wid);
		if (!is_null($wid)){
			$wid = mysqli_real_escape_string($authBD, $wid);
			$connect = mysqli_query($authBD, "SELECT wi, ip FROM walkers_id WHERE wi='$wid'");
			$result = mysqli_fetch_assoc($connect);

			if (@$result['ip'] == $ip) {
				return true;
			} else{ return false; }
		} else{
			return false;
		}
	}

	function encode($var){ return urlencode(base64_encode(gzdeflate($var))); }
	function decode($var){ return gzinflate(base64_decode(urldecode($var))); }

?>