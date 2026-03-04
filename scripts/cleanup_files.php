<?php
/**
 * Script de nettoyage des fichiers orphelins
 * Utilisation en ligne de commande : php scripts/cleanup_files.php [run]
 * Par défaut : Mode "Dry Run" (Simulation)
 * Ajouter "run" pour exécuter la suppression réelle.
 */

// Définir que nous sommes en mode CLI
define('CLI_MODE', true);

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';

// Vérification SAPI
if (php_sapi_name() !== 'cli') {
    die("Ce script ne peut être exécuté qu'en ligne de commande.");
}

$is_dry_run = !in_array('run', $argv);

echo "========================================\n";
echo "CAPET - Nettoyage des fichiers orphelins\n";
echo "Mode : " . ($is_dry_run ? "SIMULATION (Aucune suppression)" : "ACTIF (Suppression réelle)") . "\n";
echo "========================================\n\n";

try {
    $db = (new Database())->getConnection();

    // 1. Récupérer tous les fichiers référencés en BDD
    echo "[1/3] Récupération des références en base de données...\n";
    
    $db_files = [];
    
    // Actualités
    $stmt = $db->query("SELECT image FROM actualites WHERE image IS NOT NULL AND image != ''");
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $db_files['actualites'][] = $row['image'];
    }
    
    // Galerie
    $stmt = $db->query("SELECT fichier FROM galerie WHERE fichier IS NOT NULL AND fichier != ''");
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $db_files['galerie'][] = $row['fichier'];
    }

    echo " -> " . count($db_files['actualites'] ?? []) . " images d'actualités référencées.\n";
    echo " -> " . count($db_files['galerie'] ?? []) . " images de galerie référencées.\n\n";


    // 2. Scanner les dossiers physiques
    echo "[2/3] Analyse des fichiers sur le disque...\n";

    $stats = ['scanned' => 0, 'orphans' => 0, 'deleted' => 0, 'errors' => 0];
    
    // Dossiers à scanner (relatifs à uploads/)
    $folders_to_scan = [
        'actualites/' => 'actualites', 
        'galerie/' => 'galerie'
    ];

    foreach ($folders_to_scan as $folder => $table_key) {
        $dir_path = ROOT_PATH . '/uploads/' . $folder;
        
        if (!is_dir($dir_path)) {
            echo " [WARN] Le dossier $dir_path n'existe pas.\n";
            continue;
        }

        echo " Analyse du dossier : uploads/$folder\n";
        
        $files = scandir($dir_path);
        
        foreach ($files as $file) {
            if ($file === '.' || $file === '..') continue;
            
            $stats['scanned']++;
            $filepath = $dir_path . $file;
            
            // Vérifier si le fichier est dans la liste BDD correspondante
            if (!in_array($file, $db_files[$table_key] ?? [])) {
                $stats['orphans']++;
                echo "  [ORPHELIN] $file ";
                
                if (!$is_dry_run) {
                    if (unlink($filepath)) {
                        echo "-> SUPPRIMÉ\n";
                        $stats['deleted']++;
                    } else {
                        echo "-> ERREUR suppression\n";
                        $stats['errors']++;
                    }
                } else {
                    echo "-> (Simulé)\n";
                }
            }
        }
    }

    echo "\n[3/3] Résumé\n";
    echo "----------------------------------------\n";
    echo "Fichiers scannés : " . $stats['scanned'] . "\n";
    echo "Orphelins trouvés : " . $stats['orphans'] . "\n";
    
    if (!$is_dry_run) {
        echo "Fichiers supprimés : " . $stats['deleted'] . "\n";
        echo "Erreurs : " . $stats['errors'] . "\n";
    } else {
        echo "Fichiers à supprimer : " . $stats['orphans'] . " (Relancez avec 'php scripts/cleanup_files.php run' pour exécuter)\n";
    }

} catch (Exception $e) {
    echo "\n[ERREUR FATALE] " . $e->getMessage() . "\n";
}
