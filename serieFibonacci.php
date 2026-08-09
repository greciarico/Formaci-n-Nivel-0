<?php
$n = (int) readline("Ingrese la cantidad de veces que quiere sumar: ");
if($n == 1){
    $anterior = 0;
    echo "$anterior ";
} else {
    for($i=1; $i<$n; $i++){
    if($i==1){
        $anterior = 0;
        $actual = 1;
        echo "$anterior $actual ";
    } else{
        $siguiente = $anterior + $actual;
        echo "$siguiente ";
        $anterior = $actual;
        $actual = $siguiente;
    }
}

}



?>