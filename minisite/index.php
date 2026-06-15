<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mini site PHP</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php include 'includes/header.php';?>

<main>
<?php
$page = $_GET['page'] ?? 'accueil';
include "pages/$page.php";
?>
</main>

<?php include 'includes/footer.php';?>
</body>
</html>