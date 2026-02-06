# 💊 PharmaCorp - Système de Gestion de Pharmacie en Ligne

## 📋 Description

PharmaCorp est une application web complète pour gérer une pharmacie en ligne, avec un catalogue de produits, un panier d'achat, et un panel administrateur complet.

## ✨ Fonctionnalités

### 🛍️ Boutique Client
- Catalogue de produits avec catégories
- Ajout au panier
- Gestion du panier (modification, suppression)
- Visualisation des stocks

### 👨‍💼 Admin Dashboard
- **Tableau de bord** : Vue d'ensemble des statistiques clés
- **Gestion des produits** : Ajouter, modifier, supprimer des produits
- **Gestion des commandes** : Suivi des commandes, mise à jour du statut
- **Statistiques** : Graphiques et analyse des ventes
- **Authentification** : Connexion sécurisée pour les administrateurs

## 🚀 Structure du Projet

```
plan d'apprentissage/
├── index.php                 # Page d'accueil / Boutique
├── panier.php               # Panier d'achat
├── style.css                # Feuilles de styles (responsive)
├── package.json             # Métadonnées du projet
├── src/
│   ├── input.css           # CSS source (optionnel)
│   └── output.css          # CSS compilé
└── admin/
    ├── login.php           # Page de connexion admin
    ├── dashboard.php       # Tableau de bord principal
    ├── products.php        # Gestion des produits
    ├── orders.php          # Gestion des commandes
    └── stats.php           # Statistiques et analytics
```

## 🔑 Identifiants de Démonstration

```
Utilisateur: admin
Mot de passe: admin123
```

## 🎯 Pages Principales

### Frontend
- **/** - Page d'accueil avec catalogue de produits
- **/panier.php** - Panier d'achat et résumé de commande
- **/admin/login.php** - Connexion administrateur

### Admin Panel
- **/admin/dashboard.php** - Vue d'ensemble (Prod: 6, Stock: 725, Commandes: 3)
- **/admin/products.php** - Gestion complète des produits
- **/admin/orders.php** - Suivi des commandes avec filtres par statut
- **/admin/stats.php** - Analytics détaillées avec graphiques

## 💻 Technologies Utilisées

- **Backend** : PHP 7.4+
- **Frontend** : HTML5, CSS3
- **Authentification** : Sessions PHP
- **Responsive** : Mobile-first design
- **Données** : JSON/Arrays (prêt pour MySQL)

## 📱 Design Responsive

- ✅ Desktop (1200px+)
- ✅ Tablet (768px - 1199px)
- ✅ Mobile (480px - 767px)
- ✅ Small devices (<480px)

## 🎨 Couleurs de la Marque

- Primaire: #2563eb (Bleu)
- Secondaire: #64748b (Gris)
- Succès: #16a34a (Vert)
- Danger: #dc2626 (Rouge)

## 📊 Données de Démonstration

### Produits
- 6 produits pharmaceutiques
- 4 catégories (Analgésiques, Anti-inflammatoires, Vitamines, Etc.)
- Stock variable (75-200 unités)
- Prix de 5.99€ à 12.99€

### Commandes
- 5 commandes de démonstration
- Statuts variés (Livrée, En préparation, En livraison)
- Montants de 32.50€ à 89.99€

## 🚀 Comment Démarrer

### Prérequis
- PHP 7.4 ou supérieur
- Serveur web (Apache, Nginx, PHP Built-in)

### Installation

1. Clonez ou téléchargez le projet
2. Placez les fichiers dans le répertoire web
3. Pour PHP Built-in:
```bash
php -S localhost:8000
```
4. Accédez à `http://localhost:8000`

### Accès Admin
1. Allez à `/admin/login.php`
2. Entrez les identifiants de démo
3. Explorez le dashboard

## 🔒 Sécurité (Production)

⚠️ **ATTENTION** : Les identifiants sont hardcodés pour la démo !

Pour une utilisation en production, implémentez:
- ✅ Stockage des mots de passe en hash (bcrypt)
- ✅ Base de données MySQL/PostgreSQL
- ✅ Protection CSRF (tokens)
- ✅ Validation des entrées (sanitization)
- ✅ Chiffrement des données sensibles
- ✅ HTTPS

## 📈 Prochaines Étapes

- [ ] Intégration MySQL
- [ ] Système de paiement (Stripe, PayPal)
- [ ] Envoi d'emails
- [ ] Gestion des utilisateurs clients
- [ ] Historique des commandes
- [ ] Système d'avis/commentaires
- [ ] Recherche et filtrage avancés
- [ ] Export de rapports (PDF)

## 👨‍💻 Auteur

PharmaCorp - 2026

## 📄 Licence

MIT License - Libre d'utilisation

---

**Besoin d'aide?** Consultez la structure du fichier et les commentaires dans le code.
