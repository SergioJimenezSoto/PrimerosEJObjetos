<?php

    $array1=[];
    $array2=[];
    $long1=rand(1,3);
    $long2=10;

    for ($i=0;$long1;$i++){
        $array1 [$i]=rand(1,10);
    }
    for ($i=0;$i<$long2;$i++){
        $array2[$i=rand [1,10]];
    }
    var_dump($array1);
    var_dump($array2);
    if ($long1==$long2){
        for ($i=0;$i<$long1;$i++){
            echo $array1[$i]*$array2[$i] . "<br>";
        }
    }else{
        echo "no tienen las mismas dimensiones"
    }