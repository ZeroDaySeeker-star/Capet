<?php
/**
 * Tableau de bord administrateur
 * CAPET CMS - Admin Dashboard
 */

require_once '../config/auth.php';
require_once '../config/database.php';
require_once '../config/security.php';

define('ADMIN_AUTHENTICATED', true);

$page_title = "Tableau de bord";

try {
    $database = new Database();
    $db = $database->getConnection();
    
    // Statistiques
    $stats = [
        'messages_non_lus' => 0,
        'total_messages' => 0,
        'actualites_publiees' => 0,
        'total_actualites' => 0,
        'programmes_actifs' => 0,
        'images_galerie' => 0
    ];
    $derniers_messages = [];
    $dernieres_actualites = [];
    
    // Nombre de messages non lus
    $query = "SELECT COUNT(*) as count FROM messages_contact WHERE lu = 0";
    $stmt = $db->query($query);
    $stats['messages_non_lus'] = $stmt->fetch()['count'];
    
    // Nombre total de messages
    $query = "SELECT COUNT(*) as count FROM messages_contact";
    $stmt = $db->query($query);
    $stats['total_messages'] = $stmt->fetch()['count'];
    
    // Nombre d'actualités publiées
    $query = "SELECT COUNT(*) as count FROM actualites WHERE publie = 1";
    $stmt = $db->query($query);
    $stats['actualites_publiees'] = $stmt->fetch()['count'];
    
    // Nombre total d'actualités
    $query = "SELECT COUNT(*) as count FROM actualites";
    $stmt = $db->query($query);
    $stats['total_actualites'] = $stmt->fetch()['count'];
    
    // Nombre de programmes actifs
    $query = "SELECT COUNT(*) as count FROM programmes WHERE actif = 1";
    $stmt = $db->query($query);
    $stats['programmes_actifs'] = $stmt->fetch()['count'];
    
    // Nombre d'images dans la galerie
    $query = "SELECT COUNT(*) as count FROM galerie WHERE visible = 1";
    $stmt = $db->query($query);
    $stats['images_galerie'] = $stmt->fetch()['count'];
    
    // Derniers messages (5 plus récents)
    $query = "SELECT * FROM messages_contact ORDER BY created_at DESC LIMIT 5";
    $stmt = $db->query($query);
    $derniers_messages = $stmt->fetchAll();
    
    // Dernières actualités (5 plus récentes)
    $query = "SELECT a.*, ad.nom_complet as auteur_nom 
              FROM actualites a 
              LEFT JOIN admins ad ON a.auteur_id = ad.id 
              ORDER BY a.created_at DESC LIMIT 5";
    $stmt = $db->query($query);
    $dernieres_actualites = $stmt->fetchAll();
    
} catch (PDOException $e) {
    error_log("Erreur dashboard: " . $e->getMessage());
    $error = "Erreur lors du chargement des statistiques";
}

include 'includes/header.php';
?>

<div class="dashboard">
    <!-- Stats Cards -->
    <div class="stats-grid">
        <div class="stat-card stat-primary">
            <div class="stat-icon">📧</div>
            <div class="stat-content">
                <h3><?= $stats['messages_non_lus'] ?></h3>
                <p>Messages non lus</p>
                <span class="stat-detail">sur <?= $stats['total_messages'] ?> total</span>
            </div>
        </div>
        
        <div class="stat-card stat-success">
            <div class="stat-icon">📰</div>
            <div class="stat-content">
                <h3><?= $stats['actualites_publiees'] ?></h3>
                <p>Actualités publiées</p>
                <span class="stat-detail">sur <?= $stats['total_actualites'] ?> total</span>
            </div>
        </div>
        
        <div class="stat-card stat-info">
            <div class="stat-icon">📚</div>
            <div class="stat-content">
                <h3><?= $stats['programmes_actifs'] ?></h3>
                <p>Programmes actifs</p>
            </div>
        </div>
        
        <div class="stat-card stat-warning">
            <div class="stat-icon">🖼️</div>
            <div class="stat-content">
                <h3><?= $stats['images_galerie'] ?></h3>
                <p>Images galerie</p>
            </div>
        </div>
    </div>
    
    <!-- Content Grid -->
    <div class="content-grid">
        <!-- Derniers Messages -->
        <div class="card">
            <div class="card-header">
                <h2>Derniers Messages</h2>
                <a href="pages/messages.php" class="btn btn-sm">Voir tout</a>
            </div>
            <div class="card-body">
                <?php if (empty($derniers_messages)): ?>
                    <p class="text-muted">Aucun message pour le moment</p>
                <?php else: ?>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Nom</th>
                                <th>Sujet</th>
                                <th>Date</th>
                                <th>Statut</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($derniers_messages as $message): ?>
                            <tr class="<?= $message['lu'] ? '' : 'unread' ?>">
                                <td><?= escape_html($message['nom']) ?></td>
                                <td><?= escape_html(truncate_text($message['sujet'], 40)) ?></td>
                                <td><?= format_datetime($message['created_at']) ?></td>
                                <td>
                                    <span class="badge <?= $message['lu'] ? 'badge-success' : 'badge-warning' ?>">
                                        <?= $message['lu'] ? 'Lu' : 'Non lu' ?>
                                    </span>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Dernières Actualités -->
        <div class="card">
            <div class="card-header">
                <h2>Dernières Actualités</h2>
                <a href="pages/actualites.php" class="btn btn-sm">Voir tout</a>
            </div>
            <div class="card-body">
                <?php if (empty($dernieres_actualites)): ?>
                    <p class="text-muted">Aucune actualité pour le moment</p>
                <?php else: ?>
                    <div class="list-group">
                        <?php foreach ($dernieres_actualites as $actu): ?>
                        <div class="list-item">
                            <div class="list-item-content">
                                <h4><?= escape_html($actu['titre']) ?></h4>
                                <p class="text-muted">
                                    Par <?= escape_html($actu['auteur_nom'] ?? 'Inconnu') ?> 
                                    • <?= format_datetime($actu['created_at']) ?>
                                </p>
                            </div>
                            <span class="badge <?= $actu['publie'] ? 'badge-success' : 'badge-secondary' ?>">
                                <?= $actu['publie'] ? 'Publié' : 'Brouillon' ?>
                            </span>
                        </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <!-- Quick Actions -->
    <div class="quick-actions">
        <h2>Actions Rapides</h2>
        <div class="actions-grid">
            <a href="pages/actualites.php?action=new" class="action-card">
                <span class="action-icon">➕</span>
                <span class="action-text">Nouvelle actualité</span>
            </a>
            <a href="pages/programmes.php?action=new" class="action-card">
                <span class="action-icon">📚</span>
                <span class="action-text">Nouveau programme</span>
            </a>
            <a href="pages/galerie.php?action=upload" class="action-card">
                <span class="action-icon">📸</span>
                <span class="action-text">Ajouter des images</span>
            </a>
            <a href="pages/messages.php" class="action-card">
                <span class="action-icon">📧</span>
                <span class="action-text">Voir les messages</span>
            </a>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
