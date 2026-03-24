<?php
/**
 * Formulaire d'ajout d'images à la galerie
 * CAPET CMS - Galerie Form
 */

require_once '../../config/auth.php';
require_once '../../config/database.php';
require_once '../../config/security.php';
require_once '../../config/functions.php';

define('ADMIN_AUTHENTICATED', true);

$page_title = "Ajouter des images";
$is_edit = false;
$image = null;

// Mode édition (pour modifier titre/catégorie)
if (isset($_GET['id'])) {
    $is_edit = true;
    $id = intval($_GET['id']);
    
    try {
        $database = new Database();
        $db = $database->getConnection();
        
        $query = "SELECT * FROM galerie WHERE id = :id";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        $image = $stmt->fetch();
        
        if (!$image) {
            set_flash_message('error', 'Image introuvable');
            redirect(ADMIN_URL . '/pages/galerie.php');
        }
        
        $page_title = "Modifier l'image";
    } catch (PDOException $e) {
        error_log("Erreur: " . $e->getMessage());
        set_flash_message('error', 'Erreur lors du chargement');
        redirect(ADMIN_URL . '/pages/galerie.php');
    }
}

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        set_flash_message('error', 'Token CSRF invalide');
        redirect($_SERVER['PHP_SELF'] . ($is_edit ? '?id=' . $id : ''));
    }
    
    $errors = [];
    
    if ($is_edit) {
        // Mode édition : modifier titre/catégorie
        $titre = sanitize_input($_POST['titre'] ?? '');
        $categorie = sanitize_input($_POST['categorie'] ?? '');
        $ordre = intval($_POST['ordre'] ?? 0);
        
        if (empty($titre)) $errors[] = "Le titre est obligatoire";
        
        if (empty($errors)) {
            try {
                $database = new Database();
                $db = $database->getConnection();
                
                $query = "UPDATE galerie SET titre = :titre, categorie = :categorie, ordre = :ordre WHERE id = :id";
                $stmt = $db->prepare($query);
                $stmt->bindParam(':titre', $titre);
                $stmt->bindParam(':categorie', $categorie);
                $stmt->bindParam(':ordre', $ordre);
                $stmt->bindParam(':id', $id);
                $stmt->execute();
                
                set_flash_message('success', 'Image mise à jour');
                redirect(ADMIN_URL . '/pages/galerie.php');
                
            } catch (PDOException $e) {
                error_log("Erreur: " . $e->getMessage());
                $errors[] = "Erreur lors de la mise à jour";
            }
        }
    } else {
        // Mode ajout : upload multiple
        if (empty($_FILES['images']['name'][0])) {
            $errors[] = "Veuillez sélectionner au moins une image";
        } else {
            $uploaded_count = 0;
            $total_files = count($_FILES['images']['name']);
            
            try {
                $database = new Database();
                $db = $database->getConnection();
                
                for ($i = 0; $i < $total_files; $i++) {
                    if ($_FILES['images']['error'][$i] === UPLOAD_ERR_OK) {
                        $file = [
                            'name' => $_FILES['images']['name'][$i],
                            'type' => $_FILES['images']['type'][$i],
                            'tmp_name' => $_FILES['images']['tmp_name'][$i],
                            'error' => $_FILES['images']['error'][$i],
                            'size' => $_FILES['images']['size'][$i]
                        ];
                        
                        $upload_result = upload_media($file, 'uploads/galerie/');
                        
                        if ($upload_result['success']) {
                            $titre = sanitize_input($_POST['titre'] ?? '') ?: pathinfo($file['name'], PATHINFO_FILENAME);
                            $categorie = sanitize_input($_POST['categorie'] ?? 'general');
                            $type = $upload_result['type'];
                            
                            $query = "INSERT INTO galerie (titre, fichier, type, categorie) VALUES (:titre, :fichier, :type, :categorie)";
                            $stmt = $db->prepare($query);
                            $stmt->bindParam(':titre', $titre);
                            $stmt->bindParam(':fichier', $upload_result['filename']);
                            $stmt->bindParam(':type', $type);
                            $stmt->bindParam(':categorie', $categorie);
                            $stmt->execute();
                            
                            $uploaded_count++;
                        } else {
                            $errors[] = "Erreur pour " . $file['name'] . " : " . $upload_result['error'];
                        }
                    }
                }
                
                if ($uploaded_count > 0) {
                    set_flash_message('success', "$uploaded_count image(s) ajoutée(s) avec succès");
                    redirect(ADMIN_URL . '/pages/galerie.php');
                } else {
                    $errors[] = "Aucune image n'a pu être uploadée";
                }
                
            } catch (PDOException $e) {
                error_log("Erreur: " . $e->getMessage());
                $errors[] = "Erreur lors de l'enregistrement";
            }
        }
    }
}

include '../includes/header.php';
?>

<div class="page-header">
    <h1 class="page-title"><?= $is_edit ? '✏️' : '📸' ?> <?= $page_title ?></h1>
    <a href="<?= ADMIN_URL ?>/pages/galerie.php" class="btn btn-secondary">← Retour</a>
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
    
    <?php if ($is_edit): ?>
        <!-- Mode édition -->
        <div class="form-card">
            <h2>Image actuelle</h2>
            <div class="current-image">
                <?php if ($image['type'] === 'video'): ?>
                    <video src="<?= SITE_URL ?>/uploads/galerie/<?= escape_html($image['fichier']) ?>" 
                           controls muted
                           style="max-width: 400px; border-radius: 8px; box-shadow: var(--shadow-md);">
                    </video>
                <?php else: ?>
                    <img src="<?= SITE_URL ?>/uploads/galerie/<?= escape_html($image['fichier']) ?>" 
                         alt="<?= escape_html($image['titre']) ?>" 
                         style="max-width: 400px; border-radius: 8px; box-shadow: var(--shadow-md);">
                <?php endif; ?>
            </div>
        </div>
        
        <div class="form-card">
            <h2>Informations</h2>
            
            <div class="form-group">
                <label for="titre">Titre *</label>
                <input type="text" id="titre" name="titre" 
                       value="<?= escape_html($image['titre']) ?>" 
                       required maxlength="200">
            </div>
            
            <div class="form-group">
                <label for="categorie">Catégorie</label>
                <select id="categorie" name="categorie">
                    <option value="general" <?= $image['categorie'] === 'general' ? 'selected' : '' ?>>Général</option>
                    <option value="evenements" <?= $image['categorie'] === 'evenements' ? 'selected' : '' ?>>Événements</option>
                    <option value="activites" <?= $image['categorie'] === 'activites' ? 'selected' : '' ?>>Activités</option>
                    <option value="infrastructure" <?= $image['categorie'] === 'infrastructure' ? 'selected' : '' ?>>Infrastructure</option>
                </select>
            </div>
            
            <div class="form-group">
                <label for="ordre">Ordre d'affichage</label>
                <input type="number" id="ordre" name="ordre" value="<?= $image['ordre'] ?>" min="0">
            </div>
        </div>
    <?php else: ?>
        <!-- Mode ajout -->
        <div class="form-card">
            <h2>Sélectionner les images</h2>
            
            <div class="form-group">
                <label for="images">Médias (Photos ou Vidéos 4K) *</label>
                <input type="file" id="images" name="images[]" accept="image/*,video/*" multiple required>
                <small>Vous pouvez sélectionner plusieurs images ou vidéos à la fois (max 1 Go par fichier)</small>
            </div>
            
            <div class="upload-preview" id="uploadPreview"></div>
        </div>
        
        <div class="form-card">
            <h2>Informations (optionnel)</h2>
            
            <div class="form-group">
                <label for="titre">Titre par défaut</label>
                <input type="text" id="titre" name="titre" maxlength="200">
                <small>Si vide, le nom du fichier sera utilisé</small>
            </div>
            
            <div class="form-group">
                <label for="categorie">Catégorie</label>
                <select id="categorie" name="categorie">
                    <option value="general">Général</option>
                    <option value="evenements">Événements</option>
                    <option value="activites">Activités</option>
                    <option value="infrastructure">Infrastructure</option>
                </select>
            </div>
        </div>
    <?php endif; ?>
    
    <div class="form-actions">
        <button type="submit" class="btn btn-primary btn-large">
            💾 <?= $is_edit ? 'Mettre à jour' : 'Ajouter les images' ?>
        </button>
        <a href="<?= ADMIN_URL ?>/pages/galerie.php" class="btn btn-secondary">Annuler</a>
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
.form-group input[type="number"],
.form-group input[type="file"],
.form-group select {
    width: 100%;
    padding: 0.875rem 1rem;
    border: 2px solid var(--border-color);
    border-radius: 8px;
    font-family: var(--font-body);
    font-size: 1rem;
    transition: var(--transition);
}

.form-group input:focus,
.form-group select:focus {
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

.current-image {
    text-align: center;
    padding: 1rem;
}

.upload-preview {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
    gap: 1rem;
    margin-top: 1rem;
}

.upload-preview img {
    width: 100%;
    height: 150px;
    object-fit: cover;
    border-radius: 8px;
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

<script>
// Prévisualisation des images
document.getElementById('images')?.addEventListener('change', function(e) {
    const preview = document.getElementById('uploadPreview');
    preview.innerHTML = '';
    
    const files = Array.from(e.target.files);
    files.forEach(file => {
        if (file.type.startsWith('image/')) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const img = document.createElement('img');
                img.src = e.target.result;
                preview.appendChild(img);
            };
            reader.readAsDataURL(file);
        } else if (file.type.startsWith('video/')) {
            const video = document.createElement('video');
            video.src = URL.createObjectURL(file);
            video.muted = true;
            video.autoplay = false;
            video.style.maxWidth = '150px';
            video.style.borderRadius = '8px';
            preview.appendChild(video);
        }
    });
});
</script>

<?php include '../includes/footer.php'; ?>
