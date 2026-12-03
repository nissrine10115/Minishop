<?php
// auth/logout.php : déconnexion

/*Retrouve la session du visiteur. 
Cela peut sembler étrange de démarrer une session 
pour la détruire, mais PHP doit d'abord la « charger »
pour savoir laquelle effacer.*/
session_start();
// 1. Vider toutes les données de la session
/*Remplace $_SESSION par un tableau vide [].
 Les informations de l'utilisateur et le panier
  disparaissent de la mémoire du script. 
  C'est comme vider un tiroir.*/

$_SESSION = [];

// 2. Supprimer le cookie de session dans le navigateur
if (ini_get('session.use_cookies')) {
    $p = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
              $p['path'], $p['domain'], $p['secure'], $p['httponly']);
}

// 3. Détruire la session sur le serveur
session_destroy();

// 4. Retour à la boutique
header('Location: /MiniShop/index.php');
exit;