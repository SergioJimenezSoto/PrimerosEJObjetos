<?php
$precios = [
    "Ratón"     => 15.99,
    "Teclado"   => 29.50,
    "Monitor"   => 189.90,
    "USB 32GB"  => 8.75
];

$media=[];
$acumulador=0;
$nomB="";
$valorB=10000;

foreach ( $precios as $key=>$coste){
    $acumulador += $coste;
    if ($coste<$valorB){
        $valorB=$coste;
        $nomB=$key;
    }
}
$media[]=$acumulador/count($precios);

echo "el producto" . $nomB . "es el mas barato y cuesta" . $valorB;
var_dump($media);



?>