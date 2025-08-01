<?php
$modulo[0]="security"; $modulo[1]="address"; $modulo[2]="accounts"; $modulo[3]="zonas";
require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/core.php';
echo'<option value="null" selected disabled>-- Seleccionar dirección --</option>';
optReload(listAddressWithDestinatario("encoded",null,null,null), null);
?>