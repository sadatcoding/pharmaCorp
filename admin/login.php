<?php
session_start();

// Admin par défaut (en production, utiliser une base de données)
$admin_user = 'admin';
$admin_pass = 'admin123';

// Message d'erreur
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    
    if ($username === $admin_user && $password === $admin_pass) {
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_user'] = $username;
        header('Location: dashboard.php');
        exit;
    } else {
        $error = 'Identifiants incorrects';
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Connexion</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body class="login-page">
    <div class="login-container">
        <div class="login-box">
            <h1>🔐 Admin PharmaCorp</h1>
            
            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <form method="POST">
                <div class="form-group">
                    <label for="username">Nom d'utilisateur</label>
                    <input type="text" id="username" name="username" required>
                </div>
                
                <div class="form-group">
                    <label for="password">Mot de passe</label>
                    <input type="password" id="password" name="password" required>
                </div>
                
                <button type="submit" class="btn btn-primary btn-block">Se connecter</button>
            </form>
            
            <p class="help-text">
                Identifiants de démo: <br>
                Utilisateur: <strong>admin</strong><br>
                Mot de passe: <strong>admin123</strong>
            </p>
            
            <a href="../index.php" class="back-link">← Retour à la boutique</a>
        </div>
    </div>
</body>
</html>
