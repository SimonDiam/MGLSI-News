<?php
// Informations de connexion
$host = 'localhost';
$dbname = 'mglsi_news';   // CHANGÉ : nouvelle base
$username = 'root';
$password = '';

// Note : Le professeur a créé un utilisateur 'mglsi_user' avec mot de passe 'passer'
// Mais on peut utiliser 'root' sans mot de passe pour simplifier en local

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}
?>