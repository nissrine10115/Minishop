<?php

// Protège le texte avant de l'afficher (contre XSS)
function e(?string $texte): string {
    return htmlspecialchars($texte ?? '', ENT_QUOTES, 'UTF-8');
}

// Formate un prix : 1250 -> "1 250,00 MAD"
function formaterPrix(float $prix): string {
    return number_format($prix, 2, ',', ' ') . ' MAD';
}

// Récupère dans la base les produits qui sont dans le panier
function getProduitsPanier(PDO $pdo, array $panier): array {
    if (empty($panier)) {
        return [];
    }
    $ids = array_keys($panier);                                // les id des produits du panier
    $marques = implode(',', array_fill(0, count($ids), '?'));  // "?,?,?"
    $stmt = $pdo->prepare("SELECT * FROM produits WHERE id IN ($marques)");
    $stmt->execute($ids);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Recherche des produits par mot-clé (nom ou description, sans tenir compte des majuscules)
function rechercherProduits(PDO $pdo, string $motCle): array {
    // Enlever les espaces au début et à la fin du mot saisi
    $motCle = trim($motCle);

    // Si rien n'est saisi, on renvoie tous les produits
    if ($motCle === '') {
        $stmt = $pdo->query("SELECT * FROM produits");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Les % signifient "n'importe quel texte avant ou après le mot"
    $motif = '%' . $motCle . '%';

    // Requête préparée : le mot saisi n'est jamais collé directement dans le SQL
    $stmt = $pdo->prepare(
        "SELECT * FROM produits
         WHERE LOWER(nom) LIKE LOWER(:mot_nom)
            OR LOWER(description) LIKE LOWER(:mot_description)"
    );
    $stmt->execute([
        ':mot_nom'         => $motif,
        ':mot_description' => $motif,
    ]);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);

}


function rechercherProduitsParCategorie(
    PDO $pdo,
    string $categorie
): array {

    $stmt = $pdo->prepare(
        "SELECT * FROM produits WHERE categorie = :categorie"
    );

    $stmt->execute([':categorie' => $categorie]);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Transforme un nom en slug : "Clé USB 64 Go" -> "cle-usb-64-go"
function genererSlug(string $texte): string {
    // Lettres accentuées et leur version sans accent
    $accents = [
        'à' => 'a', 'â' => 'a', 'ä' => 'a',
        'é' => 'e', 'è' => 'e', 'ê' => 'e', 'ë' => 'e',
        'î' => 'i', 'ï' => 'i',
        'ô' => 'o', 'ö' => 'o',
        'ù' => 'u', 'û' => 'u', 'ü' => 'u',
        'ç' => 'c', 'œ' => 'oe', 'æ' => 'ae',
    ];

    $texte = mb_strtolower(trim($texte), 'UTF-8');   // minuscules
    $texte = strtr($texte, $accents);                // enlever les accents
    $texte = preg_replace('/[^a-z0-9]+/', '-', $texte);  // tout le reste devient un "-"
    return trim($texte, '-');                        // pas de "-" au début ni à la fin
}

// Ajoute un produit dans la base (le slug est généré automatiquement)
function ajouterProduit(PDO $pdo, string $nom, string $description, float $prix, int $stock, string $image): void {
    $slug = genererSlug($nom);

    // Le slug doit être unique : si il existe déjà, on ajoute -2, -3...
    $base = $slug;
    $numero = 2;
    $verif = $pdo->prepare("SELECT COUNT(*) FROM produits WHERE slug = :slug");
    while (true) {
        $verif->execute([':slug' => $slug]);
        if ((int) $verif->fetchColumn() === 0) {
            break;                       // ce slug est libre
        }
        $slug = $base . '-' . $numero;
        $numero++;
    }

    $stmt = $pdo->prepare(
        "INSERT INTO produits (nom, slug, description, prix, stock, image)
         VALUES (:nom, :slug, :description, :prix, :stock, :image)"
    );
    $stmt->execute([
        ':nom'         => $nom,
        ':slug'        => $slug,
        ':description' => $description,
        ':prix'        => $prix,
        ':stock'       => $stock,
        ':image'       => $image,
    ]);
}

// Récupère un seul produit grâce à son id (renvoie false s'il n'existe pas)
function getProduitParId(PDO $pdo, int $id): array|false {
    $stmt = $pdo->prepare("SELECT * FROM produits WHERE id = :id");
    $stmt->execute([':id' => $id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

// Modifie un produit (le slug est régénéré à partir du nouveau nom)
function modifierProduit(PDO $pdo, int $id, string $nom, string $description, float $prix, int $stock, string $image): void {
    $slug = genererSlug($nom);

    // Le slug doit rester unique, mais on ignore ce produit lui-même (id <> :id)
    $base = $slug;
    $numero = 2;
    $verif = $pdo->prepare("SELECT COUNT(*) FROM produits WHERE slug = :slug AND id <> :id");
    while (true) {
        $verif->execute([':slug' => $slug, ':id' => $id]);
        if ((int) $verif->fetchColumn() === 0) {
            break;                       // ce slug est libre
        }
        $slug = $base . '-' . $numero;
        $numero++;
    }

    $stmt = $pdo->prepare(
        "UPDATE produits
         SET nom = :nom, slug = :slug, description = :description,
             prix = :prix, stock = :stock, image = :image
         WHERE id = :id"
    );
    $stmt->execute([
        ':nom'         => $nom,
        ':slug'        => $slug,
        ':description' => $description,
        ':prix'        => $prix,
        ':stock'       => $stock,
        ':image'       => $image,
        ':id'          => $id,
    ]);
}


// Supprime un produit. Renvoie true si c'est fait, false si c'est impossible
// (impossible quand le produit figure déjà dans une commande)
function supprimerProduit(PDO $pdo, int $id): bool {
    try {
        $stmt = $pdo->prepare("DELETE FROM produits WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return true;
    } catch (PDOException $e) {
        // Code 23000 = contrainte de clé étrangère : le produit est lié à une commande
        if ($e->getCode() === '23000') {
            return false;
        }
        throw $e;   // toute autre erreur est relancée, on ne la cache pas
    }
}








// Enregistre une commande dans la base avec une TRANSACTION.
// Renvoie le numéro de la commande, ou lance une RuntimeException si le stock est insuffisant.
function creerCommande(PDO $pdo, int $idUtilisateur, array $panier): int {

    // Début de la transaction : tout ce qui suit réussit en bloc, ou rien n'est enregistré
    $pdo->beginTransaction();

    try {
        // Lire les produits du panier. FOR UPDATE les verrouille le temps de la transaction
        $ids = array_keys($panier);
        $marques = implode(',', array_fill(0, count($ids), '?'));   // "?,?,?"
        $stmt = $pdo->prepare("SELECT id, nom, prix, stock FROM produits WHERE id IN ($marques) FOR UPDATE");
        $stmt->execute($ids);
        $produits = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if (count($produits) !== count($ids)) {
            throw new RuntimeException("Un produit du panier n'existe plus.");
        }

        // Vérifier le stock et calculer le total
        $total = 0;
        foreach ($produits as $p) {
            $quantite = (int) $panier[$p['id']];
            if ($quantite > (int) $p['stock']) {
                throw new RuntimeException("Stock insuffisant pour : " . $p['nom']);
            }
            $total += $p['prix'] * $quantite;
        }

        // 1) Créer la commande
        $stmt = $pdo->prepare("INSERT INTO commandes (id_utilisateur, total) VALUES (:utilisateur, :total)");
        $stmt->execute([
            ':utilisateur' => $idUtilisateur,
            ':total'       => round($total, 2),
        ]);
        $idCommande = (int) $pdo->lastInsertId();   // numéro de la commande qu'on vient de créer

        // 2) Créer une ligne par produit, et diminuer le stock
        $ajoutLigne = $pdo->prepare(
            "INSERT INTO lignes_commande (id_commande, id_produit, quantite, prix_unitaire)
             VALUES (:commande, :produit, :quantite, :prix)"
        );
        $majStock = $pdo->prepare("UPDATE produits SET stock = stock - :quantite WHERE id = :produit");

        foreach ($produits as $p) {
            $quantite = (int) $panier[$p['id']];
            $ajoutLigne->execute([
                ':commande' => $idCommande,
                ':produit'  => $p['id'],
                ':quantite' => $quantite,
                ':prix'     => $p['prix'],
            ]);
            $majStock->execute([
                ':quantite' => $quantite,
                ':produit'  => $p['id'],
            ]);
        }

        // Tout s'est bien passé : on valide définitivement
        $pdo->commit();
        return $idCommande;

    } catch (Throwable $e) {
        // Un problème : on annule TOUT ce qui a été fait depuis beginTransaction()
        $pdo->rollBack();
        throw $e;
    }
}