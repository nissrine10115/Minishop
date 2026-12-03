
<?php

// Informations nécessaires pour accéder à MySQL
$host = "localhost";  // Adresse du serveur MySQL
$dbname = "minishop"; // Nom de notre base de données
$username = "root";   // Nom de l'utilisateur MySQL
$password ="Mysql111";       // Mot de passe MySQL (vide avec XAMPP par défaut)

// try : essayer d'établir la connexion
try {

    // Créer un objet PDO pour connecter PHP à MySQL
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8",
        $username,
        $password
    );

    // Configurer PDO pour détecter les erreurs sous forme d'exceptions
    $pdo->setAttribute(
         // Indique qu'on veut configurer le mode de gestion des erreurs de PDO.
        PDO::ATTR_ERRMODE,
         // Demande à PDO de générer une exception lorsqu'une erreur se produit.
        PDO::ERRMODE_EXCEPTION
    );

    // Afficher un message si la connexion réussit
    // echo "Connexion réussie !";

// catch : récupérer une éventuelle erreur de connexion
} catch (PDOException $e) {

    // Afficher le message d'erreur et arrêter le script
    die("Erreur de connexion : " . $e->getMessage());

}
