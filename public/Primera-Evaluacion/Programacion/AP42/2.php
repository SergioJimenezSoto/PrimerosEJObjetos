<?php
$numeros = [[1,2,3,4],[5,6,7,8]];

// Contar las filas y columnas
$filas = count($numeros);
$columnas = count($numeros[0]);

for ($j = 0; $j < $columnas; $j++) {
    $suma = 0;
    for ($i = 0; $i < $filas; $i++) {
        $suma += $numeros[$i][$j]; // Ahora intercambio i y j
    }
    echo "Columna " . ($j + 1) . ": " . $suma . "<br>";
}
?>