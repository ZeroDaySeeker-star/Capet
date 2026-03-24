<?php
/**
 * Formulaire d'ajout/modification d'actualité
 * CAPET CMS - Actualités Form
 */

require_once '../../config/auth.php';
require_once '../../config/database.php';
require_once '../../config/security.php';
require_once '../../config/functions.php';

define('ADMIN_AUTHENTICATED', true);

$page_title = "Actualité";
$actualite = null;
$is_edit = false;

// Mode édition
if (isset($_GET['id'])) {
    $is_edit = true;
    $id = intval($_GET['id']);
    
    try {
        $database = new Database();
        $db = $database->getConnection();
        
        $query = "SELECT * FROM actualites WHERE id = :id";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        $actualite = $stmt->fetch();
        
        if (!$actualite) {
            set_flash_message('error', 'Actualité introuvable');
            redirect(ADMIN_URL . '/pages/actualites.php');
        }
        
        $page_title = "Modifier l'actualité";
    } catch (PDOException $e) {
        error_log("Erreur: " . $e->getMessage());
        set_flash_message('error', 'Erreur lors du chargement');
        redirect(ADMIN_URL . '/pages/actualites.php');
    }
} else {
    $page_title = "Nouvelle actualité";
}

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        set_flash_message('error', 'Token CSRF invalide');
        redirect($_SERVER['PHP_SELF'] . ($is_edit ? '?id=' . $id : ''));
    }
    
    $titre = sanitize_input($_POST['titre'] ?? '');
    $extrait = sanitize_input($_POST['extrait'] ?? '');
    $contenu = $_POST['contenu'] ?? ''; // Ne pas sanitizer pour garder le HTML
    $date_publication = $_POST['date_publication'] ?? date('Y-m-d');
    $publie = isset($_POST['publie']) ? 1 : 0;
    $image_actuelle = $_POST['image_actuelle'] ?? '';
    
    // Convertir datetime-local en date seulement
    if ($date_publication && strpos($date_publication, 'T') !== false) {
        $date_publication = date('Y-m-d', strtotime($date_publication));
    }
    
    // Générer le slug à partir du titre (avec suffixe unique pour éviter les collisions)
    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $titre)));
    if (!$is_edit) {
        $slug .= '-' . substr(uniqid(), -5);
    }
    
    // Validation
    $errors = [];
    if (empty($titre)) $errors[] = "Le titre est obligatoire";
    if (empty($contenu)) $errors[] = "Le contenu est obligatoire";
    
    // Upload image
    $image_filename = $image_actuelle;
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $upload_result = upload_image($_FILES['image'], 'uploads/actualites/');
        if ($upload_result['success']) {
            // Supprimer l'ancienne image
            if ($image_actuelle) {
                delete_image($image_actuelle, 'uploads/actualites/');
            }
            $image_filename = $upload_result['filename'];
        } else {
            $errors[] = $upload_result['error'];
        }
    }
    
    if (empty($errors)) {
        try {
            $database = new Database();
            $db = $database->getConnection();
            
            if ($is_edit) {
                // Mise à jour
                $query = "UPDATE actualites SET 
                         titre = :titre,
                         slug = :slug, 
                         extrait = :extrait, 
                         contenu = :contenu, 
                         image = :image, 
                         date_publication = :date_publication, 
                         publie = :publie,
                         updated_at = NOW()
                         WHERE id = :id";
                $stmt = $db->prepare($query);
                $stmt->bindParam(':id', $id);
            } else {
                // Insertion
                $query = "INSERT INTO actualites (titre, slug, extrait, contenu, image, date_publication, publie, auteur_id) 
                         VALUES (:titre, :slug, :extrait, :contenu, :image, :date_publication, :publie, :auteur_id)";
                $stmt = $db->prepare($query);
                $stmt->bindParam(':auteur_id', $_SESSION['admin_id']);
            }
            
            $stmt->bindParam(':titre', $titre);
            $stmt->bindParam(':slug', $slug);
            $stmt->bindParam(':extrait', $extrait);
            $stmt->bindParam(':contenu', $contenu);
            $stmt->bindParam(':image', $image_filename);
            $stmt->bindParam(':date_publication', $date_publication);
            $stmt->bindParam(':publie', $publie);
            $stmt->execute();
            
            set_flash_message('success', $is_edit ? 'Actualité mise à jour' : 'Actualité créée');
            redirect(ADMIN_URL . '/pages/actualites.php');
            
        } catch (PDOException $e) {
            error_log("Erreur: " . $e->getMessage());
            $errors[] = "Erreur lors de l'enregistrement";
        }
    }
}

include '../includes/header.php';
?>

<div class="page-header">
    <h1 class="page-title"><?= $is_edit ? '✏️' : '➕' ?> <?= $page_title ?></h1>
    <a href="<?= ADMIN_URL ?>/pages/actualites.php" class="btn btn-secondary">← Retour</a>
</div>

<?php if (!empty($errors)): ?>
<div class="alert alert-error">
    <ul>
        <?php foreach ($errors as $error): ?>
            <li><?= escape_html($error) ?></li>
        <?php endforeach; ?>
    </ul>
</div>
<?php endif; ?>

<form method="POST" enctype="multipart/form-data" class="form-container">
    <input type="hidden" name="csrf_token" value="<?= generate_csrf_token() ?>">
    <input type="hidden" name="image_actuelle" value="<?= escape_html($actualite['image'] ?? '') ?>">
    
    <div class="form-card">
        <h2>Informations principales</h2>
        
        <div class="form-group">
            <label for="titre">Titre *</label>
            <input type="text" id="titre" name="titre" 
                   value="<?= escape_html($actualite['titre'] ?? '') ?>" 
                   required maxlength="200">
        </div>
        
        <div class="form-group">
            <label for="extrait">Extrait</label>
            <textarea id="extrait" name="extrait" rows="3" 
                      maxlength="500"><?= escape_html($actualite['extrait'] ?? '') ?></textarea>
            <small>Court résumé affiché dans la liste (max 500 caractères)</small>
        </div>
        
        <div class="form-group">
            <label for="contenu">Contenu *</label>
            <textarea id="contenu" name="contenu" rows="15" required><?= escape_html($actualite['contenu'] ?? '') ?></textarea>
        </div>
    </div>
    
    <div class="form-card">
        <h2>Image</h2>
        
        <?php if (!empty($actualite['image'])): ?>
        <div class="current-image">
            <img src="<?= SITE_URL ?>/uploads/actualites/<?= escape_html($actualite['image']) ?>" 
                 alt="Image actuelle" style="max-width: 300px; border-radius: 8px;">
            <p><small>Image actuelle</small></p>
        </div>
        <?php endif; ?>
        
        <div class="form-group">
            <label for="image">
                <?= !empty($actualite['image']) ? 'Changer l\'image' : 'Image' ?>
            </label>
            <input type="file" id="image" name="image" accept="image/*">
            <small>Formats acceptés : JPG, PNG, GIF, WEBP, BMP, SVG (max 10 MB)</small>
        </div>
    </div>
    
    <div class="form-card">
        <h2>Publication</h2>
        
        <div class="form-group">
            <label for="date_publication">Date de publication</label>
            <input type="datetime-local" id="date_publication" name="date_publication" 
                   value="<?= date('Y-m-d\TH:i', strtotime($actualite['date_publication'] ?? 'now')) ?>">
        </div>
        
        <div class="form-group">
            <label class="checkbox-label">
                <input type="checkbox" name="publie" value="1" 
                       <?= ($actualite['publie'] ?? 0) ? 'checked' : '' ?>>
                <span>Publier immédiatement</span>
            </label>
            <small>Si décoché, l'actualité sera en brouillon</small>
        </div>
    </div>
    
    <div class="form-actions">
        <button type="submit" class="btn btn-primary btn-large">
            💾 <?= $is_edit ? 'Mettre à jour' : 'Créer l\'actualité' ?>
        </button>
        <a href="<?= ADMIN_URL ?>/pages/actualites.php" class="btn btn-secondary">Annuler</a>
    </div>
</form>

<style>
.form-container {
    max-width: 900px;
}

.form-card {
    background: white;
    border-radius: 16px;
    padding: 2rem;
    margin-bottom: 1.5rem;
    box-shadow: var(--shadow-sm);
}

.form-card h2 {
    font-family: var(--font-heading);
    font-size: 1.25rem;
    color: var(--primary-color);
    margin-bottom: 1.5rem;
    padding-bottom: 0.75rem;
    border-bottom: 2px solid var(--border-color);
}

.form-group {
    margin-bottom: 1.5rem;
}

.form-group label {
    display: block;
    margin-bottom: 0.5rem;
    font-weight: 600;
    color: var(--text-dark);
    font-size: 0.95rem;
}

.form-group input[type="text"],
.form-group input[type="datetime-local"],
.form-group input[type="file"],
.form-group textarea {
    width: 100%;
    padding: 0.875rem 1rem;
    border: 2px solid var(--border-color);
    border-radius: 8px;
    font-family: var(--font-body);
    font-size: 1rem;
    transition: var(--transition);
}

.form-group input:focus,
.form-group textarea:focus {
    outline: none;
    border-color: var(--secondary-color);
    box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
}

.form-group small {
    display: block;
    margin-top: 0.5rem;
    color: var(--text-light);
    font-size: 0.85rem;
}

.checkbox-label {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    cursor: pointer;
    font-weight: 500;
}

.checkbox-label input[type="checkbox"] {
    width: 20px;
    height: 20px;
    cursor: pointer;
}

.current-image {
    margin-bottom: 1.5rem;
    text-align: center;
}

.current-image img {
    box-shadow: var(--shadow-md);
}

.form-actions {
    display: flex;
    gap: 1rem;
    padding-top: 2rem;
    border-top: 1px solid var(--border-color);
}

.btn-large {
    padding: 1rem 2.5rem;
    font-size: 1.1rem;
}

.alert {
    padding: 1rem 1.5rem;
    border-radius: 12px;
    margin-bottom: 1.5rem;
}

.alert-error {
    background: #fee2e2;
    color: #991b1b;
}

.alert ul {
    margin: 0;
    padding-left: 1.5rem;
}

.page-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 2rem;
}
</style>

<?php include '../includes/footer.php'; ?>
