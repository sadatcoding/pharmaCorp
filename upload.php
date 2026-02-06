<?php
/**
 * Configuration et gestion des uploads
 * Gestion sécurisée des téléchargements de fichiers
 */

// ==================== CONFIGURATION ====================

// Chemins
define('UPLOAD_BASE_DIR', __DIR__ . '/uploads');
define('UPLOAD_PRODUITS_DIR', UPLOAD_BASE_DIR . '/produits');
define('UPLOAD_TMP_DIR', UPLOAD_BASE_DIR . '/tmp');

// Types MIME autorisés
$ALLOWED_MIMES = [
    'image/jpeg' => ['jpg', 'jpeg'],
    'image/png' => ['png'],
    'image/webp' => ['webp'],
    'image/gif' => ['gif'],
];

// Extensions autorisées
$ALLOWED_EXTENSIONS = ['jpg', 'jpeg', 'png', 'webp', 'gif'];

// Tailles max (en bytes)
define('MAX_FILE_SIZE', 5 * 1024 * 1024); // 5 MB
define('MAX_IMAGE_SIZE', 10 * 1024 * 1024); // 10 MB

// Dimensions images
define('MIN_IMAGE_WIDTH', 100);
define('MIN_IMAGE_HEIGHT', 100);
define('MAX_IMAGE_WIDTH', 4000);
define('MAX_IMAGE_HEIGHT', 4000);

// Résolutions d'images recommandées
define('PRODUCT_IMAGE_WIDTH', 500);
define('PRODUCT_IMAGE_HEIGHT', 500);

// ==================== VALIDATION ====================

/**
 * Valider un fichier uploadé
 */
function validerFichier($file, $type = 'image') {
    global $ALLOWED_EXTENSIONS, $ALLOWED_MIMES;
    
    $errors = [];
    
    // Vérifier que le fichier existe
    if (!isset($file['tmp_name']) || empty($file['tmp_name'])) {
        return ['statut' => false, 'erreurs' => ['Aucun fichier fourni']];
    }
    
    // Vérifier les erreurs d'upload
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $messages_erreur = [
            UPLOAD_ERR_INI_SIZE => 'Le fichier dépasse la taille max du serveur',
            UPLOAD_ERR_FORM_SIZE => 'Le fichier dépasse la taille max du formulaire',
            UPLOAD_ERR_PARTIAL => 'Le fichier n\'a été partiellement uploadé',
            UPLOAD_ERR_NO_FILE => 'Aucun fichier uploadé',
            UPLOAD_ERR_NO_TMP_DIR => 'Dossier temporaire manquant',
            UPLOAD_ERR_CANT_WRITE => 'Erreur d\'écriture sur le disque',
        ];
        return ['statut' => false, 'erreurs' => [($messages_erreur[$file['error']] ?? 'Erreur inconnue')]];
    }
    
    // Vérifier la taille
    $max_size = ($type === 'image') ? MAX_IMAGE_SIZE : MAX_FILE_SIZE;
    if ($file['size'] > $max_size) {
        $errors[] = 'Le fichier dépasse ' . formatTaille($max_size);
    }
    
    // Vérifier l'extension
    $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($extension, $ALLOWED_EXTENSIONS)) {
        $errors[] = 'Extension non autorisée: ' . htmlspecialchars($extension);
    }
    
    // Vérifier le type MIME
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime_type = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);
    
    if (!isset($ALLOWED_MIMES[$mime_type])) {
        $errors[] = 'Type de fichier non autorisé: ' . htmlspecialchars($mime_type);
    }
    
    // Pour les images, vérifier les dimensions
    if ($type === 'image' && getimagesize($file['tmp_name'])) {
        $imagesize = getimagesize($file['tmp_name']);
        $width = $imagesize[0];
        $height = $imagesize[1];
        
        if ($width < MIN_IMAGE_WIDTH || $height < MIN_IMAGE_HEIGHT) {
            $errors[] = 'Image trop petite. Minimum: ' . MIN_IMAGE_WIDTH . 'x' . MIN_IMAGE_HEIGHT . 'px';
        }
        
        if ($width > MAX_IMAGE_WIDTH || $height > MAX_IMAGE_HEIGHT) {
            $errors[] = 'Image trop grande. Maximum: ' . MAX_IMAGE_WIDTH . 'x' . MAX_IMAGE_HEIGHT . 'px';
        }
    }
    
    // Vérifier que ce n'est pas un fichier dangereux
    $contenu = file_get_contents($file['tmp_name'], false, null, 0, 100);
    if (preg_match('/^<\?php|<\?|%3C\?|%3Cscript/', $contenu)) {
        $errors[] = 'Fichier dangereux détecté';
    }
    
    if (!empty($errors)) {
        return ['statut' => false, 'erreurs' => $errors];
    }
    
    return ['statut' => true, 'erreurs' => []];
}

/**
 * Générer un nom de fichier sécurisé et unique
 */
function genererNomFichier($nom_original, $prefixe = '') {
    $extension = strtolower(pathinfo($nom_original, PATHINFO_EXTENSION));
    
    // Créer un nom unique avec timestamp et hash
    $nom_base = pathinfo($nom_original, PATHINFO_FILENAME);
    $nom_base = preg_replace('/[^a-zA-Z0-9_-]/', '', $nom_base);
    $nom_base = substr($nom_base, 0, 30); // Limiter la longueur
    
    $timestamp = time();
    $hash = substr(md5($nom_original . $timestamp . mt_rand()), 0, 8);
    
    $nom_final = ($prefixe ? $prefixe . '_' : '') . $nom_base . '_' . $timestamp . '_' . $hash . '.' . $extension;
    
    return $nom_final;
}

/**
 * Uploader une image de produit
 */
function uploaderImageProduit($file, $produit_id) {
    // Valider le fichier
    $validation = validerFichier($file, 'image');
    if (!$validation['statut']) {
        return ['statut' => false, 'erreurs' => $validation['erreurs']];
    }
    
    // Générer un nom unique
    $nom_fichier = genererNomFichier($file['name'], 'produit_' . $produit_id);
    $chemin_destination = UPLOAD_PRODUITS_DIR . '/' . $nom_fichier;
    
    // Créer le dossier s'il n'existe pas
    if (!is_dir(UPLOAD_PRODUITS_DIR)) {
        mkdir(UPLOAD_PRODUITS_DIR, 0755, true);
    }
    
    // Déplacer le fichier
    if (!move_uploaded_file($file['tmp_name'], $chemin_destination)) {
        return ['statut' => false, 'erreurs' => ['Erreur lors du déplacement du fichier']];
    }
    
    // Optimiser l'image
    optimiserImage($chemin_destination);
    
    return [
        'statut' => true,
        'nom_fichier' => $nom_fichier,
        'chemin' => 'uploads/produits/' . $nom_fichier,
        'chemin_complet' => $chemin_destination
    ];
}

/**
 * Optimiser une image (resize, compression)
 */
function optimiserImage($chemin_fichier) {
    if (!extension_loaded('gd')) {
        return; // GD non disponible
    }
    
    $imagesize = getimagesize($chemin_fichier);
    if (!$imagesize) return;
    
    $width = $imagesize[0];
    $height = $imagesize[1];
    $type = $imagesize[2];
    
    // Charger l'image en fonction du type
    switch ($type) {
        case IMAGETYPE_JPEG:
            $image = imagecreatefromjpeg($chemin_fichier);
            break;
        case IMAGETYPE_PNG:
            $image = imagecreatefrompng($chemin_fichier);
            break;
        case IMAGETYPE_GIF:
            $image = imagecreatefromgif($chemin_fichier);
            break;
        case IMAGETYPE_WEBP:
            $image = imagecreatefromwebp($chemin_fichier);
            break;
        default:
            return;
    }
    
    // Calculer les nouvelles dimensions (garder le ratio)
    $max_width = PRODUCT_IMAGE_WIDTH;
    $max_height = PRODUCT_IMAGE_HEIGHT;
    
    if ($width > $max_width || $height > $max_height) {
        $ratio = min($max_width / $width, $max_height / $height);
        $new_width = (int)($width * $ratio);
        $new_height = (int)($height * $ratio);
        
        // Créer une nouvelle image redimensionnée
        $image_redimensionnee = imagecreatetruecolor($new_width, $new_height);
        imagecopyresampled(
            $image_redimensionnee, $image,
            0, 0, 0, 0,
            $new_width, $new_height,
            $width, $height
        );
        
        imagedestroy($image);
        $image = $image_redimensionnee;
    }
    
    // Sauvegarder l'image optimisée
    switch ($type) {
        case IMAGETYPE_JPEG:
            imagejpeg($image, $chemin_fichier, 85); // 85% qualité
            break;
        case IMAGETYPE_PNG:
            imagepng($image, $chemin_fichier, 9); // Compression max
            break;
    }
    
    imagedestroy($image);
}

/**
 * Supprimer une image
 */
function supprimerImage($chemin_relatif) {
    if (empty($chemin_relatif)) return true;
    
    $chemin_complet = __DIR__ . '/' . $chemin_relatif;
    
    // Sécurité: vérifier que le chemin est dans le répertoire uploads
    $chemin_uploads = realpath(UPLOAD_BASE_DIR);
    $chemin_fichier = realpath($chemin_complet);
    
    if ($chemin_fichier && strpos($chemin_fichier, $chemin_uploads) === 0) {
        if (file_exists($chemin_fichier) && is_file($chemin_fichier)) {
            return unlink($chemin_fichier);
        }
    }
    
    return true;
}

/**
 * Formater une taille en bytes
 */
function formatTaille($bytes) {
    $units = ['B', 'KB', 'MB', 'GB'];
    $bytes = max($bytes, 0);
    $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
    $pow = min($pow, count($units) - 1);
    $bytes /= (1 << (10 * $pow));
    
    return round($bytes, 2) . ' ' . $units[$pow];
}

/**
 * Obtenir les informations d'un fichier uploadé
 */
function obtenirInfoFichier($chemin_relatif) {
    $chemin_complet = __DIR__ . '/' . $chemin_relatif;
    
    if (!file_exists($chemin_complet)) {
        return null;
    }
    
    return [
        'nom' => basename($chemin_complet),
        'taille' => filesize($chemin_complet),
        'taille_formatee' => formatTaille(filesize($chemin_complet)),
        'date_creation' => filemtime($chemin_complet),
        'existe' => true
    ];
}

/**
 * Nettoyer les fichiers temporaires
 */
function nettoyerTemporaires() {
    if (!is_dir(UPLOAD_TMP_DIR)) return;
    
    $fichiers = scandir(UPLOAD_TMP_DIR);
    $temps_actuel = time();
    $age_max = 24 * 60 * 60; // 24 heures
    
    foreach ($fichiers as $fichier) {
        if ($fichier === '.' || $fichier === '..') continue;
        
        $chemin = UPLOAD_TMP_DIR . '/' . $fichier;
        $age = $temps_actuel - filemtime($chemin);
        
        if ($age > $age_max && is_file($chemin)) {
            unlink($chemin);
        }
    }
}

/**
 * Obtenir les statistiques des uploads
 */
function obtenirStatsUploads() {
    $stats = [
        'total_fichiers' => 0,
        'total_taille' => 0,
        'par_type' => []
    ];
    
    foreach ([UPLOAD_PRODUITS_DIR, UPLOAD_TMP_DIR] as $dossier) {
        if (!is_dir($dossier)) continue;
        
        $fichiers = scandir($dossier);
        foreach ($fichiers as $fichier) {
            if ($fichier === '.' || $fichier === '..') continue;
            
            $chemin = $dossier . '/' . $fichier;
            if (is_file($chemin)) {
                $stats['total_fichiers']++;
                $stats['total_taille'] += filesize($chemin);
                
                $ext = strtolower(pathinfo($fichier, PATHINFO_EXTENSION));
                if (!isset($stats['par_type'][$ext])) {
                    $stats['par_type'][$ext] = 0;
                }
                $stats['par_type'][$ext]++;
            }
        }
    }
    
    return $stats;
}
