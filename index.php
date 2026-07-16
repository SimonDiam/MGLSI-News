<?php
require_once 'config/database.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MGLSI News</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <header class="header">
        <h1><span>M1IABD</span> NEWS</h1>
    </header>
    
    <nav class="nav">
        <ul>
            <li><a href="#" class="active" data-categorie="all"><i class="fas fa-home"></i> Accueil</a></li>
            <?php
            // Récupérer les catégories depuis la base
            try {
                $categories = $pdo->query("SELECT * FROM Categorie ORDER BY libelle");
                while($cat = $categories->fetch(PDO::FETCH_ASSOC)) {
                    $icone = '';
                    if(strtolower($cat['libelle']) == 'sport') $icone = 'fa-futbol';
                    else if(strtolower($cat['libelle']) == 'santé') $icone = 'fa-heart';
                    else if(strtolower($cat['libelle']) == 'education') $icone = 'fa-graduation-cap';
                    else if(strtolower($cat['libelle']) == 'politique') $icone = 'fa-landmark';
                    echo '<li><a href="#" data-categorie="' . $cat['id'] . '"><i class="fas ' . $icone . '"></i> ' . htmlspecialchars($cat['libelle']) . '</a></li>';
                }
            } catch(PDOException $e) {
                echo '<li>Erreur chargement catégories</li>';
            }
            ?>
            <li><a href="admin/" style="background: #f4c430; color: #1a3a5c;"><i class="fas fa-cog"></i> Admin</a></li>
        </ul>
    </nav>
    
    <div class="container">
        <?php
        try {
            $stmt = $pdo->query("
                SELECT a.*, c.libelle as categorie_libelle 
                FROM Article a 
                LEFT JOIN Categorie c ON a.categorie = c.id 
                ORDER BY a.dateCreation DESC
            ");
            
            while($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                echo '<div class="actualite-card">';
                echo '<span class="categorie-badge">' . htmlspecialchars($row['categorie_libelle']) . '</span>';
                echo '<h2>' . htmlspecialchars($row['titre']) . '</h2>';
                echo '<div class="meta">' . date('d/m/Y', strtotime($row['dateCreation'])) . '</div>';
                echo '<p>' . htmlspecialchars(substr($row['contenu'], 0, 200)) . '...</p>';
                echo '<a href="#" class="btn">Lire la suite</a>';
                echo '</div>';
            }
        } catch(PDOException $e) {
            echo '<p style="color:red;">Erreur : ' . $e->getMessage() . '</p>';
        }
        ?>
    </div>
    
    <footer class="footer">
        <p>Copyright © DGI 2026</p>
    </footer>
    
    <script src="script.js"></script>
</body>
</html>