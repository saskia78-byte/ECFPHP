<?php
session_start();
require_once 'configSBD.php';
if(!isset($_SESSION['User_id']) || $_SESSION['Role'] !== 'Admin') {
    header('Location: index.php');
    exit;
}
$pdo = getDB();
$OldPassword = $_POST['OldPassword'] ?? '';
$NewPassword = $_POST['NewPassword'] ?? '';
$ConfirmPassword = $_POST['ConfirmPassword'] ?? '';

if(empty($OldPassword) || empty($NewPassword) || empty($ConfirmPassword)) {
    $_SESSION['error'] = "Tous les champs sont obligatoires.";
    header('Location: formulaireModificationMDP.php');
    exit;
}

if($NewPassword !== $ConfirmPassword) {
    $_SESSION['error'] = "Les nouveaux mots de passe ne correspondent pas.";
    header('Location: formulaireModificationMDP.php');
    exit;
}

try {
    $stmt = $pdo->prepare("SELECT Password FROM user_ WHERE User_id = ?");
    $stmt->execute([$_SESSION['User_id']]);
    $user = $stmt->fetch();
    if(!password_verify($OldPassword, $user['Password'])) {
        $_SESSION['error'] = "L'ancien mot de passe est incorrect.";
        header('Location: formulaireModificationMDP.php');
        exit;
    }
    $hashed_password = password_hash($NewPassword, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("UPDATE user_ SET Password = ? WHERE User_id = ?");
    $stmt->execute([$hashed_password, $_SESSION['User_id']]);
    
    echo "<p>Mot de passe modifié avec succès !</p>";
    echo "<p><a href='backoffice.php'>Retour au backoffice</a></p>";
    
} catch(PDOException $e) {
    $_SESSION['error'] = "Erreur lors de la modification.";
    header('Location: formulaireModificationMDP.php');
    exit;
}
?>