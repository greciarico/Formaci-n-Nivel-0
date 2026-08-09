<?php
$lista = [10, 20, 40, 50, 19];
echo "La lista de números a buscar es: [10, 20, 40, 50, 19]\n";
$numBuscado = (int) readline("Ingrese un número entero que desea buscar en la lista: ");
$longitud = count($lista);

$encontrado = false;
for($i=0; $i<$longitud; $i++){
    if($numBuscado == $lista[$i]){
        $encontrado = true;
        $posicion = $i+1;
        break;
    }
}
if($encontrado){
    echo "El número $numBuscado fue encontrado en la posición $posicion";
}else{
    echo "El número $numBuscado no se encontró en la lista.";
}
?>