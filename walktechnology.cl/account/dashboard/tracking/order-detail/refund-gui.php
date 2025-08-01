<?php
if (isset($ref_gui)){
	function ref_gui(){
		return 'Para finalizar el reembolso debes elegir como quieres recibirlo:<br><br><div class="grid-x grid-padding-x"> <div class="large-6 medium-6 small-12 cell card marg-0"> <div class="lightdark-bg shadow white-font hept-bg-hover" style="margin: 0;padding-bottom: 1px;padding-top: 20px;opacity: .86;cursor: pointer;padding-left: 7px;padding-right: 7px;" onclick="confirmRefundWay(2)"><center> <img src="'.$assetsLink.'logo/logo.png" style="height: 77px;"> <span style="display: block; font-size: 1.5625rem !important;"><b>Walk Wallet</b></span> <p style="line-height: 28px;font-size: .86em;font-family: Titillium-Thin;">Reembolso inmediato en la billetera del comprador (el dinero se puede retirar a una cuenta bancaria).<br>Se descontará una pequeña comisión del 3,8%.</p></center></div></div><div class="large-6 medium-6 small-12 cell card marg-0"> <div class="lightdark-bg shadow white-font hept-bg-hover" style="margin: 0;padding-bottom: 1px;padding-top: 20px;opacity: .86;cursor: pointer;padding-left: 7px;padding-right: 7px;" onclick="confirmRefundWay(1)"><center> <img src="'.$assetsLink.'images/credit-card.svg" style="height: 77px;"> <span style="display: block; font-size: 1.5625rem !important;"><b>Medio de Pago Original</b></span> <p style="line-height: 27px;font-size: .86em;font-family: Titillium-Thin;">Recibe el reembolso entre 5 a 20 días hábiles sin descuentos asociados.</p></center></div></div></div><!--Te hemos enviado un correo electrónico con las instrucciones.--><br> De no indicar tu selección dentro de las siguientes 72 horas, el reembolso será efectuado al medio de pago original.<input type="hidden" name="crefundId" id="crefundId">';
	}
} elseif (isset($scripts)){ ?>
	function putRefundId(id){ document.getElementById("crefundId").value=id; }
	function refundOps(id){
	    putRefundId(id);
	    window.location.hash="#refund-options";
	}

	function confirmRefundWay(way){
		var refundId=document.getElementById("crefundId").value;

		document.getElementById("china").innerHTML='<input type="hidden" name="refundId" value="'+refundId+'"><input type="hidden" name="refundConform" value="'+way+'">';
		sameAjax("confirmRefundWay", "loading", "china", false);
	}<?php
}
?>