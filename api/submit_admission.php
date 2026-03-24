<?php
/**
 * API - Soumettre une demande d'inscription (Sécurisé)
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
    echo json_encode(['success' => false, 'message' => 'Session expirée. Veuillez actualiser la page.']);
    exit();
}

// 2. Sécurité : Honeypot
if (!empty($_POST['fax'])) {
    echo json_encode(['success' => true, 'message' => 'Inscription enregistrée.']);
    exit();
}

$errors = [];

// Helper - stocke les données brutes (pas de htmlspecialchars, l'encodage se fait à l'affichage)
function get_input($key, $required = false, $error_msg = '') {
    global $errors;
    $val = trim(stripslashes($_POST[$key] ?? ''));
    if ($required && empty($val)) $errors[] = $error_msg;
    return $val;
}

// Données Élève
$nom = get_input('nom', true, "Le nom est requis");
$prenom = get_input('prenom', true, "Le prénom est requis");
$dateNaissance = get_input('dateNaissance', true, "Date de naissance requise");
$lieuNaissance = get_input('lieuNaissance', true, "Lieu de naissance requis");
$sexe = get_input('sexe', true, "Sexe requis");
$nationalite = get_input('nationalite', true, "Nationalité requise");
$adresse = get_input('adresse', true, "Adresse requise");

// Niveau
$niveau = get_input('niveau', true, "Niveau requis");
$classe = get_input('classe', true, "Classe requise"); 
$etablissementPrecedent = get_input('etablissementPrecedent');

// Parent
$parentNom = get_input('parentNom', true, "Nom du parent requis");
$parentLien = get_input('parentLien', true, "Lien de parenté requis");
$parentTel = get_input('parentTel', true, "Téléphone du parent requis");
$parentEmail = get_input('parentEmail');
$parentProfession = get_input('parentProfession');

// Divers
$allergies = get_input('allergies');
$remarques = get_input('remarques');

if (!empty($parentEmail) && !validate_email($parentEmail)) {
    $errors[] = "Email parent invalide";
}

if (!empty($errors)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'errors' => $errors]);
    exit();
}

try {
    $db = (new Database())->getConnection();
    
    $query = "INSERT INTO inscriptions (
        nom, prenom, date_naissance, lieu_naissance, sexe, nationalite, adresse,
        niveau, classe, etablissement_precedent,
        parent_nom, parent_lien, parent_telephone, parent_email, parent_profession,
        allergies, remarques, created_at
    ) VALUES (
        :nom, :prenom, :date_naissance, :lieu_naissance, :sexe, :nationalite, :adresse,
        :niveau, :classe, :etablissement_precedent,
        :parent_nom, :parent_lien, :parent_telephone, :parent_email, :parent_profession,
        :allergies, :remarques, NOW()
    )";
    
    $stmt = $db->prepare($query);
    $stmt->execute([
        ':nom' => $nom, ':prenom' => $prenom, ':date_naissance' => $dateNaissance,
        ':lieu_naissance' => $lieuNaissance, ':sexe' => $sexe, ':nationalite' => $nationalite,
        ':adresse' => $adresse, ':niveau' => $niveau, ':classe' => $classe,
        ':etablissement_precedent' => $etablissementPrecedent,
        ':parent_nom' => $parentNom, ':parent_lien' => $parentLien,
        ':parent_telephone' => $parentTel, ':parent_email' => $parentEmail,
        ':parent_profession' => $parentProfession,
        ':allergies' => $allergies, ':remarques' => $remarques
    ]);
    
    /*
    // Notifications Email (DÉSACTIVÉ)
    // Le système d'envoi d'email a été retiré à la demande de l'administrateur.
    */
    
    echo json_encode([
        'success' => true,
        'message' => 'Inscription enregistrée avec succès ! Nous vous contacterons bientôt.'
    ]);
    
} catch (Exception $e) {
    error_log("API Admission Error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Erreur technique lors de l\'enregistrement.'
    ]);
}
?>
