<?php
session_start();
require_once 'configSBD.php';

if(!isset($_SESSION['User_id'])) {
    header('Location: formulaireAuthentification.php');
    exit;
}

$pdo = getDB();

$Article_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if($Article_id === 0) {
    echo "<p>Article non trouvé.</p>";
    echo "<a href='index.php'>Retour à l'accueil</a>";
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM articles WHERE Article_id = ?");
$stmt->execute([$Article_id]);
$article = $stmt->fetch();

if(!$article) {
    echo "<p>Article non trouvé.</p>";
    echo "<a href='index.php'>Retour à l'accueil</a>";
    exit;
}

if($article['User_id'] != $_SESSION['User_id'] && $_SESSION['Role'] !== 'Admin') {
    echo "<p>Vous n'avez pas la permission de modifier cet article.</p>";
    echo "<a href='index.php'>Retour à l'accueil</a>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style/style.css">
    <title>Modifier l'article</title>
</head>
<body>
    <header>
        <h1>Modifier l'article : <?php echo htmlspecialchars($article['Titre']); ?></h1>
        <p><a href="index.php">Retour à l'accueil</a></p>
    </header>
    <main>
        <p><em>Modifiez uniquement les champs que vous souhaitez changer</em></p>

        <form action="destinationModificationArticle.php" method="POST">
            <input type="hidden" name="Article_id" value="<?php echo $article['Article_id']; ?>">
            
            <label for="Titre">Titre :</label><br>
            <input type="text" name="Titre" id="Titre" value="<?php echo htmlspecialchars($article['Titre']); ?>"><br><br>
            
            <label for="Description">Description :</label><br>
            <textarea name="Description" id="Description" rows="10" cols="50"><?php echo htmlspecialchars($article['Description']); ?></textarea><br><br>
            
            <label for="Date">Date :</label><br>
            <input type="date" name="Date" id="Date" value="<?php echo $article['Date_']; ?>"><br><br>
            
            <button type="submit">Enregistrer les modifications</button>
        </form>
    </main>
</body>
</html>