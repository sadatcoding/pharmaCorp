<?php
session_start();

if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}

// Données de démonstration
$produits = [
    ['id' => 1, 'nom' => 'Aspirine 500mg', 'prix' => 5.99, 'stock' => 150, 'categorie' => 'Analgésiques', 'description' => 'Analgésique pour douleurs et maux de tête'],
    ['id' => 2, 'nom' => 'Ibuprofen 200mg', 'prix' => 6.49, 'stock' => 200, 'categorie' => 'Anti-inflammatoires', 'description' => 'Anti-inflammatoire pour les douleurs'],
    ['id' => 3, 'nom' => 'Paracétamol 1000mg', 'prix' => 7.99, 'stock' => 180, 'categorie' => 'Analgésiques', 'description' => 'Fièvre et douleur modérée'],
    ['id' => 4, 'nom' => 'Vitamine C 1000mg', 'prix' => 9.99, 'stock' => 100, 'categorie' => 'Vitamines', 'description' => 'Boost d\'immunité naturel'],
    ['id' => 5, 'nom' => 'Oméprazole 20mg', 'prix' => 12.99, 'stock' => 75, 'categorie' => 'Gastro-intestinaux', 'description' => 'Protecteur gastrique'],
    ['id' => 6, 'nom' => 'Antihistaminique', 'prix' => 8.99, 'stock' => 120, 'categorie' => 'Antiallergiques', 'description' => 'Pour les allergies'],
];

$message = '';
$edit_mode = false;
$edit_product = null;

// Ajouter/Modifier un produit
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['save_product'])) {
    $message = '✓ Produit sauvegardé avec succès';
}

// Mode édition
if (isset($_GET['edit'])) {
    $edit_mode = true;
    foreach ($produits as $p) {
        if ($p['id'] == $_GET['edit']) {
            $edit_product = $p;
            break;
        }
    }
}

// Supprimer
if (isset($_GET['delete'])) {
    $message = '✓ Produit supprimé';
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Produits - Admin</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <div class="admin-layout">
        <!-- Sidebar -->
        <aside class="admin-sidebar">
            <div class="sidebar-header">
                <h2>💊 PharmaCorp</h2>
                <p>Panel Admin</p>
            </div>
            
            <nav class="admin-nav">
                <a href="dashboard.php" class="nav-item">📊 Dashboard</a>
                <a href="products.php" class="nav-item active">📦 Produits</a>
                <a href="orders.php" class="nav-item">📋 Commandes</a>
                <a href="stats.php" class="nav-item">📈 Statistiques</a>
            </nav>
            
            <div class="sidebar-footer">
                <p>Connecté: <strong><?php echo $_SESSION['admin_user']; ?></strong></p>
                <a href="?logout" class="btn btn-danger btn-small">Déconnexion</a>
            </div>
        </aside>

        <!-- Main content -->
        <main class="admin-main">
            <div class="admin-header">
                <h1>Gestion des produits</h1>
                <button class="btn btn-primary" onclick="toggleForm()">+ Ajouter un produit</button>
            </div>

            <?php if ($message): ?>
                <div class="alert alert-success"><?php echo $message; ?></div>
            <?php endif; ?>

            <!-- Form Produit -->
            <div id="productForm" class="product-form-container" style="display:none;">
                <h2><?php echo $edit_mode ? 'Éditer un produit' : 'Ajouter un produit'; ?></h2>
                <form method="POST" class="product-form">
                    <div class="form-row">
                        <div class="form-group">
                            <label>Nom du produit</label>
                            <input type="text" name="nom" required 
                                   value="<?php echo $edit_product ? htmlspecialchars($edit_product['nom']) : ''; ?>">
                        </div>
                        <div class="form-group">
                            <label>Catégorie</label>
                            <select name="categorie" required>
                                <option>Analgésiques</option>
                                <option>Anti-inflammatoires</option>
                                <option>Vitamines</option>
                                <option>Gastro-intestinaux</option>
                                <option>Antiallergiques</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Prix (€)</label>
                            <input type="number" step="0.01" name="prix" required
                                   value="<?php echo $edit_product ? $edit_product['prix'] : ''; ?>">
                        </div>
                        <div class="form-group">
                            <label>Stock</label>
                            <input type="number" name="stock" required
                                   value="<?php echo $edit_product ? $edit_product['stock'] : ''; ?>">
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Description</label>
                        <textarea name="description" rows="3"><?php echo $edit_product ? htmlspecialchars($edit_product['description']) : ''; ?></textarea>
                    </div>

                    <div class="form-actions">
                        <button type="submit" name="save_product" class="btn btn-success">
                            <?php echo $edit_mode ? 'Mettre à jour' : 'Ajouter'; ?>
                        </button>
                        <button type="button" class="btn btn-secondary" onclick="toggleForm()">Annuler</button>
                    </div>
                </form>
            </div>

            <!-- Produits Table -->
            <section class="admin-section">
                <h2>Liste des produits (<?php echo count($produits); ?>)</h2>
                
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nom</th>
                            <th>Catégorie</th>
                            <th>Prix</th>
                            <th>Stock</th>
                            <th>Description</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($produits as $p): ?>
                            <tr>
                                <td>#<?php echo $p['id']; ?></td>
                                <td><strong><?php echo htmlspecialchars($p['nom']); ?></strong></td>
                                <td><?php echo htmlspecialchars($p['categorie']); ?></td>
                                <td><?php echo number_format($p['prix'], 2); ?> €</td>
                                <td>
                                    <span class="stock-badge <?php echo $p['stock'] > 50 ? 'good' : 'low'; ?>">
                                        <?php echo $p['stock']; ?>
                                    </span>
                                </td>
                                <td><?php echo htmlspecialchars(substr($p['description'], 0, 30)) . '...'; ?></td>
                                <td>
                                    <a href="products.php?edit=<?php echo $p['id']; ?>" class="btn btn-small">✏️</a>
                                    <a href="products.php?delete=<?php echo $p['id']; ?>" class="btn btn-small btn-danger" onclick="return confirm('Supprimer ce produit?')">🗑️</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </section>
        </main>
    </div>

    <script>
        function toggleForm() {
            const form = document.getElementById('productForm');
            form.style.display = form.style.display === 'none' ? 'block' : 'none';
        }
    </script>
</body>
</html>
