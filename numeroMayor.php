<?php
$cantNumAComparar = (int) readline("Ingrese la cantidad de números que quiere comparar: ");
for($i=0; $i<$cantNumAComparar; $i++ ){
    
    if($i==0){
        $numMayor = (int) readline("Ingrese el primer número a comparar: ");
    }
    else{ 
        $numNuevo = (int) readline("Ingrese el otro número a comparar: ");
        if ($numNuevo>$numMayor){
            $numMayor= $numNuevo;
        }
    }
}
echo "El número mayor es: $numMayor";
?>