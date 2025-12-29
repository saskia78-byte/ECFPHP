<?php
session_start();
require_once 'configSBD.php';

if(!isset($_SESSION['User_id']) || $_SESSION['Role'] !== 'Admin') {
    header('Location: index.php');
    exit;
}
$pdo = getDB();
$stmt = $pdo->prepare("SELECT Article_id, Titre FROM Articles ORDER BY Date_ DESC");
$stmt->execute();
$articles = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style/style.css">
    <title>Page accueil BO</title>
</head>
<body>
    <header>
        <p><a href="formulaireAuthentification.php">Se connecter / Admin</a> | <a href="deconnexion.php">Se déconnecter</a></p>
    </header>

    <main>
        <h1>Administration</h1>
        
        <p><a href="formulaireCreationArticle.php">Créer une nouvelle pratique</a></p>
        
        <p>Modifier une pratique :</p>
        <ul>
            <?php foreach($articles as $article): ?>
                <li><a href="formulaireModificationArticle.php?id=<?php echo $article['Article_id']; ?>"><?php echo htmlspecialchars($article['Titre']); ?></a></li>
            <?php endforeach; ?>
        </ul>
        
        <p>Supprimer une pratique :</p>
        <ul>
            <?php foreach($articles as $article): ?>
                <li><a href="supprimerArticle.php?id=<?php echo $article['Article_id']; ?>" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet article ?')"><?php echo htmlspecialchars($article['Titre']); ?></a></li>
            <?php endforeach; ?>
        </ul>
        
        <hr>
        
        <p><a href="formulaireModificationMDP.php">Modifier votre mot de passe</a></p>
        <p><a href="formulaireModificationCompte.php">Modifier votre profil</a></p>
    </main>
</body>
</html>