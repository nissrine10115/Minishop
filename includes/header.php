

    <!-- En-tête du site --><!--contient l'en-tête du site. -->
<header class="site-header">

    <div class="logo">
<h1>Minishop</h1>     
  <p>PARFUMERIE</p> 
    </div>

    <!-- Recherche (à gauche de l'en-tête) -->
    <form class="barre-recherche" method="get" action="/MiniShop/index.php">
        <input type="text" name="q" value="<?= e($motCle) ?>" placeholder="Rechercher un parfum…">
        <button type="submit" title="Rechercher">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="11" cy="11" r="7"/>
                <line x1="16.5" y1="16.5" x2="21" y2="21"/>
            </svg>
        </button>
    </form>

    <!-- Icônes -->
    <div class="header-icons">

    <!-- Compte : connexion ou déconnexion -->
        <?php if (isset($_SESSION['utilisateur'])): ?>
        <span class="bonjour">Bonjour <?= e($_SESSION['utilisateur']['nom']) ?></span>

        <?php if ($_SESSION['utilisateur']['role'] === 'admin'): ?>
<a href="/MiniShop/products/read.php" class="lien-gestion">Gestion produits</a>   
     <?php endif; ?>

        <a href="/MiniShop/auth/logout.php" class="lien-deconnexion">Déconnexion</a>
    <?php else: ?>
        <a href="/MiniShop/auth/login.php" title="Se connecter">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="8" r="4"/>
                <path d="M4 21c0-4.4 3.6-8 8-8s8 3.6 8 8"/>
            </svg>
        </a>
    <?php endif; ?>
    <!-- Bouton de changement de thème -->
<button type="button"   class="bouton-theme" onclick="changerTheme()" title="Changer le thème">
      Thème
</button>

    <!-- Panier -->
    <a href="/MiniShop/cart/panier.php" title="Panier" class="icone-panier">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
            <path d="M6 8h12l1 13H5L6 8z"/>
            <path d="M9 8V6a3 3 0 0 1 6 0v2"/>
        </svg>
    </a>

</div>

</header>
<!-- Menu de navigation -->
 <nav class="navbar">

    <a href="index.php">Accueil</a>
    <a href="homme.php">Homme</a>
    <a href="femme.php">Femme</a>

</nav>