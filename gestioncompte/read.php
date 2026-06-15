<?php

require "connexion.php";

$data= $db ->prepare("SELECT * FROM utilisateur");
$data->execute();
$results = $data-> fetchAll();
foreach($results as $result):?>

<article>
    <div>Nom: <?= $result["nom"]?></div>
    <span>Email:<?= $result["email"]?><span>
    <span>Mot de passe: <?= $result["pwd"]?><span>
    <!-- <a href="delete.php?id=<?= $result["id"]?>">Suppimer l'utilisateur</a>
     <a href="update.php?id=<?= $result["id"]?>">Modifier</a> <br> -->
</article>

<?php
endforeach;
?>