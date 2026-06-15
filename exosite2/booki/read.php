<?php

require "connexion.php";


$data= $db ->prepare("SELECT * FROM booki");
$data->execute();

$results = $data-> fetchAll();

foreach($results as $result):?>

<article>
    <div>Nom de l'hebergement: <?= $result["title"]?></div><br>
    <span>Description: <?= $result["descr"]?><span> <br>
    <span>Note de l'hébergement: <?= $result["rating"]?><span> <br>
    <span>Image de l'hébergement: <?= $result["img"]?><span>

    <a href="delete.php?id=<?= $result["id"]?>">Suppimer l'hébergement</a>
     <a href="update.php?id=<?= $result["id"]?>">Modifier l'hébergement</a> <br>
</article>

<?php
endforeach;
?>