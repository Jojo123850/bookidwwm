
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
   
<form method="Post">
     <h2>Bonjour ! </h2>
    <div>
         <label>Nom:</label>
        <input type="text" name="nom" placeholder="Votre nom">
    </div>
   
    <div>
        <label>Mot de passe:</label>
        <input type="password" name="password" placeholder="Votre mot de passe">
    </div>

     <button type="submit">Se connecter</button>
</form>
<?php
session_start();
$nom = "";
$password = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nom = htmlspecialchars(trim($_POST["nom"]));
    $password = trim($_POST["password"]);

    $_SESSION["nom"] = $nom;
    $_SESSION["password"] = $password;
}

$user= [
    "nom" => $nom,
    "password" => $password
];

echo json_encode($user, JSON_PRETTY_PRINT);
$users= [
    ["nom"=> "Giovanie", "password"=>"123456"],
    ["nom"=> "Baptouuuu", "password"=>"789021"]

];
echo json_encode($users, JSON_PRETTY_PRINT);

$id = false;

foreach ($users as $u) {
    if ($u["nom"] === $user["nom"] && $u["password"] === $user["password"]) {
        $id = true;
        break;
    }
}

if ($id) {
    header("Location: bienvenue.php");
} else {
    echo "identifiant ou mdp incorrect";
}
?>

</body>
</html>
