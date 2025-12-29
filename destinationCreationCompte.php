<?php
session_start();
require_once 'configSBD.php';

$Login = trim($_POST["Login"] ?? '');
$Password = trim($_POST["Password"] ?? '');
$Email = trim($_POST["Email"] ?? '');

if(empty($Login) || empty($Password) || empty($Email)) {
    echo "<p>Tous les champs sont obligatoires.</p>";
    echo "<a href='formulaireCreationCompte.php'>Retour au formulaire</a>";
    exit;
}

$hashed_password = password_hash($Password, PASSWORD_DEFAULT);
$pdo = getDB();

try {
    $checkLogin = $pdo->prepare("SELECT Login FROM user_ WHERE Login = ?");
    $checkLogin->execute([$Login]);
    
    if($checkLogin->fetch()) {
        echo "<p>Ce login est déjà utilisé.</p>";
        echo "<a href='formulaireCreationCompte.php'>Retour au formulaire</a>";
        exit;
    }
    
    $requete = $pdo->prepare("INSERT INTO user_(Login, Password, Email) VALUES (?, ?, ?)");
    $requete->execute([$Login, $hashed_password, $Email]);
    
    echo "<p>Inscription réussie ! Vous êtes maintenant éditeur.</p>";
    echo "<p><a href='formulaireAuthentification.php'>Se connecter</a></p>";
    
} catch(PDOException $e) {
    echo "<p>Erreur lors de l'inscription : " . $e->getMessage() . "</p>";
    echo "<a href='formulaireCreationCompte.php'>Retour au formulaire</a>";
}
?>

