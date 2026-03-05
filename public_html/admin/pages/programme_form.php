<?php
/**
 * Formulaire d'ajout/modification de programme
 * CAPET CMS - Programme Form
 */

require_once '../../config/auth.php';
require_once '../../config/database.php';
require_once '../../config/security.php';
require_once '../../config/functions.php';

define('ADMIN_AUTHENTICATED', true);

$page_title = "Programme";
$programme = null;
$is_edit = false;

// Mode édition
if (isset($_GET['id'])) {
    $is_edit = true;
    $id = intval($_GET['id']);
    
    try {
        $database = new Database();
        $db = $database->getConnection();
        
        $query = "SELECT * FROM programmes WHERE id = :id";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        $programme = $stmt->fetch();
        
        if (!$programme) {
            set_flash_message('error', 'Programme introuvable');
            redirect(ADMIN_URL . '/pages/programmes.php');
        }
        
        $page_title = "Modifier le programme";
    } catch (PDOException $e) {
        error_log("Erreur: " . $e->getMessage());
        set_flash_message('error', 'Erreur lors du chargement');
        redirect(ADMIN_URL . '/pages/programmes.php');
    }
} else {
    $page_title = "Nouveau programme";
}

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        set_flash_message('error', 'Token CSRF invalide');
        redirect($_SERVER['PHP_SELF'] . ($is_edit ? '?id=' . $id : ''));
    }
    
    $nom = sanitize_input($_POST['nom'] ?? '');
    $description = sanitize_input($_POST['description'] ?? '');
    $niveau = sanitize_input($_POST['niveau'] ?? '');
    $icone = sanitize_input($_POST['icone'] ?? '📚');
    $matieres = sanitize_input($_POST['matieres'] ?? '');
    $ordre = intval($_POST['ordre'] ?? 0);
    $actif = isset($_POST['actif']) ? 1 : 0;
    
    // Générer le slug à partir du nom
    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $nom)));
    
    // Validation
    $errors = [];
    if (empty($nom)) $errors[] = "Le nom est obligatoire";
    if (empty($niveau)) $errors[] = "Le niveau est obligatoire";
    if (!in_array($niveau, ['primaire', 'college', 'lycee'])) {
        $errors[] = "Niveau invalide";
    }
    
    if (empty($errors)) {
        try {
            $database = new Database();
            $db = $database->getConnection();
            
            if ($is_edit) {
                // Mise à jour
                $query = "UPDATE programmes SET 
                         nom = :nom,
                         slug = :slug, 
                         description = :description, 
                         niveau = :niveau, 
                         icone = :icone, 
                         matieres = :matieres, 
                         ordre = :ordre, 
                         actif = :actif,
                         updated_at = NOW()
                         WHERE id = :id";
                $stmt = $db->prepare($query);
                $stmt->bindParam(':id', $id);
            } else {
                // Insertion
                $query = "INSERT INTO programmes (nom, slug, description, niveau, icone, matieres, ordre, actif) 
                         VALUES (:nom, :slug, :description, :niveau, :icone, :matieres, :ordre, :actif)";
                $stmt = $db->prepare($query);
            }
            
            $stmt->bindParam(':nom', $nom);
            $stmt->bindParam(':slug', $slug);
            $stmt->bindParam(':description', $description);
            $stmt->bindParam(':niveau', $niveau);
            $stmt->bindParam(':icone', $icone);
            $stmt->bindParam(':matieres', $matieres);
            $stmt->bindParam(':ordre', $ordre);
            $stmt->bindParam(':actif', $actif);
            $stmt->execute();
            
            set_flash_message('success', $is_edit ? 'Programme mis à jour' : 'Programme créé');
            redirect(ADMIN_URL . '/pages/programmes.php');
            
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
    <a href="<?= ADMIN_URL ?>/pages/programmes.php" class="btn btn-secondary">← Retour</a>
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

<form method="POST" class="form-container">
    <input type="hidden" name="csrf_token" value="<?= generate_csrf_token() ?>">
    
    <div class="form-card">
        <h2>Informations principales</h2>
        
        <div class="form-group">
            <label for="nom">Nom du programme *</label>
            <input type="text" id="nom" name="nom" 
                   value="<?= escape_html($programme['nom'] ?? '') ?>" 
                   required maxlength="100">
        </div>
        
        <div class="form-group">
            <label for="description">Description</label>
            <textarea id="description" name="description" rows="4"><?= escape_html($programme['description'] ?? '') ?></textarea>
        </div>
        
        <div class="form-row">
            <div class="form-group">
                <label for="niveau">Niveau *</label>
                <select id="niveau" name="niveau" required>
                    <option value="">-- Sélectionner --</option>
                    <option value="primaire" <?= ($programme['niveau'] ?? '') === 'primaire' ? 'selected' : '' ?>>Primaire</option>
                    <option value="college" <?= ($programme['niveau'] ?? '') === 'college' ? 'selected' : '' ?>>Collège</option>
                    <option value="lycee" <?= ($programme['niveau'] ?? '') === 'lycee' ? 'selected' : '' ?>>Lycée</option>
                </select>
            </div>
            
            <div class="form-group">
                <label for="icone">Icône (emoji)</label>
                <input type="text" id="icone" name="icone" 
                       value="<?= escape_html($programme['icone'] ?? '📚') ?>" 
                       maxlength="10" placeholder="📚">
                <small>Utilisez un emoji pour représenter le programme</small>
            </div>
        </div>
        
        <div class="form-group">
            <label for="matieres">Matières</label>
            <input type="text" id="matieres" name="matieres" 
                   value="<?= escape_html($programme['matieres'] ?? '') ?>" 
                   placeholder="Ex: Français, Mathématiques, Sciences">
            <small>Séparez les matières par des virgules</small>
        </div>
    </div>
    
    <div class="form-card">
        <h2>Options</h2>
        
        <div class="form-row">
            <div class="form-group">
                <label for="ordre">Ordre d'affichage</label>
                <input type="number" id="ordre" name="ordre" 
                       value="<?= $programme['ordre'] ?? 0 ?>" min="0">
                <small>Plus le nombre est petit, plus le programme apparaît en premier</small>
            </div>
            
            <div class="form-group">
                <label class="checkbox-label">
                    <input type="checkbox" name="actif" value="1" 
                           <?= ($programme['actif'] ?? 1) ? 'checked' : '' ?>>
                    <span>Programme actif</span>
                </label>
                <small>Si décoché, le programme sera masqué</small>
            </div>
        </div>
    </div>
    
    <div class="form-actions">
        <button type="submit" class="btn btn-primary btn-large">
            💾 <?= $is_edit ? 'Mettre à jour' : 'Créer le programme' ?>
        </button>
        <a href="<?= ADMIN_URL ?>/pages/programmes.php" class="btn btn-secondary">Annuler</a>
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

.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1.5rem;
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
.form-group select,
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
.form-group select:focus,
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
