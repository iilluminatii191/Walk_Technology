<?php
#ANALISAR QUE EL POST SEA UNA PETICIÓN VÁLIDA
if (empty($_GET)){ exit(); } if (!isset($_GET['letsDo'])){ exit(""); }
if ( !isset($_POST['ad_what']) OR !isset($_POST['ad_element_id']) OR !isset($_POST['ad_stock_id']) OR !isset($_POST['ad_position']) OR !isset($_POST['ad_booking']) OR !isset($_POST['ad_amount']) OR !isset($_POST['ad_days']) OR !isset($_POST['frase2promo']) ){ exit(""); }
if ( empty($_POST['ad_what']) OR empty($_POST['ad_amount']) OR empty($_POST['ad_days']) ){ exit(""); } //OR empty($_POST['ad_position']) da vacío con los 0

#REALIZAR CONEXIÓN Y CHEQUEO DE LA SESIÓN
$extract_get = 0; $extract_post = 0; $extract_order="core"; $useOrdersDB=true;
$modulo[1]="accounts"; if (!empty($_FILES['imagen'])){ $modulo[2]="uploader"; } $modulo[3]="dinero";
$modulo[4]="sell-items"; $modulo[5]="categories"; $modulo[6]="profiles"; $modulo[7]="zonas";
$modulo[8]="trabajos";  $useAdsDB=true;
require dirname($_SERVER['DOCUMENT_ROOT'], 1) . '/core.php';
$retryMSG='<script> alert("Noo :(\n\nHa ocurrido un error interno al validar la información, por favor reinicia la página y vuelve a completar la solicitud.\n\nSi el problema persiste, por favor contáctanos para ingresar manualmente el anuncio."); </script>';
function alert($msg){ exit('<script> alert(\''.$msg.'\'); </script>'); }

    if (session_logged($_COOKIE['walker_session']) == false){ exit("Lo sentimos, se ha cerrado la sesión. Reinicia la página y vuelve a intentarlo."); } $a = getAccountId();
    if (!empty(@$_GET['bus']) && !empty(@$_GET['bridge'])) {
        $aa=accId_BP(@$_GET['bus'], @$_GET['bridge']);
    } else{ $aa=$a; }
    
    if (!is_null($a)){
        #Formateo de datos globales
            $position=mysqli_real_escape_string($adsBD, $_POST['ad_position']);

            if (!empty($_POST['ad_booking'])){
                $booking=mysqli_real_escape_string($adsBD, date("Y-m-d H:i:s", strtotime($_POST['ad_booking'])));
                $compareBooking=strtotime($booking); $compareFActual=strtotime($fecha_actual);

                if ($compareBooking <= $compareFActual){
                    exit("<script> alert('La fecha a agendar debe ser posterior a la actual.'); </script>");
                }
            } else{ $booking=null; }

            if ($_POST['ad_amount'] == 0 OR $_POST['ad_amount'] < 0){
                exit("<script> alert('El monto a pagar es inválido, vuelve a escribirlo.'); </script>");
            }
            $what=null; $element_id=null; $stock_id=null; $frase2promo=null;

        #VERIFICAR QUE LA POSICIÓN SEA VÁLIDA
            if (isset($adPositions[$what][$position])){ alert('Hmm... No hemos podido validar la posición seleccionada para el anuncio.\n\nReinicia la página e intenta nuevamente, si el problema persiste, contáctanos para ingresar el anuncio manualmente y solucionar este inconveniente.'); }

    	#Verificar la lógica de los datos enviados
            require "cuotasMinimas.php";


            if ($_POST['ad_what'] == 1){ //producto
                $what=1;

                //verificar que haya element id
                    if (empty($_POST['ad_element_id']) OR !is_numeric(decode($_POST['ad_element_id']))){ exit($retryMSG); }
                    $element_id=mysqli_real_escape_string($adsBD, htmlspecialchars(decode($_POST['ad_element_id'])));

                //verificar que ese element id exista y sea visible
                    $pinfo=productInfo($element_id, 2);
                    if (empty($pinfo)){ alert('No pudimos validar la información del producto, por favor reinicia la página y vuelve a completar la solicitud.\n\nSi el problema persiste, por favor contáctanos para ingresar manualmente el anuncio.'); }
                    if ($pinfo['estado'] != 1){ alert('El producto seleccionado parece no estar activo y/o en circulación...\n\nNo podemos activar un anuncio relacionado a algo inactivo :(\nSi conoces la razón de esto (por ejemplo una modificación del producto), debes esperar a que se aprueben los cambios para promocionarlo, de lo contrario, contáctanos para revisar qué sucede.'); }

                //verificar que haya stock id
                    if (empty($_POST['ad_stock_id']) OR !is_numeric(decode($_POST['ad_stock_id']))){ exit($retryMSG); }
                    $stock_id=mysqli_real_escape_string($adsBD, htmlspecialchars(decode($_POST['ad_stock_id'])));

                //verificar que ese stock id exista, esté visible y corresponda a la cuenta
                    $inv = mysqli_fetch_assoc(mysqli_query($alienBD, "SELECT estado_pub FROM pr_inventory WHERE inventor_id='$stock_id' AND acc_owner='$aa'"));
                    if (empty($inv)){ alert('No pudimos encontrar la información de la oferta seleccionada, por favor reinicia la página y vuelve a completar la solicitud.\n\nSi el problema persiste, por favor contáctanos para ingresar manualmente el anuncio.'); }
                    if ($inv['estado_pub'] != 1){ alert('La oferta seleccionada parece estar inactiva.\nNo podemos activar un anuncio relacionado a algo inactivo :(\nSi conoces la razón de esto (por ejemplo stock agotado), debes solucionarlo y/o esperar para promocionarlo, de lo contrario, contáctanos para revisar qué sucede.'); }

                //almacenar el monto mínimo para hacer la verificación en el siguiente punto
                    $pagoMinimo=$cuotaMinima[$what][$position];


            } elseif ($_POST['ad_what'] == 2){ //servicio
                $what=2;

                //verificar que haya element id
                    if (empty($_POST['ad_element_id']) OR !is_numeric(decode($_POST['ad_element_id']))){ exit($retryMSG); }
                    $element_id=mysqli_real_escape_string($adsBD, htmlspecialchars(decode($_POST['ad_element_id'])));
                    
                //verificar que ese element id exista y sea visible
                    $sinfo=serviceInfo($element_id, 2); //ignorando el "tipo" (en la tab cats)
                    if (empty($sinfo)){ alert('No pudimos validar la información del servicio, por favor reinicia la página y vuelve a completar la solicitud.\n\nSi el problema persiste, por favor contáctanos para ingresar manualmente el anuncio.'); }
                    if ($sinfo['estado'] != 1){ alert('El servicio seleccionado parece no estar activo y/o en circulación...\n\nNo podemos activar un anuncio relacionado a algo inactivo :(\nSi conoces la razón de esto, debes esperar a que se activen los cambios para promocionarlo, de lo contrario, contáctanos para revisar qué sucede.'); }

                //verificar que haya stock id
                    if (empty($_POST['ad_stock_id']) OR !is_numeric(decode($_POST['ad_stock_id']))){ exit($retryMSG); }
                    $stock_id=mysqli_real_escape_string($adsBD, htmlspecialchars(decode($_POST['ad_stock_id'])));
                    
                //verificar que ese stock id exista, esté visible y corresponda a la cuenta
                    $offer=mysqli_fetch_assoc(mysqli_query($alienBD, "SELECT categoria FROM sv_plantillas WHERE t_id='$stock_id' AND seller_id='$aa'"));
                    if (empty($offer)){ alert('No pudimos encontrar la información de la oferta seleccionada, por favor reinicia la página y vuelve a completar la solicitud.\n\nSi el problema persiste, por favor contáctanos para ingresar manualmente el anuncio.'); }
                    if ($offer['categoria'] != $element_id){ alert('La oferta seleccionada parece ser incoherente al servicio seleccionado...\n\nPor favor reinicia la página y vuelve a completar la solicitud.\nSi el problema persiste, por favor contáctanos para ingresar manualmente el anuncio.'); }

                //almacenar el monto mínimo para hacer la verificación en el siguiente punto
                    $pagoMinimo=$cuotaMinima[$what][$position];


            } elseif ($_POST['ad_what'] == 3){ //trabajo
                $what=3; //print_r($_POST);

                //verificar que haya element id
                    if (empty($_POST['ad_element_id']) OR !is_numeric(decode($_POST['ad_element_id']))){ exit($retryMSG); }
                    $element_id=mysqli_real_escape_string($adsBD, htmlspecialchars(decode($_POST['ad_element_id'])));
                    
                //verificar que ese element id exista, esté visible y corresponda a la cuenta
                    $w=mysqli_fetch_assoc(mysqli_query($alienBD, "SELECT estado, empleador FROM trabajos WHERE tid='$element_id'")); //estado 1
                    if (empty($w)){ alert('No pudimos encontrar el puesto de trabajo seleccionado, por favor reinicia la página y vuelve a completar la solicitud.\n\nSi el problema persiste, por favor contáctanos para ingresar manualmente el anuncio.'); }
                    if ($w['estado'] != 1){ alert('El puesto laboral seleccionado parece no estar activo y/o en circulación...\n\nNo podemos activar un anuncio relacionado a algo inactivo :(\nSi conoces la razón de esto, debes activar la oferta y/o esperar para promocionarlo, de lo contrario, contáctanos para ayudarte.'); }
                    if ($w['empleador'] != $aa){ alert('La publicación laboral parece haber sido hecha por otra cuenta...\n\Revisa esto para continuar; si crees que se trata de un error, contáctanos para ayudarte y/o ingresar el anuncio manualmente.'); }

                //almacenar el monto mínimo para hacer la verificación en el siguiente punto
                    $pagoMinimo=$cuotaMinima[$what][$position];


            } elseif ($_POST['ad_what'] == 4){ //banner
                $what=4; $upFolder="banners"; //print_r($_FILES);

                //verificar que haya llegado la imagen
                    if (empty($_FILES['imagen'])){
                        alert('Hmm..., pareciera que no hubieses seleccionado una imagen...\nSeleccionala nuevamente.\n\nSi el problema persiste, por favor contáctanos.');
                    }

                    #VERIFICAR QUE CUMPLA CON LOS REQUISITOS
                        $bannerSizes=getimagesize($_FILES['imagen']['tmp_name'][0]);

                        //ancho
                            if ($bannerSizes[0] < 960) {
                                echo '<script> alert("El ancho del banner es menor a 960px, por lo que no cumple con este requisito. Rectifíca y vuelve a intentar."); </script>'; $nc=true;
                            }

                            if ($bannerSizes[0] > 1920) {
                                echo '<script> alert("El ancho del banner es mayor a 1920px, excediendo el límite, por lo que no cumple con este requisito. Rectifíca y vuelve a intentar."); </script>'; $nc=true;
                            }

                        //alto
                            if ($bannerSizes[1] < 120) {
                                echo '<script> alert("El alto del banner es menor a 120px, por lo que no cumple con este requisito. Rectifíca y vuelve a intentar."); </script>'; $nc=true;
                            }

                            if ($bannerSizes[1] > 300) {
                                echo '<script> alert("El alto del banner es mayor a 300px, excediendo el límite, por lo que no cumple con este requisito. Rectifíca y vuelve a intentar."); </script>'; $nc=true;
                            }

                        //formato
                            $formato=explode(".", $_FILES['imagen']['name'][0]);
                            $formato=end($formato); //para que no alaraquée el php de que deberían pasarle solo variables
                            $formato=mb_strtolower($formato);
                            if (!($formato == "jpg" OR $formato == "png" OR $formato == "gif")) {
                                echo '<script> alert("La extensión del archivo no cumple con los requisitos, debe ser jpg, png o gif (se admiten gifs animados)."); </script>'; $nc=true;
                            }

                    #SUBIR LA IMAGEN
                        $res = upload($_FILES['imagen'], null, null, $upFolder, null, null);
                        if (!empty($res)){
                            foreach ($res as $new_img => $upload_status) {
                                if ($upload_status != false){
                                    $uploadedName=$new_img; break;
                                }
                            }
                        }
                        if (empty(@$uploadedName)){
                            alert('Lo sentimos, ha ocurrido un error al subir la imagen.\nIntenta nuevamente, también puedes intentar reiniciar la página\n\nSi el problema persiste, contáctanos para ingresar el anuncio manualmente.');
                        }

                        $frase2promo=$uploadedName; $imageChecking=true;

                //almacenar el monto mínimo para hacer la verificación en el siguiente punto
                    $pagoMinimo=$cuotaMinima[$what][$position];


            } elseif ($_POST['ad_what'] == 5){ //publicacion
                $what=5;

                //verificar que haya element id
                    if (empty($_POST['ad_element_id']) OR !is_numeric(decode($_POST['ad_element_id']))){ exit($retryMSG); }
                    $element_id=mysqli_real_escape_string($adsBD, htmlspecialchars(decode($_POST['ad_element_id'])));
                    
                //verificar que ese element id exista, esté visible y corresponda a la cuenta
                    $post=postInfo($element_id, 1);
                    if (empty($post)){ alert('Vaya, pareciera que la publicación no existe, o tal vez simplemente no la encontramos :(\n\nIntenta nuevamnete, si el problema persiste, por favor contáctanos para ingresar manualmente el anuncio.'); }
                    if ($post['estado'] != 1){ alert('La publicación parece estar inactiva, objetada, o tener algun bloqueo...\n\nNo podemos activar un anuncio relacionado a algo inactivo :(\nSi conoces la razón de esto, debes esperar a que se reactive para promocionarlo, de lo contrario, contáctanos para revisar qué sucede.'); }
                    if ($post['profile_id'] != $aa){ alert('Vaya, pareciese que la publicación fue hecha por otra cuenta...\n\nVerifica que eres el propietario de la publicación, si es así y sigues recibiendo este error, contáctanos para ingresar manualmente el anuncio.'); }

                //almacenar el monto mínimo para hacer la verificación en el siguiente punto
                    $pagoMinimo=$cuotaMinima[$what][$position];


            } elseif ($_POST['ad_what'] == 6){ //categoria
                $what=6; $upFolder="ads-images";

                //verificar que haya element id
                    if (empty($_POST['ad_element_id']) OR !is_numeric(decode($_POST['ad_element_id']))){ exit($retryMSG); }
                    $element_id=mysqli_real_escape_string($adsBD, htmlspecialchars(decode($_POST['ad_element_id'])));
                    
                //verificar que ese element id exista y sea visible
                    $sinfo=serviceInfo($element_id, 2); //ignorando el "tipo" (en la tab cats)
                    if (empty($sinfo)){ alert('No pudimos validar la información del agrupador, por favor reinicia la página y vuelve a completar la solicitud.\n\nSi el problema persiste, por favor contáctanos para ingresar manualmente el anuncio.'); }
                    if ($sinfo['estado'] != 1){ alert('El agrupador seleccionado parece no estar activo y/o en circulación...\n\nNo podemos activar un anuncio relacionado a algo inactivo :(\nSi conoces la razón de esto, debes esperar a que se activen los cambios para promocionarlo, de lo contrario, contáctanos para revisar qué sucede.'); }

                #SUBIR LA IMÁGEN SI APLICA
                    #VERIFICAR QUE SE CUMPLA EL FORMATO
                        $formato=explode(".", $_FILES['imagen']['name'][0]);
                        $formato=end($formato); //para que no alaraquée el php de que deberían pasarle solo variables
                        $formato=mb_strtolower($formato);
                        if (!($formato == "jpg" OR $formato == "png")) {
                            echo '<script> alert("La extensión del archivo no cumple con los requisitos, debe ser jpg o png."); </script>'; $nc=true;
                        }

                    #SUBIR LA IMAGEN
                        $res = upload($_FILES['imagen'], null, null, $upFolder, null, null);
                        if (!empty($res)){
                            foreach ($res as $new_img => $upload_status) {
                                if ($upload_status != false){
                                    $uploadedName=$new_img; break;
                                }
                            }
                        }
                        if (empty(@$uploadedName)){
                            alert('Lo sentimos, ha ocurrido un error al subir la imagen.\nIntenta nuevamente, también puedes intentar reiniciar la página\n\nSi el problema persiste, contáctanos para ingresar el anuncio manualmente.');
                        }

                        $frase2promo=$uploadedName; $imageChecking=true;

                //almacenar el monto mínimo para hacer la verificación en el siguiente punto
                    $pagoMinimo=$cuotaMinima[$what][$position];


            } elseif ($_POST['ad_what'] == 7){ //frase de inicio
                $what=7;

                if (empty($_POST['frase2promo'])){
                    alert('Que extraño, pareciera que no hubieses escrito la frase a promocionar...\n\nPara solucionarlo, por favor reinicia la página y vuelve a completar la solicitud, si el problema persiste, por favor contáctanos para ingresar el anuncio manualmente.');
                }
                $frase2promo=mysqli_real_escape_string($adsBD, $_POST['frase2promo']);

                //almacenar el monto mínimo para hacer la verificación en el siguiente punto
                    $pagoMinimo=$cuotaMinima[$what][$position];


            } elseif ($_POST['ad_what'] == 8){ //perfil
                $what=8; //print_r($_POST);

                //verificar que haya element id
                    if ($_POST['ad_element_id'] != 8){ exit($retryMSG); }
                    $element_id=$aa; //es el número de la cuenta que se va a promocionar (puede ser la actual o la que se accede con el bypass)

                //almacenar el monto mínimo para hacer la verificación en el siguiente punto
                    $pagoMinimo=$cuotaMinima[$what][$position];


            } elseif ($_POST['ad_what'] == 9){ //marca
                $what=9; //print_r($_POST);

                //verificar que haya element id
                    if (empty($_POST['ad_element_id']) OR !is_numeric(decode($_POST['ad_element_id']))){ exit($retryMSG); }
                    $element_id=mysqli_real_escape_string($adsBD, htmlspecialchars(decode($_POST['ad_element_id'])));
                    
                //verificar que ese element id exista, esté visible y corresponda a la cuenta
                    $w=mysqli_fetch_assoc(mysqli_query($alienBD, "SELECT estado, owner FROM pr_marcas WHERE marcid='$element_id'")); // AND owner='$a'
                    if (empty($w)){ alert('No pudimos encontrar la marca seleccionada, o bien, esta dejó de estar disponible; por favor reinicia la página y vuelve a completar la solicitud.\n\nSi el problema persiste, por favor contáctanos para ingresar manualmente el anuncio.'); }
                    if ($w['estado'] != 1){ alert('La marca seleccionada parece no estar activa y/o en circulación...\n\nNo podemos activar un anuncio relacionado a algo inactivo :(\nPara solucionarlo, contáctanos para revisar la razón del bloqueo.'); }
                    if ($w['owner'] != $aa){ alert('La marca parece ser de propiedad de otra cuenta...\n\Revisa esto para continuar; si crees que se trata de un error, contáctanos para ayudarte y/o ingresar el anuncio manualmente.'); }

                //almacenar el monto mínimo para hacer la verificación en el siguiente punto
                    $pagoMinimo=$cuotaMinima[$what][$position];


            } else{
                exit($retryMSG);
            }

        #Verificar correspondencia del monto mínimo y días, //sino corregir en base al monto ingresado (porque la persona espera pagar eso, se supone; alertar de todas formas que se hizo la correción), si el monto es menor al mínimo, en base a los días //mejor notificar al usuario que es incoherente para que lo arregle, así evitamos reclamos
            $amount=moneyFormat($_POST['ad_amount'], 0); $days=moneyFormat($_POST['ad_days'], 0);
            $presupuestoDiario=$amount / $days; $minimoBasadoenDias=$pagoMinimo * $days;
            if ($presupuestoDiario < $pagoMinimo){ exit('
                <script>
                    alert("Debes considerar un valor mínimo de '.number_format($pagoMinimo, 0, ',', '.').' por día.\n\nConsiderando que quieres que el anuncio esté en circulación por '.$days.' días, el monto mínimo sería de '.number_format($minimoBasadoenDias, 0, ',', '.').' en total.\n\nPor favor revisa esto para continuar (debes oprimir nuevamente el botón).");
                    document.getElementById("adAmount").value="'.number_format($minimoBasadoenDias, 0, ',', '.').'";
                </script>');
            }

            if ($days > 90){exit('
                <script>
                    alert("La extensión del anuncio no debe exceder los 90 días\n\nCorrejimos esto automáticamente, por favor revisa esto para poder continuar (debes oprimir nuevamente el botón).");
                    document.getElementById("adDays").value=90;
                </script>');
            }
            $total=mysqli_real_escape_string($adsBD, htmlspecialchars($amount));

    	#Almacenar los datos del anuncio y dejarlo en estado pendiente de pago
            $adsBD->autocommit(false); //dejarlo en temporal para confirmar el registro  después de haber creado el paylink
            mysqli_query($adsBD, "INSERT INTO ads (user, user_driver, estado, fecha_submit, what, element_id, stock_id, position, booking, amount, days, frase2promo) VALUES ('$a', '$aa', '0', '$fecha_actual', '$what', '$element_id', '$stock_id', '$position', '$booking', '$amount', '$days', '$frase2promo')");
            
            $adID=mysqli_insert_id($adsBD); //$total="17.000";

    	#Crear paylink (modificar el amount)
            $acc=encode($aa);
            $amount=moneyFormat($total, 0);

            $ch = curl_init("ip.paylink/new_rq_Abono.php");
            curl_setopt($ch, CURLOPT_POSTFIELDS, "tp=ad&od_ID=".$adID."&amount=".$amount."&acc=".encode($aa));
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
            curl_setopt($ch, CURLOPT_VERBOSE, 0);
            $result = curl_exec($ch);
            curl_close($ch);
            $url="/s?pl=$result";

            //Actualizar y sellar registro
                $themoney=array();
                $themoney[0]['pl']=decode($result);
                $themoney[0]['dt']=$fecha_actual;
                $themoney[0]['c']=0; //concepto=pago inicial (0)
                $themoney=mysqli_real_escape_string($adsBD, json_encode($themoney));
                mysqli_query($adsBD, "UPDATE ads SET themoney='$themoney' WHERE ad_id='$adID'");
                mysqli_commit($adsBD); $adsBD->autocommit(true);
                if (mysqli_error($adsBD) && isset($uploadFixer)){
                    //eliminar imagen (si aplica)
                    if (isset($imageChecking)){
                        deleteFile($fileName, null, $folder);
                    }
                }

    	#Dejar botón al usuario por si falla la redirección
            echo "<hr>
            <h3 style='/*font-family: Titillium-Bold;*/letter-spacing: .6px;'>Para completar la solicitud, procede el pago oprimiendo el siguiente botón:</h3>
            <center><a href='$url'  class='button secondary w-100p bg-pan-right bg-gradient-hor white-font thisIs-Animation' style='font-family: Titillium-Bold; font-size: 2em; border-radius: 3px;'>Ir a Pagar</a></center>";

    	#Redirigir con js
            echo '<script> window.location.href="'.$url.'"; </script>';
    } else{
        exit('<script> alert("Ha ocurrido un error. Cierra todas las ventanas y vuelve a iniciar sesión."); </script>');
    }
?>