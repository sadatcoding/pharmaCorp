-- ==================== PHARMACORP DATABASE ====================
-- Schéma de base de données pour le système de gestion de pharmacie

-- Créer la base de données
CREATE DATABASE IF NOT EXISTS pharmacorp;
USE pharmacorp;

-- ==================== TABLE CATEGORIES ====================
CREATE TABLE IF NOT EXISTS categories (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(100) NOT NULL UNIQUE,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ==================== TABLE PRODUITS ====================
CREATE TABLE IF NOT EXISTS produits (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(150) NOT NULL UNIQUE,
    description TEXT,
    prix DECIMAL(10, 2) NOT NULL,
    stock INT NOT NULL DEFAULT 0,
    categorie_id INT NOT NULL,
    image VARCHAR(255),
    actif BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (categorie_id) REFERENCES categories(id) ON DELETE CASCADE,
    INDEX idx_categorie (categorie_id),
    INDEX idx_actif (actif),
    INDEX idx_prix (prix)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ==================== TABLE UTILISATEURS ====================
CREATE TABLE IF NOT EXISTS utilisateurs (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    telephone VARCHAR(20),
    adresse VARCHAR(255),
    code_postal VARCHAR(10),
    ville VARCHAR(100),
    mot_de_passe VARCHAR(255) NOT NULL,
    role ENUM('client', 'admin') DEFAULT 'client',
    actif BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_role (role)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ==================== TABLE COMMANDES ====================
CREATE TABLE IF NOT EXISTS commandes (
    id INT PRIMARY KEY AUTO_INCREMENT,
    numero_commande VARCHAR(50) NOT NULL UNIQUE,
    utilisateur_id INT,
    client_nom VARCHAR(100),
    client_email VARCHAR(150),
    client_telephone VARCHAR(20),
    adresse_livraison VARCHAR(255),
    montant_total DECIMAL(10, 2) NOT NULL,
    frais_port DECIMAL(10, 2) DEFAULT 5.00,
    statut ENUM('En attente', 'En préparation', 'En livraison', 'Livrée', 'Annulée') DEFAULT 'En attente',
    notes TEXT,
    date_commande TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    date_livraison DATETIME,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id) ON DELETE SET NULL,
    INDEX idx_numero (numero_commande),
    INDEX idx_statut (statut),
    INDEX idx_utilisateur (utilisateur_id),
    INDEX idx_date (date_commande)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ==================== TABLE DETAILS_COMMANDES ====================
CREATE TABLE IF NOT EXISTS details_commandes (
    id INT PRIMARY KEY AUTO_INCREMENT,
    commande_id INT NOT NULL,
    produit_id INT NOT NULL,
    quantite INT NOT NULL,
    prix_unitaire DECIMAL(10, 2) NOT NULL,
    sous_total DECIMAL(10, 2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (commande_id) REFERENCES commandes(id) ON DELETE CASCADE,
    FOREIGN KEY (produit_id) REFERENCES produits(id) ON DELETE RESTRICT,
    INDEX idx_commande (commande_id),
    INDEX idx_produit (produit_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ==================== TABLE ADMINISTRATEURS ====================
CREATE TABLE IF NOT EXISTS administrateurs (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nom_utilisateur VARCHAR(50) NOT NULL UNIQUE,
    mot_de_passe VARCHAR(255) NOT NULL,
    email VARCHAR(150),
    nom VARCHAR(100),
    prenom VARCHAR(100),
    derniere_connexion DATETIME,
    actif BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_utilisateur (nom_utilisateur)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ==================== TABLE AVIS ====================
CREATE TABLE IF NOT EXISTS avis (
    id INT PRIMARY KEY AUTO_INCREMENT,
    produit_id INT NOT NULL,
    utilisateur_id INT,
    note INT NOT NULL CHECK (note >= 1 AND note <= 5),
    titre VARCHAR(200),
    contenu TEXT,
    approuve BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (produit_id) REFERENCES produits(id) ON DELETE CASCADE,
    FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id) ON DELETE SET NULL,
    INDEX idx_produit (produit_id),
    INDEX idx_approuve (approuve)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ==================== TABLE PANIER ====================
CREATE TABLE IF NOT EXISTS panier (
    id INT PRIMARY KEY AUTO_INCREMENT,
    session_id VARCHAR(255),
    utilisateur_id INT,
    produit_id INT NOT NULL,
    quantite INT NOT NULL DEFAULT 1,
    added_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id) ON DELETE CASCADE,
    FOREIGN KEY (produit_id) REFERENCES produits(id) ON DELETE CASCADE,
    UNIQUE KEY unique_panier (session_id, utilisateur_id, produit_id),
    INDEX idx_utilisateur (utilisateur_id),
    INDEX idx_session (session_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ==================== DONNÉES DE TEST ====================

-- Insérer les catégories
INSERT INTO categories (nom, description) VALUES
('Analgésiques', 'Médicaments pour les douleurs'),
('Anti-inflammatoires', 'Réduction de l\'inflammation'),
('Vitamines', 'Suppléments vitaminiques'),
('Gastro-intestinaux', 'Santé digestive'),
('Antiallergiques', 'Traitement des allergies');

-- Insérer les produits
INSERT INTO produits (nom, description, prix, stock, categorie_id) VALUES
('Aspirine 500mg', 'Analgésique pour douleurs et maux de tête', 5.99, 150, 1),
('Ibuprofen 200mg', 'Anti-inflammatoire pour les douleurs', 6.49, 200, 2),
('Paracétamol 1000mg', 'Fièvre et douleur modérée', 7.99, 180, 1),
('Vitamine C 1000mg', 'Boost d\'immunité naturel', 9.99, 100, 3),
('Oméprazole 20mg', 'Protecteur gastrique', 12.99, 75, 4),
('Antihistaminique', 'Pour les allergies', 8.99, 120, 5);

-- Insérer l'admin par défaut (password: admin123 en hash)
INSERT INTO administrateurs (nom_utilisateur, mot_de_passe, email, nom, prenom) VALUES
('admin', '$2y$10$YourHashedPasswordHere', 'admin@pharmacorp.com', 'Admin', 'PharmaCorp');

-- Insérer des commandes de test
INSERT INTO commandes (numero_commande, client_nom, client_email, client_telephone, adresse_livraison, montant_total, frais_port, statut) VALUES
('CMD001', 'Jean Dupont', 'jean@example.com', '06 01 02 03 04', '123 Rue de Paris', 45.99, 5.00, 'Livrée'),
('CMD002', 'Marie Martin', 'marie@example.com', '06 05 06 07 08', '456 Rue de Lyon', 32.50, 5.00, 'En préparation'),
('CMD003', 'Pierre Bernard', 'pierre@example.com', '06 09 10 11 12', '789 Rue de Marseille', 78.25, 5.00, 'En livraison'),
('CMD004', 'Sophie Lefevre', 'sophie@example.com', '06 13 14 15 16', '101 Rue de Toulouse', 65.00, 5.00, 'Livrée'),
('CMD005', 'Luc Thomas', 'luc@example.com', '06 17 18 19 20', '202 Rue de Nice', 89.99, 5.00, 'Livrée');

-- Insérer les détails des commandes
INSERT INTO details_commandes (commande_id, produit_id, quantite, prix_unitaire, sous_total) VALUES
(1, 1, 2, 5.99, 11.98),
(1, 3, 4, 7.99, 31.96),
(2, 2, 3, 6.49, 19.47),
(2, 4, 2, 9.99, 19.98),
(3, 5, 2, 12.99, 25.98),
(3, 1, 5, 5.99, 29.95),
(3, 2, 3, 6.49, 19.47),
(4, 4, 3, 9.99, 29.97),
(4, 3, 5, 7.99, 39.95),
(5, 1, 3, 5.99, 17.97),
(5, 2, 4, 6.49, 25.96),
(5, 5, 2, 12.99, 25.98);

-- ==================== VUE POUR LES STATISTIQUES ====================
CREATE VIEW vue_statistiques_ventes AS
SELECT 
    DATE(c.date_commande) AS date_vente,
    COUNT(DISTINCT c.id) AS nombre_commandes,
    COUNT(DISTINCT dc.produit_id) AS nombre_produits,
    SUM(dc.sous_total) AS montant_total,
    SUM(dc.quantite) AS quantite_articles
FROM commandes c
LEFT JOIN details_commandes dc ON c.id = dc.commande_id
WHERE c.statut != 'Annulée'
GROUP BY DATE(c.date_commande)
ORDER BY date_vente DESC;

-- ==================== VUE POUR LES PRODUITS LES PLUS VENDUS ====================
CREATE VIEW vue_produits_vendus AS
SELECT 
    p.id,
    p.nom,
    p.prix,
    SUM(dc.quantite) AS quantite_vendue,
    SUM(dc.sous_total) AS revenu_total,
    COUNT(DISTINCT c.id) AS nombre_ventes,
    ca.nom AS categorie
FROM produits p
LEFT JOIN details_commandes dc ON p.id = dc.produit_id
LEFT JOIN commandes c ON dc.commande_id = c.id AND c.statut != 'Annulée'
LEFT JOIN categories ca ON p.categorie_id = ca.id
GROUP BY p.id, p.nom, p.prix, ca.nom
ORDER BY quantite_vendue DESC;

-- ==================== INDEX POUR PERFORMANCE ====================
CREATE INDEX idx_commandes_statut_date ON commandes(statut, date_commande);
CREATE INDEX idx_details_commandes_prix ON details_commandes(prix_unitaire);
CREATE INDEX idx_produits_stock_categorie ON produits(stock, categorie_id);
