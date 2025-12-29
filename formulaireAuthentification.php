<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style/style.css">
    <title>Connexion</title>
</head>
<body>
    <header>
        <h1>Connexion</h1>
    </header>
    <main>
        <?php
        session_start();
        if(isset($_SESSION['error'])) {
            echo "<p style='color: red;'>" . $_SESSION['error'] . "</p>";
            unset($_SESSION['error']);
        }
        ?>
        <form method="POST" action="destinationAuthentification.php">
            <label>Login : </label>
            <input type="text" name="Login" required placeholder="Login"><br><br>

            <label>Mot de passe : </label>
            <input type="password" name="Password" required placeholder="Password"><br><br>

            <button type="submit">Se connecter</button>
        </form>
        
        <p>Pas encore de compte ? <a href="formulaireCreationCompte.php">S'inscrire</a></p>
    </main>
</body>
</html>