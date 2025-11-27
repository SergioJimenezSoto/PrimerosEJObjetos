<?php
error_reporting(E_ERROR | E_PARSE);

/* ------------------ Exercici 1 ------------------ */
function sumaValors ($numeros){
    echo "<br/><b>Exercici 1</b> SUMA DELS VALORS D'UN ARRAY";

    $suma = 0;
    $tamany = count($numeros);

    for ($i = 0; $i < $tamany; $i++){
        $suma += $numeros[$i];
    }

    var_dump($suma , $numeros);
}

/* ------------------ Exercici 2 ------------------ */
function queFaAquestaFuncio($valorEnterPositiu){
    echo("<BR/><b>Exercici 2 </b><BR/>");
    $comptador = 0;

    // compta quantes xifres té un número
    for($i = $valorEnterPositiu; $i > 0; $i = intdiv($i,10)){
        $comptador++;
    }

    echo "comptador val: ".$comptador;
    return $comptador;
}

/* ------------------ Exercici 3 ------------------ */
function factorial($limit){
    echo "<br/><b>Exercici 3</b> Modificació per a que mostre el literal<br/>";

    $factorial = 1;
    $literal = $limit."! = ";

    for ($i = $limit; $i >= 1; $i--) {
        $literal .= $i;
        if ($i > 1) $literal .= " x ";
        $factorial *= $i;
    }

    echo "El resultat de $literal és $factorial<br/>";
}

/* ------------------ Exercici 4 ------------------ */

function imprimeixFormulari($intents){
   echo ("<h3>Introdueix la combinació d'accés a la caixa forta</h3>");

   echo '<form action="examen.php" method="POST">';
   echo '<input type="text" name="digit1" size="1" maxlength="1">';
   echo '<input type="text" name="digit2" size="1" maxlength="1">';
   echo '<input type="text" name="digit3" size="1" maxlength="1">';
   echo '<input type="text" name="digit4" size="1" maxlength="1">';

   echo '<input type="hidden" name="intents" value="'.$intents.'">';
}

function footerFormulari (){
   echo '<br><input type="submit" name="submit">';
   echo '</form>';
}

function noFunciona(){
 echo("<BR/><b>Exercici 4 </b><BR/>");

  $combinacioDigit1 = 1; 
  $combinacioDigit2 = 2;
  $combinacioDigit3 = 3;
  $combinacioDigit4 = 4;

  if (!isset($_POST['submit'])) {
      $intents = 5;
      imprimeixFormulari($intents);
      footerFormulari();
      return;
  }

  // Inputs correctos
  $digit1 = $_POST['digit1'] ?? "";
  $digit2 = $_POST['digit2'] ?? "";
  $digit3 = $_POST['digit3'] ?? "";
  $digit4 = $_POST['digit4'] ?? "";

  $intents = $_POST['intents'] ?? 5;

  // Comprobación correcta
  $correcte = (
      $digit1 == $combinacioDigit1 &&
      $digit2 == $combinacioDigit2 &&
      $digit3 == $combinacioDigit3 &&
      $digit4 == $combinacioDigit4
  ) ? 1 : 0;

  // Lógica
  if ($correcte == 1){
      echo "<h4>Accés Permés</h4>";
      return;
  }

  if ($intents <= 1){
      echo "<h4>Accés Denegat</h4>";
      return;
  }

  // Todavía tiene intentos
  $intents--;

  imprimeixFormulari($intents);
  footerFormulari();

  echo "<h3>Queden $intents intents.</h3>";
}

/* ------------------ Exercici 5 ------------------ */

function exercici5($lletra){
    
   $mesos = ['Gener','Febrer','Març','Abril','Maig','Juny','Juliol','Agost','Setembre','Octubre','Novembre','Desembre'];

   $lletra = strtolower($lletra);
   $resultat = [];

   foreach($mesos as $mes){
        if (strtolower($mes[0]) === $lletra){
            $resultat[] = $mes;
        }
   }

   if (empty($resultat)){
        return "Cap mes comença per esta lletra.";
   }

   return $resultat;
}

/* ------------------ Execució ------------------ */

sumaValors([1,2,3,4]);
queFaAquestaFuncio(1220380);
factorial(5);
noFunciona();

?>
