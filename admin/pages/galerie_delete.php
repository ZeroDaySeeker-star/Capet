<?php
/**
 * Suppression d'une image de la galerie
 * CAPET CMS - Delete Galerie
 */

require_once '../../config/auth.php';
require_once '../../config/database.php';
require_once '../../config/security.php';
require_once '../../config/functions.php';

// Vérifier l'ID
if (!isset($_GET['id'])) {
    set_flash_message('error', 'ID manquant');
    redirect(ADMIN_URL . '/pages/galerie.php');
}

$id = intval($_GET['id']);

try {
    $database = new Database();
    $db = $database->getConnection();
    
    // Récupérer l'image pour la supprimer du disque
    $query = "SELECT fichier FROM galerie WHERE id = :id";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    $image = $stmt->fetch();
    
    if (!$image) {
        set_flash_message('error', 'Image introuvable');
        redirect(ADMIN_URL . '/pages/galerie.php');
    }
    
    // Supprimer le fichier
    if ($image['fichier']) {
        delete_image($image['fichier'], 'uploads/galerie/');
    }
    
    // Supprimer l'enregistrement
    $query = "DELETE FROM galerie WHERE id = :id";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    
    set_flash_message('success', 'Image supprimée avec succès');
    
} catch (PDOException $e) {
    error_log("Erreur suppression: " . $e->getMessage());
    set_flash_message('error', 'Erreur lors de la suppression');
}

redirect(ADMIN_URL . '/pages/galerie.php');
?>
