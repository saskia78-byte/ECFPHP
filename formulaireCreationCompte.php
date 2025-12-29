<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style/style.css">
    <title>Créer un compte</title>
</head>
<body>
    <header>
        <h1>Créer un compte</h1>
    </header>
    
    <main>
        <form action="destinationCreationCompte.php" method="POST">
            <label for="Login">Login :</label><br>
            <input type="text" name="Login" id="Login" placeholder="Login" required><br><br>
            
            <label for="Password">Mot de passe :</label><br>
            <input type="password" name="Password" id="Password" placeholder="Password" required><br><br>
            
            <label for="Email">Email :</label><br>
            <input type="email" name="Email" id="Email" placeholder="Email" required><br><br>
            
            <button type="submit">S'inscrire</button>
        </form>
        
        <p>Déjà un compte ? <a href="formulaireAuthentification.php">Se connecter</a></p>
    </main>
</body>
</html>