<?php
// cart/add.php : ajouter un produit au panier
session_start();
require_once __DIR__ . '/../config/connexion.php';

// Page protégée : il faut être connecté
if (!isset($_SESSION['utilisateur'])) {
    header('Location: /MiniShop/auth/login.php');
    exit;
}

// On accepte seulement un formulaire envoyé (POST)
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /MiniShop/index.php');
    exit;
}

// Numéro du produit demandé (converti en nombre entier)
$idProduit = (int) ($_POST['id_produit'] ?? 0);

// Vérifier que ce produit existe vraiment dans la base
$stmt = $pdo->prepare("SELECT id, stock FROM produits WHERE id = :id");
$stmt->execute([':id' => $idProduit]);
$produit = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$produit) {
    header('Location: /MiniShop/index.php');
    exit;
}

// Créer le panier s'il n'existe pas encore
// Format : [ id_produit => quantité ]
if (!isset($_SESSION['panier'])) {
    $_SESSION['panier'] = [];
}

// Quantité déjà dans le panier pour ce produit (0 si absent)
$quantiteActuelle = $_SESSION['panier'][$idProduit] ?? 0;

if ($quantiteActuelle + 1 > $produit['stock']) {
    // On ne dépasse pas le stock disponible
    header('Location: /MiniShop/index.php?panier=stock');
} else {
    $_SESSION['panier'][$idProduit] = $quantiteActuelle + 1;
    header('Location: /MiniShop/index.php?panier=ok');
}
exit;