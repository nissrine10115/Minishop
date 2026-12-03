// Fonction pour ouvrir la popup avec les informations du produit
function ouvrirPopup(bouton) {

    // Récupérer les informations du bouton
    let id = parseInt(bouton.dataset.id);
    let nom = bouton.dataset.nom;
    let description = bouton.dataset.description;
    let prix = bouton.dataset.prix;
    let stock = bouton.dataset.stock;
    let image = bouton.dataset.image;

    // Afficher les informations dans la popup
    document.getElementById("modalNom").textContent = nom;
    document.getElementById("modalDescription").textContent = description;
    document.getElementById("modalPrix").textContent = "Prix : " + prix + " DH";
    document.getElementById("modalStock").textContent = "Stock : " + stock;

    // Afficher la photo
    document.getElementById("modalImage").src = "images/" + image;
     // Enregistrer le produit consulté
    enregistrerProduitConsulte(id);

    // Ouvrir la popup
    document.getElementById("productModal").style.display = "block";
}
// Fonction pour fermer la popup
function fermerPopup() {

    // Récupérer la fenêtre popup
    let popup = document.getElementById("productModal");

    // Cacher la popup
    popup.style.display = "none";
}

// Appliquer le thème choisi
function appliquerTheme(theme) {
    document.body.classList.toggle(
        "theme-sombre",
        theme === "sombre"
    );
}

// Changer le thème et enregistrer le choix
function changerTheme() {

    let themeActuel = document.body.classList.contains("theme-sombre")
        ? "sombre"
        : "clair";

    let nouveauTheme = themeActuel === "clair"
        ? "sombre"
        : "clair";

    // Enregistrer le choix pendant 30 jours
    document.cookie = "theme=" + nouveauTheme +
        "; max-age=2592000; path=/; SameSite=Lax";

    appliquerTheme(nouveauTheme);
}

// Récupérer le thème enregistré
function chargerTheme() {

    let cookies = document.cookie.split("; ");

    let cookieTheme = cookies.find(c => c.startsWith("theme="));

    let theme = cookieTheme
        ? cookieTheme.split("=")[1]
        : "clair";

    appliquerTheme(theme);
}

// Charger le thème au démarrage
document.addEventListener("DOMContentLoaded", chargerTheme);

function enregistrerProduitConsulte(id) {

    // Récupérer les produits déjà enregistrés
    let cookie = document.cookie
        .split("; ")
        .find(c => c.startsWith("derniers_produits="));

    let produits = cookie
        ? JSON.parse(decodeURIComponent(cookie.split("=")[1]))
        : [];

    // Retirer le produit s'il existe déjà
    produits = produits.filter(produit => produit !== id);

    // Ajouter le produit en première position
    produits.unshift(id);

    // Garder seulement les 3 derniers
    produits = produits.slice(0, 3);

    // Enregistrer le cookie pendant 30 jours
    document.cookie = "derniers_produits=" +
        encodeURIComponent(JSON.stringify(produits)) +
        "; max-age=2592000; path=/; SameSite=Lax";
}
