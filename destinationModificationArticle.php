<?php
session_start();
require_once 'configSBD.php';

if(!isset($_SESSION['User_id'])) {
    header('Location: formulaireAuthentification.php');
    exit;
}

$pdo = getDB();

$Article_id = isset($_POST['Article_id']) ? (int)$_POST['Article_id'] : 0;
$Titre = trim($_POST['Titre'] ?? '');
$Description = trim($_POST['Description'] ?? '');
$Date = trim($_POST['Date'] ?? '');

if($Article_id === 0) {
    $_SESSION['error'] = "Article non trouvé.";
    header('Location: index.php');
    exit;
}

try {
    $stmt = $pdo->prepare("SELECT Titre, Description, Date_, User_id FROM articles WHERE Article_id = ?");
    $stmt->execute([$Article_id]);
    $currentArticle = $stmt->fetch();
    
    if(!$currentArticle) {
        $_SESSION['error'] = "Article non trouvé.";
        header('Location: index.php');
        exit;
    }
    if($currentArticle['User_id'] != $_SESSION['User_id'] && $_SESSION['Role'] !== 'Admin') {
        $_SESSION['error'] = "Vous n'avez pas la permission de modifier cet article.";
        header('Location: index.php');
        exit;
    }
    $newTitre = !empty($Titre) ? $Titre : $currentArticle['Titre'];
    $newDescription = !empty($Description) ? $Description : $currentArticle['Description'];
    $newDate = !empty($Date) ? $Date : $currentArticle['Date_'];
    if($newTitre === $currentArticle['Titre'] && $newDescription === $currentArticle['Description'] && $newDate === $currentArticle['Date_']) {
        $_SESSION['error'] = "Aucune modification détectée.";
        header('Location: formulaireModificationArticle.php?id=' . $Article_id);
        exit;
    }
    $stmt = $pdo->prepare("UPDATE articles SET Titre = ?, Description = ?, Date_ = ? WHERE Article_id = ?");
    $stmt->execute([$newTitre, $newDescription, $newDate, $Article_id]);
    
    $_SESSION['success'] = "Article modifié avec succès !";
    header('Location: formulaireModificationArticle.php?id=' . $Article_id);
    exit;
} catch(PDOException $e) {
    $_SESSION['error'] = "Erreur lors de la modification : " . $e->getMessage();
    header('Location: formulaireModificationArticle.php?id=' . $Article_id);
    exit;
}
?>