<?php
// cart/remove.php : retirer un produit du panier
session_start();

// Page protégée : il faut être connecté
if (!isset($_SESSION['utilisateur'])) {
    header('Location: /MiniShop/auth/login.php');
    exit;
}

// On accepte seulement un formulaire envoyé (POST)
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /MiniShop/cart/panier.php');
    exit;
}

// Numéro du produit à retirer (converti en nombre entier)
$idProduit = (int) ($_POST['id_produit'] ?? 0);

// Supprimer ce produit du panier
unset($_SESSION['panier'][$idProduit]);

// Retour à la page du panier
header('Location: /MiniShop/cart/panier.php');
exit;