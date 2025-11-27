<?php
//Calcula la suma de todas las edades del grupo.

//Calcula la media de las edades.

//Muestra los resultados en pantalla.

$edades= [12,23,5,56,33];
$long=count($edades);
$SUMA=0;
for ($i=0;$i<$long;$i++){
    $SUMA+=$edades[$i];
}
$Media=$SUMA/$long;    
echo "La suma es: $SUMA<br>";
echo "La media es: $Media";
?>