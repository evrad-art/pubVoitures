<?php
require_once 'config.php';

// Récupération de toutes les voitures
$stmt = $pdo->query("SELECT * FROM voitures ORDER BY date_creation DESC");
$voitures = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vente de Voitures</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>🚗 Vente de Voitures</h1>
        <nav>
            <a href="index.php" class="nav-link">Accueil</a>
            <a href="ajouter.php" class="nav-link btn-primary">Ajouter une voiture</a>
        </nav>
    </header>

    <main>
        <div class="container">
            <h2>Voitures disponibles</h2>
            
            <?php if (empty($voitures)): ?>
                <p class="no-cars">Aucune voiture disponible pour le moment.</p>
            <?php else: ?>
                <div class="cars-grid">
                    <?php foreach ($voitures as $voiture): ?>
                        <div class="car-card">
                            <img src="<?php echo htmlspecialchars($voiture['image_url']); ?>" alt="<?php echo htmlspecialchars($voiture['marque'] . ' ' . $voiture['modele']); ?>">
                            
                            <div class="car-info">
                                <h3><?php echo htmlspecialchars($voiture['marque'] . ' ' . $voiture['modele']); ?></h3>
                                <p class="year">Année: <?php echo htmlspecialchars($voiture['annee']); ?></p>
                                <p class="price"><?php echo number_format($voiture['prix'], 0, ',', ' '); ?> €</p>
                                <p class="details">
                                    <?php echo number_format($voiture['kilometrage'], 0, ',', ' '); ?> km • 
                                    <?php echo htmlspecialchars($voiture['carburant']); ?>
                                </p>
                                <p class="description"><?php echo htmlspecialchars(substr($voiture['description'], 0, 100)); ?>...</p>
                                
                                <div class="car-actions">
                                    <a href="details.php?id=<?php echo $voiture['id']; ?>" class="btn btn-info">Voir détails</a>
                                    <a href="modifier.php?id=<?php echo $voiture['id']; ?>" class="btn btn-warning">Modifier</a>
                                    <a href="supprimer.php?id=<?php echo $voiture['id']; ?>" class="btn btn-danger" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette voiture ?')">Supprimer</a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <footer>
        <p>&copy; 2025 Vente de Voitures. Tous droits réservés.</p>
    </footer>
</body>
</html>