<?php
// 1️⃣ Definir el array de almacenes
$almacenes = [
    [12, 7, 20, 5, 16],
    [8, 14, 25, 10, 18],
    [15, 6, 22, 8, 12],
    [9, 20, 18, 12, 14]
];

// 2️⃣ Inicializar variable de control para la longitud
$mismadimension = true;
$dimension = count($almacenes[0]); // longitud de la primera sub-array

// 3️⃣ Comprobar que todas las sub-arrays tengan la misma longitud
foreach ($almacenes as $almacen) {
    if (count($almacen) != $dimension) {
        $mismadimension = false;
        break; // si una falla, no hace falta seguir comprobando
    }
}

// 4️⃣ Si todas las sub-arrays tienen la misma longitud, calculamos la suma de los pares
if ($mismadimension) {
    for ($i = 0; $i < count($almacenes); $i++) {
        $suma = 0; // reiniciar suma para cada almacén

        for ($j = 0; $j < count($almacenes[$i]); $j++) {
            if ($almacenes[$i][$j] % 2 == 0) { // comprobar si el número es par
                $suma += $almacenes[$i][$j];
            }
        }

        echo "La suma de pares del almacén " . ($i + 1) . " es: " . $suma . "<br>";
    }
} else {
    echo "Error: las sub-arrays no tienen la misma longitud.";
}
?>
