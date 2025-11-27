<?php
$PrecTraje=3100;
if ( $PrecTraje >= 2500) {$PrecTraje= $PrecTraje - ($PrecTraje * 0.15);}
else { $PrecTraje= $PrecTraje - ($PrecTraje * 0.08);}
echo $PrecTraje;
?>