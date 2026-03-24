<?php
/**
 * Header admin réutilisable
 * CAPET CMS - Admin Header
 */

// Cette page doit être incluse après auth.php
if (!defined('ADMIN_AUTHENTICATED')) {
    die('Accès non autorisé');
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $page_title ?? 'Administration' ?> - CAPET</title>
    <link rel="stylesheet" href="<?= ADMIN_URL ?>/assets/css/admin.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <div class="admin-wrapper">
        <!-- Sidebar -->
        <?php include 'sidebar.php'; ?>
        
        <!-- Main Content -->
        <div class="main-content">
            <!-- Top Header -->
            <header class="top-header">
                <div class="header-left">
                    <button class="menu-toggle" id="menuToggle">
                        <span></span>
                        <span></span>
                        <span></span>
                    </button>
                    <h1 class="page-title"><?= $page_title ?? 'Tableau de bord' ?></h1>
                </div>
                
                <div class="header-right">
                    <div class="user-menu">
                        <div class="user-info">
                            <span class="user-name"><?= escape_html($admin_nom) ?></span>
                            <span class="user-role"><?= $admin_role === 'super_admin' ? 'Super Admin' : 'Admin' ?></span>
                        </div>
                        <div class="user-avatar">
                            <?= strtoupper(substr($admin_nom, 0, 1)) ?>
                        </div>
                        <div class="user-dropdown">
                            <a href="<?= ADMIN_URL ?>/pages/profil.php">Mon profil</a>
                            <a href="<?= ADMIN_URL ?>/logout.php">Déconnexion</a>
                        </div>
                    </div>
                </div>
            </header>
            
            <!-- Page Content -->
            <div class="page-content">
