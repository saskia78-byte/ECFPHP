<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style/style.css">
    <title>Créer un article</title>
</head>
<body>
    <?php
    session_start();

    if(!isset($_SESSION['User_id'])) {
        header('Location: formulaireAuthentification.php');
        exit;
    }
    ?>
    <header>
        <h1>Créer un nouvel article</h1>
        <p><a href="index.php">Retour à l'accueil</a></p>
    </header>
    <main>
        <form method="POST" action="destinationCreationArticle.php">
            <label for="Titre">Titre :</label><br>
            <input type="text" name="Titre" id="Titre" placeholder="Titre" required><br><br>
            
            <label for="Description">Description :</label><br>
            <textarea name="Description" id="Description" placeholder="Description" rows="10" cols="50" required></textarea><br><br>
            
            <label for="Date">Date :</label><br>
            <input type="date" name="Date" id="Date" required><br><br>
            
            <button type="submit">Créer l'article</button>
        </form>
    </main>
</body>
</html>