<?php
$Orden1=[[ 1, 5, 8, 5],[ 7, 3, 2, 4],[ 1, 6, 2, 4]];
$Orden2=[[],[],[]];

for ($i = 0; $i < count($Orden1); $i++) {
    for ($j = 0; $j < count($Orden1[$i]); $j++) {
        $Orden2[$j][$i] = $Orden1[$i][$j];
    }
}
var_dump($Orden2)
?>
