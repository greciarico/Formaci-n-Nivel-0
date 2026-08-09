<?php

function factorial($numero){
    $acumulador = 1;
    for($i=1; $i<=$numero; $i++){
    $acumulador *= $i;
    }

    return $acumulador;
}

$numFactorial = (int) readline("Ingrese el factorial: ");
$resultado = factorial($numFactorial);
echo "$numFactorial! = $resultado";
?>
