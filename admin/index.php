<?php
require_once '../config/database.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - MGLSI News</title>
    <link rel="stylesheet" href="../style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <header class="header">
        <h1><span>ADMIN</span> - MGLSI News</h1>
    </header>
    
    <nav class="nav">
        <ul>
            <li><a href="../index.php"><i class="fas fa-arrow-left"></i> Retour au site</a></li>
            <li><a href="ajouter.php" class="active"><i class="fas fa-plus"></i> Ajouter</a></li>
        </ul>
    </nav>
    
    <div class="container">
        <div class="admin-panel">
            <h2>Gestion des articles</h2>
            
            <a href="ajouter.php" class="btn btn-success" style="margin-bottom: 20px;">
                <i class="fas fa-plus"></i> Ajouter un article
            </a>
            
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Titre</th>
                        <th>Catégorie</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    try {
                        $stmt = $pdo->query("
                            SELECT a.*, c.libelle as categorie_libelle 
                            FROM Article a 
                            LEFT JOIN Categorie c ON a.categorie = c.id 
                            ORDER BY a.dateCreation DESC
                        ");
                        
                        while($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                            echo '<tr>';
                            echo '<td>' . $row['id'] . '</td>';
                            echo '<td>' . htmlspecialchars($row['titre']) . '</td>';
                            echo '<td>' . htmlspecialchars($row['categorie_libelle']) . '</td>';
                            echo '<td>' . date('d/m/Y', strtotime($row['dateCreation'])) . '</td>';
                            echo '<td>';
                            echo '<a href="#" class="btn" style="padding: 5px 15px; font-size: 0.8rem;">Modifier</a> ';
                            echo '<a href="#" onclick="supprimerArticle(' . $row['id'] . ')" class="btn btn-danger" style="padding: 5px 15px; font-size: 0.8rem;">Supprimer</a>';
                            echo '</td>';
                            echo '</tr>';
                        }
                    } catch(PDOException $e) {
                        echo '<tr><td colspan="5">Erreur : ' . $e->getMessage() . '</td></tr>';
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
    
    <footer class="footer">
        <p>Copyright © DGI 2019</p>
    </footer>
    
    <script>
        function supprimerArticle(id) {
            if (confirm('Êtes-vous sûr de vouloir supprimer cet article ?')) {
                fetch(`supprimer.php?id=${id}`)
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            location.reload();
                        } else {
                            alert('Erreur : ' + data.message);
                        }
                    });
            }
        }
    </script>
</body>
</html>