<?php
session_start();

$produits = [
    ['id' => 1, 'nom' => 'Aspirine 500mg', 'prix' => 5.99],
    ['id' => 2, 'nom' => 'Ibuprofen 200mg', 'prix' => 6.49],
    ['id' => 3, 'nom' => 'Paracétamol 1000mg', 'prix' => 7.99],
    ['id' => 4, 'nom' => 'Vitamine C 1000mg', 'prix' => 9.99],
    ['id' => 5, 'nom' => 'Oméprazole 20mg', 'prix' => 12.99],
    ['id' => 6, 'nom' => 'Antihistaminique', 'prix' => 8.99],
];

// Fonction pour obtenir produit par ID
function getProduitById($id) {
    global $produits;
    foreach ($produits as $p) {
        if ($p['id'] == $id) return $p;
    }
    return null;
}

// Vider panier
if (isset($_POST['vider_panier'])) {
    $_SESSION['panier'] = [];
}

// Mettre à jour quantités
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['maj_quantites'])) {
    foreach ($_SESSION['panier'] as $id => $quantite) {
        if (isset($_POST['quantite'][$id])) {
            $q = intval($_POST['quantite'][$id]);
            if ($q > 0) {
                $_SESSION['panier'][$id] = $q;
            } else {
                unset($_SESSION['panier'][$id]);
            }
        }
    }
}

// Calculer total
$total = 0;
foreach ($_SESSION['panier'] as $id => $quantite) {
    $p = getProduitById($id);
    if ($p) $total += $p['prix'] * $quantite;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panier - PharmaCorp</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="header">
        <div class="container">
            <div class="navbar">
                <div class="logo">
                    <h1>💊 PharmaCorp</h1>
                </div>
                <nav>
                    <a href="index.php">Boutique</a>
                    <a href="panier.php">🛒 Panier</a>
                    <a href="admin/login.php">Admin</a>
                </nav>
            </div>
        </div>
    </header>

    <main class="container">
        <div class="panier-container">
            <h2>Votre panier</h2>

            <?php if (empty($_SESSION['panier'])): ?>
                <p class="empty-cart">Votre panier est vide</p>
                <a href="index.php" class="btn btn-primary">Continuer les achats</a>
            <?php else: ?>
                <form method="POST">
                    <table class="panier-table">
                        <thead>
                            <tr>
                                <th>Produit</th>
                                <th>Prix</th>
                                <th>Quantité</th>
                                <th>Sous-total</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($_SESSION['panier'] as $id => $quantite): ?>
                                <?php $p = getProduitById($id); ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($p['nom']); ?></td>
                                    <td><?php echo number_format($p['prix'], 2); ?> €</td>
                                    <td>
                                        <input type="number" name="quantite[<?php echo $id; ?>]" 
                                               min="1" value="<?php echo $quantite; ?>" class="qty-input">
                                    </td>
                                    <td><?php echo number_format($p['prix'] * $quantite, 2); ?> €</td>
                                    <td>
                                        <a href="panier.php?supprimer=<?php echo $id; ?>" class="btn btn-danger">❌</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>

                    <div class="panier-summary">
                        <h3>Résumé du panier</h3>
                        <p>Sous-total: <strong><?php echo number_format($total, 2); ?> €</strong></p>
                        <p>Frais de port: <strong>5.00 €</strong></p>
                        <p class="total">Total: <strong><?php echo number_format($total + 5, 2); ?> €</strong></p>
                        
                        <button type="submit" name="maj_quantites" class="btn btn-secondary">Mettre à jour</button>
                        <button type="submit" name="vider_panier" class="btn btn-danger" onclick="return confirm('Vider le panier?')">Vider le panier</button>
                    </div>
                </form>

                <button class="btn btn-success" onclick="alert('Fonctionnalité de paiement à implémenter')">
                    Passer la commande
                </button>
            <?php endif; ?>
        </div>
    </main>

    <footer class="footer">
        <div class="container">
            <p>&copy; 2026 PharmaCorp. Tous droits réservés.</p>
        </div>
    </footer>
</body>
</html>
