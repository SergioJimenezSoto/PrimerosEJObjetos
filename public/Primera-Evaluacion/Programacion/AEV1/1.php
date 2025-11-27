<?php
    $paquetes=$_GET['paquetes'];
    $volumen=$_GET['alto']*$_GET['ancho']*$_GET['largo'];
    $peso=$_GET['peso'];
    $envio=$_GET['envio'];
    $seDesestima=0; //variable para desestimar el paquete por peso. Si es 0 no se desetima

    //VOLUMEN
    if ($volumen < 0.5){
        $precio=50;
    }else{
        if ($volumen < 1){
            $precio=75;
        }else{
            $precio=100;
        }
    }
    //echo "precio inicial: " . $precio . "<br>";

    //PESO
    if ($peso < 5){
        //$precio=$precio+0;
    }elseif ($peso<10){
        $precio=$precio*1.25;
    }elseif ($peso<15){
        $precio=$precio*1.50;
    }else{
        $seDesestima=1;
    }
    //echo "precio con peso: " . $precio . "<br>";

    //ENVÍO
    if ($envio=='peninsula'){
        //$precio=$precio+0;
    }elseif ($envio=='BalearesMar'){
        //$precio=$precio+0;
    }elseif ($envio=='BalearesAir'){
        $precio=$precio*1.10;
    }elseif ($envio=='Canarias'){
        $precio=$precio*1.10;
    }
      //echo "precio con envío: " . $precio . "<br>";

    //SE DESESTIMA O NO
    if ($seDesestima == 1){
        echo "NO SE PUEDE ENVIAR, PESA DEMASIADO";
    }else{
        echo "precio TOTAL: " . $precio . "<br>";

    }
