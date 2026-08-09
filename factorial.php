<?php
$numFactorial = (int) readline("Ingrese el número al que quiere sacarle factorial: ");
$acumulador = 1;
for($i=1; $i<=$numFactorial; $i++){
    $acumulador *= $i;
}
echo "$acumulador";

?>

