<?php
//nuevo_Ejercicio(6);
// === Ejercicio 6 Corregido ===

// Función que genera un nombre de héroe aleatorio
function nombreHeroeAleatorio() {
    $primerosNombres = ["capitán", "doctor", "iron", "Hank", "ant", "Wasp", "the", "Hawk", "Spider", "Black", "Carol"];
    $apellidos = ["America", "Strange", "man", "Pym", "girl", "hulk", "eye", "widow", "panther", "daredevil", "marvel"];
    
    // Elegimos al azar si será primer nombre o apellido
    $tipo = rand(0, 1); // 0 => primer nombre, 1 => apellido
    $nombre = ($tipo == 0 ? $primerosNombres : $apellidos)[rand(0, 10)];
    
    return $nombre;
}

// Función para combinar dos nombres (si alguno está vacío, se genera aleatorio)
function combinarNombres($str1 = "", $str2 = "") {
    if ($str1 == "") $str1 = nombreHeroeAleatorio();
    if ($str2 == "") $str2 = nombreHeroeAleatorio();
    
    return $str1 . " - " . $str2;
}

// Ejecutar la función y mostrar el resultado
$nombreCompleto = combinarNombres();
echo "El nombre es: " . $nombreCompleto;

?>

