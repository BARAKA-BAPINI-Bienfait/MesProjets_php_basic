<?php 
$fruits = array("banane", "fraise", "kiwi", "mure", "groseille"); 
# implode() fait exactement l'inverse de la fonction explode() 
echo implode(';', $fruits); # va afficher "banane;fraise;kiwi;mure;groseille" 
?>