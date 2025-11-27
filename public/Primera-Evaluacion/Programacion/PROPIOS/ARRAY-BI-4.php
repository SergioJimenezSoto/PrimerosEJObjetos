<?php
$tiendas=[[5,10,15,20],[10,15,20,25],[25,30,35,40],[40,45,50,55]];
$long=count($tiendas);
for ($i=0;$i<$long;$i++){
    $suma=0;
    for ($j=0;$j<count($tiendas[$i]);$j++){
        $suma+=$tiendas[$i][$j];
    }
    $media= $suma/count($tiendas[$i]);
   echo "La media de la tienda " . ($i + 1) . " es: " . $media . "<br>";

}
?>

