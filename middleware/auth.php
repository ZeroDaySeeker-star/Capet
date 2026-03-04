<?php
/**
 * Middleware d'Authentification Admin
 * Vérifie si l'utilisateur est connecté et sécurise la session.
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/security.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Vérifier si connecté
if (!isset($_SESSION['admin_id'])) {
    $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'];
    header("Location: " . SITE_URL . "/admin/login.php");
    exit();
}

// Vérifier Timeout (15 minutes d'inactivité)
if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > 900)) {
    session_unset();
    session_destroy();
    header("Location: " . SITE_URL . "/admin/login.php?timeout=1");
    exit();
}
$_SESSION['last_activity'] = time();

// Régénération ID session périodique (Anti-Fixation)
if (!isset($_SESSION['created'])) {
    $_SESSION['created'] = time();
} else if (time() - $_SESSION['created'] > 1800) {
    session_regenerate_id(true);
    $_SESSION['created'] = time();
}
