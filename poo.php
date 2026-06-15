<!-- <?php
class Animal {
	public string $nom;
	public function __construct(string $nom){
			$this ->nom =$nom;
	}

	public function parler(): string{
			return "Je fais un bruit.";
	}
};

class Chien extends Animal{
		#[\Override]
		public function parler(): string{
					return "Wouf!";
		}
};
$chien= new Chien ("Medor");
    echo $chien ->parler(); 
?> -->

<?php
$prenom = "Alex";
$age = 25;
$ville = "Marseille";

echo "Je m'appelle " . $prenom . " , j'ai " . $age . " ans " .  " et j'habite à " . $ville . ".<br>";
echo "Je m'appelle $prenom , j'ai $age ans et j'habite à $ville.";
?>