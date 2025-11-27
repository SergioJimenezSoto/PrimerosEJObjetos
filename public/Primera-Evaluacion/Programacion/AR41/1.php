<?php
$anyos = ['2010'=>7.57, '2011'=>7.34, '2012'=>8.03, '2013'=>7.97];

$mayor=0;
$anyoMayor=0;
$suma=0;

foreach ($anyos as $key=>$value){
    if ($value>$mayor){
        $mayor=$value;
        $anyoMayor=$key;
    }
    $suma+=$value;
}
echo "La mejor marca es: $mayor en $anyoMayor y la media" . $suma/count($anyos);
?>
