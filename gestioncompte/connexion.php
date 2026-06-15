<?php
//  vocabulaire
    //  une base de données = des tableaux géants intelligents(excel)
    //  SQL = langage pour parler à la base de données (BDD)
    // PDO = outil PHP pour commuiqyer avec la BDO
    //CRUD = créer/lire/modifier/Supprimer(create read Update Delete)

// Pour manipuler une BDD, il faut se connecter
// Connexion à la BDD
try {
    $db = new PDO(
        'mysql:host=localhost;dbname=gestioncompte;charset=utf8', 
        'root', //nom d'utilisateur de la base de données au moment du demarrage de Wamps
        '', //mot de passe associé à l'utilisateur(ici pas de mot de passe)
        //pour la gestion d'erreur
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION // active la gestion des erreurs
        ]
    );
} catch (Exception $e) {
    echo "Connexion refusée";
    exit();
}
?>