<?php
/**
 * Script de Sauvegarde Automatique (Database Backup)
 * À configurer en Tâche Cron (ex: tous les jours à minuit)
 * Commande: /usr/bin/php /home/u123456789/domains/mondomaine.com/public_html/scripts/backup_db.php
 */

require_once __DIR__ . '/../config/config.php';
$env = require __DIR__ . '/../config/env.php';

// Configuration
$dbHost = $env['db_host'];
$dbUser = $env['db_user'];
$dbPass = $env['db_pass'];
$dbName = $env['db_name'];

// Dossier de backup
$backupDir = __DIR__ . '/../backups/';
if (!file_exists($backupDir)) {
    mkdir($backupDir, 0755, true);
    // Créer un .htaccess pour interdire l'accès web
    file_put_contents($backupDir . '.htaccess', "Deny from all");
}

$date = date('Y-m-d_H-i-s');
$filename = "backup_{$dbName}_{$date}.sql";
$filepath = $backupDir . $filename;

// Tentative 1 : Utilisation de mysqldump (Plus rapide et fiable si exec autorisé)
$cmd = "mysqldump -h {$dbHost} -u {$dbUser} -p'{$dbPass}' {$dbName} > {$filepath} 2>&1";

$output = [];
$returnVar = null;

// Vérifier si exec est disponible
if (function_exists('exec')) {
    exec($cmd, $output, $returnVar);
} else {
    $returnVar = 1; // Force fallback
}

if ($returnVar === 0 && file_exists($filepath) && filesize($filepath) > 0) {
    // Succès mysqldump
    $message = "Backup (mysqldump) réussi: $filename";
    
    // Compression GZIP
    if (function_exists('gzopen')) {
        $gzfile = $filepath . ".gz";
        $fp = fopen($filepath, "r");
        $zp = gzopen($gzfile, "w9");
        while (!feof($fp)) {
            gzwrite($zp, fread($fp, 8192));
        }
        gzclose($zp);
        fclose($fp);
        unlink($filepath); // Supprimer le .sql original
        $filename .= ".gz";
    }
    
    echo $message;
    // Log succès
    error_log($message);
    
} else {
    // Tentative 2 : Fallback PHP (Si mysqldump échoue ou exec désactivé)
    // Note: Ceci est une version simplifiée, pour de grosses bases, mysqldump est recommandé.
    
    try {
        $pdo = new PDO("mysql:host=$dbHost;dbname=$dbName;charset=utf8mb4", $dbUser, $dbPass);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        $handle = fopen($filepath, 'w');
        
        // Entête
        fwrite($handle, "-- Backup PHP de la base $dbName\n");
        fwrite($handle, "-- Date: $date\n\n");
        fwrite($handle, "SET FOREIGN_KEY_CHECKS=0;\n\n");
        
        // Récupérer les tables
        $tables = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
        
        foreach ($tables as $table) {
            // Structure
            $row = $pdo->query("SHOW CREATE TABLE `$table`")->fetch(PDO::FETCH_NUM);
            fwrite($handle, "\n-- Table structure for table `$table`\n");
            fwrite($handle, "DROP TABLE IF EXISTS `$table`;\n");
            fwrite($handle, $row[1] . ";\n\n");
            
            // Données
            fwrite($handle, "-- Dumping data for table `$table`\n");
            $rows = $pdo->query("SELECT * FROM `$table`");
            while ($row = $rows->fetch(PDO::FETCH_ASSOC)) {
                $cols = array_keys($row);
                $vals = array_map(function($val) use ($pdo) {
                    if ($val === null) return "NULL";
                    return $pdo->quote($val);
                }, array_values($row));
                
                fwrite($handle, "INSERT INTO `$table` (`" . implode("`, `", $cols) . "`) VALUES (" . implode(", ", $vals) . ");\n");
            }
            fwrite($handle, "\n");
        }
        
        fwrite($handle, "SET FOREIGN_KEY_CHECKS=1;\n");
        fclose($handle);
        
        $message = "Backup (PHP Fallback) réussi: $filename";
        echo $message;
        error_log($message);
        
    } catch (Exception $e) {
        error_log("Backup Failed: " . $e->getMessage());
        echo "Erreur Backup: " . $e->getMessage();
    }
}

// Nettoyage : Supprimer vieux backups (> 30 jours)
$files = glob($backupDir . "backup_*.sql*");
$now = time();
foreach ($files as $file) {
    if (is_file($file)) {
        if ($now - filemtime($file) >= 60 * 60 * 24 * 30) { // 30 jours
            unlink($file);
        }
    }
}
