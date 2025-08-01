<?php

function formParser($estructura, $inputName){ global $assetsLink;
    foreach ($estructura as $inputKey => $value) {
        if ($estructura[$inputKey]["rf"] == 1){ $rf="required"; $reqF="*"; } else{ $rf=null; $reqF=null; }
        if ($estructura[$inputKey]["tp"] == 3){
            $tooltip='<a class="tipDoor white-font">
                <img src="'.$assetsLink.'images/question-circle-white.svg">
                <span class="dark-font tipContent" style="font-size: .9em;">Oprime el botón verde (+) para agregar más espacios para responder.</span>
            </a>';
        } else{ $tooltip=null; }
        
        echo'<div class="large-4 medium-6 small-12 pgvh-separator usecheckbox">
        <p class="marg-0 pg-var-holder" style="line-height: 24px;">'.$estructura[$inputKey]["nm"].$reqF.$tooltip.'</p>
        <hr class="marg-0 pgvh-var">';

        if ($estructura[$inputKey]["tp"] == 0){
            echo'<div class="pgvhi-var">
                    <input class="mgb13" name="'.$inputName.'['.$inputKey.']" type="text" placeholder="Escribe aquí" '.$rf.'>
                </div>';
        } elseif ($estructura[$inputKey]["tp"] == 1){
            echo'<div class="pgvhi-var">
                    <textarea name="'.$inputName.'['.$inputKey.']" class="mgb13" rows="3" placeholder="Escribe aquí" '.$rf.'></textarea>
                </div>';
        } elseif ($estructura[$inputKey]["tp"] == 2){
            echo'<div class="pgvhi-var">
                    <input class="mgb13" name="'.$inputName.'['.$inputKey.']" type="number" placeholder="Escribe aquí" '.$rf.'>
                </div>';
        } elseif ($estructura[$inputKey]["tp"] == 3){
            echo'<div class="pgvhi-var grid-x" id="dynamic'.$inputKey.'">
                    <input class="mgb13 marg-0 small-10" name="'.$inputName.'['.$inputKey.'][0]" type="text" placeholder="Escribe aquí" '.$rf.'>
                    <button type="button" class="new green-bg small-2" onClick="addDv'.$inputKey.'()"><img src="'.$assetsLink.'images/plus.svg" style="height: 15px;"></button>
                </div>';

                $jsVar = "jddv".$inputKey;
            ?><script>
                <?=$jsVar?> = 0; function addDv<?=$inputKey?>(){
                    var div = document.createElement('div'); <?=$jsVar?>++;
                    div.setAttribute('class', 'grid-x w-100p');
                    div.setAttribute('id', 'childDiv'+<?=$jsVar?>);
                    div.innerHTML = '<div class="small-11"><input class="mgb13 marg-0" placeholder="Escribe aquí" name="<?=$inputName?>[<?=$inputKey?>]['+<?=$jsVar?>+']" type="text"/></div><button type="button" class="small-1 red-bg" onclick="killdiv(\'dynamic<?=$inputKey?>\', \'childDiv'+<?=$jsVar?>+'\')"><img src="<?=$assetsLink?>images/trash-alt.svg" style="height: 15px;"></button>';
                    document.getElementById('dynamic<?=$inputKey?>').appendChild(div);
                }
            </script><?php
        } elseif ($estructura[$inputKey]["tp"] == 4){
            if (!isset($dirOptions)){
                $dirOptions=optReload4Return (CitiesSelectOpts(), getActualZoneId(), null);
            }

            echo'<div class="pgvhi-var">
                    <input class="marg-0" name="'.$inputName.'['.$inputKey.'][0]" type="text" placeholder="Escribe aquí la dirección" '.$rf.'>
                    <select class="mgb13" name="'.$inputName.'['.$inputKey.'][1]">
                        '.$dirOptions.'
                    </select>
                </div>';
        } elseif ($estructura[$inputKey]["tp"] == 5){
            echo'<div class="pgvhi-var">
                    <input class="mgb13" name="'.$inputName.'['.$inputKey.']" type="date" '.$rf.'>
                </div>';
        } elseif ($estructura[$inputKey]["tp"] == 6){
            echo'<div class="pgvhi-var">
                    <input class="mgb13" name="'.$inputName.'['.$inputKey.']" type="time" '.$rf.'>
                </div>';
        } elseif ($estructura[$inputKey]["tp"] == 7 OR $estructura[$inputKey]["tp"] == 8 OR $estructura[$inputKey]["tp"] == 9){
            echo'<div class="pgvhi-var">
                    <input name="'.$inputName.'['.$inputKey.']" type="file" '.$rf.'>
                </div>';
        } elseif ($estructura[$inputKey]["tp"] == 10){
            foreach ($estructura[$inputKey]["v"] as $varKey => $array) {
                echo'<input type="checkbox" name="'.$inputName.'['.$inputKey.'][]" id="sc'.$inputKey.'-'.$varKey.'" value="'.$varKey.'" '.$rf.'>
                    <label class="w-100p" for="sc'.$inputKey.'-'.$varKey.'">'.$estructura[$inputKey]["v"][$varKey].'</label>';
            }
        } elseif ($estructura[$inputKey]["tp"] == 11){
            foreach ($estructura[$inputKey]["v"] as $varKey => $array) {
                echo'<input type="radio" name="'.$inputName.'['.$inputKey.']" id="sr'.$inputKey.'-'.$varKey.'" value="'.$varKey.'" '.$rf.'>
                    <label class="w-100p" for="sr'.$inputKey.'-'.$varKey.'">'.$estructura[$inputKey]["v"][$varKey].'</label>';
            }
        }

        echo'</div>';
    }
}

?>