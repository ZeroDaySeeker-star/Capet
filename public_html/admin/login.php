<?php
/**
 * Page de connexion administrateur - Version Sécurisée
 * CAPET CMS - Admin Login
 */

require_once '../config/config.php';
require_once '../config/security.php';
// Session start est géré ou configuré, mais on le lance ici après la config
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once '../config/database.php';

// Si déjà connecté, rediriger
if (isset($_SESSION['admin_id'])) {
    redirect(ADMIN_URL . '/index.php');
}

$error = '';
$success = '';

// Check Rate Limit (IP based)
$ip = get_client_ip();
if (!check_rate_limit('login_ip_' . $ip, 5, 900)) { // 5 tentatives par 15 min
    die("Trop de tentatives de connexion. Veuillez réessayer dans 15 minutes.");
}

// Message de timeout/logout
if (isset($_GET['timeout'])) $error = "Session expirée par sécurité. Veuillez vous reconnecter.";
if (isset($_GET['logout'])) $success = "Déconnexion réussie.";

// Traitement
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // CSRF Check
    if (!isset($_POST['csrf_token']) || !verify_csrf_token($_POST['csrf_token'])) {
        $error = "Erreur de sécurité (CSRF). Veuillez rafraîchir la page.";
    } else {
        $username = sanitize_input($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';
        
        if (empty($username) || empty($password)) {
            $error = "Tous les champs sont requis.";
        } else {
            try {
                $db = (new Database())->getConnection();
                $stmt = $db->prepare("SELECT id, username, password, nom_complet FROM admins WHERE username = :u LIMIT 1");
                $stmt->execute([':u' => $username]);
                
                if ($stmt->rowCount() === 1) {
                    $admin = $stmt->fetch();
                    if (verify_password($password, $admin['password'])) {
                        // Login Success
                        session_regenerate_id(true); // Anti-Session Fixation
                        $_SESSION['admin_id'] = $admin['id'];
                        $_SESSION['admin_username'] = $admin['username'];
                        $_SESSION['admin_nom'] = $admin['nom_complet'];
                        $_SESSION['last_activity'] = time();
                        $_SESSION['created'] = time();
                        
                        // Reset rate limit
                        unset($_SESSION['rate_limit']['login_ip_' . $ip]);
                        
                        redirect($_SESSION['redirect_after_login'] ?? ADMIN_URL . '/index.php');
                    } else {
                        $error = "Identifiants incorrects.";
                    }
                } else {
                    $error = "Identifiants incorrects."; // Même message pour éviter l'énumération
                }
            } catch (Exception $e) {
                error_log("Login Error: " . $e->getMessage());
                $error = "Une erreur technique est survenue.";
            }
        }
    }
}

$csrf_token = generate_csrf_token();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion Admin - CAPET</title>
    <link rel="stylesheet" href="assets/css/admin.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background: linear-gradient(135deg, #0f172a 0%, #1e3a5f 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .login-container { width: 100%; max-width: 420px; }
        .login-card {
            background: white;
            border-radius: 16px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            padding: 40px;
        }
        .login-header { text-align: center; margin-bottom: 30px; }
        .login-logo { width: 80px; height: 80px; margin: 0 auto 15px; display: block; object-fit: contain; }
        .login-header h1 { color: #0f172a; font-size: 2rem; margin-bottom: 8px; }
        .login-header p { color: #64748b; font-size: 0.95rem; }
        .alert { padding: 12px 16px; border-radius: 8px; margin-bottom: 20px; font-size: 0.9rem; }
        .alert-error { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }
        .alert-success { background: #d1fae5; color: #065f46; border: 1px solid #a7f3d0; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 8px; color: #334155; font-weight: 500; font-size: 0.9rem; }
        .form-group input {
            width: 100%; padding: 12px 16px;
            border: 2px solid #e2e8f0; border-radius: 8px;
            font-size: 1rem; transition: all 0.3s;
        }
        .form-group input:focus { outline: none; border-color: #3b82f6; box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1); }
        .btn {
            width: 100%; padding: 14px;
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
            color: white; border: none; border-radius: 8px;
            font-size: 1rem; font-weight: 600; cursor: pointer; transition: all 0.3s;
        }
        .btn:hover { transform: translateY(-2px); box-shadow: 0 8px 20px rgba(59, 130, 246, 0.4); }
        .login-footer { text-align: center; margin-top: 24px; padding-top: 24px; border-top: 1px solid #e2e8f0; }
        .login-footer a { color: #3b82f6; text-decoration: none; font-size: 0.9rem; }
        .login-footer a:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <img src="<?= SITE_URL ?>/assets/images/logo.png" alt="Logo CAPET" class="login-logo">
                <h1>CAPET</h1>
                <p>Espace Administration</p>
            </div>
            
            <?php if ($error): ?>
                <div class="alert alert-error"><?= escape_html($error) ?></div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success"><?= escape_html($success) ?></div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                
                <div class="form-group">
                    <label for="username">Nom d'utilisateur</label>
                    <input type="text" id="username" name="username" required autofocus autocomplete="username" value="<?= isset($username) ? escape_html($username) : '' ?>">
                </div>
                
                <div class="form-group">
                    <label for="password">Mot de passe</label>
                    <input type="password" id="password" name="password" required autocomplete="current-password">
                </div>
                
                <button type="submit" class="btn">Se connecter</button>
            </form>
            
            <div class="login-footer">
                <a href="<?= SITE_URL ?>">← Retour au site</a>
            </div>
        </div>
    </div>
</body>
</html>
