<?php
// orders/checkout.php : validation de la commande
// POST : enregistre la commande, vide le panier, puis affiche la confirmation (GET ?commande=N)
session_start();
require_once __DIR__ . '/../config/connexion.php';
require_once __DIR__ . '/../includes/fonctions.php';

// Page protégée : il faut être connecté
if (!isset($_SESSION['utilisateur'])) {
    header('Location: /MiniShop/auth/login.php');
    exit;
}

// Le formulaire "Valider la commande" a été envoyé
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $panier = $_SESSION['panier'] ?? [];

    // Rien à commander : retour au panier
    if (empty($panier)) {
        header('Location: /MiniShop/cart/panier.php');
        exit;
    }

    try {
        $idCommande = creerCommande($pdo, (int) $_SESSION['utilisateur']['id'], $panier);
    } catch (RuntimeException $e) {
        // Problème prévu (stock insuffisant...) : on garde le panier et on affiche le message
        $_SESSION['erreur_panier'] = $e->getMessage();
        header('Location: /MiniShop/cart/panier.php');
        exit;
    }

    // Commande enregistrée : on vide le panier
    unset($_SESSION['panier']);

    // On affiche la confirmation (évite de renvoyer la commande si on recharge la page)
    header('Location: /MiniShop/orders/checkout.php?commande=' . $idCommande);
    exit;
}

// Affichage de la confirmation
$numero = (int) ($_GET['commande'] ?? 0);
if ($numero <= 0) {
    header('Location: /MiniShop/cart/panier.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Commande validée - MiniShop</title>
    <link rel="stylesheet" href="/MiniShop/css/style.css">
</head>
<body>

<h2>Merci pour votre commande !</h2>
<p class="message succes">Votre commande n° <?= $numero ?> a bien été enregistrée.</p>

<p><a href="/MiniShop/index.php">← Retour à la boutique</a></p>

</body>
</html>