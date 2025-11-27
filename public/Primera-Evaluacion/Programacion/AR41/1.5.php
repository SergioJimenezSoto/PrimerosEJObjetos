<?php

$anyos = ['2010'=>7.57, '2011'=>7.34, '2012'=>8.03, '2013'=>7.97];

$menor=100;
$anyoMenor=0;
$suma=0;

foreach ($anyos as $key=>$value){
    if ($value<$menor){
        $menor=$value;
        $anyoMenor=$key;

    }
}
echo "La peor marca es: $menor en $anyoMenor";
?>
