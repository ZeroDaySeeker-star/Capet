<?php
/**
 * Header du site public CAPET
 */

// Récupérer les paramètres du site depuis la BDD
try {
    require_once __DIR__ . '/../config/database.php';
    $database = new Database();
    $db = $database->getConnection();
    
    $query = "SELECT * FROM parametres LIMIT 1";
    $stmt = $db->query($query);
    $site_params = $stmt->fetch();
} catch (Exception $e) {
    // Valeurs par défaut si erreur BDD
    $site_params = [
        'nom_site' => 'CAPET',
        'telephone' => '+228 93 21 85 99',
        'email' => 'cpl.capet@gmail.com',
        'adresse' => 'KEGUE – AGOE, Lomé, Togo'
    ];
}

$current_page = basename($_SERVER['PHP_SELF'], '.php');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="CAPET - Complexe d'Apprentissage et de Perfectionnement en Enseignement Technique. École privée à Lomé, Togo. Primaire, Collège et Lycée.">
    <title><?= htmlspecialchars($page_title ?? 'Accueil') ?> - CAPET | École Privée à Lomé, Togo</title>
    <meta property="og:title" content="<?= $page_title ?? 'Accueil' ?> - CAPET | École Privée à Lomé, Togo">
    <meta property="og:description" content="Complexe d'Apprentissage et de Perfectionnement en Enseignement Technique. Formation d'excellence, primaire, collège et lycée à Lomé.">
    <meta property="og:image" content="<?= SITE_URL ?>/assets/images/og-image.jpg">
    <meta property="og:url" content="<?= (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]" ?>">
    <meta property="og:type" content="website">
    <meta property="og:locale" content="fr_TG">
    <meta http-equiv="Content-Security-Policy" content="default-src 'self'; script-src 'self' 'unsafe-inline' https://cdn.jsdelivr.net; style-src 'self' 'unsafe-inline' https://fonts.googleapis.com; font-src 'self' https://fonts.gstatic.com; img-src 'self' data: https:; frame-src 'self' https://www.google.com;">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Poppins:wght@500;600;700&display=swap" rel="stylesheet">
    <link rel="icon" type="image/png" href="<?= SITE_URL ?>/assets/images/logo.png">
    <meta name="theme-color" content="#0f172a">
    <link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/style.css">
</head>
<body>
    <!-- HEADER -->
    <header>
        <div class="header-container">
            <div class="logo">
                <img src="<?= SITE_URL ?>/assets/images/logo.png" alt="Logo CAPET" class="logo-image">
                <div class="logo-text">
                    <span class="logo-name"><?= htmlspecialchars($site_params['nom_site'] ?? 'CAPET') ?></span>
                    <p>École Privée - Lomé, Togo</p>
                </div>
            </div>
            <button class="menu-toggle" aria-label="Menu">☰</button>
            <nav>
                <ul>
                    <li><a href="<?= SITE_URL ?>/index.php" class="<?= $current_page == 'index' ? 'active' : '' ?>">Accueil</a></li>
                    <li><a href="<?= SITE_URL ?>/about.html" class="<?= $current_page == 'about' ? 'active' : '' ?>">À propos</a></li>
                    <li><a href="<?= SITE_URL ?>/director.html" class="<?= $current_page == 'director' ? 'active' : '' ?>">Mot du Directeur</a></li>
                    <li><a href="<?= SITE_URL ?>/programs.php" class="<?= $current_page == 'programs' ? 'active' : '' ?>">Programmes</a></li>
                    <li><a href="<?= SITE_URL ?>/levels.html" class="<?= $current_page == 'levels' ? 'active' : '' ?>">Niveaux</a></li>
                    <li><a href="<?= SITE_URL ?>/admission.php" class="<?= $current_page == 'admission' ? 'active' : '' ?>">Inscription</a></li>
                    <li><a href="<?= SITE_URL ?>/news.php" class="<?= $current_page == 'news' ? 'active' : '' ?>">Actualités</a></li>
                    <li><a href="<?= SITE_URL ?>/gallery.php" class="<?= $current_page == 'gallery' ? 'active' : '' ?>">Galerie</a></li>
                    <li><a href="<?= SITE_URL ?>/results.html" class="<?= $current_page == 'results' ? 'active' : '' ?>">Résultats</a></li>
                    <li><a href="<?= SITE_URL ?>/contact.php" class="<?= $current_page == 'contact' ? 'active' : '' ?>">Contact</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- URGENCY BANNER -->
    <div class="urgency-banner">
        <div class="urgency-content">
            <span class="urgency-icon">⚡</span>
            <span class="urgency-text">Places limitées pour l'année 2025-2026 - Inscrivez-vous maintenant !</span>
            <a href="<?= SITE_URL ?>/admission.php" class="urgency-cta">Réserver ma place</a>
        </div>
    </div>
