<?php
/**
 * Page Programmes CAPET - Version dynamique
 */

require_once 'config/config.php';
require_once 'config/database.php';

$page_title = 'Programmes';

// Récupérer tous les programmes actifs groupés par niveau
try {
    $database = new Database();
    $db = $database->getConnection();
    
    $query = "SELECT * FROM programmes WHERE actif = 1 ORDER BY ordre ASC, nom ASC";
    $stmt = $db->query($query);
    $programmes = $stmt->fetchAll();
    
    // Grouper par niveau
    $programmes_par_niveau = [];
    foreach ($programmes as $prog) {
        $niveau = $prog['niveau'];
        if (!isset($programmes_par_niveau[$niveau])) {
            $programmes_par_niveau[$niveau] = [];
        }
        $programmes_par_niveau[$niveau][] = $prog;
    }
} catch (Exception $e) {
    $programmes_par_niveau = [];
}

include 'includes/header.php';
?>

<!-- HERO SECTION -->
<section class="hero hero-small">
    <div class="hero-content">
        <h1>📚 Nos Programmes</h1>
        <p class="hero-subtitle">Un parcours éducatif complet de la maternelle au lycée</p>
    </div>
</section>

<!-- PROGRAMMES -->
<section>
    <div class="container">
        <?php if (!empty($programmes_par_niveau)): ?>
            <?php
            $niveau_info = [
                'primaire' => ['titre' => '🎨 Primaire', 'couleur' => 'primary'],
                'college' => ['titre' => '📖 Collège', 'couleur' => 'college'],
                'lycee' => ['titre' => '🎓 Lycée', 'couleur' => 'lycee']
            ];
            
            foreach ($programmes_par_niveau as $niveau => $progs):
                $info = $niveau_info[$niveau] ?? ['titre' => ucfirst($niveau), 'couleur' => 'primary'];
            ?>
                <div class="programmes-section">
                    <h2 class="section-title-left"><?= $info['titre'] ?></h2>
                    <div class="grid grid-3">
                        <?php foreach ($progs as $prog): ?>
                            <div class="card card-hover">
                                <div class="card-icon"><?= htmlspecialchars($prog['icone'] ?? '📚') ?></div>
                                <h3><?= htmlspecialchars($prog['nom']) ?></h3>
                                <span class="badge badge-<?= $niveau ?>"><?= ucfirst($niveau) ?></span>
                                <?php if (!empty($prog['description'])): ?>
                                    <p><?= htmlspecialchars($prog['description']) ?></p>
                                <?php endif; ?>
                                <?php if (!empty($prog['matieres'])): ?>
                                    <div class="matieres-list">
                                        <strong>Matières principales :</strong>
                                        <ul>
                                            <?php
                                            $matieres = explode(',', $prog['matieres']);
                                            foreach ($matieres as $matiere):
                                            ?>
                                                <li><?= htmlspecialchars(trim($matiere)) ?></li>
                                            <?php endforeach; ?>
                                        </ul>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="empty-state">
                <div class="empty-icon">📚</div>
                <h2>Programmes en cours de mise à jour</h2>
                <p>Contactez-nous pour plus d'informations sur nos programmes scolaires.</p>
                <a href="<?= SITE_URL ?>/contact.php" class="btn btn-primary mt-2">Nous contacter</a>
            </div>
        <?php endif; ?>
        
        <div class="cta-section">
            <h2>Prêt à inscrire votre enfant ?</h2>
            <p>Rejoignez-nous dès maintenant pour offrir à votre enfant une éducation de qualité</p>
            <div class="cta-buttons">
                <a href="<?= SITE_URL ?>/admission.php" class="btn btn-primary btn-large">📝 S'inscrire maintenant</a>
                <a href="<?= SITE_URL ?>/contact.php" class="btn btn-outline btn-large">📞 Nous contacter</a>
            </div>
        </div>
    </div>
</section>

<style>
.hero-small {
    padding: 4rem 2rem;
    min-height: auto;
}

.programmes-section {
    margin-bottom: 4rem;
}

.section-title-left {
    font-family: 'Poppins', sans-serif;
    font-size: 2rem;
    color: #1a1a2e;
    margin-bottom: 2rem;
    padding-bottom: 0.75rem;
    border-bottom: 3px solid #3b82f6;
}

.matieres-list {
    margin-top: 1.5rem;
    padding-top: 1.5rem;
    border-top: 1px solid #e5e7eb;
}

.matieres-list strong {
    color: #1a1a2e;
    font-size: 0.95rem;
}

.matieres-list ul {
    list-style: none;
    padding: 0;
    margin-top: 0.75rem;
}

.matieres-list li {
    padding: 0.5rem 0;
    padding-left: 1.5rem;
    position: relative;
}

.matieres-list li:before {
    content: "✓";
    position: absolute;
    left: 0;
    color: #3b82f6;
    font-weight: bold;
}

.badge-primaire {
    background: #10b981;
}

.badge-college {
    background: #f59e0b;
}

.badge-lycee {
    background: #8b5cf6;
}

.cta-section {
    background: linear-gradient(135deg, #1a1a2e 0%, #3b82f6 100%);
    color: white;
    padding: 3rem 2rem;
    border-radius: 20px;
    text-align: center;
    margin-top: 4rem;
}

.cta-section h2 {
    font-family: 'Poppins', sans-serif;
    font-size: 2rem;
    margin-bottom: 1rem;
}

.cta-section p {
    font-size: 1.1rem;
    margin-bottom: 2rem;
    opacity: 0.9;
}

.cta-buttons {
    display: flex;
    gap: 1rem;
    justify-content: center;
    flex-wrap: wrap;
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
