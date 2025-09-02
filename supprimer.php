<?php
require_once 'config.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: index.php');
    exit;
}

$id = (int)$_GET['id'];

// Récupération de la voiture pour afficher les détails avant suppression
$stmt = $pdo->prepare("SELECT * FROM voitures WHERE id = ?");
$stmt->execute([$id]);
$voiture = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$voiture) {
    header('Location: index.php');
    exit;
}

$success = false;
$error = '';

// Si confirmation de suppression
if (isset($_POST['confirm_delete'])) {
    try {
        $stmt = $pdo->prepare("DELETE FROM voitures WHERE id = ?");
        $stmt->execute([$id]);
        $success = true;
    } catch (PDOException $e) {
        $error = 'Erreur lors de la suppression de la voiture.';
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Supprimer <?php echo htmlspecialchars($voiture['marque'] . ' ' . $voiture['modele']); ?> - Vente de Voitures</title>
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
            <?php if ($success): ?>
                <h2>Suppression réussie</h2>
                <div class="success-message">
                    La voiture a été supprimée avec succès !
                </div>
                <div style="text-align: center; margin-top: 2rem;">
                    <a href="index.php" class="btn btn-info">Retour à la liste des voitures</a>
                </div>
            <?php else: ?>
                <h2>Supprimer une voiture</h2>
                
                <?php if ($error): ?>
                    <div class="error-message">
                        <?php echo htmlspecialchars($error); ?>
                    </div>
                <?php endif; ?>

                <div class="car-details">
                    <div style="background-color: #f8d7da; color: #721c24; padding: 1rem; border-radius: 5px; margin-bottom: 2rem; border: 1px solid #f5c6cb;">
                        <strong>⚠️ Attention :</strong> Vous êtes sur le point de supprimer définitivement cette voiture. Cette action ne peut pas être annulée.
                    </div>

                    <h3>Voiture à supprimer :</h3>
                    
                    <?php if ($voiture['image_url']): ?>
                        <img src="<?php echo htmlspecialchars($voiture['image_url']); ?>" alt="<?php echo htmlspecialchars($voiture['marque'] . ' ' . $voiture['modele']); ?>" style="max-width: 300px;">
                    <?php endif; ?>

                    <div class="detail-info">
                        <div class="detail-item">
                            <strong>Marque et modèle:</strong><br>
                            <?php echo htmlspecialchars($voiture['marque'] . ' ' . $voiture['modele']); ?>
                        </div>

                        <div class="detail-item">
                            <strong>Prix:</strong><br>
                            <span style="color: #28a745; font-size: 1.2em; font-weight: bold;">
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
                    </div>

                    <?php if ($voiture['description']): ?>
                        <div style="margin-top: 1rem;">
                            <strong>Description:</strong><br>
                            <p style="margin-top: 0.5rem;"><?php echo nl2br(htmlspecialchars($voiture['description'])); ?></p>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="" style="margin-top: 2rem;">
                        <div style="text-align: center;">
                            <button type="submit" name="confirm_delete" class="btn btn-danger" onclick="return confirm('Êtes-vous absolument sûr de vouloir supprimer cette voiture ?')">
                                Confirmer la suppression
                            </button>
                            <a href="details.php?id=<?php echo $id; ?>" class="btn btn-info" style="margin-left: 1rem;">Annuler</a>
                        </div>
                    </form>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <footer>
        <p>&copy; 2025 Vente de Voitures. Tous droits réservés.</p>
    </footer>
</body>
</html>