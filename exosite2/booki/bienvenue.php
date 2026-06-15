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
    <link rel="stylesheet" href="css/style.css">

</head>
<body id="pp2">
<?php include 'header.php'; ?>


<div>

        <h1>Bienvenue <?= htmlspecialchars($_SESSION["nom"]) ?> 🎉</h1>

        <a href="logout.php">Se déconnecter</a>

</div>
























<?php include 'footer.php'; ?>
</body>
</html>