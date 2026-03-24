<?php
/**
 * Page de gestion des programmes
 * CAPET CMS - Programmes
 */

require_once '../../config/auth.php';
require_once '../../config/database.php';
require_once '../../config/security.php';
require_once '../../config/functions.php';

define('ADMIN_AUTHENTICATED', true);

$page_title = "Programmes";

try {
    $database = new Database();
    $db = $database->getConnection();
    
    $query = "SELECT * FROM programmes ORDER BY ordre ASC, created_at DESC";
    $stmt = $db->query($query);
    $programmes = $stmt->fetchAll();
    
} catch (PDOException $e) {
    error_log("Erreur programmes: " . $e->getMessage());
    $error = "Erreur lors du chargement des programmes";
}

include '../includes/header.php';
?>

<div class="page-header">
    <h1 class="page-title">📚 Programmes Scolaires</h1>
    <a href="programme_form.php" class="btn btn-primary">➕ Nouveau programme</a>
</div>

<div class="programmes-list">
    <?php if (empty($programmes)): ?>
        <div class="empty-state">
            <div class="empty-icon">📚</div>
            <h3>Aucun programme</h3>
            <p>Ajoutez vos programmes scolaires.</p>
        </div>
    <?php else: ?>
        <?php foreach ($programmes as $prog): ?>
        <div class="programme-card">
            <div class="programme-icon"><?= $prog['icone'] ?></div>
            <div class="programme-content">
                <div class="programme-header">
                    <h3><?= escape_html($prog['nom']) ?></h3>
                    <div class="programme-badges">
                        <span class="badge badge-<?= $prog['niveau'] ?>">
                            <?= ucfirst($prog['niveau']) ?>
                        </span>
                        <span class="badge <?= $prog['actif'] ? 'badge-success' : 'badge-secondary' ?>">
                            <?= $prog['actif'] ? 'Actif' : 'Inactif' ?>
                        </span>
                    </div>
                </div>
                
                <p class="programme-description"><?= escape_html($prog['description']) ?></p>
                
                <?php if ($prog['matieres']): ?>
                    <div class="programme-matieres">
                        <strong>Matières :</strong> <?= escape_html($prog['matieres']) ?>
                    </div>
                <?php endif; ?>
                
                <div class="programme-actions">
                    <a href="programme_form.php?id=<?= $prog['id'] ?>" class="btn-action">✏️ Modifier</a>
                    <a href="programme_delete.php?id=<?= $prog['id'] ?>" class="btn-action btn-danger" onclick="return confirm('Supprimer ce programme ?')">🗑️ Supprimer</a>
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

.programmes-list {
    display: flex;
    flex-direction: column;
    gap: 1.5rem;
}

.programme-card {
    background: white;
    border-radius: 16px;
    padding: 2rem;
    box-shadow: var(--shadow-sm);
    display: flex;
    gap: 2rem;
    transition: var(--transition);
}

.programme-card:hover {
    box-shadow: var(--shadow-md);
}

.programme-icon {
    font-size: 4rem;
    width: 80px;
    height: 80px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: var(--bg-light);
    border-radius: 16px;
    flex-shrink: 0;
}

.programme-content {
    flex: 1;
}

.programme-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 1rem;
}

.programme-header h3 {
    font-family: var(--font-heading);
    font-size: 1.5rem;
    color: var(--primary-color);
    margin: 0;
}

.programme-badges {
    display: flex;
    gap: 0.5rem;
}

.badge-primaire { background: rgba(59, 130, 246, 0.1); color: #1e40af; }
.badge-college { background: rgba(16, 185, 129, 0.1); color: #065f46; }
.badge-lycee { background: rgba(245, 158, 11, 0.1); color: #92400e; }

.programme-description {
    color: var(--text-dark);
    margin-bottom: 1rem;
    line-height: 1.6;
}

.programme-matieres {
    padding: 1rem;
    background: var(--bg-light);
    border-radius: 8px;
    margin-bottom: 1rem;
    font-size: 0.95rem;
}

.programme-actions {
    display: flex;
    gap: 0.75rem;
}

.btn-action {
    padding: 0.625rem 1.25rem;
    border-radius: 9999px;
    font-size: 0.875rem;
    font-weight: 600;
    background: var(--secondary-color);
    color: white;
    text-decoration: none;
    transition: var(--transition);
}

.btn-action:hover {
    transform: translateY(-2px);
    box-shadow: var(--shadow-md);
}

.btn-action.btn-danger {
    background: var(--danger-color);
}

.empty-state {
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
