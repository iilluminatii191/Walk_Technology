<?php
if (!isset($meAcc)){ require 'accounts.php'; }

if (checkAcc4Draft($draft, $bus, $bridge) == false){ exit('Acceso denegado. Credenciales inválidas (E-MoDF4).'); $load_auth=false; } else{
    $draft = mysqli_real_escape_string($alienBD, htmlspecialchars(decode($draft)));

    $get_draft = mysqli_query($alienBD, "SELECT item_num, estado, item_type FROM drafts WHERE draft_id='$draft'");
    $draft_res = mysqli_fetch_assoc($get_draft);
    if (!empty($draft_res) && $draft_res['item_type'] == $thisItemType){
        if ($draft_res['item_num'] > 0 && $draft_res['estado'] == 1){
            $pr_num = $draft_res['item_num'];
            $get_base = true;
            $disable_inputs = true;
        } else{ exit("Acceso denegado"); }
    } else{ header("Location: ".$error_link); }
}
?>