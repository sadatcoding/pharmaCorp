<?php
/**
 * Script d'installation de PharmaCorp
 * Exécutez ce script pour créer la base de données et charger les données de test
 */

// Paramètres de connexion
$host = 'localhost';
$user = 'root';
$pass = '';
$db_name = 'pharmacorp';
$port = 3306;

// Créer la connexion sans base de données d'abord
try {
    $pdo = new PDO("mysql:host=$host;port=$port", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    ]);
} catch (PDOException $e) {
    die('Erreur de connexion: ' . $e->getMessage());
}

// Lire le fichier SQL
$sql_file = __DIR__ . '/database.sql';

if (!file_exists($sql_file)) {
    die("Erreur: Le fichier database.sql n'existe pas");
}

$sql_content = file_get_contents($sql_file);

// Exécuter les commandes SQL
$commands = explode(';', $sql_content);

try {
    foreach ($commands as $command) {
        $command = trim($command);
        
        // Ignorer les commentaires et les lignes vides
        if (empty($command) || 
            strpos($command, '--') === 0 || 
            strpos($command, '/*') === 0) {
            continue;
        }
        
        // Ignorer les commentaires de fin de ligne
        $lines = explode("\n", $command);
        $filtered_lines = [];
        
        foreach ($lines as $line) {
            $line = trim($line);
            if (!empty($line) && strpos($line, '--') !== 0) {
                $filtered_lines[] = $line;
            }
        }
        
        $command = implode("\n", $filtered_lines);
        
        if (!empty($command)) {
            $pdo->exec($command);
            echo "✓ Commande exécutée\n";
        }
    }
    
    echo "\n✅ Installation terminée avec succès!\n\n";
    echo "Informations de connexion:\n";
    echo "- Host: $host\n";
    echo "- Database: $db_name\n";
    echo "- User: $user\n\n";
    echo "Identifiants Admin:\n";
    echo "- Username: admin\n";
    echo "- Password: admin123\n\n";
    echo "URL: http://localhost/admin/login.php\n";
    
} catch (PDOException $e) {
    echo "❌ Erreur lors de l'installation: " . $e->getMessage() . "\n";
    echo "Message: " . $e->getMessage() . "\n";
}
?>
