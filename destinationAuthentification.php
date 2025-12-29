<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style/style.css">
    <title>Accueil</title>
</head>
<body>
    <main>
        <?php 
        session_start();
        require_once 'configSBD.php';
        $Login = $_POST["Login"] ?? '';
        $Password = $_POST["Password"] ?? '';

        if (empty($Login) || empty($Password)) {
            $_SESSION['error'] = "Veuillez remplir tous les champs";
            header('Location: formulaireAuthentification.php');
            exit;
        }
        try {
            $pdo = getDB();
            $stmt = $pdo->prepare('SELECT * FROM user_ WHERE Login = :Login');
            $stmt->execute(['Login' => $Login]);
            $user = $stmt->fetch();
            if ($user && password_verify($Password, $user['Password'])) {
                session_regenerate_id(true);
                $_SESSION['User_id'] = $user['User_id'];
                $_SESSION['Role'] = $user['Role'];
                $_SESSION['Login'] = $user['Login'];
                header('Location: index.php');
                exit;
            } else {
                $_SESSION['error'] = 'Identifiants incorrects';
                header('Location: formulaireAuthentification.php');
                exit;
            }
        } catch (PDOException $e) {
            $_SESSION['error'] = "Erreur lors de la connexion";
            header('Location: formulaireConnexion.php');
            exit;
        }
        ?>
    </main>
</body>
</html>


