<?php
/**
 * Page Galerie CAPET - Version dynamique
 */

require_once 'config/config.php';
require_once 'config/database.php';

$page_title = 'Galerie';

// Récupérer toutes les images de la galerie
try {
    $database = new Database();
    $db = $database->getConnection();
    
    // Récupérer les catégories
    $query = "SELECT DISTINCT categorie FROM galerie ORDER BY categorie";
    $stmt = $db->query($query);
    $categories = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    // Récupérer toutes les images
    $query = "SELECT * FROM galerie ORDER BY ordre ASC, created_at DESC";
    $stmt = $db->query($query);
    $images = $stmt->fetchAll();
    
    // Grouper par catégorie
    $images_par_categorie = [];
    foreach ($images as $img) {
        $cat = $img['categorie'] ?: 'general';
        if (!isset($images_par_categorie[$cat])) {
            $images_par_categorie[$cat] = [];
        }
        $images_par_categorie[$cat][] = $img;
    }
} catch (Exception $e) {
    $images = [];
    $images_par_categorie = [];
}

include 'includes/header.php';
?>

<!-- HERO SECTION -->
<section class="hero hero-small">
    <div class="hero-content">
        <h1>🖼️ Galerie Photos</h1>
        <p class="hero-subtitle">Découvrez la vie au CAPET en images</p>
    </div>
</section>

<!-- GALERIE -->
<section>
    <div class="container">
        <?php if (!empty($images_par_categorie)): ?>
            <?php foreach ($images_par_categorie as $categorie => $imgs): ?>
                <div class="gallery-section">
                    <h2 class="gallery-category-title">
                        <?php
                        $cat_names = [
                            'general' => '📸 Général',
                            'evenements' => '🎉 Événements',
                            'activites' => '⚽ Activités',
                            'infrastructure' => '🏫 Infrastructure'
                        ];
                        echo $cat_names[$categorie] ?? ucfirst($categorie);
                        ?>
                    </h2>
                    <div class="gallery-grid">
                        <?php foreach ($imgs as $img): ?>
                            <div class="gallery-item">
                                <img src="<?= SITE_URL ?>/uploads/galerie/<?= htmlspecialchars($img['fichier']) ?>" 
                                     alt="<?= htmlspecialchars($img['titre']) ?>"
                                     onclick="openLightbox('<?= htmlspecialchars($img['fichier']) ?>', '<?= htmlspecialchars($img['titre']) ?>')">
                                <div class="gallery-caption">
                                    <?= htmlspecialchars($img['titre']) ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="empty-state">
                <div class="empty-icon">🖼️</div>
                <h2>Galerie en construction</h2>
                <p>Les photos seront bientôt disponibles !</p>
                <a href="<?= SITE_URL ?>/index.php" class="btn btn-primary mt-2">Retour à l'accueil</a>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Lightbox -->
<div id="lightbox" class="lightbox" onclick="closeLightbox()">
    <span class="lightbox-close">&times;</span>
    <img id="lightbox-img" src="" alt="">
    <div id="lightbox-caption"></div>
</div>

<style>
.hero-small {
    padding: 4rem 2rem;
    min-height: auto;
}

.gallery-section {
    margin-bottom: 4rem;
}

.gallery-category-title {
    font-family: 'Poppins', sans-serif;
    font-size: 1.75rem;
    color: #1a1a2e;
    margin-bottom: 2rem;
    padding-bottom: 0.75rem;
    border-bottom: 3px solid #3b82f6;
}

.gallery-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 1.5rem;
}

.gallery-item {
    position: relative;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    cursor: pointer;
}

.gallery-item:hover {
    transform: translateY(-8px);
    box-shadow: 0 12px 24px rgba(0, 0, 0, 0.15);
}

.gallery-item img {
    width: 100%;
    height: 250px;
    object-fit: cover;
    display: block;
}

.gallery-caption {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    background: linear-gradient(to top, rgba(0,0,0,0.8), transparent);
    color: white;
    padding: 1rem;
    font-size: 0.9rem;
    transform: translateY(100%);
    transition: transform 0.3s ease;
}

.gallery-item:hover .gallery-caption {
    transform: translateY(0);
}

/* Lightbox */
.lightbox {
    display: none;
    position: fixed;
    z-index: 9999;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.95);
    align-items: center;
    justify-content: center;
    flex-direction: column;
}

.lightbox.active {
    display: flex;
}

.lightbox-close {
    position: absolute;
    top: 20px;
    right: 40px;
    color: white;
    font-size: 3rem;
    cursor: pointer;
    z-index: 10000;
}

.lightbox img {
    max-width: 90%;
    max-height: 85vh;
    object-fit: contain;
    border-radius: 8px;
}

#lightbox-caption {
    color: white;
    font-size: 1.2rem;
    margin-top: 1rem;
    text-align: center;
}

.empty-state {
    text-align: center;
    padding: 4rem 2rem;
}

.empty-icon {
    font-size: 5rem;
    margin-bottom: 1rem;
}

.empty-state h2 {
    font-family: 'Poppins', sans-serif;
    color: #1a1a2e;
    margin-bottom: 0.5rem;
}

.empty-state p {
    color: #666;
    margin-bottom: 2rem;
}
</style>

<script>
function openLightbox(fichier, titre) {
    const lightbox = document.getElementById('lightbox');
    const img = document.getElementById('lightbox-img');
    const caption = document.getElementById('lightbox-caption');
    
    img.src = '<?= SITE_URL ?>/uploads/galerie/' + fichier;
    caption.textContent = titre;
    lightbox.classList.add('active');
}

function closeLightbox() {
    document.getElementById('lightbox').classList.remove('active');
}

// Fermer avec Escape
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeLightbox();
    }
});
</script>

<?php include 'includes/footer.php'; ?>
