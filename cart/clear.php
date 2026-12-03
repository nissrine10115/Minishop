<?php
// cart/clear.php : vider tout le panier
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

// Supprimer tout le panier d'un coup
unset($_SESSION['panier']);

// Retour à la page du panier (il sera vide)
header('Location: /MiniShop/cart/panier.php');
exit;