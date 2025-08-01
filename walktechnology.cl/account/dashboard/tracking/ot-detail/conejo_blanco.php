<?php
	$otEstados[-2]="Anulado"; $otEstIco[-2]="skull-crossbones";
	$otEstados[-1]="Entrega Rechazada por Destinatario"; $otEstIco[-1]="times";
	$otEstados[0]="Pendiente de Confirmación"; $otEstIco[0]="ellipsis-h";
	$otEstados[1]="Esperando Recolección"; $otEstIco[1]="truck-loading";
	$otEstados[2]="Aceptado"; $otEstIco[2]="truck-loading"; //este estado aparece cuando se recibe (ej. en alguna sucursal) en vez de retirarlo a domicilio
	$otEstados[2]="En Tránsito"; $otEstIco[2]="plane";
	$otEstados[3]="Completado"; $otEstIco[3]="check-circle";

	$otDetailedSt[0]="Pendiente de Confirmación"; $otDetailedStIco[0]="ellipsis-h";
	$otDetailedSt[1]="Recolección agendada"; $otDetailedStIco[1]="calendar-check";
	$otDetailedSt[2]="Recolectado / Recibido"; $otDetailedStIco[2]="truck-loading";
	$otDetailedSt[3]="Llegada a centro de tránsito"; $otDetailedStIco[3]="plane-arrival";
	$otDetailedSt[4]="Salida de centro de tránsito"; $otDetailedStIco[4]="plane-departure";
	$otDetailedSt[5]="En reparto"; $otDetailedStIco[5]="truck";
	$otDetailedSt[6]="Disponible para retiro"; $otDetailedStIco[6]="store-alt";
	$otDetailedSt[7]="Entregado"; $otDetailedStIco[7]="clipboard-check";
	$otDetailedSt[-2]="Rechazado por destinatario"; $otDetailedStIco[-2]="exclamation-triangle-white";
	$otDetailedSt[-1]="Excepción / Problema"; $otDetailedStIco[-1]="question";
	$otDetailedSt[-3]="Anulado"; $otDetailedStIco[-3]="skull-crossbones";
?>