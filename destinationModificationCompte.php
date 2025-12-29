<?php
session_start();
require_once 'configSBD.php';

if(!isset($_SESSION['User_id']) || $_SESSION['Role'] !== 'Admin') {
    header('Location: index.php');
    exit;
}

$pdo = getDB();

$Login = trim($_POST['Login'] ?? '');
$Email = trim($_POST['Email'] ?? '');
$Role = trim($_POST['Role'] ?? '');

try {
    $stmt = $pdo->prepare("SELECT Login, Email, Role FROM user_ WHERE User_id = ?");
    $stmt->execute([$_SESSION['User_id']]);
    $currentUser = $stmt->fetch();
    
    if(!$currentUser) {
        $_SESSION['error'] = "Utilisateur non trouvé.";
        header('Location: backoffice.php');
        exit;
    }
    
    $newLogin = !empty($Login) ? $Login : $currentUser['Login'];
    $newEmail = !empty($Email) ? $Email : $currentUser['Email'];
    $newRole = !empty($Role) ? $Role : $currentUser['Role'];
    
    if($newLogin === $currentUser['Login'] && $newEmail === $currentUser['Email'] && $newRole === $currentUser['Role']) {
        echo "<p>Aucune modification détectée.</p>";
        echo "<p><a href='backoffice.php'>Retour au backoffice</a></p>";
        exit;
    }
    
    $stmt = $pdo->prepare("UPDATE user_ SET Login = ?, Email = ?, Role = ? WHERE User_id = ?");
    $stmt->execute([$newLogin, $newEmail, $newRole, $_SESSION['User_id']]);
    
    $_SESSION['Login'] = $newLogin;
    $_SESSION['Role'] = $newRole;
    
    echo "<p>Profil modifié avec succès !</p>";
    echo "<p><a href='backoffice.php'>Retour au backoffice</a></p>";
    
} catch(PDOException $e) {
    echo "<p>Erreur lors de la modification : " . $e->getMessage() . "</p>";
    echo "<p><a href='backoffice.php'>Retour au backoffice</a></p>";
}
?>