<?php
/**
 * API pour récupérer les détails d'une inscription
 * CAPET CMS - Version Budget 200k FCFA
 */

header('Content-Type: application/json');

require_once '../config/database.php';
require_once '../config/auth.php';
require_once '../config/security.php';

// Vérifier l'authentification
if (!isset($_SESSION['admin_id'])) {
    echo json_encode(['success' => false, 'message' => 'Non autorisé']);
    exit;
}

$id = intval($_GET['id'] ?? 0);

if ($id <= 0) {
    echo json_encode(['success' => false, 'message' => 'ID invalide']);
    exit;
}

try {
    $database = new Database();
    $db = $database->getConnection();
    
    $query = "SELECT * FROM inscriptions WHERE id = :id LIMIT 1";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    
    $inscription = $stmt->fetch();
    
    if ($inscription) {
        echo json_encode([
            'success' => true,
            'inscription' => $inscription
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Inscription non trouvée'
        ]);
    }
    
} catch (PDOException $e) {
    error_log("Erreur API inscription: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => 'Erreur serveur'
    ]);
}
?>
