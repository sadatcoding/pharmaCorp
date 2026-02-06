<?php
session_start();

if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}

// Commandes de démonstration
$commandes = [
    ['id' => 'CMD001', 'client' => 'Jean Dupont', 'email' => 'jean@example.com', 'date' => '2026-02-05', 'total' => 45.99, 'statut' => 'Livrée', 'items' => 3],
    ['id' => 'CMD002', 'client' => 'Marie Martin', 'email' => 'marie@example.com', 'date' => '2026-02-04', 'total' => 32.50, 'statut' => 'En préparation', 'items' => 2],
    ['id' => 'CMD003', 'client' => 'Pierre Bernard', 'email' => 'pierre@example.com', 'date' => '2026-02-03', 'total' => 78.25, 'statut' => 'En livraison', 'items' => 5],
    ['id' => 'CMD004', 'client' => 'Sophie Lefevre', 'email' => 'sophie@example.com', 'date' => '2026-02-02', 'total' => 65.00, 'statut' => 'Livrée', 'items' => 4],
    ['id' => 'CMD005', 'client' => 'Luc Thomas', 'email' => 'luc@example.com', 'date' => '2026-02-01', 'total' => 89.99, 'statut' => 'Livrée', 'items' => 6],
];

$message = '';
$view_detail = false;
$detail_order = null;

// Voir les détails
if (isset($_GET['id'])) {
    $view_detail = true;
    foreach ($commandes as $cmd) {
        if ($cmd['id'] == $_GET['id']) {
            $detail_order = $cmd;
            break;
        }
    }
}

// Mettre à jour statut
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_statut'])) {
    $message = '✓ Statut de la commande mis à jour';
}

// Supprimer
if (isset($_GET['delete'])) {
    $message = '✓ Commande supprimée';
}

// Filtrer par statut
$filter_status = $_GET['filter'] ?? '';
$filtered_commandes = $filter_status ? array_filter($commandes, function($c) use ($filter_status) {
    return strtolower(str_replace(' ', '-', $c['statut'])) === $filter_status;
}) : $commandes;
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Commandes - Admin</title>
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
                <a href="orders.php" class="nav-item active">📋 Commandes</a>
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
                <h1>Gestion des commandes</h1>
                <div class="filter-buttons">
                    <a href="orders.php" class="btn btn-<?php echo !$filter_status ? 'primary' : 'secondary'; ?>">Toutes (<?php echo count($commandes); ?>)</a>
                    <a href="orders.php?filter=en-préparation" class="btn btn-<?php echo $filter_status === 'en-préparation' ? 'primary' : 'secondary'; ?>">En préparation</a>
                    <a href="orders.php?filter=en-livraison" class="btn btn-<?php echo $filter_status === 'en-livraison' ? 'primary' : 'secondary'; ?>">En livraison</a>
                    <a href="orders.php?filter=livrée" class="btn btn-<?php echo $filter_status === 'livrée' ? 'primary' : 'secondary'; ?>">Livrées</a>
                </div>
            </div>

            <?php if ($message): ?>
                <div class="alert alert-success"><?php echo $message; ?></div>
            <?php endif; ?>

            <?php if ($view_detail && $detail_order): ?>
                <!-- Detail View -->
                <section class="admin-section detail-section">
                    <div class="detail-header">
                        <h2>Commande <?php echo htmlspecialchars($detail_order['id']); ?></h2>
                        <a href="orders.php" class="btn btn-secondary">← Retour</a>
                    </div>

                    <div class="detail-grid">
                        <div class="detail-box">
                            <h3>Informations client</h3>
                            <p><strong>Nom:</strong> <?php echo htmlspecialchars($detail_order['client']); ?></p>
                            <p><strong>Email:</strong> <?php echo htmlspecialchars($detail_order['email']); ?></p>
                            <p><strong>Date:</strong> <?php echo $detail_order['date']; ?></p>
                        </div>

                        <div class="detail-box">
                            <h3>Statut du colis</h3>
                            <form method="POST">
                                <select name="statut" class="form-select">
                                    <option <?php echo $detail_order['statut'] == 'En attente' ? 'selected' : ''; ?>>En attente</option>
                                    <option <?php echo $detail_order['statut'] == 'En préparation' ? 'selected' : ''; ?>>En préparation</option>
                                    <option <?php echo $detail_order['statut'] == 'En livraison' ? 'selected' : ''; ?>>En livraison</option>
                                    <option <?php echo $detail_order['statut'] == 'Livrée' ? 'selected' : ''; ?>>Livrée</option>
                                </select>
                                <button type="submit" name="update_statut" class="btn btn-success">Mettre à jour</button>
                            </form>
                        </div>

                        <div class="detail-box">
                            <h3>Montant</h3>
                            <p class="amount"><?php echo number_format($detail_order['total'], 2); ?> €</p>
                        </div>
                    </div>

                    <div class="detail-box">
                        <h3>Produits commandés</h3>
                        <p>Nombre d'articles: <strong><?php echo $detail_order['items']; ?></strong></p>
                    </div>
                </section>

            <?php else: ?>
                <!-- List View -->
                <section class="admin-section">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Client</th>
                                <th>Email</th>
                                <th>Date</th>
                                <th>Articles</th>
                                <th>Total</th>
                                <th>Statut</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($filtered_commandes as $cmd): ?>
                                <tr>
                                    <td><strong><?php echo htmlspecialchars($cmd['id']); ?></strong></td>
                                    <td><?php echo htmlspecialchars($cmd['client']); ?></td>
                                    <td><?php echo htmlspecialchars($cmd['email']); ?></td>
                                    <td><?php echo $cmd['date']; ?></td>
                                    <td><?php echo $cmd['items']; ?></td>
                                    <td><?php echo number_format($cmd['total'], 2); ?> €</td>
                                    <td>
                                        <span class="badge badge-<?php echo strtolower(str_replace(' ', '-', $cmd['statut'])); ?>">
                                            <?php echo htmlspecialchars($cmd['statut']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <a href="orders.php?id=<?php echo $cmd['id']; ?>" class="btn btn-small">👁️ Voir</a>
                                        <a href="orders.php?delete=<?php echo $cmd['id']; ?>" class="btn btn-small btn-danger" onclick="return confirm('Supprimer?')">🗑️</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </section>
            <?php endif; ?>
        </main>
    </div>
</body>
</html>
