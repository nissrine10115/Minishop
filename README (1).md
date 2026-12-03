# MiniShop – Mini-projet PHP 8

Boutique de parfums en ligne : catalogue, recherche, panier, commandes et espace d'administration.

Réalisé par **Nissrine EL KOUH** – Licence IDAI, FST Tanger (2026/2027)

## Aperçu

![Page d'accueil](screenshots/accueil.png)
![Détails d'un produit](screenshots/popup.png)
![Panier](screenshots/panier.png)
![Gestion des produits](screenshots/gestion.png)

## Technologies

PHP 8, MySQL / MariaDB avec PDO, HTML, CSS, JavaScript.

## Installation

1. Installer XAMPP (PHP 8.x + MySQL/MariaDB), puis démarrer **Apache** et **MySQL**.
2. Copier le dossier du projet dans `C:\xampp\htdocs\`.
   Le dossier doit s'appeler exactement **`MiniShop`** (les liens du site en dépendent).
3. Ouvrir `http://localhost/phpmyadmin`, cliquer sur l'onglet **Importer**,
   choisir le fichier `minishop.sql`, puis cliquer sur **Importer**.
   Le fichier crée lui-même la base `minishop`, ses tables et les données de test.
4. La connexion utilise l'utilisateur `root` **sans mot de passe** (réglage par défaut de XAMPP).
   Si votre MySQL a un mot de passe, modifier la ligne `$password` dans `config/connexion.php`.
5. Ouvrir `http://localhost/MiniShop/`.

## Comptes de test

| Rôle   | E-mail               | Mot de passe |
|--------|----------------------|--------------|
| Admin  | admin@minishop.ma    | admin123     |
| Client | client@minishop.ma   | client123    |

## Fonctionnalités réalisées

**Authentification (sessions)**
- Inscription, connexion et déconnexion.
- Pages protégées (panier, commandes) : redirection vers la connexion si l'utilisateur n'est pas connecté.
- Informations de l'utilisateur conservées dans `$_SESSION`.
- Régénération de l'identifiant de session à la connexion, destruction complète de la session à la déconnexion.

**Catalogue (PDO)**
- Liste des produits lue depuis la base de données.
- Recherche par mot-clé, insensible à la casse, dans le nom et la description.
- Pages Homme et Femme.
- Fenêtre de détails d'un produit (popup).

**Gestion des produits (rôle admin)**
- Ajouter, modifier et supprimer un produit.
- Slug généré automatiquement à partir du nom, avec contrôle d'unicité.
- Un produit déjà commandé ne peut pas être supprimé.

**Panier (sessions + tableaux)**
- Ajouter un produit, modifier la quantité, retirer un produit, vider le panier.
- Panier stocké dans `$_SESSION['panier']` sous la forme `id_produit => quantité`.
- Détail du panier avec sous-totaux et total général calculé avec des fonctions de tableaux.
- Validation de la commande avec une **transaction PDO** : enregistrement dans
  `commandes` et `lignes_commande`, mise à jour du stock, puis vidage du panier.

**Cookies**
- Thème clair / sombre mémorisé 30 jours.
- Dernière recherche mémorisée.
- Option « Se souvenir de mon e-mail » sur la page de connexion
  (`setcookie()` avec expiration, chemin, `httponly` et `samesite`).

**Sécurité**
- Mots de passe hachés avec `password_hash()` / `password_verify()`.
- Requêtes préparées PDO contre les injections SQL.

## Structure du projet

| Dossier / fichier | Rôle |
|---|---|
| `config/` | connexion à la base de données (PDO, mode exceptions) |
| `includes/` | fonctions réutilisables (accès aux données, formatage, protection XSS) |
| `auth/` | inscription, connexion, déconnexion |
| `cart/` | panier (ajout, modification, retrait, vidage) |
| `orders/` | validation de la commande |
| `products/` | gestion des produits : liste, ajout, modification, suppression (admin) |
| `css/`, `js/`, `images/` | présentation, scripts, photos des parfums |
| `minishop.sql` | structure de la base et données de test |
