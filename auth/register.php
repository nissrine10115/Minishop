<?php
// auth/register.php : page d'inscription
session_start();
require_once __DIR__ . '/../config/connexion.php';
require_once __DIR__ . '/../includes/fonctions.php';

$erreur = '';
$nom = '';
$email = '';

// Le formulaire a-t-il été envoyé ?
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nom   = trim($_POST['nom'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $mdp   = $_POST['mot_de_passe'] ?? '';

    // Vérifications
    if ($nom === '' || $email === '' || $mdp === '') {
        $erreur = "Tous les champs sont obligatoires.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreur = "L'adresse e-mail n'est pas valide.";
    } elseif (strlen($mdp) < 6) {
        $erreur = "Le mot de passe doit contenir au moins 6 caractères.";
    } else {
        // Cet e-mail existe-t-il déjà ?
        $stmt = $pdo->prepare("SELECT id FROM utilisateurs WHERE email = :email");
        $stmt->execute([':email' => $email]);

        if ($stmt->fetch()) {
            $erreur = "Cet e-mail est déjà utilisé.";
        } else {
            // Hacher le mot de passe (jamais en clair dans la base)
            $hash = password_hash($mdp, PASSWORD_DEFAULT);

            // Enregistrer l'utilisateur (rôle "client" par défaut)
            $stmt = $pdo->prepare(
                "INSERT INTO utilisateurs (nom, email, mot_de_passe)
                 VALUES (:nom, :email, :mdp)"
            );
            $stmt->execute([
                ':nom'   => $nom,
                ':email' => $email,
                ':mdp'   => $hash
            ]);

            // Aller vers la page de connexion
            header('Location: login.php?inscrit=1');
            exit;
        }
    }
} //ici
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Inscription - MiniShop</title>
    <link rel="stylesheet" href="/MiniShop/css/style.css">
</head>
<body>

<div class="form-box">
    <h2>Créer un compte</h2>

    <?php if ($erreur !== ''): ?>
        <p class="erreur"><?= e($erreur) ?></p>
    <?php endif; ?>

    <form method="post">
        <label>Nom</label>
        <input type="text" name="nom" value="<?= e($nom) ?>">

        <label>E-mail</label>
        <input type="email" name="email" value="<?= e($email) ?>">

        <label>Mot de passe</label>
        <input type="password" name="mot_de_passe">

        <button type="submit">S'inscrire</button>
    </form>

    <p>Déjà un compte ? <a href="login.php">Se connecter</a></p>
</div>

</body>
</html>