<?php
/**
 * Page de gestion des inscriptions - Version Refactorisée
 * CAPET CMS - Inscriptions
 */

require_once '../../config/auth.php';
require_once '../../config/database.php';
require_once '../../config/security.php';
require_once '../../config/functions.php';

define('ADMIN_AUTHENTICATED', true);

$page_title = "Inscriptions";

// Suppression
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        set_flash_message('error', 'Token CSRF invalide');
    } else {
        $id = intval($_POST['id']);
        try {
            $database = new Database();
            $db = $database->getConnection();
            $stmt = $db->prepare("DELETE FROM inscriptions WHERE id = ?");
            $stmt->execute([$id]);
            set_flash_message('success', 'Inscription supprimée');
        } catch (PDOException $e) {
            set_flash_message('error', 'Erreur de suppression');
        }
    }
    redirect($_SERVER['PHP_SELF']);
}

// Récupération
try {
    $database = new Database();
    $db = $database->getConnection();
    
    $search = $_GET['search'] ?? '';
    $where = "";
    $params = [];
    
    if ($search) {
        $where = "WHERE nom LIKE :s OR prenom LIKE :s OR parent_nom LIKE :s";
        $params[':s'] = "%$search%";
    }
    
    // Pagination
    $page = max(1, intval($_GET['page'] ?? 1));
    $per_page = 20;
    $offset = ($page - 1) * $per_page;
    
    // Total
    $stmt = $db->prepare("SELECT COUNT(*) FROM inscriptions $where");
    $stmt->execute($params);
    $total = $stmt->fetchColumn();
    $pages = ceil($total / $per_page);
    
    // Liste
    $sql = "SELECT * FROM inscriptions $where ORDER BY created_at DESC LIMIT $per_page OFFSET $offset";
    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    $inscriptions = $stmt->fetchAll();
    
} catch (PDOException $e) {
    $error = "Erreur de chargement: " . $e->getMessage();
    $inscriptions = [];
}

include '../includes/header.php';
?>

<div class="page-header">
    <h1 class="page-title">📝 Inscriptions (<?= $total ?? 0 ?>)</h1>
</div>

<div class="filters-bar">
    <form method="GET" class="search-form">
        <input type="text" name="search" placeholder="Rechercher élève ou parent..." value="<?= escape_html($search) ?>" class="search-input">
        <button type="submit" class="btn btn-primary">Rechercher</button>
        <?php if ($search): ?><a href="inscriptions.php" class="btn btn-secondary">Reset</a><?php endif; ?>
    </form>
</div>

<div class="card">
    <div class="card-body">
        <?php if (empty($inscriptions)): ?>
            <p class="text-muted text-center">Aucune inscription trouvée.</p>
        <?php else: ?>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Élève</th>
                        <th>Niveau / Classe</th>
                        <th>Parent</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($inscriptions as $ins): ?>
                    <tr>
                        <td>
                            <strong><?= escape_html($ins['nom'] . ' ' . $ins['prenom']) ?></strong><br>
                            <small class="text-muted"><?= escape_html($ins['sexe']) ?> - Né(e) le <?= format_date($ins['date_naissance']) ?></small>
                        </td>
                        <td>
                            <span class="badge badge-info"><?= escape_html($ins['classe']) ?></span><br>
                            <small><?= escape_html($ins['niveau']) ?></small>
                        </td>
                        <td>
                            <strong><?= escape_html($ins['parent_nom']) ?></strong> (<?= escape_html($ins['parent_lien']) ?>)<br>
                            <a href="tel:<?= escape_html($ins['parent_telephone']) ?>"><?= escape_html($ins['parent_telephone']) ?></a>
                        </td>
                        <td><?= format_datetime($ins['created_at']) ?></td>
                        <td>
                            <div class="action-buttons">
                                <button onclick="viewInscription(<?= htmlspecialchars(json_encode($ins), ENT_QUOTES, 'UTF-8') ?>)" 
                                        class="btn btn-sm btn-info" title="Détails">👁️</button>
                                        
                                <form method="POST" style="display:inline;" onsubmit="return confirm('Confirmer la suppression ?');">
                                    <input type="hidden" name="csrf_token" value="<?= generate_csrf_token() ?>">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?= $ins['id'] ?>">
                                    <button type="submit" class="btn btn-sm btn-danger" title="Supprimer">🗑️</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            
           <?php if ($pages > 1): ?>
            <div class="pagination">
                <?php if ($page > 1): ?><a href="?page=<?= $page-1 ?>" class="btn btn-sm">Précédent</a><?php endif; ?>
                <span>Page <?= $page ?> / <?= $pages ?></span>
                <?php if ($page < $pages): ?><a href="?page=<?= $page+1 ?>" class="btn btn-sm">Suivant</a><?php endif; ?>
            </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</div>

<!-- Modal Détails -->
<div id="insModal" class="modal" style="display:none;">
    <div class="modal-content">
        <span class="modal-close" onclick="document.getElementById('insModal').style.display='none'">&times;</span>
        <h2>Détails Inscription</h2>
        <div id="insDetails" class="modal-body"></div>
    </div>
</div>

<script>
function viewInscription(data) {
    const html = `
        <div class="detail-grid">
            <div class="detail-section">
                <h3>👤 Élève</h3>
                <p><strong>Nom:</strong> ${data.nom} ${data.prenom}</p>
                <p><strong>Date Naissance:</strong> ${data.date_naissance} à ${data.lieu_naissance}</p>
                <p><strong>Sexe:</strong> ${data.sexe}</p>
                <p><strong>Nationalité:</strong> ${data.nationalite}</p>
                <p><strong>Adresse:</strong> ${data.adresse}</p>
            </div>
            <div class="detail-section">
                <h3>📚 Scolarité</h3>
                <p><strong>Niveau:</strong> ${data.niveau}</p>
                <p><strong>Classe demandée:</strong> ${data.classe}</p>
                <p><strong>Etablissement précédent:</strong> ${data.etablissement_precedent || 'N/A'}</p>
            </div>
            <div class="detail-section">
                <h3>👪 Responsable</h3>
                <p><strong>Nom:</strong> ${data.parent_nom} (${data.parent_lien})</p>
                <p><strong>Téléphone:</strong> ${data.parent_telephone}</p>
                <p><strong>Email:</strong> ${data.parent_email || 'N/A'}</p>
                <p><strong>Profession:</strong> ${data.parent_profession || 'N/A'}</p>
            </div>
            <div class="detail-section">
                <h3>ℹ️ Divers</h3>
                <p><strong>Allergies:</strong> ${data.allergies || 'Aucune'}</p>
                <p><strong>Remarques:</strong> ${data.remarques || 'Aucune'}</p>
            </div>
        </div>
    `;
    document.getElementById('insDetails').innerHTML = html;
    document.getElementById('insModal').style.display = 'flex';
}
</script>

<style>
/* Search Bar Styles */
.filters-bar {
    background: white;
    padding: 1.5rem;
    border-radius: 12px;
    margin-bottom: 2rem;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
}

.search-form {
    display: flex;
    gap: 1rem;
    align-items: center;
    flex-wrap: wrap;
}

.search-input {
    flex: 1;
    min-width: 250px;
    padding: 0.75rem 1rem;
    border: 2px solid #e9ecef;
    border-radius: 8px;
    font-size: 1rem;
    transition: all 0.3s ease;
}

.search-input:focus {
    outline: none;
    border-color: var(--primary-color);
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
}

.search-input::placeholder {
    color: #adb5bd;
}

/* Page Header */
.page-header {
    margin-bottom: 2rem;
}

.page-title {
    font-size: 1.75rem;
    color: var(--primary-color);
    margin: 0;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

/* Card Styles */
.card {
    background: white;
    border-radius: 12px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    overflow: hidden;
}

.card-body {
    padding: 0;
}

/* Table Styles */
.data-table {
    width: 100%;
    border-collapse: collapse;
}

.data-table thead {
    background: #f8f9fa;
}

.data-table th {
    padding: 1rem;
    text-align: left;
    font-weight: 600;
    color: #495057;
    border-bottom: 2px solid #dee2e6;
    font-size: 0.875rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.data-table td {
    padding: 1rem;
    border-bottom: 1px solid #f1f3f5;
    vertical-align: top;
}

.data-table tbody tr:hover {
    background-color: #f8f9fa;
}

/* Pagination */
.pagination {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 1rem;
    padding: 1.5rem;
    border-top: 1px solid #e9ecef;
}

.pagination span {
    color: #6c757d;
    font-weight: 500;
}

/* Responsive */
@media (max-width: 768px) {
    .search-form {
        flex-direction: column;
        align-items: stretch;
    }
    
    .search-input {
        width: 100%;
        min-width: 100%;
    }
}

/* Modal Styles */
/* Modal Styles */
.modal {
    display: none;
    position: fixed;
    z-index: 9999;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    overflow: auto;
    background-color: rgba(0, 0, 0, 0.6);
    align-items: center;
    justify-content: center;
    animation: fadeIn 0.3s ease;
}

@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

.modal-content {
    background-color: #fff;
    margin: auto;
    padding: 0;
    border-radius: 16px;
    width: 90%;
    max-width: 900px;
    max-height: 90vh;
    overflow-y: auto;
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
    animation: slideIn 0.3s ease;
    position: relative;
}

@keyframes slideIn {
    from {
        transform: translateY(-50px);
        opacity: 0;
    }
    to {
        transform: translateY(0);
        opacity: 1;
    }
}

.modal-content h2 {
    margin: 0;
    padding: 20px 30px;
    background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
    color: white;
    border-radius: 16px 16px 0 0;
    font-size: 1.5rem;
}

.modal-close {
    position: absolute;
    right: 20px;
    top: 20px;
    color: white;
    font-size: 32px;
    font-weight: bold;
    cursor: pointer;
    z-index: 1;
    transition: transform 0.2s;
}

.modal-close:hover {
    transform: scale(1.2);
}

.modal-body {
    padding: 30px;
}

.detail-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
}

.detail-section {
    background: #f8f9fa;
    padding: 20px;
    border-radius: 12px;
    border-left: 4px solid var(--primary-color);
}

.detail-section h3 {
    border-bottom: 2px solid #e9ecef;
    padding-bottom: 10px;
    margin-bottom: 15px;
    color: var(--primary-color);
    font-size: 1.1rem;
    font-weight: 600;
}

.detail-section p {
    margin: 10px 0;
    line-height: 1.6;
}

.detail-section p strong {
    color: #2c3e50;
    display: inline-block;
    min-width: 150px;
}

@media (max-width: 768px) {
    .detail-grid {
        grid-template-columns: 1fr;
    }
    
    .modal-content {
        width: 95%;
        margin: 20px auto;
    }
    
    .modal-body {
        padding: 20px;
    }
}

/* Action buttons */
.action-buttons {
    display: flex;
    gap: 8px;
}

.action-buttons .btn {
    padding: 6px 12px;
    font-size: 1rem;
}
</style>

<?php include '../includes/footer.php'; ?>
