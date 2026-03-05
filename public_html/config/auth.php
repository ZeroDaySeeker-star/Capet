<?php
/**
 * Middleware d'authentification simplifié
 * CAPET CMS - Version Budget 200k FCFA
 */

// Démarrer la session si pas déjà démarrée
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/functions.php';

// Timeout de session (30 minutes)
$timeout_duration = SESSION_TIMEOUT;

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['admin_id'])) {
    // Sauvegarder l'URL demandée pour redirection après login
    $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'];
    header("Location: " . ADMIN_URL . "/login.php");
    exit();
}

// Vérifier le timeout de session
if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity']) > $timeout_duration) {
    // Session expirée
    session_unset();
    session_destroy();
    header("Location: " . ADMIN_URL . "/login.php?timeout=1");
    exit();
}

// Mettre à jour le timestamp d'activité
$_SESSION['last_activity'] = time();

// Régénérer l'ID de session périodiquement (sécurité)
if (!isset($_SESSION['created'])) {
    $_SESSION['created'] = time();
} else if (time() - $_SESSION['created'] > 1800) {
    // Régénérer toutes les 30 minutes
    session_regenerate_id(true);
    $_SESSION['created'] = time();
}

// Variables globales admin disponibles dans toutes les pages
$admin_id = $_SESSION['admin_id'];
$admin_username = $_SESSION['admin_username'];
$admin_nom = $_SESSION['admin_nom'];
$admin_role = $_SESSION['admin_role'] ?? 'admin';

// Fonction pour vérifier si l'utilisateur est connecté
function is_logged_in() {
    return isset($_SESSION['admin_id']);
}
?>
