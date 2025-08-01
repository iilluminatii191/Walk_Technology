<?php
$here = "delegator";
require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/dashboard-header.php';
$title = "USUARIOS DELEGADOS"; ?>
<!-- CUERPO -->
<div class="medium-container">
    <p class="center" style="font-size: 2.3em; font-family: Titillium-Bold; letter-spacing: .3px; padding: 5vh;">FUNCIÓN DISPONIBLE PRÓXIMAMENTE</p>
    <!--OLA DE MAR-->
    <!--<div class="grid-x">
        <div class="large-8 small-12">
            <h2><?=$title?> <a class="tipDoor" style="font-size: 0.5em !important;">
                    <img src="<?=$assetsLink?>images/question-circle-white.svg" style="height: 27px; margin-top: -17px;">
                    <span class="dark-font tipContent">Con esta utilidad, si fuese necesario, podrás dar acceso a la administración de tu cuenta y/o empresa a otros usuarios o empleados.</span>
                </a></h2>
        </div>
        <div class="large-4 small-12 centr-centro-pag"><?php
            if ($mode == "business"){ $rf='?bus='.$bus.'&bridge='.$bridge; } else{ $rf = null; } ?>
            <a href="add/?<?=$bedge_cadena?>" class="button secondary searcherbtns-formato w-100p marg-0" style="border-radius: 30px;">Agregar Usuario</a>
        </div>
    </div>
    
    <div class="table-container" id="flip-scroll">
        <table class="table-bordered striped">
            <thead>
                <tr>
                    <th>Usuario</th>
                    <th>Relación</th>
                    <th>Estado</th>
                    <th>Autorizado el</th>
                    <th></th>
                </tr>
            </thead>
            <tbody class="center">
                <tr>
                    <td>Hannss (etiqueta)</td>
                    <td>Creador</td>
                    <td>Activo</td>
                    <td>07-04-2021</td>
                    <td>---</td>
                </tr>
                <tr>
                    <td>Jimena</td>
                    <td>Empleado</td>
                    <td>Activo</td>
                    <td>19-12-2020</td>
                    <td><a href="alt/" class="white-font wf-hover bold-hover">Editar</a></td>
                </tr>
            </tbody>
        </table>
    </div>-->
</div>
<!-- FIN DEL CUERPO -->
</div> </div> </body>
<?php require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/footer.php'; ?>