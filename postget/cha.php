<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Execice PHP</title>
</head>
<body>
    <h4>Formulaire pour envoyer les donnees</h4>
    <form action="" method="POST">
        <label for="">Nom</label>
        <input type="text" name="nom"><br></br>

        <label for="">Age</label>
        <input type="number" name="age"><br></br>

        <label for="">Matieres preferees :</label>
        <input type="text" name="math"><br>
        <input type="text" name="phy"><br>
        <input type="text" name="Info"><br></br>

        <button type="submit">Envoyer</button>
    </form>

    <?php
    if($_POST){
        $nom=$_POST['nom'];
        $age=$_POST['age'];

        $matieres=array($_POST['math']=>"Math", $_POST['phy']=>"Physique", $_POST['Info']=>"Informatique" );

        echo " Ton nom est : ". $nom . "<br>";
        echo " Ton age est : ". $age . "<br>";

        echo " Matieres preferees : <br>";
        if($matieres==$matieres){
            foreach($matieres as $matiere){
            echo "- " . $matiere . "<br>";
        }  
        }
        else{
            echo "Erreur";
        }

        


    }
        
    
    ?>

</body>
</html>