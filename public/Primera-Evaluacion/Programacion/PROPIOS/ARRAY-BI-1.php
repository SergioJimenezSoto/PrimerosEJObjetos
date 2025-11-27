<?php
$tiendas=[[100,120,90],[80,60,70],[50,65,55],[120,130,11]];
$long=count($tiendas);

    for ($i=0;$i<$long;$i++){
        $suma=0;
        for ($j=0;$j<count ($tiendas[$i]);$j++){
            $suma += $tiendas[$i][$j];
    }
    $media = $suma / count($tiendas[$i]);

echo "La media de la tienda " . ($i + 1) . " es: " . $media . "<br>";
}