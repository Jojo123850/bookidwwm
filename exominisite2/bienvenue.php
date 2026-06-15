<?php
session_start();

if (!isset($_SESSION["nom"])) {
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Bienvenue</title>
</head>
<body>

<h1>Bienvenue <?= htmlspecialchars($_SESSION["nom"]) ?> 🎉</h1>

<a href="logout.php">Se déconnecter</a>

</body>
</html>
