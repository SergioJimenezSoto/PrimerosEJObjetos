<?php
    $numInicial=$_GET['numInicial'];
    while ($numInicial !=1){
        if($numInicial % 2 == 0){
            $numInicial=$numInicial/2;
        echo "$numInicial numero es par y se divide entre 2";
        }else{
            $numInicial=$numInicial*3+1;
        echo "$numInicial numero es impar se multiplica por 3 y se suma 1";
        }}
        
        
