<?php
// api_auth.php - SANS VÉRIFICATION AUTOMATIQUE DE SESSION
header('Content-Type: application/json');
include 'config.php';

$database = new Database();
$db = $database->getConnection();

// Récupérer les données JSON
$input = file_get_contents("php://input");
$data = json_decode($input, true);

if(!$data) {
    echo json_encode(["success" => false, "message" => "Aucune donnée reçue"]);
    exit;
}

$action = $data['action'] ?? 'login';

switch($action) {
    case 'login':
        $identifiant = $data['identifiant'] ?? '';
        $motdepasse = $data['motdepasse'] ?? '';

        if(empty($identifiant) || empty($motdepasse)) {
            echo json_encode(["success" => false, "message" => "Identifiant et mot de passe requis"]);
            exit;
        }

        $stmt = $db->prepare("SELECT * FROM utilisateurs WHERE identifiant = ?");
        $stmt->execute([$identifiant]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if($user && password_verify($motdepasse, $user['motdepasse'])) {
            // Régénérer l'ID de session pour plus de sécurité
            session_regenerate_id(true);
            
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_nom'] = $user['nom'];
            $_SESSION['user_prenom'] = $user['prenom'];
            $_SESSION['user_profil'] = $user['profil'];
            
            echo json_encode([
                "success" => true, 
                "user" => [
                    "id" => $user['id'],
                    "nom" => $user['nom'],
                    "prenom" => $user['prenom'],
                    "profil" => $user['profil']
                ]
            ]);
        } else {
            echo json_encode(["success" => false, "message" => "Identifiant ou mot de passe incorrect"]);
        }
        break;

    case 'logout':
        // Détruire complètement la session
        $_SESSION = array();
        
        // Détruire le cookie de session
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }
        
        // Détruire la session
        session_destroy();
        
        echo json_encode(["success" => true, "message" => "Déconnexion réussie"]);
        break;

    case 'forgot_password':
        $identifiant = $data['email'] ?? '';
        
        if(empty($identifiant)) {
            echo json_encode(["success" => false, "message" => "L'identifiant est requis"]);
            exit;
        }
        
        try {
            $stmt = $db->prepare("SELECT * FROM utilisateurs WHERE identifiant = ?");
            $stmt->execute([$identifiant]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if($user) {
                $reset_token = bin2hex(random_bytes(32));
                $token_expiry = date('Y-m-d H:i:s', strtotime('+1 hour'));
                
                $checkResetToken = $db->query("SHOW COLUMNS FROM utilisateurs LIKE 'reset_token'");
                if($checkResetToken->rowCount() == 0) {
                    $db->exec("ALTER TABLE utilisateurs 
                              ADD COLUMN reset_token VARCHAR(64) NULL,
                              ADD COLUMN reset_token_expiry DATETIME NULL");
                }
                
                $stmt = $db->prepare("UPDATE utilisateurs SET reset_token = ?, reset_token_expiry = ? WHERE id = ?");
                $stmt->execute([$reset_token, $token_expiry, $user['id']]);
                
                $base_url = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://" . $_SERVER['HTTP_HOST'];
                $app_path = dirname($_SERVER['PHP_SELF']);
                $reset_link = $base_url . $app_path . "/reset_password.php?token=" . $reset_token;
                
                $message = "
                <div style='text-align: center; padding: 20px;'>
                    <h3 style='color: #28a745; margin-bottom: 20px;'>
                        <i class='fas fa-key'></i> Lien de réinitialisation généré
                    </h3>
                    <p>Un lien de réinitialisation a été créé pour l'identifiant <strong>{$user['identifiant']}</strong>.</p>
                    <div style='background: #f8f9fa; padding: 15px; border-radius: 8px; margin: 20px 0; border-left: 4px solid #3498db;'>
                        <p style='margin: 0; font-weight: bold; color: #2c3e50;'>Lien de réinitialisation :</p>
                        <a href='{$reset_link}' target='_blank' style='color: #3498db; word-break: break-all; text-decoration: none;'>
                            <i class='fas fa-external-link-alt'></i> {$reset_link}
                        </a>
                    </div>
                    <div style='background: #d4edda; padding: 12px; border-radius: 6px; margin: 15px 0; border-left: 4px solid #28a745;'>
                        <p style='margin: 0; color: #155724; font-size: 14px;'>
                            <i class='fas fa-clock'></i> 
                            <strong>Information :</strong> Ce lien expirera dans 1 heure.
                        </p>
                    </div>
                </div>";
                
                echo json_encode([
                    "success" => true, 
                    "message" => $message
                ]);
                
            } else {
                echo json_encode([
                    "success" => true, 
                    "message" => "
                    <div style='text-align: center; padding: 20px;'>
                        <h3 style='color: #17a2b8; margin-bottom: 20px;'>
                            <i class='fas fa-check-circle'></i> Vérification effectuée
                        </h3>
                        <p>Si l'identifiant existe dans notre système, un lien de réinitialisation a été généré.</p>
                    </div>"
                ]);
            }
        } catch(Exception $e) {
            error_log("Erreur forgot_password: " . $e->getMessage());
            echo json_encode(["success" => false, "message" => "Erreur lors du traitement"]);
        }
        break;

    case 'reset_password':
        $token = $data['token'] ?? '';
        $new_password = $data['new_password'] ?? '';
        
        if(empty($token) || empty($new_password)) {
            echo json_encode(["success" => false, "message" => "Token et nouveau mot de passe requis"]);
            exit;
        }
        
        try {
            $stmt = $db->prepare("SELECT * FROM utilisateurs WHERE reset_token = ? AND reset_token_expiry > NOW()");
            $stmt->execute([$token]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if($user) {
                $password_hash = password_hash($new_password, PASSWORD_DEFAULT);
                $stmt = $db->prepare("UPDATE utilisateurs SET motdepasse = ?, reset_token = NULL, reset_token_expiry = NULL WHERE id = ?");
                $success = $stmt->execute([$password_hash, $user['id']]);
                
                if($success) {
                    echo json_encode(["success" => true, "message" => "Mot de passe réinitialisé avec succès"]);
                } else {
                    echo json_encode(["success" => false, "message" => "Erreur lors de la réinitialisation"]);
                }
            } else {
                echo json_encode(["success" => false, "message" => "Lien invalide ou expiré"]);
            }
        } catch(Exception $e) {
            error_log("Erreur reset_password: " . $e->getMessage());
            echo json_encode(["success" => false, "message" => "Erreur lors de la réinitialisation"]);
        }
        break;

    case 'validate_reset_token':
        $token = $data['token'] ?? '';
        
        if(empty($token)) {
            echo json_encode(["success" => false, "message" => "Token manquant"]);
            exit;
        }
        
        try {
            $stmt = $db->prepare("SELECT id, nom, prenom, identifiant FROM utilisateurs WHERE reset_token = ? AND reset_token_expiry > NOW()");
            $stmt->execute([$token]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if($user) {
                echo json_encode(["success" => true, "user" => $user]);
            } else {
                echo json_encode(["success" => false, "message" => "Lien invalide ou expiré"]);
            }
        } catch(Exception $e) {
            error_log("Erreur validate_reset_token: " . $e->getMessage());
            echo json_encode(["success" => false, "message" => "Erreur de validation"]);
        }
        break;

    default:
        echo json_encode(["success" => false, "message" => "Action non reconnue"]);
        break;
}
?>