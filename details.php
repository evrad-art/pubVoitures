<?php
require_once 'config.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: index.php');
    exit;
}

$id = (int)$_GET['id'];

// Récupération de la voiture
$stmt = $pdo->prepare("SELECT * FROM voitures WHERE id = ?");
$stmt->execute([$id]);
$voiture = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$voiture) {
    header('Location: index.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($voiture['marque'] . ' ' . $voiture['modele']); ?> - Vente de Voitures</title>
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
            <h2><?php echo htmlspecialchars($voiture['marque'] . ' ' . $voiture['modele']); ?></h2>
            
            <div class="car-details">
                <?php if ($voiture['image_url']): ?>
                    <img src="<?php echo htmlspecialchars($voiture['image_url']); ?>" alt="<?php echo htmlspecialchars($voiture['marque'] . ' ' . $voiture['modele']); ?>">
                <?php endif; ?>

                <div class="detail-info">
                    <div class="detail-item">
                        <strong>Prix:</strong><br>
                        <span style="color: #28a745; font-size: 1.5em; font-weight: bold;">
                            <?php echo number_format($voiture['prix'], 0, ',', ' '); ?> €
                        </span>
                    </div>

                    <div class="detail-item">
                        <strong>Année:</strong><br>
                        <?php echo htmlspecialchars($voiture['annee']); ?>
                    </div>

                    <div class="detail-item">
                        <strong>Kilométrage:</strong><br>
                        <?php echo number_format($voiture['kilometrage'], 0, ',', ' '); ?> km
                    </div>

                    <div class="detail-item">
                        <strong>Carburant:</strong><br>
                        <?php echo htmlspecialchars($voiture['carburant']); ?>
                    </div>

                    <div class="detail-item">
                        <strong>Date d'ajout:</strong><br>
                        <?php echo date('d/m/Y H:i', strtotime($voiture['date_creation'])); ?>
                    </div>
                </div>

                <?php if ($voiture['description']): ?>
                    <div style="margin-top: 2rem;">
                        <h3>Description</h3>
                        <p style="line-height: 1.6; margin-top: 1rem;">
                            <?php echo nl2br(htmlspecialchars($voiture['description'])); ?>
                        </p>
                    </div>
                <?php endif; ?>

                <div class="car-actions" style="margin-top: 2rem;">
                    <a href="modifier.php?id=<?php echo $voiture['id']; ?>" class="btn btn-warning">Modifier</a>
                    <a href="supprimer.php?id=<?php echo $voiture['id']; ?>" class="btn btn-danger" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette voiture ?')">Supprimer</a>
                    <a href="index.php" class="btn btn-info">Retour à la liste</a>
                </div>
            </div>
        </div>
    </main>

    <footer>
        <p>&copy; 2025 Vente de Voitures. Tous droits réservés.</p>
    </footer>
</body>
</html>