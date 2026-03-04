<?php
/**
 * Sidebar admin simplifié
 * CAPET CMS - Version Budget 200k FCFA
 */
?>
<aside class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <div class="logo-container">
            <img src="<?= SITE_URL ?>/assets/images/logo.png" alt="Logo CAPET" class="logo-icon">
            <div class="logo-text">
                <h1>CAPET</h1>
                <p>Administration</p>
            </div>
        </div>
    </div>
    
    <div class="sidebar-user">
        <a href="<?= ADMIN_URL ?>/pages/profil.php" class="user-profile-link">
            <div class="user-avatar-small">
                <span><?= strtoupper(substr($_SESSION['admin_nom'] ?? 'A', 0, 1)) ?></span>
            </div>
            <div class="user-info">
                <span class="user-name"><?= escape_html($_SESSION['admin_nom'] ?? 'Administrateur') ?></span>
                <span class="user-role">Administrateur</span>
            </div>
        </a>
    </div>
    
    <nav class="sidebar-nav">
        <a href="<?= ADMIN_URL ?>/index.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'index.php' ? 'active' : '' ?>">
            <span class="nav-link-icon">📊</span>
            <span class="nav-link-text">Tableau de bord</span>
        </a>
        
        <div class="nav-section">
            <span class="nav-section-title">Contenu</span>
        </div>
        
        <a href="<?= ADMIN_URL ?>/pages/actualites.php" class="nav-link">
            <span class="nav-link-icon">📰</span>
            <span class="nav-link-text">Actualités</span>
        </a>
        
        <a href="<?= ADMIN_URL ?>/pages/programmes.php" class="nav-link">
            <span class="nav-link-icon">📚</span>
            <span class="nav-link-text">Programmes</span>
        </a>
        
        <a href="<?= ADMIN_URL ?>/pages/galerie.php" class="nav-link">
            <span class="nav-link-icon">🖼️</span>
            <span class="nav-link-text">Galerie</span>
        </a>
        
        <div class="nav-section">
            <span class="nav-section-title">Communication</span>
        </div>
        
        <a href="<?= ADMIN_URL ?>/pages/messages.php" class="nav-link">
            <span class="nav-link-icon">💬</span>
            <span class="nav-link-text">Messages</span>
        </a>
        
        <a href="<?= ADMIN_URL ?>/pages/inscriptions.php" class="nav-link">
            <span class="nav-link-icon">📝</span>
            <span class="nav-link-text">Inscriptions</span>
        </a>
        
        <div class="nav-section">
            <span class="nav-section-title">Compte</span>
        </div>
        
        <a href="<?= ADMIN_URL ?>/pages/profil.php" class="nav-link">
            <span class="nav-link-icon">👤</span>
            <span class="nav-link-text">Mon Profil</span>
        </a>

        <a href="<?= ADMIN_URL ?>/logout.php" class="nav-link">
            <span class="nav-link-icon">🚪</span>
            <span class="nav-link-text">Déconnexion</span>
        </a>
    </nav>
    
    <div class="sidebar-footer">
        <a href="<?= SITE_URL ?>" target="_blank" class="site-link">
            <span>🌐</span>
            <span>Voir le site</span>
            <span>→</span>
        </a>
    </div>
</aside>

<style>
.sidebar-user {
    padding: 0 1rem 1rem;
    margin-bottom: 1rem;
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
}

.user-profile-link {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 10px;
    border-radius: 12px;
    background: rgba(255, 255, 255, 0.05);
    text-decoration: none;
    color: white;
    transition: all 0.2s;
}

.user-profile-link:hover {
    background: rgba(255, 255, 255, 0.1);
}

.user-avatar-small {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: var(--secondary-color);
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.user-avatar-small span {
    font-weight: bold;
    font-size: 1.2rem;
    color: white;
}

.user-info {
    display: flex;
    flex-direction: column;
    overflow: hidden;
}

.user-name {
    font-weight: 600;
    font-size: 0.95rem;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.user-role {
    font-size: 0.75rem;
    color: rgba(255, 255, 255, 0.7);
}
</style>
