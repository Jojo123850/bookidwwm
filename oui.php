<!-- <?php
$nom = "nom";
setcookie("user", $nom = htmlspecialchars(trim($_POST["nom"])), time() + 0.3);
if (isset ($_COOKIE["user"])) {
echo "<script>alert('XSS')</script>";
echo "Bienvenue " .$_COOKIE["user"];

}
?> -->

<!-- <?php
$nom = "nom";
setcookie("user", $nom = htmlspecialchars(trim($_POST["nom"])), time() + 3600);
if (isset ($_COOKIE["user"])) {
echo "<script>alert('XSS')</script>";
echo "Bienvenue " .$_COOKIE["user"];
}
?> -->

<?php

$nom = htmlspecialchars(trim($_POST["nom"]));
$email = htmlspecialchars(trim($_POST["email"]));

setcookie("user", $nom, time() + 3600);

echo "Bienvenue " . $nom . "<br>";
echo "Votre email : " . $email;

?>