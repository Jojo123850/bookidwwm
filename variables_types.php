<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="CSS/essai.css">
</head>
<body>

<?php
$genre= "Femme <br>";
$nombre=2;
$poid= 50.5;
$actif= true;
echo $genre, $nombre, $poid, $actif;
?>


<div>
        <p>
            <?php 
            //Concaténation
            $nom= "Alice";
            $age= 22;
            echo "Bonjour " . $nom . ", tu as " . $age . "ans. " .  "❤️ <br>";
            ?>

        </p>
         <p class ="pp" >
            Des parcours de formations d’excellence en informatique aux frais de scolarité accessibles, <br> ouverts à tous les talents, sans conditions de ressources et de diplômes.
        </p>

        <?php
        echo "Comment allez vous aujourd'hui? <br>";
        ?>

        <?php
        //interpolation
        $nom= "Sarah";
        $ville= "Lyon";
        echo "Bonjour $nom, bienvenue à $ville!";
        ?>

</div>

    
</body>
</html>

