<?php 
$T_var = array('a','b','c','d'); 
foreach($T_var as $valeur) 
{ 
echo $valeur . '<br/>'; 
} 

$T_var = array( 
'nom'  => 'TERIEUR', 
'prenom' => 'Alain', 
'Adresse' => '12 rue du courant d\'air' 
); 
foreach($T_var as $key => $valeur) 
{ 
echo $key . ' : ' . $valeur . '<br/>';
}


?> 