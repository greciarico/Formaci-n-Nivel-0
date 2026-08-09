<?php
$palabra = strtolower(readline("Ingresa una palabra y te diré si es palíndromo: "));
$cant = strlen($palabra);
$palabraInvertida = "";
for($i=$cant-1; $i>=0; $i--){
    $palabraInvertida .= $palabra[$i]; 
}
if($palabra==$palabraInvertida){
    echo "La palabra $palabra es palíndromo.";
} else{
    echo "La palabra no es palíndromo.";
}
?>