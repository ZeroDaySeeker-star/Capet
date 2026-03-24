<?php
/**
 * API - Récupérer les actualités
 * CAPET CMS - Get News API
 */

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');

require_once '../config/database.php';
require_once '../config/security.php';

try {
    $database = new Database();
    $db = $database->getConnection();
    
    // Paramètres
    $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;
    $limit = min($limit, 50); // Max 50
    $offset = isset($_GET['offset']) ? (int)$_GET['offset'] : 0;
    
    // Requête
    $query = "SELECT id, titre, slug, extrait, image, date_publication, vues 
              FROM actualites 
              WHERE publie = 1 
              ORDER BY date_publication DESC 
              LIMIT :limit OFFSET :offset";
    
    $stmt = $db->prepare($query);
    $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
    $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();
    
    $actualites = $stmt->fetchAll();
    
    // Compter le total
    $countQuery = "SELECT COUNT(*) as total FROM actualites WHERE publie = 1";
    $countStmt = $db->query($countQuery);
    $total = $countStmt->fetch()['total'];
    
    echo json_encode([
        'success' => true,
        'data' => $actualites,
        'pagination' => [
            'total' => (int)$total,
            'limit' => $limit,
            'offset' => $offset,
            'has_more' => ($offset + $limit) < $total
        ]
    ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    
} catch (PDOException $e) {
    error_log("API Error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Erreur serveur'
    ]);
}
?>
