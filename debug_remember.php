<?php
// debug_remember.php
header('Content-Type: text/plain');
session_start();

echo "=== DEBUG SE SOUVENIR DE MOI ===\n\n";

// Afficher les cookies
echo "Cookies reçus:\n";
foreach($_COOKIE as $name => $value) {
    echo "- $name: $value\n";
}

// Afficher la session
echo "\nSession PHP:\n";
foreach($_SESSION as $name => $value) {
    echo "- $name: $value\n";
}

// Vérifier les cookies remember
if(isset($_COOKIE['remember_token']) && isset($_COOKIE['user_id'])) {
    echo "\n✅ Cookies 'remember' détectés\n";
    echo "User ID: " . $_COOKIE['user_id'] . "\n";
    echo "Token: " . substr($_COOKIE['remember_token'], 0, 20) . "...\n";
} else {
    echo "\n❌ Cookies 'remember' NON détectés\n";
}

// Tester la connexion à la base
include 'config.php';
$database = new Database();
$db = $database->getConnection();

if(isset($_COOKIE['remember_token']) && isset($_COOKIE['user_id'])) {
    $token = $_COOKIE['remember_token'];
    $user_id = (int)$_COOKIE['user_id'];
    
    echo "\n=== TEST CONNEXION AVEC COOKIES ===\n";
    
    try {
        $stmt = $db->prepare("SELECT id, nom, prenom, identifiant, remember_token FROM utilisateurs WHERE id = ?");
        $stmt->execute([$user_id]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if($user) {
            echo "✅ Utilisateur trouvé en base:\n";
            echo "- ID: {$user['id']}\n";
            echo "- Nom: {$user['nom']} {$user['prenom']}\n";
            echo "- Remember_token en base: " . ($user['remember_token'] ? substr($user['remember_token'], 0, 20) . "..." : "NULL") . "\n";
            
            if($user['remember_token'] === $token) {
                echo "✅ Token CORRECT - Connexion automatique possible\n";
            } else {
                echo "❌ Token INCORRECT\n";
                echo "Token cookie: " . substr($token, 0, 20) . "...\n";
                echo "Token base: " . ($user['remember_token'] ? substr($user['remember_token'], 0, 20) . "..." : "NULL") . "\n";
            }
        } else {
            echo "❌ Utilisateur NON trouvé en base\n";
        }
    } catch(Exception $e) {
        echo "❌ Erreur base de données: " . $e->getMessage() . "\n";
    }
}
?>