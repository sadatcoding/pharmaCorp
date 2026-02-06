-- ==================== REQUÊTES COURANTES PHARMACORP ====================

-- ==================== PRODUITS ====================

-- Voir tous les produits avec catégories
SELECT p.id, p.nom, p.description, p.prix, p.stock, 
       c.nom as categorie, p.created_at
FROM produits p
LEFT JOIN categories c ON p.categorie_id = c.id
ORDER BY p.nom ASC;

-- Produits en rupture de stock
SELECT id, nom, stock, categorie_id FROM produits 
WHERE stock = 0 ORDER BY nom;

-- Produits avec stock faible (< 50)
SELECT id, nom, stock, categorie_id FROM produits 
WHERE stock < 50 AND stock > 0 
ORDER BY stock ASC;

-- Prix moyen par catégorie
SELECT c.nom, COUNT(p.id) as nombre_produits,
       AVG(p.prix) as prix_moyen,
       MIN(p.prix) as prix_min,
       MAX(p.prix) as prix_max
FROM categories c
LEFT JOIN produits p ON c.id = p.categorie_id
GROUP BY c.id, c.nom
ORDER BY nombre_produits DESC;

-- Produits les moins vendus
SELECT p.id, p.nom, COUNT(dc.id) as nombre_ventes
FROM produits p
LEFT JOIN details_commandes dc ON p.id = dc.produit_id
GROUP BY p.id, p.nom
ORDER BY nombre_ventes ASC
LIMIT 10;

-- ==================== COMMANDES ====================

-- Voir toutes les commandes avec détails client
SELECT c.id, c.numero_commande, c.client_nom, c.client_email,
       c.montant_total, c.statut, c.date_commande
FROM commandes c
ORDER BY c.date_commande DESC;

-- Commandes par statut
SELECT statut, COUNT(*) as nombre, SUM(montant_total) as total
FROM commandes
GROUP BY statut
ORDER BY nombre DESC;

-- Commandes du jour
SELECT * FROM commandes
WHERE DATE(date_commande) = CURDATE()
ORDER BY date_commande DESC;

-- Commandes du mois
SELECT * FROM commandes
WHERE YEAR(date_commande) = YEAR(CURDATE())
AND MONTH(date_commande) = MONTH(CURDATE())
ORDER BY date_commande DESC;

-- Commandes entre deux dates
SELECT * FROM commandes
WHERE date_commande BETWEEN '2026-01-01' AND '2026-02-28'
ORDER BY date_commande DESC;

-- Commandes avec plus de 100€
SELECT c.numero_commande, c.client_nom, c.montant_total, c.statut
FROM commandes c
WHERE c.montant_total > 100
ORDER BY c.montant_total DESC;

-- Commandes en attente ou en préparation
SELECT c.numero_commande, c.client_nom, c.montant_total, c.statut,
       c.date_commande
FROM commandes c
WHERE c.statut IN ('En attente', 'En préparation')
ORDER BY c.date_commande ASC;

-- Détails d'une commande spécifique
SELECT dc.id, p.nom, dc.quantite, dc.prix_unitaire, dc.sous_total
FROM details_commandes dc
JOIN produits p ON dc.produit_id = p.id
WHERE dc.commande_id = 1
ORDER BY p.nom;

-- ==================== STATISTIQUES VENTES ====================

-- Revenu total
SELECT 
    SUM(montant_total) as revenu_total,
    COUNT(id) as nombre_commandes,
    AVG(montant_total) as panier_moyen,
    MAX(montant_total) as panier_max,
    MIN(montant_total) as panier_min
FROM commandes
WHERE statut != 'Annulée';

-- Revenu par mois (année courante)
SELECT 
    DATE_FORMAT(date_commande, '%M') as mois,
    MONTH(date_commande) as mois_num,
    COUNT(id) as commandes,
    SUM(montant_total) as revenu
FROM commandes
WHERE YEAR(date_commande) = YEAR(CURDATE())
AND statut != 'Annulée'
GROUP BY MONTH(date_commande)
ORDER BY mois_num ASC;

-- Revenu par jour (semaine courante)
SELECT 
    DATE_FORMAT(date_commande, '%W') as jour,
    DATE(date_commande) as date,
    COUNT(id) as commandes,
    SUM(montant_total) as revenu
FROM commandes
WHERE date_commande >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
AND statut != 'Annulée'
GROUP BY DATE(date_commande)
ORDER BY date DESC;

-- Produits les plus vendus
SELECT 
    p.id,
    p.nom,
    SUM(dc.quantite) as quantite_vendue,
    SUM(dc.sous_total) as revenu_total,
    COUNT(DISTINCT dc.commande_id) as nombre_commandes,
    AVG(dc.quantite) as quantite_moyenne
FROM produits p
JOIN details_commandes dc ON p.id = dc.produit_id
GROUP BY p.id, p.nom
ORDER BY quantite_vendue DESC
LIMIT 10;

-- Ventes par catégorie
SELECT 
    c.nom as categorie,
    COUNT(DISTINCT dc.commande_id) as nombre_commandes,
    SUM(dc.quantite) as quantite_totale,
    SUM(dc.sous_total) as revenu_total,
    AVG(dc.prix_unitaire) as prix_moyen
FROM categories c
LEFT JOIN produits p ON c.id = p.categorie_id
LEFT JOIN details_commandes dc ON p.id = dc.produit_id
GROUP BY c.id, c.nom
ORDER BY revenu_total DESC;

-- Taux de conversion par catégorie
SELECT 
    c.nom as categorie,
    COUNT(DISTINCT p.id) as produits,
    COUNT(DISTINCT dc.commande_id) as commandes,
    ROUND(COUNT(DISTINCT dc.commande_id) / COUNT(DISTINCT p.id), 2) as taux_conversion
FROM categories c
LEFT JOIN produits p ON c.id = p.categorie_id
LEFT JOIN details_commandes dc ON p.id = dc.produit_id
GROUP BY c.id, c.nom;

-- ==================== CLIENTS ====================

-- Clients par nombre de commandes
SELECT 
    client_nom,
    client_email,
    COUNT(id) as nombre_commandes,
    SUM(montant_total) as depense_totale,
    AVG(montant_total) as panier_moyen,
    MAX(date_commande) as derniere_commande
FROM commandes
WHERE statut != 'Annulée'
GROUP BY client_email, client_nom
ORDER BY nombre_commandes DESC;

-- Meilleurs clients (top 10)
SELECT 
    client_nom,
    client_email,
    COUNT(id) as commandes,
    SUM(montant_total) as total_depense
FROM commandes
WHERE statut != 'Annulée'
GROUP BY client_email
ORDER BY total_depense DESC
LIMIT 10;

-- Clients avec une seule commande
SELECT 
    client_nom,
    client_email,
    montant_total,
    date_commande
FROM commandes
WHERE client_email IN (
    SELECT client_email FROM commandes 
    GROUP BY client_email 
    HAVING COUNT(*) = 1
)
ORDER BY date_commande DESC;

-- ==================== STOCK & INVENTAIRE ====================

-- Stock total par catégorie
SELECT 
    c.nom,
    COUNT(p.id) as nombre_produits,
    SUM(p.stock) as stock_total,
    AVG(p.stock) as stock_moyen,
    MIN(p.stock) as stock_min,
    MAX(p.stock) as stock_max
FROM categories c
LEFT JOIN produits p ON c.id = p.categorie_id
GROUP BY c.id, c.nom
ORDER BY stock_total DESC;

-- Valeur totale du stock (au price actuel)
SELECT 
    SUM(stock * prix) as valeur_stock_total,
    COUNT(id) as nombre_produits,
    AVG(stock * prix) as valeur_moyenne
FROM produits
WHERE actif = TRUE;

-- Rotation du stock (produits vendus proportionnellement au stock)
SELECT 
    p.id,
    p.nom,
    p.stock as stock_actuel,
    COALESCE(SUM(dc.quantite), 0) as quantite_vendue,
    ROUND(COALESCE(SUM(dc.quantite), 0) / (p.stock + COALESCE(SUM(dc.quantite), 0)) * 100, 2) as taux_rotation
FROM produits p
LEFT JOIN details_commandes dc ON p.id = dc.produit_id
GROUP BY p.id, p.nom, p.stock
ORDER BY taux_rotation DESC;

-- ==================== ANALYTIQUE AVANCÉE ====================

-- Performance par jour de la semaine
SELECT 
    DAYNAME(date_commande) as jour,
    DAYOFWEEK(date_commande) as num_jour,
    COUNT(id) as commandes,
    SUM(montant_total) as revenu,
    AVG(montant_total) as panier_moyen
FROM commandes
WHERE statut != 'Annulée'
GROUP BY DAYOFWEEK(date_commande), DAYNAME(date_commande)
ORDER BY num_jour ASC;

-- Copanier (produits souvent achetés ensemble)
SELECT 
    p1.nom as produit_1,
    p2.nom as produit_2,
    COUNT(*) as nombre_fois_ensemble
FROM details_commandes dc1
JOIN details_commandes dc2 ON dc1.commande_id = dc2.commande_id 
    AND dc1.produit_id < dc2.produit_id
JOIN produits p1 ON dc1.produit_id = p1.id
JOIN produits p2 ON dc2.produit_id = p2.id
GROUP BY dc1.produit_id, dc2.produit_id
ORDER BY nombre_fois_ensemble DESC
LIMIT 10;

-- Analyse du panier moyen par mois
SELECT 
    DATE_FORMAT(date_commande, '%Y-%m') as mois,
    COUNT(id) as commandes,
    SUM(montant_total) as revenu,
    AVG(montant_total) as panier_moyen,
    SUM(montant_total - 5) as revenu_sans_port
FROM commandes
WHERE statut != 'Annulée'
GROUP BY DATE_FORMAT(date_commande, '%Y-%m')
ORDER BY mois DESC;

-- Taux de satisfaction par produit (si avis disponibles)
SELECT 
    p.id,
    p.nom,
    COUNT(a.id) as nombre_avis,
    AVG(a.note) as note_moyenne,
    COUNT(CASE WHEN a.note >= 4 THEN 1 END) as avis_positifs,
    ROUND(COUNT(CASE WHEN a.note >= 4 THEN 1 END) / COUNT(a.id) * 100, 1) as taux_satisfaction
FROM produits p
LEFT JOIN avis a ON p.id = a.produit_id
WHERE p.actif = TRUE
GROUP BY p.id, p.nom
ORDER BY note_moyenne DESC;

-- ==================== MISES À JOUR ====================

-- Augmenter le stock d'un produit
UPDATE produits SET stock = stock + 10 WHERE id = 1;

-- Réduire le stock après une commande
UPDATE produits SET stock = stock - 1 
WHERE id IN (SELECT produit_id FROM details_commandes WHERE commande_id = 5);

-- Mettre à jour le statut d'une commande
UPDATE commandes SET statut = 'Livrée', date_livraison = NOW()
WHERE id = 1;

-- Archiver les commandes annulées (ancienne logique)
DELETE FROM commandes WHERE statut = 'Annulée' 
AND date_commande < DATE_SUB(CURDATE(), INTERVAL 90 DAY);

-- ==================== EXPORTS & RAPPORTS ====================

-- Export clients pour emailing
SELECT DISTINCT
    client_email,
    client_nom,
    COUNT(id) as nombre_commandes
FROM commandes
WHERE statut != 'Annulée'
GROUP BY client_email, client_nom
INTO OUTFILE '/tmp/clients_export.csv'
FIELDS TERMINATED BY ','
ENCLOSED BY '"'
LINES TERMINATED BY '\n';

-- Rapport mensuel JSON
SELECT 
    DATE_FORMAT(date_commande, '%Y-%m') as periode,
    COUNT(id) as commandes,
    SUM(montant_total) as revenu,
    AVG(montant_total) as panier_moyen,
    COUNT(DISTINCT client_email) as clients_uniques
FROM commandes
WHERE statut != 'Annulée'
AND date_commande >= DATE_SUB(CURDATE(), INTERVAL 12 MONTH)
GROUP BY DATE_FORMAT(date_commande, '%Y-%m')
ORDER BY periode DESC;
