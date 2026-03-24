<?php
/**
 * Fonctions utilitaires pour l'administration
 * CAPET CMS - Helper Functions
 */

/**
 * Générer un slug à partir d'un texte
 */
function generate_slug($text) {
    // Convertir en minuscules
    $text = mb_strtolower($text, 'UTF-8');
    
    // Remplacer les caractères accentués
    $chars = [
        'à' => 'a', 'â' => 'a', 'ä' => 'a', 'á' => 'a', 'ã' => 'a',
        'è' => 'e', 'é' => 'e', 'ê' => 'e', 'ë' => 'e',
        'ì' => 'i', 'í' => 'i', 'î' => 'i', 'ï' => 'i',
        'ò' => 'o', 'ó' => 'o', 'ô' => 'o', 'ö' => 'o', 'õ' => 'o',
        'ù' => 'u', 'ú' => 'u', 'û' => 'u', 'ü' => 'u',
        'ç' => 'c', 'ñ' => 'n'
    ];
    $text = strtr($text, $chars);
    
    // Remplacer les caractères non alphanumériques par des tirets
    $text = preg_replace('/[^a-z0-9]+/', '-', $text);
    
    // Supprimer les tirets en début et fin
    $text = trim($text, '-');
    
    return $text;
}

/**
 * Upload sécurisé d'une image
 */
function upload_image($file, $directory = 'uploads/') {
    // Vérifier qu'un fichier a été uploadé
    if (!isset($file) || $file['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'error' => 'Aucun fichier uploadé ou erreur lors de l\'upload'];
    }
    
    // Vérifier la taille
    if ($file['size'] > MAX_FILE_SIZE) {
        return ['success' => false, 'error' => 'Le fichier est trop volumineux (max 5 MB)'];
    }
    
    // Vérifier le type MIME
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);
    
    if (!in_array($mime, ALLOWED_IMAGE_TYPES)) {
        return ['success' => false, 'error' => 'Type de fichier non autorisé'];
    }
    
    // Vérifier l'extension
    $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($extension, ALLOWED_IMAGE_EXTENSIONS)) {
        return ['success' => false, 'error' => 'Extension de fichier non autorisée'];
    }
    
    // Générer un nom unique
    $filename = uniqid() . '_' . time() . '.' . $extension;
    $filepath = ROOT_PATH . '/' . $directory . $filename;
    
    // Créer le dossier si nécessaire
    if (!file_exists(dirname($filepath))) {
        mkdir(dirname($filepath), 0755, true);
    }
    
    // Déplacer le fichier
    if (move_uploaded_file($file['tmp_name'], $filepath)) {
        return ['success' => true, 'filename' => $filename, 'path' => $directory . $filename];
    }
    
    return ['success' => false, 'error' => 'Erreur lors du déplacement du fichier'];
}

/**
 * Supprimer une image
 */
function delete_image($filename, $directory = 'uploads/') {
    // 1. Vérification basique
    if (empty($filename)) return false;
    
    // 2. Nettoyage du nom de fichier (Anti Path Traversal)
    $filename = basename($filename);
    
    // 3. Construction du chemin complet
    $filepath = ROOT_PATH . '/' . $directory . $filename;
    
    // 4. Résolution du chemin réel (Anti Path Traversal via liens symboliques ou ..)
    $realPath = realpath($filepath);
    
    // 5. Vérification de l'existence
    if ($realPath === false || !file_exists($realPath)) {
        return false; // Le fichier n'existe pas ou chemin invalide
    }
    
    // 6. Vérification que le fichier est bien dans le dossier uploads/
    // On s'assure que le chemin réel commence bien par le chemin racine + dossier uploads
    $uploadDir = realpath(ROOT_PATH . '/uploads/');
    
    if ($uploadDir === false || strpos($realPath, $uploadDir) !== 0) {
        error_log("Tentative de suppression hors du dossier uploads : " . $realPath);
        return false;
    }
    
    // 7. Suppression effective
    return unlink($realPath);
}


/**
 * Afficher un message flash
 */
function set_flash_message($type, $message) {
    $_SESSION['flash_message'] = [
        'type' => $type, // success, error, warning, info
        'message' => $message
    ];
}

/**
 * Récupérer et supprimer le message flash
 */
function get_flash_message() {
    if (isset($_SESSION['flash_message'])) {
        $flash = $_SESSION['flash_message'];
        unset($_SESSION['flash_message']);
        return $flash;
    }
    return null;
}

/**
 * Paginer des résultats
 */
function paginate($total_items, $items_per_page, $current_page = 1) {
    $total_pages = ceil($total_items / $items_per_page);
    $current_page = max(1, min($current_page, $total_pages));
    $offset = ($current_page - 1) * $items_per_page;
    
    return [
        'total_items' => $total_items,
        'total_pages' => $total_pages,
        'current_page' => $current_page,
        'items_per_page' => $items_per_page,
        'offset' => $offset,
        'has_previous' => $current_page > 1,
        'has_next' => $current_page < $total_pages
    ];
}

/**
 * Générer les liens de pagination HTML
 */
function render_pagination($pagination, $base_url) {
    if ($pagination['total_pages'] <= 1) return '';
    
    $html = '<div class="pagination">';
    
    // Bouton précédent
    if ($pagination['has_previous']) {
        $prev = $pagination['current_page'] - 1;
        $html .= '<a href="' . $base_url . '?page=' . $prev . '" class="pagination-link">← Précédent</a>';
    }
    
    // Numéros de page
    for ($i = 1; $i <= $pagination['total_pages']; $i++) {
        $active = $i == $pagination['current_page'] ? ' active' : '';
        $html .= '<a href="' . $base_url . '?page=' . $i . '" class="pagination-link' . $active . '">' . $i . '</a>';
    }
    
    // Bouton suivant
    if ($pagination['has_next']) {
        $next = $pagination['current_page'] + 1;
        $html .= '<a href="' . $base_url . '?page=' . $next . '" class="pagination-link">Suivant →</a>';
    }
    
    $html .= '</div>';
    
    return $html;
}
?>
