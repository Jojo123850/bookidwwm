// SYNTAXE
if (condition){
    
} else {

}

<!-- STRUCTURE ELSEIF -->
 <?php
 $note = 14;

 if ($note >= 16){
    echo "excellent"
 } elseif ($note >= 14){
    echo "Bien"
 } else {
    echo "peux mieux faire"
 }

 ?>

 <!-- OPERATEUR ET -->
  <?php
  if ($age >= 18 && $age < 65) {
    echo "Adulte";
  }
  ?>

  <!-- SWITCH -->
   <?php
   $jour = "mardi";

   switch ($jour){
    case "lundi":
        echo "Début de la semaine";
        break;
    case "mardi":
        echo "Deuxième jour de la semaine";
        break;
    default:
    echo "Jour inconnu"; 
   }
   ?>