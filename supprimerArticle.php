<?php
session_start();
require_once 'configSBD.php';

if(!isset($_SESSION['User_id'])) {
    header('Location: formulaireAuthentification.php');
    exit;
}

$pdo = getDB();

$Article_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if($Article_id === 0) {
    echo "<p>Article non trouvé.</p>";
    echo "<a href='index.php'>Retour à l'accueil</a>";
    exit;
}

try {
    $stmt = $pdo->prepare("SELECT User_id FROM articles WHERE Article_id = ?");
    $stmt->execute([$Article_id]);
    $article = $stmt->fetch();
    
    if(!$article) {
        echo "<p>Article non trouvé.</p>";
        echo "<a href='index.php'>Retour à l'accueil</a>";
        exit;
    }
    if($article['User_id'] != $_SESSION['User_id'] && $_SESSION['Role'] !== 'Admin') {
        echo "<p>Vous n'avez pas la permission de supprimer cet article.</p>";
        echo "<a href='index.php'>Retour à l'accueil</a>";
        exit;
    }
    $stmt = $pdo->prepare("DELETE FROM articles WHERE Article_id = ?");
    $stmt->execute([$Article_id]);
    echo "<p>Article supprimé avec succès !</p>";
    echo "<a href='index.php'>Retour à l'accueil</a>";
    
} catch(PDOException $e) {
    echo "<p>Erreur lors de la suppression : " . $e->getMessage() . "</p>";
    echo "<a href='index.php'>Retour à l'accueil</a>";
}
?>