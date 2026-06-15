<?php

class Animal {
	public string $nom;
	public function __construct(string $nom){
		$this ->nom =$nom;
	}

	public function parler(): string{
			return "...";
	}
   
}
class Chien extends Animal{
    #[\Override]
    public function parler(): string{
        return "Wouf !";
    }
    public function sePresenter(): string{
            return"je suis un chien nommé " . $this ->nom;
    }


}
$chien = new Chien ("Rex");
echo $chien ->parler(); //"Je fais un bruit."
echo $chien -> sePresenter();
?>


