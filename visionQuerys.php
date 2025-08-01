<?php
$pedidoSellerSearchQuery='JSON_CONTAINS(content->"$.*.vend", "'.$a.'", "$")';
$transacQ[2][1]='SELECT order_id, estado, total, content, submit_date FROM pedidos WHERE '.$pedidoSellerSearchQuery; //MIS VENTAS

$transacQ[2][2]="SELECT req_id, estado, content, submit_date FROM requests WHERE seller='$a' AND tipo=2"; //COTIZACIONES

$transacQ[2][3]="SELECT req_id, estado, content, submit_date FROM requests WHERE seller='$a' AND tipo=3"; //NEGOCIACIONES

$transacQ[2][4]="SELECT track_id, transportista_id, transportista_type, estado, submit_date FROM shippings WHERE transportista_owner='$a'"; //ENVÍOS //est_delivery_date

#LAS PERSONALES NO LAS CONFIGURO AQUÍ PORQUE SOLAMENTE VISIÓN HACE ESAS CONSULTAS
//$transacQ[1][1]="SELECT order_id, estado, total, content, submit_date FROM pedidos WHERE customer='$a'"; //MIS PEDIDOS
//$transacQ[1][2]="SELECT req_id, estado, content, submit_date FROM requests WHERE customer='$a' AND tipo=2"; //MIS COTIZACIONES
//$transacQ[1][3]="SELECT req_id, estado, content, submit_date FROM requests WHERE customer='$a' AND tipo=3"; //MIS NEGOCIACIONES
//$transacQ[1][4]=null; //MIS SUSCRIPCIONES
?>