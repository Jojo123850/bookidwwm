<?php
if ($_SERVER["REQUEST_METHOD"] === "POST"){
    $nom = htmlspecialchars(trim($_POST["nom"]));
    $email = htmlspecialchars(trim($_POST["email"]));

    echo "Nom:  $nom <br>" ;
    echo "Email:  $email";
}
?>


