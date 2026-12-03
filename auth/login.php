<?php
// auth/login.php : page de connexion
session_start();
require_once __DIR__ . '/../config/connexion.php';
require_once __DIR__ . '/../includes/fonctions.php';

$erreur = '';
$email = '';

// Si l'e-mail a été mémorisé, on le retrouve dans le cookie (lecture avec vérification d'existence)
if (isset($_COOKIE['email_memorise'])) {
    $email = $_COOKIE['email_memorise'];
}

// Le formulaire a-t-il été envoyé ?
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = strtolower(trim($_POST['email'] ?? ''));
    $mdp   = $_POST['mot_de_passe'] ?? '';

    // Chercher l'utilisateur avec cet e-mail
    $stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE email = :email");
    $stmt->execute([':email' => $email]);
    $utilisateur = $stmt->fetch(PDO::FETCH_ASSOC);

    // L'utilisateur existe ET le mot de passe correspond au hash ?
    if ($utilisateur && password_verify($mdp, $utilisateur['mot_de_passe'])) {

        // Nouvel identifiant de session (sécurité)
        session_regenerate_id(true);

        // Garder les infos de l'utilisateur dans la session (sans le mot de passe)
        $_SESSION['utilisateur'] = [
            'id'    => $utilisateur['id'],
            'nom'   => $utilisateur['nom'],
            'email' => $utilisateur['email'],
            'role'  => $utilisateur['role']
        ];


        // Cookie "Se souvenir de mon e-mail"
        if (isset($_POST['souvenir'])) {
            // Case cochée : on mémorise l'e-mail pendant 30 jours
            setcookie('email_memorise', $email, [
                'expires'  => time() + 30 * 24 * 3600,
                'path'     => '/MiniShop/',
                'httponly' => true,
                'samesite' => 'Lax',
            ]);
        } else {
            // Case décochée : on supprime le cookie (date d'expiration dans le passé)
            setcookie('email_memorise', '', [
                'expires'  => time() - 3600,
                'path'     => '/MiniShop/',
                'httponly' => true,
                'samesite' => 'Lax',
            ]);
        }


        // Aller vers la boutique
        header('Location: /MiniShop/index.php');
        exit;

    } else {
        $erreur = "E-mail ou mot de passe incorrect.";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Connexion - MiniShop</title>
    <link rel="stylesheet" href="/MiniShop/css/style.css">
</head>
<body>

<div class="form-box">
    <h2>Connexion</h2>
    <?php if (isset($_GET['inscrit'])): ?>
        <p class="succes">Inscription réussie, vous pouvez vous connecter.</p>
    <?php endif; ?>

    <?php if ($erreur !== ''): ?>
        <p class="erreur"><?= e($erreur) ?></p>
    <?php endif; ?>

    <form method="post">
        <label>E-mail</label>
        <input type="email" name="email" value="<?= e($email) ?>">

        <label>Mot de passe</label>
        <input type="password" name="mot_de_passe">
        
        <label>
            <input type="checkbox" name="souvenir" style="width:auto;"
                   <?= isset($_COOKIE['email_memorise']) ? 'checked' : '' ?>>
            Se souvenir de mon e-mail
        </label>

        <button type="submit">Se connecter</button>
    </form>

    <p>Pas encore de compte ? <a href="register.php">S'inscrire</a></p>
</div>

</body>
</html>