<?php
$here = "messages";
require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/dashboard-header.php';
?>
<!-- CUERPO -->
<div class="medium-container mob-border0-container"><form method="post" action="">
    <div class="grid-x grid-padding-x mob-apply-containerv2">
        <div class="small-12 cell centr-centro-pag">
            <input type="text" placeholder="Asunto" class="h2 marg-0" style="font-family: Titillium-Bold !important;">
        </div>
        <div class="large-6 small-12 cell centr-centro-pag">
            <input type="text" placeholder="Destinatario (correo)" class="h2 marg-0">
        </div>
        <div class="large-4 small-12 cell centr-centro-pag">
            <select class="marg-0">
                <option>resultados</option>
            </select>
        </div>
        <div class="large-2 small-12 centr-centro-pag">
            <input type="submit" class="modern-btn white-font searcherbtns-formato w-100p" style="border-radius: 13px; padding-top: 6px !important; padding-bottom: 6px !important;" value="Enviar">
        </div>

        <div class="small-12 cell">
            <textarea rows="5" placeholder="Escribe aquí el mensaje" required=""></textarea>
        </div>
        <div class="small-12 cell">
            Adjuntar archivos
        </div>
    </div>
</form></div>
<!-- FIN DEL CUERPO -->
</div></div> </body>
<?php require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/footer.php'; ?>