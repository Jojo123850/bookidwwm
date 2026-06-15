<!-- Affiche une seule fois "valeur:5" car la condition après est fausse -->

<?php
$i = 5;

do {
    echo "Valeur : $i <br>";
    $i++;
} while ($i <=3);
?>