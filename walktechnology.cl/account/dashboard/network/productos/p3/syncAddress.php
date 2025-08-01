<?php
$modulo[0]="security"; $modulo[1]="address"; $modulo[2]="accounts"; $modulo[3]="zonas";
require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/core.php';

if (!empty($_GET['bus'])){ $bus=decode($_GET['bus']); } else{ $bus=null; }
if (!empty($_GET['bridge'])){ $bus=decode($_GET['bridge']); } else{ $bridge=null; }

echo'<option value="0" selected disabled>-- Seleccionar opción --</option>';
if ($_POST['m'] == 0){ echo'<option value="-1">No es almacenable</option>'; } echo'
<option value="0">Entrega a Acordar</option>';
optReload(listAddress("encoded", $bus, $bridge, null), null);
?>