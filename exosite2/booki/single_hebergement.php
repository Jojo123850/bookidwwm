<?php 
include "header.php"; 
require "connexion.php";

$id = $_GET['id'] ?? 0;

$data = $db->prepare("SELECT * FROM booki WHERE id = :id");
$data->execute(['id' => $id]);
$results = $data->fetch();

if(!$results){
    echo "<p>Hébergement introuvable.</p>";
    include "footer.php";
    exit;
}
?>

<main>
<section id="detailvignettes">

<img src="<?= htmlspecialchars($results["img"]) ?>" 
     alt="<?= htmlspecialchars($results["title"]) ?>">

<h3><?= htmlspecialchars($results["title"]) ?></h3>

<p><?= htmlspecialchars($results["descr"]) ?></p>

<?php
if(isset($results["rating"])){
    echo '<div class="rating">';
    for($i = 1; $i <= 5; $i++){
        if($i <= $results["rating"]){
            echo '<i class="fa-solid fa-star"></i>';
        } else {
            echo '<i class="fa-solid fa-star empty"></i>';
        }
    }
    echo '</div>';    
}
?>
<?php if(isset($_SESSION["conn"]) && $_SESSION["conn"] === true) :?>
<br>

<a href="delete.php?id=<?= $results["id"] ?>">
    Supprimer l'hébergement
</a>

<br><br>

<a href="update.php?id=<?= $results["id"] ?>">
    Modifier l'hébergement
</a>
<?php endif; ?>

</section>
</main>

<?php include "footer.php"; ?>
