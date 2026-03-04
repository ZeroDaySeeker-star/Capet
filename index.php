<?php
/**
 * Page d'accueil CAPET - Version dynamique
 */

require_once 'config/config.php';
require_once 'config/database.php';

$page_title = 'Accueil';

// Récupérer les 3 dernières actualités publiées
try {
    $database = new Database();
    $db = $database->getConnection();
    
    $query = "SELECT * FROM actualites WHERE publie = 1 ORDER BY date_publication DESC LIMIT 3";
    $stmt = $db->query($query);
    $actualites = $stmt->fetchAll();
} catch (Exception $e) {
    $actualites = [];
}

// Récupérer les programmes actifs
try {
    $query = "SELECT * FROM programmes WHERE actif = 1 ORDER BY ordre ASC, nom ASC";
    $stmt = $db->query($query);
    $programmes = $stmt->fetchAll();
} catch (Exception $e) {
    $programmes = [];
}

include 'includes/header.php';
?>

<!-- HERO SECTION -->
<section class="hero">
    <div class="hero-content">
        <h1>Votre Enfant Mérite le Meilleur Avenir</h1>
        <p class="hero-subtitle">Formation d'Excellence • Discipline Positive • Résultats Garantis</p>
        <p class="hero-description">Au CAPET, nous transformons les élèves en leaders de demain. Rejoignez les 100+ familles qui nous font confiance depuis 2024.</p>

        <!-- Trust Badges -->
        <div class="trust-badges">
            <div class="badge">
                <span class="badge-icon">✓</span>
                <span class="badge-text">Enseignants Certifiés</span>
            </div>
            <div class="badge">
                <span class="badge-icon">✓</span>
                <span class="badge-text">Suivi Personnalisé</span>
            </div>
            <div class="badge">
                <span class="badge-icon">✓</span>
                <span class="badge-text">Résultats Prouvés</span>
            </div>
        </div>

        <div class="hero-buttons">
            <a href="<?= SITE_URL ?>/admission.php" class="btn btn-primary btn-large">
                <span>📝</span> Inscrire Mon Enfant Maintenant
            </a>
            <a href="<?= SITE_URL ?>/contact.php" class="btn btn-outline btn-large">
                <span>📞</span> Parler à un Conseiller
            </a>
        </div>
    </div>
</section>

<!-- SECTION: POURQUOI LES PARENTS NOUS FONT CONFIANCE -->
<section>
    <div class="container">
        <div class="section-title">
            <h2>Pourquoi Les Parents Nous Font Confiance</h2>
            <p>Des résultats concrets qui transforment l'avenir de vos enfants</p>
        </div>
        <div class="grid grid-3">
            <div class="card">
                <div class="card-icon">📚</div>
                <h3>Votre Enfant Réussira</h3>
                <p>Nos méthodes pédagogiques éprouvées garantissent la réussite scolaire. Chaque élève bénéficie d'un suivi personnalisé pour atteindre son plein potentiel.</p>
            </div>
            <div class="card">
                <div class="card-icon">👨‍🏫</div>
                <h3>Enseignants Dévoués</h3>
                <p>Notre équipe d'enseignants qualifiés et passionnés s'engage à offrir une éducation de qualité supérieure à chaque élève.</p>
            </div>
            <div class="card">
                <div class="card-icon">🏆</div>
                <h3>Excellence Académique</h3>
                <p>Des résultats exceptionnels aux examens nationaux. Nos élèves se distinguent par leur excellence et leur discipline.</p>
            </div>
        </div>
    </div>
</section>

<!-- SECTION: NOS PROGRAMMES -->
<section class="bg-light">
    <div class="container">
        <div class="section-title">
            <h2>Nos Programmes Scolaires</h2>
            <p>De la maternelle au lycée, un parcours complet pour la réussite</p>
        </div>
        <div class="grid grid-3">
            <?php if (!empty($programmes)): ?>
                <?php foreach ($programmes as $prog): ?>
                    <div class="card card-hover">
                        <div class="card-icon"><?= htmlspecialchars($prog['icone'] ?? '📚') ?></div>
                        <h3><?= htmlspecialchars($prog['nom']) ?></h3>
                        <span class="badge badge-<?= $prog['niveau'] ?>"><?= ucfirst($prog['niveau']) ?></span>
                        <?php if (!empty($prog['description'])): ?>
                            <p><?= htmlspecialchars($prog['description']) ?></p>
                        <?php endif; ?>
                        <?php if (!empty($prog['matieres'])): ?>
                            <p class="text-muted"><strong>Matières :</strong> <?= htmlspecialchars($prog['matieres']) ?></p>
                        <?php endif; ?>
                        <a href="<?= SITE_URL ?>/programs.php" class="btn btn-primary mt-2">En savoir plus</a>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <!-- Programmes par défaut si BDD vide -->
                <div class="card card-hover">
                    <div class="card-icon">🎨</div>
                    <h3>Maternelle</h3>
                    <span class="badge badge-primaire">Primaire</span>
                    <p>Éveil et développement des tout-petits dans un environnement stimulant et sécurisé.</p>
                    <a href="<?= SITE_URL ?>/levels.php#maternelle" class="btn btn-primary mt-2">En savoir plus</a>
                </div>
                <div class="card card-hover">
                    <div class="card-icon">📖</div>
                    <h3>Primaire</h3>
                    <span class="badge badge-primaire">Primaire</span>
                    <p>Fondations solides en français, mathématiques et sciences pour un parcours réussi.</p>
                    <a href="<?= SITE_URL ?>/levels.php#primaire" class="btn btn-primary mt-2">En savoir plus</a>
                </div>
                <div class="card card-hover">
                    <div class="card-icon">🎓</div>
                    <h3>Collège</h3>
                    <span class="badge badge-college">Collège</span>
                    <p>Approfondissement des connaissances et préparation au BEPC avec excellence.</p>
                    <a href="<?= SITE_URL ?>/levels.php#college" class="btn btn-primary mt-2">En savoir plus</a>
                </div>
            <?php endif; ?>
        </div>
        <div class="text-center mt-3">
            <a href="<?= SITE_URL ?>/programs.php" class="btn btn-primary">Voir tous les programmes</a>
        </div>
    </div>
</section>

<!-- SECTION: ACTUALITÉS RÉCENTES -->
<section>
    <div class="container">
        <div class="section-title">
            <h2>Actualités Récentes</h2>
            <p>Restez informé des dernières nouvelles de l'école</p>
        </div>
        <div class="grid grid-3">
            <?php if (!empty($actualites)): ?>
                <?php foreach ($actualites as $actu): ?>
                    <div class="card">
                        <?php if (!empty($actu['image'])): ?>
                            <img src="<?= SITE_URL ?>/uploads/actualites/<?= htmlspecialchars($actu['image']) ?>" 
                                 alt="<?= htmlspecialchars($actu['titre']) ?>" 
                                 style="width: 100%; height: 200px; object-fit: cover; border-radius: 12px 12px 0 0; margin: -1.5rem -1.5rem 1rem -1.5rem;">
                        <?php endif; ?>
                        <span class="news-date"><?= date('d F Y', strtotime($actu['date_publication'])) ?></span>
                        <h3><?= htmlspecialchars($actu['titre']) ?></h3>
                        <p><?= htmlspecialchars($actu['extrait'] ?? substr(strip_tags($actu['contenu']), 0, 150) . '...') ?></p>
                        <a href="<?= SITE_URL ?>/news.php#actu-<?= $actu['id'] ?>" class="btn btn-outline-primary mt-2">Lire la suite</a>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <!-- Actualités par défaut -->
                <div class="card">
                    <span class="news-date">15 septembre 2024</span>
                    <h3>Rentrée Scolaire 2024-2025</h3>
                    <p>La rentrée scolaire s'est déroulée dans les meilleures conditions. Nous accueillons cette année de nouveaux élèves...</p>
                    <a href="<?= SITE_URL ?>/news.php" class="btn btn-outline-primary mt-2">Lire la suite</a>
                </div>
                <div class="card">
                    <span class="news-date">10 septembre 2024</span>
                    <h3>Journée Portes Ouvertes</h3>
                    <p>Venez découvrir notre établissement lors de notre journée portes ouvertes. Visite des locaux, rencontre avec les enseignants...</p>
                    <a href="<?= SITE_URL ?>/news.php" class="btn btn-outline-primary mt-2">Lire la suite</a>
                </div>
                <div class="card">
                    <span class="news-date">05 septembre 2024</span>
                    <h3>Résultats aux Examens</h3>
                    <p>Félicitations à tous nos élèves qui ont brillamment réussi leurs examens. Découvrez nos résultats exceptionnels...</p>
                    <a href="<?= SITE_URL ?>/results.php" class="btn btn-outline-primary mt-2">Voir les résultats</a>
                </div>
            <?php endif; ?>
        </div>
        <div class="text-center mt-3">
            <a href="<?= SITE_URL ?>/news.php" class="btn btn-primary">Voir toutes les actualités</a>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
