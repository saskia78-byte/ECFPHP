<?php
session_start();
require_once 'configSBD.php';
if(!isset($_SESSION['User_id']) || $_SESSION['Role'] !== 'Admin') {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style/style.css">
    <title>Modifier mon mot de passe</title>
</head>
<body>
    <header>
        <h1>Modifier mon mot de passe</h1>
        <p><a href="backoffice.php">Retour au backoffice</a></p>
    </header>
    <main>
        <form action="destinationModificationMDP.php" method="POST">
            <label for="OldPassword">Ancien mot de passe :</label><br>
            <input type="password" name="OldPassword" id="OldPassword" required><br><br>
            
            <label for="NewPassword">Nouveau mot de passe :</label><br>
            <input type="password" name="NewPassword" id="NewPassword" required><br><br>
            
            <label for="ConfirmPassword">Confirmer le nouveau mot de passe :</label><br>
            <input type="password" name="ConfirmPassword" id="ConfirmPassword" required><br><br>
            <button type="submit">Modifier le mot de passe</button>
        </form>
    </main>
</body>
</html>