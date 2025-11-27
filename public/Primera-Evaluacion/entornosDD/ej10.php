<?php
//nou_Exercici(10);

// Filtra el array $posiblesFruites para que solo contenga frutas válidas
// ATENCIÓN: no cambies los arrays en sí

$possiblesFruites = ['manzana', 'libro', 'carne', 'platano', 'ciruela', 'tomate', 'coche'];
$fruitesValides = ['manzana', 'pera', 'platano', 'ciruela', 'tomate'];
// Cambia el código del bucle

for($i=0; $i <= count($possiblesFruites)+1; $i++) {
    if(!in_array($possiblesFruites[$i], $fruitesValides)) {
        unset($possiblesFruites[$i]);
    }
}
var_dump($possiblesFruites);//No modifiqueu aquesta línia
?>