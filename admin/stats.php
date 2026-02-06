<?php
session_start();

if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}

// Données statistiques de démonstration
$stats = [
    'ventes_mensuelles' => 3245.99,
    'ventes_week' => 789.50,
    'ventes_today' => 125.00,
    'commandes_total' => 156,
    'commandes_en_cours' => 12,
    'clients_total' => 324,
    'produits_rupture' => 3,
    'taux_satisfaction' => 4.8,
];

$weekly_data = [
    ['jour' => 'Lun', 'ventes' => 125],
    ['jour' => 'Mar', 'ventes' => 180],
    ['jour' => 'Mer', 'ventes' => 156],
    ['jour' => 'Jeu', 'ventes' => 210],
    ['jour' => 'Ven', 'ventes' => 189],
    ['jour' => 'Sam', 'ventes' => 245],
    ['jour' => 'Dim', 'ventes' => 98],
];

$top_selling = [
    ['nom' => 'Paracétamol 1000mg', 'ventes' => 245, 'revenu' => 1957.55],
    ['nom' => 'Ibuprofen 200mg', 'ventes' => 198, 'revenu' => 1284.02],
    ['nom' => 'Vitamine C 1000mg', 'ventes' => 167, 'revenu' => 1668.33],
    ['nom' => 'Oméprazole 20mg', 'ventes' => 94, 'revenu' => 1221.06],
    ['nom' => 'Antihistaminique', 'ventes' => 112, 'revenu' => 1006.88],
];

$categories_sales = [
    ['cat' => 'Analgésiques', 'ventes' => 522],
    ['cat' => 'Anti-inflammatoires', 'ventes' => 198],
    ['cat' => 'Vitamines', 'ventes' => 167],
    ['cat' => 'Gastro-intestinaux', 'ventes' => 94],
    ['cat' => 'Antiallergiques', 'ventes' => 112],
];
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Statistiques - Admin</title>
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
                <a href="products.php" class="nav-item">📦 Produits</a>
                <a href="orders.php" class="nav-item">📋 Commandes</a>
                <a href="stats.php" class="nav-item active">📈 Statistiques</a>
            </nav>
            
            <div class="sidebar-footer">
                <p>Connecté: <strong><?php echo $_SESSION['admin_user']; ?></strong></p>
                <a href="?logout" class="btn btn-danger btn-small">Déconnexion</a>
            </div>
        </aside>

        <!-- Main content -->
        <main class="admin-main">
            <div class="admin-header">
                <h1>Statistiques & Analytics</h1>
            </div>

            <!-- KPI Cards -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon">💰</div>
                    <div class="stat-content">
                        <h3>Ventes ce mois</h3>
                        <p class="stat-value"><?php echo number_format($stats['ventes_mensuelles'], 2); ?> €</p>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon">📦</div>
                    <div class="stat-content">
                        <h3>Commandes</h3>
                        <p class="stat-value"><?php echo $stats['commandes_total']; ?></p>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon">👥</div>
                    <div class="stat-content">
                        <h3>Clients</h3>
                        <p class="stat-value"><?php echo $stats['clients_total']; ?></p>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon">⭐</div>
                    <div class="stat-content">
                        <h3>Satisfaction</h3>
                        <p class="stat-value"><?php echo $stats['taux_satisfaction']; ?>/5</p>
                    </div>
                </div>
            </div>

            <!-- Ventes de la semaine -->
            <section class="admin-section">
                <h2>Ventes de la semaine</h2>
                <div style="overflow-x: auto;">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Jour</th>
                                <th>Montant</th>
                                <th>Graphique</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($weekly_data as $day): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($day['jour']); ?></td>
                                    <td><?php echo number_format($day['ventes'], 2); ?> €</td>
                                    <td>
                                        <div style="background: linear-gradient(90deg, #2563eb 0%, #60a5fa 100%); 
                                                    width: <?php echo ($day['ventes'] / 300) * 100; ?>%; 
                                                    height: 30px; 
                                                    border-radius: 4px;
                                                    display: flex;
                                                    align-items: center;
                                                    color: white;
                                                    padding: 0 0.5rem;
                                                    font-size: 0.8rem;
                                                    font-weight: bold;">
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </section>

            <!-- Produits les plus vendus -->
            <section class="admin-section">
                <h2>Produits les plus vendus</h2>
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Produit</th>
                            <th>Unités vendues</th>
                            <th>Revenu</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($top_selling as $product): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($product['nom']); ?></td>
                                <td>
                                    <strong><?php echo $product['ventes']; ?></strong>
                                </td>
                                <td><?php echo number_format($product['revenu'], 2); ?> €</td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </section>

            <!-- Ventes par catégorie -->
            <section class="admin-section">
                <h2>Ventes par catégorie</h2>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem;">
                    <?php foreach ($categories_sales as $cat): ?>
                        <div style="background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%); 
                                    color: white; 
                                    padding: 1.5rem; 
                                    border-radius: 0.5rem;">
                            <h3 style="margin: 0 0 0.5rem 0;"><?php echo htmlspecialchars($cat['cat']); ?></h3>
                            <p style="font-size: 1.5rem; font-weight: bold; margin: 0;"><?php echo $cat['ventes']; ?> ventes</p>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>

            <!-- Résumé -->
            <section class="admin-section">
                <h2>Résumé du mois</h2>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1rem;">
                    <div style="background: var(--light-bg); padding: 1rem; border-radius: 0.5rem;">
                        <p><strong>Ventes semaine:</strong> <?php echo number_format($stats['ventes_week'], 2); ?> €</p>
                    </div>
                    <div style="background: var(--light-bg); padding: 1rem; border-radius: 0.5rem;">
                        <p><strong>Ventes aujourd'hui:</strong> <?php echo number_format($stats['ventes_today'], 2); ?> €</p>
                    </div>
                    <div style="background: var(--light-bg); padding: 1rem; border-radius: 0.5rem;">
                        <p><strong>Commandes en cours:</strong> <?php echo $stats['commandes_en_cours']; ?></p>
                    </div>
                    <div style="background: var(--light-bg); padding: 1rem; border-radius: 0.5rem;">
                        <p><strong>Produits en rupture:</strong> <?php echo $stats['produits_rupture']; ?></p>
                    </div>
                </div>
            </section>
        </main>
    </div>
</body>
</html>
