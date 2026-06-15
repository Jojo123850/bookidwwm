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