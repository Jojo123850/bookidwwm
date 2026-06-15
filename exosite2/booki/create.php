<?php
$message = "";
 require "connexion.php";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
        if(isset($_FILES['img']) && $_FILES['img']['error'] == UPLOAD_ERR_OK){
        // On vérifie le type mime du fichier (on veut juste une image)
        $info = getimagesize($_FILES['img']['tmp_name']);
        
        // il y bizn un fichier
        if($info != false && ($info['mime'] =='image/jpeg' || $info['mime'] =='image/png' || $info['mime'] =='image/webp')){
            // Générer un nom de fichier UNIQUE pour éviter les doublons
            $name_file = uniqid() . '.' .pathinfo($_FILES['img']['name'], PATHINFO_EXTENSION);
            // fghjsibdh.png
            // Déplacer le fichier temporaire vers le dossier de destination
                    // DU DOISSIER TMP, vers le nouveau dossier
            if(move_uploaded_file($_FILES['img']['tmp_name'], 'img/'.$name_file)){
                // Si on arrive ici, c'est un succès
                $message = '<p>Le fichier a été uploader avec succès: <a href="img/ '.$name_file.'">'.$name_file.'</a></p>';
            } else {
                $message = '<p style="color:red">Une erreur est survenue lors de l\'upload.</p>';
            }
        } else{
            $message = '<p style="color:red">Le fichier doit etre au format jpeg, png ou webp</p>';
        }

    } else {
        $message = '<p style="color:red">Veuillez sélectionner un fichier</p>';
    }
}
    if (empty($_POST['title']) ||  empty($_POST['descr']) ||  empty($_POST['rating']))  {
        $message = "Tous les champs doivent être remplis.";
    } else {

        $img = 'img/' . $name_file;
        $title = $_POST['title'];
         $descr = $_POST['descr'];
        $rating = $_POST['rating'];

    if(!in_array($rating, [0, 1, 2, 3, 4, 5])){
        $message = "On a dit des notes entre 0 et 5 !"; 
    }else{


        try{
                require "connexion.php";
                // INSERT INTO table(colonne1, colonne2) VALUES(?, ?)
                $sql ="INSERT INTO booki(img, title, descr, rating) VALUES( :img, :title, :descr, :rating)";
            
                // Préparation de la requete
                $data= $db-> prepare($sql);
                // executer la requete avec les bonnes données
                $data->execute(array(
                    'img'=> $img,
                    'title'=> $title,
                    'descr'=> $descr,
                    'rating'=> $rating,
                ));

                $message ="Hébergement enregistré avec succès! ";
            } catch(PDOException $e){
                $message ="Erreur lors de l'enregistrement : ".$e->getMessage();
            }
        }
    }

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription d'un utilisateur</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
   <h1>Bonjour cher candidat</h1>
   <?= $message?>
  <form action="#" method="post" enctype="multipart/form-data">
        <label for="text">Ajout d'hébergement </label><br>

        <label for="img">Sélectionner une image</label>
        <input type="file" name="img" id="img"><br>

        <label for="title">Nom de l'hebergement :</label>
        <input type="text" name="title"><br>

        <label for="descr">Description de l'hebergement :</label>
        <input type="text" name="descr"><br>

        <label for="rating">Note de l'hebergement :</label>
        <input type="text" name="rating"><br>

         <input type="submit" value="Enregistrer">
         <a href="index.php">Retour à l'accueil</a>
</form> 
  <?php require "read.php" ;?>
</body>
</html> 
