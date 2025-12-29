
<?php
session_start();
require_once 'configSBD.php';

$pdo = getDB();

if(!empty($_POST['Titre']) && !empty($_POST['Description']) && !empty($_POST['Date'])) {
    
    $user_id = isset($_SESSION['User_id']) ? $_SESSION['User_id'] : null;
    
    if($user_id) {
        $requete = $pdo->prepare('INSERT INTO articles (Titre, Description, Date_, User_id) VALUES (:Titre, :Description, :Date_, :User_id)');
        $requete->bindValue(':Titre', $_POST['Titre'], PDO::PARAM_STR);
        $requete->bindValue(':Description', $_POST['Description'], PDO::PARAM_STR);
        $requete->bindValue(':Date_', $_POST['Date'], PDO::PARAM_STR);
        $requete->bindValue(':User_id', $user_id, PDO::PARAM_INT);
        $requete->execute();
        
        echo "<p>Article ajouté avec succès!</p>".
        "<p><a href='index.php'>Retour à la page d'accueil</a></p>";
    } else {
        echo "<p>Vous devez être connecté pour ajouter un article.</p>".
        "<p><a href='formulaireAuthentification.php'>Se connecter</a></p>";
    }
    
} else {
    echo "<p>Formulaire incomplet.</p>".
    "<p><a href='formulaireCreationArticle.php'>Retour au formulaire</a></p>";
}
?>