<?php
if (!isset($meSec)){ require 'security.php'; }
$meAcc = true;

	function walkerSearchMail($walker, $full){
		global $accBD; $mail = mysqli_real_escape_string($accBD, htmlspecialchars($walker));

		$search=mysqli_query($accBD, "SELECT wid, tipo FROM accounts WHERE email='$mail' ORDER BY wid ASC LIMIT 1");
		$result=mysqli_fetch_assoc($search);

		if ($full == true){
			return @$result;
		} else{
			return @$result['wid'];
		}
	}

	function getWalkerId(){ //obtener el número de visitante (walker_id)
		return htmlspecialchars(convert_uudecode($_COOKIE['walker_session']));
	}

	function getAccountId(){
		global $authBD;

		$wid = convert_uudecode($_COOKIE['walker_session']);
		$wid = mysqli_real_escape_string($authBD, htmlspecialchars($wid));

		$search=mysqli_query($authBD, "SELECT wi, acc_id, login_id, ip FROM walkers_id WHERE wi='$wid'");
		$result=mysqli_fetch_assoc($search);

		if (@$result['acc_id'] > 0){
			return $result['acc_id'];
		} else{ header("Location: /"); exit(); }
	}

	function getBusinessName($account_id){
		global $accBD;

		$account_id = mysqli_real_escape_string($accBD, htmlspecialchars($account_id));
		$base = mysqli_fetch_assoc(mysqli_query($accBD, "SELECT tipo, dats FROM accounts WHERE wid='$account_id'"));
		$dats=json_decode($base['dats'], true, 512, JSON_BIGINT_AS_STRING);

        if (is_null(@$dats['nf']) AND is_null(@$dats['rs'])) {
            return "EMPRESA <em>(DATOS CORRUPTOS)</em>";
        } else{
            if (is_null(@$dats['nf'])) {
                return mb_strtoupper(trim(@$dats['rs']), 'UTF-8');
            } else{
                return mb_strtoupper(trim(@$dats['nf']), 'UTF-8');
            }
        }
	}

	function getName ($acid, $tipo){ //$tipo es un vestigio.
		global $accBD; $acid = mysqli_real_escape_string($accBD, htmlspecialchars($acid));

		$base = mysqli_fetch_assoc(mysqli_query($accBD, "SELECT tipo, dats FROM accounts WHERE wid='$acid'"));

		if ($base['tipo'] == 0){ //consulta persona
			$dats=json_decode($base['dats'], true, 512, JSON_BIGINT_AS_STRING);

			if (!empty($dats['nm'])) { //nombre
				//return trim(mb_strtoupper(trim($result['nombres'])) . " " . mb_strtoupper(trim($result['a_paterno'])) . " " . mb_strtoupper(trim($result['a_materno'])));
				return mb_strtoupper(trim($dats['nm']));
			} elseif (!empty($dats['nk'])) { //apodo
				return mb_strtoupper(trim($dats['nk']));
			} else{ return "-"; }
		} elseif ($base['tipo'] == 1) { //consulta empresa
			return getBusinessName($acid);
		} else{
			return false;
		}
	}

########################################################################
#Inicio de Sesión
	function login_reg($action, $email, $account_id){
		global $authBD, $ip, $fecha_actual;
		$email = mysqli_real_escape_string($authBD, htmlspecialchars($email));

		if ($action == 1) { //Registra intento de iniciar sesión, no ha solicitado cambiar clave
			mysqli_query($authBD, "INSERT INTO acc_logins (email, status, ip, account_id, fecha) VALUES ('$email', '1', '$ip', '$account_id', '$fecha_actual')");
			$id=mysqli_insert_id($authBD);

			return $id;
		} elseif ($action == 2) { //informa al registro que la sesión fue aprobada
			###########
			## $email hace de variable que contiene el número de inicio de sesión
			###########

			//Obtención del Walker ID del visitante
				$wid=htmlspecialchars(convert_uudecode($_COOKIE['walker_session']));
				$wid=mysqli_real_escape_string($authBD, $wid);

			//Queries mysql
				$update_login_state = mysqli_query($authBD, "UPDATE acc_logins SET status=2 WHERE login_id=$email");
				$update_wid_bridge = mysqli_query($authBD, "UPDATE walkers_id SET acc_id='$account_id', login_id='$email' WHERE wi='$wid'");

			//Devolución de respuesta del registro de la aprobación del inicio de sesión
				if ($update_login_state == true && $update_wid_bridge == true){
					return true;
				} else{
					return false;
				}
		} elseif ($action == 3) { //coloca el login en estado de cambio de contraseña, y, acciona el envío del email
			
		} elseif ($action == 4) { //contraseña cambiada exitosamente
			
		} elseif ($action == 5) { //cierre de sesión

			if ($get_id = mysqli_query($authBD, "SELECT wi, login_id FROM walkers_id WHERE wi='$email'")){
				$result = mysqli_fetch_assoc($get_id);
				$login_id = $result['login_id'];

				if (!is_null($login_id)) {
					if (mysqli_query($authBD, "UPDATE acc_logins SET status='5', fecha_logout='$fecha_actual' WHERE login_id=$login_id")) {
						return true;
					} else{ return false; }
				} else{ return false; }
			} else{ return false; }
		} elseif ($action == "get_email") {
			$search=mysqli_query($authBD, "SELECT login_id, email FROM acc_logins WHERE login_id='$email'"); //en este caso $email es el id numérico para buscar el registro (busca el id, NO EL CORREO)
			$result=mysqli_fetch_assoc($search);

			return $result['email'];
		}
	}

	function verify_password($login_reg_id, $password){
		global $accBD, $authBD;

		#Obtener email (del log de inicios de sesión)
			$email = login_reg("get_email", $login_reg_id, null);

		#Desinfección del email (para prevenir inyecciones en caso de haber pasado los filtros anteriores)
			$email = htmlspecialchars($email);
			$email = mysqli_real_escape_string($accBD, $email);

		#Busqueda del usuario nuevamente y obtención de la clave almacenada
			$search=mysqli_query($accBD, "SELECT pass FROM accounts WHERE email='$email'");
			$result=mysqli_fetch_assoc($search);

		#Evaluación y retorno del resultado de la comparación
			return password_verify($password, $result['pass']);
	}

	function validar_email($str){ return (false !== strpos($str, "@") && false !== strpos($str, ".")); }

########################################################################

	function session_logged($wid){
		if (!is_null($wid)) {
			global $authBD; $wid = htmlspecialchars(convert_uudecode($wid));
			$wid = mysqli_real_escape_string($authBD, $wid);

			#Obtención de los datos del usuario visitante
				$search=mysqli_query($authBD, "SELECT wi, acc_id, login_id, ip FROM walkers_id WHERE wi='$wid'");
				$result=mysqli_fetch_assoc($search);

				$wi_log_id = $result['login_id']; //el número de inicio de sesión

				$wi_acc_id = $result['acc_id'];
				$wi_ip = $result['ip'];

			#Búsqueda del registro de inicio de sesión
				if ($wi_log_id > 0 && $wi_acc_id > 0) {
					$login_search=mysqli_query($authBD, "SELECT login_id, account_id, status, ip FROM acc_logins WHERE login_id='$wi_log_id'");
					$login_result=mysqli_fetch_assoc($login_search);

					$li_acc_id = $login_result['account_id'];
					$li_status = $login_result['status'];
					$li_ip = $login_result['ip'];
				}

			#Determinación del Resultado
				if (!empty($login_result)) {
					if ($wi_acc_id == $li_acc_id) { //continuar...
						if ($wi_ip == $li_ip) { //continuar...
							if ($li_status == 2) { //2=sesión iniciada (Según el login_reg)
								return true;
							} else{ return false; }
						} else{ return false; }
					} else{ return false; }
				} else{
					return false;
				}
		}
	}
	function session_loggedv2(){ return session_logged(@$_COOKIE['walker_session']); }

	function is_business($bus, $bridge){
		global $accBD, $authBD; $account_id = getAccountId();

		if (isset($bus) && isset($bridge)) {
	        $bus = htmlspecialchars(decode($bus)); $bridge = htmlspecialchars(decode($bridge));
	        $bus = mysqli_real_escape_string($accBD, $bus);
	        $bridge = mysqli_real_escape_string($accBD, $bridge);

	        $child_id = $bus;
	        $bridge_id = $bridge;

	        $get_edge = mysqli_query($accBD, "SELECT cta_padre, cta_child, estado FROM accounts_edge WHERE edge_id='$bridge'");
	        $bridge = mysqli_fetch_assoc($get_edge);

	        if (!empty($bridge)){
	            if ($bridge['cta_padre'] == $account_id && $bridge['cta_child'] == $bus) {
	                if ($bridge['estado'] == 0) { //0=Activo | 1=Deshabilitado
	                	return true;
	                } else{ return false; }
	            } else{ return false; }
	        } else{ return false; }
		} else{ return false; }
	}

	function accId_BP ($bus, $bridge){
		global $alienBD, $authBD; if (session_logged(@$_COOKIE['walker_session'])){

		if (!empty($bus) && !empty($bridge) && is_business($bus, $bridge) == true){
			$account_id = decode($bus);
		} else{ $account_id = getAccountId(); }

		$account_id = htmlspecialchars($account_id);
		$account_id = mysqli_real_escape_string($alienBD, $account_id);

		return $account_id; } else{ exit(); }
	}

	function checkAcc4Draft ($draft, $bus, $bridge){
		global $alienBD, $authBD, $accBD;
		$acc_owner = accId_BP($bus, $bridge);

		$draft = htmlspecialchars(decode($draft));
		$draft = mysqli_real_escape_string($alienBD, $draft);

		$getDraft = mysqli_query($alienBD, "SELECT acc_owner FROM drafts WHERE draft_id='$draft'");
		if ($aDraft = mysqli_fetch_assoc($getDraft)) {
			if ($aDraft['acc_owner'] == $acc_owner) {
				return true;
			} else{ return false; }
		} else{ return false; }
	}

	function checkCookie(){ if (isset($_COOKIE['walker_session'])){ return true; } else{ return false; } }

	function getAccEmail($acid){
		global $accBD; $acid = mysqli_real_escape_string($accBD, htmlspecialchars($acid));

		$getReg = mysqli_query($accBD, "SELECT email FROM accounts WHERE wid='$acid'");
		$result = mysqli_fetch_assoc($getReg);
		return @$result['email'];
	}

	function getAccInfo($acid){
		global $accBD; $acid = mysqli_real_escape_string($accBD, htmlspecialchars($acid));

		$base=mysqli_fetch_assoc(mysqli_query($accBD, "SELECT email, tipo, fono, id_data, dats FROM accounts WHERE wid='$acid'"));
		$tp=$base['tipo']; $email=$base['email']; $fono=$base['fono']; $rut=$base['id_data'];
		$dats=json_decode($base['dats'], true, 512, JSON_BIGINT_AS_STRING);

		if ($tp == 0){ //consulta persona
			if (!empty(@$dats['nm'])) { $nombre=mb_strtoupper(trim($dats['nm'])); }
			else{ $nombre=null; }
		} elseif ($tp == 1){ //consulta empresa
	        if (is_null(@$dats['nf']) AND is_null(@$dats['rs'])) { $nombre=null; }
	        else{
	            if (is_null(@$dats['nf'])) { $nombre=mb_strtoupper(trim(@$dats['rs']), 'UTF-8'); }
	            else{ $nombre=mb_strtoupper(trim(@$dats['nf']), 'UTF-8'); }
	        }
		} else{ return null; }

		$bananas=array();
		$bananas['tipo']=$tp; $bananas['email']=$email; $bananas['fono']=$fono; $bananas['rut']=$rut;
		$bananas['nombre']=$nombre;

		return $bananas;
	}
?>