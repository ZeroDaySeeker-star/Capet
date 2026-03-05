<?php
/**
 * Configuration de la base de données
 * CAPET CMS - Database Connection
 */

class Database {
    // Paramètres de connexion (Production)
    private $host = "localhost"; // Souvent 'localhost' chez l'hébergeur
    private $db_name = "u490312446_capet_db";
    private $username = "u490312446_CAPET";
    private $password = "3+&$~wZV?oP"; // ⚠️ À REMPLACER PAR VOTRE MOT DE PASSE MYSQL ⚠️
    private $conn;

    /**
     * Obtenir la connexion à la base de données
     * @return PDO|null
     */
    public function getConnection() {
        $this->conn = null;

        try {
            $dsn = "mysql:host=" . $this->host . ";dbname=" . $this->db_name . ";charset=utf8mb4";
            
            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
                PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4"
            ];

            $this->conn = new PDO($dsn, $this->username, $this->password, $options);
            
        } catch(PDOException $e) {
            // Logger l'erreur (ne jamais afficher les détails en production)
            error_log("Erreur de connexion DB: " . $e->getMessage());
            
            // En développement, afficher l'erreur
            if (defined('DEBUG_MODE') && DEBUG_MODE === true) {
                die("Erreur de connexion: " . $e->getMessage());
            } else {
                die("Erreur de connexion à la base de données. Veuillez contacter l'administrateur.");
            }
        }

        return $this->conn;
    }

    /**
     * Fermer la connexion
     */
    public function closeConnection() {
        $this->conn = null;
    }
}
?>
