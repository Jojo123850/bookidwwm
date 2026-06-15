<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body id= "logout">
<?php include 'header.php'; ?>

   <?php
session_start();
session_destroy();
header ("Location: index.php");
exit();

?> 
 <a class="bouton2" href="index.php">Revenir à l'accueil</a>

 <?php include 'footer.php'; ?>
</body>
</html>

