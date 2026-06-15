<?php
if ($_SERVER["REQUEST_METHOD"] === "POST"){
// Cette fonction convertit les caractères spéciaux en entités HTML inoffensives et supprime supprime les espaces inutiles
    $nom = htmlspecialchars(trim($_POST["nom"]));
    $email = htmlspecialchars(trim($_POST["email"]));

    // affiche le nom et email de la personne
    echo "Nom:  $nom <br>" ;
    echo "Email:  $email";
}
?>