<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=T, initial-scale=1.0">
    <title>Tableau</title>
</head>
<body>
    <?php 
    $tableau1= array("maman", "papa", 12);
    $tableau2= array(
    "ind"=>2,
    "ind1"=>2);
    echo "<p><h4> Les deux tableaux afficheront </h4> </p>";
    echo $tableau1[0] ."<br>";
    echo $tableau2["ind"];
    ?>
</body>
</html>

