<?php
session_start();
$_SESSION['prenom'] ="Baptou";
?>

<h2>Profil</h2>
<p>Bonjour <?=$_SESSION['prenom'] ?>!</p>