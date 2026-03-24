<?php
/**
 * Page de gestion de la galerie
 * CAPET CMS - Galerie
 */

require_once '../../config/auth.php';
require_once '../../config/database.php';
require_once '../../config/security.php';
require_once '../../config/functions.php';

define('ADMIN_AUTHENTICATED', true);

$page_title = "Galerie";

try {
    $database = new Database();
    $db = $database->getConnection();
    
    $query = "SELECT * FROM galerie ORDER BY ordre ASC, created_at DESC";
    $stmt = $db->query($query);
    $images = $stmt->fetchAll();
    
} catch (PDOException $e) {
    error_log("Erreur galerie: " . $e->getMessage());
    $error = "Erreur lors du chargement de la galerie";
}

include '../includes/header.php';
?>

<div class="page-header">
    <h1 class="page-title">🖼️ Galerie Photos</h1>
    <a href="galerie_form" class="btn btn-primary">📸 Ajouter des images</a>
</div>

<div class="gallery-grid">
    <?php if (empty($images)): ?>
        <div class="empty-state">
            <div class="empty-icon">🖼️</div>
            <h3>Aucune image</h3>
            <p>Commencez par ajouter des images à votre galerie.</p>
        </div>
    <?php else: ?>
        <?php foreach ($images as $img): ?>
        <div class="gallery-item">
            <div class="gallery-image">
                <?php if ($img['type'] === 'video'): ?>
                    <video src="<?= SITE_URL ?>/uploads/galerie/<?= escape_html($img['fichier']) ?>" muted style="width:100%; height:100%; object-fit:cover;"></video>
                    <div class="video-badge">▶ Video</div>
                <?php else: ?>
                    <img src="<?= SITE_URL ?>/uploads/galerie/<?= escape_html($img['fichier']) ?>" alt="<?= escape_html($img['titre']) ?>">
                <?php endif; ?>
                <div class="gallery-overlay">
                    <button class="btn-icon-white" onclick="location.href='galerie_form?id=<?= $img['id'] ?>'" title="Modifier">✏️</button>
                    <form method="POST" action="galerie_delete" style="display:inline;" onsubmit="return confirm('Supprimer cet élément ?')">
                        <input type="hidden" name="csrf_token" value="<?= generate_csrf_token() ?>">
                        <input type="hidden" name="id" value="<?= $img['id'] ?>">
                        <button type="submit" class="btn-icon-white" title="Supprimer">🗑️</button>
                    </form>
                </div>
            </div>
            <div class="gallery-info">
                <h4><?= escape_html($img['titre']) ?></h4>
                <span class="gallery-category"><?= ucfirst($img['categorie']) ?></span>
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

.gallery-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 1.5rem;
}

.gallery-item {
    background: white;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: var(--shadow-sm);
    transition: var(--transition);
}

.gallery-item:hover {
    box-shadow: var(--shadow-lg);
    transform: translateY(-5px);
}

.gallery-image {
    position: relative;
    width: 100%;
    height: 250px;
    overflow: hidden;
}

.gallery-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.gallery-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0, 0, 0, 0.7);
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 1rem;
    opacity: 0;
    transition: var(--transition);
}

.gallery-item:hover .gallery-overlay {
    opacity: 1;
}

.btn-icon-white {
    width: 45px;
    height: 45px;
    border-radius: 50%;
    background: white;
    border: none;
    font-size: 1.25rem;
    cursor: pointer;
    transition: var(--transition);
}

.btn-icon-white:hover {
    transform: scale(1.1);
}

.gallery-info {
    padding: 1rem;
}

.gallery-info h4 {
    font-family: var(--font-heading);
    font-size: 1rem;
    color: var(--primary-color);
    margin-bottom: 0.5rem;
}

.gallery-category {
    font-size: 0.875rem;
    color: var(--text-light);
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
.video-badge {
    position: absolute;
    top: 10px;
    left: 10px;
    background: var(--secondary-color);
    color: white;
    padding: 0.25rem 0.75rem;
    border-radius: 9999px;
    font-size: 0.75rem;
    font-weight: 700;
    z-index: 5;
    box-shadow: var(--shadow-sm);
}
</style>

<?php include '../includes/footer.php'; ?>
