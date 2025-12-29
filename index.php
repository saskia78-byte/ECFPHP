<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style/style.css">
    <title>Page d'accueil - Articles</title>
</head>
<body>
    <?php
    session_start();
    require_once 'configSBD.php'; 
    ?>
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
        <div class="container">
            <h2>Vos bonnes pratiques:</h2>
            
            <?php if(isset($_SESSION['User_id'])): ?>
                <p><a href="formulaireCreationArticle.php">Créer un nouvel article</a></p>
            <?php endif; ?>
            
            <hr>
            <?php
            $pdo = getDB(); 
            $stmt = $pdo->prepare("SELECT a.Article_id, a.Titre, a.Description, a.Date_, a.User_id, u.Login FROM articles a INNER JOIN user_ u ON a.User_id = u.User_id ORDER BY a.Date_ ASC LIMIT 3");
            $stmt->execute(); 
            $articles = $stmt->fetchAll(PDO::FETCH_ASSOC);
            if ($articles) {
                foreach($articles as $article) {
                    echo "<div class='article'>";
                    echo "<h3>" . htmlspecialchars($article['Titre']) . "</h3>";
                    $resume = substr($article['Description'], 0, 150);
                    if(strlen($article['Description']) > 150) {
                        $resume .= "...";
                    }
                    echo "<p>" . htmlspecialchars($resume) . "</p>";
                    echo "<p><em>Publié par " . htmlspecialchars($article['Login']) . " le " . date('d F Y', strtotime($article['Date_'])) . "</em></p>";
                    echo "<p><a href='detailArticle.php?id=" . $article['Article_id'] . "'>[LIRE]</a></p>";
                    if(isset($_SESSION['User_id']) && $_SESSION['User_id'] == $article['User_id'] && $_SESSION['Role'] !== 'Admin') {
                        echo "<p>";
                        echo "<a href='formulaireModificationArticle.php?id=" . $article['Article_id'] . "'>Modifier</a> | ";
                        echo "<a href='supprimerArticle.php?id=" . $article['Article_id'] . "' onclick=\"return confirm('Êtes-vous sûr de vouloir supprimer cet article ?')\">Supprimer</a>";
                        echo "</p>";
                    }
                    echo "<hr>";
                    echo "</div>";
                }
            } else {
                echo "<p>Aucun article disponible.</p>";
            }
            ?>
        </div>
    </main>
</body>
</html>