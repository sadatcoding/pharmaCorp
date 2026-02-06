<?php
session_start();

// Données de démonstration (en production, utiliser une base de données)
$produits = [
    ['id' => 1, 'nom' => 'Aspirine 500mg', 'prix' => 5.99, 'stock' => 150, 'categorie' => 'Analgésiques'],
    ['id' => 2, 'nom' => 'Ibuprofen 200mg', 'prix' => 6.49, 'stock' => 200, 'categorie' => 'Anti-inflammatoires'],
    ['id' => 3, 'nom' => 'Paracétamol 1000mg', 'prix' => 7.99, 'stock' => 180, 'categorie' => 'Analgésiques'],
    ['id' => 4, 'nom' => 'Vitamine C 1000mg', 'prix' => 9.99, 'stock' => 100, 'categorie' => 'Vitamines'],
    ['id' => 5, 'nom' => 'Oméprazole 20mg', 'prix' => 12.99, 'stock' => 75, 'categorie' => 'Gastro-intestinaux'],
    ['id' => 6, 'nom' => 'Antihistaminique', 'prix' => 8.99, 'stock' => 120, 'categorie' => 'Antiallergiques'],
];

// Panier
if (!isset($_SESSION['panier'])) {
    $_SESSION['panier'] = [];
}

// Ajouter au panier
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['ajouter_panier'])) {
    $id = $_POST['id_produit'];
    $quantite = $_POST['quantite'];
    
    if (!isset($_SESSION['panier'][$id])) {
        $_SESSION['panier'][$id] = 0;
    }
    $_SESSION['panier'][$id] += $quantite;
}

// Supprimer du panier
if (isset($_GET['supprimer_panier'])) {
    unset($_SESSION['panier'][$_GET['supprimer_panier']]);
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PharmaCorp - Pharmacie en ligne</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="header">
        <div class="container">
            <div class="navbar">
                <div class="logo">
                    <h1>💊 PharmaCorp</h1>
                    <p>Votre pharmacie en ligne de confiance</p>
                </div>
                <nav>
                    <a href="index.php">Boutique</a>
                    <a href="panier.php">
                        🛒 Panier <span class="badge"><?php echo count($_SESSION['panier']); ?></span>
                    </a>
                    <a href="admin/login.php">Admin</a>
                </nav>
            </div>
        </div>
    </header>

    <main class="container">
        <section class="shop-section">
            <h2>Nos produits pharmaceutiques</h2>
            
            <div class="produits-grid">
                <?php foreach ($produits as $produit): ?>
                    <div class="produit-card">
                        <div class="produit-header">
                            <h3><?php echo htmlspecialchars($produit['nom']); ?></h3>
                            <span class="categorie"><?php echo htmlspecialchars($produit['categorie']); ?></span>
                        </div>
                        <div class="produit-body">
                            <p class="prix"><?php echo number_format($produit['prix'], 2); ?> €</p>
                            <p class="stock <?php echo $produit['stock'] > 50 ? 'disponible' : 'limite'; ?>">
                                Stock: <?php echo $produit['stock']; ?>
                            </p>
                        </div>
                        <form method="POST" class="produit-form">
                            <input type="hidden" name="id_produit" value="<?php echo $produit['id']; ?>">
                            <input type="number" name="quantite" min="1" max="<?php echo $produit['stock']; ?>" value="1" required>
                            <button type="submit" name="ajouter_panier" class="btn btn-primary">
                                Ajouter au panier
                            </button>
                        </form>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
    </main>

    <footer class="footer">
        <div class="container">
            <p>&copy; 2026 PharmaCorp. Tous droits réservés.</p>
            <p>Service clientèle: contact@pharmacorp.com | Tél: 01 23 45 67 89</p>
        </div>
    </footer>
</body>
</html>
