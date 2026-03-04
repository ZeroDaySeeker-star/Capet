<?php
/**
 * Page Actualités CAPET - Version dynamique
 */

require_once 'config/config.php';
require_once 'config/database.php';

$page_title = 'Actualités';

// Récupérer toutes les actualités publiées
try {
    $database = new Database();
    $db = $database->getConnection();
    
    $query = "SELECT a.*, ad.nom_complet as auteur_nom 
              FROM actualites a 
              LEFT JOIN admins ad ON a.auteur_id = ad.id 
              WHERE a.publie = 1 
              ORDER BY a.date_publication DESC";
    $stmt = $db->query($query);
    $actualites = $stmt->fetchAll();
} catch (Exception $e) {
    $actualites = [];
}

include 'includes/header.php';
?>

<!-- HERO SECTION -->
<section class="hero hero-small">
    <div class="hero-content">
        <h1>📰 Actualités</h1>
        <p class="hero-subtitle">Restez informé de toutes les nouvelles de l'école</p>
    </div>
</section>

<!-- ACTUALITÉS -->
<section>
    <div class="container">
        <?php if (!empty($actualites)): ?>
            <div class="actualites-list">
                <?php foreach ($actualites as $actu): ?>
                    <article class="actualite-card" id="actu-<?= $actu['id'] ?>">
                        <?php if (!empty($actu['image'])): ?>
                            <div class="actualite-image">
                                <img src="<?= SITE_URL ?>/uploads/actualites/<?= htmlspecialchars($actu['image']) ?>" 
                                     alt="<?= htmlspecialchars($actu['titre']) ?>">
                            </div>
                        <?php endif; ?>
                        <div class="actualite-content">
                            <div class="actualite-meta">
                                <span class="news-date">📅 <?= date('d F Y', strtotime($actu['date_publication'])) ?></span>
                                <?php if (!empty($actu['auteur_nom'])): ?>
                                    <span class="news-author">✍️ Par <?= htmlspecialchars($actu['auteur_nom']) ?></span>
                                <?php endif; ?>
                            </div>
                            <h2><?= htmlspecialchars($actu['titre']) ?></h2>
                            <?php if (!empty($actu['extrait'])): ?>
                                <p class="actualite-extrait"><?= htmlspecialchars($actu['extrait']) ?></p>
                            <?php endif; ?>
                            <div class="actualite-texte">
                                <?= nl2br(htmlspecialchars($actu['contenu'])) ?>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <div class="empty-icon">📰</div>
                <h2>Aucune actualité pour le moment</h2>
                <p>Revenez bientôt pour découvrir nos dernières nouvelles !</p>
                <a href="<?= SITE_URL ?>/index.php" class="btn btn-primary mt-2">Retour à l'accueil</a>
            </div>
        <?php endif; ?>
    </div>
</section>

<style>
.hero-small {
    padding: 4rem 2rem;
    min-height: auto;
}

.actualites-list {
    max-width: 900px;
    margin: 0 auto;
}

.actualite-card {
    background: white;
    border-radius: 16px;
    overflow: hidden;
    margin-bottom: 2rem;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.actualite-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 24px rgba(0, 0, 0, 0.1);
}

.actualite-image img {
    width: 100%;
    height: 400px;
    object-fit: cover;
}

.actualite-content {
    padding: 2rem;
}

.actualite-meta {
    display: flex;
    gap: 1.5rem;
    margin-bottom: 1rem;
    flex-wrap: wrap;
}

.news-date, .news-author {
    font-size: 0.9rem;
    color: #666;
}

.actualite-card h2 {
    font-family: 'Poppins', sans-serif;
    font-size: 1.75rem;
    color: #1a1a2e;
    margin-bottom: 1rem;
}

.actualite-extrait {
    font-size: 1.1rem;
    color: #555;
    font-weight: 500;
    margin-bottom: 1.5rem;
    padding-left: 1rem;
    border-left: 4px solid #3b82f6;
}

.actualite-texte {
    line-height: 1.8;
    color: #333;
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

<?php include 'includes/footer.php'; ?>
