<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulaire</title>
</head>
<body>

    <form action="traite.php" method="POST">
        <label for="mail">votre mail</label>
        <input type="email" name="mail" id="mail" placeholder="Entre votre mail..." /><br>
        <label for="pass">votre mot de passe</label>
        <input type="password" name="passse" id="pass" placeholder="Entre votre mot passe...."/><br>
        <input type="submit" value="Envoyer" name="ok"/>
    </form>
    
</body>
</html> 