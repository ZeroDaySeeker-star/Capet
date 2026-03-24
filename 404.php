<?php
/**
 * Page 404 - Page non trouvée
 * CAPET CMS
 */

require_once 'config/config.php';
require_once 'config/database.php';

$page_title = 'Page non trouvée';
include 'includes/header.php';
?>

<div class="container" style="padding: 8rem 2rem; text-align: center;">
    <div style="max-width: 600px; margin: 0 auto;">
        <div style="font-size: 8rem; font-weight: 700; color: var(--secondary-color); line-height: 1;">404</div>
        <h1 style="margin-bottom: 1.5rem;">Oups ! Page introuvable</h1>
        <p style="font-size: 1.2rem; color: var(--text-light); margin-bottom: 2.5rem;">
            La page que vous recherchez semble avoir été déplacée, supprimée ou n'existe pas.
        </p>
        
        <div class="grid-buttons" style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
            <a href="<?= SITE_URL ?>" class="btn btn-primary">
                Retour à l'accueil
            </a>
            <a href="<?= SITE_URL ?>/contact.php" class="btn btn-outline">
                Nous contacter
            </a>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
