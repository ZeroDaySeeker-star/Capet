<?php
/**
 * Page de gestion des messages de contact - Version Refactorisée
 * CAPET CMS - Messages
 */

require_once '../../config/auth.php';
require_once '../../config/database.php';
require_once '../../config/security.php';
require_once '../../config/functions.php';

define('ADMIN_AUTHENTICATED', true);

$page_title = "Messages";

// Traitement des actions (Marquer lu / Supprimer)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        set_flash_message('error', 'Token CSRF invalide');
        redirect($_SERVER['PHP_SELF']);
    }
    
    $action = $_POST['action'] ?? '';
    $id = intval($_POST['id'] ?? 0);
    
    try {
        $database = new Database();
        $db = $database->getConnection();
        
        if ($id > 0) {
            if ($action === 'mark_read') {
                $stmt = $db->prepare("UPDATE messages_contact SET lu = 1 WHERE id = ?");
                $stmt->execute([$id]);
                set_flash_message('success', 'Message marqué comme lu');
            } elseif ($action === 'delete') {
                $stmt = $db->prepare("DELETE FROM messages_contact WHERE id = ?");
                $stmt->execute([$id]);
                set_flash_message('success', 'Message supprimé');
            }
        }
        redirect($_SERVER['PHP_SELF']);
    } catch (PDOException $e) {
        error_log("Erreur messages: " . $e->getMessage());
        set_flash_message('error', 'Une erreur est survenue');
    }
}

// Récupération des messages
try {
    $database = new Database();
    $db = $database->getConnection();
    
    $search = $_GET['search'] ?? '';
    $whereClause = "";
    $params = [];
    
    if (!empty($search)) {
        $whereClause = "WHERE (nom LIKE :search OR email LIKE :search OR sujet LIKE :search)";
        $params[':search'] = "%$search%";
    }
    
    // Pagination
    $page = max(1, intval($_GET['page'] ?? 1));
    $per_page = 20;
    $offset = ($page - 1) * $per_page;
    
    // Total
    $stmt = $db->prepare("SELECT COUNT(*) FROM messages_contact $whereClause");
    $stmt->execute($params);
    $total_items = $stmt->fetchColumn();
    $total_pages = ceil($total_items / $per_page);
    
    // Liste
    $query = "SELECT * FROM messages_contact $whereClause ORDER BY created_at DESC LIMIT $per_page OFFSET $offset";
    $stmt = $db->prepare($query);
    $stmt->execute($params);
    $messages = $stmt->fetchAll();
    
} catch (PDOException $e) {
    $error = "Erreur de chargement";
    $messages = [];
}

include '../includes/header.php';
?>

<div class="page-header">
    <h1 class="page-title">📧 Messages reçus</h1>
</div>

<div class="filters-bar">
    <form method="GET" class="search-form">
        <input type="text" name="search" placeholder="Rechercher..." value="<?= escape_html($search) ?>" class="search-input">
        <button type="submit" class="btn btn-primary">Rechercher</button>
        <?php if ($search): ?><a href="messages.php" class="btn btn-secondary">Reset</a><?php endif; ?>
    </form>
</div>

<div class="card">
    <div class="card-body">
        <?php if (empty($messages)): ?>
            <p class="text-muted text-center">Aucun message trouvé.</p>
        <?php else: ?>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>État</th>
                        <th>Nom / Email</th>
                        <th>Sujet</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($messages as $msg): ?>
                    <tr class="<?= $msg['lu'] ? '' : 'unread' ?>">
                        <td>
                            <?php if ($msg['lu']): ?>
                                <span class="badge badge-success">Lu</span>
                            <?php else: ?>
                                <span class="badge badge-warning">Nouveau</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <strong><?= escape_html($msg['nom']) ?></strong><br>
                            <a href="mailto:<?= escape_html($msg['email']) ?>"><?= escape_html($msg['email']) ?></a>
                        </td>
                        <td>
                            <strong><?= escape_html($msg['sujet']) ?></strong><br>
                            <small class="text-muted"><?= escape_html(truncate_text($msg['message'], 50)) ?></small>
                        </td>
                        <td><?= format_datetime($msg['created_at']) ?></td>
                        <td>
                            <div class="action-buttons">
                                <button onclick="viewMessage(<?= htmlspecialchars(json_encode($msg), ENT_QUOTES, 'UTF-8') ?>)" 
                                        class="btn btn-sm btn-info" title="Lire">👁️</button>
                                
                                <?php if (!$msg['lu']): ?>
                                <form method="POST" style="display:inline;">
                                    <input type="hidden" name="csrf_token" value="<?= generate_csrf_token() ?>">
                                    <input type="hidden" name="action" value="mark_read">
                                    <input type="hidden" name="id" value="<?= $msg['id'] ?>">
                                    <button type="submit" class="btn btn-sm btn-success" title="Marquer lu">✓</button>
                                </form>
                                <?php endif; ?>
                                
                                <form method="POST" style="display:inline;" onsubmit="return confirm('Supprimer ?');">
                                    <input type="hidden" name="csrf_token" value="<?= generate_csrf_token() ?>">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?= $msg['id'] ?>">
                                    <button type="submit" class="btn btn-sm btn-danger" title="Supprimer">🗑️</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            
            <!-- Pagination simple -->
            <?php if ($total_pages > 1): ?>
            <div class="pagination">
                <?php if ($page > 1): ?>
                    <a href="?page=<?= $page - 1 ?>&search=<?= urlencode($search) ?>" class="btn btn-sm">Précédent</a>
                <?php endif; ?>
                <span>Page <?= $page ?> sur <?= $total_pages ?></span>
                <?php if ($page < $total_pages): ?>
                    <a href="?page=<?= $page + 1 ?>&search=<?= urlencode($search) ?>" class="btn btn-sm">Suivant</a>
                <?php endif; ?>
            </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</div>

<!-- Modal Message -->
<div id="messageModal" class="modal" style="display:none;">
    <div class="modal-content">
        <span class="modal-close" onclick="document.getElementById('messageModal').style.display='none'">&times;</span>
        <h2 id="modalSujet"></h2>
        <div class="modal-meta">
            <p><strong>De:</strong> <span id="modalNom"></span> (<span id="modalEmail"></span>)</p>
            <p><strong>Date:</strong> <span id="modalDate"></span></p>
        </div>
        <div class="modal-body" id="modalMessage"></div>
    </div>
</div>

<script>
function viewMessage(msg) {
    document.getElementById('modalSujet').textContent = msg.sujet;
    document.getElementById('modalNom').textContent = msg.nom;
    document.getElementById('modalEmail').textContent = msg.email;
    document.getElementById('modalDate').textContent = new Date(msg.created_at).toLocaleString();
    document.getElementById('modalMessage').textContent = msg.message;
    document.getElementById('messageModal').style.display = 'flex';
}
</script>

<style>
.unread { background-color: #f0f9ff; }
.filters-bar { margin-bottom: 20px; }
.search-form { display: flex; gap: 10px; }
.search-input { flex: 1; padding: 8px; border: 1px solid #ddd; border-radius: 4px; }
.modal { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); display: flex; align-items: center; justify-content: center; z-index: 1000; }
.modal-content { background: white; padding: 30px; border-radius: 8px; max-width: 600px; width: 90%; position: relative; }
.modal-close { position: absolute; top: 10px; right: 15px; font-size: 24px; cursor: pointer; }
.modal-meta { margin: 15px 0; padding: 10px; background: #f8f9fa; border-radius: 4px; }
.modal-body { white-space: pre-wrap; margin-top: 15px; line-height: 1.6; }
</style>

<?php include '../includes/footer.php'; ?>
