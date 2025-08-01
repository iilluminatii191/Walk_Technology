<?php

$structure=array();
//$structure['account']=0; este es el racimo, cada uva sigue la siguiente estructura
$structure['date']=0;
$structure['label']=1;
$structure['type']=2; //abono=2, cargo=1 o retención=0
$structure['amount']=3;
$structure['divisa']=4;
$structure['reference']=5; //Abono: paylink=0 || Cargo: Pago de Pedido=0 | Retiro Manual=1 | Reembolso de Pedido=2 | Pago de Paylink=3 | Pago extra pedido=4
$structure['refId']=6;
$structure['details']=7; //json con más detalles
$structure['executed_by']=8;
$structure['internal_msg']=9;