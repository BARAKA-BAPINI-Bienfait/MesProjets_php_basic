<?php

if(isset($_POST['ok'])){
    echo $_POST['number'] + $_POST['number2'];
}
else{
    echo " Erreur";
}

?>