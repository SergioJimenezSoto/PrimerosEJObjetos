<?php
$tiendas=[[20,30,40],[30,40,50],[60,70,80]];
$long=count($tiendas);
    for ($i=0;$i<$long;$i++){
        $suma=0;
        for ($j=0;$j< count($tiendas [$i]);$j++){
            $suma += $tiendas[$i][$j];
        }
        //esta parte //
        $media = $suma / count($tiendas[$i]);
        echo "La media de la tienda " . ($i + 1) . " es: " . $media . "<br>";
    }
?>