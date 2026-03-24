<?php
/**
 * Page de profil administrateur simplifié
 * CAPET CMS - Version Budget 200k FCFA
 */

require_once '../../config/config.php';
require_once '../../config/database.php';
require_once '../../config/auth.php';
require_once '../../config/security.php';
require_once '../../config/functions.php';

define('ADMIN_AUTHENTICATED', true);

$page_title = 'Mon Profil';
$errors = [];
$success = '';

// Connexion BDD
try {
    $database = new Database();
    $db = $database->getConnection();

    // Récupérer les infos de l'admin connecté
    $admin_id = $_SESSION['admin_id'];
    $query = "SELECT * FROM admins WHERE id = :id LIMIT 1";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':id', $admin_id);
    $stmt->execute();
    $admin = $stmt->fetch();

    if (!$admin) {
        header('Location: ' . ADMIN_URL . '/logout.php');
        exit;
    }

    // Traitement du formulaire
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
            $errors[] = 'Erreur de sécurité (CSRF). Veuillez réessayer.';
        } else {
            $nom_complet = sanitize_input($_POST['nom_complet']);
            $email = sanitize_input($_POST['email']);
            $password = $_POST['password'];
            $password_confirm = $_POST['password_confirm'];
            
            // Validation
            if (empty($nom_complet)) $errors[] = "Le nom complet est obligatoire";
            if (empty($email)) $errors[] = "L'email est obligatoire";
            if (!validate_email($email)) $errors[] = "Format d'email invalide";

            // Vérifier unicité email
            $query = "SELECT id FROM admins WHERE email = :email AND id != :id";
            $stmt = $db->prepare($query);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':id', $admin_id);
            $stmt->execute();
            
            if ($stmt->rowCount() > 0) {
                $errors[] = 'Cet email est déjà utilisé.';
            }
            
            // Gestion Mot de passe
            $password_hash = $admin['password'];
            if (!empty($password)) {
                $pwd_errors = validate_password_strength($password);
                if (!empty($pwd_errors)) {
                    $errors = array_merge($errors, $pwd_errors);
                } elseif ($password !== $password_confirm) {
                    $errors[] = 'Les mots de passe ne correspondent pas.';
                } else {
                    $password_hash = hash_password($password);
                }
            }
            
            if (empty($errors)) {
                try {
                    $query = "UPDATE admins SET 
                             nom_complet = :nom, 
                             email = :email, 
                             password = :password, 
                             updated_at = NOW() 
                             WHERE id = :id";
                    
                    $stmt = $db->prepare($query);
                    $stmt->bindParam(':nom', $nom_complet);
                    $stmt->bindParam(':email', $email);
                    $stmt->bindParam(':password', $password_hash);
                    $stmt->bindParam(':id', $admin_id);
                    
                    if ($stmt->execute()) {
                        $_SESSION['admin_nom'] = $nom_complet;
                        
                        $success = 'Votre profil a été mis à jour avec succès.';
                        
                        // Rafraîchir les données
                        $admin['nom_complet'] = $nom_complet;
                        $admin['email'] = $email;
                    } else {
                        $errors[] = 'Une erreur est survenue lors de la mise à jour.';
                    }
                } catch (Exception $e) {
                    error_log("Erreur Profil: " . $e->getMessage());
                    $errors[] = 'Erreur lors de la sauvegarde.';
                }
            }
        }
    }
} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}

include '../includes/header.php';
?>

<div class="page-header">
    <h1 class="page-title">👤 Mon Profil</h1>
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

<?php if ($success): ?>
<div class="alert alert-success">
    <?= escape_html($success) ?>
</div>
<?php endif; ?>

<div class="form-container">
    <form method="POST">
        <input type="hidden" name="csrf_token" value="<?= generate_csrf_token() ?>">
        
        <div class="form-card">
            <h2>Informations personnelles</h2>
            
            <div class="form-group">
                <label for="nom_complet">Nom complet *</label>
                <input type="text" id="nom_complet" name="nom_complet" 
                       value="<?= escape_html($admin['nom_complet']) ?>" 
                       required maxlength="100">
            </div>
            
            <div class="form-group">
                <label for="username">Nom d'utilisateur</label>
                <input type="text" id="username" value="<?= escape_html($admin['username']) ?>" disabled>
                <small>Le nom d'utilisateur ne peut pas être modifié.</small>
            </div>
            
            <div class="form-group">
                <label for="email">Email *</label>
                <input type="email" id="email" name="email" 
                       value="<?= escape_html($admin['email']) ?>" 
                       required maxlength="100">
            </div>
        </div>
        
        <div class="form-card">
            <h2>Sécurité</h2>
            
            <div class="alert alert-info" style="margin-bottom: 1.5rem;">
                Laissez les champs vides si vous ne souhaitez pas changer de mot de passe.
            </div>
            
            <div class="form-group">
                <label for="password">Nouveau mot de passe</label>
                <input type="password" id="password" name="password">
                <small>Min. <?= PASSWORD_MIN_LENGTH ?> caractères, majuscule, minuscule, chiffre</small>
            </div>
            
            <div class="form-group">
                <label for="password_confirm">Confirmer le mot de passe</label>
                <input type="password" id="password_confirm" name="password_confirm">
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary btn-large">
                💾 Enregistrer les modifications
            </button>
            <a href="<?= ADMIN_URL ?>/index.php" class="btn btn-secondary">Retour au tableau de bord</a>
        </div>
    </form>
</div>

<style>
.form-container {
    max-width: 800px;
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
.form-group input[type="email"],
.form-group input[type="password"] {
    width: 100%;
    padding: 0.875rem 1rem;
    border: 2px solid var(--border-color);
    border-radius: 8px;
    font-family: var(--font-body);
    font-size: 1rem;
    transition: var(--transition);
}

.form-group input[disabled] {
    background-color: var(--bg-light);
    cursor: not-allowed;
}

.form-group input:focus {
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

.form-actions {
    display: flex;
    gap: 1rem;
    padding-top: 1rem;
}

.btn-large {
    padding: 1rem 2rem;
    font-size: 1.05rem;
}

.page-header {
    margin-bottom: 2rem;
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

.alert-info {
    background: #eff6ff;
    color: #1e40af;
}

.alert-success {
    background: #f0fdf4;
    color: #166534;
}

.alert ul {
    margin: 0;
    padding-left: 1.5rem;
}
</style>

<?php include '../includes/footer.php'; ?>
