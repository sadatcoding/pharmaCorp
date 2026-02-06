<?php
/**
 * Configuration de la base de données PharmaCorp
 * Fichier centralisé pour les paramètres de connexion
 */

// ==================== PARAMÈTRES DE CONNEXION ====================

// Mode développement/production
define('DEBUG_MODE', true);

// Paramètres MySQL
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'pharmacorp');
define('DB_PORT', 3306);
define('DB_CHARSET', 'utf8mb4');

// ==================== CONNEXION À LA BASE DE DONNÉES ====================

try {
    // DSN (Data Source Name)
    $dsn = 'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
    
    // Créer la connexion PDO
    $pdo = new PDO($dsn, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
    
    // Définir le fuseau horaire
    $pdo->exec("SET NAMES utf8mb4");
    
} catch (PDOException $e) {
    if (DEBUG_MODE) {
        die('Erreur de connexion à la base de données: ' . $e->getMessage());
    } else {
        die('Erreur de connexion à la base de données');
    }
}

// ==================== FONCTIONS UTILITAIRES ====================

/**
 * Exécuter une requête SELECT
 */
function executerSelect($sql, $params = []) {
    global $pdo;
    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        if (DEBUG_MODE) {
            die('Erreur SQL: ' . $e->getMessage());
        }
        return [];
    }
}

/**
 * Exécuter une requête SELECT (une seule ligne)
 */
function executerSelectOne($sql, $params = []) {
    global $pdo;
    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetch();
    } catch (PDOException $e) {
        if (DEBUG_MODE) {
            die('Erreur SQL: ' . $e->getMessage());
        }
        return null;
    }
}

/**
 * Exécuter une requête INSERT/UPDATE/DELETE
 */
function executerModification($sql, $params = []) {
    global $pdo;
    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $pdo->lastInsertId();
    } catch (PDOException $e) {
        if (DEBUG_MODE) {
            die('Erreur SQL: ' . $e->getMessage());
        }
        return false;
    }
}

/**
 * Obtenir toutes les catégories
 */
function obtenirCategories() {
    $sql = "SELECT id, nom, description FROM categories ORDER BY nom ASC";
    return executerSelect($sql);
}

/**
 * Obtenir tous les produits
 */
function obtenirProduits($categorie_id = null) {
    if ($categorie_id) {
        $sql = "SELECT p.*, c.nom as categorie 
                FROM produits p 
                LEFT JOIN categories c ON p.categorie_id = c.id 
                WHERE p.categorie_id = ? AND p.actif = TRUE 
                ORDER BY p.nom ASC";
        return executerSelect($sql, [$categorie_id]);
    } else {
        $sql = "SELECT p.*, c.nom as categorie 
                FROM produits p 
                LEFT JOIN categories c ON p.categorie_id = c.id 
                WHERE p.actif = TRUE 
                ORDER BY p.nom ASC";
        return executerSelect($sql);
    }
}

/**
 * Obtenir un produit par ID
 */
function obtenirProduit($id) {
    $sql = "SELECT p.*, c.nom as categorie 
            FROM produits p 
            LEFT JOIN categories c ON p.categorie_id = c.id 
            WHERE p.id = ?";
    return executerSelectOne($sql, [$id]);
}

/**
 * Obtenir les commandes
 */
function obtenirCommandes($statut = null) {
    if ($statut) {
        $sql = "SELECT * FROM commandes WHERE statut = ? ORDER BY date_commande DESC";
        return executerSelect($sql, [$statut]);
    } else {
        $sql = "SELECT * FROM commandes ORDER BY date_commande DESC";
        return executerSelect($sql);
    }
}

/**
 * Obtenir une commande par ID
 */
function obtenirCommande($id) {
    $sql = "SELECT * FROM commandes WHERE id = ?";
    return executerSelectOne($sql, [$id]);
}

/**
 * Obtenir les détails d'une commande
 */
function obtenirDetailsCommande($commande_id) {
    $sql = "SELECT dc.*, p.nom, p.prix, c.nom as categorie 
            FROM details_commandes dc 
            JOIN produits p ON dc.produit_id = p.id 
            LEFT JOIN categories c ON p.categorie_id = c.id 
            WHERE dc.commande_id = ?";
    return executerSelect($sql, [$commande_id]);
}

/**
 * Créer une nouvelle commande
 */
function creerCommande($numero, $client_nom, $client_email, $client_tel, $adresse, $montant, $details) {
    global $pdo;
    
    try {
        $pdo->beginTransaction();
        
        // Insérer la commande
        $sql = "INSERT INTO commandes (numero_commande, client_nom, client_email, client_telephone, 
                adresse_livraison, montant_total, frais_port) 
                VALUES (?, ?, ?, ?, ?, ?, 5.00)";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$numero, $client_nom, $client_email, $client_tel, $adresse, $montant]);
        $commande_id = $pdo->lastInsertId();
        
        // Insérer les détails
        foreach ($details as $detail) {
            $sql = "INSERT INTO details_commandes (commande_id, produit_id, quantite, prix_unitaire, sous_total) 
                    VALUES (?, ?, ?, ?, ?)";
            
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                $commande_id,
                $detail['produit_id'],
                $detail['quantite'],
                $detail['prix_unitaire'],
                $detail['sous_total']
            ]);
        }
        
        $pdo->commit();
        return $commande_id;
        
    } catch (PDOException $e) {
        $pdo->rollBack();
        if (DEBUG_MODE) {
            die('Erreur création commande: ' . $e->getMessage());
        }
        return false;
    }
}

/**
 * Mettre à jour le statut d'une commande
 */
function mettreAJourStatutCommande($commande_id, $nouveau_statut) {
    $sql = "UPDATE commandes SET statut = ? WHERE id = ?";
    return executerModification($sql, [$nouveau_statut, $commande_id]);
}

/**
 * Ajouter un produit
 */
function ajouterProduit($nom, $description, $prix, $stock, $categorie_id) {
    $sql = "INSERT INTO produits (nom, description, prix, stock, categorie_id) 
            VALUES (?, ?, ?, ?, ?)";
    return executerModification($sql, [$nom, $description, $prix, $stock, $categorie_id]);
}

/**
 * Modifier un produit
 */
function modifierProduit($id, $nom, $description, $prix, $stock, $categorie_id) {
    $sql = "UPDATE produits SET nom = ?, description = ?, prix = ?, stock = ?, categorie_id = ? WHERE id = ?";
    return executerModification($sql, [$nom, $description, $prix, $stock, $categorie_id, $id]);
}

/**
 * Supprimer un produit
 */
function supprimerProduit($id) {
    $sql = "DELETE FROM produits WHERE id = ?";
    return executerModification($sql, [$id]);
}

/**
 * Obtenir les statistiques de ventes
 */
function obtenirStatistiquesVentes() {
    $sql = "SELECT 
                COUNT(DISTINCT id) as total_commandes,
                SUM(montant_total) as revenu_total,
                AVG(montant_total) as panier_moyen
            FROM commandes
            WHERE statut != 'Annulée'";
    return executerSelectOne($sql);
}

/**
 * Obtenir les produits les plus vendus
 */
function obtenirProduitsPlusVendus($limit = 5) {
    $sql = "SELECT * FROM vue_produits_vendus LIMIT ?";
    return executerSelect($sql, [$limit]);
}

/**
 * Obtenir les statistiques par catégorie
 */
function obtenirStatistiquesCategories() {
    $sql = "SELECT 
                c.nom as categorie,
                SUM(dc.quantite) as nombre_ventes,
                COUNT(DISTINCT dc.commande_id) as nombre_commandes
            FROM categories c
            LEFT JOIN produits p ON c.id = p.categorie_id
            LEFT JOIN details_commandes dc ON p.id = dc.produit_id
            LEFT JOIN commandes cmd ON dc.commande_id = cmd.id AND cmd.statut != 'Annulée'
            GROUP BY c.id, c.nom
            ORDER BY nombre_ventes DESC";
    return executerSelect($sql);
}

/**
 * Vérifier les identifiants admin (avec hash)
 */
function verifierAdmin($username, $password) {
    $sql = "SELECT id, mot_de_passe FROM administrateurs WHERE nom_utilisateur = ? AND actif = TRUE";
    $admin = executerSelectOne($sql, [$username]);
    
    if ($admin && password_verify($password, $admin['mot_de_passe'])) {
        return $admin['id'];
    }
    return false;
}

// Pour la démo, on peut aussi avoir une fonction simple
function verifierAdminDemo($username, $password) {
    $admin_user = 'admin';
    $admin_pass = 'admin123';
    
    return ($username === $admin_user && $password === $admin_pass) ? true : false;
}
