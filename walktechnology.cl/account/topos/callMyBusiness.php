<?php
$extract_get = 0; $extract_post = 0; $extract_order="core"; $modulo[1] = "accounts";
require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/core.php';

    if(session_logged($_COOKIE['walker_session']) == false){ exit(); } $account_id = getAccountId();
    if (!is_null($account_id)){
        $lookup = mysqli_query($accBD, "SELECT edge_id, cta_child, privilegios, estado FROM accounts_edge WHERE cta_padre=$account_id");
        while ($edge = mysqli_fetch_assoc($lookup)) {
            $buss = $edge['cta_child'];
            $name = getBusinessName($buss); echo'

            <div class="large-4 medium-6 small-12 cell">
                <a href="?bus='.encode($buss).'&bridge='.encode($edge['edge_id']).'" class="button primary thirdth w-100p mix7-bg bold" style="border-radius: 13px;">'.$name.'</a>
            </div>';
        }

        if (empty($name)){
            exit("<div class='small-12 h3 center cursiva'>No tienes empresas ni otras cuentas vinculadas a ti.</div>");
        }
    }
?>