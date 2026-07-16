<?php
require_once 'config/database.php';
header('Content-Type: application/json');

$categorie = isset($_GET['categorie']) ? $_GET['categorie'] : 'all';

try {
    $sql = "
        SELECT a.*, c.libelle as categorie 
        FROM Article a 
        LEFT JOIN Categorie c ON a.categorie = c.id 
    ";
    
    if ($categorie !== 'all') {
        $sql .= " WHERE a.categorie = :categorie";
        $sql .= " ORDER BY a.dateCreation DESC";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['categorie' => $categorie]);
    } else {
        $sql .= " ORDER BY a.dateCreation DESC";
        $stmt = $pdo->query($sql);
    }
    
    $actualites = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($actualites);
    
} catch(PDOException $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>