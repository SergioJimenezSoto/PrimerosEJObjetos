<?php
// Función que convierte número a romano, lo que estamos haciendo es meter
//un array asociativo creado por nosotros, dentro de la funcion.
function numRomano($numero) {
    $romanos = [
        1 => "I",
        2 => "II",
        3 => "III",
        4 => "IV",
        5 => "V",
        6 => "VI",
        7 => "VII",
        8 => "VIII",
        9 => "IX",
        10 => "X"
    ];

    return $romanos[$numero];
}

// Leer el número que viene por GET
if(isset($_GET['numero'])) {
    $numero = $_GET['numero'];

    // Mostrar el resultado
    echo "El número romano de $numero es: " . numRomano($numero);
} else {
    echo "Por favor, pasa un número entre 1 y 10 en la URL.";
}
?>
