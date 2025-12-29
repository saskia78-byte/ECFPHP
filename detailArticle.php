<?php
session_start();
require_once 'configSBD.php';

$pdo = getDB();

$Article_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if($Article_id === 0) {
    echo "<p>Article non trouvé.</p>";
    echo "<a href='index.php'>Retour à l'accueil</a>";
    exit;
}

$stmt = $pdo->prepare("SELECT a.Article_id, a.Titre, a.Description, a.Date_, a.User_id, u.Login FROM articles a INNER JOIN user_ u ON a.User_id = u.User_id WHERE a.Article_id = ?");
$stmt->execute([$Article_id]);
$article = $stmt->fetch();

if(!$article) {
    echo "<p>Article non trouvé.</p>";
    echo "<a href='index.php'>Retour à l'accueil</a>";
    exit;
}

$stmtPrev = $pdo->prepare("SELECT Article_id, Titre FROM articles WHERE Date_ < ? ORDER BY Date_ DESC LIMIT 1");
$stmtPrev->execute([$article['Date_']]);
$articlePrecedent = $stmtPrev->fetch();

$stmtNext = $pdo->prepare("SELECT Article_id, Titre FROM articles WHERE Date_ > ? ORDER BY Date_ ASC LIMIT 1");
$stmtNext->execute([$article['Date_']]);
$articleSuivant = $stmtNext->fetch();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style/style.css">
    <title><?php echo htmlspecialchars($article['Titre']); ?></title>
</head>
<body>
    <header>
        <?php if(isset($_SESSION['User_id'])): ?>
            Bienvenue <?php echo htmlspecialchars($_SESSION['Login']); ?> 
            <?php if($_SESSION['Role'] === 'Admin'): ?>
                | <a href="backoffice.php">Admin</a>
            <?php endif; ?>
            | <a href="deconnexion.php">Se déconnecter</a>
        <?php else: ?>
            <a href="formulaireAuthentification.php">Se connecter</a>
        <?php endif; ?>
    </header>
    <main>
        <h1><?php echo htmlspecialchars($article['Titre']); ?></h1>
        <p><em>Publié par <?php echo htmlspecialchars($article['Login']); ?> le <?php echo date('d F Y', strtotime($article['Date_'])); ?></em></p>
        <hr>
        <div class="contenu">
            <?php echo nl2br(htmlspecialchars($article['Description'])); ?>
        </div>
        <hr>
        <div class="navigation">
            <?php if($articlePrecedent): ?>
                <a href="detailArticle.php?id=<?php echo $articlePrecedent['Article_id']; ?>">← Article précédent : <?php echo htmlspecialchars($articlePrecedent['Titre']); ?></a>
            <?php else: ?>
                <span style="color: gray;">← Pas d'article précédent</span>
            <?php endif; ?>
            |
            <?php if($articleSuivant): ?>
                <a href="detailArticle.php?id=<?php echo $articleSuivant['Article_id']; ?>">Article suivant : <?php echo htmlspecialchars($articleSuivant['Titre']); ?> →</a>
            <?php else: ?>
                <span style="color: gray;">Pas d'article suivant →</span>
            <?php endif; ?>
            <a href="index.php">Retourner à l'accueil</a>
        </div>
    </main>
</body>
</html>