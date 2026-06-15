<?php
session_start();

if(!isset($_SESSION['nom'])){
    header("Location: index.php");
    exit();
}

?>


<?php
require "connexion.php";

$id = $_GET['id'] ?? 0;
$message = "";



$requete = $db->prepare("SELECT img, title, descr, rating FROM booki WHERE id = :id");
$requete->execute(['id' => $id]);
$booki = $requete->fetch();

if(!$booki){
    die("Hébergement introuvable.");
}


if($_SERVER["REQUEST_METHOD"] === "POST"){

    // Vérification champs texte
    if(empty($_POST['title']) || empty($_POST['descr']) || empty($_POST['rating'])){
        $message = "<p style='color:red'>Tous les champs doivent être remplis.</p>";
    } else {

        $title = trim($_POST['title']);
        $descr = trim($_POST['descr']);
        $rating = (int) $_POST['rating'];

        if(!in_array($rating, [0,1,2,3,4,5])){
            $message = "<p style='color:red'>La note doit être entre 0 et 5.</p>";
        } else {

            //  garde l'ancienne image par défaut
            $img = $booki['img'];

            // Si une nouvelle image est envoyée
            if(isset($_FILES['img']) && $_FILES['img']['error'] === UPLOAD_ERR_OK){

                $info = getimagesize($_FILES['img']['tmp_name']);

                if($info && in_array($info['mime'], ['image/jpeg','image/png','image/webp'])){

                    $extension = pathinfo($_FILES['img']['name'], PATHINFO_EXTENSION);
                    $name_file = uniqid() . '.' . $extension;

                    if(move_uploaded_file($_FILES['img']['tmp_name'], 'img/' . $name_file)){
                        $img = 'img/' . $name_file;
                    } else {
                        $message = "<p style='color:red'>Erreur lors de l'upload de l'image.</p>";
                    }

                } else {
                    $message = "<p style='color:red'>Format autorisé : jpeg, png, webp.</p>";
                }
            }

            // Si aucune erreur , on fait un UPDATE
            if(empty($message)){
                try {

                    $requete = "UPDATE booki 
                                SET img = :img,
                                    title = :title,
                                    descr = :descr,
                                    rating = :rating
                                WHERE id = :id";

                    $data = $db->prepare($requete);
                    $data->execute([
                        'img' => $img,
                        'title' => $title,
                        'descr' => $descr,
                        'rating' => $rating,
                        'id' => $id
                    ]);

                    $message = "<p style='color:green'>Hébergement modifié avec succès !</p>";

                    // Mise à jour des données affichées
                    $booki['img'] = $img;
                    $booki['title'] = $title;
                    $booki['descr'] = $descr;
                    $booki['rating'] = $rating;

                } catch(PDOException $e){
                    $message = "<p style='color:red'>Erreur : ".$e->getMessage()."</p>";
                }
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Modification Hébergement</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Modifier un hébergement</h1>

<?= $message ?>

<form action="#" method="post" enctype="multipart/form-data">

    <label>Image actuelle :</label><br>
    <img src="<?= $booki['img'] ?>" width="150"><br><br>

    <label for="img">Changer l'image :</label><br>
    <input type="file" name="img" id="img"><br><br>

    <label for="title">Nom :</label><br>
    <input type="text" name="title" value="<?= htmlspecialchars($booki['title']) ?>"><br><br>

    <label for="descr">Description :</label><br>
    <input type="text" name="descr" value="<?= htmlspecialchars($booki['descr']) ?>"><br><br>

    <label for="rating">Note (0 à 5) :</label><br>
    <input type="number" name="rating" min="0" max="5" value="<?= $booki['rating'] ?>"><br><br>

    <input type="submit" value="Modifier">
    <a href="index.php">Retour</a>

</form>

</body>
</html>
