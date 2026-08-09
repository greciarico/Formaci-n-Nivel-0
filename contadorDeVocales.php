<?php
$palabra = strtolower(readline("Ingrese una palabra y le diré cuántas vocales tiene: "));
$cantLetras = strlen($palabra);
$contadorDeVocales = 0;
for($i=0; $i<$cantLetras; $i++){
    $esVocal =strpos("aeiou", $palabra[$i]);
    if($esVocal !== false){
        $contadorDeVocales++;
    }
}
echo "La plabra $palabra tiene $contadorDeVocales vocales";

?>