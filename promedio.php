<?php
$cantNotas = (int) readline("Ingrese la cantidad de notas a calcular: ");

$acumulador = 0;

for($i=0; $i<$cantNotas; $i++){
    $nota = (int) readline("Ingresar la nota: ");
    $acumulador += $nota;
}
$promedio = ($acumulador)/$cantNotas;
echo "El promedio de las $cantNotas notas es de: " . $promedio;
?>