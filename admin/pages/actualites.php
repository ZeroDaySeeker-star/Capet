<?php
/**
 * Page de gestion des actualités
 * CAPET CMS - Actualités
 */

require_once '../../config/auth.php';
require_once '../../config/database.php';
require_once '../../config/security.php';
require_once '../../config/functions.php';

define('ADMIN_AUTHENTICATED', true);

$page_title = "Actualités";

try {
    $database = new Database();
    $db = $database->getConnection();
    
    // Récupérer les actualités
    $query = "SELECT a.*, ad.nom_complet as auteur_nom 
              FROM actualites a 
              LEFT JOIN admins ad ON a.auteur_id = ad.id 
              ORDER BY a.created_at DESC";
    $stmt = $db->query($query);
    $actualites = $stmt->fetchAll();
    
} catch (PDOException $e) {
    error_log("Erreur actualités: " . $e->getMessage());
    $error = "Erreur lors du chargement des actualités";
}

include '../includes/header.php';
?>

<div class="page-header">
    <h1 class="page-title">📰 Actualités</h1>
    <a href="actualite_form" class="btn btn-primary">➕ Nouvelle actualité</a>
</div>

<div class="actualites-grid">
    <?php if (empty($actualites)): ?>
        <div class="empty-state">
            <div class="empty-icon">📰</div>
            <h3>Aucune actualité</h3>
            <p>Commencez par créer votre première actualité.</p>
        </div>
    <?php else: ?>
        <?php foreach ($actualites as $actu): ?>
        <div class="actu-card">
            <?php if ($actu['image']): ?>
                <div class="actu-image">
                    <img src="<?= SITE_URL ?>/uploads/<?= escape_html($actu['image']) ?>" alt="<?= escape_html($actu['titre']) ?>">
                </div>
            <?php endif; ?>
            
            <div class="actu-content">
                <div class="actu-meta">
                    <span class="actu-date"><?= format_datetime($actu['date_publication']) ?></span>
                    <span class="badge <?= $actu['publie'] ? 'badge-success' : 'badge-secondary' ?>">
                        <?= $actu['publie'] ? 'Publié' : 'Brouillon' ?>
                    </span>
                </div>
                
                <h3><?= escape_html($actu['titre']) ?></h3>
                
                <?php if ($actu['extrait']): ?>
                    <p class="actu-extrait"><?= escape_html($actu['extrait']) ?></p>
                <?php endif; ?>
                
                <div class="actu-footer">
                    <span class="actu-author">Par <?= escape_html($actu['auteur_nom'] ?? 'Inconnu') ?></span>
                    <div class="actu-actions">
                        <a href="actualite_form?id=<?= $actu['id'] ?>" class="btn-icon" title="Modifier">✏️</a>
                        <form method="POST" action="actualite_delete" style="display:inline;" onsubmit="return confirm('Supprimer cette actualité ?')">
                            <input type="hidden" name="csrf_token" value="<?= generate_csrf_token() ?>">
                            <input type="hidden" name="id" value="<?= $actu['id'] ?>">
                            <button type="submit" class="btn-icon" title="Supprimer" style="border:none; cursor:pointer;">🗑️</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<style>
.page-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 2rem;
}

.actualites-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
    gap: 1.5rem;
}

.actu-card {
    background: white;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: var(--shadow-sm);
    transition: var(--transition);
}

.actu-card:hover {
    box-shadow: var(--shadow-lg);
    transform: translateY(-5px);
}

.actu-image {
    width: 100%;
    height: 200px;
    overflow: hidden;
}

.actu-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.actu-content {
    padding: 1.5rem;
}

.actu-meta {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1rem;
}

.actu-date {
    font-size: 0.875rem;
    color: var(--text-light);
}

.actu-card h3 {
    font-family: var(--font-heading);
    font-size: 1.25rem;
    color: var(--primary-color);
    margin-bottom: 0.75rem;
}

.actu-extrait {
    color: var(--text-light);
    font-size: 0.95rem;
    margin-bottom: 1rem;
}

.actu-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding-top: 1rem;
    border-top: 1px solid var(--border-color);
}

.actu-author {
    font-size: 0.875rem;
    color: var(--text-light);
}

.actu-actions {
    display: flex;
    gap: 0.5rem;
}

.btn-icon {
    width: 36px;
    height: 36px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 8px;
    background: var(--bg-light);
    text-decoration: none;
    transition: var(--transition);
}

.btn-icon:hover {
    background: var(--secondary-color);
    transform: scale(1.1);
}

.empty-state {
    grid-column: 1 / -1;
    text-align: center;
    padding: 4rem 2rem;
    background: white;
    border-radius: 16px;
}

.empty-icon {
    font-size: 4rem;
    margin-bottom: 1rem;
}

.empty-state h3 {
    color: var(--primary-color);
    margin-bottom: 0.5rem;
}

.empty-state p {
    color: var(--text-light);
}
</style>

<?php include '../includes/footer.php'; ?>
