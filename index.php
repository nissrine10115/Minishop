
<?php
session_start();

require_once 'config/connexion.php';
require_once 'includes/fonctions.php';

// Récupérer la recherche actuelle
$rechercheActuelle = trim($_GET['q'] ?? '');

// Enregistrer la dernière recherche
if ($rechercheActuelle !== '') {
    setcookie('derniere_recherche', $rechercheActuelle, [
        'expires' => time() + (30 * 24 * 60 * 60),
        'path' => '/',
        'httponly' => true,
        'samesite' => 'Lax'
    ]);
}

// Mot affiché dans le champ de recherche
$motCle = $rechercheActuelle !== '' ? $rechercheActuelle: ($_COOKIE['derniere_recherche'] ?? '');

// Produits à afficher
$produits = rechercherProduits($pdo, $rechercheActuelle);
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>MiniShop</title>
<link rel="stylesheet" href="css/style.css">
</head>

<body>

<?php require_once 'includes/header.php'; ?>

<h2>Nos produits</h2>
<?php if (($_GET['panier'] ?? '') === 'ok'): ?>
        <!-- Afficher le message de succès -->
    <p class="message succes">Produit ajouté au panier.</p>
<?php elseif (($_GET['panier'] ?? '') === 'stock'): ?>
        <!-- Afficher le message d'erreur -->
    <p class="message erreur">Stock insuffisant pour ce produit.</p>
<?php endif; ?>
   
<!-- Conteneur qui regroupe tous les produits -->
<div class="products-container">

    <?php foreach ($produits as $produit) { ?>

        <!-- Carte individuelle du produit -->
<div class="product-card" onclick="ouvrirPopup(this.querySelector('button'))">
            <!-- Image du produit -->
            <img src="images/<?php echo $produit['image']; ?>"
                 alt="<?php echo $produit['nom']; ?>">

            <!-- Nom du produit -->
            <h3><?php echo $produit['nom']; ?></h3>

            <!-- Description du produit -->
            <p><?php echo $produit['description']; ?></p>
            <!-- Prix du produit -->
            <p class="price">
                <?php echo $produit['prix']; ?> DH
            </p>

            <!-- Stock disponible -->
            <p>Stock : <?php echo $produit['stock']; ?></p>

            <!-- Bouton pour consulter les détails -->
           <button
    onclick="ouvrirPopup(this)"
    data-nom="<?php echo htmlspecialchars($produit['nom']); ?>"
    data-id="<?= (int)$produit['id'] ?>"
    data-description="<?php echo htmlspecialchars($produit['description']); ?>"
    data-prix="<?php echo $produit['prix']; ?>"
    data-stock="<?php echo $produit['stock']; ?>"
    data-image="<?php echo htmlspecialchars($produit['image']); ?>"
>
Voir détails
</button>
 <form method="post" action="/MiniShop/cart/add.php" onclick="event.stopPropagation()">
                <input type="hidden" name="id_produit" value="<?php echo (int) $produit['id']; ?>">
                <button type="submit" class="btn-panier">🛒 Ajouter au panier</button>
            </form>
        </div>
        <?php } ?>
        </div>

<!-- Fenêtre popup des détails du produit -->
<div id="productModal" class="modal">

    <div class="modal-content">

        <span id="closeModal" onclick="fermerPopup()">&times;</span>

        <h2 id="modalNom">Nom du produit</h2>

        <img id="modalImage" src="" alt="">

       <div class="modal-infos">

    <p id="modalDescription">Description du produit</p>

    <p id="modalPrix">Prix du produit</p>

    <p id="modalStock">Stock disponible</p>

</div>

    </div>

</div>


<!-- Relier le fichier JavaScript -->
<script src="js/script.js"></script>

</body>

</html>
