<?php
/**
 * API de traitement des uploads
 * Endpoint pour uploader les fichiers
 */

session_start();
require_once 'upload.php';

// Vérifier que l'utilisateur est admin
if (!isset($_SESSION['admin_logged_in'])) {
    http_response_code(401);
    echo json_encode(['statut' => false, 'message' => 'Non autorisé']);
    exit;
}

// Configuration JSON
header('Content-Type: application/json');

// ==================== UPLOAD IMAGE PRODUIT ====================

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['image'])) {
    
    $produit_id = $_POST['produit_id'] ?? 0;
    
    if (!$produit_id || !is_numeric($produit_id)) {
        http_response_code(400);
        echo json_encode([
            'statut' => false,
            'message' => 'ID produit invalide'
        ]);
        exit;
    }
    
    // Uploader l'image
    $resultat = uploaderImageProduit($_FILES['image'], $produit_id);
    
    if ($resultat['statut']) {
        // Retourner le chemin du fichier uploadé
        http_response_code(200);
        echo json_encode([
            'statut' => true,
            'message' => 'Image uploadée avec succès',
            'data' => [
                'nom_fichier' => $resultat['nom_fichier'],
                'chemin' => $resultat['chemin'],
                'url' => '/' . $resultat['chemin']
            ]
        ]);
    } else {
        http_response_code(400);
        echo json_encode([
            'statut' => false,
            'message' => 'Erreur lors de l\'upload',
            'erreurs' => $resultat['erreurs']
        ]);
    }
    exit;
}

// ==================== SUPPRIMER IMAGE ====================

if ($_SERVER['REQUEST_METHOD'] === 'DELETE' && isset($_GET['fichier'])) {
    
    $fichier = $_GET['fichier'];
    
    // Sécurité: vérifier le format du chemin
    if (strpos($fichier, '../') !== false || strpos($fichier, '..\\') !== false) {
        http_response_code(400);
        echo json_encode(['statut' => false, 'message' => 'Chemin invalide']);
        exit;
    }
    
    if (supprimerImage($fichier)) {
        echo json_encode([
            'statut' => true,
            'message' => 'Image supprimée'
        ]);
    } else {
        http_response_code(500);
        echo json_encode([
            'statut' => false,
            'message' => 'Erreur lors de la suppression'
        ]);
    }
    exit;
}

// ==================== OBTENIR LES STATS ====================

if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['action']) && $_GET['action'] === 'stats') {
    
    $stats = obtenirStatsUploads();
    
    echo json_encode([
        'statut' => true,
        'data' => $stats
    ]);
    exit;
}

// ==================== ERREUR 404 ====================

http_response_code(404);
echo json_encode(['statut' => false, 'message' => 'Endpoint non trouvé']);
