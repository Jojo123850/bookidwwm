<?php
session_start();

if ($_SERVER["REQUEST_METHOD"]==="POST") {
			$prenom = htmlspecialchars(trim($_POST["prenom"]));
			$_SESSION["prenom"]= $prenom;
		}
?>

<h2>Bonjour, <?= $_SESSION["prenom"]?? "invité"?> !</h2>
<a href = "logout.php">Se déconnecter</a>