<?php
$extract_get = 0; $extract_post = 0; $extract_order="core"; $modulo[1] = "accounts";
require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/core.php';

if (!isset($_GET['bus']) || !isset($_GET['$bridge'])){ $bus=null; $bridge=null; }
$thisAcc = accId_BP($bus, $bridge);

echo "error";
?>