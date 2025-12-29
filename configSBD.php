<?php
function getDB() {
    try {
        $pdo = new PDO(
            'mysql:host=localhost;dbname=eco_pratique;charset=utf8', 
            'root', 
            '',
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
            ]
        );
        return $pdo;
    } catch (PDOException $e) {
        die('Erreur de connexion à la base de données');
    }
}
?>