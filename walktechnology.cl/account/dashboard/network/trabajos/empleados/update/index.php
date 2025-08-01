<?php
$here = "network"; $var = "net-wk-empleados-update";
require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/dashboard-header.php';
?>

            <!-- CUERPO -->
            <div class="medium-container">
                <div class="grid-x grid-padding-x">
                    <div class="large-4 small-12">
                        <h4 class="title mg5px-right">Sobre el Empleado</h4>
                        <div class="grid-x">
                            <div class="large-5 small-12 centr-centro-pag">
                                <img class="sellBox-imgOverview" src="https://image.freepik.com/free-photo/smiling-confident-businesswoman-posing-with-arms-folded_1262-20950.jpg">
                            </div>
                            <div class="large-7 small-12">
                                <h4 class="marg-0 bold"><a href="/social/profile/persona.html" class="bold white-font wf-hover">Emily Patterson</a></h4>
                            </div>
                        </div>
                            
                        <br><h4 class="title mg5px-right">Escríbele una reseña</h4>
                        <h5>La publicaremos en el perfil de tu empleado.</h5>
                        <textarea rows="4" placeholder="Escribe aquí"></textarea>
                        <input type="submit" value="Publicar Reseña" class="button secondary bold" style="font-size: 1.14em; padding: 9px 0; width: 98%;">
                    </div>
                    <div class="large-4 small-12">
                        <h4 class="title mg5px-right"><img src="<?=$assetsLink?>images/briefcase.svg" class="compact-fa">&nbsp;Sobre su puesto</h4>
                        <input style="margin-bottom: 7px; width: 99%;" type="text" placeholder="Escribe el nuevo puesto" value="Asesor de Guía de Turismo">
                        <h5 class="bold marg-0">En <b><em>Lautaro, Araucanía</em></b> <a href="/account/dashboard/sellerBox/ofertas-laborales/add-p2.html" class="bold white-font wf-hover subrayado">[Cambiar]</a></h5>
                        
                        
                        <br><br><h4 class="title mg5px-right">Acciones</h4><center>
                            <input type="submit" value="Actualizar Información" class="button secondary bold marg-0" style="font-size: 1.14em; padding: 9px 0; width: 90%;">
                            <hr style="width: 90%;">
                            <a href="#unlinkEmpleado" class="button secondary bold marg-0" style="font-size: 1.14em; padding: 9px 0; width: 90%;">Desvincular de la Empresa</a>
                        </center>
                    </div>
                    <div class="large-4 small-12">
                        <h4 class="title mg5px-right"><img src="<?=$assetsLink?>images/file-contract.svg" class="compact-fa"> Sobre el contrato</h4>
                            <select style="width: 99%;">
                                <option>Full-Time</option>
                                <option>Part-Time</option>
                                <option>Otro</option>
                                <option>N/A</option>
                            </select><br>
                        
                        <br><br><h4 class="title mg5px-right">Salario</h4>
                        <label>
                            <div class="grid-x">
                                <div class="large-8 small-12"><img src="<?=$assetsLink?>images/dollar-sign.svg" style="height: 27px;"> &nbsp;<input type="text" placeholder="Monto" style="display: inline-block; width: 83%;">
                                </div>
                                <div class="large-4 small-12">
                                    <select>
                                        <option>Pesos</option>
                                        <option>USD</option>
                                        <option>UF</option>
                                    </select>
                                </div>
                                <div class="large-6 small-12">
                                    <select style="width: 97%;">
                                        <option>Apróx.</option>
                                        <option>Fijo</option>
                                    </select>
                                </div>
                                <div class="large-6 small-12">
                                    <select>
                                        <option>La hora</option>
                                        <option>El día</option>
                                        <option>La semana</option>
                                        <option>El mes</option>
                                    </select>
                                </div>
                            </div>
                        </label>
                    </div>
                </div>
            </div>
            <!-- FIN DEL CUERPO -->
        </div>
    </div>
</body>

<div class="modal" id="unlinkEmpleado">
    <a href="#" class="close"><img src="<?=$assetsLink?>images/times.svg" style="height: 23px; margin-top: -6px; margin-left: 3.5px;"></a>
    <div class="content" style="background: rgb(0,0,0,.78); justify-content: flex-start; align-items: flex-start; padding: 12px; display: block; overflow: auto; height: 100%;">
        <h2>¿Estás segur@ que quieres desvincular/despedir a este trabajador?</h2>
        <h5>Considera que sólo estás desvinculandolo EN la plataforma Walk Technology.<br>Cualquier trámite y proceso correspondientes a la desvinculación y/o despido de un empleado deberás hacerlo por tus propios medios, o bien, si cuentas con un ejecutivo, te podemos asistir con el despido legal 😉.</h5>
        
        <br><a href="" class="button secondary bold marg-0" style="font-size: 1.14em; padding: 9px 13px;">Confirmar Desvinculación</a>
    </div>
</div>


<?php require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/footer.php'; ?>