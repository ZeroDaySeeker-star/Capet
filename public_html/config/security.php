<?php
// Configuration sécurisée de la session (Avant session_start)
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.cookie_httponly', 1);
    ini_set('session.cookie_secure', isset($_SERVER['HTTPS'])); // True si HTTPS
    ini_set('session.cookie_samesite', 'Strict');
    ini_set('session.use_only_cookies', 1);
    ini_set('session.gc_maxlifetime', 1800); // 30 minutes
}

/**
 * Fonctions de sécurité avancées
 * CAPET CMS - Advanced Security Functions
 */

/**
 * Protection Rate Limiting (Anti-Brute Force)
 * @param string $key Clé unique (ex: 'login_ip_127.0.0.1')
 * @param int $limit Nombre max de tentatives
 * @param int $period Période en secondes
 * @return bool True si autorisé, False si bloqué
 */
function check_rate_limit($key, $limit = 5, $period = 300) {
    if (!isset($_SESSION['rate_limit'])) {
        $_SESSION['rate_limit'] = [];
    }
    
    $data = $_SESSION['rate_limit'][$key] ?? ['attempts' => 0, 'first_attempt' => time()];
    
    // Reset si période écoulée
    if (time() - $data['first_attempt'] > $period) {
        $data = ['attempts' => 1, 'first_attempt' => time()];
    } else {
        $data['attempts']++;
    }
    
    $_SESSION['rate_limit'][$key] = $data;
    
    return $data['attempts'] <= $limit;
}


/**
 * Nettoyer les entrées utilisateur
 */
function sanitize_input($data) {
    if (is_array($data)) {
        return array_map('sanitize_input', $data);
    }
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}

/**
 * Générer un token CSRF
 */
function generate_csrf_token() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Vérifier un token CSRF
 */
function verify_csrf_token($token) {
    if (!isset($_SESSION['csrf_token'])) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Créer un slug à partir d'un texte
 */
function create_slug($text) {
    // Convertir en minuscules
    $text = mb_strtolower($text, 'UTF-8');
    
    // Remplacer les caractères accentués
    $text = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $text);
    
    // Supprimer les caractères spéciaux
    $text = preg_replace('/[^a-z0-9\s-]/', '', $text);
    
    // Remplacer les espaces et tirets multiples par un seul tiret
    $text = preg_replace('/[\s-]+/', '-', $text);
    
    // Supprimer les tirets en début et fin
    return trim($text, '-');
}

/**
 * Valider une adresse email
 */
function validate_email($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Valider un numéro de téléphone (format Togo)
 */
function validate_phone($phone) {
    // Format: +228 XX XX XX XX ou 228XXXXXXXX ou XXXXXXXX
    $phone = preg_replace('/[^0-9]/', '', $phone);
    return preg_match('/^(228)?[0-9]{8}$/', $phone);
}

/**
 * Hasher un mot de passe
 */
function hash_password($password) {
    return password_hash($password, PASSWORD_DEFAULT);
}

/**
 * Vérifier un mot de passe
 */
function verify_password($password, $hash) {
    return password_verify($password, $hash);
}

/**
 * Générer un mot de passe aléatoire
 */
function generate_random_password($length = 12) {
    $chars = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*';
    $password = '';
    $max = strlen($chars) - 1;
    
    for ($i = 0; $i < $length; $i++) {
        $password .= $chars[random_int(0, $max)];
    }
    
    return $password;
}

/**
 * Valider la force d'un mot de passe
 */
function validate_password_strength($password) {
    $errors = [];
    
    if (strlen($password) < PASSWORD_MIN_LENGTH) {
        $errors[] = "Le mot de passe doit contenir au moins " . PASSWORD_MIN_LENGTH . " caractères";
    }
    
    if (!preg_match('/[A-Z]/', $password)) {
        $errors[] = "Le mot de passe doit contenir au moins une majuscule";
    }
    
    if (!preg_match('/[a-z]/', $password)) {
        $errors[] = "Le mot de passe doit contenir au moins une minuscule";
    }
    
    if (!preg_match('/[0-9]/', $password)) {
        $errors[] = "Le mot de passe doit contenir au moins un chiffre";
    }
    
    return $errors;
}

/**
 * Échapper les données pour l'affichage HTML
 */
function escape_html($data) {
    if (is_null($data)) {
        return '';
    }
    if (is_array($data)) {
        return array_map('escape_html', $data);
    }
    return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
}

/**
 * Rediriger vers une URL
 */
function redirect($url) {
    header("Location: " . $url);
    exit();
}



/**
 * Obtenir l'IP du visiteur
 */
function get_client_ip() {
    if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
        return $_SERVER['HTTP_CLIENT_IP'];
    } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        return $_SERVER['HTTP_X_FORWARDED_FOR'];
    } else {
        return $_SERVER['REMOTE_ADDR'];
    }
}

/**
 * Formater une date
 */
function format_date($date, $format = 'd/m/Y') {
    if (empty($date)) return '';
    $timestamp = is_numeric($date) ? $date : strtotime($date);
    return date($format, $timestamp);
}

/**
 * Formater une date et heure
 */
function format_datetime($datetime, $format = 'd/m/Y H:i') {
    if (empty($datetime)) return '';
    $timestamp = is_numeric($datetime) ? $datetime : strtotime($datetime);
    return date($format, $timestamp);
}

/**
 * Tronquer un texte
 */
function truncate_text($text, $length = 100, $suffix = '...') {
    if (mb_strlen($text) <= $length) {
        return $text;
    }
    return mb_substr($text, 0, $length) . $suffix;
}

/**
 * Uploader un fichier
 */
function upload_file($file, $destination_folder, $allowed_types = ALLOWED_IMAGE_TYPES) {
    $errors = [];
    
    // Vérifier les erreurs
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $errors[] = "Erreur lors de l'upload du fichier";
        return ['success' => false, 'errors' => $errors];
    }
    
    // Vérifier la taille
    if ($file['size'] > MAX_FILE_SIZE) {
        $errors[] = "Le fichier est trop volumineux (max " . (MAX_FILE_SIZE / 1024 / 1024) . " MB)";
        return ['success' => false, 'errors' => $errors];
    }
    
    // Vérifier le type MIME
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime_type = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);
    
    if (!in_array($mime_type, $allowed_types)) {
        $errors[] = "Type de fichier non autorisé";
        return ['success' => false, 'errors' => $errors];
    }
    
    // Générer un nom unique
    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = uniqid() . '_' . time() . '.' . $extension;
    $destination = $destination_folder . '/' . $filename;
    
    // Créer le dossier si nécessaire
    if (!is_dir($destination_folder)) {
        mkdir($destination_folder, 0755, true);
    }
    
    // Déplacer le fichier
    if (move_uploaded_file($file['tmp_name'], $destination)) {
        return ['success' => true, 'filename' => $filename, 'path' => $destination];
    } else {
        $errors[] = "Impossible de sauvegarder le fichier";
        return ['success' => false, 'errors' => $errors];
    }
}

/**
 * Supprimer un fichier
 */
function delete_file($filepath) {
    if (file_exists($filepath)) {
        return unlink($filepath);
    }
    return false;
}
?>
