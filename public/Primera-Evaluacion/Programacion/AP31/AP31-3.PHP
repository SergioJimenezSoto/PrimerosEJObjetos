<?php
$NumLapices= 1200;
if($NumLapices >= 1000) {$precio=0.85;
} else {$precio=0.90;}
$total=$NumLapices*$precio;
echo $total;
?>