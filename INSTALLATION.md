# 📊 Installation de la Base de Données PharmaCorp

## ✅ Prérequis

- **MySQL** 5.7+ ou **MariaDB** 10.2+
- **PHP** 7.4+ avec extension PDO MySQL
- **PhpMyAdmin** (optionnel mais recommandé)

---

## 🚀 Installation Rapide

### Méthode 1: Script d'installation PHP (Recommandé)

1. **Modifier les paramètres de connexion dans `config.php`:**

```php
define('DB_HOST', 'localhost');    // Votre serveur MySQL
define('DB_USER', 'root');         // Votre utilisateur
define('DB_PASS', '');             // Votre mot de passe
define('DB_NAME', 'pharmacorp');   // Nom de la BD
```

2. **Exécuter le script d'installation:**

```bash
php install.php
```

Vous devriez voir:
```
✓ Commande exécutée
✓ Commande exécutée
...
✅ Installation terminée avec succès!
```

### Méthode 2: PhpMyAdmin

1. **Ouvrir PhpMyAdmin** (http://localhost/phpmyadmin)
2. **Créer une nouvelle base de données:**
   - Nom: `pharmacorp`
   - Collation: `utf8mb4_unicode_ci`
3. **Importer le fichier SQL:**
   - Sélectionner l'onglet "Import"
   - Choisir le fichier `database.sql`
   - Cliquer sur "Exécuter"

### Méthode 3: Ligne de Commande MySQL

```bash
mysql -u root -p < database.sql
```

Ou si votre MySQL n'a pas de mot de passe:

```bash
mysql -u root < database.sql
```

---

## 📋 Structure de la Base de Données

### Tables principales

```
├── categories          # Catégories de produits
├── produits            # Produits pharmaceutiques
├── utilisateurs        # Clients
├── commandes          # Commandes client
├── details_commandes  # Détails des commandes
├── administrateurs    # Comptes admin
├── avis               # Avis produits
└── panier             # Panier d'achat
```

### Relations

```
categories (1) ──── (n) produits
utilisateurs (1) ──── (n) commandes
commandes (1) ──── (n) details_commandes
produits (1) ──── (n) details_commandes
```

---

## 📊 Données de Test

Le script crée automatiquement:

### 🏭 Produits (6)
- Aspirine 500mg - 5.99€
- Ibuprofen 200mg - 6.49€
- Paracétamol 1000mg - 7.99€
- Vitamine C 1000mg - 9.99€
- Oméprazole 20mg - 12.99€
- Antihistaminique - 8.99€

### 📦 Commandes (5)
- CMD001: Jean Dupont (Livrée)
- CMD002: Marie Martin (En préparation)
- CMD003: Pierre Bernard (En livraison)
- CMD004: Sophie Lefevre (Livrée)
- CMD005: Luc Thomas (Livrée)

### 👤 Administrateur
```
Username: admin
Password: admin123
```

---

## 🔧 Configuration PHP

Modifiez `config.php` selon votre environnement:

```php
// Développement local
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');

// Production
define('DB_HOST', 'db.exemple.com');
define('DB_USER', 'utilisateur_bd');
define('DB_PASS', 'mot_de_passe_securise');
```

---

## ✅ Vérification de l'Installation

### 1. Vérifier la connexion

Créez un fichier test `test_db.php`:

```php
<?php
require_once 'config.php';

try {
    $products = executerSelect("SELECT COUNT(*) as total FROM produits");
    echo "✓ Base de données connectée\n";
    echo "Produits: " . $products[0]['total'] . "\n";
} catch (Exception $e) {
    echo "✗ Erreur: " . $e->getMessage();
}
?>
```

Puis exécutez: `php test_db.php`

### 2. Tester via le navigateur

1. Allez à `http://localhost/admin/login.php`
2. Connectez-vous avec `admin/admin123`
3. Vous devriez voir le dashboard avec:
   - 6 produits
   - 725 unités en stock
   - 5 commandes

---

## 🛠️ Dépannage

### Erreur: "Accès refusé pour l'utilisateur 'root'@'localhost'"

**Solution:**
- Vérifier le mot de passe MySQL
- Modifier `DB_USER` dans `config.php`
- Utiliser un compte MySQL existant

### Erreur: "Base de données 'pharmacorp' inexistante"

**Solution:**
```bash
# Créer la base de données d'abord
mysql -u root -p -e "CREATE DATABASE pharmacorp;"

# Puis importer
mysql -u root -p pharmacorp < database.sql
```

### Erreur: "Table 'pharmacorp.produits' doesn't exist"

**Solution:**
- Réexécuter `php install.php`
- Ou réimporter `database.sql`
- Vérifier que `USE pharmacorp;` est dans le fichier SQL

### Port MySQL différent

Si MySQL est sur un port personnalisé (ex: 3307):

```php
// En config.php
define('DB_HOST', 'localhost:3307');
// ou
define('DB_HOST', 'localhost');
define('DB_PORT', 3307);
```

---

## 📈 Vues SQL Disponibles

### vue_statistiques_ventes
```sql
SELECT * FROM vue_statistiques_ventes;
```

### vue_produits_vendus
```sql
SELECT * FROM vue_produits_vendus;
```

---

## 🔐 Sécurité

### Points importants:

1. **Modifier les identifiants par défaut**
   ```sql
   UPDATE administrateurs 
   SET mot_de_passe = SHA2('nouveau_password', 256)
   WHERE nom_utilisateur = 'admin';
   ```

2. **Utiliser des mots de passe forts**
   ```sql
   UPDATE administrateurs 
   SET mot_de_passe = password('motdepasse_complexe')
   WHERE nom_utilisateur = 'admin';
   ```

3. **Ne pas utiliser 'root' en production**
   ```bash
   CREATE USER 'pharmacorp_user'@'localhost' IDENTIFIED BY 'password_fort';
   GRANT ALL PRIVILEGES ON pharmacorp.* TO 'pharmacorp_user'@'localhost';
   FLUSH PRIVILEGES;
   ```

---

## 🔄 Sauvegarde et Restauration

### Sauvegarder la base de données

```bash
mysqldump -u root -p pharmacorp > pharmacorp_backup.sql
```

### Restaurer la base de données

```bash
mysql -u root -p pharmacorp < pharmacorp_backup.sql
```

---

## 📝 Requêtes SQL Courantes

### Voir tous les produits
```sql
SELECT p.*, c.nom as categorie FROM produits p 
LEFT JOIN categories c ON p.categorie_id = c.id;
```

### Voir les commandes récentes
```sql
SELECT * FROM commandes ORDER BY date_commande DESC LIMIT 10;
```

### Voir les ventes par catégorie
```sql
SELECT c.nom, COUNT(DISTINCT dc.commande_id) as nombre_commandes, 
       SUM(dc.sous_total) as revenu
FROM categories c
LEFT JOIN produits p ON c.id = p.categorie_id
LEFT JOIN details_commandes dc ON p.id = dc.produit_id
GROUP BY c.id;
```

---

## ✨ Prochaines Étapes

- [ ] Configurer SMTP pour les emails
- [ ] Implémenter la sécurité HTTPS
- [ ] Ajouter des backups automatiques
- [ ] Implémenter la paiement en ligne
- [ ] Monitorer la performance

---

**Besoin d'aide?** Consultez la [Documentation MySQL](https://dev.mysql.com/doc/) officielle.
