<?php
session_start();

if(!isset($_SESSION['nom'])){
    header("Location: index.php");
    exit();
}

?>

<?php
require "connexion.php";

$requete = "DELETE FROM booki WHERE id = :id";

$data= $db->prepare($requete);

$id = $_GET['id'];

// Exécution de la requete
$data->execute([
  'id'=> $id
]);
header('Location: index.php');
?>