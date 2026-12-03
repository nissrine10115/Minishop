<?php
// cart/panier.php : affichage du panier
session_start();
require_once __DIR__ . '/../config/connexion.php';
require_once __DIR__ . '/../includes/fonctions.php';

// Page protégée : il faut être connecté
if (!isset($_SESSION['utilisateur'])) {
    header('Location: /MiniShop/auth/login.php');
    exit;
}

// Le panier : [ id_produit => quantité ]
$panier   = $_SESSION['panier'] ?? [];
$produits = getProduitsPanier($pdo, $panier);

// Construire les lignes du panier (tableau de tableaux)
$lignes = [];
foreach ($produits as $p) {
    $quantite = $panier[$p['id']];
    $lignes[] = [
        'id'         => $p['id'],
        'nom'        => $p['nom'],
        'prix'       => (float) $p['prix'],
        'quantite'   => $quantite,
        'sous_total' => $p['prix'] * $quantite
    ];
}

// Total général, calculé avec des fonctions de tableaux
$total = array_sum(array_column($lignes, 'sous_total'));
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mon panier - MiniShop</title>
    <link rel="stylesheet" href="/MiniShop/css/style.css">
</head>
<body>

<div class="page-panier">
    <h2>Mon panier</h2>

    <?php if (!empty($_SESSION['erreur_panier'])): ?>
        <p class="message erreur"><?= e($_SESSION['erreur_panier']) ?></p>
        <?php unset($_SESSION['erreur_panier']); ?>
    <?php endif; ?>

    <?php if (empty($lignes)): ?>
        <p>Votre panier est vide.</p>
    <?php else: ?>
       <table class="table-panier tableau-panier">
    <thead>
        <tr>
            <th>Produit</th>
            <th>Prix unitaire</th>
            <th>Quantité</th>
            <th>Sous-total</th>
            <th>Actions</th>
        </tr>
    </thead>

    <tbody>
        <?php foreach ($lignes as $ligne): ?>
            <tr>
                <td><?= e($ligne['nom']) ?></td>
                <td><?= e(formaterPrix($ligne['prix'])) ?></td>

                <td>
                    <form class="form-quantite" method="post" action="/MiniShop/cart/update.php">
                        <input type="hidden" name="id_produit" value="<?= (int) $ligne['id'] ?>">
                        <input
                            type="number"
                            name="quantite"
                            value="<?= (int) $ligne['quantite'] ?>"
                            min="1"
                            class="champ-qte"
                        >
                        <button type="submit" class="bouton-panier bouton-ok">OK</button>
                    </form>
                </td>

                <td><?= e(formaterPrix($ligne['sous_total'])) ?></td>

                <td>
                    <form method="post" action="/MiniShop/cart/remove.php">
                        <input type="hidden" name="id_produit" value="<?= (int) $ligne['id'] ?>">
                        <button type="submit" class="bouton-panier bouton-retirer">Retirer</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>

        <tr class="ligne-total">
            <td colspan="3">Total général</td>
            <td><?= e(formaterPrix($total)) ?></td>
            <td></td>
        </tr>
    </tbody>
</table>
               <!-- Boutons : vider le panier et valider la commande -->
        <div class="actions-panier">
            <form method="post" action="/MiniShop/cart/clear.php">
                <button type="submit" class="bouton-panier bouton-vider">
                    Vider le panier
                </button>
            </form>

            <form method="post" action="/MiniShop/orders/checkout.php">
                <button type="submit" class="bouton-panier bouton-commander">
                    Valider la commande
                </button>
            </form>
        </div>
    <?php endif; ?>

 <p class="retour-achats">
    <a href="/MiniShop/index.php" class="bouton-panier bouton-retour">
        ← Continuer mes achats
    </a>
</p>
</div>

</body>
</html>