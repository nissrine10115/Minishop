<?php
// cart/update.php : modifier la quantité d'un produit du panier
// Rôle : reçoit (id_produit, quantite) depuis panier.php, met à jour
//        $_SESSION['panier'], puis retourne à la page du panier.

session_start();
require_once __DIR__ . '/../config/connexion.php';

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

// Données envoyées par le formulaire (converties en nombres entiers)
$idProduit = (int) ($_POST['id_produit'] ?? 0);
$quantite  = (int) ($_POST['quantite'] ?? 0);

// Adresse de retour (on pourra y ajouter un message d'erreur)
$retour = '/MiniShop/cart/panier.php';

// On ne modifie que si ce produit est bien dans le panier
if (isset($_SESSION['panier'][$idProduit])) {

    // Lire le stock réel dans la base
    $stmt = $pdo->prepare("SELECT stock FROM produits WHERE id = :id");
    $stmt->execute([':id' => $idProduit]);
    $stock = (int) $stmt->fetchColumn();

    // Si la quantité demandée dépasse le stock, on la limite au stock
    if ($quantite > $stock) {
        $quantite = $stock;
        $retour  .= '?erreur=stock';    // .= ajoute du texte à la fin
    }

    if ($quantite <= 0) {
        // Quantité nulle ou négative : on retire le produit du panier
        unset($_SESSION['panier'][$idProduit]);
    } else {
        // Sinon on remplace l'ancienne quantité par la nouvelle
        $_SESSION['panier'][$idProduit] = $quantite;
    }
}

// Retour à la page du panier
header('Location: ' . $retour);
exit;