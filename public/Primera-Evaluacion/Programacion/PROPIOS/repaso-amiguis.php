<?php
$numero=$_GET["numero"];
echo "Ejercicio 1 <br>";
if ($numero>0){
    echo "$numero es positivo";
} elseif ($numero < 0){
    echo "$numero es negativo";
} else {
    echo "el número es 0";
}

echo "<br> Ejercicio 2 <br>";
for ($numero2=1;$numero2<=20;$numero2++){
    if ($numero2 % 2 == 0){
        echo "$numero2 es par <br>";
    } else {
        echo "$numero2 es impar <br>";
    }
}
?>
