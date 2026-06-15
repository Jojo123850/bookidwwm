<!-- <?php

$user = [
	"nom" => "Alice", 
	"age" => 25, 
	"ville" => "Paris"
];

foreach ($user as $cle => $valeur){
	echo ucfirst($cle) . ":" . $valeur . "<br>";
}
?> -->

<!-- <?php

$coord = [ 43.9088, 3.98007];
[$lat, $lon] = $coord;

echo "Latitude: $lat <br> Longitude: $lon"; 

?> -->

<!-- <?php
function addition($a, $b){
		return $a + $b;
}
$resultat = addition(10, 4);
echo $resultat; 
?> -->

<?php 
  $chaine = '{"nom": "Alice", "age": 25}';
function validerJson($chaine){
    if (json_validate($chaine)) {
        return "JSON validé !";
    } else {
        return "JSON non validé";
    }

 }   
echo validerJson($chaine);  
?>