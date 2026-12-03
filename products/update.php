<?php
// products/update.php : formulaire de modification d'un produit (le "Update" du CRUD)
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

// Numéro du produit à modifier (dans l'adresse, ou dans le formulaire envoyé)
$id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);

// Lire le produit dans la base ; s'il n'existe pas, retour à la liste
$produit = getProduitParId($pdo, $id);
if (!$produit) {
    header('Location: /MiniShop/products/read.php');
    exit;
}

$erreurs = [];

// Valeurs affichées au départ dans le formulaire : celles de la base
$nom         = (string) $produit['nom'];
$description = (string) ($produit['description'] ?? '');
$prix        = (string) $produit['prix'];
$stock       = (string) $produit['stock'];
$image       = (string) ($produit['image'] ?? '');

// Le formulaire a-t-il été envoyé ?
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nom         = trim($_POST['nom'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $prix        = str_replace(',', '.', trim($_POST['prix'] ?? ''));
    $stock       = trim($_POST['stock'] ?? '');
    $image       = basename(trim($_POST['image'] ?? ''));

    // Vérifications (les mêmes que pour l'ajout)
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

    // Aucune erreur : on modifie le produit
    if (empty($erreurs)) {
        modifierProduit($pdo, $id, $nom, $description, (float) $prix, (int) $stock, $image);
        header('Location: /MiniShop/products/read.php?msg=modifie');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier un produit - MiniShop</title>
    <link rel="stylesheet" href="/MiniShop/css/style.css">
</head>
<body>
    
<main class="formulaire-produit">
    <h2>Modifier un produit</h2>
    <p class="sous-titre-formulaire">Modifiez les informations du produit</p>

    <?php foreach ($erreurs as $erreur): ?>
        <p class="message erreur"><?= e($erreur) ?></p>
    <?php endforeach; ?>

    <form method="post" action="" class="form-ajout-produit">

        <!-- Conserve l'identifiant du produit à modifier -->
        <input type="hidden" name="id" value="<?= $id ?>">

        <div class="champ-formulaire">
            <label for="nom">Nom du produit</label>
            <input
                type="text"
                id="nom"
                name="nom"
                value="<?= e($nom) ?>"
                required
            >
        </div>

        <div class="champ-formulaire">
            <label for="description">Description</label>
            <textarea
                id="description"
                name="description"
                rows="4"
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
                required
            >
            <small>Le fichier doit déjà se trouver dans le dossier images.</small>
        </div>

        <div class="boutons-formulaire">
            <button type="submit" class="bouton-ajouter">Enregistrer les modifications</button>
            <a href="/MiniShop/products/read.php" class="bouton-annuler">Annuler</a>
        </div>

    </form>
</main>

</body>
</html>