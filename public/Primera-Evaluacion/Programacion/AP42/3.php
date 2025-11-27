<?php
$num=[1,2,3,4,5,6,7,8,9,10];
$resultado=[[],[]];

    for ($i=0;$i<count($num);$i++){
        if ($num[$i]%2==0){
            $resultado[0][]=$i;
        } else $resultado [1][]=$i; // no entiendo porque se pone en el primer cuadrado y no en el segundo.
    }
    var_dump($resultado);
    ?>