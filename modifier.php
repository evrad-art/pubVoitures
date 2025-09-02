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

$success = false;
$error = '';

if ($_POST) {
    $marque = trim($_POST['marque']);
    $modele = trim($_POST['modele']);
    $annee = (int)$_POST['annee'];
    $prix = (float)$_POST['prix'];
    $kilometrage = (int)$_POST['kilometrage'];
    $carburant = trim($_POST['carburant']);
    $description = trim($_POST['description']);
    $image_url = trim($_POST['image_url']);

    // Validation
    if (empty($marque) || empty($modele) || $annee < 1900 || $prix <= 0 || $kilometrage < 0) {
        $error = 'Veuillez remplir tous les champs obligatoires avec des valeurs valides.';
    } else {
        try {
            $stmt = $pdo->prepare("UPDATE voitures SET marque = ?, modele = ?, annee = ?, prix = ?, kilometrage = ?, carburant = ?, description = ?, image_url = ? WHERE id = ?");
            $stmt->execute([$marque, $modele, $annee, $prix, $kilometrage, $carburant, $description, $image_url, $id]);
            $success = true;
            
            // Recharger les données mises à jour
            $stmt = $pdo->prepare("SELECT * FROM voitures WHERE id = ?");
            $stmt->execute([$id]);
            $voiture = $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            $error = 'Erreur lors de la modification de la voiture.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier <?php echo htmlspecialchars($voiture['marque'] . ' ' . $voiture['modele']); ?> - Vente de Voitures</title>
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
            <h2>Modifier <?php echo htmlspecialchars($voiture['marque'] . ' ' . $voiture['modele']); ?></h2>
            
            <?php if ($success): ?>
                <div class="success-message">
                    La voiture a été modifiée avec succès ! 
                    <a href="details.php?id=<?php echo $id; ?>">Voir les détails</a>
                </div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="error-message">
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <div class="form-container">
                <form method="POST" action="">
                    <div class="form-group">
                        <label for="marque">Marque *</label>
                        <input type="text" id="marque" name="marque" required value="<?php echo htmlspecialchars($voiture['marque']); ?>">
                    </div>

                    <div class="form-group">
                        <label for="modele">Modèle *</label>
                        <input type="text" id="modele" name="modele" required value="<?php echo htmlspecialchars($voiture['modele']); ?>">
                    </div>

                    <div class="form-group">
                        <label for="annee">Année *</label>
                        <input type="number" id="annee" name="annee" min="1900" max="<?php echo date('Y') + 1; ?>" required value="<?php echo $voiture['annee']; ?>">
                    </div>

                    <div class="form-group">
                        <label for="prix">Prix (€) *</label>
                        <input type="number" id="prix" name="prix" step="0.01" min="0" required value="<?php echo $voiture['prix']; ?>">
                    </div>

                    <div class="form-group">
                        <label for="kilometrage">Kilométrage *</label>
                        <input type="number" id="kilometrage" name="kilometrage" min="0" required value="<?php echo $voiture['kilometrage']; ?>">
                    </div>

                    <div class="form-group">
                        <label for="carburant">Carburant *</label>
                        <select id="carburant" name="carburant" required>
                            <option value="">Sélectionner...</option>
                            <option value="Essence" <?php echo ($voiture['carburant'] == 'Essence') ? 'selected' : ''; ?>>Essence</option>
                            <option value="Diesel" <?php echo ($voiture['carburant'] == 'Diesel') ? 'selected' : ''; ?>>Diesel</option>
                            <option value="Électrique" <?php echo ($voiture['carburant'] == 'Électrique') ? 'selected' : ''; ?>>Électrique</option>
                            <option value="Hybride" <?php echo ($voiture['carburant'] == 'Hybride') ? 'selected' : ''; ?>>Hybride</option>
                            <option value="GPL" <?php echo ($voiture['carburant'] == 'GPL') ? 'selected' : ''; ?>>GPL</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="image_url">URL de l'image</label>
                        <input type="url" id="image_url" name="image_url" placeholder="https://example.com/image.jpg" value="<?php echo htmlspecialchars($voiture['image_url']); ?>">
                    </div>

                    <div class="form-group">
                        <label for="description">Description</label>
                        <textarea id="description" name="description" placeholder="Décrivez la voiture..."><?php echo htmlspecialchars($voiture['description']); ?></textarea>
                    </div>

                    <div class="form-group">
                        <button type="submit" class="btn btn-success">Modifier la voiture</button>
                        <a href="details.php?id=<?php echo $id; ?>" class="btn btn-info">Annuler</a>
                    </div>
                </form>
            </div>
        </div>
    </main>

    <footer>
        <p>&copy; 2025 Vente de Voitures. Tous droits réservés.</p>
    </footer>
</body>
</html>