<?php
$NumPer= 350;
if ( $NumPer < 200) {$PrecPlato=95;}
elseif ($NumPer < 300) {$PrecPlato=85;}
else {$PrecPlato=75;}
$PrecTotal= $PrecPlato * $NumPer; 
echo $PrecPlato;
?>