<?php
/**
 * API - Soumettre un message de contact (Sécurisé)
 */

@ini_set('display_errors', 0);
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/security.php';


if (session_status() === PHP_SESSION_NONE) session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Méthode non autorisée']);
    exit();
}

// 1. Sécurité : CSRF
if (!isset($_POST['csrf_token']) || !verify_csrf_token($_POST['csrf_token'])) {
    http_response_code(403);
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Erreur de sécurité (Session expirée). Actualisez la page.']);
    exit();
}

// 2. Sécurité : Honeypot (Anti-Spam)
if (!empty($_POST['website'])) {
    // Si le champ caché est rempli, c'est un robot. On simule le succès.
    echo json_encode(['success' => true, 'message' => 'Message envoyé avec succès.']);
    exit();
}

// 3. Récupération & Validation
$nom = sanitize_input($_POST['nom'] ?? '');
$email = sanitize_input($_POST['email'] ?? '');
// 'telephone' correspond au champ 'phone' du form HTML, mais le JS envoie 'telephone' ?
// Vérifions main.js : formData.append('telephone', form.querySelector('#phone')?.value || ''); -> OK
$telephone = sanitize_input($_POST['telephone'] ?? '');
$sujet = sanitize_input($_POST['sujet'] ?? '');
$message = sanitize_input($_POST['message'] ?? '');

$errors = [];
if (empty($nom)) $errors[] = "Le nom est requis";
if (empty($email) || !validate_email($email)) $errors[] = "Email invalide";
if (empty($message)) $errors[] = "Le message est requis";

if (!empty($errors)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'errors' => $errors]);
    exit();
}

try {
    $db = (new Database())->getConnection();
    
    // Insertion BDD
    $query = "INSERT INTO messages_contact (nom, email, telephone, sujet, message, lu, created_at) 
              VALUES (:nom, :email, :tel, :sujet, :msg, 0, NOW())";
    $stmt = $db->prepare($query);
    $stmt->execute([
        ':nom' => $nom,
        ':email' => $email,
        ':tel' => $telephone,
        ':sujet' => $sujet,
        ':msg' => $message
    ]);
    
    /*
    // Envoi Email (DÉSACTIVÉ)
    // Le système d'envoi d'email a été retiré à la demande de l'administrateur.
    */

    echo json_encode(['success' => true, 'message' => 'Votre message a été envoyé avec succès.']);
    
} catch (Exception $e) {
    error_log("API Contact Error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Erreur technique.']);
}
?>
