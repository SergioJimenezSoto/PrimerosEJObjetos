<?php
error_reporting(E_ERROR | E_PARSE);

// Escriu ací el teu nom: Sergio Jimenez Soto


// Exercici 1: 
// Sabem que un nombre és divisible per altre quan el residu de la seua divisió entre eixe altre nombre és 0.
// Per què no funciona? Fes ús del debugger per a averiguar-ho i corregeix el codi.
/* RESPOSTA: [Escriu ací per què no funciona]

*/

/* SUMA DELS VALORS D'UN ARRAY */ 
//El resultat hauria de ser: 10. Per què no funiona?

function sumaValors ($numeros){
echo "<br/><b>Exercici 1</b> SUMA DELS VALORS D'UN ARRAY";

$suma=0;
$tamany = count($numeros);
for ($i=0;$i<$tamany;$i++){
    $suma+=$numeros[$i];
}
var_dump($suma , $numeros);
}


//Exercici 2:
//2.1 - Indiqueu què fa aquesta funció
//2.2 - Utilitza l'inspector de variables per a analitzar el valor 
//      de la variable $comptador i de la variable $i en la 3a iteració del bucle for. 
//      Fes alguna captura de pantalla que demostre l'ús de l'inspector de variables.
/* RESPOSTA: [Escriu ací què fa aquesta funció i els valors demanats]

// 2.1: Se inicia con un contador en valor 0, con el for se empieza con el número original,
// en cada vuelta se divide entre 10 intdiv() division entera, eso elimina la última cifra
del número. Cada vez que se elimina el contador++. Cuando $, llega a 0 el bucle termina y 
el contador contiene el número de cifras.


*/
function queFaAquestaFuncio($valorEnterPositiu){
    echo("<BR/><b>Exercici 2 </b><BR/>");
    $comptador = 0;
    for($i=$valorEnterPositiu;$i>0;$i=intdiv($i,10)){
        $comptador++;
    }
    echo "comptador val: ".$comptador;
    return $comptador;
}

/* 
FACTORIAL de n:  n! = n x (n-1) x (n-2) x ..... x 3 x 2 x 1
Volem que mostre un literal com el següent 5! = 5 x 4 x 3 x 2 x 1 = 120
*/

function factorial($limit){
echo "<br/><b>Exercici 3 Modificació per a que mostre el literal</b></br/>";
$factorial=1;
$literal=$limit."! = ";

for ($i=$limit; $i >= 1; $i--) {
        $literal .= $i;
        if ($i > 1) $literal .= " x ";
        $factorial *= $i;
    }
echo 'El resultat de '.$literal." és ".$factorial."<br/>";

//Este echo hauria de mostrar alguna cosa com "El resultat de 5! = 5x4x3x2x1 és 120"

}
//Exercici 4: Arregleu el codi per a que funcione correctament.

//Es tracta d'endevinar una combinació secreta de 4 dígits per obrir una caixa forta.
//Si els valor introduïts per l'usuari són correctes mostrarà Accéss Permés, sino
//mostrarà Accés Denegat.
//El problema és que sempre mostra accés permés

function imprimeixFormulari($intents){
   echo ("<h3>Introdueix la combinació d'accés a la caixa forta</h3>");
   // Imprimir Formulari
   echo '<form action="examen.php" method="POST">';
   echo '<input type="text" name="digit1" size="1" maxlength = "1" placeholder="-">';
   echo '<input type="text" name="digit2" size="1" maxlength = "1" placeholder="-">';
   echo '<input type="text" name="digit3" size="1" maxlength = "1" placeholder="-">';
   echo '<input type="text" name="digit4" size="1" maxlength = "1" placeholder="-">';
   
   // Hidden que conté els intents que li queden a l'usuari
   echo '<input type="hidden" name="intents" value="', $intents , '">';
   
   
}

function footerFormulari (){
    // Botó submit
   echo '<br><input type="submit" name="submit">';
   echo '</form>';
}


function noFunciona(){
 echo("<BR/><b>Exercici 4 </b><BR/>");
  // combinació a endevinar per l'usuari
  $combinacioDigit1 = 1; 
  $combinacioDigit2 = 2;
  $combinacioDigit3 = 3;
  $combinacioDigit4 = 4;
  
  // intents la primera vegada que entrem a la pàgina        
  if (!isset($_POST['submit'])) {
      $intents = 5;
      imprimeixFormulari($intents);
      footerFormulari();
  }

  /////////////
  // Obtenció dels valors introduits per l'usuari
  ////////////
  $digit1 = (isset($_POST['digit1']))? $_POST['digito1']:"";
  $digit2 = (isset($_POST['digit2']))? $_POST['digito2']:"";
  $digit3 = (isset($_POST['digit3']))? $_POST['digito3']:"";
  $digit4 = (isset($_POST['digit4']))? $_POST['digito4']:"";
  $correcte = (isset ($_POST['correcte']))? $_POST['correcte']:"";
  $intents = (isset ($_POST['intents']))? $_POST['intents']:"";
  
  
  // Comparació per a determinar si el numero introduït és correcte
  if ($digit1 === $combinacionDigito1 && $digit2 === $combinacionDigito2 && $digit3 === $combinacionDigito3 && $digit4 === $combinacionDigito4) {
      $correcte = 1;
  } else {
      $correcte = 0;
  }
  
  // Si ja hem enviat alguna combinació (hem polsat el botó submit) 
  if (isset($_POST['submit'])) {
      
      // Si ens queden intents i la combinació no és correcta
      if ($intents > 1 && $correcte === 0) {
      
          // Imprimeix altra vegada el Formulari
          imprimeixFormulari($intents);
          //Afegin si el camp correcte
          // Comprobem si el nombre introduit és el de la combinacio
          if ($digito1 === $combinacionDigito1 && $digito2 === $combinacionDigito2 && $digito3 === $combinacionDigito3 && $digito4 === $combinacionDigito4) {
              // Si ho és, guardem correcte=1 en un hidden
              echo '<input type="hidden" name="correcte" value="1">';
          } else {
              // Si no ho és guardem correcte=0 en un hidden
              echo '<input type="hidden" name="correcte" value="0">'; 
          }

          // Restem 1 intent
          $intents--;

          // Hidden amb el numero d' restants
          echo '<input type="hidden" value="', $intents, '" name="intents">';

          footerFormulari();
           //Informem dels intents que li queden a l'usuari
           echo '<h3>Queden ', $intents,' intents.</h3>';

      } else if ($intents === 1 && $correcte === 0) {
          // Si s'acaben els intents i no s'ha introduït la combinació correcta
          echo '<h4>Accés Denegat</h4>';
      } else if ($correcte === 1) {
          // En cas que el numero siga correcte
          echo '<h4>Accés Permés</h4>';
      }else {
        echo '<h4>Nombre d\'intents esgotats. La policia ja està en camí</h4>';
      }
  }
}
//Exercici 5.- Completa el codi per a que quan li passem una lletra a la funció exercici5, ens torne un
//llistat dels mesos que comencen per eixa lletra.
//Si cap més comença per eixa lletra, que ens ho indique.
//ATENCIÓ, la lletra que li passem pot estar en majúscules o minúscules, i el resultat ha de ser el mateix.
// exemple:   exercici5('a') -> tornarà: ['Abril', 'Agost']
function exercici5($lletra){
    
   $mesos = ['Gener','Febrer','Març','Abril','Maig','Juny','Juliol','Agost','Setembre','Octubre','Novembre','Desembre'];
   $dies_mesos = [31,28,31,30,31,30,31,31,30,31,30,31];
   // continueu vosaltres ací.
   
    
   $letra = strtolower($letra);
   $resultado = [];

   foreach($mesos as $mes){
        if (strtolower($mes[0]) === $letra){
            $resultado[] = $mes;
        }
   }

   if (empty($resultado)){
        return "Cada mes comienza por esta letra";
   }

   return $resultado;
}



   


//-----------------------
//Exercici 1. Podeu canviar el valor passat per paràmetre per fer les proves/traces que vulgueu.
sumaValors([1,2,3,4]);
//Exercici 2
queFaAquestaFuncio(1220380);
//Exercici 3
factorial(5);
//Exercici 4
noFunciona();

?>