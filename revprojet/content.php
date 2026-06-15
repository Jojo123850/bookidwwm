<?php
// Récupère la valeur de page
$page = $_GET['page'] ?? 'accueil';

// gère les conditions multiples qui a dans la page,execute chaque code à chaque cas qui existe
switch ($page){
    case 'accueil':
        echo "<h2>Vous etes bien sur la page d'accueil</h2>";
        break;
    case 'contact':
        echo "<h2>Vous etes bien sur la page contact</h2>";
        break;
    default:
         echo "Page introuvable"; 
   }
?>

