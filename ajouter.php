<?php
require_once 'config.php';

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
            $stmt = $pdo->prepare("INSERT INTO voitures (marque, modele, annee, prix, kilometrage, carburant, description, image_url) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$marque, $modele, $annee, $prix, $kilometrage, $carburant, $description, $image_url]);
            $success = true;
        } catch (PDOException $e) {
            $error = 'Erreur lors de l\'ajout de la voiture.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter une voiture - Vente de Voitures</title>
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
            <h2>Ajouter une nouvelle voiture</h2>
            
            <?php if ($success): ?>
                <div class="success-message">
                    La voiture a été ajoutée avec succès ! 
                    <a href="index.php">Voir toutes les voitures</a>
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
                        <input type="text" id="marque" name="marque" required value="<?php echo isset($_POST['marque']) ? htmlspecialchars($_POST['marque']) : ''; ?>">
                    </div>

                    <div class="form-group">
                        <label for="modele">Modèle *</label>
                        <input type="text" id="modele" name="modele" required value="<?php echo isset($_POST['modele']) ? htmlspecialchars($_POST['modele']) : ''; ?>">
                    </div>

                    <div class="form-group">
                        <label for="annee">Année *</label>
                        <input type="number" id="annee" name="annee" min="1900" max="<?php echo date('Y') + 1; ?>" required value="<?php echo isset($_POST['annee']) ? $_POST['annee'] : ''; ?>">
                    </div>

                    <div class="form-group">
                        <label for="prix">Prix (€) *</label>
                        <input type="number" id="prix" name="prix" step="0.01" min="0" required value="<?php echo isset($_POST['prix']) ? $_POST['prix'] : ''; ?>">
                    </div>

                    <div class="form-group">
                        <label for="kilometrage">Kilométrage *</label>
                        <input type="number" id="kilometrage" name="kilometrage" min="0" required value="<?php echo isset($_POST['kilometrage']) ? $_POST['kilometrage'] : ''; ?>">
                    </div>

                    <div class="form-group">
                        <label for="carburant">Carburant *</label>
                        <select id="carburant" name="carburant" required>
                            <option value="">Sélectionner...</option>
                            <option value="Essence" <?php echo (isset($_POST['carburant']) && $_POST['carburant'] == 'Essence') ? 'selected' : ''; ?>>Essence</option>
                            <option value="Diesel" <?php echo (isset($_POST['carburant']) && $_POST['carburant'] == 'Diesel') ? 'selected' : ''; ?>>Diesel</option>
                            <option value="Électrique" <?php echo (isset($_POST['carburant']) && $_POST['carburant'] == 'Électrique') ? 'selected' : ''; ?>>Électrique</option>
                            <option value="Hybride" <?php echo (isset($_POST['carburant']) && $_POST['carburant'] == 'Hybride') ? 'selected' : ''; ?>>Hybride</option>
                            <option value="GPL" <?php echo (isset($_POST['carburant']) && $_POST['carburant'] == 'GPL') ? 'selected' : ''; ?>>GPL</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="image_url">URL de l'image</label>
                        <input type="url" id="image_url" name="image_url" placeholder="https://example.com/image.jpg" value="<?php echo isset($_POST['image_url']) ? htmlspecialchars($_POST['image_url']) : ''; ?>">
                    </div>

                    <div class="form-group">
                        <label for="description">Description</label>
                        <textarea id="description" name="description" placeholder="Décrivez la voiture..."><?php echo isset($_POST['description']) ? htmlspecialchars($_POST['description']) : ''; ?></textarea>
                    </div>

                    <div class="form-group">
                        <button type="submit" class="btn btn-success">Ajouter la voiture</button>
                        <a href="index.php" class="btn btn-info">Annuler</a>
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