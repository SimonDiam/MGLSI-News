<?php
require_once '../config/database.php';

$message = '';
$categories = $pdo->query("SELECT * FROM Categorie ORDER BY libelle")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titre = $_POST['titre'];
    $contenu = $_POST['contenu'];
    $categorie = $_POST['categorie'];
    
    if (empty($titre) || empty($contenu) || empty($categorie)) {
        $message = '<div style="color: red; padding: 10px; background: #f8d7da; border-radius: 5px;">Tous les champs sont obligatoires !</div>';
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO Article (titre, contenu, categorie) VALUES (?, ?, ?)");
            $stmt->execute([$titre, $contenu, $categorie]);
            $message = '<div style="color: green; padding: 10px; background: #d4edda; border-radius: 5px;">Article ajouté avec succès !</div>';
        } catch(PDOException $e) {
            $message = '<div style="color: red; padding: 10px; background: #f8d7da; border-radius: 5px;">Erreur : ' . $e->getMessage() . '</div>';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter - Admin</title>
    <link rel="stylesheet" href="../style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <header class="header">
        <h1><span>ADMIN</span> - Ajouter un article</h1>
    </header>
    
    <nav class="nav">
        <ul>
            <li><a href="../index.php"><i class="fas fa-arrow-left"></i> Retour au site</a></li>
            <li><a href="index.php"><i class="fas fa-list"></i> Liste</a></li>
        </ul>
    </nav>
    
    <div class="container">
        <div class="admin-panel">
            <h2>Ajouter un article</h2>
            
            <?php echo $message; ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label for="titre">Titre *</label>
                    <input type="text" id="titre" name="titre" required>
                </div>
                
                <div class="form-group">
                    <label for="categorie">Catégorie *</label>
                    <select id="categorie" name="categorie" required>
                        <option value="">-- Sélectionner --</option>
                        <?php foreach($categories as $cat): ?>
                            <option value="<?php echo $cat['id']; ?>">
                                <?php echo htmlspecialchars($cat['libelle']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="contenu">Contenu *</label>
                    <textarea id="contenu" name="contenu" required></textarea>
                </div>
                
                <button type="submit" class="btn btn-success">
                    <i class="fas fa-save"></i> Ajouter
                </button>
                <a href="index.php" class="btn">Annuler</a>
            </form>
        </div>
    </div>
    
    <footer class="footer">
        <p>Copyright © DGI 2019</p>
    </footer>
</body>
</html>