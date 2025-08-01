<?php if (empty($_POST)){ exit(); }
require dirname($_SERVER['DOCUMENT_ROOT'], 1).'/paylink.walktechnology.com' . '/core.php';
$acc=mysqli_real_escape_string($moneyBD, htmlspecialchars(decode($_POST['acc'])));
$amount=mysqli_real_escape_string($moneyBD, htmlspecialchars($_POST['amount']));
$verifCode=mysqli_real_escape_string($moneyBD, htmlspecialchars($_POST['verifCode']));
$bcData=mysqli_real_escape_string($moneyBD, json_encode($_POST['bcData']));

$moneyBD->autocommit(false);
#RECALCULAR SALDO
$saldoWW=ww_checkSaldoReal($pagador, false);
if ($saldoWW < $amount){ exit(false); }
$newSaldo=$saldoWW-$amount;

#CREAR CARGO
$details['iAmount']=$amount; $detailsB=$details;
$details=mysqli_real_escape_string($moneyBD, json_encode($details));

$pc_año=date("Y"); $pc_mes=date("m"); $autorizador=getAccountId();
if (!mysqli_query($moneyBD, "INSERT INTO ww_cargos (account, pc_año, pc_mes, movement_date, label, estado, type, divisa, amount, detalle, executed_by) VALUES ('$acc', '$pc_año', '$pc_mes', '$fecha_actual', 'Solicitud de Retiro de Fondos', '1', '1', '0', '$amount', '$details', '$autorizador')")){ exit(false); }
$chargeId=mysqli_insert_id($moneyBD);

#CREAR SOLICITUD DE RETIRO Y VINCULACIÓN AL CARGO
$walkerId=getWalkerId();
if (!myqsli_query($moneyBD, "INSERT INTO withdraw_requests (account, amount, vrfy_id, creation_date, wid, bank_details, n_cargo) VALUES ('$acc', '$amount', '$verifCode', '$fecha_actual', '$walkerId', '$bcData', '$chargeId')")){ exit(false); }

$data=array(); $data['tp']=0; $data['type']=1;
$data['pc_año']=$pc_año; $data['pc_mes']=$pc_mes;
$data['movement_date']=$fecha_actual; $data['label']='Solicitud de Retiro de Fondos'; $data['estado']=1;
$data['divisa']=0; $data['amount']=$amount;
$data['detalle']=$detailsB; $data['executed_by']=$autorizador;
addMove2Acc($acc, $data);

#CONFIRMAR Y DEVOLVER RESPUESTA
if (mysqli_commit($moneyBD)){
	updateSaldoCache($acc, $newSaldo);
	echo true;
} else{ echo false; }

?>