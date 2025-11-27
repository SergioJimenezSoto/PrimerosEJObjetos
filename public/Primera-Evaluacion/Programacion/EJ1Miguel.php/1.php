<?php
$alumnos = [
    "María" => [
        "nota1" => 8,
        "nota2" => 9
    ],
    "Jorge" => [
        "nota1" => 6,
        "nota2" => 8
    ],
    "Elena" => [
        "nota1" => 10,
        "nota2" => 9,
        "nota3" => 7
    ]
];

$media=[];


foreach ( $alumnos as $key=>$value){
    $acumulador=0;
    foreach ( $value as $key2 =>$resultados){
        $acumulador+=$resultados;
        }
        $media[]=$acumulador/count($value);
}
var_dump($media);
?>