<?php
// config.php
class Database {
    private $host = "localhost";
    private $db_name = "gestion_etudiants";
    private $username = "root";
    private $password = "";
    public $conn;

    public function getConnection() {
        $this->conn = null;
        try {
            $this->conn = new PDO(
                "mysql:host=" . $this->host . ";dbname=" . $this->db_name . ";charset=utf8", 
                $this->username, 
                $this->password
            );
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch(PDOException $exception) {
            error_log("Erreur de connexion: " . $exception->getMessage());
            echo json_encode(["success" => false, "message" => "Erreur de base de données"]);
            exit;
        }
        return $this->conn;
    }
}

// Démarrer la session UNIQUEMENT si elle n'est pas déjà active
if (session_status() === PHP_SESSION_NONE) {
    // Session expire quand le navigateur se ferme
    session_set_cookie_params(0); // 0 = expire à la fermeture du navigateur
    session_start();
}
?>