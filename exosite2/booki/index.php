<?php
require "connexion.php";
$message = " ";

if ($_SERVER["REQUEST_METHOD"] === "POST"){
    if(
        empty($_POST['nom']) ||
        empty($_POST['password']) 
    ){
        $message = "Tous les champs doivent etre remplis.";


    } else {
        // Tous les champs sont remplis
        // trim() = supprime les espaces avant et après 
        $nom = trim($_POST['nom']);
        $pwd = trim($_POST['password']); 
        $user = [
            "nom" => $nom,
            "pwd" => $pwd
        ];
        // $bapt = "098765";
        //     echo password_hash($bapt, PASSWORD_DEFAULT ) ;
    
    $conn= false;
    require "connexion.php";
    $data = $db->prepare("SELECT * FROM utilisateurs WHERE nom= :nom");

    $data->execute(["nom" => $nom]);
    $result = $data->fetch();
    if ($result["nom"] === $user["nom"] && password_verify($pwd, $result["pwd"])) {
            $conn = true;
            // $_SESSION["conn"] = $conn;
            
    
    if ($conn) {
        header("Location: index.php");
        exit();
    } else {
        $message = "Identifiant ou mot de passe incorrect";
    }
}
            
        }
        
}



?>


<?php include 'header.php';?>

    <main>
        <form method="post" class="formulaire">
     <h2>Bonjour ! </h2>
    <div>
        <h3>Nom</h3>
        <input type="text" name="nom" placeholder="Votre nom">
    </div>
   
    <div>
        <h3>Mot de passe</h3>
        <input type="password" name="password" placeholder="Votre mot de passe">
    </div>

     <button class="bouton" type="submit">Se connecter</button>
     
     <button class="bouton" type="submit">Se deconnecter</button>
        </form>
    
        <?php  
            if (!empty($message)){
            echo  $message ;
        }
        ?>
        <section id="findhebergement">
            <h1>Trouvez votre hébergement pour des vacances de rêve</h1>
            <p>En plein centre ville ou en pleine nature</p>

            <form action="POST">
                <i class="fa-solid fa-location-dot"></i>
                <input id="searchCity" type="text" placeholder="Marseille, France">
                <input id="search" type="submit" value="Rechercher">
                <button id="displayOnMobile"><i class="fa-sharp fa-solid fa-magnifying-glass"></i></button>
            </form>

            <div>
                <h3>Filtres</h3>
                <ul id="filters">
                    <li><a href="#"><i class="fa-solid fa-money-bill-1-wave"></i> Économique</a></li>
                    <li><a href=""><i class="fa-solid fa-person"></i> Familial</a></li>
                    <li><a href=""><i class="fa-solid fa-heart"></i> Romantique</a></li>
                    <li><a href=""><i class="fa-solid fa-dog"></i> Animaux autorisés</a></li>
                </ul>
            </div>
            

            <p id="findHebergement"><i class="fa-solid fa-info"></i> Plus de 500 logements sont disponibles dans cette ville</p>
        </section>

        <section id="hebergementAndPopulaire">
            <div id="hebergements">
                <h2>Hébergement à Marseille</h2>

                <div>
<!-- Enlever les autres articles et laisser juste un comme modèle -->
<!-- J'ai besoin de mon tableau -->
<!-- J'ai besoin de parcourir chaque élément du tableau -->
<!-- Pour chaque élément, récuperer et afficher les données -->
<?php
// On fait appel à la base de données
require "connexion.php";

$data= $db ->prepare("SELECT * FROM booki");
$data->execute();
$results = $data-> fetchAll();


foreach($results as $result =>$value):
         $result += 1;
?>
              
<!-- mettre le tableau dans chaque élémnet de l'article au lieu de mettre juste de l'image, enlever l'image et remplacer par un php -->
                    <article>
<!-- changer # par le fichier -->
                        <a href="single_hebergement.php?id=<?= $value["id"]?>">
                            <img src="<?=$value["img"]?>" alt="<?= $value["title"] ?>">

                            <div class="infozone">
                                <h3><?= $value["title"]?></h3>
                                <p><?= $value["descr"]?></p>

                                <?php
                                    if(isset($value["rating"])){
                                        echo '<div class="rating">';
                                        for($i = 1; $i <= 5; $i++):
                                            if($i <= $value["rating"]){
                                                 echo '<i class="fa-solid fa-star"></i>';

                                            } else{
                                                echo '<i class="fa-solid fa-star empty"></i>';
                                            }
                                        endfor;
                                        echo '</div>';    

                                    }
                                ?>
                            </div>
                        </a>
                    </article>
                <?php
                    endforeach;
                ?>
             </div>       
                <a href="create.php">Ajouter un nouveau hébergement</a>
            </div>

            <aside>
                <div>
                    <h2>Les plus populaires</h2>
                    <i class="fa-solid fa-chart-line"></i>
                </div>

                <div id="aside_card">
                    <article>
                        <a href="#">
                            <img src="img/aubergelacanebière.jpg" alt="Auberge La Canebière">
    
                            <div class="infozone">
                                <div>
                                    <h3>Auberge La Canebière</h3>
                                    <p>Nuit à partir de 25€</p>
                                </div>
                                <div class="rating">
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star empty"></i>
                                </div>
                            </div>
                        </a>
                    </article>
    
                    <article>
                        <a href="#">
                            <img src="img/chambred'hoteaucoeurdel'eau.jpg" alt="Chambre d'hôtes au coeur de l'eau">
    
                            <div class="infozone">
                                <div>
                                    <h3>Chambre d'hôtes au coeur de l'eau</h3>
                                    <p>Nuit à partir de 71€</p>
                                </div>
                                <div class="rating">
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star empty"></i>
                                </div>
                            </div>
                        </a>
                    </article>
    
                    <article>
                        <a href="#">
                            <img src="img/hotelbleuetblanc.jpg" alt="Hôtel Bleu et Blanc">
    
                            <div class="infozone">
                                <div>
                                    <h3>Hôtel Bleu et Blanc</h3>
                                    <p>Nuit à partir de 68€</p>
                                </div>
                                <div class="rating">
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star empty"></i>
                                </div>
                            </div>
                        </a>
                    </article>
                </div>

            </aside>
        </section>

        <section id="activites">
            <h2>Activités à Marseille</h2>
            <div>
                <a href="#">
                    <figure>
                        <img src="img/vieuxport.jpg" alt="Vieux port">
                        <figcaption>
                            Vieux-Port
                        </figcaption>
                    </figure>
                </a>
                <a href="#">
                    <figure>
                        <img src="img/fortdepomègues.jpg" alt="Fort de pomègues">
                        <figcaption>Fort de pomègues</figcaption>
                    </figure>
                </a>
                <a href="#">
                    <figure>
                        <img src="img/Parcnational.jpg" alt="Parc national des Calanques">
                        <figcaption>Parc national des Calanques</figcaption>
                    </figure>
                </a>
                <a href="#">
                        <figure>
                        <img src="img/Notredame.jpg" alt="Activités près de Notre-Dame-de-la-Garde">
                        <figcaption>Notre-Dame-de-la-Garde</figcaption>
                    </figure>
                </a>
            </div>
        </section>
    </main>
