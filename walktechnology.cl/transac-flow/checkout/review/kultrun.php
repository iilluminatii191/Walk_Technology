<?php
foreach ($carro as $sellerId => $data){
    #REORGANIZACIÓN DE LA INFORMACIÓN
        foreach ($data as $shipWay => $infinf){
            foreach ($infinf as $shipId => $infer){
                foreach ($infer as $origenAdrId => $infur){
                    foreach ($infur as $destAdrId => $inf){
                        foreach ($inf[1] as $x => $cont){
                            if ($cont['cartKey'] == $cartKey){
                                $reqCont[$sellerId][$rqType][$itemKey]=array();
                                $reqCont[$sellerId][$rqType][$itemKey]['cart']=$cartKey;
                                $reqCont[$sellerId][$rqType][$itemKey]['inf0']=@$inf[0];
                                $reqCont[$sellerId][$rqType][$itemKey]['cont']=$cont;
                                $reqCont[$sellerId][$rqType][$itemKey]['tempMsg']=@$cart[$cartKey]['notes'];
                                unset($cart[$cartKey]['notes']);
                                $reqCont[$sellerId][$rqType][$itemKey]['cartOriginal']=@$cart[$cartKey];
                            }
                        }
                    }
                }
            }
        }
}