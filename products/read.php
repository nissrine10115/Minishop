<?php
// products/read.php : page admin, liste des produits (le "Read" du CRUD)
session_start();
require_once __DIR__ . '/../config/connexion.php';
require_once __DIR__ . '/../includes/fonctions.php';

// Il faut être connecté
if (!isset($_SESSION['utilisateur'])) {
    header('Location: /MiniShop/auth/login.php');
    exit;
}

// Il faut être admin
if ($_SESSION['utilisateur']['role'] !== 'admin') {
    header('Location: /MiniShop/index.php');
    exit;
}

// Tous les produits (la fonction renvoie tout quand le mot-clé est vide)
$produits = rechercherProduits($pdo, '');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des produits - MiniShop</title>
    <link rel="stylesheet" href="/MiniShop/css/style.css">
</head>
<body>

<main class="gestion-produits">
    <h2>Gestion des produits</h2>

    <?php if (($_GET['msg'] ?? '') === 'ajoute'): ?>
        <p class="message succes">Produit ajouté.</p>
    <?php elseif (($_GET['msg'] ?? '') === 'modifie'): ?>
        <p class="message succes">Produit modifié.</p>
    <?php elseif (($_GET['msg'] ?? '') === 'supprime'): ?>
        <p class="message succes">Produit supprimé.</p>
    <?php endif; ?>

    <div class="actions-gestion">
        <a class="bouton-gestion" href="/MiniShop/products/creat.php">+ Ajouter un produit</a>
        <a class="bouton-gestion bouton-retour" href="/MiniShop/index.php">← Retour à la boutique</a>
    </div>

    <div class="tableau-conteneur">
        <table class="tableau-produits">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nom</th>
                    <th>Prix</th>
                    <th>Stock</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($produits as $produit): ?>
                <tr>
                    <td><?= (int) $produit['id'] ?></td>
                    <td><?= e($produit['nom']) ?></td>
                    <td><?= formaterPrix((float) $produit['prix']) ?></td>
                    <td><?= (int) $produit['stock'] ?></td>
                    <td class="actions-tableau">
                        <a class="lien-modifier"
                           href="/MiniShop/products/update.php?id=<?= (int) $produit['id'] ?>">
                            Modifier
                        </a>

                        <form method="post"
                              action="/MiniShop/products/delete.php"
                              onsubmit="return confirm('Supprimer ce produit ?');">
                            <input type="hidden" name="id" value="<?= (int) $produit['id'] ?>">
                            <button class="bouton-supprimer" type="submit">Supprimer</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</main>
</body>
</html>