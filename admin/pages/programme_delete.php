<?php
/**
 * Suppression d'un programme
 * CAPET CMS - Delete Programme
 */

require_once '../../config/auth.php';
require_once '../../config/database.php';
require_once '../../config/security.php';
require_once '../../config/functions.php';

// Vérifier l'ID
if (!isset($_GET['id'])) {
    set_flash_message('error', 'ID manquant');
    redirect(ADMIN_URL . '/pages/programmes.php');
}

$id = intval($_GET['id']);

try {
    $database = new Database();
    $db = $database->getConnection();
    
    // Supprimer le programme
    $query = "DELETE FROM programmes WHERE id = :id";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    
    if ($stmt->rowCount() > 0) {
        set_flash_message('success', 'Programme supprimé avec succès');
    } else {
        set_flash_message('error', 'Programme introuvable');
    }
    
} catch (PDOException $e) {
    error_log("Erreur suppression: " . $e->getMessage());
    set_flash_message('error', 'Erreur lors de la suppression');
}

redirect(ADMIN_URL . '/pages/programmes.php');
?>
