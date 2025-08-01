<?php
//$array = ['a' => 1, 'b' => 2, 'c' => 3];

//$firstKey = array_key_first($array);

//print_r($firstKey);

//$dato=$reference=substr("banana", 0, 1);
//echo $reference;
//$val=intval('0755');
$opciones = array(
    'options' => array(
        'default' => 0, // valor a retornar si el filtro falla
        // más opciones aquí
        'min_range' => 0
    ),
    'flags' => FILTER_FLAG_ALLOW_OCTAL,
); //FILTER_NULL_ON_FAILURE
//echo filter_var($val, FILTER_VALIDATE_INT, $opciones);

//echo floatval(1.94);

//echo password_hash("citricosMandarinasYFlores", PASSWORD_DEFAULT);
$digitos = 0; $numero=; do{
    $numero = floor($numero / 10);
    $digitos++;
} while ($numero > 0);
//echo $digitos;
//echo strlen(123454);