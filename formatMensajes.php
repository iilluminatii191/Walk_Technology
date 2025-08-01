<?php
if (!empty($mensajes)){
    $dd=null; foreach ($mensajes as $key => $msgDat){ $lastKey=$key;
        if ($rol == "to"){
            if ($msgDat['by'] == "from"){ $by="to"; } else{ $by="from"; }
        } else{
            if ($msgDat['by'] == "from"){ $by="from"; } else{ $by="to"; }
        }
        $dd.='<div class="msg-'.$by.'-container"><span class="msg-'.$by.'-message">'.nl2br(str_replace("'", "\'", $msgDat['msg'])).'</span></div>';

        if ($msgDat['visto'] == false){
            if ($rol == "to"){ if ($msgDat['by'] == "from"){ $cache4me+=1; $mensajes[$key]['visto']=true; } //else{ $cache4he+=1; } 
        	}
            else{ if ($msgDat['by'] == "to"){ $cache4me+=1; $mensajes[$key]['visto']=true; } //else{ $cache4he+=1; } 
        	}
        }
        
        //if ($msgDat['visto'] == false){ $unreaded+=1; }
    } //return $dd;
} else{ $dd= null; }
?>