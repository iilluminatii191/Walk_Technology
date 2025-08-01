<?php $myRUT="10"; $myName="1"; //store1, backup 0. Colocar esto en un archivo aparte, cosa que sea fácil cambiar el código en cada servidor store
$reply=array(); $root=dirname($_SERVER['DOCUMENT_ROOT'], 1).'/ip.bdstore'.$myName.'/store/'; //$tabla="oink";
date_default_timezone_set("America/Santiago");

if (empty(@$_POST)){ $reply['e'][]="epa"; exit(json_encode($reply)); }
if (empty(@$_GET['robotnm'])){ $reply['e'][]="nk"; exit(json_encode($reply)); }
if ($_GET['robotnm'] != $myRUT){ $reply['e'][]="ik"; exit(json_encode($reply)); }

if (empty($_POST['usrId'])){ $reply['e'][]="eu"; exit(json_encode($reply)); }
$expectedDir=$root."oink/".$_POST['usrId'];

#DEFINIR ESTRUCTURA DE LA TABLA (COMO ES SOLO ESTA, Y PARA AHORRAR VIAJES DE LECTURA, DEJO AQUÍ MISMO LA ESTRUCTURA)
	$estructura=array();
	//$estructura['account']=0; este es el racimo, cada uva sigue la siguiente estructura
	$estructura['date']=0;
	$estructura['label']=1;
	$estructura['type']=2; //abono=2, cargo=1 o retención=0
	$estructura['amount']=3;
	$estructura['reference']=4; //Abono: paylink=0 | autorecarga=1 | 2=reintegro por cargo (anulación) por concepto de pago de paylink mediante ww | 3=reintegro de cargo de pedido anulado || Cargo: Pago de Pedido=0 | Retiro Manual=1 | Reembolso de Pedido=2 | Pago de Paylink=3 | Pago extra pedido=4 | Pago de anuncio=5
	$estructura['refId']=5;
	$estructura['comisionAmount']=6;
	$estructura['comisionId']=7;
	$estructura['details']=8; //json con más detalles
	$estructura['executed_by']=9;
	$estructura['estado']=10;
	$estructura['internal_msg']=11;

#FUNCIÓN SALDO
	function getSaldo(){
		global $expectedDir, $estructura, $_POST; $reply=array(); $lastSaldo=0;
		$periodoActual=date("Ym", strtotime(date("Y-m-d", time())));

		#DETERMINAR CUÁL FUE EL PERÍODO INMEDIATAMENTE ANTERIOR
			$periodosDisp=glob($expectedDir."/*");
			if (empty($periodosDisp)){ $reply['r']=0; return json_encode($reply); } //inmediatamente se deduce que el saldo es $0
			#VERIFICAR SI EL PERÍODO ACTUAL ESTÁ "DISPONIBLE"
				foreach ($periodosDisp as $periodoGross){
					$periodo=basename($periodoGross);
					if ($periodo == $periodoActual){
						$periodoActualEsta=true; break;
					}
				}

			#TRABAJAR CON EL PERÍODO ANTERIOR
				if (count($periodosDisp) > 1 OR (count($periodosDisp) == 1 && !isset($periodoActualEsta))){
					//SI LA CANTIDAD DE PERÍODOS ES MAYOR A 1, O BIEN, SI EL PERIODO QUE HAY ES ANTERIOR AL PERÍODO ACTUAL

					foreach ($periodosDisp as $periodoGross){
						$periodo=basename($periodoGross);
						$year=substr($periodo, 0, -2); $month=substr($periodo, -2);
						$yearsAvailable[$year]=$year; $monthsAvailable[$year][$month]=$month;
					}

					arsort($yearsAvailable); $recentYear=array_key_first($yearsAvailable);
					arsort($monthsAvailable[$recentYear]); $recentMonth=array_key_first($monthsAvailable[$recentYear]);

					$PERIODO_ANTERIOR=$recentYear.$recentMonth;


					#DETERMINAR EL ÚLTIMO DÍA QUE HUBO MOVIMIENTO EN ESE PERÍODO
						$diasDisp=glob($expectedDir."/$PERIODO_ANTERIOR/*.uva");
						if (empty($diasDisp)){ $e=array(); $e['e'][]="ddem"; $e['e'][]="ddem-pa".$PERIODO_ANTERIOR; return json_encode($e); } //Dias Disponibles Empty
						$diasDisp = array_combine($diasDisp, array_map("filemtime", $diasDisp));
						$diasDispDESC=$diasDisp; arsort($diasDispDESC);
						$diasDispASC=$diasDisp; asort($diasDispASC);
						$LAST_FILE_DIA_MOVS_PER_ANT=array_key_first($diasDisp); //primer key (descendente) del diasDisp

					#BUSCAR ÚLTIMO SALDO DIARIO DE ESE PERÍODO
						$diasSADisp=glob($expectedDir."/$PERIODO_ANTERIOR/*.usa"); //Último SAldo
						if (empty($diasSADisp)){ $e=array(); $e['e'][]="sd-rbf"; $e['e'][]="sd-rbf-v2-pa"; return json_encode($e); } //Saldo Diario - ReBuild Full
						$diasSADisp = array_combine($diasSADisp, array_map("filemtime", $diasDisp));
						$diasSADispDESC=$diasSADisp; arsort($diasSADispDESC);
						$diasSADispASC=$diasSADisp; asort($diasSADispASC);
						$LAST_FILE_SD_PER_ANT=array_key_first($diasSADispDESC); //primer key (descendente) del diasSADisp

						#OBTENCIÓN DEL ÚLTIMO SALDO (DATO QUE NOS INTERESA OBTENER) y VERIFICAR QUE EL ARCHIVO SEA VÁLIDO (VERIFICACIÓN DE FECHA)
							if (intval(str_replace(".usa", "", basename($LAST_FILE_SD_PER_ANT))) < intval(date("d", $diasDisp[$LAST_FILE_DIA_MOVS_PER_ANT])) ){
								//SI EL SALDO DIARIO < AL ÚLTIMO DÍA QUE HUBO MOVIMIENTO, CALCULAR DIARIAMENTE HASTA LLEGAR AL DÍA DEL ÚLTIMO MOVIMIENTO
								$xm=0; foreach ($diasDispASC as $movName => $movdateUNIX){ $xm++;
									#RECORRER DÍAS DE LOS MOVIMIENTOS
										#TRANSFORMAR EL TIEMPO UNIX A VALOR DÍA
											$esteDia=intval(date("d", $movdateUNIX));

										#SI ESTÁ LA VAR $CALCDAY Y ESTE MOVIMIENTO CORRESPONDE A OTRO DÍA, GUARDAR SALDO DIARIO Y BORRAR LA VAR
											if (isset($calcDay)){
												if ($calcDay < $esteDia){
													//VERIFICAR QUE NO EXISTA ESTE SD (NO DEBERÍA ESTAR), SI EXISTE ARROJAR ERROR
														if (file_exists($expectedDir."/$PERIODO_ANTERIOR/".$calcDay.".usa")){
															$e=array(); $e['e'][]="sde"; $e['e'][]="sde-pa".$calcDay; return json_encode($e);
														}

													//GUARDAR SD
														$newSD = fopen($expectedDir."/$PERIODO_ANTERIOR/".$calcDay.".usa", "w");
														fwrite($newSD, $calcDay."<--".$_POST['usrId'].date("dmYHis")."-->".$lastSaldo); //esta fc por cada línea
														fclose($newSD);

													//BORRAR CALC DAY Y CONTINUAR
														unset($calcDay); continue;
												} else{
													$e=array(); $e['e'][]="bord"; $e['e'][]="bord-pa"; return json_encode($e); //Bad Order (el órden por alguna razón está incorrecto/incoherente)
												}
											}

										#BUSCAR SALDO DIARIO DE ESTE DÍA
											$okDia=false;
											foreach ($diasSADispASC as $sdkey => $dateSD){
												$dia_SD=basename($sdkey);
												if (intval($dia_SD) == intval($esteDia)){
													$okDia=true; //$lastSaldo=1;
													$todayFILE=$sdkey; break;
												}
											}

											
											if ($okDia == true){ //SI EL DÍA TIENE SD, GUARDARLO TEMPORALMENTE
												#LEER ARCHIVO
												$todaySD_GROSS=file_get_contents($todayFILE); if (empty($todaySD_GROSS)){ continue; }
												$todaySD_GROSS=explode("<--".$_POST['usrId'].date("dmYHis", $dateSD)."-->", $todaySD_GROSS);
												if (intval($todaySD_GROSS[0]) != $esteDia){ //0 es el cotejador del día al que corresponde este saldo
													$e=array(); $e['e'][]="isd"; $e['e'][]="isd-pa".$esteDia; return json_encode($e); //Invalid Saldo Diario
												}

												#ARROJAR ÚLTIMO SALDO (EL QUE QUEDA PARA USAR ES EL ÚLTIMO DEL BUCLE, O EL ÚLTIMO CÁLCULO EN SU DEFECTO)
												$lastSaldo=$todaySD_GROSS[1];

											} else{ //SI NO TIENE SD, SUMATORIZAR/RESTAR EN BASE AL SD GUARDADO TEMPORALMENTE. DEJAR VAR INDICANDO DÍA QUE ESTAMOS CALCULANDO
												$calcDay=$esteDia;

												if ($xm == 1 && !isset($lastSaldo)){
													############################################
													### PUNTO/PROBLEMA CRÍTICO.
													### SE DEBE RECONSTRUIR SALDO DESDE 0.
													### ARROJAR ERROR.
															$e=array(); $e['e'][]="sd-rbf"; $e['e'][]="sd-rbf-pa"; return json_encode($e); //Saldo Diario - ReBuild Full
													### ESTE ES UN PUNTO CRÍTICO QUE PUEDE CONLLEVAR UN AGUJERO DE SEGURIDAD EN EL CASO DE QUE HUBIESE IMPLANTACIÓN Y/O ADULTERAMIENTO DE LOS ARCHIVOS (SALDO DIARIO Y/O MOVIMIENTOS) EN ESTE SERVIDOR.
													### LA RECONSTRUCCIÓN DEL SALDO DEBE SER EJECUTADA POR PERSONAL AUTORIZADO Y BAJO REVISIÓN DE TODOS Y CADA UNO DE LOS ARCHIVOS.
													############################################

														//#LISTAR NUEVAMENTE TODOS LOS PERÍODOS QUE HAY
														//#ORDENARLOS ASCENDENTEMENTE
															#RECORRER LOS MOVIMIENTOS DEL PERÍODO

														//EXISTE UNA POSIBILIDAD (QUE OJALÁ NO OCURRA), QUE EL PRIMER "DÍA" DE MOVIMIENTOS QUE HAYA NO TENGA SU SD, Y ANTES DE ESE NO HAY SD TAMPOCO... HABRÍA UN "VACÍO" QUE JUGARÍA EN CONTRA DEL CLIENTE
												}

												#LEER MOVIMIENTO Y MODIFICAR $LASTSALDO. CONTINUAR
													$movData=file_get_contents($movName); if (empty($movData)){ continue; }
													$uvaId=str_replace(".uva", "", basename($movName));

													#TRANSFORMAR DATOS (Recorrer EL registro)
														$tempReading=array();
														foreach ($estructura as $humanKey => $machineKey) {
															$thisDelimitador="<--".$_POST['usrId'].$uvaId.date("dmYHis", filemtime($movName)).$machineKey."-->"; //Hi (hora minuto)
															$delimitadorChecking="<--".$_POST['usrId'].$uvaId;

															#1. VERIFICAR QUE EL DELIMITADOR ESTÉ EN LA CADENA RESTANTE, SINO SALTAR
																if (!str_contains($movData, $thisDelimitador)){ continue; }

															#2. SI ESTÁ, EXPLOTAR Y EXTRAER DATO
																if (!isset($lenador)){ $lenador=$movData; } //leñador contiene lo restante de la cadena, según lo que va de la lectura
																$lenador=explode($thisDelimitador, $lenador);
																$tempReading[$humanKey]=$lenador[0]; //adjuntando respuesta
																if ($humanKey == "amount" && $lenador[0] <= 0){ unset($tempReading); continue; } //el monto debe ser mayor a 0
																$lenador=$lenador[1];
														}
														if (isset($lenador)){ unset($lenador); } else{ if (isset($tempReading)){ unset($tempReading); } continue; } //badReading

													#VERIFICAR QUE NO SE HAYA PASADO NINGUN DELIMITADOR
														foreach ($tempReading as $hkey => $valor){
															if (str_contains($valor, $delimitadorChecking)){ //si el valor que vamos a mandar de respuesta tiene parte del delimitador...
																unset($tempReading); //omitir esta respuesta, algo pasó
																continue;
															}
														}

													#OPERAR LAST SALDO (EL MOVIMIENTO PASÓ LOS FILTROS)
														if ($tempReading['type'] == 2){ //2=abono
															$lastSaldo += $tempReading['amount'];
														} else{ //cargo=1 o retención=0
															$lastSaldo -= $tempReading['amount'];
														}

													#CONTINUAR (SE TERMINÓ LA OPERACIÓN CON ESTE MOVIMIENTO)
														continue;
											}

										#SI ESTÁ LA VAR $CALCDAY, CERRAR EL SALDO DIARIO DE ESE DÍA Y CONCLUIR TRATAMIENTO DEL PERÍODO ANTERIOR
											if (isset($calcDay)){
												//VERIFICAR QUE NO EXISTA ESTE SD (NO DEBERÍA ESTAR), SI EXISTE ARROJAR ERROR
													if (file_exists($expectedDir."/$PERIODO_ANTERIOR/".$calcDay.".usa")){
														$e=array(); $e['e'][]="sde"; $e['e'][]="sde-pa".$calcDay; return json_encode($e);
													}

												//GUARDAR SD
													$newSD = fopen($expectedDir."/$PERIODO_ANTERIOR/".$calcDay.".usa", "w");
													fwrite($newSD, $calcDay."<--".$_POST['usrId'].date("dmYHis")."-->".$lastSaldo); //esta fc por cada línea
													fclose($newSD);
													//SELLAR ARCHIVO CHMOD SOLO LECTURA (??)

												//BORRAR CALC DAY Y CONTINUAR
													unset($calcDay); continue;
											}
								}

							} elseif (intval(str_replace(".usa", "", basename($LAST_FILE_SD_PER_ANT))) == intval(date("d", $diasDisp[$LAST_FILE_DIA_MOVS_PER_ANT])) ){
								//el último saldo fue este

								//LEER ARCHIVO
									$todaySD_GROSS=file_get_contents($LAST_FILE_SD_PER_ANT);
									if (empty($todaySD_GROSS)){ $e=array(); $e['e'][]="brSD"; $e['e'][]="brsd-pa".str_replace(".usa", "", basename($LAST_FILE_SD_PER_ANT)); return json_encode($e); } //Bad Reading Saldo Diario

									$todaySD_GROSS=explode("<--".$_POST['usrId'].date("dmYHis", filemtime($LAST_FILE_SD_PER_ANT))."-->", $todaySD_GROSS);
									if (intval($todaySD_GROSS[0]) != intval(date("d", filemtime($LAST_FILE_SD_PER_ANT)))){ //0 es el cotejador del día al que corresponde este saldo
										$e=array(); $e['e'][]="isd"; $e['e'][]="isd-equal-pa"; return json_encode($e); //Invalid Saldo Diario
									}

								#ARROJAR ÚLTIMO SALDO (EL QUE QUEDA PARA USAR ES EL ÚLTIMO DEL BUCLE, O EL ÚLTIMO CÁLCULO EN SU DEFECTO)
									$lastSaldo=$todaySD_GROSS[1];

							} else{
								//no debería haber saldo diario posterior al último movimiento de ese período...
								$e=array(); $e['e'][]="sdpum"; $e['e'][]="sdpum-pa";
								return json_encode($e); //Saldo Diario Posterior al Último Movimiento
							}

				}

		##########################################
		###        CÁLCULO DEL PERÍODO EN CURSO       ###
		### (MISMO PROCEDIMIENTO SI NO HUBO      ###
		### PERÍODO ANTERIOR: PRIMER MES CON    ###
		### MOVIMIENTOS)                                                  ###
		#########################################

			#DETERMINAR EL ÚLTIMO DÍA QUE HUBO MOVIMIENTOS
				#BUSCAR ÚLTIMO SALDO DIARIO
					#SI EL SALDO DIARIO NO CORRESPONDE AL ÚLTIMO DÍA QUE HUBO MOVIMIENTO, CALCULAR DIARIAMENTE HASTA LLEGAR A ESE DÍA
						#SELLAR ARCHIVO CHMOD SOLO LECTURA
					#OBTENCIÓN DEL ÚLTIMO SALDO (DATO QUE NOS INTERESA OBTENER)


			#DETERMINAR EL ÚLTIMO DÍA QUE HUBO MOVIMIENTOS
				$diasDisp=glob($expectedDir."/$periodoActual/*.uva");
				if (empty($diasDisp) && count($periodosDisp) == 1){ $reply['r']=0; return json_encode($reply); }
				elseif (empty($diasDisp) && count($periodosDisp) > 1){ $reply['r']=$lastSaldo; return json_encode($reply); }

				$diasDisp = array_combine($diasDisp, array_map("filemtime", $diasDisp));
				$diasDispDESC=$diasDisp; arsort($diasDispDESC);
				$diasDispASC=$diasDisp; asort($diasDispASC);
				$LAST_FILE_DIA_MOVS_PER_AcT=array_key_first($diasDisp); //primer key (descendente) del diasDisp

			#BUSCAR ÚLTIMO SALDO DIARIO
				$diasSADisp=glob($expectedDir."/$periodoActual/*.usa"); //Último SAldo
				if (empty($diasSADisp)){ //Crear los saldos diarios y devolver respuesta en base a esto. Usar $lastSaldo
					#RECORRER MOVIMIENTOS (ASC)
						foreach ($diasDispASC as $movName => $movdateUNIX){
							$esteDia=intval(date("d", $movdateUNIX));

							if (isset($calcDay) && $calcDay != $esteDia){
								if ($calcDay < $esteDia){
									//GUARDAR SD
										$newSD = fopen($expectedDir."/$periodoActual/".$calcDay.".usa", "w");
										fwrite($newSD, $calcDay."<--".$_POST['usrId'].date("dmYHis")."-->".$lastSaldo); //esta fc por cada línea
										fclose($newSD);

									//BORRAR CALC DAY Y CONTINUAR
										unset($calcDay); continue;
								} else{ $e=array(); $e['e'][]="bord"; return json_encode($e); }
							}

							$calcDay=$esteDia;
							#LEER MOVIMIENTO Y MODIFICAR $LASTSALDO. CONTINUAR
								$movData=file_get_contents($movName); if (empty($movData)){ continue; }
								$uvaId=str_replace(".uva", "", basename($movName));

								#TRANSFORMAR DATOS (Recorrer EL registro)
									$tempReading=array();
									foreach ($estructura as $humanKey => $machineKey) {
										$thisDelimitador="<--".$_POST['usrId'].$uvaId.date("dmYHis", filemtime($movName)).$machineKey."-->"; //Hi (hora minuto)
										$delimitadorChecking="<--".$_POST['usrId'].$uvaId;

										#1. VERIFICAR QUE EL DELIMITADOR ESTÉ EN LA CADENA RESTANTE, SINO SALTAR
											if (!str_contains($movData, $thisDelimitador)){ continue; }

										#2. SI ESTÁ, EXPLOTAR Y EXTRAER DATO
											if (!isset($lenador)){ $lenador=$movData; } //leñador contiene lo restante de la cadena, según lo que va de la lectura
											$lenador=explode($thisDelimitador, $lenador);
											$tempReading[$humanKey]=$lenador[0]; //adjuntando respuesta
											if ($humanKey == "amount" && $lenador[0] <= 0){ unset($tempReading); continue; } //el monto debe ser mayor a 0
											$lenador=$lenador[1];
									}
									if (isset($lenador)){ unset($lenador); } else{ if (isset($tempReading)){ unset($tempReading); } continue; } //badReading

								#VERIFICAR QUE NO SE HAYA PASADO NINGUN DELIMITADOR
									foreach ($tempReading as $hkey => $valor){
										if (str_contains($valor, $delimitadorChecking)){ //si el valor que vamos a mandar de respuesta tiene parte del delimitador...
											unset($tempReading); //omitir esta respuesta, algo pasó
											continue;
										}
									}

								#OPERAR LAST SALDO (EL MOVIMIENTO PASÓ LOS FILTROS)
									if ($tempReading['type'] == 2){ //2=abono
										$lastSaldo += intval($tempReading['amount']); //corregir el intval para otras divisas (por los decimales)
									} else{ //cargo=1 o retención=0
										$lastSaldo -= intval($tempReading['amount']);
									}

								#CONTINUAR (SE TERMINÓ LA OPERACIÓN CON ESTE MOVIMIENTO)
									continue;
						}

					$reply['r']=$lastSaldo; return json_encode($reply);
				}
				$diasSADisp = array_combine($diasSADisp, array_map("filemtime", $diasDisp));
				$diasSADispDESC=$diasSADisp; arsort($diasSADispDESC);
				$diasSADispASC=$diasSADisp; asort($diasSADispASC);
				$LAST_FILE_SD_PER_AcT=array_key_first($diasSADispDESC); //primer key (descendente) del diasSADisp

				#OBTENCIÓN DEL ÚLTIMO SALDO (DATO QUE NOS INTERESA OBTENER) y VERIFICAR QUE EL ARCHIVO SEA VÁLIDO (VERIFICACIÓN DE FECHA)
					if (intval(str_replace(".usa", "", basename($LAST_FILE_SD_PER_AcT))) < intval(date("d", $diasDisp[$LAST_FILE_DIA_MOVS_PER_AcT])) ){
						//SI EL SALDO DIARIO < AL ÚLTIMO DÍA QUE HUBO MOVIMIENTO, CALCULAR DIARIAMENTE HASTA LLEGAR AL DÍA DEL ÚLTIMO MOVIMIENTO
						$xm=0; foreach ($diasDispASC as $movName => $movdateUNIX){ $xm++;
							#RECORRER DÍAS DE LOS MOVIMIENTOS
								#TRANSFORMAR EL TIEMPO UNIX A VALOR DÍA
									$esteDia=intval(date("d", $movdateUNIX));

								#SI ESTÁ LA VAR $CALCDAY Y ESTE MOVIMIENTO CORRESPONDE A OTRO DÍA, GUARDAR SALDO DIARIO Y BORRAR LA VAR
									if (isset($calcDay) && $calcDay < $esteDia){
										//VERIFICAR QUE NO EXISTA ESTE SD (NO DEBERÍA ESTAR), SI EXISTE ARROJAR ERROR
											if (file_exists($expectedDir."/$periodoActual/".$calcDay.".usa")){
												$e=array(); $e['e'][]="sde"; $e['e'][]="sde-".$calcDay; return json_encode($e);
											}

										//GUARDAR SD
											$newSD = fopen($expectedDir."/$periodoActual/".$calcDay.".usa", "w");
											fwrite($newSD, $calcDay."<--".$_POST['usrId'].date("dmYHis")."-->".$lastSaldo); //esta fc por cada línea
											fclose($newSD);

										//BORRAR CALC DAY Y CONTINUAR
											unset($calcDay); continue;
									} else{
										$e=array(); $e['e'][]="bord"; return json_encode($e); //Bad Order (el órden por alguna razón está incorrecto/incoherente)
									}

								#BUSCAR SALDO DIARIO DE ESTE DÍA
									$okDia=false;
									foreach ($diasSADispASC as $sdkey => $dateSD){
										$dia_SD=basename($sdkey);
										if (intval($dia_SD) == intval($esteDia)){
											$okDia=true; //$lastSaldo=1;
											$todayFILE=$sdkey; break;
										}
									}

									
									if ($okDia == true){ //SI EL DÍA TIENE SD, GUARDARLO TEMPORALMENTE
										#LEER ARCHIVO
										$todaySD_GROSS=file_get_contents($todayFILE); if (empty($todaySD_GROSS)){ continue; }
										$todaySD_GROSS=explode("<--".$_POST['usrId'].date("dmYHis", $dateSD)."-->", $todaySD_GROSS);
										if (intval($todaySD_GROSS[0]) != $esteDia){ //0 es el cotejador del día al que corresponde este saldo
											$e=array(); $e['e'][]="isd"; $e['e'][]="isd-".$esteDia; return json_encode($e); //Invalid Saldo Diario
										}

										#ARROJAR ÚLTIMO SALDO (EL QUE QUEDA PARA USAR ES EL ÚLTIMO DEL BUCLE, O EL ÚLTIMO CÁLCULO EN SU DEFECTO)
										$lastSaldo=$todaySD_GROSS[1];

									} else{ //SI NO TIENE SD, SUMATORIZAR/RESTAR EN BASE AL SD GUARDADO TEMPORALMENTE. DEJAR VAR INDICANDO DÍA QUE ESTAMOS CALCULANDO
										$calcDay=$esteDia;

										if ($xm == 1 && !isset($lastSaldo)){
											############################################
											### PUNTO/PROBLEMA CRÍTICO.
											### SE DEBE RECONSTRUIR SALDO DESDE 0.
											### ARROJAR ERROR.
													$e=array(); $e['e'][]="sd-rbf"; return json_encode($e); //Saldo Diario - ReBuild Full
											### ESTE ES UN PUNTO CRÍTICO QUE PUEDE CONLLEVAR UN AGUJERO DE SEGURIDAD EN EL CASO DE QUE HUBIESE IMPLANTACIÓN Y/O ADULTERAMIENTO DE LOS ARCHIVOS (SALDO DIARIO Y/O MOVIMIENTOS) EN ESTE SERVIDOR.
											### LA RECONSTRUCCIÓN DEL SALDO DEBE SER EJECUTADA POR PERSONAL AUTORIZADO Y BAJO REVISIÓN DE TODOS Y CADA UNO DE LOS ARCHIVOS.
											############################################

												//#LISTAR NUEVAMENTE TODOS LOS PERÍODOS QUE HAY
												//#ORDENARLOS ASCENDENTEMENTE
													#RECORRER LOS MOVIMIENTOS DEL PERÍODO

												//EXISTE UNA POSIBILIDAD (QUE OJALÁ NO OCURRA), QUE EL PRIMER "DÍA" DE MOVIMIENTOS QUE HAYA NO TENGA SU SD, Y ANTES DE ESE NO HAY SD TAMPOCO... HABRÍA UN "VACÍO" QUE JUGARÍA EN CONTRA DEL CLIENTE
										}

										#LEER MOVIMIENTO Y MODIFICAR $LASTSALDO. CONTINUAR
											$movData=file_get_contents($movName); if (empty($movData)){ continue; }
											$uvaId=str_replace(".uva", "", basename($movName));

											#TRANSFORMAR DATOS (Recorrer EL registro)
												$tempReading=array();
												foreach ($estructura as $humanKey => $machineKey) {
													$thisDelimitador="<--".$_POST['usrId'].$uvaId.date("dmYHis", filemtime($movName)).$machineKey."-->"; //Hi (hora minuto)
													$delimitadorChecking="<--".$_POST['usrId'].$uvaId;

													#1. VERIFICAR QUE EL DELIMITADOR ESTÉ EN LA CADENA RESTANTE, SINO SALTAR
														if (!str_contains($movData, $thisDelimitador)){ continue; }

													#2. SI ESTÁ, EXPLOTAR Y EXTRAER DATO
														if (!isset($lenador)){ $lenador=$movData; } //leñador contiene lo restante de la cadena, según lo que va de la lectura
														$lenador=explode($thisDelimitador, $lenador);
														$tempReading[$humanKey]=$lenador[0]; //adjuntando respuesta
														if ($humanKey == "amount" && $lenador[0] <= 0){ unset($tempReading); continue; } //el monto debe ser mayor a 0
														$lenador=$lenador[1];
												}
												if (isset($lenador)){ unset($lenador); } else{ if (isset($tempReading[$humanKey])){ unset($tempReading); } continue; } //badReading

											#VERIFICAR QUE NO SE HAYA PASADO NINGUN DELIMITADOR
												foreach ($tempReading as $hkey => $valor){
													if (str_contains($valor, $delimitadorChecking)){ //si el valor que vamos a mandar de respuesta tiene parte del delimitador...
														unset($tempReading); //omitir esta respuesta, algo pasó
														continue;
													}
												}

											#OPERAR LAST SALDO (EL MOVIMIENTO PASÓ LOS FILTROS)
												if ($tempReading['type'] == 2){ //2=abono
													$lastSaldo += $tempReading['amount'];
												} else{ //cargo=1 o retención=0
													$lastSaldo -= $tempReading['amount'];
												}

											#CONTINUAR (SE TERMINÓ LA OPERACIÓN CON ESTE MOVIMIENTO)
												continue;
									}

								#SI ESTÁ LA VAR $CALCDAY, CERRAR EL SALDO DIARIO DE ESE DÍA Y CONCLUIR TRATAMIENTO DEL PERÍODO ANTERIOR
									if (isset($calcDay)){
										//VERIFICAR QUE NO EXISTA ESTE SD (NO DEBERÍA ESTAR), SI EXISTE ARROJAR ERROR
											if (file_exists($expectedDir."/$periodoActual/".$calcDay.".usa")){
												$e=array(); $e['e'][]="sde"; $e['e'][]="sde-".$calcDay; return json_encode($e);
											}

										//GUARDAR SD
											$newSD = fopen($expectedDir."/$periodoActual/".$calcDay.".usa", "w");
											fwrite($newSD, $calcDay."<--".$_POST['usrId'].date("dmYHis")."-->".$lastSaldo); //esta fc por cada línea
											fclose($newSD);
											//SELLAR ARCHIVO CHMOD SOLO LECTURA (??)

										//BORRAR CALC DAY Y CONTINUAR
											unset($calcDay); continue;
									}
						}

					} elseif (intval(str_replace(".usa", "", basename($LAST_FILE_SD_PER_AcT))) == intval(date("d", $diasDisp[$LAST_FILE_DIA_MOVS_PER_AcT])) ){
						//el último saldo fue este

						//LEER ARCHIVO
							$todaySD_GROSS=file_get_contents($LAST_FILE_SD_PER_AcT);
							if (empty($todaySD_GROSS)){ $e=array(); $e['e'][]="brSD"; $e['e'][]="brsd-".str_replace(".usa", "", basename($LAST_FILE_SD_PER_AcT)); return json_encode($e); } //Bad Reading Saldo Diario

							$todaySD_GROSS=explode("<--".$_POST['usrId'].date("dmYHis", filemtime($LAST_FILE_SD_PER_AcT))."-->", $todaySD_GROSS);
							if (intval($todaySD_GROSS[0]) != intval(date("d", filemtime($LAST_FILE_SD_PER_AcT)))){ //0 es el cotejador del día al que corresponde este saldo
								$e=array(); $e['e'][]="isd"; $e['e'][]="isd-equal"; return json_encode($e); //Invalid Saldo Diario
							}

						#ARROJAR ÚLTIMO SALDO (EL QUE QUEDA PARA USAR ES EL ÚLTIMO DEL BUCLE, O EL ÚLTIMO CÁLCULO EN SU DEFECTO)
							$lastSaldo=$todaySD_GROSS[1];

					} else{
						//no debería haber saldo diario posterior al último movimiento de ese período...
						$e=array(); $e['e'][]="sdpum";
						return json_encode($e); //Saldo Diario Posterior al Último Movimiento
					}


		#DEVOLVER SALDO
			$reply['r']=$lastSaldo;
			return json_encode($reply);
	}


if ($_POST['what'] == "getMovs"){

	if (!isset($_POST['periodoM'])){ $reply['e'][]="epm"; exit(json_encode($reply)); }
	if (!isset($_POST['periodoY'])){ $reply['e'][]="epy"; exit(json_encode($reply)); }
	$periodo=$_POST['periodoY'].$_POST['periodoM'];

	if (!file_exists($expectedDir)){
		$reply['e']="noExiste"; exit(json_encode($reply));
	} elseif (!file_exists($expectedDir."/$periodo")){
		$reply['r']=null; exit(json_encode($reply)); //no hay movimientos en el período seleccionado...
	} else{
		$reply['r']=null; $movs=glob($expectedDir."/$periodo/*.uva");
		$movs = array_combine($movs, array_map("filemtime", $movs));
		arsort($movs);

		foreach ($movs as $filename => $dateUNIX){ //Recorrer LOS registros
			if (empty($filename)){ continue; } //por alguna razón el glob trae 1 "archivo" fantasma (array con un punto sobrante)
			$movData=file_get_contents($filename); if (empty($movData)){ continue; }
			$uvaId=str_replace(".uva", "", basename($filename));

			#TRANSFORMAR DATOS (Recorrer EL registro)
				foreach ($estructura as $humanKey => $machineKey) {
					$thisDelimitador="<--".$_POST['usrId'].$uvaId.date("dmYHis", filemtime($filename)).$machineKey."-->"; //Hi (hora minuto)
					$delimitadorChecking="<--".$_POST['usrId'].$uvaId;

					#1. VERIFICAR QUE EL DELIMITADOR ESTÉ EN LA CADENA RESTANTE, SINO SALTAR
						if (!str_contains($movData, $thisDelimitador)){ continue; }

					#2. SI ESTÁ, EXPLOTAR Y EXTRAER DATO
						if (!isset($lenador)){ $lenador=$movData; } //leñador contiene lo restante de la cadena, según lo que va de la lectura
						$lenador=explode($thisDelimitador, $lenador);
						$reply['r'][$uvaId][$humanKey]=$lenador[0]; //adjuntando respuesta
						if ($humanKey == "amount" && $lenador[0] <= 0){ unset($reply['r'][$uvaId]); continue; }
						$lenador=$lenador[1];
				}
				if (isset($lenador)){ unset($lenador); } else{ $reply['e'][]="bR-".$uvaId; continue; } //badReading

			#VERIFICAR QUE NO SE HAYA PASADO NINGUN DELIMITADOR
				foreach ($reply['r'][$uvaId] as $hkey => $valor){
					if (str_contains($valor, $delimitadorChecking)){ //si el valor que vamos a mandar de respuesta tiene parte del delimitador...
						unset($reply['r'][$uvaId]); //omitir esta respuesta, algo pasó
						$reply['e'][]='rcd-'.$uvaId; //Respuesta Contiene Delimitador - 
						continue;
					}
				}

			##############################
		}

		exit(json_encode($reply)); //finalizar respondiendo con el json
	}

} elseif ($_POST['what'] == "getSaldo"){
	exit(getSaldo());

} elseif ($_POST['what'] == "newMov"){
	//global $estructura, $expectedDir, $_POST;
	if (empty(intval($_POST['execUSER'])) OR empty(intval($_POST['amount'])) OR empty(intval($_POST['type'])) OR empty(intval($_POST['ref'])) OR empty(intval($_POST['refId'])) OR empty($_POST['tarifas'])) {
		// code...
	}

	$amount=$_POST['amount']; $type=$_POST['type'];
	$dir=$expectedDir."/".date("Ym")."/";

	#OBTENER ID DEL ÚLTIMO MOVIMIENTO
		$uvas=glob($dir."*.uva"); $uvas = array_combine($uvas, array_map("filemtime", $uvas));
		arsort($uvas);

	#INDICAR EL ID QUE TENDRÁ ESTE MOVIMIENTO
		$NEW_UVA_ID=intval(str_replace(".uva", "", basename(array_key_first($uvas)))) + 1;

	#VERIFICAR QUE ESTE ID NO EXISTA (PUEDE LLEGAR A OCURRIR QUE SE ESCRIBAN MUUCHOS MOVIMIENTOS AL MISMO TIEMPO Y OCURRA ESTO)
		if (file_exists($dir.$NEW_UVA_ID)){ #VERIFICACIÓN INICIAL
			$NEW_UVA_ID+=1; //EXISTE, SUMAR 1 Y VERIFICAR QUE ESTE NO EXISTA

			if (file_exists($dir.$NEW_UVA_ID)) { #VERIFICACIÓN (INTENTO 1)
				$NEW_UVA_ID+=1; //EXISTE, SUMAR 1 OTRA VEZ (INTENTO 2). VERIFICAR

				if (file_exists($dir.$NEW_UVA_ID)) { #VERIFICACIÓN (INTENTO 2)
					$NEW_UVA_ID+=1; //EXISTE, SUMAR 1 OTRA VEZ (INTENTO 3). VERIFICAR POR ÚLTIMA VEZ

					if (file_exists($dir.$NEW_UVA_ID)) { #VERIFICACIÓN FINAL (INTENTO 3)
						$r=array(); $r['r']=false; exit(json_encode($r));
					}
				}
			}
		}

	#CREAR ARCHIVO CON EL ID Y "RESERVARLO"
		$rMov = fopen($dir.$NEW_UVA_ID.".uva", "w");
		fwrite($rMov, "pw"); //pending write
		if (fclose($rMov) == false){ $r=array(); $r['r']=false; exit(json_encode($r)); }



	#ESCRIBIR LOS DATOS  DEL MOVIMIENTO
		$mov = fopen($dir.$NEW_UVA_ID.".uva", "w");
		$internalMSG=$_POST['imsg']; $estado=true; /*por defecto el estado es "APROBADO", a no ser que se indique lo contrario*/

		## EJECUCIÓN PREVIA (DADO QUE EL SELLO DEL ARCHIVO DEBE TENER PRECISIÓN DE SEGUNDOS, ESTAS ACCIONES PUEDEN PROVOCAR QUE HAYA UN DESFASE Y SE INVALIDE EL MOVIMIENTO AUNQUE SEA APROBADO PER SE)

			### (CARGO) - VERIFICACIÓN DE SALDO ###
				if ($type == 1){ //si es cargo, se debe verificar que se cuenta con el saldo suficiente, de lo contrario, la transacción se rechaza (con estado rechazado)
					$saldo=getSaldo(); if (isset($saldo['e'])){ $reply['e'][]="inS"; exit(json_encode($reply)); } //invalid Saldo
					$saldo=$saldo['r'];

					#SI EL SALDO DISPONIBLE ES MENOR AL MONTO A DESCONTAR: RECHAZAR TRANSACCIÓN
					if ($saldo < $amount){
						$estado=false; /*rechazado*/ $internalMSG.="1,"; //1=fondos insuficientes
					}
				}
				///////////////////////////////////////
				//Si es abono o retención, no se requiere revisión de saldo (de ser necesario, en una retención la cuenta puede quedar incluso con saldo negativo).
				///////////////////////////////////////
			###################################

			### (ABONO) - DESCUENTO/TRASPASO DE COMISIÓN ###
				$comName=$_POST['usrId']."_".$NEW_UVA_ID."-c-".date("His"); //.silver
				if ($comision > 0){
					//crear movimiento en los servers "treasure" de la divisa actual
						#################
						########## CURL
						#################
						$resp=true;

					//si la respuesta de creación es afirmativa, continuar, de lo contrario, rechazar movimiento (se debe crear sí o sí el movimiento de la comisión)
						if ($resp == false){ $comName=null; $estado=false; $internalMSG.="2,"; /*error al crear movimiento de comisión*/ }
				}
			################################################

		## FIN DE LA EJECUCIÓN PREVIA ##

		$nowDate=date("dmYHis");
		foreach ($estructura as $humanKey => $internalKey) {
			if ($humanKey == "date"){
				$dato=date("d-m-Y H:i:s");

			} elseif ($humanKey == "label"){
				$dato=@$_POST['label'];

			} elseif ($humanKey == "type"){
				$dato=$type;

			} elseif ($humanKey == "amount"){
				$dato=$amount;

			} elseif ($humanKey == "reference"){ //Abono: paylink=0 || Cargo: Pago de Pedido=0 | Retiro Manual=1 | Reembolso de Pedido=2 | Pago de Paylink=3 | Pago extra pedido=4 | Pago de anuncio=5
				$dato=$reference=substr(@$_POST['reference'], 0, 1); //es 1 solo dígito...

			} elseif ($humanKey == "refId"){
				$dato=intval($_POST['referenceID']);

			} elseif ($humanKey == "comisionAmount"){
				$dato=$comision=intval(@$_POST['comAm']);

			} elseif ($humanKey == "comisionId"){
				$dato=@$comName;

			} elseif ($humanKey == "details"){
				$dato=null;

			} elseif ($humanKey == "executed_by"){
				$dato=$_POST['execUSER'];

			} elseif ($humanKey == "estado"){
				$dato=$estado;

			} elseif ($humanKey == "internal_msg"){
				$dato=@$internalMSG;

			} else{ $dato=null; }

			fwrite($mov, $dato."<--".$_POST['usrId'].$NEW_UVA_ID.$nowDate.$internalKey."-->");
		}
		
	#RESPONDER
		$r=array();
		if (fclose($mov) == true){
			if ($estado == true){ $r['r']=true; }
			else{ $r['r']=-1; }
		} else{ $r['r']=false; }

		exit(json_encode($r));

} elseif ($_POST['what'] == ""){
	// code...
}