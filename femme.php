
<?php
session_start();

require_once 'config/connexion.php';
require_once 'includes/fonctions.php';
    $motCle = trim($_GET['q'] ?? '');

$produits = rechercherProduitsParCategorie($pdo, 'Femme');
?>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Parfums Femme - MiniShop</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php require_once 'includes/header.php'; ?>


<h2>Nos parfums Femme</h2>

<div class="products-container">



<?php foreach ($produits as $produit): ?>

    <div class="product-card"
         onclick="ouvrirPopup(this.querySelector('.btn-details'))">

        <!-- Image du produit -->
        <img
            src="images/<?= e($produit['image']) ?>"
            alt="<?= e($produit['nom']) ?>"
        >

        <!-- Nom -->
        <h3><?= e($produit['nom']) ?></h3>

        <!-- Description -->
        <p><?= e($produit['description']) ?></p>

        <!-- Prix -->
        <p class="price">
            <?= formaterPrix((float)$produit['prix']) ?>
        </p>

        <!-- Stock -->
        <p>Stock : <?= (int)$produit['stock'] ?></p>

        <!-- Bouton détails -->
        <button
            type="button"
            class="btn-details"
            onclick="event.stopPropagation(); ouvrirPopup(this)"
            data-nom="<?= e($produit['nom']) ?>"
            data-id="<?= (int)$produit['id'] ?>"
            data-description="<?= e($produit['description']) ?>"
            data-prix="<?= e((string)$produit['prix']) ?>"
            data-stock="<?= (int)$produit['stock'] ?>"
            data-image="<?= e($produit['image']) ?>"
        >
            Détails
        </button>

        <!-- Ajouter au panier -->
        <form action="/MiniShop/cart/add.php" method="POST"
              onclick="event.stopPropagation()">

            <input
                type="hidden"
                name="id_produit"
                value="<?= (int)$produit['id'] ?>"
            >

            <button type="submit" class="btn-panier">
                🛒 Ajouter au panier
            </button>

        </form>

    </div>

<?php endforeach; ?>

<div id="productModal" class="modal">

    <div class="modal-content">

        <span id="closeModal" onclick="fermerPopup()">&times;</span>

        <h2 id="modalNom">Nom du produit</h2>

        <img id="modalImage" src="" alt="">

        <p id="modalDescription">Description du produit</p>

        <p id="modalPrix">Prix du produit</p>

        <p id="modalStock">Stock disponible</p>

    </div>

</div>


<!-- Relier le fichier JavaScript -->
<script src="js/script.js"></script>

</div>

</body>
</html>
