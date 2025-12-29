<?php
session_start();
require_once 'configSBD.php';

if(!isset($_SESSION['User_id']) || $_SESSION['Role'] !== 'Admin') {
    header('Location: index.php');
    exit;
}

$pdo = getDB();

$stmt = $pdo->prepare("SELECT * FROM user_ WHERE User_id = ?");
$stmt->execute([$_SESSION['User_id']]);
$user = $stmt->fetch();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style/style.css">
    <title>Modifier mon profil</title>
</head>
<body>
    <header>
        <h1>Modifier mon profil</h1>
        <p><a href="backoffice.php">Retour au backoffice</a></p>
    </header>

    <main>
        <form action="destinationModificationCompte.php" method="POST">
            <p><em>Modifiez uniquement les champs que vous souhaitez changer</em></p>
            
            <label for="Login">Login :</label><br>
            <input type="text" name="Login" id="Login" value="<?php echo htmlspecialchars($user['Login']); ?>"><br><br>
            
            <label for="Email">Email :</label><br>
            <input type="email" name="Email" id="Email" value="<?php echo htmlspecialchars($user['Email']); ?>"><br><br>
            
            <label for="Role">Rôle :</label><br>
            <select name="Role" id="Role">
                <option value="Admin" <?php echo ($user['Role'] === 'Admin') ? 'selected' : ''; ?>>Admin</option>
                <option value="Editeur" <?php echo ($user['Role'] === 'Editeur') ? 'selected' : ''; ?>>Éditeur</option>
            </select><br><br>
            
            <button type="submit">Enregistrer les modifications</button>
        </form>
    </main>
</body>
</html>