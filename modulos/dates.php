<?php
    $days[0]="Todos los días"; $days[1]="Lunes"; $days[2]="Martes";
    $days[3]="Miércoles"; $days[4]="Jueves"; $days[5]="Viernes";
    $days[6]="Sábado"; $days[7]="Domingo";

	function listSelectedDate($pos, $date_en_bruto){
		$date = explode("-", $date_en_bruto);

		$pos_now = 0;
		foreach ($date as $posit => $b) {
			$pos_now += 1;

			#Pos 3=Día | 2=Mes | 1=Año
			if ($pos == $pos_now) {
				 $fecha_susodicha = $b;
			}
		}

		$result = "";
		if ($pos == 3){
			$d = "";
			$dias[1] = $d; $dias[2] = $d;  $dias[3] = $d;  $dias[4] = $d;  $dias[5] = $d;  $dias[6] = $d;  $dias[7] = $d;  $dias[8] = $d;  $dias[9] = $d;  $dias[10] = $d;  $dias[11] = $d;  $dias[12] = $d;  $dias[13] = $d;  $dias[14] = $d;  $dias[15] = $d;  $dias[16] = $d;  $dias[17] = $d;  $dias[18] = $d;  $dias[19] = $d;  $dias[20] = $d;  $dias[21] = $d;  $dias[22] = $d;  $dias[23] = $d;  $dias[24] = $d;  $dias[25] = $d;  $dias[26] = $d;  $dias[27] = $d;  $dias[28] = $d;  $dias[29] = $d;  $dias[30] = $d;  $dias[31] = $d;

			$result .= '<select name="birthDia" style="border-radius: 4px;"><option value="null">Día</option>';
			foreach ($dias as $key => $abab) {
				if (isset($fecha_susodicha) && $fecha_susodicha == $key){
					$result.='<option selected>'.$key.'</option>';
				} else{ $result.='<option>'.$key.'</option>'; }
			}
			$result .= '</select>';
		} elseif ($pos == 2) {
			$meses[1] = "Enero"; $meses[2] = "Febrero"; $meses[3] = "Marzo"; $meses[4] = "Abril"; $meses[5] = "Mayo"; $meses[6] = "Junio"; $meses[7] = "Julio"; $meses[8] = "Agosto"; $meses[9] = "Septiembre"; $meses[10] = "Octubre"; $meses[11] = "Noviembre"; $meses[12] = "Diciembre"; 

			$result .= '<select name="birthMes" style="border-radius: 4px;"><option value="null">Mes</option>';
			foreach ($meses as $key => $name) {
				if (isset($fecha_susodicha) && $fecha_susodicha == $key){
					$result.='<option value="'.$key.'" selected>'.$name.'</option>';
				} else{ $result.='<option value="'.$key.'">'.$name.'</option>'; }
			}
			$result .= '</select>';
		} elseif ($pos == 1) {
			if ($fecha_susodicha == "0000") {
				$result = "";
			} else{
				$result = $fecha_susodicha;
			}
		}

		return $result;
	}

?>