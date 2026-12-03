<?php
// products/creat.php : formulaire d'ajout d'un produit (le "Create" du CRUD)
session_start();
require_once __DIR__ . '/../config/connexion.php';
require_once __DIR__ . '/../includes/fonctions.php';

// Réservé à l'admin
if (!isset($_SESSION['utilisateur'])) {
    header('Location: /MiniShop/auth/login.php');
    exit;
}
if ($_SESSION['utilisateur']['role'] !== 'admin') {
    header('Location: /MiniShop/index.php');
    exit;
}

$erreurs = [];
$nom = $description = $image = '';
$prix = $stock = '';

// Le formulaire a-t-il été envoyé ?
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nom         = trim($_POST['nom'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $prix        = str_replace(',', '.', trim($_POST['prix'] ?? ''));
    $stock       = trim($_POST['stock'] ?? '');
    $image       = basename(trim($_POST['image'] ?? ''));   // basename : garde seulement le nom du fichier

    // Vérifications
    if ($nom === '') {
        $erreurs[] = "Le nom est obligatoire.";
    }
    if (!is_numeric($prix) || (float) $prix < 0) {
        $erreurs[] = "Le prix doit être un nombre positif.";
    }
    if (filter_var($stock, FILTER_VALIDATE_INT) === false || (int) $stock < 0) {
        $erreurs[] = "Le stock doit être un nombre entier positif.";
    }
    if ($image === '' || !file_exists(__DIR__ . '/../images/' . $image)) {
        $erreurs[] = "L'image doit être un fichier existant dans le dossier images.";
    }

    // Aucune erreur : on ajoute le produit
    if (empty($erreurs)) {
        ajouterProduit($pdo, $nom, $description, (float) $prix, (int) $stock, $image);
        header('Location: /MiniShop/products/read.php?msg=ajoute');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un produit - MiniShop</title>
    <link rel="stylesheet" href="/MiniShop/css/style.css">
</head>
<body>

<main class="formulaire-produit">
    <h2>Ajouter un produit</h2>
    <p class="sous-titre-formulaire">Complétez les informations du nouveau parfum</p>

    <?php foreach ($erreurs as $erreur): ?>
        <p class="message erreur"><?= e($erreur) ?></p>
    <?php endforeach; ?>

    <form method="post" action="" class="form-ajout-produit">

        <div class="champ-formulaire">
            <label for="nom">Nom du produit</label>
            <input
                type="text"
                id="nom"
                name="nom"
                value="<?= e($nom) ?>"
                placeholder="Ex : Rose Éternelle"
                required
            >
        </div>

        <div class="champ-formulaire">
            <label for="description">Description</label>
            <textarea
                id="description"
                name="description"
                rows="4"
                placeholder="Décrivez le parfum..."
            ><?= e($description) ?></textarea>
        </div>

        <div class="ligne-champs">
            <div class="champ-formulaire">
                <label for="prix">Prix (MAD)</label>
                <input
                    type="text"
                    id="prix"
                    name="prix"
                    value="<?= e($prix) ?>"
                    placeholder="Ex : 250"
                    required
                >
            </div>

            <div class="champ-formulaire">
                <label for="stock">Stock</label>
                <input
                    type="text"
                    id="stock"
                    name="stock"
                    value="<?= e($stock) ?>"
                    placeholder="Ex : 10"
                    required
                >
            </div>
        </div>

        <div class="champ-formulaire">
            <label for="image">Nom du fichier image</label>
            <input
                type="text"
                id="image"
                name="image"
                value="<?= e($image) ?>"
                placeholder="Ex : rose.png"
                required
            >
            <small>Le fichier doit déjà se trouver dans le dossier images.</small>
        </div>

        <div class="boutons-formulaire">
            <button type="submit" class="bouton-ajouter">Ajouter le produit</button>
            <a href="/MiniShop/products/read.php" class="bouton-annuler">Annuler</a>
        </div>

    </form>
</main>

</body>
</html>