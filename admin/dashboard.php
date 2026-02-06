<?php
session_start();

// Vérifier si connecté
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}

// Données de démonstration
$produits = [
    ['id' => 1, 'nom' => 'Aspirine 500mg', 'prix' => 5.99, 'stock' => 150, 'categorie' => 'Analgésiques'],
    ['id' => 2, 'nom' => 'Ibuprofen 200mg', 'prix' => 6.49, 'stock' => 200, 'categorie' => 'Anti-inflammatoires'],
    ['id' => 3, 'nom' => 'Paracétamol 1000mg', 'prix' => 7.99, 'stock' => 180, 'categorie' => 'Analgésiques'],
    ['id' => 4, 'nom' => 'Vitamine C 1000mg', 'prix' => 9.99, 'stock' => 100, 'categorie' => 'Vitamines'],
    ['id' => 5, 'nom' => 'Oméprazole 20mg', 'prix' => 12.99, 'stock' => 75, 'categorie' => 'Gastro-intestinaux'],
    ['id' => 6, 'nom' => 'Antihistaminique', 'prix' => 8.99, 'stock' => 120, 'categorie' => 'Antiallergiques'],
];

// Commandes de démonstration
$commandes = [
    ['id' => 'CMD001', 'client' => 'Jean Dupont', 'date' => '2026-02-05', 'total' => 45.99, 'statut' => 'Livrée'],
    ['id' => 'CMD002', 'client' => 'Marie Martin', 'date' => '2026-02-04', 'total' => 32.50, 'statut' => 'En préparation'],
    ['id' => 'CMD003', 'client' => 'Pierre Bernard', 'date' => '2026-02-03', 'total' => 78.25, 'statut' => 'En livraison'],
];

// Déconnexion
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: login.php');
    exit;
}

// Calculer statistiques
$total_produits = count($produits);
$stock_total = array_sum(array_column($produits, 'stock'));
$total_commandes = count($commandes);
$revenu_total = array_sum(array_column($commandes, 'total'));
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - PharmaCorp</title>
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
                <a href="dashboard.php" class="nav-item active">📊 Dashboard</a>
                <a href="products.php" class="nav-item">📦 Produits</a>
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
                <h1>Tableau de bord</h1>
                <p>Bienvenue dans votre espace d'administration</p>
            </div>

            <!-- Stats Cards -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon">📦</div>
                    <div class="stat-content">
                        <h3>Produits</h3>
                        <p class="stat-value"><?php echo $total_produits; ?></p>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon">📊</div>
                    <div class="stat-content">
                        <h3>Stock total</h3>
                        <p class="stat-value"><?php echo $stock_total; ?></p>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon">📋</div>
                    <div class="stat-content">
                        <h3>Commandes</h3>
                        <p class="stat-value"><?php echo $total_commandes; ?></p>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon">💰</div>
                    <div class="stat-content">
                        <h3>Revenu total</h3>
                        <p class="stat-value"><?php echo number_format($revenu_total, 2); ?> €</p>
                    </div>
                </div>
            </div>

            <!-- Recent Orders -->
            <section class="admin-section">
                <div class="section-header">
                    <h2>Commandes récentes</h2>
                    <a href="orders.php" class="btn btn-secondary">Voir tout</a>
                </div>

                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Client</th>
                            <th>Date</th>
                            <th>Total</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach (array_slice($commandes, 0, 5) as $cmd): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($cmd['id']); ?></td>
                                <td><?php echo htmlspecialchars($cmd['client']); ?></td>
                                <td><?php echo $cmd['date']; ?></td>
                                <td><?php echo number_format($cmd['total'], 2); ?> €</td>
                                <td>
                                    <span class="badge badge-<?php echo strtolower(str_replace(' ', '-', $cmd['statut'])); ?>">
                                        <?php echo htmlspecialchars($cmd['statut']); ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="orders.php?id=<?php echo $cmd['id']; ?>" class="btn btn-small">Voir</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </section>

            <!-- Top Products -->
            <section class="admin-section">
                <div class="section-header">
                    <h2>Produits principaux</h2>
                    <a href="products.php" class="btn btn-secondary">Gérer</a>
                </div>

                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Nom</th>
                            <th>Catégorie</th>
                            <th>Prix</th>
                            <th>Stock</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach (array_slice($produits, 0, 5) as $p): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($p['nom']); ?></td>
                                <td><?php echo htmlspecialchars($p['categorie']); ?></td>
                                <td><?php echo number_format($p['prix'], 2); ?> €</td>
                                <td>
                                    <span class="stock-badge <?php echo $p['stock'] > 50 ? 'good' : 'low'; ?>">
                                        <?php echo $p['stock']; ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="products.php?edit=<?php echo $p['id']; ?>" class="btn btn-small">Éditer</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </section>
        </main>
    </div>
</body>
</html>
