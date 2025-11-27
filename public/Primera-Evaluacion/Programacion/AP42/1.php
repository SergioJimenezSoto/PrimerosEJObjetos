<?php
$numeros = [[1,2,3,4],[5,6,7,8]];

$longA = count($numeros); // Número de filas

for ($i = 0; $i < $longA; $i++) {
    $suma = 0;
    for ($j = 0; $j < count($numeros[$i]); $j++) {
        $suma += $numeros[$i][$j]; // Suma los valores de cada fila
    }
    echo "Fila " . ($i + 1) . ": " . $suma . "<br>";
}
?>
        
