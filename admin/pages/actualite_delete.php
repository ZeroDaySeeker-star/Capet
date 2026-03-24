<?php
/**
 * Suppression d'une actualité
 * CAPET CMS - Delete Actualité
 */

require_once '../../config/auth.php';
require_once '../../config/database.php';
require_once '../../config/security.php';
require_once '../../config/functions.php';

// Vérifier l'ID
if (!isset($_GET['id'])) {
    set_flash_message('error', 'ID manquant');
    redirect(ADMIN_URL . '/pages/actualites.php');
}

$id = intval($_GET['id']);

try {
    $database = new Database();
    $db = $database->getConnection();
    
    // Récupérer l'actualité pour supprimer l'image
    $query = "SELECT image FROM actualites WHERE id = :id";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    $actualite = $stmt->fetch();
    
    if (!$actualite) {
        set_flash_message('error', 'Actualité introuvable');
        redirect(ADMIN_URL . '/pages/actualites.php');
    }
    
    // Supprimer l'image si elle existe
    if ($actualite['image']) {
        delete_image($actualite['image'], 'uploads/actualites/');
    }
    
    // Supprimer l'actualité
    $query = "DELETE FROM actualites WHERE id = :id";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    
    set_flash_message('success', 'Actualité supprimée avec succès');
    
} catch (PDOException $e) {
    error_log("Erreur suppression: " . $e->getMessage());
    set_flash_message('error', 'Erreur lors de la suppression');
}

redirect(ADMIN_URL . '/pages/actualites.php');
?>
