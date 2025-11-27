<?php
$filas=$_GET["X"];
$columnas=$_GET["Y"];

$array=[]; //creamos una array vacia

for ($i=0;$i<$filas;$i++){ //primer bucle, da vuelta por la primera profundidad del array y va sumando
    for ($j=0;$j<$columnas;$j++){ // el segundo bucle recorre la segunda profundidad y va sumando uno en uno tambien
        $array[$i][$j]=rand(1,100); // esto define que los numeros seran aleatorios del 1 al 100 en ambas arrays
    echo $array [$i][$j];
    }
    echo"<br>";
}
