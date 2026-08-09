<?php
echo "Bienvenido a su tabla de multiplicar!! \n";
$numAMultiplicar = (int) readline("Ingrese el número de la tabla que quiere multiplicar: ");
$limiteAMultiplicar = (int) readline("¿Hasta qué número desea múltiplicar (tenga en cuenta que la tabla de múltiplicar inicia en 0): ");

for($i=0; $i<=$limiteAMultiplicar; $i++){
    $resultado = $numAMultiplicar * $i;
    echo "$numAMultiplicar * $i = $resultado \n";
}
?>