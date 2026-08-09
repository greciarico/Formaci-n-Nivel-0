<?php
$palabra = strtolower(readline("Ingrese una palabra y se la devolveré invertida: "));
$longitudPalabra = strlen($palabra);
$palabraInvertida = "";

for($i=$longitudPalabra-1; $i>=0; $i--){
    $palabraInvertida .= $palabra[$i];
}
echo "La palabra invertida de $palabra es: $palabraInvertida";

$invertida= strrev($palabra);
echo "\nLa palabra invertida usando strrev es: $invertida";

?>