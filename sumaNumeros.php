<?php 
$num = (int) readline("Ingresa la cantidad de números que quieres sumar: ");

$acumulador = 0;

for ($i=0; $i<$num; $i++){
    $numIngresado = (int) readline("Ingrese el número a sumar: ");
    $acumulador += $numIngresado;
}

echo "La suma total es: " .$acumulador;
?>