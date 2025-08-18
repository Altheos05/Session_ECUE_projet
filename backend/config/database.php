<?php
/**
 * Configuration de la base de données
 * Plateforme Budget Participatif Municipal
 */

class Database {
    private $host = 'localhost';
    private $db_name = 'budget_participatif_municipal';
    private $username = 'root';
    private $password = '';
    private $charset = 'utf8mb4';
    private $conn;

    /**
     * Connexion à la base de données
     */
    public function getConnection() {
        $this->conn = null;
        
        try {
            $dsn = "mysql:host=" . $this->host . ";dbname=" . $this->db_name . ";charset=" . $this->charset;
            $this->conn = new PDO($dsn, $this->username, $this->password);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        } catch(PDOException $exception) {
            // Return JSON error instead of HTML
            if (!headers_sent()) {
                header('Content-Type: application/json');
                http_response_code(500);
            }
            $error = [
                'success' => false,
                'message' => 'Erreur de connexion à la base de données',
                'details' => MODE_DEBUG ? $exception->getMessage() : null
            ];
            echo json_encode($error);
            exit();
        }
        
        return $this->conn;
    }
}
?>
