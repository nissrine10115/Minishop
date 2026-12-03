<?php
// products/delete.php : suppression d'un produit (le "Delete" du CRUD)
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

// On accepte seulement un formulaire envoyé (POST), jamais un simple lien
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /MiniShop/products/read.php');
    exit;
}

// Numéro du produit à supprimer (converti en nombre entier)
$id = (int) ($_POST['id'] ?? 0);

// Supprimer, puis retourner à la liste avec le bon message
if (supprimerProduit($pdo, $id)) {
    header('Location: /MiniShop/products/read.php?msg=supprime');
} else {
    header('Location: /MiniShop/products/read.php?msg=impossible');
}
exit;