<!-- <?php
session_start();
session_destroy();
echo "Vous etes déconnecté.";
?> -->

<!-- API -->

<?php
header('Content-type: application/json; charset= utf-8');

$users = [
    ["id"=> 1, "nom"=>"Alice", "email"=> "giovanieandrianirina@gmail.com"],
    ["id"=> 2, "nom"=>"Bob", "email"=> "bobkoko@gmail.com"],

];

echo json_encode($users);
?>